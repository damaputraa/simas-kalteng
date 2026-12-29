<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('dmi_identity')) {
    function dmi_identity($key = NULL)
    {
        $info = array(
            'name'        => 'PW DMI Prov Kalteng',
            'full_name'   => 'Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah',
            'tagline'     => 'Memakmurkan dan Dimakmurkan Masjid di Bumi Tambun Bungai',
            'address'     => 'Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya, Kalimantan Tengah 73111',
            'short_addr'  => 'Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya',
            'phone'       => '0536 123456',
            'email'       => 'kalteng@dmikalteng.com',
            'city'        => 'Palangka Raya, Kalimantan Tengah'
        );
        if ($key === NULL) return $info;
        return isset($info[$key]) ? $info[$key] : '';
    }
}

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('format_nama_gelar')) {
    /**
     * Pastikan nama lengkap beserta gelar tersambung rapi dalam satu baris
     * tanpa jeda baris / spasi ganda yang memisahkan gelar.
     */
    function format_nama_gelar($nama)
    {
        $clean = trim((string)$nama);
        if ($clean === '') {
            return '';
        }
        $clean = preg_replace('/[\r\n\t]+/u', ' ', $clean);
        $clean = preg_replace('/\s{2,}/u', ' ', $clean);
        $clean = preg_replace('/\s+,/u', ',', $clean);
        return trim($clean);
    }
}

if (!function_exists('format_angka')) {
    function format_angka($number, $decimals = 0)
    {
        if ($number === NULL || $number === '') {
            return '0';
        }
        return number_format((float)$number, (int)$decimals, ',', '.');
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah($number)
    {
        return 'Rp ' . number_format((float)$number, 0, ',', '.');
    }
}

if (!function_exists('format_tanggal_indo')) {
    function format_tanggal_indo($datetime, $with_time = FALSE)
    {
        if (empty($datetime)) {
            return '-';
        }
        $ts = strtotime($datetime);
        if (!$ts) {
            return e($datetime);
        }
        $bulan = array(
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        );
        $d = date('j', $ts);
        $m = $bulan[(int)date('n', $ts)];
        $y = date('Y', $ts);
        $res = $d . ' ' . $m . ' ' . $y;
        if ($with_time) {
            $res .= ' ' . date('H:i', $ts) . ' WIB';
        }
        return $res;
    }
}

if (!function_exists('mask_nik')) {
    function mask_nik($nik)
    {
        $s = preg_replace('/\D+/', '', (string)$nik);
        if ($s === '') return '-';
        if (strlen($s) <= 8) return str_repeat('*', strlen($s));
        return substr($s, 0, 4) . str_repeat('*', strlen($s) - 8) . substr($s, -4);
    }
}

if (!function_exists('mask_phone')) {
    function mask_phone($hp)
    {
        $s = trim((string)$hp);
        if ($s === '') return '-';
        if (strlen($s) <= 6) return str_repeat('*', strlen($s));
        return substr($s, 0, 4) . '****' . substr($s, -3);
    }
}

if (!function_exists('youtube_id')) {
    function youtube_id($url)
    {
        $url = trim((string)$url);
        if ($url === '') return '';
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return $url;
        }
        $patterns = array(
            '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/watch\?.*v=([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/live\/([a-zA-Z0-9_-]{11})/'
        );
        foreach ($patterns as $p) {
            if (preg_match($p, $url, $m)) {
                return $m[1];
            }
        }
        return '';
    }
}

if (!function_exists('youtube_thumb')) {
    function youtube_thumb($url_or_id, $custom_path = NULL)
    {
        if (!empty($custom_path)) {
            $clean = ltrim(str_replace('\\', '/', $custom_path), '/');
            if (is_file(FCPATH . $clean)) {
                return base_url($clean);
            }
        }
        $id = youtube_id($url_or_id);
        if ($id !== '') {
            return 'https://img.youtube.com/vi/' . $id . '/hqdefault.jpg';
        }
        return base_url('assets/img/no-photo-mosque.svg');
    }
}

if (!function_exists('artikel_asal_label')) {
    /**
     * Label asal artikel (nama Masjid/Mushalla atau PD DMI Kab/Kota atau PW DMI Prov Kalteng)
     */
    function artikel_asal_label($a)
    {
        if (!is_object($a)) return 'PW DMI Prov Kalteng';
        if (!empty($a->masjid_nama)) {
            $kab = !empty($a->masjid_kab_nama) ? $a->masjid_kab_nama : (!empty($a->kabupaten_nama) ? $a->kabupaten_nama : '');
            return $a->masjid_nama . ($kab !== '' ? ' (' . $kab . ')' : '');
        }
        if (!empty($a->author_kab_nama)) {
            return 'PD DMI ' . $a->author_kab_nama;
        }
        return 'PW DMI Prov Kalteng';
    }
}

