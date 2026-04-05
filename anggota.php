<?php
require_once '../config/database.php';
require_once '../config/session.php';
redirectIfNotLoggedIn('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nis    = escapeString($_POST['nis']);
    $nama   = escapeString($_POST['nama']);
    $kelas  = escapeString($_POST['kelas']);
    $alamat = escapeString($_POST['alamat']);
    $telp   = escapeString($_POST['no_telepon']);

    if (isset($_POST['tambah'])) {
        $cek = query("SELECT nis FROM siswa WHERE nis='$nis'");
        if (numRows($cek) > 0) {
            $_SESSION['error'] = 'NIS sudah digunakan!';
            header('Location: anggota.php');
            exit;
        }

        $password = password_hash('siswa123', PASSWORD_DEFAULT);

        $sql = "INSERT INTO siswa 
                (nis,nama,kelas,alamat,no_telepon,password,created_at)
                VALUES
                ('$nis','$nama','$kelas','$alamat','$telp','$password',NOW())";
    }

    if (isset($_POST['edit'])) {
        $nis_lama = escapeString($_POST['nis_lama']);

        $sql = "UPDATE siswa SET
                nis='$nis',
                nama='$nama',
                kelas='$kelas',
                alamat='$alamat',
                no_telepon='$telp'
                WHERE nis='$nis_lama'";
    }

    $run = query($sql);
    $_SESSION[$run ? 'success' : 'error'] = $run ? 'Data berhasil disimpan' : 'Gagal menyimpan data';
    header('Location: anggota.php');
    exit;
}
if (isset($_GET['a'], $_GET['id'])) {

    $id = escapeString($_GET['id']);

    if ($_GET['a'] === 'reset') {
        query("UPDATE siswa 
               SET password='" . password_hash('siswa123', PASSWORD_DEFAULT) . "'
               WHERE nis='$id'");
        $_SESSION['success'] = 'Password berhasil direset';
    }

    if ($_GET['a'] === 'hapus') {
        query("DELETE FROM siswa WHERE nis='$id'");
        $_SESSION['success'] = 'Data berhasil dihapus';
    }

    header('Location: anggota.php');
    exit;
}

$siswa_list = fetchAll(query("SELECT * FROM siswa ORDER BY nama"));

include '../includes/header-admin.php';
include '../includes/sidebar-admin.php';
?>

<div class="container mt-4">
    <h3 class="mb-3">📚 Data Siswa</h3>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
        Tambah Siswa
    </button>

   <table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>No Telepon</th>
            <th width="220">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php $no = 1; foreach ($siswa_list as $r): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $r['nis'] ?></td>
            <td><?= $r['nama'] ?></td>
            <td><?= $r['kelas'] ?></td>
            <td><?= $r['no_telepon'] ?: '-' ?></td>
            <td>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $r['nis'] ?>">
                    Edit
                </button>
                <a href="?a=reset&id=<?= $r['nis'] ?>" class="btn btn-info btn-sm"
                   onclick="return confirm('Reset password siswa ini?')">
                    Reset
                </a>
                <a href="?a=hapus&id=<?= $r['nis'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus data siswa ini?')">
                     Hapus
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<div class="modal fade" id="tambahModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Siswa</h5>
                </div>
                <div class="modal-body">
                    <input type="text" name="nis" class="form-control mb-2" placeholder="NIS" required>
                    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
                    <input type="text" name="kelas" class="form-control mb-2" placeholder="Kelas" required>
                    <textarea name="alamat" class="form-control mb-2" placeholder="Alamat"></textarea>
                    <input type="text" name="no_telepon" class="form-control mb-2" placeholder="No Telepon">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach ($siswa_list as $r): ?>
<div class="modal fade" id="edit<?= $r['nis'] ?>">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Siswa</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="nis_lama" value="<?= $r['nis'] ?>">
                    <input type="text" name="nis" class="form-control mb-2" value="<?= $r['nis'] ?>" required>
                    <input type="text" name="nama" class="form-control mb-2" value="<?= $r['nama'] ?>" required>
                    <input type="text" name="kelas" class="form-control mb-2" value="<?= $r['kelas'] ?>" required>
                    <textarea name="alamat" class="form-control mb-2"><?= $r['alamat'] ?></textarea>
                    <input type="text" name="no_telepon" class="form-control mb-2" value="<?= $r['no_telepon'] ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
