<?php

class Group {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function all() {
        $sql = "SELECT g.*, c.title as course_title, c.level, 
                l.last_name as teacher_name, r.name as room_name 
                FROM `groups` g
                JOIN courses c ON g.course_id = c.id
                JOIN lecturers l ON g.teacher_id = l.id
                JOIN rooms r ON g.room_id = r.id
                ORDER BY g.day_of_week ASC, g.start_time ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function isSlotAvailable($roomId, $teacherId, $day, $startTime, $endTime, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM `groups` 
                WHERE day_of_week = :day
                AND (
                    (room_id = :rid) OR (teacher_id = :tid)
                )
                AND (start_time < :end AND end_time > :start)";
        $params = [
            ':day' => $day,
            ':rid' => $roomId,
            ':tid' => $teacherId,
            ':start' => $startTime,
            ':end' => $endTime
        ];
        if ($excludeId) {
            $sql .= " AND id != :eid";
            $params[':eid'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() == 0;
    }

    public function create($data) {
        $sql = "INSERT INTO `groups` (course_id, room_id, teacher_id, day_of_week, start_time, end_time, capacity) 
                VALUES (:cid, :rid, :tid, :day, :start, :end, :cap)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
                    ':cid' => $data['course_id'],
                    ':rid' => $data['room_id'],
                    ':tid' => $data['teacher_id'],
                    ':day' => $data['day_of_week'],
                    ':start' => $data['start_time'],
                    ':end' => $data['end_time'],
                    ':cap' => $data['capacity']
        ]);
    }

    public function getForStudent($studentId) {
        $sql = "SELECT g.*, c.title as course_name, c.level, r.name as room_name 
                FROM `groups` g
                JOIN enrollments e ON g.id = e.group_id
                JOIN courses c ON g.course_id = c.id
                JOIN rooms r ON g.room_id = r.id
                WHERE e.student_id = :sid
                ORDER BY g.day_of_week ASC, g.start_time ASC";      
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':sid' => $studentId]);
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM `groups` WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function update($id, $data) {
        $sql = "UPDATE `groups` SET 
                course_id = :cid, 
                room_id = :rid, 
                teacher_id = :tid, 
                day_of_week = :day, 
                start_time = :start, 
                end_time = :end, 
                capacity = :cap
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
                    ':id' => $id,
                    ':cid' => $data['course_id'],
                    ':rid' => $data['room_id'],
                    ':tid' => $data['teacher_id'],
                    ':day' => $data['day_of_week'],
                    ':start' => $data['start_time'],
                    ':end' => $data['end_time'],
                    ':cap' => $data['capacity']
        ]);
    }

    public function getByCourse($courseId) {
        $sql = "SELECT g.*, l.last_name as teacher_name, r.name as room_name 
                FROM `groups` g
                JOIN lecturers l ON g.teacher_id = l.id
                JOIN rooms r ON g.room_id = r.id
                WHERE g.course_id = :cid
                ORDER BY g.day_of_week ASC, g.start_time ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':cid' => $courseId]);
        return $stmt->fetchAll();
    }

    public function getStudents($groupId) {
        $sql = "SELECT s.* FROM students s
                JOIN enrollments e ON s.id = e.student_id
                WHERE e.group_id = :gid
                ORDER BY s.last_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':gid' => $groupId]);
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM `groups` WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
