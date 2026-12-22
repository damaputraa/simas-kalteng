<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends Simas_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function login()
    {
        if (is_logged_in()) {
            redirect('admin/dashboard');
            return;
        }

        $error = $this->session->flashdata('error');
        $info  = $this->session->flashdata('success');

        if ($this->input->method(TRUE) === 'POST') {
            $identifier = trim((string)$this->input->post('identifier'));
            $password   = (string)$this->input->post('password');
            $ip         = client_ip();

            if ($identifier === '' || $password === '' || strlen($identifier) > 120 || strlen($password) > 200) {
                $error = 'Username/Email dan Password wajib diisi.';
            } elseif ($this->User_model->is_locked($ip, $identifier)) {
                $error = 'Terlalu banyak percobaan gagal. Akses login dikunci selama ' . User_model::LOCK_MINUTES . ' menit.';
                $this->audit('login_terkunci', 'Percobaan login saat terkunci: ' . $identifier, $identifier);
            } else {
                $user = $this->User_model->get_by_login($identifier);
                $hash = $user ? $user->password_hash : '$2y$10$abcdefghijklmnopqrstuuAbCdEfGhIjKlMnOpQrStUvWxYz012346';
                $valid = password_verify($password, $hash);

                if (!$user || !$valid) {
                    $this->User_model->log_attempt($ip, $identifier, FALSE);
                    $this->audit('login_gagal', 'Login gagal: ' . $identifier, $identifier);
                    $left = max(0, User_model::MAX_FAILED - $this->User_model->failed_attempts($ip, mb_strtolower($identifier)));
                    $error = 'Username/Email atau Password tidak sesuai.' . ($left > 0 && $left < User_model::MAX_FAILED ? " Sisa percobaan: {$left}." : '');
                } elseif ((int)$user->is_active !== 1) {
                    $error = 'Akun Anda dinonaktifkan. Hubungi Super Admin PW DMI Prov Kalteng.';
                } else {
                    if (password_needs_rehash($user->password_hash, PASSWORD_BCRYPT)) {
                        $this->User_model->update($user->id, array('password_hash' => password_hash($password, PASSWORD_BCRYPT)));
                    }
                    $this->User_model->clear_failed($ip, $identifier);
                    $this->User_model->log_attempt($ip, $identifier, TRUE);
                    $this->User_model->update_last_login($user->id);

                    $this->session->sess_regenerate(TRUE);
                    $this->session->set_userdata(array(
                        'user_id'           => (int)$user->id,
                        'username'          => $user->username,
                        'role_slug'         => $user->role_slug,
                        'role_nama'         => $user->role_nama,
                        'nama_lengkap'      => $user->nama_lengkap,
                        'kabupaten_kota_id' => $user->kabupaten_kota_id ? (int)$user->kabupaten_kota_id : NULL,
                        'kecamatan_id'      => $user->kecamatan_id ? (int)$user->kecamatan_id : NULL,
                        'rumah_ibadah_id'   => $user->rumah_ibadah_id ? (int)$user->rumah_ibadah_id : NULL,
                        'login_ua'          => md5((string)$this->input->user_agent())
                    ));
                    $this->audit('login_berhasil', 'Login berhasil (' . $user->role_slug . ')');
                    $this->session->set_flashdata('success', 'Selamat datang, ' . $user->nama_lengkap . '!');
                    redirect('admin/dashboard');
                    return;
                }
            }
        }

        $this->load->view('auth/login', array(
            'page_title' => 'Login Panel Admin - PW DMI Prov Kalteng',
            'error'      => $error,
            'success'    => $info
        ));
    }

    public function logout()
    {
        if (is_logged_in()) {
            $this->audit('logout', 'Logout');
        }
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
