<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pengumuman Web (Broadcast PW DMI Prov Kalteng & PD DMI Kab/Kota ke Admin Kab/Kota + Admin Masjid)
 */
class Pengumuman extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_feature('pengumuman');
        $this->load->model('Pengumuman_model');
        $this->load->model('Wilayah_model');
    }

    public function index()
    {
        $items = $this->Pengumuman_model->get_for_user($this->current_user, 80);
        // Tandai otomatis sebagai terbaca bila dibuka dari tombol baca atau tampilkan status
        $this->render_admin('admin/pengumuman/index', array(
            'active_menu' => 'pengumuman',
            'page_title'  => 'Pengumuman & Edaran Resmi',
            'items'       => $items,
            'kabupatens'  => $this->Wilayah_model->get_all_kabupaten($this->get_scope()),
            'can_publish' => in_array($this->current_user->role_slug, array('dewaman', 'super_admin', 'admin_kabkota'), TRUE)
        ));
    }

    public function simpan()
    {
        $this->require_roles(array('super_admin', 'admin_kabkota'));
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/pengumuman'); return; }

        $judul     = trim((string)$this->input->post('judul', TRUE));
        $isi       = trim((string)$this->input->post('isi', TRUE));
        $prioritas = $this->input->post('prioritas', TRUE);
        if (!in_array($prioritas, array('normal', 'penting', 'darurat'), TRUE)) $prioritas = 'normal';

        if (mb_strlen($judul) < 5 || mb_strlen($isi) < 10) {
            $this->session->set_flashdata('error', 'Judul (min. 5 karakter) dan Isi Pengumuman (min. 10 karakter) wajib diisi.');
            redirect('admin/pengumuman');
            return;
        }

        if ($this->current_user->role_slug === 'admin_kabkota') {
            // PD DMI Kab/Kota hanya dapat mengirim pengumuman ke Admin Masjid di wilayah Kab/Kotanya sendiri
            $target_role = 'admin_masjid';
            $kab_id      = (int)$this->current_user->kabupaten_kota_id;
        } else {
            $target_role = $this->input->post('target_role', TRUE);
            if (!in_array($target_role, array('semua', 'admin_kabkota', 'admin_masjid'), TRUE)) $target_role = 'semua';
            $kab_id = (int)$this->input->post('kabupaten_kota_id');
            $kab_id = $kab_id > 0 ? $kab_id : NULL;
        }

        $lampiran_path = NULL;
        if (!empty($_FILES['lampiran']['name']) && $_FILES['lampiran']['error'] !== UPLOAD_ERR_NO_FILE) {
            $this->load->library('Safe_upload');
            $err = '';
            $saved = $this->safe_upload->save_document($_FILES['lampiran'], 'assets/uploads/pengumuman', 'edaran', $err);
            if ($saved === FALSE) {
                $this->session->set_flashdata('error', $err);
                redirect('admin/pengumuman');
                return;
            }
            $lampiran_path = $saved;
        }

        $id = $this->Pengumuman_model->create(array(
            'judul'             => mb_substr($judul, 0, 200),
            'isi'               => $isi,
            'target_role'       => $target_role,
            'kabupaten_kota_id' => $kab_id,
            'prioritas'         => $prioritas,
            'lampiran_path'     => $lampiran_path,
            'created_by'        => (int)$this->current_user->id
        ));

        $this->audit('pengumuman_kirim', 'Pengumuman #' . $id . ' (' . $judul . ') target=' . $target_role);
        $this->session->set_flashdata('success', 'Pengumuman berhasil dikirim dan dapat langsung dilihat oleh penerima.');
        redirect('admin/pengumuman');
    }

    public function baca($id)
    {
        $item = $this->Pengumuman_model->get_by_id((int)$id);
        if (!$this->Pengumuman_model->can_view($item, $this->current_user)) {
            show_error('Akses Ditolak (403). Pengumuman ini bukan untuk akun Anda.', 403);
            return;
        }
        $this->Pengumuman_model->mark_read((int)$id, (int)$this->current_user->id);
        $this->session->set_flashdata('success', 'Pengumuman ditandai sudah dibaca.');
        redirect('admin/pengumuman#pg-' . (int)$id);
    }

    public function lampiran($id)
    {
        $item = $this->Pengumuman_model->get_by_id((int)$id);
        if (!$this->Pengumuman_model->can_view($item, $this->current_user) || empty($item->lampiran_path)) {
            show_404();
            return;
        }
        $full = FCPATH . ltrim(str_replace('\\', '/', $item->lampiran_path), '/');
        if (!is_file($full)) { show_404(); return; }
        $this->Pengumuman_model->mark_read((int)$id, (int)$this->current_user->id);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($full) . '"');
        header('Content-Length: ' . filesize($full));
        header('X-Content-Type-Options: nosniff');
        readfile($full);
        exit;
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/pengumuman'); return; }
        $item = $this->Pengumuman_model->get_by_id((int)$id);
        if (!$item) { show_404(); return; }
        if (!is_prov_admin($this->current_user->role_slug) && (int)$item->created_by !== (int)$this->current_user->id) {
            show_error('Akses Ditolak (403). Anda hanya dapat menghapus pengumuman yang Anda buat.', 403);
            return;
        }
        $this->Pengumuman_model->delete((int)$id);
        $this->audit('pengumuman_hapus', 'Hapus pengumuman #' . (int)$id . ' (' . $item->judul . ')');
        $this->session->set_flashdata('success', 'Pengumuman berhasil dihapus.');
        redirect('admin/pengumuman');
    }
}
