<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Kontrol Menu, Fitur, Susunan Sidebar, Nama Menu & Teks UI
 * Dikelola khusus oleh Role Dewaman (Master Administrator).
 */
class Feature_model extends CI_Model
{
    /** @var array|null */
    private static $cache = NULL;
    /** @var array|null */
    private static $sidebar_cache = NULL;
    /** @var array|null */
    private static $text_key_cache = NULL;
    /** @var array|null */
    private static $phrase_cache = NULL;

    public static function registry()
    {
        return array(
            'super_admin' => array(
                'label' => 'Admin Prov. (PW DMI)',
                'desc'  => 'Atur menu dan fitur yang aktif pada akun Admin Prov. (PW DMI Prov Kalteng).',
                'items' => array(
                    'pengumuman'          => array('label' => 'Pengumuman & Edaran',        'icon' => 'fa-solid fa-bullhorn',          'desc' => 'Kirim dan kelola pengumuman ke Kab/Kota & Masjid'),
                    'pd_dmi'              => array('label' => 'PD DMI Kab/Kota',             'icon' => 'fa-solid fa-sitemap',           'desc' => 'Kelola struktur organisasi, profil sekretariat, arsip SK, & PC DMI 14 Kab/Kota'),
                    'rumah_ibadah'        => array('label' => 'Masjid & Mushalla',           'icon' => 'fa-solid fa-mosque',            'desc' => 'Kelola direktori profil masjid & mushalla'),
                    'sdm'                 => array('label' => 'Pengurus & Marbot Masjid',    'icon' => 'fa-solid fa-people-group',      'desc' => 'Kelola data SDM pengurus, imam & marbot'),
                    'pengajuan'           => array('label' => 'Pengajuan & Berkas',          'icon' => 'fa-solid fa-inbox',             'desc' => 'Tinjau pengajuan, template Google Drive, pencairan & LPJ'),
                    'verifikasi'          => array('label' => 'Verifikasi Profil',           'icon' => 'fa-solid fa-clipboard-check',   'desc' => 'Verifikasi final profil masjid & mushalla'),
                    'kas'                 => array('label' => 'Kas Masjid & Mushalla',       'icon' => 'fa-solid fa-wallet',            'desc' => 'Pantau dan kelola buku kas per masjid/mushalla'),
                    'kegiatan'            => array('label' => 'Jadwal Kegiatan',             'icon' => 'fa-solid fa-calendar-days',     'desc' => 'Kelola dan pantau jadwal kegiatan masjid/mushalla'),
                    'laporan'             => array('label' => 'Laporan & Export',            'icon' => 'fa-solid fa-file-export',       'desc' => 'Monitoring laporan rinci & ekspor Excel/PDF'),
                    'undangan_akun'          => array('label' => 'Link Buat Akun Masjid',       'icon' => 'fa-solid fa-user-plus',         'desc' => 'Buat tautan khusus pembuatan akun pengurus masjid'),
                    'undangan_akun_whatsapp' => array('label' => 'Link Akun Masjid: Kirim via WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'desc' => 'Aktifkan/nonaktifkan tombol Kirim via WhatsApp pada menu Buat Link Akun Pengurus Masjid', 'default' => 1),
                    'upload_compress_aid'    => array('label' => 'Upload File: Fitur Kompres PDF/JPG/PNG', 'icon' => 'fa-solid fa-compress', 'desc' => 'Tampilkan atau sembunyikan kotak link kompres PDF, JPG, PNG & panduan bantuan kompres di bawah kolom unggah file', 'default' => 0),
                    'program'             => array('label' => 'Tayangan DMI (YouTube)',      'icon' => 'fa-brands fa-youtube',          'desc' => 'Kelola katalog video Tayangan DMI'),
                    'tulisan'             => array('label' => 'Artikel Kemasjidan',          'icon' => 'fa-solid fa-book-open',         'desc' => 'Kelola artikel kemasjidan per masjid/mushalla'),
                    'artikel'             => array('label' => 'Info Terkini / Berita',       'icon' => 'fa-solid fa-newspaper',         'desc' => 'Kelola berita & informasi portal publik'),
                    'pertanyaan'          => array('label' => 'Kelola FAQ',                  'icon' => 'fa-solid fa-circle-question',   'desc' => 'Kelola daftar pertanyaan umum (FAQ)'),
                    'pesan'               => array('label' => 'Pesan Kontak',                'icon' => 'fa-solid fa-envelope',          'desc' => 'Kotak masuk pesan dari portal publik'),
                    'sosmed'              => array('label' => 'Media Sosial',                'icon' => 'fa-solid fa-share-nodes',       'desc' => 'Tambahkan & kelola tautan media sosial resmi'),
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
                    'laporan_export_pdf'   => array('group' => 'export_import', 'default' => 0, 'label' => 'Laporan: Export Laporan PDF Resmi', 'icon' => 'fa-solid fa-file-pdf', 'desc' => 'Tombol export/cetak laporan resmi dalam format PDF'),
                    'pd_dmi_export_excel'  => array('group' => 'export_import', 'default' => 0, 'label' => 'PD DMI Kab/Kota: Export Excel (.xlsx)', 'icon' => 'fa-solid fa-file-excel', 'desc' => 'Tombol export rekap PD DMI 14 Kab/Kota ke Excel (.xlsx)'),
                    'pd_dmi_export_pdf'    => array('group' => 'export_import', 'default' => 0, 'label' => 'PD DMI Kab/Kota: Export PDF Resmi', 'icon' => 'fa-solid fa-file-pdf', 'desc' => 'Tombol export/cetak rekap PD DMI 14 Kab/Kota ke PDF')
                )
            ),
            'admin_kabkota' => array(
                'label' => 'Admin Kab/Kota (PD DMI)',
                'desc'  => 'Atur menu dan fitur yang aktif pada akun Admin Kab/Kota (PD DMI).',
                'items' => array(
                    'pengumuman'    => array('label' => 'Pengumuman Wilayah',         'icon' => 'fa-solid fa-bullhorn',          'desc' => 'Terima & kirim pengumuman ke pengurus masjid wilayah'),
                    'pd_dmi'        => array('label' => 'Struktur PD DMI Wilayah',    'icon' => 'fa-solid fa-sitemap',           'desc' => 'Kelola profil sekretariat, struktur pengurus, SK & PC DMI Kab/Kota sendiri'),
                    'rumah_ibadah'  => array('label' => 'Masjid & Mushalla Wilayah',  'icon' => 'fa-solid fa-mosque',            'desc' => 'Tambah, ubah & kelola data masjid/mushalla di Kab/Kota'),
                    'pengajuan'     => array('label' => 'Pengajuan, Berkas & LPJ',    'icon' => 'fa-solid fa-share-from-square', 'desc' => 'Verifikasi pengajuan masjid, teruskan ke Provinsi, unggah LPJ & unduh template'),
                    'undangan_akun'          => array('label' => 'Link Buat Akun Masjid',      'icon' => 'fa-solid fa-user-plus',         'desc' => 'Kirim link & instruksi pembuatan akun pengurus masjid terdaftar'),
                    'undangan_akun_whatsapp' => array('label' => 'Link Akun Masjid: Kirim via WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'desc' => 'Aktifkan/nonaktifkan tombol Kirim via WhatsApp pada menu Buat Link Akun Pengurus Masjid', 'default' => 1),
                    'upload_compress_aid'    => array('label' => 'Upload File: Fitur Kompres PDF/JPG/PNG', 'icon' => 'fa-solid fa-compress', 'desc' => 'Tampilkan atau sembunyikan kotak link kompres PDF, JPG, PNG & panduan bantuan kompres di bawah kolom unggah file', 'default' => 0),
                    'kegiatan'      => array('label' => 'Jadwal Kegiatan Wilayah',    'icon' => 'fa-solid fa-calendar-days',     'desc' => 'Pantau & kelola jadwal kegiatan masjid di wilayah Kab/Kota'),
                    'tulisan'       => array('label' => 'Artikel Kemasjidan',         'icon' => 'fa-solid fa-book-open',         'desc' => 'Kelola & filter artikel per masjid/mushalla di wilayah'),
                    'laporan'       => array('label' => 'Laporan & Export Wilayah',   'icon' => 'fa-solid fa-file-export',       'desc' => 'Monitoring laporan masjid, kegiatan, pengajuan dana & perubahan identitas'),
                    'sosmed'        => array('label' => 'Media Sosial',               'icon' => 'fa-solid fa-share-nodes',       'desc' => 'Tambahkan & kelola tautan media sosial resmi PD DMI Kab/Kota'),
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
                    'kegiatan'     => array('label' => 'Jadwal & Kegiatan',      'icon' => 'fa-solid fa-calendar-days', 'desc' => 'Kelola jadwal kegiatan masjid'),
                    'tulisan'      => array('label' => 'Artikel Masjid',         'icon' => 'fa-solid fa-book-open',     'desc' => 'Tulis & kelola artikel atas nama masjid sendiri'),
                    'pengajuan'    => array('label' => 'Pengajuan & LPJ',        'icon' => 'fa-solid fa-file-arrow-up', 'desc' => 'Ajukan berkas ke Kab/Kota, unggah LPJ & unduh format'),
                    'sosmed'              => array('label' => 'Media Sosial',           'icon' => 'fa-solid fa-share-nodes',   'desc' => 'Tambahkan & kelola tautan media sosial resmi masjid/mushalla'),
                    'upload_compress_aid' => array('label' => 'Upload File: Fitur Kompres PDF/JPG/PNG', 'icon' => 'fa-solid fa-compress', 'desc' => 'Tampilkan atau sembunyikan kotak link kompres PDF, JPG, PNG & panduan bantuan kompres di bawah kolom unggah file', 'default' => 0),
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
                    ),
                    'public_pd_whatsapp' => array(
                        'label'   => 'Struktur Organisasi: Hubungi Pengurus PD DMI via WhatsApp',
                        'icon'    => 'fa-brands fa-whatsapp',
                        'desc'    => 'Tampilkan atau sembunyikan tombol Hubungi via WhatsApp kepada pengurus saat pengunjung membuka profil PD DMI Kab/Kota & PW DMI Provinsi.',
                        'default' => 1
                    ),
                    'upload_compress_aid' => array(
                        'label'   => 'Upload File Publik: Fitur Kompres PDF/JPG/PNG',
                        'icon'    => 'fa-solid fa-compress',
                        'desc'    => 'Tampilkan atau sembunyikan kotak link kompres PDF, JPG, PNG & panduan cara kompres pada formulir unggah di Portal Publik.',
                        'default' => 0
                    )
                )
            )
        );
    }

    /**
     * Daftar definisi default menu sidebar per role (untuk reorder & rename oleh Dewaman).
     */
    public static function sidebar_registry($role_slug = NULL)
    {
        $prov_items = array(
            'dashboard'           => array('label' => 'Dashboard',                  'icon' => 'fa-solid fa-house-chimney',      'url' => 'admin/dashboard',                'active' => array('dashboard'),                   'feature' => NULL,                  'badge' => NULL,                'group' => 'Utama'),
            'pengumuman'          => array('label' => 'Pengumuman',                 'icon' => 'fa-solid fa-bullhorn',           'url' => 'admin/pengumuman',               'active' => array('pengumuman'),                  'feature' => 'pengumuman',          'badge' => 'unread_pengumuman', 'group' => 'Utama'),
            'pd_dmi'              => array('label' => 'PD DMI Kab/Kota',            'icon' => 'fa-solid fa-sitemap',            'url' => 'admin/pd-dmi',                   'active' => array('pd_dmi'),                      'feature' => 'pd_dmi',              'badge' => NULL,                'group' => 'Operasional Provinsi'),
            'rumah_ibadah'        => array('label' => 'Masjid & Mushalla',          'icon' => 'fa-solid fa-mosque',             'url' => 'admin/rumah-ibadah',             'active' => array('rumah_ibadah', 'verifikasi'),  'feature' => 'rumah_ibadah',        'badge' => 'pending_verif',     'group' => 'Operasional Provinsi'),
            'kas'                 => array('label' => 'Kas Masjid & Mushalla',      'icon' => 'fa-solid fa-wallet',             'url' => 'admin/kas',                      'active' => array('kas'),                         'feature' => 'kas',                 'badge' => NULL,                'group' => 'Operasional Provinsi'),
            'kegiatan'            => array('label' => 'Jadwal Kegiatan',            'icon' => 'fa-solid fa-calendar-days',      'url' => 'admin/kegiatan',                 'active' => array('kegiatan'),                    'feature' => 'kegiatan',            'badge' => NULL,                'group' => 'Operasional Provinsi'),
            'sdm'                 => array('label' => 'Pengurus dan Marbot Masjid', 'icon' => 'fa-solid fa-people-group',       'url' => 'admin/sdm',                      'active' => array('sdm'),                         'feature' => 'sdm',                 'badge' => NULL,                'group' => 'Operasional Provinsi'),
            'pengajuan'           => array('label' => 'Pengajuan & Berkas',         'icon' => 'fa-solid fa-inbox',              'url' => 'admin/pengajuan',                'active' => array('pengajuan'),                   'feature' => 'pengajuan',           'badge' => 'pengajuan_open',    'group' => 'Operasional Provinsi'),
            'laporan'             => array('label' => 'Laporan & Export',           'icon' => 'fa-solid fa-file-export',        'url' => 'admin/laporan',                  'active' => array('laporan'),                     'feature' => 'laporan',             'badge' => NULL,                'group' => 'Operasional Provinsi'),
            'undangan_akun'       => array('label' => 'Buat Link Akun Masjid',      'icon' => 'fa-solid fa-user-plus',          'url' => 'admin/undangan-akun',            'active' => array('undangan_akun'),               'feature' => 'undangan_akun',       'badge' => NULL,                'group' => 'Operasional Provinsi'),
            'program'             => array('label' => 'Tayangan DMI',               'icon' => 'fa-brands fa-youtube',           'url' => 'admin/program',                  'active' => array('program'),                     'feature' => 'program',             'badge' => NULL,                'group' => 'Tayangan & Konten'),
            'tulisan'             => array('label' => 'Artikel',                    'icon' => 'fa-solid fa-book-open',          'url' => 'admin/tulisan',                  'active' => array('tulisan'),                     'feature' => 'tulisan',             'badge' => NULL,                'group' => 'Tayangan & Konten'),
            'artikel'             => array('label' => 'Info Terkini / Berita',      'icon' => 'fa-solid fa-newspaper',          'url' => 'admin/artikel',                  'active' => array('artikel'),                     'feature' => 'artikel',             'badge' => NULL,                'group' => 'Tayangan & Konten'),
            'pertanyaan'          => array('label' => 'Kelola FAQ',                 'icon' => 'fa-solid fa-circle-question',    'url' => 'admin/pertanyaan',               'active' => array('pertanyaan'),                  'feature' => 'pertanyaan',          'badge' => NULL,                'group' => 'Tayangan & Konten'),
            'pesan'               => array('label' => 'Pesan Kontak',               'icon' => 'fa-solid fa-envelope',           'url' => 'admin/pesan',                    'active' => array('pesan'),                       'feature' => 'pesan',               'badge' => 'pesan_unread',      'group' => 'Tayangan & Konten'),
            'sosmed'              => array('label' => 'Media Sosial',               'icon' => 'fa-solid fa-share-nodes',        'url' => 'admin/sosmed',                   'active' => array('sosmed'),                      'feature' => 'sosmed',              'badge' => NULL,                'group' => 'Tayangan & Konten'),
            'format_dokumen'      => array('label' => 'Template Format & LPJ',      'icon' => 'fa-brands fa-google-drive',      'url' => 'admin/pengajuan/format-dokumen', 'active' => array('format_dokumen'),              'feature' => 'pengajuan',           'badge' => NULL,                'group' => 'Master & Sistem'),
            'master_wilayah'      => array('label' => 'Wilayah Kalteng',            'icon' => 'fa-solid fa-map-location-dot',   'url' => 'admin/master/wilayah',           'active' => array('master_wilayah'),              'feature' => 'master_wilayah',      'badge' => NULL,                'group' => 'Master & Sistem'),
            'master_tipologi'     => array('label' => 'Tipologi',                   'icon' => 'fa-solid fa-tags',               'url' => 'admin/master/tipologi',          'active' => array('master_tipologi'),             'feature' => 'master_tipologi',     'badge' => NULL,                'group' => 'Master & Sistem'),
            'master_fasilitas'    => array('label' => 'Fasilitas',                  'icon' => 'fa-solid fa-list-check',         'url' => 'admin/master/fasilitas',         'active' => array('master_fasilitas'),            'feature' => 'master_fasilitas',    'badge' => NULL,                'group' => 'Master & Sistem'),
            'master_status_tanah' => array('label' => 'Status Tanah',               'icon' => 'fa-solid fa-file-contract',      'url' => 'admin/master/status-tanah',      'active' => array('master_status_tanah'),         'feature' => 'master_status_tanah', 'badge' => NULL,                'group' => 'Master & Sistem'),
            'users'               => array('label' => 'Manajemen User',             'icon' => 'fa-solid fa-users-gear',         'url' => 'admin/users',                    'active' => array('users'),                       'feature' => 'users',               'badge' => NULL,                'group' => 'Master & Sistem'),
            'audit'               => array('label' => 'Audit Log',                  'icon' => 'fa-solid fa-shield-halved',      'url' => 'admin/audit',                    'active' => array('audit'),                       'feature' => 'audit',               'badge' => NULL,                'group' => 'Master & Sistem'),
            'akun'                => array('label' => 'Keamanan Akun',              'icon' => 'fa-solid fa-key',                'url' => 'admin/akun',                     'active' => array('akun'),                        'feature' => NULL,                  'badge' => NULL,                'group' => 'Akun'),
            'portal_publik'       => array('label' => 'Portal Publik',              'icon' => 'fa-solid fa-arrow-up-right-from-square', 'url' => '',                        'active' => array(),                              'feature' => NULL,                  'badge' => NULL,                'group' => 'Akun', 'target' => '_blank')
        );

        $dewaman_items = array_merge(
            array(
                'dashboard'   => $prov_items['dashboard'],
                'fitur_akses' => array('label' => 'Kontrol Menu & Fitur', 'icon' => 'fa-solid fa-sliders', 'url' => 'admin/fitur-akses', 'active' => array('fitur_akses'), 'feature' => NULL, 'badge' => 'master_badge', 'group' => 'Master Kontrol Dewaman')
            ),
            array_diff_key($prov_items, array('dashboard' => TRUE))
        );

        $kab_items = array(
            'dashboard'      => array('label' => 'Dashboard',               'icon' => 'fa-solid fa-house-chimney',      'url' => 'admin/dashboard',                'active' => array('dashboard'),      'feature' => NULL,            'badge' => NULL,                'group' => 'Utama'),
            'pengumuman'     => array('label' => 'Pengumuman',              'icon' => 'fa-solid fa-bullhorn',           'url' => 'admin/pengumuman',               'active' => array('pengumuman'),     'feature' => 'pengumuman',    'badge' => 'unread_pengumuman', 'group' => 'Utama'),
            'pd_dmi'         => array('label' => 'Struktur PD DMI Saya',    'icon' => 'fa-solid fa-sitemap',            'url' => 'admin/pd-dmi',                   'active' => array('pd_dmi'),         'feature' => 'pd_dmi',        'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'rumah_ibadah'   => array('label' => 'Masjid & Mushalla',       'icon' => 'fa-solid fa-mosque',             'url' => 'admin/rumah-ibadah',             'active' => array('rumah_ibadah'),   'feature' => 'rumah_ibadah',  'badge' => 'pending_count',     'group' => 'Wilayah PD DMI Kab/Kota'),
            'pengajuan'      => array('label' => 'Pengajuan & Berkas',      'icon' => 'fa-solid fa-share-from-square',  'url' => 'admin/pengajuan',                'active' => array('pengajuan'),      'feature' => 'pengajuan',     'badge' => 'pengajuan_kab',     'group' => 'Wilayah PD DMI Kab/Kota'),
            'format_dokumen' => array('label' => 'Format Pengajuan & LPJ',  'icon' => 'fa-solid fa-file-arrow-down',    'url' => 'admin/pengajuan/format-dokumen', 'active' => array('format_dokumen'), 'feature' => 'pengajuan',     'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota', 'require_templates' => TRUE),
            'undangan_akun'  => array('label' => 'Buat Link Akun Masjid',   'icon' => 'fa-solid fa-user-plus',          'url' => 'admin/undangan-akun',            'active' => array('undangan_akun'),  'feature' => 'undangan_akun', 'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'kegiatan'       => array('label' => 'Jadwal Kegiatan',         'icon' => 'fa-solid fa-calendar-days',      'url' => 'admin/kegiatan',                 'active' => array('kegiatan'),       'feature' => 'kegiatan',      'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'tulisan'        => array('label' => 'Artikel',                 'icon' => 'fa-solid fa-book-open',          'url' => 'admin/tulisan',                  'active' => array('tulisan'),        'feature' => 'tulisan',       'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'laporan'        => array('label' => 'Laporan & Export',        'icon' => 'fa-solid fa-file-export',        'url' => 'admin/laporan',                  'active' => array('laporan'),        'feature' => 'laporan',       'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'sosmed'         => array('label' => 'Media Sosial',            'icon' => 'fa-solid fa-share-nodes',        'url' => 'admin/sosmed',                   'active' => array('sosmed'),         'feature' => 'sosmed',        'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'akun'           => array('label' => 'Keamanan Akun',           'icon' => 'fa-solid fa-key',                'url' => 'admin/akun',                     'active' => array('akun'),           'feature' => NULL,            'badge' => NULL,                'group' => 'Akun'),
            'portal_publik'  => array('label' => 'Portal Publik',           'icon' => 'fa-solid fa-arrow-up-right-from-square', 'url' => '',                        'active' => array(),                 'feature' => NULL,            'badge' => NULL,                'group' => 'Akun', 'target' => '_blank')
        );

        $masjid_items = array(
            'dashboard'      => array('label' => 'Dashboard',               'icon' => 'fa-solid fa-house-chimney',      'url' => 'admin/dashboard',                'active' => array('dashboard'),      'feature' => NULL,            'badge' => NULL,                'group' => 'Utama'),
            'pengumuman'     => array('label' => 'Pengumuman',              'icon' => 'fa-solid fa-bullhorn',           'url' => 'admin/pengumuman',               'active' => array('pengumuman'),     'feature' => 'pengumuman',    'badge' => 'unread_pengumuman', 'group' => 'Utama'),
            'rumah_ibadah'   => array('label' => 'Profil & Legalitas',      'icon' => 'fa-solid fa-mosque',             'url' => 'admin/masjid-saya',              'active' => array('rumah_ibadah'),   'feature' => 'rumah_ibadah',  'badge' => NULL,                'group' => 'Manajemen Masjid Saya'),
            'sdm'            => array('label' => 'Pengurus & Marbot',       'icon' => 'fa-solid fa-people-group',       'url' => 'admin/sdm',                      'active' => array('sdm'),            'feature' => 'sdm',           'badge' => NULL,                'group' => 'Manajemen Masjid Saya'),
            'kas'            => array('label' => 'Buku Kas Masjid',         'icon' => 'fa-solid fa-wallet',             'url' => 'admin/kas',                      'active' => array('kas'),            'feature' => 'kas',           'badge' => NULL,                'group' => 'Manajemen Masjid Saya'),
            'kegiatan'       => array('label' => 'Jadwal & Kegiatan',       'icon' => 'fa-solid fa-calendar-days',      'url' => 'admin/kegiatan',                 'active' => array('kegiatan'),       'feature' => 'kegiatan',      'badge' => NULL,                'group' => 'Manajemen Masjid Saya'),
            'tulisan'        => array('label' => 'Artikel Masjid',          'icon' => 'fa-solid fa-book-open',          'url' => 'admin/tulisan',                  'active' => array('tulisan'),        'feature' => 'tulisan',       'badge' => NULL,                'group' => 'Manajemen Masjid Saya'),
            'pengajuan'      => array('label' => 'Pengajuan & LPJ',         'icon' => 'fa-solid fa-file-arrow-up',      'url' => 'admin/pengajuan',                'active' => array('pengajuan'),      'feature' => 'pengajuan',     'badge' => 'pengajuan_open',    'group' => 'Manajemen Masjid Saya'),
            'format_dokumen' => array('label' => 'Format Pengajuan & LPJ',  'icon' => 'fa-solid fa-file-arrow-down',    'url' => 'admin/pengajuan/format-dokumen', 'active' => array('format_dokumen'), 'feature' => 'pengajuan',     'badge' => NULL,                'group' => 'Manajemen Masjid Saya', 'require_templates' => TRUE),
            'sosmed'         => array('label' => 'Media Sosial',            'icon' => 'fa-solid fa-share-nodes',        'url' => 'admin/sosmed',                   'active' => array('sosmed'),         'feature' => 'sosmed',        'badge' => NULL,                'group' => 'Manajemen Masjid Saya'),
            'akun'           => array('label' => 'Keamanan Akun',           'icon' => 'fa-solid fa-key',                'url' => 'admin/akun',                     'active' => array('akun'),           'feature' => NULL,            'badge' => NULL,                'group' => 'Akun'),
            'portal_publik'  => array('label' => 'Portal Publik',           'icon' => 'fa-solid fa-arrow-up-right-from-square', 'url' => '',                        'active' => array(),                 'feature' => NULL,            'badge' => NULL,                'group' => 'Akun', 'target' => '_blank')
        );

        $all = array(
            'super_admin'   => array('label' => 'Admin Prov. (PW DMI)',       'items' => $prov_items),
            'admin_kabkota' => array('label' => 'Admin Kab/Kota (PD DMI)',    'items' => $kab_items),
            'admin_masjid'  => array('label' => 'Admin Masjid (DKM / Takmir)','items' => $masjid_items),
            'dewaman'       => array('label' => 'Dewaman (Master Admin)',     'items' => $dewaman_items)
        );

        if ($role_slug !== NULL) {
            return isset($all[$role_slug]) ? $all[$role_slug] : $all['super_admin'];
        }
        return $all;
    }

    /**
     * Katalog teks/kalimat/tombol utama yang bisa diubah langsung oleh Dewaman.
     */
    public static function ui_text_registry()
    {
        return array(
            'Dashboard' => array(
                'dash_sub_dewaman'    => array('label' => 'Subjudul Dashboard Dewaman',            'default' => 'Panel Master Dewaman — Kendali penuh lintas sistem dan pengaturan menu, teks, serta fitur sistem.'),
                'dash_sub_prov'       => array('label' => 'Subjudul Dashboard Admin Prov.',        'default' => 'Admin Prov. (PW DMI Kalteng) — Pengelolaan data dan pembinaan 14 Kabupaten/Kota Kalimantan Tengah.'),
                'dash_sub_kab'        => array('label' => 'Subjudul Dashboard PD DMI Kab/Kota',    'default' => 'Kelola data masjid/mushalla, verifikasi pengajuan, undangan akun pengurus, dan laporan wilayah Anda.'),
                'dash_sub_masjid'     => array('label' => 'Subjudul Dashboard Admin Masjid',       'default' => 'Kelola profil, pengurus dan kaum/marbot, buku kas, jadwal, dan pengajuan masjid Anda.'),
                'btn_kirim_pg'        => array('label' => 'Tombol Kirim Pengumuman (Dashboard)',   'default' => 'Kirim Pengumuman'),
                'btn_buat_pengajuan'  => array('label' => 'Tombol Buat Pengajuan (Dashboard)',     'default' => 'Buat Pengajuan'),
                'btn_link_masjid'     => array('label' => 'Tombol Buat Link Akun Masjid',          'default' => 'Buat Link Akun Masjid')
            ),
            'PD DMI Kab/Kota' => array(
                'pddmi_title'         => array('label' => 'Judul Halaman Daftar PD DMI Kab/Kota',  'default' => 'PD DMI Kab/Kota & Struktur Organisasi'),
                'pddmi_sub'           => array('label' => 'Subjudul Halaman Daftar PD DMI',        'default' => 'Kelola profil kepengurusan, struktur organisasi, masa bakti SK, arsip dokumen SK, serta akun Admin PD DMI di 14 Kabupaten/Kota Kalimantan Tengah.'),
                'pddmi_btn_tambah'    => array('label' => 'Tombol Tambah / Input PD DMI',          'default' => 'Tambah / Input PD DMI'),
                'pddmi_detail_sub'    => array('label' => 'Subjudul Halaman Detail PD DMI',        'default' => 'Profil sekretariat, susunan lengkap struktur pengurus (tampil di menu publik Struktur Organisasi), arsip berkas SK, dan daftar PC DMI Kecamatan.'),
                'pddmi_struktur_sub'  => array('label' => 'Keterangan Kartu Struktur Pengurus',    'default' => 'Susunan Ketua, Wakil, Sekretaris, Bendahara, hingga Bidang-bidang sesuai SK (otomatis tampil pada menu publik Struktur Organisasi).'),
                'pddmi_form_sub'      => array('label' => 'Subjudul Form Input/Edit PD DMI',       'default' => 'Lengkapi pimpinan harian, periode masa bakti & berkas SK kepengurusan, serta profil sekretariat PD DMI Kabupaten/Kota.')
            ),
            'Masjid & Mushalla' => array(
                'ri_title'            => array('label' => 'Judul Halaman Masjid & Mushalla',       'default' => 'Masjid & Mushalla'),
                'ri_sub'              => array('label' => 'Subjudul Halaman Masjid & Mushalla',    'default' => 'Pilih kategori rumah ibadah untuk melihat daftar lengkap, memantau status verifikasi, dan mengelola profil Masjid maupun Mushalla.'),
                'ri_btn_daftar'       => array('label' => 'Tombol Daftarkan Masjid / Mushalla',    'default' => 'Daftarkan Masjid / Mushalla'),
                'ri_card_masjid'      => array('label' => 'Judul Kartu Data Masjid',               'default' => 'Data Masjid'),
                'ri_card_mushalla'    => array('label' => 'Judul Kartu Data Mushalla',             'default' => 'Data Mushalla'),
                'ri_verif_title'      => array('label' => 'Judul Tabel Pengajuan & Verifikasi RI', 'default' => 'Pengajuan & Verifikasi Data Masjid dan Mushalla'),
                'ri_verif_sub'        => array('label' => 'Subjudul Tabel Pengajuan & Verifikasi', 'default' => 'Daftar pengajuan pendaftaran dan status verifikasi profil Masjid & Mushalla (Menunggu, Terverifikasi, dan Ditolak).')
            ),
            'Kas Keuangan' => array(
                'kas_title'           => array('label' => 'Judul Halaman Rekap Kas Provinsi',      'default' => 'Kas Keuangan per Masjid & Mushalla'),
                'kas_sub'             => array('label' => 'Subjudul Halaman Rekap Kas Provinsi',   'default' => 'Pantau saldo, pemasukan, dan pengeluaran buku kas seluruh Masjid & Mushalla (mode lihat / read-only).'),
                'kas_masjid_sub'      => array('label' => 'Subjudul Buku Kas Admin Masjid',        'default' => 'Pencatatan pemasukan & pengeluaran kas masjid yang transparan dan siap ekspor ke Excel')
            ),
            'Jadwal Kegiatan' => array(
                'kg_title'            => array('label' => 'Judul Halaman Jadwal Kegiatan',         'default' => 'Jadwal Kegiatan & Layanan Sosial'),
                'kg_sub'              => array('label' => 'Subjudul Halaman Jadwal Kegiatan',      'default' => 'Kelola dan pantau jadwal khutbah, kajian, dan kegiatan sosial per Masjid/Mushalla.'),
                'kg_btn_tambah'       => array('label' => 'Tombol Tambah Jadwal Kegiatan',         'default' => 'Tambah Jadwal Kegiatan')
            ),
            'Pengurus & Marbot' => array(
                'sdm_title'           => array('label' => 'Judul Halaman Pengurus & Marbot',       'default' => 'Pengurus dan Marbot Masjid'),
                'sdm_sub'             => array('label' => 'Subjudul Halaman Pengurus & Marbot',    'default' => 'Kelola data diri lengkap & foto Takmir, Imam Tetap, Imam Pengganti, Khatib, Muadzin, Kaum/Marbot, Guru TPQ & Remaja Masjid.'),
                'sdm_btn_tambah'      => array('label' => 'Tombol Tambah Pengurus / Marbot',       'default' => 'Tambah Pengurus / Marbot')
            ),
            'Pengajuan & Berkas' => array(
                'pj_title_prov'       => array('label' => 'Judul Halaman Pengajuan (Provinsi)',    'default' => 'Pengajuan & Berkas Masuk Provinsi'),
                'pj_title_kab'        => array('label' => 'Judul Halaman Pengajuan (Kab/Kota)',    'default' => 'Pengajuan & Berkas Wilayah'),
                'pj_title_masjid'     => array('label' => 'Judul Halaman Pengajuan (Masjid)',      'default' => 'Pengajuan, Kirim Berkas & LPJ Masjid Saya'),
                'pj_sub_prov'         => array('label' => 'Subjudul Halaman Pengajuan (Provinsi)', 'default' => 'Alur berjenjang: berkas dari Masjid diperiksa oleh PD DMI Kab/Kota lalu diajukan ke Admin Prov. (PW DMI) untuk diproses atau diminta revisi.'),
                'pj_btn_baru'         => array('label' => 'Tombol Buat Pengajuan Baru',            'default' => 'Buat Pengajuan Baru'),
                'pj_btn_kirim'        => array('label' => 'Tombol Kirim Pengajuan & Berkas',       'default' => 'Kirim Pengajuan & Berkas'),
                'pj_btn_tpl'          => array('label' => 'Tombol Unduh Template Pengajuan',       'default' => 'Unduh Template Pengajuan')
            ),
            'Pengumuman' => array(
                'pg_title'            => array('label' => 'Judul Halaman Pengumuman',              'default' => 'Pengumuman & Edaran Resmi'),
                'pg_sub'              => array('label' => 'Subjudul Halaman Pengumuman',           'default' => 'Informasi dan edaran resmi PW DMI Prov Kalteng serta PD DMI Kab/Kota.'),
                'pg_btn_baru'         => array('label' => 'Tombol Buat Pengumuman Baru',           'default' => 'Buat & Kirim Pengumuman Baru'),
                'pg_btn_selengkapnya' => array('label' => 'Tombol Selengkapnya (Pengumuman)',      'default' => 'Selengkapnya')
            ),
            'Laporan & Export' => array(
                'lap_title_prov'      => array('label' => 'Judul Halaman Laporan Provinsi',        'default' => 'Laporan & Monitoring Terperinci Provinsi'),
                'lap_sub_prov'        => array('label' => 'Subjudul Halaman Laporan Provinsi',     'default' => 'Pantau rincian data Masjid/Mushalla, kegiatan, pengajuan dana, dan riwayat perubahan identitas lintas PD DMI Kab/Kota & Masjid se-Kalimantan Tengah.')
            ),
            'Media Sosial' => array(
                'sosmed_title'        => array('label' => 'Judul Halaman Media Sosial',            'default' => 'Media Sosial Resmi'),
                'sosmed_sub'          => array('label' => 'Subjudul Halaman Media Sosial (Prov.)', 'default' => 'Tambahkan dan kelola tautan media sosial resmi PW DMI Prov Kalteng (tampil di footer portal publik), PD DMI Kab/Kota, maupun Masjid/Mushalla.'),
                'sosmed_btn_tambah'   => array('label' => 'Tombol Tambahkan Sosmed',               'default' => 'Tambahkan Sosmed')
            ),
            'Tayangan, Artikel & Berita' => array(
                'art_title'           => array('label' => 'Judul Halaman Artikel Admin',           'default' => 'Artikel Kemasjidan & Opini'),
                'art_btn_tulis'       => array('label' => 'Tombol Tulis Artikel',                  'default' => 'Tulis Artikel'),
                'brt_title'           => array('label' => 'Judul Halaman Info Terkini / Berita',   'default' => 'Info Terkini & Berita'),
                'brt_sub'             => array('label' => 'Subjudul Halaman Info Terkini',         'default' => 'Kelola berita, pengumuman resmi, dan panduan dengan filter status (Dipublish, Draft) serta kategori.')
            ),
            'Portal Publik: Beranda & Header' => array(
                'pub_brand_main'      => array('label' => 'Nama Utama Header Publik',              'default' => 'PW DMI Prov Kalteng'),
                'pub_brand_sub'       => array('label' => 'Subjudul Header Publik',                'default' => 'Dewan Masjid Indonesia Kalimantan Tengah'),
                'pub_btn_login'       => array('label' => 'Tombol Login Admin (Header Publik)',    'default' => 'Login Admin'),
                'pub_hero_sub'        => array('label' => 'Deskripsi Hero Beranda Publik',         'default' => 'Temukan profil masjid & mushalla, data pengurus, imam tetap/pengganti & marbot, tayangan DMI, artikel kemasjidan, serta statistik rumah ibadah melalui portal resmi PW DMI Prov Kalteng.'),
                'pub_footer_desc'     => array('label' => 'Deskripsi Footer Portal Publik',        'default' => 'Portal resmi Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah (PW DMI Prov Kalteng) dalam menyajikan direktori Masjid & Mushalla, pendataan SDM takmir/marbot, program kemakmuran masjid, serta informasi kemasjidan di 14 Kabupaten/Kota.')
            ),
            'Portal Publik: Struktur Organisasi' => array(
                'pub_so_title'        => array('label' => 'Judul Halaman Struktur Organisasi',     'default' => 'Struktur Organisasi PD DMI Kota & Kabupaten'),
                'pub_so_sub'          => array('label' => 'Subjudul Halaman Struktur Organisasi',  'default' => 'Klik salah satu dari 14 Kota/Kabupaten di Kalimantan Tengah untuk melihat susunan pengurus lengkap, periode SK, dan sekretariat resmi.'),
                'pub_so_detail_sub'   => array('label' => 'Subjudul Detail Struktur per Kab/Kota', 'default' => 'Susunan pengurus resmi, profil sekretariat, PC DMI Kecamatan, serta wilayah binaan.')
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

    private function _load_sidebar_cache()
    {
        if (self::$sidebar_cache !== NULL) {
            return;
        }
        self::$sidebar_cache = array();
        if (!$this->db->table_exists('sidebar_menu_config')) {
            return;
        }
        foreach ($this->db->get('sidebar_menu_config')->result() as $row) {
            self::$sidebar_cache[$row->role_slug][$row->menu_key] = array(
                'custom_label' => $row->custom_label,
                'sort_order'   => (int)$row->sort_order
            );
        }
    }

    private function _load_text_cache()
    {
        if (self::$text_key_cache !== NULL && self::$phrase_cache !== NULL) {
            return;
        }
        self::$text_key_cache = array();
        self::$phrase_cache   = array();
        if (!$this->db->table_exists('ui_text_overrides')) {
            return;
        }
        $rows = $this->db->where('is_active', 1)->order_by('id', 'ASC')->get('ui_text_overrides')->result();
        foreach ($rows as $row) {
            if ($row->override_type === 'key' && !empty($row->text_key)) {
                self::$text_key_cache[$row->text_key] = (string)$row->custom_text;
            } elseif ($row->override_type === 'phrase' && trim((string)$row->original_text) !== '') {
                self::$phrase_cache[] = $row;
            }
        }
    }

    public function clear_cache()
    {
        self::$cache          = NULL;
        self::$sidebar_cache  = NULL;
        self::$text_key_cache = NULL;
        self::$phrase_cache   = NULL;
    }

    public function is_enabled($role_slug, $feature_key)
    {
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

    /**
     * Ambil daftar menu sidebar untuk role tertentu (sudah terurut & memakai nama kustom Dewaman).
     */
    public function get_sidebar_items($role_slug)
    {
        $reg = self::sidebar_registry($role_slug);
        $this->_load_sidebar_cache();
        $cfg = isset(self::$sidebar_cache[$role_slug]) ? self::$sidebar_cache[$role_slug] : array();

        $result = array();
        $idx = 1;
        foreach ($reg['items'] as $key => $meta) {
            $default_order = $idx * 10;
            $custom_label  = (isset($cfg[$key]['custom_label']) && trim((string)$cfg[$key]['custom_label']) !== '')
                ? trim((string)$cfg[$key]['custom_label'])
                : '';
            $sort_order    = isset($cfg[$key]['sort_order']) ? (int)$cfg[$key]['sort_order'] : $default_order;

            $item = $meta;
            $item['key']           = $key;
            $item['default_label'] = $meta['label'];
            $item['custom_label']  = $custom_label;
            $item['label']         = ($custom_label !== '') ? $custom_label : $meta['label'];
            $item['sort_order']    = $sort_order;
            $item['_idx']          = $idx;
            $result[] = $item;
            $idx++;
        }

        usort($result, function ($a, $b) {
            if ($a['sort_order'] === $b['sort_order']) {
                return $a['_idx'] - $b['_idx'];
            }
            return $a['sort_order'] - $b['sort_order'];
        });

        return $result;
    }

    public function save_sidebar_config($role_slug, $ordered_keys, $labels_map, $user_id = NULL)
    {
        $all = self::sidebar_registry();
        if (!isset($all[$role_slug]['items'])) {
            return FALSE;
        }
        $valid_items = $all[$role_slug]['items'];
        $ordered = array();
        if (is_array($ordered_keys)) {
            foreach ($ordered_keys as $k) {
                if (isset($valid_items[$k]) && !in_array($k, $ordered, TRUE)) {
                    $ordered[] = $k;
                }
            }
        }
        foreach (array_keys($valid_items) as $k) {
            if (!in_array($k, $ordered, TRUE)) {
                $ordered[] = $k;
            }
        }

        $this->db->trans_start();
        foreach ($ordered as $pos => $menu_key) {
            $raw_lbl = (is_array($labels_map) && isset($labels_map[$menu_key])) ? trim((string)$labels_map[$menu_key]) : '';
            $def_lbl = $valid_items[$menu_key]['label'];
            $custom_label = ($raw_lbl !== '' && $raw_lbl !== $def_lbl) ? mb_substr($raw_lbl, 0, 120) : NULL;
            $sort_order = ($pos + 1) * 10;

            $existing = $this->db->get_where('sidebar_menu_config', array(
                'role_slug' => $role_slug,
                'menu_key'  => $menu_key
            ))->row();
            if ($existing) {
                $this->db->where('id', (int)$existing->id)->update('sidebar_menu_config', array(
                    'custom_label' => $custom_label,
                    'sort_order'   => $sort_order,
                    'updated_by'   => $user_id
                ));
            } else {
                $this->db->insert('sidebar_menu_config', array(
                    'role_slug'    => $role_slug,
                    'menu_key'     => $menu_key,
                    'custom_label' => $custom_label,
                    'sort_order'   => $sort_order,
                    'updated_by'   => $user_id
                ));
            }
        }
        $this->db->trans_complete();
        $this->clear_cache();
        return $this->db->trans_status();
    }

    public function reset_sidebar_config($role_slug)
    {
        if (!$this->db->table_exists('sidebar_menu_config')) {
            return TRUE;
        }
        $this->db->where('role_slug', $role_slug)->delete('sidebar_menu_config');
        $this->clear_cache();
        return TRUE;
    }

    // ---------- UI Text & Button Overrides (Dewaman) ----------

    public function get_ui_text($key, $default = '')
    {
        $this->_load_text_cache();
        if (isset(self::$text_key_cache[$key]) && trim((string)self::$text_key_cache[$key]) !== '') {
            return self::$text_key_cache[$key];
        }
        return $default;
    }

    public function get_all_key_overrides()
    {
        $this->_load_text_cache();
        return self::$text_key_cache;
    }

    public function save_key_overrides($pairs, $user_id = NULL)
    {
        if (!$this->db->table_exists('ui_text_overrides')) {
            return FALSE;
        }
        $reg = self::ui_text_registry();
        $valid = array();
        foreach ($reg as $cat => $items) {
            foreach ($items as $k => $meta) {
                $valid[$k] = $meta['default'];
            }
        }

        $this->db->trans_start();
        foreach ($valid as $k => $def) {
            $val = (is_array($pairs) && isset($pairs[$k])) ? trim((string)$pairs[$k]) : '';
            if ($val === '' || $val === $def) {
                $this->db->where('override_type', 'key')->where('text_key', $k)->delete('ui_text_overrides');
            } else {
                $existing = $this->db->get_where('ui_text_overrides', array('text_key' => $k))->row();
                if ($existing) {
                    $this->db->where('id', (int)$existing->id)->update('ui_text_overrides', array(
                        'custom_text' => $val,
                        'is_active'   => 1,
                        'updated_by'  => $user_id
                    ));
                } else {
                    $this->db->insert('ui_text_overrides', array(
                        'override_type' => 'key',
                        'scope_area'    => (strpos($k, 'pub_') === 0) ? 'public' : 'admin',
                        'text_key'      => $k,
                        'original_text' => mb_substr($def, 0, 255),
                        'custom_text'   => $val,
                        'is_active'     => 1,
                        'updated_by'    => $user_id
                    ));
                }
            }
        }
        $this->db->trans_complete();
        $this->clear_cache();
        return $this->db->trans_status();
    }

    public function get_phrase_overrides()
    {
        if (!$this->db->table_exists('ui_text_overrides')) {
            return array();
        }
        return $this->db->where('override_type', 'phrase')
            ->order_by('id', 'DESC')
            ->get('ui_text_overrides')->result();
    }

    public function add_phrase_override($scope_area, $original_text, $custom_text, $user_id = NULL)
    {
        if (!$this->db->table_exists('ui_text_overrides')) {
            return FALSE;
        }
        if (!in_array($scope_area, array('all', 'admin', 'public'), TRUE)) {
            $scope_area = 'all';
        }
        $orig = trim((string)$original_text);
        $cust = trim((string)$custom_text);
        if ($orig === '' || $cust === '') {
            return FALSE;
        }
        $this->db->insert('ui_text_overrides', array(
            'override_type' => 'phrase',
            'scope_area'    => $scope_area,
            'text_key'      => NULL,
            'original_text' => mb_substr($orig, 0, 255),
            'custom_text'   => $cust,
            'is_active'     => 1,
            'updated_by'    => $user_id
        ));
        $this->clear_cache();
        return (int)$this->db->insert_id();
    }

    public function delete_phrase_override($id)
    {
        if (!$this->db->table_exists('ui_text_overrides')) {
            return FALSE;
        }
        $this->db->where('id', (int)$id)->where('override_type', 'phrase')->delete('ui_text_overrides');
        $this->clear_cache();
        return TRUE;
    }

    public function reset_all_text_overrides()
    {
        if (!$this->db->table_exists('ui_text_overrides')) {
            return TRUE;
        }
        $this->db->truncate('ui_text_overrides');
        $this->clear_cache();
        return TRUE;
    }

    /**
     * Terapkan penggantian kalimat/teks bebas Dewaman secara aman HANYA pada text node HTML
     * (tidak menyentuh atribut tag, script, style, textarea, atau input value).
     */
    public function apply_html_phrase_overrides($html, $area = 'admin')
    {
        $this->_load_text_cache();
        if (empty(self::$phrase_cache) || !is_string($html) || $html === '') {
            return $html;
        }

        $pairs = array();
        foreach (self::$phrase_cache as $row) {
            if ($row->scope_area !== 'all' && $row->scope_area !== $area) {
                continue;
            }
            $orig = (string)$row->original_text;
            $cust = (string)$row->custom_text;
            if ($orig !== '' && $orig !== $cust) {
                $pairs[$orig] = $cust;
                // Tangani juga versi HTML-escaped (&amp;)
                $orig_esc = htmlspecialchars($orig, ENT_QUOTES, 'UTF-8');
                if ($orig_esc !== $orig) {
                    $pairs[$orig_esc] = htmlspecialchars($cust, ENT_QUOTES, 'UTF-8');
                }
            }
        }
        if (empty($pairs)) {
            return $html;
        }

        // Urutkan teks terpanjang terlebih dahulu agar penggantian presisi
        uksort($pairs, function ($a, $b) {
            return strlen($b) - strlen($a);
        });
        $search  = array_keys($pairs);
        $replace = array_values($pairs);

        // Pisahkan tag HTML dan blok <script>/<style>/<textarea> agar tidak pernah rusak
        $parts = preg_split(
            '/(<(?:script|style|textarea)\b[^>]*>.*?<\/(?:script|style|textarea)>|<[^>]+>)/is',
            $html,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );
        if (!is_array($parts)) {
            return $html;
        }

        $count = count($parts);
        for ($i = 0; $i < $count; $i += 2) {
            if ($parts[$i] !== '') {
                $parts[$i] = str_replace($search, $replace, $parts[$i]);
            }
        }
        return implode('', $parts);
    }
}
