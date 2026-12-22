<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Laporan & Export:
 * - super_admin   : Laporan rinci lengkap seluruh Kalteng (Excel & PDF)
 * - admin_kabkota : MODE TERBATAS — HANYA export ringkasan statistik agregat per kecamatan (TANPA PII/HP/Rekening!)
 */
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
        $scope  = $this->get_scope();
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
        $role  = $this->current_user->role_slug;
        $scope = $this->get_scope();

        if ($role === 'admin_kabkota') {
            $agg_rows = $this->Rumah_ibadah_model->get_kabkota_aggregate_summary((int)$this->current_user->kabupaten_kota_id);
            $this->render_admin('admin/laporan/index', array(
                'active_menu'    => 'laporan',
                'page_title'     => 'Export Rekap Statistik Wilayah',
                'is_aggregate'   => TRUE,
                'aggregate_rows' => $agg_rows,
                'filters'        => $this->_collect_filters(),
                'rows'           => array(),
                'kabupatens'     => $this->Wilayah_model->get_all_kabupaten($scope),
                'tipologis'      => $this->Master_model->get_tipologi()
            ));
            return;
        }

        $filters = $this->_collect_filters();
        $this->render_admin('admin/laporan/index', array(
            'active_menu'    => 'laporan',
            'page_title'     => 'Laporan & Export Data',
            'is_aggregate'   => FALSE,
            'aggregate_rows' => array(),
            'filters'        => $filters,
            'rows'           => $this->Rumah_ibadah_model->get_for_export($filters, $scope),
            'kabupatens'     => $this->Wilayah_model->get_all_kabupaten($scope),
            'tipologis'      => $this->Master_model->get_tipologi()
        ));
    }

    public function export_excel()
    {
        $role = $this->current_user->role_slug;
        $this->load->library('Xlsx_exporter');

        if ($role === 'admin_kabkota') {
            $kab_id = (int)$this->current_user->kabupaten_kota_id;
            $agg    = $this->Rumah_ibadah_model->get_kabkota_aggregate_summary($kab_id);
            $this->audit('laporan_agregat_excel', 'PD DMI export rekap agregat ' . $this->current_user->kabupaten_nama);

            $headers = array('No', 'Kecamatan', 'Masjid', 'Mushalla', 'Total Rumah Ibadah', 'Terverifikasi', 'Kondisi Layak', 'Renovasi Ringan', 'Rusak Berat', 'Total Kapasitas Jamaah');
            $sheet_rows = array();
            foreach ($agg as $i => $a) {
                $sheet_rows[] = array(
                    $i + 1, $a->kecamatan_nama, (int)$a->total_masjid, (int)$a->total_mushalla, (int)$a->total_semua,
                    (int)$a->terverifikasi, (int)$a->kondisi_layak, (int)$a->kondisi_ringan, (int)$a->kondisi_berat, (int)$a->total_daya_tampung
                );
            }
            $this->xlsx_exporter->download(
                'Rekap-Agregat-PD-DMI-' . slugify($this->current_user->kabupaten_nama) . '-' . date('Ymd') . '.xlsx',
                'REKAP STATISTIK AGREGAT MASJID & MUSHALLA - ' . strtoupper($this->current_user->kabupaten_nama),
                'Sumber: PW DMI Prov Kalteng | Dicetak ' . format_tanggal_indo(date('Y-m-d H:i:s'), TRUE),
                $headers, $sheet_rows
            );
            return;
        }

        $scope   = $this->get_scope();
        $filters = $this->_collect_filters();
        $rows    = $this->Rumah_ibadah_model->get_for_export($filters, $scope);
        $this->audit('laporan_lengkap_excel', 'Super Admin export Excel (' . count($rows) . ' baris)');

        $headers = array(
            'No', 'Kode Registrasi', 'Jenis', 'Tipologi', 'Nama Masjid / Mushalla', 'Tahun Berdiri',
            'Kondisi Fisik', 'Akses Sungai/DAS', 'Alamat', 'Kelurahan / Desa', 'Kecamatan', 'Kabupaten / Kota',
            'Luas Tanah (m2)', 'Luas Bangunan (m2)', 'Status Tanah', 'Daya Tampung',
            'Pengurus', 'Imam', 'Khatib', 'Muadzin', 'Marbot/Kaum', 'Ketua Takmir', 'No. Telepon', 'Latitude', 'Longitude', 'Status'
        );
        $sheet_rows = array();
        foreach ($rows as $i => $r) {
            $sheet_rows[] = array(
                $i + 1, $r->kode_registrasi, $r->jenis, $r->tipologi_nama, $r->nama,
                $r->tahun_berdiri ? (int)$r->tahun_berdiri : '', $r->kondisi_fisik, $r->akses_sungai_das ?: '-',
                $r->alamat, $r->kelurahan_nama, $r->kecamatan_nama, $r->kabupaten_nama,
                (float)$r->luas_tanah, (float)$r->luas_bangunan, $r->status_tanah_nama ?: '-', (int)$r->daya_tampung,
                (int)$r->jumlah_pengurus, (int)$r->jumlah_imam, (int)$r->jumlah_khatib, (int)$r->jumlah_muadzin, (int)$r->jumlah_marbot,
                $r->nama_ketua_takmir ?: '-', $r->no_telp ?: '-', $r->latitude ? (string)$r->latitude : '', $r->longitude ? (string)$r->longitude : '', strtoupper($r->status_verifikasi)
            );
        }

        $this->xlsx_exporter->download(
            'Laporan-PW-DMI-Prov-Kalteng-' . date('Ymd-His') . '.xlsx',
            'REKAPITULASI DATA MASJID & MUSHALLA - PW DMI PROV KALTENG',
            'Dicetak pada ' . format_tanggal_indo(date('Y-m-d H:i:s'), TRUE) . ' oleh ' . $this->current_user->nama_lengkap,
            $headers, $sheet_rows
        );
    }

    public function export_pdf()
    {
        $role = $this->current_user->role_slug;
        $this->load->library('Pdf_generator');

        if ($role === 'admin_kabkota') {
            $kab_id = (int)$this->current_user->kabupaten_kota_id;
            $agg    = $this->Rumah_ibadah_model->get_kabkota_aggregate_summary($kab_id);
            $this->audit('laporan_agregat_pdf', 'PD DMI export PDF agregat ' . $this->current_user->kabupaten_nama);

            $html = $this->load->view('pdf/laporan_rekap', array(
                'is_aggregate'   => TRUE,
                'aggregate_rows' => $agg,
                'rows'           => array(),
                'wilayah_label'  => strtoupper($this->current_user->kabupaten_nama),
                'current_user'   => $this->current_user,
                'logo_dmi'       => image_to_base64('assets/img/logo-dmi-kalteng.png'),
                'printed_at'     => date('Y-m-d H:i:s')
            ), TRUE);
            $this->pdf_generator->stream($html, 'Rekap-Agregat-DMI-' . date('Ymd') . '.pdf', 'A4', 'landscape');
            return;
        }

        $scope   = $this->get_scope();
        $filters = $this->_collect_filters();
        $rows    = $this->Rumah_ibadah_model->get_for_export($filters, $scope);
        $this->audit('laporan_lengkap_pdf', 'Super Admin export PDF (' . count($rows) . ' baris)');

        $wilayah_label = 'PROVINSI KALIMANTAN TENGAH';
        if (!empty($filters['kabupaten_kota_id'])) {
            $kb = $this->Wilayah_model->get_kabupaten($filters['kabupaten_kota_id']);
            if ($kb) $wilayah_label = strtoupper($kb->nama);
        }
        if (!empty($filters['kecamatan_id'])) {
            $kc = $this->Wilayah_model->get_kecamatan($filters['kecamatan_id']);
            if ($kc) $wilayah_label .= ' — KECAMATAN ' . strtoupper($kc->nama);
        }

        $html = $this->load->view('pdf/laporan_rekap', array(
            'is_aggregate'   => FALSE,
            'aggregate_rows' => array(),
            'rows'           => $rows,
            'wilayah_label'  => $wilayah_label,
            'filters'        => $filters,
            'current_user'   => $this->current_user,
            'logo_dmi'       => image_to_base64('assets/img/logo-dmi-kalteng.png'),
            'printed_at'     => date('Y-m-d H:i:s')
        ), TRUE);
        $this->pdf_generator->stream($html, 'Laporan-PW-DMI-Prov-Kalteng-' . date('Ymd-His') . '.pdf', 'A4', 'landscape');
    }
}
