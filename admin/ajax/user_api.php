<?php
header('Content-Type: application/json');
session_start();
require_once 'config.php';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode([
        "draw" => intval($_GET['draw']),
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
        "error" => "DB Connection failed: " . $e->getMessage()
    ]);
    exit;
}

// --- Handle Delete User ---
if (isset($_POST['delete']) && isset($_POST['id'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_POST['id']]);
    echo json_encode(["success" => true, "message" => "User deleted"]);
    exit;
}

// --- Handle Add/Edit User ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['delete'])) {
    $id       = $_POST['id'] ?? null;
    $name     = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = $_POST['role'] ?? 'receptionist';
    $status   = $_POST['status'] ?? 'active';

    if (empty($name) || empty($username) || empty($email)) {
        echo json_encode(["success" => false, "message" => "Name, Username, Email are required"]);
        exit;
    }

    // Check for duplicates
    if ($id) {
        $check = $pdo->prepare("SELECT id FROM users WHERE (username=? OR email=?) AND id != ?");
        $check->execute([$username, $email, $id]);
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $check->execute([$username, $email]);
    }
    if ($check->rowCount() > 0) {
        echo json_encode(["success" => false, "message" => "Username or Email already exists"]);
        exit;
    }

    // Avatar
    $avatar = $_POST['current_avatar'] ?? 'default.png';
    if (!empty($_FILES['avatar']['name'])) {
        $uploadDir = "uploads/avatars/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES["avatar"]["name"]);
        $targetFile = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $targetFile)) {
            $avatar = $fileName;
        }
    }

    // Hash password if provided
    if (!empty($password)) $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    if ($id) {
        // Update
        $sql = "UPDATE users SET name=?, username=?, email=?, role=?, status=?, avatar=?";
        $params = [$name, $username, $email, $role, $status, $avatar];
        if (!empty($password)) {
            $sql .= ", password=?";
            $params[] = $hashedPassword;
        }
        $sql .= " WHERE id=?";
        $params[] = $id;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        echo json_encode(["success" => true, "message" => "User updated"]);
    } else {
        // Insert
        if (empty($password)) {
            echo json_encode(["success" => false, "message" => "Password is required"]);
            exit;
        }
        $stmt = $pdo->prepare("INSERT INTO users (name, username, email, password, role, status, avatar, created_at) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $username, $email, $hashedPassword, $role, $status, $avatar]);
        echo json_encode(["success" => true, "message" => "User added successfully"]);
    }
    exit;
}

// --- Fetch Users for DataTables ---
$draw   = intval($_GET['draw'] ?? 1);
$start  = intval($_GET['start'] ?? 0);
$length = intval($_GET['length'] ?? 10);
$search = $_GET['search']['value'] ?? '';

$where = '';
$params = [];
if (!empty($search)) {
    $where = "WHERE name LIKE ? OR username LIKE ? OR email LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}

// Total records
$totalStmt = $pdo->query("SELECT COUNT(*) FROM users");
$totalRecords = $totalStmt->fetchColumn();

// Total filtered
$filteredStmt = $pdo->prepare("SELECT COUNT(*) FROM users $where");
$filteredStmt->execute($params);
$totalFiltered = $filteredStmt->fetchColumn();

// Fetch data
$sql = "SELECT * FROM users $where ORDER BY created_at DESC LIMIT $length OFFSET $start";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare data
$data = [];
foreach ($users as $u) {
    $data[] = [
        "id" => $u['id'],
        "name" => $u['name'],
        "username" => $u['username'],
        "email" => $u['email'],
        "role" => $u['role'],
        "status" => $u['status'],
        "avatar" => !empty($u['avatar']) ? "/admin/ajax/uploads/avatars/".$u['avatar'] : "uploads/avatars/default.png",
        "created_at" => date("Y-m-d H:i", strtotime($u['created_at']))
    ];
}

echo json_encode([
    "draw" => $draw,
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
]);
