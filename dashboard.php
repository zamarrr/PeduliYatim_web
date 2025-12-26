<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:index.php");
}
include 'koneksi.php';

// Hitung data ringkasan
$jml_anak = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM anak"));
$jml_transaksi = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM penyaluran"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="sidebar">
        <h4><i class="fa-solid fa-hands-holding-child"></i> PEDULI YATIM</h4>
        
        <a href="dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <p class="small text-white-50 px-4 mt-3 mb-1">MENU ADMIN</p>
            <a href="admin/data_anak.php"><i class="fa-solid fa-child"></i> Data Anak</a>
            <a href="admin/input_penyaluran.php"><i class="fa-solid fa-hand-holding-dollar"></i> Input Penyaluran</a>
            
            <p class="small text-white-50 px-4 mt-3 mb-1">VIEW PUBLIK</p>
            <a href="donatur/laporan.php"><i class="fa-solid fa-file-invoice"></i> Laporan Transparansi</a>
        <?php } ?>

        <?php if ($_SESSION['role'] == 'donatur') { ?>
            <p class="small text-white-50 px-4 mt-3 mb-1">MENU DONATUR</p>
            <a href="donatur/laporan.php"><i class="fa-solid fa-file-invoice"></i> Laporan Transparansi</a>
        <?php } ?>

        <a href="logout.php" class="mt-4 bg-danger mx-3 rounded text-center text-white"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Dashboard Overview</h3>
            <div class="text-end">
                <span class="fw-bold d-block text-dark"><?= $_SESSION['nama_lengkap']; ?></span>
                <small class="text-muted badge bg-secondary"><?= ucfirst($_SESSION['role']); ?></small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card card-modern p-3 border-start border-4 border-primary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-primary small fw-bold text-uppercase mb-1">Total Anak Asuh</div>
                            <div class="h3 mb-0 fw-bold text-gray-800"><?= $jml_anak; ?> Anak</div>
                        </div>
                        <div class="fs-1 text-primary opacity-25"><i class="fa-solid fa-child"></i></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-modern p-3 border-start border-4 border-success">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-success small fw-bold text-uppercase mb-1">Total Penyaluran</div>
                            <div class="h3 mb-0 fw-bold text-gray-800"><?= $jml_transaksi; ?> Kali</div>
                        </div>
                        <div class="fs-1 text-success opacity-25"><i class="fa-solid fa-money-bill-wave"></i></div>
                    </div>
                </div>
            </div>
            
             <div class="col-md-4">
                <div class="card card-modern p-3 border-start border-4 border-info">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-info small fw-bold text-uppercase mb-1">Hari Ini</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?= date('d M Y'); ?></div>
                        </div>
                        <div class="fs-1 text-info opacity-25"><i class="fa-solid fa-calendar"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <?php if ($_SESSION['role'] == 'admin') { ?>
                <div class="col-md-4">
                    <div class="card card-modern h-100">
                        <div class="card-body text-center">
                            <i class="fa-solid fa-users-gear fs-1 text-primary mb-3"></i>
                            <h5>Kelola Data Anak</h5>
                            <p class="text-muted small">Tambah atau update data anak asuh.</p>
                            <a href="admin/data_anak.php" class="btn btn-outline-primary w-100">Buka Menu</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-modern h-100">
                        <div class="card-body text-center">
                            <i class="fa-solid fa-hand-holding-dollar fs-1 text-success mb-3"></i>
                            <h5>Input Penyaluran</h5>
                            <p class="text-muted small">Input pembagian dana bulanan.</p>
                            <a href="admin/input_penyaluran.php" class="btn btn-outline-success w-100">Input Baru</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-modern h-100 border-warning">
                        <div class="card-body text-center">
                            <i class="fa-solid fa-eye fs-1 text-warning mb-3"></i>
                            <h5>Lihat Laporan (Publik)</h5>
                            <p class="text-muted small">Lihat tampilan laporan seperti Donatur.</p>
                            <a href="donatur/laporan.php" class="btn btn-warning text-white w-100">Lihat Laporan</a>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <?php if ($_SESSION['role'] == 'donatur') { ?>
                <div class="col-md-12">
                    <div class="card card-modern">
                        <div class="card-body">
                            <h5>Selamat Datang, Para Dermawan</h5>
                            <p>Terima kasih atas partisipasi Anda. Silakan cek laporan penggunaan dana secara transparan di bawah ini.</p>
                            <a href="donatur/laporan.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-arrow-right"></i> Buka Laporan Transparansi</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    </div>
</body>
</html>