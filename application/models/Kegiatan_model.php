<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Jadwal Kegiatan, Khutbah Jumat, Kajian & Layanan Sosial Masjid
 */
class Kegiatan_model extends CI_Model
{
    public static function kategori_options()
    {
        return array('Jadwal Jumat', 'Kajian Rutin', 'PHBI', 'Ramadhan', 'Kurban', 'Layanan Sosial');
    }

    public function list_by_scope($scope = NULL, $filters = array())
    {
        $this->db->select('km.*, ri.nama AS masjid_nama, ri.jenis AS jenis_ri, ri.kode_registrasi, ri.kabupaten_kota_id, k.nama AS kabupaten_nama');
        $this->db->from('kegiatan_masjid km');
        $this->db->join('rumah_ibadah ri', 'ri.id = km.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'left');

        if (is_array($scope)) {
            if (!empty($scope['rumah_ibadah_id'])) {
                $this->db->where('km.rumah_ibadah_id', (int)$scope['rumah_ibadah_id']);
            } elseif (!empty($scope['kabupaten_kota_id'])) {
                $this->db->where('ri.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
            }
        }
        if (!empty($filters['kabupaten_kota_id'])) {
            $this->db->where('ri.kabupaten_kota_id', (int)$filters['kabupaten_kota_id']);
        }
        if (!empty($filters['rumah_ibadah_id'])) {
            $this->db->where('km.rumah_ibadah_id', (int)$filters['rumah_ibadah_id']);
        }
        if (!empty($filters['jenis']) && in_array($filters['jenis'], array('Masjid', 'Mushalla'), TRUE)) {
            $this->db->where('ri.jenis', $filters['jenis']);
        }
        if (!empty($filters['masjid_q'])) {
            $q = trim((string)$filters['masjid_q']);
            $this->db->group_start()
                ->like('ri.nama', $q)
                ->or_like('ri.kode_registrasi', $q)
                ->group_end();
        }
        if (!empty($filters['kategori'])) {
            $this->db->where('km.kategori', $filters['kategori']);
        }
        if (!empty($filters['dari'])) {
            $this->db->where('km.tanggal >=', $filters['dari']);
        }
        if (!empty($filters['sampai'])) {
            $this->db->where('km.tanggal <=', $filters['sampai']);
        }

        $this->db->order_by('km.tanggal', 'DESC');
        $this->db->order_by('km.id', 'DESC');
        return $this->db->get()->result();
    }

    public function list_public_by_masjid($rumah_ibadah_id, $limit = 8)
    {
        return $this->db->from('kegiatan_masjid')
            ->where('rumah_ibadah_id', (int)$rumah_ibadah_id)
            ->where('is_published', 1)
            ->order_by('tanggal', 'DESC')
            ->limit((int)$limit)
            ->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->select('km.*, ri.kabupaten_kota_id');
        $this->db->from('kegiatan_masjid km');
        $this->db->join('rumah_ibadah ri', 'ri.id = km.rumah_ibadah_id', 'inner');
        $this->db->where('km.id', (int)$id);
        return $this->db->get()->row();
    }

    public function save($data, $id = NULL)
    {
        if (!empty($id)) {
            return $this->db->where('id', (int)$id)->update('kegiatan_masjid', $data);
        }
        return $this->db->insert('kegiatan_masjid', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', (int)$id)->delete('kegiatan_masjid');
    }
}