if (!function_exists('badge_verifikasi')) {
    function badge_verifikasi($status)
    {
        switch ($status) {
            case 'disetujui':
                return '<span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-circle-check me-1"></i>Terverifikasi</span>';
            case 'ditolak':
                return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="fa-solid fa-circle-xmark me-1"></i>Ditolak</span>';
            default:
                return '<span class="badge bg-warning-subtle text-dark border border-warning-subtle"><i class="fa-solid fa-clock me-1"></i>Menunggu Verifikasi</span>';
        }
    }
}

if (!function_exists('badge_kondisi')) {
    function badge_kondisi($kondisi)
    {
        switch ($kondisi) {
            case 'Rusak Berat':
                return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Rusak Berat</span>';
            case 'Renovasi Ringan':
                return '<span class="badge bg-warning-subtle text-dark border border-warning-subtle">Renovasi Ringan</span>';
            default:
                return '<span class="badge bg-success-subtle text-success border border-success-subtle">Layak</span>';
        }
    }
}

if (!function_exists('badge_tipologi')) {
    function badge_tipologi($nama, $color = 'success')
    {
        $map = array(
            'success'   => 'badge-simas-emerald',
            'emerald'   => 'badge-simas-emerald',
            'primary'   => 'badge-simas-dark',
            'info'      => 'badge-simas-teal',
            'warning'   => 'badge-simas-gold',
            'gold'      => 'badge-simas-gold',
            'secondary' => 'badge-simas-slate',
            'dark'      => 'badge-simas-dark'
        );
        $cls = isset($map[$color]) ? $map[$color] : 'badge-simas-emerald';
        return '<span class="badge ' . $cls . '">' . e($nama) . '</span>';
    }
}

if (!function_exists('badge_pengajuan')) {
    function badge_pengajuan($status)
    {
        $map = array(
            'diajukan'            => array('bg-info-subtle text-info-emphasis border-info-subtle', 'fa-paper-plane', 'Baru • Menunggu Kab/Kota'),
            'verifikasi_kabkota'  => array('bg-warning-subtle text-warning-emphasis border-warning-subtle', 'fa-magnifying-glass', 'Diperiksa Kab/Kota'),
            'revisi_kabkota'      => array('bg-warning text-dark border-warning', 'fa-rotate-left', 'Revisi Diminta Kab/Kota'),
            'diteruskan_provinsi' => array('badge-simas-emerald', 'fa-share-from-square', 'Masuk Provinsi'),
            'verifikasi'          => array('bg-warning-subtle text-warning-emphasis border-warning-subtle', 'fa-clipboard-check', 'Verifikasi Provinsi'),
            'revisi_provinsi'     => array('bg-warning text-dark border-warning', 'fa-pen-to-square', 'Revisi Diminta Provinsi'),
            'disetujui'           => array('bg-primary-subtle text-primary border-primary-subtle', 'fa-thumbs-up', 'Disetujui Provinsi'),
            'dicairkan'           => array('bg-success-subtle text-success border-success-subtle', 'fa-money-bill-transfer', 'Dicairkan / Menunggu LPJ'),
            'selesai'             => array('bg-success text-white border-success', 'fa-circle-check', 'Selesai'),
            'ditolak_kabkota'     => array('bg-danger-subtle text-danger border-danger-subtle', 'fa-circle-xmark', 'Ditolak Kab/Kota'),
            'ditolak'             => array('bg-danger-subtle text-danger border-danger-subtle', 'fa-circle-xmark', 'Ditolak Provinsi')
        );
        $m = isset($map[$status]) ? $map[$status] : $map['diajukan'];
        return '<span class="badge border ' . $m[0] . '"><i class="fa-solid ' . $m[1] . ' me-1"></i>' . $m[2] . '</span>';
    }
}

