-- ============================================================================
-- PORTAL DATA & MANAJEMEN MASJID PW DMI PROV KALTENG
-- Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah
-- Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya 73111
-- Telp: 0536 123456 | Email: kalteng@dmikalteng.com
-- Relational MySQL / MariaDB Schema & Pre-Seeded Data (MySQL 5.7+ Compatible)
-- Charset: utf8mb4 / Collation: utf8mb4_unicode_ci
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `dmi_kalteng`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `dmi_kalteng`;

SET NAMES utf8mb4;
SET TIME_ZONE = '+07:00';
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- Drop tables in reverse dependency order for clean re-import
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `ui_text_overrides`;
DROP TABLE IF EXISTS `sidebar_menu_config`;
DROP TABLE IF EXISTS `feature_settings`;
DROP TABLE IF EXISTS `undangan_akun_masjid`;
DROP TABLE IF EXISTS `pengajuan_template`;
DROP TABLE IF EXISTS `audit_log`;
DROP TABLE IF EXISTS `login_attempts`;
DROP TABLE IF EXISTS `program_dmi`;
DROP TABLE IF EXISTS `pengajuan_berkas`;
DROP TABLE IF EXISTS `pengajuan`;
DROP TABLE IF EXISTS `pengumuman_baca`;
DROP TABLE IF EXISTS `pengumuman`;
DROP TABLE IF EXISTS `kegiatan_masjid`;
DROP TABLE IF EXISTS `kas_transaksi`;
DROP TABLE IF EXISTS `sdm_masjid`;
DROP TABLE IF EXISTS `masjid_sensitif`;
DROP TABLE IF EXISTS `permohonan`;
DROP TABLE IF EXISTS `pesan_kontak`;
DROP TABLE IF EXISTS `faq`;
DROP TABLE IF EXISTS `artikel`;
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
  `kode_dmi` VARCHAR(4) NOT NULL DEFAULT '62',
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
  `kode_dmi` VARCHAR(4) NOT NULL,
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
  `kode_dmi` VARCHAR(4) NOT NULL,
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
-- 5. Tabel Roles (RBAC 3 Level PW DMI Prov Kalteng)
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
-- 6. Tabel Users (Super Admin PW DMI, Admin PD DMI Kab/Kota, Admin Masjid)
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` TINYINT UNSIGNED NOT NULL,
  `kabupaten_kota_id` INT UNSIGNED DEFAULT NULL,
  `kecamatan_id` INT UNSIGNED DEFAULT NULL,
  `rumah_ibadah_id` INT UNSIGNED DEFAULT NULL,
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
  KEY `idx_users_masjid` (`rumah_ibadah_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`)
    REFERENCES `roles` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_users_kabkota` FOREIGN KEY (`kabupaten_kota_id`)
    REFERENCES `kabupaten_kota` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_users_kecamatan` FOREIGN KEY (`kecamatan_id`)
    REFERENCES `kecamatan` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_users_rumah_ibadah` FOREIGN KEY (`rumah_ibadah_id`)
    REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Tabel Tipologi Masjid & Mushalla
