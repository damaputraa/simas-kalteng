<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Buku Kas Digital per Masjid / Mushalla — Super Admin & Admin Masjid ONLY (403 untuk PD DMI Kab/Kota)
 * - Super Admin tanpa rumah_ibadah_id -> Daftar Kas Keuangan Masing-Masing Masjid & Mushalla
 * - Super Admin dengan rumah_ibadah_id -> Buku Kas khusus Masjid/Mushalla tersebut
 * - Admin Masjid -> Otomatis terkunci pada Buku Kas Masjid sendiri
 */
class Kas extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_masjid'));
        $this->require_feature('kas');
        $this->load->model('Kas_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope    = $this->get_scope();
        $is_super = is_prov_admin($this->current_user->role_slug);
        $mid      = $is_super
            ? (int)$this->input->get('rumah_ibadah_id')
            : (int)$this->current_user->rumah_ibadah_id;

        // Admin Prov. / Dewaman: bila belum memilih masjid/mushalla, tampilkan rekap kas per unit + filter dinamis
        if ($is_super && $mid <= 0) {
            $jenis_filter = trim((string)$this->input->get('jenis', TRUE));
            if (!in_array($jenis_filter, array('Masjid', 'Mushalla'), TRUE)) {
                $jenis_filter = '';
            }
            $rows           = $this->Kas_model->summary_per_masjid($scope, $jenis_filter);
            $active_summary = $this->Kas_model->get_summary(NULL, $jenis_filter);
            $sum_all        = $this->Kas_model->get_summary(NULL, '');
            $sum_masjid     = $this->Kas_model->get_summary(NULL, 'Masjid');
            $sum_mushalla   = $this->Kas_model->get_summary(NULL, 'Mushalla');

            $cnt_masjid   = (int)$this->db->where('jenis', 'Masjid')->count_all_results('rumah_ibadah');
            $cnt_mushalla = (int)$this->db->where('jenis', 'Mushalla')->count_all_results('rumah_ibadah');

            $this->render_admin('admin/kas/overview', array(
                'active_menu'      => 'kas',
                'page_title'       => 'Kas Keuangan per Masjid & Mushalla',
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
            'summary'     => $this->Kas_model->get_summary($mid ?: NULL),
            'masjids'     => $is_super ? $this->Rumah_ibadah_model->get_dropdown_list($scope) : array(),
            'kat_masuk'   => Kas_model::kategori_pemasukan(),
            'kat_keluar'  => Kas_model::kategori_pengeluaran(),
            'filters'     => $filters
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/kas'); return; }
        // Admin Prov. (PW DMI) & Dewaman hanya boleh MELIHAT kas masjid, tidak boleh mengubah nominal/transaksi
        if ($this->current_user->role_slug !== 'admin_masjid') {
            $mid_back = (int)$this->input->post('rumah_ibadah_id');
            $this->session->set_flashdata('error', 'Admin Prov. (PW DMI) hanya memiliki akses lihat (read-only) untuk Buku Kas Masjid.');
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
            $this->session->set_flashdata('error', 'Admin Prov. (PW DMI) hanya memiliki akses lihat (read-only) untuk Buku Kas Masjid.');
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
        $rows = $this->Kas_model->list_by_scope($scope, array('rumah_ibadah_id' => $mid));
        $masjid = $mid > 0 ? $this->Rumah_ibadah_model->get_detail($mid, FALSE) : NULL;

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
}
