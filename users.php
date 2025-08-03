<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

include '../koneksi.php';

$msg = '';

// Hapus user
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmtDelete = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmtDelete->bind_param("i", $id);
    $stmtDelete->execute();
    $stmtDelete->close();
    header('Location: users.php');
    exit;
}

// Ambil semua user
$users = [];
$result = mysqli_query($conn, "SELECT id, username, password FROM users ORDER BY id ASC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola User Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #fff8e1, #fff3cd);
            font-family: 'Segoe UI', sans-serif;
        }
        .login-box {
            max-width: 850px;
            margin: 4rem auto;
            background: rgba(255, 251, 231, 0.95);
            padding: 2.5rem 2rem;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(4px);
        }
        h2 {
            text-align: center;
            color: #a67900;
            font-size: 1.8rem;
            margin-bottom: 2rem;
            text-shadow: 0 1px 0 #fff;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #ffecb3;
            color: #5c3d00;
            font-weight: 600;
        }
        tr:hover {
            background-color: #fff8e1;
        }
        td a {
            color: #ff8f00;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        td a:hover {
            color: #e65100;
            text-decoration: underline;
        }
        .back-link {
            display: inline-block;
            margin-top: 2rem;
            color: #795548;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
            transition: color 0.3s;
        }
        .back-link:hover {
            color: #4e342e;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-box {
                margin: 2rem 1rem;
                padding: 1.5rem;
            }
            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<div class="login-box">
    <h2>Kelola User Admin</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Password (hash)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="4" style="text-align:center;">Belum ada user</td></tr>
            <?php else: foreach ($users as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($u['username']) ?></td>
                    <td style="font-size: 10px; word-break: break-all;"><?= htmlspecialchars($u['password']) ?></td>
                    <td>
                        <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Hapus user ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>

    <p><a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a></p>
</div>
</body>
</html>
