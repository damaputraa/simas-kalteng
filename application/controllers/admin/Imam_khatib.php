<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Jadwal Imam & Khatib Jumat Otomatis (dengan Pengingat WhatsApp) + Bursa Pengganti antar-Masjid se-Kab/Kota
 */
class Imam_khatib extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $this->require_feature('imam_khatib');
        $this->load->model('Takmir_ops_model');
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Sdm_model');
        $this->load->model('Wilayah_model');
    }

    public function index()
    {
        $scope  = $this->get_scope();
        $role   = $this->current_user->role_slug;
        $is_msj = ($role === 'admin_masjid');
        $is_kab = ($role === 'admin_kabkota');

        $tab = trim((string)$this->input->get('tab', TRUE));
        if (!in_array($tab, array('jadwal', 'bursa'), TRUE)) $tab = 'jadwal';

        $can_bursa = feature_enabled('bursa_khatib', $role);
        if ($tab === 'bursa' && !$can_bursa) $tab = 'jadwal';

        $filter_mid = $is_msj ? (int)$this->current_user->rumah_ibadah_id : (int)$this->input->get('rumah_ibadah_id');
        $filter_st  = trim((string)$this->input->get('status', TRUE));

        $items = $this->Takmir_ops_model->list_imam_khatib($scope, array(
            'rumah_ibadah_id' => $filter_mid,
            'status'          => $filter_st
        ));

        // Bursa otomatis terkunci pada kabupaten/kota user untuk Admin Masjid & PD DMI Kab/Kota
        $bursa_kab_id = ($is_msj || $is_kab)
            ? (int)$this->current_user->kabupaten_kota_id
            : (int)$this->input->get('kabupaten_kota_id');
        $bursa_items = $can_bursa ? $this->Takmir_ops_model->list_bursa($bursa_kab_id, array(
            'status_siap' => trim((string)$this->input->get('status_siap', TRUE))
        )) : array();

        // Hitung hari Jumat berikutnya untuk default form
        $next_fri = (date('N') == 5) ? date('Y-m-d') : date('Y-m-d', strtotime('next Friday'));

        $sdm_list = $is_msj ? $this->Sdm_model->list_by_scope($scope) : array();
        $masjids  = !$is_msj ? $this->Rumah_ibadah_model->get_dropdown_list($scope) : array();
        $butuh_cnt = 0;
        foreach ($items as $it) {
            if ($it->status_konfirmasi === 'butuh_pengganti') $butuh_cnt++;
        }

        $this->render_admin('admin/imam_khatib/index', array(
            'active_menu'  => 'imam_khatib',
            'page_title'   => 'Jadwal Imam & Khatib Jumat + Bursa Pengganti',
            'tab'          => $tab,
            'items'        => $items,
            'bursa_items'  => $bursa_items,
            'can_bursa'    => $can_bursa,
            'butuh_cnt'    => $butuh_cnt,
            'next_fri'     => $next_fri,
            'sdm_list'     => $sdm_list,
            'masjids'      => $masjids,
            'kabupatens'   => $this->Wilayah_model->get_all_kabupaten(),
            'bursa_kab_id' => $bursa_kab_id,
            'filter_mid'   => $filter_mid,
            'filter_st'    => $filter_st
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/imam-khatib'); return; }
        $role = $this->current_user->role_slug;
        $id   = (int)$this->input->post('id');
        $mid  = ($role === 'admin_masjid') ? (int)$this->current_user->rumah_ibadah_id : (int)$this->input->post('rumah_ibadah_id');

        $masjid = $this->Rumah_ibadah_model->get_detail($mid, FALSE);
        if (!$masjid) {
            $this->session->set_flashdata('error', 'Masjid / Mushalla wajib dipilih.');
            redirect('admin/imam-khatib');
            return;
        }
        $this->assert_record_in_scope($masjid, FALSE);

        $tgl    = trim((string)$this->input->post('tanggal_jumat', TRUE));
        $khatib = trim((string)$this->input->post('nama_khatib', TRUE));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl) || $khatib === '') {
            $this->session->set_flashdata('error', 'Tanggal Jumat dan Nama Khatib wajib diisi.');
            redirect('admin/imam-khatib');
            return;
        }

        $st = trim((string)$this->input->post('status_konfirmasi', TRUE));
        if (!in_array($st, array('terjadwal', 'terkonfirmasi', 'butuh_pengganti', 'digantikan'), TRUE)) $st = 'terjadwal';

        $payload = array(
            'rumah_ibadah_id'   => $mid,
            'tanggal_jumat'     => $tgl,
            'nama_khatib'       => mb_substr($khatib, 0, 150),
            'hp_khatib'         => trim((string)$this->input->post('hp_khatib', TRUE)) ?: NULL,
            'nama_imam'         => trim((string)$this->input->post('nama_imam', TRUE)) ?: NULL,
            'hp_imam'           => trim((string)$this->input->post('hp_imam', TRUE)) ?: NULL,
            'nama_muadzin'      => trim((string)$this->input->post('nama_muadzin', TRUE)) ?: NULL,
            'hp_muadzin'        => trim((string)$this->input->post('hp_muadzin', TRUE)) ?: NULL,
            'tema_khutbah'      => trim((string)$this->input->post('tema_khutbah', TRUE)) ?: NULL,
            'status_konfirmasi' => $st,
            'catatan'           => trim((string)$this->input->post('catatan', TRUE)) ?: NULL
        );
        if ($id <= 0) $payload['created_by'] = (int)$this->current_user->id;
        else {
            $ex = $this->Takmir_ops_model->get_imam_khatib($id);
            $this->assert_record_in_scope($ex, TRUE);
        }

        $this->Takmir_ops_model->save_imam_khatib($payload, $id > 0 ? $id : NULL);
        $this->audit('imam_khatib_simpan', 'Jadwal Jumat ' . $tgl . ' (' . $masjid->nama . '): ' . $khatib);
        $this->session->set_flashdata('success', 'Jadwal Imam & Khatib Jumat berhasil disimpan.');
        redirect('admin/imam-khatib');
    }

    public function status($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/imam-khatib'); return; }
        $row = $this->Takmir_ops_model->get_imam_khatib((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $st = trim((string)$this->input->post('status_konfirmasi', TRUE));
        if (in_array($st, array('terjadwal', 'terkonfirmasi', 'butuh_pengganti', 'digantikan'), TRUE)) {
            $this->Takmir_ops_model->save_imam_khatib(array('status_konfirmasi' => $st), (int)$id);
            $this->session->set_flashdata('success', ($st === 'butuh_pengganti')
                ? 'Status diubah menjadi Butuh Pengganti! Silakan buka tab Bursa Pengganti untuk menghubungi khatib/imam siap isi di wilayah Anda.'
                : 'Status jadwal berhasil diperbarui.');
        }
        redirect(($st === 'butuh_pengganti' && feature_enabled('bursa_khatib', $this->current_user->role_slug)) ? 'admin/imam-khatib?tab=bursa' : 'admin/imam-khatib');
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/imam-khatib'); return; }
        $row = $this->Takmir_ops_model->get_imam_khatib((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $this->Takmir_ops_model->delete_imam_khatib((int)$id);
        $this->session->set_flashdata('success', 'Jadwal Imam & Khatib berhasil dihapus.');
        redirect('admin/imam-khatib');
    }

    public function bursa_simpan()
    {
        $this->require_feature('bursa_khatib');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/imam-khatib?tab=bursa'); return; }
        $role = $this->current_user->role_slug;
        $kab_id = in_array($role, array('admin_masjid', 'admin_kabkota'), TRUE)
            ? (int)$this->current_user->kabupaten_kota_id
            : (int)$this->input->post('kabupaten_kota_id');

        $nama = trim((string)$this->input->post('nama_lengkap', TRUE));
        $hp   = trim((string)$this->input->post('no_hp', TRUE));
        if ($kab_id <= 0 || $nama === '' || $hp === '') {
            $this->session->set_flashdata('error', 'Wilayah Kab/Kota, Nama Lengkap, dan No. WhatsApp wajib diisi.');
            redirect('admin/imam-khatib?tab=bursa');
            return;
        }

        $peran = trim((string)$this->input->post('peran', TRUE));
        if (!in_array($peran, array('Khatib', 'Imam', 'Imam & Khatib'), TRUE)) $peran = 'Imam & Khatib';
        $st = trim((string)$this->input->post('status_siap', TRUE));
        if (!in_array($st, array('siap', 'terjadwal', 'nonaktif'), TRUE)) $st = 'siap';

        $this->Takmir_ops_model->save_bursa(array(
            'kabupaten_kota_id' => $kab_id,
            'rumah_ibadah_id'   => ($role === 'admin_masjid') ? (int)$this->current_user->rumah_ibadah_id : ((int)$this->input->post('rumah_ibadah_id') ?: NULL),
            'nama_lengkap'      => mb_substr($nama, 0, 150),
            'peran'             => $peran,
            'no_hp'             => mb_substr($hp, 0, 35),
            'wilayah_jangkauan' => trim((string)$this->input->post('wilayah_jangkauan', TRUE)) ?: NULL,
            'spesialisasi'      => trim((string)$this->input->post('spesialisasi', TRUE)) ?: NULL,
            'status_siap'       => $st,
            'catatan'           => trim((string)$this->input->post('catatan', TRUE)) ?: NULL,
            'created_by'        => (int)$this->current_user->id
        ));
        $this->audit('bursa_khatib_tambah', 'Tambah Bursa Imam/Khatib: ' . $nama . ' (Kab #' . $kab_id . ')');
        $this->session->set_flashdata('success', 'Data "' . $nama . '" berhasil ditambahkan ke Bursa Imam & Khatib Pengganti.');
        redirect('admin/imam-khatib?tab=bursa');
    }

    public function bursa_status($id)
    {
        $this->require_feature('bursa_khatib');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/imam-khatib?tab=bursa'); return; }
        $row = $this->Takmir_ops_model->get_bursa((int)$id);
        if (!$row) { show_404(); return; }
        if ($this->current_user->role_slug === 'admin_kabkota' && (int)$row->kabupaten_kota_id !== (int)$this->current_user->kabupaten_kota_id) show_error('Akses ditolak.', 403);
        if ($this->current_user->role_slug === 'admin_masjid' && (int)$row->created_by !== (int)$this->current_user->id && (int)$row->rumah_ibadah_id !== (int)$this->current_user->rumah_ibadah_id) show_error('Akses ditolak.', 403);

        $next = ($row->status_siap === 'siap') ? 'terjadwal' : 'siap';
        $this->Takmir_ops_model->save_bursa(array('status_siap' => $next), (int)$id);
        $this->session->set_flashdata('success', 'Status ketersediaan berhasil diubah menjadi ' . ($next === 'siap' ? 'Siap Mengisi' : 'Sudah Terjadwal') . '.');
        redirect('admin/imam-khatib?tab=bursa');
    }

    public function bursa_hapus($id)
    {
        $this->require_feature('bursa_khatib');
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/imam-khatib?tab=bursa'); return; }
        $row = $this->Takmir_ops_model->get_bursa((int)$id);
        if (!$row) { show_404(); return; }
        if ($this->current_user->role_slug === 'admin_kabkota' && (int)$row->kabupaten_kota_id !== (int)$this->current_user->kabupaten_kota_id) show_error('Akses ditolak.', 403);
        if ($this->current_user->role_slug === 'admin_masjid' && (int)$row->created_by !== (int)$this->current_user->id && (int)$row->rumah_ibadah_id !== (int)$this->current_user->rumah_ibadah_id) show_error('Akses ditolak.', 403);

        $this->Takmir_ops_model->delete_bursa((int)$id);
        $this->session->set_flashdata('success', 'Personel berhasil dihapus dari Bursa Pengganti.');
        redirect('admin/imam-khatib?tab=bursa');
    }
}
