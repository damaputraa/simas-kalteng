<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model PD DMI Kabupaten/Kota & Struktur Organisasi se-Kalimantan Tengah
 * Mencakup profil sekretariat, periode & SK, struktur pengurus lengkap,
 * arsip berkas SK (aktif & riwayat), serta daftar PC DMI Kecamatan.
 */
class Pd_dmi_model extends CI_Model
{
    public static function kelompok_pengurus_options()
    {
        return array(
            'Dewan Mustasyar / Pembina',
            'Dewan Pakar',
            'Pimpinan Harian',
            'Bidang Organisasi & Kaderisasi',
            'Bidang Idarah (Manajemen Masjid)',
            'Bidang Imarah (Dakwah & Kemakmuran)',
            'Bidang Riayah (Pembangunan & Akustik)',
            'Bidang Pemberdayaan Ekonomi & Sosial',
            'Bidang Pendidikan, Pemuda & Remaja Masjid',
            'Bidang Pemberdayaan Perempuan & Keluarga',
            'Bidang Humas, Media & Kerjasama'
        );
    }

    public static function status_sk_options()
    {
        return array(
            'aktif'        => 'Aktif',
            'segera_habis' => 'Segera Habis',
            'kedaluwarsa'  => 'Kedaluwarsa',
            'belum_ada'    => 'Belum Ada / Belum Lengkap'
        );
    }

    /**
     * Hitung status SK kepengurusan berdasarkan tanggal berlaku_sampai / periode_selesai.
     */
    public static function compute_sk_status($row)
    {
        if (!$row || (empty($row->pd_id) && empty($row->id))) {
            return 'belum_ada';
        }
        $has_core = trim((string)($row->nama_ketua ?? '')) !== ''
                 || trim((string)($row->nomor_sk ?? '')) !== ''
                 || (isset($row->total_pengurus) && (int)$row->total_pengurus > 0);
        if (!$has_core) {
            return 'belum_ada';
        }

        $today = date('Y-m-d');
        $exp   = trim((string)($row->berlaku_sampai ?? ''));
        if ($exp !== '' && $exp !== '0000-00-00') {
            if ($exp < $today) {
                return 'kedaluwarsa';
            }
            $warn_limit = date('Y-m-d', strtotime('+180 days'));
            if ($exp <= $warn_limit) {
                return 'segera_habis';
            }
            return 'aktif';
        }

        $end_yr = isset($row->periode_selesai) ? (int)$row->periode_selesai : 0;
        if ($end_yr > 0) {
            $cur_yr = (int)date('Y');
            if ($end_yr < $cur_yr) {
                return 'kedaluwarsa';
            }
            if ($end_yr === $cur_yr) {
                return 'segera_habis';
            }
            return 'aktif';
        }

        return 'aktif';
    }

    public static function badge_sk_status($status)
    {
        switch ($status) {
            case 'aktif':
                return '<span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-circle-check me-1"></i>Aktif</span>';
            case 'segera_habis':
                return '<span class="badge bg-warning-subtle text-dark border border-warning-subtle"><i class="fa-solid fa-clock me-1"></i>Segera Habis</span>';
            case 'kedaluwarsa':
                return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="fa-solid fa-triangle-exclamation me-1"></i>Kedaluwarsa</span>';
            default:
                return '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle"><i class="fa-regular fa-circle-question me-1"></i>Belum Lengkap</span>';
        }
    }

