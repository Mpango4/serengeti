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

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Get action from URL or form data
$action = $_GET['action'] ?? $_POST['action'] ?? '';


if ($action === 'update_status') {
    $id = intval($_POST['id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database update failed']);
    }
    exit;
}
try {
    switch ($action) {
        case 'get_bookings':
            if ($method == 'GET') {
                getBookings($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'get_booking':
            if ($method == 'GET') {
                getBooking($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'create_booking':
            if ($method == 'POST') {
                createBooking($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'update_booking':
            if ($method == 'POST' || $method == 'PUT') {
                updateBooking($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'delete_booking':
            if ($method == 'POST' || $method == 'DELETE') {
                deleteBooking($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'update_status':
            if ($method == 'POST') {
                updateBookingStatus($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'get_stats':
            if ($method == 'GET') {
                getBookingStats($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        case 'check_availability':
            if ($method == 'GET') {
                checkRoomAvailability($conn);
            } else {
                throw new Exception('Method not allowed');
            }
            break;
            
        default:
            // Default action - handle form submission
            if ($method == 'POST') {
                handleBookingForm($conn);
            } else {
                throw new Exception('Invalid action');
            }
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$conn->close();

// Function to handle booking form submission
function handleBookingForm($conn) {
    // Get form data
    $room_id = $_POST['room_id'] ?? null;
    $check_in = $_POST['check_in'] ?? null;
    $check_out = $_POST['check_out'] ?? null;
    $adults = $_POST['adults'] ?? 1;
    $children = $_POST['children'] ?? 0;
    
    // Guest information
    $first_name = $_POST['first_name'] ?? null;
    $last_name = $_POST['last_name'] ?? null;
    $email = $_POST['email'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $address = $_POST['address'] ?? null;
    $city = $_POST['city'] ?? null;
    $country = $_POST['country'] ?? null;
    $special_requests = $_POST['special_requests'] ?? null;

    // Validate required fields
    if (!$room_id || !$check_in || !$check_out || !$first_name || !$last_name || !$email || !$phone) {
        throw new Exception('Please fill all required fields');
    }

    // Get room details
    $room = getRoomDetails($conn, $room_id);
    if (!$room) {
        throw new Exception('Room not found');
    }

    // Calculate number of nights
    $checkin_date = new DateTime($check_in);
    $checkout_date = new DateTime($check_out);
    $nights = $checkin_date->diff($checkout_date)->days;
    
    if ($nights < 1) {
        throw new Exception('Check-out date must be after check-in date');
    }

    // Calculate total amount
    $room_price = (float)$room['price_per_night'];
    $total_amount = $room_price * $nights;

    // Check room availability
    if (!isRoomAvailable($conn, $room_id, $check_in, $check_out)) {
        throw new Exception('Room is not available for the selected dates');
    }

    // Generate unique booking code
    $booking_code = generateBookingCode($conn);

    // Prepare guest information
    $guest_name = $first_name . ' ' . $last_name;
    $guest_info = json_encode([
        'address' => $address,
        'city' => $city,
        'country' => $country,
        'special_requests' => $special_requests
    ]);

    // Insert booking
    $sql = "INSERT INTO bookings (booking_code, guest_name, guest_email, guest_phone, guest_info, room_id, checkin_date, checkout_date, nights, total_amount, status, adults, children) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssisssdii", $booking_code, $guest_name, $email, $phone, $guest_info, $room_id, $check_in, $check_out, $nights, $total_amount, $adults, $children);
    
    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;
        
        // Get the complete booking details
        $booking = getBookingDetails($conn, $booking_id);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Booking created successfully', 
            'booking_id' => $booking_id,
            'booking_code' => $booking_code,
            'data' => $booking
        ]);
    } else {
        throw new Exception('Failed to create booking: ' . $stmt->error);
    }
}

// Function to get room details
function getRoomDetails($conn, $room_id) {
    $sql = "SELECT * FROM rooms WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return null;
    }
    
    return $result->fetch_assoc();
}

// Function to get complete booking details
function getBookingDetails($conn, $booking_id) {
    $sql = "SELECT b.*, r.room_number, r.room_type, r.price_per_night, r.description as room_description
            FROM bookings b 
            LEFT JOIN rooms r ON b.room_id = r.id 
            WHERE b.id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return null;
    }
    
    $booking = $result->fetch_assoc();
    
    // Format dates and amounts
    $booking['checkin_date_formatted'] = date('M d, Y', strtotime($booking['checkin_date']));
    $booking['checkout_date_formatted'] = date('M d, Y', strtotime($booking['checkout_date']));
    $booking['created_at_formatted'] = date('M d, Y H:i', strtotime($booking['created_at']));
    $booking['total_amount_formatted'] = number_format($booking['total_amount'], 2);
    
    // Parse guest info
    if (!empty($booking['guest_info'])) {
        $guest_info = json_decode($booking['guest_info'], true);
        $booking['guest_address'] = $guest_info['address'] ?? '';
        $booking['guest_city'] = $guest_info['city'] ?? '';
        $booking['guest_country'] = $guest_info['country'] ?? '';
        $booking['special_requests'] = $guest_info['special_requests'] ?? '';
    }
    
    return $booking;
}

// Function to get bookings with filters
function getBookings($conn) {
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $offset = ($page - 1) * $limit;
    
    // Build WHERE clause based on filters
    $whereClause = " WHERE 1=1 ";
    $params = [];
    $types = "";
    
    // Status filter
    if (isset($_GET['status']) && in_array($_GET['status'], ['pending', 'confirmed', 'cancelled', 'checked-in', 'checked-out'])) {
        $whereClause .= " AND status = ?";
        $params[] = $_GET['status'];
        $types .= "s";
    }
    
    // Room type filter
    if (isset($_GET['room_type']) && !empty($_GET['room_type'])) {
        $whereClause .= " AND room_id IN (SELECT id FROM rooms WHERE room_type = ?)";
        $params[] = $_GET['room_type'];
        $types .= "s";
    }
    
    // Date range filter
    if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
        $whereClause .= " AND checkin_date >= ?";
        $params[] = $_GET['start_date'];
        $types .= "s";
    }
    
    if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
        $whereClause .= " AND checkout_date <= ?";
        $params[] = $_GET['end_date'];
        $types .= "s";
    }
    
    // Search filter
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $whereClause .= " AND (guest_name LIKE ? OR guest_email LIKE ? OR booking_code LIKE ?)";
        $searchTerm = "%" . $_GET['search'] . "%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= "sss";
    }
    
    // Build ORDER BY clause
    $orderBy = " ORDER BY ";
    if (isset($_GET['sort'])) {
        switch ($_GET['sort']) {
            case 'oldest':
                $orderBy .= "created_at ASC";
                break;
            case 'checkin':
                $orderBy .= "checkin_date ASC";
                break;
            case 'total':
                $orderBy .= "total_amount DESC";
                break;
            default:
                $orderBy .= "created_at DESC";
        }
    } else {
        $orderBy .= "created_at DESC";
    }
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM bookings" . $whereClause;
    $countStmt = $conn->prepare($countSql);
    
    if (!empty($params)) {
        $countStmt->bind_param($types, ...$params);
    }
    
    $countStmt->execute();
    $totalResult = $countStmt->get_result();
    $totalRow = $totalResult->fetch_assoc();
    $total = $totalRow['total'];
    
    // Get bookings
    $sql = "SELECT b.*, r.room_number, r.room_type, r.price_per_night 
            FROM bookings b 
            LEFT JOIN rooms r ON b.room_id = r.id" . 
            $whereClause . $orderBy . " LIMIT ? OFFSET ?";
    
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    $bookings = [];
    while ($row = $result->fetch_assoc()) {
        // Format dates for better readability
        $row['checkin_date_formatted'] = date('M d, Y', strtotime($row['checkin_date']));
        $row['checkout_date_formatted'] = date('M d, Y', strtotime($row['checkout_date']));
        $row['created_at_formatted'] = date('M d, Y H:i', strtotime($row['created_at']));
        $row['total_amount_formatted'] = number_format($row['total_amount'], 2);
        
        $bookings[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $bookings,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $limit,
            'total' => $total,
            'total_pages' => ceil($total / $limit)
        ]
    ]);
}

// Function to get single booking
function getBooking($conn) {
    if (!isset($_GET['id'])) {
        throw new Exception('Booking ID is required');
    }
    
    $id = (int)$_GET['id'];
    $booking = getBookingDetails($conn, $id);
    
    if (!$booking) {
        throw new Exception('Booking not found');
    }
    
    echo json_encode(['success' => true, 'data' => $booking]);
}

// Function to create new booking (API endpoint)
function createBooking($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $requiredFields = ['guest_name', 'guest_email', 'guest_phone', 'room_id', 'checkin_date', 'checkout_date', 'nights', 'total_amount'];
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            throw new Exception("Field '$field' is required");
        }
    }
    
    // Generate unique booking code
    $booking_code = generateBookingCode($conn);
    
    $guest_name = $data['guest_name'];
    $guest_email = $data['guest_email'];
    $guest_phone = $data['guest_phone'];
    $guest_info = $data['guest_info'] ?? null;
    $room_id = (int)$data['room_id'];
    $checkin_date = $data['checkin_date'];
    $checkout_date = $data['checkout_date'];
    $nights = (int)$data['nights'];
    $total_amount = (float)$data['total_amount'];
    $status = $data['status'] ?? 'pending';
    $adults = $data['adults'] ?? 1;
    $children = $data['children'] ?? 0;
    
    // Check room availability
    if (!isRoomAvailable($conn, $room_id, $checkin_date, $checkout_date)) {
        throw new Exception('Room is not available for the selected dates');
    }
    
    $sql = "INSERT INTO bookings (booking_code, guest_name, guest_email, guest_phone, guest_info, room_id, checkin_date, checkout_date, nights, total_amount, status, adults, children) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssisssdsii", $booking_code, $guest_name, $guest_email, $guest_phone, $guest_info, $room_id, $checkin_date, $checkout_date, $nights, $total_amount, $status, $adults, $children);
    
    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;
        $booking = getBookingDetails($conn, $booking_id);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Booking created successfully', 
            'booking_id' => $booking_id,
            'booking_code' => $booking_code,
            'data' => $booking
        ]);
    } else {
        throw new Exception('Failed to create booking: ' . $stmt->error);
    }
}

// Function to update booking
function updateBooking($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        throw new Exception('Booking ID is required');
    }
    
    $id = (int)$data['id'];
    $fields = [];
    $params = [];
    $types = "";
    
    $updatableFields = [
        'guest_name' => 's',
        'guest_email' => 's',
        'guest_phone' => 's',
        'guest_info' => 's',
        'room_id' => 'i',
        'checkin_date' => 's',
        'checkout_date' => 's',
        'nights' => 'i',
        'total_amount' => 'd',
        'status' => 's',
        'adults' => 'i',
        'children' => 'i'
    ];
    
    foreach ($updatableFields as $field => $type) {
        if (isset($data[$field])) {
            $fields[] = "$field = ?";
            $params[] = $data[$field];
            $types .= $type;
        }
    }
    
    if (empty($fields)) {
        throw new Exception('No fields to update');
    }
    
    $params[] = $id;
    $types .= "i";
    
    $sql = "UPDATE bookings SET " . implode(", ", $fields) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Booking updated successfully']);
    } else {
        throw new Exception('Failed to update booking: ' . $stmt->error);
    }
}

