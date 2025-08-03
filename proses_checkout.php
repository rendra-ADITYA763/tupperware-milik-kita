<?php
include 'koneksi.php';

if (!isset($_GET['produk']) || empty($_GET['produk'])) {
    die("Produk tidak valid.");
}

$produk = $_GET['produk'];

// Data default karena tanpa form input user
$nama = "rendra";
$kontak = "089765678900";
$jumlah = 1;
$status = "Belum diproses";

// Masukkan ke tabel checkout
$stmt1 = $conn->prepare("INSERT INTO checkout (nama, kontak, produk, jumlah) VALUES (?, ?, ?, ?)");
$stmt1->bind_param("sssi", $nama, $kontak, $produk, $jumlah);
$result1 = $stmt1->execute();

// Masukkan ke tabel orders
$stmt2 = $conn->prepare("INSERT INTO orders (nama, kontak, produk, status) VALUES (?, ?, ?, ?)");
$stmt2->bind_param("ssss", $nama, $kontak, $produk, $status);
$result2 = $stmt2->execute();

if ($result1 && $result2) {
    // Redirect ke halaman admin orders
    header("Location: admin/orders.php?msg=success");
    exit;
} else {
    echo "Gagal melakukan checkout. Silakan coba lagi.";
}

$stmt1->close();
$stmt2->close();
$conn->close();
?>
