<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Bank Template Surat & Administrasi Otomatis (Kop Surat Masjid -> PDF)
 */
class Surat extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota', 'admin_masjid'));
        $this->require_feature('surat_otomatis');
        $this->load->model('Takmir_ops_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $scope  = $this->get_scope();
        $is_msj = ($this->current_user->role_slug === 'admin_masjid');
        $masjid_saya = $is_msj ? $this->Rumah_ibadah_model->get_detail((int)$this->current_user->rumah_ibadah_id, FALSE) : NULL;
        $items = $this->Takmir_ops_model->list_surat($scope);
        $templates = Takmir_ops_model::surat_templates();
        $next_no = str_pad(count($items) + 1, 3, '0', STR_PAD_LEFT) . '/DKM/' . date('m') . '/' . date('Y');

        $this->render_admin('admin/surat/index', array(
            'active_menu' => 'surat_otomatis',
            'page_title'  => 'Bank Template Surat & Administrasi Otomatis',
            'items'       => $items,
            'templates'   => $templates,
            'masjid_saya' => $masjid_saya,
            'masjids'     => !$is_msj ? $this->Rumah_ibadah_model->get_dropdown_list($scope) : array(),
            'next_no'     => $next_no
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/surat'); return; }
        $is_msj = ($this->current_user->role_slug === 'admin_masjid');
        $mid = $is_msj ? (int)$this->current_user->rumah_ibadah_id : (int)$this->input->post('rumah_ibadah_id');
        $masjid = $this->Rumah_ibadah_model->get_detail($mid, FALSE);
        if (!$masjid) {
            $this->session->set_flashdata('error', 'Masjid / Mushalla wajib dipilih.');
            redirect('admin/surat');
            return;
        }
        $this->assert_record_in_scope($masjid, FALSE);

        $templates = Takmir_ops_model::surat_templates();
        $jenis     = trim((string)$this->input->post('jenis_surat', TRUE));
        if (!isset($templates[$jenis])) $jenis = 'undangan_rapat';

        $nomor   = trim((string)$this->input->post('nomor_surat', TRUE));
        $tgl     = trim((string)$this->input->post('tanggal_surat', TRUE));
        $perihal = trim((string)$this->input->post('perihal', TRUE));
        if ($nomor === '' || $perihal === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl)) {
            $this->session->set_flashdata('error', 'Nomor surat, tanggal, dan perihal wajib diisi.');
            redirect('admin/surat');
            return;
        }

        $isi_data = array(
            'hari_tanggal'   => trim((string)$this->input->post('hari_tanggal', TRUE)),
            'waktu_acara'    => trim((string)$this->input->post('waktu_acara', TRUE)),
            'tempat_acara'   => trim((string)$this->input->post('tempat_acara', TRUE)),
            'nama_personel'  => trim((string)$this->input->post('nama_personel', TRUE)),
            'jabatan_peran'  => trim((string)$this->input->post('jabatan_peran', TRUE)),
            'masa_bakti'     => trim((string)$this->input->post('masa_bakti', TRUE)),
            'nominal_ajuan'  => trim((string)$this->input->post('nominal_ajuan', TRUE)),
            'isi_paragraf'   => trim((string)$this->input->post('isi_paragraf', TRUE))
        );

        $new_id = $this->Takmir_ops_model->save_surat(array(
            'rumah_ibadah_id'       => $mid,
            'jenis_surat'           => $jenis,
            'nomor_surat'           => mb_substr($nomor, 0, 120),
            'tanggal_surat'         => $tgl,
            'perihal'               => mb_substr($perihal, 0, 220),
            'kepada'                => trim((string)$this->input->post('kepada', TRUE)) ?: NULL,
            'isi_data_json'         => json_encode($isi_data),
            'penandatangan_nama'    => trim((string)$this->input->post('penandatangan_nama', TRUE)) ?: ($masjid->nama_ketua_takmir ?: 'Ketua Takmir'),
            'penandatangan_jabatan' => trim((string)$this->input->post('penandatangan_jabatan', TRUE)) ?: 'Ketua Takmir',
            'sekretaris_nama'       => trim((string)$this->input->post('sekretaris_nama', TRUE)) ?: NULL,
            'created_by'            => (int)$this->current_user->id
        ));

        $this->audit('surat_buat', 'Buat surat #' . $new_id . ' (' . $jenis . '): ' . $nomor);
        $this->session->set_flashdata('success', 'Surat resmi berhasil dibuat! Klik tombol Cetak PDF pada daftar surat di bawah.');
        redirect('admin/surat');
    }

    public function pdf($id)
    {
        $row = $this->Takmir_ops_model->get_surat((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $this->load->library('Pdf_generator');

        $isi = json_decode((string)$row->isi_data_json, TRUE);
        if (!is_array($isi)) $isi = array();

        $html = $this->load->view('pdf/surat_masjid', array(
            'surat'    => $row,
            'isi'      => $isi,
            'logo_dmi' => image_to_base64('assets/img/logo-dmi-kalteng.png')
        ), TRUE);

        $this->pdf_generator->stream($html, 'Surat-' . slugify($row->nomor_surat) . '.pdf', 'A4', 'portrait');
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/surat'); return; }
        $row = $this->Takmir_ops_model->get_surat((int)$id);
        $this->assert_record_in_scope($row, TRUE);
        $this->Takmir_ops_model->delete_surat((int)$id);
        $this->session->set_flashdata('success', 'Arsip surat berhasil dihapus.');
        redirect('admin/surat');
    }
}
