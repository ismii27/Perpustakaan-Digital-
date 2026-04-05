<?php
require_once '../config/database.php';
require_once '../config/session.php';
redirectIfNotLoggedIn('siswa');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['kembalikan'])) {
    $nis = escapeString($_POST['nis']);
    $kode_buku = escapeString($_POST['kode_buku']);
    
    $buku = query("SELECT id_buku FROM buku WHERE kode_buku = '$kode_buku'");
    if (numRows($buku) == 0) {
        $error = "Kode buku tidak ditemukan!";
    } else {
        $id_buku = fetchAssoc($buku)['id_buku'];
        
        $cek = query("
            SELECT * FROM peminjaman 
            WHERE nis = '$nis' 
            AND id_buku = '$id_buku' 
            AND status = 'dipinjam'
        ");
        
        if (numRows($cek) == 0) {
            $error = "Tidak ada peminjaman aktif untuk buku ini!";
        } else {
            $pinjam = fetchAssoc($cek);
            $today = date('Y-m-d');
            
            $denda = 0;
            if (strtotime($today) > strtotime($pinjam['tanggal_dikembalikan'])) {
                $hari = (strtotime($today) - strtotime($pinjam['tanggal_dikembalikan'])) / (60*60*24);
                $denda = $hari * 1000;
            }
            
            query("
                UPDATE peminjaman SET 
                status = 'dikembalikan', 
                tanggal_dikembalikan = '$today', 
                denda = $denda 
                WHERE id_peminjaman = {$pinjam['id_peminjaman']}
            ");
            
            query("UPDATE buku SET stok = stok + 1 WHERE id_buku = $id_buku");
            
            $success = "Buku berhasil dikembalikan!";
            if ($denda > 0) {
                $success .= " Denda: Rp " . number_format($denda);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengembalian Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-book-return text-primary me-2"></i>Pengembalian Buku
                    </h2>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">NIS Siswa</label>
                            <input type="text" name="nis" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Kode Buku</label>
                            <input type="text" name="kode_buku" class="form-control" required>
                        </div>
                        
                        <button type="submit" name="kembalikan" class="btn btn-primary w-100">
                            <i class="fas fa-check me-2"></i>Kembalikan Buku
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
