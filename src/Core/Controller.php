<?php

class Controller {

    protected function view($viewPath, $data = []) {
        extract($data);
        $fullPath = __DIR__ . '/../Views/' . $viewPath . '.php';
        if (file_exists($fullPath)) {
            require $fullPath;
        } else {
            die("View file not found: " . $viewPath);
        }
    }

    protected function redirect($url) {
        header("Location: " . $url);
        exit;
    }

    protected function requireAdmin() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=auth&action=login');
        }
        if ($_SESSION['role'] !== 'admin') {
            die("ACCESS DENIED: You do not have permission to view this page.");
        }
    }
}
