<?php
session_start();
require_once 'config.php';

// Jika sudah login
if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Cek username
    $query = "SELECT * FROM admin WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 0) {
        $error = "Username tidak ditemukan!";
    } else {
        $admin = mysqli_fetch_assoc($result);

        // Cek password
        if(password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_nama'] = $admin['nama'];

            header("Location: admin.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Login Admin</title>
    <style>
        body { font-family: Arial; background: #eef0f4; padding: 40px; }
        .box { background: #fff; padding: 25px; max-width: 400px; margin: auto; border-radius: 10px }
        input { width: 100%; padding: 10px; margin-bottom: 10px }
        button { padding: 10px; width: 100%; background: #667eea; color: white; border: none }
        .error { background: #f8d7da; padding: 10px; margin-bottom: 10px }
    </style>
</head>
<body>

<div class="box">
    <h2>Login Admin</h2>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required autofocus>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Masuk</button>
    </form>

    <p style="margin-top:10px;">
        Belum punya akun? <a href="register.php">Daftar Admin</a>
    </p>
</div>

</body>
</html>
