<?php
session_start();

// 1. Panggil Koneksi & Controller
require_once '../app/config/database.php';
require_once '../app/controllers/AuthController.php';

$auth = new AuthController();

// 2. ACTION HANDLER: Memproses Login & Daftar
// Ini bagian yang bikin "Konfirmasi Login" lu bisa jalan
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    if ($action == 'do_login') {
        $auth->do_login();
        exit(); // Hentikan script agar tidak memuat header/footer saat redirect
    } elseif ($action == 'do_register') {
        $auth->do_register();
        exit();
    }
}
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'do_login') { $auth->do_login(); }
    if ($_GET['action'] == 'do_register') { $auth->do_register(); }
    // TAMBAHKAN INI
    if ($_GET['action'] == 'add_simpanan') { $auth->add_simpanan(); }
    if($_GET['action'] == 'ajukan_pinjaman') {
    $auth->ajukan_pinjaman(); 
    // Biarkan fungsi ajukan_pinjaman yang mengatur redirect lewat Javascript
}
}
// 3. ROUTER HALAMAN: Memilih konten berdasarkan menu
$page = $_GET['page'] ?? 'home';

// Halaman Dashboard biasanya punya layout sendiri (sidebar), jadi kita pisah
if ($page == 'dashboard') {
    // Pastikan file dashboard lu ada di lokasi ini
    include '../app/views/dashboard/index.php'; 
} else {
    // Layout untuk halaman umum (Home, About, Login, dll)
    include '../app/views/layout/header.php';
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'add_pinjaman') { 
        $auth->add_pinjaman(); 
        exit(); // WAJIB ADA INI
    }
    // ... aksi lainnya ...
}
    switch ($page) {
        case 'about':    include '../app/views/about.php'; break;
        case 'pinjaman': include '../app/views/pinjaman.php'; break;
        case 'simpanan': include '../app/views/simpanan.php'; break;
        case 'hubungi':  include '../app/views/hubungi.php'; break;
        case 'login':    include '../app/views/login.php'; break;
        case 'register': include '../app/views/register.php'; break;
        case 'forgot':   include '../app/views/forgot.php'; break;
        default:         include '../app/views/home.php'; break;
    }

    include '../app/views/layout/footer.php';
}
?>