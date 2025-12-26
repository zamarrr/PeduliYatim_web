<?php
session_start();
include '../koneksi.php'; // Pakai ../ karena koneksi ada di luar

if ($_SESSION['role'] != 'admin') { header("location:../index.php"); exit; }

// Logic Tambah & Hapus (Tetap Sama)
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $jenjang = $_POST['jenjang'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];
    mysqli_query($koneksi, "INSERT INTO anak (nama, jenjang, tanggal_lahir, alamat) VALUES ('$nama', '$jenjang', '$tgl_lahir', '$alamat')");
    echo "<script>alert('Data Berhasil Ditambahkan'); window.location='data_anak.php';</script>";
}
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM anak WHERE id='$id'");
    echo "<script>alert('Data Dihapus'); window.location='data_anak.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Data Anak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css"> 
</head>
<body>

    <div class="sidebar">
        <h4><i class="fa-solid fa-hands-holding-child"></i> PEDULI YATIM</h4>
        <a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    
        <p class="small text-white-50 px-4 mt-3 mb-1">MENU ADMIN</p>
        <a href="data_anak.php" class="active"><i class="fa-solid fa-child"></i> Data Anak</a>
        <a href="input_penyaluran.php"><i class="fa-solid fa-hand-holding-dollar"></i> Input Penyaluran</a>

        <p class="small text-white-50 px-4 mt-3 mb-1">VIEW PUBLIK</p>
        <a href="../donatur/laporan.php"><i class="fa-solid fa-file-invoice"></i> Laporan Transparansi</a>

        <a href="../logout.php" class="mt-4 bg-danger mx-3 rounded text-center text-white"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <h3 class="mb-4 text-gray-800">Manajemen Data Anak Asuh</h3>

        <div class="card card-modern mb-4">
            <div class="card-header-modern">
                <i class="fa-solid fa-user-plus"></i> Tambah Anak Baru
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Jenjang</label>
                            <select name="jenjang" class="form-select">
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Tgl Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Alamat</label>
                            <input type="text" name="alamat" class="form-control" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" name="tambah" class="btn btn-primary w-100"><i class="fa-solid fa-save"></i> Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card card-modern">
            <div class="card-header-modern bg-white">
                <i class="fa-solid fa-table"></i> Daftar Anak
            </div>
            <div class="card-body">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jenjang</th>
                            <th>Usia / Tgl Lahir</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM anak ORDER BY nama ASC");
                        while($row = mysqli_fetch_assoc($query)){
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="fw-bold"><?= $row['nama']; ?></td>
                            <td>
                                <span class="badge rounded-pill bg-<?= ($row['jenjang']=='SD')?'success':(($row['jenjang']=='SMP')?'warning':'danger'); ?>">
                                    <?= $row['jenjang']; ?>
                                </span>
                            </td>
                            <td><?= $row['tanggal_lahir']; ?></td>
                            <td><?= $row['alamat']; ?></td>
                            <td>
                                <a href="data_anak.php?hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm rounded-circle" onclick="return confirm('Hapus data ini?')" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>