<div class="container-fluid">
    <div class="row">
        <nav id="sidebar" class="col-md-3 col-lg-2 sidebar-custom d-md-block">
            <div class="sidebar-header text-center py-4">
            </div>

            <div class="sidebar-menu">
                <ul class="nav flex-column">

                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="index.php">
                            <i class="fas fa-home me-2"></i>
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item mt-3">
                        <span class="nav-link disabled text-uppercase small fw-bold text-muted">
                            <i class="fas fa-database me-2"></i> Data Master
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'buku.php' ? 'active' : '' ?>" href="buku.php">
                            <i class="fas fa-book me-2"></i>
                            Manajemen Buku
                        </a>
                    </li>

                    <li class="nav-item mt-3">
                        <span class="nav-link disabled text-uppercase small fw-bold text-muted">
                            <i class="fas fa-exchange-alt me-2"></i> Transaksi
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'peminjaman.php' ? 'active' : '' ?>" href="peminjaman.php">
                            <i class="fas fa-hand-holding me-2"></i>
                            Peminjaman Buku
                        </a>
                    </li>

                    <li class="nav-item mt-3">
                        <span class="nav-link disabled text-uppercase small fw-bold text-muted">
                            <i class="fas fa-users me-2"></i> Kelola Anggota
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'anggota.php' ? 'active' : '' ?>" href="anggota.php">
                            <i class="fas fa-users me-2"></i>
                            Anggota
                        </a>
                    </li>

                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
            
