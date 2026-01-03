<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php?c=auth&m=login");
}

require_once __DIR__ . '/../models/Pinjaman.php';
require_once __DIR__ . '/../models/Anggota.php';

class PinjamanController {

    public function index() {
        $pinjaman = new Pinjaman();
        $data = $pinjaman->getAll();
        require_once __DIR__ . '/../views/pinjaman/index.php';
    }

    public function create() {
        $anggota = new Anggota();
        $listAnggota = $anggota->getAll();
        require_once __DIR__ . '/../views/pinjaman/create.php';
    }

    public function store() {
        $pinjaman = new Pinjaman();
        $pinjaman->insert(
            $_POST['anggota_id'],
            $_POST['jenis'],
            $_POST['jumlah'],
            $_POST['bunga'],
            $_POST['tenor'],
            $_POST['tanggal']
        );
        header("Location: index.php?c=pinjaman");
    }
}
