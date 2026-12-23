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
  `jabatan` ENUM('Ketua Takmir','Sekretaris','Bendahara','Pengurus','Imam Tetap','Imam Pengganti','Khatib','Muadzin','Marbot / Kaum','Guru Mengaji / TPQ','Remaja Masjid') NOT NULL DEFAULT 'Pengurus',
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
-- 14. Tabel Jadwal Kegiatan, Khutbah & Layanan Sosial Masjid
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
  `kategori` VARCHAR(80) NOT NULL DEFAULT 'Bantuan Dana / Hibah',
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
  `status` ENUM('diajukan','verifikasi_kabkota','diteruskan_provinsi','verifikasi','disetujui','dicairkan','selesai','ditolak_kabkota','ditolak') NOT NULL DEFAULT 'diajukan',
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
  KEY `idx_artikel_pub` (`is_published`, `is_featured`, `published_at`),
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

-- 5. Roles (3 Level Ketat)
INSERT INTO `roles` (`id`, `slug`, `nama`, `deskripsi`) VALUES
(1, 'super_admin',   'Super Admin (PW DMI Prov Kalteng)', 'Akses penuh lintas 14 Kab/Kota: master data, verifikasi final, SDM, pengajuan & bantuan, pengumuman, program DMI, user, dan audit log.'),
(2, 'admin_kabkota', 'Admin Kab/Kota (PD DMI)',            'Mode terbatas wilayah 1 Kab/Kota: dashboard & rekap statistik agregat, pengumuman daerah ke DKM, tanpa akses PII & data sensitif masjid.'),
(3, 'admin_masjid',  'Admin Masjid (DKM / Takmir)',        'Akses penuh terisolasi pada 1 Masjid/Mushalla sendiri: profil, data sensitif, SDM/kaum/marbot, buku kas, jadwal kegiatan, pengajuan & LPJ.');

-- 6. Users (Default password semua akun demo: DmiKalteng2026!)
INSERT INTO `users` (`id`, `role_id`, `kabupaten_kota_id`, `kecamatan_id`, `rumah_ibadah_id`, `nama_lengkap`, `username`, `email`, `password_hash`, `no_hp`, `jabatan`, `is_active`) VALUES
(1, 1, NULL, NULL, NULL, 'H. Ahmad Fauzi, M.Ag',       'superadmin',      'superadmin@dmikalteng.com',      '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', '0536 123456',  'Sekretariat PW DMI Prov Kalteng', 1),
(2, 2, 1,    NULL, NULL, 'Dra. Hj. Siti Rahmah',       'pd_palangkaraya', 'pd.palangkaraya@dmikalteng.com', '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', '081251002001', 'Pengurus PD DMI Kota Palangka Raya', 1),
(3, 2, 2,    NULL, NULL, 'H. Syamsudin Noor, S.Ag',    'pd_kapuas',       'pd.kapuas@dmikalteng.com',       '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', '081251002002', 'Pengurus PD DMI Kabupaten Kapuas', 1),
(4, 3, 1,    1,    1,    'H. Muhammad Iqbal, S.Pd.I',  'dkm_darussalam',  'dkm.darussalam@dmikalteng.com',  '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', '081251003001', 'Admin Takmir Masjid Raya Darussalam', 1),
(5, 3, 1,    1,    4,    'H. Rusdiansyah, S.Pd.I',     'dkm_alfalah',     'dkm.alfalah@dmikalteng.com',     '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', '081349012233', 'Admin Takmir Masjid Besar Al-Falah Jekan Raya', 1),
(6, 3, 2,    6,    12,   'Abdul Rahman, S.H.I',        'dkm_almukarram',  'dkm.almukarram@dmikalteng.com',  '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW', '081251003003', 'Admin Takmir Masjid Agung Al-Mukarram Kapuas', 1);

-- 7. Tipologi Masjid (6) & Mushalla (4)
INSERT INTO `tipologi` (`id`, `jenis`, `kode_dmi`, `nama`, `deskripsi`, `badge_color`, `warna`, `urutan`) VALUES
(1,  'Masjid',   '1', 'Masjid Raya',              'Masjid tingkat provinsi di ibu kota provinsi sebagai pusat syiar dan pembinaan umat Islam Kalimantan Tengah.', 'success',   '#0B6E4F', 1),
(2,  'Masjid',   '2', 'Masjid Agung',             'Masjid tingkat kabupaten/kota di pusat pemerintahan daerah sebagai pusat kegiatan keagamaan kabupaten/kota.', 'primary',   '#1565C0', 2),
(3,  'Masjid',   '3', 'Masjid Besar',             'Masjid tingkat kecamatan sebagai pusat dakwah dan pembinaan takmir di wilayah kecamatan.', 'info',      '#7B1FA2', 3),
(4,  'Masjid',   '4', 'Masjid Jami',              'Masjid di pusat pemukiman kelurahan/desa yang menyelenggarakan shalat Jumat dan pembinaan jamaah.', 'emerald',   '#00897B', 4),
(5,  'Masjid',   '5', 'Masjid Bersejarah',        'Masjid di kawasan peninggalan sejarah yang memiliki nilai historis dan budaya bagi masyarakat.', 'warning',   '#C8941A', 5),
(6,  'Masjid',   '6', 'Masjid di Tempat Publik',  'Masjid di kawasan publik seperti perkantoran, bandara, terminal, kampus, rumah sakit, atau pusat niaga.', 'secondary', '#546E7A', 6),
(7,  'Mushalla', '1', 'Mushalla Perumahan',       'Mushalla atau langgar di lingkungan pemukiman warga / komplek perumahan.', 'gold',      '#F59E0B', 1),
(8,  'Mushalla', '2', 'Mushalla Perkantoran',     'Mushalla di lingkungan instansi, BUMN, atau perkantoran swasta.', 'dark',      '#E11D48', 2),
(9,  'Mushalla', '3', 'Mushalla Pendidikan',      'Mushalla di lingkungan sekolah, madrasah, pondok pesantren, atau perguruan tinggi.', 'info',      '#0EA5E9', 3),
(10, 'Mushalla', '4', 'Mushalla di Tempat Publik','Mushalla di area pelayanan publik seperti pasar, rumah sakit, pelabuhan, bandara, atau taman wisata.', 'secondary', '#64748B', 4);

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

