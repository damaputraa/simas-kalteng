<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'beranda';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ============================================================================
// PUBLIC PORTAL ROUTES — PW DMI PROV KALTENG
// ============================================================================
$route['beranda']                       = 'beranda/index';
$route['masjid/(:any)']                 = 'profil/by_slug/$1';
$route['profil/masjid']                 = 'profil/masjid';
$route['profil/mushalla']               = 'profil/mushalla';
$route['profil/cari']                   = 'profil/cari';
$route['profil/detail/(:num)']          = 'profil/detail/$1';
$route['profil/cetak/(:num)']           = 'profil/cetak/$1';

$route['program']                       = 'program/index';
$route['tayangan']                      = 'program/index';
$route['artikel']                       = 'artikel_publik/index';
$route['artikel/(:any)']                = 'artikel_publik/detail/$1';
$route['statistik']                     = 'statistik/index';
$route['statistik/kabupaten/(:num)']    = 'statistik/kabupaten/$1';
$route['statistik/kecamatan/(:num)']    = 'statistik/kecamatan/$1';

$route['peta']                          = 'peta/index';
$route['struktur-organisasi']           = 'pd_dmi/index';
$route['struktur-organisasi/provinsi']  = 'pd_dmi/provinsi';
$route['struktur-organisasi/sk/provinsi'] = 'pd_dmi/unduh_sk/0';
$route['struktur-organisasi/(:num)']    = 'pd_dmi/detail/$1';
$route['struktur-organisasi/sk/(:num)'] = 'pd_dmi/unduh_sk/$1';
$route['pd-dmi']                        = 'pd_dmi/index';
$route['pd-dmi/(:num)']                 = 'pd_dmi/detail/$1';
$route['tentang']                       = 'tentang/index';

// Pengajuan online & kirim berkas (tanpa perlu login / dari masyarakat & DKM)
$route['pengajuan']                     = 'pengajuan/index';
$route['pengajuan/cek-status']          = 'pengajuan/cek_status';

$route['info-terkini']                  = 'berita/index';
$route['info-terkini/(:any)']           = 'berita/detail/$1';
$route['jumat-ini']                     = 'jumat_ini/index';
$route['galeri']                        = 'galeri/index';
$route['faq']                           = 'faq/index';
$route['kontak']                        = 'kontak/index';

// Public & AJAX JSON API Routes
$route['api/kecamatan/(:num)']          = 'api/kecamatan/$1';
$route['api/kelurahan/(:num)']          = 'api/kelurahan/$1';
$route['api/tipologi']                  = 'api/tipologi';
$route['api/rumah-ibadah/datatables']   = 'api/rumah_ibadah_datatables';
$route['api/peta/markers']              = 'api/peta_markers';
$route['api/statistik/drilldown/(:num)'] = 'api/statistik_drilldown/$1';
$route['api/geocode']                   = 'api/geocode';
$route['api/jadwal-sholat']             = 'api/jadwal_sholat';
$route['api/cek-id']                    = 'api/cek_id';
$route['api/masjid-terdekat']           = 'api/masjid_terdekat';

// Auth Routes & Undangan Khusus Pembuatan Akun Pengurus Masjid
$route['login']                         = 'auth/login';
$route['auth/login']                    = 'auth/login';
$route['auth/logout']                   = 'auth/logout';
$route['daftar-akun/(:any)']            = 'auth/daftar_akun/$1';

// ============================================================================
// ADMIN PANEL ROUTES (4-Role RBAC: Dewaman, Admin Prov. PW DMI, PD DMI Kab/Kota, Admin Masjid)
// ============================================================================
$route['admin']                                = 'admin/dashboard/index';
$route['admin/dashboard']                      = 'admin/dashboard/index';
$route['admin/quick-search']                   = 'admin/dashboard/quick_search';

