<?php
header('Content-Type: application/json');

// Database connection
$conn = new mysqli("localhost", "root", "", "HMS");
if ($conn->connect_error) { 
    die(json_encode(['success' => false, 'error' => "Connection failed: " . $conn->connect_error])); 
}

function handleImageUpload($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $uploadDir = 'uploads/amenities/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = uniqid() . '_' . basename($file['name']);
    $targetPath = $uploadDir . $fileName;

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Invalid file type. Only JPG, PNG and GIF are allowed.');
    }

    if ($file['size'] > 5242880) { // 5MB limit
        throw new Exception('File is too large. Maximum size is 5MB.');
    }

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $targetPath;
    }

    throw new Exception('Failed to upload file.');
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'create') {
    try {
        $name = $_POST['name'];
        $category = $_POST['category'];
        $description = $_POST['description'];
        $icon = $_POST['icon'];
        $status = $_POST['status'];
        
        // Handle image upload
        $image = '';
        if (isset($_FILES['image'])) {
            $image = handleImageUpload($_FILES['image']);
        }

        $stmt = $conn->prepare("INSERT INTO amenities (name, category, description, icon, image, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $category, $description, $icon, $image, $status);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Amenity created successfully',
                'id' => $stmt->insert_id
            ]);
        } else {
            throw new Exception('Failed to create amenity');
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}
else if ($action == 'read') {
    try {
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            // Get single amenity
            $stmt = $conn->prepare("SELECT * FROM amenities WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $amenity = $result->fetch_assoc();
            
            if (!$amenity) {
                throw new Exception('Amenity not found');
            }
            
            echo json_encode([
                'success' => true,
                'data' => $amenity
            ]);
        } else {
            // Get all amenities and statistics
            $result = $conn->query("SELECT * FROM amenities ORDER BY name ASC");
            $amenities = [];
            while ($row = $result->fetch_assoc()) {
                $row['image_url'] = $row['image'] ? $row['image'] : null;
                $amenities[] = $row;
            }

            // Calculate statistics
            $stats = [
                'total' => count($amenities),
                'active' => 0,
                'inactive' => 0,
                'categories' => []
            ];

            foreach ($amenities as $amenity) {
                // Count active/inactive
                if ($amenity['status'] === 'active') {
                    $stats['active']++;
                } else {
                    $stats['inactive']++;
                }
                
                // Count unique categories
                if (!in_array($amenity['category'], $stats['categories'])) {
                    $stats['categories'][] = $amenity['category'];
                }
            }

            $stats['category_count'] = count($stats['categories']);
            
            echo json_encode([
                'success' => true,
                'data' => $amenities,
                'stats' => $stats
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}
else if ($action == 'update') {
    try {
        $id = $_POST['id'];
        
        // First check if amenity exists
        $checkStmt = $conn->prepare("SELECT image FROM amenities WHERE id = ?");
        $checkStmt->bind_param("i", $id);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $existingAmenity = $result->fetch_assoc();
        
        if (!$existingAmenity) {
            throw new Exception('Amenity not found');
        }

        $name = $_POST['name'];
        $category = $_POST['category'];
        $description = $_POST['description'];
        $icon = $_POST['icon'];
        $status = $_POST['status'];
        
        // Handle image upload
        $image = $existingAmenity['image']; // Keep existing image by default
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            // Delete old image if exists
            if ($existingAmenity['image'] && file_exists($existingAmenity['image'])) {
                unlink($existingAmenity['image']);
            }
            $image = handleImageUpload($_FILES['image']);
        }

        $stmt = $conn->prepare("UPDATE amenities SET name=?, category=?, description=?, icon=?, image=?, status=? WHERE id=?");
        $stmt->bind_param("ssssssi", $name, $category, $description, $icon, $image, $status, $id);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Amenity updated successfully',
                'image_url' => $image
            ]);
        } else {
            throw new Exception('Failed to update amenity');
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}
else if ($action == 'delete') {
    try {
        $id = $_POST['id'];
        
        // First get the image path
        $stmt = $conn->prepare("SELECT image FROM amenities WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $amenity = $result->fetch_assoc();
        
        // Delete the amenity
        $deleteStmt = $conn->prepare("DELETE FROM amenities WHERE id=?");
        $deleteStmt->bind_param("i", $id);
        
        if ($deleteStmt->execute()) {
            // Delete the image file if it exists
            if ($amenity && $amenity['image'] && file_exists($amenity['image'])) {
                unlink($amenity['image']);
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Amenity deleted successfully'
            ]);
        } else {
            throw new Exception('Failed to delete amenity');
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}
else if ($action == 'toggle-status') {
    try {
        $id = $_POST['id'];
        $newStatus = $_POST['status'];
        
        if (!in_array($newStatus, ['active', 'inactive'])) {
            throw new Exception('Invalid status value');
        }
        
        $stmt = $conn->prepare("UPDATE amenities SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $newStatus, $id);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Status updated successfully',
                'new_status' => $newStatus
            ]);
        } else {
            throw new Exception('Failed to update status');
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}

$conn->close();
?>