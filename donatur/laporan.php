<?php
session_start();
include '../koneksi.php';

// Cek akses
if (!isset($_SESSION['status'])) { header("location:../index.php"); exit; }

// 1. Query Ringkasan Uang
$q_total = mysqli_query($koneksi, "SELECT SUM(nominal) as total, COUNT(*) as jumlah_transaksi FROM penyaluran");
$data_ringkasan = mysqli_fetch_assoc($q_total);

// 2. Query Data Anak (Untuk ditampilkan dalam bentuk kartu profil)
$q_anak = mysqli_query($koneksi, "SELECT * FROM anak WHERE status_aktif=1 ORDER BY nama ASC");
$jumlah_anak = mysqli_num_rows($q_anak);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Donatur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="sidebar">
        <h4><i class="fa-solid fa-hands-holding-child"></i> PEDULI YATIM</h4>
        <a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <p class="small text-white-50 px-4 mt-3 mb-1">MENU ADMIN</p>
            <a href="../admin/data_anak.php"><i class="fa-solid fa-child"></i> Data Anak</a>
            <a href="../admin/input_penyaluran.php"><i class="fa-solid fa-hand-holding-dollar"></i> Input Penyaluran</a>
        <?php } ?>

        <p class="small text-white-50 px-4 mt-3 mb-1">MENU DONATUR</p>
        <a href="laporan.php" class="active"><i class="fa-solid fa-file-invoice"></i> Laporan Transparan</a>

        <a href="../logout.php" class="mt-4 bg-danger mx-3 rounded text-center text-white"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-gray-800"><i class="fa-solid fa-magnifying-glass-dollar"></i> Laporan Transparansi</h3>
            <span class="badge bg-primary fs-6">Halo, <?= $_SESSION['nama_lengkap'] ?? 'Donatur'; ?></span>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card card-modern border-start border-4 border-info p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-info text-uppercase mb-1">Anak Asuh Aktif</div>
                            <div class="h3 mb-0 fw-bold"><?= $jumlah_anak; ?> Anak</div>
                        </div>
                        <div class="fs-1 text-info opacity-25"><i class="fa-solid fa-child-reaching"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-modern border-start border-4 border-success p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-success text-uppercase mb-1">Total Penyaluran</div>
                            <div class="h3 mb-0 fw-bold">Rp <?= number_format($data_ringkasan['total'], 0, ',', '.'); ?></div>
                        </div>
                        <div class="fs-1 text-success opacity-25"><i class="fa-solid fa-sack-dollar"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-modern border-start border-4 border-warning p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-warning text-uppercase mb-1">Riwayat Transaksi</div>
                            <div class="h3 mb-0 fw-bold"><?= $data_ringkasan['jumlah_transaksi']; ?> Kali</div>
                        </div>
                        <div class="fs-1 text-warning opacity-25"><i class="fa-solid fa-receipt"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <h5 class="mb-3 text-secondary fw-bold"><i class="fa-solid fa-users"></i> Daftar Anak Penerima Manfaat</h5>
        <div class="row">
            <?php 
            if($jumlah_anak == 0) { echo "<p class='text-muted'>Belum ada data anak.</p>"; }
            
            while($anak = mysqli_fetch_assoc($q_anak)) { 
                // Tentukan warna berdasarkan jenjang
                $warna = ($anak['jenjang']=='SD') ? 'success' : (($anak['jenjang']=='SMP') ? 'warning' : 'danger');
                
                // Hitung umur (Opsional)
                $lahir = new DateTime($anak['tanggal_lahir']);
                $hari_ini = new DateTime();
                $umur = $hari_ini->diff($lahir)->y;
            ?>
            <div class="col-md-4 col-lg-3">
                <div class="card card-modern text-center p-3 h-100">
                    <div class="mt-2 mb-3">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fa-solid fa-user-graduate fs-2 text-secondary"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1"><?= $anak['nama']; ?></h5>
                    <p class="text-muted small mb-2"><i class="fa-solid fa-location-dot"></i> <?= $anak['alamat']; ?></p>
                    
                    <div class="d-flex justify-content-center gap-2 mt-2">
                        <span class="badge bg-<?= $warna; ?>"><?= $anak['jenjang']; ?></span>
                        <span class="badge bg-secondary"><?= $umur; ?> Tahun</span>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>

        <hr class="my-5 border-secondary opacity-25">

        <div class="card card-modern">
            <div class="card-header-modern bg-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-list-check"></i> Rincian Penyaluran Dana Bulanan</span>
                <button onclick="window.print()" class="btn btn-sm btn-dark"><i class="fa-solid fa-print"></i> Print</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Tanggal Input</th>
                                <th>Anak Penerima</th>
                                <th>Jenjang</th>
                                <th>Periode</th>
                                <th>Nominal (Rp)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q_transaksi = mysqli_query($koneksi, "SELECT penyaluran.*, anak.nama, anak.jenjang 
                                                             FROM penyaluran 
                                                             JOIN anak ON penyaluran.id_anak = anak.id 
                                                             ORDER BY tanggal_input DESC");
                            while($row = mysqli_fetch_assoc($q_transaksi)){
                            ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($row['tanggal_input'])); ?></td>
                                <td class="fw-bold"><?= $row['nama']; ?></td>
                                <td><span class="badge bg-light text-dark border"><?= $row['jenjang']; ?></span></td>
                                <td><?= $row['bulan']; ?> <?= $row['tahun']; ?></td>
                                <td class="text-success fw-bold"><?= number_format($row['nominal'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if($row['status_pembinaan'] == 'Hadir'): ?>
                                        <small class="text-success"><i class="fa-solid fa-check-circle"></i> Full</small>
                                    <?php else: ?>
                                        <small class="text-danger"><i class="fa-solid fa-circle-exclamation"></i> Dipotong</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</body>
</html>