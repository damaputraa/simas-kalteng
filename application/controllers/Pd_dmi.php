<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Halaman Publik Struktur Organisasi PD DMI per Kota / Kabupaten se-Kalimantan Tengah
 * Terhubung langsung dengan data CRUD Admin PD DMI Kab/Kota (profil, struktur pengurus, SK, & PC DMI Kecamatan).
 */
class Pd_dmi extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Wilayah_model');
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Pd_dmi_model');
        $this->load->model('Sosmed_model');
    }

    public function index()
    {
        $prov_row = $this->Pd_dmi_model->get_provinsi_summary(TRUE);
        $pd_rows  = $this->Pd_dmi_model->get_all_with_summary(array(), TRUE);
        $kpi      = $this->Pd_dmi_model->get_kpi_summary($pd_rows);
        $stats    = $this->Rumah_ibadah_model->get_summary_stats(NULL, TRUE);

        $this->render('public/pd_dmi', array(
            'active_menu'    => 'pd_dmi',
            'active_kab_id'  => 0,
            'is_provinsi'    => FALSE,
            'page_title'     => 'Struktur Organisasi PW DMI Provinsi & PD DMI Kota / Kabupaten - PW DMI Prov Kalteng',
            'selected_kab'   => NULL,
            'prov_row'       => $prov_row,
            'pd_rows'        => $pd_rows,
            'pd_kpi'         => $kpi,
            'pd_detail'      => NULL,
            'pd_sosmed'      => array(),
            'stats'          => $stats,
            'rekap_kec'      => array(),
            'items'          => array(),
            'filter_jenis'   => '',
            'filter_q'       => ''
        ));
    }

    public function provinsi()
    {
        $pd_detail = $this->Pd_dmi_model->get_detail_by_kab(0);
        if (!$pd_detail) {
            show_404();
            return;
        }
        $stats     = $this->Rumah_ibadah_model->get_summary_stats(NULL, TRUE);
        $pd_sosmed = $this->Sosmed_model->get_public('provinsi');

        $this->render('public/pd_dmi', array(
            'active_menu'    => 'pd_dmi',
            'active_kab_id'  => -1,
            'is_provinsi'    => TRUE,
            'page_title'     => 'Struktur Organisasi PW DMI Provinsi Kalimantan Tengah - PW DMI Prov Kalteng',
            'selected_kab'   => $pd_detail['kabupaten'],
            'prov_row'       => NULL,
            'pd_rows'        => array(),
            'pd_kpi'         => array(),
            'pd_detail'      => $pd_detail,
            'pd_sosmed'      => $pd_sosmed,
            'stats'          => $stats,
            'total_kabkota'  => (int)$this->db->count_all('kabupaten_kota'),
            'rekap_kec'      => array(),
            'items'          => array(),
            'filter_jenis'   => '',
            'filter_q'       => ''
        ));
    }

    public function detail($kab_id)
    {
        $kab_id = (int)$kab_id;
        $pd_detail = $this->Pd_dmi_model->get_detail_by_kab($kab_id);
        if (!$pd_detail) {
            show_404();
            return;
        }

        $kab   = $pd_detail['kabupaten'];
        $scope = array('kabupaten_kota_id' => $kab_id);
        $stats = $this->Rumah_ibadah_model->get_summary_stats($scope, TRUE);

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
        $this->db->limit(12);
        $items = $this->db->get()->result();

        $pd_sosmed = $this->Sosmed_model->get_public('kabkota', $kab_id);

        $this->render('public/pd_dmi', array(
            'active_menu'    => 'pd_dmi',
            'active_kab_id'  => $kab_id,
            'is_provinsi'    => FALSE,
            'page_title'     => 'Struktur Organisasi PD DMI ' . $kab->nama . ' - PW DMI Prov Kalteng',
            'selected_kab'   => $kab,
            'prov_row'       => NULL,
            'pd_rows'        => array(),
            'pd_kpi'         => array(),
            'pd_detail'      => $pd_detail,
            'pd_sosmed'      => $pd_sosmed,
            'stats'          => $stats,
            'rekap_kec'      => $rekap_kec,
            'items'          => $items,
            'filter_jenis'   => $filter_jenis,
            'filter_q'       => $filter_q
        ));
    }

    /**
     * Unduh / lihat berkas SK Kepengurusan aktif secara publik (jika telah diunggah di Admin).
     */
    public function unduh_sk($kab_id)
    {
        $profil = $this->db->get_where('pd_dmi', array('kabupaten_kota_id' => (int)$kab_id))->row();
        if (!$profil || empty($profil->sk_file_path)) {
            show_404();
            return;
        }
        $full = FCPATH . ltrim(str_replace('\\', '/', $profil->sk_file_path), '/');
        if (!is_file($full)) {
            show_404();
            return;
        }
        $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
        $mime_map = array('pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp');
        $mime = isset($mime_map[$ext]) ? $mime_map[$ext] : 'application/octet-stream';
        header('Content-Type: ' . $mime);
        $fname = ((int)$kab_id === 0) ? ('SK-PW-DMI-Prov-Kalteng.' . $ext) : ('SK-PD-DMI-' . (int)$kab_id . '.' . $ext);
        header('Content-Disposition: inline; filename="' . $fname . '"');
        header('Content-Length: ' . filesize($full));
        header('X-Content-Type-Options: nosniff');
        readfile($full);
        exit;
    }
}
