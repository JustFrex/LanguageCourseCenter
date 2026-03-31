<?php

class Report {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getWorkloadByLevel() {
        $sql = "SELECT 
                    c.level, 
                    COUNT(g.id) as group_count 
                FROM courses c 
                JOIN `groups` g ON c.id = g.course_id 
                GROUP BY c.level 
                ORDER BY group_count DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getWorkloadByLecturer() {
        $sql = "SELECT 
                    l.first_name, 
                    l.last_name, 
                    COUNT(g.id) as class_count 
                FROM lecturers l
                LEFT JOIN `groups` g ON l.id = g.teacher_id 
                GROUP BY l.id 
                ORDER BY class_count DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getLowAttendanceStudents($threshold = 80) {
        $sql = "SELECT 
                    s.first_name, 
                    s.last_name,
                    COUNT(a.id) as total_sessions,
                    SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count
                FROM students s
                JOIN enrollments e ON s.id = e.student_id  
                JOIN attendance a ON s.id = a.student_id   
                GROUP BY s.id
                HAVING COUNT(a.id) > 0
                AND (SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / COUNT(a.id) * 100) < :threshold
                ORDER BY (SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / COUNT(a.id)) ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':threshold' => $threshold]);
        return $stmt->fetchAll();
    }

    public function getUnpaidFees() {
        $sql = "SELECT 
                    s.first_name,
                    s.last_name,
                    c.title as course_title,
                    g.id as group_id,
                    e.payment_status
                FROM enrollments e
                JOIN students s ON e.student_id = s.id
                JOIN `groups` g ON e.group_id = g.id
                JOIN courses c ON g.course_id = c.id
                WHERE e.payment_status = 'unpaid'
                ORDER BY s.last_name ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getGroupOccupancy() {
        $sql = "SELECT 
                    g.id as group_id,
                    c.title as course_title,
                    c.level,
                    r.name as room_name,
                    g.capacity, 
                    COUNT(e.student_id) as enrolled_count
                FROM `groups` g
                JOIN courses c ON g.course_id = c.id
                LEFT JOIN rooms r ON g.room_id = r.id
                LEFT JOIN enrollments e ON g.id = e.group_id
                GROUP BY g.id
                ORDER BY enrolled_count DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getRoomSchedule() {
        $sql = "SELECT 
                    r.name as room_name,
                    CASE 
                        WHEN g.day_of_week = '1' THEN 'Monday'
                        WHEN g.day_of_week = '2' THEN 'Tuesday'
                        WHEN g.day_of_week = '3' THEN 'Wednesday'
                        WHEN g.day_of_week = '4' THEN 'Thursday'
                        WHEN g.day_of_week = '5' THEN 'Friday'
                        WHEN g.day_of_week = '6' THEN 'Saturday'
                        WHEN g.day_of_week = '7' THEN 'Sunday'
                        ELSE g.day_of_week -- Fallback if it's already a word
                    END as day_of_week,
                    g.start_time,
                    g.end_time,
                    c.title as course_title,
                    c.level,
                    g.id as group_id,
                    l.first_name as teacher_first,
                    l.last_name as teacher_last
                FROM rooms r
                JOIN `groups` g ON r.id = g.room_id
                JOIN courses c ON g.course_id = c.id
                LEFT JOIN lecturers l ON g.teacher_id = l.id
                ORDER BY r.name ASC, 
                         CAST(g.day_of_week AS UNSIGNED) ASC,
                         g.start_time ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getDailySchedule() {
        $sql = "SELECT
                    CASE 
                        WHEN g.day_of_week = '1' THEN 'Monday'
                        WHEN g.day_of_week = '2' THEN 'Tuesday'
                        WHEN g.day_of_week = '3' THEN 'Wednesday'
                        WHEN g.day_of_week = '4' THEN 'Thursday'
                        WHEN g.day_of_week = '5' THEN 'Friday'
                        WHEN g.day_of_week = '6' THEN 'Saturday'
                        WHEN g.day_of_week = '7' THEN 'Sunday'
                        ELSE g.day_of_week 
                    END as day_name,                   
                    g.start_time,
                    g.end_time,
                    g.id as group_id,
                    c.title as course_title,
                    c.level,
                    r.name as room_name,
                    l.first_name, 
                    l.last_name
                FROM `groups` g
                JOIN courses c ON g.course_id = c.id
                LEFT JOIN rooms r ON g.room_id = r.id
                LEFT JOIN lecturers l ON g.teacher_id = l.id
                ORDER BY CAST(g.day_of_week AS UNSIGNED) ASC, g.start_time ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getCourseRevenue() {
        $sql = "SELECT 
                    c.title,
                    c.level,
                    CASE 
                        WHEN c.level = 'A1' THEN 50
                        WHEN c.level = 'A2' THEN 55
                        WHEN c.level = 'B1' THEN 60
                        WHEN c.level = 'B2' THEN 65
                        WHEN c.level = 'C1' THEN 70
                        WHEN c.level = 'C2' THEN 75
                        ELSE 50 
                    END as price,
                    COUNT(e.student_id) as total_enrolled,
                    SUM(CASE WHEN e.payment_status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                    (
                        CASE 
                            WHEN c.level = 'A1' THEN 50
                            WHEN c.level = 'A2' THEN 55
                            WHEN c.level = 'B1' THEN 60
                            WHEN c.level = 'B2' THEN 65
                            WHEN c.level = 'C1' THEN 70
                            WHEN c.level = 'C2' THEN 75
                            ELSE 50 
                        END 
                        * SUM(CASE WHEN e.payment_status = 'paid' THEN 1 ELSE 0 END)
                    ) as total_revenue
                FROM courses c
                LEFT JOIN `groups` g ON c.id = g.course_id
                LEFT JOIN enrollments e ON g.id = e.group_id
                GROUP BY c.id
                HAVING total_enrolled > 0
                ORDER BY total_revenue DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
