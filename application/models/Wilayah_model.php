<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wilayah_model extends CI_Model
{
    public function get_provinsi()
    {
        return $this->db->get_where('provinsi', array('kode' => '62'))->row();
    }

    public function get_all_kabupaten($scope = NULL)
    {
        $this->db->select('k.*, (SELECT COUNT(*) FROM kecamatan kc WHERE kc.kabupaten_kota_id = k.id) AS total_kecamatan');
        $this->db->from('kabupaten_kota k');
        if (is_array($scope) && !empty($scope['kabupaten_kota_id'])) {
            $this->db->where('k.id', (int)$scope['kabupaten_kota_id']);
        }
        $this->db->order_by('k.tipe', 'DESC'); // Kota Palangka Raya first, then Kabupaten
        $this->db->order_by('k.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_kabupaten($id)
    {
        return $this->db->get_where('kabupaten_kota', array('id' => (int)$id))->row();
    }

    public function get_kecamatan_by_kabupaten($kabupaten_kota_id, $scope = NULL)
    {
        $this->db->from('kecamatan');
        $this->db->where('kabupaten_kota_id', (int)$kabupaten_kota_id);
        if (is_array($scope) && !empty($scope['kecamatan_id'])) {
            $this->db->where('id', (int)$scope['kecamatan_id']);
        }
        $this->db->order_by('nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_kecamatan($id)
    {
        $this->db->select('kc.*, k.nama AS kabupaten_nama, k.kode_simas AS kab_kode_simas');
        $this->db->from('kecamatan kc');
        $this->db->join('kabupaten_kota k', 'k.id = kc.kabupaten_kota_id', 'inner');
        $this->db->where('kc.id', (int)$id);
        return $this->db->get()->row();
    }

    public function get_all_kecamatan($kabupaten_kota_id = NULL)
    {
        $this->db->select('kc.*, k.nama AS kabupaten_nama, (SELECT COUNT(*) FROM kelurahan kl WHERE kl.kecamatan_id = kc.id) AS total_kelurahan');
        $this->db->from('kecamatan kc');
        $this->db->join('kabupaten_kota k', 'k.id = kc.kabupaten_kota_id', 'inner');
        if (!empty($kabupaten_kota_id)) {
            $this->db->where('kc.kabupaten_kota_id', (int)$kabupaten_kota_id);
        }
        $this->db->order_by('k.nama', 'ASC');
        $this->db->order_by('kc.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_kelurahan_by_kecamatan($kecamatan_id)
    {
        $this->db->from('kelurahan');
        $this->db->where('kecamatan_id', (int)$kecamatan_id);
        $this->db->order_by('nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_kelurahan($id)
    {
        $this->db->select('kl.*, kc.nama AS kecamatan_nama, kc.kabupaten_kota_id, k.nama AS kabupaten_nama');
        $this->db->from('kelurahan kl');
        $this->db->join('kecamatan kc', 'kc.id = kl.kecamatan_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = kc.kabupaten_kota_id', 'inner');
        $this->db->where('kl.id', (int)$id);
        return $this->db->get()->row();
    }

    public function get_all_kelurahan($kabupaten_kota_id = NULL, $kecamatan_id = NULL)
    {
        $this->db->select('kl.*, kc.nama AS kecamatan_nama, kc.kabupaten_kota_id, k.nama AS kabupaten_nama');
        $this->db->from('kelurahan kl');
        $this->db->join('kecamatan kc', 'kc.id = kl.kecamatan_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = kc.kabupaten_kota_id', 'inner');
        if (!empty($kabupaten_kota_id)) {
            $this->db->where('kc.kabupaten_kota_id', (int)$kabupaten_kota_id);
        }
        if (!empty($kecamatan_id)) {
            $this->db->where('kl.kecamatan_id', (int)$kecamatan_id);
        }
        $this->db->order_by('k.nama', 'ASC');
        $this->db->order_by('kc.nama', 'ASC');
        $this->db->order_by('kl.nama', 'ASC');
        return $this->db->get()->result();
    }

    // --- Master Wilayah CRUD (Super Admin) ---

    public function save_kabupaten($data, $id = NULL)
    {
        if (!empty($id)) {
            return $this->db->where('id', (int)$id)->update('kabupaten_kota', $data);
        }
        $data['provinsi_id'] = 1;
        return $this->db->insert('kabupaten_kota', $data);
    }

    public function delete_kabupaten($id)
    {
        $used_kec = $this->db->where('kabupaten_kota_id', (int)$id)->count_all_results('kecamatan');
        $used_ri  = $this->db->where('kabupaten_kota_id', (int)$id)->count_all_results('rumah_ibadah');
        if ($used_kec > 0 || $used_ri > 0) {
            return array('ok' => FALSE, 'message' => 'Kabupaten/Kota tidak dapat dihapus karena masih memiliki data Kecamatan atau Masjid/Mushalla.');
        }
        $this->db->where('id', (int)$id)->delete('kabupaten_kota');
        return array('ok' => TRUE, 'message' => 'Data Kabupaten/Kota berhasil dihapus.');
    }

    public function save_kecamatan($data, $id = NULL)
    {
        if (!empty($id)) {
            return $this->db->where('id', (int)$id)->update('kecamatan', $data);
        }
        return $this->db->insert('kecamatan', $data);
    }

    public function delete_kecamatan($id)
    {
        $used_kel = $this->db->where('kecamatan_id', (int)$id)->count_all_results('kelurahan');
        $used_ri  = $this->db->where('kecamatan_id', (int)$id)->count_all_results('rumah_ibadah');
        if ($used_kel > 0 || $used_ri > 0) {
            return array('ok' => FALSE, 'message' => 'Kecamatan tidak dapat dihapus karena masih memiliki data Kelurahan/Desa atau Masjid/Mushalla.');
        }
        $this->db->where('id', (int)$id)->delete('kecamatan');
        return array('ok' => TRUE, 'message' => 'Data Kecamatan berhasil dihapus.');
    }

    public function save_kelurahan($data, $id = NULL)
    {
        if (!empty($id)) {
            return $this->db->where('id', (int)$id)->update('kelurahan', $data);
        }
        return $this->db->insert('kelurahan', $data);
    }

    public function delete_kelurahan($id)
    {
        $used_ri = $this->db->where('kelurahan_id', (int)$id)->count_all_results('rumah_ibadah');
        if ($used_ri > 0) {
            return array('ok' => FALSE, 'message' => 'Kelurahan/Desa tidak dapat dihapus karena masih digunakan oleh data Masjid/Mushalla.');
        }
        $this->db->where('id', (int)$id)->delete('kelurahan');
        return array('ok' => TRUE, 'message' => 'Data Kelurahan/Desa berhasil dihapus.');
    }
}
