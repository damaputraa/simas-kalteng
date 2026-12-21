<?php
$role = $current_user->role_slug;
$can_verify = in_array($role, array('super_admin', 'admin_kabkota'), TRUE);

$scope_short = 'Prov. Kalimantan Tengah';
$scope_detail = 'Seluruh 14 Kabupaten/Kota';
if ($role === 'admin_kabkota') {
    $scope_short = $current_user->kabupaten_nama;
    $scope_detail = 'Terkunci tingkat Kab/Kota';
} elseif ($role === 'operator_kua') {
    $scope_short = 'Kec. ' . $current_user->kecamatan_nama;
    $scope_detail = $current_user->kabupaten_nama;
}

// Compute crisp 2-letter user avatar initials
$name_parts = preg_split('/\s+/', trim((string)$current_user->nama_lengkap));
$initials = '';
foreach ($name_parts as $np) {
    $clean = preg_replace('/[^A-Za-z]/', '', $np);
    if ($clean !== '' && strlen($initials) < 2) {
        $initials .= strtoupper($clean[0]);
    }
}
if ($initials === '') { $initials = 'AD'; }

$notif_total = ($can_verify ? (int)$pending_count : 0) + (int)$layanan_open + ($role === 'super_admin' ? (int)$pesan_unread : 0);

// Reusable sidebar menu markup for both desktop sidebar & mobile offcanvas
ob_start();
?>
  <div class="adm-sidebar-scroll">
    <a class="adm-nav-link <?= ($active_menu === 'dashboard') ? 'active' : '' ?>" href="<?= site_url('admin/dashboard') ?>" title="Dashboard">
      <i class="fa-solid fa-house-chimney"></i>
      <span class="adm-nav-label">Dashboard</span>
    </a>

    <div class="adm-nav-group">Data &amp; Layanan</div>
    <a class="adm-nav-link <?= ($active_menu === 'rumah_ibadah') ? 'active' : '' ?>" href="<?= site_url('admin/rumah-ibadah') ?>" title="Masjid &amp; Mushalla">
      <i class="fa-solid fa-mosque"></i>
      <span class="adm-nav-label">Masjid &amp; Mushalla</span>
    </a>
    <a class="adm-nav-link <?= ($active_menu === 'permohonan') ? 'active' : '' ?>" href="<?= site_url('admin/permohonan') ?>" title="Permohonan Layanan">
      <i class="fa-solid fa-inbox"></i>
      <span class="adm-nav-label">Permohonan Layanan</span>
      <?php if (!empty($layanan_open)): ?>
        <span class="adm-nav-badge info"><?= (int)$layanan_open ?></span>
      <?php endif; ?>
    </a>

    <?php if ($can_verify): ?>
      <a class="adm-nav-link <?= ($active_menu === 'verifikasi') ? 'active' : '' ?>" href="<?= site_url('admin/verifikasi') ?>" title="Antrean Verifikasi">
        <i class="fa-solid fa-clipboard-check"></i>
        <span class="adm-nav-label">Verifikasi Data</span>
        <?php if (!empty($pending_count)): ?>
          <span class="adm-nav-badge"><?= (int)$pending_count ?></span>
        <?php endif; ?>
      </a>
      <a class="adm-nav-link <?= ($active_menu === 'laporan') ? 'active' : '' ?>" href="<?= site_url('admin/laporan') ?>" title="Laporan &amp; Export">
        <i class="fa-solid fa-file-export"></i>
        <span class="adm-nav-label">Laporan &amp; Export</span>
      </a>
    <?php endif; ?>

    <?php if ($role === 'super_admin'): ?>
      <div class="adm-nav-group">Master Data</div>
      <a class="adm-nav-link <?= ($active_menu === 'master_wilayah') ? 'active' : '' ?>" href="<?= site_url('admin/master/wilayah') ?>" title="Master Wilayah">
        <i class="fa-solid fa-map-location-dot"></i>
        <span class="adm-nav-label">Wilayah Kalteng</span>
      </a>
      <a class="adm-nav-link <?= ($active_menu === 'master_tipologi') ? 'active' : '' ?>" href="<?= site_url('admin/master/tipologi') ?>" title="Master Tipologi">
        <i class="fa-solid fa-tags"></i>
        <span class="adm-nav-label">Tipologi</span>
      </a>
      <a class="adm-nav-link <?= ($active_menu === 'master_fasilitas') ? 'active' : '' ?>" href="<?= site_url('admin/master/fasilitas') ?>" title="Master Fasilitas">
        <i class="fa-solid fa-list-check"></i>
        <span class="adm-nav-label">Fasilitas</span>
      </a>
      <a class="adm-nav-link <?= ($active_menu === 'master_status_tanah') ? 'active' : '' ?>" href="<?= site_url('admin/master/status-tanah') ?>" title="Status Tanah">
        <i class="fa-solid fa-file-contract"></i>
        <span class="adm-nav-label">Status Tanah</span>
      </a>

      <div class="adm-nav-group">Konten Portal</div>
      <a class="adm-nav-link <?= ($active_menu === 'artikel') ? 'active' : '' ?>" href="<?= site_url('admin/artikel') ?>" title="Info Terkini">
        <i class="fa-solid fa-newspaper"></i>
        <span class="adm-nav-label">Info Terkini</span>
      </a>
      <a class="adm-nav-link <?= ($active_menu === 'pertanyaan') ? 'active' : '' ?>" href="<?= site_url('admin/pertanyaan') ?>" title="Kelola FAQ">
        <i class="fa-solid fa-circle-question"></i>
        <span class="adm-nav-label">Kelola FAQ</span>
      </a>
      <a class="adm-nav-link <?= ($active_menu === 'pesan') ? 'active' : '' ?>" href="<?= site_url('admin/pesan') ?>" title="Pesan Kontak">
        <i class="fa-solid fa-envelope"></i>
        <span class="adm-nav-label">Pesan Kontak</span>
        <?php if (!empty($pesan_unread)): ?>
          <span class="adm-nav-badge"><?= (int)$pesan_unread ?></span>
        <?php endif; ?>
      </a>

      <div class="adm-nav-group">Sistem &amp; Keamanan</div>
      <a class="adm-nav-link <?= ($active_menu === 'users') ? 'active' : '' ?>" href="<?= site_url('admin/users') ?>" title="Manajemen User">
        <i class="fa-solid fa-users-gear"></i>
        <span class="adm-nav-label">Manajemen User</span>
      </a>
      <a class="adm-nav-link <?= ($active_menu === 'audit') ? 'active' : '' ?>" href="<?= site_url('admin/audit') ?>" title="Audit Log">
        <i class="fa-solid fa-shield-halved"></i>
        <span class="adm-nav-label">Audit Log</span>
      </a>
    <?php endif; ?>

    <div class="adm-nav-group">Preferensi</div>
    <a class="adm-nav-link <?= ($active_menu === 'akun') ? 'active' : '' ?>" href="<?= site_url('admin/akun') ?>" title="Keamanan Akun">
      <i class="fa-solid fa-key"></i>
      <span class="adm-nav-label">Keamanan Akun</span>
    </a>
    <a class="adm-nav-link" href="<?= site_url() ?>" target="_blank" title="Buka Portal Publik">
      <i class="fa-solid fa-arrow-up-right-from-square"></i>
      <span class="adm-nav-label">Portal Publik</span>
    </a>
  </div>

  <div class="adm-sidebar-foot">
    <div class="adm-scope-card">
      <span class="adm-scope-dot"></span>
      <div class="min-width-0">
        <div class="fw-bold text-truncate" style="font-size:0.78rem; color:var(--adm-ink);"><?= e($scope_short) ?></div>
        <div class="text-truncate" style="font-size:0.7rem; color:var(--adm-muted);"><?= e($scope_detail) ?></div>
      </div>
    </div>
  </div>
