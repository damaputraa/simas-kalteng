<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rumah_ibadah_model extends CI_Model
{
    private function _apply_scope($scope, $alias = 'ri')
    {
        if (!is_array($scope)) {
            return;
        }
        if (!empty($scope['rumah_ibadah_id'])) {
            $this->db->where($alias . '.id', (int)$scope['rumah_ibadah_id']);
            return;
        }
        if (!empty($scope['kabupaten_kota_id'])) {
            $this->db->where($alias . '.kabupaten_kota_id', (int)$scope['kabupaten_kota_id']);
        }
        if (!empty($scope['kecamatan_id'])) {
            $this->db->where($alias . '.kecamatan_id', (int)$scope['kecamatan_id']);
        }
    }

    private function _apply_filters($filters, $alias = 'ri')
    {
        if (!is_array($filters)) {
            return;
        }
        if (!empty($filters['jenis']) && in_array($filters['jenis'], array('Masjid', 'Mushalla'), TRUE)) {
            $this->db->where($alias . '.jenis', $filters['jenis']);
        }
        if (!empty($filters['tipologi_id'])) {
            $this->db->where($alias . '.tipologi_id', (int)$filters['tipologi_id']);
        }
        if (!empty($filters['kabupaten_kota_id'])) {
            $this->db->where($alias . '.kabupaten_kota_id', (int)$filters['kabupaten_kota_id']);
        }
        if (!empty($filters['kecamatan_id'])) {
            $this->db->where($alias . '.kecamatan_id', (int)$filters['kecamatan_id']);
        }
        if (!empty($filters['kelurahan_id'])) {
            $this->db->where($alias . '.kelurahan_id', (int)$filters['kelurahan_id']);
        }
        if (!empty($filters['status_tanah_id'])) {
            $this->db->where($alias . '.status_tanah_id', (int)$filters['status_tanah_id']);
        }
        if (!empty($filters['kondisi_fisik']) && in_array($filters['kondisi_fisik'], array('Layak', 'Renovasi Ringan', 'Rusak Berat'), TRUE)) {
            $this->db->where($alias . '.kondisi_fisik', $filters['kondisi_fisik']);
        }
        if (!empty($filters['status_verifikasi']) && in_array($filters['status_verifikasi'], array('menunggu', 'disetujui', 'ditolak'), TRUE)) {
            $this->db->where($alias . '.status_verifikasi', $filters['status_verifikasi']);
        }
        if (!empty($filters['q'])) {
            $q = trim($filters['q']);
            $this->db->group_start()
                ->like($alias . '.nama', $q)
                ->or_like($alias . '.kode_registrasi', $q)
                ->or_like($alias . '.alamat', $q)
                ->or_like($alias . '.nama_ketua_takmir', $q)
                ->group_end();
        }
    }

    private function _base_join()
    {
        $this->db->select(
            'ri.*, t.nama AS tipologi_nama, t.kode_dmi AS tipologi_kode, t.badge_color AS tipologi_badge, t.warna AS tipologi_warna, ' .
            'k.nama AS kabupaten_nama, k.kode AS kabupaten_kode, ' .
            'kc.nama AS kecamatan_nama, kl.nama AS kelurahan_nama, kl.jenis AS kelurahan_jenis, ' .
            'st.nama AS status_tanah_nama, ' .
            'uv.nama_lengkap AS verifier_nama, uc.nama_lengkap AS creator_nama'
        );
        $this->db->from('rumah_ibadah ri');
        $this->db->join('tipologi t', 't.id = ri.tipologi_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'inner');
        $this->db->join('kelurahan kl', 'kl.id = ri.kelurahan_id', 'inner');
        $this->db->join('status_tanah st', 'st.id = ri.status_tanah_id', 'left');
        $this->db->join('users uv', 'uv.id = ri.verified_by', 'left');
        $this->db->join('users uc', 'uc.id = ri.created_by', 'left');
    }

    /**
     * Auto-generate Kode Registrasi PW DMI Prov Kalteng:
     * Format: DMI-[kode_kab]-[4-digit seq], contoh: DMI-62.71-0015
     */
    public function generate_kode_registrasi($kabupaten_kota_id)
    {
        $kab = $this->db->get_where('kabupaten_kota', array('id' => (int)$kabupaten_kota_id))->row();
        $kode_kab = ($kab && !empty($kab->kode)) ? $kab->kode : '62.00';
        $prefix = 'DMI-' . $kode_kab . '-';

        $this->db->select('kode_registrasi')
            ->from('rumah_ibadah')
            ->like('kode_registrasi', $prefix, 'after')
            ->order_by('kode_registrasi', 'DESC')
            ->limit(1);
        $last = $this->db->get()->row();

        $next = 1;
        if ($last && !empty($last->kode_registrasi)) {
            $parts = explode('-', $last->kode_registrasi);
            $next = (int)end($parts) + 1;
        }
        do {
            $candidate = $prefix . str_pad((string)$next, 4, '0', STR_PAD_LEFT);
            $exists = $this->db->where('kode_registrasi', $candidate)->count_all_results('rumah_ibadah');
            if ($exists > 0) $next++;
        } while ($exists > 0);

        return $candidate;
    }

    public function generate_unique_slug($nama, $exclude_id = NULL)
    {
        $base = slugify($nama);
        $slug = $base;
        $i = 2;
        while (TRUE) {
            $this->db->where('slug', $slug);
            if ($exclude_id) {
                $this->db->where('id !=', (int)$exclude_id);
            }
            if ((int)$this->db->count_all_results('rumah_ibadah') === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i;
            $i++;
        }
    }

    public function get_dropdown_list($scope = NULL)
    {
        $this->db->select('ri.id, ri.kode_registrasi, ri.nama, ri.jenis, ri.kabupaten_kota_id, ri.kecamatan_id, k.nama AS kabupaten_nama');
        $this->db->from('rumah_ibadah ri');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->_apply_scope($scope, 'ri');
        $this->db->order_by('k.nama', 'ASC');
        $this->db->order_by('ri.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_slug($slug, $only_approved = TRUE)
    {
        $this->db->select('id')->from('rumah_ibadah')->where('slug', trim((string)$slug));
        if ($only_approved) {
            $this->db->where('status_verifikasi', 'disetujui');
        }
        $row = $this->db->get()->row();
        return $row ? $this->get_detail((int)$row->id, $only_approved) : NULL;
    }

    public function get_detail($id, $only_approved = FALSE)
    {
        $this->_base_join();
        $this->db->where('ri.id', (int)$id);
        if ($only_approved) {
            $this->db->where('ri.status_verifikasi', 'disetujui');
        }
        $row = $this->db->get()->row();
        if (!$row) {
            return NULL;
        }

        // Load fasilitas
        $this->db->select('f.*');
        $this->db->from('rumah_ibadah_fasilitas rif');
        $this->db->join('fasilitas f', 'f.id = rif.fasilitas_id', 'inner');
        $this->db->where('rif.rumah_ibadah_id', (int)$id);
        $this->db->order_by('f.urutan', 'ASC');
        $row->fasilitas = $this->db->get()->result();
        $row->fasilitas_ids = array();
        foreach ($row->fasilitas as $f) {
            $row->fasilitas_ids[] = (int)$f->id;
        }

        // Load photos
        $this->db->from('rumah_ibadah_foto');
        $this->db->where('rumah_ibadah_id', (int)$id);
        $this->db->order_by('is_primary', 'DESC');
        $this->db->order_by('urutan', 'ASC');
        $this->db->order_by('id', 'ASC');
        $row->fotos = $this->db->get()->result();

        // Load verification log
        $this->db->select('lv.*, u.nama_lengkap AS actor_nama, r.nama AS actor_role');
        $this->db->from('log_verifikasi lv');
        $this->db->join('users u', 'u.id = lv.user_id', 'left');
        $this->db->join('roles r', 'r.id = u.role_id', 'left');
        $this->db->where('lv.rumah_ibadah_id', (int)$id);
        $this->db->order_by('lv.created_at', 'DESC');
        $this->db->order_by('lv.id', 'DESC');
        $row->logs = $this->db->get()->result();

        return $row;
    }

    // --- Data Sensitif Masjid (STRICT: Super Admin & Admin Masjid Pemilik SAJA) ---
    public function get_sensitif($rumah_ibadah_id)
    {
        return $this->db->get_where('masjid_sensitif', array('rumah_ibadah_id' => (int)$rumah_ibadah_id))->row();
    }

    public function save_sensitif($rumah_ibadah_id, $data, $user_id = NULL)
    {
        $id = (int)$rumah_ibadah_id;
        $data['updated_by'] = $user_id;
        $exists = $this->db->where('rumah_ibadah_id', $id)->count_all_results('masjid_sensitif') > 0;
        if ($exists) {
            return $this->db->where('rumah_ibadah_id', $id)->update('masjid_sensitif', $data);
        }
        $data['rumah_ibadah_id'] = $id;
        return $this->db->insert('masjid_sensitif', $data);
    }

    public function get_summary_stats($scope = NULL, $only_approved = TRUE)
    {
        $stats = array(
            'total_masjid'     => 0,
            'total_mushalla'   => 0,
            'total_semua'      => 0,
            'total_jamaah'     => 0,
            'total_kabkota'    => 0,
            'status_menunggu'  => 0,
            'status_disetujui' => 0,
            'status_ditolak'   => 0,
            'kondisi_layak'    => 0,
            'kondisi_ringan'   => 0,
            'kondisi_berat'    => 0,
            'tipologi_masjid'  => array(),
            'tipologi_mushalla'=> array()
        );

        $this->db->select('ri.jenis, COUNT(*) AS jml, COALESCE(SUM(ri.daya_tampung), 0) AS total_kapasitas');
        $this->db->from('rumah_ibadah ri');
        if ($only_approved) {
            $this->db->where('ri.status_verifikasi', 'disetujui');
        }
        $this->_apply_scope($scope, 'ri');
        $this->db->group_by('ri.jenis');
        foreach ($this->db->get()->result() as $r) {
            if ($r->jenis === 'Masjid') {
                $stats['total_masjid'] = (int)$r->jml;
            } elseif ($r->jenis === 'Mushalla') {
                $stats['total_mushalla'] = (int)$r->jml;
            }
            $stats['total_jamaah'] += (int)$r->total_kapasitas;
        }
        $stats['total_semua'] = $stats['total_masjid'] + $stats['total_mushalla'];

        $this->db->select('COUNT(DISTINCT ri.kabupaten_kota_id) AS jml_kab');
        $this->db->from('rumah_ibadah ri');
        if ($only_approved) {
            $this->db->where('ri.status_verifikasi', 'disetujui');
        }
        $this->_apply_scope($scope, 'ri');
        $kab_row = $this->db->get()->row();
        $stats['total_kabkota'] = $kab_row ? (int)$kab_row->jml_kab : 0;

        // Status verifikasi counts
        $this->db->select('ri.status_verifikasi, COUNT(*) AS jml');
        $this->db->from('rumah_ibadah ri');
        $this->_apply_scope($scope, 'ri');
        $this->db->group_by('ri.status_verifikasi');
        foreach ($this->db->get()->result() as $sr) {
            $key = 'status_' . $sr->status_verifikasi;
            if (isset($stats[$key])) {
                $stats[$key] = (int)$sr->jml;
            }
        }

        // Kondisi fisik counts
        $this->db->select('ri.kondisi_fisik, COUNT(*) AS jml');
        $this->db->from('rumah_ibadah ri');
        $this->_apply_scope($scope, 'ri');
        $this->db->group_by('ri.kondisi_fisik');
        foreach ($this->db->get()->result() as $kr) {
            if ($kr->kondisi_fisik === 'Layak') $stats['kondisi_layak'] = (int)$kr->jml;
            elseif ($kr->kondisi_fisik === 'Renovasi Ringan') $stats['kondisi_ringan'] = (int)$kr->jml;
            elseif ($kr->kondisi_fisik === 'Rusak Berat') $stats['kondisi_berat'] = (int)$kr->jml;
        }

        // Tipologi breakdown
        $cond = array();
        if ($only_approved) {
            $cond[] = "ri.status_verifikasi = 'disetujui'";
        }
        if (is_array($scope) && !empty($scope['rumah_ibadah_id'])) {
            $cond[] = 'ri.id = ' . (int)$scope['rumah_ibadah_id'];
        } else {
            if (is_array($scope) && !empty($scope['kabupaten_kota_id'])) {
                $cond[] = 'ri.kabupaten_kota_id = ' . (int)$scope['kabupaten_kota_id'];
            }
            if (is_array($scope) && !empty($scope['kecamatan_id'])) {
                $cond[] = 'ri.kecamatan_id = ' . (int)$scope['kecamatan_id'];
            }
        }
        $join_extra = !empty($cond) ? (' AND ' . implode(' AND ', $cond)) : '';

        $sql = "SELECT t.id, t.jenis, t.nama, t.badge_color, t.urutan, COUNT(ri.id) AS total
                FROM tipologi t
                LEFT JOIN rumah_ibadah ri ON ri.tipologi_id = t.id {$join_extra}
                GROUP BY t.id, t.jenis, t.nama, t.badge_color, t.urutan
                ORDER BY t.jenis ASC, t.urutan ASC";
        foreach ($this->db->query($sql)->result() as $tr) {
            if ($tr->jenis === 'Masjid') {
                $stats['tipologi_masjid'][] = $tr;
            } else {
                $stats['tipologi_mushalla'][] = $tr;
            }
        }

        return $stats;
    }

    /**
     * Rekap agregat per kecamatan khusus mode terbatas PD DMI Kab/Kota
     * (Tanpa mengekspos PII / nomor rekening / dokumen sensitif)
     */
    public function get_kabkota_aggregate_summary($kabupaten_kota_id)
    {
        $sql = "SELECT kc.id, kc.nama AS kecamatan_nama,
                    SUM(CASE WHEN ri.jenis = 'Masjid' THEN 1 ELSE 0 END) AS total_masjid,
                    SUM(CASE WHEN ri.jenis = 'Mushalla' THEN 1 ELSE 0 END) AS total_mushalla,
                    COUNT(ri.id) AS total_semua,
                    SUM(CASE WHEN ri.status_verifikasi = 'disetujui' THEN 1 ELSE 0 END) AS terverifikasi,
                    SUM(CASE WHEN ri.kondisi_fisik = 'Layak' THEN 1 ELSE 0 END) AS kondisi_layak,
                    SUM(CASE WHEN ri.kondisi_fisik = 'Renovasi Ringan' THEN 1 ELSE 0 END) AS kondisi_ringan,
                    SUM(CASE WHEN ri.kondisi_fisik = 'Rusak Berat' THEN 1 ELSE 0 END) AS kondisi_berat,
                    COALESCE(SUM(ri.daya_tampung), 0) AS total_daya_tampung
                FROM kecamatan kc
                LEFT JOIN rumah_ibadah ri ON ri.kecamatan_id = kc.id
                WHERE kc.kabupaten_kota_id = ?
                GROUP BY kc.id, kc.nama
                ORDER BY kc.nama ASC";
        return $this->db->query($sql, array((int)$kabupaten_kota_id))->result();
    }

    public function get_chart_per_kabupaten($scope = NULL, $only_approved = TRUE)
    {
        $cond = array();
        if ($only_approved) {
            $cond[] = "ri.status_verifikasi = 'disetujui'";
        }
        if (is_array($scope) && !empty($scope['kecamatan_id'])) {
            $cond[] = 'ri.kecamatan_id = ' . (int)$scope['kecamatan_id'];
        }
        $join_extra = !empty($cond) ? (' AND ' . implode(' AND ', $cond)) : '';

        $where_kab = '';
        if (is_array($scope) && !empty($scope['kabupaten_kota_id'])) {
            $where_kab = ' WHERE k.id = ' . (int)$scope['kabupaten_kota_id'];
        }

        $sql = "SELECT k.id, k.nama, k.tipe,
                    SUM(CASE WHEN ri.jenis = 'Masjid' THEN 1 ELSE 0 END) AS total_masjid,
                    SUM(CASE WHEN ri.jenis = 'Mushalla' THEN 1 ELSE 0 END) AS total_mushalla,
                    COUNT(ri.id) AS total_semua
                FROM kabupaten_kota k
                LEFT JOIN rumah_ibadah ri ON ri.kabupaten_kota_id = k.id {$join_extra}
                {$where_kab}
                GROUP BY k.id, k.nama, k.tipe
                ORDER BY k.tipe DESC, k.nama ASC";
        return $this->db->query($sql)->result();
    }

    public function get_rekap_per_kabupaten($only_approved = TRUE)
    {
        $tipologis = $this->db->order_by('jenis', 'ASC')->order_by('urutan', 'ASC')->get('tipologi')->result();
        $kabupatens = $this->db->order_by('tipe', 'DESC')->order_by('nama', 'ASC')->get('kabupaten_kota')->result();

        $this->db->select('kabupaten_kota_id, tipologi_id, jenis, COUNT(*) AS jml');
        $this->db->from('rumah_ibadah');
        if ($only_approved) {
            $this->db->where('status_verifikasi', 'disetujui');
        }
        $this->db->group_by(array('kabupaten_kota_id', 'tipologi_id', 'jenis'));
        $counts_raw = $this->db->get()->result();

        $matrix = array();
        foreach ($counts_raw as $c) {
            $matrix[(int)$c->kabupaten_kota_id][(int)$c->tipologi_id] = (int)$c->jml;
        }

        $rows = array();
        foreach ($kabupatens as $k) {
            $item = array(
                'id'            => (int)$k->id,
                'kode'          => $k->kode,
                'nama'          => $k->nama,
                'tipologi'      => array(),
                'total_masjid'  => 0,
                'total_mushalla'=> 0,
                'total_semua'   => 0
            );
            foreach ($tipologis as $t) {
                $val = isset($matrix[(int)$k->id][(int)$t->id]) ? $matrix[(int)$k->id][(int)$t->id] : 0;
                $item['tipologi'][(int)$t->id] = $val;
                if ($t->jenis === 'Masjid') $item['total_masjid'] += $val;
                else $item['total_mushalla'] += $val;
                $item['total_semua'] += $val;
            }
            $rows[] = $item;
        }

        return array('tipologis' => $tipologis, 'rows' => $rows);
    }

    public function get_rekap_per_kecamatan($kabupaten_kota_id, $only_approved = TRUE)
    {
        $tipologis = $this->db->order_by('jenis', 'ASC')->order_by('urutan', 'ASC')->get('tipologi')->result();
        $kecamatans = $this->db
            ->where('kabupaten_kota_id', (int)$kabupaten_kota_id)
            ->order_by('nama', 'ASC')
            ->get('kecamatan')->result();

        $this->db->select('kecamatan_id, tipologi_id, jenis, COUNT(*) AS jml');
        $this->db->from('rumah_ibadah');
        $this->db->where('kabupaten_kota_id', (int)$kabupaten_kota_id);
        if ($only_approved) {
            $this->db->where('status_verifikasi', 'disetujui');
        }
        $this->db->group_by(array('kecamatan_id', 'tipologi_id', 'jenis'));
        $counts_raw = $this->db->get()->result();

        $matrix = array();
        foreach ($counts_raw as $c) {
            $matrix[(int)$c->kecamatan_id][(int)$c->tipologi_id] = (int)$c->jml;
        }

        $rows = array();
        foreach ($kecamatans as $kc) {
            $item = array(
                'id'             => (int)$kc->id,
                'kode'           => $kc->kode,
                'nama'           => $kc->nama,
                'tipologi'       => array(),
                'total_masjid'   => 0,
                'total_mushalla' => 0,
                'total_semua'    => 0
            );
            foreach ($tipologis as $t) {
                $val = isset($matrix[(int)$kc->id][(int)$t->id]) ? $matrix[(int)$kc->id][(int)$t->id] : 0;
                $item['tipologi'][(int)$t->id] = $val;
                if ($t->jenis === 'Masjid') $item['total_masjid'] += $val;
                else $item['total_mushalla'] += $val;
                $item['total_semua'] += $val;
            }
            $rows[] = $item;
        }

        return array('tipologis' => $tipologis, 'rows' => $rows);
    }

    public function get_rekap_per_kelurahan($kecamatan_id, $only_approved = TRUE)
    {
        $extra = $only_approved ? " AND ri.status_verifikasi = 'disetujui'" : '';
        $sql = "SELECT kl.id, kl.kode, kl.nama, kl.jenis AS jenis_wilayah,
                    SUM(CASE WHEN ri.jenis = 'Masjid' THEN 1 ELSE 0 END) AS total_masjid,
                    SUM(CASE WHEN ri.jenis = 'Mushalla' THEN 1 ELSE 0 END) AS total_mushalla,
                    COUNT(ri.id) AS total_semua
                FROM kelurahan kl
                LEFT JOIN rumah_ibadah ri ON ri.kelurahan_id = kl.id {$extra}
                WHERE kl.kecamatan_id = ?
                GROUP BY kl.id, kl.kode, kl.nama, kl.jenis
                ORDER BY kl.nama ASC";
        return $this->db->query($sql, array((int)$kecamatan_id))->result();
    }

    public function get_coverage()
    {
        $ok = "ri.status_verifikasi = 'disetujui'";
        $cov = array();
        $row = $this->db->query("SELECT COUNT(DISTINCT ri.kabupaten_kota_id) a, COUNT(DISTINCT ri.kecamatan_id) b, COUNT(DISTINCT ri.kelurahan_id) c FROM rumah_ibadah ri WHERE {$ok}")->row();
        $cov['kabupaten'] = array((int)$row->a, (int)$this->db->count_all('kabupaten_kota'));
        $cov['kecamatan'] = array((int)$row->b, (int)$this->db->count_all('kecamatan'));
        $cov['kelurahan'] = array((int)$row->c, (int)$this->db->count_all('kelurahan'));
        $pg = $this->db->select('COALESCE(SUM(jumlah_pengurus),0) AS pengurus', FALSE)->where('status_verifikasi', 'disetujui')->get('rumah_ibadah')->row();
        $cov['pengurus'] = (int)$pg->pengurus;
        $cov['sdm_terdata'] = (int)$this->db->where('is_active', 1)->count_all_results('sdm_masjid');
        return $cov;
    }

    public function get_latest($limit = 5)
    {
        $this->_base_join();
        $this->db->where('ri.status_verifikasi', 'disetujui');
        $this->db->order_by('ri.created_at', 'DESC');
        $this->db->order_by('ri.id', 'DESC');
        $this->db->limit((int)$limit);
        return $this->db->get()->result();
    }

    public function get_gallery($limit = 12, $offset = 0, $jenis = '')
    {
        $this->db->select('f.id, f.file_path, f.caption, ri.id AS rumah_ibadah_id, ri.slug, ri.nama, ri.jenis, ri.kode_registrasi, k.nama AS kabupaten_nama');
        $this->db->from('rumah_ibadah_foto f');
        $this->db->join('rumah_ibadah ri', 'ri.id = f.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->where('ri.status_verifikasi', 'disetujui');
        if (in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $this->db->where('ri.jenis', $jenis);
        }
        $this->db->order_by('f.is_primary', 'DESC');
        $this->db->order_by('f.id', 'DESC');
        $this->db->limit((int)$limit, (int)$offset);
        return $this->db->get()->result();
    }

    public function count_gallery($jenis = '')
    {
        $this->db->from('rumah_ibadah_foto f');
        $this->db->join('rumah_ibadah ri', 'ri.id = f.rumah_ibadah_id', 'inner');
        $this->db->where('ri.status_verifikasi', 'disetujui');
        if (in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $this->db->where('ri.jenis', $jenis);
        }
        return (int)$this->db->count_all_results();
    }

    public function get_featured_or_latest($limit = 6)
    {
        $this->_base_join();
        $this->db->where('ri.status_verifikasi', 'disetujui');
        $this->db->order_by('ri.is_unggulan', 'DESC');
        $this->db->order_by('ri.created_at', 'DESC');
        $this->db->limit((int)$limit);
        return $this->db->get()->result();
    }

    public function get_public_list($filters = array(), $limit = 12, $offset = 0)
    {
        $this->_base_join();
        $this->db->where('ri.status_verifikasi', 'disetujui');
        $this->_apply_filters($filters, 'ri');
        $this->db->order_by('ri.is_unggulan', 'DESC');
        $this->db->order_by('ri.nama', 'ASC');
        $this->db->limit((int)$limit, (int)$offset);
        return $this->db->get()->result();
    }

    public function count_public_list($filters = array())
    {
        $this->db->from('rumah_ibadah ri');
        $this->db->where('ri.status_verifikasi', 'disetujui');
        $this->_apply_filters($filters, 'ri');
        return (int)$this->db->count_all_results();
    }

    public function get_datatables($params, $scope = NULL, $only_approved = FALSE)
    {
        $columns = array(
            0 => 'ri.kode_registrasi',
            1 => 'ri.nama',
            2 => 't.nama',
            3 => 'k.nama',
            4 => 'st.nama',
            5 => 'ri.daya_tampung',
            6 => 'ri.status_verifikasi'
        );

        $filters = isset($params['filters']) && is_array($params['filters']) ? $params['filters'] : array();
        $search_value = isset($params['search']['value']) ? trim($params['search']['value']) : '';

        $this->db->from('rumah_ibadah ri');
        if ($only_approved) {
            $this->db->where('ri.status_verifikasi', 'disetujui');
        }
        $this->_apply_scope($scope, 'ri');
        if (!empty($filters['fixed_jenis'])) {
            $this->db->where('ri.jenis', $filters['fixed_jenis']);
        }
        $records_total = (int)$this->db->count_all_results();

        $this->db->from('rumah_ibadah ri');
        $this->db->join('tipologi t', 't.id = ri.tipologi_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'inner');
        $this->db->join('kelurahan kl', 'kl.id = ri.kelurahan_id', 'inner');
        $this->db->join('status_tanah st', 'st.id = ri.status_tanah_id', 'left');
        if ($only_approved) {
            $this->db->where('ri.status_verifikasi', 'disetujui');
        }
        $this->_apply_scope($scope, 'ri');
        $this->_apply_filters($filters, 'ri');
        if ($search_value !== '') {
            $this->db->group_start()
                ->like('ri.nama', $search_value)
                ->or_like('ri.kode_registrasi', $search_value)
                ->or_like('ri.alamat', $search_value)
                ->or_like('k.nama', $search_value)
                ->or_like('kc.nama', $search_value)
                ->or_like('kl.nama', $search_value)
                ->or_like('t.nama', $search_value)
                ->group_end();
        }
        $records_filtered = (int)$this->db->count_all_results();

        $this->_base_join();
        if ($only_approved) {
            $this->db->where('ri.status_verifikasi', 'disetujui');
        }
        $this->_apply_scope($scope, 'ri');
        $this->_apply_filters($filters, 'ri');
        if ($search_value !== '') {
            $this->db->group_start()
                ->like('ri.nama', $search_value)
                ->or_like('ri.kode_registrasi', $search_value)
                ->or_like('ri.alamat', $search_value)
                ->or_like('k.nama', $search_value)
                ->or_like('kc.nama', $search_value)
                ->or_like('kl.nama', $search_value)
                ->or_like('t.nama', $search_value)
                ->group_end();
        }

        $order_col_idx = isset($params['order'][0]['column']) ? (int)$params['order'][0]['column'] : 1;
        $order_dir = isset($params['order'][0]['dir']) && strtolower($params['order'][0]['dir']) === 'desc' ? 'DESC' : 'ASC';
        $order_col = isset($columns[$order_col_idx]) ? $columns[$order_col_idx] : 'ri.created_at';
        $this->db->order_by($order_col, $order_dir);

        $length = isset($params['length']) ? (int)$params['length'] : 10;
        $start  = isset($params['start']) ? (int)$params['start'] : 0;
        if ($length > 0) {
            $this->db->limit($length, max(0, $start));
        }

        $rows = $this->db->get()->result();

        return array(
            'recordsTotal'    => $records_total,
            'recordsFiltered' => $records_filtered,
            'rows'            => $rows
        );
    }

    public function get_map_markers($filters = array(), $only_approved = TRUE)
    {
        $this->db->select(
            'ri.id, ri.kode_registrasi, ri.slug, ri.jenis, ri.nama, ri.alamat, ri.latitude, ri.longitude, ri.daya_tampung, ri.kondisi_fisik, ri.foto_utama, t.warna AS tipologi_warna, ' .
            't.nama AS tipologi_nama, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, kl.nama AS kelurahan_nama'
        );
        $this->db->from('rumah_ibadah ri');
        $this->db->join('tipologi t', 't.id = ri.tipologi_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'inner');
        $this->db->join('kelurahan kl', 'kl.id = ri.kelurahan_id', 'inner');
        $this->db->where('ri.latitude IS NOT NULL', NULL, FALSE);
        $this->db->where('ri.longitude IS NOT NULL', NULL, FALSE);
        if ($only_approved) {
            $this->db->where('ri.status_verifikasi', 'disetujui');
        }
        $this->_apply_filters($filters, 'ri');
        $this->db->order_by('ri.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_for_export($filters = array(), $scope = NULL)
    {
        $this->_base_join();
        $this->_apply_scope($scope, 'ri');
        $this->_apply_filters($filters, 'ri');
        $this->db->order_by('k.nama', 'ASC');
        $this->db->order_by('kc.nama', 'ASC');
        $this->db->order_by('ri.jenis', 'ASC');
        $this->db->order_by('ri.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function count_pending($scope = NULL)
    {
        $this->db->from('rumah_ibadah ri');
        $this->db->where('ri.status_verifikasi', 'menunggu');
        $this->_apply_scope($scope, 'ri');
        return (int)$this->db->count_all_results();
    }

    public function get_verification_queue($scope = NULL, $status = 'menunggu')
    {
        $this->_base_join();
        $this->_apply_scope($scope, 'ri');
        if (!empty($status) && in_array($status, array('menunggu', 'disetujui', 'ditolak'), TRUE)) {
            $this->db->where('ri.status_verifikasi', $status);
        }
        $this->db->order_by('ri.updated_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_recent_activity($scope = NULL, $limit = 8)
    {
        $this->db->select('lv.*, ri.nama AS rumah_ibadah_nama, ri.kode_registrasi, ri.jenis, u.nama_lengkap AS actor_nama');
        $this->db->from('log_verifikasi lv');
        $this->db->join('rumah_ibadah ri', 'ri.id = lv.rumah_ibadah_id', 'inner');
        $this->db->join('users u', 'u.id = lv.user_id', 'left');
        $this->_apply_scope($scope, 'ri');
        $this->db->order_by('lv.created_at', 'DESC');
        $this->db->limit((int)$limit);
        return $this->db->get()->result();
    }

    /**
     * Riwayat lengkap perubahan identitas & verifikasi profil untuk Laporan Provinsi & Kab/Kota
     */
    public function get_perubahan_logs($scope = NULL, $filters = array())
    {
        $this->db->select(
            'lv.*, ri.nama AS rumah_ibadah_nama, ri.kode_registrasi, ri.jenis AS jenis_ri, ' .
            'k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, ' .
            'u.nama_lengkap AS actor_nama, r.slug AS actor_role_slug, r.nama AS actor_role_nama'
        );
        $this->db->from('log_verifikasi lv');
        $this->db->join('rumah_ibadah ri', 'ri.id = lv.rumah_ibadah_id', 'inner');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'inner');
        $this->db->join('users u', 'u.id = lv.user_id', 'left');
        $this->db->join('roles r', 'r.id = u.role_id', 'left');
        $this->_apply_scope($scope, 'ri');

        if (!empty($filters['kabupaten_kota_id'])) {
            $this->db->where('ri.kabupaten_kota_id', (int)$filters['kabupaten_kota_id']);
        }
        if (!empty($filters['kecamatan_id'])) {
            $this->db->where('ri.kecamatan_id', (int)$filters['kecamatan_id']);
        }
        if (!empty($filters['rumah_ibadah_id'])) {
            $this->db->where('lv.rumah_ibadah_id', (int)$filters['rumah_ibadah_id']);
        }
        if (!empty($filters['jenis']) && in_array($filters['jenis'], array('Masjid', 'Mushalla'), TRUE)) {
            $this->db->where('ri.jenis', $filters['jenis']);
        }
        if (!empty($filters['dari'])) {
            $this->db->where('DATE(lv.created_at) >=', $filters['dari']);
        }
        if (!empty($filters['sampai'])) {
            $this->db->where('DATE(lv.created_at) <=', $filters['sampai']);
        }

        $this->db->order_by('lv.created_at', 'DESC');
        $this->db->order_by('lv.id', 'DESC');
        $this->db->limit(500);
        return $this->db->get()->result();
    }

    public function create($data, $fasilitas_ids = array(), $user_id = NULL, $catatan = NULL)
    {
        $this->db->trans_start();
        if (empty($data['slug'])) {
            $data['slug'] = $this->generate_unique_slug($data['nama']);
        }
        $data['created_by'] = $user_id;
        $data['updated_by'] = $user_id;
        $this->db->insert('rumah_ibadah', $data);
        $new_id = (int)$this->db->insert_id();

        $this->_sync_fasilitas($new_id, $fasilitas_ids);

        $this->db->insert('log_verifikasi', array(
            'rumah_ibadah_id' => $new_id,
            'user_id'         => $user_id,
            'aksi'            => ($data['status_verifikasi'] === 'disetujui') ? 'setujui' : 'ajukan',
            'status_sebelum'  => NULL,
            'status_sesudah'  => $data['status_verifikasi'],
            'catatan'         => $catatan ? $catatan : 'Input data baru Masjid/Mushalla.'
        ));
        $this->db->trans_complete();

        return $this->db->trans_status() ? $new_id : FALSE;
    }

    public function update($id, $data, $fasilitas_ids = NULL, $user_id = NULL, $status_before = NULL, $catatan = NULL)
    {
        $this->db->trans_start();
        $data['updated_by'] = $user_id;
        $this->db->where('id', (int)$id)->update('rumah_ibadah', $data);

        if (is_array($fasilitas_ids)) {
            $this->_sync_fasilitas((int)$id, $fasilitas_ids);
        }

        $status_after = isset($data['status_verifikasi']) ? $data['status_verifikasi'] : $status_before;
        $this->db->insert('log_verifikasi', array(
            'rumah_ibadah_id' => (int)$id,
            'user_id'         => $user_id,
            'aksi'            => 'perbarui',
            'status_sebelum'  => $status_before,
            'status_sesudah'  => $status_after ? $status_after : 'disetujui',
            'catatan'         => $catatan ? $catatan : 'Pembaruan data profil Masjid/Mushalla.'
        ));
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function verify($id, $decision, $catatan, $verifier_id)
    {
        $existing = $this->db->get_where('rumah_ibadah', array('id' => (int)$id))->row();
        if (!$existing) {
            return FALSE;
        }
        $status_sesudah = ($decision === 'setujui') ? 'disetujui' : 'ditolak';
        $aksi = ($decision === 'setujui') ? 'setujui' : 'tolak';

        $this->db->trans_start();
        $this->db->where('id', (int)$id)->update('rumah_ibadah', array(
            'status_verifikasi'  => $status_sesudah,
            'catatan_verifikasi' => $catatan,
            'verified_by'        => (int)$verifier_id,
            'verified_at'        => date('Y-m-d H:i:s'),
            'updated_by'         => (int)$verifier_id
        ));

        $this->db->insert('log_verifikasi', array(
            'rumah_ibadah_id' => (int)$id,
            'user_id'         => (int)$verifier_id,
            'aksi'            => $aksi,
            'status_sebelum'  => $existing->status_verifikasi,
            'status_sesudah'  => $status_sesudah,
            'catatan'         => $catatan
        ));
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function delete($id)
    {
        $seed_files = array(
            'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',
            'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',
            'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg'
        );

        $fotos = $this->db->get_where('rumah_ibadah_foto', array('rumah_ibadah_id' => (int)$id))->result();
        $this->db->where('id', (int)$id)->delete('rumah_ibadah');

        foreach ($fotos as $f) {
            if (!in_array($f->file_path, $seed_files, TRUE)) {
                $full = FCPATH . ltrim($f->file_path, '/');
                if (is_file($full)) {
                    @unlink($full);
                }
            }
        }
        return TRUE;
    }

    private function _sync_fasilitas($rumah_ibadah_id, $fasilitas_ids)
    {
        $this->db->where('rumah_ibadah_id', (int)$rumah_ibadah_id)->delete('rumah_ibadah_fasilitas');
        if (!empty($fasilitas_ids) && is_array($fasilitas_ids)) {
            $batch = array();
            $unique = array_unique(array_map('intval', $fasilitas_ids));
            foreach ($unique as $fid) {
                if ($fid > 0) {
                    $batch[] = array(
                        'rumah_ibadah_id' => (int)$rumah_ibadah_id,
                        'fasilitas_id'    => $fid
                    );
                }
            }
            if (!empty($batch)) {
                $this->db->insert_batch('rumah_ibadah_fasilitas', $batch);
            }
        }
    }

    // --- Photo Management ---
    public function add_photo($rumah_ibadah_id, $file_path, $caption = NULL, $is_primary = FALSE, $user_id = NULL)
    {
        $count = $this->db->where('rumah_ibadah_id', (int)$rumah_ibadah_id)->count_all_results('rumah_ibadah_foto');
        if ($count === 0) $is_primary = TRUE;
        if ($is_primary) {
            $this->db->where('rumah_ibadah_id', (int)$rumah_ibadah_id)->update('rumah_ibadah_foto', array('is_primary' => 0));
            $this->db->where('id', (int)$rumah_ibadah_id)->update('rumah_ibadah', array('foto_utama' => $file_path));
        }

        $this->db->insert('rumah_ibadah_foto', array(
            'rumah_ibadah_id' => (int)$rumah_ibadah_id,
            'file_path'       => $file_path,
            'caption'         => $caption,
            'is_primary'      => $is_primary ? 1 : 0,
            'urutan'          => $count + 1,
            'uploaded_by'     => $user_id
        ));
        return (int)$this->db->insert_id();
    }

    public function get_photo($photo_id)
    {
        return $this->db->get_where('rumah_ibadah_foto', array('id' => (int)$photo_id))->row();
    }

    public function set_primary_photo($photo_id, $rumah_ibadah_id)
    {
        $photo = $this->db->get_where('rumah_ibadah_foto', array(
            'id' => (int)$photo_id,
            'rumah_ibadah_id' => (int)$rumah_ibadah_id
        ))->row();
        if (!$photo) return FALSE;

        $this->db->where('rumah_ibadah_id', (int)$rumah_ibadah_id)->update('rumah_ibadah_foto', array('is_primary' => 0));
        $this->db->where('id', (int)$photo_id)->update('rumah_ibadah_foto', array('is_primary' => 1));
        $this->db->where('id', (int)$rumah_ibadah_id)->update('rumah_ibadah', array('foto_utama' => $photo->file_path));
        return TRUE;
    }

    public function delete_photo($photo_id, $rumah_ibadah_id)
    {
        $seed_files = array(
            'assets/uploads/rumah_ibadah/masjid-dmi-1.jpg',
            'assets/uploads/rumah_ibadah/masjid-dmi-2.jpg',
            'assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg'
        );

        $photo = $this->db->get_where('rumah_ibadah_foto', array(
            'id' => (int)$photo_id,
            'rumah_ibadah_id' => (int)$rumah_ibadah_id
        ))->row();
        if (!$photo) return FALSE;

        $this->db->where('id', (int)$photo_id)->delete('rumah_ibadah_foto');
        if (!in_array($photo->file_path, $seed_files, TRUE)) {
            $full = FCPATH . ltrim($photo->file_path, '/');
            if (is_file($full)) @unlink($full);
        }

        if ((int)$photo->is_primary === 1) {
            $next = $this->db->where('rumah_ibadah_id', (int)$rumah_ibadah_id)->order_by('id', 'ASC')->limit(1)->get('rumah_ibadah_foto')->row();
            if ($next) {
                $this->set_primary_photo($next->id, $rumah_ibadah_id);
            } else {
                $this->db->where('id', (int)$rumah_ibadah_id)->update('rumah_ibadah', array('foto_utama' => NULL));
            }
        }
        return TRUE;
    }

    /**
     * Daftar dropdown khusus Masjid/Mushalla yang SUDAH TERVERIFIKASI (status_verifikasi = 'disetujui')
     * Digunakan untuk pembuatan link akun pengurus masjid agar data yang masih menunggu verifikasi Provinsi tidak bisa dibuatkan link.
     */
    public function get_verified_dropdown_list($scope = NULL)
    {
        $this->db->select('ri.id, ri.kode_registrasi, ri.jenis, ri.nama, ri.status_verifikasi, k.nama AS kabupaten_nama');
        $this->db->from('rumah_ibadah ri');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'left');
        $this->db->where('ri.status_verifikasi', 'disetujui');
        $this->_apply_scope($scope, 'ri');
        $this->db->order_by('ri.jenis', 'ASC');
        $this->db->order_by('ri.nama', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Ambil foto-foto masjid/mushalla yang sudah diunggah pengguna untuk ditampilkan pada Jumbotron menu Masjid & Mushalla.
     */
    public function get_jumbotron_photos($scope = NULL, $jenis = '', $limit = 12)
    {
        $this->db->select('f.id, f.file_path, f.caption, f.is_primary, ri.id AS rumah_ibadah_id, ri.nama, ri.jenis, ri.status_verifikasi, t.nama AS tipologi_nama, t.badge_color AS tipologi_badge, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama');
        $this->db->from('rumah_ibadah_foto f');
        $this->db->join('rumah_ibadah ri', 'ri.id = f.rumah_ibadah_id', 'inner');
        $this->db->join('tipologi t', 't.id = ri.tipologi_id', 'left');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'left');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'left');
        $this->_apply_scope($scope, 'ri');
        if (in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $this->db->where('ri.jenis', $jenis);
        }
        $this->db->order_by('f.id', 'DESC');
        $this->db->limit((int)$limit * 2);
        $raw = $this->db->get()->result();

        $out = array();
        foreach ($raw as $r) {
            $clean = ltrim(str_replace('\\', '/', (string)$r->file_path), '/');
            if ($clean !== '' && is_file(FCPATH . $clean)) {
                $out[] = $r;
                if (count($out) >= (int)$limit) break;
            }
        }
        return $out;
    }
}
