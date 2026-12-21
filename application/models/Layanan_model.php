<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Layanan_model extends CI_Model
{
    private function _join()
    {
        $this->db->select(
            'p.*, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, kl.nama AS kelurahan_nama, ' .
            't.nama AS tipologi_nama, ri.nomor_id_simas, u.nama_lengkap AS handler_nama'
        );
        $this->db->from('permohonan p');
        $this->db->join('kabupaten_kota k', 'k.id = p.kabupaten_kota_id', 'left');
        $this->db->join('kecamatan kc', 'kc.id = p.kecamatan_id', 'left');
        $this->db->join('kelurahan kl', 'kl.id = p.kelurahan_id', 'left');
        $this->db->join('tipologi t', 't.id = p.tipologi_id', 'left');
        $this->db->join('rumah_ibadah ri', 'ri.id = p.rumah_ibadah_id', 'left');
        $this->db->join('users u', 'u.id = p.handled_by', 'left');
    }

    private function _scope($scope)
    {
        if (is_array($scope)) {
            if (!empty($scope['kabupaten_kota_id'])) {
                $this->db->where('p.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
            }
            if (!empty($scope['kecamatan_id'])) {
                $this->db->where('p.kecamatan_id', (int)$scope['kecamatan_id']);
            }
        }
    }

    public function create($data)
    {
        for ($i = 0; $i < 5; $i++) {
            $data['kode_tiket'] = generate_tiket();
            if ($this->db->where('kode_tiket', $data['kode_tiket'])->count_all_results('permohonan') === 0) {
                break;
            }
        }
        $this->db->insert('permohonan', $data);
        return $data['kode_tiket'];
    }

    public function find_by_tiket($kode, $tipe)
    {
        $this->_join();
        $this->db->where('p.kode_tiket', strtoupper(trim($kode)));
        $this->db->where('p.tipe', $tipe);
        return $this->db->get()->row();
    }

    public function count_recent_by_ip($ip, $minutes = 60)
    {
        $this->db->where('ip', $ip);
        $this->db->where('created_at >=', date('Y-m-d H:i:s', time() - $minutes * 60));
        return (int)$this->db->count_all_results('permohonan');
    }

    public function get($id)
    {
        $this->_join();
        $this->db->where('p.id', (int)$id);
        return $this->db->get()->row();
    }

    public function get_list($scope, $tipe = '', $status = '')
    {
        $this->_join();
        $this->_scope($scope);
        if (in_array($tipe, array('pendaftaran', 'bantuan'), TRUE)) {
            $this->db->where('p.tipe', $tipe);
        }
        if (in_array($status, array('baru', 'diproses', 'disetujui', 'ditolak'), TRUE)) {
            $this->db->where('p.status', $status);
        }
        $this->db->order_by("FIELD(p.status,'baru','diproses','disetujui','ditolak')", '', FALSE);
        $this->db->order_by('p.created_at', 'DESC');
        $this->db->limit(300);
        return $this->db->get()->result();
    }

    public function count_open($scope)
    {
        $this->db->from('permohonan p');
        $this->db->where_in('p.status', array('baru', 'diproses'));
        $this->_scope($scope);
        return (int)$this->db->count_all_results();
    }

    public function update_status($id, $status, $catatan, $user_id)
    {
        return $this->db->where('id', (int)$id)->update('permohonan', array(
            'status'     => $status,
            'catatan'    => $catatan,
            'handled_by' => (int)$user_id,
            'handled_at' => date('Y-m-d H:i:s')
        ));
    }
}
