<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Pengajuan_model');
        $this->load->model('Pengumuman_model');
        $this->load->model('Sdm_model');
        $this->load->model('Kas_model');
        $this->load->model('Kegiatan_model');
        $this->load->model('Konten_model');
        $this->load->model('Takmir_ops_model');
    }

    public function index()
    {
        $scope = $this->get_scope();
        $role  = $this->current_user->role_slug;

        $stats_approved = $this->Rumah_ibadah_model->get_summary_stats($scope, TRUE);
        $stats_all      = $this->Rumah_ibadah_model->get_summary_stats($scope, FALSE);
        $pengumuman     = array_slice($this->Pengumuman_model->get_for_user($this->current_user, 5), 0, 4);

        $chart_title    = 'Sebaran Masjid & Mushalla per 14 Kabupaten/Kota';
        $chart_labels   = array();
        $chart_masjid   = array();
        $chart_mushalla = array();

        $kab_agg_rows     = array();
        $kab_pengajuan    = NULL;
        $my_masjid        = NULL;
        $my_kas           = NULL;
        $my_sdm_count     = 0;
        $my_kegiatan      = array();
        $my_pengajuan     = array();
        $my_missing       = array();
        $sys_counts       = array();

        $is_prov = is_prov_admin($role);
        if ($is_prov) {
            $rows = $this->Rumah_ibadah_model->get_chart_per_kabupaten(NULL, FALSE);
            foreach ($rows as $r) {
                $chart_labels[]   = str_replace('Kabupaten ', 'Kab. ', $r->nama);
                $chart_masjid[]   = (int)$r->total_masjid;
                $chart_mushalla[] = (int)$r->total_mushalla;
            }
            $sys_counts = array(
                'users'   => (int)$this->db->count_all('users'),
                'sdm'     => (int)$this->db->count_all('sdm_masjid'),
                'program' => (int)$this->db->count_all('program_dmi'),
                'pesan'   => (int)$this->Konten_model->pesan_unread()
            );
        } elseif ($role === 'admin_kabkota') {
            $kab_id = (int)$this->current_user->kabupaten_kota_id;
            $chart_title = 'Sebaran Masjid & Mushalla per Kecamatan — ' . $this->current_user->kabupaten_nama;
            $kab_agg_rows = $this->Rumah_ibadah_model->get_kabkota_aggregate_summary($kab_id);
            foreach ($kab_agg_rows as $r) {
                $chart_labels[]   = $r->kecamatan_nama;
                $chart_masjid[]   = (int)$r->total_masjid;
                $chart_mushalla[] = (int)$r->total_mushalla;
            }
            $kab_pengajuan = $this->Pengajuan_model->get_kabkota_aggregate($kab_id);
        } else {
            // admin_masjid
            $mid = (int)$this->current_user->rumah_ibadah_id;
            if ($mid > 0) {
                $my_masjid    = $this->Rumah_ibadah_model->get_detail($mid, FALSE);
                $my_sensitif  = $this->Rumah_ibadah_model->get_sensitif($mid);
                $my_kas       = $this->Kas_model->get_summary($mid);
                $my_sdm_count = $this->Sdm_model->count_by_scope($scope);
                $my_kegiatan  = array_slice($this->Kegiatan_model->list_by_scope($scope), 0, 5);
                $my_pengajuan = array_slice($this->Pengajuan_model->list_admin($scope), 0, 5);

                if ($my_masjid) {
                    if (empty($my_masjid->latitude) || empty($my_masjid->longitude)) $my_missing[] = 'Tahap 2 (Koordinat Peta)';
                    if ((float)$my_masjid->luas_tanah <= 0 || (float)$my_masjid->luas_bangunan <= 0 || (int)$my_masjid->daya_tampung <= 0 || empty($my_masjid->status_tanah_id) || empty($my_masjid->nama_ketua_takmir) || empty($my_masjid->no_telp) || empty($my_masjid->sejarah_singkat) || empty($my_masjid->kegiatan_rutin)) $my_missing[] = 'Tahap 3 (Fisik & Kontak)';
                    if (empty($my_masjid->fasilitas_ids)) $my_missing[] = 'Tahap 4 (Fasilitas)';
                    if (!$my_sensitif || empty($my_sensitif->nama_bank) || empty($my_sensitif->nomor_rekening) || empty($my_sensitif->atas_nama_rekening) || empty($my_sensitif->no_sk_takmir) || empty($my_sensitif->kontak_privat) || empty($my_sensitif->file_sk_takmir)) $my_missing[] = 'Tahap 5 (Rekening & Legalitas)';
                    if (empty($my_masjid->fotos)) $my_missing[] = 'Tahap 6 (Foto Masjid)';
                }
            }
        }

        $due_inventaris = array();
        $butuh_khatib_cnt = 0;
        if ($this->db->table_exists('inventaris_masjid')) {
            $due_inventaris = $this->Takmir_ops_model->list_due_inventaris($scope, 7);
        }
        if ($this->db->table_exists('jadwal_imam_khatib')) {
            $this->db->from('jadwal_imam_khatib j');
            $this->db->join('rumah_ibadah ri', 'ri.id = j.rumah_ibadah_id', 'inner');
            if (!empty($scope['rumah_ibadah_id'])) {
                $this->db->where('ri.id', (int)$scope['rumah_ibadah_id']);
            } elseif (!empty($scope['kabupaten_kota_id'])) {
                $this->db->where('ri.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
            }
            $this->db->where('j.status_konfirmasi', 'butuh_pengganti');
            $this->db->where('j.tanggal_jumat >=', date('Y-m-d'));
            $butuh_khatib_cnt = (int)$this->db->count_all_results();
        }

        $data = array(
            'active_menu'    => 'dashboard',
            'page_title'     => 'Dashboard',
            'stats_approved' => $stats_approved,
            'stats_all'      => $stats_all,
            'pengumuman'     => $pengumuman,
            'due_inventaris' => $due_inventaris,
            'butuh_khatib_cnt' => $butuh_khatib_cnt,
            'recent_logs'    => $is_prov ? $this->Rumah_ibadah_model->get_recent_activity($scope, 8) : array(),
            'pending_items'  => $is_prov ? $this->Rumah_ibadah_model->get_verification_queue($scope, 'menunggu') : array(),
            'open_tickets'   => $is_prov
                ? array_slice($this->Pengajuan_model->list_admin($scope, 'diteruskan_provinsi'), 0, 5)
                : (($role === 'admin_kabkota') ? array_slice($this->Pengajuan_model->list_admin($scope, 'diajukan'), 0, 5) : array()),
            'sys_counts'     => $sys_counts,
            'kab_agg_rows'   => $kab_agg_rows,
            'kab_pengajuan'  => $kab_pengajuan,
            'my_masjid'         => $my_masjid,
            'my_missing_stages' => $my_missing,
            'my_kas'            => $my_kas,
            'my_sdm_count'   => $my_sdm_count,
            'my_kegiatan'    => $my_kegiatan,
            'my_pengajuan'   => $my_pengajuan,
            'chart_title'    => $chart_title,
            'chart_labels'   => $chart_labels,
            'chart_masjid'   => $chart_masjid,
            'chart_mushalla' => $chart_mushalla
        );

        $this->render_admin('admin/dashboard', $data);
    }

    public function quick_search()
    {
        $q = trim((string)$this->input->get('q'));
        if (mb_strlen($q) < 2) {
            return $this->output->set_content_type('application/json', 'utf-8')->set_output(json_encode(array('ok' => TRUE, 'data' => array())));
        }

        $scope = $this->get_scope();
        $this->db->select('ri.id, ri.kode_registrasi, ri.jenis, ri.nama, ri.status_verifikasi, kc.nama AS kecamatan_nama, k.nama AS kabupaten_nama');
        $this->db->from('rumah_ibadah ri');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        if (!empty($scope['rumah_ibadah_id'])) {
            $this->db->where('ri.id', (int)$scope['rumah_ibadah_id']);
        } elseif (!empty($scope['kabupaten_kota_id'])) {
            $this->db->where('ri.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
        }
        $this->db->group_start()
            ->like('ri.nama', $q)
            ->or_like('ri.kode_registrasi', $q)
            ->or_like('ri.alamat', $q)
            ->group_end();
        $this->db->order_by('ri.nama', 'ASC')->limit(8);

        $rows = $this->db->get()->result();
        $out = array();
        foreach ($rows as $r) {
            $url = site_url('admin/rumah-ibadah/detail/' . (int)$r->id);
            $out[] = array(
                'id'              => (int)$r->id,
                'kode_registrasi' => $r->kode_registrasi,
                'jenis'           => $r->jenis,
                'nama'            => $r->nama,
                'status'          => strtoupper($r->status_verifikasi),
                'wilayah'         => 'Kec. ' . $r->kecamatan_nama . ', ' . $r->kabupaten_nama,
                'url'             => $url
            );
        }

        return $this->output->set_content_type('application/json', 'utf-8')->set_output(json_encode(array('ok' => TRUE, 'data' => $out)));
    }
}
