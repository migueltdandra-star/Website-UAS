<?php
require_once __DIR__ . '/../config/database.php';

class Anggota {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // AMBIL SEMUA DATA
    public function getAll() {
        return $this->conn->query("SELECT * FROM anggota");
    }

    // AMBIL 1 DATA
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM anggota WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // TAMBAH DATA
    public function insert($nama, $alamat, $no_hp, $status) {
        $stmt = $this->conn->prepare(
            "INSERT INTO anggota (nama, alamat, no_hp, status)
             VALUES (?,?,?,?)"
        );
        $stmt->bind_param("ssss", $nama, $alamat, $no_hp, $status);
        return $stmt->execute();
    }

    // UPDATE DATA
    public function update($id, $nama, $alamat, $no_hp, $status) {
        $stmt = $this->conn->prepare(
            "UPDATE anggota
             SET nama=?, alamat=?, no_hp=?, status=?
             WHERE id=?"
        );
        $stmt->bind_param("ssssi", $nama, $alamat, $no_hp, $status, $id);
        return $stmt->execute();
    }

    // HAPUS DATA
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM anggota WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
