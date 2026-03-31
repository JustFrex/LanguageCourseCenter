<?php

class StudentController extends Controller {

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=auth&action=login');
        }
        $model = new Student();
        $this->view('students/index', ['students' => $model->all()]);
    }

    public function create() {
        $this->view('students/create');
    }

    public function edit() {
        $this->requireAdmin();
        if (!isset($_GET['id']))
            die("ID missing.");
        $model = new Student();
        $student = $model->find($_GET['id']);
        if (!$student)
            die("Student not found.");
        $this->view('students/edit', ['student' => $student]);
    }

    public function update() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $id = $_POST['id'];
            $first = $_POST['first_name'];
            $last = $_POST['last_name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $db = Database::connect();
            $error = null;
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Error: Invalid email format (e.g., name@example.com).";
            } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
                $error = "Error: Phone number must be exactly 10 digits.";
            }
            if (!$error) {
                $stmt = $db->prepare("SELECT COUNT(*) FROM lecturers WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetchColumn() > 0) {
                    $error = "Error: This email is already used by a Lecturer.";
                }
                if (!$error) {
                    $stmt = $db->prepare("SELECT COUNT(*) FROM students WHERE email = ? AND id != ?");
                    $stmt->execute([$email, $id]);
                    if ($stmt->fetchColumn() > 0) {
                        $error = "Error: This email is already used by another Student.";
                    }
                }
            }
            if ($error) {
                $studentData = [
                    'id' => $id, 'first_name' => $first, 'last_name' => $last, 'email' => $email, 'phone' => $phone
                ];
                $this->view('students/edit', [
                    'student' => $studentData,
                    'error' => $error
                ]);
                return;
            }
            $model = new Student();
            $model->update($id, $first, $last, $email, $phone);
            Logger::log('update', 'student', $id);
            $this->redirect('index.php?controller=student');
        }
    }

    public function store() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $first = $_POST['first_name'];
            $last = $_POST['last_name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $db = Database::connect();
            $error = null;
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Error: Invalid email format.";
            } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
                $error = "Error: Phone number must be exactly 10 digits.";
            }
            if (!$error) {
                $stmt = $db->prepare("SELECT COUNT(*) FROM students WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetchColumn() > 0)
                    $error = "Error: Email already used by another Student.";
                $stmt = $db->prepare("SELECT COUNT(*) FROM lecturers WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetchColumn() > 0)
                    $error = "Error: Email already used by a Lecturer.";
            }
            if ($error) {
                $this->view('students/create', [
                    'error' => $error,
                    'old' => $_POST
                ]);
                return;
            }
            $model = new Student();
            $model->create($first, $last, $email, $phone);
            Logger::log('create', 'student', 0);
            $this->redirect('index.php?controller=student');
        }
    }

    public function delete() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid or missing CSRF Token.");
            }
            $id = $_POST['id'];
            $model = new Student();
            if ($model->delete($id)) {
                Logger::log('delete', 'student', $id);
            }
        }
        $this->redirect('index.php?controller=student');
    }
}
