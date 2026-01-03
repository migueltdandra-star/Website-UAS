<?php
require_once __DIR__ . '/../config/database.php';

class Pinjaman {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll() {
        return $this->conn->query(
            "SELECT pinjaman.*, anggota.nama
             FROM pinjaman
             JOIN anggota ON pinjaman.anggota_id = anggota.id
             ORDER BY tanggal DESC"
        );
    }

    public function insert($anggota_id, $jenis, $jumlah, $bunga, $tenor, $tanggal) {
        $stmt = $this->conn->prepare(
            "INSERT INTO pinjaman
            (anggota_id, jenis, jumlah, bunga, tenor, tanggal)
            VALUES (?,?,?,?,?,?)"
        );
        $stmt->bind_param("isddis", $anggota_id, $jenis, $jumlah, $bunga, $tenor, $tanggal);
        return $stmt->execute();
    }
}
public function getById($id) {
    $stmt = $this->conn->prepare(
        "SELECT * FROM pinjaman WHERE id=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

public function setLunas($id) {
    $stmt = $this->conn->prepare(
        "UPDATE pinjaman SET status='lunas' WHERE id=?"
    );
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
