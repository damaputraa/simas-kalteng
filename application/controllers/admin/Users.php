<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles('super_admin');
        $this->load->model('User_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
        $this->load->model('Rumah_ibadah_model');
    }

    public function index()
    {
        $filters = array(
            'role_id'           => (int)$this->input->get('role_id'),
            'kabupaten_kota_id' => (int)$this->input->get('kabupaten_kota_id'),
            'q'                 => trim((string)$this->input->get('q', TRUE))
        );

        $this->render_admin('admin/users/index', array(
            'active_menu' => 'users',
            'page_title'  => 'Manajemen Pengguna',
            'filters'     => $filters,
            'users'       => $this->User_model->get_all($filters),
            'roles'       => $this->Master_model->get_roles(),
            'kabupatens'  => $this->Wilayah_model->get_all_kabupaten()
        ));
    }

    public function create()
    {
        $this->_handle_form(NULL);
    }

    public function edit($id)
    {
        $user = $this->User_model->get_by_id((int)$id);
        if (!$user) { show_404(); return; }
        $this->_handle_form($user);
    }

    private function _handle_form($user = NULL)
    {
        $is_edit = ($user !== NULL);
        $errors  = array();

        if ($this->input->method(TRUE) === 'POST') {
            $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'trim|required|max_length[120]');
            $this->form_validation->set_rules('username', 'Username', 'trim|required|alpha_dash|min_length[4]|max_length[60]');
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[120]');
            $this->form_validation->set_rules('role_id', 'Peran / Role', 'required|integer');
            if (!$is_edit) {
                $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');
            }

            $username  = trim((string)$this->input->post('username', TRUE));
            $email     = trim((string)$this->input->post('email', TRUE));
            $role_id   = (int)$this->input->post('role_id');
            $kab_id    = (int)$this->input->post('kabupaten_kota_id');
            $kec_id    = NULL;
            $masjid_id = (int)$this->input->post('rumah_ibadah_id');
            $password  = (string)$this->input->post('password');

            if ($this->User_model->username_exists($username, $is_edit ? $user->id : NULL)) {
                $errors[] = 'Username sudah digunakan.';
            }
            if ($this->User_model->email_exists($email, $is_edit ? $user->id : NULL)) {
                $errors[] = 'Email sudah digunakan.';
            }

            if ($role_id === 1) {
                $kab_id    = NULL;
                $masjid_id = NULL;
            } elseif ($role_id === 2) {
                if ($kab_id <= 0) $errors[] = 'Admin Kab/Kota (PD DMI) wajib memilih Kabupaten/Kota.';
                $masjid_id = NULL;
            } elseif ($role_id === 3) {
                if ($masjid_id <= 0) {
                    $errors[] = 'Admin Masjid (DKM/Takmir) wajib memilih Masjid/Mushalla yang dikelola.';
                } else {
                    $msj = $this->Rumah_ibadah_model->get_detail($masjid_id, FALSE);
                    if (!$msj) {
                        $errors[] = 'Data Masjid/Mushalla tidak ditemukan.';
                    } else {
                        $kab_id = (int)$msj->kabupaten_kota_id;
                        $kec_id = (int)$msj->kecamatan_id;
                    }
                }
            } else {
                $errors[] = 'Role tidak valid.';
            }

            if ((!$is_edit || $password !== '') && ($pw_err = strong_password_error($password)) !== NULL) {
                $errors[] = $pw_err;
            }

            if ($this->form_validation->run() && empty($errors)) {
                $payload = array(
                    'role_id'           => $role_id,
                    'kabupaten_kota_id' => $kab_id,
                    'kecamatan_id'      => $kec_id,
                    'rumah_ibadah_id'   => $masjid_id,
                    'nama_lengkap'      => trim((string)$this->input->post('nama_lengkap', TRUE)),
                    'username'          => $username,
                    'email'             => $email,
                    'no_hp'             => trim((string)$this->input->post('no_hp', TRUE)) ?: NULL,
                    'jabatan'           => trim((string)$this->input->post('jabatan', TRUE)) ?: NULL,
                    'is_active'         => $this->input->post('is_active') ? 1 : 0
                );
                if ($password !== '') {
                    $payload['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
                }

                if ($is_edit) {
                    $this->User_model->update((int)$user->id, $payload);
                    $this->audit('user_edit', 'Ubah user #' . (int)$user->id . ' (' . $username . ')');
                    $this->session->set_flashdata('success', 'Data pengguna berhasil diperbarui.');
                } else {
                    $new_uid = $this->User_model->create($payload);
                    $this->audit('user_tambah', 'Tambah user #' . (int)$new_uid . ' (' . $username . ')');
                    $this->session->set_flashdata('success', 'Pengguna baru berhasil ditambahkan.');
                }
                redirect('admin/users');
                return;
            } elseif (validation_errors()) {
                $errors[] = strip_tags(validation_errors(' ', ' '));
            }
        }

        $this->render_admin('admin/users/form', array(
            'active_menu' => 'users',
            'page_title'  => ($is_edit ? 'Edit ' : 'Tambah ') . 'Pengguna',
            'is_edit'     => $is_edit,
            'user_item'   => $user,
            'errors'      => $errors,
            'roles'       => $this->Master_model->get_roles(),
            'kabupatens'  => $this->Wilayah_model->get_all_kabupaten(),
            'masjids'     => $this->Rumah_ibadah_model->get_dropdown_list()
        ));
    }

    public function toggle($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/users'); return; }
        if ((int)$id === (int)$this->current_user->id) {
            $this->session->set_flashdata('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
            redirect('admin/users');
            return;
        }
        $user = $this->User_model->get_by_id((int)$id);
        if ($user) {
            $new_state = ((int)$user->is_active === 1) ? 0 : 1;
            $this->User_model->update((int)$id, array('is_active' => $new_state));
            $this->audit('user_toggle', 'Ubah status user #' . (int)$id . ' (' . $user->username . ') => ' . $new_state);
            $this->session->set_flashdata('success', 'Status pengguna "' . $user->nama_lengkap . '" berhasil diubah.');
        }
        redirect('admin/users');
    }

    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { redirect('admin/users'); return; }
        if ((int)$id === (int)$this->current_user->id) {
            $this->session->set_flashdata('error', 'Anda tidak dapat menghapus akun sendiri.');
            redirect('admin/users');
            return;
        }
        $user = $this->User_model->get_by_id((int)$id);
        if ($user) {
            $this->User_model->delete((int)$id);
            $this->audit('user_hapus', 'Hapus user #' . (int)$id . ' (' . $user->username . ')');
            $this->session->set_flashdata('success', 'Pengguna "' . $user->nama_lengkap . '" berhasil dihapus.');
        }
        redirect('admin/users');
    }
}
