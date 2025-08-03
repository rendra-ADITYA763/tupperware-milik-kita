<?php
session_start();

// Simulasi data produk (bisa nanti diganti dari database)
$produk = [
    1 => ['nama' => 'Tupperware Set A', 'img' => 'tupperware1.jpg', 'deskripsi' => 'Set kotak makanan ukuran kecil cocok untuk bekal.'],
    2 => ['nama' => 'Tupperware Set B', 'img' => 'tupperware2.jpg', 'deskripsi' => 'Tempat minum tahan bocor untuk anak-anak.'],
    3 => ['nama' => 'Tupperware Set C', 'img' => 'tupperware3.jpg', 'deskripsi' => 'Wadah besar untuk menyimpan makanan kering.'],
    4 => ['nama' => 'Tupperware Set D', 'img' => 'tupperware4.jpg', 'deskripsi' => 'Tempat bumbu dapur dengan tutup rapat.'],
    5 => ['nama' => 'Tupperware Set E', 'img' => 'tupperware5.jpg', 'deskripsi' => 'Wadah freezer aman dan kuat.'],
    6 => ['nama' => 'Tupperware Set F', 'img' => 'tupperware6.jpg', 'deskripsi' => 'Tempat bekal anak-anak warna cerah.'],
];

$id = $_GET['id'] ?? null;
$data = $produk[$id] ?? null;

if (!$data) {
    echo "Produk tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['nama']) ?></title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fdfdfd;
            padding: 2rem;
        }
        .product-detail {
            max-width: 600px;
            margin: auto;
            background: #fffbe7;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            text-align: center;
        }
        .product-detail img {
            width: 100%;
            max-width: 400px;
            border-radius: 1rem;
        }
        .btn-checkout {
            display: inline-block;
            margin-top: 1.5rem;
            background: #ff9800;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 2rem;
            font-size: 1rem;
            font-weight: bold;
            text-decoration: none;
        }
        .btn-checkout:hover {
            background: #e68a00;
        }
    </style>
</head>
<body>

<div class="product-detail">
    <h2><?= htmlspecialchars($data['nama']) ?></h2>
    <img src="../images/<?= htmlspecialchars($data['img']) ?>" alt="<?= htmlspecialchars($data['nama']) ?>">
    <p style="margin-top:1rem;"><?= htmlspecialchars($data['deskripsi']) ?></p>
    <a href="../checkout.php?id=<?= $id ?>" class="btn-checkout">🛒 Checkout</a>
</div>

</body>
</html>