// Kontrol Menu, Fitur, Susunan Sidebar & Teks UI Khusus Dewaman (Master Admin di atas Admin Prov.)
$route['admin/fitur-akses']                      = 'admin/fitur/index';
$route['admin/fitur-akses/simpan']               = 'admin/fitur/simpan';
$route['admin/fitur-akses/kartu-simpan']         = 'admin/fitur/kartu_simpan';
$route['admin/fitur-akses/kartu-reset']          = 'admin/fitur/kartu_reset';
$route['admin/fitur-akses/sidebar-simpan']       = 'admin/fitur/sidebar_simpan';
$route['admin/fitur-akses/sidebar-reset']        = 'admin/fitur/sidebar_reset';
$route['admin/fitur-akses/teks-simpan']          = 'admin/fitur/teks_simpan';
$route['admin/fitur-akses/teks-frasa-tambah']    = 'admin/fitur/teks_frasa_tambah';
$route['admin/fitur-akses/teks-frasa-hapus/(:num)'] = 'admin/fitur/teks_frasa_hapus/$1';
$route['admin/fitur-akses/teks-reset']           = 'admin/fitur/teks_reset';
$route['admin/fitur-akses/portal-layout-simpan'] = 'admin/fitur/portal_layout_simpan';
$route['admin/fitur-akses/portal-layout-reset']  = 'admin/fitur/portal_layout_reset';
$route['admin/fitur-akses/reset-data']           = 'admin/fitur/reset_data';

// Manajemen PW DMI Provinsi & PD DMI Kab/Kota & Struktur Organisasi (Admin Prov. & PD DMI Kab/Kota)
$route['admin/pd-dmi']                           = 'admin/pd_dmi/index';
$route['admin/pd-dmi/provinsi']                  = 'admin/pd_dmi/detail/0';
$route['admin/pd-dmi/provinsi/form']             = 'admin/pd_dmi/form/0';
$route['admin/pd-dmi/detail/(:num)']             = 'admin/pd_dmi/detail/$1';
$route['admin/pd-dmi/form']                      = 'admin/pd_dmi/form';
$route['admin/pd-dmi/form/(:num)']               = 'admin/pd_dmi/form/$1';
$route['admin/pd-dmi/simpan']                    = 'admin/pd_dmi/simpan';
$route['admin/pd-dmi/pengurus-simpan/(:num)']    = 'admin/pd_dmi/pengurus_simpan/$1';
$route['admin/pd-dmi/pengurus-hapus/(:num)']     = 'admin/pd_dmi/pengurus_hapus/$1';
$route['admin/pd-dmi/sk-simpan/(:num)']          = 'admin/pd_dmi/sk_simpan/$1';
$route['admin/pd-dmi/sk-hapus/(:num)']           = 'admin/pd_dmi/sk_hapus/$1';
$route['admin/pd-dmi/sk-unduh/(:num)']           = 'admin/pd_dmi/sk_unduh/$1';
$route['admin/pd-dmi/sk-utama/(:num)']           = 'admin/pd_dmi/sk_utama/$1';
$route['admin/pd-dmi/pc-simpan/(:num)']          = 'admin/pd_dmi/pc_simpan/$1';
$route['admin/pd-dmi/pc-hapus/(:num)']           = 'admin/pd_dmi/pc_hapus/$1';
$route['admin/pd-dmi/pc-toggle/(:num)']          = 'admin/pd_dmi/pc_toggle/$1';
$route['admin/pd-dmi/wa-toggle/(:num)']          = 'admin/pd_dmi/wa_toggle/$1';
$route['admin/pd-dmi/export-excel']              = 'admin/pd_dmi/export_excel';
$route['admin/pd-dmi/export-pdf']                = 'admin/pd_dmi/export_pdf';

// Manajemen Masjid & Mushalla (Super Admin: full; Admin Masjid: masjid sendiri; PD DMI: ringkasan agregat)
$route['admin/masjid-saya']                    = 'admin/rumah_ibadah/masjid_saya';
$route['admin/rumah-ibadah']                   = 'admin/rumah_ibadah/index';
$route['admin/rumah-ibadah/datatables']        = 'admin/rumah_ibadah/datatables';
$route['admin/rumah-ibadah/template-excel']    = 'admin/rumah_ibadah/template_excel';
$route['admin/rumah-ibadah/import-excel']      = 'admin/rumah_ibadah/import_excel';
$route['admin/rumah-ibadah/tambah']            = 'admin/rumah_ibadah/create';
$route['admin/rumah-ibadah/edit/(:num)']       = 'admin/rumah_ibadah/edit/$1';
$route['admin/rumah-ibadah/detail/(:num)']     = 'admin/rumah_ibadah/detail/$1';
$route['admin/rumah-ibadah/hapus/(:num)']      = 'admin/rumah_ibadah/delete/$1';
$route['admin/rumah-ibadah/foto-utama/(:num)'] = 'admin/rumah_ibadah/set_primary_photo/$1';
$route['admin/rumah-ibadah/foto-hapus/(:num)'] = 'admin/rumah_ibadah/delete_photo/$1';
$route['admin/rumah-ibadah/dokumen/(:num)/(:any)'] = 'admin/rumah_ibadah/download_dokumen/$1/$2';

