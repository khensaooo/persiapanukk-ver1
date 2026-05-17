<?php
session_start();
require 'config.php';
checkAuth();
checkRole(['superadmin', 'admin']);

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    $status = ($action == 'approve') ? 'approved' : 'rejected';
    
    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id_user = ?");
    $stmt->execute([$status, $id]);
    header("Location: verify.php");
}

// Ambil user pending
$stmt = $pdo->query("SELECT u.id_user, u.username, u.created_at, a.nama_lengkap, a.nis, a.jurusan 
                     FROM users u 
                     JOIN alumni a ON u.id_user = a.id_user 
                     WHERE u.status = 'pending'");
$pendings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Verifikasi Pendaftaran</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>body{padding:20px; background:#f0f2f5;} .container{background:white; padding:20px; border-radius:8px;}</style>
</head>
<body>
    <div class="container">
        <h2>Verifikasi Pendaftaran Pending</h2>
        <a href="dashboard.php">Kembali</a>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Jurusan</th>
                    <th>Tgl Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($pendings as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?php echo $row['nis']; ?></td>
                    <td><?php echo $row['jurusan']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a href="?action=approve&id=<?php echo $row['id_user']; ?>" class="btn-sm btn-success">Approve</a>
                        <a href="?action=reject&id=<?php echo $row['id_user']; ?>" class="btn-sm btn-danger" onclick="return confirm('Tolak user ini?')">Reject</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>