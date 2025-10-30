<?php
session_start();
require 'config.php';

$alert = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT id, fullname, password, status FROM users WHERE email='$email'") or die(mysqli_error($conn));
    if ($row = mysqli_fetch_assoc($res)) {
        if ($row['status'] !== 'aktif') {
            $alert = '<div class="alert warning">⚠️ Akun belum aktif. Cek email untuk aktivasi.</div>';
        } elseif (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            header('Location: dashboard.php');
            exit;
        } else {
            $alert = '<div class="alert error">❌ Password salah.</div>';
        }
    } else {
        $alert = '<div class="alert error">❌ Email tidak ditemukan.</div>';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Admin Gudang</title>
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: linear-gradient(135deg, #74b9ff, #81ecec);
        height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .container {
        background: white;
        padding: 2rem 3rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        width: 100%;
        max-width: 380px;
        text-align: center;
    }
    h2 {
        color: #0984e3;
        margin-bottom: 1rem;
    }
    input[type=email], input[type=password] {
        width: 100%;
        padding: 10px 12px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.3s;
    }
    input:focus {
        border-color: #0984e3;
        box-shadow: 0 0 5px #0984e3;
        outline: none;
    }
    button {
        background: #0984e3;
        color: white;
        border: none;
        padding: 10px;
        width: 100%;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        transition: background 0.3s;
        margin-top: 10px;
    }
    button:hover {
        background: #74b9ff;
    }
    .alert {
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: left;
        font-size: 14px;
    }
    .alert.error {
        background-color: #ffe6e6;
        border: 1px solid #d63031;
        color: #d63031;
    }
    .alert.warning {
        background-color: #fff8e1;
        border: 1px solid #f39c12;
        color: #f39c12;
    }
    p {
        margin-top: 1rem;
        font-size: 14px;
    }
    a {
        color: #0984e3;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Login Admin Gudang</h2>
    <?= $alert ?>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p><a href="forgot_password.php">Lupa Password?</a></p>
    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</div>
</body>
</html>
