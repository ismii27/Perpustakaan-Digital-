<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

redirectIfNotLoggedIn('admin');

if (isset($_GET['kembali'])) {

    $id = escapeString($_GET['kembali']);

    $result = query("SELECT * FROM peminjaman WHERE id_peminjaman='$id'");
    $pinjam = mysqli_fetch_assoc($result);

    if ($pinjam) {

        $today = date('Y-m-d');
        $denda = 0;

        if ($today > $pinjam['tanggal_kembali']) {
            $tgl_kembali = new DateTime($pinjam['tanggal_kembali']);
            $tgl_sekarang = new DateTime($today);
            $selisih = $tgl_kembali->diff($tgl_sekarang)->days;
            $denda = $selisih * 1000;
        }

        query("UPDATE peminjaman 
               SET status='dikembalikan',
                   tanggal_dikembalikan=NOW(),
                   denda='$denda'
               WHERE id_peminjaman='$id'");

        query("UPDATE buku 
               SET stok=stok+1 
               WHERE id_buku='{$pinjam['id_buku']}'");

        $_SESSION['success'] = "Buku berhasil dikembalikan" .
            ($denda > 0 ? " - Denda: Rp " . number_format($denda,0,',','.') : "");
    }

    header("Location: peminjaman.php");
    exit();
}


if (isset($_GET['hapus'])) {

    $id = escapeString($_GET['hapus']);

    $result = query("SELECT * FROM peminjaman WHERE id_peminjaman='$id'");
    $pinjam = mysqli_fetch_assoc($result);

    if ($pinjam) {

        if ($pinjam['status'] == 'dipinjam') {
            query("UPDATE buku 
                   SET stok=stok+1 
                   WHERE id_buku='{$pinjam['id_buku']}'");
        }

        query("DELETE FROM peminjaman WHERE id_peminjaman='$id'");
        $_SESSION['success'] = "Data berhasil dihapus";
    }

    header("Location: peminjaman.php");
    exit();
}

$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$where = "1=1";

if ($status != '') {
    $status = escapeString($status);
    $where .= " AND p.status='$status'";
}

if ($search != '') {
    $search = escapeString($search);
    $where .= " AND (s.nama LIKE '%$search%' OR b.judul LIKE '%$search%')";
}

$peminjaman = query("
    SELECT p.*, s.nama, s.kelas, s.nis, 
           b.judul, b.kode_buku
    FROM peminjaman p
    JOIN siswa s ON p.nis = s.nis
    JOIN buku b ON p.id_buku = b.id_buku
    WHERE $where
    ORDER BY p.tanggal_pinjam DESC
");
?>

<?php include '../includes/header-admin.php'; ?>
<?php include '../includes/sidebar-admin.php'; ?>

<div class="container-fluid">
<div class="row">
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

<h2>📚 Data Peminjaman Buku</h2>

<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success">
    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
</div>
<?php endif; ?>

<div class="card">
<div class="card-body">

<table class="table table-striped table-bordered">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Siswa</th>
<th>Buku</th>
<th>Tgl Pinjam</th>
<th>Batas Kembali</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>

<?php 
$no = 1; 
while ($row = mysqli_fetch_assoc($peminjaman)): 

$terlambat = 0;

if ($row['status'] == 'dipinjam' && date('Y-m-d') > $row['tanggal_kembali']) {
    $tgl_kembali = new DateTime($row['tanggal_kembali']);
    $tgl_sekarang = new DateTime(date('Y-m-d'));
    $terlambat = $tgl_kembali->diff($tgl_sekarang)->days;
}

$warna = ($row['status'] == 'dipinjam')
         ? ($terlambat > 0 ? 'danger' : 'warning')
         : 'success';
?>

<tr>
<td><?= $no++ ?></td>

<td>
<strong><?= $row['nama'] ?></strong><br>
<small><?= $row['nis'] ?> | <?= $row['kelas'] ?></small>
</td>

<td>
<?= $row['judul'] ?><br>
<small><?= $row['kode_buku'] ?></small>
</td>

<td><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></td>
<td><?= date('d/m/Y', strtotime($row['tanggal_dikembalikan'])) ?></td>

<td>
<span class="badge bg-<?= $warna ?>">
<?= ucfirst($row['status']) ?>
</span>

<?php if ($terlambat > 0): ?>
<br>
<small class="text-danger">Telat <?= $terlambat ?> hari</small>
<?php endif; ?>
</td>

<td>
<?php if ($row['status'] == 'dipinjam'): ?>
<a href="?kembali=<?= $row['id_peminjaman'] ?>" 
   class="btn btn-sm btn-success"
   onclick="return confirm('Kembalikan buku ini?')">
   DONE
</a>
<?php endif; ?>

<a href="?hapus=<?= $row['id_peminjaman'] ?>" 
   class="btn btn-sm btn-danger"
   onclick="return confirm('Hapus data ini?')">
   DELETE
</a>
</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

</div>
</div>

</main>
</div>
</div>
