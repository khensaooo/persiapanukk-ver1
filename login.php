<?php
session_start(); // Memulai session untuk menyimpan data login user
require 'config.php'; // Memanggil file konfigurasi (koneksi database)

// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php"); // Jika sudah login, langsung ke dashboard
    exit();
}

$error = ""; // Variabel untuk menampung pesan error

// Proses login ketika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']); // Ambil username dari input
    $password = $_POST['password'];       // Ambil password dari input

    // Cari user berdasarkan username
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Verifikasi password dengan hash di database
    if ($user && password_verify($password, $user['password'])) {
        // Cek status akun
        if ($user['status'] == 'pending') {
            $error = "Akun belum diverifikasi."; // Jika belum diverifikasi
        } elseif ($user['status'] == 'rejected') {
            $error = "Pendaftaran ditolak."; // Jika ditolak
        } else {
            // Jika valid → simpan data user ke session
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: dashboard.php"); // Redirect ke dashboard
            exit();
        }
    } else {
        $error = "Username atau password salah."; // Jika login gagal
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal Alumni</title>
    <!-- Memanggil CSS khusus login -->
    <link rel="stylesheet" href="assets/login.css"> 
</head>
<body>
    <!-- Background slideshow -->
    <div id="bgLayer1" class="bg-layer"></div>
    <div id="bgLayer2" class="bg-layer"></div>
    <div class="overlay"></div>

    <!-- Wrapper login -->
    <div class="login-wrapper">
        <div class="login-card">
            <!-- Logo sekolah -->
            <img src="png/logo.jpg" alt="Logo SMK Telkom" class="logo-img">
            
            <h2>Portal Alumni<br><small>SMK Telkom Lampung</small></h2>
            
            <!-- Tampilkan pesan error jika ada -->
            <?php if(!empty($error)): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Form login -->
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Masukkan username" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Masukkan password">
                </div>
                
                <button type="submit" class="btn-primary">MASUK</button>
            </form>
            
            <!-- Link ke halaman register -->
            <p class="link-text">
                Belum punya akun? <a href="register.php">Daftar disini</a>
            </p>
        </div>
    </div>

    <!-- JS untuk slideshow background -->
    <script src="main.js"></script>
</body>
</html>
