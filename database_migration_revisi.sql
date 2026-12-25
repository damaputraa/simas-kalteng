-- ============================================================================
-- MIGRASI & RESET DATA OPERASIONAL PW DMI PROV KALTENG (REVISI 2026)
-- Jalankan script ini pada database yang sudah ada jika ingin:
-- 1. Menerapkan seluruh tabel & kolom baru (Dewaman, Feature Settings, Template
--    Google Drive, Undangan Akun Masjid, Jabatan/Kategori ketik manual, Artikel per Masjid)
-- 2. Memperbarui label role + menambahkan akun Dewaman & 14 PD DMI Kab/Kota
-- 3. Mengosongkan data dummy operasional agar Admin Kab/Kota & Provinsi mulai bersih
--    (Data master Wilayah, Tipologi, Status Tanah, Fasilitas, FAQ tetap utuh!)
-- Password default akun baru: DmiKalteng2026!
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Tabel baru
CREATE TABLE IF NOT EXISTS `feature_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_slug` VARCHAR(40) NOT NULL,
  `feature_key` VARCHAR(60) NOT NULL,
  `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_fs_role_key` (`role_slug`, `feature_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pengajuan_template` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis_dokumen` ENUM('format_pengajuan','format_lpj') NOT NULL DEFAULT 'format_pengajuan',
  `kategori` VARCHAR(120) NOT NULL,
  `judul` VARCHAR(180) NOT NULL,
  `gdrive_url` VARCHAR(500) NOT NULL,
  `keterangan` VARCHAR(300) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pt_jenis_kat` (`jenis_dokumen`, `kategori`, `is_active`),
  CONSTRAINT `fk_pt_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `undangan_akun_masjid` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `token` VARCHAR(64) NOT NULL,
  `rumah_ibadah_id` INT UNSIGNED NOT NULL,
  `kabupaten_kota_id` INT UNSIGNED NOT NULL,
  `nama_penerima` VARCHAR(120) DEFAULT NULL,
  `no_hp_penerima` VARCHAR(30) DEFAULT NULL,
  `instruksi` TEXT,
  `status` ENUM('aktif','digunakan','kedaluwarsa','dicabut') NOT NULL DEFAULT 'aktif',
  `expires_at` DATETIME NOT NULL,
  `used_by_user_id` INT UNSIGNED DEFAULT NULL,
  `used_at` DATETIME DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_uam_token` (`token`),
  KEY `idx_uam_masjid` (`rumah_ibadah_id`),
  KEY `idx_uam_kab` (`kabupaten_kota_id`),
  CONSTRAINT `fk_uam_ri` FOREIGN KEY (`rumah_ibadah_id`) REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_uam_kab` FOREIGN KEY (`kabupaten_kota_id`) REFERENCES `kabupaten_kota` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_uam_used` FOREIGN KEY (`used_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_uam_created` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Perubahan kolom
ALTER TABLE `sdm_masjid` MODIFY COLUMN `jabatan` VARCHAR(100) NOT NULL DEFAULT 'Pengurus';
ALTER TABLE `pengajuan` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'diajukan';
ALTER TABLE `pengajuan` MODIFY COLUMN `kategori` VARCHAR(120) NOT NULL DEFAULT 'Bantuan Dana / Hibah';

-- Tambah kolom rumah_ibadah_id di artikel bila belum ada
SET @col_exists := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'artikel' AND COLUMN_NAME = 'rumah_ibadah_id'
);
SET @sql_art := IF(@col_exists = 0,
  'ALTER TABLE `artikel` ADD COLUMN `rumah_ibadah_id` INT UNSIGNED DEFAULT NULL AFTER `id`, ADD KEY `idx_artikel_ri` (`rumah_ibadah_id`)',
  'SELECT 1'
);
PREPARE stmt_art FROM @sql_art;
EXECUTE stmt_art;
DEALLOCATE PREPARE stmt_art;

-- 3. Pembaruan Roles + Tambah Role Dewaman
UPDATE `roles` SET `nama` = 'Admin Prov. (PW DMI)', `deskripsi` = 'Akses penuh lintas 14 Kab/Kota: master data, verifikasi final, SDM, pengajuan & bantuan, template berkas, pengumuman, program DMI, user, dan audit log.' WHERE `slug` = 'super_admin';
UPDATE `roles` SET `nama` = 'Admin Kab/Kota (PD DMI)', `deskripsi` = 'Kelola data masjid & mushalla wilayah Kabupaten/Kota, verifikasi & penerusan pengajuan ke Provinsi, laporan rinci wilayah, pengumuman daerah, dan undangan pembuatan akun pengurus masjid.' WHERE `slug` = 'admin_kabkota';
INSERT IGNORE INTO `roles` (`id`, `slug`, `nama`, `deskripsi`) VALUES
(4, 'dewaman', 'Dewaman (Master Admin)', 'Akses tertinggi di atas Admin Prov. (PW DMI): kontrol penuh sistem dan hak mengaktifkan/menonaktifkan menu serta fitur pada akun Admin Prov. dan Admin Kab/Kota.');

-- 4. Kosongkan seluruh data dummy operasional agar Admin Kab/Kota & Provinsi mulai bersih
TRUNCATE TABLE `undangan_akun_masjid`;
TRUNCATE TABLE `pengajuan_template`;
TRUNCATE TABLE `pengajuan_berkas`;
TRUNCATE TABLE `pengajuan`;
TRUNCATE TABLE `pengumuman_baca`;
TRUNCATE TABLE `pengumuman`;
TRUNCATE TABLE `kegiatan_masjid`;
TRUNCATE TABLE `kas_transaksi`;
TRUNCATE TABLE `sdm_masjid`;
TRUNCATE TABLE `masjid_sensitif`;
TRUNCATE TABLE `log_verifikasi`;
TRUNCATE TABLE `rumah_ibadah_foto`;
TRUNCATE TABLE `rumah_ibadah_fasilitas`;
TRUNCATE TABLE `rumah_ibadah`;
TRUNCATE TABLE `program_dmi`;
TRUNCATE TABLE `artikel`;
TRUNCATE TABLE `berita`;
TRUNCATE TABLE `pesan_kontak`;
TRUNCATE TABLE `audit_log`;
TRUNCATE TABLE `login_attempts`;

-- Hapus akun demo admin_masjid lama yang terikat ke data dummy masjid
DELETE FROM `users` WHERE `role_id` = 3;

-- 5. Pastikan akun Dewaman, Admin Prov., dan seluruh 14 PD DMI Kab/Kota siap pakai (Password: DmiKalteng2026!)
INSERT IGNORE INTO `users` (`role_id`, `kabupaten_kota_id`, `kecamatan_id`, `rumah_ibadah_id`, `nama_lengkap`, `username`, `email`, `password_hash`, `no_hp`, `jabatan`, `is_active`) VALUES
(4, NULL, NULL, NULL, 'Dewaman (Master Admin)',              'dewaman',         'dewaman@dmikalteng.com',         '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', '0536 123456',  'Master Administrator Sistem', 1),
(1, NULL, NULL, NULL, 'Admin Prov. PW DMI Kalteng',          'superadmin',      'superadmin@dmikalteng.com',      '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', '0536 123456',  'Sekretariat PW DMI Prov Kalteng', 1),
(2, 1,    NULL, NULL, 'PD DMI Kota Palangka Raya',           'pd_palangkaraya', 'pd.palangkaraya@dmikalteng.com', '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kota Palangka Raya', 1),
(2, 2,    NULL, NULL, 'PD DMI Kabupaten Kapuas',             'pd_kapuas',       'pd.kapuas@dmikalteng.com',       '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kabupaten Kapuas', 1),
(2, 3,    NULL, NULL, 'PD DMI Kabupaten Kotawaringin Timur', 'pd_kotim',        'pd.kotim@dmikalteng.com',        '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Kotawaringin Timur', 1),
(2, 4,    NULL, NULL, 'PD DMI Kabupaten Kotawaringin Barat', 'pd_kobar',        'pd.kobar@dmikalteng.com',        '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Kotawaringin Barat', 1),
(2, 5,    NULL, NULL, 'PD DMI Kabupaten Barito Selatan',     'pd_barsel',       'pd.barsel@dmikalteng.com',       '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Barito Selatan', 1),
(2, 6,    NULL, NULL, 'PD DMI Kabupaten Barito Utara',       'pd_barut',        'pd.barut@dmikalteng.com',        '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Barito Utara', 1),
(2, 7,    NULL, NULL, 'PD DMI Kabupaten Barito Timur',       'pd_bartim',       'pd.bartim@dmikalteng.com',       '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Barito Timur', 1),
(2, 8,    NULL, NULL, 'PD DMI Kabupaten Pulang Pisau',       'pd_pulpis',       'pd.pulpis@dmikalteng.com',       '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Pulang Pisau', 1),
(2, 9,    NULL, NULL, 'PD DMI Kabupaten Katingan',           'pd_katingan',     'pd.katingan@dmikalteng.com',     '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Katingan', 1),
(2, 10,   NULL, NULL, 'PD DMI Kabupaten Seruyan',            'pd_seruyan',      'pd.seruyan@dmikalteng.com',      '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Seruyan', 1),
(2, 11,   NULL, NULL, 'PD DMI Kabupaten Gunung Mas',         'pd_gumas',        'pd.gumas@dmikalteng.com',        '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Gunung Mas', 1),
(2, 12,   NULL, NULL, 'PD DMI Kabupaten Murung Raya',        'pd_mura',         'pd.mura@dmikalteng.com',         '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Murung Raya', 1),
(2, 13,   NULL, NULL, 'PD DMI Kabupaten Lamandau',           'pd_lamandau',     'pd.lamandau@dmikalteng.com',     '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Lamandau', 1),
(2, 14,   NULL, NULL, 'PD DMI Kabupaten Sukamara',           'pd_sukamara',     'pd.sukamara@dmikalteng.com',     '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Sukamara', 1);

-- 6. Default fitur portal publik: nonaktifkan pendaftaran/pengajuan di web utama
INSERT INTO `feature_settings` (`role_slug`, `feature_key`, `is_enabled`) VALUES
('public', 'public_pendaftaran_masjid', 0)
ON DUPLICATE KEY UPDATE `is_enabled` = VALUES(`is_enabled`);

SET FOREIGN_KEY_CHECKS = 1;
