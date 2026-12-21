<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller for Public Portal Pages
 */
/**
 * Base Controller: security headers, audit trail, anti-bot form guard.
 */
class Simas_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');

        // Paksa HTTPS di hosting bila APP_FORCE_HTTPS=true pada .env
        if (PHP_SAPI !== 'cli' && function_exists('simas_env_bool') && simas_env_bool('APP_FORCE_HTTPS', FALSE) && !is_https()) {
            $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
            $uri  = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
            if ($host !== '') {
                header('Location: https://' . $host . $uri, TRUE, 301);
                exit;
            }
        }

        $this->_security_headers();
    }

    protected function _security_headers()
    {
        $cdn = 'https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://code.jquery.com https://cdn.datatables.net https://unpkg.com';
        $csp = "default-src 'self'; "
            . "script-src 'self' 'unsafe-inline' {$cdn}; "
            . "style-src 'self' 'unsafe-inline' {$cdn} https://fonts.googleapis.com; "
            . "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net; "
            . "img-src 'self' data: blob: https://*.tile.openstreetmap.org https://unpkg.com https://cdn.datatables.net; "
            . "connect-src 'self'; frame-src 'none'; object-src 'none'; "
            . "base-uri 'self'; form-action 'self'; frame-ancestors 'none'";

        $this->output->set_header('Content-Security-Policy: ' . $csp);
        $this->output->set_header('X-Frame-Options: DENY');
        $this->output->set_header('X-Content-Type-Options: nosniff');
        $this->output->set_header('Referrer-Policy: strict-origin-when-cross-origin');
        $this->output->set_header('Permissions-Policy: camera=(), microphone=(), payment=(), geolocation=(self)');
        $this->output->set_header('Cross-Origin-Opener-Policy: same-origin');
        $this->output->set_header('X-Permitted-Cross-Domain-Policies: none');
        if (is_https()) {
            $this->output->set_header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }

    /** Catat aktivitas penting (login, hapus, ubah user, dll) */
    protected function audit($aksi, $detail = NULL)
    {
        audit_log($aksi, $detail);
    }

    /**
     * Guard form publik: honeypot + waktu minimal pengisian + batas ukuran.
     * Mengembalikan pesan error atau NULL bila lolos.
     */
    protected function guard_public_form($name)
    {
        if ((string)$this->input->post('website_url') !== '') {
            return 'Permintaan ditolak.';
        }
        $ts = (int)$this->session->userdata('fg_' . $name);
        if ($ts <= 0 || (time() - $ts) < 3) {
            return 'Formulir dikirim terlalu cepat. Mohon periksa isian dan coba lagi.';
        }
        if ((time() - $ts) > 7200) {
            return 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
        }
        return NULL;
    }
}

class Public_Controller extends Simas_Controller
{
    protected $view_data = array();

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');

        $this->view_data['active_menu'] = '';
        $this->view_data['page_title']  = 'SIMAS Kalimantan Tengah';
        $this->view_data['csrf_name']   = $this->security->get_csrf_token_name();
        $this->view_data['csrf_hash']   = $this->security->get_csrf_hash();
        $this->view_data['is_logged_in'] = is_logged_in();
        $this->view_data['logged_name']  = $this->session->userdata('nama_lengkap');
    }

    protected function render($view, $data = array())
    {
        $merged = array_merge($this->view_data, $data);
        $this->load->view('layouts/public_header', $merged);
        $this->load->view($view, $merged);
        $this->load->view('layouts/public_footer', $merged);
    }
}

/**
 * Base Controller for Multi-Role Admin Panel (Strict RBAC & Wilayah Locking)
 */
class Admin_Controller extends Simas_Controller
{
    /** @var object|null */
    protected $current_user = NULL;
    protected $view_data = array();

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');

