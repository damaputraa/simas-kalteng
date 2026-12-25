<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Laporan & Export Terperinci (Monitoring 4 Aspek):
 * 1. Data Masjid & Mushalla
 * 2. Rincian Jadwal & Kegiatan
 * 3. Rincian Pengajuan Dana & Berkas
 * 4. Riwayat Perubahan Identitas & Verifikasi
 *
 * - Admin Prov. (PW DMI) / Dewaman : Memantau seluruh 14 Kab/Kota & Masjid/Mushalla.
 * - Admin Kab/Kota (PD DMI)        : Tampilan & rincian sama seperti Provinsi, terkunci khusus wilayah Kab/Kota sendiri.
 */
class Laporan extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota'));
        $this->require_feature('laporan');
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Kegiatan_model');
        $this->load->model('Pengajuan_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
    }

    private function _collect_filters()
    {
        $scope  = $this->get_scope();
        $kab_id = ($scope['kabupaten_kota_id'] !== NULL)
            ? (int)$scope['kabupaten_kota_id']
            : (int)$this->input->get('kabupaten_kota_id');

        $dari   = trim((string)$this->input->get('dari', TRUE));
        $sampai = trim((string)$this->input->get('sampai', TRUE));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) $dari = '';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) $sampai = '';

        $tab = trim((string)$this->input->get('tab', TRUE));
        if (!in_array($tab, array('masjid', 'kegiatan', 'pengajuan', 'perubahan'), TRUE)) {
            $tab = 'masjid';
        }

        return array(
            'tab'               => $tab,
            'kabupaten_kota_id' => $kab_id,
            'kecamatan_id'      => (int)$this->input->get('kecamatan_id'),
            'rumah_ibadah_id'   => (int)$this->input->get('rumah_ibadah_id'),
            'jenis'             => $this->input->get('jenis', TRUE),
            'tipologi_id'       => (int)$this->input->get('tipologi_id'),
            'status_verifikasi' => $this->input->get('status_verifikasi', TRUE),
            'dari'              => $dari,
            'sampai'            => $sampai
        );
    }

    private function _load_datasets($filters, $scope)
    {
        $masjid_rows = $this->Rumah_ibadah_model->get_for_export($filters, $scope);
        if (!empty($filters['rumah_ibadah_id'])) {
            $masjid_rows = array_values(array_filter($masjid_rows, function ($r) use ($filters) {
                return (int)$r->id === (int)$filters['rumah_ibadah_id'];
            }));
        }

        $kegiatan_rows  = $this->Kegiatan_model->list_by_scope($scope, $filters);
        $pengajuan_rows = $this->Pengajuan_model->list_admin($scope, '', '', '', $filters);
        $perubahan_rows = $this->Rumah_ibadah_model->get_perubahan_logs($scope, $filters);

        $total_ajukan = 0.0;
        $total_setuju = 0.0;
        foreach ($pengajuan_rows as $pj) {
            $total_ajukan += (float)$pj->nominal_diajukan;
            $total_setuju += (float)$pj->nominal_disetujui;
        }

        return array(
            'masjid_rows'    => $masjid_rows,
            'kegiatan_rows'  => $kegiatan_rows,
            'pengajuan_rows' => $pengajuan_rows,
            'perubahan_rows' => $perubahan_rows,
            'totals'         => array(
                'masjid'       => count($masjid_rows),
                'kegiatan'     => count($kegiatan_rows),
                'pengajuan'    => count($pengajuan_rows),
                'perubahan'    => count($perubahan_rows),
                'total_ajukan' => $total_ajukan,
                'total_setuju' => $total_setuju
            )
        );
    }

    public function index()
    {
        $role     = $this->current_user->role_slug;
        $scope    = $this->get_scope();
        $filters  = $this->_collect_filters();
        $datasets = $this->_load_datasets($filters, $scope);

        $page_title = ($role === 'admin_kabkota')
            ? 'Laporan & Monitoring Wilayah — ' . $this->current_user->kabupaten_nama
            : 'Laporan & Monitoring Provinsi (PW DMI Kalteng)';

        $this->render_admin('admin/laporan/index', array(
            'active_menu'    => 'laporan',
            'page_title'     => $page_title,
            'active_tab'     => $filters['tab'],
            'filters'        => $filters,
            'masjid_rows'    => $datasets['masjid_rows'],
            'kegiatan_rows'  => $datasets['kegiatan_rows'],
            'pengajuan_rows' => $datasets['pengajuan_rows'],
            'perubahan_rows' => $datasets['perubahan_rows'],
            'totals'         => $datasets['totals'],
            'kabupatens'     => $this->Wilayah_model->get_all_kabupaten($scope),
            'masjids'        => $this->Rumah_ibadah_model->get_dropdown_list($scope),
            'tipologis'      => $this->Master_model->get_tipologi()
        ));
    }

    public function export_excel()
    {
        $this->require_feature('laporan_export_excel');
        $scope    = $this->get_scope();
        $filters  = $this->_collect_filters();
        $tab      = $filters['tab'];
        $datasets = $this->_load_datasets($filters, $scope);
        $this->load->library('Xlsx_exporter');

        $wilayah_tag = ($this->current_user->role_slug === 'admin_kabkota')
            ? strtoupper($this->current_user->kabupaten_nama)
            : 'PROVINSI KALIMANTAN TENGAH';
        $subtitle = 'Wilayah: ' . $wilayah_tag . ' | Dicetak ' . format_tanggal_indo(date('Y-m-d H:i:s'), TRUE) . ' oleh ' . $this->current_user->nama_lengkap;

        if ($tab === 'kegiatan') {
            $headers = array('No', 'Tanggal', 'Waktu', 'Status Pelaksanaan', 'Jenis', 'Masjid / Mushalla', 'Kabupaten/Kota', 'Kategori', 'Judul Kegiatan', 'Penceramah / Khatib', 'Lokasi', 'Keterangan');
            $sheet_rows = array();
            foreach ($datasets['kegiatan_rows'] as $i => $kg) {
                $st = kegiatan_status_info($kg->tanggal, $kg->waktu);
                $sheet_rows[] = array(
                    $i + 1, $kg->tanggal, $kg->waktu ?: '-', $st['label'], $kg->jenis_ri, $kg->masjid_nama,
                    $kg->kabupaten_nama ?: '-', $kg->kategori, $kg->judul, $kg->penceramah ?: '-', $kg->lokasi ?: '-', $kg->keterangan ?: '-'
                );
            }
            $this->audit('laporan_kegiatan_excel', 'Export Excel Rincian Kegiatan (' . count($sheet_rows) . ' baris)');
            $this->xlsx_exporter->download('Laporan-Kegiatan-DMI-' . date('Ymd-His') . '.xlsx', 'LAPORAN RINCIAN KEGIATAN MASJID & MUSHALLA - ' . $wilayah_tag, $subtitle, $headers, $sheet_rows);
            return;
        }

        if ($tab === 'pengajuan') {
            $headers = array('No', 'Kode Tiket', 'Tanggal', 'Masjid / Mushalla', 'Kabupaten/Kota', 'Kategori', 'Judul Pengajuan', 'Nominal Diajukan (Rp)', 'Nominal Disetujui (Rp)', 'Status Alur', 'LPJ', 'Catatan Kab/Kota', 'Catatan Provinsi');
            $sheet_rows = array();
            $st_map = Pengajuan_model::all_statuses();
            foreach ($datasets['pengajuan_rows'] as $i => $pj) {
                $sheet_rows[] = array(
                    $i + 1, $pj->kode_tiket, $pj->created_at, $pj->nama_masjid, $pj->kabupaten_nama ?: '-',
                    $pj->kategori, $pj->judul, (float)$pj->nominal_diajukan, (float)$pj->nominal_disetujui,
                    isset($st_map[$pj->status]) ? $st_map[$pj->status] : $pj->status,
                    !empty($pj->lpj_file_path) ? 'Sudah Unggah' : 'Belum',
                    $pj->catatan_kabkota ?: '-', $pj->catatan_admin ?: '-'
                );
            }
            $this->audit('laporan_pengajuan_excel', 'Export Excel Rincian Pengajuan (' . count($sheet_rows) . ' baris)');
            $this->xlsx_exporter->download('Laporan-Pengajuan-Dana-DMI-' . date('Ymd-His') . '.xlsx', 'LAPORAN RINCIAN PENGAJUAN DANA & BERKAS - ' . $wilayah_tag, $subtitle, $headers, $sheet_rows);
            return;
        }

        if ($tab === 'perubahan') {
            $headers = array('No', 'Waktu', 'Kode Registrasi', 'Masjid / Mushalla', 'Kabupaten/Kota', 'Aksi', 'Status Sebelum', 'Status Sesudah', 'Petugas', 'Peran', 'Keterangan Perubahan / Verifikasi');
            $sheet_rows = array();
            foreach ($datasets['perubahan_rows'] as $i => $lg) {
                $sheet_rows[] = array(
                    $i + 1, $lg->created_at, $lg->kode_registrasi, $lg->rumah_ibadah_nama, $lg->kabupaten_nama,
                    strtoupper($lg->aksi), $lg->status_sebelum ?: '-', $lg->status_sesudah,
                    $lg->actor_nama ?: '-', $lg->actor_role_slug ? role_display_label($lg->actor_role_slug) : '-',
                    $lg->catatan ?: '-'
                );
            }
            $this->audit('laporan_perubahan_excel', 'Export Excel Perubahan Identitas (' . count($sheet_rows) . ' baris)');
            $this->xlsx_exporter->download('Laporan-Perubahan-Identitas-DMI-' . date('Ymd-His') . '.xlsx', 'LAPORAN PERUBAHAN IDENTITAS & VERIFIKASI PROFIL - ' . $wilayah_tag, $subtitle, $headers, $sheet_rows);
            return;
        }

        // Default tab: masjid
        $rows = $datasets['masjid_rows'];
        $this->audit('laporan_masjid_excel', 'Export Excel Data Masjid (' . count($rows) . ' baris)');
        $headers = array(
            'No', 'Kode Registrasi', 'Jenis', 'Tipologi', 'Nama Masjid / Mushalla', 'Tahun Berdiri',
            'Kondisi Fisik', 'Alamat', 'Kelurahan / Desa', 'Kecamatan', 'Kabupaten / Kota',
            'Luas Tanah (m2)', 'Luas Bangunan (m2)', 'Status Tanah', 'Daya Tampung',
            'Pengurus', 'Imam Tetap', 'Imam Pengganti', 'Khatib', 'Muadzin', 'Marbot/Kaum', 'Ketua Takmir', 'No. Telepon', 'Status'
        );
        $sheet_rows = array();
        foreach ($rows as $i => $r) {
            $sheet_rows[] = array(
                $i + 1, $r->kode_registrasi, $r->jenis, $r->tipologi_nama, $r->nama,
                $r->tahun_berdiri ? (int)$r->tahun_berdiri : '', $r->kondisi_fisik,
                $r->alamat, $r->kelurahan_nama, $r->kecamatan_nama, $r->kabupaten_nama,
                (float)$r->luas_tanah, (float)$r->luas_bangunan, $r->status_tanah_nama ?: '-', (int)$r->daya_tampung,
                (int)$r->jumlah_pengurus, (int)$r->jumlah_imam, (int)(isset($r->jumlah_imam_pengganti) ? $r->jumlah_imam_pengganti : 0),
                (int)$r->jumlah_khatib, (int)$r->jumlah_muadzin, (int)$r->jumlah_marbot,
                $r->nama_ketua_takmir ?: '-', $r->no_telp ?: '-', strtoupper($r->status_verifikasi)
            );
        }

        $this->xlsx_exporter->download(
            'Laporan-Masjid-Mushalla-DMI-' . date('Ymd-His') . '.xlsx',
            'REKAPITULASI DATA MASJID & MUSHALLA - ' . $wilayah_tag,
            $subtitle,
            $headers, $sheet_rows
        );
    }

    public function export_pdf()
    {
        $this->require_feature('laporan_export_pdf');
        $scope    = $this->get_scope();
        $filters  = $this->_collect_filters();
        $tab      = $filters['tab'];
        $datasets = $this->_load_datasets($filters, $scope);
        $this->load->library('Pdf_generator');

        $wilayah_label = ($this->current_user->role_slug === 'admin_kabkota')
            ? strtoupper($this->current_user->kabupaten_nama)
            : 'PROVINSI KALIMANTAN TENGAH';
        if (!empty($filters['kabupaten_kota_id']) && is_prov_admin($this->current_user->role_slug)) {
            $kb = $this->Wilayah_model->get_kabupaten($filters['kabupaten_kota_id']);
            if ($kb) $wilayah_label = strtoupper($kb->nama);
        }
        if (!empty($filters['kecamatan_id'])) {
            $kc = $this->Wilayah_model->get_kecamatan($filters['kecamatan_id']);
            if ($kc) $wilayah_label .= ' — KECAMATAN ' . strtoupper($kc->nama);
        }

        $this->audit('laporan_pdf_' . $tab, 'Export PDF tab=' . $tab . ' wilayah=' . $wilayah_label);

        $html = $this->load->view('pdf/laporan_rekap', array(
            'active_tab'     => $tab,
            'masjid_rows'    => $datasets['masjid_rows'],
            'kegiatan_rows'  => $datasets['kegiatan_rows'],
            'pengajuan_rows' => $datasets['pengajuan_rows'],
            'perubahan_rows' => $datasets['perubahan_rows'],
            'totals'         => $datasets['totals'],
            'wilayah_label'  => $wilayah_label,
            'filters'        => $filters,
            'current_user'   => $this->current_user,
            'logo_dmi'       => image_to_base64('assets/img/logo-dmi-kalteng.png'),
            'printed_at'     => date('Y-m-d H:i:s')
        ), TRUE);

        $this->pdf_generator->stream($html, 'Laporan-' . ucfirst($tab) . '-DMI-' . date('Ymd-His') . '.pdf', 'A4', 'landscape');
    }
}