if (!function_exists('kegiatan_status_info')) {
    /**
     * Tentukan status waktu kegiatan: selesai, sedang berlangsung, atau akan datang.
     */
    function kegiatan_status_info($tanggal, $waktu = '')
    {
        $today = date('Y-m-d');
        $tgl   = trim((string)$tanggal);

        if ($tgl === '' || $tgl < $today) {
            return array(
                'code'  => 'selesai',
                'label' => 'Sudah Dilaksanakan',
                'badge' => '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle"><i class="fa-solid fa-circle-check me-1"></i>Sudah Dilaksanakan</span>'
            );
        }

        if ($tgl > $today) {
            return array(
                'code'  => 'akan_datang',
                'label' => 'Akan Datang',
                'badge' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="fa-regular fa-clock me-1"></i>Akan Datang</span>'
            );
        }

        // Tanggal == hari ini: coba cek rentang jam pada kolom waktu (misal "11:45 - 12:45 WIB")
        $now_min = ((int)date('H')) * 60 + (int)date('i');
        if (preg_match_all('/(\d{1,2})[:.](\d{2})/', (string)$waktu, $m) && !empty($m[0])) {
            $start_min = ((int)$m[1][0]) * 60 + (int)$m[2][0];
            $end_min   = isset($m[1][1]) ? (((int)$m[1][1]) * 60 + (int)$m[2][1]) : ($start_min + 120);
            if ($now_min < $start_min) {
                return array(
                    'code'  => 'akan_datang',
                    'label' => 'Akan Datang (Hari Ini)',
                    'badge' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle"><i class="fa-regular fa-clock me-1"></i>Akan Datang (Hari Ini)</span>'
                );
            }
            if ($now_min > $end_min) {
                return array(
                    'code'  => 'selesai',
                    'label' => 'Sudah Dilaksanakan',
                    'badge' => '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle"><i class="fa-solid fa-circle-check me-1"></i>Sudah Dilaksanakan</span>'
                );
            }
        }

        return array(
            'code'  => 'berlangsung',
            'label' => 'Sedang Berlangsung',
            'badge' => '<span class="badge bg-success text-white"><i class="fa-solid fa-circle-dot me-1"></i>Sedang Berlangsung</span>'
        );
    }
}

if (!function_exists('is_dewaman')) {
    function is_dewaman()
    {
        return current_role() === 'dewaman';
    }
}

if (!function_exists('is_prov_admin')) {
    function is_prov_admin($role_slug = NULL)
    {
        $r = ($role_slug !== NULL) ? $role_slug : current_role();
        return in_array($r, array('super_admin', 'dewaman'), TRUE);
    }
}

if (!function_exists('role_display_label')) {
    function role_display_label($role_slug)
    {
        switch ($role_slug) {
            case 'dewaman':
                return 'Dewaman (Master Admin)';
            case 'super_admin':
                return 'Admin Prov. (PW DMI)';
            case 'admin_kabkota':
                return 'Admin Kab/Kota (PD DMI)';
            case 'admin_masjid':
                return 'Admin Masjid (DKM)';
            default:
                return ucfirst(str_replace('_', ' ', (string)$role_slug));
        }
    }
}

if (!function_exists('feature_enabled')) {
    function feature_enabled($feature_key, $role_slug = NULL)
    {
        $CI =& get_instance();
        $r = ($role_slug !== NULL) ? $role_slug : current_role();
        if ($r === 'dewaman') {
            return TRUE;
        }
        if (!isset($CI->Feature_model)) {
            $CI->load->model('Feature_model');
        }
        return $CI->Feature_model->is_enabled($r, $feature_key);
    }
}

if (!function_exists('card_enabled')) {
    function card_enabled($card_key, $role_slug = NULL)
    {
        $CI =& get_instance();
        $r = ($role_slug !== NULL) ? $role_slug : current_role();
        if (empty($r)) {
            $r = 'public';
        }
        if (!isset($CI->Feature_model)) {
            $CI->load->model('Feature_model');
        }
        return $CI->Feature_model->is_card_enabled($r, $card_key);
    }
}

if (!function_exists('ui_text')) {
    function ui_text($key, $default = '')
    {
        $CI =& get_instance();
        if (!isset($CI->Feature_model)) {
            $CI->load->model('Feature_model');
        }
        return $CI->Feature_model->get_ui_text($key, $default);
    }
}

if (!function_exists('badge_prioritas')) {
    function badge_prioritas($prioritas)
    {
        switch ($prioritas) {
            case 'darurat':
                return '<span class="badge bg-danger text-white"><i class="fa-solid fa-triangle-exclamation me-1"></i>Darurat</span>';
            case 'penting':
                return '<span class="badge bg-warning text-dark"><i class="fa-solid fa-star me-1"></i>Penting</span>';
            default:
                return '<span class="badge bg-secondary-subtle text-secondary border">Informasi</span>';
        }
    }
}

if (!function_exists('foto_url')) {
    function foto_url($path)
    {
        if (!empty($path)) {
            $clean = ltrim(str_replace('\\', '/', $path), '/');
            if (is_file(FCPATH . $clean)) {
                return base_url($clean);
            }
        }
        return base_url('assets/img/no-photo-mosque.svg');
    }
}

