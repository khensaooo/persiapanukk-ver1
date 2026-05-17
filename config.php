<?php
$host = 'localhost';
$dbname = 'ALUMNINOY';
$username = 'root';
$password = ''; // Sesuaikan jika ada password mysql

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Koneksi Gagal: " . $e->getMessage());
}

// Helper Functions
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function checkRole($allowed_roles = []) {
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: dashboard.php"); // Atau halaman error
        exit();
    }
}
?>