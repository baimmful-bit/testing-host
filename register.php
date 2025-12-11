<?php
session_start();
require_once 'config.php';

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi
    if($password !== $confirm_password) {
        $error = "Password tidak sama!";
    } else {
        // Cek username sudah ada
        $check = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
        if(mysqli_num_rows($check) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Insert ke database
            $query = "INSERT INTO admin (nama, username, password) VALUES ('$nama', '$username', '$hashed')";
            if(mysqli_query($conn, $query)) {
                $success = "Pendaftaran berhasil! Silakan login.";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Admin</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 40px; }
        .box { background: #fff; padding: 25px; max-width: 400px; margin: auto; border-radius: 10px }
        input { width: 100%; padding: 10px; margin-bottom: 10px }
        button { padding: 10px; width: 100%; background: #4CAF50; color: white; border: none }
        .error { background: #f8d7da; padding: 10px; margin-bottom: 10px; color:#721c24 }
        .success { background: #d4edda; padding: 10px; margin-bottom: 10px; color:#155724 }
    </style>
</head>
<body>

<div class="box">
    <h2>Register Admin</h2>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Ulangi Password" required>

        <button type="submit">Daftar</button>
    </form>

    <p style="margin-top:10px;">
        Sudah punya akun? <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>
