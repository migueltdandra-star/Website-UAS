<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php?c=auth&m=login");
}

require_once __DIR__ . '/../config/database.php';

class LaporanController {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function index() {
        require_once __DIR__ . '/../views/laporan/index.php';
    }

    public function pinjaman() {
        $data = $this->conn->query(
            "SELECT p.*, a.nama,
             (SELECT SUM(jumlah) FROM angsuran WHERE pinjaman_id=p.id) as total_angsuran
             FROM pinjaman p
             JOIN anggota a ON p.anggota_id=a.id"
        );
        require_once __DIR__ . '/../views/laporan/pinjaman.php';
    }

    public function simpanan() {
        $data = $this->conn->query(
            "SELECT s.*, a.nama
             FROM simpanan s
             JOIN anggota a ON s.anggota_id=a.id"
        );
        require_once __DIR__ . '/../views/laporan/simpanan.php';
    }
}