    /**
     * Ambil seluruh 14 Kabupaten/Kota beserta profil PD DMI, statistik masjid/mushalla,
     * akun admin PD, jumlah pengurus, dan status SK.
     */
    public function get_all_with_summary($filters = array(), $public_only_approved = FALSE)
    {
        $ri_cond = $public_only_approved
            ? " AND ri.status_verifikasi = 'disetujui'"
            : '';

        $sql = "
            SELECT
                k.id AS kabupaten_kota_id,
                k.kode AS kabupaten_kode,
                k.nama AS kabupaten_nama,
                k.tipe AS kabupaten_tipe,
                p.id AS pd_id,
                p.nama_ketua, p.hp_ketua,
                p.nama_ketua_harian, p.hp_ketua_harian,
                p.nama_sekretaris, p.hp_sekretaris,
                p.nama_bendahara, p.hp_bendahara,
                p.periode_mulai, p.periode_selesai, p.periode_label,
                p.nomor_sk, p.tanggal_sk, p.berlaku_sampai, p.sk_file_path,
                p.alamat_sekretariat, p.email, p.kontak_resmi, p.website, p.media_sosial, p.catatan,
                p.updated_at AS pd_updated_at,
                (SELECT COUNT(*) FROM kecamatan kc WHERE kc.kabupaten_kota_id = k.id) AS total_kecamatan,
                (SELECT COUNT(*) FROM rumah_ibadah ri WHERE ri.kabupaten_kota_id = k.id AND ri.jenis = 'Masjid'{$ri_cond}) AS total_masjid,
                (SELECT COUNT(*) FROM rumah_ibadah ri WHERE ri.kabupaten_kota_id = k.id AND ri.jenis = 'Mushalla'{$ri_cond}) AS total_mushalla,
                (SELECT COALESCE(SUM(ri.daya_tampung), 0) FROM rumah_ibadah ri WHERE ri.kabupaten_kota_id = k.id{$ri_cond}) AS total_jamaah,
                (SELECT COUNT(*) FROM pd_dmi_pengurus pg WHERE pg.kabupaten_kota_id = k.id AND pg.is_active = 1) AS total_pengurus,
                (SELECT COUNT(*) FROM pd_dmi_sk_riwayat sk WHERE sk.kabupaten_kota_id = k.id) AS total_arsip_sk,
                (SELECT COUNT(*) FROM pd_dmi_pc_kecamatan pc WHERE pc.kabupaten_kota_id = k.id) AS total_pc,
                (SELECT COUNT(*) FROM users u INNER JOIN roles r ON r.id = u.role_id WHERE r.slug = 'admin_kabkota' AND u.kabupaten_kota_id = k.id AND u.is_active = 1) AS total_admin_pd,
                (SELECT GROUP_CONCAT(u.username SEPARATOR ', ') FROM users u INNER JOIN roles r ON r.id = u.role_id WHERE r.slug = 'admin_kabkota' AND u.kabupaten_kota_id = k.id AND u.is_active = 1) AS admin_usernames
            FROM kabupaten_kota k
            LEFT JOIN pd_dmi p ON p.kabupaten_kota_id = k.id
            ORDER BY k.id ASC
        ";

        $rows = $this->db->query($sql)->result();
        $out  = array();
        $q    = isset($filters['q']) ? strtolower(trim((string)$filters['q'])) : '';
        $st   = isset($filters['status_sk']) ? trim((string)$filters['status_sk']) : '';
        $kid  = isset($filters['kabupaten_kota_id']) ? (int)$filters['kabupaten_kota_id'] : 0;

        foreach ($rows as $r) {
            $r->total_semua = (int)$r->total_masjid + (int)$r->total_mushalla;
            $r->sk_status   = self::compute_sk_status($r);
            $r->periode_text = !empty($r->periode_label)
                ? $r->periode_label
                : ((!empty($r->periode_mulai) && !empty($r->periode_selesai)) ? ($r->periode_mulai . '-' . $r->periode_selesai) : '');

            if ($kid > 0 && (int)$r->kabupaten_kota_id !== $kid) {
                continue;
            }
            if ($st !== '' && $st !== 'semua') {
                if ($st === 'perhatian') {
                    if (!in_array($r->sk_status, array('segera_habis', 'kedaluwarsa'), TRUE)) continue;
                } elseif ($st === 'belum_lengkap_akun') {
                    if ($r->sk_status !== 'belum_ada' && (int)$r->total_admin_pd > 0) continue;
                } elseif ($r->sk_status !== $st) {
                    continue;
                }
            }
            if ($q !== '') {
                $hay = strtolower(implode(' ', array(
                    (string)$r->kabupaten_nama,
                    (string)$r->nama_ketua,
                    (string)$r->nama_sekretaris,
                    (string)$r->nama_bendahara,
                    (string)$r->nomor_sk,
                    (string)$r->admin_usernames
                )));
                if (strpos($hay, $q) === FALSE) {
                    continue;
                }
            }
            $out[] = $r;
        }
        return $out;
    }