// Data SDM & Pengurus / Kaum / Marbot (Super Admin & Admin Masjid; Export/Import/Template)
$route['admin/sdm']                            = 'admin/sdm/index';
$route['admin/sdm/tambah']                     = 'admin/sdm/form';
$route['admin/sdm/edit/(:num)']                = 'admin/sdm/form/$1';
$route['admin/sdm/hapus/(:num)']               = 'admin/sdm/hapus/$1';
$route['admin/sdm/export-excel']               = 'admin/sdm/export_excel';
$route['admin/sdm/export-csv']                 = 'admin/sdm/export_csv';
$route['admin/sdm/template-excel']             = 'admin/sdm/template_excel';
$route['admin/sdm/template-csv']               = 'admin/sdm/template_csv';
$route['admin/sdm/import']                     = 'admin/sdm/import';

// Buku Kas Digital Masjid (Super Admin, Admin Kab/Kota & Admin Masjid)
$route['admin/kas']                            = 'admin/kas/index';
$route['admin/kas/simpan']                     = 'admin/kas/simpan';
$route['admin/kas/hapus/(:num)']               = 'admin/kas/hapus/$1';
$route['admin/kas/export-excel']               = 'admin/kas/export_excel';
$route['admin/kas/laporan-jumat-pdf']          = 'admin/kas/laporan_jumat_pdf';

// Pusat Operasional Harian Takmir ("Kantor Digital Masjid" — Terkontrol ON/OFF Dewaman)
$route['admin/imam-khatib']                       = 'admin/imam_khatib/index';
$route['admin/imam-khatib/simpan']                = 'admin/imam_khatib/simpan';
$route['admin/imam-khatib/status/(:num)']         = 'admin/imam_khatib/status/$1';
$route['admin/imam-khatib/hapus/(:num)']          = 'admin/imam_khatib/hapus/$1';
$route['admin/imam-khatib/bursa-simpan']          = 'admin/imam_khatib/bursa_simpan';
$route['admin/imam-khatib/bursa-status/(:num)']   = 'admin/imam_khatib/bursa_status/$1';
$route['admin/imam-khatib/bursa-hapus/(:num)']    = 'admin/imam_khatib/bursa_hapus/$1';

$route['admin/surat']                             = 'admin/surat/index';
$route['admin/surat/simpan']                      = 'admin/surat/simpan';
$route['admin/surat/pdf/(:num)']                  = 'admin/surat/pdf/$1';
$route['admin/surat/hapus/(:num)']                = 'admin/surat/hapus/$1';

$route['admin/inventaris']                        = 'admin/inventaris/index';
$route['admin/inventaris/simpan']                 = 'admin/inventaris/simpan';
$route['admin/inventaris/servis/(:num)']          = 'admin/inventaris/servis/$1';
$route['admin/inventaris/hapus/(:num)']           = 'admin/inventaris/hapus/$1';

$route['admin/zakat-kurban']                      = 'admin/zakat_kurban/index';
$route['admin/zakat-kurban/kampanye-simpan']      = 'admin/zakat_kurban/kampanye_simpan';
$route['admin/zakat-kurban/kampanye-hapus/(:num)'] = 'admin/zakat_kurban/kampanye_hapus/$1';
$route['admin/zakat-kurban/detail/(:num)']        = 'admin/zakat_kurban/detail/$1';
$route['admin/zakat-kurban/donatur-simpan/(:num)'] = 'admin/zakat_kurban/donatur_simpan/$1';
$route['admin/zakat-kurban/donatur-hapus/(:num)']  = 'admin/zakat_kurban/donatur_hapus/$1';
$route['admin/zakat-kurban/distribusi-simpan/(:num)'] = 'admin/zakat_kurban/distribusi_simpan/$1';
$route['admin/zakat-kurban/distribusi-ambil/(:num)']  = 'admin/zakat_kurban/distribusi_ambil/$1';
$route['admin/zakat-kurban/distribusi-hapus/(:num)']  = 'admin/zakat_kurban/distribusi_hapus/$1';
$route['admin/zakat-kurban/kupon/(:num)']         = 'admin/zakat_kurban/kupon/$1';

