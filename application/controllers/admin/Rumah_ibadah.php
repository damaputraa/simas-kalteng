<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rumah_ibadah extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
    }

    public function index()
    {
        $scope = $this->get_scope();
        $kabupatens = $this->Wilayah_model->get_all_kabupaten($scope);
        $kecamatans = array();
        if (!empty($scope['kabupaten_kota_id'])) {
            $kecamatans = $this->Wilayah_model->get_kecamatan_by_kabupaten($scope['kabupaten_kota_id'], $scope);
        }

        $data = array(
            'active_menu' => 'rumah_ibadah',
            'page_title'  => 'Kelola Masjid & Mushalla - SIMAS Kalteng',
            'kabupatens'  => $kabupatens,
            'kecamatans'  => $kecamatans,
            'tipologis'   => $this->Master_model->get_tipologi(),
            'filter_status' => $this->input->get('status', TRUE)
        );
        $this->render_admin('admin/rumah_ibadah/index', $data);
    }

    public function datatables()
    {
        $scope = $this->get_scope();
        $draw = (int)$this->input->post('draw');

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
        $can_verify = in_array($this->current_user->role_slug, array('super_admin', 'admin_kabkota'), TRUE);

        foreach ($result['rows'] as $row) {
            $detail_url = site_url('admin/rumah-ibadah/detail/' . $row->id);
            $edit_url   = site_url('admin/rumah-ibadah/edit/' . $row->id);
            $cetak_url  = site_url('profil/cetak/' . $row->id);
            $review_url = site_url('admin/verifikasi/tinjau/' . $row->id);

            $actions = '<div class="btn-group btn-group-sm">'
                . '<a href="' . $detail_url . '" class="btn btn-outline-primary" title="Detail"><i class="fa-solid fa-eye"></i></a>'
                . '<a href="' . $edit_url . '" class="btn btn-outline-success" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>';
            if ($can_verify && $row->status_verifikasi === 'menunggu') {
                $actions .= '<a href="' . $review_url . '" class="btn btn-warning text-dark" title="Verifikasi"><i class="fa-solid fa-clipboard-check"></i></a>';
            }
            $actions .= '<a href="' . $cetak_url . '" target="_blank" class="btn btn-outline-secondary" title="Cetak PDF"><i class="fa-solid fa-file-pdf"></i></a>';
            if ($can_verify || $row->status_verifikasi !== 'disetujui') {
                $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-ri" data-id="' . (int)$row->id . '" data-name="' . e($row->nama) . '" title="Hapus"><i class="fa-solid fa-trash"></i></button>';
            }
            $actions .= '</div>';

            $data[] = array(
                '<span class="badge-simas-id">' . e($row->nomor_id_simas) . '</span>',
                '<div class="d-flex align-items-center gap-2">'
                . '<img src="' . e(foto_url($row->foto_utama)) . '" class="rounded" style="width:44px;height:34px;object-fit:cover;" alt="">'
                . '<div><a href="' . $detail_url . '" class="fw-bold text-dark text-decoration-none">' . e($row->nama) . '</a>'
                . '<div class="small text-muted">' . e($row->alamat) . '</div></div></div>',
                badge_tipologi($row->tipologi_nama, $row->tipologi_badge),
                '<div class="small"><strong>' . e($row->kabupaten_nama) . '</strong><br><span class="text-muted">Kec. ' . e($row->kecamatan_nama) . ', ' . e($row->kelurahan_nama) . '</span></div>',
                badge_verifikasi($row->status_verifikasi),
                '<span class="small">' . format_angka($row->daya_tampung) . '</span>',
                $actions
            );
        }

        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(array(
                'draw'            => $draw,
                'recordsTotal'    => $result['recordsTotal'],
                'recordsFiltered' => $result['recordsFiltered'],
                'data'            => $data
            )));
    }

    public function create()
    {
        $this->_handle_form(NULL);
    }

    public function edit($id)
    {
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        $this->assert_record_in_scope($record);
        $this->_handle_form($record);
    }

    private function _handle_form($record = NULL)
    {
        $is_edit = ($record !== NULL);
        $scope = $this->get_scope();
        $errors = array();

        if ($this->input->method(TRUE) === 'POST') {
            $this->form_validation->set_rules('jenis', 'Jenis Rumah Ibadah', 'required|in_list[Masjid,Mushalla]');
            $this->form_validation->set_rules('tipologi_id', 'Tipologi', 'required|integer');
            $this->form_validation->set_rules('nama', 'Nama Masjid/Mushalla', 'trim|required|max_length[180]');
            $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('kelurahan_id', 'Kelurahan/Desa', 'required|integer');

            // Enforce strict RBAC wilayah lock regardless of POST payload
            $kab_id = ($scope['kabupaten_kota_id'] !== NULL)
                ? (int)$scope['kabupaten_kota_id']
                : (int)$this->input->post('kabupaten_kota_id');

            $kec_id = ($scope['kecamatan_id'] !== NULL)
                ? (int)$scope['kecamatan_id']
                : (int)$this->input->post('kecamatan_id');

            $kel_id = (int)$this->input->post('kelurahan_id');

            // Validate relational wilayah hierarchy
            $kec_obj = $this->Wilayah_model->get_kecamatan($kec_id);
            $kel_obj = $this->Wilayah_model->get_kelurahan($kel_id);
            if ($kab_id <= 0 || !$kec_obj || (int)$kec_obj->kabupaten_kota_id !== $kab_id) {
                $errors[] = 'Kecamatan yang dipilih tidak sesuai dengan Kabupaten/Kota yang ditetapkan.';
            }
            if (!$kel_obj || (int)$kel_obj->kecamatan_id !== $kec_id) {
                $errors[] = 'Kelurahan/Desa yang dipilih tidak sesuai dengan Kecamatan.';
            }

            // Validate tipologi matches jenis
            $jenis = $this->input->post('jenis', TRUE);
            $tipologi_id = (int)$this->input->post('tipologi_id');
            $tip_obj = $this->Master_model->get_tipologi_by_id($tipologi_id);
            if (!$tip_obj || $tip_obj->jenis !== $jenis) {
                $errors[] = 'Tipologi yang dipilih tidak sesuai dengan jenis rumah ibadah (' . e($jenis) . ').';
            }

            if ($this->form_validation->run() && empty($errors)) {
                $nomor_simas = trim((string)$this->input->post('nomor_id_simas', TRUE));
                if ($nomor_simas === '') {
                    $nomor_simas = $this->Rumah_ibadah_model->generate_nomor_simas($jenis, $tipologi_id, $kab_id, $kec_id);
                } else {
                    $this->db->where('nomor_id_simas', $nomor_simas);
                    if ($is_edit) {
                        $this->db->where('id !=', (int)$record->id);
                    }
                    if ($this->db->count_all_results('rumah_ibadah') > 0) {
                        $errors[] = 'Nomor ID SIMAS "' . e($nomor_simas) . '" sudah digunakan oleh data lain.';
                    }
                }
            }

            if ($this->form_validation->run() && empty($errors)) {
                $lat = trim((string)$this->input->post('latitude', TRUE));
                $lng = trim((string)$this->input->post('longitude', TRUE));

                $payload = array(
                    'nomor_id_simas'       => $nomor_simas,
                    'jenis'                => $jenis,
                    'tipologi_id'          => $tipologi_id,
                    'nama'                 => trim((string)$this->input->post('nama', TRUE)),
                    'tahun_berdiri'        => $this->input->post('tahun_berdiri') ? (int)$this->input->post('tahun_berdiri') : NULL,
                    'alamat'               => trim((string)$this->input->post('alamat', TRUE)),
                    'rt_rw'                => trim((string)$this->input->post('rt_rw', TRUE)) ?: NULL,
                    'kode_pos'             => trim((string)$this->input->post('kode_pos', TRUE)) ?: NULL,
                    'kabupaten_kota_id'    => $kab_id,
                    'kecamatan_id'         => $kec_id,
                    'kelurahan_id'         => $kel_id,
                    'latitude'             => ($lat !== '' && is_numeric($lat)) ? (float)$lat : NULL,
                    'longitude'            => ($lng !== '' && is_numeric($lng)) ? (float)$lng : NULL,
                    'luas_tanah'           => (float)$this->input->post('luas_tanah'),
                    'luas_bangunan'        => (float)$this->input->post('luas_bangunan'),
                    'status_tanah_id'      => $this->input->post('status_tanah_id') ? (int)$this->input->post('status_tanah_id') : NULL,
                    'no_sertifikat_tanah'  => trim((string)$this->input->post('no_sertifikat_tanah', TRUE)) ?: NULL,
                    'daya_tampung'         => max(0, (int)$this->input->post('daya_tampung')),
                    'jumlah_pengurus'      => max(0, (int)$this->input->post('jumlah_pengurus')),
                    'jumlah_imam'          => max(0, (int)$this->input->post('jumlah_imam')),
                    'jumlah_khatib'        => max(0, (int)$this->input->post('jumlah_khatib')),
                    'jumlah_muadzin'       => max(0, (int)$this->input->post('jumlah_muadzin')),
                    'jumlah_remaja_masjid' => max(0, (int)$this->input->post('jumlah_remaja_masjid')),
                    'nama_ketua_takmir'    => trim((string)$this->input->post('nama_ketua_takmir', TRUE)) ?: NULL,
                    'no_telp'              => trim((string)$this->input->post('no_telp', TRUE)) ?: NULL,
                    'email'                => trim((string)$this->input->post('email', TRUE)) ?: NULL,
                    'website'              => trim((string)$this->input->post('website', TRUE)) ?: NULL,
                    'sejarah_singkat'      => trim((string)$this->input->post('sejarah_singkat', TRUE)) ?: NULL,
                    'kegiatan_rutin'       => trim((string)$this->input->post('kegiatan_rutin', TRUE)) ?: NULL
                );

                // Super Admin / Admin KabKota can toggle unggulan & directly approve; Operator KUA always enters "menunggu"
                if ($this->current_user->role_slug === 'operator_kua') {
                    $payload['status_verifikasi']  = 'menunggu';
                    $payload['catatan_verifikasi'] = $is_edit
                        ? 'Perubahan data diajukan ulang oleh Operator KUA, menunggu verifikasi.'
                        : 'Pengajuan baru oleh Operator KUA, menunggu verifikasi Admin Kab/Kota.';
                } else {
                    $payload['is_unggulan'] = $this->input->post('is_unggulan') ? 1 : 0;
                    $posted_status = $this->input->post('status_verifikasi', TRUE);
                    if (!in_array($posted_status, array('menunggu', 'disetujui', 'ditolak'), TRUE)) {
                        $posted_status = 'disetujui';
                    }
                    $payload['status_verifikasi'] = $posted_status;
                    if ($posted_status === 'disetujui' && (!$is_edit || $record->status_verifikasi !== 'disetujui')) {
                        $payload['verified_by'] = (int)$this->current_user->id;
                        $payload['verified_at'] = date('Y-m-d H:i:s');
                        $payload['catatan_verifikasi'] = 'Disetujui langsung oleh ' . $this->current_user->role_nama . '.';
                    }
                }

                $fasilitas_ids = $this->input->post('fasilitas');
                if (!is_array($fasilitas_ids)) {
                    $fasilitas_ids = array();
                }

                if ($is_edit) {
                    $saved = $this->Rumah_ibadah_model->update(
                        (int)$record->id,
                        $payload,
                        $fasilitas_ids,
                        (int)$this->current_user->id,
                        $record->status_verifikasi,
                        ($this->current_user->role_slug === 'operator_kua')
                            ? 'Pembaruan data oleh Operator KUA (dikirim ulang untuk verifikasi).'
                            : 'Pembaruan data oleh ' . $this->current_user->role_nama
                    );
                    $target_id = (int)$record->id;
                } else {
                    $target_id = $this->Rumah_ibadah_model->create(
                        $payload,
                        $fasilitas_ids,
                        (int)$this->current_user->id,
                        ($this->current_user->role_slug === 'operator_kua')
                            ? 'Pengajuan data baru dari Operator KUA ' . $this->current_user->kecamatan_nama . '.'
                            : 'Input data langsung oleh ' . $this->current_user->role_nama
                    );
                    $saved = ($target_id !== FALSE);
                }

                if ($saved) {
                    $this->audit($is_edit ? 'ri_edit' : 'ri_tambah', 'Rumah ibadah #' . $target_id . ' (' . $payload['nama'] . ')');
                    $upload_warnings = $this->_process_multi_photo_upload($target_id);
                    $msg = $is_edit ? 'Data Masjid/Mushalla berhasil diperbarui.' : 'Data Masjid/Mushalla berhasil disimpan.';
                    if ($this->current_user->role_slug === 'operator_kua') {
                        $msg .= ' Status data saat ini: Menunggu Verifikasi Admin Kab/Kota.';
                    }
                    if (!empty($upload_warnings)) {
                        $msg .= ' Catatan unggah foto: ' . implode('; ', $upload_warnings);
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

        // Prepare default map center based on record or user's locked wilayah
        $map_lat = -2.2136;
        $map_lng = 113.9108;
        $map_zoom = 12;
        if ($is_edit && $record->latitude && $record->longitude) {
            $map_lat = (float)$record->latitude;
            $map_lng = (float)$record->longitude;
            $map_zoom = 15;
        } elseif (!empty($scope['kecamatan_id'])) {
            $k_obj = $this->Wilayah_model->get_kecamatan($scope['kecamatan_id']);
            if ($k_obj && $k_obj->latitude && $k_obj->longitude) {
                $map_lat = (float)$k_obj->latitude;
                $map_lng = (float)$k_obj->longitude;
                $map_zoom = 13;
            }
        } elseif (!empty($scope['kabupaten_kota_id'])) {
            $kb_obj = $this->Wilayah_model->get_kabupaten($scope['kabupaten_kota_id']);
            if ($kb_obj && $kb_obj->latitude && $kb_obj->longitude) {
                $map_lat = (float)$kb_obj->latitude;
                $map_lng = (float)$kb_obj->longitude;
                $map_zoom = 11;
            }
        }

        $data = array(
            'active_menu'  => 'rumah_ibadah',
            'page_title'   => ($is_edit ? 'Edit ' : 'Tambah ') . 'Masjid / Mushalla - SIMAS Kalteng',
            'is_edit'      => $is_edit,
            'record'       => $record,
            'errors'       => $errors,
            'kabupatens'   => $this->Wilayah_model->get_all_kabupaten($scope),
            'tipologis'    => $this->Master_model->get_tipologi(),
            'status_tanah' => $this->Master_model->get_status_tanah(),
            'fasilitas'    => $this->Master_model->get_fasilitas(),
            'map_lat'      => $map_lat,
            'map_lng'      => $map_lng,
            'map_zoom'     => $map_zoom
        );
        $this->render_admin('admin/rumah_ibadah/form', $data);
    }

    private function _process_multi_photo_upload($rumah_ibadah_id)
    {
        $warnings = array();
        if (empty($_FILES['fotos']) || empty($_FILES['fotos']['name'][0])) {
            return $warnings;
        }

        $this->load->library('Safe_upload');
        $captions = $this->input->post('foto_captions');
        $count = min(count($_FILES['fotos']['name']), 10);

        for ($i = 0; $i < $count; $i++) {
            if ($_FILES['fotos']['error'][$i] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $file = array(
                'name'     => $_FILES['fotos']['name'][$i],
                'tmp_name' => $_FILES['fotos']['tmp_name'][$i],
                'error'    => $_FILES['fotos']['error'][$i],
                'size'     => $_FILES['fotos']['size'][$i]
            );
            $err = '';
            $path = $this->safe_upload->save_image($file, 'assets/uploads/rumah_ibadah', 'ri_' . (int)$rumah_ibadah_id, $err);
            if ($path === FALSE) {
                $warnings[] = $err;
                continue;
            }
            $caption = (is_array($captions) && !empty($captions[$i])) ? mb_substr(trim($captions[$i]), 0, 180) : NULL;
            $this->Rumah_ibadah_model->add_photo($rumah_ibadah_id, $path, $caption, FALSE, (int)$this->current_user->id);
        }
        return $warnings;
    }

    public function detail($id)
    {
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        $this->assert_record_in_scope($record);

        $data = array(
            'active_menu' => 'rumah_ibadah',
            'page_title'  => 'Detail ' . $record->nama . ' - Panel Admin SIMAS Kalteng',
            'record'      => $record
        );
        $this->render_admin('admin/rumah_ibadah/detail', $data);
    }

    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        $this->assert_record_in_scope($record);

        if ($this->current_user->role_slug === 'operator_kua' && $record->status_verifikasi === 'disetujui') {
            $this->session->set_flashdata('error', 'Operator KUA tidak dapat menghapus data yang sudah disetujui. Hubungi Admin Kab/Kota.');
            redirect('admin/rumah-ibadah');
            return;
        }

        $this->Rumah_ibadah_model->delete((int)$id);
        $this->audit('ri_hapus', 'Hapus rumah ibadah #' . (int)$id . ' (' . $record->nama . ')');
        $this->session->set_flashdata('success', 'Data "' . $record->nama . '" berhasil dihapus.');
        redirect('admin/rumah-ibadah');
    }

    public function set_primary_photo($photo_id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        $photo = $this->Rumah_ibadah_model->get_photo((int)$photo_id);
        if (!$photo) {
            show_404();
            return;
        }
        $record = $this->Rumah_ibadah_model->get_detail((int)$photo->rumah_ibadah_id, FALSE);
        $this->assert_record_in_scope($record);

        $this->Rumah_ibadah_model->set_primary_photo((int)$photo_id, (int)$record->id);
        $this->session->set_flashdata('success', 'Foto utama berhasil diperbarui.');
        redirect('admin/rumah-ibadah/edit/' . $record->id);
    }

    public function delete_photo($photo_id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        $photo = $this->Rumah_ibadah_model->get_photo((int)$photo_id);
        if (!$photo) {
            show_404();
            return;
        }
        $record = $this->Rumah_ibadah_model->get_detail((int)$photo->rumah_ibadah_id, FALSE);
        $this->assert_record_in_scope($record);

        $this->Rumah_ibadah_model->delete_photo((int)$photo_id, (int)$record->id);
        $this->session->set_flashdata('success', 'Foto berhasil dihapus.');
        redirect('admin/rumah-ibadah/edit/' . $record->id);
    }
}

