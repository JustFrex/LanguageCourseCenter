<?php

class GroupsController extends Controller {

    public function index() {
        $groupModel = new Group();
        $groups = $groupModel->all();
        $this->view('groups/index', ['groups' => $groups]);
    }

    public function create() {
        $this->requireAdmin();
        $courseModel = new Course();
        $lecturerModel = new Lecturer();
        $db = Database::connect();
        $rooms = $db->query("SELECT * FROM rooms")->fetchAll();
        $this->view('groups/create', [
            'courses' => $courseModel->all(),
            'lecturers' => $lecturerModel->all(),
            'rooms' => $rooms
        ]);
    }

    public function store() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $data = [
                'course_id' => $_POST['course_id'],
                'room_id' => $_POST['room_id'],
                'teacher_id' => $_POST['teacher_id'],
                'day_of_week' => $_POST['day_of_week'],
                'start_time' => $_POST['start_time'],
                'end_time' => $_POST['end_time'],
                'capacity' => $_POST['capacity']
            ];
            $model = new Group();
            $db = Database::connect();
            $error = null;
            if ($data['start_time'] >= $data['end_time']) {
                $error = "Error: Start time must be before End time.";
            }
            if (!$error) {
                $stmt = $db->prepare("SELECT capacity, name FROM rooms WHERE id = ?");
                $stmt->execute([$data['room_id']]);
                $room = $stmt->fetch();
                if ($room && $data['capacity'] > $room['capacity']) {
                    $error = "Error: Group capacity ({$data['capacity']}) cannot exceed Room '{$room['name']}' capacity ({$room['capacity']}).";
                }
            }
            if (!$error) {
                if (!$model->isSlotAvailable($data['room_id'], $data['teacher_id'], $data['day_of_week'], $data['start_time'], $data['end_time'])) {
                    $error = "Error: This time slot is already taken by another group (Room or Teacher busy on this day).";
                }
            }
            if ($error) {
                $courseModel = new Course();
                $lecturerModel = new Lecturer();
                $rooms = $db->query("SELECT * FROM rooms")->fetchAll();
                $this->view('groups/create', [
                    'error' => $error,
                    'courses' => $courseModel->all(),
                    'lecturers' => $lecturerModel->all(),
                    'rooms' => $rooms,
                    'old' => $data
                ]);
                return;
            }
            $model->create($data);
            Logger::log('create', 'group', 0);
            $this->redirect('index.php?controller=groups');
        }
    }

    public function enroll() {
        $this->requireAdmin();
        $groupId = $_GET['id'];
        $db = Database::connect();
        $groupModel = new Group();
        $studentModel = new Student();
        $group = $groupModel->find($groupId);
        $allStudents = $studentModel->all();
        $currentStudents = $groupModel->getStudents($groupId);
        $this->view('groups/enroll', [
            'group' => $group,
            'students' => $allStudents,
            'currentStudents' => $currentStudents
        ]);
    }

    public function storeEnrollment() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $groupId = $_POST['group_id'];
            $studentId = $_POST['student_id'];
            $enrollmentModel = new Enrollment();
            $groupModel = new Group();
            $studentModel = new Student();
            $db = Database::connect();
            $error = null;
            if ($enrollmentModel->isEnrolled($groupId, $studentId)) {
                $error = "Error: Student is already in this group.";
            } elseif ($enrollmentModel->hasTimeConflict($studentId, $groupId)) {
                $error = "Error: Student has another class at this time!";
            } else {
                $group = $db->query("SELECT capacity FROM `groups` WHERE id=$groupId")->fetch();
                $currentCount = $enrollmentModel->countByGroup($groupId);
                if ($currentCount >= $group['capacity']) {
                    $error = "Error: This group is full! (Capacity: {$group['capacity']})";
                }
            }
            if ($error) {
                $groupInfo = $groupModel->find($groupId);
                $allStudents = $studentModel->all();
                $currentStudents = $groupModel->getStudents($groupId);
                $this->view('groups/enroll', [
                    'group' => $groupInfo,
                    'students' => $allStudents,
                    'currentStudents' => $currentStudents,
                    'error' => $error
                ]);
                return;
            }
            $enrollmentModel->enroll($groupId, $studentId);
            Logger::log('enroll_student', 'group', $groupId);
            $this->redirect("index.php?controller=groups&action=enroll&id=$groupId");
        }
    }

    public function join() {
        $groupId = $_GET['id'];
        $userEmail = $_SESSION['email'];
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM students WHERE email = :email");
        $stmt->execute([':email' => $userEmail]);
        $student = $stmt->fetch();
        $group = $db->query("SELECT * FROM `groups` WHERE id=$groupId")->fetch();
        $this->view('groups/join', [
            'group' => $group,
            'student' => $student,
            'email' => $userEmail
        ]);
    }

    public function storeSelfEnrollment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $groupId = $_POST['group_id'];
            $email = $_SESSION['email'];
            $db = Database::connect();
            $studentModel = new Student();
            $enrollmentModel = new Enrollment();
            $stmt = $db->prepare("SELECT id FROM students WHERE email = ?");
            $stmt->execute([$email]);
            $studentId = $stmt->fetchColumn();
            if (!$studentId && isset($_POST['first_name'])) {
                $phone = $_POST['phone'];
                if (!preg_match('/^[0-9]{10}$/', $phone)) {
                    $group = $db->query("SELECT * FROM `groups` WHERE id=$groupId")->fetch();
                    $this->view('groups/join', [
                        'group' => $group,
                        'student' => null,
                        'email' => $email,
                        'error' => "Error: Phone number must be exactly 10 digits."
                    ]);
                    return;
                }
                $studentModel->create($_POST['first_name'], $_POST['last_name'], $email, $phone);
                $studentId = $db->lastInsertId();
            }
            $group = $db->query("SELECT * FROM `groups` WHERE id=$groupId")->fetch();
            $student = $studentModel->find($studentId);
            $currentCount = $enrollmentModel->countByGroup($groupId);
            if ($currentCount >= $group['capacity']) {
                $groupModel = new Group();
                $candidates = $groupModel->getByCourse($group['course_id']);
                $alternatives = [];
                foreach ($candidates as $cand) {
                    if ($cand['id'] == $groupId)
                        continue;
                    $candCount = $enrollmentModel->countByGroup($cand['id']);
                    if ($candCount >= $cand['capacity'])
                        continue;
                    if ($enrollmentModel->hasTimeConflict($studentId, $cand['id']))
                        continue;
                    $cand['available_seats'] = $cand['capacity'] - $candCount;
                    $alternatives[] = $cand;
                }
                $this->view('groups/join', [
                    'group' => $group,
                    'student' => $student,
                    'email' => $email,
                    'error' => "Sorry, this group is full! ($currentCount / {$group['capacity']})",
                    'alternatives' => $alternatives
                ]);
                return;
            }
            if ($enrollmentModel->hasTimeConflict($studentId, $groupId)) {
                $this->view('groups/join', [
                    'group' => $group,
                    'student' => $student,
                    'email' => $email,
                    'error' => "You cannot join this class. It overlaps with another class in your schedule."
                ]);
                return;
            }
            if ($enrollmentModel->isEnrolled($groupId, $studentId)) {
                $this->view('groups/join', [
                    'group' => $group,
                    'student' => $student,
                    'email' => $email,
                    'error' => "You are already a member of this group."
                ]);
                return;
            }
            $enrollmentModel->enroll($groupId, $studentId);
            Logger::log('self_enroll', 'group', $groupId);
            $this->redirect('index.php?controller=groups&action=mySchedule');
        }
    }

    public function mySchedule() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
            die("Access Denied: Students only.");
        }
        $email = $_SESSION['email'];
        $db = Database::connect();
        $stmt = $db->prepare("SELECT id FROM students WHERE email = ?");
        $stmt->execute([$email]);
        $studentId = $stmt->fetchColumn();
        $groups = [];
        if ($studentId) {
            $groupModel = new Group();
            $paymentModel = new Payment();
            $courseModel = new Course();
            $rawGroups = $groupModel->getForStudent($studentId);
            foreach ($rawGroups as $g) {
                $price = $courseModel->getPrice($g['level']);
                $isPaid = $paymentModel->isPaid($studentId, $g['id']);
                $g['price'] = $price;
                $g['is_paid'] = $isPaid;
                $groups[] = $g;
            }
        }
        $this->view('groups/mySchedule', ['groups' => $groups]);
    }

    public function payNow() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student')
            die("Access denied");
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $groupId = $_POST['group_id'];
            $amount = $_POST['amount'];
            $email = $_SESSION['email'];
            $db = Database::connect();
            $stmt = $db->prepare("SELECT id FROM students WHERE email = ?");
            $stmt->execute([$email]);
            $studentId = $stmt->fetchColumn();
            $paymentModel = new Payment();
            $paymentModel->pay($studentId, $groupId, $amount);
            $this->redirect('index.php?controller=groups&action=mySchedule');
        }
    }

    public function edit() {
        $this->requireAdmin();
        if (!isset($_GET['id']))
            die("ID missing.");
        $groupModel = new Group();
        $group = $groupModel->find($_GET['id']);
        if (!$group)
            die("Group not found.");
        $courseModel = new Course();
        $lecturerModel = new Lecturer();
        $db = Database::connect();
        $rooms = $db->query("SELECT * FROM rooms")->fetchAll();
        $this->view('groups/edit', [
            'group' => $group,
            'courses' => $courseModel->all(),
            'lecturers' => $lecturerModel->all(),
            'rooms' => $rooms
        ]);
    }

    public function update() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $id = $_POST['id'];
            $data = [
                'course_id' => $_POST['course_id'],
                'room_id' => $_POST['room_id'],
                'teacher_id' => $_POST['teacher_id'],
                'day_of_week' => $_POST['day_of_week'], // New
                'start_time' => $_POST['start_time'], // New
                'end_time' => $_POST['end_time'], // New
                'capacity' => $_POST['capacity']
            ];
            $groupModel = new Group();
            $db = Database::connect();
            $error = null;
            if ($data['start_time'] >= $data['end_time']) {
                $error = "Error: Start time must be before End time.";
            }
            if (!$error) {
                $stmt = $db->prepare("SELECT capacity, name FROM rooms WHERE id = ?");
                $stmt->execute([$data['room_id']]);
                $room = $stmt->fetch();
                if ($room && $data['capacity'] > $room['capacity']) {
                    $error = "Error: Group capacity ({$data['capacity']}) cannot exceed Room '{$room['name']}' capacity ({$room['capacity']}).";
                }
            }
            if (!$error) {
                if (!$groupModel->isSlotAvailable($data['room_id'], $data['teacher_id'], $data['day_of_week'], $data['start_time'], $data['end_time'], $id)) {
                    $error = "Error: This time slot is taken by another group (Room or Teacher overlap)!";
                }
            }
            if ($error) {
                $courseModel = new Course();
                $lecturerModel = new Lecturer();
                $rooms = $db->query("SELECT * FROM rooms")->fetchAll();
                $data['id'] = $id;
                $this->view('groups/edit', [
                    'group' => $data,
                    'courses' => $courseModel->all(),
                    'lecturers' => $lecturerModel->all(),
                    'rooms' => $rooms,
                    'error' => $error
                ]);
                return;
            }
            $groupModel->update($id, $data);
            Logger::log('update', 'group', $id);
            $this->redirect('index.php?controller=groups');
        }
    }

    public function removeStudent() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $groupId = $_POST['group_id'];
            $studentId = $_POST['student_id'];
            $enrollmentModel = new Enrollment();
            $enrollmentModel->unenroll($groupId, $studentId);
            Logger::log('unenroll', 'group', $groupId);
            $this->redirect("index.php?controller=groups&action=enroll&id=$groupId");
        }
    }

    public function delete() {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $id = $_POST['id'];
            $model = new Group();
            $model->delete($id);
            Logger::log('delete', 'group', $id);
            $this->redirect('index.php?controller=groups');
        }
    }
}
