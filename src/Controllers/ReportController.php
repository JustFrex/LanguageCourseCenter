<?php

class ReportController extends Controller {

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=auth&action=login');
        }
        $model = new Report();
        $data = [];
        $this->view('reports/index', $data);
    }

    public function levels() {
        $this->requireAdmin();
        $reportModel = new Report();
        $data = $reportModel->getWorkloadByLevel();
        $this->view('reports/levels', ['data' => $data]);
    }

    public function lecturers() {
        $this->requireAdmin();
        $reportModel = new Report();
        $data = $reportModel->getWorkloadByLecturer();
        $this->view('reports/lecturers', ['data' => $data]);
    }

    public function attendance() {
        $this->requireAdmin();
        $reportModel = new Report();
        $data = $reportModel->getLowAttendanceStudents(80);
        $this->view('reports/attendance', ['data' => $data]);
    }

    public function financial() {
        $this->requireAdmin();
        $reportModel = new Report();
        $data = $reportModel->getUnpaidFees();
        $this->view('reports/financial', ['data' => $data]);
    }

    public function occupancy() {
        $this->requireAdmin();
        $reportModel = new Report();
        $data = $reportModel->getGroupOccupancy();
        $this->view('reports/occupancy', ['data' => $data]);
    }

    public function rooms() {
        $this->requireAdmin();
        $reportModel = new Report();
        $data = $reportModel->getRoomSchedule();
        $schedule = [];
        foreach ($data as $row) {
            $schedule[$row['room_name']][$row['day_of_week']][] = $row;
        }
        $this->view('reports/rooms', ['schedule' => $schedule]);
    }

    public function daily() {
        $this->requireAdmin();
        $reportModel = new Report();
        $rawData = $reportModel->getDailySchedule();
        $calendar = [];
        foreach ($rawData as $row) {
            $day = $row['day_name'];
            if (!isset($calendar[$day])) {
                $calendar[$day] = [];
            }
            $calendar[$day][] = $row;
        }
        $this->view('reports/daily', ['calendar' => $calendar]);
    }

    public function revenue() {
        $this->requireAdmin();
        $reportModel = new Report();
        $data = $reportModel->getCourseRevenue();
        $this->view('reports/revenue', ['data' => $data]);
    }
}
