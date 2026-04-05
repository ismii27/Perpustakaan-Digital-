<?php
require_once '../config/database.php';
require_once '../config/session.php';
redirectIfNotLoggedIn('siswa');

$nis = $_SESSION['user_id'];
$siswa_data = fetchAssoc(query("SELECT * FROM siswa WHERE nis = '$nis'"));

$total_dipinjam = numRows(query("SELECT * FROM peminjaman WHERE nis = '$nis' AND status = 'dipinjam'"));
$total_selesai = numRows(query("SELECT * FROM peminjaman WHERE nis = '$nis' AND status = 'dikembalikan'"));
$total_denda = fetchAssoc(query("SELECT SUM(denda) as total FROM peminjaman WHERE nis = '$nis' AND denda > 0"));

$peminjaman = query("
    SELECT p.*, b.judul, b.kode_buku 
    FROM peminjaman p JOIN buku b ON p.id_buku = b.id_buku 
    WHERE p.nis = '$nis' AND p.status = 'dipinjam'
    ORDER BY p.tanggal_pinjam DESC
");

$hari_ini = date('Y-m-d');
$buku_jatuh_tempo = query("
    SELECT p.*, b.judul FROM peminjaman p 
    JOIN buku b ON p.id_buku = b.id_buku 
    WHERE p.nis = '$nis' AND p.status = 'dipinjam' AND p.tanggal_dikembalikan = '$hari_ini'
");
?>

<?php include '../includes/header-siswa.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar-siswa.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 p-3">
            <h4>Selamat Datang, <?php echo $_SESSION['nama']; ?></h4>
            <p class="text-muted">NIS: <?php echo $nis ?> | Kelas: <?php echo $siswa_data['kelas'] ?></p>

                    <?php if(numRows($buku_jatuh_tempo) > 0): ?>
               <div class="alert alert-warning mb-3">
    Ada <?php echo numRows($buku_jatuh_tempo); ?> buku harus dikembalikan hari ini!
</div>

            <?php endif; ?>

            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body p-3">
                            <h5 class="mb-1"><?php echo $total_dipinjam; ?></h5>
                            <small>Buku Dipinjam</small>
                            <a href="pinjam.php" class="stretched-link"></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-white bg-success">
                        <div class="card-body p-3">
                            <h5 class="mb-1"><?php echo $total_selesai; ?></h5>
                            <small>Buku Selesai</small>
                            <a href="riwayat.php" class="stretched-link"></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-white bg-danger">
                        <div class="card-body p-3">
                            <h5 class="mb-1">Rp <?php echo number_format($total_denda['total'] ?? 0, 0, ',', '.'); ?></h5>
                            <small>Total Denda</small>
                        </div>
                    </div>
                </div>
            </div>
            <?php if(numRows($peminjaman) > 0): ?>
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Buku yang Sedang Dipinjam</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Judul Buku</th>
                                    <th>Kode Buku</th>
                                    <th>Tanggal Pinjam</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = fetchAssoc($peminjaman)): ?>
                                <tr>
                                    <td><?php echo $row['judul']; ?></td>
                                    <td><?php echo $row['kode_buku']; ?></td>
                                    <td><?php echo $row['tanggal_pinjam']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 