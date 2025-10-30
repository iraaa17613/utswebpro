<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin Gudang</title>
<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background: linear-gradient(to right, #2c3e50, #4ca1af);
        color: #333;
    }
    .sidebar {
        width: 240px;
        height: 100vh;
        background-color: #1e2a38;
        position: fixed;
        top: 0;
        left: 0;
        padding-top: 40px;
        box-shadow: 2px 0 10px rgba(0,0,0,0.3);
    }
    .sidebar h2 {
        color: #fff;
        text-align: center;
        margin-bottom: 40px;
        font-size: 20px;
        letter-spacing: 1px;
    }
    .sidebar a {
        display: block;
        padding: 12px 25px;
        color: #dcdcdc;
        text-decoration: none;
        font-size: 15px;
        transition: background 0.3s, color 0.3s;
    }
    .sidebar a:hover {
        background-color: #4ca1af;
        color: #fff;
    }
    .main {
        margin-left: 240px;
        padding: 40px;
        color: #fff;
    }
    .card {
        background: rgba(255,255,255,0.15);
        border-radius: 12px;
        padding: 30px;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        max-width: 700px;
    }
    .card h2 {
        margin-top: 0;
        color: #fff;
        font-size: 28px;
    }
    .btn {
        display: inline-block;
        margin-top: 20px;
        background: #4ca1af;
        color: #fff;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.3s;
    }
    .btn:hover {
        background: #2c3e50;
    }
</style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Gudang</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="products/index.php">📦 Kelola Produk</a>
        <a href="profile.php">👤 Profil</a>
        <a href="logout.php" style="color:#ff6b6b;">🚪 Logout</a>
    </div>

    <div class="main">
        <div class="card">
            <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['fullname']) ?> 👋</h2>
            <p>Anda telah masuk ke Dashboard Admin Gudang. Silakan pilih menu di sidebar untuk mengelola data produk atau memperbarui profil Anda.</p>
            <a href="products/index.php" class="btn">Mulai Kelola Produk</a>
        </div>
    </div>
</body>
</html>
