<?php
session_start();
include 'koneksi.php';

// Logic Login tetap sama
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $data['role'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap']; // Pastikan nama_lengkap ada
        $_SESSION['status'] = "login";
        header("location:dashboard.php");
    } else {
        $error = "Username atau Password Salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - PEDULI YATIM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-login">

    <div class="card card-modern p-4" style="width: 400px;">
        <div class="text-center mb-4">
            <h2 class="text-primary fw-bold"><i class="fa-solid fa-hands-holding-child"></i> Peduli Yatim</h2>
            <p class="text-muted">Sistem Manajemen Beasiswa</p>
        </div>

        <?php if(isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-bold shadow">MASUK APLIKASI</button>
        </form>
        <div class="text-center mt-3">
            <small class="text-muted">2025 STMIK Tazkia Project</small>
        </div>
    </div>

</body>
</html>