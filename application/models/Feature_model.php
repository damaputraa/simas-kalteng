<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Kontrol Menu & Fitur (Dikelola khusus oleh Role Dewaman)
 * Mengatur aktif/nonaktif menu dan fitur pada akun Admin Prov. (PW DMI),
 * Admin Kab/Kota (PD DMI), Admin Masjid, dan fitur opsional Portal Publik.
 */
class Feature_model extends CI_Model
{
    /** @var array|null */
    private static $cache = NULL;

    public static function registry()
    {
        return array(
            'super_admin' => array(
                'label' => 'Admin Prov. (PW DMI)',
                'desc'  => 'Atur menu dan fitur yang aktif pada akun Admin Prov. (PW DMI Prov Kalteng).',
                'items' => array(
                    'pengumuman'          => array('label' => 'Pengumuman & Edaran',        'icon' => 'fa-solid fa-bullhorn',          'desc' => 'Kirim dan kelola pengumuman ke Kab/Kota & Masjid'),
                    'rumah_ibadah'        => array('label' => 'Masjid & Mushalla',           'icon' => 'fa-solid fa-mosque',            'desc' => 'Kelola direktori profil masjid & mushalla'),
                    'sdm'                 => array('label' => 'Pengurus & Marbot Masjid',    'icon' => 'fa-solid fa-people-group',      'desc' => 'Kelola data SDM pengurus, imam & marbot'),
                    'pengajuan'           => array('label' => 'Pengajuan & Berkas',          'icon' => 'fa-solid fa-inbox',             'desc' => 'Tinjau pengajuan, template Google Drive, pencairan & LPJ'),
                    'verifikasi'          => array('label' => 'Verifikasi Profil',           'icon' => 'fa-solid fa-clipboard-check',   'desc' => 'Verifikasi final profil masjid & mushalla'),
                    'kas'                 => array('label' => 'Kas Masjid & Mushalla',       'icon' => 'fa-solid fa-wallet',            'desc' => 'Pantau dan kelola buku kas per masjid/mushalla'),
                    'kegiatan'            => array('label' => 'Jadwal Kegiatan',             'icon' => 'fa-solid fa-calendar-days',     'desc' => 'Kelola dan pantau jadwal kegiatan masjid/mushalla'),
                    'laporan'             => array('label' => 'Laporan & Export',            'icon' => 'fa-solid fa-file-export',       'desc' => 'Monitoring laporan rinci & ekspor Excel/PDF'),
                    'undangan_akun'       => array('label' => 'Link Buat Akun Masjid',       'icon' => 'fa-solid fa-user-plus',         'desc' => 'Buat tautan khusus pembuatan akun pengurus masjid'),
                    'program'             => array('label' => 'Tayangan DMI (YouTube)',      'icon' => 'fa-brands fa-youtube',          'desc' => 'Kelola katalog video Tayangan DMI'),
                    'tulisan'             => array('label' => 'Artikel Kemasjidan',          'icon' => 'fa-solid fa-book-open',         'desc' => 'Kelola artikel kemasjidan per masjid/mushalla'),
                    'artikel'             => array('label' => 'Info Terkini / Berita',       'icon' => 'fa-solid fa-newspaper',         'desc' => 'Kelola berita & informasi portal publik'),
                    'pertanyaan'          => array('label' => 'Kelola FAQ',                  'icon' => 'fa-solid fa-circle-question',   'desc' => 'Kelola daftar pertanyaan umum (FAQ)'),
                    'pesan'               => array('label' => 'Pesan Kontak',                'icon' => 'fa-solid fa-envelope',          'desc' => 'Kotak masuk pesan dari portal publik'),
                    'master_wilayah'      => array('label' => 'Master Wilayah Kalteng',      'icon' => 'fa-solid fa-map-location-dot',  'desc' => 'Master Kabupaten/Kota, Kecamatan, Kelurahan'),
                    'master_tipologi'     => array('label' => 'Master Tipologi',             'icon' => 'fa-solid fa-tags',              'desc' => 'Master klasifikasi tipologi masjid/mushalla'),
                    'master_fasilitas'    => array('label' => 'Master Fasilitas',            'icon' => 'fa-solid fa-list-check',        'desc' => 'Master sarana dan fasilitas'),
                    'master_status_tanah' => array('label' => 'Master Status Tanah',         'icon' => 'fa-solid fa-file-contract',     'desc' => 'Master legalitas status tanah'),
                    'users'               => array('label' => 'Manajemen User',              'icon' => 'fa-solid fa-users-gear',        'desc' => 'Kelola akun pengguna sistem'),
                    'audit'               => array('label' => 'Audit Log',                   'icon' => 'fa-solid fa-shield-halved',     'desc' => 'Riwayat aktivitas keamanan & kesiapan hosting'),
                    // Fitur Unduh Data (Excel, PDF) & Import Excel per Menu (Default: disembunyikan)
                    'ri_import_excel'      => array('group' => 'export_import', 'default' => 0, 'label' => 'Masjid & Mushalla: Template & Import Excel', 'icon' => 'fa-solid fa-file-import', 'desc' => 'Unduh template Excel ber-dropdown dan unggah/import data Masjid & Mushalla'),
                    'ri_export_pdf'        => array('group' => 'export_import', 'default' => 0, 'label' => 'Masjid & Mushalla: Cetak / Unduh PDF Profil', 'icon' => 'fa-solid fa-file-pdf', 'desc' => 'Tombol cetak & unduh PDF profil pada daftar dan detail Masjid/Mushalla'),
                    'sdm_export_excel'     => array('group' => 'export_import', 'default' => 0, 'label' => 'Pengurus & Marbot: Unduh Data Excel', 'icon' => 'fa-solid fa-file-excel', 'desc' => 'Tombol export daftar pengurus & marbot ke format Excel (.xlsx)'),
                    'sdm_import_excel'     => array('group' => 'export_import', 'default' => 0, 'label' => 'Pengurus & Marbot: Template & Import Excel', 'icon' => 'fa-solid fa-file-import', 'desc' => 'Unduh template dan import massal pengurus & marbot (.xlsx)'),
                    'kas_export_excel'     => array('group' => 'export_import', 'default' => 0, 'label' => 'Kas Keuangan: Unduh Data Excel', 'icon' => 'fa-solid fa-file-excel', 'desc' => 'Tombol export rekap & buku kas keuangan ke Excel (.xlsx)'),
                    'laporan_export_excel' => array('group' => 'export_import', 'default' => 0, 'label' => 'Laporan: Export Laporan Excel (.xlsx)', 'icon' => 'fa-solid fa-file-excel', 'desc' => 'Tombol export laporan rekap/kegiatan/pengajuan/perubahan ke Excel'),
                    'laporan_export_pdf'   => array('group' => 'export_import', 'default' => 0, 'label' => 'Laporan: Export Laporan PDF Resmi', 'icon' => 'fa-solid fa-file-pdf', 'desc' => 'Tombol export/cetak laporan resmi dalam format PDF')
                )
            ),
            'admin_kabkota' => array(
                'label' => 'Admin Kab/Kota (PD DMI)',
                'desc'  => 'Atur menu dan fitur yang aktif pada akun Admin Kab/Kota (PD DMI).',
                'items' => array(
                    'pengumuman'    => array('label' => 'Pengumuman Wilayah',         'icon' => 'fa-solid fa-bullhorn',          'desc' => 'Terima & kirim pengumuman ke pengurus masjid wilayah'),
                    'rumah_ibadah'  => array('label' => 'Masjid & Mushalla Wilayah',  'icon' => 'fa-solid fa-mosque',            'desc' => 'Tambah, ubah & kelola data masjid/mushalla di Kab/Kota'),
                    'pengajuan'     => array('label' => 'Pengajuan, Berkas & LPJ',    'icon' => 'fa-solid fa-share-from-square', 'desc' => 'Verifikasi pengajuan masjid, teruskan ke Provinsi, unggah LPJ & unduh template'),
                    'undangan_akun' => array('label' => 'Link Buat Akun Masjid',      'icon' => 'fa-solid fa-user-plus',         'desc' => 'Kirim link & instruksi pembuatan akun pengurus masjid terdaftar'),
                    'kegiatan'      => array('label' => 'Jadwal Kegiatan Wilayah',    'icon' => 'fa-solid fa-calendar-days',     'desc' => 'Pantau & kelola jadwal kegiatan masjid di wilayah Kab/Kota'),
                    'tulisan'       => array('label' => 'Artikel Kemasjidan',         'icon' => 'fa-solid fa-book-open',         'desc' => 'Kelola & filter artikel per masjid/mushalla di wilayah'),
                    'laporan'       => array('label' => 'Laporan & Export Wilayah',   'icon' => 'fa-solid fa-file-export',       'desc' => 'Monitoring laporan masjid, kegiatan, pengajuan dana & perubahan identitas'),
                    // Fitur Unduh Data (Excel, PDF) & Import Excel per Menu (Default: disembunyikan)
                    'ri_import_excel'      => array('group' => 'export_import', 'default' => 0, 'label' => 'Masjid & Mushalla: Template & Import Excel', 'icon' => 'fa-solid fa-file-import', 'desc' => 'Unduh template Excel ber-dropdown dan import data Masjid/Mushalla wilayah'),
                    'ri_export_pdf'        => array('group' => 'export_import', 'default' => 0, 'label' => 'Masjid & Mushalla: Cetak / Unduh PDF Profil', 'icon' => 'fa-solid fa-file-pdf', 'desc' => 'Tombol cetak & unduh PDF profil pada daftar dan detail Masjid/Mushalla'),
                    'laporan_export_excel' => array('group' => 'export_import', 'default' => 0, 'label' => 'Laporan Wilayah: Export Excel (.xlsx)', 'icon' => 'fa-solid fa-file-excel', 'desc' => 'Tombol export laporan monitoring wilayah ke Excel (.xlsx)'),
                    'laporan_export_pdf'   => array('group' => 'export_import', 'default' => 0, 'label' => 'Laporan Wilayah: Export PDF Resmi', 'icon' => 'fa-solid fa-file-pdf', 'desc' => 'Tombol export/cetak laporan monitoring wilayah ke PDF')
                )
            ),
            'admin_masjid' => array(
                'label' => 'Admin Masjid (DKM / Takmir)',
                'desc'  => 'Atur menu dan fitur yang aktif pada akun Admin Masjid (DKM / Takmir).',
                'items' => array(
                    'pengumuman'   => array('label' => 'Pengumuman',             'icon' => 'fa-solid fa-bullhorn',      'desc' => 'Membaca pengumuman resmi PW DMI & PD DMI'),
                    'rumah_ibadah' => array('label' => 'Profil & Legalitas',     'icon' => 'fa-solid fa-mosque',        'desc' => 'Kelola profil, foto & dokumen legalitas masjid'),
                    'sdm'          => array('label' => 'Pengurus & Marbot',      'icon' => 'fa-solid fa-people-group',  'desc' => 'Kelola data pengurus, imam & marbot masjid'),
                    'kas'          => array('label' => 'Buku Kas Masjid',        'icon' => 'fa-solid fa-wallet',        'desc' => 'Catat pemasukan, pengeluaran & saldo kas'),
                    'kegiatan'     => array('label' => 'Jadwal & Kegiatan',      'icon' => 'fa-solid fa-calendar-days', 'desc' => 'Kelola jadwal khutbah & kegiatan masjid'),
                    'pengajuan'    => array('label' => 'Pengajuan & LPJ',        'icon' => 'fa-solid fa-file-arrow-up', 'desc' => 'Ajukan berkas ke Kab/Kota, unggah LPJ & unduh format'),
                    // Fitur Unduh Data (Excel, PDF) & Import Excel per Menu (Default: disembunyikan)
                    'ri_export_pdf'    => array('group' => 'export_import', 'default' => 0, 'label' => 'Profil Masjid: Cetak / Unduh PDF', 'icon' => 'fa-solid fa-file-pdf', 'desc' => 'Tombol cetak/unduh PDF profil masjid'),
                    'sdm_export_excel' => array('group' => 'export_import', 'default' => 0, 'label' => 'Pengurus & Marbot: Unduh Data Excel', 'icon' => 'fa-solid fa-file-excel', 'desc' => 'Tombol export data pengurus & marbot ke Excel (.xlsx)'),
                    'sdm_import_excel' => array('group' => 'export_import', 'default' => 0, 'label' => 'Pengurus & Marbot: Template & Import Excel', 'icon' => 'fa-solid fa-file-import', 'desc' => 'Tombol unduh template dan import Excel pengurus & marbot'),
                    'kas_export_excel' => array('group' => 'export_import', 'default' => 0, 'label' => 'Buku Kas Masjid: Unduh Data Excel', 'icon' => 'fa-solid fa-file-excel', 'desc' => 'Tombol export buku kas masjid ke Excel (.xlsx)')
                )
            ),
            'public' => array(
                'label' => 'Portal Publik',
                'desc'  => 'Kontrol fitur tambahan pada halaman web utama / portal publik.',
                'items' => array(
                    'public_pendaftaran_masjid' => array(
                        'label'   => 'Halaman Pendaftaran Masjid / Mushalla di Web Publik',
                        'icon'    => 'fa-solid fa-globe',
                        'desc'    => 'Secara default NONAKTIF agar pendaftaran & pengajuan hanya dilakukan melalui Panel Admin.',
                        'default' => 0
                    )
                )
            )
        );
    }

