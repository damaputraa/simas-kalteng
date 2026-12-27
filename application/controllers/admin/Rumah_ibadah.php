<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Manajemen Masjid & Mushalla:
 * - dewaman / super_admin (Admin Prov. PW DMI) : Full CRUD + Data Sensitif + Foto + Hapus se-Kalteng
 * - admin_kabkota (PD DMI Kab/Kota)            : Tambah, Edit, Detail & Kelola Masjid/Mushalla di wilayah Kab/Kota sendiri (status baru = menunggu verifikasi Provinsi)
 * - admin_masjid (DKM / Takmir)                : Kelola penuh HANYA rumah_ibadah_id sendiri (Profil + Sensitif + Foto)
 */
class Rumah_ibadah extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_feature('rumah_ibadah');
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
    }

    public function masjid_saya()
    {
        $this->require_roles('admin_masjid');
        $mid = (int)$this->current_user->rumah_ibadah_id;
        if ($mid <= 0) {
            show_error('Akun Admin Masjid Anda belum dikaitkan dengan data Masjid/Mushalla. Hubungi Admin Prov. (PW DMI) atau PD DMI Kab/Kota.', 403);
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

        $stats_all = $this->Rumah_ibadah_model->get_summary_stats($scope, FALSE);
        $stats_by_jenis = function ($jenis) use ($scope) {
            $this->db->select(
                'COUNT(*) AS total, ' .
                "SUM(CASE WHEN status_verifikasi = 'disetujui' THEN 1 ELSE 0 END) AS disetujui, " .
                "SUM(CASE WHEN status_verifikasi = 'menunggu' THEN 1 ELSE 0 END) AS menunggu, " .
                "SUM(CASE WHEN status_verifikasi = 'ditolak' THEN 1 ELSE 0 END) AS ditolak, " .
                "SUM(CASE WHEN kondisi_fisik = 'Layak' THEN 1 ELSE 0 END) AS layak, " .
                "SUM(CASE WHEN kondisi_fisik != 'Layak' THEN 1 ELSE 0 END) AS renovasi, " .
                'COALESCE(SUM(daya_tampung), 0) AS jamaah',
                FALSE
            )->from('rumah_ibadah')->where('jenis', $jenis);
            if (!empty($scope['kabupaten_kota_id'])) {
                $this->db->where('kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
            }
            $r = $this->db->get()->row();
            return array(
                'total'     => $r ? (int)$r->total : 0,
                'disetujui' => $r ? (int)$r->disetujui : 0,
                'menunggu'  => $r ? (int)$r->menunggu : 0,
                'ditolak'   => $r ? (int)$r->ditolak : 0,
                'layak'     => $r ? (int)$r->layak : 0,
                'renovasi'  => $r ? (int)$r->renovasi : 0,
                'jamaah'    => $r ? (int)$r->jamaah : 0
            );
        };

        $jenis_cards = array(
            'Masjid'   => $stats_by_jenis('Masjid'),
            'Mushalla' => $stats_by_jenis('Mushalla')
        );

        $kabupatens = $this->Wilayah_model->get_all_kabupaten($scope);
        $kecamatans = array();
        if (!empty($scope['kabupaten_kota_id'])) {
            $kecamatans = $this->Wilayah_model->get_kecamatan_by_kabupaten($scope['kabupaten_kota_id'], $scope);
        }

        $is_kab = ($this->current_user->role_slug === 'admin_kabkota');
        $page_title = $is_kab
            ? ($selected_jenis !== '' ? ('Kelola Data ' . $selected_jenis . ' — ' . $this->current_user->kabupaten_nama) : ('Masjid & Mushalla — ' . $this->current_user->kabupaten_nama))
            : ($selected_jenis !== '' ? ('Kelola Data ' . $selected_jenis) : 'Masjid & Mushalla');

        // Pengajuan & Verifikasi Data Masjid/Mushalla ditampilkan di bawah 2 kolom utama
        $verif_status = trim((string)$this->input->get('vstatus', TRUE));
        if (!in_array($verif_status, array('menunggu', 'disetujui', 'ditolak'), TRUE)) {
            $verif_status = '';
        }
        $verif_items = ($selected_jenis === '')
            ? $this->Rumah_ibadah_model->get_verification_queue($scope, $verif_status !== '' ? $verif_status : NULL)
            : array();
        $verif_counts = array(
            'semua'     => (int)$stats_all['total_semua'],
            'menunggu'  => (int)$stats_all['status_menunggu'],
            'disetujui' => (int)$stats_all['status_disetujui'],
            'ditolak'   => (int)$stats_all['status_ditolak']
        );

        $jumbotron_photos = $this->Rumah_ibadah_model->get_jumbotron_photos($scope, $selected_jenis, 12);

        $this->render_admin('admin/rumah_ibadah/index', array(
            'active_menu'      => 'rumah_ibadah',
            'page_title'       => $page_title,
            'selected_jenis'   => $selected_jenis,
            'jenis_cards'      => $jenis_cards,
            'stats_all'        => $stats_all,
            'kabupatens'       => $kabupatens,
            'kecamatans'       => $kecamatans,
            'tipologis'        => $this->Master_model->get_tipologi($selected_jenis ?: NULL),
            'filter_status'    => $this->input->get('status', TRUE),
            'verif_status'     => $verif_status,
            'verif_items'      => $verif_items,
            'verif_counts'     => $verif_counts,
            'jumbotron_photos' => $jumbotron_photos,
            'is_readonly'      => FALSE
        ));
    }

    public function datatables()
    {
        $scope   = $this->get_scope();
        $draw    = (int)$this->input->post('draw');
        $role    = $this->current_user->role_slug;
        $is_prov = is_prov_admin($role);
        $is_kab  = ($role === 'admin_kabkota');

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
            $detail_url = site_url('admin/rumah-ibadah/detail/' . $row->id);
            $edit_url   = site_url('admin/rumah-ibadah/edit/' . $row->id);
            $cetak_url  = site_url('profil/cetak/' . $row->id);
            $review_url = site_url('admin/verifikasi/tinjau/' . $row->id);
            $invite_url = site_url('admin/undangan-akun?rumah_ibadah_id=' . $row->id);
            $sdm_url    = site_url('admin/sdm?rumah_ibadah_id=' . $row->id);

            $actions = '<div class="d-inline-flex gap-1">'
                . '<a href="' . $detail_url . '" class="btn btn-outline-primary adm-action-btn" title="Detail"><i class="fa-solid fa-eye"></i></a>'
                . '<a href="' . $edit_url . '" class="btn btn-outline-success adm-action-btn" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>';
            if ($is_prov) {
                $actions .= '<a href="' . $sdm_url . '" class="btn btn-adm-ghost adm-action-btn" title="Pengurus & Marbot"><i class="fa-solid fa-people-group text-primary"></i></a>';
                if ($row->status_verifikasi === 'menunggu') {
                    $actions .= '<a href="' . $review_url . '" class="btn btn-adm-secondary adm-action-btn" title="Verifikasi"><i class="fa-solid fa-clipboard-check"></i></a>';
                }
            } elseif ($is_kab) {
                if ($row->status_verifikasi === 'disetujui') {
                    $actions .= '<a href="' . $invite_url . '" class="btn btn-adm-ghost adm-action-btn" title="Buat Link Akun Pengurus Masjid"><i class="fa-solid fa-user-plus text-primary"></i></a>';
                } else {
                    $actions .= '<button type="button" class="btn btn-adm-ghost adm-action-btn opacity-50" disabled title="Menunggu verifikasi Admin Provinsi sebelum membuat link akun"><i class="fa-solid fa-lock text-warning"></i></button>';
                }
            }
            if (feature_enabled('ri_export_pdf', $role)) {
                $actions .= '<a href="' . $cetak_url . '" target="_blank" class="btn btn-adm-ghost adm-action-btn" title="Cetak PDF"><i class="fa-solid fa-file-pdf"></i></a>';
            }
            if ($is_prov) {
                $actions .= '<button type="button" class="btn btn-outline-danger adm-action-btn btn-delete-ri" data-id="' . (int)$row->id . '" data-name="' . e($row->nama) . '" title="Hapus"><i class="fa-solid fa-trash"></i></button>';
            }
            $actions .= '</div>';
            $name_link = '<a href="' . $detail_url . '" class="fw-bold text-dark text-decoration-none">' . e($row->nama) . '</a>';

            $data[] = array(
                '<span class="badge-simas-id">' . e($row->kode_registrasi) . '</span>',
                '<div class="d-flex align-items-center gap-2">'
                . '<img src="' . e(foto_url($row->foto_utama)) . '" class="rounded-2 border flex-shrink-0" style="width:46px;height:36px;object-fit:cover;" alt="">'
                . '<div class="min-w-0">' . $name_link
                . '<div class="small text-muted">' . e($row->alamat) . '</div></div></div>',
                '<span data-ri-jenis="' . e($row->jenis) . '">' . badge_tipologi($row->tipologi_nama, $row->tipologi_badge) . '</span><div class="mt-1">' . badge_kondisi($row->kondisi_fisik) . '</div>',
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
        // Admin Prov. (PW DMI) / Dewaman & Admin Kab/Kota (PD DMI) dapat menambahkan data masjid/mushalla
        $this->require_roles(array('super_admin', 'admin_kabkota'));
        $this->_handle_form(NULL);
    }

    public function edit($id)
    {
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        $this->assert_record_in_scope($record);
        $this->_handle_form($record);
    }

    /**
     * Susun rincian spesifik apa saja yang diperbarui pada Profil & Legalitas
     * untuk dicatat di Riwayat Verifikasi & Pembaruan.
     */
    private function _describe_profile_changes($record, $payload, $old_fas, $new_fas, $old_sens, $new_sens, $doc_uploaded, $photo_cnt)
    {
        $changes = array();
        $field_labels = array(
            'jenis'                 => 'Jenis',
            'tipologi_id'           => 'Tipologi',
            'nama'                  => 'Nama Masjid/Mushalla',
            'tahun_berdiri'         => 'Tahun Berdiri',
            'alamat'                => 'Alamat',
            'rt_rw'                 => 'RT/RW',
            'kode_pos'              => 'Kode Pos',
            'kecamatan_id'          => 'Kecamatan',
            'kelurahan_id'          => 'Kelurahan/Desa',
            'latitude'              => 'Koordinat Latitude',
            'longitude'             => 'Koordinat Longitude',
            'luas_tanah'            => 'Luas Tanah',
            'luas_bangunan'         => 'Luas Bangunan',
            'kondisi_fisik'         => 'Kondisi Fisik',
            'status_tanah_id'       => 'Status Tanah',
            'no_sertifikat_tanah'   => 'No. Sertifikat/AIW',
            'daya_tampung'          => 'Daya Tampung',
            'jumlah_pengurus'       => 'Jumlah Pengurus',
            'jumlah_imam'           => 'Jumlah Imam Tetap',
            'jumlah_imam_pengganti' => 'Jumlah Imam Pengganti',
            'jumlah_khatib'         => 'Jumlah Khatib',
            'jumlah_muadzin'        => 'Jumlah Muadzin',
            'jumlah_marbot'         => 'Jumlah Marbot/Kaum',
            'jumlah_remaja_masjid'  => 'Jumlah Remaja Masjid',
            'nama_ketua_takmir'     => 'Ketua Takmir',
            'no_telp'               => 'Telepon Publik',
            'email'                 => 'Email Publik',
            'website'               => 'Website',
            'media_sosial'          => 'Media Sosial',
            'sejarah_singkat'       => 'Sejarah Singkat',
            'kegiatan_rutin'        => 'Kegiatan Rutin',
            'tampilkan_kas_publik'  => 'Transparansi Kas Publik'
        );

        foreach ($field_labels as $key => $label) {
            if (!array_key_exists($key, $payload)) continue;
            $old_v = isset($record->$key) ? trim((string)$record->$key) : '';
            $new_v = trim((string)$payload[$key]);
            if (is_numeric($old_v) && is_numeric($new_v)) {
                if ((float)$old_v == (float)$new_v) continue;
            } elseif ($old_v === $new_v) {
                continue;
            }
            if (in_array($key, array('kondisi_fisik', 'daya_tampung', 'nama', 'no_sertifikat_tanah'), TRUE) && $old_v !== '' && $new_v !== '') {
                $changes[] = $label . ' (' . $old_v . ' -> ' . $new_v . ')';
            } else {
                $changes[] = $label;
            }
        }

        $old_f = array_map('intval', is_array($old_fas) ? $old_fas : array());
        $new_f = array_map('intval', is_array($new_fas) ? $new_fas : array());
        sort($old_f); sort($new_f);
        if ($old_f !== $new_f) {
            $changes[] = 'Daftar Fasilitas (' . count($new_f) . ' item)';
        }

        if (is_array($new_sens)) {
            $sens_labels = array(
                'nama_bank'          => 'Nama Bank',
                'nomor_rekening'     => 'Nomor Rekening',
                'atas_nama_rekening' => 'Atas Nama Rekening',
                'no_sk_takmir'       => 'Nomor SK Takmir',
                'kontak_privat'      => 'Kontak Privat',
                'catatan_internal'   => 'Catatan Internal'
            );
            foreach ($sens_labels as $sk => $sl) {
                if (!array_key_exists($sk, $new_sens)) continue;
                $ov = ($old_sens && isset($old_sens->$sk)) ? trim((string)$old_sens->$sk) : '';
                $nv = trim((string)$new_sens[$sk]);
                if ($ov !== $nv) {
                    $changes[] = $sl;
                }
            }
        }

        foreach ($doc_uploaded as $dl) {
            $changes[] = $dl;
        }
        if ($photo_cnt > 0) {
            $changes[] = 'Unggah Galeri Foto (+' . $photo_cnt . ' foto)';
        }

        if (empty($changes)) {
            return 'Sinkronisasi / simpan ulang profil & legalitas oleh ' . role_display_label($this->current_user->role_slug) . '.';
        }
        return 'Memperbarui: ' . implode(', ', $changes) . '.';
    }

    /**
     * Periksa kelengkapan Tahap 2 - 6 untuk ditampilkan sebagai pengingat Admin Masjid
     */
    private function _get_missing_stages($record, $sensitif)
    {
        $missing = array();
        if (!$record) return $missing;
        if (empty($record->latitude) || empty($record->longitude)) {
            $missing[] = 'Tahap 2 (Koordinat Peta)';
        }
        if ((float)$record->luas_tanah <= 0 || (float)$record->luas_bangunan <= 0 || (int)$record->daya_tampung <= 0 || empty($record->status_tanah_id) || empty($record->nama_ketua_takmir) || empty($record->no_telp) || empty($record->sejarah_singkat) || empty($record->kegiatan_rutin)) {
            $missing[] = 'Tahap 3 (Fisik & Kontak)';
        }
        if (empty($record->fasilitas_ids)) {
            $missing[] = 'Tahap 4 (Fasilitas)';
        }
        if (!$sensitif || empty($sensitif->nama_bank) || empty($sensitif->nomor_rekening) || empty($sensitif->atas_nama_rekening) || empty($sensitif->no_sk_takmir) || empty($sensitif->kontak_privat) || empty($sensitif->file_sk_takmir)) {
            $missing[] = 'Tahap 5 (Rekening & Legalitas)';
        }
        if (empty($record->fotos)) {
            $missing[] = 'Tahap 6 (Foto Masjid)';
        }
        return $missing;
    }

    private function _handle_form($record = NULL)
    {
        $is_edit    = ($record !== NULL);
        $role       = $this->current_user->role_slug;
        $is_prov    = is_prov_admin($role);
        $is_kab     = ($role === 'admin_kabkota');
        $is_masjid  = ($role === 'admin_masjid');
        $basic_only = !$is_masjid; // Admin Kab/Kota & Admin Prov. hanya mengisi Tahap 1 (Identitas Dasar)
        $can_sens   = $is_masjid;
        $sensitif   = ($is_edit && $can_sens) ? $this->Rumah_ibadah_model->get_sensitif((int)$record->id) : NULL;
        $errors     = array();

        if ($this->input->method(TRUE) === 'POST') {
            $this->form_validation->set_rules('jenis', 'Jenis Rumah Ibadah', 'required|in_list[Masjid,Mushalla]');
            $this->form_validation->set_rules('tipologi_id', 'Tipologi', 'required');
            $this->form_validation->set_rules('nama', 'Nama Masjid/Mushalla', 'trim|required|max_length[180]');
            $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required|max_length[255]');
            $this->form_validation->set_rules('kelurahan_id', 'Kelurahan/Desa', 'required|integer');

            // Kunci wilayah Kab/Kota untuk Admin Kab/Kota & Admin Masjid
            if ($is_kab) {
                $kab_id = (int)$this->current_user->kabupaten_kota_id;
            } elseif ($is_masjid && $is_edit) {
                $kab_id = (int)$record->kabupaten_kota_id;
            } else {
                $kab_id = (int)$this->input->post('kabupaten_kota_id');
            }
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
            $raw_tip_id  = trim((string)$this->input->post('tipologi_id', TRUE));
            $tip_custom  = trim((string)$this->input->post('tipologi_custom', TRUE));
            if ($raw_tip_id === '__manual__') {
                if (mb_strlen($tip_custom) < 3) {
                    $errors[] = 'Ketik nama tipologi manual minimal 3 karakter.';
                    $tipologi_id = 0;
                } else {
                    $tipologi_id = (int)$this->Master_model->find_or_create_tipologi($jenis, $tip_custom);
                    if ($tipologi_id <= 0) {
                        $errors[] = 'Gagal menyimpan tipologi manual.';
                    }
                }
            } else {
                $tipologi_id = (int)$raw_tip_id;
                $tip_obj     = $this->Master_model->get_tipologi_by_id($tipologi_id);
                if (!$tip_obj || $tip_obj->jenis !== $jenis) {
                    $errors[] = 'Tipologi yang dipilih tidak sesuai dengan jenis rumah ibadah.';
                }
            }

            // Kode Registrasi DMI selalu otomatis (tidak diinput manual)
            if ($is_edit) {
                $kode_reg = $record->kode_registrasi;
            } elseif (empty($errors)) {
                $kode_reg = $this->Rumah_ibadah_model->generate_kode_registrasi($kab_id);
            } else {
                $kode_reg = '';
            }

            // Validasi wajib Tahap 2 - 6 khusus Admin Pengurus Masjid
            $fasilitas_ids = $this->input->post('fasilitas');
            if (!is_array($fasilitas_ids)) $fasilitas_ids = array();
            $photo_upload_count = 0;
            if (!empty($_FILES['fotos']) && !empty($_FILES['fotos']['name'][0])) {
                foreach ($_FILES['fotos']['error'] as $ferr) {
                    if ($ferr === UPLOAD_ERR_OK) $photo_upload_count++;
                }
            }

            if ($is_masjid) {
                $lat_in = trim((string)$this->input->post('latitude', TRUE));
                $lng_in = trim((string)$this->input->post('longitude', TRUE));
                if ($lat_in === '' || $lng_in === '' || !is_numeric($lat_in) || !is_numeric($lng_in)) {
                    $errors[] = 'Tahap 2 (Titik Koordinat Lokasi): Latitude dan Longitude wajib diisi melalui pencarian peta / klik peta.';
                }
                if ((float)$this->input->post('luas_tanah') <= 0) {
                    $errors[] = 'Tahap 3 (Data Fisik): Luas Tanah (m2) wajib diisi lebih dari 0.';
                }
                if ((float)$this->input->post('luas_bangunan') <= 0) {
                    $errors[] = 'Tahap 3 (Data Fisik): Luas Bangunan (m2) wajib diisi lebih dari 0.';
                }
                if ((int)$this->input->post('daya_tampung') <= 0) {
                    $errors[] = 'Tahap 3 (Data Fisik): Daya Tampung jamaah wajib diisi lebih dari 0.';
                }
                if ((int)$this->input->post('status_tanah_id') <= 0) {
                    $errors[] = 'Tahap 3 (Data Fisik): Status Tanah wajib dipilih.';
                }
                if ((int)$this->input->post('jumlah_pengurus') < 1) {
                    $errors[] = 'Tahap 3 (Data Fisik): Jumlah Pengurus wajib minimal 1 orang.';
                }
                if (trim((string)$this->input->post('nama_ketua_takmir', TRUE)) === '') {
                    $errors[] = 'Tahap 3 (Kontak Publik): Nama Ketua Takmir wajib diisi.';
                }
                if (trim((string)$this->input->post('no_telp', TRUE)) === '') {
                    $errors[] = 'Tahap 3 (Kontak Publik): Telepon Publik wajib diisi.';
                }
                if (trim((string)$this->input->post('sejarah_singkat', TRUE)) === '') {
                    $errors[] = 'Tahap 3 (Profil): Sejarah / Gambaran Singkat masjid wajib diisi.';
                }
                if (trim((string)$this->input->post('kegiatan_rutin', TRUE)) === '') {
                    $errors[] = 'Tahap 3 (Profil): Kegiatan Rutin masjid wajib diisi.';
                }
                if (empty($fasilitas_ids)) {
                    $errors[] = 'Tahap 4 (Sarana & Fasilitas): wajib memilih minimal 1 fasilitas.';
                }
                if (trim((string)$this->input->post('nama_bank', TRUE)) === '' ||
                    trim((string)$this->input->post('nomor_rekening', TRUE)) === '' ||
                    trim((string)$this->input->post('atas_nama_rekening', TRUE)) === '' ||
                    trim((string)$this->input->post('no_sk_takmir', TRUE)) === '' ||
                    trim((string)$this->input->post('kontak_privat', TRUE)) === '') {
                    $errors[] = 'Tahap 5 (Rekening & Legalitas): Nama Bank, Nomor Rekening, Atas Nama, Nomor SK Takmir, dan Kontak Privat wajib diisi.';
                }
                $has_existing_sk = ($sensitif && !empty($sensitif->file_sk_takmir));
                if (!$has_existing_sk && empty($_FILES['file_sk_takmir']['name'])) {
                    $errors[] = 'Tahap 5 (Rekening & Legalitas): Scan SK Kepengurusan / Takmir wajib diunggah.';
                }
                $has_existing_photos = ($is_edit && !empty($record->fotos));
                if (!$has_existing_photos && $photo_upload_count === 0) {
                    $errors[] = 'Tahap 6 (Unggah Foto Masjid): wajib mengunggah minimal 1 foto masjid/mushalla.';
                }
            }

            if ($this->form_validation->run() && empty($errors)) {
                $nama = trim((string)$this->input->post('nama', TRUE));

                // Tahap 1: Identitas & Wilayah Dasar (berlaku untuk semua role)
                $payload = array(
                    'jenis'             => $jenis,
                    'tipologi_id'       => $tipologi_id,
                    'nama'              => $nama,
                    'tahun_berdiri'     => $this->input->post('tahun_berdiri') ? (int)$this->input->post('tahun_berdiri') : NULL,
                    'alamat'            => trim((string)$this->input->post('alamat', TRUE)),
                    'rt_rw'             => trim((string)$this->input->post('rt_rw', TRUE)) ?: NULL,
                    'kode_pos'          => trim((string)$this->input->post('kode_pos', TRUE)) ?: NULL,
                    'kabupaten_kota_id' => $kab_id,
                    'kecamatan_id'      => $kec_id,
                    'kelurahan_id'      => $kel_id
                );

                if (!$is_edit) {
                    $payload['kode_registrasi'] = $kode_reg;
                    $payload['slug']            = $this->Rumah_ibadah_model->generate_unique_slug($nama);
                    if ($basic_only) {
                        $payload['kondisi_fisik']        = 'Layak';
                        $payload['tampilkan_kas_publik'] = 1;
                    }
                }

                // Tahap 2 - 5 hanya ditulis saat pengisian lengkap oleh Admin Pengurus Masjid
                if (!$basic_only) {
                    $lat = trim((string)$this->input->post('latitude', TRUE));
                    $lng = trim((string)$this->input->post('longitude', TRUE));
                    $kondisi = $this->input->post('kondisi_fisik', TRUE);
                    if (!in_array($kondisi, array('Layak', 'Renovasi Ringan', 'Rusak Berat'), TRUE)) {
                        $kondisi = 'Layak';
                    }
                    $payload['latitude']              = ($lat !== '' && is_numeric($lat)) ? (float)$lat : NULL;
                    $payload['longitude']             = ($lng !== '' && is_numeric($lng)) ? (float)$lng : NULL;
                    $payload['luas_tanah']            = (float)$this->input->post('luas_tanah');
                    $payload['luas_bangunan']         = (float)$this->input->post('luas_bangunan');
                    $payload['kondisi_fisik']         = $kondisi;
                    $payload['status_tanah_id']       = $this->input->post('status_tanah_id') ? (int)$this->input->post('status_tanah_id') : NULL;
                    $payload['no_sertifikat_tanah']   = trim((string)$this->input->post('no_sertifikat_tanah', TRUE)) ?: NULL;
                    $payload['daya_tampung']          = max(0, (int)$this->input->post('daya_tampung'));
                    $payload['jumlah_pengurus']       = max(0, (int)$this->input->post('jumlah_pengurus'));
                    $payload['jumlah_imam']           = max(0, (int)$this->input->post('jumlah_imam'));
                    $payload['jumlah_imam_pengganti'] = max(0, (int)$this->input->post('jumlah_imam_pengganti'));
                    $payload['jumlah_khatib']         = max(0, (int)$this->input->post('jumlah_khatib'));
                    $payload['jumlah_muadzin']        = max(0, (int)$this->input->post('jumlah_muadzin'));
                    $payload['jumlah_marbot']         = max(0, (int)$this->input->post('jumlah_marbot'));
                    $payload['jumlah_remaja_masjid']  = max(0, (int)$this->input->post('jumlah_remaja_masjid'));
                    $payload['nama_ketua_takmir']     = trim((string)$this->input->post('nama_ketua_takmir', TRUE)) ?: NULL;
                    $payload['no_telp']               = trim((string)$this->input->post('no_telp', TRUE)) ?: NULL;
                    $payload['email']                 = trim((string)$this->input->post('email', TRUE)) ?: NULL;
                    $payload['website']               = trim((string)$this->input->post('website', TRUE)) ?: NULL;
                    $payload['media_sosial']          = trim((string)$this->input->post('media_sosial', TRUE)) ?: NULL;
                    $payload['sejarah_singkat']       = trim((string)$this->input->post('sejarah_singkat', TRUE)) ?: NULL;
                    $payload['kegiatan_rutin']        = trim((string)$this->input->post('kegiatan_rutin', TRUE)) ?: NULL;
                    $payload['tampilkan_kas_publik']  = $this->input->post('tampilkan_kas_publik') ? 1 : 0;
                }

                if ($is_prov) {
                    $payload['is_unggulan'] = $this->input->post('is_unggulan') ? 1 : 0;
                    // KUNCI FINAL: Jika sudah disetujui / ditolak, status tidak boleh diubah!
                    if ($is_edit && in_array($record->status_verifikasi, array('disetujui', 'ditolak'), TRUE)) {
                        $payload['status_verifikasi'] = $record->status_verifikasi;
                    } else {
                        $posted_status = $this->input->post('status_verifikasi', TRUE);
                        if (!in_array($posted_status, array('menunggu', 'disetujui', 'ditolak'), TRUE)) {
                            $posted_status = 'disetujui';
                        }
                        $payload['status_verifikasi'] = $posted_status;
                        if ($posted_status === 'disetujui' && (!$is_edit || $record->status_verifikasi !== 'disetujui')) {
                            $payload['verified_by'] = (int)$this->current_user->id;
                            $payload['verified_at'] = date('Y-m-d H:i:s');
                            $payload['catatan_verifikasi'] = 'Disetujui oleh Admin Prov. (PW DMI).';
                        }
                    }
                } elseif (!$is_edit) {
                    // Input baru oleh Admin Kab/Kota masuk antrean verifikasi Admin Prov. (PW DMI) tanpa catatan notifikasi awal
                    $payload['status_verifikasi']  = 'menunggu';
                    $payload['catatan_verifikasi'] = NULL;
                }

                // Siapkan data sensitif (hanya saat pengisian lengkap oleh Admin Masjid)
                $sens_data = NULL;
                $doc_warnings = array();
                $doc_uploaded = array();
                if ($can_sens) {
                    $sens_data = array(
                        'nama_bank'          => trim((string)$this->input->post('nama_bank', TRUE)) ?: NULL,
                        'nomor_rekening'     => trim((string)$this->input->post('nomor_rekening', TRUE)) ?: NULL,
                        'atas_nama_rekening' => trim((string)$this->input->post('atas_nama_rekening', TRUE)) ?: NULL,
                        'no_sk_takmir'       => trim((string)$this->input->post('no_sk_takmir', TRUE)) ?: NULL,
                        'kontak_privat'      => trim((string)$this->input->post('kontak_privat', TRUE)) ?: NULL,
                        'catatan_internal'   => trim((string)$this->input->post('catatan_internal', TRUE)) ?: NULL
                    );
                    if (!empty($_FILES['file_sk_takmir']['name'])) $doc_uploaded[] = 'Scan SK Takmir';
                    if (!empty($_FILES['file_sertifikat_tanah']['name'])) $doc_uploaded[] = 'Scan Sertifikat Tanah';
                }

                if ($is_edit) {
                    $fas_arg = $basic_only ? NULL : $fasilitas_ids;
                    $change_desc = $this->_describe_profile_changes(
                        $record, $payload,
                        $basic_only ? array() : $record->fasilitas_ids,
                        $basic_only ? array() : $fasilitas_ids,
                        $sensitif, $sens_data, $doc_uploaded, $basic_only ? 0 : $photo_upload_count
                    );
                    $saved = $this->Rumah_ibadah_model->update(
                        (int)$record->id, $payload, $fas_arg, (int)$this->current_user->id,
                        $record->status_verifikasi, $change_desc
                    );
                    $target_id = (int)$record->id;
                } else {
                    $create_note = 'Pendaftaran identitas dasar ' . $jenis . ' "' . $nama . '" oleh ' . role_display_label($role) . '.';
                    $target_id = $this->Rumah_ibadah_model->create(
                        $payload, $basic_only ? array() : $fasilitas_ids, (int)$this->current_user->id, $create_note
                    );
                    $saved = ($target_id !== FALSE);
                }

                if ($saved) {
                    if ($can_sens && is_array($sens_data)) {
                        $this->load->library('Safe_upload');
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
                    }

                    $this->audit($is_edit ? 'ri_edit' : 'ri_tambah', 'Masjid #' . $target_id . ' (' . $payload['nama'] . ')');
                    $upload_warnings = $basic_only ? array() : array_merge($this->_process_multi_photo_upload($target_id), $doc_warnings);
                    if ($is_edit) {
                        $msg = 'Profil & data masjid berhasil diperbarui.';
                    } elseif ($is_prov) {
                        $msg = 'Data dasar ' . $jenis . ' berhasil didaftarkan (Kode Registrasi dibuat otomatis). Silakan kirim Link Pembuatan Akun agar pengurus melengkapi Tahap 2-6.';
                    } else {
                        $msg = 'Data dasar ' . $jenis . ' berhasil didaftarkan dan masuk antrean verifikasi Admin Prov. (PW DMI). Link pembuatan akun pengurus baru dapat dibuat setelah data diverifikasi oleh Admin Provinsi.';
                    }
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

        $kab_scope = ($is_masjid && $is_edit)
            ? array('kabupaten_kota_id' => $record->kabupaten_kota_id)
            : ($is_kab ? array('kabupaten_kota_id' => (int)$this->current_user->kabupaten_kota_id) : NULL);

        $this->render_admin('admin/rumah_ibadah/form', array(
            'active_menu'   => 'rumah_ibadah',
            'page_title'    => ($is_edit ? 'Edit Profil ' . $record->nama : 'Tambah ' . $default_jenis . ' Baru'),
            'is_edit'       => $is_edit,
            'default_jenis' => $default_jenis,
            'record'        => $record,
            'sensitif'      => $sensitif,
            'can_sens'      => $can_sens,
            'errors'        => $errors,
            'kabupatens'    => $this->Wilayah_model->get_all_kabupaten($kab_scope),
            'tipologis'     => $this->Master_model->get_tipologi(),
            'status_tanah'  => $this->Master_model->get_status_tanah(),
            'fasilitas'     => $this->Master_model->get_fasilitas(),
            'map_lat'       => $map_lat,
            'map_lng'       => $map_lng,
            'map_zoom'      => $map_zoom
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
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        $this->assert_record_in_scope($record);

        $can_sens = ($this->current_user->role_slug !== 'admin_kabkota');
        $sensitif = $can_sens ? $this->Rumah_ibadah_model->get_sensitif((int)$record->id) : NULL;
        $this->load->model('Sdm_model');
        $this->load->model('Kas_model');
        $sdm_list    = $can_sens ? $this->Sdm_model->get_by_masjid((int)$record->id, FALSE) : array();
        $kas_summary = $this->Kas_model->get_summary((int)$record->id);

        // Daftar akun Admin Masjid (pengurus) yang sudah tersinkron ke Masjid ini
        $linked_users = $this->db->select('id, nama_lengkap, username, email, no_hp, jabatan, is_active')
            ->from('users')
            ->where('rumah_ibadah_id', (int)$record->id)
            ->order_by('id', 'ASC')
            ->get()->result();

        $this->render_admin('admin/rumah_ibadah/detail', array(
            'active_menu'    => 'rumah_ibadah',
            'page_title'     => 'Detail ' . $record->nama,
            'record'         => $record,
            'sensitif'       => $sensitif,
            'can_sens'       => $can_sens,
            'sdm_list'       => $sdm_list,
            'kas_summary'    => $kas_summary,
            'linked_users'   => $linked_users,
            'missing_stages' => $this->_get_missing_stages($record, $sensitif)
        ));
    }

    /**
     * Unduh Template Excel (.xlsx) Tambah Masjid / Mushalla dengan Dropdown Referensi
     * - Admin Kab/Kota: daftar Kab/Kota, Kecamatan, Kelurahan otomatis sesuai wilayahnya
     * - Admin Prov. / Dewaman: seluruh 14 Kab/Kota se-Kalimantan Tengah
     */
    public function template_excel()
    {
        $this->require_roles(array('super_admin', 'admin_kabkota'));
        $this->require_feature('ri_import_excel');
        $role   = $this->current_user->role_slug;
        $is_kab = ($role === 'admin_kabkota');
        $kab_id = $is_kab ? (int)$this->current_user->kabupaten_kota_id : 0;

        $tipologis = $this->Master_model->get_tipologi();
        $tip_names = array();
        foreach ($tipologis as $t) {
            $tip_names[] = $t->nama;
        }

        $kab_rows = $is_kab
            ? $this->db->where('id', $kab_id)->order_by('nama', 'ASC')->get('kabupaten_kota')->result()
            : $this->db->order_by('nama', 'ASC')->get('kabupaten_kota')->result();
        $kab_names = array();
        foreach ($kab_rows as $k) {
            $kab_names[] = $k->nama;
        }

        $this->db->select('kc.id, kc.nama AS kec_nama, k.nama AS kab_nama')
            ->from('kecamatan kc')
            ->join('kabupaten_kota k', 'k.id = kc.kabupaten_kota_id', 'inner');
        if ($is_kab) {
            $this->db->where('kc.kabupaten_kota_id', $kab_id);
        }
        $this->db->order_by('k.nama', 'ASC')->order_by('kc.nama', 'ASC');
        $kec_rows = $this->db->get()->result();
        $kec_names = array();
        foreach ($kec_rows as $kc) {
            $kec_names[] = $is_kab ? $kc->kec_nama : ($kc->kec_nama . ' (' . $kc->kab_nama . ')');
        }

        $this->db->select('kl.nama AS kel_nama, kc.nama AS kec_nama, k.nama AS kab_nama')
            ->from('kelurahan kl')
            ->join('kecamatan kc', 'kc.id = kl.kecamatan_id', 'inner')
            ->join('kabupaten_kota k', 'k.id = kc.kabupaten_kota_id', 'inner');
        if ($is_kab) {
            $this->db->where('kc.kabupaten_kota_id', $kab_id);
        }
        $this->db->order_by('k.nama', 'ASC')->order_by('kc.nama', 'ASC')->order_by('kl.nama', 'ASC');
        $kel_rows = $this->db->get()->result();
        $kel_names = array();
        foreach ($kel_rows as $kl) {
            $kel_names[] = $is_kab
                ? ($kl->kel_nama . ' (Kec. ' . $kl->kec_nama . ')')
                : ($kl->kel_nama . ' (Kec. ' . $kl->kec_nama . ', ' . $kl->kab_nama . ')');
        }

        $ref_columns = array(
            'Jenis'            => array('Masjid', 'Mushalla'),
            'Tipologi'         => !empty($tip_names) ? $tip_names : array('Masjid Jami', 'Mushalla di Perumahan'),
            'Kabupaten / Kota' => !empty($kab_names) ? $kab_names : array('Kota Palangka Raya'),
            'Kecamatan'        => !empty($kec_names) ? $kec_names : array('-'),
            'Kelurahan / Desa' => !empty($kel_names) ? $kel_names : array('-')
        );

        $validations = array(
            array(
                'sqref'       => 'A5:A500',
                'formula'     => "'Referensi'!\$A\$2:\$A\$" . (count($ref_columns['Jenis']) + 1),
                'promptTitle' => 'Pilih Jenis',
                'prompt'      => 'Pilih Masjid atau Mushalla dari dropdown.'
            ),
            array(
                'sqref'       => 'B5:B500',
                'formula'     => "'Referensi'!\$B\$2:\$B\$" . (count($ref_columns['Tipologi']) + 1),
                'promptTitle' => 'Pilih Tipologi',
                'prompt'      => 'Pilih tipologi yang sesuai dengan Jenis (Masjid/Mushalla).'
            ),
            array(
                'sqref'       => 'F5:F500',
                'formula'     => "'Referensi'!\$C\$2:\$C\$" . (count($ref_columns['Kabupaten / Kota']) + 1),
                'promptTitle' => 'Pilih Kabupaten/Kota',
                'prompt'      => 'Pilih Kabupaten/Kota dari dropdown.'
            ),
            array(
                'sqref'       => 'G5:G500',
                'formula'     => "'Referensi'!\$D\$2:\$D\$" . (count($ref_columns['Kecamatan']) + 1),
                'promptTitle' => 'Pilih Kecamatan',
                'prompt'      => 'Pilih Kecamatan yang sesuai Kabupaten/Kota.'
            ),
            array(
                'sqref'       => 'H5:H500',
                'formula'     => "'Referensi'!\$E\$2:\$E\$" . (count($ref_columns['Kelurahan / Desa']) + 1),
                'promptTitle' => 'Pilih Kelurahan/Desa',
                'prompt'      => 'Pilih Kelurahan/Desa yang sesuai Kecamatan.'
            )
        );

        $sample_kab = !empty($kab_names[0]) ? $kab_names[0] : 'Kota Palangka Raya';
        $sample_kec = !empty($kec_names[0]) ? $kec_names[0] : '';
        $sample_kel = !empty($kel_names[0]) ? $kel_names[0] : '';
        $sample_tip_m  = 'Masjid Jami';
        $sample_tip_mu = 'Mushalla di Perumahan';
        foreach ($tipologis as $t) {
            if ($t->jenis === 'Masjid' && $sample_tip_m === 'Masjid Jami') $sample_tip_m = $t->nama;
            if ($t->jenis === 'Mushalla' && $sample_tip_mu === 'Mushalla di Perumahan') $sample_tip_mu = $t->nama;
        }

        $headers = array(
            'jenis', 'tipologi', 'nama_masjid_mushalla', 'tahun_berdiri',
            'alamat_lengkap', 'kabupaten_kota', 'kecamatan', 'kelurahan_desa',
            'rt_rw', 'kode_pos'
        );
        $sample_rows = array(
            array('Masjid', $sample_tip_m, '[CONTOH] Masjid Al-Ikhlas', 2008, 'Jl. Utama No. 12', $sample_kab, $sample_kec, $sample_kel, '001/002', '73111'),
            array('Mushalla', $sample_tip_mu, '[CONTOH] Mushalla Nurul Iman', 2015, 'Komplek Perumahan Blok B', $sample_kab, $sample_kec, $sample_kel, '003/001', '73111')
        );

        $scope_lbl = $is_kab ? ('WILAYAH ' . strtoupper($this->current_user->kabupaten_nama)) : 'PROVINSI KALIMANTAN TENGAH';
        $fname_suffix = $is_kab ? slugify($this->current_user->kabupaten_nama) : 'prov-kalteng';

        $this->load->library('Xlsx_exporter');
        $this->xlsx_exporter->download_with_dropdowns(
            'Template-Tambah-Masjid-Mushalla-' . $fname_suffix . '.xlsx',
            'TEMPLATE PENDAFTARAN DATA DASAR MASJID & MUSHALLA - ' . $scope_lbl,
            'Gunakan dropdown pada kolom jenis, tipologi, kabupaten_kota, kecamatan & kelurahan_desa. Baris [CONTOH] otomatis dilewati. Kode Registrasi DMI dibuat otomatis.',
            $headers,
            $sample_rows,
            $ref_columns,
            $validations,
            'Template Masjid',
            30
        );
    }

    /**
     * Proses Import Excel (.xlsx / .csv) Tambah Data Dasar Masjid / Mushalla
     */
    public function import_excel()
    {
        $this->require_roles(array('super_admin', 'admin_kabkota'));
        $this->require_feature('ri_import_excel');
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/rumah-ibadah');
            return;
        }

        if (empty($_FILES['file_import']['name']) || $_FILES['file_import']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'Pilih file Excel (.xlsx) atau CSV (.csv) terlebih dahulu.');
            redirect('admin/rumah-ibadah');
            return;
        }

        $ext = strtolower(pathinfo($_FILES['file_import']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, array('xlsx', 'csv'), TRUE)) {
            $this->session->set_flashdata('error', 'Format berkas harus .xlsx atau .csv.');
            redirect('admin/rumah-ibadah');
            return;
        }
        if ((int)$_FILES['file_import']['size'] > 512000) {
            $this->session->set_flashdata('error', 'Ukuran berkas melebihi batas maksimal 500 KB.');
            redirect('admin/rumah-ibadah');
            return;
        }

        $this->load->library('Xlsx_reader');
        $read_err = '';
        $rows = $this->xlsx_reader->read_rows($_FILES['file_import']['tmp_name'], $ext, $read_err);
        if ($rows === FALSE || empty($rows)) {
            $this->session->set_flashdata('error', $read_err ?: 'Isi file Excel kosong atau tidak terbaca.');
            redirect('admin/rumah-ibadah');
            return;
        }

        // Deteksi baris header
        $header_idx = -1;
        $col_map = array();
        foreach ($rows as $idx => $r) {
            $norm = array_map(function ($x) {
                return strtolower(trim(preg_replace('/[^a-z0-9_]+/i', '_', (string)$x), '_'));
            }, $r);
            if (in_array('nama_masjid_mushalla', $norm, TRUE) || (in_array('jenis', $norm, TRUE) && in_array('tipologi', $norm, TRUE))) {
                $header_idx = $idx;
                foreach ($norm as $ci => $cn) {
                    if ($cn !== '') $col_map[$cn] = $ci;
                }
                break;
            }
        }
        if ($header_idx < 0) {
            $this->session->set_flashdata('error', 'Header template tidak dikenali. Pastikan menggunakan Template Excel resmi dari sistem.');
            redirect('admin/rumah-ibadah');
            return;
        }

        // Siapkan lookup master data di memori
        $tip_by_name = array();
        foreach ($this->Master_model->get_tipologi() as $t) {
            $tip_by_name[strtolower(trim($t->nama))] = $t;
        }
        $kab_by_name = array();
        foreach ($this->db->get('kabupaten_kota')->result() as $k) {
            $nm = strtolower(trim($k->nama));
            $kab_by_name[$nm] = $k;
            $short = trim(preg_replace('/^(kabupaten|kota)\s+/i', '', $nm));
            if ($short !== '') $kab_by_name[$short] = $k;
        }
        $kec_by_kab = array();
        foreach ($this->db->get('kecamatan')->result() as $kc) {
            $kec_by_kab[(int)$kc->kabupaten_kota_id][strtolower(trim($kc->nama))] = $kc;
        }
        $kel_by_kec = array();
        foreach ($this->db->get('kelurahan')->result() as $kl) {
            $kel_by_kec[(int)$kl->kecamatan_id][strtolower(trim($kl->nama))] = $kl;
        }

        $role   = $this->current_user->role_slug;
        $is_kab = ($role === 'admin_kabkota');
        $is_prov = is_prov_admin($role);

        $get_col = function ($row, $keys) use ($col_map) {
            foreach ((array)$keys as $k) {
                if (isset($col_map[$k]) && isset($row[$col_map[$k]])) {
                    return trim((string)$row[$col_map[$k]]);
                }
            }
            return '';
        };

        $inserted = 0;
        $skipped  = 0;
        $row_errors = array();

        for ($i = $header_idx + 1; $i < count($rows); $i++) {
            $r = $rows[$i];
            $excel_row_no = $i + 1;
            $nama = $get_col($r, array('nama_masjid_mushalla', 'nama', 'nama_masjid'));
            if ($nama === '') continue;
            if (stripos($nama, '[CONTOH]') === 0) {
                continue;
            }

            $jenis_raw = $get_col($r, array('jenis'));
            $tip_raw   = $get_col($r, array('tipologi'));
            $tahun_raw = $get_col($r, array('tahun_berdiri'));
            $alamat    = $get_col($r, array('alamat_lengkap', 'alamat'));
            $kab_raw   = $get_col($r, array('kabupaten_kota', 'kabupaten'));
            $kec_raw   = $get_col($r, array('kecamatan'));
            $kel_raw   = $get_col($r, array('kelurahan_desa', 'kelurahan', 'desa'));
            $rt_rw     = $get_col($r, array('rt_rw'));
            $kode_pos  = $get_col($r, array('kode_pos'));

            // Resolve Tipologi & Jenis
            $tip_obj = isset($tip_by_name[strtolower($tip_raw)]) ? $tip_by_name[strtolower($tip_raw)] : NULL;
            $jenis   = (strtolower($jenis_raw) === 'mushalla') ? 'Mushalla' : ((strtolower($jenis_raw) === 'masjid') ? 'Masjid' : '');
            if ($jenis === '' && $tip_obj) {
                $jenis = $tip_obj->jenis;
            }
            if ($jenis === '' || !$tip_obj || $tip_obj->jenis !== $jenis) {
                $skipped++;
                $row_errors[] = 'Baris ' . $excel_row_no . ' (' . $nama . '): Jenis/Tipologi tidak valid atau tidak cocok.';
                continue;
            }
            if ($alamat === '') {
                $skipped++;
                $row_errors[] = 'Baris ' . $excel_row_no . ' (' . $nama . '): Alamat lengkap wajib diisi.';
                continue;
            }

            // Resolve Kabupaten/Kota (Admin Kab/Kota terkunci ke wilayahnya)
            if ($is_kab) {
                $kab_id = (int)$this->current_user->kabupaten_kota_id;
            } else {
                $kab_key = strtolower(trim($kab_raw));
                $kab_key_short = trim(preg_replace('/^(kabupaten|kota)\s+/i', '', $kab_key));
                $kab_obj = isset($kab_by_name[$kab_key]) ? $kab_by_name[$kab_key] : (isset($kab_by_name[$kab_key_short]) ? $kab_by_name[$kab_key_short] : NULL);
                if (!$kab_obj) {
                    $skipped++;
                    $row_errors[] = 'Baris ' . $excel_row_no . ' (' . $nama . '): Kabupaten/Kota "' . $kab_raw . '" tidak ditemukan.';
                    continue;
                }
                $kab_id = (int)$kab_obj->id;
            }

            // Resolve Kecamatan (mendukung format "NamaKec (NamaKab)" maupun "NamaKec")
            $kec_clean = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $kec_raw));
            $kec_clean = trim(preg_replace('/^kec\.?\s+/i', '', $kec_clean));
            $kec_obj = isset($kec_by_kab[$kab_id][strtolower($kec_clean)]) ? $kec_by_kab[$kab_id][strtolower($kec_clean)] : NULL;
            if (!$kec_obj) {
                $skipped++;
                $row_errors[] = 'Baris ' . $excel_row_no . ' (' . $nama . '): Kecamatan "' . $kec_raw . '" tidak ditemukan di Kab/Kota tersebut.';
                continue;
            }
            $kec_id = (int)$kec_obj->id;

            // Resolve Kelurahan/Desa (mendukung format "NamaKel (Kec. NamaKec)" maupun "NamaKel")
            $kel_clean = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $kel_raw));
            $kel_clean = trim(preg_replace('/^(kelurahan|kel\.?|desa)\s+/i', '', $kel_clean));
            $kel_obj = isset($kel_by_kec[$kec_id][strtolower($kel_clean)]) ? $kel_by_kec[$kec_id][strtolower($kel_clean)] : NULL;
            if (!$kel_obj) {
                $skipped++;
                $row_errors[] = 'Baris ' . $excel_row_no . ' (' . $nama . '): Kelurahan/Desa "' . $kel_raw . '" tidak ditemukan di Kec. ' . $kec_obj->nama . '.';
                continue;
            }
            $kel_id = (int)$kel_obj->id;

            // Cegah duplikasi nama persis pada kelurahan yang sama
            $dup = $this->db->where('LOWER(nama) = ' . $this->db->escape(strtolower($nama)), NULL, FALSE)
                ->where('kelurahan_id', $kel_id)
                ->count_all_results('rumah_ibadah');
            if ($dup > 0) {
                $skipped++;
                $row_errors[] = 'Baris ' . $excel_row_no . ' (' . $nama . '): sudah terdaftar pada kelurahan tersebut.';
                continue;
            }

            $tahun = (is_numeric($tahun_raw) && (int)$tahun_raw >= 1500 && (int)$tahun_raw <= (int)date('Y')) ? (int)$tahun_raw : NULL;
            $kode_reg = $this->Rumah_ibadah_model->generate_kode_registrasi($kab_id);
            $status_verif = $is_prov ? 'disetujui' : 'menunggu';

            $payload = array(
                'kode_registrasi'      => $kode_reg,
                'slug'                 => $this->Rumah_ibadah_model->generate_unique_slug($nama),
                'jenis'                => $jenis,
                'tipologi_id'          => (int)$tip_obj->id,
                'nama'                 => mb_substr($nama, 0, 180),
                'tahun_berdiri'        => $tahun,
                'alamat'               => mb_substr($alamat, 0, 255),
                'rt_rw'                => $rt_rw !== '' ? mb_substr($rt_rw, 0, 20) : NULL,
                'kode_pos'             => $kode_pos !== '' ? mb_substr($kode_pos, 0, 10) : NULL,
                'kabupaten_kota_id'    => $kab_id,
                'kecamatan_id'         => $kec_id,
                'kelurahan_id'         => $kel_id,
                'kondisi_fisik'        => 'Layak',
                'tampilkan_kas_publik' => 1,
                'status_verifikasi'    => $status_verif,
                'verified_by'          => $is_prov ? (int)$this->current_user->id : NULL,
                'verified_at'          => $is_prov ? date('Y-m-d H:i:s') : NULL,
                'catatan_verifikasi'   => $is_prov
                    ? 'Diimpor via Excel oleh Admin Prov. (PW DMI).'
                    : NULL
            );

            $ok = $this->Rumah_ibadah_model->create(
                $payload,
                array(),
                (int)$this->current_user->id,
                'Import Excel data dasar ' . $jenis . ' "' . $nama . '" oleh ' . role_display_label($role) . '.'
            );
            if ($ok) {
                $inserted++;
            } else {
                $skipped++;
                $row_errors[] = 'Baris ' . $excel_row_no . ' (' . $nama . '): gagal menyimpan ke database.';
            }
        }

        if ($inserted > 0) {
            $this->audit('ri_import_excel', 'Import Excel Masjid/Mushalla: ' . $inserted . ' berhasil, ' . $skipped . ' dilewati.');
            $msg = 'Berhasil mengimpor ' . $inserted . ' data dasar Masjid/Mushalla.';
            if ($skipped > 0) {
                $msg .= ' (' . $skipped . ' baris dilewati: ' . implode(' | ', array_slice($row_errors, 0, 4)) . ')';
            }
            $this->session->set_flashdata('success', $msg);
        } else {
            $err_detail = !empty($row_errors) ? implode(' | ', array_slice($row_errors, 0, 5)) : 'Tidak ada baris data valid di luar baris [CONTOH].';
            $this->session->set_flashdata('error', 'Tidak ada data yang diimpor. ' . $err_detail);
        }
        redirect('admin/rumah-ibadah');
    }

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
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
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
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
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
