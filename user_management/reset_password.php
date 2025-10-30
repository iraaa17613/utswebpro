<?php
require 'config.php';
$msg='';
$allow=false;
if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    $res = mysqli_query($conn, "SELECT id FROM users WHERE token='$token'") or die(mysqli_error($conn));
    if ($row = mysqli_fetch_assoc($res)) {
        $allow=true;
        $userid = (int)$row['id'];
    } else {
        $msg = '<div style="color:red;">Token tidak valid.</div>';
    }
} else {
    $msg = '<div style="color:orange;">Token tidak ditemukan.</div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $allow) {
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    mysqli_query($conn, "UPDATE users SET password='$password', token=NULL WHERE id=$userid");
    $msg = '<div style="color:green;">Password berhasil diubah. <a href="login.php">Login</a></div>';
    $allow=false;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Reset Password</title></head><body>
<h2>Reset Password</h2>
<?= $msg ?>
<?php if ($allow): ?>
<form method="post">
  <label>Password Baru</label><br>
  <input type="password" name="password" required><br><br>
  <button type="submit">Simpan</button>
</form>
<?php endif; ?>
</body></html>