<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Pengajuan Online, Berkas, Template Google Drive & LPJ — Alur Berjenjang:
 * Admin Masjid -> Verifikasi / Revisi PD DMI Kab/Kota -> Masuk PW DMI Provinsi (Proses / Revisi) -> Pencairan & LPJ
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

    public static function is_registrasi_kategori($kategori, $judul = '')
    {
        $k = strtolower(trim((string)$kategori));
        $j = strtolower(trim((string)$judul));
        return (strpos($k, 'pendaftaran') !== FALSE
            || strpos($k, 'registrasi') !== FALSE
            || strpos($j, 'registrasi masjid') !== FALSE
            || strpos($j, 'registrasi mushalla') !== FALSE);
    }

    public static function all_statuses()
    {
        return array(
            'diajukan'            => 'Baru • Menunggu Verifikasi Kab/Kota',
            'verifikasi_kabkota'  => 'Sedang Diperiksa Kab/Kota',
            'revisi_kabkota'      => 'Revisi Diminta Kab/Kota',
            'diteruskan_provinsi' => 'Diteruskan ke Provinsi (Masuk PW DMI)',
            'verifikasi'          => 'Verifikasi Admin Prov. (PW DMI)',
            'revisi_provinsi'     => 'Revisi Diminta Admin Prov. (PW DMI)',
            'disetujui'           => 'Disetujui Admin Prov. (PW DMI)',
            'dicairkan'           => 'Dicairkan (Menunggu LPJ)',
            'selesai'             => 'Selesai (LPJ Terverifikasi)',
            'ditolak_kabkota'     => 'Ditolak Kab/Kota',
            'ditolak'             => 'Ditolak Admin Prov. (PW DMI)'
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

    public function get_distinct_categories($scope = NULL)
    {
        $base = self::kategori_options();
        $this->db->distinct()->select('p.kategori')->from('pengajuan p');
        $this->_apply_scope($scope);
        foreach ($this->db->get()->result() as $r) {
            if (!empty($r->kategori) && !in_array($r->kategori, $base, TRUE)) {
                $base[] = $r->kategori;
            }
        }
        return $base;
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
        $this->db->select('p.*, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, kl.nama AS kelurahan_nama, ri.kode_registrasi, ri.slug AS masjid_slug, uk.nama_lengkap AS kabkota_handler_nama, u.nama_lengkap AS handler_nama');
        $this->db->from('pengajuan p');
        $this->db->join('kabupaten_kota k', 'k.id = p.kabupaten_kota_id', 'left');
        $this->db->join('kecamatan kc', 'kc.id = p.kecamatan_id', 'left');
        $this->db->join('kelurahan kl', 'kl.id = p.kelurahan_id', 'left');
        $this->db->join('rumah_ibadah ri', 'ri.id = p.rumah_ibadah_id', 'left');
        $this->db->join('users uk', 'uk.id = p.kabkota_handled_by', 'left');
        $this->db->join('users u', 'u.id = p.handled_by', 'left');
        $this->db->where('p.kode_tiket', strtoupper(trim((string)$kode_tiket)));
        $row = $this->db->get()->row();
        if ($row) {
            $row->berkas = $this->get_berkas($row->id);
        }
        return $row;
    }

    public function get_by_id($id)
    {
        $this->db->select('p.*, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, kl.nama AS kelurahan_nama, ri.kode_registrasi, ri.nama AS masjid_ref_nama, u.nama_lengkap AS handler_nama, uk.nama_lengkap AS kabkota_handler_nama');
        $this->db->from('pengajuan p');
        $this->db->join('kabupaten_kota k', 'k.id = p.kabupaten_kota_id', 'left');
        $this->db->join('kecamatan kc', 'kc.id = p.kecamatan_id', 'left');
        $this->db->join('kelurahan kl', 'kl.id = p.kelurahan_id', 'left');
        $this->db->join('rumah_ibadah ri', 'ri.id = p.rumah_ibadah_id', 'left');
        $this->db->join('users u', 'u.id = p.handled_by', 'left');
        $this->db->join('users uk', 'uk.id = p.kabkota_handled_by', 'left');
        $this->db->where('p.id', (int)$id);
        $row = $this->db->get()->row();
        if ($row) {
            $row->berkas = $this->get_berkas($row->id);
        }
        return $row;
    }

    public function list_admin($scope = NULL, $status = '', $kategori = '', $stage = '', $extra = array())
    {
        $this->db->select('p.*, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, uk.nama_lengkap AS kabkota_handler_nama, (SELECT COUNT(*) FROM pengajuan_berkas b WHERE b.pengajuan_id = p.id) AS total_berkas');
        $this->db->from('pengajuan p');
        $this->db->join('kabupaten_kota k', 'k.id = p.kabupaten_kota_id', 'left');
        $this->db->join('kecamatan kc', 'kc.id = p.kecamatan_id', 'left');
        $this->db->join('users uk', 'uk.id = p.kabkota_handled_by', 'left');
        $this->_apply_scope($scope);

        if ($stage === 'provinsi') {
            $this->db->where_in('p.status', array('diteruskan_provinsi', 'verifikasi', 'revisi_provinsi', 'disetujui', 'dicairkan', 'selesai', 'ditolak'));
        } elseif ($stage === 'kabkota') {
            $this->db->where_in('p.status', array('diajukan', 'verifikasi_kabkota', 'revisi_kabkota', 'ditolak_kabkota'));
        }

        $valid_statuses = array_keys(self::all_statuses());
        if ($status !== '' && in_array($status, $valid_statuses, TRUE)) {
            $this->db->where('p.status', $status);
        }
        if ($kategori !== '') {
            $this->db->like('p.kategori', $kategori);
        }
        if (!empty($extra['kabupaten_kota_id'])) {
            $this->db->where('p.kabupaten_kota_id', (int)$extra['kabupaten_kota_id']);
        }
        if (!empty($extra['rumah_ibadah_id'])) {
            $this->db->where('p.rumah_ibadah_id', (int)$extra['rumah_ibadah_id']);
        }
        if (!empty($extra['jenis']) && in_array($extra['jenis'], array('Masjid', 'Mushalla'), TRUE)) {
            $this->db->where('p.jenis_rumah_ibadah', $extra['jenis']);
        }
        if (!empty($extra['dari'])) {
            $this->db->where('DATE(p.created_at) >=', $extra['dari']);
        }
        if (!empty($extra['sampai'])) {
            $this->db->where('DATE(p.created_at) <=', $extra['sampai']);
        }

        $this->db->order_by('p.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_stage_counts($scope = NULL)
    {
        $out = array('provinsi' => 0, 'kabkota' => 0, 'semua' => 0, 'baru_kabkota' => 0, 'baru_provinsi' => 0);
        $this->db->select('p.status, COUNT(*) AS jml', FALSE);
        $this->db->from('pengajuan p');
        $this->_apply_scope($scope);
        $this->db->group_by('p.status');
        foreach ($this->db->get()->result() as $r) {
            $c = (int)$r->jml;
            $out['semua'] += $c;
            if (in_array($r->status, array('diajukan', 'verifikasi_kabkota', 'revisi_kabkota', 'ditolak_kabkota'), TRUE)) {
                $out['kabkota'] += $c;
            } else {
                $out['provinsi'] += $c;
            }
            if ($r->status === 'diajukan') {
                $out['baru_kabkota'] += $c;
            }
            if ($r->status === 'diteruskan_provinsi') {
                $out['baru_provinsi'] += $c;
            }
        }
        return $out;
    }

    public function get_kabkota_aggregate($kabupaten_kota_id)
    {
        $out = array(
            'total'       => 0,
            'by_status'   => array(
                'diajukan' => 0, 'verifikasi_kabkota' => 0, 'revisi_kabkota' => 0, 'diteruskan_provinsi' => 0,
                'verifikasi' => 0, 'revisi_provinsi' => 0, 'disetujui' => 0, 'dicairkan' => 0,
                'selesai' => 0, 'ditolak_kabkota' => 0, 'ditolak' => 0
            ),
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
        $out['by_kategori'] = $this->db->select('kategori, COUNT(*) AS total, SUM(CASE WHEN status IN ("diteruskan_provinsi","verifikasi","disetujui","dicairkan","selesai") THEN 1 ELSE 0 END) AS disetujui', FALSE)
            ->from('pengajuan')
            ->where('kabupaten_kota_id', (int)$kabupaten_kota_id)
            ->group_by('kategori')
            ->order_by('total', 'DESC')
            ->get()->result();
        return $out;
    }

    public function count_open($scope = NULL)
    {
        $role = (is_array($scope) && isset($scope['role_slug'])) ? $scope['role_slug'] : '';
        $this->db->from('pengajuan p');
        if ($role === 'admin_kabkota') {
            $this->db->where_in('p.status', array('diajukan', 'verifikasi_kabkota', 'revisi_provinsi'));
        } elseif (is_prov_admin($role)) {
            $this->db->where_in('p.status', array('diteruskan_provinsi', 'verifikasi'));
        } else {
            $this->db->where_in('p.status', array('diajukan', 'verifikasi_kabkota', 'revisi_kabkota', 'diteruskan_provinsi', 'verifikasi', 'revisi_provinsi'));
        }
        $this->_apply_scope($scope);
        return (int)$this->db->count_all_results();
    }

    /**
     * Hitung pengajuan BARU yang belum diproses untuk notifikasi badge angka (khususnya PD DMI Kab/Kota)
     */
    public function count_new_for_role($scope = NULL)
    {
        $role = (is_array($scope) && isset($scope['role_slug'])) ? $scope['role_slug'] : '';
        $this->db->from('pengajuan p');
        if ($role === 'admin_kabkota') {
            $this->db->where_in('p.status', array('diajukan', 'revisi_provinsi'));
        } elseif (is_prov_admin($role)) {
            $this->db->where('p.status', 'diteruskan_provinsi');
        } else {
            $this->db->where_in('p.status', array('revisi_kabkota', 'revisi_provinsi'));
        }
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

    // =========================================================================
    // TEMPLATE GOOGLE DRIVE (FORMAT PENGAJUAN & FORMAT LPJ DARI PROVINSI)
    // =========================================================================
    public function count_active_templates()
    {
        if (!$this->db->table_exists('pengajuan_template')) {
            return 0;
        }
        return (int)$this->db->where('is_active', 1)->count_all_results('pengajuan_template');
    }

    public function list_templates($jenis_dokumen = '', $only_active = TRUE)
    {
        if (!$this->db->table_exists('pengajuan_template')) {
            return array();
        }
        $this->db->select('pt.*, u.nama_lengkap AS pengunggah_nama');
        $this->db->from('pengajuan_template pt');
        $this->db->join('users u', 'u.id = pt.created_by', 'left');
        if ($only_active) {
            $this->db->where('pt.is_active', 1);
        }
        if (in_array($jenis_dokumen, array('format_pengajuan', 'format_lpj'), TRUE)) {
            $this->db->where('pt.jenis_dokumen', $jenis_dokumen);
        }
        $this->db->order_by('pt.jenis_dokumen', 'ASC');
        $this->db->order_by('pt.kategori', 'ASC');
        $this->db->order_by('pt.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_template($id)
    {
        if (!$this->db->table_exists('pengajuan_template')) {
            return NULL;
        }
        return $this->db->get_where('pengajuan_template', array('id' => (int)$id))->row();
    }

    public function save_template($data, $id = NULL)
    {
        if (!empty($id)) {
            return $this->db->where('id', (int)$id)->update('pengajuan_template', $data);
        }
        $this->db->insert('pengajuan_template', $data);
        return (int)$this->db->insert_id();
    }

    public function delete_template($id)
    {
        return $this->db->where('id', (int)$id)->delete('pengajuan_template');
    }
}