    /**
     * Hitung 4 kartu ringkasan atas untuk halaman Admin PD DMI Kab/Kota.
     */
    public function get_kpi_summary($all_rows = NULL)
    {
        if ($all_rows === NULL) {
            $all_rows = $this->get_all_with_summary();
        }
        $kpi = array(
            'total_pd'         => count($all_rows),
            'aktif'            => 0,
            'segera_habis'     => 0,
            'kedaluwarsa'      => 0,
            'perhatian_sk'     => 0,
            'belum_ada_data'   => 0,
            'belum_ada_akun'   => 0,
            'belum_lengkap_all'=> 0,
            'total_pengurus'   => 0
        );
        foreach ($all_rows as $r) {
            $kpi['total_pengurus'] += (int)$r->total_pengurus;
            if ($r->sk_status === 'aktif') {
                $kpi['aktif']++;
            } elseif ($r->sk_status === 'segera_habis') {
                $kpi['segera_habis']++;
                $kpi['perhatian_sk']++;
            } elseif ($r->sk_status === 'kedaluwarsa') {
                $kpi['kedaluwarsa']++;
                $kpi['perhatian_sk']++;
            } else {
                $kpi['belum_ada_data']++;
            }
            if ((int)$r->total_admin_pd === 0) {
                $kpi['belum_ada_akun']++;
            }
            if ($r->sk_status === 'belum_ada' || (int)$r->total_admin_pd === 0) {
                $kpi['belum_lengkap_all']++;
            }
        }
        return $kpi;
    }

    /**
     * Ambil ringkasan Struktur Organisasi PW DMI Provinsi Kalimantan Tengah (kabupaten_kota_id = 0).
     */
    public function get_provinsi_summary($public_only_approved = FALSE)
    {
        $ri_cond = $public_only_approved ? " AND ri.status_verifikasi = 'disetujui'" : '';
        $p = $this->db->get_where('pd_dmi', array('kabupaten_kota_id' => 0))->row();

        $r = new stdClass();
        $r->kabupaten_kota_id  = 0;
        $r->kabupaten_kode     = '62';
        $r->kabupaten_nama     = 'Provinsi Kalimantan Tengah';
        $r->kabupaten_tipe     = 'Provinsi';
        $r->pd_id              = $p ? (int)$p->id : 0;
        $r->nama_ketua         = $p ? $p->nama_ketua : NULL;
        $r->hp_ketua           = $p ? $p->hp_ketua : NULL;
        $r->nama_ketua_harian  = ($p && isset($p->nama_ketua_harian)) ? $p->nama_ketua_harian : NULL;
        $r->hp_ketua_harian    = ($p && isset($p->hp_ketua_harian)) ? $p->hp_ketua_harian : NULL;
        $r->nama_sekretaris    = $p ? $p->nama_sekretaris : NULL;
        $r->hp_sekretaris      = $p ? $p->hp_sekretaris : NULL;
        $r->nama_bendahara     = $p ? $p->nama_bendahara : NULL;
        $r->hp_bendahara       = $p ? $p->hp_bendahara : NULL;
        $r->periode_mulai      = $p ? $p->periode_mulai : NULL;
        $r->periode_selesai    = $p ? $p->periode_selesai : NULL;
        $r->periode_label      = $p ? $p->periode_label : NULL;
        $r->nomor_sk           = $p ? $p->nomor_sk : NULL;
        $r->tanggal_sk         = $p ? $p->tanggal_sk : NULL;
        $r->berlaku_sampai     = $p ? $p->berlaku_sampai : NULL;
        $r->sk_file_path       = $p ? $p->sk_file_path : NULL;
        $r->alamat_sekretariat = $p ? $p->alamat_sekretariat : NULL;
        $r->email              = $p ? $p->email : NULL;
        $r->kontak_resmi       = $p ? $p->kontak_resmi : NULL;
        $r->website            = $p ? $p->website : NULL;
        $r->media_sosial       = $p ? $p->media_sosial : NULL;
        $r->catatan            = $p ? $p->catatan : NULL;

        $ri_tot = $this->db->query(
            "SELECT
                SUM(CASE WHEN ri.jenis = 'Masjid' THEN 1 ELSE 0 END) AS total_masjid,
                SUM(CASE WHEN ri.jenis = 'Mushalla' THEN 1 ELSE 0 END) AS total_mushalla,
                COALESCE(SUM(ri.daya_tampung), 0) AS total_jamaah
             FROM rumah_ibadah ri WHERE 1=1{$ri_cond}"
        )->row();
        $r->total_masjid   = $ri_tot ? (int)$ri_tot->total_masjid : 0;
        $r->total_mushalla = $ri_tot ? (int)$ri_tot->total_mushalla : 0;
        $r->total_jamaah   = $ri_tot ? (int)$ri_tot->total_jamaah : 0;
        $r->total_semua    = $r->total_masjid + $r->total_mushalla;
        $r->total_kabkota  = (int)$this->db->count_all('kabupaten_kota');
        $r->total_pengurus = (int)$this->db->where('kabupaten_kota_id', 0)->where('is_active', 1)->count_all_results('pd_dmi_pengurus');
        $r->total_arsip_sk = (int)$this->db->where('kabupaten_kota_id', 0)->count_all_results('pd_dmi_sk_riwayat');

        $adm_rows = $this->db->select('u.username')
            ->from('users u')->join('roles rl', 'rl.id = u.role_id', 'inner')
            ->where('rl.slug', 'super_admin')->where('u.is_active', 1)->get()->result();
        $r->total_admin_pd  = count($adm_rows);
        $r->admin_usernames = implode(', ', array_map(function ($x) { return $x->username; }, $adm_rows));
        $r->sk_status       = self::compute_sk_status($r);
        $r->periode_text    = !empty($r->periode_label)
            ? $r->periode_label
            : ((!empty($r->periode_mulai) && !empty($r->periode_selesai)) ? ($r->periode_mulai . '-' . $r->periode_selesai) : '');
        return $r;
    }

