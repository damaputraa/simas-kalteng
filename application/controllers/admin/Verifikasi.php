<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Verifikasi extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles(array('super_admin', 'admin_kabkota'));
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $status = $this->input->get('status', TRUE);
        if (!in_array($status, array('menunggu', 'disetujui', 'ditolak'), TRUE)) {
            $status = 'menunggu';
        }

        $scope = $this->get_scope();
        $stats = $this->Rumah_ibadah_model->get_summary_stats($scope, FALSE);

        $data = array(
            'active_menu' => 'verifikasi',
            'page_title'  => 'Verifikasi Pengajuan Data - SIMAS Kalteng',
            'status_tab'  => $status,
            'stats'       => $stats,
            'items'       => $this->Rumah_ibadah_model->get_verification_queue($scope, $status)
        );
        $this->render_admin('admin/verifikasi/index', $data);
    }

    public function review($id)
    {
        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        $this->assert_record_in_scope($record);

        $data = array(
            'active_menu' => 'verifikasi',
            'page_title'  => 'Tinjau Verifikasi: ' . $record->nama,
            'record'      => $record
        );
        $this->render_admin('admin/verifikasi/review', $data);
    }

    public function process($id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }

        $record = $this->Rumah_ibadah_model->get_detail((int)$id, FALSE);
        $this->assert_record_in_scope($record);

        $decision = $this->input->post('decision', TRUE);
        $catatan  = trim((string)$this->input->post('catatan', TRUE));

        if (!in_array($decision, array('setujui', 'tolak'), TRUE)) {
            $this->session->set_flashdata('error', 'Keputusan verifikasi tidak valid.');
            redirect('admin/verifikasi/tinjau/' . $record->id);
            return;
        }

        if ($decision === 'tolak' && $catatan === '') {
            $this->session->set_flashdata('error', 'Catatan alasan penolakan wajib diisi agar Operator KUA dapat memperbaiki data.');
            redirect('admin/verifikasi/tinjau/' . $record->id);
            return;
        }

        if ($catatan === '') {
            $catatan = 'Data diverifikasi dan disetujui oleh ' . $this->current_user->nama_lengkap . '.';
        }

        $this->Rumah_ibadah_model->verify((int)$record->id, $decision, $catatan, (int)$this->current_user->id);
        $this->audit('verifikasi_' . $decision, 'Data #' . (int)$record->id . ' (' . $record->nama . '): ' . $catatan);

        $label = ($decision === 'setujui') ? 'DISETUJUI dan dipublikasikan ke portal publik' : 'DITOLAK dengan catatan perbaikan';
        $this->session->set_flashdata('success', 'Pengajuan "' . $record->nama . '" berhasil ' . $label . '.');
        redirect('admin/verifikasi');
    }
}
