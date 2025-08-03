<?php
// File: koneksi.php
// Cara pakai di file lain:
// include 'koneksi.php';
// atau jika file ada di subfolder: include '../koneksi.php';
// Setelah itu, gunakan $conn untuk query database.

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'tupperware_db';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Koneksi ke database gagal: ' . mysqli_connect_error());
}
?>
