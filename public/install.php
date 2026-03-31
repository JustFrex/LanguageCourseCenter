<?php

$config = require __DIR__ . '/../config/db.php';
try {
    $dsn = "mysql:host={$config['host']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "<h2>Course Center - System Installation</h2>";
    $dbname = $config['dbname'];
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;");
    echo "Database `$dbname` created or already exists.<br>";
    $pdo->exec("USE `$dbname` ");
    $sql = "
    SET FOREIGN_KEY_CHECKS = 0;
    CREATE TABLE IF NOT EXISTS `courses` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `code` varchar(20) NOT NULL,
      `title` varchar(255) NOT NULL,
      `level` varchar(10) NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `code` (`code`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS `lecturers` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `first_name` varchar(100) NOT NULL,
      `last_name` varchar(100) NOT NULL,
      `email` varchar(255) NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS `rooms` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `name` varchar(50) NOT NULL,
      `capacity` int(11) NOT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS `students` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `first_name` varchar(100) NOT NULL,
      `last_name` varchar(100) NOT NULL,
      `email` varchar(255) NOT NULL,
      `phone` varchar(50) DEFAULT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS `users` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `email` varchar(255) NOT NULL,
      `password_hash` varchar(255) NOT NULL,
      `role` enum('admin','student','teacher') DEFAULT 'student',
      `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
      PRIMARY KEY (`id`),
      UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS `groups` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `course_id` int(11) NOT NULL,
      `room_id` int(11) NOT NULL,
      `teacher_id` int(11) NOT NULL,
      `day_of_week` tinyint(4) NOT NULL,
      `start_time` time NOT NULL,
      `end_time` time NOT NULL,
      `capacity` int(11) NOT NULL,
      PRIMARY KEY (`id`),
      FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
      FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
      FOREIGN KEY (`teacher_id`) REFERENCES `lecturers` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS `enrollments` (
      `group_id` int(11) NOT NULL,
      `student_id` int(11) NOT NULL,
      `enrolled_on` datetime DEFAULT current_timestamp(),
      `payment_status` enum('paid','unpaid') NOT NULL DEFAULT 'unpaid',
      PRIMARY KEY (`group_id`,`student_id`),
      FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
      FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS `attendance` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `group_id` int(11) NOT NULL,
      `session_date` date NOT NULL,
      `student_id` int(11) NOT NULL,
      `status` enum('present','absent') NOT NULL DEFAULT 'absent',
      PRIMARY KEY (`id`),
      UNIQUE KEY `idx_group_student_date` (`group_id`,`student_id`,`session_date`),
      FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
      FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS `payments` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `student_id` int(11) NOT NULL,
      `group_id` int(11) NOT NULL,
      `amount` decimal(10,2) NOT NULL,
      `paid_on` datetime DEFAULT current_timestamp(),
      PRIMARY KEY (`id`),
      FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
      FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE IF NOT EXISTS `audit_logs` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `user_id` int(11) DEFAULT NULL,
      `action` varchar(50) NOT NULL,
      `entity` varchar(50) NOT NULL,
      `entity_id` int(11) DEFAULT NULL,
      `created_at` datetime DEFAULT current_timestamp(),
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    SET FOREIGN_KEY_CHECKS = 1;
    ";
    $pdo->exec($sql);
    echo "Tables and Relationships created successfully.<br>";
    $pdo->exec("DROP TRIGGER IF EXISTS auto_mark_paid");
    $pdo->exec("CREATE TRIGGER `auto_mark_paid` AFTER INSERT ON `payments` FOR EACH ROW 
                UPDATE enrollments SET payment_status = 'paid' 
                WHERE student_id = NEW.student_id AND group_id = NEW.group_id");
    echo "Database triggers initialized.<br>";
    echo "<br><p style='color:green;'><b>Installation Complete!</b> You can now run the <a href='seed.php'>Seeder</a> to add data.</p>";
} catch (PDOException $e) {
    die("Error during installation: " . $e->getMessage());
}

