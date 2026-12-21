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
        $scope = NULL;
        if ($this->input->get('scoped') === '1' && is_logged_in()) {
            $role = current_role();
            if ($role === 'operator_kua') {
                $scope = array('kecamatan_id' => (int)$this->session->userdata('kecamatan_id'));
            }
        }
        $rows = $this->Wilayah_model->get_kecamatan_by_kabupaten((int)$kabupaten_kota_id, $scope);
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

        $params = array(
            'start'  => (int)$this->input->post('start'),
            'length' => (int)$this->input->post('length'),
            'search' => $this->input->post('search'),
            'order'  => $this->input->post('order'),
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
            $detail_url = site_url('profil/detail/' . $row->id);
            $pdf_url = site_url('profil/cetak/' . $row->id);
            $data[] = array(
                '<span class="badge-simas-id">' . e($row->nomor_id_simas) . '</span>',
                '<div class="d-flex align-items-center gap-2">'
                . '<img src="' . e(foto_url($row->foto_utama)) . '" alt="' . e($row->nama) . '" class="rounded" style="width:48px;height:36px;object-fit:cover;" loading="lazy">'
                . '<div>'
                . '<a href="' . $detail_url . '" class="fw-bold text-success text-decoration-none d-block">' . e($row->nama) . '</a>'
                . '<small class="text-muted"><i class="fa-solid fa-location-dot me-1"></i>' . e($row->alamat) . '</small>'
                . '</div></div>',
                badge_tipologi($row->tipologi_nama, $row->tipologi_badge),
                '<div class="small"><strong>' . e($row->kabupaten_nama) . '</strong><br><span class="text-muted">Kec. ' . e($row->kecamatan_nama) . ', ' . e($row->kelurahan_nama) . '</span></div>',
                '<span class="badge bg-light text-dark border">' . e($row->status_tanah_nama ? $row->status_tanah_nama : '-') . '</span>',
                '<span class="fw-semibold">' . format_angka($row->daya_tampung) . '</span> <small class="text-muted">jamaah</small>',
                '<div class="btn-group btn-group-sm">'
                . '<a href="' . $detail_url . '" class="btn btn-simas-emerald" title="Lihat Detail"><i class="fa-solid fa-eye me-1"></i>Detail</a>'
                . '<a href="' . $pdf_url . '" target="_blank" class="btn btn-outline-secondary" title="Cetak Profil PDF"><i class="fa-solid fa-file-pdf"></i></a>'
                . '</div>'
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
     * Cek Nomor ID SIMAS (untuk form bantuan) - hanya data terverifikasi
     */
    public function cek_nomor()
    {
        $nomor = trim((string)$this->input->get('nomor_id'));
        if (!preg_match('/^[0-9.]{10,25}$/', $nomor)) {
            return $this->_json(array('ok' => FALSE, 'message' => 'Format Nomor ID tidak valid.'));
        }
        $r = $this->Rumah_ibadah_model->find_by_nomor_simas($nomor, TRUE);
        if (!$r) {
            return $this->_json(array('ok' => FALSE, 'message' => 'Nomor ID tidak ditemukan / belum terverifikasi.'));
        }
        return $this->_json(array('ok' => TRUE, 'data' => array(
            'nama' => $r->nama, 'jenis' => $r->jenis,
            'wilayah' => 'Kec. ' . $r->kecamatan_nama . ', ' . $r->kabupaten_nama
        )));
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
                'id'             => (int)$r->id,
                'nomor_id_simas' => $r->nomor_id_simas,
                'jenis'          => $r->jenis,
                'nama'           => $r->nama,
                'tipologi_nama'  => $r->tipologi_nama,
                'warna'          => $r->tipologi_warna,
                'alamat'         => $r->alamat,
                'kelurahan_nama' => $r->kelurahan_nama,
                'kecamatan_nama' => $r->kecamatan_nama,
                'kabupaten_nama' => $r->kabupaten_nama,
                'latitude'       => (float)$r->latitude,
                'longitude'      => (float)$r->longitude,
                'daya_tampung'   => (int)$r->daya_tampung,
                'foto_url'       => foto_url($r->foto_utama),
                'detail_url'     => site_url('profil/detail/' . $r->id)
            );
        }

        // Compute focus center if wilayah selected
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

    /**
     * AJAX Drill-down Statistik per Kecamatan for a Kabupaten/Kota
     */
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
}