$route['admin/poster']                            = 'admin/poster/index';

// Jadwal Kegiatan & Kajian Masjid (Super Admin & Admin Masjid)
$route['admin/kegiatan']                       = 'admin/kegiatan/index';
$route['admin/kegiatan/simpan']                = 'admin/kegiatan/simpan';
$route['admin/kegiatan/hapus/(:num)']          = 'admin/kegiatan/hapus/$1';

// Pengumuman Web (Broadcast PW DMI & PD DMI ke Admin Kab/Kota & Admin Masjid)
$route['admin/pengumuman']                     = 'admin/pengumuman/index';
$route['admin/pengumuman/simpan']              = 'admin/pengumuman/simpan';
$route['admin/pengumuman/baca/(:num)']         = 'admin/pengumuman/baca/$1';
$route['admin/pengumuman/hapus/(:num)']        = 'admin/pengumuman/hapus/$1';
$route['admin/pengumuman/lampiran/(:num)']     = 'admin/pengumuman/lampiran/$1';

// Pengajuan Online, Berkas, Template Google Drive & LPJ (Berjenjang: Masjid -> PD DMI Kab/Kota -> PW DMI Provinsi)
$route['admin/pengajuan']                           = 'admin/pengajuan/index';
$route['admin/pengajuan/tambah']                    = 'admin/pengajuan/tambah';
$route['admin/pengajuan/tinjau/(:num)']             = 'admin/pengajuan/tinjau/$1';
$route['admin/pengajuan/verifikasi-kabkota/(:num)'] = 'admin/pengajuan/verifikasi_kabkota/$1';
$route['admin/pengajuan/proses/(:num)']             = 'admin/pengajuan/proses/$1';
$route['admin/pengajuan/revisi-kirim/(:num)']       = 'admin/pengajuan/revisi_kirim/$1';
$route['admin/pengajuan/lpj/(:num)']                = 'admin/pengajuan/lpj/$1';
$route['admin/pengajuan/berkas/(:num)']             = 'admin/pengajuan/download_berkas/$1';
$route['admin/pengajuan/file/(:num)/(:any)']        = 'admin/pengajuan/download_file/$1/$2';
$route['admin/pengajuan/format-dokumen']            = 'admin/pengajuan/format_dokumen';
$route['admin/pengajuan/template-default']          = 'admin/pengajuan/download_template_default';
$route['admin/pengajuan/template-simpan']           = 'admin/pengajuan/template_simpan';
$route['admin/pengajuan/template-hapus/(:num)']     = 'admin/pengajuan/template_hapus/$1';

// Link & Instruksi Khusus Pembuatan Akun Pengurus Masjid (PD DMI Kab/Kota & Admin Prov.)
$route['admin/undangan-akun']                       = 'admin/undangan_akun/index';
$route['admin/undangan-akun/buat']                  = 'admin/undangan_akun/buat';
$route['admin/undangan-akun/cabut/(:num)']          = 'admin/undangan_akun/cabut/$1';

// Tayangan DMI Prov Kalteng (YouTube - Super Admin)
$route['admin/program']                        = 'admin/program/index';
$route['admin/program/tambah']                 = 'admin/program/form';
$route['admin/program/edit/(:num)']            = 'admin/program/form/$1';
$route['admin/program/hapus/(:num)']           = 'admin/program/hapus/$1';

// Artikel Editorial Kemasjidan (Super Admin)
$route['admin/tulisan']                        = 'admin/tulisan/index';
$route['admin/tulisan/tambah']                 = 'admin/tulisan/form';
$route['admin/tulisan/edit/(:num)']            = 'admin/tulisan/form/$1';
$route['admin/tulisan/hapus/(:num)']           = 'admin/tulisan/hapus/$1';

