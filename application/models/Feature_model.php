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
    /** @var array|null */
    private static $portal_layout_cache = NULL;

    public static function registry()
    {
        return array(
            'super_admin' => array(
                'label' => 'Admin Prov. (PW DMI)',
                'desc'  => 'Atur menu dan fitur yang aktif pada akun Admin Prov. (PW DMI Prov Kalteng).',
                'items' => array(
                    'pengumuman'          => array('label' => 'Pengumuman & Edaran',        'icon' => 'fa-solid fa-bullhorn',          'desc' => 'Kirim dan kelola pengumuman ke Kab/Kota & Masjid'),
                    'pd_dmi'                 => array('label' => 'PD DMI Kab/Kota',             'icon' => 'fa-solid fa-sitemap',           'desc' => 'Kelola struktur organisasi, profil sekretariat, arsip SK, & PC DMI 14 Kab/Kota'),
                    'pd_dmi_pc_kecamatan'    => array('label' => 'PD DMI: Daftar & Akses PC DMI Kecamatan', 'icon' => 'fa-solid fa-map-pin', 'desc' => 'Tampilkan atau sembunyikan kartu Daftar PC DMI Kecamatan serta kontrol akses tambah/ubah/hapus PC DMI Kecamatan', 'default' => 1),
                    'rumah_ibadah'        => array('label' => 'Masjid & Mushalla',           'icon' => 'fa-solid fa-mosque',            'desc' => 'Kelola direktori profil masjid & mushalla'),
                    'sdm'                 => array('label' => 'Pengurus & Marbot Masjid',    'icon' => 'fa-solid fa-people-group',      'desc' => 'Kelola data SDM pengurus, imam & marbot'),
                    'pengajuan'           => array('label' => 'Pengajuan & Berkas',          'icon' => 'fa-solid fa-inbox',             'desc' => 'Tinjau pengajuan, template Google Drive, pencairan & LPJ'),
                    'verifikasi'          => array('label' => 'Verifikasi Profil',           'icon' => 'fa-solid fa-clipboard-check',   'desc' => 'Verifikasi final profil masjid & mushalla'),
                    'kas'                 => array('label' => 'Kas Masjid & Mushalla',       'icon' => 'fa-solid fa-wallet',            'desc' => 'Pantau dan kelola buku kas per masjid/mushalla'),
                    'kegiatan'            => array('label' => 'Jadwal Kegiatan',             'icon' => 'fa-solid fa-calendar-days',     'desc' => 'Kelola dan pantau jadwal kegiatan masjid/mushalla'),
                    'kas_laporan_jumat'   => array('label' => 'Kas: Laporan Keuangan Jumat (PDF & Gambar)', 'icon' => 'fa-solid fa-file-invoice-dollar', 'desc' => 'Generator laporan keuangan mingguan/Jumat otomatis PDF & gambar PNG mading/WA', 'default' => 1),
                    'imam_khatib'         => array('label' => 'Jadwal & Bursa Imam/Khatib',  'icon' => 'fa-solid fa-microphone-lines',  'desc' => 'Kelola jadwal imam, khatib & muadzin Jumat sekaligus bursa koordinasi pengganti antar-masjid se-Kab/Kota', 'default' => 1),
                    'imam_khatib_whatsapp'=> array('label' => 'Imam & Khatib: Pengingat WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'desc' => 'Aktifkan atau nonaktifkan tombol kirim pengingat & koordinasi via WhatsApp pada menu Imam, Khatib & Bursa', 'default' => 1),
                    'surat_otomatis'      => array('label' => 'Bank Template Surat Otomatis', 'icon' => 'fa-solid fa-file-signature',   'desc' => 'Generator surat resmi ber-kop masjid otomatis ke PDF (SK, undangan, proposal, marbot)', 'default' => 1),
                    'zakat_kurban'        => array('label' => 'Kalkulator & Distribusi Zakat / Kurban', 'icon' => 'fa-solid fa-hand-holding-heart', 'desc' => 'Catat muzakki/mudhohi, hitung jatah per RT otomatis, & cetak kupon antrean QR code', 'default' => 1),
                    'poster_generator'    => array('label' => 'Generator Banner / Poster Otomatis', 'icon' => 'fa-solid fa-wand-magic-sparkles', 'desc' => 'Buat poster kajian & khatib Jumat otomatis format kotak WA, story, & layar TV masjid', 'default' => 1),
                    'inventaris'          => array('label' => 'Inventaris & Perawatan Aset', 'icon' => 'fa-solid fa-screwdriver-wrench', 'desc' => 'Catat aset masjid & pengingat jadwal servis rutin AC, karpet, audio & fasilitas', 'default' => 1),
                    'admin_mobile_dock'   => array('label' => 'Tampilan Mobile: Navigasi Dock Gaya Instagram', 'icon' => 'fa-solid fa-mobile-screen-button', 'desc' => 'Tampilkan bilah navigasi melayang bergaya Instagram di bagian bawah layar HP', 'default' => 1),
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
                    'pd_dmi'              => array('label' => 'Struktur PD DMI Wilayah',    'icon' => 'fa-solid fa-sitemap',           'desc' => 'Kelola profil sekretariat, struktur pengurus, SK & PC DMI Kab/Kota sendiri'),
                    'pd_dmi_pc_kecamatan' => array('label' => 'PD DMI: Daftar & Akses PC DMI Kecamatan', 'icon' => 'fa-solid fa-map-pin', 'desc' => 'Tampilkan atau sembunyikan kartu Daftar PC DMI Kecamatan serta kontrol akses tambah/ubah/hapus PC DMI Kecamatan di wilayah Anda', 'default' => 1),
                    'rumah_ibadah'  => array('label' => 'Masjid & Mushalla Wilayah',  'icon' => 'fa-solid fa-mosque',            'desc' => 'Tambah, ubah & kelola data masjid/mushalla di Kab/Kota'),
                    'kas'           => array('label' => 'Kas Masjid & Mushalla Wilayah', 'icon' => 'fa-solid fa-wallet',         'desc' => 'Pantau rekap dan buku kas Masjid & Mushalla khusus wilayah Kab/Kota Anda (mode lihat saja)'),
                    'pengajuan'     => array('label' => 'Pengajuan, Berkas & LPJ',    'icon' => 'fa-solid fa-share-from-square', 'desc' => 'Verifikasi pengajuan masjid, teruskan ke Provinsi, unggah LPJ & unduh template'),
                    'undangan_akun'          => array('label' => 'Link Buat Akun Masjid',      'icon' => 'fa-solid fa-user-plus',         'desc' => 'Kirim link & instruksi pembuatan akun pengurus masjid terdaftar'),
                    'undangan_akun_whatsapp' => array('label' => 'Link Akun Masjid: Kirim via WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'desc' => 'Aktifkan/nonaktifkan tombol Kirim via WhatsApp pada menu Buat Link Akun Pengurus Masjid', 'default' => 1),
                    'upload_compress_aid'    => array('label' => 'Upload File: Fitur Kompres PDF/JPG/PNG', 'icon' => 'fa-solid fa-compress', 'desc' => 'Tampilkan atau sembunyikan kotak link kompres PDF, JPG, PNG & panduan bantuan kompres di bawah kolom unggah file', 'default' => 0),
                    'kegiatan'      => array('label' => 'Jadwal Kegiatan Wilayah',    'icon' => 'fa-solid fa-calendar-days',     'desc' => 'Pantau & kelola jadwal kegiatan masjid di wilayah Kab/Kota'),
                    'kas_laporan_jumat' => array('label' => 'Kas: Laporan Keuangan Jumat (PDF & Gambar)', 'icon' => 'fa-solid fa-file-invoice-dollar', 'desc' => 'Generator laporan keuangan mingguan/Jumat otomatis PDF & gambar PNG mading/WA', 'default' => 1),
                    'imam_khatib'       => array('label' => 'Jadwal & Bursa Imam/Khatib Wilayah', 'icon' => 'fa-solid fa-microphone-lines', 'desc' => 'Kelola jadwal imam/khatib Jumat sekaligus bursa pengganti siap mengisi di wilayah Kab/Kota', 'default' => 1),
                    'imam_khatib_whatsapp' => array('label' => 'Imam & Khatib: Pengingat WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'desc' => 'Aktifkan atau nonaktifkan tombol kirim pengingat & koordinasi via WhatsApp pada menu Imam, Khatib & Bursa', 'default' => 1),
                    'surat_otomatis'    => array('label' => 'Bank Template Surat Otomatis', 'icon' => 'fa-solid fa-file-signature',   'desc' => 'Generator surat resmi otomatis ke PDF untuk wilayah/masjid binaan', 'default' => 1),
                    'zakat_kurban'      => array('label' => 'Kalkulator & Distribusi Zakat / Kurban', 'icon' => 'fa-solid fa-hand-holding-heart', 'desc' => 'Pantau & kelola kampanye zakat/kurban dan kupon antrean QR di wilayah Kab/Kota', 'default' => 1),
                    'poster_generator'  => array('label' => 'Generator Banner / Poster Otomatis', 'icon' => 'fa-solid fa-wand-magic-sparkles', 'desc' => 'Buat poster pengumuman & jadwal kegiatan otomatis siap kirim ke grup WhatsApp', 'default' => 1),
                    'inventaris'        => array('label' => 'Inventaris & Perawatan Aset', 'icon' => 'fa-solid fa-screwdriver-wrench', 'desc' => 'Pantau data inventaris & pengingat perawatan aset masjid di wilayah Kab/Kota', 'default' => 1),
                    'admin_mobile_dock' => array('label' => 'Tampilan Mobile: Navigasi Dock Gaya Instagram', 'icon' => 'fa-solid fa-mobile-screen-button', 'desc' => 'Tampilkan bilah navigasi melayang bergaya Instagram di bagian bawah layar HP', 'default' => 1),
                    'tulisan'       => array('label' => 'Artikel Kemasjidan',         'icon' => 'fa-solid fa-book-open',         'desc' => 'Kelola & filter artikel per masjid/mushalla di wilayah'),
                    'laporan'       => array('label' => 'Laporan & Export Wilayah',   'icon' => 'fa-solid fa-file-export',       'desc' => 'Monitoring laporan masjid, kegiatan, pengajuan dana & perubahan identitas'),
                    'sosmed'        => array('label' => 'Media Sosial',               'icon' => 'fa-solid fa-share-nodes',       'desc' => 'Tambahkan & kelola tautan media sosial resmi PD DMI Kab/Kota'),
                    // Fitur Unduh Data (Excel, PDF) & Import Excel per Menu (Default: disembunyikan)
                    'ri_import_excel'      => array('group' => 'export_import', 'default' => 0, 'label' => 'Masjid & Mushalla: Template & Import Excel', 'icon' => 'fa-solid fa-file-import', 'desc' => 'Unduh template Excel ber-dropdown dan import data Masjid/Mushalla wilayah'),
                    'ri_export_pdf'        => array('group' => 'export_import', 'default' => 0, 'label' => 'Masjid & Mushalla: Cetak / Unduh PDF Profil', 'icon' => 'fa-solid fa-file-pdf', 'desc' => 'Tombol cetak & unduh PDF profil pada daftar dan detail Masjid/Mushalla'),
                    'kas_export_excel'     => array('group' => 'export_import', 'default' => 0, 'label' => 'Kas Keuangan Wilayah: Unduh Data Excel', 'icon' => 'fa-solid fa-file-excel', 'desc' => 'Tombol export rekap & buku kas keuangan wilayah ke Excel (.xlsx)'),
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
                    'kas_laporan_jumat' => array('label' => 'Kas: Laporan Keuangan Jumat (PDF & Gambar)', 'icon' => 'fa-solid fa-file-invoice-dollar', 'desc' => 'Cetak laporan kas Jumat otomatis ke PDF & gambar PNG siap tempel mading / kirim WA', 'default' => 1),
                    'imam_khatib'       => array('label' => 'Jadwal & Bursa Imam/Khatib', 'icon' => 'fa-solid fa-microphone-lines', 'desc' => 'Jadwal rutin imam, khatib & muadzin Jumat sekaligus bursa pengganti cepat se-Kab/Kota', 'default' => 1),
                    'imam_khatib_whatsapp' => array('label' => 'Imam & Khatib: Pengingat WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'desc' => 'Aktifkan atau nonaktifkan tombol kirim pengingat & koordinasi via WhatsApp pada menu Imam, Khatib & Bursa', 'default' => 1),
                    'surat_otomatis'    => array('label' => 'Bank Template Surat Otomatis', 'icon' => 'fa-solid fa-file-signature',   'desc' => 'Buat surat resmi ber-kop masjid otomatis ke PDF (SK, undangan rapat, proposal, marbot)', 'default' => 1),
                    'zakat_kurban'      => array('label' => 'Kalkulator & Distribusi Zakat / Kurban', 'icon' => 'fa-solid fa-hand-holding-heart', 'desc' => 'Catat muzakki/mudhohi, hitung jatah per RT otomatis, & cetak kupon QR code', 'default' => 1),
                    'poster_generator'  => array('label' => 'Generator Banner / Poster Otomatis', 'icon' => 'fa-solid fa-wand-magic-sparkles', 'desc' => 'Buat poster jadwal kajian & khatib Jumat siap kirim WA / Story / TV Masjid', 'default' => 1),
                    'inventaris'        => array('label' => 'Inventaris & Perawatan Aset', 'icon' => 'fa-solid fa-screwdriver-wrench', 'desc' => 'Catat aset & dapatkan pengingat otomatis jadwal servis AC, karpet, & audio masjid', 'default' => 1),
                    'admin_mobile_dock' => array('label' => 'Tampilan Mobile: Navigasi Dock Gaya Instagram', 'icon' => 'fa-solid fa-mobile-screen-button', 'desc' => 'Tampilkan bilah navigasi melayang bergaya Instagram di bagian bawah layar HP', 'default' => 1),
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
                    'public_pd_whatsapp' => array(
                        'label'   => 'Hubungi via WhatsApp (Profil PW & PD DMI Publik)',
                        'icon'    => 'fa-brands fa-whatsapp',
                        'desc'    => 'Tampilkan atau sembunyikan tombol "Hubungi via WhatsApp" / "Hubungi WA" kepada pengurus saat pengunjung membuka profil PW DMI Provinsi & PD DMI Kab/Kota.',
                        'default' => 1
                    ),
                    'public_pendaftaran_masjid' => array(
                        'label'   => 'Halaman Pendaftaran Masjid / Mushalla di Web Publik',
                        'icon'    => 'fa-solid fa-globe',
                        'desc'    => 'Secara default NONAKTIF agar pendaftaran & pengajuan hanya dilakukan melalui Panel Admin.',
                        'default' => 0
                    ),
                    'public_pd_pc_kecamatan' => array(
                        'label'   => 'Struktur Organisasi: Daftar PC DMI Kecamatan',
                        'icon'    => 'fa-solid fa-map-pin',
                        'desc'    => 'Tampilkan atau sembunyikan kartu Daftar Pimpinan Cabang (PC DMI) tingkat Kecamatan pada halaman publik Struktur Organisasi.',
                        'default' => 1
                    ),
                    'public_popup_welcome' => array(
                        'label'   => 'Pop-up Selamat Datang (Masjid Ramah & Cari Masjid Terdekat)',
                        'icon'    => 'fa-solid fa-window-restore',
                        'desc'    => 'Tampilkan pop-up ajakan mampir & pencarian masjid terdekat berbasis lokasi saat pengunjung membuka portal web.',
                        'default' => 1
                    ),
                    'public_travel_banner' => array(
                        'label'   => 'Banner Animasi "Sedang di Perjalanan? Cari Masjid Terdekat"',
                        'icon'    => 'fa-solid fa-car-side',
                        'desc'    => 'Tampilkan strip animasi masjid & mobil berjalan beserta tombol Cari Masjid Terdekat di bawah banner utama Beranda.',
                        'default' => 1
                    ),
                    'public_jumat_ini' => array(
                        'label'   => 'Info "Jumat Ini" (Khatib & Imam Jumat + Agenda Kajian Lokal)',
                        'icon'    => 'fa-solid fa-mosque',
                        'desc'    => 'Tampilkan menu & halaman khusus jadwal Khatib & Imam Shalat Jumat terdekat (GPS) serta agenda kajian lokal.',
                        'default' => 1
                    ),
                    'public_gamifikasi' => array(
                        'label'   => 'Transparansi & Apresiasi (Badge & Peringkat Masjid Teladan)',
                        'icon'    => 'fa-solid fa-award',
                        'desc'    => 'Tampilkan lencana apresiasi & peringkat masjid dengan laporan kas paling rutin dan kelengkapan profil terbaik.',
                        'default' => 1
                    ),
                    'public_alur_pendaftaran' => array(
                        'label'   => 'Beranda: Seksi Pilih Tipe, Persyaratan 01–04, Alur Pendaftaran & Cek ID',
                        'icon'    => 'fa-solid fa-list-check',
                        'desc'    => 'Tampilkan panduan pendaftaran visual (Daftar Masjid/Mushalla, Persyaratan 01-04, Timeline Tahap 1-4 & Cek ID Masjid) di Beranda.',
                        'default' => 1
                    ),
                    'public_mobile_dock' => array(
                        'label'   => 'Tampilan Mobile: Navigasi Dock Melayang Gaya Instagram',
                        'icon'    => 'fa-solid fa-mobile-screen-button',
                        'desc'    => 'Tampilkan bilah navigasi bawah melayang bergaya Instagram saat Portal Publik dibuka pada perangkat HP/Mobile.',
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
            'imam_khatib'         => array('label' => 'Imam, Khatib & Bursa',       'icon' => 'fa-solid fa-microphone-lines',   'url' => 'admin/imam-khatib',              'active' => array('imam_khatib'),                 'feature' => 'imam_khatib',         'badge' => NULL,                'group' => 'Operasional Provinsi'),
            'sdm'                 => array('label' => 'Pengurus dan Marbot Masjid', 'icon' => 'fa-solid fa-people-group',       'url' => 'admin/sdm',                      'active' => array('sdm'),                         'feature' => 'sdm',                 'badge' => NULL,                'group' => 'Operasional Provinsi'),
            'pengajuan'           => array('label' => 'Pengajuan & Berkas',         'icon' => 'fa-solid fa-inbox',              'url' => 'admin/pengajuan',                'active' => array('pengajuan'),                   'feature' => 'pengajuan',           'badge' => 'pengajuan_open',    'group' => 'Operasional Provinsi'),
            'laporan'             => array('label' => 'Laporan & Export',           'icon' => 'fa-solid fa-file-export',        'url' => 'admin/laporan',                  'active' => array('laporan'),                     'feature' => 'laporan',             'badge' => NULL,                'group' => 'Operasional Provinsi'),
            'undangan_akun'       => array('label' => 'Buat Link Akun Masjid',      'icon' => 'fa-solid fa-user-plus',          'url' => 'admin/undangan-akun',            'active' => array('undangan_akun'),               'feature' => 'undangan_akun',       'badge' => NULL,                'group' => 'Operasional Provinsi'),
            'surat_otomatis'      => array('label' => 'Template Surat PDF',         'icon' => 'fa-solid fa-file-signature',     'url' => 'admin/surat',                    'active' => array('surat_otomatis'),              'feature' => 'surat_otomatis',      'badge' => NULL,                'group' => 'Kantor Digital Takmir'),
            'zakat_kurban'        => array('label' => 'Zakat, Kurban & QR',         'icon' => 'fa-solid fa-hand-holding-heart', 'url' => 'admin/zakat-kurban',             'active' => array('zakat_kurban'),                'feature' => 'zakat_kurban',        'badge' => NULL,                'group' => 'Kantor Digital Takmir'),
            'poster_generator'    => array('label' => 'Buat Poster Otomatis',       'icon' => 'fa-solid fa-wand-magic-sparkles','url' => 'admin/poster',                   'active' => array('poster_generator'),            'feature' => 'poster_generator',    'badge' => NULL,                'group' => 'Kantor Digital Takmir'),
            'inventaris'          => array('label' => 'Inventaris & Servis Aset',   'icon' => 'fa-solid fa-screwdriver-wrench', 'url' => 'admin/inventaris',               'active' => array('inventaris'),                  'feature' => 'inventaris',          'badge' => NULL,                'group' => 'Kantor Digital Takmir'),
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
            'kas'            => array('label' => 'Kas Masjid & Mushalla',   'icon' => 'fa-solid fa-wallet',             'url' => 'admin/kas',                      'active' => array('kas'),            'feature' => 'kas',           'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'pengajuan'      => array('label' => 'Pengajuan & Berkas',      'icon' => 'fa-solid fa-share-from-square',  'url' => 'admin/pengajuan',                'active' => array('pengajuan'),      'feature' => 'pengajuan',     'badge' => 'pengajuan_kab',     'group' => 'Wilayah PD DMI Kab/Kota'),
            'format_dokumen' => array('label' => 'Format Pengajuan & LPJ',  'icon' => 'fa-solid fa-file-arrow-down',    'url' => 'admin/pengajuan/format-dokumen', 'active' => array('format_dokumen'), 'feature' => 'pengajuan',     'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota', 'require_templates' => TRUE),
            'undangan_akun'  => array('label' => 'Buat Link Akun Masjid',   'icon' => 'fa-solid fa-user-plus',          'url' => 'admin/undangan-akun',            'active' => array('undangan_akun'),  'feature' => 'undangan_akun', 'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'kegiatan'       => array('label' => 'Jadwal Kegiatan',         'icon' => 'fa-solid fa-calendar-days',      'url' => 'admin/kegiatan',                 'active' => array('kegiatan'),       'feature' => 'kegiatan',      'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'imam_khatib'    => array('label' => 'Imam, Khatib & Bursa',    'icon' => 'fa-solid fa-microphone-lines',   'url' => 'admin/imam-khatib',              'active' => array('imam_khatib'),    'feature' => 'imam_khatib',   'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'tulisan'        => array('label' => 'Artikel',                 'icon' => 'fa-solid fa-book-open',          'url' => 'admin/tulisan',                  'active' => array('tulisan'),        'feature' => 'tulisan',       'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'laporan'        => array('label' => 'Laporan & Export',        'icon' => 'fa-solid fa-file-export',        'url' => 'admin/laporan',                  'active' => array('laporan'),        'feature' => 'laporan',       'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'sosmed'         => array('label' => 'Media Sosial',            'icon' => 'fa-solid fa-share-nodes',        'url' => 'admin/sosmed',                   'active' => array('sosmed'),         'feature' => 'sosmed',        'badge' => NULL,                'group' => 'Wilayah PD DMI Kab/Kota'),
            'surat_otomatis' => array('label' => 'Template Surat PDF',      'icon' => 'fa-solid fa-file-signature',     'url' => 'admin/surat',                    'active' => array('surat_otomatis'), 'feature' => 'surat_otomatis','badge' => NULL,                'group' => 'Kantor Digital Takmir'),
            'zakat_kurban'   => array('label' => 'Zakat, Kurban & QR',      'icon' => 'fa-solid fa-hand-holding-heart', 'url' => 'admin/zakat-kurban',             'active' => array('zakat_kurban'),   'feature' => 'zakat_kurban',  'badge' => NULL,                'group' => 'Kantor Digital Takmir'),
            'poster_generator'=> array('label' => 'Buat Poster Otomatis',   'icon' => 'fa-solid fa-wand-magic-sparkles','url' => 'admin/poster',                   'active' => array('poster_generator'),'feature' => 'poster_generator','badge' => NULL,             'group' => 'Kantor Digital Takmir'),
            'inventaris'     => array('label' => 'Inventaris & Servis',     'icon' => 'fa-solid fa-screwdriver-wrench', 'url' => 'admin/inventaris',               'active' => array('inventaris'),     'feature' => 'inventaris',    'badge' => NULL,                'group' => 'Kantor Digital Takmir'),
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
            'imam_khatib'    => array('label' => 'Imam, Khatib & Bursa',    'icon' => 'fa-solid fa-microphone-lines',   'url' => 'admin/imam-khatib',              'active' => array('imam_khatib'),    'feature' => 'imam_khatib',   'badge' => NULL,                'group' => 'Manajemen Masjid Saya'),
            'tulisan'        => array('label' => 'Artikel Masjid',          'icon' => 'fa-solid fa-book-open',          'url' => 'admin/tulisan',                  'active' => array('tulisan'),        'feature' => 'tulisan',       'badge' => NULL,                'group' => 'Manajemen Masjid Saya'),
            'pengajuan'      => array('label' => 'Pengajuan & LPJ',         'icon' => 'fa-solid fa-file-arrow-up',      'url' => 'admin/pengajuan',                'active' => array('pengajuan'),      'feature' => 'pengajuan',     'badge' => 'pengajuan_open',    'group' => 'Manajemen Masjid Saya'),
            'format_dokumen' => array('label' => 'Format Pengajuan & LPJ',  'icon' => 'fa-solid fa-file-arrow-down',    'url' => 'admin/pengajuan/format-dokumen', 'active' => array('format_dokumen'), 'feature' => 'pengajuan',     'badge' => NULL,                'group' => 'Manajemen Masjid Saya', 'require_templates' => TRUE),
            'sosmed'         => array('label' => 'Media Sosial',            'icon' => 'fa-solid fa-share-nodes',        'url' => 'admin/sosmed',                   'active' => array('sosmed'),         'feature' => 'sosmed',        'badge' => NULL,                'group' => 'Manajemen Masjid Saya'),
            'surat_otomatis' => array('label' => 'Buat Surat Resmi PDF',    'icon' => 'fa-solid fa-file-signature',     'url' => 'admin/surat',                    'active' => array('surat_otomatis'), 'feature' => 'surat_otomatis','badge' => NULL,                'group' => 'Kantor Digital Takmir'),
            'zakat_kurban'   => array('label' => 'Zakat, Kurban & QR',      'icon' => 'fa-solid fa-hand-holding-heart', 'url' => 'admin/zakat-kurban',             'active' => array('zakat_kurban'),   'feature' => 'zakat_kurban',  'badge' => NULL,                'group' => 'Kantor Digital Takmir'),
            'poster_generator'=> array('label' => 'Buat Poster Otomatis',   'icon' => 'fa-solid fa-wand-magic-sparkles','url' => 'admin/poster',                   'active' => array('poster_generator'),'feature' => 'poster_generator','badge' => NULL,             'group' => 'Kantor Digital Takmir'),
            'inventaris'     => array('label' => 'Inventaris & Servis Aset','icon' => 'fa-solid fa-screwdriver-wrench', 'url' => 'admin/inventaris',               'active' => array('inventaris'),     'feature' => 'inventaris',    'badge' => NULL,                'group' => 'Kantor Digital Takmir'),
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
        self::$cache               = NULL;
        self::$sidebar_cache       = NULL;
        self::$text_key_cache      = NULL;
        self::$phrase_cache        = NULL;
        self::$portal_layout_cache = NULL;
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
     * Katalog lengkap seluruh Kartu (Card) pada setiap menu untuk semua role + Portal Publik.
     * Dikelola oleh Role Dewaman (ON/OFF per kartu secara granular).
     */
    public static function card_registry()
    {
        return array(
            'super_admin' => array(
                'label' => 'Admin Prov. (PW DMI)',
                'desc'  => 'Atur visibilitas (tampil / sembunyi) setiap kartu (card) pada semua menu Admin Prov. (PW DMI) & pratinjau Dewaman.',
                'menus' => array(
                    'Dashboard' => array(
                        'card_dash_stat_total'  => array('label' => 'Statistik: Total Masjid & Mushalla', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu KPI jumlah total Masjid & Mushalla se-Kalteng'),
                        'card_dash_stat_sdm'    => array('label' => 'Statistik: Pengurus & Marbot Masjid', 'icon' => 'fa-solid fa-people-group', 'desc' => 'Kartu KPI jumlah pengurus, marbot, dan akun terdaftar'),
                        'card_dash_stat_verif'  => array('label' => 'Statistik: Antrean Verifikasi', 'icon' => 'fa-solid fa-clipboard-check', 'desc' => 'Kartu KPI jumlah profil menunggu verifikasi Provinsi'),
                        'card_dash_quick_tiles' => array('label' => 'Kartu Akses Cepat (4 Tile)', 'icon' => 'fa-solid fa-bolt', 'desc' => 'Baris 4 kartu pintasan: Pengurus & Marbot, Tayangan DMI, Kas Keuangan, Artikel'),
                        'card_dash_chart'       => array('label' => 'Kartu Grafik Sebaran 14 Kab/Kota', 'icon' => 'fa-solid fa-chart-column', 'desc' => 'Grafik batang perbandingan Masjid & Mushalla per Kab/Kota'),
                        'card_dash_pengajuan'   => array('label' => 'Kartu Pengajuan Masuk dari Kab/Kota', 'icon' => 'fa-solid fa-inbox', 'desc' => 'Daftar ringkas pengajuan terbaru yang masuk ke Provinsi')
                    ),
                    'PD DMI Kab/Kota' => array(
                        'card_pd_stat_total'     => array('label' => 'Statistik: Total PD DMI', 'icon' => 'fa-solid fa-sitemap', 'desc' => 'Kartu KPI total PD DMI Kab/Kota & pengurus'),
                        'card_pd_stat_aktif'     => array('label' => 'Statistik: Status SK Aktif', 'icon' => 'fa-solid fa-circle-check', 'desc' => 'Kartu KPI jumlah PD DMI dengan SK berlaku'),
                        'card_pd_stat_perhatian' => array('label' => 'Statistik: Segera Habis / Kedaluwarsa', 'icon' => 'fa-solid fa-clock-rotate-left', 'desc' => 'Kartu KPI jumlah SK yang perlu perpanjangan'),
                        'card_pd_stat_belum'     => array('label' => 'Statistik: Belum Ada Data / Akun', 'icon' => 'fa-solid fa-user-clock', 'desc' => 'Kartu KPI daerah tanpa data profil atau akun admin PD'),
                        'card_pd_prov_banner'    => array('label' => 'Kartu Struktur PW DMI Provinsi Kalteng', 'icon' => 'fa-solid fa-crown', 'desc' => 'Kartu unggulan ringkasan struktur PW DMI tingkat Provinsi'),
                        'card_pd_filter'         => array('label' => 'Kartu Filter & Pencarian PD DMI', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter pencarian wilayah dan status SK'),
                        'card_pd_tabel'          => array('label' => 'Kartu Tabel Daftar PD DMI Kab/Kota', 'icon' => 'fa-solid fa-table', 'desc' => 'Tabel utama daftar 14 PD DMI Kabupaten/Kota'),
                        'card_pdd_profil'        => array('label' => 'Detail: Profil & Alamat Sekretariat', 'icon' => 'fa-solid fa-building', 'desc' => 'Kartu informasi pimpinan harian, nomor SK & sekretariat'),
                        'card_pdd_binaan'        => array('label' => 'Detail: Statistik Binaan', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu jumlah Masjid, Mushalla & Pengurus'),
                        'card_pdd_admins'        => array('label' => 'Detail: Akun Login Admin PW / PD DMI', 'icon' => 'fa-solid fa-user-shield', 'desc' => 'Kartu daftar akun login Admin Provinsi atau PD Kab/Kota'),
                        'card_pdd_struktur'      => array('label' => 'Detail: Struktur Pengurus Lengkap', 'icon' => 'fa-solid fa-people-group', 'desc' => 'Kartu tabel susunan pengurus lengkap sesuai SK'),
                        'card_pdd_sk'            => array('label' => 'Detail: Arsip Berkas SK', 'icon' => 'fa-solid fa-file-pdf', 'desc' => 'Kartu daftar unggahan & arsip dokumen SK'),
                        'card_pdd_pc'            => array('label' => 'Detail: Daftar & Akses PC DMI Kecamatan', 'icon' => 'fa-solid fa-map-pin', 'desc' => 'Tampilkan atau sembunyikan kartu & akses tambah/ubah/hapus Daftar PC DMI Kecamatan')
                    ),
                    'Masjid & Mushalla' => array(
                        'card_ri_jumbotron'      => array('label' => 'Kartu Jumbotron Galeri Foto Masjid', 'icon' => 'fa-solid fa-images', 'desc' => 'Carousel jumbotron foto unggahan Masjid & Mushalla'),
                        'card_ri_pilih_masjid'   => array('label' => 'Kartu Pilihan: Data Masjid', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu ringkasan & tombol buka daftar Masjid'),
                        'card_ri_pilih_mushalla' => array('label' => 'Kartu Pilihan: Data Mushalla', 'icon' => 'fa-solid fa-star-and-crescent', 'desc' => 'Kartu ringkasan & tombol buka daftar Mushalla'),
                        'card_ri_verif_tabel'    => array('label' => 'Kartu Pengajuan & Verifikasi Data RI', 'icon' => 'fa-solid fa-clipboard-check', 'desc' => 'Tabel antrean & riwayat verifikasi Masjid/Mushalla'),
                        'card_rid_profil'        => array('label' => 'Detail RI: Profil, Foto & Identitas', 'icon' => 'fa-solid fa-id-card', 'desc' => 'Kartu galeri foto & tabel identitas Masjid/Mushalla'),
                        'card_rid_sensitif'      => array('label' => 'Detail RI: Data Sensitif & Legalitas', 'icon' => 'fa-solid fa-lock', 'desc' => 'Kartu rekening bank, nomor SK takmir & scan dokumen'),
                        'card_rid_riwayat'       => array('label' => 'Detail RI: Riwayat Verifikasi & Pembaruan', 'icon' => 'fa-solid fa-clock-rotate-left', 'desc' => 'Kartu kronologi aksi verifikasi & pembaruan profil'),
                        'card_rid_sdm'           => array('label' => 'Detail RI: Ringkasan Pengurus & Marbot', 'icon' => 'fa-solid fa-people-group', 'desc' => 'Kartu daftar ringkas personel takmir & marbot'),
                        'card_rid_peta'          => array('label' => 'Detail RI: Titik Koordinat / Peta', 'icon' => 'fa-solid fa-map-location-dot', 'desc' => 'Kartu peta lokasi Leaflet titik koordinat'),
                        'card_rid_kas'           => array('label' => 'Detail RI: Ringkasan Buku Kas', 'icon' => 'fa-solid fa-wallet', 'desc' => 'Kartu ringkasan pemasukan, pengeluaran & saldo kas')
                    ),
                    'Kas Keuangan' => array(
                        'card_kas_stat_unit'   => array('label' => 'Statistik: Unit Masjid & Mushalla', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu KPI jumlah unit buku kas & total transaksi'),
                        'card_kas_stat_masuk'  => array('label' => 'Statistik: Total Pemasukan', 'icon' => 'fa-solid fa-arrow-trend-up', 'desc' => 'Kartu KPI akumulasi pemasukan kas'),
                        'card_kas_stat_keluar' => array('label' => 'Statistik: Total Pengeluaran', 'icon' => 'fa-solid fa-arrow-trend-down', 'desc' => 'Kartu KPI akumulasi pengeluaran kas'),
                        'card_kas_stat_saldo'  => array('label' => 'Statistik: Total Saldo Kas', 'icon' => 'fa-solid fa-wallet', 'desc' => 'Kartu KPI total saldo kas aktif'),
                        'card_kas_strip'       => array('label' => 'Kartu Strip Perbandingan Semua / Masjid / Mushalla', 'icon' => 'fa-solid fa-layer-group', 'desc' => '3 kartu strip cepat saldo Semua, Masjid & Mushalla'),
                        'card_kas_tabel'       => array('label' => 'Kartu Tabel Buku Kas / Riwayat Transaksi', 'icon' => 'fa-solid fa-book-open', 'desc' => 'Kartu daftar buku kas per unit atau riwayat transaksi')
                    ),
                    'Jadwal Kegiatan' => array(
                        'card_kg_stat_semua'       => array('label' => 'Statistik: Semua Jadwal', 'icon' => 'fa-solid fa-calendar-days', 'desc' => 'Kartu KPI total seluruh jadwal kegiatan'),
                        'card_kg_stat_berlangsung' => array('label' => 'Statistik: Sedang Berlangsung', 'icon' => 'fa-solid fa-circle-dot', 'desc' => 'Kartu KPI kegiatan yang berlangsung hari ini'),
                        'card_kg_stat_datang'      => array('label' => 'Statistik: Akan Datang', 'icon' => 'fa-regular fa-clock', 'desc' => 'Kartu KPI kegiatan terjadwal mendatang'),
                        'card_kg_stat_selesai'     => array('label' => 'Statistik: Sudah Dilaksanakan', 'icon' => 'fa-solid fa-circle-check', 'desc' => 'Kartu KPI kegiatan yang telah selesai'),
                        'card_kg_filter'           => array('label' => 'Kartu Filter Jadwal Kegiatan', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter jenis, masjid/mushalla & kategori'),
                        'card_kg_tabel'            => array('label' => 'Kartu Daftar Jadwal Kegiatan', 'icon' => 'fa-solid fa-table-list', 'desc' => 'Kartu tabel utama jadwal kegiatan')
                    ),
                    'Pengurus & Marbot' => array(
                        'card_sdm_filter' => array('label' => 'Kartu Filter Pengurus & Marbot', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter masjid, jabatan & kata kunci'),
                        'card_sdm_tabel'  => array('label' => 'Kartu Daftar Pengurus & Marbot', 'icon' => 'fa-solid fa-people-group', 'desc' => 'Kartu tabel data personel pengurus & marbot')
                    ),
                    'Pengajuan & Berkas' => array(
                        'card_pj_alur'    => array('label' => 'Kartu Info Alur Resmi Berjenjang', 'icon' => 'fa-solid fa-diagram-project', 'desc' => 'Strip informasi alur Masjid -> Kab/Kota -> Provinsi'),
                        'card_pj_filter'  => array('label' => 'Kartu Filter & Tab Tahap Pengajuan', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu tab tahap, filter status & kategori'),
                        'card_pj_tabel'   => array('label' => 'Kartu Daftar Pengajuan & Berkas', 'icon' => 'fa-solid fa-inbox', 'desc' => 'Kartu tabel daftar pengajuan & berkas'),
                        'card_pjt_berkas' => array('label' => 'Tinjau: Kartu Berkas Lampiran', 'icon' => 'fa-solid fa-paperclip', 'desc' => 'Kartu daftar lampiran & bukti transfer'),
                        'card_pjt_lpj'    => array('label' => 'Tinjau: Kartu Laporan Pertanggungjawaban (LPJ)', 'icon' => 'fa-solid fa-file-circle-check', 'desc' => 'Kartu status & berkas LPJ'),
                        'card_pjt_tahap1' => array('label' => 'Tinjau: Kartu Tahap 1 (PD DMI Kab/Kota)', 'icon' => 'fa-solid fa-share-from-square', 'desc' => 'Kartu rekomendasi/proses PD DMI Kab/Kota'),
                        'card_pjt_tahap2' => array('label' => 'Tinjau: Kartu Tahap 2 (Keputusan Provinsi)', 'icon' => 'fa-solid fa-gavel', 'desc' => 'Kartu keputusan akhir Admin Prov. (PW DMI)')
                    ),
                    'Laporan & Export' => array(
                        'card_lap_stat_masjid'    => array('label' => 'Statistik: Masjid & Mushalla', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu KPI unit sesuai filter wilayah'),
                        'card_lap_stat_kegiatan'  => array('label' => 'Statistik: Rincian Kegiatan', 'icon' => 'fa-solid fa-calendar-days', 'desc' => 'Kartu KPI jumlah rincian kegiatan'),
                        'card_lap_stat_pengajuan' => array('label' => 'Statistik: Pengajuan Dana & Berkas', 'icon' => 'fa-solid fa-hand-holding-dollar', 'desc' => 'Kartu KPI pengajuan dana & nominal disetujui'),
                        'card_lap_stat_perubahan' => array('label' => 'Statistik: Perubahan Identitas', 'icon' => 'fa-solid fa-clock-rotate-left', 'desc' => 'Kartu KPI riwayat pembaruan & verifikasi'),
                        'card_lap_filter'         => array('label' => 'Kartu Filter Laporan', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter wilayah, tanggal & status profil'),
                        'card_lap_tabel'          => array('label' => 'Kartu Tabel Monitoring Laporan', 'icon' => 'fa-solid fa-table', 'desc' => 'Kartu tab & tabel rincian laporan')
                    ),
                    'Buat Link Akun Masjid' => array(
                        'card_ua_form'    => array('label' => 'Kartu Generate Tautan Baru', 'icon' => 'fa-solid fa-link', 'desc' => 'Kartu formulir pembuatan link undangan akun masjid'),
                        'card_ua_riwayat' => array('label' => 'Kartu Riwayat Link Pembuatan Akun', 'icon' => 'fa-solid fa-clock-rotate-left', 'desc' => 'Kartu tabel daftar tautan yang telah dibuat')
                    ),
                    'Pengumuman, Konten & Sistem' => array(
                        'card_pg_legenda'  => array('label' => 'Pengumuman: Legenda Prioritas & Pencarian', 'icon' => 'fa-solid fa-bullhorn', 'desc' => 'Baris legenda warna prioritas & kolom pencarian pengumuman'),
                        'card_pg_daftar'   => array('label' => 'Pengumuman: Daftar Kartu Pengumuman', 'icon' => 'fa-solid fa-list', 'desc' => 'Daftar kartu pengumuman & edaran resmi'),
                        'card_prog_tabel'  => array('label' => 'Tayangan DMI: Kartu Daftar Tayangan', 'icon' => 'fa-brands fa-youtube', 'desc' => 'Kartu daftar video Tayangan DMI'),
                        'card_tul_filter'  => array('label' => 'Artikel: Kartu Filter Artikel', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter jenis unit, masjid & status artikel'),
                        'card_tul_tabel'   => array('label' => 'Artikel: Kartu Daftar Artikel', 'icon' => 'fa-solid fa-book-open', 'desc' => 'Kartu tabel daftar artikel kemasjidan'),
                        'card_art_filter'  => array('label' => 'Berita: Kartu Filter Info Terkini', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter status & kategori berita'),
                        'card_art_tabel'   => array('label' => 'Berita: Kartu Daftar Info Terkini', 'icon' => 'fa-solid fa-newspaper', 'desc' => 'Kartu tabel daftar berita / info terkini'),
                        'card_sos_filter'  => array('label' => 'Media Sosial: Kartu Filter Sosmed', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter tingkat & platform media sosial'),
                        'card_sos_tabel'   => array('label' => 'Media Sosial: Kartu Daftar Sosmed', 'icon' => 'fa-solid fa-share-nodes', 'desc' => 'Kartu tabel tautan media sosial'),
                        'card_faq_tabel'   => array('label' => 'Kelola FAQ: Kartu Daftar FAQ', 'icon' => 'fa-solid fa-circle-question', 'desc' => 'Kartu daftar pertanyaan umum (FAQ)'),
                        'card_psn_tabel'   => array('label' => 'Pesan Kontak: Kartu Daftar Pesan', 'icon' => 'fa-solid fa-envelope', 'desc' => 'Kartu daftar pesan kontak masuk'),
                        'card_usr_tabel'   => array('label' => 'Manajemen User: Kartu Daftar Pengguna', 'icon' => 'fa-solid fa-users-gear', 'desc' => 'Kartu daftar & filter akun pengguna sistem'),
                        'card_aud_hosting' => array('label' => 'Audit Log: Kartu Kesiapan Hosting', 'icon' => 'fa-solid fa-server', 'desc' => 'Kartu checklist status sistem & hosting'),
                        'card_aud_tabel'   => array('label' => 'Audit Log: Kartu Aktivitas Keamanan', 'icon' => 'fa-solid fa-shield-halved', 'desc' => 'Kartu tabel catatan log aktivitas keamanan')
                    )
                )
            ),
            'admin_kabkota' => array(
                'label' => 'Admin Kab/Kota (PD DMI)',
                'desc'  => 'Atur visibilitas (tampil / sembunyi) setiap kartu (card) pada semua menu akun Admin Kab/Kota (PD DMI).',
                'menus' => array(
                    'Dashboard' => array(
                        'card_dash_pengumuman'     => array('label' => 'Kartu Pengumuman Terbaru PW/PD DMI', 'icon' => 'fa-solid fa-bullhorn', 'desc' => 'Kartu banner pengumuman terbaru di atas dashboard'),
                        'card_dash_stat_masjid'    => array('label' => 'Statistik: Masjid Terdata', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu KPI jumlah Masjid di wilayah Kab/Kota'),
                        'card_dash_stat_mushalla'  => array('label' => 'Statistik: Mushalla Terdata', 'icon' => 'fa-solid fa-star-and-crescent', 'desc' => 'Kartu KPI jumlah Mushalla di wilayah Kab/Kota'),
                        'card_dash_stat_renovasi'  => array('label' => 'Statistik: Kondisi Perlu Renovasi', 'icon' => 'fa-solid fa-screwdriver-wrench', 'desc' => 'Kartu KPI jumlah unit perlu renovasi ringan/berat'),
                        'card_dash_stat_pengajuan' => array('label' => 'Statistik: Pengajuan Masuk Wilayah', 'icon' => 'fa-solid fa-share-from-square', 'desc' => 'Kartu KPI total pengajuan masuk wilayah'),
                        'card_dash_chart'          => array('label' => 'Kartu Grafik Sebaran Kecamatan', 'icon' => 'fa-solid fa-chart-column', 'desc' => 'Grafik batang sebaran per Kecamatan'),
                        'card_dash_rekap_kec'      => array('label' => 'Kartu Rekap per Kecamatan', 'icon' => 'fa-solid fa-table-list', 'desc' => 'Tabel ringkas rekap Masjid, Mushalla & kondisi layak per Kecamatan')
                    ),
                    'Struktur PD DMI Saya' => array(
                        'card_pdd_profil'   => array('label' => 'Kartu Profil & Alamat Sekretariat', 'icon' => 'fa-solid fa-building', 'desc' => 'Kartu pimpinan harian, nomor SK & sekretariat PD DMI'),
                        'card_pdd_binaan'   => array('label' => 'Kartu Statistik Binaan Wilayah', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu jumlah Masjid, Mushalla & Pengurus PD'),
                        'card_pdd_admins'   => array('label' => 'Kartu Akun Login Admin PD DMI', 'icon' => 'fa-solid fa-user-shield', 'desc' => 'Kartu daftar akun login Admin PD wilayah'),
                        'card_pdd_struktur' => array('label' => 'Kartu Struktur Pengurus Lengkap', 'icon' => 'fa-solid fa-people-group', 'desc' => 'Kartu tabel susunan lengkap pengurus sesuai SK'),
                        'card_pdd_sk'       => array('label' => 'Kartu Arsip Berkas SK', 'icon' => 'fa-solid fa-file-pdf', 'desc' => 'Kartu daftar unggahan & arsip berkas SK'),
                        'card_pdd_pc'       => array('label' => 'Kartu Daftar & Akses PC DMI Kecamatan', 'icon' => 'fa-solid fa-map-pin', 'desc' => 'Tampilkan atau sembunyikan kartu & akses tambah/ubah/hapus Daftar PC DMI Kecamatan pada PD DMI Kab/Kota')
                    ),
                    'Kas Keuangan Wilayah' => array(
                        'card_kas_stat_unit'   => array('label' => 'Statistik: Unit Masjid & Mushalla', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu KPI jumlah unit buku kas di wilayah Kab/Kota'),
                        'card_kas_stat_masuk'  => array('label' => 'Statistik: Total Pemasukan Wilayah', 'icon' => 'fa-solid fa-arrow-trend-up', 'desc' => 'Kartu KPI akumulasi pemasukan kas wilayah'),
                        'card_kas_stat_keluar' => array('label' => 'Statistik: Total Pengeluaran Wilayah', 'icon' => 'fa-solid fa-arrow-trend-down', 'desc' => 'Kartu KPI akumulasi pengeluaran kas wilayah'),
                        'card_kas_stat_saldo'  => array('label' => 'Statistik: Total Saldo Kas Wilayah', 'icon' => 'fa-solid fa-wallet', 'desc' => 'Kartu KPI total saldo kas aktif wilayah'),
                        'card_kas_strip'       => array('label' => 'Kartu Strip Perbandingan Semua / Masjid / Mushalla', 'icon' => 'fa-solid fa-layer-group', 'desc' => '3 kartu strip cepat saldo Semua, Masjid & Mushalla wilayah'),
                        'card_kas_tabel'       => array('label' => 'Kartu Tabel Buku Kas / Riwayat Transaksi', 'icon' => 'fa-solid fa-book-open', 'desc' => 'Kartu daftar buku kas unit wilayah atau riwayat transaksi')
                    ),
                    'Masjid & Mushalla Wilayah' => array(
                        'card_ri_jumbotron'      => array('label' => 'Kartu Jumbotron Galeri Foto Masjid', 'icon' => 'fa-solid fa-images', 'desc' => 'Carousel jumbotron foto unggahan Masjid & Mushalla'),
                        'card_ri_pilih_masjid'   => array('label' => 'Kartu Pilihan: Data Masjid', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu ringkasan & tombol buka daftar Masjid'),
                        'card_ri_pilih_mushalla' => array('label' => 'Kartu Pilihan: Data Mushalla', 'icon' => 'fa-solid fa-star-and-crescent', 'desc' => 'Kartu ringkasan & tombol buka daftar Mushalla'),
                        'card_ri_verif_tabel'    => array('label' => 'Kartu Pengajuan & Verifikasi Data RI', 'icon' => 'fa-solid fa-clipboard-check', 'desc' => 'Tabel status pengajuan & verifikasi Masjid/Mushalla wilayah'),
                        'card_rid_profil'        => array('label' => 'Detail RI: Profil, Foto & Identitas', 'icon' => 'fa-solid fa-id-card', 'desc' => 'Kartu galeri foto & tabel identitas Masjid/Mushalla'),
                        'card_rid_riwayat'       => array('label' => 'Detail RI: Riwayat Verifikasi & Pembaruan', 'icon' => 'fa-solid fa-clock-rotate-left', 'desc' => 'Kartu kronologi verifikasi & pembaruan profil'),
                        'card_rid_peta'          => array('label' => 'Detail RI: Titik Koordinat / Peta', 'icon' => 'fa-solid fa-map-location-dot', 'desc' => 'Kartu peta lokasi Leaflet titik koordinat')
                    ),
                    'Pengajuan & Berkas' => array(
                        'card_pj_alur'     => array('label' => 'Kartu Info Alur Resmi Berjenjang', 'icon' => 'fa-solid fa-diagram-project', 'desc' => 'Strip informasi alur Masjid -> Kab/Kota -> Provinsi'),
                        'card_pj_filter'   => array('label' => 'Kartu Filter & Tab Tahap Pengajuan', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu tab tahap, filter status & kategori'),
                        'card_pj_template' => array('label' => 'Kartu Format Template Resmi', 'icon' => 'fa-solid fa-file-arrow-down', 'desc' => 'Kartu tautan unduh format pengajuan & LPJ'),
                        'card_pj_tabel'    => array('label' => 'Kartu Daftar Pengajuan & Berkas', 'icon' => 'fa-solid fa-inbox', 'desc' => 'Kartu tabel daftar pengajuan wilayah'),
                        'card_pjt_berkas'  => array('label' => 'Tinjau: Kartu Berkas Lampiran', 'icon' => 'fa-solid fa-paperclip', 'desc' => 'Kartu daftar berkas lampiran pengajuan'),
                        'card_pjt_lpj'     => array('label' => 'Tinjau: Kartu Laporan Pertanggungjawaban (LPJ)', 'icon' => 'fa-solid fa-file-circle-check', 'desc' => 'Kartu unggah & status berkas LPJ'),
                        'card_pjt_tahap1'  => array('label' => 'Tinjau: Kartu Tahap 1 (Proses PD DMI)', 'icon' => 'fa-solid fa-share-from-square', 'desc' => 'Kartu formulir verifikasi & penerusan ke Provinsi'),
                        'card_pjt_tahap2'  => array('label' => 'Tinjau: Kartu Tahap 2 (Keputusan Provinsi)', 'icon' => 'fa-solid fa-gavel', 'desc' => 'Kartu status keputusan akhir Admin Provinsi')
                    ),
                    'Buat Link Akun Masjid' => array(
                        'card_ua_form'    => array('label' => 'Kartu Generate Tautan Baru', 'icon' => 'fa-solid fa-link', 'desc' => 'Kartu formulir pembuatan link akun pengurus masjid'),
                        'card_ua_riwayat' => array('label' => 'Kartu Riwayat Link Pembuatan Akun', 'icon' => 'fa-solid fa-clock-rotate-left', 'desc' => 'Kartu tabel riwayat tautan undangan akun')
                    ),
                    'Jadwal Kegiatan Wilayah' => array(
                        'card_kg_stat_semua'       => array('label' => 'Statistik: Semua Jadwal', 'icon' => 'fa-solid fa-calendar-days', 'desc' => 'Kartu KPI total jadwal kegiatan wilayah'),
                        'card_kg_stat_berlangsung' => array('label' => 'Statistik: Sedang Berlangsung', 'icon' => 'fa-solid fa-circle-dot', 'desc' => 'Kartu KPI kegiatan berlangsung hari ini'),
                        'card_kg_stat_datang'      => array('label' => 'Statistik: Akan Datang', 'icon' => 'fa-regular fa-clock', 'desc' => 'Kartu KPI kegiatan terjadwal mendatang'),
                        'card_kg_stat_selesai'     => array('label' => 'Statistik: Sudah Dilaksanakan', 'icon' => 'fa-solid fa-circle-check', 'desc' => 'Kartu KPI kegiatan selesai dilaksanakan'),
                        'card_kg_filter'           => array('label' => 'Kartu Filter Jadwal Kegiatan', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter masjid, kategori & status waktu'),
                        'card_kg_tabel'            => array('label' => 'Kartu Daftar Jadwal Kegiatan', 'icon' => 'fa-solid fa-table-list', 'desc' => 'Kartu tabel daftar jadwal kegiatan wilayah')
                    ),
                    'Laporan & Export Wilayah' => array(
                        'card_lap_stat_masjid'    => array('label' => 'Statistik: Masjid & Mushalla', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu KPI unit wilayah'),
                        'card_lap_stat_kegiatan'  => array('label' => 'Statistik: Rincian Kegiatan', 'icon' => 'fa-solid fa-calendar-days', 'desc' => 'Kartu KPI kegiatan wilayah'),
                        'card_lap_stat_pengajuan' => array('label' => 'Statistik: Pengajuan Dana & Berkas', 'icon' => 'fa-solid fa-hand-holding-dollar', 'desc' => 'Kartu KPI pengajuan dana wilayah'),
                        'card_lap_stat_perubahan' => array('label' => 'Statistik: Perubahan Identitas', 'icon' => 'fa-solid fa-clock-rotate-left', 'desc' => 'Kartu KPI riwayat pembaruan identitas'),
                        'card_lap_filter'         => array('label' => 'Kartu Filter Laporan', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter kecamatan, unit & tanggal'),
                        'card_lap_tabel'          => array('label' => 'Kartu Tabel Monitoring Laporan', 'icon' => 'fa-solid fa-table', 'desc' => 'Kartu tab & tabel rincian laporan wilayah')
                    ),
                    'Pengumuman, Artikel & Sosmed' => array(
                        'card_pg_legenda' => array('label' => 'Pengumuman: Legenda Prioritas & Pencarian', 'icon' => 'fa-solid fa-bullhorn', 'desc' => 'Legenda warna prioritas & pencarian pengumuman'),
                        'card_pg_daftar'  => array('label' => 'Pengumuman: Daftar Kartu Pengumuman', 'icon' => 'fa-solid fa-list', 'desc' => 'Daftar kartu pengumuman & edaran'),
                        'card_tul_filter' => array('label' => 'Artikel: Kartu Filter Artikel', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter unit & status artikel wilayah'),
                        'card_tul_tabel'  => array('label' => 'Artikel: Kartu Daftar Artikel', 'icon' => 'fa-solid fa-book-open', 'desc' => 'Kartu tabel daftar artikel'),
                        'card_sos_filter' => array('label' => 'Media Sosial: Kartu Filter Sosmed', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter platform media sosial'),
                        'card_sos_tabel'  => array('label' => 'Media Sosial: Kartu Daftar Sosmed', 'icon' => 'fa-solid fa-share-nodes', 'desc' => 'Kartu tabel daftar media sosial PD DMI')
                    )
                )
            ),
            'admin_masjid' => array(
                'label' => 'Admin Masjid (DKM / Takmir)',
                'desc'  => 'Atur visibilitas (tampil / sembunyi) setiap kartu (card) pada semua menu akun Admin Masjid / Mushalla.',
                'menus' => array(
                    'Dashboard' => array(
                        'card_dash_pengumuman'     => array('label' => 'Kartu Pengumuman Terbaru PW/PD DMI', 'icon' => 'fa-solid fa-bullhorn', 'desc' => 'Kartu banner pengumuman resmi terbaru'),
                        'card_dash_stat_status'    => array('label' => 'Statistik: Status Profil Masjid', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu KPI status verifikasi & kode registrasi'),
                        'card_dash_stat_sdm'       => array('label' => 'Statistik: Pengurus & Marbot', 'icon' => 'fa-solid fa-people-group', 'desc' => 'Kartu KPI jumlah personel pengurus & marbot'),
                        'card_dash_stat_kas'       => array('label' => 'Statistik: Saldo Buku Kas', 'icon' => 'fa-solid fa-wallet', 'desc' => 'Kartu KPI saldo akhir buku kas masjid'),
                        'card_dash_stat_pengajuan' => array('label' => 'Statistik: Pengajuan Masjid', 'icon' => 'fa-solid fa-file-arrow-up', 'desc' => 'Kartu KPI total pengajuan masjid'),
                        'card_dash_quick_tiles'    => array('label' => 'Kartu Akses Cepat (4 Tile)', 'icon' => 'fa-solid fa-bolt', 'desc' => 'Baris 4 pintasan: Profil, SDM, Kas, Kegiatan'),
                        'card_dash_pengajuan_list' => array('label' => 'Kartu Pengajuan & Bantuan Terbaru', 'icon' => 'fa-solid fa-file-arrow-up', 'desc' => 'Daftar pengajuan terbaru masjid'),
                        'card_dash_kegiatan_list'  => array('label' => 'Kartu Jadwal Kegiatan', 'icon' => 'fa-solid fa-calendar-days', 'desc' => 'Daftar ringkas jadwal kegiatan masjid')
                    ),
                    'Profil & Legalitas' => array(
                        'card_rid_profil'   => array('label' => 'Kartu Profil, Foto & Identitas Masjid', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Kartu galeri foto & rincian identitas masjid'),
                        'card_rid_sensitif' => array('label' => 'Kartu Data Sensitif, Rekening & Legalitas', 'icon' => 'fa-solid fa-lock', 'desc' => 'Kartu informasi rekening, SK takmir & scan dokumen'),
                        'card_rid_riwayat'  => array('label' => 'Kartu Riwayat Verifikasi & Pembaruan', 'icon' => 'fa-solid fa-clock-rotate-left', 'desc' => 'Kartu catatan verifikasi & pembaruan profil'),
                        'card_rid_sdm'      => array('label' => 'Kartu Ringkasan Pengurus & Marbot', 'icon' => 'fa-solid fa-people-group', 'desc' => 'Kartu daftar ringkas takmir & marbot'),
                        'card_rid_peta'     => array('label' => 'Kartu Titik Koordinat / Peta', 'icon' => 'fa-solid fa-map-location-dot', 'desc' => 'Kartu peta lokasi Leaflet titik koordinat'),
                        'card_rid_kas'      => array('label' => 'Kartu Ringkasan Buku Kas', 'icon' => 'fa-solid fa-wallet', 'desc' => 'Kartu ringkasan pemasukan, pengeluaran & saldo kas')
                    ),
                    'Buku Kas Masjid' => array(
                        'card_kas_stat_masuk'  => array('label' => 'Statistik: Total Pemasukan', 'icon' => 'fa-solid fa-arrow-trend-up', 'desc' => 'Kartu KPI akumulasi infak & pemasukan'),
                        'card_kas_stat_keluar' => array('label' => 'Statistik: Total Pengeluaran', 'icon' => 'fa-solid fa-arrow-trend-down', 'desc' => 'Kartu KPI akumulasi pengeluaran kas'),
                        'card_kas_stat_saldo'  => array('label' => 'Statistik: Saldo Kas Tercatat', 'icon' => 'fa-solid fa-wallet', 'desc' => 'Kartu KPI saldo kas masjid tercatat'),
                        'card_kas_form'        => array('label' => 'Kartu Form Catat Transaksi Kas', 'icon' => 'fa-solid fa-circle-plus', 'desc' => 'Kartu formulir pencatatan transaksi kas'),
                        'card_kas_tabel'       => array('label' => 'Kartu Riwayat Transaksi Kas', 'icon' => 'fa-solid fa-receipt', 'desc' => 'Kartu tabel daftar riwayat transaksi kas')
                    ),
                    'Jadwal & Kegiatan' => array(
                        'card_kg_stat_semua'       => array('label' => 'Statistik: Semua Jadwal', 'icon' => 'fa-solid fa-calendar-days', 'desc' => 'Kartu KPI total jadwal kegiatan masjid'),
                        'card_kg_stat_berlangsung' => array('label' => 'Statistik: Sedang Berlangsung', 'icon' => 'fa-solid fa-circle-dot', 'desc' => 'Kartu KPI kegiatan sedang berlangsung'),
                        'card_kg_stat_datang'      => array('label' => 'Statistik: Akan Datang', 'icon' => 'fa-regular fa-clock', 'desc' => 'Kartu KPI kegiatan akan datang'),
                        'card_kg_stat_selesai'     => array('label' => 'Statistik: Sudah Dilaksanakan', 'icon' => 'fa-solid fa-circle-check', 'desc' => 'Kartu KPI kegiatan sudah dilaksanakan'),
                        'card_kg_filter'           => array('label' => 'Kartu Filter Jadwal Kegiatan', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter status waktu & kategori'),
                        'card_kg_tabel'            => array('label' => 'Kartu Daftar Jadwal Kegiatan', 'icon' => 'fa-solid fa-table-list', 'desc' => 'Kartu tabel jadwal kegiatan masjid')
                    ),
                    'Pengurus & Marbot' => array(
                        'card_sdm_filter' => array('label' => 'Kartu Filter Pengurus & Marbot', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter jabatan & kata kunci'),
                        'card_sdm_tabel'  => array('label' => 'Kartu Daftar Pengurus & Marbot', 'icon' => 'fa-solid fa-people-group', 'desc' => 'Kartu tabel data personel pengurus & marbot')
                    ),
                    'Pengajuan & LPJ' => array(
                        'card_pj_alur'     => array('label' => 'Kartu Info Alur Resmi Berjenjang', 'icon' => 'fa-solid fa-diagram-project', 'desc' => 'Strip informasi alur pengajuan'),
                        'card_pj_filter'   => array('label' => 'Kartu Filter Pengajuan', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter status & kategori pengajuan'),
                        'card_pj_template' => array('label' => 'Kartu Format Template Resmi', 'icon' => 'fa-solid fa-file-arrow-down', 'desc' => 'Kartu tautan format pengajuan & LPJ'),
                        'card_pj_tabel'    => array('label' => 'Kartu Daftar Pengajuan & LPJ', 'icon' => 'fa-solid fa-inbox', 'desc' => 'Kartu tabel daftar pengajuan masjid'),
                        'card_pjt_berkas'  => array('label' => 'Tinjau: Kartu Berkas Lampiran', 'icon' => 'fa-solid fa-paperclip', 'desc' => 'Kartu daftar lampiran berkas'),
                        'card_pjt_lpj'     => array('label' => 'Tinjau: Kartu Laporan Pertanggungjawaban (LPJ)', 'icon' => 'fa-solid fa-file-circle-check', 'desc' => 'Kartu status & form unggah LPJ'),
                        'card_pjt_tahap1'  => array('label' => 'Tinjau: Kartu Tahap 1 (PD DMI Kab/Kota)', 'icon' => 'fa-solid fa-share-from-square', 'desc' => 'Kartu catatan proses PD DMI Kab/Kota'),
                        'card_pjt_tahap2'  => array('label' => 'Tinjau: Kartu Tahap 2 (Keputusan Provinsi)', 'icon' => 'fa-solid fa-gavel', 'desc' => 'Kartu keputusan akhir Admin Prov.')
                    ),
                    'Pengumuman, Artikel & Sosmed' => array(
                        'card_pg_legenda' => array('label' => 'Pengumuman: Legenda Prioritas & Pencarian', 'icon' => 'fa-solid fa-bullhorn', 'desc' => 'Legenda warna prioritas & pencarian pengumuman'),
                        'card_pg_daftar'  => array('label' => 'Pengumuman: Daftar Kartu Pengumuman', 'icon' => 'fa-solid fa-list', 'desc' => 'Daftar kartu pengumuman & edaran'),
                        'card_tul_filter' => array('label' => 'Artikel: Kartu Filter Artikel', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter status artikel masjid'),
                        'card_tul_tabel'  => array('label' => 'Artikel: Kartu Daftar Artikel', 'icon' => 'fa-solid fa-book-open', 'desc' => 'Kartu tabel daftar artikel masjid'),
                        'card_sos_filter' => array('label' => 'Media Sosial: Kartu Filter Sosmed', 'icon' => 'fa-solid fa-filter', 'desc' => 'Kartu filter platform media sosial'),
                        'card_sos_tabel'  => array('label' => 'Media Sosial: Kartu Daftar Sosmed', 'icon' => 'fa-solid fa-share-nodes', 'desc' => 'Kartu tabel media sosial masjid')
                    )
                )
            ),
            'public' => array(
                'label' => 'Portal Publik',
                'desc'  => 'Atur visibilitas (tampil / sembunyi) setiap kartu (card) pada halaman Portal Publik (Beranda, Struktur Organisasi, Profil Masjid & Statistik).',
                'menus' => array(
                    'Beranda Publik' => array(
                        'card_pub_hero_banner'   => array('label' => 'Kartu Banner Carousel Hero', 'icon' => 'fa-solid fa-images', 'desc' => 'Slider banner utama di bagian atas Beranda'),
                        'card_pub_travel_banner' => array('label' => 'Strip Animasi Sedang di Perjalanan', 'icon' => 'fa-solid fa-car-side', 'desc' => 'Banner animasi mobil berjalan & tombol Cari Masjid Terdekat'),
                        'card_pub_jadwal_sholat' => array('label' => 'Kartu Jadwal Sholat Kalteng', 'icon' => 'fa-solid fa-moon', 'desc' => 'Widget jadwal sholat harian & bulanan 14 Kab/Kota'),
                        'card_pub_pencarian'     => array('label' => 'Kartu Pencarian Profil Masjid & Mushalla', 'icon' => 'fa-solid fa-magnifying-glass', 'desc' => 'Kotak pencarian terpadu wilayah, tipe & tipologi'),
                        'card_pub_quick_cards'   => array('label' => '2 Kartu Tautan Cepat (Tayangan & Panel Admin)', 'icon' => 'fa-solid fa-bolt', 'desc' => '2 kartu cepat di bawah kolom pencarian beranda'),
                        'card_pub_jumat_ini'     => array('label' => 'Seksi Info Jumat Ini & Agenda Kajian Lokal', 'icon' => 'fa-solid fa-mosque', 'desc' => 'Ringkasan jadwal Khatib & Imam Jumat terdekat serta agenda kajian lokal'),
                        'card_pub_artikel'       => array('label' => 'Seksi Kartu Artikel Terbaru (Sorotan)', 'icon' => 'fa-solid fa-book-open', 'desc' => 'Blok artikel utama & 4 artikel terbaru di atas statistik'),
                        'card_pub_stat_kpi'      => array('label' => '4 Kartu Statistik KPI Kalimantan Tengah', 'icon' => 'fa-solid fa-chart-pie', 'desc' => '4 kartu KPI bergaya gradien SIMAS'),
                        'card_pub_gamifikasi'    => array('label' => 'Seksi Apresiasi & Peringkat Masjid Teladan', 'icon' => 'fa-solid fa-award', 'desc' => 'Badge & peringkat masjid pelaporan kas rutin dan profil terlengkap'),
                        'card_pub_tayangan'      => array('label' => 'Seksi Kartu Tayangan DMI (YouTube)', 'icon' => 'fa-brands fa-youtube', 'desc' => 'Deretan kartu video Tayangan DMI Prov Kalteng'),
                        'card_pub_ringkasan'     => array('label' => '4 Kartu Ringkasan Data Provinsi', 'icon' => 'fa-solid fa-layer-group', 'desc' => '4 kartu: Data Masjid, Data Mushalla, Cakupan Wilayah, Update Terbaru'),
                        'card_pub_grafik'        => array('label' => 'Kartu Grafik Sebaran 14 Kab/Kota', 'icon' => 'fa-solid fa-chart-column', 'desc' => 'Kartu grafik batang perbandingan per Kab/Kota'),
                        'card_pub_peta'          => array('label' => 'Seksi Kartu Peta Sebaran Interaktif', 'icon' => 'fa-solid fa-map-location-dot', 'desc' => 'Peta geografis Leaflet & filter sebaran'),
                        'card_pub_cta'           => array('label' => 'Seksi Sudahkah Masjid Terdaftar & Cek ID', 'icon' => 'fa-solid fa-circle-check', 'desc' => 'Ilustrasi masjid, 3 syarat dokumen, tombol Cek ID & Daftar'),
                        'card_pub_alur_daftar'   => array('label' => 'Seksi Pilih Tipe, Persyaratan 01–04 & Alur Pendaftaran', 'icon' => 'fa-solid fa-list-check', 'desc' => 'Kartu Daftar Masjid/Mushalla, 4 syarat, timeline Tahap 1-4 & Cek ID'),
                        'card_pub_unggulan'      => array('label' => 'Seksi Kartu Masjid & Mushalla Unggulan', 'icon' => 'fa-solid fa-star', 'desc' => 'Daftar kartu profil Masjid & Mushalla pilihan'),
                        'card_pub_berita'        => array('label' => 'Seksi Kartu Info Terkini / Berita', 'icon' => 'fa-solid fa-newspaper', 'desc' => 'Daftar kartu berita & info terkini PW DMI')
                    ),
                    'Struktur Organisasi Publik' => array(
                        'card_pub_so_kpi'         => array('label' => '4 Kartu KPI Ringkasan Provinsi', 'icon' => 'fa-solid fa-chart-simple', 'desc' => '4 kartu statistik di atas daftar 14 PD DMI'),
                        'card_pub_so_prov_banner' => array('label' => 'Kartu Unggulan PW DMI Provinsi Kalteng', 'icon' => 'fa-solid fa-crown', 'desc' => 'Kartu banner struktur PW DMI Provinsi di halaman daftar'),
                        'card_pub_so_profil'      => array('label' => 'Detail: Kartu Profil & Sekretariat PW/PD DMI', 'icon' => 'fa-solid fa-building', 'desc' => 'Kartu pimpinan harian, SK, alamat & tombol WA'),
                        'card_pub_so_pengurus'    => array('label' => 'Detail: Kartu Susunan Pengurus & Struktur', 'icon' => 'fa-solid fa-people-group', 'desc' => 'Kartu daftar personel & pencarian pengurus'),
                        'card_pub_so_pc'          => array('label' => 'Detail: Kartu Daftar PC DMI Kecamatan', 'icon' => 'fa-solid fa-map-pin', 'desc' => 'Kartu tabel Pimpinan Cabang (PC DMI) tingkat Kecamatan'),
                        'card_pub_so_binaan'      => array('label' => 'Detail: Kartu Statistik Binaan & 3 Tombol', 'icon' => 'fa-solid fa-chart-pie', 'desc' => 'Kartu 4 angka binaan & 3 tombol Masjid/Mushalla/Peta'),
                        'card_pub_so_sosmed'      => array('label' => 'Detail: Kartu Media Sosial Resmi PW/PD DMI', 'icon' => 'fa-solid fa-share-nodes', 'desc' => 'Kartu daftar tautan media sosial resmi')
                    ),
                    'Profil Detail Masjid & Mushalla' => array(
                        'card_pub_pd_sdm'    => array('label' => 'Kartu Ringkasan SDM & Pengurus', 'icon' => 'fa-solid fa-people-group', 'desc' => 'Kartu angka jumlah pengurus, imam, khatib & marbot'),
                        'card_pub_pd_peta'   => array('label' => 'Kartu Peta Lokasi & Google Maps', 'icon' => 'fa-solid fa-map-location-dot', 'desc' => 'Kartu peta lokasi Leaflet & tombol arah Google Maps'),
                        'card_pub_pd_sosmed' => array('label' => 'Kartu Media Sosial Resmi Masjid', 'icon' => 'fa-solid fa-share-nodes', 'desc' => 'Kartu tautan media sosial masjid/mushalla'),
                        'card_pub_pd_lapor'  => array('label' => 'Kartu Tombol Laporkan Pembaruan Data', 'icon' => 'fa-solid fa-flag', 'desc' => 'Kartu tombol pelaporan pembaruan data')
                    ),
                    'Statistik Publik' => array(
                        'card_pub_st_bar'   => array('label' => 'Kartu Grafik Batang 14 Kab/Kota', 'icon' => 'fa-solid fa-chart-column', 'desc' => 'Kartu grafik jumlah Masjid & Mushalla per Kab/Kota'),
                        'card_pub_st_pie'   => array('label' => 'Kartu Grafik Komposisi Masjid vs Mushalla', 'icon' => 'fa-solid fa-chart-pie', 'desc' => 'Kartu grafik donat perbandingan Masjid & Mushalla'),
                        'card_pub_st_tabel' => array('label' => 'Kartu Tabel Rekapitulasi Tipologi 14 Kab/Kota', 'icon' => 'fa-solid fa-table', 'desc' => 'Kartu tabel rekap lengkap & drill-down kecamatan')
                    )
                )
            )
        );
    }

    public function is_card_enabled($role_slug, $card_key)
    {
        if ($role_slug === 'dewaman') {
            $role_slug = 'super_admin';
        }
        $this->_load_cache();
        if (isset(self::$cache[$role_slug]) && array_key_exists($card_key, self::$cache[$role_slug])) {
            return (bool)self::$cache[$role_slug][$card_key];
        }
        $reg = self::card_registry();
        if (isset($reg[$role_slug]['menus'])) {
            foreach ($reg[$role_slug]['menus'] as $cards) {
                if (isset($cards[$card_key]['default'])) {
                    return (bool)$cards[$card_key]['default'];
                }
            }
        }
        return TRUE;
    }

    public function get_role_cards_map($role_slug)
    {
        $reg = self::card_registry();
        $out = array();
        if (!isset($reg[$role_slug]['menus'])) {
            return $out;
        }
        foreach ($reg[$role_slug]['menus'] as $cards) {
            foreach ($cards as $ckey => $meta) {
                $out[$ckey] = $this->is_card_enabled($role_slug, $ckey);
            }
        }
        return $out;
    }

    public function save_role_cards($role_slug, $enabled_keys, $user_id = NULL)
    {
        $reg = self::card_registry();
        if (!isset($reg[$role_slug]['menus'])) {
            return FALSE;
        }
        $enabled_set = is_array($enabled_keys) ? array_flip($enabled_keys) : array();
        $this->db->trans_start();
        foreach ($reg[$role_slug]['menus'] as $cards) {
            foreach ($cards as $ckey => $meta) {
                $val = isset($enabled_set[$ckey]) ? 1 : 0;
                $existing = $this->db->get_where('feature_settings', array(
                    'role_slug'   => $role_slug,
                    'feature_key' => $ckey
                ))->row();
                if ($existing) {
                    $this->db->where('id', (int)$existing->id)->update('feature_settings', array(
                        'is_enabled' => $val,
                        'updated_by' => $user_id
                    ));
                } else {
                    $this->db->insert('feature_settings', array(
                        'role_slug'   => $role_slug,
                        'feature_key' => $ckey,
                        'is_enabled'  => $val,
                        'updated_by'  => $user_id
                    ));
                }
            }
        }
        $this->db->trans_complete();
        $this->clear_cache();
        return $this->db->trans_status();
    }

    public function reset_role_cards($role_slug)
    {
        $reg = self::card_registry();
        if (!isset($reg[$role_slug]['menus'])) {
            return FALSE;
        }
        $keys = array();
        foreach ($reg[$role_slug]['menus'] as $cards) {
            foreach (array_keys($cards) as $ckey) {
                $keys[] = $ckey;
            }
        }
        if (!empty($keys)) {
            $this->db->where('role_slug', $role_slug)->where_in('feature_key', $keys)->delete('feature_settings');
        }
        $this->clear_cache();
        return TRUE;
    }

    public function set_single_setting($role_slug, $feature_key, $is_enabled, $user_id = NULL)
    {
        $val = $is_enabled ? 1 : 0;
        $existing = $this->db->get_where('feature_settings', array(
            'role_slug'   => $role_slug,
            'feature_key' => $feature_key
        ))->row();
        if ($existing) {
            $this->db->where('id', (int)$existing->id)->update('feature_settings', array(
                'is_enabled' => $val,
                'updated_by' => $user_id
            ));
        } else {
            $this->db->insert('feature_settings', array(
                'role_slug'   => $role_slug,
                'feature_key' => $feature_key,
                'is_enabled'  => $val,
                'updated_by'  => $user_id
            ));
        }
        $this->clear_cache();
        return TRUE;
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

    // ---------- Susunan Tampilan Portal Publik Vertikal & Horizontal (Dewaman) ----------

    public static function portal_navbar_defaults()
    {
        return array(
            'beranda'      => array('label' => 'Beranda',                     'icon' => 'fa-solid fa-house'),
            'jumat_ini'    => array('label' => "Jum'at Ini",                  'icon' => 'fa-solid fa-person-praying'),
            'direktori'    => array('label' => 'Direktori Masjid & Mushalla', 'icon' => 'fa-solid fa-mosque'),
            'struktur'     => array('label' => 'Struktur Organisasi',         'icon' => 'fa-solid fa-sitemap'),
            'tayangan'     => array('label' => 'Tayangan DMI',                'icon' => 'fa-brands fa-youtube'),
            'pendaftaran'  => array('label' => 'Pendaftaran & Layanan',       'icon' => 'fa-solid fa-file-signature'),
            'artikel'      => array('label' => 'Artikel',                     'icon' => 'fa-solid fa-book-open'),
            'info_terkini' => array('label' => 'Info Terkini',                'icon' => 'fa-solid fa-newspaper'),
            'tentang'      => array('label' => 'Tentang',                     'icon' => 'fa-solid fa-circle-info')
        );
    }

    public static function portal_beranda_defaults()
    {
        return array(
            'hero_banner' => array(
                'label'       => 'Banner Carousel Hero Utama',
                'desc'        => 'Slide foto utama Bundaran Besar & Masjid Raya Kalteng',
                'icon'        => 'fa-solid fa-images',
                'group'       => 'Hero Atas',
                'layout_type' => 'none',
                'default_layout' => 'row',
                'default_cols'   => ''
            ),
            'travel_strip' => array(
                'label'       => 'Strip Animasi "Sedang di Perjalanan?"',
                'desc'        => 'Banner animasi masjid & mobil + tombol Cari Masjid Terdekat',
                'icon'        => 'fa-solid fa-car-side',
                'group'       => 'Hero Atas',
                'layout_type' => 'none',
                'default_layout' => 'row',
                'default_cols'   => ''
            ),
            'hero_headline_sholat' => array(
                'label'       => 'Headline Utama & Widget Jadwal Sholat',
                'desc'        => 'Atur posisi horizontal: Headline Kiri + Sholat Kanan, tukar Kanan-Kiri, atau tumpuk Vertikal',
                'icon'        => 'fa-solid fa-moon',
                'group'       => 'Hero Atas',
                'layout_type' => 'split',
                'default_layout' => 'row',
                'default_cols'   => '',
                'split_labels' => array(
                    'row'         => 'Horizontal: Headline Kiri & Jadwal Sholat Kanan',
                    'row-reverse' => 'Horizontal (Tukar): Jadwal Sholat Kiri & Headline Kanan',
                    'column'      => 'Vertikal: Tumpuk 1 Kolom Penuh'
                )
            ),
            'hero_search' => array(
                'label'       => 'Kotak Pencarian Profil Masjid & Mushalla',
                'desc'        => 'Formulir pencarian wilayah, tipe, tipologi, dan kata kunci',
                'icon'        => 'fa-solid fa-magnifying-glass',
                'group'       => 'Hero Atas',
                'layout_type' => 'none',
                'default_layout' => 'row',
                'default_cols'   => ''
            ),
            'hero_quick_cards' => array(
                'label'       => '2 Kartu Tautan Cepat (Tayangan & Panel)',
                'desc'        => 'Atur urutan horizontal kiri-kanan kartu atau ubah menjadi tumpuk vertikal',
                'icon'        => 'fa-solid fa-bolt',
                'group'       => 'Hero Atas',
                'layout_type' => 'cards_2',
                'default_layout' => 'row',
                'default_cols'   => '2',
                'default_items'  => array('tayangan', 'panel'),
                'item_labels'    => array(
                    'tayangan' => 'Tayangan DMI Prov Kalteng',
                    'panel'    => 'Panel Admin / Pendaftaran'
                )
            ),
            'artikel_sorotan' => array(
                'label'       => 'Sorotan Artikel Kemasjidan Terbaru',
                'desc'        => 'Atur posisi Artikel Utama vs Daftar 4 Artikel (Kiri-Kanan, Tukar, atau Vertikal)',
                'icon'        => 'fa-solid fa-book-open',
                'group'       => 'Konten Beranda',
                'layout_type' => 'split',
                'default_layout' => 'row',
                'default_cols'   => '',
                'split_labels' => array(
                    'row'         => 'Horizontal: Artikel Utama Kiri & Daftar 4 Artikel Kanan',
                    'row-reverse' => 'Horizontal (Tukar): Daftar 4 Artikel Kiri & Utama Kanan',
                    'column'      => 'Vertikal: Tumpuk 1 Kolom Penuh'
                )
            ),
            'stat_kpi' => array(
                'label'       => '4 Kartu Statistik KPI Kalteng',
                'desc'        => 'Susun urutan horizontal 4 kartu KPI & pilih grid 4 Kolom / 2 Kolom / 1 Kolom Vertikal',
                'icon'        => 'fa-solid fa-chart-pie',
                'group'       => 'Konten Beranda',
                'layout_type' => 'cards_4',
                'default_layout' => 'row',
                'default_cols'   => '4',
                'default_items'  => array('masjid', 'mushalla', 'total', 'pengurus'),
                'item_labels'    => array(
                    'masjid'   => 'Masjid Terdaftar',
                    'mushalla' => 'Mushalla Terdaftar',
                    'total'    => 'Total Masjid & Mushalla',
                    'pengurus' => 'Pengurus & Takmir Aktif'
                )
            ),
            'jumat_ini' => array(
                'label'       => 'Info "Jumat Ini" & Agenda Kajian Lokal',
                'desc'        => 'Atur posisi horizontal Khatib Jumat vs Kajian Lokal (Kiri-Kanan, Tukar, atau Vertikal)',
                'icon'        => 'fa-solid fa-person-praying',
                'group'       => 'Konten Beranda',
                'layout_type' => 'split',
                'default_layout' => 'row',
                'default_cols'   => '',
                'split_labels' => array(
                    'row'         => 'Horizontal: Khatib Jumat Kiri & Kajian Lokal Kanan',
                    'row-reverse' => 'Horizontal (Tukar): Kajian Lokal Kiri & Khatib Jumat Kanan',
                    'column'      => 'Vertikal: Tumpuk 1 Kolom Penuh'
                )
            ),
            'tayangan_dmi' => array(
                'label'       => 'Tayangan DMI Prov Kalteng (YouTube)',
                'desc'        => 'Atur susunan horizontal jumlah kolom kartu video (4, 3, 2, atau 1 kolom vertikal)',
                'icon'        => 'fa-brands fa-youtube',
                'group'       => 'Konten Beranda',
                'layout_type' => 'grid_4',
                'default_layout' => 'row',
                'default_cols'   => '4'
            ),
            'ringkasan_provinsi' => array(
                'label'       => 'Ringkasan Data Provinsi (4 Kartu + Grafik)',
                'desc'        => 'Susun urutan horizontal 4 kartu ringkasan (Masjid, Mushalla, Cakupan, Update) & jumlah kolom',
                'icon'        => 'fa-solid fa-layer-group',
                'group'       => 'Konten Beranda',
                'layout_type' => 'cards_4',
                'default_layout' => 'row',
                'default_cols'   => '4',
                'default_items'  => array('data_masjid', 'data_mushalla', 'cakupan', 'update'),
                'item_labels'    => array(
                    'data_masjid'   => 'Data Masjid',
                    'data_mushalla' => 'Data Mushalla',
                    'cakupan'       => 'Cakupan Wilayah',
                    'update'        => 'Update Terbaru'
                )
            ),
            'peta_sebaran' => array(
                'label'       => 'Peta Sebaran Interaktif Kalimantan Tengah',
                'desc'        => 'Filter wilayah, tipe, tipologi, status tanah & peta Leaflet se-Kalteng',
                'icon'        => 'fa-solid fa-map-location-dot',
                'group'       => 'Konten Beranda',
                'layout_type' => 'none',
                'default_layout' => 'row',
                'default_cols'   => ''
            ),
            'cek_terdaftar' => array(
                'label'       => 'Seksi "Sudahkah Masjid/Mushalla Terdaftar?"',
                'desc'        => 'Atur posisi Ilustrasi Masjid vs Daftar Persyaratan & Cek ID (Kiri-Kanan, Tukar, atau Vertikal)',
                'icon'        => 'fa-solid fa-qrcode',
                'group'       => 'Konten Beranda',
                'layout_type' => 'split',
                'default_layout' => 'row',
                'default_cols'   => '',
                'split_labels' => array(
                    'row'         => 'Horizontal: Ilustrasi Kiri & Persyaratan/Cek ID Kanan',
                    'row-reverse' => 'Horizontal (Tukar): Persyaratan/Cek ID Kiri & Ilustrasi Kanan',
                    'column'      => 'Vertikal: Tumpuk 1 Kolom Penuh'
                )
            ),
            'alur_pendaftaran' => array(
                'label'       => 'Pilih Tipe, Persyaratan & Alur Pendaftaran 6 Tahap',
                'desc'        => 'Atur susunan horizontal 2 kartu Pilih Tipe (Masjid & Mushalla) beserta timeline 6 tahap',
                'icon'        => 'fa-solid fa-diagram-project',
                'group'       => 'Konten Beranda',
                'layout_type' => 'split',
                'default_layout' => 'row',
                'default_cols'   => '',
                'split_labels' => array(
                    'row'         => 'Horizontal: Kartu Masjid Kiri & Kartu Mushalla Kanan',
                    'row-reverse' => 'Horizontal (Tukar): Kartu Mushalla Kiri & Kartu Masjid Kanan',
                    'column'      => 'Vertikal: Tumpuk 1 Kolom Penuh'
                )
            ),
            'gamifikasi' => array(
                'label'       => 'Apresiasi Masjid Teraktif & Data Terlengkap',
                'desc'        => 'Atur jumlah kolom horizontal kartu peringkat & kelengkapan profil (4, 2, atau 1 kolom)',
                'icon'        => 'fa-solid fa-trophy',
                'group'       => 'Konten Beranda',
                'layout_type' => 'grid_4',
                'default_layout' => 'row',
                'default_cols'   => '4'
            ),
            'unggulan_berita' => array(
                'label'       => 'Masjid & Mushalla Unggulan + Info Terkini / Berita',
                'desc'        => 'Atur jumlah kolom horizontal kartu unggulan & berita (3, 2, atau 1 kolom vertikal)',
                'icon'        => 'fa-solid fa-newspaper',
                'group'       => 'Konten Beranda',
                'layout_type' => 'grid_3',
                'default_layout' => 'row',
                'default_cols'   => '3'
            )
        );
    }

    public function get_portal_layout()
    {
        if (self::$portal_layout_cache !== NULL) {
            return self::$portal_layout_cache;
        }

        $nav_defs = self::portal_navbar_defaults();
        $sec_defs = self::portal_beranda_defaults();

        $saved_nav = array();
        $saved_sec = array();

        if ($this->db->table_exists('portal_layout_settings')) {
            $rows = $this->db->get('portal_layout_settings')->result();
            foreach ($rows as $row) {
                $decoded = json_decode((string)$row->config_json, TRUE);
                if (!is_array($decoded)) continue;
                if ($row->setting_key === 'navbar_items') {
                    $saved_nav = $decoded;
                } elseif ($row->setting_key === 'beranda_sections') {
                    $saved_sec = $decoded;
                }
            }
        }

        // Bangun urutan horizontal navbar yang valid & lengkap
        $navbar = array();
        foreach ($saved_nav as $nk) {
            if (is_string($nk) && isset($nav_defs[$nk]) && !in_array($nk, $navbar, TRUE)) {
                $navbar[] = $nk;
            }
        }
        foreach (array_keys($nav_defs) as $nk) {
            if (!in_array($nk, $navbar, TRUE)) {
                $navbar[] = $nk;
            }
        }

        // Bangun urutan vertikal & opsi horizontal seksi beranda
        $sections = array();
        $seen = array();
        foreach ($saved_sec as $entry) {
            if (!is_array($entry) || empty($entry['key'])) continue;
            $k = (string)$entry['key'];
            if (!isset($sec_defs[$k]) || isset($seen[$k])) continue;
            $seen[$k] = TRUE;
            $sections[] = $this->_normalize_portal_section($k, $sec_defs[$k], $entry);
        }
        foreach ($sec_defs as $k => $def) {
            if (!isset($seen[$k])) {
                $sections[] = $this->_normalize_portal_section($k, $def, array());
            }
        }

        self::$portal_layout_cache = array(
            'navbar'   => $navbar,
            'sections' => $sections
        );
        return self::$portal_layout_cache;
    }

    private function _normalize_portal_section($key, $def, $raw)
    {
        $layout = isset($raw['layout']) ? (string)$raw['layout'] : $def['default_layout'];
        if (!in_array($layout, array('row', 'row-reverse', 'column'), TRUE)) {
            $layout = $def['default_layout'];
        }
        $cols = isset($raw['cols']) ? (string)$raw['cols'] : (string)$def['default_cols'];
        $allowed_cols = array();
        if ($def['layout_type'] === 'cards_2') {
            $allowed_cols = array('2', '1');
        } elseif ($def['layout_type'] === 'cards_4') {
            $allowed_cols = array('4', '2', '1');
        } elseif ($def['layout_type'] === 'grid_4') {
            $allowed_cols = array('4', '3', '2', '1');
        } elseif ($def['layout_type'] === 'grid_3') {
            $allowed_cols = array('3', '2', '1');
        }
        if (!empty($allowed_cols) && !in_array($cols, $allowed_cols, TRUE)) {
            $cols = (string)$def['default_cols'];
        }

        $items = array();
        if (!empty($def['default_items'])) {
            $raw_items = (isset($raw['items']) && is_array($raw['items'])) ? $raw['items'] : array();
            foreach ($raw_items as $ik) {
                if (is_string($ik) && in_array($ik, $def['default_items'], TRUE) && !in_array($ik, $items, TRUE)) {
                    $items[] = $ik;
                }
            }
            foreach ($def['default_items'] as $ik) {
                if (!in_array($ik, $items, TRUE)) {
                    $items[] = $ik;
                }
            }
        }

        return array(
            'key'    => $key,
            'layout' => $layout,
            'cols'   => $cols,
            'items'  => $items
        );
    }

    public function save_portal_layout($sections_order, $layouts_map, $cols_map, $items_map, $navbar_order, $user_id = NULL)
    {
        if (!$this->db->table_exists('portal_layout_settings')) {
            return FALSE;
        }
        $nav_defs = self::portal_navbar_defaults();
        $sec_defs = self::portal_beranda_defaults();

        // Sanitize navbar horizontal order
        $clean_nav = array();
        if (is_array($navbar_order)) {
            foreach ($navbar_order as $nk) {
                $nk = trim((string)$nk);
                if (isset($nav_defs[$nk]) && !in_array($nk, $clean_nav, TRUE)) {
                    $clean_nav[] = $nk;
                }
            }
        }
        foreach (array_keys($nav_defs) as $nk) {
            if (!in_array($nk, $clean_nav, TRUE)) {
                $clean_nav[] = $nk;
            }
        }

        // Sanitize vertical section order + horizontal layout options
        $clean_sec = array();
        $seen = array();
        $ordered_keys = is_array($sections_order) ? $sections_order : array();
        foreach (array_keys($sec_defs) as $dk) {
            if (!in_array($dk, $ordered_keys, TRUE)) {
                $ordered_keys[] = $dk;
            }
        }
        foreach ($ordered_keys as $sk) {
            $sk = trim((string)$sk);
            if (!isset($sec_defs[$sk]) || isset($seen[$sk])) continue;
            $seen[$sk] = TRUE;
            $raw = array(
                'layout' => (is_array($layouts_map) && isset($layouts_map[$sk])) ? $layouts_map[$sk] : $sec_defs[$sk]['default_layout'],
                'cols'   => (is_array($cols_map) && isset($cols_map[$sk])) ? $cols_map[$sk] : $sec_defs[$sk]['default_cols'],
                'items'  => (is_array($items_map) && isset($items_map[$sk]) && is_array($items_map[$sk])) ? $items_map[$sk] : array()
            );
            $clean_sec[] = $this->_normalize_portal_section($sk, $sec_defs[$sk], $raw);
        }

        $pairs = array(
            'navbar_items'     => json_encode($clean_nav),
            'beranda_sections' => json_encode($clean_sec)
        );

        $this->db->trans_start();
        foreach ($pairs as $skey => $json) {
            $existing = $this->db->get_where('portal_layout_settings', array('setting_key' => $skey))->row();
            if ($existing) {
                $this->db->where('id', (int)$existing->id)->update('portal_layout_settings', array(
                    'config_json' => $json,
                    'updated_by'  => $user_id
                ));
            } else {
                $this->db->insert('portal_layout_settings', array(
                    'setting_key' => $skey,
                    'config_json' => $json,
                    'updated_by'  => $user_id
                ));
            }
        }
        $this->db->trans_complete();
        $this->clear_cache();
        return $this->db->trans_status();
    }

    public function reset_portal_layout()
    {
        if (!$this->db->table_exists('portal_layout_settings')) {
            return TRUE;
        }
        $this->db->where_in('setting_key', array('navbar_items', 'beranda_sections'))->delete('portal_layout_settings');
        $this->clear_cache();
        return TRUE;
    }
}
