<?php
require '../config.php';
if (!isset($_SESSION['user_id'])) { 
    header('Location: ../login.php'); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $stok = (int)$_POST['stok'];
    $harga = (float)$_POST['harga'];

    mysqli_query($conn, "INSERT INTO products (nama, stok, harga) VALUES ('$nama',$stok,$harga)") 
        or die(mysqli_error($conn));

    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Tambah Produk</title>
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
        <h2>➕ Tambah Produk</h2>
        <form method="post">
            <label>Nama Produk</label>
            <input type="text" name="nama" placeholder="Masukkan nama produk" required>

            <label>Stok</label>
            <input type="number" name="stok" min="0" placeholder="Jumlah stok" required>

            <label>Harga</label>
            <input type="number" step="0.01" name="harga" min="0" placeholder="Harga produk" required>

            <button type="submit">Simpan Produk</button>
        </form>
        <a href="index.php">← Kembali ke Daftar Produk</a>
    </div>
</body>
</html>
