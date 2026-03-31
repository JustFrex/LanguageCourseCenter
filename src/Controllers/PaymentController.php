<?php

class PaymentController extends Controller {

    public function index() {
        $this->requireAdmin();
        $db = Database::connect();
        $sql = "SELECT e.group_id, e.student_id, 
                       s.first_name, s.last_name, 
                       c.title as course_title, c.level,
                       p.id as payment_id
                FROM enrollments e
                JOIN students s ON e.student_id = s.id
                JOIN `groups` g ON e.group_id = g.id
                JOIN courses c ON g.course_id = c.id
                LEFT JOIN payments p ON (e.student_id = p.student_id AND e.group_id = p.group_id)";
        $enrollments = $db->query($sql)->fetchAll();
        $courseModel = new Course();
        foreach ($enrollments as &$row) {
            $row['price'] = $courseModel->getPrice($row['level']);
            $row['is_paid'] = !empty($row['payment_id']);
        }
        $this->view('payments/index', ['enrollments' => $enrollments]);
    }

    public function toggle() {
        $this->requireAdmin();
        if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
            die("Security Error");
        }
        $studentId = $_POST['student_id'];
        $groupId = $_POST['group_id'];
        $amount = $_POST['amount'];
        $action = $_POST['action'];
        $paymentModel = new Payment();
        $db = Database::connect();
        if ($action === 'pay') {
            $paymentModel->pay($studentId, $groupId, $amount);
            $stmt = $db->prepare("UPDATE enrollments SET payment_status = 'paid' WHERE student_id = ? AND group_id = ?");
            $stmt->execute([$studentId, $groupId]);
        } else {
            $paymentModel->refund($studentId, $groupId);
            $stmt = $db->prepare("UPDATE enrollments SET payment_status = 'unpaid' WHERE student_id = ? AND group_id = ?");
            $stmt->execute([$studentId, $groupId]);
        }
        $this->redirect('index.php?controller=payment');
    }

    public function create() {
        $this->requireAdmin();
        $db = Database::connect();
        $students = $db->query("SELECT * FROM students")->fetchAll();
        $groups = $db->query("SELECT g.id, c.title FROM `groups` g JOIN courses c ON g.course_id = c.id")->fetchAll();
        $this->view('payments/create', [
            'students' => $students,
            'groups' => $groups
        ]);
    }

    public function store() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate($_POST['csrf_token'] ?? '')) {
                die("Security Error: Invalid CSRF Token.");
            }
            $studentId = $_POST['student_id'];
            $groupId = $_POST['group_id'];
            $amount = $_POST['amount'];
            $model = new Payment();
            if ($model->makePayment($studentId, $groupId, $amount)) {
                $db = Database::connect();
                $stmt = $db->prepare("UPDATE enrollments SET payment_status = 'paid' WHERE student_id = ? AND group_id = ?");
                $stmt->execute([$studentId, $groupId]);
                Logger::log('payment_received', 'payment', $studentId);
                $this->redirect('index.php?controller=payment');
            } else {
                die("Transaction Failed");
            }
        }
    }
}