    /**
     * Ambil detail lengkap Struktur Organisasi untuk PW DMI Provinsi (kab_id = 0) atau PD DMI 1 Kab/Kota.
     */
    public function get_detail_by_kab($kab_id)
    {
        $kab_id = (int)$kab_id;
        $is_provinsi = ($kab_id === 0);
        if ($is_provinsi) {
            $kab = new stdClass();
            $kab->id          = 0;
            $kab->kode        = '62';
            $kab->nama        = 'Provinsi Kalimantan Tengah';
            $kab->tipe        = 'Provinsi';
            $kab->is_provinsi = TRUE;
        } else {
            $kab = $this->db->get_where('kabupaten_kota', array('id' => $kab_id))->row();
            if (!$kab) {
                return NULL;
            }
            $kab->is_provinsi = FALSE;
        }

        $profil   = $this->db->get_where('pd_dmi', array('kabupaten_kota_id' => $kab_id))->row();
        $pengurus = $this->list_pengurus($kab_id);
        $sk_list  = $this->list_sk($kab_id);
        $pc_list  = $is_provinsi ? array() : $this->list_pc($kab_id);

        // Kelompokkan pengurus berdasarkan bidang/bagian sambil mempertahankan urutan
        $grouped_pengurus = array();
        foreach ($pengurus as $pg) {
            $grp = trim((string)$pg->kelompok) !== '' ? $pg->kelompok : 'Pengurus';
            if (!isset($grouped_pengurus[$grp])) {
                $grouped_pengurus[$grp] = array();
            }
            $grouped_pengurus[$grp][] = $pg;
        }

        // Akun admin yang terhubung (Provinsi: super_admin; Kab/Kota: admin_kabkota)
        $this->db->select('u.id, u.username, u.nama_lengkap, u.email, u.no_hp, u.jabatan, u.is_active, u.last_login_at')
            ->from('users u')
            ->join('roles r', 'r.id = u.role_id', 'inner');
        if ($is_provinsi) {
            $this->db->where('r.slug', 'super_admin');
        } else {
            $this->db->where('r.slug', 'admin_kabkota')
                     ->where('u.kabupaten_kota_id', $kab_id);
        }
        $admins = $this->db->order_by('u.is_active', 'DESC')
            ->order_by('u.nama_lengkap', 'ASC')
            ->get()->result();

        $summary_row = $profil ? clone $profil : new stdClass();
        $summary_row->pd_id = $profil ? (int)$profil->id : 0;
        $summary_row->total_pengurus = count($pengurus);
        $sk_status = self::compute_sk_status($summary_row);

        return array(
            'is_provinsi'      => $is_provinsi,
            'kabupaten'        => $kab,
            'profil'           => $profil,
            'sk_status'        => $sk_status,
            'pengurus'         => $pengurus,
            'grouped_pengurus' => $grouped_pengurus,
            'sk_riwayat'       => $sk_list,
            'pc_kecamatan'     => $pc_list,
            'admins'           => $admins
        );
    }

