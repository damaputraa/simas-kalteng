<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends Simas_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
        $this->load->model('Rumah_ibadah_model');
    }

    private function _json($payload, $status = 200)
    {
        return $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload));
    }

    public function kecamatan($kabupaten_kota_id)
    {
        $rows = $this->Wilayah_model->get_kecamatan_by_kabupaten((int)$kabupaten_kota_id, NULL);
        return $this->_json(array('ok' => TRUE, 'data' => $rows));
    }

    public function kelurahan($kecamatan_id)
    {
        $rows = $this->Wilayah_model->get_kelurahan_by_kecamatan((int)$kecamatan_id);
        return $this->_json(array('ok' => TRUE, 'data' => $rows));
    }

    public function tipologi()
    {
        $jenis = $this->input->get('jenis', TRUE);
        if (!in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $jenis = NULL;
        }
        $rows = $this->Master_model->get_tipologi($jenis);
        return $this->_json(array('ok' => TRUE, 'data' => $rows));
    }

    /**
     * Public Server-Side DataTables endpoint (ONLY approved records!)
     */
    public function rumah_ibadah_datatables()
    {
        $draw = (int)$this->input->post('draw');
        $fixed_jenis = $this->input->post('fixed_jenis', TRUE);
        $jenis = $fixed_jenis ? $fixed_jenis : $this->input->post('jenis', TRUE);

        $order_in = $this->input->post('order');
        if (is_array($order_in) && isset($order_in[0]['column'])) {
            // Tabel publik tidak menampilkan kolom Kode Registrasi (index 0) sehingga indeks bergeser +1
            $order_in[0]['column'] = (int)$order_in[0]['column'] + 1;
        }
        $params = array(
            'start'  => (int)$this->input->post('start'),
            'length' => (int)$this->input->post('length'),
            'search' => $this->input->post('search'),
            'order'  => $order_in,
            'filters' => array(
                'fixed_jenis'       => $fixed_jenis,
                'jenis'             => $jenis,
                'kabupaten_kota_id' => (int)$this->input->post('kabupaten_kota_id'),
                'kecamatan_id'      => (int)$this->input->post('kecamatan_id'),
                'kelurahan_id'      => (int)$this->input->post('kelurahan_id'),
                'tipologi_id'       => (int)$this->input->post('tipologi_id'),
                'status_tanah_id'   => (int)$this->input->post('status_tanah_id'),
                'q'                 => trim((string)$this->input->post('keyword', TRUE))
            )
        );

        $result = $this->Rumah_ibadah_model->get_datatables($params, NULL, TRUE);
        $data = array();
        foreach ($result['rows'] as $row) {
            $detail_url = masjid_public_url($row);
            $data[] = array(
                '<div class="d-flex align-items-center gap-3">'
                . '<img src="' . e(foto_url($row->foto_utama)) . '" alt="' . e($row->nama) . '" class="rounded-3 border flex-shrink-0" style="width:54px;height:42px;object-fit:cover;" loading="lazy">'
                . '<div class="min-w-0">'
                . '<a href="' . $detail_url . '" class="fw-bold text-dark text-decoration-none d-block lh-sm mb-1" style="font-size:0.9rem;">' . e($row->nama) . '</a>'
                . '<div class="text-muted text-truncate" style="font-size:0.76rem;max-width:290px;"><i class="fa-solid fa-location-dot text-success me-1"></i>' . e($row->alamat) . '</div>'
                . '</div></div>',
                badge_tipologi($row->tipologi_nama, $row->tipologi_badge),
                '<div style="font-size:0.82rem;"><strong class="text-dark d-block lh-sm">' . e($row->kabupaten_nama) . '</strong><span class="text-muted" style="font-size:0.75rem;">Kec. ' . e($row->kecamatan_nama) . ', ' . e($row->kelurahan_nama) . '</span></div>',
                '<span class="badge rounded-pill bg-light text-dark border px-2 py-1" style="font-size:0.74rem;">' . e($row->status_tanah_nama ? $row->status_tanah_nama : '-') . '</span>',
                '<span class="fw-bold" style="color:#005f54;">' . format_angka($row->daya_tampung) . '</span> <small class="text-muted">jamaah</small>',
                '<a href="' . $detail_url . '" class="btn btn-simas-teal btn-sm rounded-pill px-3 text-nowrap" title="Lihat Profil">Lihat &rarr;</a>'
            );
        }

        return $this->_json(array(
            'draw'            => $draw,
            'recordsTotal'    => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data'            => $data,
            'csrf_hash'       => $this->security->get_csrf_hash()
        ));
    }

    /**
     * Interactive Leaflet Map Markers JSON
     */
    public function peta_markers()
    {
        $filters = array(
            'kabupaten_kota_id' => (int)$this->input->get('kabupaten_kota_id'),
            'kecamatan_id'      => (int)$this->input->get('kecamatan_id'),
            'kelurahan_id'      => (int)$this->input->get('kelurahan_id'),
            'jenis'             => $this->input->get('jenis', TRUE),
            'tipologi_id'       => (int)$this->input->get('tipologi_id'),
            'status_tanah_id'   => (int)$this->input->get('status_tanah_id'),
            'q'                 => trim((string)$this->input->get('q', TRUE))
        );

        $rows = $this->Rumah_ibadah_model->get_map_markers($filters, TRUE);
        $markers = array();
        foreach ($rows as $r) {
            $markers[] = array(
                'id'              => (int)$r->id,
                'kode_registrasi' => $r->kode_registrasi,
                'jenis'           => $r->jenis,
                'nama'            => $r->nama,
                'tipologi_nama'   => $r->tipologi_nama,
                'warna'           => $r->tipologi_warna,
                'kondisi_fisik'   => $r->kondisi_fisik,
                'alamat'          => $r->alamat,
                'kelurahan_nama'  => $r->kelurahan_nama,
                'kecamatan_nama'  => $r->kecamatan_nama,
                'kabupaten_nama'  => $r->kabupaten_nama,
                'latitude'        => (float)$r->latitude,
                'longitude'       => (float)$r->longitude,
                'daya_tampung'    => (int)$r->daya_tampung,
                'foto_url'        => foto_url($r->foto_utama),
                'detail_url'      => masjid_public_url($r)
            );
        }

        $focus = NULL;
        if (!empty($filters['kecamatan_id'])) {
            $kec = $this->Wilayah_model->get_kecamatan($filters['kecamatan_id']);
            if ($kec && $kec->latitude && $kec->longitude) {
                $focus = array('lat' => (float)$kec->latitude, 'lng' => (float)$kec->longitude, 'zoom' => 13);
            }
        } elseif (!empty($filters['kabupaten_kota_id'])) {
            $kab = $this->Wilayah_model->get_kabupaten($filters['kabupaten_kota_id']);
            if ($kab && $kab->latitude && $kab->longitude) {
                $focus = array('lat' => (float)$kab->latitude, 'lng' => (float)$kab->longitude, 'zoom' => 11);
            }
        }

        return $this->_json(array(
            'ok'    => TRUE,
            'count' => count($markers),
            'focus' => $focus,
            'data'  => $markers
        ));
    }

    public function statistik_drilldown($kabupaten_kota_id)
    {
        $kab = $this->Wilayah_model->get_kabupaten((int)$kabupaten_kota_id);
        if (!$kab) {
            return $this->_json(array('ok' => FALSE, 'message' => 'Kabupaten/Kota tidak ditemukan.'), 404);
        }
        $rekap = $this->Rumah_ibadah_model->get_rekap_per_kecamatan((int)$kabupaten_kota_id, TRUE);
        return $this->_json(array(
            'ok'        => TRUE,
            'kabupaten' => $kab,
            'tipologis' => $rekap['tipologis'],
            'rows'      => $rekap['rows']
        ));
    }

    /**
     * Pencarian lokasi / alamat untuk pemilih titik koordinat peta (Leaflet)
     * Menggabungkan OpenStreetMap Nominatim + fallback cepat data wilayah Kalimantan Tengah lokal.
     */
    public function geocode()
    {
        $q = trim((string)$this->input->get('q', TRUE));
        if (mb_strlen($q) < 2) {
            return $this->_json(array('ok' => TRUE, 'results' => array()));
        }

        $results = array();

        // 1. Query OpenStreetMap Nominatim (fokus Indonesia / Kalimantan Tengah)
        $query_str = (stripos($q, 'kalimantan') === FALSE && stripos($q, 'kalteng') === FALSE)
            ? ($q . ', Kalimantan Tengah, Indonesia')
            : $q;
        $url = 'https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&limit=6&countrycodes=id&q=' . rawurlencode($query_str);

        $raw = FALSE;
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 4);
            curl_setopt($ch, CURLOPT_TIMEOUT, 6);
            curl_setopt($ch, CURLOPT_USERAGENT, 'PW-DMI-Prov-Kalteng/1.0 (+https://dmikalteng.com)');
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            $raw = @curl_exec($ch);
            curl_close($ch);
        } elseif (ini_get('allow_url_fopen')) {
            $ctx = stream_context_create(array(
                'http' => array(
                    'method'  => 'GET',
                    'timeout' => 5,
                    'header'  => "User-Agent: PW-DMI-Prov-Kalteng/1.0\r\n"
                )
            ));
            $raw = @file_get_contents($url, FALSE, $ctx);
        }

        if ($raw) {
            $decoded = json_decode($raw, TRUE);
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    if (!isset($item['lat']) || !isset($item['lon'])) continue;
                    $results[] = array(
                        'name'   => isset($item['display_name']) ? $item['display_name'] : $q,
                        'lat'    => (float)$item['lat'],
                        'lng'    => (float)$item['lon'],
                        'source' => 'osm'
                    );
                }
            }
        }

        // 2. Fallback / pelengkap lokal dari database Kecamatan & Kabupaten/Kota Kalimantan Tengah
        $local_kec = $this->db->select('kc.nama AS kec_nama, kc.latitude, kc.longitude, k.nama AS kab_nama')
            ->from('kecamatan kc')
            ->join('kabupaten_kota k', 'k.id = kc.kabupaten_kota_id', 'inner')
            ->group_start()
                ->like('kc.nama', $q)
                ->or_like('k.nama', $q)
            ->group_end()
            ->where('kc.latitude IS NOT NULL', NULL, FALSE)
            ->where('kc.longitude IS NOT NULL', NULL, FALSE)
            ->limit(5)->get()->result();
        foreach ($local_kec as $lk) {
            $results[] = array(
                'name'   => 'Kec. ' . $lk->kec_nama . ', ' . $lk->kab_nama . ', Kalimantan Tengah',
                'lat'    => (float)$lk->latitude,
                'lng'    => (float)$lk->longitude,
                'source' => 'wilayah'
            );
        }

        $local_kab = $this->db->select('nama, latitude, longitude')
            ->from('kabupaten_kota')
            ->like('nama', $q)
            ->where('latitude IS NOT NULL', NULL, FALSE)
            ->where('longitude IS NOT NULL', NULL, FALSE)
            ->limit(4)->get()->result();
        foreach ($local_kab as $kb) {
            $results[] = array(
                'name'   => $kb->nama . ', Kalimantan Tengah',
                'lat'    => (float)$kb->latitude,
                'lng'    => (float)$kb->longitude,
                'source' => 'wilayah'
            );
        }

        return $this->_json(array('ok' => TRUE, 'results' => $results));
    }

    /**
     * API Jadwal Sholat Wilayah Kalimantan Tengah (14 Kabupaten/Kota)
     * Standar Kemenag RI — Waktu WIB (UTC+7), termasuk jadwal 1 bulan penuh.
     */
    public function jadwal_sholat()
    {
        $this->load->library('Jadwal_sholat_lib');
        $kab_id = (int)$this->input->get('kabupaten_kota_id');
        $tahun  = (int)$this->input->get('tahun');
        $bulan  = (int)$this->input->get('bulan');

        $tz_wib = new DateTimeZone('Asia/Jakarta');
        $now    = new DateTime('now', $tz_wib);
        if ($tahun < 2000 || $tahun > 2100) $tahun = (int)$now->format('Y');
        if ($bulan < 1 || $bulan > 12)      $bulan = (int)$now->format('n');

        $kab = ($kab_id > 0) ? $this->Wilayah_model->get_kabupaten($kab_id) : NULL;
        if (!$kab) {
            $all = $this->Wilayah_model->get_all_kabupaten();
            $kab = !empty($all) ? $all[0] : (object)array(
                'id'        => 1,
                'nama'      => 'Kota Palangka Raya',
                'latitude'  => -2.2136,
                'longitude' => 113.9108
            );
        }

        $lat = ($kab->latitude !== NULL && $kab->latitude !== '') ? (float)$kab->latitude : -2.2136;
        $lng = ($kab->longitude !== NULL && $kab->longitude !== '') ? (float)$kab->longitude : 113.9108;

        $today = $this->jadwal_sholat_lib->hitung_harian(
            $lat, $lng, (int)$now->format('Y'), (int)$now->format('n'), (int)$now->format('j')
        );
        $besok_dt = clone $now;
        $besok_dt->modify('+1 day');
        $besok = $this->jadwal_sholat_lib->hitung_harian(
            $lat, $lng, (int)$besok_dt->format('Y'), (int)$besok_dt->format('n'), (int)$besok_dt->format('j')
        );
        $bulanan = $this->jadwal_sholat_lib->hitung_bulanan($lat, $lng, $tahun, $bulan);

        return $this->_json(array(
            'ok'          => TRUE,
            'kabupaten'   => array(
                'id'        => (int)$kab->id,
                'nama'      => $kab->nama,
                'label'     => Jadwal_sholat_lib::format_kota_label($kab->nama),
                'latitude'  => $lat,
                'longitude' => $lng
            ),
            'server_wib'  => $now->format('Y-m-d H:i:s'),
            'today_iso'   => $now->format('Y-m-d'),
            'today'       => $today,
            'besok'       => $besok,
            'bulanan'     => $bulanan
        ));
    }

    /**
     * API Publik Cek ID Masjid / Mushalla (dari tombol "Cek ID Masjid / Mushalla" di Beranda)
     */
    public function cek_id()
    {
        $q = trim((string)$this->input->get('q', TRUE));
        if (mb_strlen($q) < 2) {
            return $this->_json(array('ok' => TRUE, 'count' => 0, 'data' => array()));
        }

        $this->db->select('ri.id, ri.kode_registrasi, ri.slug, ri.jenis, ri.nama, ri.alamat, ri.status_verifikasi, ri.daya_tampung, t.nama AS tipologi_nama, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama');
        $this->db->from('rumah_ibadah ri');
        $this->db->join('tipologi t', 't.id = ri.tipologi_id', 'left');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'left');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'left');
        $this->db->group_start()
            ->like('ri.kode_registrasi', $q)
            ->or_like('ri.nama', $q)
            ->or_like('ri.alamat', $q)
            ->group_end();
        $this->db->order_by("FIELD(ri.status_verifikasi, 'disetujui', 'menunggu', 'ditolak')", '', FALSE);
        $this->db->order_by('ri.nama', 'ASC');
        $this->db->limit(12);
        $rows = $this->db->get()->result();

        $out = array();
        foreach ($rows as $r) {
            $out[] = array(
                'id'                => (int)$r->id,
                'kode_registrasi'   => $r->kode_registrasi,
                'jenis'             => $r->jenis,
                'nama'              => $r->nama,
                'tipologi_nama'     => $r->tipologi_nama ?: $r->jenis,
                'alamat'            => $r->alamat,
                'kecamatan_nama'    => $r->kecamatan_nama,
                'kabupaten_nama'    => $r->kabupaten_nama,
                'status_verifikasi' => $r->status_verifikasi,
                'detail_url'        => ($r->status_verifikasi === 'disetujui') ? masjid_public_url($r) : ''
            );
        }

        return $this->_json(array('ok' => TRUE, 'count' => count($out), 'data' => $out));
    }

    /**
     * API Publik Pencarian Masjid / Mushalla Terdekat berbasis GPS (Haversine km)
     */
    public function masjid_terdekat()
    {
        $lat_raw = $this->input->get('lat', TRUE);
        $lng_raw = $this->input->get('lng', TRUE);
        $jenis   = $this->input->get('jenis', TRUE);
        $kab_id  = (int)$this->input->get('kabupaten_kota_id');
        $limit   = (int)$this->input->get('limit');
        if ($limit < 1 || $limit > 30) $limit = 12;

        $has_gps = ($lat_raw !== NULL && $lat_raw !== '' && $lng_raw !== NULL && $lng_raw !== '' && is_numeric($lat_raw) && is_numeric($lng_raw));
        $lat = $has_gps ? (float)$lat_raw : -2.2136;
        $lng = $has_gps ? (float)$lng_raw : 113.9108;

        $lat_expr = 'COALESCE(ri.latitude, kc.latitude, k.latitude)';
        $lng_expr = 'COALESCE(ri.longitude, kc.longitude, k.longitude)';
        $select = "ri.id, ri.slug, ri.jenis, ri.nama, ri.alamat, "
                . "$lat_expr AS eff_lat, $lng_expr AS eff_lng, ri.daya_tampung, "
                . "t.nama AS tipologi_nama, t.warna AS tipologi_warna, k.nama AS kabupaten_nama, kc.nama AS kecamatan_nama, "
                . "(SELECT file_path FROM rumah_ibadah_foto f WHERE f.rumah_ibadah_id = ri.id ORDER BY f.is_primary DESC, f.urutan ASC, f.id ASC LIMIT 1) AS foto_utama";
        if ($has_gps) {
            $lat_s = sprintf('%.8F', $lat);
            $lng_s = sprintf('%.8F', $lng);
            $select .= ", (6371 * ACOS(LEAST(1, GREATEST(-1, COS(RADIANS($lat_s)) * COS(RADIANS($lat_expr)) * COS(RADIANS($lng_expr) - RADIANS($lng_s)) + SIN(RADIANS($lat_s)) * SIN(RADIANS($lat_expr)))))) AS jarak_km";
        } else {
            $select .= ", NULL AS jarak_km";
        }

        $this->db->select($select, FALSE);
        $this->db->from('rumah_ibadah ri');
        $this->db->join('tipologi t', 't.id = ri.tipologi_id', 'left');
        $this->db->join('kabupaten_kota k', 'k.id = ri.kabupaten_kota_id', 'inner');
        $this->db->join('kecamatan kc', 'kc.id = ri.kecamatan_id', 'left');
        $this->db->where('ri.status_verifikasi', 'disetujui');
        $this->db->where("$lat_expr IS NOT NULL", NULL, FALSE);
        $this->db->where("$lng_expr IS NOT NULL", NULL, FALSE);
        if (in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
            $this->db->where('ri.jenis', $jenis);
        }
        if ($kab_id > 0) {
            $this->db->where('ri.kabupaten_kota_id', $kab_id);
        }
        if ($has_gps) {
            $this->db->order_by('jarak_km', 'ASC');
        } else {
            $this->db->order_by('ri.is_unggulan', 'DESC');
            $this->db->order_by('ri.nama', 'ASC');
        }
        $this->db->limit($limit);
        $rows = $this->db->get()->result();

        $out = array();
        foreach ($rows as $r) {
            $out[] = array(
                'id'             => (int)$r->id,
                'jenis'          => $r->jenis,
                'nama'           => $r->nama,
                'tipologi_nama'  => $r->tipologi_nama ?: $r->jenis,
                'warna'          => $r->tipologi_warna ?: ($r->jenis === 'Mushalla' ? '#E8A820' : '#00897B'),
                'alamat'         => $r->alamat,
                'kecamatan_nama' => $r->kecamatan_nama,
                'kabupaten_nama' => $r->kabupaten_nama,
                'latitude'       => (float)$r->eff_lat,
                'longitude'      => (float)$r->eff_lng,
                'daya_tampung'   => (int)$r->daya_tampung,
                'jarak_km'       => ($r->jarak_km !== NULL) ? round((float)$r->jarak_km, 2) : NULL,
                'foto_url'       => foto_url($r->foto_utama),
                'detail_url'     => masjid_public_url($r),
                'maps_url'       => 'https://www.google.com/maps?q=' . urlencode($r->eff_lat . ',' . $r->eff_lng)
            );
        }

        return $this->_json(array('ok' => TRUE, 'has_gps' => $has_gps, 'count' => count($out), 'data' => $out));
    }
}
