<?php
require_once 'config.php';

// RESET TOTAL - Hapus tabel lama dan buat baru
$drop_table = "DROP TABLE IF EXISTS admin";
mysqli_query($conn, $drop_table);

// Buat tabel baru
$create_table = "CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$messages = [];

if(mysqli_query($conn, $create_table)) {
    $messages[] = "✅ Tabel admin berhasil dibuat!";
    
    // Insert admin dengan password hash yang BENAR
    $username = 'admin';
    $password = 'admin123';
    // Buat hash baru
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $nama = 'Administrator';
    
    $query = "INSERT INTO admin (username, password, nama) VALUES ('$username', '$password_hash', '$nama')";
    
    if(mysqli_query($conn, $query)) {
        $messages[] = "✅ Admin berhasil dibuat!";
        
        // TEST LANGSUNG
        $test_query = "SELECT * FROM admin WHERE username = 'admin'";
        $test_result = mysqli_query($conn, $test_query);
        $test_data = mysqli_fetch_assoc($test_result);
        
        if(password_verify('admin123', $test_data['password'])) {
            $messages[] = "✅ TEST BERHASIL - Password 'admin123' COCOK!";
            $messages[] = "✅ LOGIN PASTI BERHASIL!";
        } else {
            $messages[] = "❌ TEST GAGAL - Ada masalah!";
        }
        
    } else {
        $messages[] = "❌ Gagal insert: " . mysqli_error($conn);
    }
    
} else {
    $messages[] = "❌ Gagal buat tabel: " . mysqli_error($conn);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Admin - PASTI BERHASIL</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2rem;
        }
        .icon {
            text-align: center;
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .message {
            padding: 1.2rem;
            margin-bottom: 1rem;
            border-radius: 10px;
            font-size: 1.1rem;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #28a745;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #dc3545;
        }
        .credentials {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin: 2rem 0;
            text-align: center;
        }
        .credentials h2 {
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        .cred-item {
            background: rgba(255,255,255,0.2);
            padding: 1rem;
            margin: 0.5rem 0;
            border-radius: 10px;
            font-size: 1.3rem;
            font-weight: bold;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 1.2rem;
            background: #28a745;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: bold;
            margin-top: 1.5rem;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(40, 167, 69, 0.4);
        }
        .warning {
            background: #fff3cd;
            border: 2px solid #ffc107;
            color: #856404;
            padding: 1.5rem;
            border-radius: 10px;
            margin-top: 2rem;
            text-align: center;
        }
        .warning h3 {
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">🎯</div>
        <h1>Setup Admin Panel</h1>
        
        <?php foreach($messages as $msg): ?>
            <div class="message <?php echo strpos($msg, '✅') !== false ? 'success' : 'error'; ?>">
                <?php echo $msg; ?>
            </div>
        <?php endforeach; ?>
        
        <div class="credentials">
            <h2>🔐 KREDENSIAL LOGIN</h2>
            <div class="cred-item">
                Username: admin
            </div>
            <div class="cred-item">
                Password: admin123
            </div>
        </div>
        
        <a href="login.php" class="btn">LOGIN SEKARANG →</a>
        
        <div class="warning">
            <h3>⚠️ PENTING!</h3>
            <p><strong>HAPUS FILE INI (create_admin.php)</strong></p>
            <p>setelah berhasil login!</p>
        </div>
    </div>
</body>
</html