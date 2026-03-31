<?php

require_once __DIR__ . '/../Core/Database.php';

class AuditLog {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAll() {
        $sql = "SELECT a.*, u.email as user_email 
                FROM audit_logs a 
                LEFT JOIN users u ON a.user_id = u.id 
                ORDER BY a.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public static function log($userId, $action, $entity, $entityId) {
        $db = Database::connect();
        $stmt = $db->prepare("INSERT INTO audit_logs (user_id, action, entity, entity_id, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$userId, $action, $entity, $entityId]);
    }
}
