<?php
include 'koneksi.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = trim($_POST['nama']);
    $kontak = trim($_POST['kontak']);
    $produk = $_POST['produk'];
    $jumlah = intval($_POST['jumlah']);

    if ($nama === '' || $kontak === '' || $produk === '' || $jumlah <= 0) {
        $error = 'Semua field wajib diisi dengan benar.';
    } else {
        // Insert ke tabel checkout
        $stmt1 = $conn->prepare("INSERT INTO checkout (nama, kontak, produk, jumlah) VALUES (?, ?, ?, ?)");
        if ($stmt1) {
            $stmt1->bind_param("sssi", $nama, $kontak, $produk, $jumlah);
            $result1 = $stmt1->execute();
            $stmt1->close();
        } else {
            $error = "Gagal query checkout: " . $conn->error;
        }

        // Insert ke tabel orders
        $status = "Belum diproses";
        $stmt2 = $conn->prepare("INSERT INTO orders (nama, kontak, produk, status) VALUES (?, ?, ?, ?)");
        if ($stmt2) {
            $stmt2->bind_param("ssss", $nama, $kontak, $produk, $status);
            $result2 = $stmt2->execute();
            $stmt2->close();
        } else {
            $error = "Gagal query orders: " . $conn->error;
        }

        // Redirect jika sukses
        if (isset($result1, $result2) && $result1 && $result2) {
            header("Location: admin/orders.php");
            exit;
        }

        if (!$error) {
            $error = 'Gagal membuat pesanan. Silakan coba lagi.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout Pesanan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #f6f6f6;
            font-family: sans-serif;
        }
        .checkout-box {
            max-width: 400px;
            margin: 4rem auto;
            background: #fffbe7;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .checkout-box h2 {
            margin-bottom: 1rem;
        }
        .checkout-box input, .checkout-box select {
            width: 100%;
            padding: 0.6rem 1rem;
            margin-bottom: 1rem;
            border-radius: 0.5rem;
            border: 1px solid #ffe082;
            box-sizing: border-box;
        }
        .checkout-box button {
            width: 100%;
            padding: 0.7rem;
            background: #ffe082;
            color: #6d4c00;
            font-weight: bold;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .checkout-box button:hover {
            background: #d9b800;
        }
        .back-home {
            display: inline-block;
            margin-top: 1rem;
            color: #b48a00;
            text-decoration: none;
            font-weight: bold;
        }
        .back-home:hover {
            text-decoration: underline;
        }
        .error {
            margin-bottom: 1rem;
            font-weight: bold;
            color: red;
        }
    </style>
</head>
<body>

<div class="checkout-box">
    <h2>Checkout Pesanan</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <input type="text" name="nama" placeholder="Nama Pemesan" required>
        <input type="text" name="kontak" placeholder="Nomor Kontak" required>
        <select name="produk" required>
            <option value="">-- Pilih Produk --</option>
            <option value="Tupperware bowl jumbo 14L">Tupperware bowl jumbo 14L</option>
            <option value="Tupperware junior modular bowl 300ml">Tupperware junior modular bowl 300ml</option>
            <option value="tupperware Crstalwave bowl">tupperware Crstalwave bowl</option>
            <option value="tupperware H2Go Bottle 750ml">tupperware H2Go Bottle 750ml</option>
        </select>
        <input type="number" name="jumlah" placeholder="Jumlah" min="1" required>
        <button type="submit">Pesan Sekarang</button>
    </form>
    <a href="index.php" class="back-home">← Kembali ke Home</a>
</div>

</body>
</html>