    /**
     * Simpan (Insert / Update) profil PD DMI untuk 1 Kabupaten/Kota.
     */
    public function save_profil($kab_id, $data, $user_id = NULL)
    {
        $kab_id = (int)$kab_id;
        $existing = $this->db->get_where('pd_dmi', array('kabupaten_kota_id' => $kab_id))->row();
        $data['kabupaten_kota_id'] = $kab_id;
        $data['updated_by'] = $user_id;

        // Jika periode_label kosong tapi periode_mulai & selesai diisi, susun otomatis
        if (empty($data['periode_label']) && !empty($data['periode_mulai']) && !empty($data['periode_selesai'])) {
            $data['periode_label'] = $data['periode_mulai'] . '-' . $data['periode_selesai'];
        }

        if ($existing) {
            $this->db->where('id', (int)$existing->id)->update('pd_dmi', $data);
            $pd_id = (int)$existing->id;
        } else {
            $this->db->insert('pd_dmi', $data);
            $pd_id = (int)$this->db->insert_id();
        }

        // Sinkronisasi awal: bila struktur pengurus masih kosong, isi otomatis Pimpinan Harian dari profil
        $cnt_pg = (int)$this->db->where('kabupaten_kota_id', $kab_id)->count_all_results('pd_dmi_pengurus');
        if ($cnt_pg === 0) {
            $auto_rows = array(
                array('Ketua',        $data['nama_ketua'] ?? '',        $data['hp_ketua'] ?? '',        1),
                array('Ketua Harian', $data['nama_ketua_harian'] ?? '', $data['hp_ketua_harian'] ?? '', 2),
                array('Sekretaris',   $data['nama_sekretaris'] ?? '',   $data['hp_sekretaris'] ?? '',   3),
                array('Bendahara',    $data['nama_bendahara'] ?? '',    $data['hp_bendahara'] ?? '',    4)
            );
            foreach ($auto_rows as $ar) {
                if (trim((string)$ar[1]) !== '') {
                    $this->db->insert('pd_dmi_pengurus', array(
                        'kabupaten_kota_id' => $kab_id,
                        'kelompok'          => 'Pengurus',
                        'jabatan'           => $ar[0],
                        'nama_lengkap'      => mb_substr(trim((string)$ar[1]), 0, 150),
                        'no_hp'             => trim((string)$ar[2]) !== '' ? mb_substr(trim((string)$ar[2]), 0, 35) : NULL,
                        'urutan'            => $ar[3],
                        'is_active'         => 1
                    ));
                }
            }
        }

        return $pd_id;
    }

