<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota'));
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
    }

    private function _collect_filters()
    {
        $scope = $this->get_scope();
        $kab_id = ($scope['kabupaten_kota_id'] !== NULL)
            ? (int)$scope['kabupaten_kota_id']
            : (int)$this->input->get('kabupaten_kota_id');

        return array(
            'kabupaten_kota_id' => $kab_id,
            'kecamatan_id'      => (int)$this->input->get('kecamatan_id'),
            'jenis'             => $this->input->get('jenis', TRUE),
            'tipologi_id'       => (int)$this->input->get('tipologi_id'),
            'status_verifikasi' => $this->input->get('status_verifikasi', TRUE)
        );
    }

    public function index()
    {
        $scope   = $this->get_scope();
        $filters = $this->_collect_filters();
        $rows    = $this->Rumah_ibadah_model->get_for_export($filters, $scope);

        $data = array(
            'active_menu' => 'laporan',
            'page_title'  => 'Laporan & Export Data - SIMAS Kalimantan Tengah',
            'filters'     => $filters,
            'rows'        => $rows,
            'kabupatens'  => $this->Wilayah_model->get_all_kabupaten($scope),
            'tipologis'   => $this->Master_model->get_tipologi()
        );
        $this->render_admin('admin/laporan/index', $data);
    }

    public function export_excel()
    {
        $scope   = $this->get_scope();
        $filters = $this->_collect_filters();
        $rows    = $this->Rumah_ibadah_model->get_for_export($filters, $scope);

        $scope_label = ($this->current_user->role_slug === 'admin_kabkota')
            ? $this->current_user->kabupaten_nama
            : 'Provinsi Kalimantan Tengah';

        $this->load->library('Xlsx_exporter');
        $headers = array(
            'No',
            'Nomor ID SIMAS',
            'Jenis',
            'Tipologi',
            'Nama Masjid / Mushalla',
            'Tahun Berdiri',
            'Alamat',
            'Kelurahan / Desa',
            'Kecamatan',
            'Kabupaten / Kota',
            'Luas Tanah (m2)',
            'Luas Bangunan (m2)',
            'Status Tanah',
            'Daya Tampung',
            'Pengurus',
            'Imam',
            'Khatib',
            'Muadzin',
            'Ketua Takmir',
            'No. Telepon',
            'Latitude',
            'Longitude',
            'Status Verifikasi'
        );

        $sheet_rows = array();
        foreach ($rows as $i => $r) {
            $sheet_rows[] = array(
                $i + 1,
                $r->nomor_id_simas,
                $r->jenis,
                $r->tipologi_nama,
                $r->nama,
                $r->tahun_berdiri ? (int)$r->tahun_berdiri : '',
                $r->alamat,
                $r->kelurahan_nama,
                $r->kecamatan_nama,
                $r->kabupaten_nama,
                (float)$r->luas_tanah,
                (float)$r->luas_bangunan,
                $r->status_tanah_nama ? $r->status_tanah_nama : '-',
                (int)$r->daya_tampung,
                (int)$r->jumlah_pengurus,
                (int)$r->jumlah_imam,
                (int)$r->jumlah_khatib,
                (int)$r->jumlah_muadzin,
                $r->nama_ketua_takmir ? $r->nama_ketua_takmir : '-',
                $r->no_telp ? $r->no_telp : '-',
                $r->latitude ? (string)$r->latitude : '',
                $r->longitude ? (string)$r->longitude : '',
                strtoupper($r->status_verifikasi)
            );
        }

        $filename = 'Laporan-SIMAS-Kalteng-' . date('Ymd-His') . '.xlsx';
        $this->xlsx_exporter->download(
            $filename,
            'REKAPITULASI DATA MASJID & MUSHALLA - ' . strtoupper($scope_label),
            'Dicetak pada ' . format_tanggal_indo(date('Y-m-d H:i:s'), TRUE) . ' oleh ' . $this->current_user->nama_lengkap,
            $headers,
            $sheet_rows
        );
    }

    public function export_pdf()
    {
        $scope   = $this->get_scope();
        $filters = $this->_collect_filters();
        $rows    = $this->Rumah_ibadah_model->get_for_export($filters, $scope);

        $wilayah_label = 'PROVINSI KALIMANTAN TENGAH';
        if (!empty($filters['kabupaten_kota_id'])) {
            $kb = $this->Wilayah_model->get_kabupaten($filters['kabupaten_kota_id']);
            if ($kb) {
                $wilayah_label = strtoupper($kb->nama);
            }
        }
        if (!empty($filters['kecamatan_id'])) {
            $kc = $this->Wilayah_model->get_kecamatan($filters['kecamatan_id']);
            if ($kc) {
                $wilayah_label .= ' — KECAMATAN ' . strtoupper($kc->nama);
            }
        }

        $this->load->library('Pdf_generator');
        $html = $this->load->view('pdf/laporan_rekap', array(
            'rows'          => $rows,
            'wilayah_label' => $wilayah_label,
            'filters'       => $filters,
            'current_user'  => $this->current_user,
            'logo_pemprov'  => image_to_base64('assets/img/logo-pemprov-kalteng.png'),
            'logo_dmi'      => image_to_base64('assets/img/logo-dmi-kalteng.png'),
            'printed_at'    => date('Y-m-d H:i:s')
        ), TRUE);

        $filename = 'Laporan-SIMAS-Kalteng-' . date('Ymd-His') . '.pdf';
        $this->pdf_generator->stream($html, $filename, 'A4', 'landscape');
    }
}
