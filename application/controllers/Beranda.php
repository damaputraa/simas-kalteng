<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beranda extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
        $this->load->model('Konten_model');
        $this->load->model('Program_model');
    }

    public function index()
    {
        $data = array(
            'active_menu'     => 'beranda',
            'page_title'      => 'Beranda - PW DMI Prov Kalteng',
            'stats'           => $this->Rumah_ibadah_model->get_summary_stats(NULL, TRUE),
            'coverage'        => $this->Rumah_ibadah_model->get_coverage(),
            'chart_kab'       => $this->Rumah_ibadah_model->get_chart_per_kabupaten(NULL, TRUE),
            'latest_masjid'   => $this->Rumah_ibadah_model->get_public_list(array('jenis' => 'Masjid'), 5, 0),
            'latest_mushalla' => $this->Rumah_ibadah_model->get_public_list(array('jenis' => 'Mushalla'), 5, 0),
            'unggulan'        => $this->Rumah_ibadah_model->get_featured_or_latest(6),
            'programs'        => $this->Program_model->list_public('', 4),
            'artikels'        => $this->Konten_model->artikel_list(3, 0),
            'berita'          => $this->Konten_model->berita_list(3, 0),
            'kabupatens'      => $this->Wilayah_model->get_all_kabupaten(),
            'tipologis'       => $this->Master_model->get_tipologi(),
            'status_tanah'    => $this->Master_model->get_status_tanah()
        );
        $this->render('public/beranda', $data);
    }
}
