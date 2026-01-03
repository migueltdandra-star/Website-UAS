<?php
require_once __DIR__ . '/../config/database.php';

class Angsuran {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getByPinjaman($pinjaman_id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM angsuran WHERE pinjaman_id=? ORDER BY tanggal"
        );
        $stmt->bind_param("i", $pinjaman_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function totalAngsuran($pinjaman_id) {
        $stmt = $this->conn->prepare(
            "SELECT SUM(jumlah) as total FROM angsuran WHERE pinjaman_id=?"
        );
        $stmt->bind_param("i", $pinjaman_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'] ?? 0;
    }

    public function insert($pinjaman_id, $jumlah, $tanggal) {
        $stmt = $this->conn->prepare(
            "INSERT INTO angsuran (pinjaman_id, jumlah, tanggal)
             VALUES (?,?,?)"
        );
        $stmt->bind_param("ids", $pinjaman_id, $jumlah, $tanggal);
        return $stmt->execute();
    }
}
