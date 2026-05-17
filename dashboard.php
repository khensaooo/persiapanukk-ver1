<?php
session_start();
require 'config.php';
checkAuth();

// Ambil Role untuk ditampilkan
$user_role = $_SESSION['role'];

// Query Data Alumni (Hanya role 'alumni' yang tampil, Admin exclude)
$sql = "SELECT a.*, s.profile_photo 
        FROM alumni a 
        JOIN users u ON a.id_user = u.id_user 
        LEFT JOIN user_settings s ON u.id_user = s.id_user
        WHERE u.role = 'alumni'
        ORDER BY a.angkatan DESC";
$stmt = $pdo->query($sql);
$alumni_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Alumni</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* Layout Dashboard */
        body { display: flex; height: 100vh; overflow: hidden; background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; background: #fff; padding: 20px; box-shadow: 2px 0 10px rgba(0,0,0,0.05); display: flex; flex-direction: column; z-index: 10; }
        .main-content { flex: 1; padding: 30px; overflow-y: auto; position: relative; }
        
        /* Logo Area */
        .logo-area { text-align: center; margin-bottom: 30px; }
        .logo-area img { width: 80px; height: auto; margin-bottom: 10px; }
        .logo-area h3 { color: #333; margin: 0; font-size: 1.2rem; }
        
        /* User Info Sidebar */
        .user-info { background: #eef2f7; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; }
        .user-info strong { display: block; color: #1976d2; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        .user-info span { font-weight: bold; font-size: 1.1rem; }

        .nav-link { display: block; padding: 12px 15px; margin-bottom: 5px; text-decoration: none; color: #555; border-radius: 8px; transition: 0.3s; font-weight: 500; }
        .nav-link:hover, .nav-link.active { background: #e3f2fd; color: #1976d2; transform: translateX(5px); }
        .logout-btn { margin-top: auto; color: #dc3545; font-weight: bold; }
        .logout-btn:hover { background: #ffeaea; color: #c82333; }

        /* Filter Section */
        .filter-container { display: flex; gap: 15px; margin-bottom: 25px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); align-items: center; }
        .search-box { flex: 2; }
        .filter-box { flex: 1; }        .form-control { width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; }
        
        /* Table Styling */
        .styled-table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.03); }
        .styled-table thead tr { background-color: #1976d2; color: #ffffff; text-align: left; }
        .styled-table th, .styled-table td { padding: 15px; }
        .styled-table tbody tr { border-bottom: 1px solid #eeeeee; transition: 0.2s; }
        .styled-table tbody tr:hover { background-color: #f9f9f9; }
        
        /* Alert Flash */
        .alert-flash { padding: 15px; margin-bottom: 20px; border-radius: 8px; color: white; animation: slideDown 0.5s ease; }
        .bg-success { background-color: #28a745; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-area">
            <!-- GANTI SRC DENGAN LOGO SEKOLAH ANDA -->
            <img src="png/logo.jpg" alt="Logo SMK Telkom">
            <h3>ALUMNINOY</h3>
        </div>
        
        <div class="user-info">
            <strong>Role Anda:</strong>
            <span><?php echo htmlspecialchars($user_role); ?></span>
        </div>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 10px 0;">
        
        <a href="dashboard.php" class="nav-link active">📊 Data Alumni</a>
        <a href="profile.php" class="nav-link">👤 Profil Saya</a>
        
        <?php if ($user_role == 'superadmin' || $user_role == 'admin'): ?>
            <a href="verify.php" class="nav-link">✅ Verifikasi User</a>
            <a href="alumni_manage.php" class="nav-link">⚙️ Kelola Alumni</a>
        <?php endif; ?>
        
        <a href="logout.php" class="nav-link logout-btn">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Flash Message Success -->
        <?php if(isset($_SESSION['success_msg'])): ?>
            <div class="alert-flash bg-success">
                <?php 
                    echo $_SESSION['success_msg']; 
                    unset($_SESSION['success_msg']);                 ?>
            </div>
        <?php endif; ?>

        <h2 style="margin-bottom: 20px; color: #333;">Direktori Alumni</h2>

        <!-- Filter & Search Terpisah -->
        <div class="filter-container">
            <div class="search-box">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari nama alumni..." onkeyup="filterTable()">
            </div>
            <div class="filter-box">
                <select id="jurusanFilter" class="form-control" onchange="filterTable()">
                    <option value="">Semua Jurusan</option>
                    <option value="RPL">RPL</option>
                    <option value="Animasi">Animasi</option>
                    <option value="TKJ">TKJ</option>
                    <option value="TJAT">TJAT</option>
                </select>
            </div>
        </div>

        <table class="styled-table" id="alumniTable">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="10%">Foto</th>
                    <th width="25%">Nama Lengkap</th>
                    <th width="10%">Angkatan</th>
                    <th width="15%">Jurusan</th>
                    <th width="20%">Pekerjaan / Perusahaan</th>
                    <th width="15%">Kontak</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($alumni_list as $row): 
                    $photo = !empty($row['profile_photo']) ? 'uploads/foto_profil/'.$row['profile_photo'] : 'https://via.placeholder.com/50';
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><img src="<?php echo htmlspecialchars($photo); ?>" alt="Foto" width="45" height="45" style="border-radius:50%; object-fit: cover; border: 2px solid #ddd;"></td>
                    <td style="font-weight: 600;"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?php echo $row['angkatan']; ?></td>
                    <td><span class="badge"><?php echo $row['jurusan']; ?></span></td>
                    <td>
                        <div style="font-weight:bold; color:#555;"><?php echo htmlspecialchars($row['pekerjaan'] ?? '-'); ?></div>
                        <small style="color:#888;"><?php echo htmlspecialchars($row['perusahaan'] ?? ''); ?></small>
                    </td>                    <td>
                        <div style="font-size:0.9em;">📧 <?php echo htmlspecialchars($row['email']); ?></div>
                        <div style="font-size:0.9em;">📱 <?php echo htmlspecialchars($row['no_hp']); ?></div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <script src="main.js"></script>
</body>
</html>