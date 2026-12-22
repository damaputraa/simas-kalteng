<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Buku Kas Digital Masjid — Super Admin & Admin Masjid ONLY (403 untuk PD DMI Kab/Kota)
 */
class Kas extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_masjid'));
        $this->load->model('Kas_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope = $this->get_scope();
        $mid = ($this->current_user->role_slug === 'admin_masjid')
            ? (int)$this->current_user->rumah_ibadah_id
            : (int)$this->input->get('rumah_ibadah_id');

        $filters = array(
            'rumah_ibadah_id' => $mid,
            'jenis'           => trim((string)$this->input->get('jenis', TRUE)),
            'bulan'           => trim((string)$this->input->get('bulan', TRUE))
        );

        $this->render_admin('admin/kas/index', array(
            'active_menu'   => 'kas',
            'page_title'    => 'Buku Kas Digital Masjid',
            'items'         => $this->Kas_model->list_by_scope($scope, $filters),
            'summary'       => $this->Kas_model->get_summary($mid ?: NULL),
            'masjids'       => $this->Rumah_ibadah_model->get_dropdown_list($scope),
            'kat_masuk'     => Kas_model::kategori_pemasukan(),
            'kat_keluar'    => Kas_model::kategori_pengeluaran(),
            'filters'       => $filters
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/kas'); return; }
        $mid = ($this->current_user->role_slug === 'admin_masjid')
            ? (int)$this->current_user->rumah_ibadah_id
            : (int)$this->input->post('rumah_ibadah_id');

        $tanggal  = trim((string)$this->input->post('tanggal', TRUE));
        $jenis    = ($this->input->post('jenis') === 'pengeluaran') ? 'pengeluaran' : 'pemasukan';
        $kategori = trim((string)$this->input->post('kategori', TRUE));
        $nominal  = (float)preg_replace('/[^\d.]/', '', (string)$this->input->post('nominal'));
        $ket      = trim((string)$this->input->post('keterangan', TRUE));

        if ($mid <= 0 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || $kategori === '' || $nominal <= 0) {
            $this->session->set_flashdata('error', 'Masjid, tanggal, kategori, dan nominal (> 0) wajib diisi.');
            redirect('admin/kas');
            return;
        }

        $bukti_path = NULL;
        if (!empty($_FILES['bukti']['name']) && $_FILES['bukti']['error'] !== UPLOAD_ERR_NO_FILE) {
            $this->load->library('Safe_upload');
            $err = '';
            $sv = $this->safe_upload->save_document($_FILES['bukti'], 'assets/uploads/kas', 'kas_' . $mid, $err);
            if ($sv === FALSE) {
                $this->session->set_flashdata('error', $err);
                redirect('admin/kas');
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
        redirect('admin/kas');
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/kas'); return; }
        $row = $this->Kas_model->get_by_id((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $this->Kas_model->delete((int)$id);
        $this->audit('kas_hapus', 'Hapus transaksi kas #' . (int)$id);
        $this->session->set_flashdata('success', 'Transaksi kas berhasil dihapus.');
        redirect('admin/kas');
    }

    public function export_excel()
    {
        $scope = $this->get_scope();
        $mid = ($this->current_user->role_slug === 'admin_masjid')
            ? (int)$this->current_user->rumah_ibadah_id
            : (int)$this->input->get('rumah_ibadah_id');
        $rows = $this->Kas_model->list_by_scope($scope, array('rumah_ibadah_id' => $mid));

        $this->load->library('Xlsx_exporter');
        $headers = array('No', 'Tanggal', 'Masjid / Mushalla', 'Jenis', 'Kategori', 'Nominal (Rp)', 'Keterangan', 'Pencatat');
        $data = array();
        foreach ($rows as $i => $r) {
            $data[] = array($i + 1, $r->tanggal, $r->masjid_nama, strtoupper($r->jenis), $r->kategori, (float)$r->nominal, $r->keterangan ?: '-', $r->pencatat ?: '-');
        }
        $this->xlsx_exporter->download(
            'Buku-Kas-Masjid-PW-DMI-Kalteng-' . date('Ymd') . '.xlsx',
            'LAPORAN BUKU KAS DIGITAL MASJID - PW DMI PROV KALTENG',
            'Diekspor ' . format_tanggal_indo(date('Y-m-d H:i:s'), TRUE),
            $headers, $data
        );
    }
}
