<?php
$role       = $current_user->role_slug;
$is_dewaman = ($role === 'dewaman');
$is_super   = in_array($role, array('super_admin', 'dewaman'), TRUE);
$is_kab     = ($role === 'admin_kabkota');
$is_masjid  = ($role === 'admin_masjid');

$scope_short  = 'PW DMI Prov Kalteng';
$scope_detail = $is_dewaman ? 'Dewaman (Master Admin)' : 'Admin Prov. (PW DMI)';
if ($is_kab) {
    $scope_short  = 'PD DMI ' . $current_user->kabupaten_nama;
    $scope_detail = 'Admin Kab/Kota (PD DMI)';
} elseif ($is_masjid) {
    $scope_short  = !empty($current_user->masjid_nama) ? $current_user->masjid_nama : 'Masjid Binaan';
    $scope_detail = 'Admin Masjid (DKM / Takmir)';
}

$name_parts = preg_split('/\s+/', trim((string)$current_user->nama_lengkap));
$initials = '';
foreach ($name_parts as $np) {
    $clean = preg_replace('/[^A-Za-z]/', '', $np);
    if ($clean !== '' && strlen($initials) < 2) $initials .= strtoupper($clean[0]);
}
if ($initials === '') $initials = 'DM';

$role_short_label = role_display_label($role);
$notif_total = $is_super
    ? ((int)$pending_count + (int)$pengajuan_open + (int)$pesan_unread)
    : ($is_kab
        ? ((int)$unread_pengumuman + (int)$pengajuan_baru)
        : (int)$unread_pengumuman);

$can = function ($key) use ($role) {
    return feature_enabled($key, $role);
};

$render_sidebar_badge = function ($badge_key) use ($unread_pengumuman, $pending_count, $pengajuan_open, $pengajuan_baru, $pesan_unread, $can) {
    if ($badge_key === 'master_badge') {
        return '<span class="adm-nav-badge" style="background:#0f172a;color:#fbbf24;border-color:#0f172a;">Master</span>';
    }
    if ($badge_key === 'unread_pengumuman' && !empty($unread_pengumuman)) {
        return '<span class="adm-nav-badge">' . (int)$unread_pengumuman . '</span>';
    }
    if ($badge_key === 'pending_verif' && !empty($pending_count) && $can('verifikasi')) {
        return '<span class="adm-nav-badge" title="' . (int)$pending_count . ' menunggu verifikasi">' . (int)$pending_count . '</span>';
    }
    if ($badge_key === 'pending_count' && !empty($pending_count)) {
        return '<span class="adm-nav-badge" title="' . (int)$pending_count . ' menunggu verifikasi">' . (int)$pending_count . '</span>';
    }
    if ($badge_key === 'pengajuan_open' && !empty($pengajuan_open)) {
        return '<span class="adm-nav-badge info">' . (int)$pengajuan_open . '</span>';
    }
    if ($badge_key === 'pengajuan_kab') {
        if (!empty($pengajuan_baru)) {
            return '<span class="adm-nav-badge danger" title="' . (int)$pengajuan_baru . ' pengajuan baru masuk">' . (int)$pengajuan_baru . '</span>';
        }
        if (!empty($pengajuan_open)) {
            return '<span class="adm-nav-badge info">' . (int)$pengajuan_open . '</span>';
        }
    }
    if ($badge_key === 'pesan_unread' && !empty($pesan_unread)) {
        return '<span class="adm-nav-badge">' . (int)$pesan_unread . '</span>';
    }
    return '';
};

$nav_items = isset($sidebar_items) && is_array($sidebar_items)
    ? $sidebar_items
    : $this->Feature_model->get_sidebar_items($role);

