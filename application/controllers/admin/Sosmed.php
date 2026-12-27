<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Manajemen Tautan Media Sosial Resmi — Tersedia untuk SEMUA ROLE:
 * - Dewaman / Admin Prov. (PW DMI): Kelola Sosmed PW DMI Prov Kalteng (+ opsional PD DMI / Masjid)
 * - Admin Kab/Kota (PD DMI): Kelola Sosmed PD DMI Kab/Kota sendiri (tampil di halaman Struktur Organisasi)
 * - Admin Masjid (DKM/Takmir): Kelola Sosmed Masjid/Mushalla sendiri (tampil di halaman Profil Masjid publik)
 */
class Sosmed extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $this->require_feature('sosmed');
        $this->load->model('Sosmed_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Rumah_ibadah_model');
    }

    private function _assert_sosmed_owner($row)
    {
        if (!$row) { show_404(); exit; }
        $role = $this->current_user->role_slug;
        if (is_prov_admin($role)) return;

        if ($role === 'admin_kabkota') {
            if ($row->scope_type !== 'kabkota' || (int)$row->kabupaten_kota_id !== (int)$this->current_user->kabupaten_kota_id) {
                show_error('Akses Ditolak (403). Anda hanya dapat mengelola media sosial milik PD DMI wilayah Anda.', 403);
                exit;
            }
            return;
        }

        if ($role === 'admin_masjid') {
            if ($row->scope_type !== 'masjid' || (int)$row->rumah_ibadah_id !== (int)$this->current_user->rumah_ibadah_id) {
                show_error('Akses Ditolak (403). Anda hanya dapat mengelola media sosial milik Masjid/Mushalla Anda.', 403);
                exit;
            }
        }
    }

    public function index()
    {
        $role    = $this->current_user->role_slug;
        $is_prov = is_prov_admin($role);
        $scope   = $this->get_scope();

        $filters = array(
            'scope_type' => $is_prov ? trim((string)$this->input->get('scope_type', TRUE)) : '',
            'platform'   => trim((string)$this->input->get('platform', TRUE))
        );

        $items = $this->Sosmed_model->list_admin($scope, $filters);

        $this->render_admin('admin/sosmed/index', array(
            'active_menu' => 'sosmed',
            'page_title'  => ui_text('sosmed_title', 'Media Sosial Resmi'),
            'items'       => $items,
            'filters'     => $filters,
            'platforms'   => Sosmed_model::platform_options(),
            'kabupatens'  => $is_prov ? $this->Wilayah_model->get_all_kabupaten() : array(),
            'masjids'     => $is_prov ? $this->Rumah_ibadah_model->get_dropdown_list() : array()
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/sosmed');
            return;
        }

        $role    = $this->current_user->role_slug;
        $is_prov = is_prov_admin($role);
        $id      = (int)$this->input->post('id');
        $existing = ($id > 0) ? $this->Sosmed_model->get_by_id($id) : NULL;
        if ($existing) {
            $this->_assert_sosmed_owner($existing);
        }

        $platform  = trim((string)$this->input->post('platform', TRUE));
        $all_plat  = array_keys(Sosmed_model::platform_options());
        if (!in_array($platform, $all_plat, TRUE)) {
            $platform = 'Lainnya';
        }
        $nama_akun = trim((string)$this->input->post('nama_akun', TRUE));
        $raw_url   = trim((string)$this->input->post('url', TRUE));
        $urutan    = max(1, (int)$this->input->post('urutan') ?: 10);
        $is_active = $this->input->post('is_active') ? 1 : 0;

        // Normalisasi nomor WhatsApp -> https://wa.me/62...
        if ($platform === 'WhatsApp' && preg_match('/^[0-9+\-\s()]{8,22}$/', $raw_url)) {
            $digits = preg_replace('/\D+/', '', $raw_url);
            if (strpos($digits, '0') === 0) $digits = '62' . substr($digits, 1);
            $raw_url = 'https://wa.me/' . $digits;
        } elseif ($raw_url !== '' && !preg_match('/^https?:\/\//i', $raw_url)) {
            $raw_url = 'https://' . ltrim($raw_url, '/');
        }

        if ($nama_akun === '') {
            $this->session->set_flashdata('error', 'Nama akun / label media sosial wajib diisi.');
            redirect('admin/sosmed');
            return;
        }
        if (!filter_var($raw_url, FILTER_VALIDATE_URL) || !preg_match('/^https?:\/\//i', $raw_url)) {
            $this->session->set_flashdata('error', 'Tautan URL media sosial tidak valid. Pastikan diawali https:// atau nomor WhatsApp yang benar.');
            redirect('admin/sosmed');
            return;
        }

        if ($role === 'admin_masjid') {
            $scope_type = 'masjid';
            $kab_id     = (int)$this->current_user->kabupaten_kota_id ?: NULL;
            $masjid_id  = (int)$this->current_user->rumah_ibadah_id;
            if ($masjid_id <= 0) {
                $this->session->set_flashdata('error', 'Akun Anda belum terhubung dengan data Masjid/Mushalla.');
                redirect('admin/sosmed');
                return;
            }
        } elseif ($role === 'admin_kabkota') {
            $scope_type = 'kabkota';
            $kab_id     = (int)$this->current_user->kabupaten_kota_id;
            $masjid_id  = NULL;
        } else {
            $scope_type = trim((string)$this->input->post('scope_type', TRUE));
            if (!in_array($scope_type, array('provinsi', 'kabkota', 'masjid'), TRUE)) {
                $scope_type = 'provinsi';
            }
            $kab_id    = ($scope_type === 'kabkota') ? ((int)$this->input->post('kabupaten_kota_id') ?: NULL) : NULL;
            $masjid_id = ($scope_type === 'masjid') ? ((int)$this->input->post('rumah_ibadah_id') ?: NULL) : NULL;
            if ($scope_type === 'kabkota' && !$kab_id) {
                $this->session->set_flashdata('error', 'Pilih Kabupaten/Kota untuk media sosial tingkat PD DMI.');
                redirect('admin/sosmed');
                return;
            }
            if ($scope_type === 'masjid' && !$masjid_id) {
                $this->session->set_flashdata('error', 'Pilih Masjid/Mushalla tujuan.');
                redirect('admin/sosmed');
                return;
            }
        }

        $payload = array(
            'scope_type'        => $scope_type,
            'kabupaten_kota_id' => $kab_id,
            'rumah_ibadah_id'   => $masjid_id,
            'platform'          => $platform,
            'nama_akun'         => mb_substr($nama_akun, 0, 120),
            'url'               => mb_substr($raw_url, 0, 400),
            'urutan'            => $urutan,
            'is_active'         => $is_active
        );
        if (!$existing) {
            $payload['created_by'] = (int)$this->current_user->id;
        }

        $this->Sosmed_model->save($payload, $existing ? (int)$existing->id : NULL);
        $this->audit('sosmed_simpan', 'Simpan sosmed [' . $scope_type . '] ' . $platform . ': ' . $nama_akun);
        $this->session->set_flashdata('success', 'Media sosial "' . $platform . ' — ' . $nama_akun . '" berhasil disimpan.');
        redirect('admin/sosmed');
    }

    public function hapus($id)
    {
        $row = $this->Sosmed_model->get_by_id((int)$id);
        $this->_assert_sosmed_owner($row);

        if ($this->input->method(TRUE) === 'POST') {
            $this->Sosmed_model->delete((int)$id);
            $this->audit('sosmed_hapus', 'Hapus sosmed #' . (int)$id . ' (' . $row->platform . ' - ' . $row->nama_akun . ')');
            $this->session->set_flashdata('success', 'Tautan media sosial berhasil dihapus.');
        }
        redirect('admin/sosmed');
    }
}
