<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Idempotent non-destructive schema migrator for PW DMI Prov Kalteng revisions.
 * Automatically ensures new tables, columns, roles (dewaman), and defaults exist
 * on an already-imported database without wiping existing user data.
 */
class Schema_migrator
{
    const SCHEMA_VERSION = '2026_12_27_v2';

    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    public function ensure()
    {
        $flag_file = APPPATH . 'cache/schema_' . self::SCHEMA_VERSION . '.flag';
        if (is_file($flag_file)) {
            return;
        }

        $db = $this->CI->db;
        if (!$db || !$db->conn_id) {
            return;
        }

        // 1. Tabel feature_settings (Kontrol Menu & Fitur oleh Dewaman)
        $db->query("
            CREATE TABLE IF NOT EXISTS `feature_settings` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `role_slug` VARCHAR(40) NOT NULL,
              `feature_key` VARCHAR(60) NOT NULL,
              `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
              `updated_by` INT UNSIGNED DEFAULT NULL,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_fs_role_key` (`role_slug`, `feature_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 2. Tabel pengajuan_template (Link Google Drive Format Pengajuan & LPJ dari Provinsi)
        $db->query("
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
              KEY `idx_pt_jenis_kat` (`jenis_dokumen`, `kategori`, `is_active`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 3. Tabel undangan_akun_masjid (Link & Instruksi Pembuatan Akun Pengurus Masjid oleh Kab/Kota)
        $db->query("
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
              KEY `idx_uam_kab` (`kabupaten_kota_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 4. Ubah sdm_masjid.jabatan ke VARCHAR(100) agar mendukung jabatan/peran ketik manual
        if ($db->table_exists('sdm_masjid')) {
            $col = $db->query("SHOW COLUMNS FROM `sdm_masjid` LIKE 'jabatan'")->row();
            if ($col && stripos((string)$col->Type, 'enum') !== FALSE) {
                $db->query("ALTER TABLE `sdm_masjid` MODIFY COLUMN `jabatan` VARCHAR(100) NOT NULL DEFAULT 'Pengurus'");
            }
        }

        // 5. Ubah pengajuan.status ke VARCHAR(30) (mendukung revisi_kabkota & revisi_provinsi) & kategori ke VARCHAR(120)
        if ($db->table_exists('pengajuan')) {
            $col_st = $db->query("SHOW COLUMNS FROM `pengajuan` LIKE 'status'")->row();
            if ($col_st && stripos((string)$col_st->Type, 'enum') !== FALSE) {
                $db->query("ALTER TABLE `pengajuan` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'diajukan'");
            }
            $col_kat = $db->query("SHOW COLUMNS FROM `pengajuan` LIKE 'kategori'")->row();
            if ($col_kat && stripos((string)$col_kat->Type, 'varchar(80)') !== FALSE) {
                $db->query("ALTER TABLE `pengajuan` MODIFY COLUMN `kategori` VARCHAR(120) NOT NULL DEFAULT 'Bantuan Dana / Hibah'");
            }
        }

        // 6. Tambah kolom rumah_ibadah_id pada tabel artikel (filter per Masjid/Mushalla)
        if ($db->table_exists('artikel') && !$db->field_exists('rumah_ibadah_id', 'artikel')) {
            $db->query("ALTER TABLE `artikel` ADD COLUMN `rumah_ibadah_id` INT UNSIGNED DEFAULT NULL AFTER `id`, ADD KEY `idx_artikel_ri` (`rumah_ibadah_id`)");
        }

        // 7. Pastikan role & label terbaru (Admin Prov. PW DMI + Dewaman)
        if ($db->table_exists('roles')) {
            $db->where('slug', 'super_admin')->update('roles', array(
                'nama'      => 'Admin Prov. (PW DMI)',
                'deskripsi' => 'Akses penuh lintas 14 Kab/Kota: master data, verifikasi final, SDM, pengajuan & bantuan, template berkas, pengumuman, program DMI, user, dan audit log.'
            ));
            $db->where('slug', 'admin_kabkota')->update('roles', array(
                'nama'      => 'Admin Kab/Kota (PD DMI)',
                'deskripsi' => 'Kelola data masjid & mushalla wilayah Kabupaten/Kota, verifikasi & penerusan pengajuan ke Provinsi, laporan rinci wilayah, pengumuman daerah, dan undangan pembuatan akun pengurus masjid.'
            ));

            $dewaman_role = $db->get_where('roles', array('slug' => 'dewaman'))->row();
            if (!$dewaman_role) {
                $db->insert('roles', array(
                    'id'        => 4,
                    'slug'      => 'dewaman',
                    'nama'      => 'Dewaman (Master Admin)',
                    'deskripsi' => 'Akses tertinggi di atas Admin Prov. (PW DMI): kontrol penuh sistem dan hak mengaktifkan/menonaktifkan menu serta fitur pada akun Admin Prov. dan Admin Kab/Kota.'
                ));
                $dewaman_role_id = 4;
            } else {
                $dewaman_role_id = (int)$dewaman_role->id;
            }

            // Pastikan akun dewaman tersedia
            if ($db->table_exists('users')) {
                $dewaman_user = $db->get_where('users', array('username' => 'dewaman'))->row();
                if (!$dewaman_user) {
                    $db->insert('users', array(
                        'role_id'       => $dewaman_role_id,
                        'nama_lengkap'  => 'Dewaman (Master Admin)',
                        'username'      => 'dewaman',
                        'email'         => 'dewaman@dmikalteng.com',
                        'password_hash' => '$2y$10$cLkerQcz7WpbEk09ualvYODYX9Wxsbp4JVPSJRSrTTy.aZR/3l/lW',
                        'no_hp'         => '0536 123456',
                        'jabatan'       => 'Master Administrator Sistem',
                        'is_active'     => 1
                    ));
                }
            }
        }

        // 8. Default portal publik: pendaftaran & pengajuan berkas OFF di web publik
        $pub_flag = $db->get_where('feature_settings', array(
            'role_slug'   => 'public',
            'feature_key' => 'public_pendaftaran_masjid'
        ))->row();
        if (!$pub_flag) {
            $db->insert('feature_settings', array(
                'role_slug'   => 'public',
                'feature_key' => 'public_pendaftaran_masjid',
                'is_enabled'  => 0
            ));
        }

        // 9. Tabel sidebar_menu_config (Dewaman: atur susunan & ubah nama menu sidebar per role)
        $db->query("
            CREATE TABLE IF NOT EXISTS `sidebar_menu_config` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `role_slug` VARCHAR(40) NOT NULL,
              `menu_key` VARCHAR(60) NOT NULL,
              `custom_label` VARCHAR(120) DEFAULT NULL,
              `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 100,
              `updated_by` INT UNSIGNED DEFAULT NULL,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_smc_role_menu` (`role_slug`, `menu_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 10. Tabel ui_text_overrides (Dewaman: ubah kalimat/teks di berbagai menu & tombol)
        $db->query("
            CREATE TABLE IF NOT EXISTS `ui_text_overrides` (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 11. Tambah kolom gambar pada kegiatan_masjid (upload poster/foto kegiatan)
        if ($db->table_exists('kegiatan_masjid') && !$db->field_exists('gambar', 'kegiatan_masjid')) {
            $db->query("ALTER TABLE `kegiatan_masjid` ADD COLUMN `gambar` VARCHAR(255) DEFAULT NULL AFTER `keterangan`");
        }

        // 12. Pastikan tipologi "Masjid Sekitar Permukiman" tersedia
        if ($db->table_exists('tipologi')) {
            $exists_tip = $db->where('jenis', 'Masjid')
                ->where('LOWER(nama)', 'masjid sekitar permukiman')
                ->get('tipologi')->row();
            if (!$exists_tip) {
                $max_ur = $db->select_max('urutan')->where('jenis', 'Masjid')->get('tipologi')->row();
                $next_ur = ($max_ur && $max_ur->urutan) ? ((int)$max_ur->urutan + 1) : 7;
                $db->insert('tipologi', array(
                    'jenis'       => 'Masjid',
                    'kode_dmi'    => str_pad((string)$next_ur, 2, '0', STR_PAD_LEFT),
                    'nama'        => 'Masjid Sekitar Permukiman',
                    'deskripsi'   => 'Masjid yang berada di lingkungan atau sekitar permukiman warga',
                    'warna'       => '#00897B',
                    'badge_color' => 'emerald',
                    'urutan'      => $next_ur
                ));
            }
        }

        @file_put_contents($flag_file, date('Y-m-d H:i:s'));
    }
}
