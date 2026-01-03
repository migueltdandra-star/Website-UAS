<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php?c=auth&m=login");
}

require_once __DIR__ . '/../models/Anggota.php';

class AnggotaController {

    // LIST DATA
    public function index() {
        $anggota = new Anggota();
        $data = $anggota->getAll();
        require_once __DIR__ . '/../views/anggota/index.php';
    }

    // FORM TAMBAH
    public function create() {
        require_once __DIR__ . '/../views/anggota/create.php';
    }

    // SIMPAN DATA
    public function store() {
        $anggota = new Anggota();
        $anggota->insert(
            $_POST['nama'],
            $_POST['alamat'],
            $_POST['no_hp'],
            $_POST['status']
        );
        header("Location: index.php?c=anggota");
    }

    // FORM EDIT
    public function edit() {
        $anggota = new Anggota();
        $data = $anggota->getById($_GET['id']);
        require_once __DIR__ . '/../views/anggota/edit.php';
    }

    // UPDATE DATA
    public function update() {
        $anggota = new Anggota();
        $anggota->update(
            $_POST['id'],
            $_POST['nama'],
            $_POST['alamat'],
            $_POST['no_hp'],
            $_POST['status']
        );
        header("Location: index.php?c=anggota");
    }

    // HAPUS DATA
    public function delete() {
        $anggota = new Anggota();
        $anggota->delete($_GET['id']);
        header("Location: index.php?c=anggota");
    }
}
