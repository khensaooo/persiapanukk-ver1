<?php
session_start();
require 'config.php';

$step = isset($_GET['step']) ? $_GET['step'] : 'form'; // form atau success

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo->beginTransaction();

        // Input
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirm_pass = $_POST['confirm_password']; // Baru
        $nis = trim($_POST['nis']);
        $nama = trim($_POST['nama_lengkap']);
        $angkatan = intval($_POST['angkatan']);
        $jurusan = $_POST['jurusan'];
        $email = trim($_POST['email']);
        $no_hp = trim($_POST['no_hp']);

        // Validasi
        if ($password !== $confirm_pass) throw new Exception("Konfirmasi password tidak cocok.");
        if (strlen($username) < 4) throw new Exception("Username minimal 4 karakter.");
        if (strlen($password) < 6) throw new Exception("Password minimal 6 karakter.");
        if (!ctype_digit($nis) || strlen($nis) < 10) throw new Exception("NIS harus angka minimal 10 digit."); // Update 10 digit
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new Exception("Format email tidak valid.");
        if (strlen($no_hp) < 10) throw new Exception("Nomor HP minimal 10 digit.");

        // Cek Duplikat
        $stmt = $pdo->prepare("SELECT id_user FROM users WHERE username = ? UNION SELECT id_user FROM alumni WHERE nis = ? OR email = ?");
        $stmt->execute([$username, $nis, $email]);
        if ($stmt->rowCount() > 0) throw new Exception("Username, NIS, atau Email sudah terdaftar.");

        // Insert User
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmtUser = $pdo->prepare("INSERT INTO users (username, password, role, status) VALUES (?, ?, 'alumni', 'pending')");
        $stmtUser->execute([$username, $hash]);
        $id_user = $pdo->lastInsertId();

        // Insert Alumni
        $stmtAlumni = $pdo->prepare("INSERT INTO alumni (id_user, nis, nama_lengkap, angkatan, jurusan, email, no_hp) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmtAlumni->execute([$id_user, $nis, $nama, $angkatan, $jurusan, $email, $no_hp]);

        // Insert Setting Default
        $stmtSet = $pdo->prepare("INSERT INTO user_settings (id_user) VALUES (?)");
        $stmtSet->execute([$id_user]);

        $pdo->commit();
        header("Location: register.php?step=success");        exit();

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Alumni - SMK Telkom Lampung</title>
    <link rel="stylesheet" href="assets/register.css">
    <style>
        /* Style khusus halaman sukses */
        .success-card { text-align: center; padding: 40px; }
        .success-icon { font-size: 50px; color: #28a745; margin-bottom: 20px; }
        .btn-home { display: inline-block; margin-top: 20px; padding: 10px 25px; background: #1976d2; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <!-- Background Layers -->
    <div id="bgLayer1" class="bg-layer"></div>
    <div id="bgLayer2" class="bg-layer"></div>
    <div class="overlay"></div>

    <div class="container">
        <div class="glass-card">
            
            <!-- LOGO HEADER -->
            <div style="text-align: center; margin-bottom: 20px;">
                <img src="png/logo.jpg" alt="Logo" style="width: 80px;">
                <h2 style="margin-top: 10px;">SMK Telkom Lampung</h2>
            </div>

            <?php if($step == 'success'): ?>
                <!-- HALAMAN SUKSES KREATIF -->
                <div class="success-card">
                    <div class="success-icon">🎉</div>
                    <h3>Pendaftaran Berhasil!</h3>
                    <p style="color: #666; margin: 15px 0;">Terima kasih telah bergabung. Akun Anda sedang menunggu verifikasi dari Admin.</p>
                    <p>Silakan cek berkala atau hubungi admin jika terlalu lama.</p>
                    <a href="login.php" class="btn-home">Ke Halaman Login</a>
                </div>
            <?php else: ?>
                <!-- FORM REGISTER -->
                <?php if(isset($error)): ?>
                    <div class="alert error"><?php echo $error; ?></div>                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required minlength="4">
                    </div>
                    
                    <div class="row">
                        <div class="col">
                            <label>Password</label>
                            <input type="password" name="password" required minlength="6">
                        </div>
                        <div class="col">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="confirm_password" required minlength="6">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>NIS (Min 10 Digit)</label>
                        <input type="text" name="nis" required pattern="\d{10,}" title="Hanya angka, min 10 digit">
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" required>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label>Angkatan</label>
                            <input type="number" name="angkatan" required min="2000" max="2100">
                        </div>
                        <div class="col">
                            <label>Jurusan</label>
                            <select name="jurusan" required>
                                <option value="">Pilih...</option>
                                <option value="RPL">RPL</option>
                                <option value="Animasi">Animasi</option>
                                <option value="TKJ">TKJ</option>
                                <option value="TJAT">TJAT</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="no_hp" required pattern="\d{10,}" title="Min 10 digit angka">                    </div>
                    <button type="submit" class="btn-primary">Daftar Sekarang</button>
                    <p class="text-center mt-2">Sudah punya akun? <a href="login.php">Login</a></p>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <script src="main.js"></script>
</body>
</html>