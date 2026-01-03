<?php
class AuthController {
    private $db;

    public function __construct() {
        // 1. Panggil file koneksi
        require_once '../app/config/database.php';
        
        // 2. Gunakan 'global' agar variabel $conn dari luar bisa masuk ke sini
        global $conn; 
        
        // 3. Masukkan ke property $db agar bisa dipakai di semua fungsi
        $this->db = $conn;

        // Cek jika koneksi gagal (biar gak error null lagi)
        if (!$this->db) {
            die("Koneksi database hilang di AuthController!");
        }
    }

    public function do_login() {
        // Memastikan session jalan
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        // Sekarang $this->db sudah terisi, tidak akan error 'null given' lagi
        $email = mysqli_real_escape_string($this->db, $_POST['email']);
        $pass  = $_POST['pass'];

        $res   = mysqli_query($this->db, "SELECT * FROM users WHERE email='$email'");
        $user  = mysqli_fetch_assoc($res);

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user'] = $user;
            // Redirect ke dashboard
            header("Location: index.php?page=dashboard");
            exit();
        } else {
            echo "<script>alert('Email atau Password Salah!'); window.location='index.php?page=login';</script>";
        }
    }

    public function do_register() {
        // Pastikan pendaftaran juga pakai $this->db yang benar
        $nama  = mysqli_real_escape_string($this->db, $_POST['nama']);
        $nik   = mysqli_real_escape_string($this->db, $_POST['nik']);
        $email = mysqli_real_escape_string($this->db, $_POST['email']);
        $pass  = password_hash($_POST['pass'], PASSWORD_DEFAULT);

        $query = "INSERT INTO users (nama_lengkap, nik, email, password, status) 
                  VALUES ('$nama', '$nik', '$email', '$pass', 'active')";
        
        if (mysqli_query($this->db, $query)) {
            if (session_status() === PHP_SESSION_NONE) { session_start(); }
            $_SESSION['notif_sukses'] = "DAFTAR BERHASIL! SILAHKAN LOGIN";
            header("Location: index.php?page=login");
            exit();
        } else {
            echo "Gagal daftar: " . mysqli_error($this->db);
        }
    }
   // --- UPDATE DI AuthController.php ---

public function add_simpanan() {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    require_once '../app/config/database.php';
    global $conn;

    $id_user = $_SESSION['user']['id'];
    $jenis   = mysqli_real_escape_string($conn, $_POST['jenis']);
    $amount  = mysqli_real_escape_string($conn, $_POST['amount']);
    $kode    = "STA" . date('Ymd') . rand(100, 999);

    $nama_file = $_FILES['bukti']['name'];
    $tmp_file  = $_FILES['bukti']['tmp_name'];
    $ekstensi  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

    if (move_uploaded_file($tmp_file, "../public/assets/img/bukti/BUKTI_" . $kode . "." . $ekstensi)) {
        $nama_baru = "BUKTI_" . $kode . "." . $ekstensi;
        // STATUS LANGSUNG 'success'
        $query = "INSERT INTO simpanan (kode_transaksi, id_user, jenis_simpanan, jumlah, bukti_pembayaran, status) 
                  VALUES ('$kode', '$id_user', '$jenis', '$amount', '$nama_baru', 'success')";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('SETORAN BERHASIL DIVERIFIKASI OTOMATIS!'); window.location.href = 'index.php?page=dashboard&p=simpanan';</script>";
            exit();
        }
    }
}

public function add_pinjaman() {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    require_once '../app/config/database.php';
    global $conn;

    $id_user = $_SESSION['user']['id'];
    $jenis   = mysqli_real_escape_string($conn, $_POST['jenis']);
    $amount  = mysqli_real_escape_string($conn, $_POST['amount']);
    $bank    = mysqli_real_escape_string($conn, $_POST['bank']);
    $norek   = mysqli_real_escape_string($conn, $_POST['nomor_rekening']);
    $tenor   = mysqli_real_escape_string($conn, $_POST['tenor']);
    $kode    = "PINJ-" . date('Ymd') . rand(100, 999);

    // LOGIC UPLOAD KTP
    $nama_file = $_FILES['bukti']['name'];
    $tmp_file  = $_FILES['bukti']['tmp_name'];
    $ekstensi  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

    // Pindahkan file dulu baru insert ke database
    if (move_uploaded_file($tmp_file, "../public/assets/img/pinjaman/KTP_" . time() . "." . $ekstensi)) {
        $nama_baru = "KTP_" . time() . "." . $ekstensi;
        
        // STATUS LANGSUNG 'approved' SESUAI REQUEST LU
        $query = "INSERT INTO pinjaman (kode_pinjaman, id_user, jenis_pinjaman, jumlah_pinjaman, tenor, bank, nomor_rekening, bukti_ktp, status) 
                  VALUES ('$kode', '$id_user', '$jenis', '$amount', '$tenor', '$bank', '$norek', '$nama_baru', 'approved')";

        if (mysqli_query($conn, $query)) {
            // INI KUNCI BIAR NOTIF MUNCUL: Munculin alert dulu, baru redirect pake JS
            echo "<script>
                alert('SELAMAT! PENGAJUAN PINJAMAN ANDA BERHASIL');
                window.location.href = 'index.php?page=dashboard&p=pinjaman';
            </script>";
            exit();
        } else {
            echo "Error Database: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Gagal Upload Foto KTP!'); window.history.back();</script>";
    }
}
}