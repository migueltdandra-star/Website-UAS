<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php?c=auth&m=login");
}

require_once __DIR__ . '/../models/Angsuran.php';
require_once __DIR__ . '/../models/Pinjaman.php';

class AngsuranController {

    public function index() {
        $pinjaman_id = $_GET['pinjaman_id'];
        $angsuran = new Angsuran();
        $pinjaman = new Pinjaman();

        $dataAngsuran = $angsuran->getByPinjaman($pinjaman_id);
        $totalAngsuran = $angsuran->totalAngsuran($pinjaman_id);
        $dataPinjaman = $pinjaman->getById($pinjaman_id);

        $sisa = $dataPinjaman['jumlah'] - $totalAngsuran;

        if ($sisa <= 0) {
            $pinjaman->setLunas($pinjaman_id);
        }

        require_once __DIR__ . '/../views/angsuran/index.php';
    }

    public function create() {
        $pinjaman_id = $_GET['pinjaman_id'];
        require_once __DIR__ . '/../views/angsuran/create.php';
    }

    public function store() {
        $angsuran = new Angsuran();
        $angsuran->insert(
            $_POST['pinjaman_id'],
            $_POST['jumlah'],
            $_POST['tanggal']
        );
        header("Location: index.php?c=angsuran&pinjaman_id=".$_POST['pinjaman_id']);
    }
}
