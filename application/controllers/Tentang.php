<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tentang extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Master_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $data = array(
            'active_menu' => 'tentang',
            'page_title'  => 'Tentang & Panduan - SIMAS Kalimantan Tengah',
            'tipologis'   => $this->Master_model->get_tipologi(),
            'stats'       => $this->Rumah_ibadah_model->get_summary_stats(NULL, TRUE)
        );
        $this->render('public/tentang', $data);
    }
}
