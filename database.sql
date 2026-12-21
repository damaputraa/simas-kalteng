-- ============================================================================
-- SIMAS KALIMANTAN TENGAH
-- Sistem Informasi Masjid & Mushalla Provinsi Kalimantan Tengah
-- Relational MySQL / MariaDB Schema & Pre-Seeded Data (MySQL 5.7+ Compatible)
-- Charset: utf8mb4 / Collation: utf8mb4_unicode_ci
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `simas_kalteng`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `simas_kalteng`;

SET NAMES utf8mb4;
SET TIME_ZONE = '+07:00';
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- Drop tables in reverse dependency order for clean re-import
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `audit_log`;
DROP TABLE IF EXISTS `login_attempts`;
DROP TABLE IF EXISTS `permohonan`;
DROP TABLE IF EXISTS `pesan_kontak`;
DROP TABLE IF EXISTS `faq`;
DROP TABLE IF EXISTS `berita`;
DROP TABLE IF EXISTS `log_verifikasi`;
DROP TABLE IF EXISTS `rumah_ibadah_foto`;
DROP TABLE IF EXISTS `rumah_ibadah_fasilitas`;
DROP TABLE IF EXISTS `rumah_ibadah`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `fasilitas`;
DROP TABLE IF EXISTS `status_tanah`;
DROP TABLE IF EXISTS `tipologi`;
DROP TABLE IF EXISTS `kelurahan`;
DROP TABLE IF EXISTS `kecamatan`;
DROP TABLE IF EXISTS `kabupaten_kota`;
DROP TABLE IF EXISTS `provinsi`;

