<?php
require '../config.php';
if (!isset($_SESSION['user_id'])) { 
    header('Location: ../login.php'); 
    exit; 
}
$res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Produk - Admin Gudang</title>
<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background: linear-gradient(to right, #2c3e50, #4ca1af);
        color: #333;
    }
    .container {
        max-width: 1000px;
        margin: 60px auto;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 30px 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        color: #fff;
    }
    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #fff;
        letter-spacing: 1px;
    }
    .actions {
        text-align: center;
        margin-bottom: 20px;
    }
    .btn {
        display: inline-block;
        background: #4ca1af;
        color: white;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 6px;
        margin: 5px;
        transition: 0.3s;
    }
    .btn:hover {
        background: #2c3e50;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(255,255,255,0.1);
        overflow: hidden;
        border-radius: 12px;
    }
    th, td {
        padding: 12px 15px;
        text-align: center;
    }
    th {
        background: rgba(0,0,0,0.2);
        color: #fff;
        font-weight: 600;
        text-transform: uppercase;
    }
    tr:nth-child(even) {
        background: rgba(255,255,255,0.1);
    }
    tr:hover {
        background: rgba(76,161,175,0.3);
        transition: 0.3s;
    }
    a.action-link {
        color: #ffeb3b;
        text-decoration: none;
        margin: 0 6px;
        font-weight: 500;
    }
    a.action-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="container">
        <h2>📦 Data Produk</h2>
        <div class="actions">
            <a href="add.php" class="btn">➕ Tambah Produk</a>
            <a href="../dashboard.php" class="btn">🏠 Kembali ke Dashboard</a>
        </div>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
            <?php 
            $no = 1;
            while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= $row['stok'] ?></td>
                <td>Rp <?= number_format($row['harga'],2,',','.') ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="action-link">✏️ Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="action-link" onclick="return confirm('Yakin ingin menghapus produk ini?')">🗑️ Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
