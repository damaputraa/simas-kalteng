<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Pusat Operasional Harian Takmir ("Kantor Digital Masjid"):
 * 1. Jadwal Imam & Khatib Jumat + Bursa Pengganti antar-Masjid se-Kab/Kota
 * 2. Bank Template Surat & Administrasi Otomatis (Kop Masjid -> PDF)
 * 3. Inventaris & Pengingat Perawatan Aset Masjid
 * 4. Kalkulator & Distribusi Zakat / Kurban + Kupon Antrean QR Code
 * 5. Laporan Kas Jumat & Gamifikasi Transparansi / Kelengkapan Data Masjid
 */
class Takmir_ops_model extends CI_Model
{
    private function _apply_ri_scope($scope, $alias = 'ri')
    {
        if (!is_array($scope)) return;
        if (!empty($scope['rumah_ibadah_id'])) {
            $this->db->where($alias . '.id', (int)$scope['rumah_ibadah_id']);
        } elseif (!empty($scope['kabupaten_kota_id'])) {
            $this->db->where($alias . '.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
        }
    }

    // =========================================================================
    // 1. JADWAL IMAM & KHATIB JUMAT
    // =========================================================================
    public function list_imam_khatib($scope = NULL, $filters = array())
    {
        $this->db->select('j.*, ri.nama AS masjid_nama, ri.jenis AS masjid_jenis, ri.alamat AS masjid_alamat, ri.kabupaten_kota_id, ri.latitude, ri.longitude, ri.slug AS masjid_slug, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama');
        $this->db->from('jadwal_imam_khatib j');
        $this->db->join('rumah_ibadah ri', 'ri.id = j.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'left');
        $this->_apply_ri_scope($scope, 'ri');

        if (!empty($filters['rumah_ibadah_id'])) {
            $this->db->where('j.rumah_ibadah_id', (int)$filters['rumah_ibadah_id']);
        }
        if (!empty($filters['kabupaten_kota_id'])) {
            $this->db->where('ri.kabupaten_kota_id', (int)$filters['kabupaten_kota_id']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('j.status_konfirmasi', $filters['status']);
        }
        if (!empty($filters['dari'])) {
            $this->db->where('j.tanggal_jumat >=', $filters['dari']);
        }
        if (!empty($filters['sampai'])) {
            $this->db->where('j.tanggal_jumat <=', $filters['sampai']);
        }
        $this->db->order_by('j.tanggal_jumat', 'DESC');
        $this->db->order_by('j.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_imam_khatib($id)
    {
        $this->db->select('j.*, ri.nama AS masjid_nama, ri.kabupaten_kota_id');
        $this->db->from('jadwal_imam_khatib j');
        $this->db->join('rumah_ibadah ri', 'ri.id = j.rumah_ibadah_id', 'inner');
        $this->db->where('j.id', (int)$id);
        return $this->db->get()->row();
    }

    public function save_imam_khatib($data, $id = NULL)
    {
        if ($id) {
            $this->db->where('id', (int)$id)->update('jadwal_imam_khatib', $data);
            return (int)$id;
        }
        $this->db->insert('jadwal_imam_khatib', $data);
        return (int)$this->db->insert_id();
    }

    public function delete_imam_khatib($id)
    {
        return $this->db->where('id', (int)$id)->delete('jadwal_imam_khatib');
    }

    /**
     * Daftar jadwal Shalat Jumat mendatang / minggu ini untuk halaman publik Info "Jumat Ini"
     */
    public function upcoming_jumat_public($kab_id = 0, $limit = 40)
    {
        $today = date('Y-m-d');
        $this->db->select('j.*, ri.nama AS masjid_nama, ri.slug AS masjid_slug, ri.jenis AS masjid_jenis, ri.alamat AS masjid_alamat, ri.latitude, ri.longitude, ri.foto_utama, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama');
        $this->db->from('jadwal_imam_khatib j');
        $this->db->join('rumah_ibadah ri', 'ri.id = j.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'left');
        $this->db->where('ri.status_verifikasi', 'disetujui');
        $this->db->where('j.tanggal_jumat >=', $today);
        if ((int)$kab_id > 0) {
            $this->db->where('ri.kabupaten_kota_id', (int)$kab_id);
        }
        $this->db->order_by('j.tanggal_jumat', 'ASC');
        $this->db->order_by('ri.nama', 'ASC');
        $this->db->limit((int)$limit);
        return $this->db->get()->result();
    }

    // =========================================================================
    // 2. BURSA / KOORDINASI IMAM & KHATIB PENGGANTI SE-KABUPATEN/KOTA
    // =========================================================================
    public function list_bursa($kab_id = 0, $filters = array())
    {
        $this->db->select('b.*, k.nama AS kabupaten_nama, ri.nama AS masjid_asal');
        $this->db->from('bursa_khatib b');
        $this->db->join('kabupaten_kota k', 'k.id = b.kabupaten_kota_id', 'inner');
        $this->db->join('rumah_ibadah ri', 'ri.id = b.rumah_ibadah_id', 'left');
        if ((int)$kab_id > 0) {
            $this->db->where('b.kabupaten_kota_id', (int)$kab_id);
        }
        if (!empty($filters['status_siap'])) {
            $this->db->where('b.status_siap', $filters['status_siap']);
        }
        if (!empty($filters['peran'])) {
            $this->db->where('b.peran', $filters['peran']);
        }
        $this->db->order_by("FIELD(b.status_siap, 'siap', 'terjadwal', 'nonaktif')", '', FALSE);
        $this->db->order_by('b.nama_lengkap', 'ASC');
        return $this->db->get()->result();
    }

    public function get_bursa($id)
    {
        return $this->db->get_where('bursa_khatib', array('id' => (int)$id))->row();
    }

    public function save_bursa($data, $id = NULL)
    {
        if ($id) {
            $this->db->where('id', (int)$id)->update('bursa_khatib', $data);
            return (int)$id;
        }
        $this->db->insert('bursa_khatib', $data);
        return (int)$this->db->insert_id();
    }

    public function delete_bursa($id)
    {
        return $this->db->where('id', (int)$id)->delete('bursa_khatib');
    }

    // =========================================================================
    // 3. BANK TEMPLATE SURAT & ADMINISTRASI OTOMATIS
    // =========================================================================
    public static function surat_templates()
    {
        return array(
            'undangan_rapat'    => array('label' => 'Surat Undangan Rapat Takmir / Jamaah',  'kode' => 'UND', 'icon' => 'fa-solid fa-envelope-open-text'),
            'sk_kepengurusan'   => array('label' => 'SK Kepengurusan / Penetapan Panitia',   'kode' => 'SK',  'icon' => 'fa-solid fa-file-shield'),
            'proposal_bantuan'  => array('label' => 'Surat Pengantar Proposal Bantuan',      'kode' => 'PRP', 'icon' => 'fa-solid fa-hand-holding-dollar'),
            'keterangan_marbot' => array('label' => 'Surat Keterangan Marbot / Imam / SDM',  'kode' => 'SKT', 'icon' => 'fa-solid fa-id-badge'),
            'umum'              => array('label' => 'Surat Resmi / Keterangan Umum Masjid',  'kode' => 'SRT', 'icon' => 'fa-solid fa-file-lines')
        );
    }

    public function list_surat($scope = NULL, $filters = array())
    {
        $this->db->select('s.*, ri.nama AS masjid_nama, ri.kabupaten_kota_id, k.nama AS kabupaten_nama');
        $this->db->from('surat_masjid s');
        $this->db->join('rumah_ibadah ri', 'ri.id = s.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->_apply_ri_scope($scope, 'ri');
        if (!empty($filters['rumah_ibadah_id'])) {
            $this->db->where('s.rumah_ibadah_id', (int)$filters['rumah_ibadah_id']);
        }
        if (!empty($filters['jenis_surat'])) {
            $this->db->where('s.jenis_surat', $filters['jenis_surat']);
        }
        $this->db->order_by('s.tanggal_surat', 'DESC');
        $this->db->order_by('s.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_surat($id)
    {
        $this->db->select('s.*, ri.nama AS masjid_nama, ri.jenis AS masjid_jenis, ri.alamat AS masjid_alamat, ri.no_telp AS masjid_telp, ri.email AS masjid_email, ri.kode_registrasi, ri.kabupaten_kota_id, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, kl.nama AS kelurahan_nama');
        $this->db->from('surat_masjid s');
        $this->db->join('rumah_ibadah ri', 'ri.id = s.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'left');
        $this->db->join('kelurahan kl', 'kl.id = ri.kelurahan_id', 'left');
        $this->db->where('s.id', (int)$id);
        return $this->db->get()->row();
    }

    public function save_surat($data, $id = NULL)
    {
        if ($id) {
            $this->db->where('id', (int)$id)->update('surat_masjid', $data);
            return (int)$id;
        }
        $this->db->insert('surat_masjid', $data);
        return (int)$this->db->insert_id();
    }

    public function delete_surat($id)
    {
        return $this->db->where('id', (int)$id)->delete('surat_masjid');
    }

    // =========================================================================
    // 4. INVENTARIS & PENGINGAT PERAWATAN ASET MASJID
    // =========================================================================
    public static function inventaris_kategori()
    {
        return array('Elektronik & AC', 'Audio / Sound System', 'Karpet & Kebersihan', 'Bangunan & Sanitasi', 'Perlengkapan Ibadah', 'Penerangan & Genset', 'Lainnya');
    }

    public function list_inventaris($scope = NULL, $filters = array())
    {
        $this->db->select('inv.*, ri.nama AS masjid_nama, ri.kabupaten_kota_id, k.nama AS kabupaten_nama');
        $this->db->from('inventaris_masjid inv');
        $this->db->join('rumah_ibadah ri', 'ri.id = inv.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->_apply_ri_scope($scope, 'ri');
        if (!empty($filters['rumah_ibadah_id'])) {
            $this->db->where('inv.rumah_ibadah_id', (int)$filters['rumah_ibadah_id']);
        }
        if (!empty($filters['kategori'])) {
            $this->db->where('inv.kategori', $filters['kategori']);
        }
        if (!empty($filters['kondisi'])) {
            $this->db->where('inv.kondisi', $filters['kondisi']);
        }
        $this->db->order_by('inv.jadwal_servis_berikutnya', 'ASC');
        $this->db->order_by('inv.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_inventaris($id)
    {
        $this->db->select('inv.*, ri.kabupaten_kota_id, ri.nama AS masjid_nama');
        $this->db->from('inventaris_masjid inv');
        $this->db->join('rumah_ibadah ri', 'ri.id = inv.rumah_ibadah_id', 'inner');
        $this->db->where('inv.id', (int)$id);
        return $this->db->get()->row();
    }

    public function save_inventaris($data, $id = NULL)
    {
        if ($id) {
            $this->db->where('id', (int)$id)->update('inventaris_masjid', $data);
            return (int)$id;
        }
        $this->db->insert('inventaris_masjid', $data);
        return (int)$this->db->insert_id();
    }

    public function delete_inventaris($id)
    {
        return $this->db->where('id', (int)$id)->delete('inventaris_masjid');
    }

    public function list_due_inventaris($scope = NULL, $days_ahead = 7)
    {
        if (!$this->db->table_exists('inventaris_masjid')) return array();
        $cutoff = date('Y-m-d', strtotime('+' . (int)$days_ahead . ' days'));
        $this->db->select('inv.*, ri.nama AS masjid_nama');
        $this->db->from('inventaris_masjid inv');
        $this->db->join('rumah_ibadah ri', 'ri.id = inv.rumah_ibadah_id', 'inner');
        $this->_apply_ri_scope($scope, 'ri');
        $this->db->group_start()
            ->where('inv.jadwal_servis_berikutnya <=', $cutoff)
            ->or_where('inv.kondisi !=', 'Baik')
            ->group_end();
        $this->db->order_by('inv.jadwal_servis_berikutnya', 'ASC');
        $this->db->limit(10);
        return $this->db->get()->result();
    }

    // =========================================================================
    // 5. KALKULATOR & DISTRIBUSI ZAKAT / KURBAN + KUPON QR CODE
    // =========================================================================
    public function list_kampanye($scope = NULL, $tipe = '')
    {
        $this->db->select(
            'zk.*, ri.nama AS masjid_nama, ri.kabupaten_kota_id, k.nama AS kabupaten_nama, ' .
            '(SELECT COUNT(*) FROM zakat_kurban_donatur d WHERE d.kampanye_id = zk.id) AS total_donatur, ' .
            '(SELECT COALESCE(SUM(d.jumlah_jiwa),0) FROM zakat_kurban_donatur d WHERE d.kampanye_id = zk.id) AS total_jiwa, ' .
            '(SELECT COALESCE(SUM(d.berat_kg),0) FROM zakat_kurban_donatur d WHERE d.kampanye_id = zk.id) AS total_berat_kg, ' .
            '(SELECT COALESCE(SUM(d.nominal_rp),0) FROM zakat_kurban_donatur d WHERE d.kampanye_id = zk.id) AS total_nominal_rp, ' .
            '(SELECT COUNT(*) FROM zakat_kurban_distribusi p WHERE p.kampanye_id = zk.id) AS total_kupon, ' .
            '(SELECT COUNT(*) FROM zakat_kurban_distribusi p WHERE p.kampanye_id = zk.id AND p.status_ambil = "sudah") AS kupon_diambil',
            FALSE
        );
        $this->db->from('zakat_kurban_kampanye zk');
        $this->db->join('rumah_ibadah ri', 'ri.id = zk.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->_apply_ri_scope($scope, 'ri');
        if (in_array($tipe, array('zakat_fitrah', 'zakat_mal', 'kurban'), TRUE)) {
            $this->db->where('zk.tipe', $tipe);
        }
        $this->db->order_by('zk.tanggal_pelaksanaan', 'DESC');
        $this->db->order_by('zk.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_kampanye($id)
    {
        $this->db->select('zk.*, ri.nama AS masjid_nama, ri.alamat AS masjid_alamat, ri.kabupaten_kota_id, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama');
        $this->db->from('zakat_kurban_kampanye zk');
        $this->db->join('rumah_ibadah ri', 'ri.id = zk.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'left');
        $this->db->where('zk.id', (int)$id);
        return $this->db->get()->row();
    }

    public function save_kampanye($data, $id = NULL)
    {
        if ($id) {
            $this->db->where('id', (int)$id)->update('zakat_kurban_kampanye', $data);
            return (int)$id;
        }
        $this->db->insert('zakat_kurban_kampanye', $data);
        return (int)$this->db->insert_id();
    }

    public function delete_kampanye($id)
    {
        $this->db->where('kampanye_id', (int)$id)->delete('zakat_kurban_donatur');
        $this->db->where('kampanye_id', (int)$id)->delete('zakat_kurban_distribusi');
        return $this->db->where('id', (int)$id)->delete('zakat_kurban_kampanye');
    }

    public function list_donatur($kampanye_id)
    {
        return $this->db->where('kampanye_id', (int)$kampanye_id)->order_by('id', 'DESC')->get('zakat_kurban_donatur')->result();
    }

    public function get_donatur($id)
    {
        $this->db->select('d.*, ri.kabupaten_kota_id');
        $this->db->from('zakat_kurban_donatur d');
        $this->db->join('rumah_ibadah ri', 'ri.id = d.rumah_ibadah_id', 'inner');
        $this->db->where('d.id', (int)$id);
        return $this->db->get()->row();
    }

    public function save_donatur($data)
    {
        $this->db->insert('zakat_kurban_donatur', $data);
        return (int)$this->db->insert_id();
    }

    public function delete_donatur($id)
    {
        return $this->db->where('id', (int)$id)->delete('zakat_kurban_donatur');
    }

    public function list_distribusi($kampanye_id)
    {
        return $this->db->where('kampanye_id', (int)$kampanye_id)->order_by('rt_rw', 'ASC')->order_by('id', 'ASC')->get('zakat_kurban_distribusi')->result();
    }

    public function get_distribusi($id)
    {
        $this->db->select('p.*, ri.kabupaten_kota_id');
        $this->db->from('zakat_kurban_distribusi p');
        $this->db->join('rumah_ibadah ri', 'ri.id = p.rumah_ibadah_id', 'inner');
        $this->db->where('p.id', (int)$id);
        return $this->db->get()->row();
    }

    public function save_distribusi($data)
    {
        $this->db->insert('zakat_kurban_distribusi', $data);
        return (int)$this->db->insert_id();
    }

    public function toggle_ambil_distribusi($id)
    {
        $row = $this->db->get_where('zakat_kurban_distribusi', array('id' => (int)$id))->row();
        if (!$row) return FALSE;
        $next = ($row->status_ambil === 'sudah') ? 'belum' : 'sudah';
        $this->db->where('id', (int)$id)->update('zakat_kurban_distribusi', array(
            'status_ambil' => $next,
            'diambil_at'   => ($next === 'sudah') ? date('Y-m-d H:i:s') : NULL
        ));
        return $next;
    }

    public function delete_distribusi($id)
    {
        return $this->db->where('id', (int)$id)->delete('zakat_kurban_distribusi');
    }

    public function public_zakat_kurban_active($kab_id = 0, $limit = 12)
    {
        if (!$this->db->table_exists('zakat_kurban_kampanye')) return array();
        $this->db->select(
            'zk.*, ri.nama AS masjid_nama, ri.slug AS masjid_slug, ri.alamat AS masjid_alamat, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, ' .
            '(SELECT COUNT(*) FROM zakat_kurban_donatur d WHERE d.kampanye_id = zk.id) AS total_donatur, ' .
            '(SELECT COALESCE(SUM(d.berat_kg),0) FROM zakat_kurban_donatur d WHERE d.kampanye_id = zk.id) AS total_berat_kg, ' .
            '(SELECT COALESCE(SUM(d.nominal_rp),0) FROM zakat_kurban_donatur d WHERE d.kampanye_id = zk.id) AS total_nominal_rp, ' .
            '(SELECT COUNT(*) FROM zakat_kurban_distribusi p WHERE p.kampanye_id = zk.id) AS total_kupon',
            FALSE
        );
        $this->db->from('zakat_kurban_kampanye zk');
        $this->db->join('rumah_ibadah ri', 'ri.id = zk.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'left');
        $this->db->where('ri.status_verifikasi', 'disetujui');
        $this->db->where('zk.tampil_publik', 1);
        if ((int)$kab_id > 0) {
            $this->db->where('ri.kabupaten_kota_id', (int)$kab_id);
        }
        $this->db->order_by('zk.tanggal_pelaksanaan', 'DESC');
        $this->db->limit((int)$limit);
        return $this->db->get()->result();
    }

    // =========================================================================
    // 6. LAPORAN KAS MINGGUAN / JUMAT
    // =========================================================================
    public function get_kas_periode($rumah_ibadah_id, $dari, $sampai)
    {
        $mid = (int)$rumah_ibadah_id;
        // Saldo awal sebelum tanggal $dari
        $before = $this->db->select(
            "COALESCE(SUM(CASE WHEN jenis='pemasukan' THEN nominal ELSE -nominal END), 0) AS saldo_awal",
            FALSE
        )->from('kas_transaksi')
            ->where('rumah_ibadah_id', $mid)
            ->where('tanggal <', $dari)
            ->get()->row();
        $saldo_awal = $before ? (float)$before->saldo_awal : 0.0;

        $rows = $this->db->select('kt.*, u.nama_lengkap AS pencatat')
            ->from('kas_transaksi kt')
            ->join('users u', 'u.id = kt.created_by', 'left')
            ->where('kt.rumah_ibadah_id', $mid)
            ->where('kt.tanggal >=', $dari)
            ->where('kt.tanggal <=', $sampai)
            ->order_by('kt.tanggal', 'ASC')
            ->order_by('kt.id', 'ASC')
            ->get()->result();

        $masuk = 0.0;
        $keluar = 0.0;
        foreach ($rows as $r) {
            if ($r->jenis === 'pemasukan') $masuk += (float)$r->nominal;
            else $keluar += (float)$r->nominal;
        }
        return array(
            'dari'       => $dari,
            'sampai'     => $sampai,
            'saldo_awal' => $saldo_awal,
            'masuk'      => $masuk,
            'keluar'     => $keluar,
            'saldo_akhir'=> $saldo_awal + $masuk - $keluar,
            'rows'       => $rows
        );
    }

    // =========================================================================
    // 7. GAMIFIKASI RINGAN (TRANSPARANSI KAS RUTIN & KELENGKAPAN PROFIL)
    // =========================================================================
    public function get_gamifikasi_leaderboard($limit = 6)
    {
        $sql = "SELECT ri.id, ri.slug, ri.jenis, ri.nama, ri.alamat, ri.latitude, ri.longitude,
                    ri.daya_tampung, ri.luas_tanah, ri.luas_bangunan, ri.tahun_berdiri, ri.nama_ketua_takmir,
                    t.nama AS tipologi_nama, t.badge_color AS tipologi_badge,
                    k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama,
                    (SELECT file_path FROM rumah_ibadah_foto f WHERE f.rumah_ibadah_id = ri.id ORDER BY f.is_primary DESC, f.urutan ASC, f.id ASC LIMIT 1) AS foto_utama,
                    (SELECT COUNT(*) FROM rumah_ibadah_foto f WHERE f.rumah_ibadah_id = ri.id) AS cnt_foto,
                    (SELECT COUNT(*) FROM rumah_ibadah_fasilitas fas WHERE fas.rumah_ibadah_id = ri.id) AS cnt_fas,
                    (SELECT COUNT(*) FROM sdm_masjid s WHERE s.rumah_ibadah_id = ri.id) AS cnt_sdm,
                    (SELECT COUNT(*) FROM kas_transaksi kt WHERE kt.rumah_ibadah_id = ri.id) AS cnt_kas,
                    (SELECT COUNT(*) FROM kegiatan_masjid kg WHERE kg.rumah_ibadah_id = ri.id) AS cnt_keg
                FROM rumah_ibadah ri
                INNER JOIN tipologi t ON t.id = ri.tipologi_id
                INNER JOIN kabupaten_kota k ON k.id = ri.kabupaten_kota_id
                LEFT JOIN kecamatan kc ON kc.id = ri.kecamatan_id
                WHERE ri.status_verifikasi = 'disetujui'
                ORDER BY (
                    (CASE WHEN ri.latitude IS NOT NULL AND ri.longitude IS NOT NULL THEN 15 ELSE 0 END) +
                    (CASE WHEN ri.tahun_berdiri IS NOT NULL AND ri.tahun_berdiri > 0 THEN 10 ELSE 0 END) +
                    (CASE WHEN ri.luas_tanah > 0 AND ri.luas_bangunan > 0 THEN 10 ELSE 0 END) +
                    (CASE WHEN ri.nama_ketua_takmir IS NOT NULL AND ri.nama_ketua_takmir <> '' THEN 10 ELSE 0 END) +
                    (CASE WHEN (SELECT COUNT(*) FROM rumah_ibadah_foto f2 WHERE f2.rumah_ibadah_id = ri.id) > 0 THEN 15 ELSE 0 END) +
                    (CASE WHEN (SELECT COUNT(*) FROM rumah_ibadah_fasilitas fas2 WHERE fas2.rumah_ibadah_id = ri.id) > 0 THEN 10 ELSE 0 END) +
                    (CASE WHEN (SELECT COUNT(*) FROM sdm_masjid s2 WHERE s2.rumah_ibadah_id = ri.id) > 0 THEN 15 ELSE 0 END) +
                    (CASE WHEN (SELECT COUNT(*) FROM kas_transaksi kt2 WHERE kt2.rumah_ibadah_id = ri.id) > 0 THEN 15 ELSE 0 END)
                ) DESC,
                (SELECT COUNT(*) FROM kas_transaksi kt3 WHERE kt3.rumah_ibadah_id = ri.id) DESC,
                ri.nama ASC
                LIMIT ?";
        $rows = $this->db->query($sql, array((int)$limit))->result();
        foreach ($rows as $r) {
            $score = 0;
            if (!empty($r->latitude) && !empty($r->longitude)) $score += 15;
            if (!empty($r->tahun_berdiri)) $score += 10;
            if ((float)$r->luas_tanah > 0 && (float)$r->luas_bangunan > 0) $score += 10;
            if (!empty($r->nama_ketua_takmir)) $score += 10;
            if ((int)$r->cnt_foto > 0) $score += 15;
            if ((int)$r->cnt_fas > 0) $score += 10;
            if ((int)$r->cnt_sdm > 0) $score += 15;
            if ((int)$r->cnt_kas > 0) $score += 15;
            $r->skor_kelengkapan = min(100, $score);
            $badges = array();
            if ($score >= 85) {
                $badges[] = array('label' => 'Data Terlengkap', 'cls' => 'bg-success-subtle text-success border-success-subtle', 'icon' => 'fa-solid fa-circle-check');
            }
            if ((int)$r->cnt_kas >= 3) {
                $badges[] = array('label' => 'Kas Rutin & Transparan', 'cls' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle', 'icon' => 'fa-solid fa-award');
            } elseif ((int)$r->cnt_kas > 0) {
                $badges[] = array('label' => 'Kas Aktif', 'cls' => 'bg-info-subtle text-info-emphasis border-info-subtle', 'icon' => 'fa-solid fa-wallet');
            }
            if ((int)$r->cnt_keg > 0) {
                $badges[] = array('label' => 'Masjid Makmur', 'cls' => 'bg-primary-subtle text-primary border-primary-subtle', 'icon' => 'fa-solid fa-star');
            }
            $r->badges = $badges;
        }
        return $rows;
    }

    /**
     * Hitung lencana apresiasi untuk 1 masjid (untuk ditampilkan di Profil Pilihan & Detail Profil)
     */
    public function get_badges_map($ids = array())
    {
        if (empty($ids)) return array();
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $in  = implode(',', $ids);
        $sql = "SELECT ri.id, ri.latitude, ri.longitude, ri.tahun_berdiri, ri.luas_tanah, ri.luas_bangunan, ri.nama_ketua_takmir,
                    (SELECT COUNT(*) FROM rumah_ibadah_foto f WHERE f.rumah_ibadah_id = ri.id) AS cnt_foto,
                    (SELECT COUNT(*) FROM rumah_ibadah_fasilitas fas WHERE fas.rumah_ibadah_id = ri.id) AS cnt_fas,
                    (SELECT COUNT(*) FROM sdm_masjid s WHERE s.rumah_ibadah_id = ri.id) AS cnt_sdm,
                    (SELECT COUNT(*) FROM kas_transaksi kt WHERE kt.rumah_ibadah_id = ri.id) AS cnt_kas,
                    (SELECT COUNT(*) FROM kegiatan_masjid kg WHERE kg.rumah_ibadah_id = ri.id) AS cnt_keg
                FROM rumah_ibadah ri WHERE ri.id IN ($in)";
        $map = array();
        foreach ($this->db->query($sql)->result() as $r) {
            $score = 0;
            if (!empty($r->latitude) && !empty($r->longitude)) $score += 15;
            if (!empty($r->tahun_berdiri)) $score += 10;
            if ((float)$r->luas_tanah > 0 && (float)$r->luas_bangunan > 0) $score += 10;
            if (!empty($r->nama_ketua_takmir)) $score += 10;
            if ((int)$r->cnt_foto > 0) $score += 15;
            if ((int)$r->cnt_fas > 0) $score += 10;
            if ((int)$r->cnt_sdm > 0) $score += 15;
            if ((int)$r->cnt_kas > 0) $score += 15;
            $badges = array();
            if ($score >= 85) $badges[] = array('label' => 'Data Lengkap ' . $score . '%', 'icon' => 'fa-solid fa-circle-check', 'color' => '#059669', 'bg' => '#ecfdf5');
            if ((int)$r->cnt_kas >= 3) $badges[] = array('label' => 'Kas Rutin', 'icon' => 'fa-solid fa-award', 'color' => '#b45309', 'bg' => '#fffbeb');
            if ((int)$r->cnt_keg > 0) $badges[] = array('label' => 'Agenda Aktif', 'icon' => 'fa-solid fa-calendar-check', 'color' => '#0369a1', 'bg' => '#f0f9ff');
            $map[(int)$r->id] = array('score' => min(100, $score), 'badges' => $badges);
        }
        return $map;
    }
}