// Verifikasi Final Profil Masjid (Super Admin)
$route['admin/verifikasi']                     = 'admin/verifikasi/index';
$route['admin/verifikasi/tinjau/(:num)']       = 'admin/verifikasi/review/$1';
$route['admin/verifikasi/proses/(:num)']       = 'admin/verifikasi/process/$1';

// Master Data (Super Admin)
$route['admin/master/wilayah']                   = 'admin/master/wilayah';
$route['admin/master/kabupaten-simpan']          = 'admin/master/save_kabupaten';
$route['admin/master/kabupaten-hapus/(:num)']    = 'admin/master/delete_kabupaten/$1';
$route['admin/master/kecamatan-simpan']          = 'admin/master/save_kecamatan';
$route['admin/master/kecamatan-hapus/(:num)']    = 'admin/master/delete_kecamatan/$1';
$route['admin/master/kelurahan-simpan']          = 'admin/master/save_kelurahan';
$route['admin/master/kelurahan-hapus/(:num)']    = 'admin/master/delete_kelurahan/$1';
$route['admin/master/tipologi']                  = 'admin/master/tipologi';
$route['admin/master/tipologi-simpan']           = 'admin/master/save_tipologi';
$route['admin/master/tipologi-hapus/(:num)']     = 'admin/master/delete_tipologi/$1';
$route['admin/master/fasilitas']                 = 'admin/master/fasilitas';
$route['admin/master/fasilitas-simpan']          = 'admin/master/save_fasilitas';
$route['admin/master/fasilitas-hapus/(:num)']    = 'admin/master/delete_fasilitas/$1';
$route['admin/master/status-tanah']              = 'admin/master/status_tanah';
$route['admin/master/status-tanah-simpan']       = 'admin/master/save_status_tanah';
$route['admin/master/status-tanah-hapus/(:num)'] = 'admin/master/delete_status_tanah/$1';

// Konten & Pengaturan (Super Admin)
$route['admin/artikel']                        = 'admin/artikel/index';
$route['admin/artikel/tambah']                 = 'admin/artikel/form';
$route['admin/artikel/edit/(:num)']            = 'admin/artikel/form/$1';
$route['admin/artikel/hapus/(:num)']           = 'admin/artikel/hapus/$1';
$route['admin/pertanyaan']                     = 'admin/pertanyaan/index';
$route['admin/pertanyaan/simpan']              = 'admin/pertanyaan/simpan';
$route['admin/pertanyaan/hapus/(:num)']        = 'admin/pertanyaan/hapus/$1';
$route['admin/pesan']                          = 'admin/pesan/index';
$route['admin/pesan/baca/(:num)']              = 'admin/pesan/baca/$1';
$route['admin/pesan/hapus/(:num)']             = 'admin/pesan/hapus/$1';
$route['admin/users']                          = 'admin/users/index';
$route['admin/users/tambah']                   = 'admin/users/create';
$route['admin/users/edit/(:num)']              = 'admin/users/edit/$1';
$route['admin/users/hapus/(:num)']             = 'admin/users/delete/$1';
$route['admin/users/toggle/(:num)']            = 'admin/users/toggle/$1';
$route['admin/users/masjid-info/(:num)']       = 'admin/users/masjid_info/$1';
$route['admin/audit']                          = 'admin/audit/index';

// Laporan (Super Admin: lengkap; PD DMI Kab/Kota: rekap statistik agregat saja)
$route['admin/laporan']                        = 'admin/laporan/index';
$route['admin/laporan/export-excel']           = 'admin/laporan/export_excel';
$route['admin/laporan/export-pdf']             = 'admin/laporan/export_pdf';

// Keamanan Akun & Media Sosial (Semua role)
$route['admin/sosmed']                         = 'admin/sosmed/index';
$route['admin/sosmed/simpan']                  = 'admin/sosmed/simpan';
$route['admin/sosmed/hapus/(:num)']            = 'admin/sosmed/hapus/$1';
$route['admin/akun']                           = 'admin/akun/index';
$route['admin/akun/password']                  = 'admin/akun/password';
