<?php
header('Content-Type: application/json');

// --- Database connection ---
$conn = new mysqli("localhost", "root", "", "hms");
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'error' => "Connection failed: " . $conn->connect_error]));
}

// --- Helper: Handle Image Uploads ---
function handleImageUpload($files, $roomId) {
    $uploadDir = 'uploads/rooms/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $uploadedImages = [];
    foreach ($files['images']['tmp_name'] as $key => $tmp_name) {
        $file = [
            'name' => $files['images']['name'][$key],
            'type' => $files['images']['type'][$key],
            'tmp_name' => $tmp_name,
            'error' => $files['images']['error'][$key],
            'size' => $files['images']['size'][$key]
        ];

        if ($file['error'] === UPLOAD_ERR_OK) {
            $fileName = uniqid() . '_' . basename($file['name']);
            $targetPath = $uploadDir . $fileName;

            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($file['type'], $allowedTypes)) {
                continue;
            }

            if ($file['size'] > 5242880) { // 5MB limit
                continue;
            }

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $uploadedImages[] = $targetPath;
            }
        }
    }
    return $uploadedImages;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        // ---------------- CREATE ----------------
        case 'create':
            $conn->begin_transaction();

            $stmt = $conn->prepare("INSERT INTO rooms (room_number, name, room_type, price_per_night, capacity, status, description) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssdsss", 
                $_POST['room_number'],
                $_POST['name'],
                $_POST['room_type'],
                $_POST['price_per_night'],
                $_POST['capacity'],
                $_POST['status'],
                $_POST['description']
            );
            
            if (!$stmt->execute()) {
                throw new Exception("Error creating room");
            }
            
            $roomId = $stmt->insert_id;

            // --- Amenities ---
            if (isset($_POST['amenities'])) {
                $amenities = json_decode($_POST['amenities'], true);
                if (is_array($amenities)) {
                    $amenityStmt = $conn->prepare("INSERT INTO room_amenities (room_id, amenity_id) VALUES (?, ?)");
                    foreach ($amenities as $amenityId) {
                        $amenityStmt->bind_param("ii", $roomId, $amenityId);
                        if (!$amenityStmt->execute()) {
                            throw new Exception("Error adding amenities");
                        }
                    }
                }
            }

            // --- Images ---
            if (isset($_FILES['images'])) {
                $uploadedImages = handleImageUpload($_FILES, $roomId);
                if (!empty($uploadedImages)) {
                    $imageStmt = $conn->prepare("INSERT INTO room_images (room_id, image_path, is_primary) VALUES (?, ?, ?)");
                    foreach ($uploadedImages as $index => $path) {
                        $isPrimary = $index === 0 ? 1 : 0;
                        $imageStmt->bind_param("isi", $roomId, $path, $isPrimary);
                        if (!$imageStmt->execute()) {
                            throw new Exception("Error saving images");
                        }
                    }
                }
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Room created successfully', 'id' => $roomId]);
            break;

        // ---------------- READ ----------------
        case 'read':
            $id = $_GET['id'] ?? null;
            
            if ($id) {
                // --- Single Room ---
                $query = "SELECT r.*, 
                         GROUP_CONCAT(DISTINCT a.id) as amenity_ids,
                         GROUP_CONCAT(DISTINCT a.name) as amenity_names,
                         GROUP_CONCAT(DISTINCT a.icon) as amenity_icons,
                         GROUP_CONCAT(DISTINCT ri.id) as image_ids,
                         GROUP_CONCAT(DISTINCT ri.image_path) as image_paths,
                         (SELECT image_path FROM room_images WHERE room_id = r.id AND is_primary = 1 LIMIT 1) as primary_image
                         FROM rooms r
                         LEFT JOIN room_amenities ra ON r.id = ra.room_id
                         LEFT JOIN amenities a ON ra.amenity_id = a.id
                         LEFT JOIN room_images ri ON r.id = ri.room_id
                         WHERE r.id = ?
                         GROUP BY r.id";
                         
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                $room = $result->fetch_assoc();

                if ($room) {
                    // Amenities
                    $room['amenities'] = [];
                    if ($room['amenity_ids']) {
                        $ids = explode(',', $room['amenity_ids']);
                        $names = explode(',', $room['amenity_names']);
                        $icons = explode(',', $room['amenity_icons']);
                        
                        foreach ($ids as $index => $amenityId) {
                            $room['amenities'][$amenityId] = [
                                'name' => $names[$index] ?? '',
                                'icon' => !empty($icons[$index]) ? '/admin/ajax/' . ltrim($icons[$index], '/') : ''
                            ];
                        }
                    }
                    
                    // Images
                    $room['images'] = [];
                    if ($room['image_paths']) {
                        $imageIds = explode(',', $room['image_ids']);
                        $imagePaths = explode(',', $room['image_paths']);
                        
                        foreach ($imagePaths as $index => $path) {
                            $room['images'][] = [
                                'id' => $imageIds[$index] ?? null,
                                'path' => '/admin/ajax/' . ltrim($path, '/')
                            ];
                        }
                    }
                    
                    // Primary image
                    if (!empty($room['primary_image'])) {
                        $room['primary_image'] = '/admin/ajax/' . ltrim($room['primary_image'], '/');
                    } else {
                        $room['primary_image'] = '/admin/ajax/uploads/rooms/default.png';
                    }

                    unset($room['amenity_ids'], $room['amenity_names'], $room['amenity_icons'], 
                          $room['image_ids'], $room['image_paths']);
                }

                echo json_encode(['success' => true, 'data' => $room]);
            } else {
                // --- All Rooms ---
                $query = "SELECT r.*, 
                         GROUP_CONCAT(DISTINCT a.id) as amenity_ids,
                         GROUP_CONCAT(DISTINCT a.icon) as amenity_icons,
                         GROUP_CONCAT(DISTINCT a.name) as amenity_names,
                         (SELECT image_path FROM room_images WHERE room_id = r.id AND is_primary = 1 LIMIT 1) as primary_image
                         FROM rooms r
                         LEFT JOIN room_amenities ra ON r.id = ra.room_id
                         LEFT JOIN amenities a ON ra.amenity_id = a.id
                         GROUP BY r.id
                         ORDER BY r.room_number";

                $result = $conn->query($query);
                $rooms = [];
                while ($row = $result->fetch_assoc()) {
                    $row['amenities'] = [];
                    if ($row['amenity_ids']) {
                        $ids = explode(',', $row['amenity_ids']);
                        $icons = explode(',', $row['amenity_icons']);
                        $names = explode(',', $row['amenity_names']);
                        
                        foreach ($ids as $index => $id) {
                            $row['amenities'][] = [
                                'id' => $id,
                                'icon' => !empty($icons[$index]) ? '/admin/ajax/' . ltrim($icons[$index], '/') : '',
                                'name' => $names[$index] ?? ''
                            ];
                        }
                    }

                    $row['primary_image'] = !empty($row['primary_image'])
                        ? '/admin/ajax/' . ltrim($row['primary_image'], '/')
                        : '/admin/ajax/uploads/rooms/default.png';

                    unset($row['amenity_ids'], $row['amenity_icons'], $row['amenity_names']);
                    $rooms[] = $row;
                }

                echo json_encode(['success' => true, 'data' => $rooms]);
            }
            break;

        // ---------------- READ AVAILABLE ROOMS ----------------
        case 'read_available':
            $id = $_GET['id'] ?? null;
            
            if ($id) {
                // --- Single Available Room ---
                $query = "SELECT r.*, 
                         GROUP_CONCAT(DISTINCT a.id) as amenity_ids,
                         GROUP_CONCAT(DISTINCT a.name) as amenity_names,
                         GROUP_CONCAT(DISTINCT a.icon) as amenity_icons,
                         GROUP_CONCAT(DISTINCT ri.id) as image_ids,
                         GROUP_CONCAT(DISTINCT ri.image_path) as image_paths,
                         (SELECT image_path FROM room_images WHERE room_id = r.id AND is_primary = 1 LIMIT 1) as primary_image
                         FROM rooms r
                         LEFT JOIN room_amenities ra ON r.id = ra.room_id
                         LEFT JOIN amenities a ON ra.amenity_id = a.id
                         LEFT JOIN room_images ri ON r.id = ri.room_id
                         WHERE r.id = ? AND r.status = 'Available'
                         GROUP BY r.id";
                         
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                $room = $result->fetch_assoc();

                if ($room) {
                    // Amenities
                    $room['amenities'] = [];
                    if ($room['amenity_ids']) {
                        $ids = explode(',', $room['amenity_ids']);
                        $names = explode(',', $room['amenity_names']);
                        $icons = explode(',', $room['amenity_icons']);
                        
                        foreach ($ids as $index => $amenityId) {
                            $room['amenities'][$amenityId] = [
                                'name' => $names[$index] ?? '',
                                'icon' => !empty($icons[$index]) ? '/admin/ajax/' . ltrim($icons[$index], '/') : ''
                            ];
                        }
                    }
                    
                    // Images
                    $room['images'] = [];
                    if ($room['image_paths']) {
                        $imageIds = explode(',', $room['image_ids']);
                        $imagePaths = explode(',', $room['image_paths']);
                        
                        foreach ($imagePaths as $index => $path) {
                            $room['images'][] = [
                                'id' => $imageIds[$index] ?? null,
                                'path' => '/admin/ajax/' . ltrim($path, '/')
                            ];
                        }
                    }
                    
                    // Primary image
                    if (!empty($room['primary_image'])) {
                        $room['primary_image'] = '/admin/ajax/' . ltrim($room['primary_image'], '/');
                    } else {
                        $room['primary_image'] = '/admin/ajax/uploads/rooms/default.png';
                    }

                    unset($room['amenity_ids'], $room['amenity_names'], $room['amenity_icons'], 
                          $room['image_ids'], $room['image_paths']);
                }

                echo json_encode(['success' => true, 'data' => $room]);
            } else {
                // --- All Available Rooms ---
                $query = "SELECT r.*, 
                         GROUP_CONCAT(DISTINCT a.id) as amenity_ids,
                         GROUP_CONCAT(DISTINCT a.icon) as amenity_icons,
                         GROUP_CONCAT(DISTINCT a.name) as amenity_names,
                         (SELECT image_path FROM room_images WHERE room_id = r.id AND is_primary = 1 LIMIT 1) as primary_image
                         FROM rooms r
                         LEFT JOIN room_amenities ra ON r.id = ra.room_id
                         LEFT JOIN amenities a ON ra.amenity_id = a.id
                         WHERE r.status = 'Available'
                         GROUP BY r.id
                         ORDER BY r.room_number";

                $result = $conn->query($query);
                $rooms = [];
                while ($row = $result->fetch_assoc()) {
                    $row['amenities'] = [];
                    if ($row['amenity_ids']) {
                        $ids = explode(',', $row['amenity_ids']);
                        $icons = explode(',', $row['amenity_icons']);
                        $names = explode(',', $row['amenity_names']);
                        
                        foreach ($ids as $index => $id) {
                            $row['amenities'][] = [
                                'id' => $id,
                                'icon' => !empty($icons[$index]) ? '/admin/ajax/' . ltrim($icons[$index], '/') : '',
                                'name' => $names[$index] ?? ''
                            ];
                        }
                    }

                    $row['primary_image'] = !empty($row['primary_image'])
                        ? '/admin/ajax/' . ltrim($row['primary_image'], '/')
                        : '/admin/ajax/uploads/rooms/default.png';

                    unset($row['amenity_ids'], $row['amenity_icons'], $row['amenity_names']);
                    $rooms[] = $row;
                }

                echo json_encode(['success' => true, 'data' => $rooms]);
            }
            break;

        // ---------------- UPDATE ----------------
        case 'update':
            $conn->begin_transaction();

            $roomId = $_POST['id'];
            
            $stmt = $conn->prepare("UPDATE rooms 
                                    SET room_number=?, name=?, room_type=?, price_per_night=?, capacity=?, status=?, description=? 
                                    WHERE id=?");
            $stmt->bind_param("sssdsssi", 
                $_POST['room_number'],
                $_POST['name'],
                $_POST['room_type'],
                $_POST['price_per_night'],
                $_POST['capacity'],
                $_POST['status'],
                $_POST['description'],
                $roomId
            );
            
            if (!$stmt->execute()) {
                throw new Exception("Error updating room");
            }

            // Amenities
            if (isset($_POST['amenities'])) {
                $deleteStmt = $conn->prepare("DELETE FROM room_amenities WHERE room_id = ?");
                $deleteStmt->bind_param("i", $roomId);
                if (!$deleteStmt->execute()) {
                    throw new Exception("Error removing amenities");
                }
                
                $amenities = json_decode($_POST['amenities'], true);
                if (is_array($amenities)) {
                    $amenityStmt = $conn->prepare("INSERT INTO room_amenities (room_id, amenity_id) VALUES (?, ?)");
                    foreach ($amenities as $amenityId) {
                        $amenityStmt->bind_param("ii", $roomId, $amenityId);
                        if (!$amenityStmt->execute()) {
                            throw new Exception("Error adding amenities");
                        }
                    }
                }
            }

            // New Images
            if (isset($_FILES['images'])) {
                $uploadedImages = handleImageUpload($_FILES, $roomId);
                if (!empty($uploadedImages)) {
                    $imageStmt = $conn->prepare("INSERT INTO room_images (room_id, image_path, is_primary) VALUES (?, ?, ?)");
                    foreach ($uploadedImages as $index => $path) {
                        $isPrimary = $index === 0 ? 1 : 0;
                        $imageStmt->bind_param("isi", $roomId, $path, $isPrimary);
                        if (!$imageStmt->execute()) {
                            throw new Exception("Error saving images");
                        }
                    }
                }
            }

            // Delete Images
            if (isset($_POST['delete_images']) && is_array($_POST['delete_images'])) {
                foreach ($post['delete_images'] as $imagePath) {
                    $checkStmt = $conn->prepare("SELECT id FROM room_images WHERE image_path = ? AND room_id = ?");
                    $checkStmt->bind_param("si", $imagePath, $roomId);
                    $checkStmt->execute();
                    $result = $checkStmt->get_result();
                    
                    if ($image = $result->fetch_assoc()) {
                        if (file_exists($imagePath)) {
                            unlink($imagePath);
                        }
                        $deleteStmt = $conn->prepare("DELETE FROM room_images WHERE id = ?");
                        $deleteStmt->bind_param("i", $image['id']);
                        if (!$deleteStmt->execute()) {
                            throw new Exception("Error deleting image");
                        }
                    }
                }
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Room updated successfully']);
            break;

        // ---------------- DELETE ----------------
        case 'delete':
            $conn->begin_transaction();

            $roomId = $_POST['id'];

            $stmt = $conn->prepare("SELECT image_path FROM room_images WHERE room_id = ?");
            $stmt->bind_param("i", $roomId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            while ($image = $result->fetch_assoc()) {
                if (file_exists($image['image_path'])) {
                    unlink($image['image_path']);
                }
            }

            $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
            $stmt->bind_param("i", $roomId);
            
            if (!$stmt->execute()) {
                throw new Exception("Error deleting room");
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Room deleted successfully']);
            break;

        // ---------------- STATS ----------------
        case 'get_stats':
            $stats = [
                'total' => 0,
                'available' => 0,
                'maintenance' => 0,
                'unavailable' => 0
            ];

            $result = $conn->query("SELECT status, COUNT(*) as count FROM rooms GROUP BY status");
            while ($row = $result->fetch_assoc()) {
                $stats['total'] += $row['count'];
                switch ($row['status']) {
                    case 'Available':
                        $stats['available'] = $row['count'];
                        break;
                    case 'Maintenance':
                        $stats['maintenance'] = $row['count'];
                        break;
                    case 'Unavailable':
                    case 'Booked':
                        $stats['unavailable'] += $row['count'];
                        break;
                }
            }

            echo json_encode(['success' => true, 'data' => $stats]);
            break;

        // ---------------- DEFAULT ----------------
        default:
            throw new Exception('Invalid action');
    }
} catch (Exception $e) {
    if ($conn->errno) {
        $conn->rollback();
    }
    error_log("Room API Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'An error occurred while processing your request']);
}

$conn->close();
?>