<?php

class User {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function create($first_name, $last_name, $email, $password, $role = 'student') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (email, password_hash, role) VALUES (:email, :pass, :role)";
        $stmt = $this->db->prepare($sql);
        try {
            $stmt->execute([
                ':email' => $email,
                ':pass' => $hash,
                ':role' => $role
            ]);
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return false;
            }
            throw $e;
        }
    }

    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }
}
