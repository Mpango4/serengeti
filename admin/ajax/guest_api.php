<?php
header('Content-Type: application/json');
require_once 'config.php'; // make sure $pdo exists

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ------------------- FETCH ALL GUESTS -------------------
if ($action === 'fetch') {
    try {
        $stmt = $pdo->query("
            SELECT g.*, r.room_number, r.room_type
            FROM guests g
            LEFT JOIN rooms r ON g.room_id = r.id
            ORDER BY g.created_at DESC
        ");
        $guests = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Decode preferences for each guest
        foreach ($guests as &$guest) {
            $guest['preferences'] = $guest['preferences'] ? json_decode($guest['preferences']) : [];
        }

        echo json_encode(['success' => true, 'data' => $guests]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ------------------- GET SINGLE GUEST -------------------
if ($action === 'get') {
    try {
        $stmt = $pdo->prepare("SELECT * FROM guests WHERE id = :id");
        $stmt->execute([':id' => $_GET['id']]);
        $guest = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($guest) {
            $guest['preferences'] = $guest['preferences'] ? json_decode($guest['preferences']) : [];
            echo json_encode(['success' => true, 'data' => $guest]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Guest not found']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ------------------- CREATE GUEST -------------------
if ($action === 'create') {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO guests
            (first_name, last_name, email, phone, country, id_type, id_number, address, loyalty_tier, preferences, notes, status, room_id)
            VALUES (:first_name, :last_name, :email, :phone, :country, :id_type, :id_number, :address, :loyalty_tier, :preferences, :notes, :status, :room_id)
        ");

        $preferences = isset($_POST['preferences']) ? json_encode($_POST['preferences']) : null;

        $stmt->execute([
            ':first_name'   => $_POST['first_name'] ?? '',
            ':last_name'    => $_POST['last_name'] ?? '',
            ':email'        => $_POST['email'] ?? '',
            ':phone'        => $_POST['phone'] ?? '',
            ':country'      => $_POST['country'] ?? 'United States',
            ':id_type'      => $_POST['id_type'] ?? 'Passport',
            ':id_number'    => $_POST['id_number'] ?? '',
            ':address'      => $_POST['address'] ?? '',
            ':loyalty_tier' => $_POST['loyalty_tier'] ?? 'Standard',
            ':preferences'  => $preferences,
            ':notes'        => $_POST['notes'] ?? '',
            ':status'       => $_POST['status'] ?? 'upcoming',
            ':room_id'      => $_POST['room_id'] ?: null
        ]);

        echo json_encode(['success' => true, 'message' => 'Guest created successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ------------------- UPDATE GUEST -------------------
if ($action === 'update') {
    try {
        $stmt = $pdo->prepare("
            UPDATE guests SET
                first_name = :first_name,
                last_name = :last_name,
                email = :email,
                phone = :phone,
                country = :country,
                id_type = :id_type,
                id_number = :id_number,
                address = :address,
                loyalty_tier = :loyalty_tier,
                preferences = :preferences,
                notes = :notes,
                status = :status,
                room_id = :room_id,
                updated_at = NOW()
            WHERE id = :id
        ");

        $preferences = isset($_POST['preferences']) ? json_encode($_POST['preferences']) : null;

        $stmt->execute([
            ':first_name'   => $_POST['first_name'] ?? '',
            ':last_name'    => $_POST['last_name'] ?? '',
            ':email'        => $_POST['email'] ?? '',
            ':phone'        => $_POST['phone'] ?? '',
            ':country'      => $_POST['country'] ?? 'United States',
            ':id_type'      => $_POST['id_type'] ?? 'Passport',
            ':id_number'    => $_POST['id_number'] ?? '',
            ':address'      => $_POST['address'] ?? '',
            ':loyalty_tier' => $_POST['loyalty_tier'] ?? 'Standard',
            ':preferences'  => $preferences,
            ':notes'        => $_POST['notes'] ?? '',
            ':status'       => $_POST['status'] ?? 'upcoming',
            ':room_id'      => $_POST['room_id'] ?: null,
            ':id'           => $_POST['id']
        ]);

        echo json_encode(['success' => true, 'message' => 'Guest updated successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}



// ------------------- DELETE GUEST -------------------
if ($action === 'delete') {
    try {
        $stmt = $pdo->prepare("DELETE FROM guests WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        echo json_encode(['success' => true, 'message' => 'Guest deleted successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ------------------- INVALID ACTION -------------------
echo json_encode(['success' => false, 'message' => 'Invalid action']);
exit;
