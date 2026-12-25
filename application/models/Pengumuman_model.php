<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Pengumuman Web (Broadcast PW DMI Prov Kalteng & PD DMI Kab/Kota)
 */
class Pengumuman_model extends CI_Model
{
    private function _apply_visibility($user)
    {
        if (!$user) return;
        $role = $user->role_slug;
        if (is_prov_admin($role)) {
            return; // Dewaman & Admin Prov. (PW DMI) melihat seluruh pengumuman
        }
        $kab_id = (int)$user->kabupaten_kota_id;
        $uid    = (int)$user->id;

        $this->db->group_start();
            // Pengumuman yang ditujukan ke role ini
            $this->db->group_start();
                $this->db->where_in('p.target_role', array('semua', $role));
                $this->db->group_start()
                    ->where('p.kabupaten_kota_id IS NULL', NULL, FALSE)
                    ->or_where('p.kabupaten_kota_id', $kab_id)
                ->group_end();
            $this->db->group_end();
            // Atau pengumuman yang dibuat sendiri oleh PD DMI Kab/Kota
            if ($role === 'admin_kabkota') {
                $this->db->or_where('p.created_by', $uid);
            }
        $this->db->group_end();
    }

    public function get_for_user($user, $limit = 60)
    {
        $uid = (int)$user->id;
        $this->db->select(
            'p.*, u.nama_lengkap AS pengirim_nama, u.jabatan AS pengirim_jabatan, ' .
            'r.nama AS pengirim_role, r.slug AS pengirim_role_slug, ' .
            'ku.nama AS pengirim_kab_nama, k.nama AS kabupaten_nama, ' .
            '(CASE WHEN pb.user_id IS NOT NULL THEN 1 ELSE 0 END) AS is_read, pb.read_at',
            FALSE
        );
        $this->db->from('pengumuman p');
        $this->db->join('users u', 'u.id = p.created_by', 'left');
        $this->db->join('roles r', 'r.id = u.role_id', 'left');
        $this->db->join('kabupaten_kota ku', 'ku.id = u.kabupaten_kota_id', 'left');
        $this->db->join('kabupaten_kota k', 'k.id = p.kabupaten_kota_id', 'left');
        $this->db->join('pengumuman_baca pb', 'pb.pengumuman_id = p.id AND pb.user_id = ' . $uid, 'left');
        $this->_apply_visibility($user);
        $this->db->order_by('p.created_at', 'DESC');
        $this->db->order_by('p.id', 'DESC');
        $this->db->limit((int)$limit);
        return $this->db->get()->result();
    }

    public function unread_count($user)
    {
        if (!$user || is_prov_admin($user->role_slug)) {
            return 0;
        }
        $uid = (int)$user->id;
        $this->db->from('pengumuman p');
        $this->db->join('pengumuman_baca pb', 'pb.pengumuman_id = p.id AND pb.user_id = ' . $uid, 'left');
        $this->_apply_visibility($user);
        $this->db->where('p.created_by !=', $uid);
        $this->db->where('pb.user_id IS NULL', NULL, FALSE);
        return (int)$this->db->count_all_results();
    }

    public function get_by_id($id)
    {
        $this->db->select('p.*, u.nama_lengkap AS pengirim_nama, u.jabatan AS pengirim_jabatan, r.nama AS pengirim_role, r.slug AS pengirim_role_slug, ku.nama AS pengirim_kab_nama, k.nama AS kabupaten_nama');
        $this->db->from('pengumuman p');
        $this->db->join('users u', 'u.id = p.created_by', 'left');
        $this->db->join('roles r', 'r.id = u.role_id', 'left');
        $this->db->join('kabupaten_kota ku', 'ku.id = u.kabupaten_kota_id', 'left');
        $this->db->join('kabupaten_kota k', 'k.id = p.kabupaten_kota_id', 'left');
        $this->db->where('p.id', (int)$id);
        return $this->db->get()->row();
    }

    public function can_view($pengumuman, $user)
    {
        if (!$pengumuman || !$user) return FALSE;
        if (is_prov_admin($user->role_slug)) return TRUE;
        if ((int)$pengumuman->created_by === (int)$user->id) return TRUE;
        if (!in_array($pengumuman->target_role, array('semua', $user->role_slug), TRUE)) return FALSE;
        if ($pengumuman->kabupaten_kota_id !== NULL && (int)$pengumuman->kabupaten_kota_id !== (int)$user->kabupaten_kota_id) {
            return FALSE;
        }
        return TRUE;
    }

    public function mark_read($pengumuman_id, $user_id)
    {
        $exists = $this->db->get_where('pengumuman_baca', array(
            'pengumuman_id' => (int)$pengumuman_id,
            'user_id'       => (int)$user_id
        ))->row();
        if (!$exists) {
            $this->db->insert('pengumuman_baca', array(
                'pengumuman_id' => (int)$pengumuman_id,
                'user_id'       => (int)$user_id
            ));
        }
        return TRUE;
    }

    public function create($data)
    {
        $this->db->insert('pengumuman', $data);
        return (int)$this->db->insert_id();
    }

    public function delete($id)
    {
        $row = $this->db->get_where('pengumuman', array('id' => (int)$id))->row();
        if (!$row) return FALSE;
        $this->db->where('id', (int)$id)->delete('pengumuman');
        if (!empty($row->lampiran_path)) {
            $full = FCPATH . ltrim($row->lampiran_path, '/');
            if (is_file($full)) @unlink($full);
        }
        return TRUE;
    }
}
