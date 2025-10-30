<?php
require 'config.php';

$alert = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $token = bin2hex(random_bytes(16));

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $alert = '<div class="alert error">❌ Email sudah digunakan.</div>';
    } else {
        $sql = "INSERT INTO users (fullname, email, password, token, status) 
                VALUES ('$fullname','$email','$password','$token','pending')";
        if (mysqli_query($conn, $sql)) {
            $subject = 'Aktivasi Akun - User Management';
            $activation_link = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/activate.php?token=' . $token;
            $message = "Halo $fullname,\n\nKlik tautan berikut untuk mengaktifkan akun Anda:\n$activation_link\n\nJika tidak mendaftar, abaikan email ini.";
            $headers = 'From: no-reply@localhost' . "\r\n" .
                       'Reply-To: no-reply@localhost' . "\r\n" .
                       'X-Mailer: PHP/' . phpversion();

            @mail($email, $subject, $message, $headers);

            $alert = '<div class="alert success">✅ Registrasi berhasil! Silakan cek email untuk aktivasi akun Anda.</div>';
        } else {
            $alert = '<div class="alert error">⚠️ Gagal registrasi: ' . mysqli_error($conn) . '</div>';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registrasi Admin Gudang</title>
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: linear-gradient(135deg, #74b9ff, #81ecec);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
    }
    .container {
        background: white;
        padding: 2rem 3rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        width: 100%;
        max-width: 400px;
        text-align: center;
    }
    h2 {
        margin-bottom: 1rem;
        color: #0984e3;
    }
    input[type=text], input[type=email], input[type=password] {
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
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        margin-top: 10px;
        transition: background 0.3s;
        width: 100%;
    }
    button:hover {
        background: #74b9ff;
    }
    p {
        margin-top: 1rem;
    }
    a {
        color: #0984e3;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
    .alert {
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: left;
        font-size: 14px;
    }
    .success {
        background-color: #dff9fb;
        border: 1px solid #00b894;
        color: #00b894;
    }
    .error {
        background-color: #ffe6e6;
        border: 1px solid #d63031;
        color: #d63031;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Registrasi Admin Gudang</h2>
    <?= $alert ?>
    <form method="post">
        <input type="text" name="fullname" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email (username)" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login</a></p>
</div>
</body>
</html>
