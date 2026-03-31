<?php

class Lecturer {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function all() {
        $stmt = $this->db->query("SELECT * FROM lecturers ORDER BY last_name ASC");
        return $stmt->fetchAll();
    }

    public function create($firstName, $lastName, $email) {
        $sql = "INSERT INTO lecturers (first_name, last_name, email) VALUES (:fn, :ln, :email)";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute([
                        ':fn' => $firstName,
                        ':ln' => $lastName,
                        ':email' => $email
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000)
                return false;
            throw $e;
        }
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM lecturers WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function update($id, $first, $last, $email) {
        $sql = "UPDATE lecturers SET first_name = :fn, last_name = :ln, email = :email WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute([
                        ':fn' => $first,
                        ':ln' => $last,
                        ':email' => $email,
                        ':id' => $id
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000)
                return false;
            throw $e;
        }
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM lecturers WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
