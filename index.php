<?php
require_once 'config.php';

// Ambil parameter pencarian dan filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$kategori_filter = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;

// Query produk (pakai prepared statement biar aman)
$query = "SELECT p.*, k.nama_kategori 
          FROM produk p 
          LEFT JOIN kategori k ON p.kategori_id = k.id 
          WHERE 1=1";

$params = [];
$types = '';

if ($search !== '') {
    $query .= " AND (p.nama_produk LIKE ? OR p.nama_umkm LIKE ? OR p.deskripsi LIKE ?)";
    $like = "%$search%";
    array_push($params, $like, $like, $like);
    $types .= 'sss';
}

if ($kategori_filter > 0) {
    $query .= " AND p.kategori_id = ?";
    $params[] = $kategori_filter;
    $types .= 'i';
}

$query .= " ORDER BY p.id DESC";

$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Ambil semua kategori
$result_kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk UMKM</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; color: #333; line-height: 1.6; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem 0; box-shadow: 0 2px 20px rgba(0,0,0,0.1); }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .header-content { text-align: center; }
        .header h1 { font-size: 2.5rem; margin-bottom: 0.5rem; font-weight: 700; }
        .header p { font-size: 1.1rem; opacity: 0.9; }

        .search-filter { background: white; padding: 1.5rem; margin: 2rem 0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .search-form { display: flex; gap: 1rem; flex-wrap: wrap; }
        .search-input { flex: 1; min-width: 250px; padding: 0.8rem 1rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; }
        .search-input:focus { outline: none; border-color: #667eea; }
        .select-kategori { padding: 0.8rem 1rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; min-width: 200px; cursor: pointer; background: white; }
        .btn-search { padding: 0.8rem 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .btn-search:hover { transform: translateY(-2px); }
        .btn-reset { padding: 0.8rem 1.5rem; background: #6c757d; color: white; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; display: inline-block; }

        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; margin: 2rem 0; }
        .product-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .product-image { width: 100%; height: 220px; object-fit: cover; background: #f0f0f0; }
        .no-image-placeholder { display: flex; align-items: center; justify-content: center; height: 220px; background: #eee; color: #ccc; font-size: 4rem; }

        .product-info { padding: 1.5rem; }
        .product-category { display: inline-block; background: #e3f2fd; color: #1976d2; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; margin-bottom: 0.8rem; }
        .product-name { font-size: 1.2rem; font-weight: 700; color: #333; margin-bottom: 0.5rem; }
        .product-price { font-size: 1.5rem; font-weight: 700; color: #667eea; margin-bottom: 0.8rem; }
        .product-umkm, .product-stock { color: #666; font-size: 0.9rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; }
        .stock-badge { padding: 0.2rem 0.6rem; border-radius: 12px; font-size: 0.85rem; font-weight: 600; }
        .stock-available { background: #d4edda; color: #155724; }
        .stock-low { background: #fff3cd; color: #856404; }
        .stock-empty { background: #f8d7da; color: #721c24; }
        .product-contact { margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee; }
        .btn-contact { display: block; width: 100%; padding: 0.8rem; background: #25d366; color: white; text-align: center; text-decoration: none; border-radius: 8px; font-weight: 600; }
        .btn-contact:hover { background: #20ba5a; }

        .no-products { text-align: center; padding: 4rem 2rem; background: white; border-radius: 12px; margin: 2rem 0; }
        .no-products-icon { font-size: 5rem; margin-bottom: 1rem; }
        .footer { text-align: center; padding: 2rem; margin-top: 3rem; background: white; border-top: 1px solid #eee; }

        .admin-link {
            position: fixed; bottom: 2rem; right: 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; text-decoration: none; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); transition: transform 0.3s;
        }
        .admin-link:hover { transform: scale(1.1); }

        @media (max-width: 768px) {
            .header h1 { font-size: 1.8rem; }
            .search-form { flex-direction: column; }
            .search-input, .select-kategori, .btn-search, .btn-reset { width: 100%; }
        }
    </style>
</head>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <h1>Katalog Produk UMKM</h1>
                <p>Temukan produk berkualitas dari UMKM lokal</p>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="search-filter">
            <form method="GET" action="" class="search-form">
                <input type="text" name="search" class="search-input" placeholder="Cari produk atau UMKM..." value="<?= htmlspecialchars($search) ?>">
                
                <select name="kategori" class="select-kategori">
                    <option value="0">Semua Kategori</option>
                    <?php while($kat = mysqli_fetch_assoc($result_kategori)): ?>
                        <option value="<?= $kat['id'] ?>" <?= ($kategori_filter == $kat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kat['nama_kategori']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                
                <button type="submit" class="btn-search">Cari</button>
                
                <?php if($search || $kategori_filter): ?>
                    <a href="index.php" class="btn-reset">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if($result->num_rows > 0): ?>
            <div class="products-grid">
                <?php while($produk = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <!-- PERBAIKAN UTAMA: pake kolom 'gambar' bukan 'foto' -->
                        <?php if(!empty($produk['gambar']) && file_exists('uploads/' . $produk['gambar'])): ?>
                            <img src="uploads/<?= htmlspecialchars($produk['gambar']) ?>" 
                                 alt="<?= htmlspecialchars($produk['nama_produk']) ?>" 
                                 class="product-image">
                        <?php else: ?>
                            <div class="no-image-placeholder">No Image</div>
                        <?php endif; ?>
                        
                        <div class="product-info">
                            <span class="product-category"><?= htmlspecialchars($produk['nama_kategori'] ?? 'Umum') ?></span>
                            
                            <h3 class="product-name"><?= htmlspecialchars($produk['nama_produk']) ?></h3>
                            
                            <div class="product-price">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></div>
                            
                            <div class="product-umkm">Store: <?= htmlspecialchars($produk['nama_umkm']) ?></div>
                            
                            <div class="product-stock">
                                Stock: <?= $produk['stok'] ?>
                                <?php if($produk['stok'] > 10): ?>
                                    <span class="stock-badge stock-available">Tersedia</span>
                                <?php elseif($produk['stok'] > 0): ?>
                                    <span class="stock-badge stock-low">Terbatas</span>
                                <?php else: ?>
                                    <span class="stock-badge stock-empty">Habis</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if($produk['deskripsi']): ?>
                                <p style="margin-top:1rem;color:#666;font-size:0.9rem;line-height:1.5;">
                                    <?= nl2br(htmlspecialchars(substr($produk['deskripsi'], 0, 100))) ?>
                                    <?= strlen($produk['deskripsi']) > 100 ? '...' : '' ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if($produk['kontak']): ?>
                                <div class="product-contact">
                                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $produk['kontak']) ?>?text=Halo,%20saya%20tertarik%20dengan%20<?= urlencode($produk['nama_produk']) ?>" 
                                       target="_blank" class="btn-contact">
                                        Hubungi via WhatsApp
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-products">
                <div class="no-products-icon">Search</div>
                <h3>Produk tidak ditemukan</h3>
                <p>Coba gunakan kata kunci lain atau pilih kategori berbeda</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="footer">
        <p>© 2025 Katalog UMKM. Dibuat dengan ❤️ untuk UMKM Indonesia</p>
    </div>  

    <!-- TOMBOL ADMIN MASIH ADA DI POJOK KANAN BAWAH -->
    <a href="login.php" class="admin-link" title="Admin Panel">Settings</a> 