// Function to delete booking
function deleteBooking($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        throw new Exception('Booking ID is required');
    }
    
    $id = (int)$data['id'];
    
    $sql = "DELETE FROM bookings WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Booking deleted successfully']);
    } else {
        throw new Exception('Failed to delete booking: ' . $stmt->error);
    }
}

// Function to update booking status
function updateBookingStatus($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id']) || !isset($data['status'])) {
        throw new Exception('Booking ID and status are required');
    }
    
    $id = (int)$data['id'];
    $status = $data['status'];
    
    if (!in_array($status, ['pending', 'confirmed', 'cancelled', 'checked-in', 'checked-out'])) {
        throw new Exception('Invalid status');
    }
    
    $sql = "UPDATE bookings SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        throw new Exception('Failed to update status: ' . $stmt->error);
    }
}

// Function to get booking statistics
function getBookingStats($conn) {
    $stats = [
        'total' => 0,
        'pending' => 0,
        'confirmed' => 0,
        'checked_in' => 0,
        'checked_out' => 0,
        'cancelled' => 0,
        'revenue' => 0
    ];
    
    // Get total count
    $sql = "SELECT COUNT(*) as total FROM bookings";
    $result = $conn->query($sql);
    $stats['total'] = $result->fetch_assoc()['total'];
    
    // Get counts by status
    $statuses = ['pending', 'confirmed', 'checked-in', 'checked-out', 'cancelled'];
    foreach ($statuses as $status) {
        $sql = "SELECT COUNT(*) as count FROM bookings WHERE status = '$status'";
        $result = $conn->query($sql);
        $key = str_replace('-', '_', $status);
        $stats[$key] = $result->fetch_assoc()['count'];
    }
    
    // Get total revenue from confirmed and completed bookings
    $sql = "SELECT SUM(total_amount) as revenue FROM bookings WHERE status IN ('confirmed', 'checked-in', 'checked-out')";
    $result = $conn->query($sql);
    $stats['revenue'] = number_format($result->fetch_assoc()['revenue'] ?? 0, 2);
    
    echo json_encode(['success' => true, 'data' => $stats]);
}