-- 10. Seed 30 Data Masjid & Mushalla Tersebar di Seluruh 14 Kab/Kota Kalimantan Tengah
INSERT INTO `rumah_ibadah` (
  `id`, `kode_registrasi`, `slug`, `jenis`, `tipologi_id`, `nama`, `tahun_berdiri`, `alamat`, `rt_rw`, `kode_pos`, `akses_sungai_das`,
  `kabupaten_kota_id`, `kecamatan_id`, `kelurahan_id`, `latitude`, `longitude`,
  `luas_tanah`, `luas_bangunan`, `kondisi_fisik`, `status_tanah_id`, `no_sertifikat_tanah`, `daya_tampung`,
  `jumlah_pengurus`, `jumlah_imam`, `jumlah_khatib`, `jumlah_muadzin`, `jumlah_marbot`, `jumlah_remaja_masjid`,
  `nama_ketua_takmir`, `no_telp`, `email`, `website`, `media_sosial`, `sejarah_singkat`, `kegiatan_rutin`,
  `foto_utama`, `tampilkan_kas_publik`, `is_unggulan`, `status_verifikasi`, `catatan_verifikasi`, `verified_by`, `verified_at`, `created_by`
) VALUES
(1, 'DMI-62.71-0001', 'masjid-raya-darussalam-palangka-raya', 'Masjid', 1, 'Masjid Raya Darussalam Palangka Raya', 1984,
 'Jl. G. Obos No. 12, Kompleks Islamic Center Kalimantan Tengah', '002/004', '73111', 'DAS Kahayan (Akses Jalan Provinsi)',
 1, 1, 2, -2.2332000, 113.8901000,
 42000.00, 12500.00, 'Layak', 5, 'BPN-6271-1984-001', 10000,
 45, 6, 18, 8, 6, 65,
 'Prof. Dr. H. Khairil Anwar, M.Ag', '0536-3221456', 'sekretariat@masjidrayadarussalam-kalteng.or.id', 'https://darussalam-kalteng.or.id', '@masjidrayadarussalam_pky',
 'Masjid Raya Darussalam merupakan masjid kebanggaan masyarakat Kalimantan Tengah di Kompleks Islamic Center dengan perpaduan arsitektur modern Islam dan ornamen khas Dayak Talawang.',
 'Shalat 5 Waktu Berjamaah, Shalat Jumat, Kajian Subuh Ahad, Majelis Taklim Ibu-ibu, TPQ/Tahfidz Quran, Layanan ZIS & Kurban, Peringatan Hari Besar Islam.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 1, 1, 'disetujui', 'Data terverifikasi lengkap oleh PW DMI Prov Kalteng.', 1, '2026-01-10 09:15:00', 4),

(2, 'DMI-62.71-0002', 'masjid-agung-kubah-kecubung-darurrahman', 'Masjid', 2, 'Masjid Agung Kubah Kecubung Darurrahman', 2023,
 'Jl. RTA Milono Km. 4,5', '004/002', '73111', 'DAS Kahayan',
 1, 2, 7, -2.2478000, 113.9187000,
 35000.00, 8200.00, 'Layak', 5, 'BPN-6271-2023-088', 8000,
 38, 5, 14, 6, 5, 50,
 'H. Fairid Naparin, S.E.', '0536-3245890', 'kubahkecubung@dmikalteng.com', NULL, '@kubahkecubung_pky',
 'Ikon religi terbaru Kota Palangka Raya yang terinspirasi dari batu kecubung khas Kalimantan Tengah dengan delapan menara megah serta ruang publik ramah keluarga.',
 'Shalat 5 Waktu & Jumat, Kajian Tafsir Pekanan, Festival Seni Islami, Pemberdayaan Ekonomi Syariah & UMKM Masjid.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 1, 1, 'disetujui', 'Data terverifikasi oleh PW DMI Prov Kalteng.', 1, '2026-01-12 10:30:00', 1),

(3, 'DMI-62.71-0003', 'masjid-bersejarah-nurul-islam-palangka-raya', 'Masjid', 5, 'Masjid Bersejarah Nurul Islam Palangka Raya', 1967,
 'Jl. Ahmad Yani No. 25, Pusat Kota Lama', '001/001', '73111', 'Tepi DAS Kahayan',
 1, 2, 5, -2.2095000, 113.9358000,
 5400.00, 2800.00, 'Layak', 1, 'AIW-6271-1967-003', 2500,
 24, 4, 10, 5, 3, 30,
 'H. Zainal Arifin', '0536-3221902', 'nurulislam.pky@gmail.com', NULL, NULL,
 'Salah satu masjid tertua dan bersejarah di Kota Palangka Raya yang berdiri sejak 1967 dan menjadi saksi perkembangan syiar Islam di ibu kota Provinsi Kalimantan Tengah.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Kitab Kuning, Pembinaan Mualaf, Santunan Anak Yatim.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 1, 1, 'disetujui', 'Data sejarah dan wakaf terverifikasi.', 1, '2026-01-14 14:20:00', 1),

(4, 'DMI-62.71-0004', 'masjid-besar-al-falah-jekan-raya', 'Masjid', 3, 'Masjid Besar Al-Falah Jekan Raya', 1995,
 'Jl. Tjilik Riwut Km. 2,5', '003/005', '73112', 'DAS Kahayan (Jalan Lintas Tengah)',
 1, 1, 1, -2.1986000, 113.8964000,
 3200.00, 1650.00, 'Renovasi Ringan', 1, 'AIW-6271-1995-019', 1800,
 22, 3, 8, 4, 3, 35,
 'H. Rusdiansyah, S.Pd.I', '081349012233', 'masjidalfalah.jekan@gmail.com', NULL, '@masjidalfalah_jekan',
 'Masjid Besar Kecamatan Jekan Raya yang aktif melayani jamaah kawasan Jl. Tjilik Riwut dan menjadi pusat pembinaan remaja masjid serta TPQ unggulan.',
 'Shalat 5 Waktu, TPQ Sore, Tahsin Dewasa, Pengajian Rutin Malam Jumat, Bank Sampah Syariah.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 1, 1, 'disetujui', 'Data terverifikasi oleh PW DMI Prov Kalteng.', 1, '2026-01-15 08:45:00', 5),

(5, 'DMI-62.71-0005', 'masjid-jami-al-muhajirin-bukit-tunggal', 'Masjid', 4, 'Masjid Jami Al-Muhajirin Bukit Tunggal', 2002,
 'Jl. Rajawali VII No. 18, Perumnas Bukit Tunggal', '005/008', '73112', 'Akses Jalan Kota',
 1, 1, 3, -2.1862000, 113.8698000,
 1850.00, 980.00, 'Layak', 1, 'AIW-6271-2002-041', 1100,
 18, 3, 6, 4, 2, 28,
 'H. Supriyanto', '085249112200', 'almuhajirin.bt@gmail.com', NULL, NULL,
 'Masjid Jami yang dibangun secara swadaya oleh warga Perumnas Bukit Tunggal dan kini menjadi pusat kegiatan sosial keagamaan di Kelurahan Bukit Tunggal.',
 'Shalat 5 Waktu, Kajian Ba''da Maghrib, TPQ Al-Muhajirin, Layanan Mobil Jenazah Gratis Warga.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 1, 0, 'disetujui', 'Data lengkap dan terverifikasi.', 1, '2026-01-16 11:00:00', 1),

(6, 'DMI-62.71-0006', 'masjid-jami-darul-amanah-petuk-katimpun', 'Masjid', 4, 'Masjid Jami Darul Amanah Petuk Katimpun', 2008,
 'Jl. Tjilik Riwut Km. 10, Kelurahan Petuk Katimpun', '002/003', '73112', 'DAS Rungan (Jalur Lintas Barat)',
 1, 1, 4, -2.1448000, 113.8352000,
 2100.00, 860.00, 'Layak', 1, 'AIW-6271-2008-072', 850,
 15, 2, 5, 3, 2, 20,
 'Ust. Abdul Hamid', '081349887766', NULL, NULL, NULL,
 'Masjid Jami di jalur lintas barat Kota Palangka Raya yang juga sering disinggahi musafir dari arah Katingan dan Sampit.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Ibu-ibu Majelis Taklim, Taman Pendidikan Al-Quran.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-17 09:30:00', 1),

(7, 'DMI-62.71-0007', 'mushalla-al-ikhlas-komplek-menteng-permai', 'Mushalla', 7, 'Mushalla Al-Ikhlas Komplek Menteng Permai', 2012,
 'Jl. Yos Sudarso IV Gang Melati No. 7', '006/002', '73111', 'Akses Jalan Perumahan',
 1, 1, 2, -2.2218000, 113.8975000,
 420.00, 260.00, 'Layak', 1, 'AIW-6271-2012-109', 220,
 10, 2, 0, 3, 1, 14,
 'Bpk. H. Mulyadi', '082155667788', NULL, NULL, NULL,
 'Mushalla lingkungan yang bersih dan sejuk di kawasan perumahan Menteng dengan kegiatan mengaji anak-anak setiap sore.',
 'Shalat 5 Waktu Berjamaah, TPQ Sore, Yasinan Malam Jumat, Pengajian Bulanan.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Data lengkap.', 1, '2026-01-18 13:10:00', 1),

(8, 'DMI-62.71-0008', 'mushalla-al-mizan-kompleks-perkantoran-palangka', 'Mushalla', 8, 'Mushalla Al-Mizan Kompleks Perkantoran Palangka', 2005,
 'Jl. RTA Milono No. 1, Kelurahan Palangka', '001/001', '73111', 'Akses Jalan Utama Kota',
 1, 1, 1, -2.2102000, 113.9182000,
 650.00, 480.00, 'Layak', 5, 'ASET-INST-KT-001', 400,
 12, 3, 4, 2, 2, 0,
 'Drs. H. Fahrudin', '0536-3221001', 'mushalla.almizan@dmikalteng.com', NULL, NULL,
 'Mushalla perkantoran representatif di lingkungan perkantoran Palangka Raya bagi pegawai dan masyarakat umum.',
 'Shalat Dzuhur & Ashar Berjamaah, Kultum Ramadhan, Kajian Pekanan Pegawai.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-19 10:00:00', 1),

(9, 'DMI-62.71-0009', 'masjid-besar-al-munawwarah-sabangau', 'Masjid', 3, 'Masjid Besar Al-Munawwarah Sabangau', 1998,
 'Jl. Mangku Raya No. 45, Kereng Bangkirai', '003/001', '73113', 'DAS Sabangau (Dekat Dermaga)',
 1, 3, 13, -2.2885000, 113.9082000,
 2800.00, 1200.00, 'Layak', 1, 'AIW-6271-1998-054', 1200,
 20, 3, 7, 4, 2, 25,
 'H. Syahruni', '081250098877', NULL, NULL, NULL,
 'Masjid Besar Kecamatan Sabangau dekat kawasan dermaga wisata Taman Nasional Sebangau.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Ahad Pagi, TPQ Anak Pesisir.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-20 09:00:00', 1),

(10, 'DMI-62.71-0010', 'masjid-besar-nurul-huda-tangkiling', 'Masjid', 3, 'Masjid Besar Nurul Huda Tangkiling', 1991,
 'Jl. Tjilik Riwut Km. 34, Kelurahan Tangkiling', '002/002', '73225', 'DAS Rungan (Jalur Trans Kalimantan)',
 1, 4, 20, -2.0112000, 113.7585000,
 2600.00, 1100.00, 'Renovasi Ringan', 1, 'AIW-6271-1991-012', 950,
 16, 2, 5, 3, 2, 18,
 'H. Mahfudz', '085348221199', NULL, NULL, NULL,
 'Masjid Besar Kecamatan Bukit Batu di kaki kawasan wisata Bukit Tangkiling.',
 'Shalat 5 Waktu, Shalat Jumat, Majelis Taklim, Posko Singgah Musafir Trans Kalimantan.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-21 10:15:00', 1),

(11, 'DMI-62.71-0011', 'mushalla-al-hidayah-rakumpit', 'Mushalla', 9, 'Mushalla Al-Hidayah Rakumpit', 2015,
 'Jl. Trans Rakumpit Km. 68, Kelurahan Petuk Barunai', '001/001', '73226', 'DAS Rungan Hulu (Akses Sungai & Darat)',
 1, 5, 24, -1.8535000, 113.6712000,
 600.00, 240.00, 'Layak', 2, 'SHM-6271-2015-210', 180,
 9, 2, 0, 2, 1, 12,
 'Ust. Ahmad Rifai', '085249771122', NULL, NULL, NULL,
 'Mushalla pembinaan pendidikan agama Islam bagi pelajar dan masyarakat di wilayah utara Kota Palangka Raya.',
 'Shalat Berjamaah, Bimbingan Baca Tulis Al-Quran, Pengajian Remaja.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-22 11:20:00', 1),

(12, 'DMI-62.03-0001', 'masjid-agung-al-mukarram-kuala-kapuas', 'Masjid', 2, 'Masjid Agung Al-Mukarram Kuala Kapuas', 1988,
 'Jl. Tambun Bungai No. 1, Kuala Kapuas', '001/002', '73514', 'DAS Kapuas Murung',
 2, 6, 32, -3.0081000, 114.3845000,
 18500.00, 5600.00, 'Layak', 5, 'BPN-6203-1988-002', 5500,
 34, 5, 12, 6, 4, 42,
 'KH. Nafiah Ibnoor', '0513-21455', 'almukarram.kapuas@gmail.com', NULL, '@almukarram_kapuas',
 'Masjid Agung kebanggaan masyarakat Kabupaten Kapuas dengan arsitektur megah dan menjadi pusat dakwah serta kegiatan MTQ Kabupaten Kapuas.',
 'Shalat 5 Waktu, Kajian Kitab Rutin, Majelis Shalawat, Tahfidz Quran, Layanan Zakat Infaq.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 1, 1, 'disetujui', 'Terverifikasi PW DMI Prov Kalteng.', 1, '2026-01-23 09:00:00', 6),

(13, 'DMI-62.03-0002', 'mushalla-nurul-iman-basarang-jaya', 'Mushalla', 7, 'Mushalla Nurul Iman Basarang Jaya', 2016,
 'Jl. Trans Kalimantan Km. 8, Desa Basarang Jaya', '004/001', '73564', 'DAS Kapuas (Jalur Trans Kalimantan)',
 2, 8, 35, -2.9998000, 114.3185000,
 500.00, 220.00, 'Layak', 1, 'AIW-6203-2016-088', 200,
 8, 2, 0, 2, 1, 10,
 'Bpk. H. Sulaiman', '081348556611', NULL, NULL, NULL,
 'Mushalla aktif di jalur utama Trans Kalimantan wilayah Kecamatan Basarang.',
 'Shalat 5 Waktu, TPQ Anak, Pengajian Mingguan.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-24 10:15:00', 1),

(14, 'DMI-62.02-0001', 'masjid-agung-wahyu-al-hadi-sampit', 'Masjid', 2, 'Masjid Agung Wahyu Al-Hadi Sampit', 2011,
 'Jl. Jenderal Sudirman Km. 3,5, Sampit', '002/003', '74322', 'DAS Mentaya',
 3, 9, 36, -2.5515000, 112.9310000,
 25000.00, 6800.00, 'Layak', 5, 'BPN-6202-2011-005', 6000,
 32, 5, 11, 6, 4, 40,
 'H. Halikinnor, S.H., M.M.', '0531-21890', 'wahyualhadi.sampit@gmail.com', NULL, NULL,
 'Masjid Agung Islamic Center Kabupaten Kotawaringin Timur di Kota Sampit yang menjadi ikon syiar Islam di wilayah barat daya Kalteng.',
 'Shalat 5 Waktu, Kajian Rutin, Pelatihan Manasik Haji, TPQ & Rumah Tahfidz.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 1, 'disetujui', 'Terverifikasi.', 1, '2026-01-25 14:00:00', 1),

(15, 'DMI-62.02-0002', 'masjid-al-falah-pasar-baamang-sampit', 'Masjid', 6, 'Masjid Al-Falah Pasar Baamang Sampit', 2000,
 'Jl. Tjilik Riwut No. 88, Baamang Tengah', '005/002', '74312', 'DAS Mentaya',
 3, 10, 38, -2.5172000, 112.9565000,
 1500.00, 920.00, 'Layak', 1, 'AIW-6202-2000-031', 900,
 16, 2, 6, 3, 2, 15,
 'H. Muhammad Yusuf', '081251223344', NULL, NULL, NULL,
 'Masjid di kawasan niaga dan pasar Baamang yang ramai dimanfaatkan pedagang dan warga sekitar.',
 'Shalat 5 Waktu, Shalat Jumat, Infaq Jumat Berkah.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-26 09:30:00', 1),

(16, 'DMI-62.01-0001', 'masjid-bersejarah-kyai-gede-kotawaringin-lama', 'Masjid', 5, 'Masjid Bersejarah Kyai Gede Kotawaringin Lama', 1632,
 'Jl. Kyai Gede No. 1, Kelurahan Kotawaringin Hulu', '001/001', '74161', 'Tepi DAS Lamandau',
 4, 14, 44, -2.4812000, 111.4418000,
 4800.00, 950.00, 'Layak', 1, 'CAGAR-BUDAYA-KT-001', 800,
 20, 3, 6, 4, 3, 22,
 'Gusti Muhammad Noor', '081349001632', 'kyaigede.kobar@gmail.com', NULL, NULL,
 'Masjid kayu ulin tertua di Kalimantan Tengah yang didirikan tahun 1632 Masehi pada masa Kesultanan Kotawaringin dan ditetapkan sebagai Cagar Budaya Nasional.',
 'Shalat 5 Waktu, Shalat Jumat, Wisata Religi & Edukasi Sejarah Islam Kalimantan, Haul Kyai Gede.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 1, 'disetujui', 'Terverifikasi cagar budaya.', 1, '2026-01-27 10:00:00', 1),

(17, 'DMI-62.01-0002', 'masjid-agung-riyadlush-shalihin-pangkalan-bun', 'Masjid', 2, 'Masjid Agung Riyadlush Shalihin Pangkalan Bun', 1996,
 'Jl. Pangeran Antasari No. 14, Sidorejo, Pangkalan Bun', '003/001', '74112', 'DAS Arut',
 4, 12, 41, -2.6819000, 111.6305000,
 14200.00, 4400.00, 'Layak', 5, 'BPN-6201-1996-011', 4500,
 28, 4, 10, 5, 4, 34,
 'H. Abdul Wahid', '0532-22119', NULL, NULL, NULL,
 'Masjid Agung Kabupaten Kotawaringin Barat yang strategis di jantung Kota Pangkalan Bun.',
 'Shalat 5 Waktu, Kajian Subuh, Majelis Taklim, Klinik Kesehatan Umat.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-28 08:45:00', 1),

(18, 'DMI-62.04-0001', 'masjid-agung-baiturrahman-buntok', 'Masjid', 2, 'Masjid Agung Baiturrahman Buntok', 1986,
 'Jl. Panglima Batur No. 10, Buntok Kota', '002/002', '73711', 'DAS Barito',
 5, 15, 45, -1.7248000, 114.8352000,
 11000.00, 3600.00, 'Layak', 1, 'AIW-6204-1986-004', 3500,
 25, 4, 9, 5, 3, 28,
 'H. Ahmad Suriadi', '0525-21334', NULL, NULL, NULL,
 'Masjid Agung kebanggaan masyarakat Barito Selatan di pusat Kota Buntok.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Ahad, TPQ Baiturrahman.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-29 09:20:00', 1),

(19, 'DMI-62.05-0001', 'masjid-raya-shiratal-mustaqim-muara-teweh', 'Masjid', 2, 'Masjid Raya Shiratal Mustaqim Muara Teweh', 2014,
 'Jl. Pramuka No. 2, Melayu, Muara Teweh', '001/003', '73811', 'Tepi DAS Barito',
 6, 17, 48, -0.9502000, 114.8935000,
 16800.00, 5200.00, 'Layak', 5, 'BPN-6205-2014-009', 5000,
 30, 4, 10, 5, 4, 36,
 'H. Nadalsyah', '0519-21678', NULL, NULL, NULL,
 'Masjid megah di pusat Islamic Center Kabupaten Barito Utara tepi Sungai Barito.',
 'Shalat 5 Waktu, Kajian Pekanan, Pendidikan Tahfidz, Kegiatan PHBI Kabupaten.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-01-30 11:00:00', 1),

(20, 'DMI-62.13-0001', 'masjid-agung-ar-rahman-tamiang-layang', 'Masjid', 2, 'Masjid Agung Ar-Rahman Tamiang Layang', 2006,
 'Jl. A. Yani Km. 1, Tamiang Layang', '002/001', '73611', 'DAS Barito Timur',
 7, 19, 51, -2.1168000, 115.1724000,
 9500.00, 2900.00, 'Layak', 5, 'BPN-6213-2006-003', 2800,
 22, 3, 8, 4, 3, 24,
 'H. Muhammad Ali', '0526-2091234', NULL, NULL, NULL,
 'Masjid Agung Kabupaten Barito Timur yang melayani jamaah sekitar ibu kota Tamiang Layang.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Rutin, TPQ Ar-Rahman.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-01 09:00:00', 1),

(21, 'DMI-62.11-0001', 'masjid-agung-ar-raudhah-pulang-pisau', 'Masjid', 2, 'Masjid Agung Ar-Raudhah Pulang Pisau', 2015,
 'Jl. Trans Kalimantan, Kelurahan Pulang Pisau', '001/004', '74811', 'DAS Kahayan Hilir',
 8, 21, 53, -2.7472000, 114.2715000,
 20000.00, 4800.00, 'Layak', 5, 'BPN-6211-2015-007', 4200,
 26, 4, 9, 4, 3, 30,
 'H. Ahmad Fadli Rahman', '0513-61222', NULL, NULL, NULL,
 'Masjid Agung ikon Kabupaten Pulang Pisau di jalur Trans Kalimantan dengan halaman luas dan asri.',
 'Shalat 5 Waktu, Kajian Rutin, Rest Area Religi Musafir, Santunan Sosial.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-02 10:15:00', 1),

(22, 'DMI-62.06-0001', 'masjid-agung-al-ghufron-kasongan', 'Masjid', 2, 'Masjid Agung Al-Ghufron Kasongan', 2009,
 'Jl. Tjilik Riwut Km. 2, Kasongan Lama', '003/002', '74411', 'DAS Katingan',
 9, 23, 56, -1.8952000, 113.4292000,
 12500.00, 3400.00, 'Layak', 5, 'BPN-6206-2009-014', 3000,
 21, 3, 7, 4, 3, 26,
 'H. Sakariyas', '0536-4041234', NULL, NULL, NULL,
 'Masjid Agung Kabupaten Katingan di jalur lintas Kasongan - Palangka Raya.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Ahad, TPQ Al-Ghufron.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-03 08:30:00', 1),

(23, 'DMI-62.07-0001', 'masjid-agung-nurul-yaqin-kuala-pembuang', 'Masjid', 2, 'Masjid Agung Nurul Yaqin Kuala Pembuang', 2007,
 'Jl. Ahmad Yani No. 12, Kuala Pembuang I', '001/001', '74211', 'DAS Seruyan Pesisir',
 10, 25, 59, -3.3848000, 112.5552000,
 10200.00, 3100.00, 'Layak', 5, 'BPN-6207-2007-006', 2800,
 20, 3, 7, 4, 2, 22,
 'H. Yulhaidir', '0538-21102', NULL, NULL, NULL,
 'Masjid Agung Kabupaten Seruyan yang menghadap kawasan pesisir Sungai Seruyan.',
 'Shalat 5 Waktu, Shalat Jumat, Kajian Mingguan, TPQ.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-04 09:40:00', 1),

(24, 'DMI-62.10-0001', 'masjid-agung-darun-najah-kuala-kurun', 'Masjid', 2, 'Masjid Agung Darun Najah Kuala Kurun', 2008,
 'Jl. Letjen Soeprapto No. 8, Kuala Kurun', '002/001', '74511', 'DAS Kahayan Hulu',
 11, 27, 62, -1.1055000, 113.8628000,
 8600.00, 2400.00, 'Renovasi Ringan', 1, 'AIW-6210-2008-009', 2000,
 18, 3, 6, 3, 2, 19,
 'H. Fahmi Rizal', '0537-31209', NULL, NULL, NULL,
 'Masjid Agung Kabupaten Gunung Mas yang menjadi pusat pembinaan umat Islam di Kuala Kurun.',
 'Shalat 5 Waktu, Shalat Jumat, Majelis Taklim, TPQ Darun Najah.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-05 10:10:00', 1),

(25, 'DMI-62.12-0001', 'masjid-agung-al-istiqlal-puruk-cahu', 'Masjid', 2, 'Masjid Agung Al-Istiqlal Puruk Cahu', 2010,
 'Jl. Jenderal Sudirman No. 5, Puruk Cahu', '001/002', '73911', 'DAS Barito Hulu',
 12, 29, 66, -0.6345000, 114.5738000,
 13400.00, 3900.00, 'Layak', 5, 'BPN-6212-2010-003', 3200,
 24, 4, 8, 4, 3, 25,
 'H. Perdie M. Yoseph', '0528-31445', NULL, NULL, NULL,
 'Masjid Agung Kabupaten Murung Raya dengan arsitektur menawan di wilayah hulu Sungai Barito.',
 'Shalat 5 Waktu, Shalat Jumat, Kajian Rutin, TPQ.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-06 08:50:00', 1),

(26, 'DMI-62.09-0001', 'masjid-agung-baiturrahman-nanga-bulik', 'Masjid', 2, 'Masjid Agung Baiturrahman Nanga Bulik', 2009,
 'Jl. Bukit Hibul Timur, Nanga Bulik', '002/003', '74662', 'DAS Lamandau',
 13, 31, 68, -2.1755000, 111.4665000,
 11800.00, 3300.00, 'Layak', 5, 'BPN-6209-2009-002', 2900,
 21, 3, 7, 4, 2, 20,
 'H. Hendra Lesmana', '0532-2071001', NULL, NULL, NULL,
 'Masjid Agung Kabupaten Lamandau di kawasan Bukit Hibul Nanga Bulik.',
 'Shalat 5 Waktu, Shalat Jumat, Pengajian Bulanan, TPQ.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-07 09:20:00', 1),

(27, 'DMI-62.08-0001', 'masjid-agung-ad-durrun-nafis-sukamara', 'Masjid', 2, 'Masjid Agung Ad-Durrun Nafis Sukamara', 2012,
 'Jl. Tjilik Riwut No. 3, Mendawai, Sukamara', '001/001', '74712', 'DAS Jelai',
 14, 33, 70, -2.7071000, 111.2382000,
 10500.00, 3000.00, 'Layak', 5, 'BPN-6208-2012-004', 2500,
 19, 3, 6, 3, 2, 18,
 'H. Windu Subagio', '0532-26119', NULL, NULL, NULL,
 'Masjid Agung Kabupaten Sukamara yang berdiri megah di Kelurahan Mendawai.',
 'Shalat 5 Waktu, Shalat Jumat, Majelis Taklim, TPQ.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-08 10:00:00', 1),

(28, 'DMI-62.71-0012', 'mushalla-ar-rahmah-bandara-tjilik-riwut', 'Mushalla', 10, 'Mushalla Ar-Rahmah Bandara Tjilik Riwut', 2019,
 'Jl. Adonis Samad, Terminal Penumpang Bandara Tjilik Riwut, Panarung', '001/006', '73111', 'Kawasan Bandara Palangka Raya',
 1, 2, 6, -2.2252000, 113.9428000,
 300.00, 250.00, 'Layak', 5, 'ASET-AP2-PKY-01', 200,
 6, 1, 0, 1, 1, 0,
 'H. Rahmat Hidayat', '0536-3221560', NULL, NULL, NULL,
 'Mushalla bandara modern yang nyaman, ber-AC, dan ramah penyandang disabilitas bagi penumpang penerbangan di Palangka Raya.',
 'Shalat 5 Waktu bagi penumpang dan petugas bandara.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 0, 'disetujui', 'Terverifikasi.', 1, '2026-02-09 11:30:00', 1),

(29, 'DMI-62.71-0013', 'masjid-jami-al-barokah-bukit-tunggal-baru', 'Masjid', 4, 'Masjid Jami Al-Barokah Bukit Tunggal Baru', 2021,
 'Jl. Mahir Mahar Km. 5, Kelurahan Bukit Tunggal', '007/009', '73112', 'Akses Lingkar Luar Palangka Raya',
 1, 1, 3, -2.1725000, 113.8580000,
 1400.00, 620.00, 'Renovasi Ringan', 1, 'AIW-6271-2021-155', 600,
 14, 2, 4, 3, 2, 16,
 'Ust. Muhammad Nasir', '082251009988', NULL, NULL, NULL,
 'Pengajuan registrasi baru Masjid Jami Al-Barokah yang melayani kawasan pemukiman baru sepanjang Jl. Mahir Mahar.',
 'Shalat 5 Waktu, Shalat Jumat, TPQ Sore.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 0, 0, 'menunggu', 'Pengajuan baru menunggu verifikasi final oleh PW DMI Prov Kalteng.', NULL, NULL, 1),

(30, 'DMI-62.71-0014', 'mushalla-baitul-muttaqin-panarung', 'Mushalla', 7, 'Mushalla Baitul Muttaqin Panarung', 2022,
 'Jl. Seth Adji Gang Damai No. 12, Kelurahan Panarung', '003/005', '73111', 'Akses Jalan Kota',
 1, 2, 6, -2.2310000, 113.9285000,
 360.00, 180.00, 'Layak', 1, 'AIW-6271-2022-092', 160,
 8, 2, 0, 2, 1, 10,
 'Bpk. H. Darmawan', '085249334455', NULL, NULL, NULL,
 'Mushalla warga baru yang mengajukan registrasi resmi pada PW DMI Prov Kalteng.',
 'Shalat 5 Waktu, Pengajian Mingguan, TPQ Anak.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 0, 0, 'menunggu', 'Menunggu verifikasi kelengkapan berkas wakaf oleh PW DMI Prov Kalteng.', NULL, NULL, 1);

-- 11. Seed Data Sensitif Masjid (Khusus Super Admin & Admin Masjid pemilik)
INSERT INTO `masjid_sensitif` (`rumah_ibadah_id`, `nama_bank`, `nomor_rekening`, `atas_nama_rekening`, `no_sk_takmir`, `kontak_privat`, `catatan_internal`, `updated_by`) VALUES
(1,  'Bank Kalteng Syariah', '7100-01-004512-50-9', 'Takmir Masjid Raya Darussalam Palangka Raya', 'SK-DMI-KT/014/I/2025', '081251003001 (Bendahara Takmir)', 'Rekening resmi operasional dan penerimaan hibah masjid.', 4),
(4,  'Bank Syariah Indonesia (BSI)', '7204558192', 'DKM Masjid Besar Al-Falah Jekan Raya', 'SK-DMI-PKY/028/III/2025', '081349012233 (Ketua Takmir)', 'Rekening aktif untuk penerimaan donasi dan bantuan rehabilitasi.', 5),
(12, 'Bank Kalteng Syariah', '7200-02-001189-40-1', 'Pengurus Masjid Agung Al-Mukarram Kapuas', 'SK-DMI-KPS/005/II/2025', '081251003003 (Sekretaris DKM)', 'Dokumen SK dan sertifikat wakaf lengkap di sekretariat.', 6);

-- 12. Seed Data SDM & Pengurus / Kaum / Marbot Masjid (Lengkap + Data Diri)
INSERT INTO `sdm_masjid` (`rumah_ibadah_id`, `nama_lengkap`, `jabatan`, `nik`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `no_hp`, `pendidikan`, `sertifikasi`, `masa_bakti`, `alamat`, `is_active`, `created_by`) VALUES
-- Masjid Raya Darussalam (id=1)
(1, 'Prof. Dr. H. Khairil Anwar, M.Ag', 'Ketua Takmir',        '6271031504680001', 'L', 'Banjarmasin',   '1968-04-15', '081251100001', 'S3 Studi Islam',       'Sertifikat Manajemen Masjid DMI', '2024-2029', 'Jl. G. Obos VII No. 14, Menteng, Palangka Raya', 1, 4),
(1, 'H. Muhammad Iqbal, S.Pd.I',        'Sekretaris',          '6271032208820002', 'L', 'Palangka Raya', '1982-08-22', '081251003001', 'S1 Pendidikan Islam',  'Pelatihan Administrasi DKM',      '2024-2029', 'Jl. Menteng XII No. 8, Palangka Raya', 1, 4),
(1, 'Hj. Nurhasanah, S.E.',             'Bendahara',           '6271035006850003', 'P', 'Kuala Kapuas',  '1985-06-10', '081251100003', 'S1 Akuntansi',         'Akuntansi Lembaga Nirlaba',       '2024-2029', 'Jl. Yos Sudarso III No. 21, Palangka Raya', 1, 4),
(1, 'Ust. H. Ahmad Zaini, Lc.',         'Imam Tetap',                '6271031103790004', 'L', 'Martapura',     '1979-03-11', '081251100004', 'S1 Al-Azhar Kairo',    'Hafidz 30 Juz & Imam Rawatib',    '2024-2029', 'Kompleks Islamic Center Jl. G. Obos, Palangka Raya', 1, 4),
(1, 'Dr. H. Abdul Helim, M.Ag',         'Khatib',              '6271030509750005', 'L', 'Sampit',        '1975-09-05', '081251100005', 'S3 Hukum Islam',       'Sertifikat Dai & Khatib PW DMI',  '2024-2029', 'Jl. RTA Milono Km. 3, Palangka Raya', 1, 4),
(1, 'Ahmad Fauzan',                     'Muadzin',             '6271031911940006', 'L', 'Palangka Raya', '1994-11-19', '081251100006', 'S1 Komunikasi Islam',  'Juara MTQ Cabang Adzan',          '2024-2029', 'Jl. G. Obos Induk Gang Damai, Palangka Raya', 1, 4),
(1, 'Bpk. Supardi (Kaum Darussalam)',   'Marbot / Kaum',       '6271030702760007', 'L', 'Pulang Pisau',  '1976-02-07', '085249100007', 'SMA',                  'Pelatihan Marbot & Sanitasi DMI', '2024-2029', 'Rumah Dinas Marbot Kompleks Masjid Raya', 1, 4),
(1, 'Bpk. Rahmatullah',                 'Marbot / Kaum',       '6271031405880008', 'L', 'Katingan',      '1988-05-14', '085249100008', 'SMA',                  'Pelatihan Teknis Sound System',   '2024-2029', 'Jl. G. Obos IX, Menteng, Palangka Raya', 1, 4),
(1, 'Ustadzah Siti Aisyah, S.Pd.I',     'Guru Mengaji / TPQ',  '6271036107900009', 'P', 'Palangka Raya', '1990-07-21', '085249100009', 'S1 PAI',               'Syahadah Metode Tilawati',        '2024-2029', 'Jl. Rajawali V, Bukit Tunggal', 1, 4),
(1, 'Muhammad Aditya Pratama',          'Remaja Masjid',       '6271031201020010', 'L', 'Palangka Raya', '2002-01-12', '085249100010', 'Mahasiswa S1',         'Ketua Remaja Masjid Darussalam',  '2024-2027', 'Jl. Temanggung Tilung, Palangka Raya', 1, 4),
-- Masjid Besar Al-Falah Jekan Raya (id=4)
(4, 'H. Rusdiansyah, S.Pd.I',           'Ketua Takmir',        '6271030908720011', 'L', 'Palangka Raya', '1972-08-09', '081349012233', 'S1 Pendidikan Islam',  'Manajemen Takmir DMI',            '2023-2028', 'Jl. Tjilik Riwut Km. 2,5, Palangka', 1, 5),
(4, 'Ust. Muhammad Ridwan',             'Imam Tetap',                '6271031804840012', 'L', 'Banjarmasin',   '1984-04-18', '081349012234', 'S1 Tafsir Hadits',     'Sertifikat Imam Rawatib',         '2023-2028', 'Jl. Bukit Keminting, Palangka', 1, 5),
(4, 'Bpk. Samsul Hadi',                 'Marbot / Kaum',       '6271032506800013', 'L', 'Kasongan',      '1980-06-25', '081349012235', 'SMP',                  'Kaum / Penjaga Kebersihan Masjid','2023-2028', 'Kompleks Masjid Al-Falah Km. 2,5', 1, 5),
(4, 'Ust. Fahrurrazi',                  'Khatib',              '6271030312780014', 'L', 'Kuala Kapuas',  '1978-12-03', '081349012236', 'S1 Dakwah',            'Dai Terdaftar PW DMI Kalteng',    '2023-2028', 'Jl. Cempaka, Palangka', 1, 5),
-- Masjid Agung Al-Mukarram Kuala Kapuas (id=12)
(12, 'KH. Nafiah Ibnoor',               'Ketua Takmir',        '6203011005620001', 'L', 'Kuala Kapuas',  '1962-05-10', '081251200001', 'Pesantren / S1',       'Tokoh Ulama & Pembina DMI',       '2024-2029', 'Jl. Tambun Bungai, Kuala Kapuas', 1, 6),
(12, 'Abdul Rahman, S.H.I',             'Sekretaris',          '6203011408860002', 'L', 'Kuala Kapuas',  '1986-08-14', '081251003003', 'S1 Syariah',           'Pengelola Data Masjid DMI',       '2024-2029', 'Kelurahan Selat Tengah, Kapuas', 1, 6),
(12, 'Ust. H. Mahyudin',                'Imam Tetap',                '6203012003770003', 'L', 'Kuala Kapuas',  '1977-03-20', '081251200003', 'S1 Ilmu Al-Quran',     'Imam Besar Masjid Agung',         '2024-2029', 'Jl. Pemuda Km. 1, Kuala Kapuas', 1, 6),
(12, 'Bpk. M. Noor (Kaum Al-Mukarram)', 'Marbot / Kaum',       '6203010609810004', 'L', 'Kapuas Hilir',  '1981-09-06', '081251200004', 'SMA',                  'Pelatihan Marbot PD DMI Kapuas',  '2024-2029', 'Kelurahan Selat Hilir, Kapuas', 1, 6),
(1,  'Ust. M. Syarif Hidayatullah',      'Imam Pengganti',      '6271031507870019', 'L', 'Palangka Raya', '1987-07-15', '081251100019', 'S1 Ilmu Al-Quran',     'Imam Rawatib & Badal Masjid Raya','2024-2029', 'Jl. G. Obos VIII, Menteng, Palangka Raya', 1, 4),
(4,  'Ust. H. Nurul Huda, S.Pd.I',       'Imam Pengganti',      '6271032110890020', 'L', 'Palangka Raya', '1989-10-21', '081349012240', 'S1 Pendidikan Islam',  'Sertifikat Imam Badal DMI',       '2023-2028', 'Jl. Tjilik Riwut Km. 3, Palangka', 1, 5),
(12, 'Ust. Ahmad Baihaki',               'Imam Pengganti',      '6203011708900005', 'L', 'Kuala Kapuas',  '1990-08-17', '081251200005', 'Pesantren / S1',       'Imam Badal Masjid Agung Kapuas',  '2024-2029', 'Jl. Pemuda Km. 2, Kuala Kapuas', 1, 6);

-- 13. Seed Buku Kas Digital Masjid (Transparansi Keuangan)
INSERT INTO `kas_transaksi` (`rumah_ibadah_id`, `tanggal`, `jenis`, `kategori`, `nominal`, `keterangan`, `created_by`) VALUES
(1, '2026-11-06', 'pemasukan',   'Infak Shalat Jumat',   14500000.00, 'Penerimaan kotak amal Shalat Jumat pekan ke-1 November 2026', 4),
(1, '2026-11-10', 'pengeluaran', 'Listrik & Utilitas',    4850000.00, 'Pembayaran tagihan listrik PLN & PDAM bulan November 2026', 4),
(1, '2026-11-13', 'pemasukan',   'Infak Shalat Jumat',   15200000.00, 'Penerimaan kotak amal Shalat Jumat pekan ke-2 November 2026', 4),
(1, '2026-11-18', 'pengeluaran', 'Honor Imam & Marbot',   7500000.00, 'Bisyarah bulanan imam rawatib, muadzin, dan kaum/marbot', 4),
(1, '2026-11-25', 'pemasukan',   'Donasi Khusus / ZIS',  12000000.00, 'Donasi jamaah untuk perawatan karpet dan sound system utama', 4),
(1, '2026-12-01', 'pengeluaran', 'Pemeliharaan Sarana',   3600000.00, 'Servis berkala AC ruang utama dan pembersihan kubah', 4),
(4, '2026-11-13', 'pemasukan',   'Infak Shalat Jumat',    3850000.00, 'Kotak amal Jumat Masjid Besar Al-Falah Jekan Raya', 5),
(4, '2026-11-20', 'pengeluaran', 'Operasional & Marbot',  1900000.00, 'Honor marbot dan pembelian perlengkapan kebersihan', 5),
(4, '2026-12-04', 'pemasukan',   'Infak Shalat Jumat',    4100000.00, 'Kotak amal Jumat awal Desember 2026', 5),
(12,'2026-11-27', 'pemasukan',   'Infak Shalat Jumat',    8900000.00, 'Penerimaan kotak amal Jumat Masjid Agung Al-Mukarram', 6);

-- 14. Seed Jadwal Kegiatan, Khutbah & Layanan Sosial Masjid
INSERT INTO `kegiatan_masjid` (`rumah_ibadah_id`, `judul`, `kategori`, `tanggal`, `waktu`, `penceramah`, `lokasi`, `keterangan`, `is_published`, `created_by`) VALUES
(1,  'Khutbah Jumat: Memakmurkan Masjid di Era Digital', 'Jadwal Jumat',   '2026-12-25', '11:45 - 12:45 WIB', 'Dr. H. Abdul Helim, M.Ag',       'Ruang Utama Masjid Raya Darussalam', 'Imam: Ust. H. Ahmad Zaini, Lc. Tersedia siaran langsung kanal YouTube masjid.', 1, 4),
(1,  'Kajian Subuh Ahad: Tafsir Surah Al-Baqarah',       'Kajian Rutin',   '2026-12-27', '05:00 - 06:15 WIB', 'Prof. Dr. H. Khairil Anwar, M.Ag','Ruang Utama Masjid Raya Darussalam', 'Terbuka untuk umum, disediakan sarapan pagi bersama jamaah.', 1, 4),
(1,  'Bakti Sosial & Layanan Ambulans Umat',             'Layanan Sosial', '2026-12-30', '08:00 - 12:00 WIB', 'Tim Sosial DKM Darussalam',      'Halaman Islamic Center Jl. G. Obos', 'Pemeriksaan kesehatan gratis dan santunan paket sembako dhuafa.', 1, 4),
(4,  'Khutbah Jumat & Jumat Berkah Al-Falah',            'Jadwal Jumat',   '2026-12-25', '11:45 - 12:45 WIB', 'Ust. Fahrurrazi',                'Masjid Besar Al-Falah Jekan Raya',   'Pembagian 250 nasi kotak gratis seusai shalat Jumat.', 1, 5),
(4,  'Tahsin & Bimbingan Baca Al-Quran Dewasa',          'Kajian Rutin',   '2026-12-28', '18:30 - 19:30 WIB', 'Ust. Muhammad Ridwan',           'Serambi Utara Masjid Al-Falah',      'Kegiatan rutin setiap Senin dan Kamis malam ba''da Maghrib.', 1, 5),
(12, 'Majelis Shalawat & Pengajian Kitab Kuning',        'Kajian Rutin',   '2026-12-26', '19:30 - 21:00 WIB', 'KH. Nafiah Ibnoor',              'Masjid Agung Al-Mukarram Kapuas',    'Pengajian rutin malam Ahad bersama jamaah se-Kuala Kapuas.', 1, 6);

-- 15. Seed Relasi Fasilitas Rumah Ibadah
INSERT INTO `rumah_ibadah_fasilitas` (`rumah_ibadah_id`, `fasilitas_id`) VALUES
(1,1),(1,2),(1,3),(1,4),(1,6),(1,7),(1,8),(1,9),(1,10),(1,11),(1,12),(1,13),(1,14),(1,15),(1,16),
(2,1),(2,2),(2,3),(2,4),(2,6),(2,7),(2,8),(2,9),(2,10),(2,11),(2,12),(2,13),
(3,1),(3,2),(3,3),(3,4),(3,5),(3,6),(3,7),(3,9),(3,10),(3,11),(3,12),
(4,1),(4,2),(4,3),(4,4),(4,6),(4,7),(4,8),(4,9),(4,10),(4,11),(4,13),
(5,1),(5,3),(5,5),(5,6),(5,7),(5,9),(5,10),(5,11),(5,14),
(6,1),(6,3),(6,5),(6,6),(6,7),(6,9),(6,10),
(7,1),(7,3),(7,4),(7,5),(7,6),(7,7),(7,9),
(8,1),(8,4),(8,6),(8,7),(8,8),(8,9),
(9,1),(9,3),(9,5),(9,6),(9,7),(9,9),(9,11),
(10,1),(10,3),(10,5),(10,6),(10,7),(10,9),(10,10),
(11,1),(11,3),(11,5),(11,6),(11,7),(11,9),
(12,1),(12,2),(12,3),(12,4),(12,6),(12,7),(12,8),(12,9),(12,10),(12,11),(12,12),(12,14),
(13,1),(13,3),(13,5),(13,6),(13,7),(13,9),
(14,1),(14,2),(14,3),(14,4),(14,6),(14,7),(14,8),(14,9),(14,10),(14,11),(14,12),(14,13),
(15,1),(15,5),(15,6),(15,7),(15,9),
(16,1),(16,2),(16,5),(16,6),(16,7),(16,9),(16,10),(16,11),
(17,1),(17,2),(17,3),(17,4),(17,6),(17,7),(17,8),(17,9),(17,11),(17,12),(17,15),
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

-- 16. Seed Galeri Foto Rumah Ibadah
INSERT INTO `rumah_ibadah_foto` (`rumah_ibadah_id`, `file_path`, `caption`, `is_primary`, `urutan`, `uploaded_by`) VALUES
(1,  'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 'Tampak Depan Masjid Raya Darussalam Palangka Raya', 1, 1, 4),
(1,  'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 'Tampak Udara & Menara Masjid Raya Darussalam',      0, 2, 4),
(2,  'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',  'Tampak Megah Kubah Kecubung Darurrahman',           1, 1, 1),
(2,  'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 'Halaman Luas & Menara Masjid Agung',                0, 2, 1),
(3,  'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',    'Fasad Masjid Bersejarah Nurul Islam',               1, 1, 1),
(4,  'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',    'Masjid Besar Al-Falah Kec. Jekan Raya',             1, 1, 5),
(5,  'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',    'Masjid Jami Al-Muhajirin Bukit Tunggal',            1, 1, 1),
(6,  'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',    'Masjid Jami Darul Amanah Petuk Katimpun',           1, 1, 1),
(7,  'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',       'Mushalla Al-Ikhlas Komplek Menteng Permai',         1, 1, 1),
(8,  'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',       'Mushalla Al-Mizan Kompleks Perkantoran Palangka',   1, 1, 1),
(9,  'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',    'Masjid Besar Al-Munawwarah Sabangau',               1, 1, 1),
(10, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',    'Masjid Besar Nurul Huda Tangkiling',                1, 1, 1),
(11, 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',       'Mushalla Al-Hidayah Rakumpit',                      1, 1, 1),
(12, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 'Masjid Agung Al-Mukarram Kuala Kapuas',             1, 1, 6),
(13, 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',       'Mushalla Nurul Iman Basarang Jaya',                 1, 1, 1),
(14, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',  'Masjid Agung Wahyu Al-Hadi Sampit',                 1, 1, 1),
(15, 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',    'Masjid Al-Falah Pasar Baamang Sampit',              1, 1, 1),
(16, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',    'Masjid Bersejarah Kyai Gede Kotawaringin Lama',     1, 1, 1),
(17, 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 'Masjid Agung Riyadlush Shalihin Pangkalan Bun',     1, 1, 1),
(18, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',    'Masjid Agung Baiturrahman Buntok',                  1, 1, 1),
(19, 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 'Masjid Raya Shiratal Mustaqim Muara Teweh',         1, 1, 1),
(20, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',    'Masjid Agung Ar-Rahman Tamiang Layang',             1, 1, 1),
(21, 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',  'Masjid Agung Ar-Raudhah Pulang Pisau',              1, 1, 1),
(22, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',    'Masjid Agung Al-Ghufron Kasongan',                  1, 1, 1),
(23, 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',    'Masjid Agung Nurul Yaqin Kuala Pembuang',           1, 1, 1),
(24, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',    'Masjid Agung Darun Najah Kuala Kurun',              1, 1, 1),
(25, 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 'Masjid Agung Al-Istiqlal Puruk Cahu',               1, 1, 1),
(26, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',    'Masjid Agung Baiturrahman Nanga Bulik',             1, 1, 1),
(27, 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',  'Masjid Agung Ad-Durrun Nafis Sukamara',             1, 1, 1),
(28, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',       'Mushalla Ar-Rahmah Bandara Tjilik Riwut',           1, 1, 1),
(29, 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',    'Masjid Jami Al-Barokah Bukit Tunggal Baru',         1, 1, 1),
(30, 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',       'Mushalla Baitul Muttaqin Panarung',                 1, 1, 1);

-- 17. Seed Log Verifikasi
INSERT INTO `log_verifikasi` (`rumah_ibadah_id`, `user_id`, `aksi`, `status_sebelum`, `status_sesudah`, `catatan`, `created_at`) VALUES
(1,  4, 'ajukan',   NULL,       'menunggu',  'Pengajuan profil Masjid Raya Darussalam beserta dokumen pendukung.', '2026-01-09 14:00:00'),
(1,  1, 'setujui',  'menunggu', 'disetujui', 'Data terverifikasi lengkap oleh PW DMI Prov Kalteng.', '2026-01-10 09:15:00'),
(4,  5, 'ajukan',   NULL,       'menunggu',  'Pembaruan profil Masjid Besar Al-Falah Jekan Raya.', '2026-01-14 15:00:00'),
(4,  1, 'setujui',  'menunggu', 'disetujui', 'Data terverifikasi oleh PW DMI Prov Kalteng.', '2026-01-15 08:45:00'),
(12, 6, 'ajukan',   NULL,       'menunggu',  'Registrasi profil Masjid Agung Al-Mukarram Kuala Kapuas.', '2026-01-22 13:30:00'),
(12, 1, 'setujui',  'menunggu', 'disetujui', 'Terverifikasi PW DMI Prov Kalteng.', '2026-01-23 09:00:00'),
(29, 1, 'ajukan',   NULL,       'menunggu',  'Pengajuan registrasi baru Masjid Jami Al-Barokah.', '2026-02-15 10:20:00'),
(30, 1, 'ajukan',   NULL,       'menunggu',  'Pengajuan registrasi baru Mushalla Baitul Muttaqin Panarung.', '2026-02-16 09:45:00');

-- 18. Seed Pengumuman Web (PW DMI Prov Kalteng -> PD DMI Kab/Kota & Admin Masjid)
INSERT INTO `pengumuman` (`judul`, `isi`, `target_role`, `kabupaten_kota_id`, `prioritas`, `created_by`, `created_at`) VALUES
('Pemutakhiran Data SDM, Kaum/Marbot & Profil Masjid Tahun 2026',
 'Assalamu''alaikum Warahmatullahi Wabarakatuh.\n\nKepada seluruh Pengurus PD DMI Kabupaten/Kota dan Admin Masjid (DKM/Takmir) se-Kalimantan Tengah, dimohon untuk segera melengkapi data profil masjid, kondisi fisik bangunan, serta data SDM pengurus, imam, khatib, muadzin, dan kaum/marbot melalui menu Data SDM & Pengurus.\n\nAdmin Masjid dapat mengunduh template Excel/CSV yang tersedia untuk mempercepat input data massal. Terima kasih atas kerjasamanya.\n\nSekretariat PW DMI Prov Kalteng\nJl. G. Obos (Kompleks Gedung MUI Prov. Kalteng)',
 'semua', NULL, 'penting', 1, '2026-12-10 09:00:00'),
('Pembukaan Pengajuan Program Bantuan Sound System & Operasional Masjid',
 'PW DMI Prov Kalteng membuka pendaftaran usulan bantuan penataan akustik/sound system, rehabilitasi ringan, dan dukungan operasional masjid periode semester I.\n\nSilakan Admin Masjid mengajukan proposal dan melampirkan berkas pendukung (RAB, foto kondisi terkini, dan surat pengantar takmir) secara langsung melalui menu Pengajuan & Berkas di panel ini.',
 'admin_masjid', NULL, 'penting', 1, '2026-12-15 10:30:00'),
('Undangan Rapat Koordinasi PD DMI Kota Palangka Raya bersama Takmir',
 'Mengundang perwakilan Pengurus Takmir Masjid/Mushalla se-Kota Palangka Raya untuk mengikuti Rapat Koordinasi Persiapan Kegiatan Ramadhan dan Pelatihan Manajemen Kemakmuran Masjid di Sekretariat Jl. G. Obos.',
 'admin_masjid', 1, 'normal', 2, '2026-12-18 14:00:00');

-- 19. Seed Pengajuan Online & Berkas
INSERT INTO `pengajuan` (`kode_tiket`, `rumah_ibadah_id`, `kabupaten_kota_id`, `kecamatan_id`, `kelurahan_id`, `kategori`, `judul`, `nama_masjid`, `jenis_rumah_ibadah`, `alamat`, `uraian`, `nominal_diajukan`, `nominal_disetujui`, `pemohon_nama`, `pemohon_hp`, `pemohon_email`, `status`, `catatan_admin`, `tanggal_cair`, `tenggat_lpj`, `handled_by`, `handled_at`, `created_by`, `created_at`) VALUES
('DMI-20260001', 4, 1, 1, 1, 'Rehabilitasi Bangunan', 'Usulan Rehabilitasi Atap Serambi & Talang Masjid Besar Al-Falah',
 'Masjid Besar Al-Falah Jekan Raya', 'Masjid', 'Jl. Tjilik Riwut Km. 2,5, Palangka',
 'Mohon dukungan dana rehabilitasi atap serambi utara yang mengalami kebocoran saat hujan deras. RAB dan foto kondisi eksisting terlampir.',
 45000000.00, 35000000.00, 'H. Rusdiansyah, S.Pd.I', '081349012233', 'masjidalfalah.jekan@gmail.com',
 'dicairkan', 'Disetujui sebagian sesuai hasil survei tim PW DMI Prov Kalteng. Harap mengunggah LPJ sebelum tenggat.', '2026-12-05', '2027-01-31', 1, '2026-12-05 11:00:00', 5, '2026-11-20 09:15:00'),
('DMI-20260002', 1, 1, 1, 2, 'Sound System / Inventaris', 'Permohonan Kalibrasi & Peremajaan Akustik Sound System Ruang Utama',
 'Masjid Raya Darussalam Palangka Raya', 'Masjid', 'Jl. G. Obos No. 12, Menteng',
 'Pengajuan program penataan akustik dan peremajaan mikrofon imam sesuai standar DMI.',
 25000000.00, 0.00, 'H. Muhammad Iqbal, S.Pd.I', '081251003001', 'dkm.darussalam@dmikalteng.com',
 'verifikasi', 'Berkas administrasi lengkap, dijadwalkan survei teknis oleh tim akustik PW DMI Prov Kalteng.', NULL, NULL, 1, '2026-12-14 14:20:00', 4, '2026-12-12 08:30:00'),
('DMI-20260003', NULL, 1, 1, 3, 'Pendaftaran Masjid / Mushalla', 'Pendaftaran Registrasi Mushalla Al-Hikmah Bukit Tunggal',
 'Mushalla Al-Hikmah Bukit Tunggal', 'Mushalla', 'Jl. Rajawali IX No. 4, Bukit Tunggal',
 'Permohonan pencatatan resmi Mushalla warga pada direktori PW DMI Prov Kalteng. Dokumen SK takmir dan surat tanah wakaf siap diverifikasi.',
 0.00, 0.00, 'Budi Santoso', '081250001234', 'budi@example.com',
 'diajukan', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-19 10:45:00'),
('DMI-20260004', 12, 2, 6, 32, 'Beasiswa Marbot', 'Usulan Insentif & Pelatihan Marbot Masjid Agung Al-Mukarram',
 'Masjid Agung Al-Mukarram Kuala Kapuas', 'Masjid', 'Jl. Tambun Bungai No. 1, Kuala Kapuas',
 'Pengajuan program peningkatan kesejahteraan dan pelatihan manajemen kebersihan untuk 4 orang kaum/marbot masjid.',
 12000000.00, 12000000.00, 'Abdul Rahman, S.H.I', '081251003003', 'dkm.almukarram@dmikalteng.com',
 'selesai', 'Dana disalurkan dan LPJ kegiatan telah diterima lengkap.', '2026-10-15', '2026-11-30', 1, '2026-11-28 15:00:00', 6, '2026-10-01 09:00:00');

-- 20. Seed Program PW DMI Prov Kalteng (Link & Thumbnail YouTube)
INSERT INTO `program_dmi` (`judul`, `kategori`, `deskripsi`, `youtube_url`, `youtube_id`, `tanggal_program`, `is_featured`, `is_published`, `urutan`, `created_by`) VALUES
('Program Penataan Akustik & Sound System Masjid se-Kalimantan Tengah', 'Akustik & Sarana',
 'Tim teknis PW DMI Prov Kalteng memberikan pendampingan penataan akustik, kalibrasi tata suara adzan, dan standar kenyamanan audio masjid hingga ke tingkat kecamatan dan desa.',
 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', 'aqz-KE-bpKQ', '2026-11-18', 1, 1, 1, 1),
('Pelatihan Manajemen Kemakmuran Masjid & Digitalisasi Kas Takmir', 'Pembinaan DKM',
 'Bimbingan teknis bagi pengurus DKM, sekretaris, dan bendahara masjid se-Kalteng untuk menyusun pembukuan kas transparan, database SDM marbot/kaum, dan pelayanan publik digital.',
 'https://www.youtube.com/watch?v=ysz5S6PUM-U', 'ysz5S6PUM-U', '2026-11-28', 1, 1, 2, 1),
('Gerakan Masjid Bersih, Ramah Anak & Ramah Difabel Kalimantan Tengah', 'Masjid Ramah Umat',
 'Program kolaboratif PW DMI Prov Kalteng bersama pengurus masjid dalam menghadirkan fasilitas sanitasi bersih, ruang belajar TPQ nyaman, serta akses ramp bagi jamaah lansia dan difabel.',
 'https://www.youtube.com/watch?v=jNQXAC9IVRw', 'jNQXAC9IVRw', '2026-12-06', 1, 1, 3, 1),
('Pemberdayaan Ekonomi Umat & Koperasi Berbasis Masjid Kalteng', 'Ekonomi Umat',
 'Inisiasi unit usaha koperasi syariah, bank sampah, dan UMKM binaan masjid untuk memperkuat kemandirian operasional masjid serta kesejahteraan kaum/marbot.',
 'https://www.youtube.com/watch?v=ScMzIvxBSi4', 'ScMzIvxBSi4', '2026-12-14', 0, 1, 4, 1);

-- 21. Seed Berita / Info Terkini PW DMI Prov Kalteng
INSERT INTO `berita` (`judul`, `slug`, `ringkasan`, `isi`, `gambar`, `kategori`, `is_published`, `published_at`, `created_by`) VALUES
('Peluncuran Portal Resmi Data & Layanan PW DMI Prov Kalteng', 'peluncuran-portal-resmi-pw-dmi-prov-kalteng',
 'PW DMI Prov Kalteng meluncurkan portal terpadu pendataan masjid, SDM kaum/marbot, pengajuan daring, dan transparansi program se-Kalimantan Tengah.',
 'Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah (PW DMI Prov Kalteng) resmi meluncurkan portal digital terpadu bagi seluruh masjid, mushalla, dan pengurus DKM di 14 Kabupaten/Kota.\n\nMelalui portal ini masyarakat dapat mengakses direktori profil masjid, peta sebaran interaktif, program PW DMI Prov Kalteng, jadwal kajian, serta mengajukan permohonan bantuan atau pendaftaran disertai unggah berkas secara daring.\n\nPengelolaan data dilakukan secara berjenjang dan aman: setiap Admin Masjid dapat memperbarui profil, data SDM pengurus/marbot, buku kas, serta jadwal kegiatan secara mandiri dengan pengawasan dan verifikasi PW DMI Prov Kalteng.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 'Pengumuman', 1, '2026-12-01 09:00:00', 1),
('Panduan Pengajuan Bantuan & Kirim Berkas Online melalui Portal PW DMI', 'panduan-pengajuan-bantuan-kirim-berkas-online',
 'Pengurus masjid kini dapat mengajukan usulan program, rehabilitasi, atau surat keterangan beserta lampiran berkas langsung melalui web.',
 'Pengurus Masjid atau Mushalla (DKM/Takmir) kini tidak perlu menempuh perjalanan jauh ke Palangka Raya untuk mengantar berkas pengajuan.\n\nCukup buka menu Pengajuan & Berkas di portal PW DMI Prov Kalteng atau melalui akun Admin Masjid, isi rincian pengajuan, lalu unggah lampiran proposal/RAB/foto kondisi dalam format PDF, Word, Excel, atau gambar.\n\nSetiap pengajuan akan memperoleh kode tiket otomatis (misal DMI-XXXXXXXX) untuk memantau progres verifikasi hingga pencairan dan unggah LPJ secara transparan.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 'Panduan', 1, '2026-12-05 10:00:00', 1),
('Rakor Pendataan SDM Imam, Khatib & Kaum/Marbot Masjid se-Kalteng', 'rakor-pendataan-sdm-imam-khatib-marbot-kalteng',
 'PW DMI Prov Kalteng mendorong seluruh takmir melengkapi data diri dan foto SDM masjid guna mendukung program pembinaan dan kesejahteraan marbot.',
 'PW DMI Prov Kalteng bersama PD DMI Kabupaten/Kota melaksanakan rapat koordinasi pendataan SDM masjid yang mencakup Ketua Takmir, Pengurus, Imam, Khatib, Muadzin, Kaum/Marbot, Guru Mengaji/TPQ, serta Remaja Masjid.\n\nFitur ekspor dan impor template Excel/CSV yang tersedia di panel Admin Masjid memudahkan pengurus memasukkan data puluhan personel sekaligus lengkap dengan foto profil.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 'Kegiatan', 1, '2026-12-10 13:30:00', 1),
('Standar Masjid Ramah Difabel & Fasilitas Energi Cadangan Wilayah DAS', 'standar-masjid-ramah-difabel-energi-cadangan-das',
 'PW DMI Prov Kalteng mencatat fasilitas aksesibilitas ramp serta ketersediaan genset/panel surya bagi masjid di daerah pesisir dan DAS.',
 'Sebagai bentuk kepedulian terhadap inklusivitas dan kondisi geografis Kalimantan Tengah, profil masjid pada portal PW DMI Prov Kalteng kini memuat informasi akses sungai/DAS, kondisi fisik bangunan, fasilitas ramp difabel, serta ketersediaan genset/panel surya.\n\nData ini menjadi dasar prioritas penyaluran program bantuan sarana dan prasarana masjid oleh PW DMI Prov Kalteng.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 'Informasi', 1, '2026-12-15 08:15:00', 1);

-- 22. Seed FAQ PW DMI Prov Kalteng
INSERT INTO `faq` (`pertanyaan`, `jawaban`, `urutan`) VALUES
('Apa itu Portal PW DMI Prov Kalteng?', 'Portal resmi Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah (PW DMI Prov Kalteng) yang menghimpun direktori Masjid & Mushalla, data SDM pengurus/marbot, program unggulan DMI, serta layanan pengajuan dan pengiriman berkas daring untuk 14 Kabupaten/Kota.', 1),
('Bagaimana cara mengajukan permohonan atau mengirim berkas ke PW DMI Prov Kalteng?', 'Buka menu Pengajuan & Layanan > Ajukan Permohonan / Berkas (atau login sebagai Admin Masjid). Pilih kategori pengajuan, isi data lengkap, unggah berkas lampiran (PDF/DOCX/XLSX/JPG/PNG), lalu simpan kode tiket yang muncul untuk memantau statusnya.', 2),
('Bagaimana cara memantau status pengajuan?', 'Gunakan menu Pengajuan & Layanan > Cek Status Pengajuan dan masukkan kode tiket Anda (contoh: DMI-20260001) untuk melihat tahapan verifikasi dan catatan dari PW DMI Prov Kalteng.', 3),
('Bagaimana Admin Masjid mengelola data kaum/marbot dan pengurus?', 'Admin Masjid dapat login ke Panel Admin lalu membuka menu Data SDM & Pengurus. Tersedia fitur tambah/edit/hapus per orang lengkap dengan foto, serta fitur Unduh Template dan Impor Excel/CSV untuk input massal.', 4),
('Apakah data sensitif masjid seperti nomor rekening dan NIK aman?', 'Ya. Nomor rekening, dokumen SK/sertifikat, serta NIK pengurus disimpan terpisah dengan pembatasan hak akses ketat (hanya Super Admin PW DMI Prov Kalteng dan Admin Masjid pemilik yang dapat melihatnya; data publik dan akses daerah disamarkan/agregat).', 5),
('Bagaimana cara melihat Tayangan DMI dan dokumentasi video PW DMI Prov Kalteng?', 'Buka menu Tayangan DMI pada navigasi utama untuk melihat katalog tayangan & dokumentasi video PW DMI Prov Kalteng lengkap dengan cuplikan thumbnail dan pemutar video YouTube resmi.', 6),
('Di mana alamat Sekretariat PW DMI Prov Kalteng?', 'Sekretariat PW DMI Prov Kalteng beralamat di Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya, Kalimantan Tengah 73111. Telepon: 0536 123456, Email: kalteng@dmikalteng.com.', 7);


-- 21b. Seed Artikel Editorial PW DMI Prov Kalteng
INSERT INTO `artikel` (`judul`, `slug`, `ringkasan`, `isi`, `gambar`, `kategori`, `penulis`, `waktu_baca`, `views`, `is_featured`, `is_published`, `published_at`, `created_by`) VALUES
('Memakmurkan Masjid di Bumi Tambun Bungai: Sinergi Pengurus, Imam & Jamaah', 'memakmurkan-masjid-bumi-tambun-bungai-sinergi-pengurus',
 'Masjid tidak hanya menjadi pusat ibadah mahdhah, tetapi juga episentrum pendidikan, pembinaan keluarga sakinah, dan pemberdayaan ekonomi umat di Kalimantan Tengah.',
 'Visi besar Dewan Masjid Indonesia — Memakmurkan dan Dimakmurkan Masjid — menemukan relevansinya yang sangat kuat di Provinsi Kalimantan Tengah. Dari pusat Kota Palangka Raya hingga desa-desa di tepian Daerah Aliran Sungai (DAS) Kahayan, Kapuas, Barito, dan Mentaya, masjid hadir sebagai titik temu persaudaraan umat.

Kemakmuran masjid yang berkelanjutan bertumpu pada tiga pilar utama: tata kelola kepengurusan (idarah) yang rapi dan akuntabel, pemeliharaan sarana fisik (ri''ayah) yang nyaman dan ramah difabel, serta program ibadah dan dakwah (imarah) yang menghidupkan hati jamaah.

PW DMI Prov Kalteng terus mendorong kolaborasi erat antara Pimpinan Daerah (PD DMI) di 14 Kabupaten/Kota dan para takmir masjid agar setiap masjid memiliki database jamaah, jadwal imam tetap dan imam pengganti yang tertib, serta laporan keuangan kas yang terbuka bagi jamaah.',
 'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg', 'Kemasjidan', 'H. Ahmad Fauzi, M.Ag', 5, 148, 1, 1, '2026-12-18 09:00:00', 1),
('Peran Strategis Imam Tetap, Imam Pengganti, dan Marbot dalam Menjaga Kekhusyukan Ibadah', 'peran-strategis-imam-tetap-imam-pengganti-dan-marbot',
 'Pembagian tugas yang jelas antara imam tetap, imam pengganti (badal), dan marbot memastikan layanan shalat lima waktu selalu prima tanpa kekosongan.',
 'Kenyamanan dan kekhusyukan shalat berjamaah di masjid sangat ditentukan oleh kesiapan para pelayan rumah Allah: Imam Tetap (Rawatib), Imam Pengganti (Badal), Muadzin, dan Marbot/Kaum.

Dengan membagi peran Imam Tetap dan Imam Pengganti secara terjadwal, masjid tetap memiliki kualitas bacaan dan kepemimpinan shalat yang terjaga meskipun imam utama berhalangan hadir karena tugas dakwah atau udzur syar''i.

Di sisi lain, marbot atau kaum masjid memegang amanah harian menjaga kebersihan tempat wudhu, karpet, tata suara, serta keamanan rumah ibadah. Pendataan pengurus dan marbot yang akurat di portal PW DMI Prov Kalteng menjadi fondasi penting dalam penyaluran pelatihan, sertifikasi, dan program insentif kesejahteraan.',
 'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg', 'Pembinaan SDM', 'Prof. Dr. H. Khairil Anwar, M.Ag', 4, 112, 1, 1, '2026-12-15 10:30:00', 1),
('Transparansi Buku Kas Digital Masjid: Membangun Kepercayaan dan Semangat Berinfak Jamaah', 'transparansi-buku-kas-digital-masjid-kepercayaan-jamaah',
 'Pencatatan pemasukan dan pengeluaran kas masjid secara terstruktur per masjid meningkatkan akuntabilitas takmir serta mendorong partisipasi ZIS jamaah.',
 'Salah satu kunci meningkatnya kepercayaan jamaah terhadap pengurus takmir adalah keterbukaan pengelolaan keuangan masjid. Setiap rupiah infak Jumat, donasi pembangunan, maupun pengeluaran operasional listrik dan bisyarah marbot patut dicatat secara disiplin.

Melalui Buku Kas Digital per masjid yang terintegrasi dengan portal PW DMI Prov Kalteng, bendahara takmir dapat mencatat transaksi harian, melampirkan bukti kwitansi, mengekspor laporan Excel untuk rapat pengurus, serta menampilkan ringkasan saldo secara transparan di halaman profil masjid.',
 'assets/img/banner-bundaran-senja.jpg', 'Manajemen Keuangan', 'Hj. Nurhasanah, S.E.', 4, 96, 0, 1, '2026-12-11 14:00:00', 1),
('Menata Akustik dan Kenyamanan Ruang Ibadah Masjid Ramah Keluarga di Era Modern', 'menata-akustik-kenyamanan-ruang-ibadah-masjid-ramah-keluarga',
 'Tata suara yang jernih, pencahayaan teduh, dan ruang ramah anak menjadikan masjid tempat paling dirindukan oleh seluruh lapisan generasi.',
 'Kualitas tata suara (akustik) merupakan elemen penting dalam menyampaikan khutbah Jumat, kajian ilmu, serta bacaan imam dengan jernih tanpa gema berlebih. Penempatan speaker yang tepat serta perawatan rutin perangkat audio akan meningkatkan daya tangkap jamaah secara signifikan.

Selain tata suara, konsep masjid ramah anak, ramah lansia, dan ramah difabel menjadi perhatian utama PW DMI Prov Kalteng. Penyediaan jalur landai (ramp), toilet bersih, ruang laktasi, dan sudut baca islami menjadikan masjid sebagai rumah bersama yang menyejukkan bagi seluruh keluarga.',
 'assets/img/banner-bundaran-malam.jpg', 'Sarana & Akustik', 'Tim Teknis PW DMI Prov Kalteng', 5, 84, 0, 1, '2026-12-07 08:45:00', 1);

-- Update alur berjenjang Kab/Kota -> Provinsi pada data seed pengajuan & nilai jumlah_imam_pengganti
UPDATE `pengajuan` SET `catatan_kabkota` = 'Berkas administrasi dan foto kondisi atap telah diverifikasi PD DMI Kota Palangka Raya, direkomendasikan diteruskan ke PW DMI Prov Kalteng.', `kabkota_handled_by` = 2, `kabkota_handled_at` = '2026-11-22 10:00:00' WHERE `kode_tiket` = 'DMI-20260001';
UPDATE `pengajuan` SET `status` = 'diteruskan_provinsi', `catatan_kabkota` = 'Pengajuan penataan sound system Masjid Raya Darussalam telah diperiksa PD DMI Kota Palangka Raya dan diteruskan ke PW DMI Prov Kalteng.', `kabkota_handled_by` = 2, `kabkota_handled_at` = '2026-12-13 09:30:00' WHERE `kode_tiket` = 'DMI-20260002';
UPDATE `pengajuan` SET `catatan_kabkota` = 'Usulan insentif marbot diverifikasi PD DMI Kab. Kapuas dan diteruskan ke Provinsi.', `kabkota_handled_by` = 3, `kabkota_handled_at` = '2026-10-03 11:15:00' WHERE `kode_tiket` = 'DMI-20260004';
UPDATE `rumah_ibadah` SET `jumlah_imam_pengganti` = CASE WHEN `jenis` = 'Masjid' THEN GREATEST(1, FLOOR(`jumlah_imam` / 2)) ELSE 1 END;

SET FOREIGN_KEY_CHECKS = 1;
