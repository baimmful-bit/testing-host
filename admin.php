<?php
session_start();
require_once 'config.php';

// Cek apakah user sudah login
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle Delete
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Ambil nama file gambar
    $query_img = "SELECT gambar FROM produk WHERE id = $id";
    $result_img = mysqli_query($conn, $query_img);
    $row_img = mysqli_fetch_assoc($result_img);
    
    // Hapus file gambar jika ada
    if(!empty($row_img['gambar']) && file_exists('uploads/' . $row_img['gambar'])) {
        unlink('uploads/' . $row_img['gambar']);
    }
    
    // Hapus dari database
    $query = "DELETE FROM produk WHERE id = $id";
    if(mysqli_query($conn, $query)) {
        $success = "Produk berhasil dihapus!";
    } else {
        $error = "Gagal menghapus produk!";
    }
}

// Ambil semua produk
$query = "SELECT p.*, k.nama_kategori 
          FROM produk p 
          LEFT JOIN kategori k ON p.kategori_id = k.id 
          ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Katalog UMKM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8f9fa;
            color: #2d3748;
        }
        
        /* Header dengan Logout */
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .header-title {
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .admin-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 0.4rem 0.875rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 25px;
        }
        
        .btn-logout {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        
        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-1px);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        
        /* Action Bar */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #2d3748;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.75rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        /* Alert */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        /* Table */
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f8f9fa;
        }
        
        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #4a5568;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 1rem;
            border-top: 1px solid #e2e8f0;
        }
        
        tbody tr {
            transition: background 0.2s;
        }
        
        tbody tr:hover {
            background: #f8f9fa;
        }
        
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .product-name {
            font-weight: 600;
            color: #2d3748;
        }
        
        .category-badge {
            display: inline-block;
            padding: 0.3rem 0.75rem;
            background: #e3f2fd;
            color: #1976d2;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .stock-value {
            font-weight: 600;
        }
        
        .stock-good {
            color: #28a745;
        }
        
        .stock-low {
            color: #ffc107;
        }
        
        .stock-empty {
            color: #dc3545;
        }
        
        .action-btns {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-sm {
            padding: 0.5rem 0.875rem;
            font-size: 0.85rem;
        }
        
        .btn-edit {
            background: #17a2b8;
            color: white;
        }
        
        .btn-edit:hover {
            background: #138496;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .header-right {
                width: 100%;
                justify-content: space-between;
            }
            
            .action-bar {
                flex-direction: column;
                align-items: stretch;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .table-container {
                overflow-x: auto;
            }
            
            table {
                min-width: 800px;
            }
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="header-content">
            <div class="header-left">
                <h1 class="header-title">⚙️ Admin Panel</h1>
                <span class="admin-badge">Administrator</span>
            </div>
            <div class="header-right">
                <div class="user-info">
                    <span>👤</span>
                    <span><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin'; ?></span>
                </div>
                <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">
                    <span>🚪</span>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Action Bar -->
        <div class="action-bar">
            <h2 class="page-title">📦 Daftar Produk</h2>
            <div class="action-buttons">
                <a href="index.php" class="btn btn-secondary">
                    <span>🏠</span>
                    <span>Lihat Katalog</span>
                </a>
                <a href="tambah_produk.php" class="btn btn-primary">
                    <span>➕</span>
                    <span>Tambah Produk</span>
                </a>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if(isset($success)): ?>
            <div class="alert alert-success">
                <span>✅</span>
                <span><?php echo $success; ?></span>
            </div>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <div class="alert alert-error">
                <span>❌</span>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <!-- Products Table -->
        <div class="table-container">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>UMKM</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($produk = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <?php if(!empty($produk['gambar']) && file_exists('uploads/' . $produk['gambar'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($produk['gambar']); ?>" 
                                             alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" 
                                             class="product-img">
                                    <?php else: ?>
                                        <div style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                            📦
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="product-name">
                                        <?php echo htmlspecialchars($produk['nama_produk']); ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="category-badge">
                                        <?php echo htmlspecialchars($produk['nama_kategori']); ?>
                                    </span>
                                </td>
                                <td>
                                    <strong>Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></strong>
                                </td>
                                <td>
                                    <span class="stock-value <?php 
                                        if($produk['stok'] > 10) echo 'stock-good';
                                        elseif($produk['stok'] > 0) echo 'stock-low';
                                        else echo 'stock-empty';
                                    ?>">
                                        <?php echo $produk['stok']; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($produk['nama_umkm']); ?></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="edit_produk.php?id=<?php echo $produk['id']; ?>" 
                                           class="btn btn-edit btn-sm">
                                            ✏️ Edit
                                        </a>
                                        <a href="admin.php?delete=<?php echo $produk['id']; ?>" 
                                           class="btn btn-delete btn-sm"
                                           onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                            🗑️ Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">📦</div>
                    <h3>Belum ada produk</h3>
                    <p>Mulai tambahkan produk pertama Anda</p>
                    <br>
                    <a href="tambah_produk.php" class="btn btn-primary">
                        <span>➕</span>
                        <span>Tambah Produk</span>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto hide alert after 3 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 3000);
    </script>
</body>
</html>