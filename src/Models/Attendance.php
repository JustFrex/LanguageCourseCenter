<?php

class Attendance {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getSheet($groupId, $date) {
        $sql = "SELECT e.student_id, s.first_name, s.last_name, a.status 
                FROM enrollments e
                JOIN students s ON e.student_id = s.id 
                LEFT JOIN attendance a ON e.student_id = a.student_id 
                    AND a.group_id = e.group_id 
                    AND a.session_date = :date
                WHERE e.group_id = :gid";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':gid' => $groupId, ':date' => $date]);
        return $stmt->fetchAll();
    }

    public function saveDaily($groupId, $date, $attendanceData) {
        try {
            $this->db->beginTransaction();
            $deleteSql = "DELETE FROM attendance WHERE group_id = ? AND session_date = ?";
            $this->db->prepare($deleteSql)->execute([$groupId, $date]);
            $insertSql = "INSERT INTO attendance (group_id, student_id, session_date, status) VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($insertSql);
            foreach ($attendanceData as $studentId => $status) {
                $stmt->execute([$groupId, $studentId, $date, $status]);
            }
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Attendance Save Error: " . $e->getMessage());
            return false;
        }
    }

    public function getAllRecords($groupId) {
        $sql = "SELECT a.session_date, s.first_name, s.last_name, a.status
                FROM attendance a
                JOIN students s ON a.student_id = s.id 
                WHERE a.group_id = :gid
                ORDER BY a.session_date DESC, s.last_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':gid' => $groupId]);
        return $stmt->fetchAll();
    }
}
