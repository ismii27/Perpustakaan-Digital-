<?php
require_once '../config/database.php';
require_once '../config/session.php';
redirectIfNotLoggedIn('siswa');

$sql = "SELECT * FROM buku WHERE stok > 0 ORDER BY judul";

if(isset($_GET['cari'])) {
    $cari = escapeString($_GET['cari']);
    $sql = "SELECT * FROM buku WHERE stok > 0 AND 
           (judul LIKE '%$cari%' OR penulis LIKE '%$cari%' OR kategori LIKE '%$cari%') 
           ORDER BY judul";
}

$buku = query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <?php include '../includes/header-siswa.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar-siswa.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <h2>Daftar Buku Perpustakaan</h2>
                
                <div class="card mb-3">
                    <div class="card-body">
                        <form method="GET" class="row">
                            <div class="col-md-4">
                                <input type="text" name="cari" class="form-control" 
                                       placeholder="Cari judul, penulis, atau kategori..." 
                                       value="<?php echo isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Cari</button>
                                <?php if(isset($_GET['cari'])): ?>
                                    <a href="buku.php" class="btn btn-secondary">Reset</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="row">
                    <?php if(numRows($buku) > 0): ?>
                        <?php while($row = fetchAssoc($buku)): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $row['judul']; ?></h5>
                                    <p class="card-text">
                                        <strong>Kode:</strong> <?php echo $row['kode_buku']; ?><br>
                                        <strong>Penulis:</strong> <?php echo $row['penulis']; ?><br>
                                        <strong>Penerbit:</strong> <?php echo $row['penerbit']; ?><br>
                                        <strong>Tahun:</strong> <?php echo $row['tahun_terbit']; ?><br>
                                        <strong>Kategori:</strong> <?php echo $row['kategori']; ?><br>
                                        <strong>Stok:</strong> 
                                        <span class="badge <?php echo $row['stok'] > 5 ? 'bg-success' : 'bg-warning'; ?>">
                                            <?php echo $row['stok']; ?> buku tersedia
                                        </span>
                                    </p>
                                </div>
                                <div class="card-footer">
                                    <?php if($row['stok'] > 0): ?>
                                        <a href="pinjam.php" class="btn btn-primary w-100">
                                            <i class="bi bi-bookmark-plus"></i> Pinjam Buku
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary w-100" disabled>
                                            <i class="bi bi-x-circle"></i> Stok Habis
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info">
                                Tidak ada buku yang ditemukan.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>