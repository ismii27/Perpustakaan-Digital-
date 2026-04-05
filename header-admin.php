<?php
if(!isset($_SESSION)) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book-open me-2"></i>
                <span>Perpustakaan Digital</span>
            </a>
            
            <div class="navbar-nav ms-auto align-items-center">
                <div class="nav-item dropdown me-3">
                        <?php
                        $today = date('Y-m-d');
                        $notif_count = numRows(query("SELECT * FROM peminjaman WHERE DATE(tanggal_pinjam) = '$today'"));
                        if($notif_count > 0): ?>
                        <?php endif; ?>
                    </a>
                
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" id="userDropdown" 
                       role="button" data-bs-toggle="dropdown">
                        <div class="user-avatar me-2">
                            <?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                        </div>
                        <div class="d-none d-md-block">
                            <div class="fw-bold text-white"><?php echo $_SESSION['nama']; ?></div>
                            <div class="small text-light">Administrator</div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" style="min-width: 200px;">
                        <div class="dropdown-header">
                            <h6 class="mb-0"><?php echo $_SESSION['nama']; ?></h6>
                            <small class="text-muted">Administrator</small>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="../logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>