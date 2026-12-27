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
                    $error = 'Akun Anda dinonaktifkan. Hubungi Admin Prov. (PW DMI) Prov Kalteng.';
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

    /**
     * Halaman Aktivasi / Pembuatan Akun Pengurus Masjid via Link Khusus dari PD DMI Kab/Kota
     * Hanya berlaku jika token aktif, belum kedaluwarsa, dan Masjid sudah terdaftar di database.
     */
    public function daftar_akun($token = '')
    {
        $this->load->model('Undangan_akun_model');
        $inv = $this->Undangan_akun_model->get_by_token($token);

        $invalid_reason = NULL;
        if (!$inv) {
            $invalid_reason = 'Tautan pendaftaran akun pengurus masjid tidak ditemukan atau tidak valid.';
        } elseif (isset($inv->masjid_status_verifikasi) && $inv->masjid_status_verifikasi !== 'disetujui') {
            $invalid_reason = 'Data Masjid/Mushalla "' . $inv->masjid_nama . '" belum diverifikasi oleh Admin Prov. (PW DMI). Tautan pembuatan akun pengurus baru dapat digunakan setelah status masjid Terverifikasi.';
        } elseif ($inv->status === 'digunakan') {
            $invalid_reason = 'Tautan ini sudah pernah digunakan untuk membuat akun. Silakan login menggunakan akun yang telah dibuat.';
        } elseif ($inv->status === 'dicabut') {
            $invalid_reason = 'Tautan pendaftaran ini telah dicabut oleh PD DMI Kabupaten/Kota.';
        } elseif (strtotime($inv->expires_at) < time()) {
            $invalid_reason = 'Tautan pendaftaran ini telah kedaluwarsa. Hubungi PD DMI Kabupaten/Kota untuk meminta tautan baru.';
        } else {
            // Batas ketat: 1 Masjid/Mushalla maksimal 1 akun Admin Pengurus Masjid
            $existing_adm = $this->db->where('rumah_ibadah_id', (int)$inv->rumah_ibadah_id)->where('role_id', 3)->get('users')->row();
            if ($existing_adm) {
                $invalid_reason = 'Masjid/Mushalla "' . $inv->masjid_nama . '" sudah memiliki 1 akun Admin Pengurus Masjid (' . $existing_adm->username . '). Setiap Masjid/Mushalla hanya diperbolehkan memiliki 1 akun pengurus.';
            }
        }

        $errors = array();
        if (!$invalid_reason && $this->input->method(TRUE) === 'POST') {
            $nama     = trim((string)$this->input->post('nama_lengkap', TRUE));
            $jab_sel  = trim((string)$this->input->post('jabatan_select', TRUE));
            if ($jab_sel === '__lainnya__') {
                $jabatan = trim((string)$this->input->post('jabatan_custom', TRUE));
            } elseif ($jab_sel !== '') {
                $jabatan = $jab_sel;
            } else {
                $jabatan = trim((string)$this->input->post('jabatan', TRUE));
            }
            if ($jabatan === '') {
                $jabatan = 'Pengurus Masjid';
            }
            $username = trim((string)$this->input->post('username', TRUE));
            $email    = trim((string)$this->input->post('email', TRUE));
            $no_hp    = trim((string)$this->input->post('no_hp', TRUE));
            $password = (string)$this->input->post('password');
            $confirm  = (string)$this->input->post('password_confirm');

            $dup_adm = $this->db->where('rumah_ibadah_id', (int)$inv->rumah_ibadah_id)->where('role_id', 3)->get('users')->row();
            if ($dup_adm) $errors[] = 'Masjid/Mushalla ini sudah memiliki 1 akun Admin Masjid (' . $dup_adm->username . ').';

            if (mb_strlen($nama) < 3 || mb_strlen($nama) > 120) $errors[] = 'Nama lengkap wajib diisi (3-120 karakter).';
            if (!preg_match('/^[a-zA-Z0-9_\-]{4,60}$/', $username)) $errors[] = 'Username harus 4-60 karakter (huruf, angka, garis bawah, atau tanda hubung).';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
            if ($this->User_model->username_exists($username)) $errors[] = 'Username sudah digunakan. Pilih username lain.';
            if ($this->User_model->email_exists($email)) $errors[] = 'Email sudah digunakan.';
            if (($pw_err = strong_password_error($password)) !== NULL) $errors[] = $pw_err;
            if ($password !== $confirm) $errors[] = 'Konfirmasi password tidak sama.';

            if (empty($errors)) {
                $new_uid = $this->User_model->create(array(
                    'role_id'           => 3,
                    'kabupaten_kota_id' => (int)$inv->kabupaten_kota_id,
                    'kecamatan_id'      => $inv->kecamatan_id ? (int)$inv->kecamatan_id : NULL,
                    'rumah_ibadah_id'   => (int)$inv->rumah_ibadah_id,
                    'nama_lengkap'      => mb_substr($nama, 0, 120),
                    'username'          => $username,
                    'email'             => $email,
                    'password_hash'     => password_hash($password, PASSWORD_BCRYPT),
                    'no_hp'             => $no_hp !== '' ? mb_substr($no_hp, 0, 30) : NULL,
                    'jabatan'           => mb_substr($jabatan, 0, 120),
                    'is_active'         => 1
                ));
                $this->Undangan_akun_model->mark_used((int)$inv->id, $new_uid);
                $this->audit('daftar_akun_masjid', 'Pengurus membuat akun ' . $username . ' untuk ' . $inv->masjid_nama . ' via link undangan #' . (int)$inv->id, $username);
                $this->session->set_flashdata('success', 'Akun Admin Masjid untuk "' . $inv->masjid_nama . '" berhasil dibuat! Silakan login dengan username "' . $username . '".');
                redirect('auth/login');
                return;
            }
        }

        $this->load->view('auth/daftar_akun', array(
            'page_title'     => 'Pembuatan Akun Pengurus Masjid - PW DMI Prov Kalteng',
            'invite'         => $inv,
            'invalid_reason' => $invalid_reason,
            'errors'         => $errors
        ));
    }
}
