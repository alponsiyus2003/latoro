-- =====================================================
-- MIGRATION V2 - LATORO LAUNDRY
-- Jalankan file ini HANYA jika database `latoro` sudah pernah dibuat
-- sebelumnya (dari database.sql versi lama) dan ingin di-upgrade
-- supaya mendukung fitur baru:
--   - Ubah Profil
--   - QR Code pembayaran (QRIS)
--   - Edit User & Role (dengan alur persetujuan admin untuk staff)
--
-- Cara pakai:
--   mysql -u root latoro < migration_v2.sql
-- =====================================================

USE latoro;

ALTER TABLE delete_requests
    ADD COLUMN tipe ENUM('hapus','edit') NOT NULL DEFAULT 'hapus'
        COMMENT 'jenis pengajuan: hapus akun atau ubah data/role' AFTER target_user_id,
    ADD COLUMN new_nama VARCHAR(100) DEFAULT NULL COMMENT 'usulan nama baru (khusus tipe edit)' AFTER alasan,
    ADD COLUMN new_email VARCHAR(100) DEFAULT NULL COMMENT 'usulan email baru (khusus tipe edit)' AFTER new_nama,
    ADD COLUMN new_no_hp VARCHAR(20) DEFAULT NULL COMMENT 'usulan no hp baru (khusus tipe edit)' AFTER new_email,
    ADD COLUMN new_alamat TEXT DEFAULT NULL COMMENT 'usulan alamat baru (khusus tipe edit)' AFTER new_no_hp,
    ADD COLUMN new_role ENUM('admin','staff','user') DEFAULT NULL COMMENT 'usulan role baru (khusus tipe edit)' AFTER new_alamat;

ALTER TABLE users
    ADD COLUMN foto VARCHAR(255) DEFAULT NULL AFTER alamat;
