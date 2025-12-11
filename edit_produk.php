<?php
session_start();
require_once 'config.php';

// Cek login admin
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Cek ID
if(!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id = intval($_GET['id']); // Gunakan intval untuk keamanan

// Ambil data produk
$query = "SELECT * FROM produk WHERE id = $id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    header("Location: admin.php");
    exit();
}

$produk = mysqli_fetch_assoc($result);

// Ambil kategori
$query_kategori = "SELECT * FROM kategori ORDER BY nama_kategori";
$result_kategori = mysqli_query($conn, $query_kategori);

// Proses update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori_id = intval($_POST['kategori_id']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $nama_umkm = mysqli_real_escape_string($conn, $_POST['nama_umkm']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    $foto_final = $produk['foto']; // Default tetap pakai foto lama
    
    // Proses upload foto jika ada file baru
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $file_type = $_FILES['foto']['type'];
        $file_size = $_FILES['foto']['size'];
        
        // Validasi tipe file
        if(!in_array($file_type, $allowed_types)) {
            $error = "Tipe file tidak diizinkan. Hanya JPG, PNG, dan GIF yang diperbolehkan.";
        }
        // Validasi ukuran file (maksimal 5MB)
        else if($file_size > 5000000) {
            $error = "Ukuran file terlalu besar. Maksimal 5MB.";
        }
        else {
            // Generate nama file unik
            $file_extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $foto_baru = 'produk_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = 'uploads/' . $foto_baru;
            
            // Buat folder uploads jika belum ada
            if(!file_exists('uploads')) {
                mkdir('uploads', 0755, true);
            }
            
            // Upload file
            if(move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                // Hapus foto lama jika ada dan berbeda
                if(!empty($produk['foto']) && $produk['foto'] != $foto_baru && file_exists('uploads/' . $produk['foto'])) {
                    unlink('uploads/' . $produk['foto']);
                }
                $foto_final = $foto_baru; // Gunakan foto baru
            } else {
                $error = "Gagal mengupload foto.";
            }
        }
    }
    
    // Update data produk
    if(!isset($error)) {
        $query = "UPDATE produk SET 
                  nama_produk = '$nama_produk',
                  kategori_id = $kategori_id,
                  harga = $harga,
                  stok = $stok,
                  deskripsi = '$deskripsi',
                  nama_umkm = '$nama_umkm',
                  kontak = '$kontak',
                  alamat = '$alamat',
                  foto = '$foto_final'
                  WHERE id = $id";
        
        if(mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Produk berhasil diupdate!";
            header("Location: admin.php");
            exit();
        } else {
            $error = "Gagal mengupdate produk: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            font-size: 2rem;
        }
        .form-container {
            background: white;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }
        input, select, textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn {
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-right: 0.5rem;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .required {
            color: red;
        }
        .foto-preview {
            margin-top: 1rem;
            margin-bottom: 1rem;
            text-align: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .foto-preview img {
            max-width: 300px;
            max-height: 300px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .foto-preview p {
            margin-top: 0.5rem;
            color: #666;
            font-size: 0.9rem;
        }
        .file-note {
            margin-top: 0.5rem;
            color: #666;
            font-size: 0.85rem;
            font-style: italic;
        }
        .current-photo {
            font-weight: 600;
            color: #667eea;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>✏️ Edit Produk</h1>
        </div>
    </div>

    <div class="container">
        <div class="form-container">
            <?php if(isset($error)): ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Produk <span class="required">*</span></label>
                    <input type="text" name="nama_produk" value="<?php echo htmlspecialchars($produk['nama_produk']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Kategori <span class="required">*</span></label>
                    <select name="kategori_id" required>
                        <option value="">Pilih Kategori</option>
                        <?php while($kat = mysqli_fetch_assoc($result_kategori)): ?>
                            <option value="<?php echo $kat['id']; ?>" 
                                <?php echo ($kat['id'] == $produk['kategori_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Harga (Rp) <span class="required">*</span></label>
                    <input type="number" name="harga" value="<?php echo $produk['harga']; ?>" min="0" step="1" required>
                </div>

                <div class="form-group">
                    <label>Stok <span class="required">*</span></label>
                    <input type="number" name="stok" value="<?php echo $produk['stok']; ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi"><?php echo htmlspecialchars($produk['deskripsi']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Foto Produk</label>
                    
                    <?php if(!empty($produk['foto'])): ?>
                        <div class="foto-preview">
                            <?php if(file_exists('uploads/' . $produk['foto'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($produk['foto']); ?>?v=<?php echo time(); ?>" alt="Foto Produk">
                                <p class="current-photo">📷 Foto saat ini</p>
                            <?php else: ?>
                                <p style="color: #dc3545;">⚠️ File foto tidak ditemukan</p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/jpg,image/gif">
                    <p class="file-note">💡 Upload foto baru untuk mengganti. Kosongkan jika tidak ingin mengubah foto. Max: 5MB (JPG, PNG, GIF)</p>
                </div>

                <div class="form-group">
                    <label>Nama UMKM <span class="required">*</span></label>
                    <input type="text" name="nama_umkm" value="<?php echo htmlspecialchars($produk['nama_umkm']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Kontak (Nomor HP/WhatsApp)</label>
                    <input type="text" name="kontak" value="<?php echo htmlspecialchars($produk['kontak']); ?>" placeholder="Contoh: 081234567890">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat"><?php echo htmlspecialchars($produk['alamat']); ?></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">💾 Update Produk</button>
                    <a href="admin.php" class="btn btn-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>