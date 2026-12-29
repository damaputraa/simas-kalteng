<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller PW DMI Prov Kalteng:
 * Security headers, HTTPS enforcement, audit trail, anti-bot form guard.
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

        // Pastikan migrasi skema revisi (tabel & kolom baru + role dewaman) diterapkan aman
        $this->load->library('Schema_migrator');
        $this->schema_migrator->ensure();
    }

    protected function _security_headers()
    {
        $cdn = 'https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://code.jquery.com https://cdn.datatables.net https://unpkg.com';
        $csp = "default-src 'self'; "
            . "script-src 'self' 'unsafe-inline' {$cdn}; "
            . "style-src 'self' 'unsafe-inline' {$cdn} https://fonts.googleapis.com; "
            . "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net; "
            . "img-src 'self' data: blob: https://*.tile.openstreetmap.org https://unpkg.com https://cdn.datatables.net https://img.youtube.com https://i.ytimg.com; "
            . "connect-src 'self' https://nominatim.openstreetmap.org; "
            . "frame-src https://www.youtube.com https://www.youtube-nocookie.com; "
            . "object-src 'none'; "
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

    /** Catat aktivitas penting (login, hapus, unduh dokumen sensitif, ubah user, dll) */
    protected function audit($aksi, $detail = NULL)
    {
        audit_log($aksi, $detail);
    }

    /**
     * Guard form publik: honeypot + waktu minimal pengisian.
     * Mengembalikan pesan error atau NULL bila lolos.
     */
    protected function guard_public_form($name)
    {
        if ((string)$this->input->post('website_url') !== '') {
            return 'Permintaan ditolak.';
        }
        $ts = (int)$this->session->userdata('fg_' . $name);
        if ($ts <= 0 || (time() - $ts) < 2) {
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

        $this->load->model('Feature_model');
        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Sosmed_model');
        $this->view_data['active_menu']                = '';
        $this->view_data['page_title']                 = 'PW DMI Prov Kalteng - Portal Data & Layanan Masjid Kalimantan Tengah';
        $this->view_data['csrf_name']                  = $this->security->get_csrf_token_name();
        $this->view_data['csrf_hash']                  = $this->security->get_csrf_hash();
        $this->view_data['is_logged_in']               = is_logged_in();
        $this->view_data['logged_name']                = $this->session->userdata('nama_lengkap');
        $this->view_data['public_pendaftaran_enabled'] = $this->Feature_model->is_enabled('public', 'public_pendaftaran_masjid');
        $this->view_data['public_pd_wa_enabled']       = $this->Feature_model->is_enabled('public', 'public_pd_whatsapp');
        $this->view_data['public_pd_pc_enabled']       = $this->Feature_model->is_enabled('public', 'public_pd_pc_kecamatan');
        $this->view_data['public_popup_enabled']       = $this->Feature_model->is_enabled('public', 'public_popup_welcome');
        $this->view_data['public_travel_enabled']      = $this->Feature_model->is_enabled('public', 'public_travel_banner');
        $this->view_data['public_jumat_enabled']       = $this->Feature_model->is_enabled('public', 'public_jumat_ini');
        $this->view_data['public_gamifikasi_enabled']  = $this->Feature_model->is_enabled('public', 'public_gamifikasi');
        $this->view_data['public_alur_enabled']        = $this->Feature_model->is_enabled('public', 'public_alur_pendaftaran');
        $this->view_data['public_mobile_dock_enabled'] = $this->Feature_model->is_enabled('public', 'public_mobile_dock');
        $this->view_data['upload_compress_aid']        = $this->Feature_model->is_enabled('public', 'upload_compress_aid');
        $this->view_data['public_pd_dmi_list']         = $this->Rumah_ibadah_model->get_chart_per_kabupaten(NULL, TRUE);
        $this->view_data['public_prov_sosmed']         = $this->Sosmed_model->get_public('provinsi');
        $portal_layout_cfg                             = $this->Feature_model->get_portal_layout();
        $this->view_data['portal_layout']              = $portal_layout_cfg['sections'];
        $this->view_data['portal_navbar_order']        = $portal_layout_cfg['navbar'];
    }

    protected function render($view, $data = array())
    {
        $merged = array_merge($this->view_data, $data);
        $html  = $this->load->view('layouts/public_header', $merged, TRUE);
        $html .= $this->load->view($view, $merged, TRUE);
        $html .= $this->load->view('layouts/public_footer', $merged, TRUE);
        $html  = $this->Feature_model->apply_html_phrase_overrides($html, 'public');
        $this->output->append_output($html);
    }
}

/**
 * Base Controller for 4-Role RBAC Admin Panel (PW DMI Prov Kalteng):
 * 0. dewaman       : Master Administrator di atas Admin Prov. (kontrol penuh + toggle menu/fitur)
 * 1. super_admin   : Admin Prov. (PW DMI Prov Kalteng — akses lintas 14 Kab/Kota)
 * 2. admin_kabkota : Admin Kab/Kota (PD DMI — kelola wilayah 1 Kab/Kota)
 * 3. admin_masjid  : Admin Masjid (DKM / Takmir — terisolasi penuh ke rumah_ibadah_id sendiri)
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
            'user_id'           => (int)$user->id,
            'username'          => $user->username,
            'role_slug'         => $user->role_slug,
            'role_nama'         => $user->role_nama,
            'nama_lengkap'      => $user->nama_lengkap,
            'kabupaten_kota_id' => $user->kabupaten_kota_id ? (int)$user->kabupaten_kota_id : NULL,
            'kecamatan_id'      => $user->kecamatan_id ? (int)$user->kecamatan_id : NULL,
            'rumah_ibadah_id'   => $user->rumah_ibadah_id ? (int)$user->rumah_ibadah_id : NULL
        ));

        $scope = $this->get_scope();

        $this->load->model('Rumah_ibadah_model');
        $this->load->model('Pengajuan_model');
        $this->load->model('Pengumuman_model');
        $this->load->model('Konten_model');
        $this->load->model('Feature_model');

        $is_prov = is_prov_admin($user->role_slug);

        $this->view_data['current_user']            = $this->current_user;
        $this->view_data['user_scope']              = $scope;
        $this->view_data['pending_count']           = ($is_prov || $user->role_slug === 'admin_kabkota')
            ? $this->Rumah_ibadah_model->count_pending($scope) : 0;
        $this->view_data['pengajuan_open']          = $this->Pengajuan_model->count_open($scope);
        $this->view_data['pengajuan_baru']          = $this->Pengajuan_model->count_new_for_role($scope);
        $this->view_data['has_pengajuan_templates'] = $this->Pengajuan_model->count_active_templates() > 0;
        $this->view_data['unread_pengumuman']       = $this->Pengumuman_model->unread_count($user);
        $this->view_data['pesan_unread']            = $is_prov
            ? $this->Konten_model->pesan_unread() : 0;
        $compress_role = ($user->role_slug === 'dewaman') ? 'super_admin' : $user->role_slug;
        $this->view_data['upload_compress_aid']     = $this->Feature_model->is_enabled($compress_role, 'upload_compress_aid');
        $this->view_data['admin_mobile_dock_enabled'] = $this->Feature_model->is_enabled($compress_role, 'admin_mobile_dock');
        $this->view_data['active_menu']             = '';
        $this->view_data['page_title']              = 'Panel Admin - PW DMI Prov Kalteng';
        $this->view_data['csrf_name']               = $this->security->get_csrf_token_name();
        $this->view_data['csrf_hash']               = $this->security->get_csrf_hash();
    }

    /**
     * Strict Row-Level Security (RLS) scope enforced on EVERY admin DB query:
     * - dewaman       => seluruh 14 Kab/Kota Kalteng (Master Admin)
     * - super_admin   => seluruh 14 Kab/Kota Kalteng (Admin Prov. PW DMI)
     * - admin_kabkota => terkunci pada kabupaten_kota_id
     * - admin_masjid  => terkunci ketat pada rumah_ibadah_id sendiri
     */
    protected function get_scope()
    {
        $scope = array(
            'role_slug'         => $this->current_user->role_slug,
            'kabupaten_kota_id' => NULL,
            'kecamatan_id'      => NULL,
            'rumah_ibadah_id'   => NULL
        );

        if ($this->current_user->role_slug === 'admin_kabkota') {
            $scope['kabupaten_kota_id'] = (int)$this->current_user->kabupaten_kota_id;
        } elseif ($this->current_user->role_slug === 'admin_masjid') {
            $scope['kabupaten_kota_id'] = $this->current_user->kabupaten_kota_id ? (int)$this->current_user->kabupaten_kota_id : NULL;
            $scope['kecamatan_id']      = $this->current_user->kecamatan_id ? (int)$this->current_user->kecamatan_id : NULL;
            $scope['rumah_ibadah_id']   = (int)$this->current_user->rumah_ibadah_id;
        }

        return $scope;
    }

    protected function require_dewaman()
    {
        if ($this->current_user->role_slug !== 'dewaman') {
            $this->audit('akses_ditolak_dewaman', 'Role ' . $this->current_user->role_slug . ' mencoba mengakses ' . uri_string());
            show_error(
                'Akses Ditolak (403). Halaman ini hanya dapat diakses oleh akun Dewaman (Master Administrator).',
                403,
                'Khusus Dewaman'
            );
            exit;
        }
    }

    protected function require_feature($feature_key)
    {
        if ($this->current_user->role_slug === 'dewaman') {
            return;
        }
        if (!$this->Feature_model->is_enabled($this->current_user->role_slug, $feature_key)) {
            $this->audit('fitur_dinonaktifkan', 'Role ' . $this->current_user->role_slug . ' mencoba membuka fitur nonaktif: ' . $feature_key);
            show_error(
                'Menu atau fitur ini sedang dinonaktifkan untuk peran Anda oleh Dewaman (Master Administrator).',
                403,
                'Fitur Dinonaktifkan'
            );
            exit;
        }
    }

    protected function require_roles($allowed_roles)
    {
        if (!is_array($allowed_roles)) {
            $allowed_roles = array($allowed_roles);
        }
        // Dewaman berada di atas Admin Prov. (super_admin) dan selalu memiliki izin penuh
        if ($this->current_user->role_slug === 'dewaman') {
            return;
        }
        if (!in_array($this->current_user->role_slug, $allowed_roles, TRUE)) {
            $this->audit('akses_ditolak', 'Role ' . $this->current_user->role_slug . ' mencoba mengakses ' . uri_string());
            show_error(
                'Akses Ditolak (403). Peran akun Anda (' . e(role_display_label($this->current_user->role_slug)) . ') tidak memiliki izin untuk mengakses halaman atau tindakan ini.',
                403,
                'Akses Ditolak'
            );
            exit;
        }
    }

    /**
     * Pastikan record rumah_ibadah atau record anak (memiliki rumah_ibadah_id / kabupaten_kota_id)
     * berada dalam ruang lingkup role user saat ini.
     */
    protected function assert_record_in_scope($record, $is_child_record = FALSE)
    {
        if (!$record) {
            show_404();
            exit;
        }
        $scope = $this->get_scope();

        if ($scope['role_slug'] === 'admin_masjid') {
            $target_masjid_id = $is_child_record
                ? (isset($record->rumah_ibadah_id) ? (int)$record->rumah_ibadah_id : 0)
                : (isset($record->id) ? (int)$record->id : 0);

            if ((int)$scope['rumah_ibadah_id'] <= 0 || $target_masjid_id !== (int)$scope['rumah_ibadah_id']) {
                $this->audit('akses_ditolak_masjid', 'Admin Masjid #' . $scope['rumah_ibadah_id'] . ' mencoba mengakses record masjid #' . $target_masjid_id);
                show_error(
                    'Akses Ditolak (403). Akun Admin Masjid hanya diizinkan mengelola data masjid miliknya sendiri.',
                    403,
                    'Akses Terisolasi'
                );
                exit;
            }
            return;
        }

        if ($scope['kabupaten_kota_id'] !== NULL && isset($record->kabupaten_kota_id) && (int)$record->kabupaten_kota_id !== (int)$scope['kabupaten_kota_id']) {
            show_error(
                'Akses Ditolak (403). Data ini berada di luar wilayah Kabupaten/Kota pada akun Anda.',
                403,
                'Wilayah Terkunci'
            );
            exit;
        }
    }

    protected function render_admin($view, $data = array())
    {
        $merged = array_merge($this->view_data, $data);
        $merged['sidebar_items'] = $this->Feature_model->get_sidebar_items($this->current_user->role_slug);
        $html  = $this->load->view('layouts/admin_header', $merged, TRUE);
        $html .= $this->load->view($view, $merged, TRUE);
        $html .= $this->load->view('layouts/admin_footer', $merged, TRUE);
        // Jangan ubah teks di halaman editor Dewaman sendiri agar teks asli tetap terbaca utuh
        if (!isset($merged['active_menu']) || $merged['active_menu'] !== 'fitur_akses') {
            $html = $this->Feature_model->apply_html_phrase_overrides($html, 'admin');
        }
        $this->output->append_output($html);
    }
}
