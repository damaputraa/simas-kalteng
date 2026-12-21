<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $jenis = $this->input->get('jenis');
        if (!in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $jenis = '';
        }
        $per   = 12;
        $total = $this->Rumah_ibadah_model->count_gallery($jenis);
        $pages = max(1, (int)ceil($total / $per));
        $page  = min(max(1, (int)$this->input->get('page')), $pages);

        $this->render('public/galeri', array(
            'active_menu' => 'data',
            'page_title'  => 'Galeri Masjid & Mushalla - SIMAS Kalimantan Tengah',
            'photos'      => $this->Rumah_ibadah_model->get_gallery($per, ($page - 1) * $per, $jenis),
            'jenis'       => $jenis,
            'page'        => $page,
            'pages'       => $pages,
            'total'       => $total
        ));
    }
}
