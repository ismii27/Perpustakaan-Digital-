<?php
require_once '../config/database.php';
require_once '../config/session.php';
redirectIfNotLoggedIn('siswa');

$nis = $_SESSION['user_id'];

$sql = "SELECT p.*, b.judul, b.penulis, b.kode_buku 
        FROM peminjaman p 
        JOIN buku b ON p.id_buku = b.id_buku 
        WHERE p.nis = '$nis' 
        ORDER BY p.tanggal_pinjam DESC";
$riwayat = query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <?php include '../includes/header-siswa.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/sidebar-siswa.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <h2>Riwayat Peminjaman Buku</h2>
                
                <div class="card">
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Buku</th>
                                    <th>Judul Buku</th>
                                    <th>Penulis</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Tanggal Dikembalikan</th>
                                    <th>Status</th>
                                    <th>Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(numRows($riwayat) > 0): ?>
                                    <?php $no = 1; while($row = fetchAssoc($riwayat)): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['kode_buku']; ?></td>
                                        <td><?php echo $row['judul']; ?></td>
                                        <td><?php echo $row['penulis']; ?></td>
                                        <td><?php echo $row['tanggal_pinjam']; ?></td>
                                        <td><?php echo $row['tanggal_dikembalikan']; ?></td>
                                        <td>
                                            <?php echo $row['tanggal_dikembalikan'] 
                                                ? $row['tanggal_dikembalikan'] 
                                                : '-'; ?>
                                        </td>
                                        <td>
                                            <span class="badge 
                                                <?php 
                                                    echo $row['status'] == 'dipinjam' ? 'bg-warning' : 
                                                           ($row['status'] == 'dikembalikan' ? 'bg-success' : 'bg-danger');
                                                ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo $row['denda'] > 0 
                                                ? 'Rp ' . number_format($row['denda'], 0, ',', '.') 
                                                : '-'; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            <div class="alert alert-info">
                                                Belum ada riwayat peminjaman.
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>