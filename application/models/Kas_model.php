<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Buku Kas Digital Masjid (Pemasukan & Pengeluaran Transparan)
 */
class Kas_model extends CI_Model
{
    public static function kategori_pemasukan()
    {
        return array('Infak Shalat Jumat', 'Kotak Amal Harian', 'Donasi Khusus / ZIS', 'Bantuan / Hibah', 'Unit Usaha Masjid', 'Pemasukan Lainnya');
    }

    public static function kategori_pengeluaran()
    {
        return array('Listrik & Utilitas', 'Honor Imam & Marbot', 'Operasional & Kebersihan', 'Pemeliharaan Sarana', 'Kegiatan Dakwah & TPQ', 'Layanan Sosial / Santunan', 'Pengeluaran Lainnya');
    }

    public function list_by_scope($scope = NULL, $filters = array())
    {
        $this->db->select('kt.*, ri.nama AS masjid_nama, u.nama_lengkap AS pencatat');
        $this->db->from('kas_transaksi kt');
        $this->db->join('rumah_ibadah ri', 'ri.id = kt.rumah_ibadah_id', 'inner');
        $this->db->join('users u', 'u.id = kt.created_by', 'left');
        if (is_array($scope) && !empty($scope['rumah_ibadah_id'])) {
            $this->db->where('kt.rumah_ibadah_id', (int)$scope['rumah_ibadah_id']);
        }
        if (!empty($filters['rumah_ibadah_id'])) {
            $this->db->where('kt.rumah_ibadah_id', (int)$filters['rumah_ibadah_id']);
        }
        if (!empty($filters['jenis']) && in_array($filters['jenis'], array('pemasukan', 'pengeluaran'), TRUE)) {
            $this->db->where('kt.jenis', $filters['jenis']);
        }
        if (!empty($filters['bulan']) && preg_match('/^\d{4}-\d{2}$/', $filters['bulan'])) {
            $this->db->like('kt.tanggal', $filters['bulan'], 'after');
        }
        $this->db->order_by('kt.tanggal', 'DESC');
        $this->db->order_by('kt.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_summary($rumah_ibadah_id = NULL)
    {
        $this->db->select(
            "COALESCE(SUM(CASE WHEN jenis='pemasukan' THEN nominal ELSE 0 END), 0) AS total_masuk, " .
            "COALESCE(SUM(CASE WHEN jenis='pengeluaran' THEN nominal ELSE 0 END), 0) AS total_keluar, " .
            "COUNT(*) AS total_transaksi",
            FALSE
        );
        $this->db->from('kas_transaksi');
        if (!empty($rumah_ibadah_id)) {
            $this->db->where('rumah_ibadah_id', (int)$rumah_ibadah_id);
        }
        $row = $this->db->get()->row();
        $masuk  = $row ? (float)$row->total_masuk : 0.0;
        $keluar = $row ? (float)$row->total_keluar : 0.0;
        return array(
            'total_masuk'     => $masuk,
            'total_keluar'    => $keluar,
            'saldo'           => $masuk - $keluar,
            'total_transaksi' => $row ? (int)$row->total_transaksi : 0
        );
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('kas_transaksi', array('id' => (int)$id))->row();
    }

    public function create($data)
    {
        $this->db->insert('kas_transaksi', $data);
        return (int)$this->db->insert_id();
    }

    public function delete($id)
    {
        $row = $this->get_by_id($id);
        if (!$row) return FALSE;
        $this->db->where('id', (int)$id)->delete('kas_transaksi');
        if (!empty($row->bukti_path)) {
            $full = FCPATH . ltrim($row->bukti_path, '/');
            if (is_file($full)) @unlink($full);
        }
        return TRUE;
    }
}
