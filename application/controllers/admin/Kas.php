<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Buku Kas Digital per Masjid / Mushalla — Admin Prov. (PW DMI), Admin Kab/Kota (PD DMI), & Admin Masjid
 * - Admin Prov. / Dewaman (tanpa rumah_ibadah_id) -> Rekap Kas semua Masjid & Mushalla se-Kalteng (read-only)
 * - Admin Kab/Kota (PD DMI) -> Rekap & Buku Kas khusus Masjid & Mushalla di wilayah Kab/Kota sendiri (read-only, RLS ketat)
 * - Admin Masjid -> Otomatis terkunci pada Buku Kas Masjid sendiri (bisa catat/hapus transaksi)
 */
class Kas extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $this->require_feature('kas');
        $this->load->model('Kas_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope      = $this->get_scope();
        $is_super   = is_prov_admin($this->current_user->role_slug);
        $is_kab     = ($this->current_user->role_slug === 'admin_kabkota');
        $is_monitor = ($is_super || $is_kab);
        $mid        = $is_monitor
            ? (int)$this->input->get('rumah_ibadah_id')
            : (int)$this->current_user->rumah_ibadah_id;

        // Admin Prov. / Dewaman & Admin Kab/Kota: bila belum memilih masjid/mushalla, tampilkan rekap kas per unit sesuai wilayah
        if ($is_monitor && $mid <= 0) {
            $jenis_filter = trim((string)$this->input->get('jenis', TRUE));
            if (!in_array($jenis_filter, array('Masjid', 'Mushalla'), TRUE)) {
                $jenis_filter = '';
            }
            $rows           = $this->Kas_model->summary_per_masjid($scope, $jenis_filter);
            $active_summary = $this->Kas_model->get_summary(NULL, $jenis_filter, $scope);
            $sum_all        = $this->Kas_model->get_summary(NULL, '', $scope);
            $sum_masjid     = $this->Kas_model->get_summary(NULL, 'Masjid', $scope);
            $sum_mushalla   = $this->Kas_model->get_summary(NULL, 'Mushalla', $scope);

            $this->db->where('jenis', 'Masjid');
            if (!empty($scope['kabupaten_kota_id'])) {
                $this->db->where('kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
            }
            $cnt_masjid = (int)$this->db->count_all_results('rumah_ibadah');

            $this->db->where('jenis', 'Mushalla');
            if (!empty($scope['kabupaten_kota_id'])) {
                $this->db->where('kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
            }
            $cnt_mushalla = (int)$this->db->count_all_results('rumah_ibadah');

            $this->render_admin('admin/kas/overview', array(
                'active_menu'      => 'kas',
                'page_title'       => $is_kab ? ('Kas Keuangan Wilayah — ' . $this->current_user->kabupaten_nama) : 'Kas Keuangan per Masjid & Mushalla',
                'rows'             => $rows,
                'jenis_filter'     => $jenis_filter,
                'global_summary'   => $active_summary,
                'summary_all'      => $sum_all,
                'summary_masjid'   => $sum_masjid,
                'summary_mushalla' => $sum_mushalla,
                'cnt_masjid'       => $cnt_masjid,
                'cnt_mushalla'     => $cnt_mushalla
            ));
            return;
        }

        $masjid = ($mid > 0) ? $this->Rumah_ibadah_model->get_detail($mid, FALSE) : NULL;
        if ($mid > 0 && !$masjid) {
            show_404();
            return;
        }
        // Kunci RLS ketat: PD DMI Kab/Kota hanya boleh melihat buku kas Masjid/Mushalla di wilayah Kab/Kota sendiri!
        if ($masjid && $is_kab) {
            $this->assert_record_in_scope($masjid, FALSE);
        }

        $filters = array(
            'rumah_ibadah_id' => $mid,
            'jenis'           => trim((string)$this->input->get('jenis', TRUE)),
            'bulan'           => trim((string)$this->input->get('bulan', TRUE))
        );

        $this->render_admin('admin/kas/index', array(
            'active_menu' => 'kas',
            'page_title'  => $masjid ? ('Buku Kas — ' . $masjid->nama) : 'Buku Kas Digital Masjid',
            'masjid'      => $masjid,
            'items'       => $this->Kas_model->list_by_scope($scope, $filters),
            'summary'     => $this->Kas_model->get_summary($mid ?: NULL, '', $scope),
            'masjids'     => $is_monitor ? $this->Rumah_ibadah_model->get_dropdown_list($scope) : array(),
            'kat_masuk'   => Kas_model::kategori_pemasukan(),
            'kat_keluar'  => Kas_model::kategori_pengeluaran(),
            'filters'     => $filters
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/kas'); return; }
        // Admin Prov. (PW DMI), Dewaman & Admin Kab/Kota (PD DMI) hanya boleh MELIHAT kas masjid, tidak boleh mengubah nominal/transaksi
        if ($this->current_user->role_slug !== 'admin_masjid') {
            $mid_back = (int)$this->input->post('rumah_ibadah_id');
            $this->session->set_flashdata('error', 'Admin Prov. (PW DMI) dan Admin Kab/Kota (PD DMI) hanya memiliki akses lihat (read-only) untuk Buku Kas Masjid.');
            redirect($mid_back > 0 ? ('admin/kas?rumah_ibadah_id=' . $mid_back) : 'admin/kas');
            return;
        }
        $mid = (int)$this->current_user->rumah_ibadah_id;
        $back_url = 'admin/kas';

        $tanggal  = trim((string)$this->input->post('tanggal', TRUE));
        $jenis    = ($this->input->post('jenis') === 'pengeluaran') ? 'pengeluaran' : 'pemasukan';
        $kategori = trim((string)$this->input->post('kategori', TRUE));
        $nominal  = (float)preg_replace('/[^\d.]/', '', (string)$this->input->post('nominal'));
        $ket      = trim((string)$this->input->post('keterangan', TRUE));

        if ($mid <= 0 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || $kategori === '' || $nominal <= 0) {
            $this->session->set_flashdata('error', 'Masjid/Mushalla, tanggal, kategori, dan nominal (> 0) wajib diisi.');
            redirect($back_url);
            return;
        }

        $bukti_path = NULL;
        if (!empty($_FILES['bukti']['name']) && $_FILES['bukti']['error'] !== UPLOAD_ERR_NO_FILE) {
            $this->load->library('Safe_upload');
            $err = '';
            $sv = $this->safe_upload->save_document($_FILES['bukti'], 'assets/uploads/kas', 'kas_' . $mid, $err);
            if ($sv === FALSE) {
                $this->session->set_flashdata('error', $err);
                redirect($back_url);
                return;
            }
            $bukti_path = $sv;
        }

        $this->Kas_model->create(array(
            'rumah_ibadah_id' => $mid,
            'tanggal'         => $tanggal,
            'jenis'           => $jenis,
            'kategori'        => mb_substr($kategori, 0, 80),
            'nominal'         => $nominal,
            'keterangan'      => $ket !== '' ? mb_substr($ket, 0, 255) : NULL,
            'bukti_path'      => $bukti_path,
            'created_by'      => (int)$this->current_user->id
        ));

        $this->audit('kas_tambah', ucfirst($jenis) . ' ' . format_rupiah($nominal) . ' Masjid #' . $mid);
        $this->session->set_flashdata('success', 'Transaksi kas berhasil dicatat.');
        redirect($back_url);
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/kas'); return; }
        if ($this->current_user->role_slug !== 'admin_masjid') {
            $this->session->set_flashdata('error', 'Admin Prov. (PW DMI) dan Admin Kab/Kota (PD DMI) hanya memiliki akses lihat (read-only) untuk Buku Kas Masjid.');
            redirect('admin/kas');
            return;
        }
        $row = $this->Kas_model->get_by_id((int)$id);
        $this->assert_record_in_scope($row, TRUE);

        $this->Kas_model->delete((int)$id);
        $this->audit('kas_hapus', 'Hapus transaksi kas #' . (int)$id);
        $this->session->set_flashdata('success', 'Transaksi kas berhasil dihapus.');
        redirect('admin/kas');
    }

    public function export_excel()
    {
        $this->require_feature('kas_export_excel');
        $scope = $this->get_scope();
        $mid = ($this->current_user->role_slug === 'admin_masjid')
            ? (int)$this->current_user->rumah_ibadah_id
            : (int)$this->input->get('rumah_ibadah_id');
        $masjid = $mid > 0 ? $this->Rumah_ibadah_model->get_detail($mid, FALSE) : NULL;
        if ($masjid && $this->current_user->role_slug === 'admin_kabkota') {
            $this->assert_record_in_scope($masjid, FALSE);
        }
        $rows = $this->Kas_model->list_by_scope($scope, array('rumah_ibadah_id' => $mid));

        $this->load->library('Xlsx_exporter');
        $headers = array('No', 'Tanggal', 'Masjid / Mushalla', 'Jenis', 'Kategori', 'Nominal (Rp)', 'Keterangan', 'Pencatat');
        $data = array();
        foreach ($rows as $i => $r) {
            $data[] = array($i + 1, $r->tanggal, $r->masjid_nama, strtoupper($r->jenis), $r->kategori, (float)$r->nominal, $r->keterangan ?: '-', $r->pencatat ?: '-');
        }
        $fname = $masjid
            ? ('Buku-Kas-' . slugify($masjid->nama) . '-' . date('Ymd') . '.xlsx')
            : ('Buku-Kas-Semua-Masjid-PW-DMI-Kalteng-' . date('Ymd') . '.xlsx');
        $title = $masjid
            ? ('LAPORAN BUKU KAS — ' . strtoupper($masjid->nama))
            : 'LAPORAN BUKU KAS DIGITAL MASJID - PW DMI PROV KALTENG';

        $this->xlsx_exporter->download(
            $fname,
            $title,
            'Diekspor ' . format_tanggal_indo(date('Y-m-d H:i:s'), TRUE),
            $headers, $data
        );
    }

    /**
     * Generator Laporan Keuangan Mingguan / Jumat Otomatis (PDF siap cetak / tempel mading masjid)
     */
    public function laporan_jumat_pdf()
    {
        $this->require_feature('kas_laporan_jumat');
        $this->load->model('Takmir_ops_model');
        $this->load->library('Pdf_generator');

        $mid = ($this->current_user->role_slug === 'admin_masjid')
            ? (int)$this->current_user->rumah_ibadah_id
            : (int)$this->input->get('rumah_ibadah_id');
        if ($mid <= 0) {
            $this->session->set_flashdata('error', 'Pilih Masjid / Mushalla terlebih dahulu untuk mencetak Laporan Keuangan Jumat.');
            redirect('admin/kas');
            return;
        }
        $masjid = $this->Rumah_ibadah_model->get_detail($mid, FALSE);
        if (!$masjid) { show_404(); return; }
        $this->assert_record_in_scope($masjid, FALSE);

        $dari   = trim((string)$this->input->get('dari', TRUE));
        $sampai = trim((string)$this->input->get('sampai', TRUE));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) $sampai = date('Y-m-d');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari))   $dari   = date('Y-m-d', strtotime($sampai . ' -6 days'));

        $laporan = $this->Takmir_ops_model->get_kas_periode($mid, $dari, $sampai);
        $this->audit('kas_laporan_jumat_pdf', 'Cetak Laporan Keuangan Jumat PDF: ' . $masjid->nama . ' (' . $dari . ' s/d ' . $sampai . ')');

        $html = $this->load->view('pdf/kas_laporan_jumat', array(
            'masjid'     => $masjid,
            'laporan'    => $laporan,
            'logo_dmi'   => image_to_base64('assets/img/logo-dmi-kalteng.png'),
            'printed_at' => date('Y-m-d H:i:s')
        ), TRUE);

        $this->pdf_generator->stream($html, 'Laporan-Kas-Jumat-' . slugify($masjid->nama) . '-' . date('Ymd') . '.pdf', 'A4', 'portrait');
    }
}
