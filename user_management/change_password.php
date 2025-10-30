<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { 
    header('Location: login.php'); 
    exit; 
}
$user_id = (int)$_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];

    $res = mysqli_query($conn, "SELECT password FROM users WHERE id=$user_id");
    $row = mysqli_fetch_assoc($res);

    if (!password_verify($old, $row['password'])) {
        $msg = '<div class="alert error">❌ Password lama salah.</div>';
    } else {
        $hash = password_hash($new, PASSWORD_BCRYPT);
        mysqli_query($conn, "UPDATE users SET password='$hash' WHERE id=$user_id");
        $msg = '<div class="alert success">✅ Password berhasil diubah.</div>';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Ubah Password</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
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
    width: 350px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
}
h2 {
    margin-bottom: 20px;
    color: #fff;
}
label {
    display: block;
    text-align: left;
    margin: 10px 0 5px;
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
}
button:hover {
    background: #0096c7;
}
.alert {
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
}
.alert.success {
    background-color: rgba(0, 255, 127, 0.2);
    color: #9affb2;
    border: 1px solid #00ff7f;
}
.alert.error {
    background-color: rgba(255, 0, 0, 0.2);
    color: #ff8a8a;
    border: 1px solid #ff4d4d;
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
        <h2>🔒 Ubah Password</h2>
        <?= $msg ?>
        <form method="post">
            <label>Password Lama</label>
            <input type="password" name="old_password" required>

            <label>Password Baru</label>
            <input type="password" name="new_password" required>

            <button type="submit">Ubah Password</button>
        </form>
        <a href="profile.php">← Kembali ke Profil</a>
    </div>
</body>
</html>
