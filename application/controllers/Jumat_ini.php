<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jumat_ini extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Takmir_ops_model');
        $this->load->model('Wilayah_model');
    }

    public function index()
    {
        if (!feature_enabled('public_jumat_ini', 'public')) {
            show_error('Halaman Info Jumat Ini & Agenda Kajian Lokal sedang dinonaktifkan oleh administrator sistem.', 403, 'Fitur Dinonaktifkan');
            return;
        }

        $kab_id = (int)$this->input->get('kabupaten_kota_id');

        $jumat_list = $this->db->table_exists('jadwal_imam_khatib')
            ? $this->Takmir_ops_model->upcoming_jumat_public($kab_id, 60)
            : array();

        // Agenda kajian & pengajian lokal (hari ini & mendatang)
        $this->db->select('kg.*, ri.nama AS masjid_nama, ri.slug AS masjid_slug, ri.alamat AS masjid_alamat, ri.latitude, ri.longitude, ri.foto_utama, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama');
        $this->db->from('kegiatan_masjid kg');
        $this->db->join('rumah_ibadah ri', 'ri.id = kg.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'left');
        $this->db->where('ri.status_verifikasi', 'disetujui');
        $this->db->where('kg.tanggal >=', date('Y-m-d'));
        if ($kab_id > 0) {
            $this->db->where('ri.kabupaten_kota_id', $kab_id);
        }
        $this->db->order_by('kg.tanggal', 'ASC');
        $this->db->order_by('kg.id', 'ASC');
        $this->db->limit(40);
        $kajian_list = $this->db->get()->result();

        $zakat_list = $this->Takmir_ops_model->public_zakat_kurban_active($kab_id, 15);

        $this->render('public/jumat_ini', array(
            'active_menu'  => 'jumat_ini',
            'page_title'   => 'Info Jumat Ini & Agenda Kajian Lokal - PW DMI Prov Kalteng',
            'kabupatens'   => $this->Wilayah_model->get_all_kabupaten(),
            'selected_kab' => $kab_id,
            'jumat_list'   => $jumat_list,
            'kajian_list'  => $kajian_list,
            'zakat_list'   => $zakat_list
        ));
    }
}
