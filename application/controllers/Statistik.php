<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Statistik extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Takmir_ops_model');
    }

    public function index()
    {
        $rekap = $this->Rumah_ibadah_model->get_rekap_per_kabupaten(TRUE);
        $data = array(
            'active_menu'    => 'data',
            'page_title'     => 'Statistik Masjid & Mushalla - PW DMI Prov Kalteng',
            'stats'          => $this->Rumah_ibadah_model->get_summary_stats(NULL, TRUE),
            'chart_kab'      => $this->Rumah_ibadah_model->get_chart_per_kabupaten(NULL, TRUE),
            'tipologis'      => $rekap['tipologis'],
            'rows'           => $rekap['rows'],
            'gamifikasi_top' => $this->Takmir_ops_model->get_gamifikasi_leaderboard(8)
        );
        $this->render('public/statistik', $data);
    }

    public function kabupaten($kabupaten_kota_id)
    {
        $kab = $this->Wilayah_model->get_kabupaten((int)$kabupaten_kota_id);
        if (!$kab) {
            show_404();
            return;
        }

        $rekap = $this->Rumah_ibadah_model->get_rekap_per_kecamatan((int)$kabupaten_kota_id, TRUE);
        $data = array(
            'active_menu' => 'data',
            'page_title'  => 'Statistik ' . $kab->nama . ' - PW DMI Prov Kalteng',
            'kabupaten'   => $kab,
            'tipologis'   => $rekap['tipologis'],
            'rows'        => $rekap['rows']
        );
        $this->render('public/statistik_kabupaten', $data);
    }

    public function kecamatan($kecamatan_id)
    {
        $kec = $this->Wilayah_model->get_kecamatan((int)$kecamatan_id);
        if (!$kec) {
            show_404();
            return;
        }

        $kel_rows = $this->Rumah_ibadah_model->get_rekap_per_kelurahan((int)$kecamatan_id, TRUE);
        $data = array(
            'active_menu' => 'data',
            'page_title'  => 'Statistik Kec. ' . $kec->nama . ' - PW DMI Prov Kalteng',
            'kecamatan'   => $kec,
            'rows'        => $kel_rows
        );
        $this->render('public/statistik_kecamatan', $data);
    }
}