-- ----------------------------------------------------------------------------
CREATE TABLE `tipologi` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis` ENUM('Masjid','Mushalla') NOT NULL,
  `kode_dmi` VARCHAR(4) NOT NULL,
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
  `kode_registrasi` VARCHAR(30) NOT NULL,
  `slug` VARCHAR(200) NOT NULL,
  `jenis` ENUM('Masjid','Mushalla') NOT NULL DEFAULT 'Masjid',
  `tipologi_id` INT UNSIGNED NOT NULL,
  `nama` VARCHAR(180) NOT NULL,
  `tahun_berdiri` SMALLINT UNSIGNED DEFAULT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `rt_rw` VARCHAR(20) DEFAULT NULL,
  `kode_pos` VARCHAR(10) DEFAULT NULL,
  `akses_sungai_das` VARCHAR(120) DEFAULT NULL,
  `kabupaten_kota_id` INT UNSIGNED NOT NULL,
  `kecamatan_id` INT UNSIGNED NOT NULL,
  `kelurahan_id` INT UNSIGNED NOT NULL,
  `latitude` DECIMAL(10,7) DEFAULT NULL,
  `longitude` DECIMAL(10,7) DEFAULT NULL,
  `luas_tanah` DECIMAL(12,2) DEFAULT 0.00,
  `luas_bangunan` DECIMAL(12,2) DEFAULT 0.00,
  `kondisi_fisik` ENUM('Layak','Renovasi Ringan','Rusak Berat') NOT NULL DEFAULT 'Layak',
  `status_tanah_id` INT UNSIGNED DEFAULT NULL,
  `no_sertifikat_tanah` VARCHAR(100) DEFAULT NULL,
  `daya_tampung` INT UNSIGNED DEFAULT 0,
  `jumlah_pengurus` INT UNSIGNED DEFAULT 0,
  `jumlah_imam` INT UNSIGNED DEFAULT 0,
  `jumlah_imam_pengganti` INT UNSIGNED DEFAULT 0,
  `jumlah_khatib` INT UNSIGNED DEFAULT 0,
  `jumlah_muadzin` INT UNSIGNED DEFAULT 0,
  `jumlah_marbot` INT UNSIGNED DEFAULT 0,
  `jumlah_remaja_masjid` INT UNSIGNED DEFAULT 0,
  `nama_ketua_takmir` VARCHAR(120) DEFAULT NULL,
  `no_telp` VARCHAR(35) DEFAULT NULL,
  `email` VARCHAR(120) DEFAULT NULL,
  `website` VARCHAR(160) DEFAULT NULL,
  `media_sosial` VARCHAR(255) DEFAULT NULL,
  `sejarah_singkat` TEXT,
  `kegiatan_rutin` TEXT,
  `foto_utama` VARCHAR(255) DEFAULT NULL,
  `tampilkan_kas_publik` TINYINT(1) NOT NULL DEFAULT 1,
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
  UNIQUE KEY `uq_rumah_ibadah_kode` (`kode_registrasi`),
  UNIQUE KEY `uq_rumah_ibadah_slug` (`slug`),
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
-- 11. Tabel Data Sensitif Masjid (TERPISAH - Hanya Super Admin & Admin Masjid)
-- ----------------------------------------------------------------------------
CREATE TABLE `masjid_sensitif` (
  `rumah_ibadah_id` INT UNSIGNED NOT NULL,
  `nama_bank` VARCHAR(80) DEFAULT NULL,
  `nomor_rekening` VARCHAR(60) DEFAULT NULL,
  `atas_nama_rekening` VARCHAR(140) DEFAULT NULL,
  `no_sk_takmir` VARCHAR(120) DEFAULT NULL,
  `file_sk_takmir` VARCHAR(255) DEFAULT NULL,
  `file_sertifikat_tanah` VARCHAR(255) DEFAULT NULL,
  `kontak_privat` VARCHAR(120) DEFAULT NULL,
  `catatan_internal` TEXT,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`rumah_ibadah_id`),
  CONSTRAINT `fk_ms_rumah_ibadah` FOREIGN KEY (`rumah_ibadah_id`)
    REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_ms_updated_by` FOREIGN KEY (`updated_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 12. Tabel SDM & Pengurus / Kaum / Marbot Masjid (Lengkap + Foto + Import/Export)
-- ----------------------------------------------------------------------------
CREATE TABLE `sdm_masjid` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rumah_ibadah_id` INT UNSIGNED NOT NULL,
  `nama_lengkap` VARCHAR(140) NOT NULL,
  `jabatan` VARCHAR(100) NOT NULL DEFAULT 'Pengurus',
  `nik` VARCHAR(20) DEFAULT NULL,
  `jenis_kelamin` ENUM('L','P') NOT NULL DEFAULT 'L',
  `tempat_lahir` VARCHAR(80) DEFAULT NULL,
  `tanggal_lahir` DATE DEFAULT NULL,
  `no_hp` VARCHAR(30) DEFAULT NULL,
  `pendidikan` VARCHAR(80) DEFAULT NULL,
  `sertifikasi` VARCHAR(140) DEFAULT NULL,
  `masa_bakti` VARCHAR(50) DEFAULT NULL,
  `alamat` VARCHAR(255) DEFAULT NULL,
  `foto_path` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_sdm_masjid` (`rumah_ibadah_id`, `jabatan`),
  KEY `idx_sdm_active` (`is_active`),
  CONSTRAINT `fk_sdm_rumah_ibadah` FOREIGN KEY (`rumah_ibadah_id`)
    REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_sdm_created_by` FOREIGN KEY (`created_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 13. Tabel Buku Kas Digital Masjid (Transparansi Pemasukan & Pengeluaran)
-- ----------------------------------------------------------------------------
CREATE TABLE `kas_transaksi` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rumah_ibadah_id` INT UNSIGNED NOT NULL,
  `tanggal` DATE NOT NULL,
  `jenis` ENUM('pemasukan','pengeluaran') NOT NULL DEFAULT 'pemasukan',
  `kategori` VARCHAR(80) NOT NULL,
  `nominal` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `bukti_path` VARCHAR(255) DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kas_masjid_tgl` (`rumah_ibadah_id`, `tanggal`),
  KEY `idx_kas_jenis` (`jenis`),
  CONSTRAINT `fk_kas_rumah_ibadah` FOREIGN KEY (`rumah_ibadah_id`)
    REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_kas_created_by` FOREIGN KEY (`created_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 14. Tabel Jadwal Kegiatan, Kajian & Layanan Sosial Masjid
-- ----------------------------------------------------------------------------
CREATE TABLE `kegiatan_masjid` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rumah_ibadah_id` INT UNSIGNED NOT NULL,
  `judul` VARCHAR(180) NOT NULL,
  `kategori` ENUM('Jadwal Jumat','Kajian Rutin','PHBI','Ramadhan','Kurban','Layanan Sosial') NOT NULL DEFAULT 'Kajian Rutin',
  `tanggal` DATE NOT NULL,
  `waktu` VARCHAR(40) DEFAULT NULL,
  `penceramah` VARCHAR(120) DEFAULT NULL,
  `lokasi` VARCHAR(150) DEFAULT NULL,
  `keterangan` TEXT,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_keg_masjid_tgl` (`rumah_ibadah_id`, `tanggal`),
  CONSTRAINT `fk_keg_rumah_ibadah` FOREIGN KEY (`rumah_ibadah_id`)
    REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_keg_created_by` FOREIGN KEY (`created_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 15. Tabel Relasi Many-to-Many Rumah Ibadah <-> Fasilitas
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
-- 16. Tabel Galeri Multi-Foto Rumah Ibadah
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
-- 17. Tabel Log Verifikasi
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
-- 18. Tabel Pengumuman Web (Broadcast ke Admin Kab/Kota & Admin Masjid)
-- ----------------------------------------------------------------------------
CREATE TABLE `pengumuman` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `isi` MEDIUMTEXT NOT NULL,
  `target_role` ENUM('semua','admin_kabkota','admin_masjid') NOT NULL DEFAULT 'semua',
  `kabupaten_kota_id` INT UNSIGNED DEFAULT NULL,
  `prioritas` ENUM('normal','penting','darurat') NOT NULL DEFAULT 'normal',
  `lampiran_path` VARCHAR(255) DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pg_target` (`target_role`, `kabupaten_kota_id`),
  KEY `idx_pg_created` (`created_at`),
  CONSTRAINT `fk_pg_kabkota` FOREIGN KEY (`kabupaten_kota_id`)
    REFERENCES `kabupaten_kota` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_pg_user` FOREIGN KEY (`created_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pengumuman_baca` (
  `pengumuman_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `read_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`pengumuman_id`, `user_id`),
  KEY `idx_pgb_user` (`user_id`),
  CONSTRAINT `fk_pgb_pengumuman` FOREIGN KEY (`pengumuman_id`)
    REFERENCES `pengumuman` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_pgb_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 19. Tabel Pengajuan Online & Berkas Pendukung + LPJ
-- ----------------------------------------------------------------------------
CREATE TABLE `pengajuan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_tiket` VARCHAR(24) NOT NULL,
  `rumah_ibadah_id` INT UNSIGNED DEFAULT NULL,
  `kabupaten_kota_id` INT UNSIGNED DEFAULT NULL,
  `kecamatan_id` INT UNSIGNED DEFAULT NULL,
  `kelurahan_id` INT UNSIGNED DEFAULT NULL,
  `kategori` VARCHAR(120) NOT NULL DEFAULT 'Bantuan Dana / Hibah',
  `judul` VARCHAR(200) NOT NULL,
  `nama_masjid` VARCHAR(180) NOT NULL,
  `jenis_rumah_ibadah` ENUM('Masjid','Mushalla') NOT NULL DEFAULT 'Masjid',
  `alamat` VARCHAR(255) DEFAULT NULL,
  `uraian` TEXT,
  `nominal_diajukan` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `nominal_disetujui` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `pemohon_nama` VARCHAR(120) NOT NULL,
  `pemohon_hp` VARCHAR(30) NOT NULL,
  `pemohon_email` VARCHAR(120) DEFAULT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'diajukan',
  `catatan_kabkota` TEXT,
  `kabkota_handled_by` INT UNSIGNED DEFAULT NULL,
  `kabkota_handled_at` DATETIME DEFAULT NULL,
  `catatan_admin` TEXT,
  `tanggal_cair` DATE DEFAULT NULL,
  `bukti_transfer_path` VARCHAR(255) DEFAULT NULL,
  `tenggat_lpj` DATE DEFAULT NULL,
  `lpj_file_path` VARCHAR(255) DEFAULT NULL,
  `lpj_catatan` TEXT,
  `lpj_submitted_at` DATETIME DEFAULT NULL,
  `handled_by` INT UNSIGNED DEFAULT NULL,
  `handled_at` DATETIME DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `ip` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pengajuan_tiket` (`kode_tiket`),
  KEY `idx_pj_status` (`status`, `created_at`),
  KEY `idx_pj_wilayah` (`kabupaten_kota_id`, `kecamatan_id`),
  KEY `idx_pj_masjid` (`rumah_ibadah_id`),
  KEY `idx_pj_ip` (`ip`, `created_at`),
  CONSTRAINT `fk_pj_ri` FOREIGN KEY (`rumah_ibadah_id`) REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_pj_kab` FOREIGN KEY (`kabupaten_kota_id`) REFERENCES `kabupaten_kota` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_pj_kec` FOREIGN KEY (`kecamatan_id`) REFERENCES `kecamatan` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_pj_kel` FOREIGN KEY (`kelurahan_id`) REFERENCES `kelurahan` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_pj_kabkota_handled` FOREIGN KEY (`kabkota_handled_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_pj_handled` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_pj_created` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pengajuan_berkas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pengajuan_id` INT UNSIGNED NOT NULL,
  `nama_berkas` VARCHAR(180) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `ukuran_bytes` INT UNSIGNED NOT NULL DEFAULT 0,
  `uploaded_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pjb_pengajuan` (`pengajuan_id`),
  CONSTRAINT `fk_pjb_pengajuan` FOREIGN KEY (`pengajuan_id`)
    REFERENCES `pengajuan` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_pjb_user` FOREIGN KEY (`uploaded_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 20. Tabel Program PW DMI Prov Kalteng (Link & Thumbnail YouTube)
-- ----------------------------------------------------------------------------
CREATE TABLE `program_dmi` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `kategori` VARCHAR(80) NOT NULL DEFAULT 'Program Unggulan',
  `deskripsi` TEXT,
  `youtube_url` VARCHAR(255) NOT NULL,
  `youtube_id` VARCHAR(20) DEFAULT NULL,
  `thumbnail_path` VARCHAR(255) DEFAULT NULL,
  `tanggal_program` DATE DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `urutan` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_prog_pub` (`is_published`, `is_featured`, `urutan`),
  CONSTRAINT `fk_prog_user` FOREIGN KEY (`created_by`)
    REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 21. Berita / Info Terkini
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


-- ----------------------------------------------------------------------------
-- 21b. Artikel Kemasjidan & Opini Dakwah PW DMI Prov Kalteng
-- ----------------------------------------------------------------------------
CREATE TABLE `artikel` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rumah_ibadah_id` INT UNSIGNED DEFAULT NULL,
  `judul` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `ringkasan` VARCHAR(360) DEFAULT NULL,
  `isi` MEDIUMTEXT NOT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `kategori` VARCHAR(60) NOT NULL DEFAULT 'Kemasjidan',
  `penulis` VARCHAR(120) NOT NULL DEFAULT 'Tim Redaksi PW DMI Prov Kalteng',
  `waktu_baca` SMALLINT UNSIGNED NOT NULL DEFAULT 4,
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `published_at` DATETIME DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_artikel_slug` (`slug`),
  KEY `idx_artikel_ri` (`rumah_ibadah_id`),
  KEY `idx_artikel_pub` (`is_published`, `is_featured`, `published_at`),
  CONSTRAINT `fk_artikel_ri` FOREIGN KEY (`rumah_ibadah_id`) REFERENCES `rumah_ibadah` (`id`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_artikel_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 22. FAQ
-- ----------------------------------------------------------------------------
CREATE TABLE `faq` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pertanyaan` VARCHAR(255) NOT NULL,
  `jawaban` TEXT NOT NULL,
  `urutan` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 23. Pesan Kontak
-- ----------------------------------------------------------------------------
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

-- ----------------------------------------------------------------------------
-- 24. Percobaan Login (Proteksi Brute-Force)
-- ----------------------------------------------------------------------------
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

-- ----------------------------------------------------------------------------
-- 25. Audit Log Aktivitas Sistem
-- ----------------------------------------------------------------------------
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

-- ----------------------------------------------------------------------------
-- 26. Tabel Kontrol Menu & Fitur Sistem (Dikelola Khusus oleh Dewaman)
-- ----------------------------------------------------------------------------
CREATE TABLE `feature_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_slug` VARCHAR(40) NOT NULL,
  `feature_key` VARCHAR(60) NOT NULL,
  `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_fs_role_key` (`role_slug`, `feature_key`),
  CONSTRAINT `fk_fs_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 27. Tabel Template Google Drive Format Pengajuan & Format LPJ (Dari Provinsi)
-- ----------------------------------------------------------------------------
CREATE TABLE `pengajuan_template` (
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

-- ----------------------------------------------------------------------------
-- 28. Tabel Undangan / Link Khusus Pembuatan Akun Pengurus Masjid (PD DMI)
-- ----------------------------------------------------------------------------
CREATE TABLE `undangan_akun_masjid` (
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

-- ----------------------------------------------------------------------------
-- 29. Tabel Konfigurasi Susunan & Nama Menu Sidebar (Khusus Dewaman)
-- ----------------------------------------------------------------------------
CREATE TABLE `sidebar_menu_config` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_slug` VARCHAR(40) NOT NULL,
  `menu_key` VARCHAR(60) NOT NULL,
  `custom_label` VARCHAR(120) DEFAULT NULL,
  `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 100,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_smc_role_menu` (`role_slug`, `menu_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 30. Tabel Ubah Kalimat / Teks Menu & Tombol UI (Khusus Dewaman)
-- ----------------------------------------------------------------------------
CREATE TABLE `ui_text_overrides` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `override_type` ENUM('key','phrase') NOT NULL DEFAULT 'key',
  `scope_area` ENUM('all','admin','public') NOT NULL DEFAULT 'all',
  `text_key` VARCHAR(120) DEFAULT NULL,
  `original_text` VARCHAR(255) DEFAULT NULL,
  `custom_text` TEXT NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_uto_key` (`text_key`),
  KEY `idx_uto_type_active` (`override_type`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================================
-- SEED DATA AWAL PW DMI PROV KALTENG
-- ============================================================================

-- 1. Provinsi Kalimantan Tengah (Kode 62)
INSERT INTO `provinsi` (`id`, `kode`, `kode_dmi`, `nama`) VALUES
(1, '62', '62', 'Kalimantan Tengah');

-- 2. 14 Kabupaten / Kota di Provinsi Kalimantan Tengah
INSERT INTO `kabupaten_kota` (`id`, `provinsi_id`, `kode`, `kode_dmi`, `nama`, `tipe`, `latitude`, `longitude`) VALUES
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
INSERT INTO `kecamatan` (`id`, `kabupaten_kota_id`, `kode`, `kode_dmi`, `nama`, `latitude`, `longitude`) VALUES
(1,  1, '62.71.03', '01', 'Jekan Raya',               -2.2125000, 113.8880000),
(2,  1, '62.71.01', '02', 'Pahandut',                 -2.2155000, 113.9275000),
(3,  1, '62.71.04', '03', 'Sabangau',                 -2.2880000, 113.9195000),
(4,  1, '62.71.02', '04', 'Bukit Batu',               -2.0290000, 113.7380000),
(5,  1, '62.71.05', '05', 'Rakumpit',                 -1.8420000, 113.6620000),
(6,  2, '62.03.01', '01', 'Selat',                    -3.0085000, 114.3852000),
(7,  2, '62.03.02', '02', 'Kapuas Hilir',             -2.9960000, 114.4020000),
(8,  2, '62.03.06', '03', 'Basarang',                 -2.9990000, 114.3160000),
(9,  3, '62.02.05', '01', 'Mentawa Baru Ketapang',    -2.5535000, 112.9520000),
(10, 3, '62.02.06', '02', 'Baamang',                  -2.5190000, 112.9540000),
(11, 3, '62.02.09', '03', 'Parenggean',               -2.0440000, 112.7850000),
(12, 4, '62.01.02', '01', 'Arut Selatan',             -2.6815000, 111.6290000),
(13, 4, '62.01.01', '02', 'Kumai',                    -2.7340000, 111.7250000),
(14, 4, '62.01.03', '03', 'Kotawaringin Lama',        -2.4820000, 111.4410000),
(15, 5, '62.04.06', '01', 'Dusun Selatan',            -1.7245000, 114.8340000),
(16, 5, '62.04.04', '02', 'Dusun Utara',              -1.4520000, 114.8120000),
(17, 6, '62.05.05', '01', 'Teweh Tengah',             -0.9510000, 114.8920000),
(18, 6, '62.05.06', '02', 'Lahei',                    -0.7850000, 115.0520000),
(19, 7, '62.13.01', '01', 'Dusun Timur',              -2.1160000, 115.1710000),
(20, 7, '62.13.02', '02', 'Benua Lima',               -2.1950000, 115.2350000),
(21, 8, '62.11.05', '01', 'Kahayan Hilir',            -2.7490000, 114.2740000),
(22, 8, '62.11.06', '02', 'Jabiren Raya',             -2.5120000, 114.1780000),
(23, 9, '62.06.02', '01', 'Katingan Hilir',           -1.8940000, 113.4280000),
(24, 9, '62.06.03', '02', 'Tewang Sangalang Garing',  -1.7320000, 113.4020000),
(25, 10, '62.07.01', '01', 'Seruyan Hilir',           -3.3860000, 112.5540000),
(26, 10, '62.07.04', '02', 'Hanau',                   -2.4650000, 112.1720000),
(27, 11, '62.10.02', '01', 'Kurun',                   -1.1060000, 113.8620000),
(28, 11, '62.10.03', '02', 'Tewah',                   -0.9620000, 113.7820000),
(29, 12, '62.12.01', '01', 'Murung',                  -0.6360000, 114.5730000),
(30, 12, '62.12.03', '02', 'Laung Tuhup',             -0.5780000, 114.7650000),
(31, 13, '62.09.03', '01', 'Bulik',                   -2.1765000, 111.4650000),
(32, 13, '62.09.05', '02', 'Sematu Jaya',             -2.2920000, 111.5310000),
(33, 14, '62.08.01', '01', 'Sukamara',                -2.7080000, 111.2370000),
(34, 14, '62.08.03', '02', 'Pantai Lunci',            -2.9950000, 111.2750000);

-- 4. Kelurahan / Desa (Lengkap 30 Kelurahan Kota Palangka Raya + Kelurahan/Desa Kab Lainnya)
INSERT INTO `kelurahan` (`id`, `kecamatan_id`, `kode`, `nama`, `jenis`) VALUES
(1,  1, '62.71.03.1001', 'Palangka',          'Kelurahan'),
(2,  1, '62.71.03.1002', 'Menteng',           'Kelurahan'),
(3,  1, '62.71.03.1003', 'Bukit Tunggal',     'Kelurahan'),
(4,  1, '62.71.03.1004', 'Petuk Katimpun',    'Kelurahan'),
(5,  2, '62.71.01.1001', 'Pahandut',          'Kelurahan'),
(6,  2, '62.71.01.1002', 'Panarung',          'Kelurahan'),
(7,  2, '62.71.01.1003', 'Langkai',           'Kelurahan'),
(8,  2, '62.71.01.1004', 'Tumbang Rungan',    'Kelurahan'),
(9,  2, '62.71.01.1005', 'Tanjung Pinang',    'Kelurahan'),
(10, 2, '62.71.01.1006', 'Pahandut Seberang', 'Kelurahan'),
(11, 3, '62.71.04.1001', 'Bereng Bengkel',    'Kelurahan'),
(12, 3, '62.71.04.1002', 'Kalampangan',       'Kelurahan'),
(13, 3, '62.71.04.1003', 'Kereng Bangkirai',  'Kelurahan'),
(14, 3, '62.71.04.1004', 'Kameloh Baru',      'Kelurahan'),
(15, 3, '62.71.04.1005', 'Danau Tundai',      'Kelurahan'),
(16, 3, '62.71.04.1006', 'Sabaru',            'Kelurahan'),
(17, 4, '62.71.02.1001', 'Marang',            'Kelurahan'),
(18, 4, '62.71.02.1002', 'Tumbang Tahai',     'Kelurahan'),
(19, 4, '62.71.02.1003', 'Banturung',         'Kelurahan'),
(20, 4, '62.71.02.1004', 'Tangkiling',        'Kelurahan'),
(21, 4, '62.71.02.1005', 'Sei Gohong',        'Kelurahan'),
(22, 4, '62.71.02.1006', 'Kanarakan',         'Kelurahan'),
(23, 4, '62.71.02.1007', 'Habaring Hurung',   'Kelurahan'),
(24, 5, '62.71.05.1001', 'Petuk Barunai',     'Kelurahan'),
(25, 5, '62.71.05.1002', 'Panjehang',         'Kelurahan'),
(26, 5, '62.71.05.1003', 'Petuk Bukit',       'Kelurahan'),
(27, 5, '62.71.05.1004', 'Pager',             'Kelurahan'),
(28, 5, '62.71.05.1005', 'Gaung Baru',        'Kelurahan'),
(29, 5, '62.71.05.1006', 'Mungku Baru',       'Kelurahan'),
(30, 5, '62.71.05.1007', 'Bukit Sua',         'Kelurahan'),
(31, 6,  '62.03.01.1001', 'Selat Hilir',       'Kelurahan'),
(32, 6,  '62.03.01.1002', 'Selat Tengah',      'Kelurahan'),
(33, 6,  '62.03.01.1003', 'Selat Dalam',       'Kelurahan'),
(34, 7,  '62.03.02.1001', 'Mambulau',          'Kelurahan'),
(35, 8,  '62.03.06.2001', 'Basarang Jaya',     'Desa'),
(36, 9,  '62.02.05.1001', 'Mentawa Baru Hulu', 'Kelurahan'),
(37, 9,  '62.02.05.1002', 'Ketapang',          'Kelurahan'),
(38, 10, '62.02.06.1001', 'Baamang Tengah',    'Kelurahan'),
(39, 10, '62.02.06.1002', 'Baamang Hulu',      'Kelurahan'),
(40, 11, '62.02.09.1001', 'Parenggean',        'Kelurahan'),
(41, 12, '62.01.02.1001', 'Sidorejo',          'Kelurahan'),
(42, 12, '62.01.02.1002', 'Madurejo',          'Kelurahan'),
(43, 13, '62.01.01.1001', 'Kumai Hilir',       'Kelurahan'),
(44, 14, '62.01.03.1001', 'Kotawaringin Hulu', 'Kelurahan'),
(45, 15, '62.04.06.1001', 'Buntok Kota',       'Kelurahan'),
(46, 15, '62.04.06.1002', 'Hilir Sper',        'Kelurahan'),
(47, 16, '62.04.04.1001', 'Pendang',           'Kelurahan'),
(48, 17, '62.05.05.1001', 'Melayu',            'Kelurahan'),
(49, 17, '62.05.05.1002', 'Lanjas',            'Kelurahan'),
(50, 18, '62.05.06.1001', 'Lahei II',          'Kelurahan'),
(51, 19, '62.13.01.1001', 'Tamiang Layang',    'Kelurahan'),
(52, 20, '62.13.02.1001', 'Taniran',           'Kelurahan'),
(53, 21, '62.11.05.1001', 'Pulang Pisau',      'Kelurahan'),
(54, 21, '62.11.05.1002', 'Bereng',            'Kelurahan'),
(55, 22, '62.11.06.2001', 'Jabiren',           'Desa'),
(56, 23, '62.06.02.1001', 'Kasongan Lama',     'Kelurahan'),
(57, 23, '62.06.02.1002', 'Kasongan Baru',     'Kelurahan'),
(58, 24, '62.06.03.1001', 'Pendahara',         'Kelurahan'),
(59, 25, '62.07.01.1001', 'Kuala Pembuang I',  'Kelurahan'),
(60, 25, '62.07.01.1002', 'Kuala Pembuang II', 'Kelurahan'),
(61, 26, '62.07.04.2001', 'Pembuang Hulu I',   'Desa'),
(62, 27, '62.10.02.1001', 'Kuala Kurun',       'Kelurahan'),
(63, 27, '62.10.02.1002', 'Tampang Tumbang Anjir', 'Kelurahan'),
(64, 28, '62.10.03.1001', 'Tewah',             'Kelurahan'),
(65, 29, '62.12.01.1001', 'Beriswita',         'Kelurahan'),
(66, 29, '62.12.01.1002', 'Puruk Cahu',        'Kelurahan'),
(67, 30, '62.12.03.1001', 'Muara Laung I',     'Kelurahan'),
(68, 31, '62.09.03.1001', 'Nanga Bulik',       'Kelurahan'),
(69, 32, '62.09.05.2001', 'Purwareja',         'Desa'),
(70, 33, '62.08.01.1001', 'Mendawai',          'Kelurahan'),
(71, 33, '62.08.01.1002', 'Padang',            'Kelurahan'),
(72, 34, '62.08.03.2001', 'Kuala Jelai',       'Desa');

-- 5. Roles (4 Level RBAC: Dewaman, Admin Prov. PW DMI, PD DMI Kab/Kota, Admin Masjid)
INSERT INTO `roles` (`id`, `slug`, `nama`, `deskripsi`) VALUES
(1, 'super_admin',   'Admin Prov. (PW DMI)',       'Akses penuh lintas 14 Kab/Kota: master data, verifikasi final, SDM, pengajuan & bantuan, template berkas, pengumuman, program DMI, user, dan audit log.'),
(2, 'admin_kabkota', 'Admin Kab/Kota (PD DMI)',    'Kelola data masjid & mushalla wilayah Kabupaten/Kota, verifikasi & penerusan pengajuan ke Provinsi, laporan rinci wilayah, pengumuman daerah, dan undangan pembuatan akun pengurus masjid.'),
(3, 'admin_masjid',  'Admin Masjid (DKM / Takmir)','Akses penuh terisolasi pada 1 Masjid/Mushalla sendiri: profil, data sensitif, SDM/kaum/marbot, buku kas, jadwal kegiatan, pengajuan & LPJ.'),
(4, 'dewaman',       'Dewaman (Master Admin)',     'Akses tertinggi di atas Admin Prov. (PW DMI): kontrol penuh sistem dan hak mengaktifkan/menonaktifkan menu serta fitur pada akun Admin Prov. dan Admin Kab/Kota.');

-- 6. Users Siap Pakai (Default password semua akun awal: DmiKalteng2026!)
-- Data operasional masjid/mushalla dikosongkan agar Admin Kab/Kota & Admin Prov. mengisi data real secara mandiri.
INSERT INTO `users` (`id`, `role_id`, `kabupaten_kota_id`, `kecamatan_id`, `rumah_ibadah_id`, `nama_lengkap`, `username`, `email`, `password_hash`, `no_hp`, `jabatan`, `is_active`) VALUES
(1,  4, NULL, NULL, NULL, 'Dewaman (Master Admin)',              'dewaman',         'dewaman@dmikalteng.com',         '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', '0536 123456', 'Master Administrator Sistem', 1),
(2,  1, NULL, NULL, NULL, 'Admin Prov. PW DMI Kalteng',          'superadmin',      'superadmin@dmikalteng.com',      '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', '0536 123456', 'Sekretariat PW DMI Prov Kalteng', 1),
(3,  2, 1,    NULL, NULL, 'PD DMI Kota Palangka Raya',           'pd_palangkaraya', 'pd.palangkaraya@dmikalteng.com', '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kota Palangka Raya', 1),
(4,  2, 2,    NULL, NULL, 'PD DMI Kabupaten Kapuas',             'pd_kapuas',       'pd.kapuas@dmikalteng.com',       '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kabupaten Kapuas', 1),
(5,  2, 3,    NULL, NULL, 'PD DMI Kabupaten Kotawaringin Timur', 'pd_kotim',        'pd.kotim@dmikalteng.com',        '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Kotawaringin Timur', 1),
(6,  2, 4,    NULL, NULL, 'PD DMI Kabupaten Kotawaringin Barat', 'pd_kobar',        'pd.kobar@dmikalteng.com',        '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Kotawaringin Barat', 1),
(7,  2, 5,    NULL, NULL, 'PD DMI Kabupaten Barito Selatan',     'pd_barsel',       'pd.barsel@dmikalteng.com',       '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Barito Selatan', 1),
(8,  2, 6,    NULL, NULL, 'PD DMI Kabupaten Barito Utara',       'pd_barut',        'pd.barut@dmikalteng.com',        '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Barito Utara', 1),
(9,  2, 7,    NULL, NULL, 'PD DMI Kabupaten Barito Timur',       'pd_bartim',       'pd.bartim@dmikalteng.com',       '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Barito Timur', 1),
(10, 2, 8,    NULL, NULL, 'PD DMI Kabupaten Pulang Pisau',       'pd_pulpis',       'pd.pulpis@dmikalteng.com',       '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Pulang Pisau', 1),
(11, 2, 9,    NULL, NULL, 'PD DMI Kabupaten Katingan',           'pd_katingan',     'pd.katingan@dmikalteng.com',     '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Katingan', 1),
(12, 2, 10,   NULL, NULL, 'PD DMI Kabupaten Seruyan',            'pd_seruyan',      'pd.seruyan@dmikalteng.com',      '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Seruyan', 1),
(13, 2, 11,   NULL, NULL, 'PD DMI Kabupaten Gunung Mas',         'pd_gumas',        'pd.gumas@dmikalteng.com',        '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Gunung Mas', 1),
(14, 2, 12,   NULL, NULL, 'PD DMI Kabupaten Murung Raya',        'pd_mura',         'pd.mura@dmikalteng.com',         '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Murung Raya', 1),
(15, 2, 13,   NULL, NULL, 'PD DMI Kabupaten Lamandau',           'pd_lamandau',     'pd.lamandau@dmikalteng.com',     '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Lamandau', 1),
(16, 2, 14,   NULL, NULL, 'PD DMI Kabupaten Sukamara',           'pd_sukamara',     'pd.sukamara@dmikalteng.com',     '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', NULL, 'Admin PD DMI Kab. Sukamara', 1);

-- 7. Tipologi Masjid (7) & Mushalla (4)
INSERT INTO `tipologi` (`id`, `jenis`, `kode_dmi`, `nama`, `deskripsi`, `badge_color`, `warna`, `urutan`) VALUES
(1,  'Masjid',   '1', 'Masjid Raya',               'Masjid tingkat provinsi di ibu kota provinsi sebagai pusat syiar dan pembinaan umat Islam Kalimantan Tengah.', 'success',   '#0B6E4F', 1),
(2,  'Masjid',   '2', 'Masjid Agung',              'Masjid tingkat kabupaten/kota di pusat pemerintahan daerah sebagai pusat kegiatan keagamaan kabupaten/kota.', 'primary',   '#1565C0', 2),
(3,  'Masjid',   '3', 'Masjid Besar',              'Masjid tingkat kecamatan sebagai pusat dakwah dan pembinaan takmir di wilayah kecamatan.', 'info',      '#7B1FA2', 3),
(4,  'Masjid',   '4', 'Masjid Jami',               'Masjid di pusat pemukiman kelurahan/desa yang menyelenggarakan shalat Jumat dan pembinaan jamaah.', 'emerald',   '#00897B', 4),
(5,  'Masjid',   '5', 'Masjid Bersejarah',         'Masjid di kawasan peninggalan sejarah yang memiliki nilai historis dan budaya bagi masyarakat.', 'warning',   '#C8941A', 5),
(6,  'Masjid',   '6', 'Masjid di Tempat Publik',   'Masjid di kawasan publik seperti perkantoran, bandara, terminal, kampus, rumah sakit, atau pusat niaga.', 'secondary', '#546E7A', 6),
(7,  'Mushalla', '1', 'Mushalla Perumahan',        'Mushalla atau langgar di lingkungan pemukiman warga / komplek perumahan.', 'gold',      '#F59E0B', 1),
(8,  'Mushalla', '2', 'Mushalla Perkantoran',      'Mushalla di lingkungan instansi, BUMN, atau perkantoran swasta.', 'dark',      '#E11D48', 2),
(9,  'Mushalla', '3', 'Mushalla Pendidikan',       'Mushalla di lingkungan sekolah, madrasah, pondok pesantren, atau perguruan tinggi.', 'info',      '#0EA5E9', 3),
(10, 'Mushalla', '4', 'Mushalla di Tempat Publik', 'Mushalla di area pelayanan publik seperti pasar, rumah sakit, pelabuhan, bandara, atau taman wisata.', 'secondary', '#64748B', 4),
(11, 'Masjid',   '7', 'Masjid Sekitar Permukiman', 'Masjid yang berada di lingkungan atau sekitar permukiman warga.', 'emerald', '#00897B', 7);

-- 8. Master Status Tanah
INSERT INTO `status_tanah` (`id`, `nama`, `keterangan`) VALUES
(1, 'Wakaf',                    'Tanah berstatus wakaf dengan Akta Ikrar Wakaf (AIW) atau Sertifikat Tanah Wakaf.'),
(2, 'SHM',                      'Sertifikat Hak Milik atas nama Yayasan / Pengurus Masjid.'),
(3, 'Girik / SKT',              'Surat Keterangan Tanah / Girik / Hak Adat yang diakui kelurahan/desa.'),
(4, 'Hak Guna Bangunan (HGB)',  'Tanah dengan status Hak Guna Bangunan.'),
(5, 'Tanah Instansi / Fasum',   'Aset tanah fasilitas umum / instansi publik yang diperuntukkan bagi rumah ibadah.'),
(6, 'Lainnya',                  'Status penguasaan tanah lainnya (hibah dalam proses, pinjam pakai, dll).');

-- 9. Master Fasilitas (16 Item dengan Ikon Font Awesome 6)
INSERT INTO `fasilitas` (`id`, `nama`, `ikon`, `kategori`, `urutan`) VALUES
(1,  'Tempat Parkir',               'fa-solid fa-square-parking',  'Sarana Umum',     1),
(2,  'Perpustakaan',                'fa-solid fa-book-open',       'Pendidikan',      2),
(3,  'TPQ / TPA',                   'fa-solid fa-mosque',          'Pendidikan',      3),
(4,  'AC / Pendingin Ruangan',      'fa-solid fa-snowflake',       'Kenyamanan',      4),
(5,  'Kipas Angin',                 'fa-solid fa-fan',             'Kenyamanan',      5),
(6,  'Sound System & Multimedia',   'fa-solid fa-volume-high',     'Teknis',          6),
(7,  'Tempat Wudhu Terpisah',       'fa-solid fa-faucet-drip',     'Sanitasi',        7),
(8,  'Akses Difabel / Ramp',        'fa-solid fa-wheelchair',      'Aksesibilitas',   8),
(9,  'Kamar Mandi / WC',            'fa-solid fa-restroom',        'Sanitasi',        9),
(10, 'Gudang Perlengkapan',         'fa-solid fa-warehouse',       'Sarana Umum',     10),
(11, 'Ruang Sekretariat Takmir',    'fa-solid fa-building-user',   'Manajemen',       11),
(12, 'Genset / Panel Surya',        'fa-solid fa-bolt',            'Teknis',          12),
(13, 'Akses Wi-Fi / Internet',      'fa-solid fa-wifi',            'Teknis',          13),
(14, 'Ambulans / Mobil Jenazah',    'fa-solid fa-truck-medical',   'Sosial',          14),
(15, 'Ruang Kesehatan / Klinik',    'fa-solid fa-kit-medical',     'Sosial',          15),
(16, 'Koperasi / Ekonomi Umat',     'fa-solid fa-store',           'Ekonomi Umat',    16);

-- 10. Pengaturan Fitur Awal (Portal Publik Pendaftaran OFF secara default)
INSERT INTO `feature_settings` (`role_slug`, `feature_key`, `is_enabled`) VALUES
('public', 'public_pendaftaran_masjid', 0);

-- 11. FAQ Umum PW DMI Prov Kalteng
INSERT INTO `faq` (`pertanyaan`, `jawaban`, `urutan`) VALUES
('Apa itu Portal PW DMI Prov Kalteng?', 'Portal resmi Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah (PW DMI Prov Kalteng) yang menghimpun direktori Masjid & Mushalla, data SDM pengurus/marbot, program unggulan DMI, serta layanan pengelolaan berjenjang untuk 14 Kabupaten/Kota.', 1),
('Bagaimana cara mendaftarkan Masjid/Mushalla atau mendapatkan akun Admin Masjid?', 'Pengurus Masjid/Mushalla dapat menghubungi PD DMI Kabupaten/Kota setempat. Setelah data Masjid/Mushalla didaftarkan oleh PD DMI Kab/Kota atau Admin Prov. (PW DMI), PD DMI Kab/Kota akan mengirimkan tautan dan instruksi khusus untuk pembuatan akun Pengurus Masjid.', 2),
('Bagaimana Admin Masjid mengelola data kaum/marbot dan pengurus?', 'Admin Masjid dapat login ke Panel Admin lalu membuka menu Pengurus & Marbot. Tersedia fitur tambah/edit/hapus per orang lengkap dengan foto, jabatan/peran kustom, serta fitur Unduh Template dan Impor Excel/CSV.', 3),
('Apakah data sensitif masjid seperti nomor rekening dan NIK aman?', 'Ya. Nomor rekening, dokumen SK/sertifikat, serta NIK pengurus disimpan terpisah dengan pembatasan hak akses ketat (hanya Admin Prov. PW DMI Prov Kalteng dan Admin Masjid pemilik yang dapat melihatnya; data publik disamarkan).', 4),
('Di mana alamat Sekretariat PW DMI Prov Kalteng?', 'Sekretariat PW DMI Prov Kalteng beralamat di Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya, Kalimantan Tengah 73111. Telepon: 0536 123456, Email: kalteng@dmikalteng.com.', 5);

-- Catatan: Tabel operasional (rumah_ibadah, masjid_sensitif, sdm_masjid, kas_transaksi,
-- kegiatan_masjid, pengajuan, pengumuman, berita, artikel, program_dmi, pesan_kontak, audit_log)
-- sengaja dikosongkan agar Admin Kab/Kota & Admin Prov. (PW DMI) mengisi data asli.

SET FOREIGN_KEY_CHECKS = 1;