ob_start();
?>
  <div class="adm-sidebar-scroll">
    <?php
    $last_group = '';
    foreach ($nav_items as $ni):
        if (!empty($ni['feature']) && !$can($ni['feature'])) {
            continue;
        }
        if (!empty($ni['require_templates']) && empty($has_pengajuan_templates)) {
            continue;
        }
        $grp = isset($ni['group']) ? (string)$ni['group'] : '';
        if ($grp !== '' && $grp !== 'Utama' && $grp !== $last_group):
            $last_group = $grp;
    ?>
      <div class="adm-nav-group"><?= e($grp) ?></div>
    <?php endif;
        $is_act = !empty($ni['active']) && in_array($active_menu, $ni['active'], TRUE);
        $href   = ($ni['url'] === '') ? site_url() : site_url($ni['url']);
        $target = !empty($ni['target']) ? ' target="' . e($ni['target']) . '"' : '';
        $badge_html = !empty($ni['badge']) ? $render_sidebar_badge($ni['badge']) : '';
    ?>
      <a class="adm-nav-link <?= $is_act ? 'active' : '' ?>" href="<?= e($href) ?>"<?= $target ?> title="<?= e($ni['label']) ?>">
        <i class="<?= e($ni['icon']) ?>"></i>
        <span class="adm-nav-label"><?= e($ni['label']) ?></span>
        <?= $badge_html ?>
      </a>
    <?php endforeach; ?>
  </div>
<?php
$sidebar_body = ob_get_clean();
$css_simas_ver = @filemtime(FCPATH . 'assets/css/simas.css') ?: '20261227';
$css_admin_ver = @filemtime(FCPATH . 'assets/css/admin.css') ?: '20261227';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="base-url" content="<?= e(base_url()) ?>">
  <meta name="csrf-name" content="<?= e($csrf_name) ?>">
  <meta name="csrf-hash" content="<?= e($csrf_hash) ?>">
  <meta name="upload-compress-aid" content="<?= !empty($upload_compress_aid) ? '1' : '0' ?>">
  <title><?= e($page_title) ?> &mdash; PW DMI Prov Kalteng</title>
  <link rel="icon" type="image/png" href="<?= e(logo_dmi_url()) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
  <link href="<?= e(base_url('assets/css/simas.css')) ?>?v=<?= e($css_simas_ver) ?>" rel="stylesheet">
  <link href="<?= e(base_url('assets/css/admin.css')) ?>?v=<?= e($css_admin_ver) ?>" rel="stylesheet">
</head>
<body class="adm-body<?= !empty($admin_mobile_dock_enabled) ? ' has-adm-ig-dock' : '' ?>">

