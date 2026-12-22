<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    private function _base_select()
    {
        $this->db->select(
            'u.*, r.slug AS role_slug, r.nama AS role_nama, ' .
            'k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, ' .
            'ri.nama AS masjid_nama, ri.kode_registrasi AS masjid_kode, ri.slug AS masjid_slug'
        );
        $this->db->from('users u');
        $this->db->join('roles r', 'r.id = u.role_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = u.kabupaten_kota_id', 'left');
        $this->db->join('kecamatan kc', 'kc.id = u.kecamatan_id', 'left');
        $this->db->join('rumah_ibadah ri', 'ri.id = u.rumah_ibadah_id', 'left');
    }

    public function get_by_login($identifier)
    {
        $this->_base_select();
        $this->db->group_start()
            ->where('u.username', $identifier)
            ->or_where('u.email', $identifier)
            ->group_end();
        return $this->db->get()->row();
    }

    public function get_by_id($id)
    {
        $this->_base_select();
        $this->db->where('u.id', (int)$id);
        return $this->db->get()->row();
    }

    public function get_all($filters = array())
    {
        $this->_base_select();
        if (!empty($filters['role_id'])) {
            $this->db->where('u.role_id', (int)$filters['role_id']);
        }
        if (!empty($filters['kabupaten_kota_id'])) {
            $this->db->where('u.kabupaten_kota_id', (int)$filters['kabupaten_kota_id']);
        }
        if (!empty($filters['q'])) {
            $q = trim($filters['q']);
            $this->db->group_start()
                ->like('u.nama_lengkap', $q)
                ->or_like('u.username', $q)
                ->or_like('u.email', $q)
                ->or_like('ri.nama', $q)
                ->group_end();
        }
        $this->db->order_by('u.role_id', 'ASC');
        $this->db->order_by('u.nama_lengkap', 'ASC');
        return $this->db->get()->result();
    }

    public function update_last_login($id)
    {
        $this->db->where('id', (int)$id)->update('users', array(
            'last_login_at' => date('Y-m-d H:i:s')
        ));
    }

    public function create($data)
    {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        return $this->db->where('id', (int)$id)->update('users', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', (int)$id)->delete('users');
    }

    // ---------- Proteksi brute-force ----------
    const MAX_FAILED   = 5;
    const LOCK_MINUTES = 15;

    public function failed_attempts($ip, $identifier)
    {
        $since = date('Y-m-d H:i:s', time() - self::LOCK_MINUTES * 60);
        $this->db->where('success', 0)->where('created_at >=', $since);
        $this->db->group_start()->where('ip', $ip)->or_where('identifier', $identifier)->group_end();
        return (int)$this->db->count_all_results('login_attempts');
    }

    public function is_locked($ip, $identifier)
    {
        return $this->failed_attempts($ip, mb_strtolower($identifier)) >= self::MAX_FAILED;
    }

    public function log_attempt($ip, $identifier, $success)
    {
        $this->db->insert('login_attempts', array(
            'ip'         => $ip,
            'identifier' => mb_substr(mb_strtolower($identifier), 0, 120),
            'success'    => $success ? 1 : 0
        ));
        $this->db->where('created_at <', date('Y-m-d H:i:s', time() - 7 * 86400))->delete('login_attempts');
    }

    public function clear_failed($ip, $identifier)
    {
        $this->db->where('success', 0)->group_start()->where('ip', $ip)->or_where('identifier', mb_strtolower($identifier))->group_end()->delete('login_attempts');
    }

    public function username_exists($username, $exclude_id = NULL)
    {
        $this->db->where('username', $username);
        if (!empty($exclude_id)) {
            $this->db->where('id !=', (int)$exclude_id);
        }
        return $this->db->count_all_results('users') > 0;
    }

    public function email_exists($email, $exclude_id = NULL)
    {
        $this->db->where('email', $email);
        if (!empty($exclude_id)) {
            $this->db->where('id !=', (int)$exclude_id);
        }
        return $this->db->count_all_results('users') > 0;
    }
}
