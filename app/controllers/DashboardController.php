<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php?c=auth&m=login");
}

require_once __DIR__ . '/../config/database.php';

class DashboardController {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function index() {
        $anggota = $this->conn->query("SELECT COUNT(*) as total FROM anggota")->fetch_assoc();
        $pinjaman = $this->conn->query("SELECT SUM(jumlah) as total FROM pinjaman")->fetch_assoc();
        $angsuran = $this->conn->query("SELECT SUM(jumlah) as total FROM angsuran")->fetch_assoc();
        $simpanan = $this->conn->query("SELECT SUM(jumlah) as total FROM simpanan")->fetch_assoc();

        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
