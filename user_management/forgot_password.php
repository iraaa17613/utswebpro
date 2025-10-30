<?php
require 'config.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $res = mysqli_query($conn, "SELECT id, fullname FROM users WHERE email='$email'") or die(mysqli_error($conn));

    if ($row = mysqli_fetch_assoc($res)) {
        $token = bin2hex(random_bytes(16));
        mysqli_query($conn, "UPDATE users SET token='$token' WHERE id=" . (int)$row['id']);
        $reset_link = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/reset_password.php?token=' . $token;
        $subject = 'Reset Password - User Management';
        $message = "Halo " . $row['fullname'] . ",\n\nKlik tautan berikut untuk mereset password Anda:\n" . $reset_link;
        $headers = 'From: no-reply@localhost' . "\r\n" . 'X-Mailer: PHP/' . phpversion();
        @mail($email, $subject, $message, $headers);

        $msg = '<div class="alert success">✅ Link reset password telah dikirim ke email (jika server email aktif).</div>';
    } else {
        $msg = '<div class="alert error">❌ Email tidak ditemukan.</div>';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lupa Password</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, sans-serif;
        background: linear-gradient(135deg, #74ABE2, #5563DE);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background: #fff;
        padding: 2em 2.5em;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        width: 100%;
        max-width: 400px;
        text-align: center;
    }
    h2 {
        color: #333;
        margin-bottom: 1em;
    }
    label {
        font-weight: 600;
        color: #555;
        display: block;
        text-align: left;
        margin-bottom: 6px;
    }
    input[type="email"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 15px;
        margin-bottom: 1em;
        transition: 0.3s;
    }
    input[type="email"]:focus {
        border-color: #5563DE;
        box-shadow: 0 0 4px rgba(85,99,222,0.4);
        outline: none;
    }
    button {
        width: 100%;
        padding: 10px;
        background-color: #5563DE;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    button:hover {
        background-color: #3b49b5;
    }
    .alert {
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        font-size: 14px;
    }
    .success { background-color: #E8F9EE; color: #2E8B57; border: 1px solid #A5E4B0; }
    .error { background-color: #FCE8E8; color: #B22222; border: 1px solid #F5B5B5; }
    a {
        color: #5563DE;
        text-decoration: none;
        font-weight: 500;
    }
    a:hover { text-decoration: underline; }
</style>
</head>
<body>
    <div class="container">
        <h2>🔐 Lupa Password</h2>
        <?= $msg ?>
        <form method="post">
            <label>Email Anda</label>
            <input type="email" name="email" placeholder="Masukkan email terdaftar" required>
            <button type="submit">Kirim Link Reset</button>
        </form>
        <p style="margin-top:15px;">
            <a href="login.php">⬅ Kembali ke Login</a>
        </p>
    </div>
</body>
</html>
