<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Idempotent non-destructive schema migrator for PW DMI Prov Kalteng revisions.
 * Automatically ensures new tables, columns, roles (dewaman), and defaults exist
 * on an already-imported database without wiping existing user data.
 */
class Schema_migrator
{
    const SCHEMA_VERSION = '2026_12_29_v9';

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

        // 13. Tabel pd_dmi (Profil, Pimpinan Harian, Periode & SK PD DMI per Kab/Kota)
        $db->query("
            CREATE TABLE IF NOT EXISTS `pd_dmi` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `kabupaten_kota_id` INT UNSIGNED NOT NULL,
              `nama_ketua` VARCHAR(150) DEFAULT NULL,
              `hp_ketua` VARCHAR(35) DEFAULT NULL,
              `nama_sekretaris` VARCHAR(150) DEFAULT NULL,
              `hp_sekretaris` VARCHAR(35) DEFAULT NULL,
              `nama_bendahara` VARCHAR(150) DEFAULT NULL,
              `hp_bendahara` VARCHAR(35) DEFAULT NULL,
              `periode_mulai` SMALLINT UNSIGNED DEFAULT NULL,
              `periode_selesai` SMALLINT UNSIGNED DEFAULT NULL,
              `periode_label` VARCHAR(40) DEFAULT NULL,
              `nomor_sk` VARCHAR(140) DEFAULT NULL,
              `tanggal_sk` DATE DEFAULT NULL,
              `berlaku_sampai` DATE DEFAULT NULL,
              `sk_file_path` VARCHAR(255) DEFAULT NULL,
              `alamat_sekretariat` TEXT,
              `email` VARCHAR(140) DEFAULT NULL,
              `kontak_resmi` VARCHAR(45) DEFAULT NULL,
              `website` VARCHAR(200) DEFAULT NULL,
              `media_sosial` VARCHAR(255) DEFAULT NULL,
              `catatan` TEXT,
              `updated_by` INT UNSIGNED DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_pd_dmi_kab` (`kabupaten_kota_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 14. Tabel pd_dmi_pengurus (Struktur Organisasi Lengkap per Kab/Kota)
        $db->query("
            CREATE TABLE IF NOT EXISTS `pd_dmi_pengurus` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `kabupaten_kota_id` INT UNSIGNED NOT NULL,
              `kelompok` VARCHAR(120) NOT NULL DEFAULT 'Pimpinan Harian',
              `jabatan` VARCHAR(140) NOT NULL,
              `nama_lengkap` VARCHAR(150) NOT NULL,
              `no_hp` VARCHAR(35) DEFAULT NULL,
              `foto_path` VARCHAR(255) DEFAULT NULL,
              `urutan` INT NOT NULL DEFAULT 10,
              `is_active` TINYINT(1) NOT NULL DEFAULT 1,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_pdp_kab_urutan` (`kabupaten_kota_id`, `urutan`, `id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 15. Tabel pd_dmi_sk_riwayat (Arsip Berkas SK Kepengurusan Aktif & Periode Sebelumnya)
        $db->query("
            CREATE TABLE IF NOT EXISTS `pd_dmi_sk_riwayat` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `kabupaten_kota_id` INT UNSIGNED NOT NULL,
              `periode_label` VARCHAR(40) DEFAULT NULL,
              `nomor_sk` VARCHAR(140) NOT NULL,
              `tanggal_sk` DATE DEFAULT NULL,
              `berlaku_sampai` DATE DEFAULT NULL,
              `file_path` VARCHAR(255) NOT NULL,
              `nama_file` VARCHAR(180) DEFAULT NULL,
              `keterangan` VARCHAR(255) DEFAULT NULL,
              `is_current` TINYINT(1) NOT NULL DEFAULT 0,
              `uploaded_by` INT UNSIGNED DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_pdsk_kab` (`kabupaten_kota_id`, `is_current`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 16. Tabel pd_dmi_pc_kecamatan (Daftar PC DMI Kecamatan per Kab/Kota - Opsional)
        $db->query("
            CREATE TABLE IF NOT EXISTS `pd_dmi_pc_kecamatan` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `kabupaten_kota_id` INT UNSIGNED NOT NULL,
              `kecamatan_id` INT UNSIGNED DEFAULT NULL,
              `nama_kecamatan` VARCHAR(120) NOT NULL,
              `nama_ketua` VARCHAR(150) NOT NULL,
              `no_hp` VARCHAR(35) DEFAULT NULL,
              `nomor_sk` VARCHAR(140) DEFAULT NULL,
              `periode_label` VARCHAR(40) DEFAULT NULL,
              `status_aktif` ENUM('aktif','segera_habis','kedaluwarsa','belum_lengkap') NOT NULL DEFAULT 'aktif',
              `alamat` VARCHAR(255) DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_pdpc_kab` (`kabupaten_kota_id`, `nama_kecamatan`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Seed awal non-destruktif contoh PD DMI Kota Palangka Raya & Kab. Kapuas bila tabel masih kosong
        if ((int)$db->count_all('pd_dmi') === 0 && $db->table_exists('kabupaten_kota')) {
            $kab_plk = $db->get_where('kabupaten_kota', array('id' => 1))->row();
            if ($kab_plk) {
                $db->insert('pd_dmi', array(
                    'kabupaten_kota_id'  => 1,
                    'nama_ketua'         => 'Fairid Naparin, S.E.',
                    'hp_ketua'           => '081251001001',
                    'nama_sekretaris'    => 'H. Muhammad Ikhsan, M.Pd.I',
                    'hp_sekretaris'      => '081251001002',
                    'nama_bendahara'     => 'H. Ahmad Fauzi, S.E.',
                    'hp_bendahara'       => '081251001003',
                    'periode_mulai'      => 2023,
                    'periode_selesai'    => 2028,
                    'periode_label'      => '2023-2028',
                    'nomor_sk'           => 'SK-012/PW-DMI-KTG/VI/2023',
                    'tanggal_sk'         => '2023-06-15',
                    'berlaku_sampai'     => '2028-06-15',
                    'alamat_sekretariat' => 'Jl. G. Obos Kompleks Islamic Center Palangka Raya, Kalimantan Tengah',
                    'email'              => 'pd.palangkaraya@dmikalteng.com',
                    'kontak_resmi'       => '081251001001',
                    'media_sosial'       => '@pddmi.palangkaraya'
                ));
                $seed_plk = array(
                    array(1, 'Pimpinan Harian', 'Ketua', 'Fairid Naparin, S.E.', '081251001001', 10),
                    array(1, 'Pimpinan Harian', 'Wakil Ketua I', 'KH. Zainal Arifin, Lc.', '081251001004', 20),
                    array(1, 'Pimpinan Harian', 'Sekretaris', 'H. Muhammad Ikhsan, M.Pd.I', '081251001002', 30),
                    array(1, 'Pimpinan Harian', 'Bendahara', 'H. Ahmad Fauzi, S.E.', '081251001003', 40),
                    array(1, 'Bidang Organisasi & Kaderisasi', 'Ketua Bidang', 'Drs. H. Abdul Rahman', '081251001005', 50),
                    array(1, 'Bidang Idarah (Manajemen Masjid)', 'Ketua Bidang', 'H. Ridwan Hakim, S.Ag.', '081251001006', 60),
                    array(1, 'Bidang Imarah (Dakwah & Kemakmuran)', 'Ketua Bidang', 'Ust. H. M. Noor Hidayat, M.A.', '081251001007', 70),
                    array(1, 'Bidang Riayah (Pembangunan & Akustik)', 'Ketua Bidang', 'Ir. H. Syaiful Anwar', '081251001008', 80)
                );
                foreach ($seed_plk as $sp) {
                    $db->insert('pd_dmi_pengurus', array(
                        'kabupaten_kota_id' => $sp[0],
                        'kelompok'          => $sp[1],
                        'jabatan'           => $sp[2],
                        'nama_lengkap'      => $sp[3],
                        'no_hp'             => $sp[4],
                        'urutan'            => $sp[5]
                    ));
                }
            }
            $kab_kps = $db->get_where('kabupaten_kota', array('id' => 2))->row();
            if ($kab_kps) {
                $db->insert('pd_dmi', array(
                    'kabupaten_kota_id'  => 2,
                    'nama_ketua'         => 'H. Syamsudin Noor, S.Ag.',
                    'hp_ketua'           => '081352002001',
                    'nama_sekretaris'    => 'H. Rahmat Hidayat, S.Pd.I',
                    'hp_sekretaris'      => '081352002002',
                    'nama_bendahara'     => 'H. M. Yasin, S.E.',
                    'hp_bendahara'       => '081352002003',
                    'periode_mulai'      => 2022,
                    'periode_selesai'    => 2027,
                    'periode_label'      => '2022-2027',
                    'nomor_sk'           => 'SK-008/PW-DMI-KTG/III/2022',
                    'tanggal_sk'         => '2022-03-20',
                    'berlaku_sampai'     => '2027-03-20',
                    'alamat_sekretariat' => 'Jl. Tambun Bungai Kompleks Masjid Agung Al-Mukarram Kuala Kapuas',
                    'email'              => 'pd.kapuas@dmikalteng.com',
                    'kontak_resmi'       => '081352002001',
                    'media_sosial'       => '@pddmi.kapuas'
                ));
                $seed_kps = array(
                    array(2, 'Pimpinan Harian', 'Ketua', 'H. Syamsudin Noor, S.Ag.', '081352002001', 10),
                    array(2, 'Pimpinan Harian', 'Sekretaris', 'H. Rahmat Hidayat, S.Pd.I', '081352002002', 20),
                    array(2, 'Pimpinan Harian', 'Bendahara', 'H. M. Yasin, S.E.', '081352002003', 30),
                    array(2, 'Bidang Imarah (Dakwah & Kemakmuran)', 'Ketua Bidang', 'Ust. H. Ahmad Yani', '081352002004', 40)
                );
                foreach ($seed_kps as $sk) {
                    $db->insert('pd_dmi_pengurus', array(
                        'kabupaten_kota_id' => $sk[0],
                        'kelompok'          => $sk[1],
                        'jabatan'           => $sk[2],
                        'nama_lengkap'      => $sk[3],
                        'no_hp'             => $sk[4],
                        'urutan'            => $sk[5]
                    ));
                }
            }
        }

        // 17. Tabel sosial_media (Tautan Media Sosial Resmi untuk Semua Role: PW DMI Prov, PD DMI Kab/Kota, & Masjid/Mushalla)
        $db->query("
            CREATE TABLE IF NOT EXISTS `sosial_media` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `scope_type` ENUM('provinsi','kabkota','masjid') NOT NULL DEFAULT 'provinsi',
              `kabupaten_kota_id` INT UNSIGNED DEFAULT NULL,
              `rumah_ibadah_id` INT UNSIGNED DEFAULT NULL,
              `platform` VARCHAR(40) NOT NULL DEFAULT 'Instagram',
              `nama_akun` VARCHAR(120) NOT NULL,
              `url` VARCHAR(400) NOT NULL,
              `urutan` INT NOT NULL DEFAULT 10,
              `is_active` TINYINT(1) NOT NULL DEFAULT 1,
              `created_by` INT UNSIGNED DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_sm_scope` (`scope_type`, `kabupaten_kota_id`, `rumah_ibadah_id`, `is_active`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 18. Kolom nama_ketua_harian & hp_ketua_harian pada pd_dmi + seed awal Struktur PW DMI Provinsi (kabupaten_kota_id = 0)
        if ($db->table_exists('pd_dmi')) {
            if (!$db->field_exists('nama_ketua_harian', 'pd_dmi')) {
                $db->query("ALTER TABLE `pd_dmi` ADD COLUMN `nama_ketua_harian` VARCHAR(150) DEFAULT NULL AFTER `hp_ketua`");
            }
            if (!$db->field_exists('hp_ketua_harian', 'pd_dmi')) {
                $db->query("ALTER TABLE `pd_dmi` ADD COLUMN `hp_ketua_harian` VARCHAR(35) DEFAULT NULL AFTER `nama_ketua_harian`");
            }
            $prov_exists = $db->get_where('pd_dmi', array('kabupaten_kota_id' => 0))->row();
            if (!$prov_exists) {
                $db->insert('pd_dmi', array(
                    'kabupaten_kota_id'  => 0,
                    'nama_ketua'         => 'H. Agustiar Sabran, S.I.Kom.',
                    'nama_ketua_harian'  => 'Prof. Dr. H. Bulkani, M.Pd',
                    'nama_sekretaris'    => "Dr. H. Rus'ansyah, S.Ag., M.Pd.",
                    'periode_mulai'      => 2025,
                    'periode_selesai'    => 2030,
                    'periode_label'      => '2025-2030',
                    'nomor_sk'           => '145.A/III/SK/PP-DMI/VII/2025',
                    'berlaku_sampai'     => '2030-07-31',
                    'alamat_sekretariat' => 'Jl. G. Obos Induk No 1A Komplek Perum Pemda, Kel. Menteng, Kota Palangka Raya',
                    'email'              => 'kalteng@dmikalteng.com',
                    'kontak_resmi'       => '0812 5096 181 / 0813 4977 5319'
                ));
                $cnt_prov_pg = (int)$db->where('kabupaten_kota_id', 0)->count_all_results('pd_dmi_pengurus');
                if ($cnt_prov_pg === 0) {
                    $seed_prov_pg = array(
                        array('Ketua Umum', 'H. Agustiar Sabran, S.I.Kom.', 10),
                        array('Ketua Harian', 'Prof. Dr. H. Bulkani, M.Pd', 20),
                        array('Sekretaris', "Dr. H. Rus'ansyah, S.Ag., M.Pd.", 30)
                    );
                    foreach ($seed_prov_pg as $spg) {
                        $db->insert('pd_dmi_pengurus', array(
                            'kabupaten_kota_id' => 0,
                            'kelompok'          => 'Pengurus',
                            'jabatan'           => $spg[0],
                            'nama_lengkap'      => $spg[1],
                            'urutan'            => $spg[2],
                            'is_active'         => 1
                        ));
                    }
                }
            }
        }

        // 19. Rapikan nomor urutan pd_dmi_pengurus menjadi 1, 2, 3, dst. per wilayah (Provinsi & Kab/Kota)
        if ($db->table_exists('pd_dmi_pengurus')) {
            $kabs_pg = $db->query('SELECT DISTINCT kabupaten_kota_id FROM pd_dmi_pengurus')->result();
            foreach ($kabs_pg as $kp) {
                $kid_p = (int)$kp->kabupaten_kota_id;
                $rows_p = $db->select('id')->from('pd_dmi_pengurus')
                    ->where('kabupaten_kota_id', $kid_p)
                    ->order_by('urutan', 'ASC')->order_by('id', 'ASC')
                    ->get()->result();
                $seq = 1;
                foreach ($rows_p as $rp) {
                    $db->where('id', (int)$rp->id)->update('pd_dmi_pengurus', array('urutan' => $seq));
                    $seq++;
                }
            }
        }

        // 20. Modul Operasional Harian Takmir ("Kantor Digital Masjid"):
        // 20a. Jadwal Imam, Khatib & Muadzin Jumat (dengan pengingat WhatsApp & penanda butuh pengganti)
        $db->query("
            CREATE TABLE IF NOT EXISTS `jadwal_imam_khatib` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `rumah_ibadah_id` INT UNSIGNED NOT NULL,
              `tanggal_jumat` DATE NOT NULL,
              `nama_khatib` VARCHAR(150) NOT NULL,
              `hp_khatib` VARCHAR(35) DEFAULT NULL,
              `nama_imam` VARCHAR(150) DEFAULT NULL,
              `hp_imam` VARCHAR(35) DEFAULT NULL,
              `nama_muadzin` VARCHAR(150) DEFAULT NULL,
              `hp_muadzin` VARCHAR(35) DEFAULT NULL,
              `tema_khutbah` VARCHAR(220) DEFAULT NULL,
              `status_konfirmasi` ENUM('terjadwal','terkonfirmasi','butuh_pengganti','digantikan') NOT NULL DEFAULT 'terjadwal',
              `catatan` VARCHAR(255) DEFAULT NULL,
              `created_by` INT UNSIGNED DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_jik_masjid_tgl` (`rumah_ibadah_id`, `tanggal_jumat`),
              KEY `idx_jik_tgl` (`tanggal_jumat`, `status_konfirmasi`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 20b. Bursa / Koordinasi Imam & Khatib Pengganti antar-Masjid se-Kabupaten/Kota
        $db->query("
            CREATE TABLE IF NOT EXISTS `bursa_khatib` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `kabupaten_kota_id` INT UNSIGNED NOT NULL,
              `rumah_ibadah_id` INT UNSIGNED DEFAULT NULL,
              `nama_lengkap` VARCHAR(150) NOT NULL,
              `peran` ENUM('Khatib','Imam','Imam & Khatib') NOT NULL DEFAULT 'Imam & Khatib',
              `no_hp` VARCHAR(35) NOT NULL,
              `wilayah_jangkauan` VARCHAR(180) DEFAULT NULL,
              `spesialisasi` VARCHAR(180) DEFAULT NULL,
              `status_siap` ENUM('siap','terjadwal','nonaktif') NOT NULL DEFAULT 'siap',
              `catatan` VARCHAR(255) DEFAULT NULL,
              `created_by` INT UNSIGNED DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_bk_kab_st` (`kabupaten_kota_id`, `status_siap`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 20c. Bank Template Surat & Administrasi Otomatis (Kop Surat Masjid -> PDF)
        $db->query("
            CREATE TABLE IF NOT EXISTS `surat_masjid` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `rumah_ibadah_id` INT UNSIGNED NOT NULL,
              `jenis_surat` VARCHAR(40) NOT NULL DEFAULT 'undangan_rapat',
              `nomor_surat` VARCHAR(120) NOT NULL,
              `tanggal_surat` DATE NOT NULL,
              `perihal` VARCHAR(220) NOT NULL,
              `kepada` VARCHAR(200) DEFAULT NULL,
              `isi_data_json` LONGTEXT DEFAULT NULL,
              `penandatangan_nama` VARCHAR(150) DEFAULT NULL,
              `penandatangan_jabatan` VARCHAR(120) DEFAULT NULL,
              `sekretaris_nama` VARCHAR(150) DEFAULT NULL,
              `created_by` INT UNSIGNED DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_sm_ri_tgl` (`rumah_ibadah_id`, `tanggal_surat`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 20d. Inventaris & Pengingat Perawatan Aset Masjid
        $db->query("
            CREATE TABLE IF NOT EXISTS `inventaris_masjid` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `rumah_ibadah_id` INT UNSIGNED NOT NULL,
              `kode_aset` VARCHAR(50) DEFAULT NULL,
              `nama_aset` VARCHAR(160) NOT NULL,
              `kategori` VARCHAR(60) NOT NULL DEFAULT 'Elektronik & AC',
              `jumlah` INT UNSIGNED NOT NULL DEFAULT 1,
              `kondisi` ENUM('Baik','Perlu Servis','Rusak') NOT NULL DEFAULT 'Baik',
              `lokasi_ruang` VARCHAR(120) DEFAULT NULL,
              `interval_hari` INT UNSIGNED NOT NULL DEFAULT 90,
              `terakhir_servis` DATE DEFAULT NULL,
              `jadwal_servis_berikutnya` DATE DEFAULT NULL,
              `catatan` VARCHAR(255) DEFAULT NULL,
              `created_by` INT UNSIGNED DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_inv_ri_due` (`rumah_ibadah_id`, `jadwal_servis_berikutnya`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 20e. Kalkulator & Distribusi Zakat / Kurban + Kupon Antrean QR Code
        $db->query("
            CREATE TABLE IF NOT EXISTS `zakat_kurban_kampanye` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `rumah_ibadah_id` INT UNSIGNED NOT NULL,
              `tipe` ENUM('zakat_fitrah','zakat_mal','kurban') NOT NULL DEFAULT 'zakat_fitrah',
              `judul` VARCHAR(180) NOT NULL,
              `tahun_hijriah` VARCHAR(30) DEFAULT NULL,
              `tanggal_pelaksanaan` DATE DEFAULT NULL,
              `harga_beras_per_kg` DECIMAL(12,2) NOT NULL DEFAULT 15000.00,
              `berat_fitrah_kg` DECIMAL(5,2) NOT NULL DEFAULT 2.50,
              `jumlah_rt` INT UNSIGNED NOT NULL DEFAULT 4,
              `tampil_publik` TINYINT(1) NOT NULL DEFAULT 1,
              `catatan` VARCHAR(255) DEFAULT NULL,
              `created_by` INT UNSIGNED DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_zkk_ri_tipe` (`rumah_ibadah_id`, `tipe`, `tampil_publik`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $db->query("
            CREATE TABLE IF NOT EXISTS `zakat_kurban_donatur` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `kampanye_id` INT UNSIGNED NOT NULL,
              `rumah_ibadah_id` INT UNSIGNED NOT NULL,
              `nama` VARCHAR(150) NOT NULL,
              `no_hp` VARCHAR(35) DEFAULT NULL,
              `rt_rw` VARCHAR(40) DEFAULT NULL,
              `jumlah_jiwa` INT UNSIGNED NOT NULL DEFAULT 1,
              `jenis_hewan` VARCHAR(40) NOT NULL DEFAULT 'Beras',
              `berat_kg` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
              `nominal_rp` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
              `keterangan` VARCHAR(255) DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_zkd_kamp` (`kampanye_id`, `rumah_ibadah_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $db->query("
            CREATE TABLE IF NOT EXISTS `zakat_kurban_distribusi` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `kampanye_id` INT UNSIGNED NOT NULL,
              `rumah_ibadah_id` INT UNSIGNED NOT NULL,
              `kode_kupon` VARCHAR(40) NOT NULL,
              `nama_penerima` VARCHAR(150) NOT NULL,
              `rt_rw` VARCHAR(40) DEFAULT NULL,
              `kategori_mustahik` VARCHAR(50) NOT NULL DEFAULT 'Warga Umum',
              `jatah_paket` VARCHAR(80) DEFAULT NULL,
              `status_ambil` ENUM('belum','sudah') NOT NULL DEFAULT 'belum',
              `diambil_at` DATETIME DEFAULT NULL,
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_zkdist_kode` (`kode_kupon`),
              KEY `idx_zkdist_kamp` (`kampanye_id`, `status_ambil`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // 21. Ubah kolom kegiatan_masjid.kategori dari ENUM ke VARCHAR(80) agar mendukung kategori "Lainnya (Isi Sendiri)" untuk semua role
        if ($db->table_exists('kegiatan_masjid')) {
            $col_kg = $db->query("SHOW COLUMNS FROM `kegiatan_masjid` LIKE 'kategori'")->row();
            if ($col_kg && stripos((string)$col_kg->Type, 'enum') !== FALSE) {
                $db->query("ALTER TABLE `kegiatan_masjid` MODIFY COLUMN `kategori` VARCHAR(80) NOT NULL DEFAULT 'Kajian Rutin'");
            }
        }
        // Bersihkan pengaturan lama bursa_khatib (kini digabung ke imam_khatib) & reset posisi sidebar imam_khatib agar masuk ke Operasional
        if ($db->table_exists('feature_settings')) {
            $db->where('feature_key', 'bursa_khatib')->delete('feature_settings');
        }
        if ($db->table_exists('sidebar_settings')) {
            $db->where('menu_key', 'imam_khatib')->delete('sidebar_settings');
        }

        // 22. Tabel portal_layout_settings (Susunan Portal Publik Vertikal & Horizontal oleh Dewaman)
        $db->query("
            CREATE TABLE IF NOT EXISTS `portal_layout_settings` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `setting_key` VARCHAR(60) NOT NULL,
              `config_json` MEDIUMTEXT NOT NULL,
              `updated_by` INT UNSIGNED DEFAULT NULL,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_pls_key` (`setting_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        @file_put_contents($flag_file, date('Y-m-d H:i:s'));
    }
}
