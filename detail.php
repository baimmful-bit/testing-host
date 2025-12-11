<?php
require_once 'config.php';

// Ambil ID produk dari URL
$id = isset($_GET['id']) ? clean_input($_GET['id']) : 0;

// Query detail produk
$query = "SELECT p.*, k.nama_kategori 
          FROM produk p 
          LEFT JOIN kategori k ON p.kategori_id = k.id 
          WHERE p.id = '$id'";
$result = mysqli_query($conn, $query);

// Cek apakah produk ditemukan
if(mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$produk = mysqli_fetch_assoc($result);

// Ambil produk terkait (kategori sama)
$query_related = "SELECT * FROM produk 
                  WHERE kategori_id = '{$produk['kategori_id']}' 
                  AND id != '$id' 
                  LIMIT 4";
$result_related = mysqli_query($conn, $query_related);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($produk['nama_produk']); ?> - Detail Produk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #333;
        }
        
        .header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 1.5rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .breadcrumb a {
            color: white;
            text-decoration: none;
            opacity: 0.9;
        }
        
        .breadcrumb a:hover {
            opacity: 1;
            text-decoration: underline;
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: white;
            color: #28a745;
            padding: 0.8rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            margin: 1rem 0;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .back-btn:hover {
            transform: translateX(-5px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .detail-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin: 2rem 0;
        }
        
        .image-section {
            position: relative;
        }
        
        .main-image {
            width: 100%;
            height: 500px;
            border-radius: 10px;
            overflow: hidden;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .no-image-large {
            font-size: 8rem;
            color: #ccc;
        }
        
        .info-section {
            display: flex;
            flex-direction: column;
        }
        
        .category-badge {
            display: inline-block;
            background: #e7f5ec;
            color: #28a745;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            font-weight: 600;
            width: fit-content;
        }
        
        .product-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .product-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: #28a745;
            margin-bottom: 1.5rem;
        }
        
        .info-grid {
            display: grid;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #28a745;
        }
        
        .info-icon {
            font-size: 1.5rem;
            width: 40px;
            text-align: center;
        }
        
        .info-content {
            flex: 1;
        }
        
        .info-label {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 0.2rem;
        }
        
        .info-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
        }
        
        .stock-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .stock-available {
            background: #d4edda;
            color: #155724;
        }
        
        .stock-low {
            background: #fff3cd;
            color: #856404;
        }
        
        .stock-empty {
            background: #f8d7da;
            color: #721c24;
        }
        
        .description-section {
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #333;
            border-bottom: 2px solid #28a745;
            padding-bottom: 0.5rem;
        }
        
        .description-text {
            line-height: 1.8;
            color: #555;
            font-size: 1rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: auto;
        }
        
        .btn {
            flex: 1;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-width: 200px;
        }
        
        .btn-whatsapp {
            background: #25D366;
            color: white;
        }
        
        .btn-whatsapp:hover {
            background: #20ba5a;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
        }
        
        .btn-call {
            background: #007bff;
            color: white;
        }
        
        .btn-call:hover {
            background: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
        }
        
        .seller-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        
        .seller-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .seller-info {
            display: grid;
            gap: 0.8rem;
        }
        
        .seller-item {
            display: flex;
            align-items: flex-start;
            gap: 0.8rem;
        }
        
        .seller-icon {
            font-size: 1.2rem;
            margin-top: 0.2rem;
        }
        
        .seller-text {
            flex: 1;
            line-height: 1.6;
        }
        
        .related-products {
            margin: 3rem 0;
        }
        
        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .related-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
        }
        
        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
        .related-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .related-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .related-info {
            padding: 1rem;
        }
        
        .related-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .related-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #28a745;
        }
        
        @media (max-width: 768px) {
            .detail-container {
                grid-template-columns: 1fr;
            }
            
            .main-image {
                height: 350px;
            }
            
            .product-title {
                font-size: 1.5rem;
            }
            
            .product-price {
                font-size: 2rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
            
            .related-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.php">🏠 Beranda</a>
                <span>›</span>
                <span><?php echo htmlspecialchars($produk['nama_produk']); ?></span>
            </div>
        </div>
    </div>

    <div class="container">
        <a href="index.php" class="back-btn">← Kembali ke Katalog</a>

        <div class="detail-container">
            <!-- Image Section -->
            <div class="image-section">
                <div class="main-image">
                    <?php if(!empty($produk['gambar']) && file_exists('uploads/' . $produk['gambar'])): ?>
                        <img src="uploads/<?php echo $produk['gambar']; ?>" 
                             alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>">
                    <?php else: ?>
                        <div class="no-image-large">📦</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Info Section -->
            <div class="info-section">
                <?php if($produk['nama_kategori']): ?>
                    <span class="category-badge"><?php echo $produk['nama_kategori']; ?></span>
                <?php endif; ?>
                
                <h1 class="product-title"><?php echo htmlspecialchars($produk['nama_produk']); ?></h1>
                
                <div class="product-price">
                    Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-icon">📦</div>
                        <div class="info-content">
                            <div class="info-label">Stok Tersedia</div>
                            <div class="info-value">
                                <?php 
                                if($produk['stok'] > 10) {
                                    echo '<span class="stock-badge stock-available">' . $produk['stok'] . ' Unit</span>';
                                } elseif($produk['stok'] > 0) {
                                    echo '<span class="stock-badge stock-low">Tinggal ' . $produk['stok'] . ' Unit</span>';
                                } else {
                                    echo '<span class="stock-badge stock-empty">Stok Habis</span>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if($produk['deskripsi']): ?>
                    <div class="description-section">
                        <div class="section-title">📝 Deskripsi Produk</div>
                        <div class="description-text">
                            <?php echo nl2br(htmlspecialchars($produk['deskripsi'])); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Seller Info -->
                <div class="seller-card">
                    <div class="seller-title">🏪 Informasi Penjual</div>
                    <div class="seller-info">
                        <div class="seller-item">
                            <div class="seller-icon">🏢</div>
                            <div class="seller-text">
                                <strong><?php echo htmlspecialchars($produk['nama_umkm']); ?></strong>
                            </div>
                        </div>
                        
                        <?php if($produk['kontak']): ?>
                            <div class="seller-item">
                                <div class="seller-icon">📱</div>
                                <div class="seller-text">
                                    <?php echo htmlspecialchars($produk['kontak']); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($produk['alamat']): ?>
                            <div class="seller-item">
                                <div class="seller-icon">📍</div>
                                <div class="seller-text">
                                    <?php echo nl2br(htmlspecialchars($produk['alamat'])); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <?php if($produk['kontak']): ?>
                        <a href="https://wa.me/62<?php echo ltrim($produk['kontak'], '0'); ?>?text=Halo, saya tertarik dengan produk *<?php echo urlencode($produk['nama_produk']); ?>* dengan harga Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>. Apakah masih tersedia?" 
                           class="btn btn-whatsapp" target="_blank">
                            💬 Chat via WhatsApp
                        </a>
                        <a href="tel:<?php echo $produk['kontak']; ?>" class="btn btn-call">
                            📞 Telepon Sekarang
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if(mysqli_num_rows($result_related) > 0): ?>
            <div class="related-products">
                <h2 class="section-title">🔍 Produk Terkait</h2>
                <div class="related-grid">
                    <?php while($related = mysqli_fetch_assoc($result_related)): ?>
                        <a href="detail.php?id=<?php echo $related['id']; ?>" class="related-card">
                            <div class="related-image">
                                <?php if(!empty($related['gambar']) && file_exists('uploads/' . $related['gambar'])): ?>
                                    <img src="uploads/<?php echo $related['gambar']; ?>" 
                                         alt="<?php echo htmlspecialchars($related['nama_produk']); ?>">
                                <?php else: ?>
                                    <div style="font-size: 4rem; color: #ccc;">📦</div>
                                <?php endif; ?>
                            </div>
                            <div class="related-info">
                                <div class="related-name"><?php echo htmlspecialchars($related['nama_produk']); ?></div>
                                <div class="related-price">
                                    Rp <?php echo number_format($related['harga'], 0, ',', '.'); ?>
                                </div>
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>