    // ---------- CRUD Struktur Pengurus PD DMI ----------
    public function list_pengurus($kab_id)
    {
        return $this->db->where('kabupaten_kota_id', (int)$kab_id)
            ->where('is_active', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('id', 'ASC')
            ->get('pd_dmi_pengurus')->result();
    }

    public function get_pengurus($id)
    {
        return $this->db->get_where('pd_dmi_pengurus', array('id' => (int)$id))->row();
    }

    public function save_pengurus($data, $id = NULL)
    {
        if (!empty($id)) {
            $this->db->where('id', (int)$id)->update('pd_dmi_pengurus', $data);
            return (int)$id;
        }
        $this->db->insert('pd_dmi_pengurus', $data);
        return (int)$this->db->insert_id();
    }

    public function delete_pengurus($id)
    {
        $row = $this->get_pengurus($id);
        $kab_id = $row ? (int)$row->kabupaten_kota_id : NULL;
        if ($row && !empty($row->foto_path)) {
            $full = FCPATH . ltrim(str_replace('\\', '/', $row->foto_path), '/');
            if (is_file($full)) @unlink($full);
        }
        $ok = $this->db->where('id', (int)$id)->delete('pd_dmi_pengurus');
        if ($kab_id !== NULL) {
            $this->renumber_pengurus($kab_id);
        }
        return $ok;
    }

    /**
     * Rapikan nomor urutan pengurus menjadi 1, 2, 3, dst. untuk 1 wilayah (kab_id = 0 untuk Provinsi).
     */
    public function renumber_pengurus($kab_id)
    {
        $rows = $this->db->select('id')
            ->from('pd_dmi_pengurus')
            ->where('kabupaten_kota_id', (int)$kab_id)
            ->order_by('urutan', 'ASC')
            ->order_by('id', 'ASC')
            ->get()->result();
        $no = 1;
        foreach ($rows as $r) {
            $this->db->where('id', (int)$r->id)->update('pd_dmi_pengurus', array('urutan' => $no));
            $no++;
        }
    }

    // ---------- CRUD Arsip Berkas SK Kepengurusan ----------
    public function list_sk($kab_id)
    {
        return $this->db->where('kabupaten_kota_id', (int)$kab_id)
            ->order_by('is_current', 'DESC')
            ->order_by('tanggal_sk', 'DESC')
            ->order_by('id', 'DESC')
            ->get('pd_dmi_sk_riwayat')->result();
    }

    public function get_sk($id)
    {
        return $this->db->get_where('pd_dmi_sk_riwayat', array('id' => (int)$id))->row();
    }

    public function add_sk($data)
    {
        if (!empty($data['is_current']) && isset($data['kabupaten_kota_id'])) {
            $this->db->where('kabupaten_kota_id', (int)$data['kabupaten_kota_id'])
                ->update('pd_dmi_sk_riwayat', array('is_current' => 0));
        }
        $this->db->insert('pd_dmi_sk_riwayat', $data);
        return (int)$this->db->insert_id();
    }

    public function delete_sk($id)
    {
        $row = $this->get_sk($id);
        if ($row && !empty($row->file_path)) {
            // Jangan hapus file jika masih dipakai sebagai sk_file_path aktif di pd_dmi
            $used = (int)$this->db->where('sk_file_path', $row->file_path)->count_all_results('pd_dmi');
            if ($used === 0) {
                $full = FCPATH . ltrim(str_replace('\\', '/', $row->file_path), '/');
                if (is_file($full)) @unlink($full);
            }
        }
        return $this->db->where('id', (int)$id)->delete('pd_dmi_sk_riwayat');
    }

    // ---------- CRUD Daftar PC DMI Kecamatan ----------
    public function list_pc($kab_id)
    {
        return $this->db->where('kabupaten_kota_id', (int)$kab_id)
            ->order_by('nama_kecamatan', 'ASC')
            ->order_by('id', 'ASC')
            ->get('pd_dmi_pc_kecamatan')->result();
    }

    public function get_pc($id)
    {
        return $this->db->get_where('pd_dmi_pc_kecamatan', array('id' => (int)$id))->row();
    }

    public function save_pc($data, $id = NULL)
    {
        if (!empty($id)) {
            $this->db->where('id', (int)$id)->update('pd_dmi_pc_kecamatan', $data);
            return (int)$id;
        }
        $this->db->insert('pd_dmi_pc_kecamatan', $data);
        return (int)$this->db->insert_id();
    }

    public function delete_pc($id)
    {
        return $this->db->where('id', (int)$id)->delete('pd_dmi_pc_kecamatan');
    }
}
