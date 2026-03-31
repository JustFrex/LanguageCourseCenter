<?php

class RoomController extends Controller {

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=auth&action=login');
        }
        $roomModel = new Room();
        $rooms = $roomModel->all();
        $this->view('rooms/index', ['rooms' => $rooms]);
    }

    public function create() {
        $this->requireAdmin();
        $this->view('rooms/create');
    }

    public function store() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $name = $_POST['name'];
            $capacity = (int) $_POST['capacity'];
            $roomModel = new Room();
            if ($roomModel->create($name, $capacity)) {
                Logger::log('create', 'room', 0);
                $this->redirect('index.php?controller=room');
            } else {
                $this->view('rooms/create', [
                    'error' => "Error: Could not create room (Name might be duplicate).",
                    'old' => $_POST
                ]);
            }
        }
    }

    public function edit() {
        $this->requireAdmin();
        if (!isset($_GET['id'])) {
            die("Room ID missing.");
        }
        $roomModel = new Room();
        $room = $roomModel->find($_GET['id']);
        if (!$room) {
            die("Room not found.");
        }
        $this->view('rooms/edit', ['room' => $room]);
    }

    public function update() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $id = $_POST['id'];
            $name = $_POST['name'];
            $capacity = (int) $_POST['capacity'];
            $roomModel = new Room();
            $roomModel->update($id, $name, $capacity);
            Logger::log('update', 'room', $id);
            $this->redirect('index.php?controller=room');
        }
    }

    public function delete() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            if (isset($_POST['id'])) {
                $roomModel = new Room();
                $roomModel->delete($_POST['id']);
                Logger::log('delete', 'room', $_POST['id']);
            }
        }
        $this->redirect('index.php?controller=room');
    }
}
