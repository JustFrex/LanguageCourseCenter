<?php

class AuthController extends Controller {

    public function register() {
        $this->view('auth/register', ['title' => 'Register']);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $email = $_POST['email'];
            $password = $_POST['password'];
            $userModel = new User();
            $newUserId = $userModel->create('New', 'User', $email, $password, 'student');
            if ($newUserId) {
                Logger::log('register', 'user', $newUserId);
                $this->redirect('index.php?controller=auth&action=login');
            } else {
                $this->view('auth/register', [
                    'error' => 'Error: That email address is already registered.'
                ]);
            }
        }
    }

    public function login() {
        $this->view('auth/login', ['title' => 'Login']);
    }

    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $email = $_POST['email'];
            $password = $_POST['password'];
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];
                Logger::log('login', 'user', $_SESSION['user_id']);
                $this->redirect('index.php');
            } else {
                $this->view('auth/login', [
                    'title' => 'Login',
                    'error' => 'Invalid email or password. Please try again.',
                    'old_email' => $email
                ]);
            }
        }
    }

    public function logout() {
        Logger::log('logout', 'user', $_SESSION['user_id'] ?? 0);
        session_destroy();
        $this->redirect('index.php');
    }
}
