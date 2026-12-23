<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Manajemen Masjid & Mushalla:
 * - super_admin   : Full CRUD + Data Sensitif + Foto + Hapus se-Kalteng
 * - admin_masjid  : Kelola penuh HANYA rumah_ibadah_id sendiri (Profil + Sensitif + Foto), TIDAK bisa tambah/hapus masjid atau ubah status verifikasi
 * - admin_kabkota : MODE TERBATAS — HANYA ringkasan read-only wilayah 1 Kab/Kota (NO edit, NO delete, NO sensitif!)
 */
class Rumah_ibadah extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
    }

    public function masjid_saya()
    {
        $this->require_roles('admin_masjid');
        $mid = (int)$this->current_user->rumah_ibadah_id;
        if ($mid <= 0) {
            show_error('Akun Admin Masjid Anda belum dikaitkan dengan data Masjid/Mushalla. Hubungi Super Admin PW DMI Prov Kalteng.', 403);
            return;
        }
        redirect('admin/rumah-ibadah/detail/' . $mid);
    }

    public function index()
    {
        if ($this->current_user->role_slug === 'admin_masjid') {
            $this->masjid_saya();
            return;
        }
        $scope = $this->get_scope();
        $selected_jenis = trim((string)$this->input->get('jenis', TRUE));
        if (!in_array($selected_jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $selected_jenis = '';
        }

        // Hitung statistik terpisah Masjid vs Mushalla untuk kartu pilihan
        $stats_all = $this->Rumah_ibadah_model->get_summary_stats($scope, FALSE);
        $count_by = function ($jenis, $status = NULL) use ($scope) {
            $this->db->from('rumah_ibadah ri')->where('ri.jenis', $jenis);
            if (!empty($scope['kabupaten_kota_id'])) {
                $this->db->where('ri.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
            }
            if ($status !== NULL) {
                $this->db->where('ri.status_verifikasi', $status);
            }
            return (int)$this->db->count_all_results();
        };

        $jenis_cards = array(
            'Masjid' => array(
                'total'     => $count_by('Masjid'),
                'disetujui' => $count_by('Masjid', 'disetujui'),
                'menunggu'  => $count_by('Masjid', 'menunggu')
            ),
            'Mushalla' => array(
                'total'     => $count_by('Mushalla'),
                'disetujui' => $count_by('Mushalla', 'disetujui'),
                'menunggu'  => $count_by('Mushalla', 'menunggu')
            )
        );

        $kabupatens = $this->Wilayah_model->get_all_kabupaten($scope);
        $kecamatans = array();
        if (!empty($scope['kabupaten_kota_id'])) {
            $kecamatans = $this->Wilayah_model->get_kecamatan_by_kabupaten($scope['kabupaten_kota_id'], $scope);
        }

        $page_title = ($this->current_user->role_slug === 'admin_kabkota')
            ? 'Ringkasan Masjid & Mushalla Wilayah'
            : ($selected_jenis !== '' ? ('Kelola Data ' . $selected_jenis) : 'Masjid & Mushalla');

        $this->render_admin('admin/rumah_ibadah/index', array(
            'active_menu'    => 'rumah_ibadah',
            'page_title'     => $page_title,
            'selected_jenis' => $selected_jenis,
            'jenis_cards'    => $jenis_cards,
            'stats_all'      => $stats_all,
            'kabupatens'     => $kabupatens,
            'kecamatans'     => $kecamatans,
            'tipologis'      => $this->Master_model->get_tipologi($selected_jenis ?: NULL),
            'filter_status'  => $this->input->get('status', TRUE),
            'is_readonly'    => ($this->current_user->role_slug === 'admin_kabkota')
        ));
    }

    public function datatables()
    {
        $scope = $this->get_scope();
        $draw  = (int)$this->input->post('draw');
        $role  = $this->current_user->role_slug;

        $params = array(
            'start'  => (int)$this->input->post('start'),
            'length' => (int)$this->input->post('length'),
            'search' => $this->input->post('search'),
            'order'  => $this->input->post('order'),
            'filters' => array(
                'jenis'             => $this->input->post('jenis', TRUE),
                'kabupaten_kota_id' => (int)$this->input->post('kabupaten_kota_id'),
                'kecamatan_id'      => (int)$this->input->post('kecamatan_id'),
                'tipologi_id'       => (int)$this->input->post('tipologi_id'),
                'status_verifikasi' => $this->input->post('status_verifikasi', TRUE)
            )
        );

        $result = $this->Rumah_ibadah_model->get_datatables($params, $scope, FALSE);
        $data = array();

        foreach ($result['rows'] as $row) {
            if ($role === 'admin_kabkota') {
                // Mode Terbatas PD DMI Kab/Kota: HANYA lihat profil publik & ringkasan, TANPA edit/hapus/sensitif!
                $pub_url = masjid_public_url($row);
                $actions = '<a href="' . $pub_url . '" target="_blank" class="btn btn-outline-success btn-sm" title="Lihat Profil Publik"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i>Publik</a>';
                $name_link = '<span class="fw-bold text-dark">' . e($row->nama) . '</span>';
            } else {
                $detail_url = site_url('admin/rumah-ibadah/detail/' . $row->id);
                $edit_url   = site_url('admin/rumah-ibadah/edit/' . $row->id);
                $kas_url    = site_url('admin/kas?rumah_ibadah_id=' . $row->id);
                $cetak_url  = site_url('profil/cetak/' . $row->id);
                $review_url = site_url('admin/verifikasi/tinjau/' . $row->id);

                $actions = '<div class="d-inline-flex gap-1">'
                    . '<a href="' . $detail_url . '" class="btn btn-outline-primary adm-action-btn" title="Detail"><i class="fa-solid fa-eye"></i></a>'
                    . '<a href="' . $edit_url . '" class="btn btn-outline-success adm-action-btn" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>';
                if ($role === 'super_admin') {
                    $actions .= '<a href="' . $kas_url . '" class="btn btn-adm-ghost adm-action-btn" title="Buku Kas Keuangan"><i class="fa-solid fa-wallet text-success"></i></a>';
                }
                if ($role === 'super_admin' && $row->status_verifikasi === 'menunggu') {
                    $actions .= '<a href="' . $review_url . '" class="btn btn-adm-secondary adm-action-btn" title="Verifikasi"><i class="fa-solid fa-clipboard-check"></i></a>';
                }
                $actions .= '<a href="' . $cetak_url . '" target="_blank" class="btn btn-adm-ghost adm-action-btn" title="Cetak PDF"><i class="fa-solid fa-file-pdf"></i></a>';
                if ($role === 'super_admin') {
                    $actions .= '<button type="button" class="btn btn-outline-danger adm-action-btn btn-delete-ri" data-id="' . (int)$row->id . '" data-name="' . e($row->nama) . '" title="Hapus"><i class="fa-solid fa-trash"></i></button>';
                }
                $actions .= '</div>';
                $name_link = '<a href="' . $detail_url . '" class="fw-bold text-dark text-decoration-none">' . e($row->nama) . '</a>';
            }

            $data[] = array(
                '<span class="badge-simas-id">' . e($row->kode_registrasi) . '</span>',
                '<div class="d-flex align-items-center gap-2">'
                . '<img src="' . e(foto_url($row->foto_utama)) . '" class="rounded-2 border flex-shrink-0" style="width:46px;height:36px;object-fit:cover;" alt="">'
                . '<div class="min-w-0">' . $name_link
                . '<div class="small text-muted">' . e($row->alamat) . '</div></div></div>',
                badge_tipologi($row->tipologi_nama, $row->tipologi_badge) . '<div class="mt-1">' . badge_kondisi($row->kondisi_fisik) . '</div>',
                '<div class="small"><strong>' . e($row->kabupaten_nama) . '</strong><br><span class="text-muted">Kec. ' . e($row->kecamatan_nama) . ', ' . e($row->kelurahan_nama) . '</span></div>',
                badge_verifikasi($row->status_verifikasi),
                '<span class="small">' . format_angka($row->daya_tampung) . '</span>',
                $actions
            );
        }

        $this->output->set_content_type('application/json', 'utf-8')->set_output(json_encode(array(
            'draw'            => $draw,
            'recordsTotal'    => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data'            => $data
        )));
    }

    public function create()
    {
        // HANYA Super Admin PW DMI Prov Kalteng yang dapat menambah entitas masjid baru langsung
        $this->require_roles('super_admin');
        $this->_handle_form(NULL);
    }

    public function edit($id)
    {
        // PD DMI Kab/Kota DILARANG mengedit profil & data sensitif masjid!
        $this->require_roles(array('super_admin', 'admin_masjid'));
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        $this->assert_record_in_scope($record);
        $this->_handle_form($record);
    }

    private function _handle_form($record = NULL)
    {
        $is_edit  = ($record !== NULL);
        $role     = $this->current_user->role_slug;
        $scope    = $this->get_scope();
        $sensitif = $is_edit ? $this->Rumah_ibadah_model->get_sensitif((int)$record->id) : NULL;
        $errors   = array();

        if ($this->input->method(TRUE) === 'POST') {
            $this->form_validation->set_rules('jenis', 'Jenis Rumah Ibadah', 'required|in_list[Masjid,Mushalla]');
            $this->form_validation->set_rules('tipologi_id', 'Tipologi', 'required|integer');
            $this->form_validation->set_rules('nama', 'Nama Masjid/Mushalla', 'trim|required|max_length[180]');
            $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('kelurahan_id', 'Kelurahan/Desa', 'required|integer');

            // Admin Masjid tidak dapat memindahkan wilayah Kab/Kota masjidnya keluar dari wilayah awal
            $kab_id = ($role === 'admin_masjid' && $is_edit) ? (int)$record->kabupaten_kota_id : (int)$this->input->post('kabupaten_kota_id');
            $kec_id = (int)$this->input->post('kecamatan_id');
            $kel_id = (int)$this->input->post('kelurahan_id');

            $kec_obj = $this->Wilayah_model->get_kecamatan($kec_id);
            $kel_obj = $this->Wilayah_model->get_kelurahan($kel_id);
            if ($kab_id <= 0 || !$kec_obj || (int)$kec_obj->kabupaten_kota_id !== $kab_id) {
                $errors[] = 'Kecamatan yang dipilih tidak sesuai dengan Kabupaten/Kota.';
            }
            if (!$kel_obj || (int)$kel_obj->kecamatan_id !== $kec_id) {
                $errors[] = 'Kelurahan/Desa yang dipilih tidak sesuai dengan Kecamatan.';
            }

            $jenis       = $this->input->post('jenis', TRUE);
            $tipologi_id = (int)$this->input->post('tipologi_id');
            $tip_obj     = $this->Master_model->get_tipologi_by_id($tipologi_id);
            if (!$tip_obj || $tip_obj->jenis !== $jenis) {
                $errors[] = 'Tipologi yang dipilih tidak sesuai dengan jenis rumah ibadah.';
            }

            $kode_reg = trim((string)$this->input->post('kode_registrasi', TRUE));
            if ($role === 'admin_masjid' && $is_edit) {
                $kode_reg = $record->kode_registrasi; // Admin Masjid tidak mengubah kode registrasi
            } elseif ($kode_reg === '' && empty($errors)) {
                $kode_reg = $this->Rumah_ibadah_model->generate_kode_registrasi($kab_id);
            } elseif ($kode_reg !== '' && empty($errors)) {
                $this->db->where('kode_registrasi', $kode_reg);
                if ($is_edit) $this->db->where('id !=', (int)$record->id);
                if ($this->db->count_all_results('rumah_ibadah') > 0) {
                    $errors[] = 'Kode Registrasi "' . e($kode_reg) . '" sudah digunakan.';
                }
            }

            if ($this->form_validation->run() && empty($errors)) {
                $lat = trim((string)$this->input->post('latitude', TRUE));
                $lng = trim((string)$this->input->post('longitude', TRUE));
                $kondisi = $this->input->post('kondisi_fisik', TRUE);
                if (!in_array($kondisi, array('Layak', 'Renovasi Ringan', 'Rusak Berat'), TRUE)) {
                    $kondisi = 'Layak';
                }

                $nama = trim((string)$this->input->post('nama', TRUE));
                $payload = array(
                    'kode_registrasi'      => $kode_reg,
                    'slug'                 => $is_edit ? $record->slug : $this->Rumah_ibadah_model->generate_unique_slug($nama),
                    'jenis'                => $jenis,
                    'tipologi_id'          => $tipologi_id,
                    'nama'                 => $nama,
                    'tahun_berdiri'        => $this->input->post('tahun_berdiri') ? (int)$this->input->post('tahun_berdiri') : NULL,
                    'alamat'               => trim((string)$this->input->post('alamat', TRUE)),
                    'rt_rw'                => trim((string)$this->input->post('rt_rw', TRUE)) ?: NULL,
                    'kode_pos'             => trim((string)$this->input->post('kode_pos', TRUE)) ?: NULL,
                    'akses_sungai_das'     => trim((string)$this->input->post('akses_sungai_das', TRUE)) ?: NULL,
                    'kabupaten_kota_id'    => $kab_id,
                    'kecamatan_id'         => $kec_id,
                    'kelurahan_id'         => $kel_id,
                    'latitude'             => ($lat !== '' && is_numeric($lat)) ? (float)$lat : NULL,
                    'longitude'            => ($lng !== '' && is_numeric($lng)) ? (float)$lng : NULL,
                    'luas_tanah'           => (float)$this->input->post('luas_tanah'),
                    'luas_bangunan'        => (float)$this->input->post('luas_bangunan'),
                    'kondisi_fisik'        => $kondisi,
                    'status_tanah_id'      => $this->input->post('status_tanah_id') ? (int)$this->input->post('status_tanah_id') : NULL,
                    'no_sertifikat_tanah'  => trim((string)$this->input->post('no_sertifikat_tanah', TRUE)) ?: NULL,
                    'daya_tampung'         => max(0, (int)$this->input->post('daya_tampung')),
                    'jumlah_pengurus'       => max(0, (int)$this->input->post('jumlah_pengurus')),
                    'jumlah_imam'           => max(0, (int)$this->input->post('jumlah_imam')),
                    'jumlah_imam_pengganti' => max(0, (int)$this->input->post('jumlah_imam_pengganti')),
                    'jumlah_khatib'         => max(0, (int)$this->input->post('jumlah_khatib')),
                    'jumlah_muadzin'       => max(0, (int)$this->input->post('jumlah_muadzin')),
                    'jumlah_marbot'        => max(0, (int)$this->input->post('jumlah_marbot')),
                    'jumlah_remaja_masjid' => max(0, (int)$this->input->post('jumlah_remaja_masjid')),
                    'nama_ketua_takmir'    => trim((string)$this->input->post('nama_ketua_takmir', TRUE)) ?: NULL,
                    'no_telp'              => trim((string)$this->input->post('no_telp', TRUE)) ?: NULL,
                    'email'                => trim((string)$this->input->post('email', TRUE)) ?: NULL,
                    'website'              => trim((string)$this->input->post('website', TRUE)) ?: NULL,
                    'media_sosial'         => trim((string)$this->input->post('media_sosial', TRUE)) ?: NULL,
                    'sejarah_singkat'      => trim((string)$this->input->post('sejarah_singkat', TRUE)) ?: NULL,
                    'kegiatan_rutin'       => trim((string)$this->input->post('kegiatan_rutin', TRUE)) ?: NULL,
                    'tampilkan_kas_publik' => $this->input->post('tampilkan_kas_publik') ? 1 : 0
                );

                if ($role === 'super_admin') {
                    $payload['is_unggulan'] = $this->input->post('is_unggulan') ? 1 : 0;
                    $posted_status = $this->input->post('status_verifikasi', TRUE);
                    if (!in_array($posted_status, array('menunggu', 'disetujui', 'ditolak'), TRUE)) {
                        $posted_status = 'disetujui';
                    }
                    $payload['status_verifikasi'] = $posted_status;
                    if ($posted_status === 'disetujui' && (!$is_edit || $record->status_verifikasi !== 'disetujui')) {
                        $payload['verified_by'] = (int)$this->current_user->id;
                        $payload['verified_at'] = date('Y-m-d H:i:s');
                        $payload['catatan_verifikasi'] = 'Disetujui oleh Super Admin PW DMI Prov Kalteng.';
                    }
                }
                // Admin Masjid TIDAK dapat mengubah status_verifikasi (tetap seperti existing)

                $fasilitas_ids = $this->input->post('fasilitas');
                if (!is_array($fasilitas_ids)) $fasilitas_ids = array();

                if ($is_edit) {
                    $saved = $this->Rumah_ibadah_model->update(
                        (int)$record->id, $payload, $fasilitas_ids, (int)$this->current_user->id,
                        $record->status_verifikasi, 'Pembaruan profil oleh ' . $this->current_user->role_nama
                    );
                    $target_id = (int)$record->id;
                } else {
                    $target_id = $this->Rumah_ibadah_model->create(
                        $payload, $fasilitas_ids, (int)$this->current_user->id,
                        'Input data baru oleh Super Admin PW DMI Prov Kalteng'
                    );
                    $saved = ($target_id !== FALSE);
                }

                if ($saved) {
                    // Simpan Data Sensitif Masjid (tabel masjid_sensitif — terpisah & aman!)
                    $this->load->library('Safe_upload');
                    $sens_data = array(
                        'nama_bank'          => trim((string)$this->input->post('nama_bank', TRUE)) ?: NULL,
                        'nomor_rekening'     => trim((string)$this->input->post('nomor_rekening', TRUE)) ?: NULL,
                        'atas_nama_rekening' => trim((string)$this->input->post('atas_nama_rekening', TRUE)) ?: NULL,
                        'no_sk_takmir'       => trim((string)$this->input->post('no_sk_takmir', TRUE)) ?: NULL,
                        'kontak_privat'      => trim((string)$this->input->post('kontak_privat', TRUE)) ?: NULL,
                        'catatan_internal'   => trim((string)$this->input->post('catatan_internal', TRUE)) ?: NULL
                    );
                    $doc_warnings = array();
                    foreach (array('file_sk_takmir' => 'sk_takmir', 'file_sertifikat_tanah' => 'sertifikat') as $field => $pref) {
                        if (!empty($_FILES[$field]['name'])) {
                            $derr = '';
                            $saved_doc = $this->safe_upload->save_document($_FILES[$field], 'assets/uploads/berkas', $pref . '_' . $target_id, $derr);
                            if ($saved_doc === FALSE) {
                                $doc_warnings[] = $derr;
                            } else {
                                $sens_data[$field] = $saved_doc;
                            }
                        }
                    }
                    $this->Rumah_ibadah_model->save_sensitif($target_id, $sens_data, (int)$this->current_user->id);

                    $this->audit($is_edit ? 'ri_edit' : 'ri_tambah', 'Masjid #' . $target_id . ' (' . $payload['nama'] . ')');
                    $upload_warnings = array_merge($this->_process_multi_photo_upload($target_id), $doc_warnings);
                    $msg = $is_edit ? 'Profil & data masjid berhasil diperbarui.' : 'Data masjid baru berhasil ditambahkan.';
                    if (!empty($upload_warnings)) {
                        $msg .= ' Catatan unggahan: ' . implode('; ', $upload_warnings);
                    }
                    $this->session->set_flashdata('success', $msg);
                    redirect('admin/rumah-ibadah/detail/' . $target_id);
                    return;
                }
                $errors[] = 'Gagal menyimpan data ke database.';
            } elseif (validation_errors()) {
                $errors[] = strip_tags(validation_errors(' ', ' '));
            }
        }

        $map_lat  = ($is_edit && $record->latitude) ? (float)$record->latitude : -2.2136;
        $map_lng  = ($is_edit && $record->longitude) ? (float)$record->longitude : 113.9108;
        $map_zoom = ($is_edit && $record->latitude) ? 15 : 12;

        $default_jenis = trim((string)$this->input->get('jenis', TRUE));
        if (!in_array($default_jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $default_jenis = 'Masjid';
        }

        $this->render_admin('admin/rumah_ibadah/form', array(
            'active_menu'   => 'rumah_ibadah',
            'page_title'    => ($is_edit ? 'Edit Profil ' . $record->nama : 'Tambah ' . $default_jenis . ' Baru'),
            'is_edit'       => $is_edit,
            'default_jenis' => $default_jenis,
            'record'        => $record,
            'sensitif'     => $sensitif,
            'errors'       => $errors,
            'kabupatens'   => $this->Wilayah_model->get_all_kabupaten($role === 'admin_masjid' ? array('kabupaten_kota_id' => $record->kabupaten_kota_id) : NULL),
            'tipologis'    => $this->Master_model->get_tipologi(),
            'status_tanah' => $this->Master_model->get_status_tanah(),
            'fasilitas'    => $this->Master_model->get_fasilitas(),
            'map_lat'      => $map_lat,
            'map_lng'      => $map_lng,
            'map_zoom'     => $map_zoom
        ));
    }

    private function _process_multi_photo_upload($rumah_ibadah_id)
    {
        $warnings = array();
        if (empty($_FILES['fotos']) || empty($_FILES['fotos']['name'][0])) return $warnings;
        $this->load->library('Safe_upload');
        $captions = $this->input->post('foto_captions');
        $count = min(count($_FILES['fotos']['name']), 10);

        for ($i = 0; $i < $count; $i++) {
            if ($_FILES['fotos']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
            $file = array(
                'name'     => $_FILES['fotos']['name'][$i],
                'tmp_name' => $_FILES['fotos']['tmp_name'][$i],
                'error'    => $_FILES['fotos']['error'][$i],
                'size'     => $_FILES['fotos']['size'][$i]
            );
            $err = '';
            $path = $this->safe_upload->save_image($file, 'assets/uploads/rumah_ibadah', 'ri_' . (int)$rumah_ibadah_id, $err);
            if ($path === FALSE) { $warnings[] = $err; continue; }
            $caption = (is_array($captions) && !empty($captions[$i])) ? mb_substr(trim($captions[$i]), 0, 180) : NULL;
            $this->Rumah_ibadah_model->add_photo($rumah_ibadah_id, $path, $caption, FALSE, (int)$this->current_user->id);
        }
        return $warnings;
    }

    public function detail($id)
    {
        // PD DMI Kab/Kota TIDAK boleh melihat detail internal + data sensitif masjid!
        $this->require_roles(array('super_admin', 'admin_masjid'));
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        $this->assert_record_in_scope($record);

        $sensitif = $this->Rumah_ibadah_model->get_sensitif((int)$record->id);
        $this->load->model('Sdm_model');
        $this->load->model('Kas_model');
        $sdm_list    = $this->Sdm_model->get_by_masjid((int)$record->id, FALSE);
        $kas_summary = $this->Kas_model->get_summary((int)$record->id);

        $this->render_admin('admin/rumah_ibadah/detail', array(
            'active_menu' => 'rumah_ibadah',
            'page_title'  => 'Detail ' . $record->nama,
            'record'      => $record,
            'sensitif'    => $sensitif,
            'sdm_list'    => $sdm_list,
            'kas_summary' => $kas_summary
        ));
    }

    /**
     * Unduh dokumen sensitif (SK Takmir / Sertifikat Tanah) — STRICT RBAC + Audit Trail!
     */
    public function download_dokumen($id, $jenis)
    {
        $this->require_roles(array('super_admin', 'admin_masjid'));
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        $this->assert_record_in_scope($record);

        $sensitif = $this->Rumah_ibadah_model->get_sensitif((int)$record->id);
        $col = ($jenis === 'sk') ? 'file_sk_takmir' : (($jenis === 'sertifikat') ? 'file_sertifikat_tanah' : '');
        if ($col === '' || !$sensitif || empty($sensitif->$col)) {
            show_404();
            return;
        }
        $full = FCPATH . ltrim(str_replace('\\', '/', $sensitif->$col), '/');
        if (!is_file($full)) {
            show_404();
            return;
        }
        $this->audit('unduh_dokumen_sensitif', 'Unduh ' . $jenis . ' masjid #' . (int)$record->id);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($full) . '"');
        header('Content-Length: ' . filesize($full));
        header('X-Content-Type-Options: nosniff');
        readfile($full);
        exit;
    }

    public function delete($id)
    {
        $this->require_roles('super_admin');
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        if (!$record) { show_404(); return; }

        $this->Rumah_ibadah_model->delete((int)$id);
        $this->audit('ri_hapus', 'Hapus masjid #' . (int)$id . ' (' . $record->nama . ')');
        $this->session->set_flashdata('success', 'Data "' . $record->nama . '" berhasil dihapus.');
        redirect('admin/rumah-ibadah');
    }

    public function set_primary_photo($photo_id)
    {
        $this->require_roles(array('super_admin', 'admin_masjid'));
        if ($this->input->method(TRUE) !== 'POST') { show_error('Metode tidak diizinkan.', 405); return; }
        $photo = $this->Rumah_ibadah_model->get_photo((int)$photo_id);
        if (!$photo) { show_404(); return; }
        $record = $this->Rumah_ibadah_model->get_detail((int)$photo->rumah_ibadah_id, FALSE);
        $this->assert_record_in_scope($record);

        $this->Rumah_ibadah_model->set_primary_photo((int)$photo_id, (int)$record->id);
        $this->session->set_flashdata('success', 'Foto utama berhasil diperbarui.');
        redirect('admin/rumah-ibadah/edit/' . $record->id);
    }

    public function delete_photo($photo_id)
    {
        $this->require_roles(array('super_admin', 'admin_masjid'));
        if ($this->input->method(TRUE) !== 'POST') { show_error('Metode tidak diizinkan.', 405); return; }
        $photo = $this->Rumah_ibadah_model->get_photo((int)$photo_id);
        if (!$photo) { show_404(); return; }
        $record = $this->Rumah_ibadah_model->get_detail((int)$photo->rumah_ibadah_id, FALSE);
        $this->assert_record_in_scope($record);

        $this->Rumah_ibadah_model->delete_photo((int)$photo_id, (int)$record->id);
        $this->session->set_flashdata('success', 'Foto berhasil dihapus.');
        redirect('admin/rumah-ibadah/edit/' . $record->id);
    }
}
