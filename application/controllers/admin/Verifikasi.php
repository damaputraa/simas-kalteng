<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Verifikasi Final Profil Masjid & Mushalla — HANYA Super Admin PW DMI Prov Kalteng
 */
class Verifikasi extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles('super_admin');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $status = $this->input->get('status', TRUE);
        if (!in_array($status, array('menunggu', 'disetujui', 'ditolak'), TRUE)) {
            $status = 'menunggu';
        }
        $scope = $this->get_scope();

        $this->render_admin('admin/verifikasi/index', array(
            'active_menu' => 'verifikasi',
            'page_title'  => 'Verifikasi Profil Masjid',
            'status_tab'  => $status,
            'stats'       => $this->Rumah_ibadah_model->get_summary_stats($scope, FALSE),
            'items'       => $this->Rumah_ibadah_model->get_verification_queue($scope, $status)
        ));
    }

    public function review($id)
    {
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        if (!$record) { show_404(); return; }

        $this->render_admin('admin/verifikasi/review', array(
            'active_menu' => 'verifikasi',
            'page_title'  => 'Tinjau Verifikasi: ' . $record->nama,
            'record'      => $record
        ));
    }

    public function process($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { show_error('Metode tidak diizinkan.', 405); return; }
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        if (!$record) { show_404(); return; }

        $decision = $this->input->post('decision', TRUE);
        $catatan  = trim((string)$this->input->post('catatan', TRUE));

        if (!in_array($decision, array('setujui', 'tolak'), TRUE)) {
            $this->session->set_flashdata('error', 'Keputusan verifikasi tidak valid.');
            redirect('admin/verifikasi/tinjau/' . $record->id);
            return;
        }
        if ($decision === 'tolak' && $catatan === '') {
            $this->session->set_flashdata('error', 'Catatan alasan penolakan wajib diisi agar Admin Masjid dapat memperbaiki data.');
            redirect('admin/verifikasi/tinjau/' . $record->id);
            return;
        }
        if ($catatan === '') {
            $catatan = 'Data diverifikasi dan disetujui oleh Super Admin PW DMI Prov Kalteng.';
        }

        $this->Rumah_ibadah_model->verify((int)$record->id, $decision, $catatan, (int)$this->current_user->id);
        $this->audit('verifikasi_' . $decision, 'Masjid #' . (int)$record->id . ' (' . $record->nama . '): ' . $catatan);

        $label = ($decision === 'setujui') ? 'DISETUJUI dan dipublikasikan ke portal publik' : 'DITOLAK dengan catatan perbaikan';
        $this->session->set_flashdata('success', 'Profil "' . $record->nama . '" berhasil ' . $label . '.');
        redirect('admin/verifikasi');
    }
}
