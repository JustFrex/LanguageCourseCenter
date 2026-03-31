<?php

class Student {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function all() {
        return $this->db->query("SELECT * FROM students ORDER BY last_name ASC")->fetchAll();
    }

    public function create($first, $last, $email, $phone) {
        $sql = "INSERT INTO students (first_name, last_name, email, phone) 
                VALUES (:fn, :ln, :email, :phone)";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute([
                        ':fn' => $first,
                        ':ln' => $last,
                        ':email' => $email,
                        ':phone' => $phone
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000)
                return false;
            throw $e;
        }
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function update($id, $firstName, $lastName, $email, $phone) {
        $sql = "UPDATE students SET first_name = :fn, last_name = :ln, email = :email, phone = :phone WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute([
                        ':fn' => $firstName,
                        ':ln' => $lastName,
                        ':email' => $email,
                        ':phone' => $phone,
                        ':id' => $id
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000)
                return false;
            throw $e;
        }
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
