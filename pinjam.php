<?php
require_once '../config/database.php';
require_once '../config/session.php';
redirectIfNotLoggedIn('siswa');

$nis = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pinjam'])) {
    $id_buku = escapeString($_POST['id_buku']);
    $tanggal_pinjam = date('Y-m-d');
    $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));
    
    $cek_buku = query("SELECT stok FROM buku WHERE id_buku = '$id_buku'");
    $buku = fetchAssoc($cek_buku);
    
    if ($buku['stok'] > 0) {
        $sql = "INSERT INTO peminjaman (nis, id_buku, tanggal_pinjam, tanggal_dikembalikan, status) 
                VALUES ('$nis', '$id_buku', '$tanggal_pinjam', '$tanggal_kembali', 'dipinjam')";
        
        if (query($sql)) {
            query("UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");
        } else {
            $_SESSION['error'] = "Gagal meminjam buku!";
        }
    } else {
        $_SESSION['error'] = "Stok buku habis!";
    }
    
    header('Location: pinjam.php');
    exit();
}

$where = "WHERE stok > 0";

if (isset($_GET['cari']) || isset($_GET['kategori'])) {
    $cari = isset($_GET['cari']) ? escapeString($_GET['cari']) : '';
    $kategori = isset($_GET['kategori']) ? escapeString($_GET['kategori']) : '';

    if ($cari !== '') {
        $where .= " AND (judul LIKE '%$cari%' OR penulis LIKE '%$cari%' OR kategori LIKE '%$cari%')";
    }

    if ($kategori !== '') {
        $where .= " AND kategori = '$kategori'";
    }
}

$sql = "SELECT * FROM buku $where ORDER BY judul";
$buku = query($sql);
?>

<?php include '../includes/header-siswa.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar-siswa.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Pinjam Buku</h2>
            
            <div class="alert alert-info mb-4">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Peraturan Peminjaman:</strong>
                <ul class="mb-0 mt-2">
                    <li>Batas waktu peminjaman 7 hari</li>
                    <li>Denda keterlambatan Rp 1.000 per hari</li>
                </ul>
            </div>
            
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-6">
                            <input type="text" name="cari" class="form-control" 
                                   placeholder="Cari judul, penulis, atau kategori..."
                                   value="<?php echo isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
                        </div>
                        <div class="col-md-4">
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                <?php
                                $kategori_list = query("SELECT DISTINCT kategori FROM buku WHERE kategori IS NOT NULL");
                                while($kategori = fetchAssoc($kategori_list)):
                                ?>
                                <option value="<?php echo $kategori['kategori']; ?>" 
                                    <?php echo isset($_GET['kategori']) && $_GET['kategori'] == $kategori['kategori'] ? 'selected' : ''; ?>>
                                    <?php echo $kategori['kategori']; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="row">
                <?php if (numRows($buku) > 0):
                    while ($row = fetchAssoc($buku)):
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body d-flex flex-column">
                            <div style="flex: 1;">
                                <h5 class="card-title text-primary mb-3"><?php echo $row['judul']; ?></h5>
                                <div class="book-details mb-4">
                                    <div class="mb-2">
                                        <i class="fas fa-user-edit text-secondary me-2"></i>
                                        <strong>Penulis:</strong> <?php echo $row['penulis']; ?>
                                    </div>
                                    <div class="mb-2">
                                        <i class="fas fa-tag text-secondary me-2"></i>
                                        <strong>Kategori:</strong> <?php echo $row['kategori'] ?: '-'; ?>
                                    </div>
                                    <div class="mb-4">
                                        <i class="fas fa-barcode text-secondary me-2"></i>
                                        <strong>Kode:</strong> <?php echo $row['kode_buku']; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                    <div class="stok-info text-center">
                                        <div class="text-muted small">Stok Tersedia</div>
                                        <div class="h4 mb-0 text-success"><?php echo $row['stok']; ?></div>
                                    </div>
                                    <form method="POST" class="text-center">
                                        <input type="hidden" name="id_buku" value="<?php echo $row['id_buku']; ?>">
                                        <button type="submit" name="pinjam" class="btn btn-primary px-4" 
                                                onclick="return confirm('Pinjam buku <?php echo addslashes($row['judul']); ?>?')">
                                            <i class="fas fa-hand-holding me-2"></i>Pinjam
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php else: ?>
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-book fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted mb-3">Tidak Ada Buku Tersedia</h4>
                            <p class="text-muted mb-4">Silakan coba kata kunci pencarian yang lain</p>
                            <a href="pinjam.php" class="btn btn-primary">
                                <i class="fas fa-redo me-1"></i> Tampilkan Semua Buku
                            </a>
                        </div>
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
