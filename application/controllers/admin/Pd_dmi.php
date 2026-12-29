<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Manajemen PD DMI Kabupaten/Kota & Struktur Organisasi se-Kalimantan Tengah
 * - Admin Prov. (PW DMI) & Dewaman: CRUD penuh seluruh 14 Kab/Kota (profil, struktur pengurus, arsip SK, PC DMI Kecamatan, export)
 * - Admin Kab/Kota (PD DMI): Kelola profil, struktur pengurus, arsip SK & PC DMI khusus wilayah Kab/Kota sendiri
 */
class Pd_dmi extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota'));
        $this->require_feature('pd_dmi');
        $this->load->model('Pd_dmi_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Rumah_ibadah_model');
        $this->load->library('Safe_upload');
    }

    private function _assert_kab_scope($kab_id)
    {
        $kab_id = (int)$kab_id;
        if ($this->current_user->role_slug === 'admin_kabkota' && ($kab_id <= 0 || $kab_id !== (int)$this->current_user->kabupaten_kota_id)) {
            show_error('Akses Ditolak (403). Anda hanya diizinkan mengelola data PD DMI untuk wilayah Kabupaten/Kota Anda sendiri.', 403, 'Wilayah Terkunci');
            exit;
        }
    }

    private function _detail_redirect_url($kab_id, $hash = '')
    {
        $kab_id = (int)$kab_id;
        return ($kab_id === 0 ? 'admin/pd-dmi/provinsi' : ('admin/pd-dmi/detail/' . $kab_id)) . $hash;
    }

    private function _can_pc_kecamatan($role_override = NULL)
    {
        $r = ($role_override !== NULL) ? $role_override : $this->current_user->role_slug;
        $check_role = ($r === 'dewaman') ? 'super_admin' : $r;
        return $this->Feature_model->is_enabled($check_role, 'pd_dmi_pc_kecamatan')
            && $this->Feature_model->is_card_enabled($check_role, 'card_pdd_pc');
    }

    private function _require_pc_kecamatan()
    {
        if (!$this->_can_pc_kecamatan()) {
            $this->audit('fitur_dinonaktifkan', 'Role ' . $this->current_user->role_slug . ' mencoba mengakses fitur nonaktif: pd_dmi_pc_kecamatan');
            show_error(
                'Daftar & Akses PC DMI Kecamatan sedang dinonaktifkan oleh Dewaman (Master Administrator).',
                403,
                'Fitur Dinonaktifkan'
            );
            exit;
        }
    }

    public function index()
    {
        // Admin Kab/Kota langsung menuju halaman detail & kelola PD DMI wilayahnya sendiri
        if ($this->current_user->role_slug === 'admin_kabkota') {
            redirect('admin/pd-dmi/detail/' . (int)$this->current_user->kabupaten_kota_id);
            return;
        }

        $q         = trim((string)$this->input->get('q', TRUE));
        $status_sk = trim((string)$this->input->get('status_sk', TRUE));

        $prov_row  = $this->Pd_dmi_model->get_provinsi_summary(FALSE);
        $all_rows  = $this->Pd_dmi_model->get_all_with_summary();
        $kpi       = $this->Pd_dmi_model->get_kpi_summary($all_rows);
        $items     = $this->Pd_dmi_model->get_all_with_summary(array(
            'q'         => $q,
            'status_sk' => $status_sk
        ));

        $this->render_admin('admin/pd_dmi/index', array(
            'active_menu'      => 'pd_dmi',
            'page_title'       => 'Struktur PW DMI Provinsi & PD DMI Kab/Kota',
            'prov_row'         => $prov_row,
            'items'            => $items,
            'kpi'              => $kpi,
            'filters'          => array('q' => $q, 'status_sk' => $status_sk),
            'status_opts'      => Pd_dmi_model::status_sk_options(),
            'can_pc_kecamatan' => $this->_can_pc_kecamatan(),
            'pub_wa_enabled'   => $this->Feature_model->is_enabled('public', 'public_pd_whatsapp')
        ));
    }

    public function detail($kab_id = 0)
    {
        $kab_id = (int)$kab_id;
        $this->_assert_kab_scope($kab_id);

        $detail = $this->Pd_dmi_model->get_detail_by_kab($kab_id);
        if (!$detail) {
            show_404();
            return;
        }

        $is_prov_entity = !empty($detail['is_provinsi']);
        $stats_binaan = $this->Rumah_ibadah_model->get_summary_stats($is_prov_entity ? NULL : array('kabupaten_kota_id' => $kab_id), FALSE);
        $kecamatans   = $is_prov_entity ? array() : $this->Wilayah_model->get_kecamatan_by_kabupaten($kab_id);

        $this->render_admin('admin/pd_dmi/detail', array(
            'active_menu'      => 'pd_dmi',
            'page_title'       => $is_prov_entity ? 'Struktur PW DMI Provinsi Kalimantan Tengah' : ('Detail PD DMI ' . $detail['kabupaten']->nama),
            'is_prov_entity'   => $is_prov_entity,
            'detail'           => $detail,
            'stats_binaan'     => $stats_binaan,
            'kecamatans'       => $kecamatans,
            'can_pc_kecamatan' => $this->_can_pc_kecamatan(),
            'pc_kab_enabled'   => $this->_can_pc_kecamatan('admin_kabkota'),
            'pc_prov_enabled'  => $this->_can_pc_kecamatan('super_admin'),
            'pub_wa_enabled'   => $this->Feature_model->is_enabled('public', 'public_pd_whatsapp')
        ));
    }

    public function form($kab_id = NULL)
    {
        $is_prov_entity = FALSE;
        if ($this->current_user->role_slug === 'admin_kabkota') {
            $kab_id = (int)$this->current_user->kabupaten_kota_id;
        } elseif ($kab_id !== NULL && (string)$kab_id === '0') {
            $kab_id = 0;
            $is_prov_entity = TRUE;
        } else {
            $kab_id = ($kab_id !== NULL) ? (int)$kab_id : -1;
        }

        if ($kab_id >= 0) {
            $this->_assert_kab_scope($kab_id);
        }

        $kabupatens = $this->Wilayah_model->get_all_kabupaten();
        $detail     = ($kab_id >= 0) ? $this->Pd_dmi_model->get_detail_by_kab($kab_id) : NULL;
        if ($kab_id >= 0 && !$detail) {
            show_404();
            return;
        }

        $page_title = 'Tambah / Input Data PD DMI Kab/Kota';
        if ($is_prov_entity) {
            $page_title = 'Edit Profil & SK PW DMI Provinsi Kalimantan Tengah';
        } elseif ($detail) {
            $page_title = 'Edit PD DMI ' . $detail['kabupaten']->nama;
        }

        $this->render_admin('admin/pd_dmi/form', array(
            'active_menu'    => 'pd_dmi',
            'page_title'     => $page_title,
            'is_prov_entity' => $is_prov_entity,
            'kabupatens'     => $kabupatens,
            'selected_id'    => $kab_id,
            'profil'         => $detail ? $detail['profil'] : NULL,
            'kabupaten'      => $detail ? $detail['kabupaten'] : NULL
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/pd-dmi');
            return;
        }

        $is_prov_post = ($this->current_user->role_slug !== 'admin_kabkota' && (string)$this->input->post('is_provinsi') === '1');
        if ($is_prov_post) {
            $kab_id = 0;
        } else {
            $kab_id = ($this->current_user->role_slug === 'admin_kabkota')
                ? (int)$this->current_user->kabupaten_kota_id
                : (int)$this->input->post('kabupaten_kota_id');
            if ($kab_id <= 0) {
                $this->session->set_flashdata('error', 'Wilayah Kabupaten/Kota wajib dipilih.');
                redirect('admin/pd-dmi/form');
                return;
            }
        }
        $this->_assert_kab_scope($kab_id);

        if ($kab_id === 0) {
            $entity_label = 'PW DMI Provinsi Kalimantan Tengah';
        } else {
            $kab = $this->Wilayah_model->get_kabupaten($kab_id);
            if (!$kab) {
                $this->session->set_flashdata('error', 'Wilayah Kabupaten/Kota tidak ditemukan.');
                redirect('admin/pd-dmi');
                return;
            }
            $entity_label = 'PD DMI ' . $kab->nama;
        }

        $periode_mulai   = (int)$this->input->post('periode_mulai') ?: NULL;
        $periode_selesai = (int)$this->input->post('periode_selesai') ?: NULL;
        $periode_label   = trim((string)$this->input->post('periode_label', TRUE));
        if ($periode_label === '' && $periode_mulai && $periode_selesai) {
            $periode_label = $periode_mulai . '-' . $periode_selesai;
        }

        $tanggal_sk     = trim((string)$this->input->post('tanggal_sk', TRUE));
        $berlaku_sampai = trim((string)$this->input->post('berlaku_sampai', TRUE));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_sk)) $tanggal_sk = NULL;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $berlaku_sampai)) $berlaku_sampai = NULL;

        $payload = array(
            'nama_ketua'         => trim((string)$this->input->post('nama_ketua', TRUE)) ?: NULL,
            'hp_ketua'           => trim((string)$this->input->post('hp_ketua', TRUE)) ?: NULL,
            'nama_ketua_harian'  => trim((string)$this->input->post('nama_ketua_harian', TRUE)) ?: NULL,
            'hp_ketua_harian'    => trim((string)$this->input->post('hp_ketua_harian', TRUE)) ?: NULL,
            'nama_sekretaris'    => trim((string)$this->input->post('nama_sekretaris', TRUE)) ?: NULL,
            'hp_sekretaris'      => trim((string)$this->input->post('hp_sekretaris', TRUE)) ?: NULL,
            'nama_bendahara'     => trim((string)$this->input->post('nama_bendahara', TRUE)) ?: NULL,
            'hp_bendahara'       => trim((string)$this->input->post('hp_bendahara', TRUE)) ?: NULL,
            'periode_mulai'      => $periode_mulai,
            'periode_selesai'    => $periode_selesai,
            'periode_label'      => $periode_label !== '' ? mb_substr($periode_label, 0, 40) : NULL,
            'nomor_sk'           => trim((string)$this->input->post('nomor_sk', TRUE)) ?: NULL,
            'tanggal_sk'         => $tanggal_sk,
            'berlaku_sampai'     => $berlaku_sampai,
            'alamat_sekretariat' => trim((string)$this->input->post('alamat_sekretariat', TRUE)) ?: NULL,
            'email'              => trim((string)$this->input->post('email', TRUE)) ?: NULL,
            'kontak_resmi'       => trim((string)$this->input->post('kontak_resmi', TRUE)) ?: NULL,
            'website'            => trim((string)$this->input->post('website', TRUE)) ?: NULL,
            'media_sosial'       => trim((string)$this->input->post('media_sosial', TRUE)) ?: NULL,
            'catatan'            => trim((string)$this->input->post('catatan', TRUE)) ?: NULL
        );

        // Upload Berkas SK Kepengurusan (Opsional) + arsipkan ke pd_dmi_sk_riwayat
        $uploaded_sk = NULL;
        $uploaded_sk_name = NULL;
        if (!empty($_FILES['sk_file']['name']) && $_FILES['sk_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $err = '';
            $sv = $this->safe_upload->save_document($_FILES['sk_file'], 'assets/uploads/pd_dmi', ($kab_id === 0 ? 'sk_pw_prov' : ('sk_pd_' . $kab_id)), $err);
            if ($sv === FALSE) {
                $this->session->set_flashdata('error', 'Gagal mengunggah berkas SK: ' . $err);
                redirect($kab_id === 0 ? 'admin/pd-dmi/provinsi/form' : ('admin/pd-dmi/form/' . $kab_id));
                return;
            }
            $payload['sk_file_path'] = $sv;
            $uploaded_sk = $sv;
            $uploaded_sk_name = basename((string)$_FILES['sk_file']['name']);
        }

        $this->Pd_dmi_model->save_profil($kab_id, $payload, (int)$this->current_user->id);

        if ($uploaded_sk !== NULL) {
            $this->Pd_dmi_model->add_sk(array(
                'kabupaten_kota_id' => $kab_id,
                'periode_label'     => $payload['periode_label'],
                'nomor_sk'          => $payload['nomor_sk'] ?: ('SK ' . $entity_label),
                'tanggal_sk'        => $payload['tanggal_sk'],
                'berlaku_sampai'    => $payload['berlaku_sampai'],
                'file_path'         => $uploaded_sk,
                'nama_file'         => $uploaded_sk_name,
                'keterangan'        => 'SK Kepengurusan Aktif ' . $entity_label,
                'is_current'        => 1,
                'uploaded_by'       => (int)$this->current_user->id
            ));
        }

        $this->audit('pd_dmi_simpan', 'Simpan profil ' . $entity_label . ' (Ketua: ' . ($payload['nama_ketua'] ?: '-') . ')');
        $this->session->set_flashdata('success', 'Data ' . $entity_label . ' berhasil disimpan.');
        redirect($this->_detail_redirect_url($kab_id));
    }

    // ---------- CRUD Struktur Pengurus PW / PD DMI ----------
    public function pengurus_simpan($kab_id)
    {
        $kab_id = (int)$kab_id;
        $this->_assert_kab_scope($kab_id);
        if ($this->input->method(TRUE) !== 'POST') {
            redirect($this->_detail_redirect_url($kab_id));
            return;
        }

        $id       = (int)$this->input->post('id');
        $jabatan  = trim((string)$this->input->post('jabatan', TRUE));
        $nama     = trim((string)$this->input->post('nama_lengkap', TRUE));
        $no_hp    = trim((string)$this->input->post('no_hp', TRUE));
        $urutan   = (int)$this->input->post('urutan');
        if ($urutan <= 0) {
            $urutan = (int)$this->db->where('kabupaten_kota_id', $kab_id)->count_all_results('pd_dmi_pengurus') + 1;
        }

        if ($jabatan === '' || $nama === '') {
            $this->session->set_flashdata('error', 'Jabatan dan Nama Lengkap pengurus wajib diisi.');
            redirect($this->_detail_redirect_url($kab_id, '#tabStruktur'));
            return;
        }

        $existing = ($id > 0) ? $this->Pd_dmi_model->get_pengurus($id) : NULL;
        if ($existing && (int)$existing->kabupaten_kota_id !== $kab_id) {
            show_error('Akses ditolak.', 403);
            return;
        }

        $payload = array(
            'kabupaten_kota_id' => $kab_id,
            'kelompok'          => 'Pengurus',
            'jabatan'           => mb_substr($jabatan, 0, 140),
            'nama_lengkap'      => mb_substr($nama, 0, 150),
            'no_hp'             => $no_hp !== '' ? mb_substr($no_hp, 0, 35) : NULL,
            'urutan'            => $urutan,
            'is_active'         => 1
        );

        if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            $err = '';
            $sv = $this->safe_upload->save_avatar($_FILES['foto'], 'assets/uploads/pd_dmi/foto', ($kab_id === 0 ? 'pg_pw_prov' : ('pg_pd_' . $kab_id)), $err);
            if ($sv === FALSE) {
                $this->session->set_flashdata('error', 'Gagal mengunggah foto pengurus: ' . $err);
                redirect($this->_detail_redirect_url($kab_id, '#tabStruktur'));
                return;
            }
            if ($existing && !empty($existing->foto_path)) {
                $old = FCPATH . ltrim(str_replace('\\', '/', $existing->foto_path), '/');
                if (is_file($old)) @unlink($old);
            }
            $payload['foto_path'] = $sv;
        }

        $this->Pd_dmi_model->save_pengurus($payload, $existing ? (int)$existing->id : NULL);
        $this->audit('pd_dmi_pengurus_simpan', ($kab_id === 0 ? 'PW Prov' : ('Kab #' . $kab_id)) . ': ' . $jabatan . ' - ' . $nama);
        $this->session->set_flashdata('success', 'Data pengurus "' . $nama . '" (' . $jabatan . ') berhasil disimpan.');
        redirect($this->_detail_redirect_url($kab_id, '#tabStruktur'));
    }

    public function pengurus_hapus($id)
    {
        $row = $this->Pd_dmi_model->get_pengurus((int)$id);
        if (!$row) { show_404(); return; }
        $this->_assert_kab_scope($row->kabupaten_kota_id);

        if ($this->input->method(TRUE) === 'POST') {
            $this->Pd_dmi_model->delete_pengurus((int)$id);
            $this->audit('pd_dmi_pengurus_hapus', 'Hapus pengurus #' . (int)$id . ' (' . $row->nama_lengkap . ')');
            $this->session->set_flashdata('success', 'Pengurus "' . $row->nama_lengkap . '" berhasil dihapus.');
        }
        redirect($this->_detail_redirect_url((int)$row->kabupaten_kota_id, '#tabStruktur'));
    }

    // ---------- CRUD Arsip Berkas SK ----------
    public function sk_simpan($kab_id)
    {
        $kab_id = (int)$kab_id;
        $this->_assert_kab_scope($kab_id);
        if ($this->input->method(TRUE) !== 'POST') {
            redirect($this->_detail_redirect_url($kab_id));
            return;
        }

        $nomor_sk       = trim((string)$this->input->post('nomor_sk', TRUE));
        $periode_label  = trim((string)$this->input->post('periode_label', TRUE));
        $tanggal_sk     = trim((string)$this->input->post('tanggal_sk', TRUE));
        $berlaku_sampai = trim((string)$this->input->post('berlaku_sampai', TRUE));
        $keterangan     = trim((string)$this->input->post('keterangan', TRUE));
        $is_current     = $this->input->post('is_current') ? 1 : 0;

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_sk)) $tanggal_sk = NULL;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $berlaku_sampai)) $berlaku_sampai = NULL;

        if ($nomor_sk === '') {
            $this->session->set_flashdata('error', 'Nomor SK wajib diisi.');
            redirect($this->_detail_redirect_url($kab_id, '#tabSk'));
            return;
        }
        if (empty($_FILES['file_sk']['name']) || $_FILES['file_sk']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'Berkas SK (PDF / JPG / PNG) wajib diunggah.');
            redirect($this->_detail_redirect_url($kab_id, '#tabSk'));
            return;
        }

        $err = '';
        $sv = $this->safe_upload->save_document($_FILES['file_sk'], 'assets/uploads/pd_dmi', ($kab_id === 0 ? 'arsip_sk_prov' : ('arsip_sk_' . $kab_id)), $err);
        if ($sv === FALSE) {
            $this->session->set_flashdata('error', 'Gagal mengunggah berkas SK: ' . $err);
            redirect($this->_detail_redirect_url($kab_id, '#tabSk'));
            return;
        }

        $this->Pd_dmi_model->add_sk(array(
            'kabupaten_kota_id' => $kab_id,
            'periode_label'     => $periode_label !== '' ? mb_substr($periode_label, 0, 40) : NULL,
            'nomor_sk'          => mb_substr($nomor_sk, 0, 140),
            'tanggal_sk'        => $tanggal_sk,
            'berlaku_sampai'    => $berlaku_sampai,
            'file_path'         => $sv,
            'nama_file'         => basename((string)$_FILES['file_sk']['name']),
            'keterangan'        => $keterangan !== '' ? mb_substr($keterangan, 0, 255) : NULL,
            'is_current'        => $is_current,
            'uploaded_by'       => (int)$this->current_user->id
        ));

        if ($is_current) {
            $upd = array('sk_file_path' => $sv, 'nomor_sk' => mb_substr($nomor_sk, 0, 140));
            if ($periode_label !== '') $upd['periode_label'] = mb_substr($periode_label, 0, 40);
            if ($tanggal_sk) $upd['tanggal_sk'] = $tanggal_sk;
            if ($berlaku_sampai) $upd['berlaku_sampai'] = $berlaku_sampai;
            $this->Pd_dmi_model->save_profil($kab_id, $upd, (int)$this->current_user->id);
        }

        $this->audit('pd_dmi_sk_unggah', 'Unggah arsip SK ' . ($kab_id === 0 ? 'PW Prov' : ('Kab #' . $kab_id)) . ': ' . $nomor_sk);
        $this->session->set_flashdata('success', 'Arsip berkas SK "' . $nomor_sk . '" berhasil diunggah.');
        redirect($this->_detail_redirect_url($kab_id, '#tabSk'));
    }

    public function sk_hapus($id)
    {
        $row = $this->Pd_dmi_model->get_sk((int)$id);
        if (!$row) { show_404(); return; }
        $this->_assert_kab_scope($row->kabupaten_kota_id);

        if ($this->input->method(TRUE) === 'POST') {
            $this->Pd_dmi_model->delete_sk((int)$id);
            $this->audit('pd_dmi_sk_hapus', 'Hapus arsip SK #' . (int)$id . ' (' . $row->nomor_sk . ')');
            $this->session->set_flashdata('success', 'Arsip SK "' . $row->nomor_sk . '" berhasil dihapus.');
        }
        redirect($this->_detail_redirect_url((int)$row->kabupaten_kota_id, '#tabSk'));
    }

    public function sk_unduh($id)
    {
        $row = $this->Pd_dmi_model->get_sk((int)$id);
        if (!$row) { show_404(); return; }
        $this->_assert_kab_scope($row->kabupaten_kota_id);
        $this->_stream_sk_file($row->file_path, $row->nama_file ?: basename($row->file_path));
    }

    public function sk_utama($kab_id)
    {
        $kab_id = (int)$kab_id;
        $this->_assert_kab_scope($kab_id);
        $profil = $this->db->get_where('pd_dmi', array('kabupaten_kota_id' => $kab_id))->row();
        if (!$profil || empty($profil->sk_file_path)) {
            show_404();
            return;
        }
        $this->_stream_sk_file($profil->sk_file_path, basename($profil->sk_file_path));
    }

    private function _stream_sk_file($rel_path, $download_name)
    {
        $full = FCPATH . ltrim(str_replace('\\', '/', (string)$rel_path), '/');
        if (!is_file($full)) {
            show_404();
            return;
        }
        $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
        $mime_map = array(
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'webp' => 'image/webp'
        );
        $mime = isset($mime_map[$ext]) ? $mime_map[$ext] : 'application/octet-stream';
        $disp = in_array($ext, array('pdf', 'jpg', 'jpeg', 'png', 'webp'), TRUE) ? 'inline' : 'attachment';
        header('Content-Type: ' . $mime);
        header('Content-Disposition: ' . $disp . '; filename="' . str_replace('"', '', basename($download_name)) . '"');
        header('Content-Length: ' . filesize($full));
        header('X-Content-Type-Options: nosniff');
        readfile($full);
        exit;
    }

    // ---------- CRUD Daftar PC DMI Kecamatan ----------
    public function pc_simpan($kab_id)
    {
        $this->_require_pc_kecamatan();
        $kab_id = (int)$kab_id;
        $this->_assert_kab_scope($kab_id);
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/pd-dmi/detail/' . $kab_id);
            return;
        }

        $id       = (int)$this->input->post('id');
        $kec_id   = (int)$this->input->post('kecamatan_id') ?: NULL;
        $nama_kec = trim((string)$this->input->post('nama_kecamatan', TRUE));
        if ($kec_id && $nama_kec === '') {
            $krow = $this->Wilayah_model->get_kecamatan($kec_id);
            if ($krow) $nama_kec = $krow->nama;
        }
        $nama_ketua = trim((string)$this->input->post('nama_ketua', TRUE));
        $no_hp      = trim((string)$this->input->post('no_hp', TRUE));
        $nomor_sk   = trim((string)$this->input->post('nomor_sk', TRUE));
        $periode    = trim((string)$this->input->post('periode_label', TRUE));
        $status_akt = trim((string)$this->input->post('status_aktif', TRUE));
        $alamat     = trim((string)$this->input->post('alamat', TRUE));
        if (!in_array($status_akt, array('aktif', 'segera_habis', 'kedaluwarsa', 'belum_lengkap'), TRUE)) {
            $status_akt = 'aktif';
        }

        if ($nama_kec === '' || $nama_ketua === '') {
            $this->session->set_flashdata('error', 'Nama Kecamatan dan Ketua PC DMI wajib diisi.');
            redirect('admin/pd-dmi/detail/' . $kab_id . '#tabPc');
            return;
        }

        $existing = ($id > 0) ? $this->Pd_dmi_model->get_pc($id) : NULL;
        if ($existing && (int)$existing->kabupaten_kota_id !== $kab_id) {
            show_error('Akses ditolak.', 403);
            return;
        }

        $this->Pd_dmi_model->save_pc(array(
            'kabupaten_kota_id' => $kab_id,
            'kecamatan_id'      => $kec_id,
            'nama_kecamatan'    => mb_substr($nama_kec, 0, 120),
            'nama_ketua'        => mb_substr($nama_ketua, 0, 150),
            'no_hp'             => $no_hp !== '' ? mb_substr($no_hp, 0, 35) : NULL,
            'nomor_sk'          => $nomor_sk !== '' ? mb_substr($nomor_sk, 0, 140) : NULL,
            'periode_label'     => $periode !== '' ? mb_substr($periode, 0, 40) : NULL,
            'status_aktif'      => $status_akt,
            'alamat'            => $alamat !== '' ? mb_substr($alamat, 0, 255) : NULL
        ), $existing ? (int)$existing->id : NULL);

        $this->audit('pd_dmi_pc_simpan', 'PC DMI Kec. ' . $nama_kec . ' (Kab #' . $kab_id . ')');
        $this->session->set_flashdata('success', 'Data PC DMI Kecamatan ' . $nama_kec . ' berhasil disimpan.');
        redirect('admin/pd-dmi/detail/' . $kab_id . '#tabPc');
    }

    public function pc_hapus($id)
    {
        $this->_require_pc_kecamatan();
        $row = $this->Pd_dmi_model->get_pc((int)$id);
        if (!$row) { show_404(); return; }
        $this->_assert_kab_scope($row->kabupaten_kota_id);

        if ($this->input->method(TRUE) === 'POST') {
            $this->Pd_dmi_model->delete_pc((int)$id);
            $this->audit('pd_dmi_pc_hapus', 'Hapus PC DMI #' . (int)$id . ' (' . $row->nama_kecamatan . ')');
            $this->session->set_flashdata('success', 'Data PC DMI Kecamatan ' . $row->nama_kecamatan . ' berhasil dihapus.');
        }
        redirect('admin/pd-dmi/detail/' . (int)$row->kabupaten_kota_id . '#tabPc');
    }

    /**
     * Quick Toggle ON/OFF Daftar & Akses PC DMI Kecamatan langsung dari halaman detail PD DMI Kab/Kota (Khusus Dewaman)
     */
    public function pc_toggle($kab_id)
    {
        $this->require_dewaman();
        $kab_id = (int)$kab_id;
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/pd-dmi/detail/' . $kab_id);
            return;
        }
        $target_role = trim((string)$this->input->post('target_role', TRUE));
        if (!in_array($target_role, array('admin_kabkota', 'super_admin'), TRUE)) {
            $target_role = 'admin_kabkota';
        }
        $enable = ((int)$this->input->post('enabled') === 1) ? 1 : 0;

        $this->Feature_model->set_single_setting($target_role, 'pd_dmi_pc_kecamatan', $enable, (int)$this->current_user->id);
        $this->Feature_model->set_single_setting($target_role, 'card_pdd_pc', $enable, (int)$this->current_user->id);

        $role_lbl = ($target_role === 'admin_kabkota') ? 'Admin Kab/Kota (PD DMI)' : 'Admin Prov. (PW DMI)';
        $this->audit('dewaman_pc_toggle', 'Dewaman ' . ($enable ? 'mengaktifkan' : 'menonaktifkan') . ' Daftar & Akses PC DMI Kecamatan untuk ' . $role_lbl);
        $this->session->set_flashdata('success', 'Daftar & Akses PC DMI Kecamatan untuk ' . $role_lbl . ' berhasil ' . ($enable ? 'DIAKTIFKAN (ON)' : 'DINONAKTIFKAN (OFF)') . '.');
        redirect('admin/pd-dmi/detail/' . $kab_id . '#tabSk');
    }

    /**
     * Quick Toggle ON/OFF fitur "Hubungi via WhatsApp" di halaman publik PW/PD DMI (Khusus Dewaman)
     */
    public function wa_toggle($kab_id = 0)
    {
        $this->require_dewaman();
        $kab_id = (int)$kab_id;
        if ($this->input->method(TRUE) !== 'POST') {
            redirect($this->_detail_redirect_url($kab_id));
            return;
        }
        $enable = ((int)$this->input->post('enabled') === 1) ? 1 : 0;
        $this->Feature_model->set_single_setting('public', 'public_pd_whatsapp', $enable, (int)$this->current_user->id);

        $this->audit('dewaman_pub_wa_toggle', 'Dewaman ' . ($enable ? 'mengaktifkan' : 'menonaktifkan') . ' tombol Hubungi via WhatsApp di Portal Publik (PW & PD DMI)');
        $this->session->set_flashdata('success', 'Fitur "Hubungi via WhatsApp" di Portal Publik (PW & PD DMI) berhasil ' . ($enable ? 'DIAKTIFKAN (ON)' : 'DINONAKTIFKAN (OFF)') . '.');
        $back = trim((string)$this->input->post('redirect_to', TRUE));
        if ($back === 'index') {
            redirect('admin/pd-dmi');
            return;
        }
        redirect($this->_detail_redirect_url($kab_id));
    }

    // ---------- Export Excel & PDF (Terkontrol Dewaman) ----------
    public function export_excel()
    {
        $this->require_roles('super_admin');
        $this->require_feature('pd_dmi_export_excel');
        $this->load->library('Xlsx_exporter');

        $rows = $this->Pd_dmi_model->get_all_with_summary(array(
            'q'         => trim((string)$this->input->get('q', TRUE)),
            'status_sk' => trim((string)$this->input->get('status_sk', TRUE))
        ));
        $st_labels = Pd_dmi_model::status_sk_options();
        $headers = array(
            'No', 'Wilayah (Kab/Kota)', 'Ketua PD DMI', 'HP/WA Ketua', 'Sekretaris', 'HP/WA Sekretaris',
            'Periode', 'Nomor SK', 'Berlaku Sampai', 'Status SK', 'Jumlah Pengurus', 'Masjid Binaan', 'Mushalla Binaan', 'Akun Admin PD', 'Alamat Sekretariat'
        );
        $sheet = array();
        foreach ($rows as $i => $r) {
            $sheet[] = array(
                $i + 1,
                $r->kabupaten_nama,
                $r->nama_ketua ?: '-',
                $r->hp_ketua ?: '-',
                $r->nama_sekretaris ?: '-',
                $r->hp_sekretaris ?: '-',
                $r->periode_text ?: '-',
                $r->nomor_sk ?: '-',
                $r->berlaku_sampai ?: '-',
                isset($st_labels[$r->sk_status]) ? $st_labels[$r->sk_status] : $r->sk_status,
                (int)$r->total_pengurus,
                (int)$r->total_masjid,
                (int)$r->total_mushalla,
                (int)$r->total_admin_pd > 0 ? ('Ada (' . $r->admin_usernames . ')') : 'Belum Ada',
                $r->alamat_sekretariat ?: '-'
            );
        }

        $this->audit('pd_dmi_export_excel', 'Export Excel PD DMI Kab/Kota (' . count($sheet) . ' daerah)');
        $this->xlsx_exporter->download(
            'Daftar-PD-DMI-KabKota-Kalteng-' . date('Ymd-His') . '.xlsx',
            'DAFTAR PD DMI KABUPATEN / KOTA SE-KALIMANTAN TENGAH',
            'PW DMI Prov Kalteng | Diekspor ' . format_tanggal_indo(date('Y-m-d H:i:s'), TRUE),
            $headers,
            $sheet
        );
    }

    public function export_pdf()
    {
        $this->require_roles('super_admin');
        $this->require_feature('pd_dmi_export_pdf');
        $this->load->library('Pdf_generator');

        $rows = $this->Pd_dmi_model->get_all_with_summary(array(
            'q'         => trim((string)$this->input->get('q', TRUE)),
            'status_sk' => trim((string)$this->input->get('status_sk', TRUE))
        ));
        $kpi = $this->Pd_dmi_model->get_kpi_summary();

        $this->audit('pd_dmi_export_pdf', 'Export PDF PD DMI Kab/Kota (' . count($rows) . ' daerah)');
        $html = $this->load->view('pdf/pd_dmi_rekap', array(
            'rows'       => $rows,
            'kpi'        => $kpi,
            'logo_dmi'   => image_to_base64('assets/img/logo-dmi-kalteng.png'),
            'printed_at' => date('Y-m-d H:i:s')
        ), TRUE);

        $this->pdf_generator->stream($html, 'Rekap-PD-DMI-KabKota-Kalteng-' . date('Ymd-His') . '.pdf', 'A4', 'landscape');
    }
}
