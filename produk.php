<?php
include 'koneksi.php'; // koneksi ke DB
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daftar Produk Tupperware</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fffde7, #fff9c4);
            margin: 0;
            padding: 0;
            color: #333;
        }

        .main-navbar {
            background: linear-gradient(to right, #ffc107, #ff9800);
            padding: 1rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .main-navbar a {
            color: white;
            margin: 0 1rem;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }

        .main-navbar a:hover {
            color: #ffe082;
        }

        .container {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 1rem;
        }

        h1 {
            text-align: center;
            color: #b48a00;
            margin-bottom: 3rem;
            font-size: 2.5rem;
            font-weight: 800;
        }

        .produk-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            animation: fadeIn 1.2s ease forwards;
        }

        .produk-item {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            opacity: 0;
            transform: translateY(30px);
            animation: slideUp 1s ease forwards;
        }

        .produk-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        }

        .produk-item img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            background: #fffde7;
        }

        .produk-info {
            padding: 1rem 1.2rem;
            flex: 1;
        }

        .produk-info h3 {
            margin: 0 0 0.5rem;
            color: #b48a00;
            font-size: 1.2rem;
        }

        .produk-info p {
            margin: 0.4rem 0;
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .produk-info .harga {
            color: #2e7d32;
            font-weight: 700;
        }

        .produk-info .stok {
            font-size: 0.9rem;
            color: #666;
        }

        .btn-checkout {
            display: block;
            background: linear-gradient(to right, #ff9800, #ffa726);
            color: white;
            font-weight: bold;
            text-align: center;
            margin: 1rem;
            padding: 0.6rem 1rem;
            border-radius: 30px;
            text-decoration: none;
            box-shadow: 0 5px 12px rgba(255,152,0,0.3);
            transition: all 0.3s ease;
        }

        .btn-checkout:hover {
            background: linear-gradient(to right, #ffa726, #ffb74d);
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(255,152,0,0.4);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 600px) {
            .produk-item img {
                height: 160px;
            }
            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="main-navbar">
    <a href="index.php">🏠 Home</a>
    <a href="produk.php">🛒 Produk</a>
    <a href="admin/orders.php">📦 Pesanan</a>
    <a href="about.php">ℹ️ Tentang</a>
</div>

<div class="container">
    <h1>Daftar Produk Tupperware</h1>

    <div class="produk-grid">
    <?php
    $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
    while ($p = mysqli_fetch_assoc($query)):
        $img = "images/" . htmlspecialchars($p['gambar']);
    ?>
        <div class="produk-item">
            <img src="<?= $img ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>" loading="lazy" />
            <div class="produk-info">
                <h3><?= htmlspecialchars($p['nama_produk']) ?></h3>
                <p><?= htmlspecialchars($p['deskripsi']) ?></p>
                <p class="harga">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                <p class="stok">Stok: <?= $p['stok'] ?></p>
            </div>
            <a 
                href="proses_checkout.php?produk=<?= urlencode($p['nama_produk']) ?>" 
                class="btn-checkout"
                onclick="return confirm('Yakin checkout produk <?= htmlspecialchars($p['nama_produk']) ?>?');"
            >
                Checkout
            </a>
        </div>
    <?php endwhile; ?>
    </div>
</div>

</body>
</html>
