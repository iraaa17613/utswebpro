<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { 
    header('Location: login.php'); 
    exit; 
}

$user_id = (int)$_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    mysqli_query($conn, "UPDATE users SET fullname='$fullname' WHERE id=$user_id");
    $_SESSION['fullname'] = $fullname;
    $msg = '<div class="alert success">✅ Profil berhasil diperbarui.</div>';
}

$res = mysqli_query($conn, "SELECT fullname, email FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Saya - Admin Gudang</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #2c3e50, #4ca1af);
        margin: 0;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
    }
    .profile-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        padding: 40px 50px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        max-width: 400px;
        width: 100%;
    }
    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #fff;
    }
    label {
        font-weight: 500;
        display: block;
        margin-bottom: 6px;
    }
    input[type="text"],
    input[type="email"] {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 15px;
        border: none;
        border-radius: 8px;
        outline: none;
        background: rgba(255,255,255,0.8);
        font-size: 15px;
    }
    input[readonly] {
        background: rgba(255,255,255,0.6);
        color: #555;
    }
    button {
        width: 100%;
        background: #4ca1af;
        border: none;
        padding: 12px;
        color: #fff;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #2c3e50;
    }
    .alert {
        padding: 10px 14px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: center;
    }
    .alert.success {
        background: rgba(76, 175, 80, 0.2);
        border: 1px solid #4CAF50;
    }
    .links {
        text-align: center;
        margin-top: 20px;
    }
    .links a {
        color: #ffeb3b;
        text-decoration: none;
        font-weight: 500;
        margin: 0 6px;
    }
    .links a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="profile-card">
        <h2>👤 Profil Saya</h2>
        <?= $msg ?>
        <form method="post">
            <label>Nama Lengkap</label>
            <input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>

            <label>Email</label>
            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>

            <button type="submit">💾 Simpan Perubahan</button>
        </form>

        <div class="links">
            <a href="change_password.php">🔑 Ubah Password</a> |
            <a href="dashboard.php">🏠 Kembali</a>
        </div>
    </div>
</body>
</html>
