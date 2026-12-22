<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Program PW DMI Prov Kalteng (Link & Thumbnail YouTube)
 */
class Program_model extends CI_Model
{
    public function list_public($kategori = '', $limit = NULL)
    {
        $this->db->from('program_dmi');
        $this->db->where('is_published', 1);
        if ($kategori !== '') {
            $this->db->where('kategori', $kategori);
        }
        $this->db->order_by('is_featured', 'DESC');
        $this->db->order_by('urutan', 'ASC');
        $this->db->order_by('tanggal_program', 'DESC');
        $this->db->order_by('id', 'DESC');
        if ($limit !== NULL) {
            $this->db->limit((int)$limit);
        }
        return $this->db->get()->result();
    }

    public function categories()
    {
        return $this->db->select('kategori, COUNT(*) AS jml')
            ->from('program_dmi')
            ->where('is_published', 1)
            ->group_by('kategori')
            ->order_by('kategori', 'ASC')
            ->get()->result();
    }

    public function list_admin()
    {
        return $this->db->order_by('urutan', 'ASC')
            ->order_by('created_at', 'DESC')
            ->get('program_dmi')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('program_dmi', array('id' => (int)$id))->row();
    }

    public function save($data, $id = NULL)
    {
        if (!empty($id)) {
            return $this->db->where('id', (int)$id)->update('program_dmi', $data);
        }
        return $this->db->insert('program_dmi', $data);
    }

    public function delete($id)
    {
        $row = $this->get_by_id($id);
        if (!$row) return FALSE;
        $this->db->where('id', (int)$id)->delete('program_dmi');
        if (!empty($row->thumbnail_path)) {
            $full = FCPATH . ltrim($row->thumbnail_path, '/');
            if (is_file($full)) @unlink($full);
        }
        return TRUE;
    }
}
