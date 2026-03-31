<?php

class AuditController extends Controller {

    public function index() {
        $this->requireAdmin();
        $auditModel = new AuditLog();
        $logs = $auditModel->getAll();
        $this->view('audit/index', ['logs' => $logs]);
    }
}

