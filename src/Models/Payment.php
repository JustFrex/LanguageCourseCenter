<?php

class Payment {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function all() {
        $sql = "SELECT p.*, s.first_name, s.last_name, c.title as course_title 
                FROM payments p
                JOIN students s ON p.student_id = s.id
                JOIN `groups` g ON p.group_id = g.id
                JOIN courses c ON g.course_id = c.id
                ORDER BY p.paid_on DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function makePayment($studentId, $groupId, $amount) {
        try {
            $this->db->beginTransaction();
            $sql = "INSERT INTO payments (student_id, group_id, amount) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$studentId, $groupId, $amount]);
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function isPaid($studentId, $groupId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM payments WHERE student_id = :sid AND group_id = :gid");
        $stmt->execute([':sid' => $studentId, ':gid' => $groupId]);
        return $stmt->fetchColumn() > 0;
    }

    public function pay($studentId, $groupId, $amount) {
        $stmt = $this->db->prepare("INSERT INTO payments (student_id, group_id, amount, paid_on) VALUES (:sid, :gid, :amt, NOW())");
        return $stmt->execute([
                    ':sid' => $studentId,
                    ':gid' => $groupId,
                    ':amt' => $amount
        ]);
    }

    public function refund($studentId, $groupId) {
        $stmt = $this->db->prepare("DELETE FROM payments WHERE student_id = :sid AND group_id = :gid");
        return $stmt->execute([':sid' => $studentId, ':gid' => $groupId]);
    }
}