-- ----------------------------------------------------------------------------
-- 1. Tabel Provinsi (Terkunci di Provinsi Kalimantan Tengah - Kode 62)
-- ----------------------------------------------------------------------------
CREATE TABLE `provinsi` (
  `id` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(4) NOT NULL,
  `kode_simas` VARCHAR(4) NOT NULL DEFAULT '21',
  `nama` VARCHAR(100) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_provinsi_kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabel Kabupaten / Kota (14 Kab/Kota di Kalimantan Tengah)
-- ----------------------------------------------------------------------------
CREATE TABLE `kabupaten_kota` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `kode` VARCHAR(10) NOT NULL,
  `kode_simas` VARCHAR(4) NOT NULL,
  `nama` VARCHAR(120) NOT NULL,
  `tipe` ENUM('Kabupaten','Kota') NOT NULL DEFAULT 'Kabupaten',
  `latitude` DECIMAL(10,7) DEFAULT NULL,
  `longitude` DECIMAL(10,7) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kabkota_kode` (`kode`),
  KEY `idx_kabkota_provinsi` (`provinsi_id`),
  CONSTRAINT `fk_kabkota_provinsi` FOREIGN KEY (`provinsi_id`)
    REFERENCES `provinsi` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabel Kecamatan
-- ----------------------------------------------------------------------------
CREATE TABLE `kecamatan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kabupaten_kota_id` INT UNSIGNED NOT NULL,
  `kode` VARCHAR(12) NOT NULL,
  `kode_simas` VARCHAR(4) NOT NULL,
  `nama` VARCHAR(120) NOT NULL,
  `latitude` DECIMAL(10,7) DEFAULT NULL,
  `longitude` DECIMAL(10,7) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kecamatan_kode` (`kode`),
  KEY `idx_kecamatan_kabkota` (`kabupaten_kota_id`),
  CONSTRAINT `fk_kecamatan_kabkota` FOREIGN KEY (`kabupaten_kota_id`)
    REFERENCES `kabupaten_kota` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabel Kelurahan / Desa
-- ----------------------------------------------------------------------------
CREATE TABLE `kelurahan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kecamatan_id` INT UNSIGNED NOT NULL,
  `kode` VARCHAR(16) NOT NULL,
  `nama` VARCHAR(120) NOT NULL,
  `jenis` ENUM('Kelurahan','Desa') NOT NULL DEFAULT 'Kelurahan',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kelurahan_kode` (`kode`),
  KEY `idx_kelurahan_kecamatan` (`kecamatan_id`),
  CONSTRAINT `fk_kelurahan_kecamatan` FOREIGN KEY (`kecamatan_id`)
    REFERENCES `kecamatan` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Tabel Roles (RBAC 3 Level)
-- ----------------------------------------------------------------------------
CREATE TABLE `roles` (
  `id` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(40) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `deskripsi` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Tabel Users (Pengguna Panel Admin Berjenjang)
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` TINYINT UNSIGNED NOT NULL,
  `kabupaten_kota_id` INT UNSIGNED DEFAULT NULL,
  `kecamatan_id` INT UNSIGNED DEFAULT NULL,
  `nama_lengkap` VARCHAR(120) NOT NULL,
  `username` VARCHAR(60) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `no_hp` VARCHAR(30) DEFAULT NULL,
  `jabatan` VARCHAR(120) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role_id`),
  KEY `idx_users_kabkota` (`kabupaten_kota_id`),
  KEY `idx_users_kecamatan` (`kecamatan_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`)
    REFERENCES `roles` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_users_kabkota` FOREIGN KEY (`kabupaten_kota_id`)
    REFERENCES `kabupaten_kota` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_users_kecamatan` FOREIGN KEY (`kecamatan_id`)
    REFERENCES `kecamatan` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Tabel Tipologi Masjid & Mushalla
-- ----------------------------------------------------------------------------
CREATE TABLE `tipologi` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis` ENUM('Masjid','Mushalla') NOT NULL,
  `kode_simas` VARCHAR(4) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT,
  `badge_color` VARCHAR(30) NOT NULL DEFAULT 'success',
  `warna` VARCHAR(9) NOT NULL DEFAULT '#00897B',
  `urutan` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tipologi_jenis_nama` (`jenis`, `nama`),
  KEY `idx_tipologi_jenis` (`jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. Tabel Master Status Tanah
-- ----------------------------------------------------------------------------
CREATE TABLE `status_tanah` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(80) NOT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_status_tanah_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. Tabel Master Fasilitas
-- ----------------------------------------------------------------------------
CREATE TABLE `fasilitas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `ikon` VARCHAR(80) NOT NULL DEFAULT 'fa-solid fa-check-circle',
  `kategori` VARCHAR(60) NOT NULL DEFAULT 'Umum',
  `urutan` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_fasilitas_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. Tabel Utama Rumah Ibadah (Masjid & Mushalla)
-- ----------------------------------------------------------------------------
CREATE TABLE `rumah_ibadah` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_id_simas` VARCHAR(30) NOT NULL,
  `jenis` ENUM('Masjid','Mushalla') NOT NULL DEFAULT 'Masjid',
  `tipologi_id` INT UNSIGNED NOT NULL,
  `nama` VARCHAR(180) NOT NULL,
  `tahun_berdiri` SMALLINT UNSIGNED DEFAULT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `rt_rw` VARCHAR(20) DEFAULT NULL,
  `kode_pos` VARCHAR(10) DEFAULT NULL,
  `kabupaten_kota_id` INT UNSIGNED NOT NULL,
  `kecamatan_id` INT UNSIGNED NOT NULL,
  `kelurahan_id` INT UNSIGNED NOT NULL,
  `latitude` DECIMAL(10,7) DEFAULT NULL,
  `longitude` DECIMAL(10,7) DEFAULT NULL,
  `luas_tanah` DECIMAL(12,2) DEFAULT 0.00,
  `luas_bangunan` DECIMAL(12,2) DEFAULT 0.00,
  `status_tanah_id` INT UNSIGNED DEFAULT NULL,
  `no_sertifikat_tanah` VARCHAR(100) DEFAULT NULL,
  `daya_tampung` INT UNSIGNED DEFAULT 0,
  `jumlah_pengurus` INT UNSIGNED DEFAULT 0,
  `jumlah_imam` INT UNSIGNED DEFAULT 0,
  `jumlah_khatib` INT UNSIGNED DEFAULT 0,
  `jumlah_muadzin` INT UNSIGNED DEFAULT 0,
  `jumlah_remaja_masjid` INT UNSIGNED DEFAULT 0,
  `nama_ketua_takmir` VARCHAR(120) DEFAULT NULL,
  `no_telp` VARCHAR(35) DEFAULT NULL,
  `email` VARCHAR(120) DEFAULT NULL,
  `website` VARCHAR(160) DEFAULT NULL,
  `sejarah_singkat` TEXT,
  `kegiatan_rutin` TEXT,
  `foto_utama` VARCHAR(255) DEFAULT NULL,
  `is_unggulan` TINYINT(1) NOT NULL DEFAULT 0,
  `status_verifikasi` ENUM('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  `catatan_verifikasi` TEXT,
  `verified_by` INT UNSIGNED DEFAULT NULL,
  `verified_at` DATETIME DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_rumah_ibadah_nomor_simas` (`nomor_id_simas`),
  KEY `idx_ri_jenis_status` (`jenis`, `status_verifikasi`),
  KEY `idx_ri_wilayah` (`kabupaten_kota_id`, `kecamatan_id`, `kelurahan_id`),
  KEY `idx_ri_tipologi` (`tipologi_id`),
  KEY `idx_ri_status_tanah` (`status_tanah_id`),
  KEY `idx_ri_koordinat` (`latitude`, `longitude`),
  KEY `idx_ri_unggulan` (`is_unggulan`, `status_verifikasi`),
  CONSTRAINT `fk_ri_tipologi` FOREIGN KEY (`tipologi_id`)
    REFERENCES `tipologi` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_ri_kabkota` FOREIGN KEY (`kabupaten_kota_id`)
    REFERENCES `kabupaten_kota` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_ri_kecamatan` FOREIGN KEY (`kecamatan_id`)
    REFERENCES `kecamatan` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_ri_kelurahan` FOREIGN KEY (`kelurahan_id`)
    REFERENCES `kelurahan` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_ri_status_tanah` FOREIGN KEY (`status_tanah_id`)
    REFERENCES `status_tanah` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_ri_verified_by` FOREIGN KEY (`verified_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_ri_created_by` FOREIGN KEY (`created_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_ri_updated_by` FOREIGN KEY (`updated_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 11. Tabel Relasi Many-to-Many Rumah Ibadah <-> Fasilitas
-- ----------------------------------------------------------------------------
CREATE TABLE `rumah_ibadah_fasilitas` (
  `rumah_ibadah_id` INT UNSIGNED NOT NULL,
  `fasilitas_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`rumah_ibadah_id`, `fasilitas_id`),
  KEY `idx_rif_fasilitas` (`fasilitas_id`),
  CONSTRAINT `fk_rif_rumah_ibadah` FOREIGN KEY (`rumah_ibadah_id`)
    REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_rif_fasilitas` FOREIGN KEY (`fasilitas_id`)
    REFERENCES `fasilitas` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 12. Tabel Galeri Multi-Foto Rumah Ibadah
-- ----------------------------------------------------------------------------
CREATE TABLE `rumah_ibadah_foto` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rumah_ibadah_id` INT UNSIGNED NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(180) DEFAULT NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `urutan` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `uploaded_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_foto_ri` (`rumah_ibadah_id`),
  CONSTRAINT `fk_foto_rumah_ibadah` FOREIGN KEY (`rumah_ibadah_id`)
    REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_foto_uploaded_by` FOREIGN KEY (`uploaded_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 13. Tabel Log Verifikasi (Audit Trail Pengajuan & Approval)
-- ----------------------------------------------------------------------------
CREATE TABLE `log_verifikasi` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rumah_ibadah_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `aksi` ENUM('ajukan','perbarui','setujui','tolak') NOT NULL,
  `status_sebelum` VARCHAR(30) DEFAULT NULL,
  `status_sesudah` VARCHAR(30) NOT NULL,
  `catatan` TEXT,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_log_ri` (`rumah_ibadah_id`),
  KEY `idx_log_user` (`user_id`),
  CONSTRAINT `fk_log_rumah_ibadah` FOREIGN KEY (`rumah_ibadah_id`)
    REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ----------------------------------------------------------------------------
-- 14. Berita / Info Terkini
-- ----------------------------------------------------------------------------
CREATE TABLE `berita` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `ringkasan` VARCHAR(320) DEFAULT NULL,
  `isi` MEDIUMTEXT NOT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `kategori` VARCHAR(60) NOT NULL DEFAULT 'Informasi',
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `published_at` DATETIME DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_berita_slug` (`slug`),
  KEY `idx_berita_pub` (`is_published`, `published_at`),
  CONSTRAINT `fk_berita_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. FAQ
CREATE TABLE `faq` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pertanyaan` VARCHAR(255) NOT NULL,
  `jawaban` TEXT NOT NULL,
  `urutan` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Pesan Kontak
CREATE TABLE `pesan_kontak` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `subjek` VARCHAR(160) NOT NULL,
  `pesan` TEXT NOT NULL,
  `ip` VARCHAR(45) DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pk_ip` (`ip`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Permohonan Layanan Publik (Pendaftaran Masjid/Mushalla & Permohonan Bantuan)
CREATE TABLE `permohonan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_tiket` VARCHAR(20) NOT NULL,
  `tipe` ENUM('pendaftaran','bantuan') NOT NULL,
  `jenis` ENUM('Masjid','Mushalla') NOT NULL DEFAULT 'Masjid',
  `nama_rumah_ibadah` VARCHAR(180) NOT NULL,
  `tipologi_id` INT UNSIGNED DEFAULT NULL,
  `rumah_ibadah_id` INT UNSIGNED DEFAULT NULL,
  `kabupaten_kota_id` INT UNSIGNED DEFAULT NULL,
  `kecamatan_id` INT UNSIGNED DEFAULT NULL,
  `kelurahan_id` INT UNSIGNED DEFAULT NULL,
  `alamat` VARCHAR(255) DEFAULT NULL,
  `jenis_bantuan` VARCHAR(120) DEFAULT NULL,
  `uraian` TEXT,
  `pemohon_nama` VARCHAR(120) NOT NULL,
  `pemohon_hp` VARCHAR(30) NOT NULL,
  `pemohon_email` VARCHAR(120) DEFAULT NULL,
  `status` ENUM('baru','diproses','disetujui','ditolak') NOT NULL DEFAULT 'baru',
  `catatan` TEXT,
  `handled_by` INT UNSIGNED DEFAULT NULL,
  `handled_at` DATETIME DEFAULT NULL,
  `ip` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_permohonan_tiket` (`kode_tiket`),
  KEY `idx_perm_tipe_status` (`tipe`, `status`),
  KEY `idx_perm_wilayah` (`kabupaten_kota_id`, `kecamatan_id`),
  KEY `idx_perm_ip` (`ip`, `created_at`),
  CONSTRAINT `fk_perm_tipologi` FOREIGN KEY (`tipologi_id`) REFERENCES `tipologi` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_perm_ri` FOREIGN KEY (`rumah_ibadah_id`) REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_perm_kab` FOREIGN KEY (`kabupaten_kota_id`) REFERENCES `kabupaten_kota` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_perm_kec` FOREIGN KEY (`kecamatan_id`) REFERENCES `kecamatan` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_perm_kel` FOREIGN KEY (`kelurahan_id`) REFERENCES `kelurahan` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_perm_user` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. Percobaan Login (proteksi brute-force)
CREATE TABLE `login_attempts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip` VARCHAR(45) NOT NULL,
  `identifier` VARCHAR(120) NOT NULL,
  `success` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_la_ip` (`ip`, `created_at`),
  KEY `idx_la_ident` (`identifier`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. Audit Log Aktivitas Sistem
CREATE TABLE `audit_log` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `username` VARCHAR(120) DEFAULT NULL,
  `aksi` VARCHAR(60) NOT NULL,
  `detail` VARCHAR(500) DEFAULT NULL,
  `ip` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_user` (`user_id`),
  KEY `idx_audit_time` (`created_at`),
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================================
-- SEED DATA AWAL
-- ============================================================================

-- 1. Provinsi Kalimantan Tengah (Kode Kemendagri 62, Kode SIMAS 21)
INSERT INTO `provinsi` (`id`, `kode`, `kode_simas`, `nama`) VALUES
(1, '62', '21', 'Kalimantan Tengah');

-- 2. 14 Kabupaten / Kota di Provinsi Kalimantan Tengah
INSERT INTO `kabupaten_kota` (`id`, `provinsi_id`, `kode`, `kode_simas`, `nama`, `tipe`, `latitude`, `longitude`) VALUES
(1,  1, '62.71', '01', 'Kota Palangka Raya',             'Kota',      -2.2136000, 113.9108000),
(2,  1, '62.03', '02', 'Kabupaten Kapuas',               'Kabupaten', -3.0091000, 114.3876000),
(3,  1, '62.02', '03', 'Kabupaten Kotawaringin Timur',   'Kabupaten', -2.5390000, 112.9496000),
(4,  1, '62.01', '04', 'Kabupaten Kotawaringin Barat',   'Kabupaten', -2.6832000, 111.6259000),
(5,  1, '62.04', '05', 'Kabupaten Barito Selatan',       'Kabupaten', -1.7244000, 114.8328000),
(6,  1, '62.05', '06', 'Kabupaten Barito Utara',         'Kabupaten', -0.9498000, 114.8926000),
(7,  1, '62.13', '07', 'Kabupaten Barito Timur',         'Kabupaten', -2.1157000, 115.1712000),
(8,  1, '62.11', '08', 'Kabupaten Pulang Pisau',         'Kabupaten', -2.7484000, 114.2738000),
(9,  1, '62.06', '09', 'Kabupaten Katingan',             'Kabupaten', -1.8944000, 113.4281000),
(10, 1, '62.07', '10', 'Kabupaten Seruyan',              'Kabupaten', -3.3854000, 112.5536000),
(11, 1, '62.10', '11', 'Kabupaten Gunung Mas',           'Kabupaten', -1.1066000, 113.8617000),
(12, 1, '62.12', '12', 'Kabupaten Murung Raya',          'Kabupaten', -0.6355000, 114.5720000),
(13, 1, '62.09', '13', 'Kabupaten Lamandau',             'Kabupaten', -2.1763000, 111.4648000),
(14, 1, '62.08', '14', 'Kabupaten Sukamara',             'Kabupaten', -2.7077000, 111.2367000);

-- 3. Kecamatan (Lengkap 5 Kecamatan Kota Palangka Raya + Kecamatan Utama 13 Kabupaten Lainnya)
INSERT INTO `kecamatan` (`id`, `kabupaten_kota_id`, `kode`, `kode_simas`, `nama`, `latitude`, `longitude`) VALUES
-- Kota Palangka Raya (Lengkap 5 Kecamatan)
(1,  1, '62.71.03', '01', 'Jekan Raya',               -2.2125000, 113.8880000),
(2,  1, '62.71.01', '02', 'Pahandut',                 -2.2155000, 113.9275000),
(3,  1, '62.71.04', '03', 'Sabangau',                 -2.2880000, 113.9195000),
(4,  1, '62.71.02', '04', 'Bukit Batu',               -2.0290000, 113.7380000),
(5,  1, '62.71.05', '05', 'Rakumpit',                 -1.8420000, 113.6620000),
-- Kabupaten Kapuas
(6,  2, '62.03.01', '01', 'Selat',                    -3.0085000, 114.3852000),
(7,  2, '62.03.02', '02', 'Kapuas Hilir',             -2.9960000, 114.4020000),
(8,  2, '62.03.06', '03', 'Basarang',                 -2.9990000, 114.3160000),
-- Kabupaten Kotawaringin Timur
(9,  3, '62.02.05', '01', 'Mentawa Baru Ketapang',    -2.5535000, 112.9520000),
(10, 3, '62.02.06', '02', 'Baamang',                  -2.5190000, 112.9540000),
(11, 3, '62.02.09', '03', 'Parenggean',               -2.0440000, 112.7850000),
-- Kabupaten Kotawaringin Barat
(12, 4, '62.01.02', '01', 'Arut Selatan',             -2.6815000, 111.6290000),
(13, 4, '62.01.01', '02', 'Kumai',                    -2.7340000, 111.7250000),
(14, 4, '62.01.03', '03', 'Kotawaringin Lama',        -2.4820000, 111.4410000),
-- Kabupaten Barito Selatan
(15, 5, '62.04.06', '01', 'Dusun Selatan',            -1.7245000, 114.8340000),
(16, 5, '62.04.04', '02', 'Dusun Utara',              -1.4520000, 114.8120000),
-- Kabupaten Barito Utara
(17, 6, '62.05.05', '01', 'Teweh Tengah',             -0.9510000, 114.8920000),
(18, 6, '62.05.06', '02', 'Lahei',                    -0.7850000, 115.0520000),
-- Kabupaten Barito Timur
(19, 7, '62.13.01', '01', 'Dusun Timur',              -2.1160000, 115.1710000),
(20, 7, '62.13.02', '02', 'Benua Lima',               -2.1950000, 115.2350000),
-- Kabupaten Pulang Pisau
(21, 8, '62.11.05', '01', 'Kahayan Hilir',            -2.7490000, 114.2740000),
(22, 8, '62.11.06', '02', 'Jabiren Raya',             -2.5120000, 114.1780000),
-- Kabupaten Katingan
(23, 9, '62.06.02', '01', 'Katingan Hilir',           -1.8940000, 113.4280000),
(24, 9, '62.06.03', '02', 'Tewang Sangalang Garing',  -1.7320000, 113.4020000),
-- Kabupaten Seruyan
(25, 10, '62.07.01', '01', 'Seruyan Hilir',           -3.3860000, 112.5540000),
(26, 10, '62.07.04', '02', 'Hanau',                   -2.4650000, 112.1720000),
-- Kabupaten Gunung Mas
(27, 11, '62.10.02', '01', 'Kurun',                   -1.1060000, 113.8620000),
(28, 11, '62.10.03', '02', 'Tewah',                   -0.9620000, 113.7820000),
-- Kabupaten Murung Raya
(29, 12, '62.12.01', '01', 'Murung',                  -0.6360000, 114.5730000),
(30, 12, '62.12.03', '02', 'Laung Tuhup',             -0.5780000, 114.7650000),
-- Kabupaten Lamandau
(31, 13, '62.09.03', '01', 'Bulik',                   -2.1765000, 111.4650000),
(32, 13, '62.09.05', '02', 'Sematu Jaya',             -2.2920000, 111.5310000),
-- Kabupaten Sukamara
(33, 14, '62.08.01', '01', 'Sukamara',                -2.7080000, 111.2370000),
(34, 14, '62.08.03', '02', 'Pantai Lunci',            -2.9950000, 111.2750000);

-- 4. Kelurahan / Desa (Lengkap 30 Kelurahan Kota Palangka Raya + Kelurahan/Desa Kab Lainnya)
INSERT INTO `kelurahan` (`id`, `kecamatan_id`, `kode`, `nama`, `jenis`) VALUES
-- Jekan Raya (4 Kelurahan Lengkap)
(1,  1, '62.71.03.1001', 'Palangka',          'Kelurahan'),
(2,  1, '62.71.03.1002', 'Menteng',           'Kelurahan'),
(3,  1, '62.71.03.1003', 'Bukit Tunggal',     'Kelurahan'),
(4,  1, '62.71.03.1004', 'Petuk Katimpun',    'Kelurahan'),
-- Pahandut (6 Kelurahan Lengkap)
(5,  2, '62.71.01.1001', 'Pahandut',          'Kelurahan'),
(6,  2, '62.71.01.1002', 'Panarung',          'Kelurahan'),
(7,  2, '62.71.01.1003', 'Langkai',           'Kelurahan'),
(8,  2, '62.71.01.1004', 'Tumbang Rungan',    'Kelurahan'),
(9,  2, '62.71.01.1005', 'Tanjung Pinang',    'Kelurahan'),
(10, 2, '62.71.01.1006', 'Pahandut Seberang', 'Kelurahan'),
-- Sabangau (6 Kelurahan Lengkap)
(11, 3, '62.71.04.1001', 'Bereng Bengkel',    'Kelurahan'),
(12, 3, '62.71.04.1002', 'Kalampangan',       'Kelurahan'),
(13, 3, '62.71.04.1003', 'Kereng Bangkirai',  'Kelurahan'),
(14, 3, '62.71.04.1004', 'Kameloh Baru',      'Kelurahan'),
(15, 3, '62.71.04.1005', 'Danau Tundai',      'Kelurahan'),
(16, 3, '62.71.04.1006', 'Sabaru',            'Kelurahan'),
-- Bukit Batu (7 Kelurahan Lengkap)
(17, 4, '62.71.02.1001', 'Marang',            'Kelurahan'),
(18, 4, '62.71.02.1002', 'Tumbang Tahai',     'Kelurahan'),
(19, 4, '62.71.02.1003', 'Banturung',         'Kelurahan'),
(20, 4, '62.71.02.1004', 'Tangkiling',        'Kelurahan'),
(21, 4, '62.71.02.1005', 'Sei Gohong',        'Kelurahan'),
(22, 4, '62.71.02.1006', 'Kanarakan',         'Kelurahan'),
(23, 4, '62.71.02.1007', 'Habaring Hurung',   'Kelurahan'),
-- Rakumpit (7 Kelurahan Lengkap)
(24, 5, '62.71.05.1001', 'Petuk Barunai',     'Kelurahan'),
(25, 5, '62.71.05.1002', 'Panjehang',         'Kelurahan'),
(26, 5, '62.71.05.1003', 'Petuk Bukit',       'Kelurahan'),
(27, 5, '62.71.05.1004', 'Pager',             'Kelurahan'),
(28, 5, '62.71.05.1005', 'Gaung Baru',        'Kelurahan'),
(29, 5, '62.71.05.1006', 'Mungku Baru',       'Kelurahan'),
(30, 5, '62.71.05.1007', 'Bukit Sua',         'Kelurahan'),
-- Kapuas
(31, 6,  '62.03.01.1001', 'Selat Hilir',       'Kelurahan'),
(32, 6,  '62.03.01.1002', 'Selat Tengah',      'Kelurahan'),
(33, 6,  '62.03.01.1003', 'Selat Dalam',       'Kelurahan'),
(34, 7,  '62.03.02.1001', 'Mambulau',          'Kelurahan'),
(35, 8,  '62.03.06.2001', 'Basarang Jaya',     'Desa'),
-- Kotawaringin Timur
(36, 9,  '62.02.05.1001', 'Mentawa Baru Hulu', 'Kelurahan'),
(37, 9,  '62.02.05.1002', 'Ketapang',          'Kelurahan'),
(38, 10, '62.02.06.1001', 'Baamang Tengah',    'Kelurahan'),
(39, 10, '62.02.06.1002', 'Baamang Hulu',      'Kelurahan'),
(40, 11, '62.02.09.1001', 'Parenggean',        'Kelurahan'),
-- Kotawaringin Barat
(41, 12, '62.01.02.1001', 'Sidorejo',          'Kelurahan'),
(42, 12, '62.01.02.1002', 'Madurejo',          'Kelurahan'),
(43, 13, '62.01.01.1001', 'Kumai Hilir',       'Kelurahan'),
(44, 14, '62.01.03.1001', 'Kotawaringin Hulu', 'Kelurahan'),
-- Barito Selatan
(45, 15, '62.04.06.1001', 'Buntok Kota',       'Kelurahan'),
(46, 15, '62.04.06.1002', 'Hilir Sper',        'Kelurahan'),
(47, 16, '62.04.04.1001', 'Pendang',           'Kelurahan'),
-- Barito Utara
(48, 17, '62.05.05.1001', 'Melayu',            'Kelurahan'),
(49, 17, '62.05.05.1002', 'Lanjas',            'Kelurahan'),
(50, 18, '62.05.06.1001', 'Lahei II',          'Kelurahan'),
-- Barito Timur
(51, 19, '62.13.01.1001', 'Tamiang Layang',    'Kelurahan'),
(52, 20, '62.13.02.1001', 'Taniran',           'Kelurahan'),
-- Pulang Pisau
(53, 21, '62.11.05.1001', 'Pulang Pisau',      'Kelurahan'),
(54, 21, '62.11.05.1002', 'Bereng',            'Kelurahan'),
(55, 22, '62.11.06.2001', 'Jabiren',           'Desa'),
-- Katingan
(56, 23, '62.06.02.1001', 'Kasongan Lama',     'Kelurahan'),
(57, 23, '62.06.02.1002', 'Kasongan Baru',     'Kelurahan'),
(58, 24, '62.06.03.1001', 'Pendahara',         'Kelurahan'),
-- Seruyan
(59, 25, '62.07.01.1001', 'Kuala Pembuang I',  'Kelurahan'),
(60, 25, '62.07.01.1002', 'Kuala Pembuang II', 'Kelurahan'),
(61, 26, '62.07.04.2001', 'Pembuang Hulu I',   'Desa'),
-- Gunung Mas
(62, 27, '62.10.02.1001', 'Kuala Kurun',       'Kelurahan'),
(63, 27, '62.10.02.1002', 'Tampang Tumbang Anjir', 'Kelurahan'),
(64, 28, '62.10.03.1001', 'Tewah',             'Kelurahan'),
-- Murung Raya
(65, 29, '62.12.01.1001', 'Beriswita',         'Kelurahan'),
(66, 29, '62.12.01.1002', 'Puruk Cahu',        'Kelurahan'),
(67, 30, '62.12.03.1001', 'Muara Laung I',     'Kelurahan'),
-- Lamandau
(68, 31, '62.09.03.1001', 'Nanga Bulik',       'Kelurahan'),
(69, 32, '62.09.05.2001', 'Purwareja',         'Desa'),
-- Sukamara
(70, 33, '62.08.01.1001', 'Mendawai',          'Kelurahan'),
(71, 33, '62.08.01.1002', 'Padang',            'Kelurahan'),
(72, 34, '62.08.03.2001', 'Kuala Jelai',       'Desa');

-- 5. Roles
INSERT INTO `roles` (`id`, `slug`, `nama`, `deskripsi`) VALUES
(1, 'super_admin',   'Super Admin (Kanwil Kemenag Kalteng)', 'Akses penuh seluruh data, master data, user, verifikasi, dan laporan se-Kalimantan Tengah.'),
(2, 'admin_kabkota', 'Admin Kab/Kota (Kankemenag)',          'Akses terkunci pada 1 Kabupaten/Kota untuk mengelola, memverifikasi, dan mencetak laporan wilayahnya.'),
(3, 'operator_kua',  'Operator Kecamatan / KUA',             'Akses terkunci pada 1 Kecamatan untuk input dan pembaruan data Masjid/Mushalla.');

-- 6. Users (Default password semua akun demo: SimasKalteng2026!)
INSERT INTO `users` (`id`, `role_id`, `kabupaten_kota_id`, `kecamatan_id`, `nama_lengkap`, `username`, `email`, `password_hash`, `no_hp`, `jabatan`, `is_active`) VALUES
(1, 1, NULL, NULL, 'H. Ahmad Fauzi, M.Ag',       'superadmin',          'superadmin@simas-kalteng.go.id',     '$2y$10$/qW9ImYWSiaLSAjFV5oxxOcOFA0vaafYm9rA8KlNiAD5GRbQpG1e2', '081251001001', 'Kepala Bidang Bimas Islam Kanwil Kemenag Kalteng', 1),
(2, 2, 1,    NULL, 'Dra. Hj. Siti Rahmah',       'admin_palangkaraya',  'admin.pky@simas-kalteng.go.id',      '$2y$10$/qW9ImYWSiaLSAjFV5oxxOcOFA0vaafYm9rA8KlNiAD5GRbQpG1e2', '081251002001', 'Kasi Bimas Islam Kankemenag Kota Palangka Raya',   1),
(3, 3, 1,    1,    'Muhammad Rizky Pratama',     'operator_jekanraya',  'kua.jekanraya@simas-kalteng.go.id',  '$2y$10$/qW9ImYWSiaLSAjFV5oxxOcOFA0vaafYm9rA8KlNiAD5GRbQpG1e2', '081251003001', 'Operator SIMAS KUA Kec. Jekan Raya',               1),
(4, 3, 1,    2,    'Nurul Hidayati, S.Sos.I',    'operator_pahandut',   'kua.pahandut@simas-kalteng.go.id',   '$2y$10$/qW9ImYWSiaLSAjFV5oxxOcOFA0vaafYm9rA8KlNiAD5GRbQpG1e2', '081251003002', 'Operator SIMAS KUA Kec. Pahandut',                 1),
(5, 2, 2,    NULL, 'H. Syamsudin Noor, S.Ag',    'admin_kapuas',        'admin.kapuas@simas-kalteng.go.id',   '$2y$10$/qW9ImYWSiaLSAjFV5oxxOcOFA0vaafYm9rA8KlNiAD5GRbQpG1e2', '081251002002', 'Kasi Bimas Islam Kankemenag Kab. Kapuas',          1),
(6, 3, 2,    6,    'Abdul Rahman, S.H.I',        'operator_selat',      'kua.selat@simas-kalteng.go.id',      '$2y$10$/qW9ImYWSiaLSAjFV5oxxOcOFA0vaafYm9rA8KlNiAD5GRbQpG1e2', '081251003003', 'Operator SIMAS KUA Kec. Selat',                    1);

-- 7. Tipologi Masjid (6) & Mushalla (4) sesuai standar SIMAS Kemenag RI
INSERT INTO `tipologi` (`id`, `jenis`, `kode_simas`, `nama`, `deskripsi`, `badge_color`, `urutan`) VALUES
(1,  'Masjid',   '1', 'Masjid Raya',              'Masjid yang berada di ibu kota provinsi, ditetapkan Gubernur atas rekomendasi Kanwil Kemenag sebagai pusat kegiatan keagamaan tingkat provinsi.', 'success',   1),
(2,  'Masjid',   '2', 'Masjid Agung',             'Masjid yang berada di ibu kota kabupaten/kota, ditetapkan Bupati/Wali Kota atas rekomendasi Kankemenag Kab/Kota.', 'primary',   2),
(3,  'Masjid',   '3', 'Masjid Besar',             'Masjid yang berada di tingkat kecamatan, ditetapkan Camat atas rekomendasi KUA Kecamatan.', 'info',      3),
(4,  'Masjid',   '4', 'Masjid Jami',              'Masjid yang berada di pusat pemukiman/kelurahan/desa dan menyelenggarakan shalat Jumat serta pembinaan umat.', 'emerald',   4),
(5,  'Masjid',   '5', 'Masjid Bersejarah',        'Masjid yang berada di kawasan peninggalan sejarah, memiliki nilai historis dan budaya bagi masyarakat.', 'warning',   5),
(6,  'Masjid',   '6', 'Masjid di Tempat Publik',  'Masjid yang berada di kawasan publik seperti kantor pemerintahan, bandara, terminal, kampus, RS, atau pusat perbelanjaan.', 'secondary', 6),
(7,  'Mushalla', '1', 'Mushalla Perumahan',       'Mushalla atau langgar yang berada di lingkungan pemukiman warga / komplek perumahan.', 'gold',      1),
(8,  'Mushalla', '2', 'Mushalla Perkantoran',     'Mushalla yang berada di lingkungan instansi pemerintah, BUMN, atau perkantoran swasta.', 'dark',      2),
(9,  'Mushalla', '3', 'Mushalla Pendidikan',      'Mushalla yang berada di lingkungan sekolah, madrasah, pondok pesantren, atau perguruan tinggi.', 'info',      3),
(10, 'Mushalla', '4', 'Mushalla di Tempat Publik','Mushalla yang berada di area pelayanan publik seperti pasar, rumah sakit, pelabuhan, atau taman wisata.', 'secondary', 4);

-- 8. Master Status Tanah
INSERT INTO `status_tanah` (`id`, `nama`, `keterangan`) VALUES
(1, 'Wakaf',                      'Tanah berstatus wakaf dengan Akta Ikrar Wakaf (AIW) atau Sertifikat Tanah Wakaf.'),
(2, 'SHM',                        'Sertifikat Hak Milik atas nama Yayasan / Pengurus Masjid.'),
(3, 'Girik / SKT',                'Surat Keterangan Tanah / Girik / Hak Adat yang diakui kelurahan/desa.'),
(4, 'Hak Guna Bangunan (HGB)',    'Tanah dengan status Hak Guna Bangunan.'),
(5, 'Tanah Pemerintah / Pemda',   'Aset tanah milik Pemerintah Provinsi/Kabupaten/Kota/Instansi Negara.'),
(6, 'Lainnya',                    'Status penguasaan tanah lainnya (hibah dalam proses, pinjam pakai, dll).');

-- 9. Master Fasilitas (16 Item dengan Ikon Font Awesome 6)
INSERT INTO `fasilitas` (`id`, `nama`, `ikon`, `kategori`, `urutan`) VALUES
(1,  'Tempat Parkir',              'fa-solid fa-square-parking',  'Sarana Umum',     1),
(2,  'Perpustakaan',               'fa-solid fa-book-open',       'Pendidikan',      2),
(3,  'TPQ / TPA',                  'fa-solid fa-mosque',          'Pendidikan',      3),
(4,  'AC / Pendingin Ruangan',     'fa-solid fa-snowflake',       'Kenyamanan',      4),
(5,  'Kipas Angin',                'fa-solid fa-fan',             'Kenyamanan',      5),
(6,  'Sound System & Multimedia',  'fa-solid fa-volume-high',     'Teknis',          6),
(7,  'Tempat Wudhu Terpisah',      'fa-solid fa-faucet-drip',     'Sanitasi',        7),
(8,  'Akses Difabel / Ramp',       'fa-solid fa-wheelchair',      'Aksesibilitas',   8),
(9,  'Kamar Mandi / WC',           'fa-solid fa-restroom',        'Sanitasi',        9),
(10, 'Gudang Perlengkapan',        'fa-solid fa-warehouse',       'Sarana Umum',     10),
(11, 'Ruang Sekretariat Takmir',   'fa-solid fa-building-user',   'Manajemen',       11),
(12, 'Genset / Listrik Cadangan',  'fa-solid fa-bolt',            'Teknis',          12),
(13, 'Akses Wi-Fi / Internet',     'fa-solid fa-wifi',            'Teknis',          13),
(14, 'Ambulans / Mobil Jenazah',   'fa-solid fa-truck-medical',   'Sosial',          14),
(15, 'Ruang Kesehatan / Klinik',   'fa-solid fa-kit-medical',     'Sosial',          15),
(16, 'Koperasi / Unit Usaha',      'fa-solid fa-store',           'Ekonomi Umat',    16);

-- 10. Seed 25 Data Rumah Ibadah (Masjid & Mushalla) Tersebar di Seluruh 14 Kab/Kota Kalteng
--     (Termasuk 6+ di Jekan Raya & lengkap 5 Kecamatan Palangka Raya + 2 status menunggu untuk uji verifikasi)
INSERT INTO `rumah_ibadah` (
  `id`, `nomor_id_simas`, `jenis`, `tipologi_id`, `nama`, `tahun_berdiri`, `alamat`, `rt_rw`, `kode_pos`,
  `kabupaten_kota_id`, `kecamatan_id`, `kelurahan_id`, `latitude`, `longitude`,
  `luas_tanah`, `luas_bangunan`, `status_tanah_id`, `no_sertifikat_tanah`, `daya_tampung`,
  `jumlah_pengurus`, `jumlah_imam`, `jumlah_khatib`, `jumlah_muadzin`, `jumlah_remaja_masjid`,
  `nama_ketua_takmir`, `no_telp`, `email`, `website`, `sejarah_singkat`, `kegiatan_rutin`,
  `foto_utama`, `is_unggulan`, `status_verifikasi`, `catatan_verifikasi`, `verified_by`, `verified_at`, `created_by`
) VALUES
-- 1. Jekan Raya - Menteng (Masjid Raya)
(1, '01.1.21.01.01.000001', 'Masjid', 1, 'Masjid Raya Darussalam Palangka Raya', 1984,
 'Jl. G. Obos No. 12, Kompleks Islamic Center Kalimantan Tengah', '002/004', '73111',
 1, 1, 2, -2.2332000, 113.8901000,
 42000.00, 12500.00, 5, 'BPN-6271-1984-001', 10000,
 45, 6, 18, 8, 65,
 'Prof. Dr. H. Khairil Anwar, M.Ag', '0536-3221456', 'sekretariat@masjidrayadarussalam-kalteng.or.id', 'https://darussalam-kalteng.or.id',
 'Masjid Raya Darussalam merupakan masjid kebanggaan Provinsi Kalimantan Tengah yang berada di Kompleks Islamic Center. Mengusung perpaduan arsitektur modern Islam dengan ornamen khas Dayak Talawang Kalimantan Tengah.',
 'Shalat 5 Waktu Berjamaah, Shalat Jumat, Kajian Subuh Ahad, Majelis Taklim Ibu-ibu, TPQ/Tahfidz Quran, Layanan ZIS & Kurban, Peringatan Hari Besar Islam Tingkat Provinsi.',
 'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 1, 'disetujui', 'Data terverifikasi lengkap oleh Kanwil Kemenag Kalteng.', 1, '2026-01-10 09:15:00', 3),

-- 2. Pahandut - Langkai (Masjid Agung)
(2, '01.2.21.01.02.000001', 'Masjid', 2, 'Masjid Agung Kubah Kecubung Darurrahman', 2023,
 'Jl. RTA Milono Km. 4,5', '004/002', '73111',
 1, 2, 7, -2.2478000, 113.9187000,
 35000.00, 8200.00, 5, 'BPN-6271-2023-088', 8000,
 38, 5, 14, 6, 50,
 'H. Fairid Naparin, S.E.', '0536-3245890', 'kubahkecubung@palangkaraya.go.id', 'https://kubahkecubung.palangkaraya.go.id',
 'Ikon religi terbaru Kota Palangka Raya yang terinspirasi dari batu kecubung khas Kalimantan Tengah dengan delapan menara megah serta ruang publik ramah keluarga.',
 'Shalat 5 Waktu & Jumat, Kajian Tafsir Pekanan, Festival Seni Islami, Pemberdayaan Ekonomi Syariah & UMKM Masjid.',
 'assets/uploads/rumah_ibadah/masjid-kubah-kecubung.jpg', 1, 'disetujui', 'Terverifikasi oleh Kankemenag Kota Palangka Raya.', 2, '2026-01-12 10:30:00', 4),

-- 3. Pahandut - Pahandut (Masjid Bersejarah)
(3, '01.5.21.01.02.000002', 'Masjid', 5, 'Masjid Bersejarah Nurul Islam Palangka Raya', 1967,
 'Jl. Ahmad Yani No. 25, Pusat Kota Lama', '001/001', '73111',
 1, 2, 5, -2.2095000, 113.9358000,
 5400.00, 2800.00, 1, 'AIW-6271-1967-003', 2500,
 24, 4, 10, 5, 30,
 'H. Zainal Arifin', '0536-3221902', 'nurulislam.pky@gmail.com', NULL,
 'Salah satu masjid tertua dan bersejarah di Kota Palangka Raya yang berdiri sejak 1967 dan menjadi saksi perkembangan syiar Islam di ibu kota Provinsi Kalimantan Tengah.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Kitab Kuning, Pembinaan Mualaf, Santunan Anak Yatim.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 1, 'disetujui', 'Data sejarah & wakaf valid.', 2, '2026-01-14 14:20:00', 4),

-- 4. Jekan Raya - Palangka (Masjid Besar)
(4, '01.3.21.01.01.000002', 'Masjid', 3, 'Masjid Besar Al-Falah Jekan Raya', 1995,
 'Jl. Tjilik Riwut Km. 2,5', '003/005', '73112',
 1, 1, 1, -2.1986000, 113.8964000,
 3200.00, 1650.00, 1, 'AIW-6271-1995-019', 1800,
 22, 3, 8, 4, 35,
 'H. Rusdiansyah, S.Pd.I', '081349012233', 'masjidalfalah.jekan@gmail.com', NULL,
 'Masjid Besar Kecamatan Jekan Raya yang aktif melayani jamaah kawasan Jl. Tjilik Riwut dan menjadi pusat pembinaan remaja masjid serta TPQ unggulan.',
 'Shalat 5 Waktu, TPQ Sore, Tahsin Dewasa, Pengajian Rutin Malam Jumat, Bank Sampah Syariah.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 1, 'disetujui', 'Terverifikasi oleh Kankemenag Kota Palangka Raya.', 2, '2026-01-15 08:45:00', 3),

-- 5. Jekan Raya - Bukit Tunggal (Masjid Jami)
(5, '01.4.21.01.01.000003', 'Masjid', 4, 'Masjid Jami Al-Muhajirin Bukit Tunggal', 2002,
 'Jl. Rajawali VII No. 18, Perumnas Bukit Tunggal', '005/008', '73112',
 1, 1, 3, -2.1862000, 113.8698000,
 1850.00, 980.00, 1, 'AIW-6271-2002-041', 1100,
 18, 3, 6, 4, 28,
 'H. Supriyanto', '085249112200', 'almuhajirin.bt@gmail.com', NULL,
 'Masjid Jami yang dibangun secara swadaya oleh warga Perumnas Bukit Tunggal dan kini menjadi pusat kegiatan sosial keagamaan di Kelurahan Bukit Tunggal.',
 'Shalat 5 Waktu, Kajian Ba''da Maghrib, TPQ Al-Muhajirin, Layanan Mobil Jenazah Gratis Warga.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Lengkap dan sesuai lapangan.', 2, '2026-01-16 11:00:00', 3),

-- 6. Jekan Raya - Petuk Katimpun (Masjid Jami)
(6, '01.4.21.01.01.000004', 'Masjid', 4, 'Masjid Jami Darul Amanah Petuk Katimpun', 2008,
 'Jl. Tjilik Riwut Km. 10, Kelurahan Petuk Katimpun', '002/003', '73112',
 1, 1, 4, -2.1448000, 113.8352000,
 2100.00, 860.00, 1, 'AIW-6271-2008-072', 850,
 15, 2, 5, 3, 20,
 'Ust. Abdul Hamid', '081349887766', NULL, NULL,
 'Masjid Jami di jalur lintas barat Kota Palangka Raya yang juga sering disinggahi musafir dari arah Katingan dan Sampit.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Ibu-ibu Majelis Taklim, Taman Pendidikan Al-Quran.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 2, '2026-01-17 09:30:00', 3),

-- 7. Jekan Raya - Menteng (Mushalla Perumahan)
(7, '02.1.21.01.01.000001', 'Mushalla', 7, 'Mushalla Al-Ikhlas Komplek Menteng Permai', 2012,
 'Jl. Yos Sudarso IV Gang Melati No. 7', '006/002', '73111',
 1, 1, 2, -2.2218000, 113.8975000,
 420.00, 260.00, 1, 'AIW-6271-2012-109', 220,
 10, 2, 0, 3, 14,
 'Bpk. H. Mulyadi', '082155667788', NULL, NULL,
 'Mushalla lingkungan yang bersih dan sejuk di kawasan perumahan Menteng dengan kegiatan mengaji anak-anak setiap sore.',
 'Shalat 5 Waktu Berjamaah, TPQ Sore, Yasinan Malam Jumat, Pengajian Bulanan.',
 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg', 0, 'disetujui', 'Data lengkap.', 2, '2026-01-18 13:10:00', 3),

-- 8. Jekan Raya - Palangka (Mushalla Perkantoran)
(8, '02.2.21.01.01.000002', 'Mushalla', 8, 'Mushalla Al-Mizan Kantor Gubernur Kalteng', 2005,
 'Jl. RTA Milono No. 1, Kompleks Kantor Gubernur Kalimantan Tengah', '001/001', '73111',
 1, 1, 1, -2.2102000, 113.9182000,
 650.00, 480.00, 5, 'ASET-PEMPROV-KT-001', 400,
 12, 3, 4, 2, 0,
 'Drs. H. Fahrudin', '0536-3221001', 'mushalla.almizan@kalteng.go.id', NULL,
 'Mushalla perkantoran representatif di lingkungan Sekretariat Daerah Provinsi Kalimantan Tengah bagi ASN dan tamu pemerintahan.',
 'Shalat Dzuhur & Ashar Berjamaah, Kultum Ramadhan, Kajian ASN Bulanan.',
 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-19 10:00:00', 3),

-- 9. Sabangau - Kereng Bangkirai (Masjid Besar)
(9, '01.3.21.01.03.000001', 'Masjid', 3, 'Masjid Besar Al-Munawwarah Sabangau', 1998,
 'Jl. Mangku Raya No. 45, Kereng Bangkirai', '003/001', '73113',
 1, 3, 13, -2.2885000, 113.9082000,
 2800.00, 1200.00, 1, 'AIW-6271-1998-054', 1200,
 20, 3, 7, 4, 25,
 'H. Syahruni', '081250098877', NULL, NULL,
 'Masjid Besar Kecamatan Sabangau dekat kawasan dermaga wisata Taman Nasional Sebangau.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Ahad Pagi, TPQ Anak Pesisir.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 2, '2026-01-20 09:00:00', 2),

-- 10. Bukit Batu - Tangkiling (Masjid Besar)
(10, '01.3.21.01.04.000001', 'Masjid', 3, 'Masjid Besar Nurul Huda Tangkiling', 1991,
 'Jl. Tjilik Riwut Km. 34, Kelurahan Tangkiling', '002/002', '73225',
 1, 4, 20, -2.0112000, 113.7585000,
 2600.00, 1100.00, 1, 'AIW-6271-1991-012', 950,
 16, 2, 5, 3, 18,
 'H. Mahfudz', '085348221199', NULL, NULL,
 'Masjid Besar Kecamatan Bukit Batu di kaki kawasan wisata Bukit Tangkiling.',
 'Shalat 5 Waktu, Shalat Jumat, Majelis Taklim, Posko Singgah Musafir Trans Kalimantan.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 2, '2026-01-21 10:15:00', 2),

-- 11. Rakumpit - Petuk Barunai (Mushalla Pendidikan)
(11, '02.3.21.01.05.000001', 'Mushalla', 9, 'Mushalla Al-Hidayah Rakumpit', 2015,
 'Jl. Trans Rakumpit Km. 68, Kelurahan Petuk Barunai', '001/001', '73226',
 1, 5, 24, -1.8535000, 113.6712000,
 600.00, 240.00, 2, 'SHM-6271-2015-210', 180,
 9, 2, 0, 2, 12,
 'Ust. Ahmad Rifai', '085249771122', NULL, NULL,
 'Mushalla pembinaan pendidikan agama Islam bagi pelajar dan masyarakat di wilayah utara Kota Palangka Raya.',
 'Shalat Berjamaah, Bimbingan Baca Tulis Al-Quran, Pengajian Remaja.',
 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 2, '2026-01-22 11:20:00', 2),

-- 12. Kabupaten Kapuas - Selat (Masjid Agung)
(12, '01.2.21.02.01.000001', 'Masjid', 2, 'Masjid Agung Al-Mukarram Kuala Kapuas', 1988,
 'Jl. Tambun Bungai No. 1, Kuala Kapuas', '001/002', '73514',
 2, 6, 32, -3.0081000, 114.3845000,
 18500.00, 5600.00, 5, 'BPN-6203-1988-002', 5500,
 34, 5, 12, 6, 42,
 'KH. Nafiah Ibnoor', '0513-21455', 'almukarram.kapuas@gmail.com', NULL,
 'Masjid Agung kebanggaan masyarakat Kabupaten Kapuas dengan arsitektur megah dan menjadi pusat dakwah serta kegiatan MTQ Kabupaten Kapuas.',
 'Shalat 5 Waktu, Kajian Kitab Rutin, Majelis Shalawat, Tahfidz Quran, Layanan Zakat Infaq.',
 'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 1, 'disetujui', 'Terverifikasi Kankemenag Kapuas.', 5, '2026-01-23 09:00:00', 6),

-- 13. Kabupaten Kapuas - Basarang (Mushalla Perumahan)
(13, '02.1.21.02.03.000001', 'Mushalla', 7, 'Mushalla Nurul Iman Basarang Jaya', 2016,
 'Jl. Trans Kalimantan Km. 8, Desa Basarang Jaya', '004/001', '73564',
 2, 8, 35, -2.9998000, 114.3185000,
 500.00, 220.00, 1, 'AIW-6203-2016-088', 200,
 8, 2, 0, 2, 10,
 'Bpk. H. Sulaiman', '081348556611', NULL, NULL,
 'Mushalla aktif di jalur utama Trans Kalimantan wilayah Kecamatan Basarang.',
 'Shalat 5 Waktu, TPQ Anak, Pengajian Mingguan.',
 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 5, '2026-01-24 10:15:00', 5),

-- 14. Kabupaten Kotawaringin Timur - Mentawa Baru Ketapang (Masjid Agung)
(14, '01.2.21.03.01.000001', 'Masjid', 2, 'Masjid Agung Wahyu Al-Hadi Sampit', 2011,
 'Jl. Jenderal Sudirman Km. 3,5, Sampit', '002/003', '74322',
 3, 9, 36, -2.5515000, 112.9310000,
 25000.00, 6800.00, 5, 'BPN-6202-2011-005', 6000,
 32, 5, 11, 6, 40,
 'H. Halikinnor, S.H., M.M.', '0531-21890', 'wahyualhadi.sampit@gmail.com', NULL,
 'Masjid Agung Islamic Center Kabupaten Kotawaringin Timur di Kota Sampit yang menjadi ikon syiar Islam di wilayah barat daya Kalteng.',
 'Shalat 5 Waktu, Kajian Rutin, Pelatihan Manasik Haji, TPQ & Rumah Tahfidz.',
 'assets/uploads/rumah_ibadah/masjid-kubah-kecubung.jpg', 1, 'disetujui', 'Terverifikasi.', 1, '2026-01-25 14:00:00', 1),

-- 15. Kabupaten Kotawaringin Timur - Baamang (Masjid di Tempat Publik)
(15, '01.6.21.03.02.000001', 'Masjid', 6, 'Masjid Al-Falah Pasar Baamang Sampit', 2000,
 'Jl. Tjilik Riwut No. 88, Baamang Tengah', '005/002', '74312',
 3, 10, 38, -2.5172000, 112.9565000,
 1500.00, 920.00, 1, 'AIW-6202-2000-031', 900,
 16, 2, 6, 3, 15,
 'H. Muhammad Yusuf', '081251223344', NULL, NULL,
 'Masjid di kawasan niaga dan pasar Baamang yang ramai dimanfaatkan pedagang dan warga sekitar.',
 'Shalat 5 Waktu, Shalat Jumat, Infaq Jumat Berkah.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-26 09:30:00', 1),

-- 16. Kabupaten Kotawaringin Barat - Kotawaringin Lama (Masjid Bersejarah)
(16, '01.5.21.04.03.000001', 'Masjid', 5, 'Masjid Bersejarah Kyai Gede Kotawaringin Lama', 1632,
 'Jl. Kyai Gede No. 1, Kelurahan Kotawaringin Hulu', '001/001', '74161',
 4, 14, 44, -2.4812000, 111.4418000,
 4800.00, 950.00, 1, 'CAGAR-BUDAYA-KT-001', 800,
 20, 3, 6, 4, 22,
 'Gusti Muhammad Noor', '081349001632', 'kyaigede.kobar@gmail.com', NULL,
 'Masjid kayu ulin tertua di Kalimantan Tengah yang didirikan tahun 1632 Masehi pada masa Kesultanan Kotawaringin dan ditetapkan sebagai Cagar Budaya Nasional.',
 'Shalat 5 Waktu, Shalat Jumat, Wisata Religi & Edukasi Sejarah Islam Kalimantan, Haul Kyai Gede.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 1, 'disetujui', 'Terverifikasi cagar budaya.', 1, '2026-01-27 10:00:00', 1),

-- 17. Kabupaten Kotawaringin Barat - Arut Selatan (Masjid Agung)
(17, '01.2.21.04.01.000001', 'Masjid', 2, 'Masjid Agung Riyadlush Shalihin Pangkalan Bun', 1996,
 'Jl. Pangeran Antasari No. 14, Sidorejo, Pangkalan Bun', '003/001', '74112',
 4, 12, 41, -2.6819000, 111.6305000,
 14200.00, 4400.00, 5, 'BPN-6201-1996-011', 4500,
 28, 4, 10, 5, 34,
 'H. Abdul Wahid', '0532-22119', NULL, NULL,
 'Masjid Agung Kabupaten Kotawaringin Barat yang strategis di jantung Kota Pangkalan Bun.',
 'Shalat 5 Waktu, Kajian Subuh, Majelis Taklim, Klinik Kesehatan Umat.',
 'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-28 08:45:00', 1),

-- 18. Kabupaten Barito Selatan - Dusun Selatan (Masjid Agung)
(18, '01.2.21.05.01.000001', 'Masjid', 2, 'Masjid Agung Baiturrahman Buntok', 1986,
 'Jl. Panglima Batur No. 10, Buntok Kota', '002/002', '73711',
 5, 15, 45, -1.7248000, 114.8352000,
 11000.00, 3600.00, 1, 'AIW-6204-1986-004', 3500,
 25, 4, 9, 5, 28,
 'H. Ahmad Suriadi', '0525-21334', NULL, NULL,
 'Masjid Agung kebanggaan masyarakat Barito Selatan di pusat Kota Buntok.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Ahad, TPQ Baiturrahman.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-29 09:20:00', 1),

-- 19. Kabupaten Barito Utara - Teweh Tengah (Masjid Agung)
(19, '01.2.21.06.01.000001', 'Masjid', 2, 'Masjid Raya Shiratal Mustaqim Muara Teweh', 2014,
 'Jl. Pramuka No. 2, Melayu, Muara Teweh', '001/003', '73811',
 6, 17, 48, -0.9502000, 114.8935000,
 16800.00, 5200.00, 5, 'BPN-6205-2014-009', 5000,
 30, 4, 10, 5, 36,
 'H. Nadalsyah', '0519-21678', NULL, NULL,
 'Masjid megah di pusat Islamic Center Kabupaten Barito Utara tepi Sungai Barito.',
 'Shalat 5 Waktu, Kajian Pekanan, Pendidikan Tahfidz, Kegiatan PHBI Kabupaten.',
 'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-30 11:00:00', 1),

-- 20. Kabupaten Barito Timur - Dusun Timur (Masjid Agung)
(20, '01.2.21.07.01.000001', 'Masjid', 2, 'Masjid Agung Ar-Rahman Tamiang Layang', 2006,
 'Jl. A. Yani Km. 1, Tamiang Layang', '002/001', '73611',
 7, 19, 51, -2.1168000, 115.1724000,
 9500.00, 2900.00, 5, 'BPN-6213-2006-003', 2800,
 22, 3, 8, 4, 24,
 'H. Muhammad Ali', '0526-2091234', NULL, NULL,
 'Masjid Agung Kabupaten Barito Timur yang melayani jamaah sekitar ibu kota Tamiang Layang.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Rutin, TPQ Ar-Rahman.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-01 09:00:00', 1),

-- 21. Kabupaten Pulang Pisau - Kahayan Hilir (Masjid Agung)
(21, '01.2.21.08.01.000001', 'Masjid', 2, 'Masjid Agung Ar-Raudhah Pulang Pisau', 2015,
 'Jl. Trans Kalimantan, Kelurahan Pulang Pisau', '001/004', '74811',
 8, 21, 53, -2.7472000, 114.2715000,
 20000.00, 4800.00, 5, 'BPN-6211-2015-007', 4200,
 26, 4, 9, 4, 30,
 'H. Ahmad Fadli Rahman', '0513-61222', NULL, NULL,
 'Masjid Agung ikon Kabupaten Pulang Pisau di jalur Trans Kalimantan dengan halaman luas dan asri.',
 'Shalat 5 Waktu, Kajian Rutin, Rest Area Religi Musafir, Santunan Sosial.',
 'assets/uploads/rumah_ibadah/masjid-kubah-kecubung.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-02 10:15:00', 1),

-- 22. Kabupaten Katingan - Katingan Hilir (Masjid Agung)
(22, '01.2.21.09.01.000001', 'Masjid', 2, 'Masjid Agung Al-Ghufron Kasongan', 2009,
 'Jl. Tjilik Riwut Km. 2, Kasongan Lama', '003/002', '74411',
 9, 23, 56, -1.8952000, 113.4292000,
 12500.00, 3400.00, 5, 'BPN-6206-2009-014', 3000,
 21, 3, 7, 4, 26,
 'H. Sakariyas', '0536-4041234', NULL, NULL,
 'Masjid Agung Kabupaten Katingan di jalur lintas Kasongan - Palangka Raya.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Ahad, TPQ Al-Ghufron.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-03 08:30:00', 1),

-- 23. Kabupaten Seruyan, Gunung Mas, Murung Raya, Lamandau, Sukamara (Lengkap 14 Kab/Kota!)
(23, '01.2.21.10.01.000001', 'Masjid', 2, 'Masjid Agung Nurul Yaqin Kuala Pembuang', 2007,
 'Jl. Ahmad Yani No. 12, Kuala Pembuang I', '001/001', '74211',
 10, 25, 59, -3.3848000, 112.5552000,
 10200.00, 3100.00, 5, 'BPN-6207-2007-006', 2800,
 20, 3, 7, 4, 22,
 'H. Yulhaidir', '0538-21102', NULL, NULL,
 'Masjid Agung Kabupaten Seruyan yang menghadap kawasan pesisir Sungai Seruyan.',
 'Shalat 5 Waktu, Shalat Jumat, Kajian Mingguan, TPQ.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-04 09:40:00', 1),

(24, '01.2.21.11.01.000001', 'Masjid', 2, 'Masjid Agung Darun Najah Kuala Kurun', 2008,
 'Jl. Letjen Soeprapto No. 8, Kuala Kurun', '002/001', '74511',
 11, 27, 62, -1.1055000, 113.8628000,
 8600.00, 2400.00, 1, 'AIW-6210-2008-009', 2000,
 18, 3, 6, 3, 19,
 'H. Fahmi Rizal', '0537-31209', NULL, NULL,
 'Masjid Agung Kabupaten Gunung Mas yang menjadi pusat pembinaan umat Islam di Kuala Kurun.',
 'Shalat 5 Waktu, Shalat Jumat, Majelis Taklim, TPQ Darun Najah.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-05 10:10:00', 1),

(25, '01.2.21.12.01.000001', 'Masjid', 2, 'Masjid Agung Al-Istiqlal Puruk Cahu', 2010,
 'Jl. Jenderal Sudirman No. 5, Puruk Cahu', '001/002', '73911',
 12, 29, 66, -0.6345000, 114.5738000,
 13400.00, 3900.00, 5, 'BPN-6212-2010-003', 3200,
 24, 4, 8, 4, 25,
 'H. Perdie M. Yoseph', '0528-31445', NULL, NULL,
 'Masjid Agung Kabupaten Murung Raya dengan arsitektur menawan di wilayah hulu Sungai Barito.',
 'Shalat 5 Waktu, Shalat Jumat, Kajian Rutin, TPQ.',
 'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-06 08:50:00', 1),

(26, '01.2.21.13.01.000001', 'Masjid', 2, 'Masjid Agung Baiturrahman Nanga Bulik', 2009,
 'Jl. Bukit Hibul Timur, Nanga Bulik', '002/003', '74662',
 13, 31, 68, -2.1755000, 111.4665000,
 11800.00, 3300.00, 5, 'BPN-6209-2009-002', 2900,
 21, 3, 7, 4, 20,
 'H. Hendra Lesmana', '0532-2071001', NULL, NULL,
 'Masjid Agung Kabupaten Lamandau di kawasan Bukit Hibul Nanga Bulik.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Bulanan, TPQ.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-07 09:20:00', 1),

(27, '01.2.21.14.01.000001', 'Masjid', 2, 'Masjid Agung Ad-Durrun Nafis Sukamara', 2012,
 'Jl. Tjilik Riwut No. 3, Mendawai, Sukamara', '001/001', '74712',
 14, 33, 70, -2.7071000, 111.2382000,
 10500.00, 3000.00, 5, 'BPN-6208-2012-004', 2500,
 19, 3, 6, 3, 18,
 'H. Windu Subagio', '0532-26119', NULL, NULL,
 'Masjid Agung Kabupaten Sukamara yang berdiri megah di Kelurahan Mendawai.',
 'Shalat 5 Waktu, Shalat Jumat, Majelis Taklim, TPQ.',
 'assets/uploads/rumah_ibadah/masjid-kubah-kecubung.jpg', 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-08 10:00:00', 1),

-- 28. Mushalla di Tempat Publik (Bandara Tjilik Riwut, Pahandut)
(28, '02.4.21.01.02.000001', 'Mushalla', 10, 'Mushalla Ar-Rahmah Bandara Tjilik Riwut', 2019,
 'Jl. Adonis Samad, Terminal Penumpang Bandara Tjilik Riwut, Panarung', '001/006', '73111',
 1, 2, 6, -2.2252000, 113.9428000,
 300.00, 250.00, 5, 'ASET-AP2-PKY-01', 200,
 6, 1, 0, 1, 0,
 'H. Rahmat Hidayat', '0536-3221560', NULL, NULL,
 'Mushalla bandara modern yang nyaman, ber-AC, dan ramah penyandang disabilitas bagi penumpang penerbangan di Palangka Raya.',
 'Shalat 5 Waktu bagi penumpang dan petugas bandara.',
 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg', 0, 'disetujui', 'Terverifikasi.', 2, '2026-02-09 11:30:00', 4),

-- 29. Data MENUNGGU VERIFIKASI (Diajukan Operator KUA Jekan Raya untuk testing alur approval Admin Kota Palangka Raya)
(29, '01.4.21.01.01.000005', 'Masjid', 4, 'Masjid Jami Al-Barokah Bukit Tunggal Baru', 2021,
 'Jl. Mahir Mahar Km. 5, Kelurahan Bukit Tunggal', '007/009', '73112',
 1, 1, 3, -2.1725000, 113.8580000,
 1400.00, 620.00, 1, 'AIW-6271-2021-155', 600,
 14, 2, 4, 3, 16,
 'Ust. Muhammad Nasir', '082251009988', NULL, NULL,
 'Pengajuan registrasi baru Masjid Jami Al-Barokah yang melayani kawasan pemukiman baru sepanjang Jl. Mahir Mahar.',
 'Shalat 5 Waktu, Shalat Jumat, TPQ Sore.',
 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 0, 'menunggu', 'Pengajuan baru dari Operator KUA Jekan Raya, menunggu verifikasi Kankemenag Kota Palangka Raya.', NULL, NULL, 3),

-- 30. Data MENUNGGU VERIFIKASI (Diajukan Operator KUA Pahandut)
(30, '02.1.21.01.02.000002', 'Mushalla', 7, 'Mushalla Baitul Muttaqin Panarung', 2022,
 'Jl. Seth Adji Gang Damai No. 12, Kelurahan Panarung', '003/005', '73111',
 1, 2, 6, -2.2310000, 113.9285000,
 360.00, 180.00, 1, 'AIW-6271-2022-092', 160,
 8, 2, 0, 2, 10,
 'Bpk. H. Darmawan', '085249334455', NULL, NULL,
 'Mushalla warga baru yang mengajukan penerbitan Nomor ID SIMAS resmi.',
 'Shalat 5 Waktu, Pengajian Mingguan, TPQ Anak.',
 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg', 0, 'menunggu', 'Menunggu verifikasi berkas wakaf oleh Admin Kota Palangka Raya.', NULL, NULL, 4);

-- 11. Seed Relasi Fasilitas Rumah Ibadah
INSERT INTO `rumah_ibadah_fasilitas` (`rumah_ibadah_id`, `fasilitas_id`) VALUES
-- Masjid Raya Darussalam (Full Facilities)
(1,1),(1,2),(1,3),(1,4),(1,6),(1,7),(1,8),(1,9),(1,10),(1,11),(1,12),(1,13),(1,14),(1,15),(1,16),
-- Masjid Agung Kubah Kecubung
(2,1),(2,2),(2,3),(2,4),(2,6),(2,7),(2,8),(2,9),(2,10),(2,11),(2,12),(2,13),
-- Masjid Bersejarah Nurul Islam
(3,1),(3,2),(3,3),(3,4),(3,5),(3,6),(3,7),(3,9),(3,10),(3,11),(3,12),
-- Masjid Besar Al-Falah Jekan Raya
(4,1),(4,2),(4,3),(4,4),(4,6),(4,7),(4,8),(4,9),(4,10),(4,11),(4,13),
-- Masjid Jami Al-Muhajirin
(5,1),(5,3),(5,5),(5,6),(5,7),(5,9),(5,10),(5,11),(5,14),
-- Masjid Jami Darul Amanah
(6,1),(6,3),(6,5),(6,6),(6,7),(6,9),(6,10),
-- Mushalla Al-Ikhlas Menteng
(7,1),(7,3),(7,4),(7,5),(7,6),(7,7),(7,9),
-- Mushalla Al-Mizan Kantor Gubernur
(8,1),(8,4),(8,6),(8,7),(8,8),(8,9),
-- Sabangau, Bukit Batu, Rakumpit
(9,1),(9,3),(9,5),(9,6),(9,7),(9,9),(9,11),
(10,1),(10,3),(10,5),(10,6),(10,7),(10,9),(10,10),
(11,1),(11,3),(11,5),(11,6),(11,7),(11,9),
-- Kapuas, Kotim, Kobar
(12,1),(12,2),(12,3),(12,4),(12,6),(12,7),(12,8),(12,9),(12,10),(12,11),(12,12),(12,14),
(13,1),(13,3),(13,5),(13,6),(13,7),(13,9),
(14,1),(14,2),(14,3),(14,4),(14,6),(14,7),(14,8),(14,9),(14,10),(14,11),(14,12),(14,13),
(15,1),(15,5),(15,6),(15,7),(15,9),
(16,1),(16,2),(16,5),(16,6),(16,7),(16,9),(16,10),(16,11),
(17,1),(17,2),(17,3),(17,4),(17,6),(17,7),(17,8),(17,9),(17,11),(17,12),(17,15),
-- Barsel, Barut, Bartim, Pulang Pisau, Katingan, Seruyan, Gumas, Mura, Lamandau, Sukamara
(18,1),(18,2),(18,3),(18,4),(18,6),(18,7),(18,9),(18,11),(18,12),
(19,1),(19,2),(19,3),(19,4),(19,6),(19,7),(19,8),(19,9),(19,11),(19,12),
(20,1),(20,3),(20,4),(20,6),(20,7),(20,9),(20,11),
(21,1),(21,2),(21,3),(21,4),(21,6),(21,7),(21,8),(21,9),(21,11),(21,12),
(22,1),(22,3),(22,4),(22,6),(22,7),(22,9),(22,11),
(23,1),(23,3),(23,5),(23,6),(23,7),(23,9),(23,11),
(24,1),(24,3),(24,5),(24,6),(24,7),(24,9),(24,11),
(25,1),(25,2),(25,3),(25,4),(25,6),(25,7),(25,8),(25,9),(25,11),
(26,1),(26,3),(26,4),(26,6),(26,7),(26,9),(26,11),
(27,1),(27,3),(27,4),(27,6),(27,7),(27,8),(27,9),(27,11),
(28,1),(28,4),(28,6),(28,7),(28,8),(28,9),
(29,1),(29,3),(29,5),(29,6),(29,7),(29,9),
(30,1),(30,3),(30,5),(30,6),(30,7),(30,9);

-- 12. Seed Galeri Foto Rumah Ibadah (termasuk multi-foto untuk demo carousel!)
INSERT INTO `rumah_ibadah_foto` (`rumah_ibadah_id`, `file_path`, `caption`, `is_primary`, `urutan`, `uploaded_by`) VALUES
(1,  'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 'Tampak Depan Masjid Raya Darussalam Palangka Raya', 1, 1, 3),
(1,  'assets/uploads/rumah_ibadah/masjid-kubah-kecubung.jpg',  'Kawasan Kompleks & Taman Religi',                   0, 2, 3),
(1,  'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Area Serambi & Tempat Kegiatan Jamaah',             0, 3, 3),
(2,  'assets/uploads/rumah_ibadah/masjid-kubah-kecubung.jpg',  'Tampak Megah Kubah Kecubung Darurrahman',           1, 1, 4),
(2,  'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 'Halaman Luas & Menara Masjid Agung',                0, 2, 4),
(3,  'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Fasad Masjid Bersejarah Nurul Islam',               1, 1, 4),
(4,  'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Besar Al-Falah Kec. Jekan Raya',             1, 1, 3),
(5,  'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Jami Al-Muhajirin Bukit Tunggal',            1, 1, 3),
(6,  'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Jami Darul Amanah Petuk Katimpun',           1, 1, 3),
(7,  'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg',       'Mushalla Al-Ikhlas Komplek Menteng Permai',         1, 1, 3),
(8,  'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg',       'Mushalla Al-Mizan Kantor Gubernur Kalteng',         1, 1, 3),
(9,  'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Besar Al-Munawwarah Sabangau',               1, 1, 2),
(10, 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Besar Nurul Huda Tangkiling',                1, 1, 2),
(11, 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg',       'Mushalla Al-Hidayah Rakumpit',                      1, 1, 2),
(12, 'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 'Masjid Agung Al-Mukarram Kuala Kapuas',             1, 1, 6),
(13, 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg',       'Mushalla Nurul Iman Basarang Jaya',                 1, 1, 5),
(14, 'assets/uploads/rumah_ibadah/masjid-kubah-kecubung.jpg',  'Masjid Agung Wahyu Al-Hadi Sampit',                 1, 1, 1),
(15, 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Al-Falah Pasar Baamang Sampit',              1, 1, 1),
(16, 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Bersejarah Kyai Gede Kotawaringin Lama',     1, 1, 1),
(17, 'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 'Masjid Agung Riyadlush Shalihin Pangkalan Bun',     1, 1, 1),
(18, 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Agung Baiturrahman Buntok',                  1, 1, 1),
(19, 'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 'Masjid Raya Shiratal Mustaqim Muara Teweh',         1, 1, 1),
(20, 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Agung Ar-Rahman Tamiang Layang',             1, 1, 1),
(21, 'assets/uploads/rumah_ibadah/masjid-kubah-kecubung.jpg',  'Masjid Agung Ar-Raudhah Pulang Pisau',              1, 1, 1),
(22, 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Agung Al-Ghufron Kasongan',                  1, 1, 1),
(23, 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Agung Nurul Yaqin Kuala Pembuang',           1, 1, 1),
(24, 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Agung Darun Najah Kuala Kurun',              1, 1, 1),
(25, 'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 'Masjid Agung Al-Istiqlal Puruk Cahu',               1, 1, 1),
(26, 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Agung Baiturrahman Nanga Bulik',             1, 1, 1),
(27, 'assets/uploads/rumah_ibadah/masjid-kubah-kecubung.jpg',  'Masjid Agung Ad-Durrun Nafis Sukamara',             1, 1, 1),
(28, 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg',       'Mushalla Ar-Rahmah Bandara Tjilik Riwut',           1, 1, 4),
(29, 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg',    'Masjid Jami Al-Barokah Bukit Tunggal Baru',         1, 1, 3),
(30, 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg',       'Mushalla Baitul Muttaqin Panarung',                 1, 1, 4);

-- 13. Seed Log Verifikasi
INSERT INTO `log_verifikasi` (`rumah_ibadah_id`, `user_id`, `aksi`, `status_sebelum`, `status_sesudah`, `catatan`, `created_at`) VALUES
(1,  3, 'ajukan',   NULL,       'menunggu',  'Pengajuan profil Masjid Raya Darussalam beserta dokumen pendukung.', '2026-01-09 14:00:00'),
(1,  1, 'setujui',  'menunggu', 'disetujui', 'Data terverifikasi lengkap oleh Kanwil Kemenag Kalteng.', '2026-01-10 09:15:00'),
(2,  4, 'ajukan',   NULL,       'menunggu',  'Input profil Masjid Agung Kubah Kecubung Darurrahman.', '2026-01-11 11:00:00'),
(2,  2, 'setujui',  'menunggu', 'disetujui', 'Terverifikasi oleh Kankemenag Kota Palangka Raya.', '2026-01-12 10:30:00'),
(4,  3, 'ajukan',   NULL,       'menunggu',  'Input data Masjid Besar Al-Falah Kec. Jekan Raya.', '2026-01-14 15:00:00'),
(4,  2, 'setujui',  'menunggu', 'disetujui', 'Terverifikasi oleh Kankemenag Kota Palangka Raya.', '2026-01-15 08:45:00'),
(12, 6, 'ajukan',   NULL,       'menunggu',  'Registrasi profil Masjid Agung Al-Mukarram Kuala Kapuas.', '2026-01-22 13:30:00'),
(12, 5, 'setujui',  'menunggu', 'disetujui', 'Terverifikasi Kankemenag Kapuas.', '2026-01-23 09:00:00'),
(29, 3, 'ajukan',   NULL,       'menunggu',  'Pengajuan baru dari Operator KUA Jekan Raya, menunggu verifikasi Kankemenag Kota Palangka Raya.', '2026-02-15 10:20:00'),
(30, 4, 'ajukan',   NULL,       'menunggu',  'Menunggu verifikasi berkas wakaf oleh Admin Kota Palangka Raya.', '2026-02-16 09:45:00');

-- 14. Warna marker/legenda peta per tipologi
UPDATE `tipologi` SET `warna` = '#0B6E4F' WHERE `id` = 1;
UPDATE `tipologi` SET `warna` = '#1565C0' WHERE `id` = 2;
UPDATE `tipologi` SET `warna` = '#7B1FA2' WHERE `id` = 3;
UPDATE `tipologi` SET `warna` = '#00897B' WHERE `id` = 4;
UPDATE `tipologi` SET `warna` = '#C8941A' WHERE `id` = 5;
UPDATE `tipologi` SET `warna` = '#546E7A' WHERE `id` = 6;
UPDATE `tipologi` SET `warna` = '#F59E0B' WHERE `id` = 7;
UPDATE `tipologi` SET `warna` = '#E11D48' WHERE `id` = 8;
UPDATE `tipologi` SET `warna` = '#0EA5E9' WHERE `id` = 9;
UPDATE `tipologi` SET `warna` = '#64748B' WHERE `id` = 10;

-- 15. Seed Berita / Info Terkini
INSERT INTO `berita` (`judul`, `slug`, `ringkasan`, `isi`, `gambar`, `kategori`, `is_published`, `published_at`, `created_by`) VALUES
('Peluncuran Portal SIMAS Kalimantan Tengah', 'peluncuran-portal-simas-kalimantan-tengah', 'Kanwil Kemenag, Pemprov Kalteng, dan DMI Kalteng meluncurkan portal terpadu data Masjid dan Mushalla se-Kalimantan Tengah.', 'Portal SIMAS Kalimantan Tengah resmi diluncurkan sebagai pusat data Masjid dan Mushalla di 14 Kabupaten/Kota.\n\nMelalui portal ini masyarakat dapat mencari profil rumah ibadah, melihat peta sebaran, mengecek Nomor ID SIMAS, serta mengajukan pendaftaran dan permohonan bantuan secara daring.\n\nData dikelola berjenjang oleh Operator KUA Kecamatan, diverifikasi Kankemenag Kabupaten/Kota, dan dipantau Kanwil Kemenag Provinsi Kalimantan Tengah.', 'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg', 'Pengumuman', 1, '2026-12-01 09:00:00', 1),
('Panduan Pendaftaran Masjid dan Mushalla melalui KUA', 'panduan-pendaftaran-masjid-dan-mushalla-melalui-kua', 'Siapkan SK takmir, surat status tanah, dan foto bangunan untuk mendapatkan Nomor ID SIMAS.', 'Pengurus Masjid atau Mushalla yang belum terdaftar dapat mengajukan pendaftaran daring melalui menu Daftar Masjid / Mushalla atau datang langsung ke KUA Kecamatan.\n\nDokumen yang perlu disiapkan: SK pendirian atau pembentukan takmir, surat keterangan status tanah (wakaf/sertifikat), dan foto bangunan maksimal 1 MB.\n\nSetelah diverifikasi, Nomor ID SIMAS 15 digit akan diterbitkan dan profil tampil di portal publik.', 'assets/uploads/rumah_ibadah/masjid-jami-kalteng.jpg', 'Panduan', 1, '2026-12-05 10:00:00', 1),
('Verifikasi Data Tahap IV di Kota Palangka Raya', 'verifikasi-data-tahap-iv-kota-palangka-raya', 'Kankemenag Kota Palangka Raya mempercepat verifikasi pengajuan data dari lima KUA Kecamatan.', 'Kankemenag Kota Palangka Raya melakukan percepatan verifikasi data Masjid dan Mushalla dari KUA Jekan Raya, Pahandut, Sabangau, Bukit Batu, dan Rakumpit.\n\nOperator KUA diminta melengkapi titik koordinat, status tanah, dan foto terbaru agar data layak tayang.', 'assets/uploads/rumah_ibadah/masjid-kubah-kecubung.jpg', 'Kegiatan', 1, '2026-12-10 13:30:00', 1),
('Mushalla Ramah Difabel: Daftar Fasilitas Aksesibilitas', 'mushalla-ramah-difabel-daftar-fasilitas-aksesibilitas', 'SIMAS Kalteng kini mencatat fasilitas ramp dan akses difabel pada profil rumah ibadah.', 'Fasilitas Akses Difabel / Ramp kini menjadi bagian dari profil Masjid dan Mushalla. Takmir dapat meminta Operator KUA memperbarui data fasilitas agar informasi aksesibilitas tampil di portal.', 'assets/uploads/rumah_ibadah/mushalla-kalteng.jpg', 'Informasi', 1, '2026-12-15 08:15:00', 1);

-- 16. Seed FAQ
INSERT INTO `faq` (`pertanyaan`, `jawaban`, `urutan`) VALUES
('Apa itu SIMAS Kalimantan Tengah?', 'SIMAS Kalimantan Tengah adalah sistem informasi yang memuat data Masjid dan Mushalla di 14 Kabupaten/Kota Provinsi Kalimantan Tengah, mengikuti standar SIMAS Ditjen Bimas Islam Kemenag RI.', 1),
('Bagaimana cara mendaftarkan Masjid atau Mushalla?', 'Gunakan menu Bantuan > Daftar Masjid / Mushalla untuk mengajukan secara daring, atau datang ke KUA Kecamatan setempat membawa SK takmir, surat status tanah, dan foto bangunan.', 2),
('Berapa lama proses verifikasi data?', 'Verifikasi dilakukan berjenjang oleh KUA dan Kankemenag Kabupaten/Kota. Pantau progresnya melalui menu Cek Status Pendaftaran menggunakan kode tiket Anda.', 3),
('Apa itu Nomor ID SIMAS?', 'Nomor ID SIMAS adalah nomor registrasi 15 digit unik untuk setiap Masjid/Mushalla, misalnya 01.4.21.01.01.000001. Keabsahannya dapat dicek pada menu Cek ID.', 4),
('Bagaimana cara mengajukan permohonan bantuan?', 'Masjid/Mushalla harus sudah memiliki Nomor ID SIMAS. Buka menu Bantuan > Permohonan Bantuan, isi formulir, lalu simpan kode tiket untuk mengecek status.', 5),
('Data Masjid kami salah atau belum diperbarui, apa yang harus dilakukan?', 'Hubungi Operator KUA Kecamatan setempat atau kirim pesan melalui halaman Kontak Kami dengan menyertakan Nomor ID SIMAS.', 6),
('Apakah data bisa diunduh?', 'Ya. Menu Unduh Data menyediakan rekap data Masjid dan Mushalla terverifikasi dalam format Excel dan CSV, dapat difilter per Kabupaten/Kota.', 7),
('Bagaimana cara melihat lokasi Masjid di peta?', 'Buka menu Data Masjid/Mushalla > Peta Sebaran, pilih filter wilayah atau tipologi, lalu klik marker untuk melihat ringkasan dan tautan detail.', 8);

-- 17. Seed Permohonan (contoh antrean layanan)
INSERT INTO `permohonan` (`kode_tiket`, `tipe`, `jenis`, `nama_rumah_ibadah`, `tipologi_id`, `rumah_ibadah_id`, `kabupaten_kota_id`, `kecamatan_id`, `kelurahan_id`, `alamat`, `jenis_bantuan`, `uraian`, `pemohon_nama`, `pemohon_hp`, `pemohon_email`, `status`, `catatan`) VALUES
('SMS-DEMO0001', 'pendaftaran', 'Mushalla', 'Mushalla Al-Hikmah Bukit Tunggal', 7, NULL, 1, 1, 3, 'Jl. Rajawali IX No. 4', NULL, 'Mushalla warga baru, dokumen wakaf tersedia.', 'Budi Santoso', '081250001234', 'budi@example.com', 'baru', NULL),
('SMS-DEMO0002', 'bantuan', 'Masjid', 'Masjid Besar Al-Falah Jekan Raya', 3, 4, 1, 1, 1, 'Jl. Tjilik Riwut Km. 2,5', 'Rehabilitasi Bangunan', 'Pengajuan bantuan rehabilitasi atap serambi masjid.', 'H. Rusdiansyah', '081349012233', NULL, 'diproses', 'Berkas sedang diverifikasi Kankemenag.');

SET FOREIGN_KEY_CHECKS = 1;
