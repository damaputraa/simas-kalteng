<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Buku Kas Digital Masjid (Per Masjid/Mushalla — Pemasukan & Pengeluaran Transparan)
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

    /**
     * Daftar rekap kas keuangan MASING-MASING Masjid & Mushalla (untuk Super Admin)
     */
    public function summary_per_masjid($scope = NULL, $jenis = '')
    {
        $this->db->select(
            'ri.id, ri.kode_registrasi, ri.jenis, ri.nama, ri.foto_utama, ri.tampilkan_kas_publik, ' .
            'k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, ' .
            "COALESCE(SUM(CASE WHEN kt.jenis='pemasukan' THEN kt.nominal ELSE 0 END), 0) AS total_masuk, " .
            "COALESCE(SUM(CASE WHEN kt.jenis='pengeluaran' THEN kt.nominal ELSE 0 END), 0) AS total_keluar, " .
            "COALESCE(SUM(CASE WHEN kt.jenis='pemasukan' THEN kt.nominal ELSE -kt.nominal END), 0) AS saldo, " .
            'COUNT(kt.id) AS total_transaksi, MAX(kt.tanggal) AS terakhir_transaksi',
            FALSE
        );
        $this->db->from('rumah_ibadah ri');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'inner');
        $this->db->join('kas_transaksi kt', 'kt.rumah_ibadah_id = ri.id', 'left');

        if (is_array($scope) && !empty($scope['kabupaten_kota_id'])) {
            $this->db->where('ri.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
        }
        if (is_array($scope) && !empty($scope['rumah_ibadah_id'])) {
            $this->db->where('ri.id', (int)$scope['rumah_ibadah_id']);
        }
        if (in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $this->db->where('ri.jenis', $jenis);
        }

        $this->db->group_by('ri.id');
        $this->db->order_by('total_transaksi', 'DESC');
        $this->db->order_by('ri.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function list_by_scope($scope = NULL, $filters = array())
    {
        $this->db->select('kt.*, ri.nama AS masjid_nama, ri.jenis AS jenis_ri, u.nama_lengkap AS pencatat');
        $this->db->from('kas_transaksi kt');
        $this->db->join('rumah_ibadah ri', 'ri.id = kt.rumah_ibadah_id', 'inner');
        $this->db->join('users u', 'u.id = kt.created_by', 'left');
        if (is_array($scope) && !empty($scope['kabupaten_kota_id'])) {
            $this->db->where('ri.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
        }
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

    public function get_summary($rumah_ibadah_id = NULL, $jenis = '', $scope = NULL)
    {
        $this->db->select(
            "COALESCE(SUM(CASE WHEN kt.jenis='pemasukan' THEN kt.nominal ELSE 0 END), 0) AS total_masuk, " .
            "COALESCE(SUM(CASE WHEN kt.jenis='pengeluaran' THEN kt.nominal ELSE 0 END), 0) AS total_keluar, " .
            "COUNT(kt.id) AS total_transaksi",
            FALSE
        );
        $this->db->from('kas_transaksi kt');
        $has_kab_scope = (is_array($scope) && !empty($scope['kabupaten_kota_id']));
        $has_jenis     = in_array($jenis, array('Masjid', 'Mushalla'), TRUE);
        if ($has_jenis || $has_kab_scope) {
            $this->db->join('rumah_ibadah ri', 'ri.id = kt.rumah_ibadah_id', 'inner');
            if ($has_jenis) {
                $this->db->where('ri.jenis', $jenis);
            }
            if ($has_kab_scope) {
                $this->db->where('ri.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
            }
        }
        if (!empty($rumah_ibadah_id)) {
            $this->db->where('kt.rumah_ibadah_id', (int)$rumah_ibadah_id);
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
