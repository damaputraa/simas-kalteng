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
    }

    public function masjid()
    {
        $this->_render_list('Masjid', 'data', 'Profil Masjid Kalimantan Tengah');
    }

    public function mushalla()
    {
        $this->_render_list('Mushalla', 'data', 'Profil Mushalla Kalimantan Tengah');
    }

    public function cari()
    {
        $jenis = $this->input->get('jenis', TRUE);
        if (!in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $jenis = '';
        }
        $active = 'data';
        $title = 'Hasil Pencarian Masjid & Mushalla - SIMAS Kalteng';
        $this->_render_list($jenis, $active, $title);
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
            $view_mode = 'table';
        }

        // Pagination for Grid mode
        $page = max(1, (int)$this->input->get('page'));
        $per_page = 9;
        $total_rows = $this->Rumah_ibadah_model->count_public_list($filters);
        $total_pages = max(1, (int)ceil($total_rows / $per_page));
        $page = min($page, $total_pages);
        $grid_items = ($view_mode === 'grid')
            ? $this->Rumah_ibadah_model->get_public_list($filters, $per_page, ($page - 1) * $per_page)
            : array();

        $data = array(
            'active_menu'  => $active_menu,
            'page_title'   => $page_title,
            'fixed_jenis'  => $fixed_jenis,
            'filters'      => $filters,
            'view_mode'    => $view_mode,
            'grid_items'   => $grid_items,
            'total_rows'   => $total_rows,
            'current_page' => $page,
            'total_pages'  => $total_pages,
            'kabupatens'   => $this->Wilayah_model->get_all_kabupaten(),
            'tipologis'    => $this->Master_model->get_tipologi($fixed_jenis !== '' ? $fixed_jenis : NULL),
            'status_tanah' => $this->Master_model->get_status_tanah()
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

        $data = array(
            'active_menu' => 'data',
            'page_title'  => $item->nama . ' - SIMAS Kalimantan Tengah',
            'item'        => $item
        );
        $this->render('public/profil_detail', $data);
    }

    public function cetak($id)
    {
        $only_approved = !is_logged_in();
        $item = $this->Rumah_ibadah_model->get_detail((int)$id, $only_approved);
        if (!$item) {
            show_404();
            return;
        }

        $this->load->library('Pdf_generator');
        $html = $this->load->view('pdf/profil_rumah_ibadah', array(
            'item'         => $item,
            'logo_pemprov' => image_to_base64('assets/img/logo-pemprov-kalteng.png'),
            'logo_dmi'     => image_to_base64('assets/img/logo-dmi-kalteng.png'),
            'foto_base64'  => !empty($item->foto_utama) ? image_to_base64($item->foto_utama) : '',
            'printed_at'   => date('Y-m-d H:i:s')
        ), TRUE);

        $safe_name = preg_replace('/[^a-zA-Z0-9_-]+/', '-', strtolower($item->nama));
        $filename = 'Profil-SIMAS-' . $item->nomor_id_simas . '-' . trim($safe_name, '-') . '.pdf';
        $this->pdf_generator->stream($html, $filename, 'A4', 'portrait');
    }

    public function cek_id()
    {
        $nomor_id = trim((string)$this->input->get('nomor_id', TRUE));
        $result = NULL;
        $searched = FALSE;

        if ($nomor_id !== '') {
            $searched = TRUE;
            $result = $this->Rumah_ibadah_model->find_by_nomor_simas($nomor_id, TRUE);
        }

        $data = array(
            'active_menu' => 'data',
            'page_title'  => 'Cek Nomor ID SIMAS - SIMAS Kalimantan Tengah',
            'nomor_id'    => $nomor_id,
            'searched'    => $searched,
            'result'      => $result
        );
        $this->render('public/cek_id', $data);
    }
}
