<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Pengajuan Online, Lampiran Berkas, Pencairan & LPJ
 */
class Pengajuan_model extends CI_Model
{
    public static function kategori_options()
    {
        return array(
            'Bantuan Dana / Hibah',
            'Bantuan Operasional',
            'Rehabilitasi Bangunan',
            'Rehabilitasi Pascabencana',
            'Sound System / Inventaris',
            'Beasiswa / Insentif Marbot',
            'Pendaftaran Masjid / Mushalla',
            'Surat Keterangan / Rekomendasi',
            'Pengajuan Lainnya'
        );
    }

    private function _apply_scope($scope)
    {
        if (!is_array($scope)) return;
        if (!empty($scope['rumah_ibadah_id'])) {
            $this->db->where('p.rumah_ibadah_id', (int)$scope['rumah_ibadah_id']);
        } elseif (!empty($scope['kabupaten_kota_id'])) {
            $this->db->where('p.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
        }
    }

    public function create($data, $berkas_list = array())
    {
        $this->db->trans_start();
        $this->db->insert('pengajuan', $data);
        $id = (int)$this->db->insert_id();
        foreach ($berkas_list as $b) {
            $this->db->insert('pengajuan_berkas', array(
                'pengajuan_id' => $id,
                'nama_berkas'  => mb_substr($b['nama_berkas'], 0, 180),
                'file_path'    => $b['file_path'],
                'ukuran_bytes' => (int)$b['ukuran_bytes'],
                'uploaded_by'  => isset($data['created_by']) ? $data['created_by'] : NULL
            ));
        }
        $this->db->trans_complete();
        return $this->db->trans_status() ? $id : FALSE;
    }

    public function add_berkas($pengajuan_id, $nama_berkas, $file_path, $size, $user_id = NULL)
    {
        $this->db->insert('pengajuan_berkas', array(
            'pengajuan_id' => (int)$pengajuan_id,
            'nama_berkas'  => mb_substr((string)$nama_berkas, 0, 180),
            'file_path'    => $file_path,
            'ukuran_bytes' => (int)$size,
            'uploaded_by'  => $user_id
        ));
        return (int)$this->db->insert_id();
    }

    public function get_berkas($pengajuan_id)
    {
        return $this->db->where('pengajuan_id', (int)$pengajuan_id)
            ->order_by('id', 'ASC')
            ->get('pengajuan_berkas')->result();
    }

    public function get_berkas_by_id($berkas_id)
    {
        $this->db->select('b.*, p.rumah_ibadah_id, p.kabupaten_kota_id, p.kode_tiket');
        $this->db->from('pengajuan_berkas b');
        $this->db->join('pengajuan p', 'p.id = b.pengajuan_id', 'inner');
        $this->db->where('b.id', (int)$berkas_id);
        return $this->db->get()->row();
    }

    public function get_by_tiket($kode_tiket)
    {
        $this->db->select('p.*, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, kl.nama AS kelurahan_nama, ri.kode_registrasi, ri.slug AS masjid_slug');
        $this->db->from('pengajuan p');
        $this->db->join('kabupaten_kota k', 'k.id = p.kabupaten_kota_id', 'left');
        $this->db->join('kecamatan kc', 'kc.id = p.kecamatan_id', 'left');
        $this->db->join('kelurahan kl', 'kl.id = p.kelurahan_id', 'left');
        $this->db->join('rumah_ibadah ri', 'ri.id = p.rumah_ibadah_id', 'left');
        $this->db->where('p.kode_tiket', strtoupper(trim((string)$kode_tiket)));
        $row = $this->db->get()->row();
        if ($row) {
            $row->berkas = $this->get_berkas($row->id);
        }
        return $row;
    }

    public function get_by_id($id)
    {
        $this->db->select('p.*, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, kl.nama AS kelurahan_nama, ri.kode_registrasi, ri.nama AS masjid_ref_nama, u.nama_lengkap AS handler_nama');
        $this->db->from('pengajuan p');
        $this->db->join('kabupaten_kota k', 'k.id = p.kabupaten_kota_id', 'left');
        $this->db->join('kecamatan kc', 'kc.id = p.kecamatan_id', 'left');
        $this->db->join('kelurahan kl', 'kl.id = p.kelurahan_id', 'left');
        $this->db->join('rumah_ibadah ri', 'ri.id = p.rumah_ibadah_id', 'left');
        $this->db->join('users u', 'u.id = p.handled_by', 'left');
        $this->db->where('p.id', (int)$id);
        $row = $this->db->get()->row();
        if ($row) {
            $row->berkas = $this->get_berkas($row->id);
        }
        return $row;
    }

    public function list_admin($scope = NULL, $status = '', $kategori = '')
    {
        $this->db->select('p.*, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, (SELECT COUNT(*) FROM pengajuan_berkas b WHERE b.pengajuan_id = p.id) AS total_berkas');
        $this->db->from('pengajuan p');
        $this->db->join('kabupaten_kota k', 'k.id = p.kabupaten_kota_id', 'left');
        $this->db->join('kecamatan kc', 'kc.id = p.kecamatan_id', 'left');
        $this->_apply_scope($scope);
        if ($status !== '' && in_array($status, array('diajukan','verifikasi','disetujui','dicairkan','selesai','ditolak'), TRUE)) {
            $this->db->where('p.status', $status);
        }
        if ($kategori !== '') {
            $this->db->where('p.kategori', $kategori);
        }
        $this->db->order_by('p.created_at', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Rekap AGREGAT pengajuan khusus PD DMI Kab/Kota (mode terbatas)
     * TIDAK mengembalikan nama pemohon, HP, rekening, RAB, maupun file berkas!
     */
    public function get_kabkota_aggregate($kabupaten_kota_id)
    {
        $out = array(
            'total'       => 0,
            'by_status'   => array('diajukan' => 0, 'verifikasi' => 0, 'disetujui' => 0, 'dicairkan' => 0, 'selesai' => 0, 'ditolak' => 0),
            'by_kategori' => array()
        );
        $rows = $this->db->select('status, COUNT(*) AS jml')
            ->from('pengajuan')
            ->where('kabupaten_kota_id', (int)$kabupaten_kota_id)
            ->group_by('status')
            ->get()->result();
        foreach ($rows as $r) {
            if (isset($out['by_status'][$r->status])) {
                $out['by_status'][$r->status] = (int)$r->jml;
            }
            $out['total'] += (int)$r->jml;
        }
        $out['by_kategori'] = $this->db->select('kategori, COUNT(*) AS total, SUM(CASE WHEN status IN ("disetujui","dicairkan","selesai") THEN 1 ELSE 0 END) AS disetujui', FALSE)
            ->from('pengajuan')
            ->where('kabupaten_kota_id', (int)$kabupaten_kota_id)
            ->group_by('kategori')
            ->order_by('total', 'DESC')
            ->get()->result();
        return $out;
    }

    public function count_open($scope = NULL)
    {
        $this->db->from('pengajuan p');
        $this->db->where_in('p.status', array('diajukan', 'verifikasi'));
        $this->_apply_scope($scope);
        return (int)$this->db->count_all_results();
    }

    public function has_overdue_lpj($rumah_ibadah_id)
    {
        if ((int)$rumah_ibadah_id <= 0) return FALSE;
        $this->db->from('pengajuan');
        $this->db->where('rumah_ibadah_id', (int)$rumah_ibadah_id);
        $this->db->where('status', 'dicairkan');
        $this->db->where('lpj_file_path IS NULL', NULL, FALSE);
        $this->db->where('tenggat_lpj IS NOT NULL', NULL, FALSE);
        $this->db->where('tenggat_lpj <', date('Y-m-d'));
        return (int)$this->db->count_all_results() > 0;
    }

    public function count_recent_by_ip($ip, $minutes = 60)
    {
        $this->db->where('ip', $ip);
        $this->db->where('created_at >=', date('Y-m-d H:i:s', time() - $minutes * 60));
        return (int)$this->db->count_all_results('pengajuan');
    }

    public function update_status($id, $data)
    {
        return $this->db->where('id', (int)$id)->update('pengajuan', $data);
    }

    public function submit_lpj($id, $file_path, $catatan)
    {
        return $this->db->where('id', (int)$id)->update('pengajuan', array(
            'lpj_file_path'    => $file_path,
            'lpj_catatan'      => $catatan,
            'lpj_submitted_at' => date('Y-m-d H:i:s')
        ));
    }
}
