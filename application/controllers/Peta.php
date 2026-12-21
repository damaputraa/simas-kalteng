<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peta extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
    }

    public function index()
    {
        $jenis = $this->input->get('jenis');
        $data = array(
            'active_menu'    => 'data',
            'page_title'     => 'Peta Sebaran Masjid & Mushalla - SIMAS Kalimantan Tengah',
            'kabupatens'     => $this->Wilayah_model->get_all_kabupaten(),
            'tipologis'      => $this->Master_model->get_tipologi(),
            'status_tanah'   => $this->Master_model->get_status_tanah(),
            'selected_kab'   => (int)$this->input->get('kabupaten_kota_id'),
            'selected_kec'   => (int)$this->input->get('kecamatan_id'),
            'selected_jenis' => in_array($jenis, array('Masjid', 'Mushalla'), TRUE) ? $jenis : ''
        );
        $this->render('public/peta', $data);
    }
}
