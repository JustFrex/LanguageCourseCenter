<?php

class CourseController extends Controller {

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=auth&action=login');
        }
        $courseModel = new Course();
        $courses = $courseModel->all();
        $this->view('courses/index', ['courses' => $courses]);
    }

    public function create() {
        $this->requireAdmin();
        $this->view('courses/create');
    }

    public function store() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $code = $_POST['code'];
            $title = $_POST['title'];
            $level = $_POST['level'];
            $courseModel = new Course();
            if ($courseModel->findByCode($code)) {

                $this->view('courses/create', [
                    'error' => "Error: Course Code '$code' already exists!",
                    'old' => $_POST
                ]);
                return;
            }
            if ($courseModel->create($code, $title, $level)) {
                Logger::log('create', 'course', 0);
                $this->redirect('index.php?controller=course');
            } else {
                $this->view('courses/create', [
                    'error' => "Error: Could not create course (Database error).",
                    'old' => $_POST
                ]);
            }
        }
    }

    public function delete() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            if (isset($_POST['id'])) {
                $courseModel = new Course();
                $courseModel->delete($_POST['id']);
                Logger::log('delete', 'course', $_POST['id']);
            }
        }
        $this->redirect('index.php?controller=course');
    }

    public function edit() {
        $this->requireAdmin();
        if (!isset($_GET['id'])) {
            die("Course ID missing.");
        }
        $model = new Course();
        $course = $model->find($_GET['id']);
        if (!$course) {
            die("Course not found.");
        }
        $this->view('courses/edit', ['course' => $course]);
    }

    public function update() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $id = $_POST['id'];
            $code = $_POST['code'];
            $title = $_POST['title'];
            $level = $_POST['level'];
            $model = new Course();
            $model->update($id, $code, $title, $level);
            Logger::log('update', 'course', $id);
            $this->redirect('index.php?controller=course');
        }
    }
}
