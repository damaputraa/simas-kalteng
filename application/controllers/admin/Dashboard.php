<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Layanan_model');
        $this->load->model('Konten_model');
    }

    public function index()
    {
        $scope = $this->get_scope();
        $stats_approved = $this->Rumah_ibadah_model->get_summary_stats($scope, TRUE);
        $stats_all      = $this->Rumah_ibadah_model->get_summary_stats($scope, FALSE);

        $chart_title    = 'Sebaran Masjid & Mushalla per Kabupaten/Kota';
        $chart_labels   = array();
        $chart_masjid   = array();
        $chart_mushalla = array();

        if ($this->current_user->role_slug === 'super_admin') {
            $rows = $this->Rumah_ibadah_model->get_chart_per_kabupaten(NULL, FALSE);
            foreach ($rows as $r) {
                $chart_labels[]   = str_replace('Kabupaten ', 'Kab. ', $r->nama);
                $chart_masjid[]   = (int)$r->total_masjid;
                $chart_mushalla[] = (int)$r->total_mushalla;
            }
        } elseif ($this->current_user->role_slug === 'admin_kabkota') {
            $chart_title = 'Sebaran per Kecamatan — ' . $this->current_user->kabupaten_nama;
            $rekap = $this->Rumah_ibadah_model->get_rekap_per_kecamatan((int)$this->current_user->kabupaten_kota_id, FALSE);
            foreach ($rekap['rows'] as $r) {
                $chart_labels[]   = $r['nama'];
                $chart_masjid[]   = (int)$r['total_masjid'];
                $chart_mushalla[] = (int)$r['total_mushalla'];
            }
        } else {
            $chart_title = 'Sebaran per Kelurahan/Desa — Kec. ' . $this->current_user->kecamatan_nama;
            $kel_rows = $this->Rumah_ibadah_model->get_rekap_per_kelurahan((int)$this->current_user->kecamatan_id, FALSE);
            foreach ($kel_rows as $r) {
                $chart_labels[]   = $r->nama;
                $chart_masjid[]   = (int)$r->total_masjid;
                $chart_mushalla[] = (int)$r->total_mushalla;
            }
        }

        $sys_counts = array();
        if ($this->current_user->role_slug === 'super_admin') {
            $sys_counts = array(
                'users'  => (int)$this->db->count_all('users'),
                'berita' => (int)$this->db->count_all('berita'),
                'pesan'  => (int)$this->Konten_model->pesan_unread(),
                'faq'    => (int)$this->db->count_all('faq')
            );
        }

        $data = array(
            'active_menu'    => 'dashboard',
            'page_title'     => 'Dashboard',
            'stats_approved' => $stats_approved,
            'stats_all'      => $stats_all,
            'recent_logs'    => $this->Rumah_ibadah_model->get_recent_activity($scope, 8),
            'pending_items'  => $this->Rumah_ibadah_model->get_verification_queue($scope, 'menunggu'),
            'open_tickets'   => array_slice($this->Layanan_model->get_list($scope, '', 'baru'), 0, 5),
            'sys_counts'     => $sys_counts,
            'chart_title'    => $chart_title,
            'chart_labels'   => $chart_labels,
            'chart_masjid'   => $chart_masjid,
            'chart_mushalla' => $chart_mushalla
        );

        $this->render_admin('admin/dashboard', $data);
    }

    /**
     * Scoped JSON search for Ctrl+K Command Palette (strictly respects RBAC wilayah!)
     */
    public function quick_search()
    {
        $q = trim((string)$this->input->get('q'));
        if (mb_strlen($q) < 2) {
            return $this->output
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(array('ok' => TRUE, 'data' => array())));
        }

        $scope = $this->get_scope();
        $this->db->select('ri.id, ri.nomor_id_simas, ri.jenis, ri.nama, ri.status_verifikasi, kc.nama AS kecamatan_nama, k.nama AS kabupaten_nama');
        $this->db->from('rumah_ibadah ri');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        if (!empty($scope['kabupaten_kota_id'])) {
            $this->db->where('ri.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
        }
        if (!empty($scope['kecamatan_id'])) {
            $this->db->where('ri.kecamatan_id', (int)$scope['kecamatan_id']);
        }
        $this->db->group_start()
            ->like('ri.nama', $q)
            ->or_like('ri.nomor_id_simas', $q)
            ->or_like('ri.alamat', $q)
            ->group_end();
        $this->db->order_by('ri.nama', 'ASC');
        $this->db->limit(8);

        $rows = $this->db->get()->result();
        $out = array();
        foreach ($rows as $r) {
            $out[] = array(
                'id'             => (int)$r->id,
                'nomor_id_simas' => $r->nomor_id_simas,
                'jenis'          => $r->jenis,
                'nama'           => $r->nama,
                'status'         => strtoupper($r->status_verifikasi),
                'wilayah'        => 'Kec. ' . $r->kecamatan_nama . ', ' . $r->kabupaten_nama,
                'url'            => site_url('admin/rumah-ibadah/detail/' . (int)$r->id)
            );
        }

        return $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(array('ok' => TRUE, 'data' => $out)));
    }
}
