<?php

class LecturerController extends Controller {

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=auth&action=login');
        }
        $model = new Lecturer();
        $lecturers = $model->all();
        $this->view('lecturers/index', ['lecturers' => $lecturers]);
    }

    public function create() {
        $this->requireAdmin();
        $this->view('lecturers/create');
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
            $db = Database::connect();
            $error = null;
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Error: Invalid email format.";
            }
            if (!$error) {
                $stmt = $db->prepare("SELECT COUNT(*) FROM lecturers WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetchColumn() > 0) {
                    $error = "Error: This email is already registered to another Lecturer.";
                }
            }
            if (!$error) {
                $stmt = $db->prepare("SELECT COUNT(*) FROM students WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetchColumn() > 0) {
                    $error = "Error: This email is already registered to a Student.";
                }
            }
            if ($error) {
                $this->view('lecturers/create', [
                    'error' => $error,
                    'old' => $_POST
                ]);
                return;
            }
            $model = new Lecturer();
            $model->create($first, $last, $email);
            Logger::log('create', 'lecturer', 0);
            $this->redirect('index.php?controller=lecturer');
        }
    }

    public function edit() {
        $this->requireAdmin();
        if (!isset($_GET['id']))
            die("ID missing.");
        $model = new Lecturer();
        $lecturer = $model->find($_GET['id']);
        if (!$lecturer)
            die("Lecturer not found.");
        $this->view('lecturers/edit', ['lecturer' => $lecturer]);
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
            $db = Database::connect();
            $error = null;
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Error: Invalid email format.";
            }
            if (!$error) {
                $stmt = $db->prepare("SELECT COUNT(*) FROM students WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetchColumn() > 0) {
                    $error = "Error: This email is already used by a Student.";
                }
                if (!$error) {
                    $stmt = $db->prepare("SELECT COUNT(*) FROM lecturers WHERE email = ? AND id != ?");
                    $stmt->execute([$email, $id]);
                    if ($stmt->fetchColumn() > 0) {
                        $error = "Error: This email is already used by another Lecturer.";
                    }
                }
            }
            if ($error) {
                $lecturerData = [
                    'id' => $id, 'first_name' => $first, 'last_name' => $last, 'email' => $email
                ];
                $this->view('lecturers/edit', [
                    'lecturer' => $lecturerData,
                    'error' => $error
                ]);
                return;
            }
            $model = new Lecturer();
            $model->update($id, $first, $last, $email);
            Logger::log('update', 'lecturer', $id);
            $this->redirect('index.php?controller=lecturer');
        }
    }

    public function delete() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            if (isset($_POST['id'])) {
                $model = new Lecturer();
                $model->delete($_POST['id']);
                Logger::log('delete', 'lecturer', $_POST['id']);
            }
        }
        $this->redirect('index.php?controller=lecturer');
    }
}
