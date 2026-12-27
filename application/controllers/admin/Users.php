<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles('super_admin');
        $this->require_feature('users');
        $this->load->model('User_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Sdm_model');
    }

    public static function jabatan_options_by_role()
    {
        return array(
            'super_admin' => array(
                'Ketua Umum',
                'Ketua Harian',
                'Sekretaris Umum',
                'Sekretaris',
                'Bendahara Umum',
                'Bendahara',
                'Sekretariat PW DMI Prov Kalteng'
            ),
            'admin_kabkota' => array(
                'Ketua Umum',
                'Ketua Harian',
                'Bendahara',
                'Sekretaris'
            ),
            'admin_masjid' => array(
                'Ketua',
                'Sekretaris',
                'Bendahara'
            ),
            'dewaman' => array(
                'Dewaman (Master Admin)',
                'Administrator Sistem'
            )
        );
    }

    public static function jabatan_options($role_slug = NULL)
    {
        $map = self::jabatan_options_by_role();
        if ($role_slug !== NULL && isset($map[$role_slug])) {
            return $map[$role_slug];
        }
        return $map['admin_masjid'];
    }

    private function _visible_roles()
    {
        $all = $this->Master_model->get_roles();
        if ($this->current_user->role_slug === 'dewaman') {
            return $all;
        }
        return array_values(array_filter($all, function ($r) {
            return $r->slug !== 'dewaman';
        }));
    }

    public function index()
    {
        $filters = array(
            'role_id'           => (int)$this->input->get('role_id'),
            'kabupaten_kota_id' => (int)$this->input->get('kabupaten_kota_id'),
            'q'                 => trim((string)$this->input->get('q', TRUE))
        );

        $users = $this->User_model->get_all($filters);
        if ($this->current_user->role_slug !== 'dewaman') {
            $users = array_values(array_filter($users, function ($u) {
                return $u->role_slug !== 'dewaman';
            }));
        }

        $this->render_admin('admin/users/index', array(
            'active_menu' => 'users',
            'page_title'  => 'Manajemen Pengguna',
            'filters'     => $filters,
            'users'       => $users,
            'roles'       => $this->_visible_roles(),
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
        if ($user->role_slug === 'dewaman' && $this->current_user->role_slug !== 'dewaman') {
            show_error('Akses Ditolak (403). Akun Dewaman hanya dapat dikelola oleh Dewaman.', 403);
            return;
        }
        $this->_handle_form($user);
    }

    /**
     * Endpoint JSON untuk sinkronisasi otomatis penambahan akun pengurus dengan data Masjid & SDM Masjid
     */
    public function masjid_info($masjid_id)
    {
        $msj = $this->Rumah_ibadah_model->get_detail((int)$masjid_id, FALSE);
        if (!$msj) {
            return $this->output->set_content_type('application/json', 'utf-8')->set_output(json_encode(array('ok' => FALSE)));
        }
        $sdm = $this->Sdm_model->get_by_masjid((int)$msj->id, TRUE);
        $sdm_arr = array();
        foreach ($sdm as $s) {
            $sdm_arr[] = array(
                'id'           => (int)$s->id,
                'nama_lengkap' => $s->nama_lengkap,
                'jabatan'      => $s->jabatan,
                'no_hp'        => $s->no_hp ?: ''
            );
        }
        $existing = $this->db->select('username, nama_lengkap')
            ->from('users')->where('rumah_ibadah_id', (int)$msj->id)->get()->result();

        $slug_short = preg_replace('/[^a-z0-9]+/', '_', strtolower($msj->slug));
        $slug_short = trim(substr($slug_short, 0, 22), '_');

        return $this->output->set_content_type('application/json', 'utf-8')->set_output(json_encode(array(
            'ok' => TRUE,
            'masjid' => array(
                'id'                => (int)$msj->id,
                'nama'              => $msj->nama,
                'jenis'             => $msj->jenis,
                'kode_registrasi'   => $msj->kode_registrasi,
                'kabupaten_nama'    => $msj->kabupaten_nama,
                'kecamatan_nama'    => $msj->kecamatan_nama,
                'nama_ketua_takmir' => $msj->nama_ketua_takmir ?: '',
                'no_telp'           => $msj->no_telp ?: '',
                'email'             => $msj->email ?: '',
                'suggested_user'    => 'dkm_' . ($slug_short ?: (int)$msj->id)
            ),
            'sdm'            => $sdm_arr,
            'existing_users' => $existing
        )));
    }

    private function _handle_form($user = NULL)
    {
        $is_edit = ($user !== NULL);
        $is_dewa = ($this->current_user->role_slug === 'dewaman');
        $pre_mid = !$is_edit ? (int)$this->input->get('rumah_ibadah_id') : 0;
        $pre_kid = !$is_edit ? (int)$this->input->get('kabupaten_kota_id') : 0;
        $pre_rslug = !$is_edit ? trim((string)$this->input->get('role', TRUE)) : '';
        $pre_rid = 0;
        if ($pre_rslug !== '') {
            $rrow = $this->db->get_where('roles', array('slug' => $pre_rslug))->row();
            if ($rrow) $pre_rid = (int)$rrow->id;
        }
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

            $role_row = $this->db->get_where('roles', array('id' => $role_id))->row();
            $role_slug = $role_row ? $role_row->slug : '';

            if ($this->User_model->username_exists($username, $is_edit ? $user->id : NULL)) {
                $errors[] = 'Username sudah digunakan.';
            }
            if ($this->User_model->email_exists($email, $is_edit ? $user->id : NULL)) {
                $errors[] = 'Email sudah digunakan.';
            }

            if ($role_slug === 'dewaman') {
                if (!$is_dewa) {
                    $errors[] = 'Hanya Dewaman yang dapat menetapkan peran Dewaman.';
                }
                $kab_id    = NULL;
                $masjid_id = NULL;
            } elseif ($role_slug === 'super_admin') {
                // Batas ketat: Admin Prov. (PW DMI) maksimal 2 akun
                $this->db->from('users')->where('role_id', $role_id);
                if ($is_edit) {
                    $this->db->where('id !=', (int)$user->id);
                }
                $prov_cnt = (int)$this->db->count_all_results();
                if ($prov_cnt >= 2) {
                    $errors[] = 'Akun Admin Prov. (PW DMI) sudah mencapai batas maksimal 2 akun.';
                }
                $kab_id    = NULL;
                $masjid_id = NULL;
            } elseif ($role_slug === 'admin_kabkota') {
                if ($kab_id <= 0) {
                    $errors[] = 'Admin Kab/Kota (PD DMI) wajib memilih Kabupaten/Kota.';
                } else {
                    // Batas ketat: 1 Kabupaten/Kota maksimal 2 akun Admin Kab/Kota (PD DMI)
                    $this->db->from('users')->where('role_id', $role_id)->where('kabupaten_kota_id', $kab_id);
                    if ($is_edit) {
                        $this->db->where('id !=', (int)$user->id);
                    }
                    $kab_cnt = (int)$this->db->count_all_results();
                    if ($kab_cnt >= 2) {
                        $krow = $this->Wilayah_model->get_kabupaten($kab_id);
                        $knm = $krow ? $krow->nama : ('Kab/Kota #' . $kab_id);
                        $errors[] = 'PD DMI "' . $knm . '" sudah mencapai batas maksimal 2 akun Admin Kab/Kota.';
                    }
                }
                $masjid_id = NULL;
            } elseif ($role_slug === 'admin_masjid') {
                if ($masjid_id <= 0) {
                    $errors[] = 'Admin Masjid (DKM/Takmir) wajib memilih Masjid/Mushalla yang dikelola.';
                } else {
                    $msj = $this->Rumah_ibadah_model->get_detail($masjid_id, FALSE);
                    if (!$msj) {
                        $errors[] = 'Data Masjid/Mushalla tidak ditemukan.';
                    } else {
                        // Batas ketat: 1 Masjid/Mushalla maksimal 2 akun Admin Pengurus Masjid
                        $this->db->from('users')->where('rumah_ibadah_id', $masjid_id)->where('role_id', 3);
                        if ($is_edit) {
                            $this->db->where('id !=', (int)$user->id);
                        }
                        $msj_cnt = (int)$this->db->count_all_results();
                        if ($msj_cnt >= 2) {
                            $errors[] = 'Masjid/Mushalla "' . $msj->nama . '" sudah mencapai batas maksimal 2 akun Admin Masjid.';
                        } else {
                            $kab_id = (int)$msj->kabupaten_kota_id;
                            $kec_id = (int)$msj->kecamatan_id;
                        }
                    }
                }
            } else {
                $errors[] = 'Role tidak valid.';
            }

            if ((!$is_edit || $password !== '') && ($pw_err = strong_password_error($password)) !== NULL) {
                $errors[] = $pw_err;
            }

            // Resolusi jabatan dari dropdown atau input manual "Lainnya"
            $jab_sel = trim((string)$this->input->post('jabatan_select', TRUE));
            if ($jab_sel === '__lainnya__') {
                $jab_final = trim((string)$this->input->post('jabatan_custom', TRUE));
            } elseif ($jab_sel !== '') {
                $jab_final = $jab_sel;
            } else {
                $jab_final = trim((string)$this->input->post('jabatan', TRUE));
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
                    'jabatan'           => $jab_final !== '' ? mb_substr($jab_final, 0, 120) : NULL,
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

        // Hitung kuota akun terpakai (maksimal: Prov 2, per Kab/Kota 2, per Masjid 2) — kecualikan user yang sedang diedit
        $this->db->from('users')->where('role_id', 1);
        if ($is_edit) {
            $this->db->where('id !=', (int)$user->id);
        }
        $prov_count = (int)$this->db->count_all_results();

        $kab_counts = array();
        $this->db->select('kabupaten_kota_id, username')->from('users')->where('role_id', 2)->where('kabupaten_kota_id IS NOT NULL', NULL, FALSE);
        if ($is_edit) {
            $this->db->where('id !=', (int)$user->id);
        }
        foreach ($this->db->get()->result() as $kr) {
            $kid_k = (int)$kr->kabupaten_kota_id;
            if (!isset($kab_counts[$kid_k])) $kab_counts[$kid_k] = array();
            $kab_counts[$kid_k][] = $kr->username;
        }

        $masjid_counts = array();
        $this->db->select('rumah_ibadah_id, username')->from('users')->where('role_id', 3)->where('rumah_ibadah_id IS NOT NULL', NULL, FALSE);
        if ($is_edit) {
            $this->db->where('id !=', (int)$user->id);
        }
        foreach ($this->db->get()->result() as $tr) {
            $mid_k = (int)$tr->rumah_ibadah_id;
            if (!isset($masjid_counts[$mid_k])) $masjid_counts[$mid_k] = array();
            $masjid_counts[$mid_k][] = $tr->username;
        }

        $this->render_admin('admin/users/form', array(
            'active_menu'             => 'users',
            'page_title'              => ($is_edit ? 'Edit ' : 'Tambah ') . 'Pengguna',
            'is_edit'                 => $is_edit,
            'user_item'               => $user,
            'pre_mid'                 => $pre_mid,
            'pre_kid'                 => $pre_kid,
            'pre_rid'                 => $pre_rid,
            'errors'                  => $errors,
            'roles'                   => $this->_visible_roles(),
            'kabupatens'              => $this->Wilayah_model->get_all_kabupaten(),
            'masjids'                 => $this->Rumah_ibadah_model->get_dropdown_list(),
            'prov_count'              => $prov_count,
            'kab_counts'              => $kab_counts,
            'masjid_counts'           => $masjid_counts,
            'jabatan_options_by_role' => self::jabatan_options_by_role(),
            'jabatan_options'         => self::jabatan_options()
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
            if ($user->role_slug === 'dewaman' && $this->current_user->role_slug !== 'dewaman') {
                $this->session->set_flashdata('error', 'Akun Dewaman tidak dapat diubah.');
                redirect('admin/users');
                return;
            }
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
            if ($user->role_slug === 'dewaman' && $this->current_user->role_slug !== 'dewaman') {
                $this->session->set_flashdata('error', 'Akun Dewaman tidak dapat dihapus.');
                redirect('admin/users');
                return;
            }
            $this->User_model->delete((int)$id);
            $this->audit('user_hapus', 'Hapus user #' . (int)$id . ' (' . $user->username . ')');
            $this->session->set_flashdata('success', 'Pengguna "' . $user->nama_lengkap . '" berhasil dihapus.');
        }
        redirect('admin/users');
    }
}
