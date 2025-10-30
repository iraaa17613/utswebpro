<?php
require 'config.php';
$msg = '';
if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    $res = mysqli_query($conn, "SELECT id, status FROM users WHERE token='$token'") or die(mysqli_error($conn));
    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        if ($row['status'] === 'aktif') {
            $msg = 'Akun sudah aktif. Silakan <a href="login.php">login</a>.';
        } else {
            mysqli_query($conn, "UPDATE users SET status='aktif', token=NULL WHERE id=" . (int)$row['id']);
            $msg = 'Akun berhasil diaktivasi. <a href="login.php">Login</a>';
        }
    } else {
        $msg = 'Token tidak valid.';
    }
} else {
    $msg = 'Token tidak ditemukan.';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Aktivasi</title></head><body>
<p><?= $msg ?></p>
</body></html>