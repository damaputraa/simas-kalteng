<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
        $this->load->model('Sdm_model');
        $this->load->model('Kas_model');
        $this->load->model('Kegiatan_model');
        $this->load->model('Sosmed_model');
        $this->load->model('Takmir_ops_model');
    }

    public function masjid()
    {
        $this->_render_list('Masjid', 'data', 'Direktori Masjid - PW DMI Prov Kalteng');
    }

    public function mushalla()
    {
        $this->_render_list('Mushalla', 'data', 'Direktori Mushalla - PW DMI Prov Kalteng');
    }

    public function cari()
    {
        $jenis = $this->input->get('jenis', TRUE);
        if (!in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $jenis = '';
        }
        $this->_render_list($jenis, 'data', 'Pencarian Masjid & Mushalla - PW DMI Prov Kalteng');
    }

    private function _render_list($fixed_jenis, $active_menu, $page_title)
    {
        $filters = array(
            'jenis'             => $fixed_jenis !== '' ? $fixed_jenis : $this->input->get('jenis', TRUE),
            'fixed_jenis'       => $fixed_jenis,
            'kabupaten_kota_id' => (int)$this->input->get('kabupaten_kota_id'),
            'kecamatan_id'      => (int)$this->input->get('kecamatan_id'),
            'kelurahan_id'      => (int)$this->input->get('kelurahan_id'),
            'tipologi_id'       => (int)$this->input->get('tipologi_id'),
            'status_tanah_id'   => (int)$this->input->get('status_tanah_id'),
            'q'                 => trim((string)$this->input->get('q', TRUE))
        );

        $view_mode = $this->input->get('view', TRUE);
        if (!in_array($view_mode, array('table', 'grid'), TRUE)) {
            $view_mode = 'grid';
        }

        $page = max(1, (int)$this->input->get('page'));
        $per_page = 9;
        $total_rows = $this->Rumah_ibadah_model->count_public_list($filters);
        $total_pages = max(1, (int)ceil($total_rows / $per_page));
        $page = min($page, $total_pages);
        $grid_items = ($view_mode === 'grid')
            ? $this->Rumah_ibadah_model->get_public_list($filters, $per_page, ($page - 1) * $per_page)
            : array();

        // Hitung jumlah terverifikasi per tipologi untuk chip filter cepat
        $tipologi_counts = array();
        $total_all_jenis = 0;
        $this->db->select('tipologi_id, COUNT(*) AS jml')
            ->from('rumah_ibadah')
            ->where('status_verifikasi', 'disetujui');
        if ($fixed_jenis !== '') {
            $this->db->where('jenis', $fixed_jenis);
        } elseif (!empty($filters['jenis'])) {
            $this->db->where('jenis', $filters['jenis']);
        }
        if (!empty($filters['kabupaten_kota_id'])) {
            $this->db->where('kabupaten_kota_id', (int)$filters['kabupaten_kota_id']);
        }
        $this->db->group_by('tipologi_id');
        foreach ($this->db->get()->result() as $tc) {
            $tipologi_counts[(int)$tc->tipologi_id] = (int)$tc->jml;
            $total_all_jenis += (int)$tc->jml;
        }

        $kabupatens   = $this->Wilayah_model->get_all_kabupaten();
        $tipologis    = $this->Master_model->get_tipologi($fixed_jenis !== '' ? $fixed_jenis : NULL);
        $status_tanah = $this->Master_model->get_status_tanah();

        // Label aktif untuk chip ringkasan filter
        $active_labels = array();
        if (!empty($filters['kabupaten_kota_id'])) {
            foreach ($kabupatens as $kb) {
                if ((int)$kb->id === (int)$filters['kabupaten_kota_id']) {
                    $active_labels['kabupaten_kota_id'] = $kb->nama;
                    break;
                }
            }
        }
        if (!empty($filters['kecamatan_id'])) {
            $kc_row = $this->Wilayah_model->get_kecamatan((int)$filters['kecamatan_id']);
            if ($kc_row) $active_labels['kecamatan_id'] = 'Kec. ' . $kc_row->nama;
        }
        if (!empty($filters['kelurahan_id'])) {
            $kl_row = $this->Wilayah_model->get_kelurahan((int)$filters['kelurahan_id']);
            if ($kl_row) $active_labels['kelurahan_id'] = $kl_row->nama;
        }
        if (!empty($filters['tipologi_id'])) {
            foreach ($tipologis as $tp) {
                if ((int)$tp->id === (int)$filters['tipologi_id']) {
                    $active_labels['tipologi_id'] = $tp->nama;
                    break;
                }
            }
        }
        if (!empty($filters['status_tanah_id'])) {
            foreach ($status_tanah as $st) {
                if ((int)$st->id === (int)$filters['status_tanah_id']) {
                    $active_labels['status_tanah_id'] = 'Tanah: ' . $st->nama;
                    break;
                }
            }
        }
        if ($fixed_jenis === '' && !empty($filters['jenis'])) {
            $active_labels['jenis'] = $filters['jenis'];
        }
        if ($filters['q'] !== '') {
            $active_labels['q'] = '"' . $filters['q'] . '"';
        }

        $data = array(
            'active_menu'     => $active_menu,
            'page_title'      => $page_title,
            'fixed_jenis'     => $fixed_jenis,
            'filters'         => $filters,
            'view_mode'       => $view_mode,
            'grid_items'      => $grid_items,
            'total_rows'      => $total_rows,
            'total_all_jenis' => $total_all_jenis,
            'tipologi_counts' => $tipologi_counts,
            'active_labels'   => $active_labels,
            'current_page'    => $page,
            'total_pages'     => $total_pages,
            'kabupatens'      => $kabupatens,
            'tipologis'       => $tipologis,
            'status_tanah'    => $status_tanah
        );
        $this->render('public/profil_list', $data);
    }

    public function detail($id)
    {
        $item = $this->Rumah_ibadah_model->get_detail((int)$id, TRUE);
        if (!$item) {
            show_404();
            return;
        }
        $this->_render_detail($item);
    }

    public function by_slug($slug)
    {
        $item = $this->Rumah_ibadah_model->get_by_slug($slug, TRUE);
        if (!$item) {
            show_404();
            return;
        }
        $this->_render_detail($item);
    }

    private function _render_detail($item)
    {
        $sdm_list   = $this->Sdm_model->get_by_masjid($item->id, TRUE);
        $kegiatan   = $this->Kegiatan_model->list_public_by_masjid($item->id, 6);
        $kas_summary = ((int)$item->tampilkan_kas_publik === 1) ? $this->Kas_model->get_summary($item->id) : NULL;

        $masjid_sosmed = $this->Sosmed_model->get_public('masjid', $item->id);
        $badge_map = $this->Takmir_ops_model->get_badges_map(array((int)$item->id));
        $gamifikasi_info = isset($badge_map[(int)$item->id]) ? $badge_map[(int)$item->id] : NULL;

        $this->render('public/profil_detail', array(
            'active_menu'     => 'data',
            'page_title'      => $item->nama . ' - PW DMI Prov Kalteng',
            'item'            => $item,
            'sdm_list'        => $sdm_list,
            'kegiatan'        => $kegiatan,
            'kas_summary'     => $kas_summary,
            'masjid_sosmed'   => $masjid_sosmed,
            'gamifikasi_info' => $gamifikasi_info
        ));
    }

    public function cetak($id)
    {
        $only_approved = !is_logged_in();
        $item = $this->Rumah_ibadah_model->get_detail((int)$id, $only_approved);
        if (!$item) {
            show_404();
            return;
        }
        $sdm_list = $this->Sdm_model->get_by_masjid($item->id, TRUE);

        $this->load->library('Pdf_generator');
        $html = $this->load->view('pdf/profil_rumah_ibadah', array(
            'item'        => $item,
            'sdm_list'    => $sdm_list,
            'logo_dmi'    => image_to_base64('assets/img/logo-dmi-kalteng.png'),
            'foto_base64' => !empty($item->foto_utama) ? image_to_base64($item->foto_utama) : '',
            'printed_at'  => date('Y-m-d H:i:s')
        ), TRUE);

        $safe_name = preg_replace('/[^a-zA-Z0-9_-]+/', '-', strtolower($item->nama));
        $filename = 'Profil-DMI-Kalteng-' . $item->kode_registrasi . '-' . trim($safe_name, '-') . '.pdf';
        $this->pdf_generator->stream($html, $filename, 'A4', 'portrait');
    }
}
