<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Halaman Publik Pendaftaran Masjid / Mushalla ke PW DMI Prov Kalteng
 * (Nonaktif secara default pada portal publik; dapat diaktifkan oleh Dewaman bila diperlukan)
 */
class Pengajuan extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pengajuan_model');
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Wilayah_model');
        $this->load->library('Safe_upload');
    }

    private function _require_public_pendaftaran()
    {
        if (!$this->Feature_model->is_enabled('public', 'public_pendaftaran_masjid')) {
            $this->session->set_flashdata(
                'info',
                'Pendaftaran Masjid/Mushalla dan pengajuan berkas tidak dibuka pada portal publik. Silakan masuk melalui Panel Admin (PD DMI Kab/Kota atau Admin Masjid).'
            );
            redirect('auth/login');
            exit;
        }
    }

    public function index()
    {
        $this->_require_public_pendaftaran();

        $errors = array();
        $old    = array();
        $tiket  = NULL;

        if ($this->input->method(TRUE) === 'POST') {
            $old = $this->input->post(NULL, FALSE);

            $kategori   = 'Pendaftaran Masjid / Mushalla';
            $nama_msj   = trim((string)$this->input->post('nama_masjid'));
            $jenis_ri   = $this->input->post('jenis_rumah_ibadah') === 'Mushalla' ? 'Mushalla' : 'Masjid';
            $judul      = trim((string)$this->input->post('judul'));
            if ($judul === '' && $nama_msj !== '') {
                $judul = 'Pendaftaran ' . $jenis_ri . ' ' . $nama_msj;
            }
            $kab_id     = (int)$this->input->post('kabupaten_kota_id');
            $kec_id     = (int)$this->input->post('kecamatan_id');
            $kel_id     = (int)$this->input->post('kelurahan_id');
            $alamat     = trim((string)$this->input->post('alamat'));
            $uraian     = trim((string)$this->input->post('uraian'));
            $nominal    = 0;
            $pemohon    = trim((string)$this->input->post('pemohon_nama'));
            $hp         = trim((string)$this->input->post('pemohon_hp'));
            $email      = trim((string)$this->input->post('pemohon_email'));
            $masjid_id  = 0;

            if (mb_strlen($judul) < 5 || mb_strlen($judul) > 200) $errors[] = 'Judul / keterangan pendaftaran wajib diisi (5-200 karakter).';
            if (mb_strlen($nama_msj) < 3 || mb_strlen($nama_msj) > 180) $errors[] = 'Nama Masjid/Mushalla wajib diisi.';
            if ($kab_id <= 0) $errors[] = 'Kabupaten/Kota wajib dipilih.';
            if (mb_strlen($uraian) < 15 || mb_strlen($uraian) > 3000) $errors[] = 'Uraian profil singkat Masjid/Mushalla wajib diisi (15-3000 karakter).';
            if (mb_strlen($pemohon) < 3 || mb_strlen($pemohon) > 120) $errors[] = 'Nama pengurus / pendaftar wajib diisi.';
            if (!preg_match('/^[0-9+\-\s]{8,25}$/', $hp)) $errors[] = 'Nomor HP/WhatsApp tidak valid.';
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';

            $guard = $this->guard_public_form('pengajuan');
            if ($guard) $errors[] = $guard;
            if ($this->Pengajuan_model->count_recent_by_ip(client_ip(), 60) >= 6) {
                $errors[] = 'Batas pengiriman pengajuan per jam tercapai. Silakan coba beberapa saat lagi.';
            }

            // Proses multi-file berkas lampiran bila ada
            $uploaded_berkas = array();
            if (empty($errors) && !empty($_FILES['berkas']['name'][0])) {
                $count_files = min(5, count($_FILES['berkas']['name']));
                for ($i = 0; $i < $count_files; $i++) {
                    if (empty($_FILES['berkas']['name'][$i])) continue;
                    $file_entry = array(
                        'name'     => $_FILES['berkas']['name'][$i],
                        'type'     => $_FILES['berkas']['type'][$i],
                        'tmp_name' => $_FILES['berkas']['tmp_name'][$i],
                        'error'    => $_FILES['berkas']['error'][$i],
                        'size'     => $_FILES['berkas']['size'][$i]
                    );
                    $up_err = '';
                    $saved = $this->safe_upload->save_document($file_entry, 'assets/uploads/berkas', 'pengajuan', $up_err);
                    if ($saved === FALSE) {
                        $errors[] = $up_err;
                    } else {
                        $uploaded_berkas[] = array(
                            'nama_berkas'  => basename($file_entry['name']),
                            'file_path'    => $saved,
                            'ukuran_bytes' => (int)$file_entry['size']
                        );
                    }
                }
            }

            if (empty($errors)) {
                $kode = generate_tiket();
                $this->Pengajuan_model->create(array(
                    'kode_tiket'         => $kode,
                    'rumah_ibadah_id'    => $masjid_id > 0 ? $masjid_id : NULL,
                    'kabupaten_kota_id'  => $kab_id > 0 ? $kab_id : NULL,
                    'kecamatan_id'       => $kec_id > 0 ? $kec_id : NULL,
                    'kelurahan_id'       => $kel_id > 0 ? $kel_id : NULL,
                    'kategori'           => mb_substr($kategori, 0, 80),
                    'judul'              => $judul,
                    'nama_masjid'        => $nama_msj,
                    'jenis_rumah_ibadah' => $jenis_ri,
                    'alamat'             => $alamat !== '' ? $alamat : NULL,
                    'uraian'             => $uraian,
                    'nominal_diajukan'   => $nominal,
                    'pemohon_nama'       => $pemohon,
                    'pemohon_hp'         => $hp,
                    'pemohon_email'      => $email !== '' ? $email : NULL,
                    'status'             => 'diajukan',
                    'created_by'         => is_logged_in() ? (int)$this->session->userdata('user_id') : NULL,
                    'ip'                 => client_ip()
                ), $uploaded_berkas);

                $tiket = $kode;
                $old   = array();
            } else {
                // Hapus file yang terlanjur tersimpan bila validasi gagal
                foreach ($uploaded_berkas as $ub) {
                    $full = FCPATH . ltrim($ub['file_path'], '/');
                    if (is_file($full)) @unlink($full);
                }
            }
        }

        $this->render('public/pengajuan_form', array(
            'active_menu' => 'pengajuan',
            'page_title'  => 'Pendaftaran Masjid / Mushalla - PW DMI Prov Kalteng',
            'kabupatens'  => $this->Wilayah_model->get_all_kabupaten(),
            'errors'      => $errors,
            'old'         => $old,
            'tiket'       => $tiket
        ));
    }

    public function cek_status()
    {
        $this->_require_public_pendaftaran();

        $kode = strtoupper(trim((string)$this->input->get('kode', TRUE)));
        $hasil = NULL;
        if ($kode !== '' && preg_match('/^[A-Z0-9\-]{6,24}$/', $kode)) {
            $hasil = $this->Pengajuan_model->get_by_tiket($kode);
        }

        $this->render('public/pengajuan_cek', array(
            'active_menu' => 'pengajuan',
            'page_title'  => 'Cek Status Pendaftaran Masjid / Mushalla - PW DMI Prov Kalteng',
            'kode'        => $kode,
            'hasil'       => $hasil
        ));
    }
}
