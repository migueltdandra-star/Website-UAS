<?php
// app/config/database.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "koperasi_db"; // Pastikan nama DB di phpMyAdmin sama

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}