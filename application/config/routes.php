<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'beranda';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Public Portal Routes
$route['beranda']                       = 'beranda/index';
$route['profil/masjid']                 = 'profil/masjid';
$route['profil/mushalla']               = 'profil/mushalla';
$route['profil/cari']                   = 'profil/cari';
$route['profil/detail/(:num)']          = 'profil/detail/$1';
$route['profil/cetak/(:num)']           = 'profil/cetak/$1';
$route['profil/cek-id']                 = 'profil/cek_id';

$route['statistik']                     = 'statistik/index';
$route['statistik/kabupaten/(:num)']    = 'statistik/kabupaten/$1';
$route['statistik/kecamatan/(:num)']    = 'statistik/kecamatan/$1';

$route['peta']                          = 'peta/index';
$route['tentang']                       = 'tentang/index';

// Layanan publik & konten
$route['layanan/daftar']                = 'layanan/daftar';
$route['layanan/cek-pendaftaran']       = 'layanan/cek_pendaftaran';
$route['layanan/bantuan']               = 'layanan/bantuan';
$route['layanan/cek-bantuan']           = 'layanan/cek_bantuan';
$route['info-terkini']                  = 'berita/index';
$route['info-terkini/(:any)']           = 'berita/detail/$1';
$route['unduh-data']                    = 'unduh/index';
$route['unduh-data/excel']              = 'unduh/excel';
$route['unduh-data/csv']                = 'unduh/csv';
$route['galeri']                        = 'galeri/index';
$route['faq']                           = 'faq/index';
$route['kontak']                        = 'kontak/index';
$route['api/cek-nomor']                 = 'api/cek_nomor';

// Admin: layanan, konten, keamanan
$route['admin/permohonan']                  = 'admin/permohonan/index';
$route['admin/permohonan/tinjau/(:num)']    = 'admin/permohonan/tinjau/$1';
$route['admin/permohonan/proses/(:num)']    = 'admin/permohonan/proses/$1';
$route['admin/artikel']                     = 'admin/artikel/index';
$route['admin/artikel/tambah']              = 'admin/artikel/form';
$route['admin/artikel/edit/(:num)']         = 'admin/artikel/form/$1';
$route['admin/artikel/hapus/(:num)']        = 'admin/artikel/hapus/$1';
$route['admin/pertanyaan']                  = 'admin/pertanyaan/index';
$route['admin/pertanyaan/simpan']           = 'admin/pertanyaan/simpan';
$route['admin/pertanyaan/hapus/(:num)']     = 'admin/pertanyaan/hapus/$1';
$route['admin/pesan']                       = 'admin/pesan/index';
$route['admin/pesan/baca/(:num)']           = 'admin/pesan/baca/$1';
$route['admin/pesan/hapus/(:num)']          = 'admin/pesan/hapus/$1';
$route['admin/audit']                       = 'admin/audit/index';
$route['admin/akun']                        = 'admin/akun/index';
$route['admin/akun/password']               = 'admin/akun/password';

// Public & AJAX JSON API Routes
$route['api/kecamatan/(:num)']          = 'api/kecamatan/$1';
$route['api/kelurahan/(:num)']          = 'api/kelurahan/$1';
$route['api/tipologi']                  = 'api/tipologi';
$route['api/rumah-ibadah/datatables']   = 'api/rumah_ibadah_datatables';
$route['api/peta/markers']              = 'api/peta_markers';
$route['api/statistik/drilldown/(:num)'] = 'api/statistik_drilldown/$1';

// Auth Routes
$route['login']                         = 'auth/login';
$route['auth/login']                    = 'auth/login';
$route['auth/logout']                   = 'auth/logout';

// Admin Panel Routes (Multi-Role RBAC)
$route['admin']                                = 'admin/dashboard/index';
$route['admin/dashboard']                      = 'admin/dashboard/index';
$route['admin/quick-search']                   = 'admin/dashboard/quick_search';

$route['admin/rumah-ibadah']                   = 'admin/rumah_ibadah/index';
$route['admin/rumah-ibadah/datatables']        = 'admin/rumah_ibadah/datatables';
$route['admin/rumah-ibadah/tambah']            = 'admin/rumah_ibadah/create';
$route['admin/rumah-ibadah/edit/(:num)']       = 'admin/rumah_ibadah/edit/$1';
$route['admin/rumah-ibadah/detail/(:num)']     = 'admin/rumah_ibadah/detail/$1';
$route['admin/rumah-ibadah/hapus/(:num)']      = 'admin/rumah_ibadah/delete/$1';
$route['admin/rumah-ibadah/foto-utama/(:num)'] = 'admin/rumah_ibadah/set_primary_photo/$1';
$route['admin/rumah-ibadah/foto-hapus/(:num)'] = 'admin/rumah_ibadah/delete_photo/$1';

$route['admin/verifikasi']                     = 'admin/verifikasi/index';
$route['admin/verifikasi/tinjau/(:num)']       = 'admin/verifikasi/review/$1';
$route['admin/verifikasi/proses/(:num)']       = 'admin/verifikasi/process/$1';

$route['admin/master/wilayah']                 = 'admin/master/wilayah';
$route['admin/master/kabupaten-simpan']        = 'admin/master/save_kabupaten';
$route['admin/master/kabupaten-hapus/(:num)']  = 'admin/master/delete_kabupaten/$1';
$route['admin/master/kecamatan-simpan']        = 'admin/master/save_kecamatan';
$route['admin/master/kecamatan-hapus/(:num)']  = 'admin/master/delete_kecamatan/$1';
$route['admin/master/kelurahan-simpan']        = 'admin/master/save_kelurahan';
$route['admin/master/kelurahan-hapus/(:num)']  = 'admin/master/delete_kelurahan/$1';

$route['admin/master/tipologi']                = 'admin/master/tipologi';
$route['admin/master/tipologi-simpan']         = 'admin/master/save_tipologi';
$route['admin/master/tipologi-hapus/(:num)']   = 'admin/master/delete_tipologi/$1';

$route['admin/master/fasilitas']               = 'admin/master/fasilitas';
$route['admin/master/fasilitas-simpan']        = 'admin/master/save_fasilitas';
$route['admin/master/fasilitas-hapus/(:num)']  = 'admin/master/delete_fasilitas/$1';

$route['admin/master/status-tanah']            = 'admin/master/status_tanah';
$route['admin/master/status-tanah-simpan']     = 'admin/master/save_status_tanah';
$route['admin/master/status-tanah-hapus/(:num)'] = 'admin/master/delete_status_tanah/$1';

$route['admin/users']                          = 'admin/users/index';
$route['admin/users/tambah']                   = 'admin/users/create';
$route['admin/users/edit/(:num)']              = 'admin/users/edit/$1';
$route['admin/users/hapus/(:num)']             = 'admin/users/delete/$1';
$route['admin/users/toggle/(:num)']            = 'admin/users/toggle/$1';

$route['admin/laporan']                        = 'admin/laporan/index';
$route['admin/laporan/export-excel']           = 'admin/laporan/export_excel';
$route['admin/laporan/export-pdf']             = 'admin/laporan/export_pdf';
