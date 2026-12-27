<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Halaman Direktori & Profil Wilayah PD DMI Kota / Kabupaten se-Kalimantan Tengah
 */
class Pd_dmi extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Wilayah_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $all_kab = $this->Wilayah_model->get_all_kabupaten();
        $kec_count_map = array();
        foreach ($all_kab as $k) {
            $kec_count_map[(int)$k->id] = (int)$k->total_kecamatan;
        }

        $stats = $this->Rumah_ibadah_model->get_summary_stats(NULL, TRUE);

        $this->render('public/pd_dmi', array(
            'active_menu'    => 'pd_dmi',
            'active_kab_id'  => 0,
            'page_title'     => 'PD DMI Kota / Kabupaten se-Kalimantan Tengah - PW DMI Prov Kalteng',
            'selected_kab'   => NULL,
            'stats'          => $stats,
            'kec_count_map'  => $kec_count_map,
            'rekap_kec'      => array(),
            'items'          => array(),
            'filter_jenis'   => '',
            'filter_q'       => ''
        ));
    }

    public function detail($kab_id)
    {
        $kab_id = (int)$kab_id;
        $kab = $this->Wilayah_model->get_kabupaten($kab_id);
        if (!$kab) {
            show_404();
            return;
        }

        $scope = array('kabupaten_kota_id' => $kab_id);
        $stats = $this->Rumah_ibadah_model->get_summary_stats($scope, TRUE);

        // Rekap publik terverifikasi per kecamatan pada Kab/Kota terpilih
        $sql_kec = "SELECT kc.id, kc.nama AS kecamatan_nama,
                        SUM(CASE WHEN ri.jenis = 'Masjid' THEN 1 ELSE 0 END) AS total_masjid,
                        SUM(CASE WHEN ri.jenis = 'Mushalla' THEN 1 ELSE 0 END) AS total_mushalla,
                        COUNT(ri.id) AS total_semua,
                        COALESCE(SUM(ri.daya_tampung), 0) AS total_jamaah
                    FROM kecamatan kc
                    LEFT JOIN rumah_ibadah ri ON ri.kecamatan_id = kc.id AND ri.status_verifikasi = 'disetujui'
                    WHERE kc.kabupaten_kota_id = ?
                    GROUP BY kc.id, kc.nama
                    ORDER BY kc.nama ASC";
        $rekap_kec = $this->db->query($sql_kec, array($kab_id))->result();

        $filter_jenis = trim((string)$this->input->get('jenis', TRUE));
        if (!in_array($filter_jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $filter_jenis = '';
        }
        $filter_q = trim((string)$this->input->get('q', TRUE));

        $this->db->select('ri.id, ri.slug, ri.kode_registrasi, ri.jenis, ri.nama, ri.alamat, ri.daya_tampung, ri.kondisi_fisik, ri.is_unggulan, t.nama AS tipologi_nama, t.badge_color AS tipologi_badge, kc.nama AS kecamatan_nama, kl.nama AS kelurahan_nama, (SELECT file_path FROM rumah_ibadah_foto WHERE rumah_ibadah_id = ri.id ORDER BY is_primary DESC, urutan ASC, id ASC LIMIT 1) AS foto_utama', FALSE);
        $this->db->from('rumah_ibadah ri');
        $this->db->join('tipologi t', 't.id = ri.tipologi_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'inner');
        $this->db->join('kelurahan kl', 'kl.id = ri.kelurahan_id', 'inner');
        $this->db->where('ri.kabupaten_kota_id', $kab_id);
        $this->db->where('ri.status_verifikasi', 'disetujui');
        if ($filter_jenis !== '') {
            $this->db->where('ri.jenis', $filter_jenis);
        }
        if ($filter_q !== '') {
            $this->db->group_start()
                ->like('ri.nama', $filter_q)
                ->or_like('ri.alamat', $filter_q)
                ->or_like('kc.nama', $filter_q)
                ->or_like('kl.nama', $filter_q)
                ->or_like('t.nama', $filter_q)
                ->group_end();
        }
        $this->db->order_by('ri.is_unggulan', 'DESC');
        $this->db->order_by('ri.nama', 'ASC');
        $this->db->limit(60);
        $items = $this->db->get()->result();

        $this->render('public/pd_dmi', array(
            'active_menu'    => 'pd_dmi',
            'active_kab_id'  => $kab_id,
            'page_title'     => 'PD DMI ' . $kab->nama . ' - PW DMI Prov Kalteng',
            'selected_kab'   => $kab,
            'stats'          => $stats,
            'kec_count_map'  => array(),
            'rekap_kec'      => $rekap_kec,
            'items'          => $items,
            'filter_jenis'   => $filter_jenis,
            'filter_q'       => $filter_q
        ));
    }
}
