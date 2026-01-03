<?php
require_once __DIR__ . '/../config/database.php';

class DashboardController {

    public function index() {
        require_once __DIR__ . '/../views/dashboard/index.php';
    }


    public function totalAnggota() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM anggota");
        return $result->fetch_assoc()['total'];
    }
}
