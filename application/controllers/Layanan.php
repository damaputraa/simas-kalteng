<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Layanan extends Public_Controller
{
    private $jenis_bantuan = array(
        'Rehabilitasi Bangunan', 'Pembangunan Sarana Ibadah', 'Perlengkapan Ibadah',
        'Sarana Sanitasi & Wudhu', 'Pendidikan Al-Quran (TPQ)', 'Lainnya'
    );

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Layanan_model');
        $this->load->model('Wilayah_model');
        $this->load->model('Master_model');
        $this->load->model('Rumah_ibadah_model');
    }

    private function _common_errors()
    {
        $errors = array();
        $nama = trim((string)$this->input->post('pemohon_nama'));
        $hp   = trim((string)$this->input->post('pemohon_hp'));
        $mail = trim((string)$this->input->post('pemohon_email'));
        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 120) {
            $errors[] = 'Nama pemohon wajib diisi (3-120 karakter).';
        }
        if (!preg_match('/^[0-9+\-\s]{8,20}$/', $hp)) {
            $errors[] = 'Nomor HP/WhatsApp tidak valid.';
        }
        if ($mail !== '' && !filter_var($mail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }
        $guard = $this->guard_public_form($this->router->fetch_method());
        if ($guard) {
            $errors[] = $guard;
        }
        if ($this->Layanan_model->count_recent_by_ip(client_ip(), 60) >= 5) {
            $errors[] = 'Batas pengiriman per jam tercapai. Silakan coba lagi nanti.';
        }
        return $errors;
    }

    public function daftar()
    {
        $errors = array();
        $old = array();

        if ($this->input->method(TRUE) === 'POST') {
            $old = $this->input->post(NULL, FALSE);
            $errors = $this->_common_errors();

            $jenis = $this->input->post('jenis');
            $nama  = trim((string)$this->input->post('nama_rumah_ibadah'));
            $tip   = (int)$this->input->post('tipologi_id');
            $kab   = (int)$this->input->post('kabupaten_kota_id');
            $kec   = (int)$this->input->post('kecamatan_id');
            $kel   = (int)$this->input->post('kelurahan_id');
            $alamat = trim((string)$this->input->post('alamat'));

            if (!in_array($jenis, array('Masjid', 'Mushalla'), TRUE)) {
                $errors[] = 'Jenis harus Masjid atau Mushalla.';
            }
            if (mb_strlen($nama) < 3 || mb_strlen($nama) > 180) {
                $errors[] = 'Nama Masjid/Mushalla wajib diisi (3-180 karakter).';
            }
            $tip_obj = $this->Master_model->get_tipologi_by_id($tip);
            if (!$tip_obj || $tip_obj->jenis !== $jenis) {
                $errors[] = 'Tipologi tidak sesuai dengan jenis yang dipilih.';
            }
            $kec_obj = $this->Wilayah_model->get_kecamatan($kec);
            $kel_obj = $this->Wilayah_model->get_kelurahan($kel);
            if (!$kec_obj || (int)$kec_obj->kabupaten_kota_id !== $kab || !$kel_obj || (int)$kel_obj->kecamatan_id !== $kec) {
                $errors[] = 'Pilihan Kabupaten/Kota, Kecamatan, dan Kelurahan/Desa tidak sesuai.';
            }
            if (mb_strlen($alamat) < 5 || mb_strlen($alamat) > 255) {
                $errors[] = 'Alamat wajib diisi (5-255 karakter).';
            }

            if (empty($errors)) {
                $kode = $this->Layanan_model->create(array(
                    'tipe'              => 'pendaftaran',
                    'jenis'             => $jenis,
                    'nama_rumah_ibadah' => $nama,
                    'tipologi_id'       => $tip,
                    'kabupaten_kota_id' => $kab,
                    'kecamatan_id'      => $kec,
                    'kelurahan_id'      => $kel,
                    'alamat'            => $alamat,
                    'uraian'            => mb_substr(trim((string)$this->input->post('uraian')), 0, 1000),
                    'pemohon_nama'      => trim((string)$this->input->post('pemohon_nama')),
                    'pemohon_hp'        => trim((string)$this->input->post('pemohon_hp')),
                    'pemohon_email'     => trim((string)$this->input->post('pemohon_email')) ?: NULL,
                    'ip'                => client_ip()
                ));
                $this->session->set_flashdata('tiket_baru', $kode);
                redirect('layanan/cek-pendaftaran?kode=' . $kode);
                return;
            }
        }

        $this->render('public/layanan_daftar', array(
            'active_menu' => 'bantuan',
            'page_title'  => 'Daftar Masjid / Mushalla - SIMAS Kalimantan Tengah',
            'errors'      => $errors,
            'old'         => $old,
            'kabupatens'  => $this->Wilayah_model->get_all_kabupaten(),
            'tipologis'   => $this->Master_model->get_tipologi()
        ));
    }

    public function bantuan()
    {
        $errors = array();
        $old = array();

        if ($this->input->method(TRUE) === 'POST') {
            $old = $this->input->post(NULL, FALSE);
            $errors = $this->_common_errors();

            $nomor = trim((string)$this->input->post('nomor_id_simas'));
            $jb    = (string)$this->input->post('jenis_bantuan');
            $uraian = trim((string)$this->input->post('uraian'));

            $ri = $this->Rumah_ibadah_model->find_by_nomor_simas($nomor, TRUE);
            if (!$ri) {
                $errors[] = 'Nomor ID SIMAS tidak ditemukan atau belum terverifikasi. Pastikan Masjid/Mushalla sudah terdaftar.';
            }
            if (!in_array($jb, $this->jenis_bantuan, TRUE)) {
                $errors[] = 'Jenis bantuan tidak valid.';
            }
            if (mb_strlen($uraian) < 10 || mb_strlen($uraian) > 1500) {
                $errors[] = 'Uraian kebutuhan wajib diisi (10-1500 karakter).';
            }

            if (empty($errors)) {
                $kode = $this->Layanan_model->create(array(
                    'tipe'              => 'bantuan',
                    'jenis'             => $ri->jenis,
                    'nama_rumah_ibadah' => $ri->nama,
                    'tipologi_id'       => $ri->tipologi_id,
                    'rumah_ibadah_id'   => $ri->id,
                    'kabupaten_kota_id' => $ri->kabupaten_kota_id,
                    'kecamatan_id'      => $ri->kecamatan_id,
                    'kelurahan_id'      => $ri->kelurahan_id,
                    'alamat'            => $ri->alamat,
                    'jenis_bantuan'     => $jb,
                    'uraian'            => $uraian,
                    'pemohon_nama'      => trim((string)$this->input->post('pemohon_nama')),
                    'pemohon_hp'        => trim((string)$this->input->post('pemohon_hp')),
                    'pemohon_email'     => trim((string)$this->input->post('pemohon_email')) ?: NULL,
                    'ip'                => client_ip()
                ));
                $this->session->set_flashdata('tiket_baru', $kode);
                redirect('layanan/cek-bantuan?kode=' . $kode);
                return;
            }
        }

        $this->render('public/layanan_bantuan', array(
            'active_menu'   => 'bantuan',
            'page_title'    => 'Permohonan Bantuan - SIMAS Kalimantan Tengah',
            'errors'        => $errors,
            'old'           => $old,
            'jenis_bantuan' => $this->jenis_bantuan
        ));
    }

    public function cek_pendaftaran()
    {
        $this->_cek('pendaftaran', 'Cek Status Pendaftaran Masjid / Mushalla', 'layanan/cek-pendaftaran', 'layanan/daftar');
    }

    public function cek_bantuan()
    {
        $this->_cek('bantuan', 'Cek Status Permohonan Bantuan', 'layanan/cek-bantuan', 'layanan/bantuan');
    }

    private function _cek($tipe, $judul, $action, $form_url)
    {
        $kode = strtoupper(trim((string)$this->input->get('kode')));
        $result = NULL;
        $searched = FALSE;
        if ($kode !== '') {
            $searched = TRUE;
            if (preg_match('/^[A-Z0-9\-]{6,20}$/', $kode)) {
                $result = $this->Layanan_model->find_by_tiket($kode, $tipe);
            }
        }
        $this->render('public/layanan_cek', array(
            'active_menu' => 'bantuan',
            'page_title'  => $judul . ' - SIMAS Kalimantan Tengah',
            'judul'       => $judul,
            'action'      => $action,
            'form_url'    => $form_url,
            'tipe'        => $tipe,
            'kode'        => $kode,
            'searched'    => $searched,
            'result'      => $result,
            'tiket_baru'  => $this->session->flashdata('tiket_baru')
        ));
    }
}
