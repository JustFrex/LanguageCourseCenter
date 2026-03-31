<?php

require_once __DIR__ . '/../src/Core/Database.php';

try {
    $db = Database::connect();
    echo "<h2>Language Center Seeder</h2>";
    echo "Cleaning up old records... ";
    $db->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $tables = ['attendance', 'enrollments', 'groups', 'students', 'courses', 'lecturers', 'rooms', 'users'];
    foreach ($tables as $table) {
        $db->exec("TRUNCATE TABLE `$table` ");
    }
    $db->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "Done.<br>";
    $namesM = ['Ivan', 'Georgi', 'Dimitar', 'Petar', 'Hristo', 'Stefan', 'Nikolay', 'Martin'];
    $namesF = ['Maria', 'Elena', 'Desislava', 'Petya', 'Gergana', 'Yoanna', 'Silviya', 'Monika'];
    $lastsM = ['Ivanov', 'Petrov', 'Georgiev', 'Dimitrov', 'Stoyanov', 'Nikolov', 'Kolev'];
    $lastsF = ['Ivanova', 'Petrova', 'Georgieva', 'Dimitrova', 'Stoyanova', 'Nikolova', 'Koleva'];
    $userStmt = $db->prepare("INSERT INTO users (email, password_hash, role) VALUES (?, ?, ?)");
    $lecturerStmt = $db->prepare("INSERT INTO lecturers (first_name, last_name, email) VALUES (?, ?, ?)");
    $courseStmt = $db->prepare("INSERT INTO courses (code, title, level) VALUES (?, ?, ?)");
    $roomStmt = $db->prepare("INSERT INTO rooms (name, capacity) VALUES (?, ?)");
    $studentStmt = $db->prepare("INSERT INTO students (first_name, last_name, email, phone) VALUES (?, ?, ?, ?)");
    echo "Creating Admin profile... ";
    $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
    $userStmt->execute(['admin@center.bg', $adminPass, 'admin']);
    echo "Done.<br>";
    echo "Seeding Rooms... ";
    $rooms = [
        ['Room 101', 15],
        ['Room 102', 15],
        ['Room 103', 20],
        ['Online - Zoom 1', 50]
    ];
    $roomStmt = $db->prepare("INSERT INTO rooms (name, capacity) VALUES (?, ?)");
    foreach ($rooms as $r) {
        $roomStmt->execute($r);
    }
    echo "Done.<br>";
    echo "Seeding Lecturers... ";
    $lecturerStmt = $db->prepare("INSERT INTO lecturers (first_name, last_name, email) VALUES (?, ?, ?)");
    for ($i = 0; $i < 4; $i++) {
        $isMale = rand(0, 1);
        $fn = $isMale ? $namesM[array_rand($namesM)] : $namesF[array_rand($namesF)];
        $ln = $isMale ? $lastsM[array_rand($lastsM)] : $lastsF[array_rand($lastsF)];
        $email = strtolower($fn . "." . $ln . "@center.bg");
        $lecturerStmt->execute([$fn, $ln, $email]);
        $hashedPass = password_hash('lecturer123', PASSWORD_DEFAULT);
        $userStmt->execute([$email, $hashedPass, 'admin']);
    }
    echo "Done.<br>";
    echo "Seeding Courses... ";
    $courses = [
        ['ENG-101', 'English Beginners', 'A1'],
        ['ENG-202', 'English Upper Intermediate', 'B2'],
        ['DEU-102', 'German Basics', 'A2'],
        ['FR-301', 'French Advanced', 'C1'],
        ['ESP-201', 'Spanish Intermediate', 'B1'],
        ['ENG-301', 'English Advanced', 'C1']
    ];
    $courseStmt = $db->prepare("INSERT INTO courses (code, title, level) VALUES (?, ?, ?)");
    foreach ($courses as $c) {
        $courseStmt->execute($c);
    }
    echo "Done.<br>";
    echo "Creating Schedule Groups... ";
    $courseIds = $db->query("SELECT id FROM courses")->fetchAll(PDO::FETCH_COLUMN);
    $lecturerIds = $db->query("SELECT id FROM lecturers")->fetchAll(PDO::FETCH_COLUMN);
    $rooms = $db->query("SELECT id, capacity FROM rooms")->fetchAll();
    $groupStmt = $db->prepare("INSERT INTO `groups` (course_id, teacher_id, room_id, day_of_week, start_time, end_time, capacity) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($courseIds as $index => $cId) {
        $selectedRoom = $rooms[$index % count($rooms)];
        $groupStmt->execute([
            $cId,
            $lecturerIds[$index % count($lecturerIds)],
            $selectedRoom['id'],
            ($index % 7) + 1,
            '18:30:00',
            '20:00:00',
            $selectedRoom['capacity']
        ]);
    }
    echo "Done.<br>";
    echo "Seeding Students and Enrollments... ";
    $groupIds = $db->query("SELECT id FROM `groups`")->fetchAll(PDO::FETCH_COLUMN);
    $enrollStmt = $db->prepare("INSERT INTO enrollments (student_id, group_id) VALUES (?, ?)");
    for ($i = 0; $i < 30; $i++) {
        $isMale = rand(0, 1);
        $fn = $isMale ? $namesM[array_rand($namesM)] : $namesF[array_rand($namesF)];
        $ln = $isMale ? $lastsM[array_rand($lastsM)] : $lastsF[array_rand($lastsF)];
        $email = strtolower($fn . "." . $ln . $i . "@mail.bg");
        $phone = "08" . rand(7, 9) . rand(1000000, 9999999);
        $studentStmt->execute([$fn, $ln, $email, $phone]);
        $studentId = $db->lastInsertId();
        $randomGroup = $groupIds[array_rand($groupIds)];
        $enrollStmt->execute([$studentId, $randomGroup]);
    }
    echo "Done.<br>";
    echo "<br><strong style='color:green;'>Success! Database reset and re-seeded.</strong>";
} catch (PDOException $e) {
    die("<br><strong style='color:red;'>SQL Error:</strong> " . $e->getMessage());
}