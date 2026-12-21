<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Konten_model');
    }

    public function index()
    {
        $kategori = trim((string)$this->input->get('kategori'));
        $q        = trim((string)$this->input->get('q'));
        $page     = max(1, (int)$this->input->get('page'));
        $per      = 6;
        $total    = $this->Konten_model->berita_count($kategori, $q);
        $pages    = max(1, (int)ceil($total / $per));
        $page     = min($page, $pages);

        $this->render('public/berita_list', array(
            'active_menu' => 'berita',
            'page_title'  => 'Info Terkini - SIMAS Kalimantan Tengah',
            'items'       => $this->Konten_model->berita_list($per, ($page - 1) * $per, $kategori, $q),
            'kategoris'   => $this->Konten_model->berita_kategori(),
            'kategori'    => $kategori,
            'q'           => $q,
            'page'        => $page,
            'pages'       => $pages,
            'total'       => $total
        ));
    }

    public function detail($slug = '')
    {
        $item = $this->Konten_model->berita_by_slug($slug);
        if (!$item) {
            show_404();
            return;
        }
        $this->render('public/berita_detail', array(
            'active_menu' => 'berita',
            'page_title'  => $item->judul . ' - SIMAS Kalimantan Tengah',
            'item'        => $item,
            'lainnya'     => $this->Konten_model->berita_list(4, 0)
        ));
    }
}
