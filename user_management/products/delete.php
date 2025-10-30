<?php
require '../config.php';
if (!isset($_SESSION['user_id'])) { 
    header('Location: ../login.php'); 
    exit; 
}

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: index.php');
    exit;
}

// Ambil data produk
$res = mysqli_query($conn, "SELECT nama FROM products WHERE id=$id") or die(mysqli_error($conn));
$product = mysqli_fetch_assoc($res);

// Jika tombol konfirmasi di-klik
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_query($conn, "DELETE FROM products WHERE id=$id") or die(mysqli_error($conn));
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Hapus Produk</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #1e293b, #0f172a);
        color: #f8fafc;
        display: flex;
        height: 100vh;
        justify-content: center;
        align-items: center;
        margin: 0;
    }
    .container {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(12px);
        border-radius: 12px;
        padding: 40px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        width: 400px;
    }
    h2 {
        color: #facc15;
        margin-bottom: 15px;
    }
    p {
        font-size: 15px;
        margin-bottom: 25px;
        color: #cbd5e1;
    }
    .btn {
        padding: 10px 25px;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        cursor: pointer;
        margin: 5px;
        transition: all 0.3s;
    }
    .btn-danger {
        background-color: #ef4444;
        color: white;
    }
    .btn-danger:hover {
        background-color: #dc2626;
    }
    .btn-secondary {
        background-color: #475569;
        color: white;
    }
    .btn-secondary:hover {
        background-color: #334155;
    }
</style>
</head>
<body>
    <div class="container">
        <h2>Konfirmasi Hapus</h2>
        <p>Apakah Anda yakin ingin menghapus produk:<br><b><?= htmlspecialchars($product['nama'] ?? 'Produk Tidak Dikenal') ?></b>?</p>
        <form method="post">
            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
