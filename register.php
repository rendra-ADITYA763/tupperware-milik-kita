<?php
session_start();
include '../koneksi.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username === '' || $password === '') {
        $error = 'Username dan Password wajib diisi.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Username sudah terdaftar!';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $insert->bind_param("ss", $username, $hashedPassword);
            if ($insert->execute()) {
                header('Location: login.php');
                exit;
            } else {
                $error = 'Gagal registrasi!';
            }
            $insert->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Registrasi Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            overflow: hidden;
            background: #f4f4f4;
            position: relative;
        }

        .parallax-bg {
            background: url('../images/background-register.jpg') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            position: absolute;
            width: 100%;
            height: 120%;
            z-index: -3;
            animation: scrollBg 80s linear infinite;
        }

        .decor-img {
            position: absolute;
            bottom: 10%;
            right: 10%;
            width: 300px;
            opacity: 0.08;
            animation: floatDecor 12s ease-in-out infinite alternate;
            z-index: -2;
        }

        .register-box {
            max-width: 400px;
            margin: auto;
            margin-top: 8vh;
            background: rgba(255, 255, 255, 0.96);
            padding: 2.5rem;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            animation: fadeZoom 0.9s ease;
        }

        h2 {
            text-align: center;
            color: #b48a00;
            margin-bottom: 1.5rem;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 1rem;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 0.75rem 1rem;
            margin-bottom: 1.2rem;
            border-radius: 12px;
            border: 1px solid #ffe082;
            font-size: 1rem;
        }

        button {
            width: 100%;
            padding: 0.8rem;
            background: #ffc107;
            color: #5d4037;
            font-weight: bold;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.15s ease;
        }

        button:hover {
            background: #ffb300;
            transform: scale(1.02);
        }

        button:active {
            transform: scale(0.98);
        }

        p {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.95rem;
        }

        a {
            color: #b48a00;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        @keyframes fadeZoom {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        @keyframes scrollBg {
            0% { background-position: center 0; }
            100% { background-position: center 1000px; }
        }

        @keyframes floatDecor {
            0% { transform: translateY(0); }
            100% { transform: translateY(-10px) rotate(1deg); }
        }

        @media (max-width: 480px) {
            .register-box {
                padding: 2rem;
                margin-top: 5vh;
            }
        }
    </style>
</head>
<body>

<div class="parallax-bg"></div>
<img src="../images/decor-register.png" alt="decor" class="decor-img" />

<div class="register-box">
    <h2>Registrasi Admin</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Registrasi</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login</a></p>
</div>

</body>
</html>
