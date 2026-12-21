<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akun extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index()
    {
        $this->render_admin('admin/akun/index', array(
            'active_menu' => 'akun',
            'page_title'  => 'Keamanan Akun Saya - SIMAS Kalteng',
            'errors'      => array()
        ));
    }

    public function password()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/akun');
            return;
        }
        $errors = array();
        $current = (string)$this->input->post('current_password');
        $new_pw  = (string)$this->input->post('new_password');
        $confirm = (string)$this->input->post('confirm_password');

        if (!password_verify($current, $this->current_user->password_hash)) {
            $errors[] = 'Password saat ini tidak sesuai.';
        }
        if (($pw_err = strong_password_error($new_pw)) !== NULL) {
            $errors[] = $pw_err;
        }
        if ($new_pw !== $confirm) {
            $errors[] = 'Konfirmasi password baru tidak sama.';
        }

        if (empty($errors)) {
            $this->User_model->update((int)$this->current_user->id, array(
                'password_hash' => password_hash($new_pw, PASSWORD_BCRYPT)
            ));
            $this->session->sess_regenerate(TRUE);
            $this->audit('ganti_password', 'Pengguna mengganti password sendiri');
            $this->session->set_flashdata('success', 'Password berhasil diperbarui.');
            redirect('admin/akun');
            return;
        }

        $this->render_admin('admin/akun/index', array(
            'active_menu' => 'akun',
            'page_title'  => 'Keamanan Akun Saya - SIMAS Kalteng',
            'errors'      => $errors
        ));
    }
}
