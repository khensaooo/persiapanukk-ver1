<?php
session_start(); // Memulai session agar bisa diakses/dihapus

session_destroy(); // Menghapus semua data session (logout user)

header("Location: login.php"); // Redirect user ke halaman login setelah logout

exit(); // Hentikan eksekusi script supaya redirect langsung jalan
?>
