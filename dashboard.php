<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        * {
            margin: 0; padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            background: #f2f2f2;
            overflow: hidden;
        }

        .background {
            background: url('../images/bg-dashboard.jpg') no-repeat center center fixed;
            background-size: cover;
            position: absolute;
            width: 100%;
            height: 120%;
            z-index: -1;
            animation: bgScroll 100s linear infinite;
        }

        @keyframes bgScroll {
            0% { background-position: center 0; }
            100% { background-position: center 1000px; }
        }

        .dashboard-box {
            max-width: 520px;
            margin: 8vh auto;
            background: rgba(255, 255, 255, 0.94);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            text-align: center;
            animation: fadeZoom 0.9s ease;
        }

        @keyframes fadeZoom {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        h2 {
            font-size: 1.8rem;
            color: #b48a00;
            margin-bottom: 1.8rem;
        }

        .dashboard-box a {
            display: block;
            padding: 0.9rem;
            margin-top: 1rem;
            background: #ffe082;
            color: #5d4037;
            font-weight: bold;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .dashboard-box a:hover {
            background: #ffc107;
            transform: scale(1.04);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 600px) {
            .dashboard-box {
                margin: 5vh 1rem;
                padding: 2rem;
            }
        }
    </style>
</head>
<body>

<div class="background"></div>

<div class="dashboard-box">
    <h2>Selamat datang, <?= htmlspecialchars($_SESSION['user']) ?>!</h2>
    <a href="../index.php">🏠 Home</a>
    <a href="users.php">👤 Kelola User Admin</a>
    <a href="logout.php">🚪 Logout</a>
</div>

</body>
</html>
