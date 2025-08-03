<?php
session_start();
include '../koneksi.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user'] = $username;
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Username atau password salah!';
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            background: url('../images/background-login.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        /* Gambar dekoratif di belakang login box */
        .decor-image {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.7);
            width: 500px;
            max-width: 80%;
            opacity: 0.15;
            z-index: 0;
            animation: decorFadeIn 2s ease-out forwards;
        }

        .login-box {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.95);
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 380px;
            text-align: center;
            animation: boxFadeIn 1s ease-out;
        }

        .logo-animated {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 1.2rem;
            box-shadow: 0 3px 8px rgba(0,0,0,0.25);
            animation: logoPopIn 1.2s ease-out, pulse 2.5s infinite ease-in-out;
        }

        h2 {
            color: #b48a00;
            margin-bottom: 1.5rem;
        }

        input {
            width: 100%;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            border: 1px solid #ffecb3;
            border-radius: 10px;
            outline: none;
            font-size: 1rem;
            background: #fefefe;
        }

        button {
            width: 100%;
            padding: 0.75rem;
            background-color: #ffca28;
            border: none;
            color: #5d4037;
            font-weight: bold;
            border-radius: 10px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }

        button:hover {
            background-color: #ffc107;
            transform: scale(1.02);
        }

        button:active {
            background-color: #ffb300;
            transform: scale(0.97);
        }

        .error-message {
            color: red;
            margin-bottom: 1rem;
        }

        p {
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

        @keyframes logoPopIn {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        @keyframes boxFadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes decorFadeIn {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.5);
            }
            to {
                opacity: 0.15;
                transform: translate(-50%, -50%) scale(0.7);
            }
        }
    </style>
</head>
<body>

<!-- Gambar dekoratif -->
<img src="../images/bg-decor.jpg" alt="Background Dekoratif" class="decor-image">

<div class="login-box">
    <img src="../images/loginimages.jpg" alt="Logo Admin" class="logo-animated" />
    <h2>Login Admin</h2>

    <?php if ($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required autofocus />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Login</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Registrasi</a></p>
</div>

</body>
</html>
