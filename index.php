<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tupperware Milik Kita - Penjualan Online</title>

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

    <style>
        /* Reset & base */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fdfdfd;
            color: #333;
        }

        /* Animations */
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        /* Navbar */
        .main-navbar {
            background: linear-gradient(270deg, #ffc107, #ff9800, #ffc107, #ff9800);
            background-size: 600% 600%;
            animation: gradientShift 16s ease infinite;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.25);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 10000;
            user-select: none;
        }

        .navbar-inner {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
            align-items: center;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 700;
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            transition: background-color 0.4s ease, box-shadow 0.3s ease, transform 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 0 10px transparent;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 10px rgba(255, 152, 0, 0.8);
            transform: scale(1.1);
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 0 15px #ffb300;
        }

        .navbar-inner span.nav-link {
            cursor: default;
            user-select: none;
            background-color: rgba(255, 255, 255, 0.25);
            box-shadow: 0 0 8px #ffb300;
        }

        /* Responsive Navbar */
        @media (max-width: 600px) {
            .navbar-inner {
                flex-direction: column;
                gap: 1.5rem;
            }
            .nav-link {
                font-size: 1rem;
            }
        }

        /* Header */
        header {
            background: linear-gradient(
                    135deg,
                    rgba(255, 193, 7, 0.85),
                    rgba(255, 152, 0, 0.85)
                ),
                url('images/loginimages.jpg') center/cover no-repeat;
            color: white;
            padding: 6rem 2rem 5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease forwards;
        }

        /* Glowing animated overlay */
        header::before {
            content: "";
            position: absolute;
            top: -30%;
            left: -30%;
            width: 160%;
            height: 160%;
            background: radial-gradient(circle at center, #ffb30080, transparent 70%);
            filter: blur(120px);
            animation: gradientShift 15s ease infinite;
            z-index: 0;
            pointer-events: none;
        }

        header h1 {
            font-size: 3.5rem;
            font-weight: 900;
            text-shadow: 0 0 15px #ffb300;
            position: relative;
            z-index: 1;
            margin-bottom: 1rem;
            letter-spacing: 0.08em;
        }

        header p {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 2rem;
            text-shadow: 0 0 8px #ffa000cc;
            position: relative;
            z-index: 1;
        }

        .btn-cta {
            background: #ff9800;
            color: white;
            font-weight: 700;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-size: 1.25rem;
            text-decoration: none;
            box-shadow: 0 0 30px #ff9800aa;
            transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.25s ease;
            position: relative;
            z-index: 1;
            display: inline-block;
            user-select: none;
        }

        .btn-cta:hover,
        .btn-cta:focus {
            background-color: #ffa726;
            box-shadow: 0 0 40px #ffb74dcc;
            transform: scale(1.1);
            outline: none;
        }

        /* Swiper Carousel */
        .swiper {
            padding: 3rem 2rem 4rem 2rem;
            max-width: 720px;
            margin: 3rem auto 5rem auto;
            overflow: visible;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(255, 152, 0, 0.3);
            background: #fffbe7;
            animation: fadeInUp 1.4s ease forwards;
        }

        .swiper-wrapper {
            display: flex;
            align-items: center;
            padding-bottom: 1rem;
        }

        .swiper-slide {
            background: white;
            border-radius: 1.25rem;
            box-shadow: 0 8px 20px #ff980011;
            text-align: center;
            padding: 1rem;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            user-select: none;
            width: 280px; /* FIXED width for centeredSlides 'auto' */
            margin: 0 auto;
        }

        .swiper-slide:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px #ff980022;
            z-index: 10;
        }

        .swiper-slide img {
            width: 100%;
            height: 180px;
            object-fit: contain;
            border-radius: 1rem;
            box-shadow: 0 4px 12px #ff980044;
            transition: transform 0.3s ease;
            margin-bottom: 1rem;
            user-select: none;
        }

        .swiper-slide p {
            font-weight: 700;
            font-size: 1.15rem;
            color: #b48a00;
            user-select: none;
            letter-spacing: 0.02em;
            transition: color 0.3s ease;
        }

        .swiper-slide:hover p {
            color: #ff9800;
        }

        /* Swiper Navigation */
        .swiper-button-next,
        .swiper-button-prev {
            color: #ff9800;
            filter: drop-shadow(0 0 2px #ff9800aa);
            transition: color 0.3s ease;
            user-select: none;
        }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            color: #ffb74d;
        }

        .swiper-pagination-bullet {
            background: #ff9800;
            opacity: 0.7;
            transition: opacity 0.3s ease;
            user-select: none;
        }

        .swiper-pagination-bullet-active {
            opacity: 1;
            box-shadow: 0 0 12px #ff9800bb;
        }

        /* Features Section */
        .features {
            padding: 3rem 2rem;
            background: #fffbe7;
            max-width: 850px;
            margin: 3rem auto 6rem auto;
            border-radius: 1.5rem;
            box-shadow: 0 15px 30px rgba(255, 152, 0, 0.2);
            animation: fadeInUp 1.6s ease forwards;
        }

        .features h2 {
            color: #b48a00;
            text-align: center;
            font-weight: 900;
            font-size: 2.5rem;
            margin-bottom: 2rem;
            letter-spacing: 0.05em;
        }

        .features ul {
            list-style: none;
            padding-left: 0;
            font-size: 1.2rem;
            max-width: 600px;
            margin: auto;
        }

        .features li {
            margin-bottom: 1.15rem;
            padding-left: 1.5rem;
            position: relative;
            font-weight: 700;
            color: #7a5e00;
            letter-spacing: 0.03em;
            user-select: none;
            transition: color 0.3s ease;
        }

        .features li::before {
            content: "✔️";
            position: absolute;
            left: 0;
            top: 0;
            font-size: 1.3rem;
            color: #ffb300;
            user-select: none;
        }

        .features li:hover {
            color: #ff9800;
        }

        /* Footer */
        footer {
            background: #ff9800;
            color: white;
            text-align: center;
            padding: 1.5rem 1rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            box-shadow: inset 0 3px 8px #ff9800cc;
            user-select: none;
        }

        footer a {
            color: white;
            font-weight: 900;
            text-decoration: underline;
            transition: color 0.3s ease;
            user-select: none;
        }

        footer a:hover {
            color: #ffe082;
        }

        /* Responsive tweaks */
        @media (max-width: 768px) {
            .swiper-slide {
                width: 220px;
                padding: 0.5rem;
            }

            header h1 {
                font-size: 2.6rem;
            }

            header p {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 420px) {
            .swiper-slide {
                width: 180px;
            }
            .features h2 {
                font-size: 2rem;
            }
            .features ul {
                font-size: 1rem;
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
        <?php if (isset($_SESSION["user"])) : ?>
    <a href="admin/logout.php" class="nav-link" role="menuitem" tabindex="0" aria-label="Logout">🚪 Logout</a>
<?php else : ?>
    <a href="about.php" class="nav-link" role="menuitem" tabindex="0" aria-label="about">ℹ️ Tentang kami</a>
<?php endif; ?>
    </div>
</nav>

<header role="banner" aria-label="Selamat datang di Tupperware Milik Kita">
    <h1>Selamat Datang di Tupperware Milik Kita</h1>
    <p>Produk Tupperware berkualitas yang selalu memberikan kemudahan dan kepraktisan di dapur Anda.</p>
    <a href="produk.php" class="btn-cta" role="button" aria-label="Lihat Produk">Lihat Produk</a>
</header>

<section class="swiper" aria-label="Galeri Produk Tupperware">
    <div class="swiper-wrapper">
        <div class="swiper-slide" role="group" aria-label="tupperware calista otaru sealware">
            <img src="images/tupperware1.jpg" alt="Tupperware bowl jumbo 14L" loading="lazy" />
            <p>Tupperware bowl jumbo 14L</p>
        </div>
        <div class="swiper-slide" role="group" aria-label="Produk Kotak Tupperware">
            <img src="images/tupperware2.jpg" alt="Tupperware junior modular bowl 300ml" loading="lazy" />
            <p>Tupperware junior modular bowl 300ml</p>
        </div>
        <div class="swiper-slide" role="group" aria-label="Produk Gelas Tupperware">
            <img src="images/tupperware3.jpg" alt="tupperware Crstalwave bowl" loading="lazy" />
            <p>tupperware Crstalwave bowl</p>
        </div>
        <div class="swiper-slide" role="group" aria-label="Produk Tupperware Mini">
            <img src="images/tupperware4.jpg" alt="tupperware H2Go Bottle 750ml" loading="lazy" />
            <p>tupperware H2Go Bottle 750ml</p>
        </div>
        <div class="swiper-slide" role="group" aria-label="Produk Tupperware Mini Putih">
            <img src="images/tupperware5.jpg" alt="tupperware botol minum 6L" loading="lazy" />
            <p>tupperware botol minum 6L</p>
        </div>
        <div class="swiper-slide" role="group" aria-label="Produk Tupperware Mini Hijau">
            <img src="images/tupperware6.jpg" alt="tupperware calista otaru sealware" loading="lazy" />
            <p>tupperware calista otaru sealware</p>
        </div>
    </div>

    <!-- Navigation Arrows -->
    <div class="swiper-button-prev" aria-label="Slide sebelumnya" role="button" tabindex="0"></div>
    <div class="swiper-button-next" aria-label="Slide berikutnya" role="button" tabindex="0"></div>

    <!-- Pagination -->
    <div class="swiper-pagination" aria-label="Navigasi slide" role="navigation"></div>
</section>

<section class="features" aria-label="Fitur Unggulan Tupperware Milik Kita">
    <h2>Kenapa Memilih Tupperware Milik Kita?</h2>
    <ul>
        <li>Produk berkualitas dan awet</li>
        <li>Desain ergonomis dan stylish</li>
        <li>Beragam pilihan ukuran dan warna</li>
        <li>Harga terjangkau dan kompetitif</li>
        <li>Layanan pelanggan ramah dan responsif</li>
    </ul>
</section>

<footer>
    &copy; 2025 Tupperware Milik Kita | <a href="https://github.com/rekags" target="_blank" rel="noopener noreferrer">Rekags</a>
</footer>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    const swiper = new Swiper('.swiper', {
        loop: true,
        slidesPerView: 'auto',
        centeredSlides: true,
        spaceBetween: 20,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev'
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true
        },
        autoplay: {
            delay: 3500,
            disableOnInteraction: false
        },
        speed: 700,
        keyboard: {
            enabled: true
        },
        a11y: {
            enabled: true,
            prevSlideMessage: 'Slide sebelumnya',
            nextSlideMessage: 'Slide berikutnya',
            paginationBulletMessage: 'Ke slide {{index}}'
        }
    });
</script>

</body>
</html>