<div class="adm-shell">
  <!-- Crisp Desktop Sidebar -->
  <aside class="adm-sidebar adm-sidebar-desktop" data-sidebar-role="<?= e($role) ?>" aria-label="Navigasi Admin">
    <div class="adm-sidebar-head">
      <a href="<?= site_url('admin/dashboard') ?>" class="d-flex align-items-center gap-2 text-decoration-none min-w-0">
        <span class="adm-brand-logos">
          <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Prov Kalteng" style="height:36px;width:36px;">
        </span>
        <span class="adm-brand-meta">
          <span class="adm-brand-name d-block">PW DMI Kalteng</span>
          <span class="adm-brand-tag d-block"><?= e($role_short_label) ?></span>
        </span>
      </a>
    </div>
    <?= $sidebar_body ?>
  </aside>
  <script>
    (function () {
      try {
        var aside = document.querySelector('.adm-sidebar-desktop');
        var r = aside ? (aside.getAttribute('data-sidebar-role') || 'default') : 'default';
        var saved = sessionStorage.getItem('dmi_adm_sidebar_scroll_' + r);
        if (saved !== null) {
          var el = document.querySelector('.adm-sidebar-desktop .adm-sidebar-scroll');
          if (el) el.scrollTop = parseInt(saved, 10) || 0;
        }
      } catch (e) {}
    })();
  </script>

  <!-- Mobile & Tablet Offcanvas Sidebar -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="admMobileSidebar" style="width:280px;">
    <div class="adm-sidebar-head justify-content-between">
      <a href="<?= site_url('admin/dashboard') ?>" class="d-flex align-items-center gap-2 text-decoration-none min-w-0">
        <span class="adm-brand-logos">
          <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Prov Kalteng" style="height:34px;width:34px;">
        </span>
        <span class="adm-brand-meta">
          <span class="adm-brand-name d-block">PW DMI Kalteng</span>
          <span class="adm-brand-tag d-block"><?= e($role_short_label) ?></span>
        </span>
      </a>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height:0;">
      <?= $sidebar_body ?>
    </div>
  </div>

  <!-- Main Workspace -->
  <div class="adm-main">
    <header class="adm-topbar">
      <div class="d-flex align-items-center gap-2 min-w-0">
        <button type="button" class="adm-icon-btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#admMobileSidebar" aria-label="Menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <button type="button" id="btnToggleSidebar" class="adm-icon-btn d-none d-lg-inline-flex" title="Ciutkan / Perluas Sidebar" aria-label="Toggle Sidebar">
          <i class="fa-solid fa-bars-staggered"></i>
        </button>

        <?php if ($active_menu !== 'dashboard'): ?>
          <button type="button" id="btnAdmBackNav" class="btn btn-adm-ghost btn-sm px-2 px-sm-3" data-fallback="<?= site_url('admin/dashboard') ?>" title="Kembali ke halaman sebelumnya" style="height:38px;">
            <i class="fa-solid fa-arrow-left"></i><span class="d-none d-sm-inline">Kembali</span>
          </button>
        <?php endif; ?>

        <button type="button" class="adm-cmd-trigger" data-open-cmd aria-label="Pencarian cepat">
          <i class="fa-solid fa-magnifying-glass"></i>
          <span class="d-none d-md-inline">Cari menu atau data...</span>
          <span class="adm-kbd d-none d-md-inline">Ctrl K</span>
        </button>
      </div>

      <div class="d-flex align-items-center gap-2 flex-shrink-0">
        <span class="adm-scope-pill d-none d-xl-inline-flex">
          <i class="fa-solid fa-location-dot" style="color:var(--adm-brand);"></i>
          <span class="text-truncate" style="max-width:210px;"><?= e($scope_short) ?></span>
        </span>

        <!-- Notifications Dropdown -->
        <div class="dropdown">
          <button class="adm-icon-btn" type="button" data-bs-toggle="dropdown" aria-label="Notifikasi">
            <i class="fa-regular fa-bell"></i>
            <?php if ($notif_total > 0): ?><span class="adm-notif-dot"></span><?php endif; ?>
          </button>
          <div class="dropdown-menu dropdown-menu-end shadow-lg border rounded-3 p-0" style="width:310px;">
            <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
              <span class="fw-bold small">Notifikasi</span>
              <span class="badge bg-light text-dark border"><?= $notif_total ?></span>
            </div>
            <div class="p-2 d-grid gap-1 small">
              <?php if ($can('pengumuman')): ?>
                <a href="<?= site_url('admin/pengumuman') ?>" class="dropdown-item rounded-2 d-flex justify-content-between align-items-center py-2">
                  <span><i class="fa-solid fa-bullhorn me-2 text-primary"></i>Pengumuman Belum Dibaca</span>
                  <span class="badge bg-primary-subtle text-primary"><?= (int)$unread_pengumuman ?></span>
                </a>
              <?php endif; ?>
              <?php if ($is_kab && $can('pengajuan')): ?>
                <a href="<?= site_url('admin/pengajuan?tahap=kabkota') ?>" class="dropdown-item rounded-2 d-flex justify-content-between align-items-center py-2">
                  <span><i class="fa-solid fa-inbox me-2 text-danger"></i>Pengajuan Baru Masuk</span>
                  <span class="badge <?= !empty($pengajuan_baru) ? 'bg-danger text-white' : 'bg-light text-muted' ?>"><?= (int)$pengajuan_baru ?></span>
                </a>
              <?php endif; ?>
              <?php if ($is_super): ?>
                <?php if ($can('pengajuan')): ?>
                  <a href="<?= site_url('admin/pengajuan') ?>" class="dropdown-item rounded-2 d-flex justify-content-between align-items-center py-2">
                    <span><i class="fa-solid fa-inbox me-2 text-info"></i>Pengajuan Masuk Provinsi</span>
                    <span class="badge bg-info-subtle text-dark"><?= (int)$pengajuan_open ?></span>
                  </a>
                <?php endif; ?>
                <?php if ($can('verifikasi')): ?>
                  <a href="<?= site_url('admin/rumah-ibadah#secVerifikasi') ?>" class="dropdown-item rounded-2 d-flex justify-content-between align-items-center py-2">
                    <span><i class="fa-solid fa-clipboard-check me-2 text-warning"></i>Verifikasi Profil</span>
                    <span class="badge bg-warning-subtle text-dark"><?= (int)$pending_count ?></span>
                  </a>
                <?php endif; ?>
                <?php if ($can('pesan')): ?>
                  <a href="<?= site_url('admin/pesan') ?>" class="dropdown-item rounded-2 d-flex justify-content-between align-items-center py-2">
                    <span><i class="fa-solid fa-envelope me-2 text-success"></i>Pesan Kontak</span>
                    <span class="badge bg-success-subtle text-success"><?= (int)$pesan_unread ?></span>
                  </a>
                <?php endif; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- User Account Dropdown -->
        <div class="dropdown">
          <button class="adm-user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="adm-avatar"><?= e($initials) ?></span>
            <span class="d-none d-md-block text-start lh-1 pe-1">
              <span class="d-block fw-semibold" style="font-size:0.8rem;"><?= e($current_user->nama_lengkap) ?></span>
              <span class="d-block text-muted mt-1" style="font-size:0.68rem;"><?= e($role_short_label) ?></span>
            </span>
            <i class="fa-solid fa-chevron-down text-muted d-none d-md-inline" style="font-size:0.68rem;"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-lg border rounded-3 p-1 small" style="min-width:235px;">
            <li class="px-3 py-2 border-bottom mb-1">
              <div class="fw-bold text-dark"><?= e($current_user->nama_lengkap) ?></div>
              <div class="text-muted" style="font-size:0.74rem;"><?= e($role_short_label) ?></div>
            </li>
            <?php if ($is_dewaman): ?>
              <li><a class="dropdown-item rounded-2 py-2" href="<?= site_url('admin/fitur-akses') ?>"><i class="fa-solid fa-sliders fa-fw me-2 text-warning"></i>Kontrol Menu &amp; Fitur</a></li>
            <?php endif; ?>
            <li><a class="dropdown-item rounded-2 py-2" href="<?= site_url('admin/akun') ?>"><i class="fa-solid fa-key fa-fw me-2 text-muted"></i>Keamanan &amp; Password</a></li>
            <li><a class="dropdown-item rounded-2 py-2" href="<?= site_url() ?>" target="_blank"><i class="fa-solid fa-globe fa-fw me-2 text-muted"></i>Lihat Portal Publik</a></li>
            <li><hr class="dropdown-divider my-1"></li>
            <li><a class="dropdown-item rounded-2 py-2 text-danger" href="<?= site_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket fa-fw me-2"></i>Keluar</a></li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Floating Toast Stack -->
    <div class="adm-toast-stack" aria-live="polite" aria-atomic="true">
      <?php if ($this->session->flashdata('success')): ?>
        <div class="toast adm-toast-auto align-items-center border-0 shadow-lg rounded-3" role="status" style="background:#0f172a; color:#fff;">
          <div class="d-flex">
            <div class="toast-body small d-flex align-items-center gap-2">
              <i class="fa-solid fa-circle-check text-success fs-6"></i>
              <span><?= e($this->session->flashdata('success')) ?></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
          </div>
        </div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('error')): ?>
        <div class="toast adm-toast-auto align-items-center border-0 shadow-lg rounded-3 text-bg-danger" role="alert">
          <div class="d-flex">
            <div class="toast-body small d-flex align-items-center gap-2">
              <i class="fa-solid fa-circle-exclamation fs-6"></i>
              <span><?= e($this->session->flashdata('error')) ?></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <main class="adm-content">
