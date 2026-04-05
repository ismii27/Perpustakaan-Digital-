    <div class="container-fluid">
        <div class="row">
            <nav id="sidebarSiswa" class="col-md-3 col-lg-2 sidebar-custom d-md-block">
                <div class="sidebar-header text-center py-4">
                    <div class="profile-avatar mx-auto mb-3" style="width: 70px; height: 70px; font-size: 1.5rem;">
                        <?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                    </div>
                    <h6 class="mb-1"><?php echo $_SESSION['nama']; ?></h6>
                    <small class="text-muted">Siswa</small>
                </div>
                
                <div class="sidebar-menu">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                                <i class="fas fa-home me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        
                        <li class="nav-item mt-3">
                            <span class="nav-link disabled text-uppercase small fw-bold text-muted">
                                <i class="fas fa-book me-2"></i> Koleksi Buku
                            </span>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'buku.php' ? 'active' : ''; ?>" href="buku.php">
                                <i class="fas fa-search me-2"></i>
                                Cari Buku
                            </a>
                        </li>
                        
                        
                        <li class="nav-item mt-3">
                            <span class="nav-link disabled text-uppercase small fw-bold text-muted">
                                <i class="fas fa-exchange-alt me-2"></i> Transaksi
                            </span>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pinjam.php' ? 'active' : ''; ?>" href="pinjam.php">
                                <i class="fas fa-hand-holding me-2"></i>
                                Pinjam Buku
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'riwayat.php' ? 'active' : ''; ?>" href="riwayat.php">
                                <i class="fas fa-history me-2"></i>
                                Riwayat Saya
                            </a>
                        </li>
                         <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pengembalian.php' ? 'active' : ''; ?>" href="pengembalian.php">
                                <i class="fas fa-book me-2"></i>
                                Pengembalian
                            </a>
                        </li>
                    </ul>
                    
                    <div class="mt-5 px-3">
                        <div class="card custom-card bg-gradient-primary text-white border-0">
                            <div class="card-body text-center">
                                <i class="fas fa-graduation-cap fa-2x mb-3"></i>
                                <h6 class="card-title">Status Peminjaman</h6>
                                <?php
                                $nis = $_SESSION['user_id'];
                                $pinjam_aktif = numRows(query("SELECT * FROM peminjaman WHERE nis = '$nis' AND status = 'dipinjam'"));
                                ?>
                                <div class="d-flex justify-content-between mt-3">
                                    <div>
                                        <h4 class="mb-0"><?php echo $pinjam_aktif; ?></h4>
                                        <small>Aktif</small>
                                    </div>
                                    <div>
                                        <h4 class="mb-0"><?php echo 5 - $pinjam_aktif; ?></h4>
                                        <small>Tersisa</small>
                                    </div>
                                </div>
                                <small class="d-block mt-2 opacity-75">Maksimal 5 buku dipinjam</small>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                <?php if(isset($_SESSION['whatsapp_link_siswa'])): ?>
                <div class="alert alert-success alert-custom fade-in">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                    </div>
                </div>
                <?php endif; ?>