<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kontak extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Konten_model');
    }

    public function index()
    {
        $errors = array();
        $old = array();
        $sent = FALSE;

        if ($this->input->method(TRUE) === 'POST') {
            $old = $this->input->post(NULL, FALSE);
            $nama   = trim((string)$this->input->post('nama'));
            $email  = trim((string)$this->input->post('email'));
            $subjek = trim((string)$this->input->post('subjek'));
            $pesan  = trim((string)$this->input->post('pesan'));

            if (mb_strlen($nama) < 3 || mb_strlen($nama) > 120) $errors[] = 'Nama wajib diisi (3-120 karakter).';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) $errors[] = 'Email tidak valid.';
            if (mb_strlen($subjek) < 3 || mb_strlen($subjek) > 160) $errors[] = 'Subjek wajib diisi (3-160 karakter).';
            if (mb_strlen($pesan) < 10 || mb_strlen($pesan) > 2000) $errors[] = 'Pesan wajib diisi (10-2000 karakter).';
            $guard = $this->guard_public_form('kontak');
            if ($guard) $errors[] = $guard;
            if ($this->Konten_model->pesan_recent_by_ip(client_ip(), 60) >= 5) {
                $errors[] = 'Batas pengiriman pesan per jam tercapai. Coba lagi nanti.';
            }

            if (empty($errors)) {
                $this->Konten_model->pesan_create(array(
                    'nama' => $nama, 'email' => $email, 'subjek' => $subjek, 'pesan' => $pesan, 'ip' => client_ip()
                ));
                $sent = TRUE;
                $old = array();
            }
        }

        $this->render('public/kontak', array(
            'active_menu' => 'tentang',
            'page_title'  => 'Kontak Kami - SIMAS Kalimantan Tengah',
            'errors'      => $errors,
            'old'         => $old,
            'sent'        => $sent
        ));
    }
}
