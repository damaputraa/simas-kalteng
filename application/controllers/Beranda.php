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
        $this->load->library('Jadwal_sholat_lib');
    }

    public function index()
    {
        $kabupatens = $this->Wilayah_model->get_all_kabupaten();
        $default_kab = !empty($kabupatens) ? $kabupatens[0] : (object)array(
            'id' => 1, 'nama' => 'Kota Palangka Raya', 'latitude' => -2.2136, 'longitude' => 113.9108
        );
        $tz_wib   = new DateTimeZone('Asia/Jakarta');
        $now_wib  = new DateTime('now', $tz_wib);
        $besok_dt = clone $now_wib;
        $besok_dt->modify('+1 day');

        $lat = ($default_kab->latitude !== NULL && $default_kab->latitude !== '') ? (float)$default_kab->latitude : -2.2136;
        $lng = ($default_kab->longitude !== NULL && $default_kab->longitude !== '') ? (float)$default_kab->longitude : 113.9108;

        $jadwal_today = $this->jadwal_sholat_lib->hitung_harian(
            $lat, $lng, (int)$now_wib->format('Y'), (int)$now_wib->format('n'), (int)$now_wib->format('j')
        );
        $jadwal_besok = $this->jadwal_sholat_lib->hitung_harian(
            $lat, $lng, (int)$besok_dt->format('Y'), (int)$besok_dt->format('n'), (int)$besok_dt->format('j')
        );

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
            'artikels'        => $this->Konten_model->artikel_list(5, 0),
            'berita'          => $this->Konten_model->berita_list(3, 0),
            'kabupatens'      => $kabupatens,
            'tipologis'       => $this->Master_model->get_tipologi(),
            'status_tanah'    => $this->Master_model->get_status_tanah(),
            'sholat_init'     => array(
                'kab_id'     => (int)$default_kab->id,
                'kab_nama'   => $default_kab->nama,
                'kab_label'  => Jadwal_sholat_lib::format_kota_label($default_kab->nama),
                'today'      => $jadwal_today,
                'besok'      => $jadwal_besok,
                'bulan'      => (int)$now_wib->format('n'),
                'tahun'      => (int)$now_wib->format('Y')
            )
        );
        $this->render('public/beranda', $data);
    }
}
