<?php
include '../koneksi.php';

if (isset($_POST['simpan_penyaluran'])) {
    $id_anak = $_POST['id_anak'];
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
    $status_pembinaan = $_POST['status_pembinaan']; // 'Hadir' atau 'Tidak Hadir'

    // 1. Ambil Data Jenjang Anak
    $query_anak = mysqli_query($koneksi, "SELECT jenjang FROM anak WHERE id='$id_anak'");
    $data_anak = mysqli_fetch_assoc($query_anak);
    $jenjang = $data_anak['jenjang'];

    // 2. Tentukan Nominal Dasar Sesuai Jenjang
    $nominal_awal = 0;
    if ($jenjang == 'SD') {
        $nominal_awal = 500000;
    } elseif ($jenjang == 'SMP') {
        $nominal_awal = 600000;
    } elseif ($jenjang == 'SMA') {
        $nominal_awal = 700000;
    }

    // 3. LOGIKA POTONGAN (Perbaikan Disini)
    $potongan = 0;
    if ($status_pembinaan == 'Tidak Hadir') {
        $potongan = 50000; // Atur jumlah potongan di sini (Misal 50rb)
        $keterangan = "Potongan Rp 50.000 karena tidak hadir pembinaan.";
    } else {
        $keterangan = "Dana beasiswa penuh (Hadir).";
    }

    // Hitung Nominal Akhir (Nominal Awal dikurang Potongan)
    $nominal_akhir = $nominal_awal - $potongan;

    // 4. Simpan ke Database
    $query_simpan = "INSERT INTO penyaluran (id_anak, bulan, tahun, nominal, status_pembinaan, keterangan) 
                     VALUES ('$id_anak', '$bulan', '$tahun', '$nominal_akhir', '$status_pembinaan', '$keterangan')";
    
    if (mysqli_query($koneksi, $query_simpan)) {
        // Jika sukses, kembali ke dashboard atau tampilkan alert
        echo "<script>
                alert('Berhasil! Nominal disalurkan: Rp " . number_format($nominal_akhir,0,',','.') . "');
                window.location='input_penyaluran.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>