    private function _load_cache()
    {
        if (self::$cache !== NULL) {
            return;
        }
        self::$cache = array();
        if (!$this->db->table_exists('feature_settings')) {
            return;
        }
        foreach ($this->db->get('feature_settings')->result() as $row) {
            self::$cache[$row->role_slug][$row->feature_key] = ((int)$row->is_enabled === 1);
        }
    }

    public function clear_cache()
    {
        self::$cache = NULL;
    }

    public function is_enabled($role_slug, $feature_key)
    {
        // Dewaman selalu memiliki akses penuh ke semua fitur
        if ($role_slug === 'dewaman') {
            return TRUE;
        }
        $this->_load_cache();
        if (isset(self::$cache[$role_slug]) && array_key_exists($feature_key, self::$cache[$role_slug])) {
            return (bool)self::$cache[$role_slug][$feature_key];
        }
        $reg = self::registry();
        if (isset($reg[$role_slug]['items'][$feature_key]['default'])) {
            return (bool)$reg[$role_slug]['items'][$feature_key]['default'];
        }
        return TRUE;
    }

    public function get_role_map($role_slug)
    {
        $reg = self::registry();
        $out = array();
        if (!isset($reg[$role_slug]['items'])) {
            return $out;
        }
        foreach ($reg[$role_slug]['items'] as $key => $meta) {
            $out[$key] = $this->is_enabled($role_slug, $key);
        }
        return $out;
    }

    public function save_role_features($role_slug, $enabled_keys, $user_id = NULL)
    {
        $reg = self::registry();
        if (!isset($reg[$role_slug]['items'])) {
            return FALSE;
        }
        $enabled_set = is_array($enabled_keys) ? array_flip($enabled_keys) : array();
        $this->db->trans_start();
        foreach ($reg[$role_slug]['items'] as $key => $meta) {
            $val = isset($enabled_set[$key]) ? 1 : 0;
            $existing = $this->db->get_where('feature_settings', array(
                'role_slug'   => $role_slug,
                'feature_key' => $key
            ))->row();
            if ($existing) {
                $this->db->where('id', (int)$existing->id)->update('feature_settings', array(
                    'is_enabled' => $val,
                    'updated_by' => $user_id
                ));
            } else {
                $this->db->insert('feature_settings', array(
                    'role_slug'   => $role_slug,
                    'feature_key' => $key,
                    'is_enabled'  => $val,
                    'updated_by'  => $user_id
                ));
            }
        }
        $this->db->trans_complete();
        $this->clear_cache();
        return $this->db->trans_status();
    }
}
