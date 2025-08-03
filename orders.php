<?php
include '../koneksi.php'; // koneksi ke database, pastikan $conn sudah terdefinisi

// Hapus pesanan
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $sql = "DELETE FROM orders WHERE id = $id";
    mysqli_query($conn, $sql);
    
    header('Location: orders.php');
    exit;
}

// Ubah status pesanan
if (isset($_GET['done'])) {
    $id = (int)$_GET['done'];
    $sql = "UPDATE orders SET status = 'Sudah diproses' WHERE id = $id";
    mysqli_query($conn, $sql);
    
    header('Location: orders.php');
    exit;
}

// Ambil data pesanan dari database
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id ASC");
$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin - Data Pesanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        /* Reset dan base */
        * {
            box-sizing: border-box;
            transition: all 0.3s ease;
        }
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fff7e6, #fffbe7);
            color: #4b3b00;
            min-height: 100vh;
        }
        /* Navbar */
        .main-navbar {
            width: 100%;
            background: linear-gradient(90deg, #f7d97d 60%, #fffbe7 100%);
            border-bottom: 3px solid #e1b600;
            box-shadow: 0 4px 10px rgb(225 185 0 / 0.3);
            margin-bottom: 2.5rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .navbar-inner {
            max-width: 960px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 2.5rem;
            padding: 0.75rem 1rem;
        }
        .nav-link {
            color: #6d4c00;
            font-weight: 600;
            text-decoration: none;
            font-size: 1.1rem;
            padding: 0.4rem 1.2rem;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: inset 0 0 0 0 transparent;
            cursor: pointer;
        }
        .nav-link:hover,
        .nav-link.active {
            background: #fff4c1;
            color: #4b3b00;
            box-shadow: inset 0 0 8px 3px #f9d86f88;
        }

        /* Container Panel */
        .admin-panel {
            max-width: 800px;
            margin: 0 auto 3rem auto;
            background: #fffbe7;
            border-radius: 1.25rem;
            box-shadow: 0 8px 20px rgba(217, 184, 0, 0.3);
            padding: 3rem 2rem;
            border: 1px solid #f0e18c;
        }
        .admin-panel h2 {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 2rem;
            text-align: center;
            letter-spacing: 0.03em;
            color: #a18200;
            text-shadow: 0 1px 3px #f6e67aaa;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }
        thead tr {
            background-color: #f4d968;
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(217, 184, 0, 0.3);
            color: #5a4500;
            font-weight: 600;
            font-size: 1rem;
        }
        thead th {
            padding: 1rem 1.2rem;
            text-align: left;
            border: none;
        }
        tbody tr {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 8px rgb(236 218 63 / 0.25);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        tbody tr:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px rgb(236 218 63 / 0.4);
        }
        tbody td {
            padding: 1rem 1.2rem;
            border: none;
            vertical-align: middle;
            color: #665700;
            font-weight: 500;
        }
        tbody td:first-child {
            font-weight: 700;
            color: #a18200;
        }

        /* Action links */
        .aksi a {
            margin-right: 15px;
            color: #b48a00;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            padding: 0.35rem 0.8rem;
            border-radius: 0.5rem;
            background: #fff4c1;
            box-shadow: 0 2px 6px rgba(217, 184, 0, 0.3);
            transition: background-color 0.3s ease, color 0.3s ease;
            user-select: none;
        }
        .aksi a:hover {
            background: #f2d453;
            color: #4b3b00;
            box-shadow: 0 4px 12px rgba(217, 184, 0, 0.6);
        }

        /* Responsive */
        @media (max-width: 640px) {
            .navbar-inner {
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }
            .admin-panel {
                padding: 2rem 1rem;
            }
            thead tr {
                font-size: 0.9rem;
            }
            tbody td {
                font-size: 0.9rem;
                padding: 0.75rem 0.8rem;
            }
            .aksi a {
                font-size: 0.85rem;
                padding: 0.25rem 0.6rem;
            }
        }
    </style>
</head>
<body>
    <nav class="main-navbar">
        <div class="navbar-inner">
            <a href="../index.php" class="nav-link"><span style="font-size:1.2em;">🏠</span> Home</a>
            <a href="../produk.php" class="nav-link"><span style="font-size:1.2em;">🛒</span> Produk</a>
            <a href="orders.php" class="nav-link active">📦 <span>Pesanan</span></a>
            <a href="../about.php" class="nav-link"><span style="font-size:1.2em;">ℹ️</span> About</a>
        </div>
    </nav>
    <section class="admin-panel">
        <h2>Panel Admin - Data Pesanan</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Produk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="6" style="text-align:center; font-style: italic; color:#a1820040;">Belum ada pesanan</td></tr>
                <?php else: foreach ($orders as $i => $o): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($o['nama']) ?></td>
                    <td><?= htmlspecialchars($o['kontak']) ?></td>
                    <td><?= htmlspecialchars($o['produk']) ?></td>
                    <td><?= htmlspecialchars($o['status']) ?></td>
                    <td class="aksi">
                        <?php if ($o['status'] !== 'Sudah diproses'): ?>
                        <a href="?done=<?= $o['id'] ?>" onclick="return confirm('Tandai sudah diproses?')">Selesai</a>
                        <?php endif; ?>
                        <a href="?delete=<?= $o['id'] ?>" onclick="return confirm('Hapus pesanan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </section>
</body>
</html>