if (!function_exists('avatar_sdm_url')) {
    function avatar_sdm_url($path)
    {
        if (!empty($path)) {
            $clean = ltrim(str_replace('\\', '/', $path), '/');
            if (is_file(FCPATH . $clean)) {
                return base_url($clean);
            }
        }
        return '';
    }
}

if (!function_exists('logo_dmi_url')) {
    function logo_dmi_url()
    {
        return base_url('assets/img/logo-dmi-kalteng.png');
    }
}

if (!function_exists('masjid_public_url')) {
    function masjid_public_url($row)
    {
        if (is_object($row) && !empty($row->slug)) {
            return site_url('masjid/' . $row->slug);
        }
        if (is_array($row) && !empty($row['slug'])) {
            return site_url('masjid/' . $row['slug']);
        }
        $id = is_object($row) ? (int)$row->id : (int)$row;
        return site_url('profil/detail/' . $id);
    }
}

if (!function_exists('image_to_base64')) {
    function image_to_base64($relative_path)
    {
        $clean = ltrim(str_replace('\\', '/', (string)$relative_path), '/');
        $full = FCPATH . $clean;
        if (!is_file($full)) {
            return '';
        }
        $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
        $mime_map = array(
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            'svg'  => 'image/svg+xml'
        );
        $mime = isset($mime_map[$ext]) ? $mime_map[$ext] : 'application/octet-stream';
        $data = file_get_contents($full);
        return 'data:' . $mime . ';base64,' . base64_encode($data);
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field()
    {
        $CI =& get_instance();
        return '<input type="hidden" name="' . e($CI->security->get_csrf_token_name()) . '" value="' . e($CI->security->get_csrf_hash()) . '">';
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in()
    {
        $CI =& get_instance();
        return (bool)$CI->session->userdata('user_id');
    }
}

if (!function_exists('current_role')) {
    function current_role()
    {
        $CI =& get_instance();
        return $CI->session->userdata('role_slug');
    }
}

if (!function_exists('has_role')) {
    function has_role($roles)
    {
        $role = current_role();
        if (empty($role)) {
            return FALSE;
        }
        if (is_array($roles)) {
            return in_array($role, $roles, TRUE);
        }
        return $role === $roles;
    }
}

if (!function_exists('is_https')) {
    function is_https()
    {
        $trust_proxy = function_exists('simas_env_bool') ? simas_env_bool('TRUST_PROXY_HEADERS', FALSE) : FALSE;
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
            || ($trust_proxy && !empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
    }
}

if (!function_exists('client_ip')) {
    function client_ip()
    {
        $CI =& get_instance();
        return $CI->input->ip_address();
    }
}

if (!function_exists('audit_log')) {
    function audit_log($aksi, $detail = NULL, $username = NULL)
    {
        $CI =& get_instance();
        $uid = (int)$CI->session->userdata('user_id');
        $CI->db->insert('audit_log', array(
            'user_id'    => $uid > 0 ? $uid : NULL,
            'username'   => $username !== NULL ? mb_substr($username, 0, 120) : $CI->session->userdata('username'),
            'aksi'       => mb_substr((string)$aksi, 0, 60),
            'detail'     => $detail !== NULL ? mb_substr((string)$detail, 0, 500) : NULL,
            'ip'         => client_ip(),
            'user_agent' => mb_substr((string)$CI->input->user_agent(), 0, 255)
        ));
    }
}

if (!function_exists('form_guard_field')) {
    function form_guard_field($name)
    {
        $CI =& get_instance();
        $CI->session->set_userdata('fg_' . $name, time());
        return '<div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">'
            . '<label>Jangan diisi<input type="text" name="website_url" value="" tabindex="-1" autocomplete="off"></label></div>';
    }
}

if (!function_exists('generate_tiket')) {
    function generate_tiket()
    {
        return 'DMI-' . strtoupper(bin2hex(random_bytes(4)));
    }
}

if (!function_exists('slugify')) {
    function slugify($text)
    {
        $text = strtolower(trim((string)$text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-') ?: 'item';
    }
}

if (!function_exists('strong_password_error')) {
    function strong_password_error($pw)
    {
        if (strlen($pw) < 8) return 'Password minimal 8 karakter.';
        if (!preg_match('/[A-Z]/', $pw) || !preg_match('/[a-z]/', $pw) || !preg_match('/[0-9]/', $pw)) {
            return 'Password harus mengandung huruf besar, huruf kecil, dan angka.';
        }
        return NULL;
    }
}
