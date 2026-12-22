<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Unduh extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
    }

    private function _filters()
    {
        $jenis = $this->input->get('jenis');
        return array(
            'status_verifikasi' => 'disetujui',
            'jenis'             => in_array($jenis, array('Masjid', 'Mushalla'), TRUE) ? $jenis : '',
            'kabupaten_kota_id' => (int)$this->input->get('kabupaten_kota_id'),
            'tipologi_id'       => (int)$this->input->get('tipologi_id')
        );
    }

    public function index()
    {
        $filters = $this->_filters();
        $this->render('public/unduh', array(
            'active_menu' => 'pengajuan',
            'page_title'  => 'Unduh Data - PW DMI Prov Kalteng',
            'filters'     => $filters,
            'jumlah'      => $this->Rumah_ibadah_model->count_public_list($filters),
            'kabupatens'  => $this->Wilayah_model->get_all_kabupaten(),
            'tipologis'   => $this->Master_model->get_tipologi(),
            'qs'          => http_build_query(array_filter(array(
                'jenis' => $filters['jenis'], 'kabupaten_kota_id' => $filters['kabupaten_kota_id'], 'tipologi_id' => $filters['tipologi_id']
            )))
        ));
    }

    private function _rows()
    {
        $rows = $this->Rumah_ibadah_model->get_for_export($this->_filters(), NULL);
        return array_slice($rows, 0, 5000);
    }

    public function excel()
    {
        $rows = $this->_rows();
        $this->load->library('Xlsx_exporter');
        $headers = array('No', 'Kode Registrasi', 'Jenis', 'Tipologi', 'Nama Masjid/Mushalla', 'Tahun Berdiri', 'Kondisi Fisik', 'Alamat', 'Kelurahan/Desa', 'Kecamatan', 'Kabupaten/Kota', 'Status Tanah', 'Daya Tampung', 'Latitude', 'Longitude');
        $data = array();
        foreach ($rows as $i => $r) {
            $data[] = array(
                $i + 1, $r->kode_registrasi, $r->jenis, $r->tipologi_nama, $r->nama,
                $r->tahun_berdiri ? (int)$r->tahun_berdiri : '', $r->kondisi_fisik,
                $r->alamat, $r->kelurahan_nama, $r->kecamatan_nama, $r->kabupaten_nama,
                $r->status_tanah_nama ?: '-', (int)$r->daya_tampung,
                $r->latitude ? (string)$r->latitude : '', $r->longitude ? (string)$r->longitude : ''
            );
        }
        $this->xlsx_exporter->download(
            'Data-Masjid-Mushalla-PW-DMI-Kalteng-' . date('Ymd') . '.xlsx',
            'DATA MASJID & MUSHALLA - PW DMI PROV KALTENG',
            'Sumber: PW DMI Prov Kalteng - diunduh ' . format_tanggal_indo(date('Y-m-d H:i:s'), TRUE),
            $headers, $data
        );
    }

    public function csv()
    {
        $rows = $this->_rows();
        if (ob_get_length()) { @ob_end_clean(); }
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Data-Masjid-Mushalla-PW-DMI-Kalteng-' . date('Ymd') . '.csv"');
        header('X-Content-Type-Options: nosniff');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, array('Kode Registrasi', 'Jenis', 'Tipologi', 'Nama Masjid/Mushalla', 'Tahun Berdiri', 'Kondisi Fisik', 'Alamat', 'Kelurahan/Desa', 'Kecamatan', 'Kabupaten/Kota', 'Status Tanah', 'Daya Tampung', 'Latitude', 'Longitude'));
        foreach ($rows as $r) {
            $safe = function ($v) {
                $v = (string)$v;
                return (strlen($v) && in_array($v[0], array('=', '+', '-', '@', "\t", "\r"), TRUE)) ? "'" . $v : $v;
            };
            fputcsv($out, array(
                $safe($r->kode_registrasi), $r->jenis, $safe($r->tipologi_nama), $safe($r->nama),
                $r->tahun_berdiri, $safe($r->kondisi_fisik), $safe($r->alamat),
                $safe($r->kelurahan_nama), $safe($r->kecamatan_nama), $safe($r->kabupaten_nama),
                $safe($r->status_tanah_nama), $r->daya_tampung, $r->latitude, $r->longitude
            ));
        }
        fclose($out);
        exit;
    }
}
