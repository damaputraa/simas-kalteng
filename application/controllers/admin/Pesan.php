<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesan extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles('super_admin');
        $this->require_feature('pesan');
        $this->load->model('Konten_model');
    }

    public function index()
    {
        $this->render_admin('admin/pesan/index', array(
            'active_menu' => 'pesan',
            'page_title'  => 'Kotak Masuk Pesan Kontak',
            'items'       => $this->Konten_model->pesan_list()
        ));
    }

    public function baca($id)
    {
        if ($this->input->method(TRUE) === 'POST') {
            $this->Konten_model->pesan_mark_read((int)$id);
            $this->session->set_flashdata('success', 'Pesan ditandai sudah dibaca.');
        }
        redirect('admin/pesan');
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) === 'POST') {
            $this->Konten_model->pesan_delete((int)$id);
            $this->audit('pesan_hapus', 'Hapus pesan #' . (int)$id);
            $this->session->set_flashdata('success', 'Pesan berhasil dihapus.');
        }
        redirect('admin/pesan');
    }
}
