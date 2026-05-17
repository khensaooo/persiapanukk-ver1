-- 1. Membuat Database
CREATE DATABASE IF NOT EXISTS ALUMNINOY;
USE ALUMNINOY;

-- 2. Tabel Users (Untuk Login & Role)
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('superadmin','admin','alumni') DEFAULT 'alumni',
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 3. Tabel Alumni (Data Biodata)
CREATE TABLE alumni (
    id_alumni INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    angkatan INT(4) NOT NULL,
    jurusan ENUM('RPL','Animasi','TKJ','TJAT') NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    pekerjaan VARCHAR(100) NULL,
    perusahaan VARCHAR(100) NULL,
    alamat TEXT NULL,
    id_user INT,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- 4. Tabel User Settings (Foto Profil)
CREATE TABLE user_settings (
    id_setting INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    profile_photo VARCHAR(255) NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- 5. Insert Default Super Admin
-- Username: superadmin
-- Password: admin123
-- Hash di bawah adalah hasil bcrypt dari 'admin123'
INSERT INTO users (username, password, role, status) 
VALUES ('superadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin', 'approved');
