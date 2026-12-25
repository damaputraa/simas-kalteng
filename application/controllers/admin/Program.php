<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Manajemen Program PW DMI Prov Kalteng (Link & Thumbnail YouTube) — Super Admin ONLY
 */
class Program extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles('super_admin');
        $this->require_feature('program');
        $this->load->model('Program_model');
    }

    public function index()
    {
        $this->render_admin('admin/program/index', array(
            'active_menu' => 'program',
            'page_title'  => 'Tayangan DMI Prov Kalteng (YouTube)',
            'items'       => $this->Program_model->list_admin()
        ));
    }

    public function form($id = NULL)
    {
        $item = $id ? $this->Program_model->get_by_id((int)$id) : NULL;
        if ($id && !$item) { show_404(); return; }
        $errors = array();

        if ($this->input->method(TRUE) === 'POST') {
            $judul    = trim((string)$this->input->post('judul', TRUE));
            $kategori = trim((string)$this->input->post('kategori', TRUE)) ?: 'Program Unggulan';
            $desk     = trim((string)$this->input->post('deskripsi', TRUE));
            $yt_url   = trim((string)$this->input->post('youtube_url', TRUE));
            $yt_id    = youtube_id($yt_url);
            $tgl      = trim((string)$this->input->post('tanggal_program', TRUE));

            if (mb_strlen($judul) < 5) $errors[] = 'Judul program minimal 5 karakter.';
            if ($yt_url === '' || $yt_id === '') $errors[] = 'Tautan YouTube tidak valid (contoh: https://www.youtube.com/watch?v=xxxxxxxxxxx).';

            $thumb_path = $item ? $item->thumbnail_path : NULL;
            if (empty($errors) && !empty($_FILES['thumbnail']['name']) && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE) {
                $this->load->library('Safe_upload');
                $err = '';
                $saved = $this->safe_upload->save_image($_FILES['thumbnail'], 'assets/uploads/program', 'prog', $err, 1280);
                if ($saved === FALSE) {
                    $errors[] = $err;
                } else {
                    if ($thumb_path && is_file(FCPATH . ltrim($thumb_path, '/'))) @unlink(FCPATH . ltrim($thumb_path, '/'));
                    $thumb_path = $saved;
                }
            }

            if (empty($errors)) {
                $payload = array(
                    'judul'           => mb_substr($judul, 0, 200),
                    'kategori'        => mb_substr($kategori, 0, 80),
                    'deskripsi'       => $desk,
                    'youtube_url'     => $yt_url,
                    'youtube_id'      => $yt_id,
                    'thumbnail_path'  => $thumb_path,
                    'tanggal_program' => ($tgl !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl)) ? $tgl : NULL,
                    'is_featured'     => $this->input->post('is_featured') ? 1 : 0,
                    'is_published'    => $this->input->post('is_published') ? 1 : 0,
                    'urutan'          => max(1, (int)$this->input->post('urutan'))
                );
                if (!$item) $payload['created_by'] = (int)$this->current_user->id;
                $this->Program_model->save($payload, $item ? (int)$item->id : NULL);
                $this->audit($item ? 'program_edit' : 'program_tambah', $judul);
                $this->session->set_flashdata('success', 'Tayangan DMI berhasil disimpan.');
                redirect('admin/program');
                return;
            }
        }

        $this->render_admin('admin/program/form', array(
            'active_menu' => 'program',
            'page_title'  => ($item ? 'Edit' : 'Tambah') . ' Tayangan DMI',
            'item'        => $item,
            'errors'      => $errors
        ));
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) === 'POST') {
            $item = $this->Program_model->get_by_id((int)$id);
            if ($item) {
                $this->Program_model->delete((int)$id);
                $this->audit('program_hapus', $item->judul);
                $this->session->set_flashdata('success', 'Program "' . $item->judul . '" berhasil dihapus.');
            }
        }
        redirect('admin/program');
    }
}
