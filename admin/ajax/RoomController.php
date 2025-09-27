<?php
class RoomController {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    // ✅ Create room
    public function createRoom($data) {
        $sql = "INSERT INTO rooms (room_number, room_name, capacity, building, floor, image_path, status)
                VALUES (:room_number, :room_name, :capacity, :building, :floor, :image_path, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':room_number' => $data['room_number'],
            ':room_name'   => $data['room_name'],
            ':capacity'    => $data['capacity'],
            ':building'    => $data['building'],
            ':floor'       => $data['floor'],
            ':image_path'  => $data['image_path'],
            ':status'      => $data['status']
        ]);
    }

    // ✅ Read all rooms
    public function getRooms() {
        $stmt = $this->db->query("SELECT * FROM rooms ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Read single room
    public function getRoomById($id) {
        $stmt = $this->db->prepare("SELECT * FROM rooms WHERE room_id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Update room
    public function updateRoom($id, $data) {
        $sql = "UPDATE rooms 
                SET room_number = :room_number,
                    room_name = :room_name,
                    capacity = :capacity,
                    building = :building,
                    floor = :floor,
                    image_path = :image_path,
                    status = :status,
                    updated_at = NOW()
                WHERE room_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':room_number' => $data['room_number'],
            ':room_name'   => $data['room_name'],
            ':capacity'    => $data['capacity'],
            ':building'    => $data['building'],
            ':floor'       => $data['floor'],
            ':image_path'  => $data['image_path'],
            ':status'      => $data['status'],
            ':id'          => $id
        ]);
    }

    // ✅ Delete room
    public function deleteRoom($id) {
        $stmt = $this->db->prepare("DELETE FROM rooms WHERE room_id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
