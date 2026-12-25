<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pertanyaan extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles('super_admin');
        $this->require_feature('pertanyaan');
        $this->load->model('Konten_model');
    }

    public function index()
    {
        $this->render_admin('admin/pertanyaan/index', array(
            'active_menu' => 'pertanyaan',
            'page_title'  => 'Kelola FAQ',
            'items'       => $this->Konten_model->faq_all()
        ));
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/pertanyaan');
            return;
        }
        $id = (int)$this->input->post('id');
        $pertanyaan = trim((string)$this->input->post('pertanyaan'));
        $jawaban    = trim((string)$this->input->post('jawaban'));
        if ($pertanyaan === '' || $jawaban === '') {
            $this->session->set_flashdata('error', 'Pertanyaan dan jawaban wajib diisi.');
        } else {
            $this->Konten_model->faq_save(array(
                'pertanyaan' => mb_substr($pertanyaan, 0, 255),
                'jawaban'    => $jawaban,
                'urutan'     => max(1, (int)$this->input->post('urutan')),
                'is_active'  => $this->input->post('is_active') ? 1 : 0
            ), $id ?: NULL);
            $this->audit('faq_simpan', $pertanyaan);
            $this->session->set_flashdata('success', 'Data FAQ berhasil disimpan.');
        }
        redirect('admin/pertanyaan');
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) === 'POST') {
            $this->Konten_model->faq_delete((int)$id);
            $this->audit('faq_hapus', 'Hapus FAQ #' . (int)$id);
            $this->session->set_flashdata('success', 'FAQ berhasil dihapus.');
        }
        redirect('admin/pertanyaan');
    }
}
