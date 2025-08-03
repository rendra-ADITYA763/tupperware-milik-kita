<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Kami - Tupperware Milik Kita</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Reset dan dasar */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Navbar */
        .main-navbar {
            background: #ff9800;
            padding: 1rem 2rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-inner {
            max-width: 1100px;
            margin: auto;
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: background 0.3s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Kontainer Konten */
        .container {
            max-width: 900px;
            margin: 4rem auto;
            background: white;
            padding: 3rem 2rem;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            animation: fadeIn 0.7s ease-in-out;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: #ff9800;
            border-left: 6px solid #ffc107;
            padding-left: 1rem;
        }

        p {
            font-size: 1.05rem;
            margin-bottom: 1.2rem;
            color: #444;
        }

        .developer-section {
            margin-top: 2rem;
            background: #fff8e1;
            border-left: 5px solid #ffb300;
            padding: 1rem 1.5rem;
            border-radius: 8px;
        }

        .developer-name {
            font-weight: bold;
            color: #c57d00;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 600px) {
            .navbar-inner {
                flex-direction: column;
                gap: 1rem;
            }

            .container {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>

<nav class="main-navbar" aria-label="Navigasi Utama">
    <div class="navbar-inner" role="menubar">
        <a href="index.php" class="nav-link active" role="menuitem" tabindex="0" aria-current="page" aria-label="Beranda">🏠 Home</a>
        <a href="produk.php" class="nav-link" role="menuitem" tabindex="0" aria-label="Produk">🛒 Produk</a>
        <span class="nav-link" aria-hidden="true" style="cursor: default;">|</span>
        <?php if (isset($_SESSION["login"])) : ?>
            <a href="logout.php" class="nav-link" role="menuitem" tabindex="0" aria-label="Logout">🚪 Logout</a>
        <?php else : ?>
            <a href="about.php" class="nav-link" role="menuitem" tabindex="0" aria-label="about">ℹ️ Tentang kami</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <h1>Tentang Tupperware Milik Kita</h1>
    <p>
        <strong>Tupperware Milik Kita</strong> adalah platform penjualan online untuk produk-produk Tupperware yang praktis, awet, dan ramah lingkungan. Website ini memungkinkan pengguna untuk melihat detail produk, memesan barang, dan mengelola pesanan secara digital dengan antarmuka yang sederhana dan efisien.
    </p>
    <p>
        Kami percaya bahwa kemudahan akses dan transparansi dalam belanja online merupakan kunci dalam pengalaman pelanggan yang menyenangkan. Dengan dukungan fitur checkout dan manajemen produk yang terintegrasi, website ini dirancang untuk memberikan layanan terbaik bagi pelanggan Tupperware.
    </p>

    <div class="developer-section">
        <p>Website ini dikembangkan oleh:</p>
        <p class="developer-name">• Mochammad Rendra Aditya</p>
        <p class="developer-name">• Mochammad Raihan Hamdan Al Faruq</p>
        <p style="margin-top: 0.5rem;">Sebagai bagian dari proyek pembelajaran dan pengembangan web berbasis PHP & MySQL.</p>
    </div>
</div>

</body>
</html>
