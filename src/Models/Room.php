<?php

require_once __DIR__ . '/../Core/Database.php';

class Room {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function all() {
        $stmt = $this->db->query("SELECT * FROM rooms ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function create($name, $capacity) {
        $sql = "INSERT INTO rooms (name, capacity) VALUES (:name, :capacity)";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute([
                        ':name' => $name,
                        ':capacity' => $capacity
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return false;
            }
            throw $e;
        }
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM rooms WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function update($id, $name, $capacity) {
        $sql = "UPDATE rooms SET name = :name, capacity = :capacity WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
                    ':name' => $name,
                    ':capacity' => $capacity,
                    ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM rooms WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
