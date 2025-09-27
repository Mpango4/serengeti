<?php
header('Content-Type: application/json');


// Database connection
$conn = new mysqli("localhost", "root", "", "HMS");
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'error' => "Connection failed: " . $conn->connect_error]));
}

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$action = $_GET['action'] ?? '';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($action) {
        case 'get_testimonials':
            if ($method == 'GET') {
                getTestimonials($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'get_testimonial':
            if ($method == 'GET') {
                getTestimonial($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'add_testimonial':
            if ($method == 'POST') {
                addTestimonial($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'update_testimonial':
            if ($method == 'POST' || $method == 'PUT') {
                updateTestimonial($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'delete_testimonial':
            if ($method == 'POST' || $method == 'DELETE') {
                deleteTestimonial($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'update_status':
            if ($method == 'POST') {
                updateTestimonialStatus($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'toggle_featured':
            if ($method == 'POST') {
                toggleFeatured($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'get_stats':
            if ($method == 'GET') {
                getTestimonialStats($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        default:
            throw new Exception('Invalid action');
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}



// Function to get testimonials with filters
function getTestimonials($conn) {
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $offset = ($page - 1) * $limit;
    
    // Build WHERE clause based on filters
    $whereClause = " WHERE 1=1 ";
    $params = [];
    $types = "";
    
    // Status filter
    if (isset($_GET['status']) && in_array($_GET['status'], ['pending', 'approved', 'rejected'])) {
        $whereClause .= " AND status = ?";
        $params[] = $_GET['status'];
        $types .= "s";
    }
    
    // Rating filter
    if (isset($_GET['rating']) && is_numeric($_GET['rating'])) {
        $whereClause .= " AND rating = ?";
        $params[] = (int)$_GET['rating'];
        $types .= "i";
    }
    
    // Featured filter
    if (isset($_GET['featured']) && $_GET['featured'] == '1') {
        $whereClause .= " AND is_featured = 1";
    }
    
    // Room type filter
    if (isset($_GET['room_type']) && !empty($_GET['room_type'])) {
        $whereClause .= " AND room_type = ?";
        $params[] = $_GET['room_type'];
        $types .= "s";
    }
    
    // Search filter
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $whereClause .= " AND (guest_name LIKE ? OR testimonial_text LIKE ?)";
        $searchTerm = "%" . $_GET['search'] . "%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= "ss";
    }
    
    // Build ORDER BY clause
    $orderBy = " ORDER BY ";
    if (isset($_GET['sort'])) {
        switch ($_GET['sort']) {
            case 'oldest':
                $orderBy .= "created_at ASC";
                break;
            case 'rating_high':
                $orderBy .= "rating DESC, created_at DESC";
                break;
            case 'rating_low':
                $orderBy .= "rating ASC, created_at DESC";
                break;
            default:
                $orderBy .= "created_at DESC";
        }
    } else {
        $orderBy .= "created_at DESC";
    }
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM testimonials" . $whereClause;
    $countStmt = $conn->prepare($countSql);
    
    if (!empty($params)) {
        $countStmt->bind_param($types, ...$params);
    }
    
    $countStmt->execute();
    $totalResult = $countStmt->get_result();
    $totalRow = $totalResult->fetch_assoc();
    $total = $totalRow['total'];
    
    // Get testimonials
    $sql = "SELECT * FROM testimonials" . $whereClause . $orderBy . " LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $testimonials = [];
    while ($row = $result->fetch_assoc()) {
        // Format dates for better readability
        $row['stay_date_formatted'] = $row['stay_date'] ? date('M Y', strtotime($row['stay_date'])) : 'N/A';
        $row['created_at_formatted'] = date('M d, Y', strtotime($row['created_at']));
        $row['avatar_url'] = $row['guest_avatar'] ?: 'https://randomuser.me/api/portraits/' . (rand(0, 1) ? 'men' : 'women') . '/' . rand(1, 99) . '.jpg';
        
        $testimonials[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $testimonials,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $limit,
            'total' => $total,
            'total_pages' => ceil($total / $limit)
        ]
    ]);
}

// Function to get single testimonial
function getTestimonial($conn) {
    if (!isset($_GET['id'])) {
        throw new Exception('Testimonial ID is required');
    }
    
    $id = (int)$_GET['id'];
    $sql = "SELECT * FROM testimonials WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Testimonial not found');
    }
    
    $testimonial = $result->fetch_assoc();
    echo json_encode(['success' => true, 'data' => $testimonial]);
}

// Function to add new testimonial
// Function to add new testimonial
function addTestimonial($conn) {
    // For file uploads, we need to use $_POST instead of json_decode
    if (!isset($_POST['guest_name']) || !isset($_POST['rating']) || !isset($_POST['testimonial_text'])) {
        throw new Exception('Guest name, rating, and testimonial text are required');
    }
    
    $guest_name = $_POST['guest_name'];
    $guest_email = $_POST['guest_email'] ?? null;
    $rating = (int)$_POST['rating'];
    $testimonial_text = $_POST['testimonial_text'];
    $stay_date = $_POST['stay_date'] ?? null;
    $room_type = $_POST['room_type'] ?? null;
    $status = $_POST['status'] ?? 'pending';
    $is_featured = isset($_POST['is_featured']) ? (bool)$_POST['is_featured'] : false;
    
    // Handle file upload if avatar is provided
    $guest_avatar = null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = handleAvatarUpload($_FILES['avatar']);
        if ($uploadResult['success']) {
            $guest_avatar = $uploadResult['file_path'];
        }
    }
    
    $sql = "INSERT INTO testimonials (guest_name, guest_email, guest_avatar, rating, testimonial_text, stay_date, room_type, status, is_featured) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssissssi", $guest_name, $guest_email, $guest_avatar, $rating, $testimonial_text, $stay_date, $room_type, $status, $is_featured);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Testimonial added successfully', 'id' => $stmt->insert_id]);
    } else {
        throw new Exception('Failed to add testimonial: ' . $stmt->error);
    }
}

// Function to update testimonial
// Function to update testimonial
function updateTestimonial($conn) {
    // For file uploads, we need to use $_POST instead of json_decode
    if (!isset($_POST['id'])) {
        throw new Exception('Testimonial ID is required');
    }
    
    $id = (int)$_POST['id'];
    $fields = [];
    $params = [];
    $types = "";
    
    if (isset($_POST['guest_name'])) {
        $fields[] = "guest_name = ?";
        $params[] = $_POST['guest_name'];
        $types .= "s";
    }
    
    if (isset($_POST['guest_email'])) {
        $fields[] = "guest_email = ?";
        $params[] = $_POST['guest_email'];
        $types .= "s";
    }
    
    if (isset($_POST['rating'])) {
        $fields[] = "rating = ?";
        $params[] = (int)$_POST['rating'];
        $types .= "i";
    }
    
    if (isset($_POST['testimonial_text'])) {
        $fields[] = "testimonial_text = ?";
        $params[] = $_POST['testimonial_text'];
        $types .= "s";
    }
    
    if (isset($_POST['stay_date'])) {
        $fields[] = "stay_date = ?";
        $params[] = $_POST['stay_date'];
        $types .= "s";
    }
    
    if (isset($_POST['room_type'])) {
        $fields[] = "room_type = ?";
        $params[] = $_POST['room_type'];
        $types .= "s";
    }
    
    if (isset($_POST['status'])) {
        $fields[] = "status = ?";
        $params[] = $_POST['status'];
        $types .= "s";
    }
    
    if (isset($_POST['is_featured'])) {
        $fields[] = "is_featured = ?";
        $params[] = (bool)$_POST['is_featured'];
        $types .= "i";
    }
    
    // Handle avatar update if provided
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = handleAvatarUpload($_FILES['avatar']);
        if ($uploadResult['success']) {
            $fields[] = "guest_avatar = ?";
            $params[] = $uploadResult['file_path'];
            $types .= "s";
            
            // Delete old avatar if exists
            $oldAvatar = getTestimonialAvatar($conn, $id);
            if ($oldAvatar && file_exists($oldAvatar)) {
                unlink($oldAvatar);
            }
        }
    }
    
    if (empty($fields)) {
        throw new Exception('No fields to update');
    }
    
    $params[] = $id;
    $types .= "i";
    
    $sql = "UPDATE testimonials SET " . implode(", ", $fields) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Testimonial updated successfully']);
    } else {
        throw new Exception('Failed to update testimonial: ' . $stmt->error);
    }
}

// Function to delete testimonial
function deleteTestimonial($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        throw new Exception('Testimonial ID is required');
    }
    
    $id = (int)$data['id'];
    
    // Get avatar path to delete file
    $avatarPath = getTestimonialAvatar($conn, $id);
    
    $sql = "DELETE FROM testimonials WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Delete avatar file if exists
        if ($avatarPath && file_exists($avatarPath)) {
            unlink($avatarPath);
        }
        
        echo json_encode(['success' => true, 'message' => 'Testimonial deleted successfully']);
    } else {
        throw new Exception('Failed to delete testimonial: ' . $stmt->error);
    }
}

// Function to update testimonial status
function updateTestimonialStatus($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id']) || !isset($data['status'])) {
        throw new Exception('Testimonial ID and status are required');
    }
    
    $id = (int)$data['id'];
    $status = $data['status'];
    
    if (!in_array($status, ['pending', 'approved', 'rejected'])) {
        throw new Exception('Invalid status');
    }
    
    $sql = "UPDATE testimonials SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        throw new Exception('Failed to update status: ' . $stmt->error);
    }
}

// Function to toggle featured status
function toggleFeatured($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        throw new Exception('Testimonial ID is required');
    }
    
    $id = (int)$data['id'];
    
    $sql = "UPDATE testimonials SET is_featured = NOT is_featured WHERE id = ? AND status = 'approved'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Featured status toggled successfully']);
    } else {
        throw new Exception('Failed to toggle featured status: ' . $stmt->error);
    }
}

// Function to get testimonial statistics
function getTestimonialStats($conn) {
    $stats = [
        'total' => 0,
        'approved' => 0,
        'pending' => 0,
        'rejected' => 0,
        'featured' => 0,
        'average_rating' => 0
    ];
    
    // Get total count
    $sql = "SELECT COUNT(*) as total FROM testimonials";
    $result = $conn->query($sql);
    $stats['total'] = $result->fetch_assoc()['total'];
    
    // Get approved count
    $sql = "SELECT COUNT(*) as count FROM testimonials WHERE status = 'approved'";
    $result = $conn->query($sql);
    $stats['approved'] = $result->fetch_assoc()['count'];
    
    // Get pending count
    $sql = "SELECT COUNT(*) as count FROM testimonials WHERE status = 'pending'";
    $result = $conn->query($sql);
    $stats['pending'] = $result->fetch_assoc()['count'];
    
    // Get rejected count
    $sql = "SELECT COUNT(*) as count FROM testimonials WHERE status = 'rejected'";
    $result = $conn->query($sql);
    $stats['rejected'] = $result->fetch_assoc()['count'];
    
    // Get featured count
    $sql = "SELECT COUNT(*) as count FROM testimonials WHERE is_featured = 1 AND status = 'approved'";
    $result = $conn->query($sql);
    $stats['featured'] = $result->fetch_assoc()['count'];
    
    // Get average rating
    $sql = "SELECT AVG(rating) as average FROM testimonials WHERE status = 'approved'";
    $result = $conn->query($sql);
    $stats['average_rating'] = round($result->fetch_assoc()['average'], 1);
    
    echo json_encode(['success' => true, 'data' => $stats]);
}

// Helper function to handle avatar upload
function handleAvatarUpload($file) {
    $uploadDir = 'uploads/testimonials/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload error'];
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'File too large'];
    }
    
    $fileName = uniqid() . '_' . basename($file['name']);
    $targetPath = $uploadDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'file_path' => $targetPath];
    } else {
        return ['success' => false, 'error' => 'Failed to move uploaded file'];
    }
}

// Helper function to get testimonial avatar path
function getTestimonialAvatar($conn, $id) {
    $sql = "SELECT guest_avatar FROM testimonials WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['guest_avatar'];
    }
    
    return null;
}
?>