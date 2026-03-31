<?php

class Logger {

    public static function log($action, $entity, $entityId = null) {
        $db = Database::connect();
        $userId = $_SESSION['user_id'] ?? null;
        $sql = "INSERT INTO audit_logs (user_id, action, entity, entity_id, created_at) 
                VALUES (:uid, :act, :ent, :eid, NOW())";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':uid' => $userId,
            ':act' => $action,
            ':ent' => $entity,
            ':eid' => $entityId
        ]);
    }
}
