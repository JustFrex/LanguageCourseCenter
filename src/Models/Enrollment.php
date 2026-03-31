<?php

class Enrollment {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function enroll($groupId, $studentId) {
        $stmt = $this->db->prepare("INSERT INTO enrollments (group_id, student_id) VALUES (:gid, :sid)");
        return $stmt->execute([':gid' => $groupId, ':sid' => $studentId]);
    }

    public function isEnrolled($groupId, $studentId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM enrollments WHERE group_id = :gid AND student_id = :sid");
        $stmt->execute([':gid' => $groupId, ':sid' => $studentId]);
        return $stmt->fetchColumn() > 0;
    }

    public function countByGroup($groupId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM enrollments WHERE group_id = :gid");
        $stmt->execute([':gid' => $groupId]);
        return $stmt->fetchColumn();
    }

    public function hasTimeConflict($studentId, $newGroupId) {
        $stmt = $this->db->prepare("SELECT day_of_week, start_time, end_time FROM `groups` WHERE id = ?");
        $stmt->execute([$newGroupId]);
        $newGroup = $stmt->fetch();
        if (!$newGroup)
            return false;
        $sql = "SELECT COUNT(*) as count 
                FROM enrollments e
                JOIN `groups` g ON e.group_id = g.id
                WHERE e.student_id = :sid
                AND g.day_of_week = :day
                AND (g.start_time < :end AND g.end_time > :start)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':sid' => $studentId,
            ':day' => $newGroup['day_of_week'],
            ':start' => $newGroup['start_time'],
            ':end' => $newGroup['end_time']
        ]);
        return $stmt->fetch()['count'] > 0;
    }

    public function unenroll($groupId, $studentId) {
        $stmt = $this->db->prepare("DELETE FROM enrollments WHERE group_id = :gid AND student_id = :sid");
        return $stmt->execute([':gid' => $groupId, ':sid' => $studentId]);
    }
}
