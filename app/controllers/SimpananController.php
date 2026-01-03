<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php?c=auth&m=login");
}

require_once __DIR__ . '/../models/Simpanan.php';
require_once __DIR__ . '/../models/Anggota.php';

class SimpananController {

    public function index() {
        $simpanan = new Simpanan();
        $data = $simpanan->getAll();
        require_once __DIR__ . '/../views/simpanan/index.php';
    }

    public function create() {
        $anggota = new Anggota();
        $listAnggota = $anggota->getAll();
        require_once __DIR__ . '/../views/simpanan/create.php';
    }

    public function store() {
        $simpanan = new Simpanan();
        $simpanan->insert(
            $_POST['anggota_id'],
            $_POST['jenis'],
            $_POST['jumlah'],
            $_POST['tanggal']
        );
        header("Location: index.php?c=simpanan");
    }
}
