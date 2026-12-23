<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Halaman Publik Artikel Editorial & Wawasan Kemasjidan PW DMI Prov Kalteng
 */
class Artikel_publik extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Konten_model');
    }

    public function index()
    {
        $kategori = trim((string)$this->input->get('kategori', TRUE));
        $q        = trim((string)$this->input->get('q', TRUE));
        $page     = max(1, (int)$this->input->get('page'));
        $per      = 9;
        $total    = $this->Konten_model->artikel_count($kategori, $q);
        $pages    = max(1, (int)ceil($total / $per));
        $page     = min($page, $pages);

        $this->render('public/artikel_list', array(
            'active_menu' => 'artikel',
            'page_title'  => 'Artikel Kemasjidan - PW DMI Prov Kalteng',
            'items'       => $this->Konten_model->artikel_list($per, ($page - 1) * $per, $kategori, $q),
            'kategoris'   => $this->Konten_model->artikel_kategori(),
            'kategori'    => $kategori,
            'q'           => $q,
            'page'        => $page,
            'pages'       => $pages,
            'total'       => $total
        ));
    }

    public function detail($slug = '')
    {
        $item = $this->Konten_model->artikel_by_slug($slug);
        if (!$item) {
            show_404();
            return;
        }
        $this->Konten_model->artikel_increment_views((int)$item->id);
        $item->views = (int)$item->views + 1;

        $this->render('public/artikel_detail', array(
            'active_menu' => 'artikel',
            'page_title'  => $item->judul . ' - Artikel PW DMI Prov Kalteng',
            'item'        => $item,
            'lainnya'     => $this->Konten_model->artikel_list(5, 0)
        ));
    }
}
