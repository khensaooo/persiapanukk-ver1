<?php
session_start();
require 'config.php';
checkAuth();

$id_user = $_SESSION['user_id'];
$msg = "";
$msg_type = "";

// Ambil data
$stmt = $pdo->prepare("SELECT a.*, s.profile_photo FROM alumni a LEFT JOIN user_settings s ON a.id_user = s.id_user WHERE a.id_user = ?");
$stmt->execute([$id_user]);
$data = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo->beginTransaction();

        // Update Biodata
        $pekerjaan = $_POST['pekerjaan'];
        $perusahaan = $_POST['perusahaan'];
        $alamat = $_POST['alamat'];
        $no_hp = $_POST['no_hp'];

        $sqlUpdate = "UPDATE alumni SET pekerjaan=?, perusahaan=?, alamat=?, no_hp=? WHERE id_user=?";
        $pdo->prepare($sqlUpdate)->execute([$pekerjaan, $perusahaan, $alamat, $no_hp, $id_user]);

        // Upload Foto
        if (!empty($_FILES['foto']['name'])) {
            $targetDir = "uploads/foto_profil/";
            $fileExt = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
            $allowTypes = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($fileExt, $allowTypes) && $_FILES['foto']['size'] < 2000000) {
                $fileName = uniqid() . '.' . $fileExt;
                $targetPath = $targetDir . $fileName;
                
                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetPath)) {
                    if (!empty($data['profile_photo']) && file_exists($targetDir . $data['profile_photo'])) {
                        unlink($targetDir . $data['profile_photo']);
                    }
                    $pdo->prepare("UPDATE user_settings SET profile_photo=? WHERE id_user=?")->execute([$fileName, $id_user]);
                }
            } else {
                throw new Exception("File harus JPG/PNG/Webp dan max 2MB.");
            }
        }

        // Ganti Password (Dengan Konfirmasi)
        if (!empty($_POST['new_password'])) {            $current_pass = $_POST['current_password'];
            $new_pass = $_POST['new_password'];
            $confirm_pass = $_POST['confirm_new_password']; // Baru

            if ($new_pass !== $confirm_pass) {
                throw new Exception("Konfirmasi password baru tidak cocok.");
            }

            // Cek password lama
            $stmtUser = $pdo->prepare("SELECT password FROM users WHERE id_user = ?");
            $stmtUser->execute([$id_user]);
            $userHash = $stmtUser->fetchColumn();

            if (password_verify($current_pass, $userHash)) {
                $newHash = password_hash($new_pass, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password=? WHERE id_user=?")->execute([$newHash, $id_user]);
            } else {
                throw new Exception("Password lama salah.");
            }
        }

        $pdo->commit();
        
        // Set Flash Message
        $_SESSION['success_msg'] = "Profil berhasil diperbarui!";
        header("Location: profile.php");
        exit();

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $msg = $e->getMessage();
        $msg_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { background: #f4f6f9; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .alert.error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>    <div class="container">
        <h2>Edit Profil Alumni</h2>
        <a href="dashboard.php" style="text-decoration:none; color:#1976d2;">&laquo; Kembali ke Dashboard</a>
        <hr style="margin: 20px 0;">
        
        <?php if(!empty($msg)): ?>
            <div class="alert <?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="grid-2">
                <div>
                    <h3>Biodata</h3>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>Pekerjaan Saat Ini</label>
                        <input type="text" name="pekerjaan" value="<?php echo htmlspecialchars($data['pekerjaan'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Perusahaan/Instansi</label>
                        <input type="text" name="perusahaan" value="<?php echo htmlspecialchars($data['perusahaan'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="no_hp" value="<?php echo htmlspecialchars($data['no_hp']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" rows="3"><?php echo htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div>
                    <h3>Pengaturan Akun</h3>
                    <div class="form-group">
                        <label>Foto Profil</label><br>
                        <?php if(!empty($data['profile_photo'])): ?>
                            <img src="uploads/foto_profil/<?php echo $data['profile_photo']; ?>" width="100" style="border-radius:50%; margin-bottom:10px;"><br>
                        <?php endif; ?>
                        <input type="file" name="foto" accept="image/*">
                    </div>
                    <hr>
                    <div class="form-group">
                        <label>Password Lama</label>
                        <input type="password" name="current_password" placeholder="Isi jika ingin ganti password">
                    </div>
                    <div class="form-group">
                        <label>Password Baru</label>                        <input type="password" name="new_password">
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_new_password">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn-primary mt-2">Simpan Perubahan</button>
        </form>
    </div>
</body>
</html>