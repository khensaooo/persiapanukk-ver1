<?php
session_start();
require 'config.php';
checkAuth();
checkRole(['superadmin', 'admin']);

// Proses Edit Data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_alumni'])) {
    try {
        $id_user = $_POST['id_user'];
        $pekerjaan = $_POST['pekerjaan'];
        $perusahaan = $_POST['perusahaan'];
        $no_hp = $_POST['no_hp'];
        $alamat = $_POST['alamat'];

        $sql = "UPDATE alumni SET pekerjaan=?, perusahaan=?, no_hp=?, alamat=? WHERE id_user=?";
        $pdo->prepare($sql)->execute([$pekerjaan, $perusahaan, $no_hp, $alamat, $id_user]);
        
        $_SESSION['success_msg'] = "Data alumni berhasil diupdate.";
        header("Location: alumni_manage.php");
        exit();
    } catch (Exception $e) {
        $error = "Gagal update: " . $e->getMessage();
    }
}

// Hapus Data
if (isset($_GET['delete'])) {
    $id_user = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id_user = ?");
    $stmt->execute([$id_user]);
    header("Location: alumni_manage.php");
}

// Ambil Semua Alumni
$stmt = $pdo->query("SELECT u.id_user, u.username, u.role, u.status, a.* 
                     FROM users u 
                     JOIN alumni a ON u.id_user = a.id_user");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Alumni</title>
    <!-- Memanggil CSS Global -->
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* PERBAIKAN SCROLL & LAYOUT */
        body {
            padding: 20px;             background: #f0f2f5; 
            font-family: 'Segoe UI', sans-serif;
            height: 100vh; /* Pastikan body setinggi layar */
            overflow: hidden; /* Mencegah double scrollbar di body */
        } 
        
        .container {
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            max-width: 1200px; 
            margin: 0 auto; 
            
            /* KUNCI PERBAIKAN SCROLL DI SINI */
            max-height: 90vh; /* Batasi tinggi container maksimal 90% layar */
            overflow-y: auto; /* Aktifkan scroll vertikal jika konten panjang */
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Styling Modal (Popup Edit) - Agar tidak mengganggu scroll utama */
        .modal { 
            display: none; 
            position: fixed; 
            z-index: 1000; /* Z-index tinggi agar di atas segalanya */
            left: 0; 
            top: 0; 
            width: 100%; 
            height: 100%; 
            overflow: auto; /* Scroll di dalam modal jika form panjang */
            background-color: rgba(0,0,0,0.5); 
        }
        .modal-content { 
            background-color: #fefefe; 
            margin: 5% auto; /* Posisi lebih ke atas */
            padding: 20px; 
            border: 1px solid #888; 
            width: 50%; 
            border-radius: 10px; 
            position: relative;
        }        
        .close { 
            color: #aaa; 
            float: right; 
            font-size: 28px; 
            font-weight: bold; 
            cursor: pointer; 
        }
        .close:hover { color: black; }
    </style>
</head><body>
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h2>Manajemen Data Alumni</h2>
            <a href="dashboard.php" class="btn-primary" style="text-decoration:none; padding:8px 15px; font-size:0.9rem;">Kembali</a>
        </div>
        
        <?php if(isset($_SESSION['success_msg'])): ?>
            <div class="alert success"><?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?></div>
        <?php endif; ?>

        <table class="styled-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?php echo $row['nis']; ?></td>
                    <td><?php echo $row['jurusan']; ?></td>
                    <td><span class="badge"><?php echo $row['status']; ?></span></td>
                    <td>
                        <?php if($row['role'] != 'superadmin'): ?>
                            <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)" class="btn-sm btn-success">Edit</button>
                            <a href="?delete=<?php echo $row['id_user']; ?>" class="btn-sm btn-danger" onclick="return confirm('Hapus permanen?')">Hapus</a>
                        <?php else: ?> - <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
            <h3>Edit Data Alumni</h3>
            <form method="POST">
                <input type="hidden" name="id_user" id="edit_id_user">
                <div class="form-group">
                    <label>Nama (Readonly)</label>
                    <input type="text" id="edit_nama" disabled>                </div>
                <div class="form-group">
                    <label>Pekerjaan</label>
                    <input type="text" name="pekerjaan" id="edit_pekerjaan">
                </div>
                <div class="form-group">
                    <label>Perusahaan</label>
                    <input type="text" name="perusahaan" id="edit_perusahaan">
                </div>
                <div class="form-group">
                    <label>No HP</label>
                    <input type="text" name="no_hp" id="edit_no_hp">
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" id="edit_alamat"></textarea>
                </div>
                <button type="submit" name="edit_alumni" class="btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(data) {
            document.getElementById('edit_id_user').value = data.id_user;
            document.getElementById('edit_nama').value = data.nama_lengkap;
            document.getElementById('edit_pekerjaan').value = data.pekerjaan || '';
            document.getElementById('edit_perusahaan').value = data.perusahaan || '';
            document.getElementById('edit_no_hp').value = data.no_hp;
            document.getElementById('edit_alamat').value = data.alamat || '';
            document.getElementById('editModal').style.display = "block";
        }
        
        // Tutup modal jika klik di luar area konten modal
        window.onclick = function(event) {
            var modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>