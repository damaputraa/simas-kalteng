<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permohonan extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Layanan_model');
    }

    public function index()
    {
        $tipe   = (string)$this->input->get('tipe');
        $status = (string)$this->input->get('status');
        $scope  = $this->get_scope();

        $this->render_admin('admin/permohonan/index', array(
            'active_menu' => 'permohonan',
            'page_title'  => 'Permohonan Layanan Publik - SIMAS Kalteng',
            'tipe'        => $tipe,
            'status'      => $status,
            'items'       => $this->Layanan_model->get_list($scope, $tipe, $status)
        ));
    }

    public function tinjau($id)
    {
        $item = $this->Layanan_model->get((int)$id);
        $this->assert_record_in_scope($item);

        $this->render_admin('admin/permohonan/tinjau', array(
            'active_menu' => 'permohonan',
            'page_title'  => 'Tinjau Permohonan ' . $item->kode_tiket,
            'item'        => $item
        ));
    }

    public function proses($id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        $item = $this->Layanan_model->get((int)$id);
        $this->assert_record_in_scope($item);

        $status  = (string)$this->input->post('status');
        $catatan = mb_substr(trim((string)$this->input->post('catatan')), 0, 1000);

        if (!in_array($status, array('baru', 'diproses', 'disetujui', 'ditolak'), TRUE)) {
            $this->session->set_flashdata('error', 'Status permohonan tidak valid.');
            redirect('admin/permohonan/tinjau/' . (int)$item->id);
            return;
        }
        if ($status === 'ditolak' && $catatan === '') {
            $this->session->set_flashdata('error', 'Catatan alasan penolakan wajib diisi.');
            redirect('admin/permohonan/tinjau/' . (int)$item->id);
            return;
        }

        $this->Layanan_model->update_status((int)$item->id, $status, $catatan, (int)$this->current_user->id);
        $this->audit('permohonan_proses', 'Tiket ' . $item->kode_tiket . ' => ' . $status);
        $this->session->set_flashdata('success', 'Status permohonan ' . $item->kode_tiket . ' berhasil diperbarui menjadi ' . strtoupper($status) . '.');
        redirect('admin/permohonan');
    }
}