// Function to check room availability
function checkRoomAvailability($conn) {
    if (!isset($_GET['room_id']) || !isset($_GET['checkin_date']) || !isset($_GET['checkout_date'])) {
        throw new Exception('Room ID, check-in date, and check-out date are required');
    }
    
    $room_id = (int)$_GET['room_id'];
    $checkin_date = $_GET['checkin_date'];
    $checkout_date = $_GET['checkout_date'];
    
    $available = isRoomAvailable($conn, $room_id, $checkin_date, $checkout_date);
    
    echo json_encode([
        'success' => true,
        'available' => $available,
        'message' => $available ? 'Room is available' : 'Room is not available for the selected dates'
    ]);
}

// Helper function to check room availability
function isRoomAvailable($conn, $room_id, $checkin_date, $checkout_date) {
    $sql = "SELECT COUNT(*) as overlapping_bookings 
            FROM bookings 
            WHERE room_id = ? 
            AND status NOT IN ('cancelled')
            AND (
                (checkin_date <= ? AND checkout_date > ?) OR
                (checkin_date < ? AND checkout_date >= ?) OR
                (checkin_date >= ? AND checkout_date <= ?)
            )";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssss", $room_id, $checkout_date, $checkin_date, $checkout_date, $checkin_date, $checkin_date, $checkout_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row['overlapping_bookings'] == 0;
}

// Helper function to generate unique booking code
function generateBookingCode($conn) {
    $prefix = 'BK';
    $unique = false;
    $code = '';
    
    while (!$unique) {
        $random = strtoupper(substr(md5(uniqid()), 0, 6));
        $code = $prefix . $random;
        
        // Check if code already exists
        $check_sql = "SELECT COUNT(*) as count FROM bookings WHERE booking_code = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $code);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        $check_row = $check_result->fetch_assoc();
        
        if ($check_row['count'] == 0) {
            $unique = true;
        }
    }
    
    return $code;
}