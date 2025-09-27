<?php
header('Content-Type: application/json');

// Database connection
$conn = new mysqli("localhost", "root", "", "HMS");
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'error' => "Connection failed: " . $conn->connect_error]));
}

function handleImageUpload($files) {
    $uploadDir = 'uploads/gallery/';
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
                $uploadedImages[] = [
                    'image_path' => $targetPath
                ];
            }
        }
    }
    return $uploadedImages;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'create':
            $conn->begin_transaction();

            if (!isset($_FILES['images'])) {
                throw new Exception('No images uploaded');
            }

            $uploadedImages = handleImageUpload($_FILES);
            if (empty($uploadedImages)) {
                throw new Exception('Failed to upload images');
            }

            $stmt = $conn->prepare("INSERT INTO gallery (category_id, title, description, image_path, is_featured, sort_order) VALUES (?, ?, ?, ?, ?, ?)");

            foreach ($uploadedImages as $image) {
                $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
                $sortOrder = $_POST['sort_order'] ?? 0;
                $stmt->bind_param(
                    "isssii",
                    $_POST['category_id'],
                    $_POST['title'],
                    $_POST['description'],
                    $image['image_path'],
                    $isFeatured,
                    $sortOrder
                );

                if (!$stmt->execute()) {
                    throw new Exception("Error saving image: " . $stmt->error);
                }
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Images uploaded successfully']);
            break;

        case 'read':
            $id = $_GET['id'] ?? null;

            if ($id) {
                $stmt = $conn->prepare("
                    SELECT g.*, c.name as category_name
                    FROM gallery g
                    LEFT JOIN gallery_categories c ON g.category_id = c.id
                    WHERE g.id = ?
                ");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                $image = $result->fetch_assoc();

                echo json_encode(['success' => true, 'data' => $image]);
            } else {
                $categoryFilter = isset($_GET['category']) ? "WHERE g.category_id = " . intval($_GET['category']) : "";

                $query = "
                    SELECT g.*, c.name as category_name
                    FROM gallery g
                    LEFT JOIN gallery_categories c ON g.category_id = c.id
                    $categoryFilter
                    ORDER BY g.sort_order, g.created_at DESC
                ";

                $result = $conn->query($query);
                $images = [];
                while ($row = $result->fetch_assoc()) {
                    $images[] = $row;
                }

                echo json_encode(['success' => true, 'data' => $images]);
            }
            break;

        case 'update':
            $conn->begin_transaction();

            $imageId = $_POST['id'];
            $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
            $sortOrder = $_POST['sort_order'] ?? 0;

            $stmt = $conn->prepare("
                UPDATE gallery 
                SET category_id=?, title=?, description=?, is_featured=?, sort_order=? 
                WHERE id=?
            ");
            $stmt->bind_param(
                "issiii",
                $_POST['category_id'],
                $_POST['title'],
                $_POST['description'],
                $isFeatured,
                $sortOrder,
                $imageId
            );

            if (!$stmt->execute()) {
                throw new Exception("Error updating image: " . $stmt->error);
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Image updated successfully']);
            break;

        case 'delete':
            $conn->begin_transaction();

            $imageId = $_POST['id'];

            $result = $conn->query("SELECT image_path FROM gallery WHERE id = $imageId");
            if ($image = $result->fetch_assoc()) {
                if (file_exists($image['image_path'])) {
                    unlink($image['image_path']);
                }
            }

            $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
            $stmt->bind_param("i", $imageId);
            if (!$stmt->execute()) {
                throw new Exception("Error deleting image: " . $stmt->error);
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Image deleted successfully']);
            break;


        case 'get_featured':
            $query = "
                SELECT * 
                FROM gallery 
                WHERE is_featured = 1
                ORDER BY sort_order, created_at DESC
            ";
            $result = $conn->query($query);
            if (!$result) {
                throw new Exception("Error fetching featured images: " . $conn->error);
            }
            $featuredImages = [];
            while ($row = $result->fetch_assoc()) {
                $featuredImages[] = $row;
            }
            echo json_encode(['success' => true, 'data' => $featuredImages]);
            break;
    
        case 'get_categories':
            $result = $conn->query("SELECT * FROM gallery_categories ORDER BY name");
            $categories = [];
            while ($row = $result->fetch_assoc()) {
                $categories[] = $row;
            }
            echo json_encode(['success' => true, 'data' => $categories]);
            break;

        default:
            throw new Exception('Invalid action');
    }
} catch (Exception $e) {
    if ($conn->error) {
        $conn->rollback();
    }
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$conn->close();
?>