<?php
$sidebar_body = ob_get_clean();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="base-url" content="<?= e(base_url()) ?>">
  <meta name="csrf-name" content="<?= e($csrf_name) ?>">
  <meta name="csrf-hash" content="<?= e($csrf_hash) ?>">
  <title><?= e($page_title) ?> &mdash; SIMAS Kalteng</title>
  <link rel="icon" type="image/png" href="<?= e(logo_pemprov_url()) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
  <link href="<?= e(base_url('assets/css/simas.css')) ?>" rel="stylesheet">
  <link href="<?= e(base_url('assets/css/admin.css')) ?>" rel="stylesheet">
</head>
<body class="adm-body">

<div class="adm-shell">
  <!-- Crisp Desktop Sidebar -->
  <aside class="adm-sidebar adm-sidebar-desktop" aria-label="Navigasi Admin">
    <div class="adm-sidebar-head">
      <a href="<?= site_url('admin/dashboard') ?>" class="d-flex align-items-center gap-2 text-decoration-none min-width-0">
        <span class="adm-brand-logos">
          <img src="<?= e(logo_pemprov_url()) ?>" alt="Logo Pemprov Kalteng">
          <img src="<?= e(logo_dmi_url()) ?>" alt="Logo DMI Kalteng">
        </span>
        <span class="adm-brand-meta">
          <span class="adm-brand-name d-block">SIMAS Kalteng</span>
          <span class="adm-brand-tag d-block">Admin Workspace</span>
        </span>
      </a>
    </div>
    <?= $sidebar_body ?>
  </aside>

  <!-- Mobile & Tablet Offcanvas Sidebar -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="admMobileSidebar" style="width:280px;">
    <div class="adm-sidebar-head justify-content-between">
      <a href="<?= site_url('admin/dashboard') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
        <span class="adm-brand-logos">
          <img src="<?= e(logo_pemprov_url()) ?>" alt="">
          <img src="<?= e(logo_dmi_url()) ?>" alt="">
        </span>
        <span class="adm-brand-meta">
          <span class="adm-brand-name d-block">SIMAS Kalteng</span>
          <span class="adm-brand-tag d-block">Admin Workspace</span>
        </span>
      </a>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">
      <?= $sidebar_body ?>
    </div>
  </div>

  <!-- Main Workspace -->
  <div class="adm-main">
    <!-- Executive Sticky Topbar -->
    <header class="adm-topbar">
      <div class="d-flex align-items-center gap-2 min-width-0">
        <button type="button" class="adm-icon-btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#admMobileSidebar" aria-label="Menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <button type="button" id="btnToggleSidebar" class="adm-icon-btn d-none d-lg-inline-flex" title="Ciutkan / Perluas Sidebar" aria-label="Toggle Sidebar">
          <i class="fa-solid fa-bars-staggered"></i>
        </button>

        <!-- Quick Command Palette Trigger (Ctrl+K) -->
        <button type="button" class="adm-cmd-trigger" data-open-cmd aria-label="Pencarian cepat">
          <i class="fa-solid fa-magnifying-glass"></i>
          <span class="d-none d-md-inline">Cari Masjid, ID, atau menu...</span>
          <span class="adm-kbd d-none d-md-inline">Ctrl K</span>
        </button>
      </div>

      <div class="d-flex align-items-center gap-2">
        <!-- Scope Pill (Visible on md+) -->
        <span class="d-none d-xl-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill border bg-light" style="font-size:0.78rem; color:var(--adm-ink-2);">
          <i class="fa-solid fa-location-dot" style="color:var(--adm-brand);"></i>
          <span><?= e($scope_short) ?></span>
        </span>

        <!-- Quick Add Button -->
        <a href="<?= site_url('admin/rumah-ibadah/tambah') ?>" class="btn btn-adm-primary btn-sm d-none d-sm-inline-flex align-items-center gap-1 px-3 py-2" style="height:36px;">
          <i class="fa-solid fa-plus"></i><span class="d-none d-md-inline">Tambah Data</span>
        </a>

        <!-- Notifications Dropdown -->
        <div class="dropdown">
          <button class="adm-icon-btn" type="button" data-bs-toggle="dropdown" aria-label="Notifikasi">
            <i class="fa-regular fa-bell"></i>
            <?php if ($notif_total > 0): ?><span class="adm-notif-dot"></span><?php endif; ?>
          </button>
          <div class="dropdown-menu dropdown-menu-end shadow-lg border rounded-3 p-0" style="width:300px;">
            <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
              <span class="fw-bold small">Perlu Perhatian</span>
              <span class="badge bg-light text-dark border"><?= $notif_total ?></span>
            </div>
            <div class="p-2 d-grid gap-1 small">
              <?php if ($can_verify): ?>
                <a href="<?= site_url('admin/verifikasi') ?>" class="dropdown-item rounded-2 d-flex justify-content-between align-items-center py-2">
                  <span><i class="fa-solid fa-clipboard-check me-2 text-warning"></i>Antrean Verifikasi</span>
                  <span class="badge bg-warning-subtle text-dark"><?= (int)$pending_count ?></span>
                </a>
              <?php endif; ?>
              <a href="<?= site_url('admin/permohonan') ?>" class="dropdown-item rounded-2 d-flex justify-content-between align-items-center py-2">
                <span><i class="fa-solid fa-inbox me-2 text-info"></i>Permohonan Layanan</span>
                <span class="badge bg-info-subtle text-dark"><?= (int)$layanan_open ?></span>
              </a>
              <?php if ($role === 'super_admin'): ?>
                <a href="<?= site_url('admin/pesan') ?>" class="dropdown-item rounded-2 d-flex justify-content-between align-items-center py-2">
                  <span><i class="fa-solid fa-envelope me-2 text-success"></i>Pesan Kontak Baru</span>
                  <span class="badge bg-success-subtle text-success"><?= (int)$pesan_unread ?></span>
                </a>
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
              <span class="d-block text-muted mt-1" style="font-size:0.68rem;"><?= e($role === 'super_admin' ? 'Super Admin' : ($role === 'admin_kabkota' ? 'Admin Kab/Kota' : 'Operator KUA')) ?></span>
            </span>
            <i class="fa-solid fa-chevron-down text-muted d-none d-md-inline" style="font-size:0.68rem;"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-lg border rounded-3 p-1 small" style="min-width:230px;">
            <li class="px-3 py-2 border-bottom mb-1">
              <div class="fw-bold text-dark"><?= e($current_user->nama_lengkap) ?></div>
              <div class="text-muted" style="font-size:0.74rem;"><?= e($current_user->role_nama) ?></div>
            </li>
            <li><a class="dropdown-item rounded-2 py-2" href="<?= site_url('admin/akun') ?>"><i class="fa-solid fa-key fa-fw me-2 text-muted"></i>Keamanan &amp; Password</a></li>
            <li><a class="dropdown-item rounded-2 py-2" href="<?= site_url() ?>" target="_blank"><i class="fa-solid fa-globe fa-fw me-2 text-muted"></i>Lihat Portal Publik</a></li>
            <li><hr class="dropdown-divider my-1"></li>
            <li><a class="dropdown-item rounded-2 py-2 text-danger" href="<?= site_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket fa-fw me-2"></i>Keluar</a></li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Floating Toast Stack for Flash Messages -->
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
