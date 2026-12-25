<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles('super_admin');
        $this->require_feature('artikel');
        $this->load->model('Konten_model');
    }

    public function index()
    {
        $status   = trim((string)$this->input->get('status', TRUE));
        if (!in_array($status, array('published', 'draft'), TRUE)) {
            $status = '';
        }
        $kategori = trim((string)$this->input->get('kategori', TRUE));
        $q        = trim((string)$this->input->get('q', TRUE));
        $filters  = array('status' => $status, 'kategori' => $kategori, 'q' => $q);

        $this->render_admin('admin/artikel/index', array(
            'active_menu' => 'artikel',
            'page_title'  => 'Kelola Info Terkini / Berita',
            'items'       => $this->Konten_model->berita_admin_list($filters),
            'counts'      => $this->Konten_model->berita_admin_counts(),
            'categories'  => $this->Konten_model->berita_all_categories(),
            'filters'     => $filters
        ));
    }

    public function form($id = NULL)
    {
        $item = $id ? $this->Konten_model->berita_get((int)$id) : NULL;
        if ($id && !$item) {
            show_404();
            return;
        }
        $errors = array();

        if ($this->input->method(TRUE) === 'POST') {
            $judul     = trim((string)$this->input->post('judul'));
            $kategori  = trim((string)$this->input->post('kategori')) ?: 'Informasi';
            $ringkasan = trim((string)$this->input->post('ringkasan'));
            $isi       = trim((string)$this->input->post('isi'));
            $is_pub    = $this->input->post('is_published') ? 1 : 0;

            if (mb_strlen($judul) < 5 || mb_strlen($judul) > 200) {
                $errors[] = 'Judul berita wajib diisi (5-200 karakter).';
            }
            if (mb_strlen($isi) < 20) {
                $errors[] = 'Isi berita minimal 20 karakter.';
            }

            $gambar = $item ? $item->gambar : NULL;
            if (!empty($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
                $this->load->library('Safe_upload');
                $err = '';
                $saved = $this->safe_upload->save_image($_FILES['gambar'], 'assets/uploads/berita', 'news', $err);
                if ($saved === FALSE) {
                    $errors[] = $err;
                } else {
                    $gambar = $saved;
                }
            }

            if (empty($errors)) {
                $base_slug = slugify($judul);
                $slug = $base_slug;
                $n = 2;
                while ($this->Konten_model->slug_exists($slug, $item ? $item->id : NULL)) {
                    $slug = $base_slug . '-' . $n++;
                }

                $payload = array(
                    'judul'        => $judul,
                    'slug'         => $slug,
                    'kategori'     => mb_substr($kategori, 0, 60),
                    'ringkasan'    => mb_substr($ringkasan !== '' ? $ringkasan : strip_tags($isi), 0, 300),
                    'isi'          => $isi,
                    'gambar'       => $gambar,
                    'is_published' => $is_pub,
                    'published_at' => $is_pub ? ($item && $item->published_at ? $item->published_at : date('Y-m-d H:i:s')) : NULL
                );
                if (!$item) {
                    $payload['created_by'] = (int)$this->current_user->id;
                }
                $this->Konten_model->berita_save($payload, $item ? (int)$item->id : NULL);
                $this->audit($item ? 'berita_edit' : 'berita_tambah', $judul);
                $this->session->set_flashdata('success', 'Berita berhasil disimpan.');
                redirect('admin/artikel');
                return;
            }
        }

        $this->render_admin('admin/artikel/form', array(
            'active_menu' => 'artikel',
            'page_title'  => ($item ? 'Edit' : 'Tambah') . ' Info Terkini',
            'item'        => $item,
            'errors'      => $errors
        ));
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) === 'POST') {
            $item = $this->Konten_model->berita_get((int)$id);
            if ($item) {
                $this->Konten_model->berita_delete((int)$id);
                $this->audit('berita_hapus', $item->judul);
                $this->session->set_flashdata('success', 'Berita berhasil dihapus.');
            }
        }
        redirect('admin/artikel');
    }
}
