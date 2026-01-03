<?php
require_once __DIR__ . '/../config/database.php';

class Simpanan {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll() {
        return $this->conn->query(
            "SELECT simpanan.*, anggota.nama
             FROM simpanan
             JOIN anggota ON simpanan.anggota_id = anggota.id
             ORDER BY tanggal DESC"
        );
    }

    public function insert($anggota_id, $jenis, $jumlah, $tanggal) {
        $stmt = $this->conn->prepare(
            "INSERT INTO simpanan (anggota_id, jenis, jumlah, tanggal)
             VALUES (?,?,?,?)"
        );
        $stmt->bind_param("isds", $anggota_id, $jenis, $jumlah, $tanggal);
        return $stmt->execute();
    }
}
