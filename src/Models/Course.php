<?php

class Course {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function all() {
        $stmt = $this->db->query("SELECT * FROM courses ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function create($code, $title, $level) {
        $sql = "INSERT INTO courses (code, title, level) VALUES (:code, :title, :level)";
        $stmt = $this->db->prepare($sql);

        try {
            return $stmt->execute([
                        ':code' => $code,
                        ':title' => $title,
                        ':level' => $level
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return false;
            }
            throw $e;
        }
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM courses WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function findByCode($code) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM courses WHERE code = :code");
        $stmt->execute([':code' => $code]);
        return $stmt->fetchColumn() > 0;
    }

    public function update($id, $code, $title, $level) {
        $sql = "UPDATE courses SET code = :code, title = :title, level = :level WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
                    ':code' => $code,
                    ':title' => $title,
                    ':level' => $level,
                    ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM courses WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getPrice($level) {
        $basePrice = 50;
        $levels = ['A1' => 0, 'A2' => 5, 'B1' => 10, 'B2' => 15, 'C1' => 20, 'C2' => 25];
        foreach ($levels as $key => $addedCost) {
            if (strpos($level, $key) !== false) {
                return $basePrice + $addedCost;
            }
        }
        return $basePrice;
    }
}
