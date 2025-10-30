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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $stok = (int)$_POST['stok'];
    $harga = (float)$_POST['harga'];
    mysqli_query($conn, "UPDATE products SET nama='$nama', stok=$stok, harga=$harga WHERE id=$id") or die(mysqli_error($conn));
    header('Location: index.php');
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id") or die(mysqli_error($conn));
$row = mysqli_fetch_assoc($res);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Edit Produk</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: #fff;
}
.container {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    border-radius: 15px;
    padding: 40px;
    width: 370px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    text-align: center;
}
h2 {
    margin-bottom: 25px;
    color: #fff;
}
label {
    display: block;
    text-align: left;
    margin: 10px 0 5px;
    font-weight: 500;
}
input {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    outline: none;
    margin-bottom: 15px;
    font-size: 14px;
}
button {
    background: #00b4d8;
    border: none;
    padding: 10px 25px;
    border-radius: 8px;
    color: #fff;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
    width: 100%;
}
button:hover {
    background: #0096c7;
}
a {
    color: #a8dadc;
    text-decoration: none;
    display: inline-block;
    margin-top: 15px;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
    <div class="container">
        <h2>✏️ Edit Produk</h2>
        <form method="post">
            <label>Nama Produk</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>

            <label>Stok</label>
            <input type="number" name="stok" value="<?= $row['stok'] ?>" min="0" required>

            <label>Harga</label>
            <input type="number" step="0.01" name="harga" value="<?= $row['harga'] ?>" min="0" required>

            <button type="submit">💾 Simpan Perubahan</button>
        </form>
        <a href="index.php">← Kembali ke Daftar Produk</a>
    </div>
</body>
</html>
