<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Jadwal Kegiatan, Khutbah Jumat, Kajian & Layanan Sosial Masjid — Super Admin & Admin Masjid ONLY
 */
class Kegiatan extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_masjid'));
        $this->load->model('Kegiatan_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope = $this->get_scope();
        $mid = ($this->current_user->role_slug === 'admin_masjid')
            ? (int)$this->current_user->rumah_ibadah_id
            : (int)$this->input->get('rumah_ibadah_id');

        $this->render_admin('admin/kegiatan/index', array(
            'active_menu' => 'kegiatan',
            'page_title'  => 'Jadwal Kegiatan & Khutbah Masjid',
            'items'       => $this->Kegiatan_model->list_by_scope($scope, array('rumah_ibadah_id' => $mid)),
            'masjids'     => $this->Rumah_ibadah_model->get_dropdown_list($scope),
            'categories'  => Kegiatan_model::kategori_options(),
            'filter_mid'  => $mid
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/kegiatan'); return; }
        $id  = (int)$this->input->post('id');
        $mid = ($this->current_user->role_slug === 'admin_masjid')
            ? (int)$this->current_user->rumah_ibadah_id
            : (int)$this->input->post('rumah_ibadah_id');

        if ($id > 0) {
            $existing = $this->Kegiatan_model->get_by_id($id);
            $this->assert_record_in_scope($existing, TRUE);
            $mid = (int)$existing->rumah_ibadah_id;
        }

        $judul    = trim((string)$this->input->post('judul', TRUE));
        $kategori = trim((string)$this->input->post('kategori', TRUE));
        $tanggal  = trim((string)$this->input->post('tanggal', TRUE));

        if ($mid <= 0 || mb_strlen($judul) < 4 || !in_array($kategori, Kegiatan_model::kategori_options(), TRUE) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $this->session->set_flashdata('error', 'Masjid, judul, kategori, dan tanggal kegiatan wajib diisi dengan benar.');
            redirect('admin/kegiatan');
            return;
        }

        $payload = array(
            'rumah_ibadah_id' => $mid,
            'judul'           => mb_substr($judul, 0, 180),
            'kategori'        => $kategori,
            'tanggal'         => $tanggal,
            'waktu'           => trim((string)$this->input->post('waktu', TRUE)) ?: NULL,
            'penceramah'      => trim((string)$this->input->post('penceramah', TRUE)) ?: NULL,
            'lokasi'          => trim((string)$this->input->post('lokasi', TRUE)) ?: NULL,
            'keterangan'      => trim((string)$this->input->post('keterangan', TRUE)) ?: NULL,
            'is_published'    => $this->input->post('is_published') ? 1 : 0
        );
        if ($id <= 0) $payload['created_by'] = (int)$this->current_user->id;

        $this->Kegiatan_model->save($payload, $id ?: NULL);
        $this->audit($id ? 'kegiatan_edit' : 'kegiatan_tambah', $judul . ' Masjid #' . $mid);
        $this->session->set_flashdata('success', 'Jadwal kegiatan berhasil disimpan.');
        redirect('admin/kegiatan');
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/kegiatan'); return; }
        $row = $this->Kegiatan_model->get_by_id((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $this->Kegiatan_model->delete((int)$id);
        $this->audit('kegiatan_hapus', 'Hapus kegiatan #' . (int)$id . ' (' . $row->judul . ')');
        $this->session->set_flashdata('success', 'Jadwal kegiatan berhasil dihapus.');
        redirect('admin/kegiatan');
    }
}
