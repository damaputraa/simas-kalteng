<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Link & Instruksi Khusus Pembuatan Akun Pengurus Masjid
 * Masjid HARUS sudah terdaftar di tabel rumah_ibadah sebelum link dibuat.
 */
class Undangan_akun_model extends CI_Model
{
    public function list_by_scope($scope = NULL)
    {
        if (!$this->db->table_exists('undangan_akun_masjid')) {
            return array();
        }
        $this->db->select(
            'uam.*, ri.nama AS masjid_nama, ri.jenis AS jenis_ri, ri.kode_registrasi, ' .
            'k.nama AS kabupaten_nama, uc.nama_lengkap AS pembuat_nama, uu.username AS used_username, uu.nama_lengkap AS used_nama'
        );
        $this->db->from('undangan_akun_masjid uam');
        $this->db->join('rumah_ibadah ri', 'ri.id = uam.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = uam.kabupaten_kota_id', 'inner');
        $this->db->join('users uc', 'uc.id = uam.created_by', 'left');
        $this->db->join('users uu', 'uu.id = uam.used_by_user_id', 'left');

        if (is_array($scope) && !empty($scope['kabupaten_kota_id'])) {
            $this->db->where('uam.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
        }
        $this->db->order_by('uam.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('undangan_akun_masjid', array('id' => (int)$id))->row();
    }

    public function get_by_token($token)
    {
        if (!$this->db->table_exists('undangan_akun_masjid')) {
            return NULL;
        }
        $this->db->select(
            'uam.*, ri.nama AS masjid_nama, ri.jenis AS jenis_ri, ri.kode_registrasi, ri.alamat AS masjid_alamat, ' .
            'ri.status_verifikasi AS masjid_status_verifikasi, ' .
            'ri.kecamatan_id, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, uc.nama_lengkap AS pembuat_nama'
        );
        $this->db->from('undangan_akun_masjid uam');
        $this->db->join('rumah_ibadah ri', 'ri.id = uam.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = uam.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'left');
        $this->db->join('users uc', 'uc.id = uam.created_by', 'left');
        $this->db->where('uam.token', trim((string)$token));
        return $this->db->get()->row();
    }

    public function create($data)
    {
        $this->db->insert('undangan_akun_masjid', $data);
        return (int)$this->db->insert_id();
    }

    public function mark_used($id, $user_id)
    {
        return $this->db->where('id', (int)$id)->update('undangan_akun_masjid', array(
            'status'          => 'digunakan',
            'used_by_user_id' => (int)$user_id,
            'used_at'         => date('Y-m-d H:i:s')
        ));
    }

    public function revoke($id)
    {
        return $this->db->where('id', (int)$id)->update('undangan_akun_masjid', array(
            'status' => 'dicabut'
        ));
    }
}
