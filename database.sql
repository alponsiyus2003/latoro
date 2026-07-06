-- =====================================================
-- DATABASE LATORO LAUNDRY
-- Import file ini di phpMyAdmin / mysql client
-- =====================================================

CREATE DATABASE IF NOT EXISTS latoro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latoro;

-- =====================================================
-- TABEL USERS (Admin, Staff, User/Pembeli)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20) DEFAULT NULL,
    alamat TEXT DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    role ENUM('admin','staff','user') NOT NULL DEFAULT 'user',
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABEL ORDERS (Pesanan Laundry)
-- =====================================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    jenis_layanan VARCHAR(100) NOT NULL,
    berat DECIMAL(5,2) NOT NULL DEFAULT 0,
    harga DECIMAL(10,2) NOT NULL DEFAULT 0,
    catatan VARCHAR(255) DEFAULT NULL,
    tanggal_masuk DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    status_laundry ENUM('diproses','selesai','diambil') NOT NULL DEFAULT 'diproses',
    status_bayar ENUM('belum_bayar','lunas') NOT NULL DEFAULT 'belum_bayar',
    metode_bayar VARCHAR(50) DEFAULT NULL,
    dibuat_oleh INT DEFAULT NULL COMMENT 'staff/admin id jika input manual',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABEL DELETE_REQUESTS (Pengajuan hapus user oleh staff -> disetujui admin)
-- =====================================================
CREATE TABLE IF NOT EXISTS delete_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT NOT NULL,
    target_user_id INT NOT NULL,
    tipe ENUM('hapus','edit') NOT NULL DEFAULT 'hapus' COMMENT 'jenis pengajuan: hapus akun atau ubah data/role',
    alasan TEXT DEFAULT NULL,
    new_nama VARCHAR(100) DEFAULT NULL COMMENT 'usulan nama baru (khusus tipe edit)',
    new_email VARCHAR(100) DEFAULT NULL COMMENT 'usulan email baru (khusus tipe edit)',
    new_no_hp VARCHAR(20) DEFAULT NULL COMMENT 'usulan no hp baru (khusus tipe edit)',
    new_alamat TEXT DEFAULT NULL COMMENT 'usulan alamat baru (khusus tipe edit)',
    new_role ENUM('admin','staff','user') DEFAULT NULL COMMENT 'usulan role baru (khusus tipe edit)',
    status ENUM('pending','disetujui','ditolak') NOT NULL DEFAULT 'pending',
    admin_id INT DEFAULT NULL,
    catatan_admin VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (target_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- SEED DATA (akun default)
-- Password asli (belum di-hash), gunakan ini untuk login:
--   admin@latoro.com  / admin123
--   staff@latoro.com  / staff123
--   user@latoro.com   / user123
-- =====================================================
INSERT INTO users (nama, email, password, role) VALUES
('Administrator', 'admin@latoro.com', '$2y$10$9Pl9nl/OIgzubHY7VBM18etcRLtN4snPM92GXViRZMCzo5Je4Rt9u', 'admin'),
('Staff Latoro', 'staff@latoro.com', '$2y$10$KCqSEtIes6Wz4cux3OEstuHtjyZ3ESF9jQCeKhWm4GumZ8m8xm9CW', 'staff'),
('Budi Pelanggan', 'user@latoro.com', '$2y$10$HO26yFQCnpFsbLF0lt9f9urfql0J5lo4B/8GzgOj9XnirZdEkK3vO', 'user');

INSERT INTO orders (user_id, jenis_layanan, berat, harga, tanggal_masuk, tanggal_selesai, status_laundry, status_bayar) VALUES
(3, 'Cuci + Setrika (Reguler)', 3.5, 21000, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'diproses', 'belum_bayar');
