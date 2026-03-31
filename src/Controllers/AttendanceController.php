<?php

class AttendanceController extends Controller {

    public function manage() {
        $this->requireAdmin();
        if (!isset($_GET['group_id']))
            die("Group ID missing");
        $groupId = $_GET['group_id'];
        $date = $_GET['date'] ?? date('Y-m-d');
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM `groups` WHERE id = ?");
        $stmt->execute([$groupId]);
        $group = $stmt->fetch();
        if (!$group)
            die("Group not found.");
        $isValidDay = ($group['day_of_week'] == date('N', strtotime($date)));
        $model = new Attendance();
        $students = $model->getSheet($groupId, $date);
        $this->view('attendance/manage', [
            'group' => $group,
            'students' => $students,
            'groupId' => $groupId,
            'date' => $date,
            'isValidDay' => $isValidDay
        ]);
    }

    public function store() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $groupId = $_POST['group_id'];
            $date = $_POST['date'];
            $attendanceData = $_POST['present'] ?? [];
            $model = new Attendance();
            $allStudentIds = $_POST['student_ids'];
            foreach ($allStudentIds as $sid) {
                $isPresent = in_array($sid, $attendanceData) ? 1 : 0;
                $model->mark($groupId, $sid, $date, $isPresent);
            }
            Logger::log('update_attendance', 'group', $groupId);
            $this->redirect("index.php?controller=attendance&action=manage&group_id=$groupId&date=$date");
        }
    }

    public function export() {
        $this->requireAdmin();
        if (!isset($_GET['group_id']))
            die("Group ID missing");
        $groupId = $_GET['group_id'];
        $model = new Attendance();
        $records = $model->getAllRecords($groupId);
        $filename = "attendance_group_" . $groupId . "_" . date('Y-m-d') . ".csv";
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Date', 'First Name', 'Last Name', 'Status']);
        foreach ($records as $row) {
            fputcsv($output, [$row['session_date'], $row['first_name'], $row['last_name'], ucfirst($row['status'])]);
        }
        fclose($output);
        exit();
    }

    public function save() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error");
            }
            $groupId = $_POST['group_id'];
            $date = $_POST['date'];
            $attendanceData = $_POST['attendance'] ?? [];
            $model = new Attendance();
            if ($model->saveDaily($groupId, $date, $attendanceData)) {
                $this->redirect("index.php?controller=attendance&action=manage&group_id=$groupId&date=$date");
            } else {
                die("Error: Database rejected the attendance save for this date.");
            }
        }
    }
}
