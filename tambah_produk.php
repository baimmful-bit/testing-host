<?php
require_once 'config.php';

// Inisialisasi variabel pesan
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {

    $nama      = trim($_POST['nama_produk']);
    $umkm      = trim($_POST['nama_umkm']);
    $harga     = (int)$_POST['harga'];
    $stok      = (int)$_POST['stok'];
    $deskripsi = trim($_POST['deskripsi']);
    $kategori  = (int)$_POST['kategori_id'];
    $kontak    = trim($_POST['kontak']);

    // Validasi sederhana
    if (empty($nama) || empty($umkm) || $harga <= 0 || $stok < 0 || $kategori <= 0) {
        $error = "Harap isi semua field wajib dengan benar.";
    } else {
        // --- Upload Gambar ---
        $gambar = '';
        if (!empty($_FILES['gambar']['name'])) {
            $file      = $_FILES['gambar'];
            $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed   = ['jpg', 'jpeg', 'png', 'gif'];
            $max_size  = 5 * 1024 * 1024; // 5MB

            // Cek ekstensi + ukuran + tipe MIME
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            $valid_mime = [
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png'  => 'image/png',
                'gif'  => 'image/gif'
            ];

            if (!in_array($ext, $allowed) || 
                $file['size'] > $max_size || 
                !in_array($mime, $valid_mime)) {
                $error = "Gambar tidak valid (hanya JPG, PNG, GIF ≤ 5MB).";
            } else {
                $gambar = uniqid('prod_') . '.' . $ext;
                move_uploaded_file($file['tmp_name'], 'uploads/' . $gambar);
            }
        }

        if (empty($error)) {
            // Prepared statement (lebih aman)
            $stmt = $conn->prepare("INSERT INTO produk 
                (nama_produk, nama_umkm, harga, stok, deskripsi, kategori_id, kontak, gambar) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssidisss", $nama, $umkm, $harga, $stok, $deskripsi, $kategori, $kontak, $gambar);

            if ($stmt->execute()) {
                $success = "Produk berhasil ditambahkan!";
            } else {
                $error = "Gagal menyimpan produk: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// Ambil data kategori
$kategori_result = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .card { max-width: 700px; margin: 40px auto; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-primary { background: #0d6efd; }
        .preview-img { max-width: 100%; max-height: 200px; object-fit: cover; border-radius: 8px; margin-top: 10px; display: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="card border-0">
        <div class="card-header bg-primary text-white text-center py-4">
            <h3 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru</h3>
        </div>
        <div class="card-body p-5">

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> <?= $success ?>
                    <a href="index.php" class="btn btn-sm btn-outline-success float-end">Kembali ke Daftar</a>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?= $error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="nama_produk" class="form-control" required value="<?= htmlspecialchars($_POST['nama_produk'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama UMKM <span class="text-danger">*</span></label>
                        <input type="text" name="nama_umkm" class="form-control" required value="<?= htmlspecialchars($_POST['nama_umkm'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="harga" min="1" class="form-control" required value="<?= $_POST['harga'] ?? '' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" name="stok" min="0" class="form-control" required value="<?= $_POST['stok'] ?? '' ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" class="form-control"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while ($k = mysqli_fetch_assoc($kategori_result)): ?>
                                <option value="<?= $k['id'] ?>" <?= (isset($_POST['kategori_id']) && $_POST['kategori_id'] == $k['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k['nama_kategori']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kontak WhatsApp</label>
                        <input type="text" name="kontak" placeholder="08xxxxxxxxxx" class="form-control" value="<?= htmlspecialchars($_POST['kontak'] ?? '') ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Gambar Produk (max 5MB)</label>
                        <input type="file" name="gambar" accept="image/*" class="form-control" id="gambarInput">
                        <img id="preview" class="preview-img" alt="Preview">
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" name="simpan" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i> Simpan Produk
                    </button>
                </div>
            </form>

            <div class="text-center mt-3">
                <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Preview gambar sebelum upload
    document.getElementById('gambarInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('preview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>