        $user_id = (int)$this->session->userdata('user_id');
        if ($user_id > 0 && $this->session->userdata('login_ua') !== md5((string)$this->input->user_agent())) {
            $this->session->sess_destroy();
            redirect('auth/login');
            exit;
        }
        if ($user_id <= 0) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu untuk mengakses Panel Admin.');
            redirect('auth/login');
            exit;
        }

        $this->load->model('User_model');
        $user = $this->User_model->get_by_id($user_id);
        if (!$user || (int)$user->is_active !== 1) {
            $this->session->sess_destroy();
            redirect('auth/login');
            exit;
        }

        $this->current_user = $user;

        // Sync fresh RBAC metadata to session
        $this->session->set_userdata(array(
            'user_id'            => (int)$user->id,
            'username'           => $user->username,
            'role_slug'          => $user->role_slug,
            'role_nama'          => $user->role_nama,
            'nama_lengkap'       => $user->nama_lengkap,
            'kabupaten_kota_id'  => $user->kabupaten_kota_id ? (int)$user->kabupaten_kota_id : NULL,
            'kecamatan_id'       => $user->kecamatan_id ? (int)$user->kecamatan_id : NULL
        ));

        // Count pending verification scoped to user's region (for sidebar badge)
        $this->load->model('Rumah_ibadah_model');
        $pending_count = $this->Rumah_ibadah_model->count_pending($this->get_scope());

        $this->view_data['current_user']  = $this->current_user;
        $this->view_data['user_scope']    = $this->get_scope();
        $this->view_data['pending_count'] = $pending_count;
        $this->load->model('Layanan_model');
        $this->load->model('Konten_model');
        $this->view_data['layanan_open']  = $this->Layanan_model->count_open($this->get_scope());
        $this->view_data['pesan_unread']  = ($user->role_slug === 'super_admin') ? $this->Konten_model->pesan_unread() : 0;
        $this->view_data['active_menu']   = '';
        $this->view_data['page_title']    = 'Panel Admin - SIMAS Kalimantan Tengah';
        $this->view_data['csrf_name']     = $this->security->get_csrf_token_name();
        $this->view_data['csrf_hash']     = $this->security->get_csrf_hash();
    }

    /**
     * Returns strict regional filter scope enforced on EVERY admin DB query.
     * - super_admin   => no lock (all 14 Kab/Kota Kalteng)
     * - admin_kabkota => locked to kabupaten_kota_id
     * - operator_kua  => locked to kabupaten_kota_id AND kecamatan_id
     */
    protected function get_scope()
    {
        $scope = array(
            'role_slug'         => $this->current_user->role_slug,
            'kabupaten_kota_id' => NULL,
            'kecamatan_id'      => NULL
        );

        if ($this->current_user->role_slug === 'admin_kabkota') {
            $scope['kabupaten_kota_id'] = (int)$this->current_user->kabupaten_kota_id;
        } elseif ($this->current_user->role_slug === 'operator_kua') {
            $scope['kabupaten_kota_id'] = (int)$this->current_user->kabupaten_kota_id;
            $scope['kecamatan_id']      = (int)$this->current_user->kecamatan_id;
        }

        return $scope;
    }

    protected function require_roles($allowed_roles)
    {
        if (!is_array($allowed_roles)) {
            $allowed_roles = array($allowed_roles);
        }
        if (!in_array($this->current_user->role_slug, $allowed_roles, TRUE)) {
            show_error(
                'Akses Ditolak (403). Peran akun Anda (' . e($this->current_user->role_nama) . ') tidak memiliki izin untuk mengakses halaman atau tindakan ini.',
                403,
                'Akses Ditolak'
            );
            exit;
        }
    }

    protected function assert_record_in_scope($record)
    {
        if (!$record) {
            show_404();
            exit;
        }
        $scope = $this->get_scope();
        if ($scope['kabupaten_kota_id'] !== NULL && (int)$record->kabupaten_kota_id !== (int)$scope['kabupaten_kota_id']) {
            show_error(
                'Akses Ditolak (403). Data ini berada di luar wilayah Kabupaten/Kota yang ditetapkan pada akun Anda.',
                403,
                'Wilayah Terkunci'
            );
            exit;
        }
        if ($scope['kecamatan_id'] !== NULL && (int)$record->kecamatan_id !== (int)$scope['kecamatan_id']) {
            show_error(
                'Akses Ditolak (403). Data ini berada di luar wilayah Kecamatan yang ditetapkan pada akun Anda.',
                403,
                'Wilayah Terkunci'
            );
            exit;
        }
    }

    protected function render_admin($view, $data = array())
    {
        $merged = array_merge($this->view_data, $data);
        $this->load->view('layouts/admin_header', $merged);
        $this->load->view($view, $merged);
        $this->load->view('layouts/admin_footer', $merged);
    }
}

