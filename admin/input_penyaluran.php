<?php
session_start();
include '../koneksi.php';

if ($_SESSION['role'] != 'admin') { header("location:../index.php"); exit; }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Penyaluran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="sidebar">
        <h4><i class="fa-solid fa-hands-holding-child"></i> PEDULI YATIM</h4>
        <a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    
        <p class="small text-white-50 px-4 mt-3 mb-1">MENU ADMIN</p>
        <a href="data_anak.php"><i class="fa-solid fa-child"></i> Data Anak</a>
        <a href="input_penyaluran.php" class="active"><i class="fa-solid fa-hand-holding-dollar"></i> Input Penyaluran</a>

        <p class="small text-white-50 px-4 mt-3 mb-1">VIEW PUBLIK</p>
        <a href="../donatur/laporan.php"><i class="fa-solid fa-file-invoice"></i> Laporan Transparansi</a>

        <a href="../logout.php" class="mt-4 bg-danger mx-3 rounded text-center text-white"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <h3 class="mb-4">Input Transaksi Beasiswa</h3>

        <div class="row">
            <div class="col-md-8">
                <div class="card card-modern">
                    <div class="card-header-modern">
                        <i class="fa-solid fa-pen-to-square"></i> Form Penyaluran Dana
                    </div>
                    <div class="card-body p-4">
                        <form action="proses_hitung.php" method="POST">
                            
                            <div class="mb-4">
                                <label class="fw-bold mb-2">Pilih Anak Penerima</label>
                                <select name="id_anak" class="form-select form-select-lg" required>
                                    <option value="">-- Cari Nama Anak --</option>
                                    <?php
                                    $q_anak = mysqli_query($koneksi, "SELECT * FROM anak WHERE status_aktif=1");
                                    while($a = mysqli_fetch_assoc($q_anak)){
                                        echo "<option value='".$a['id']."'>".$a['nama']." (".$a['jenjang'].")</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Periode Bulan</label>
                                    <select name="bulan" class="form-select">
                                        <?php
                                        $bulanIndo = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                                        foreach($bulanIndo as $b){ echo "<option>$b</option>"; }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tahun</label>
                                    <input type="number" name="tahun" class="form-control" value="<?= date('Y') ?>">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Status Kehadiran Pembinaan</label>
                                <div class="p-3 border rounded bg-light">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="status_pembinaan" value="Hadir" checked>
                                        <label class="form-check-label text-success fw-bold">
                                            <i class="fa-solid fa-check-circle"></i> Hadir (Full Beasiswa)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status_pembinaan" value="Tidak Hadir">
                                        <label class="form-check-label text-danger fw-bold">
                                            <i class="fa-solid fa-times-circle"></i> Tidak Hadir (Potongan)
                                        </label>
                                    </div>
                                </div>
                                <small class="text-muted fst-italic">*Nominal akan dihitung otomatis oleh sistem berdasarkan jenjang pendidikan.</small>
                            </div>

                            <button type="submit" name="simpan_penyaluran" class="btn btn-primary w-100 py-2 fw-bold">
                                <i class="fa-solid fa-paper-plane"></i> PROSES PENYALURAN
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-modern bg-primary text-white">
                    <div class="card-body">
                        <h5><i class="fa-solid fa-info-circle"></i> Informasi Nominal</h5>
                        <hr>
                        <p class="mb-1">Jenjang SD</p>
                        <h4 class="fw-bold">Rp 500.000</h4>
                        
                        <p class="mb-1 mt-3">Jenjang SMP</p>
                        <h4 class="fw-bold">Rp 600.000</h4>
                        
                        <p class="mb-1 mt-3">Jenjang SMA</p>
                        <h4 class="fw-bold">Rp 700.000</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>