<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_roles('super_admin');
        $this->require_feature('audit');
        $this->load->model('Konten_model');
    }

    public function index()
    {
        $enc_key = (string)$this->config->item('encryption_key');
        $key_ok  = strlen($enc_key) >= 32
            && stripos($enc_key, 'GANTI_DENGAN') === FALSE
            && $enc_key !== 'simas_kalteng_kemenag_dmi_2026_secure_key_6271';

        $checks = array(
            array(
                'label'  => 'Mode Produksi (APP_ENV)',
                'ok'     => (ENVIRONMENT === 'production'),
                'detail' => 'Saat ini: ' . ENVIRONMENT
            ),
            array(
                'label'  => 'File Konfigurasi .env',
                'ok'     => is_file(FCPATH . '.env'),
                'detail' => is_file(FCPATH . '.env') ? 'Aktif & terproteksi .htaccess' : 'Belum dibuat'
            ),
            array(
                'label'  => 'Kunci Enkripsi Unik',
                'ok'     => $key_ok,
                'detail' => $key_ok ? 'Kuat (' . strlen($enc_key) . ' karakter)' : 'Ganti APP_ENCRYPTION_KEY di .env'
            ),
            array(
                'label'  => 'Sembunyikan Tombol Demo Login',
                'ok'     => !(function_exists('simas_env_bool') && simas_env_bool('APP_SHOW_DEMO_ACCOUNTS', FALSE)),
                'detail' => (function_exists('simas_env_bool') && simas_env_bool('APP_SHOW_DEMO_ACCOUNTS', FALSE)) ? 'Masih aktif (matikan saat online)' : 'Tersembunyi (aman untuk publik)'
            ),
            array(
                'label'  => 'Koneksi HTTPS / SSL',
                'ok'     => is_https(),
                'detail' => is_https() ? 'HTTPS aktif (HSTS & Secure Cookie aktif)' : 'HTTP lokal (aktifkan SSL & APP_FORCE_HTTPS=true saat online)'
            ),
            array(
                'label'  => 'Izin Tulis Folder (Sessions, Logs, Uploads)',
                'ok'     => is_writable(APPPATH . 'cache/sessions') && is_writable(APPPATH . 'logs') && is_writable(FCPATH . 'assets/uploads/rumah_ibadah') && is_writable(FCPATH . 'assets/uploads/sdm') && is_writable(FCPATH . 'assets/uploads/berkas'),
                'detail' => 'sessions, logs, uploads/rumah_ibadah, sdm, berkas'
            ),
            array(
                'label'  => 'Ekstensi PHP & Library PDF/Excel',
                'ok'     => extension_loaded('mysqli') && extension_loaded('gd') && extension_loaded('zip') && extension_loaded('fileinfo') && class_exists('\\Dompdf\\Dompdf'),
                'detail' => 'PHP ' . PHP_VERSION . ' | mysqli, gd, zip, fileinfo, Dompdf'
            )
        );

        $this->render_admin('admin/audit/index', array(
            'active_menu' => 'audit',
            'page_title'  => 'Audit Log & Kesiapan Hosting',
            'checks'      => $checks,
            'items'       => $this->Konten_model->audit_list(200)
        ));
    }
}
