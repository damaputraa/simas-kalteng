<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="base-url" content="<?= e(base_url()) ?>">
  <meta name="csrf-name" content="<?= e($csrf_name) ?>">
  <meta name="csrf-hash" content="<?= e($csrf_hash) ?>">
  <meta name="upload-compress-aid" content="<?= !empty($upload_compress_aid) ? '1' : '0' ?>">
  <title><?= e($page_title) ?></title>
  <link rel="icon" type="image/png" href="<?= e(logo_dmi_url()) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
  <link href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" rel="stylesheet">
  <link href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" rel="stylesheet">
  <link href="<?= e(base_url('assets/css/simas.css')) ?>?v=<?= e(@filemtime(FCPATH . 'assets/css/simas.css') ?: '20261223') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100<?= !empty($public_mobile_dock_enabled) ? ' has-simas-ig-dock' : '' ?>">

<!-- Sticky Header PW DMI Prov Kalteng -->
<header class="simas-header">
  <div class="container-xxl px-3 px-lg-4">
    <div class="simas-nav-inner d-flex align-items-center justify-content-between gap-3">
      <!-- Brand: Single Circular DMI Logo + PW DMI Prov Kalteng -->
      <a href="<?= site_url() ?>" class="simas-brand-link d-flex align-items-center gap-2 text-decoration-none">
        <span class="simas-brand-bar" aria-hidden="true"></span>
        <span class="simas-brand-logos">
          <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Prov Kalteng" title="PW DMI Prov Kalteng" style="background:#fff; border-radius:50%; padding:2px;">
        </span>
        <span class="simas-brand-text ms-1">
          <span class="brand-main d-block text-nowrap"><?= e(ui_text('pub_brand_main', 'PW DMI Prov Kalteng')) ?></span>
        </span>
      </a>

      <!-- Centered Desktop Dropdown Navigation (Susunan Horizontal Terkontrol Dewaman) -->
      <nav class="simas-desktop-nav d-none d-xl-flex align-items-center gap-1" aria-label="Navigasi utama">
        <?php
        $nav_order = (isset($portal_navbar_order) && is_array($portal_navbar_order) && !empty($portal_navbar_order))
            ? $portal_navbar_order
            : array('beranda', 'jumat_ini', 'direktori', 'struktur', 'tayangan', 'pendaftaran', 'artikel', 'info_terkini', 'tentang');
        $nav_pd_list = isset($public_pd_dmi_list) && is_array($public_pd_dmi_list) ? $public_pd_dmi_list : array();
        foreach ($nav_order as $nav_key):
          switch ($nav_key):
            case 'beranda': ?>
              <a href="<?= site_url() ?>" data-nav-key="beranda" class="nav-item-link <?= ($active_menu === 'beranda') ? 'active' : '' ?>">Beranda</a>
            <?php break;
            case 'jumat_ini':
              if (!empty($public_jumat_enabled)): ?>
                <a href="<?= site_url('jumat-ini') ?>" data-nav-key="jumat_ini" class="nav-item-link simas-nav-jumat <?= ($active_menu === 'jumat_ini') ? 'active' : '' ?>">
                  <span class="simas-nav-jumat-dot" aria-hidden="true"></span><span>Jum'at Ini</span>
                </a>
              <?php endif;
            break;
            case 'direktori': ?>
              <div class="dropdown" data-nav-key="direktori">
                <button class="dropdown-toggle <?= ($active_menu === 'data') ? 'active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Direktori Masjid &amp; Mushalla
                </button>
                <ul class="dropdown-menu simas-dropdown-menu">
                  <li><a class="dropdown-item" href="<?= site_url('profil/masjid') ?>"><i class="fa-solid fa-mosque"></i>Profil Masjid</a></li>
                  <li><a class="dropdown-item" href="<?= site_url('profil/mushalla') ?>"><i class="fa-solid fa-star-and-crescent"></i>Profil Mushalla</a></li>
                  <li><a class="dropdown-item" href="<?= site_url('statistik') ?>"><i class="fa-solid fa-chart-column"></i>Statistik Kalteng</a></li>
                  <li><a class="dropdown-item" href="<?= site_url('peta') ?>"><i class="fa-solid fa-map-location-dot"></i>Peta Sebaran</a></li>
                  <li><a class="dropdown-item" href="<?= site_url('galeri') ?>"><i class="fa-solid fa-images"></i>Galeri Foto</a></li>
                </ul>
              </div>
            <?php break;
            case 'struktur': ?>
              <div class="dropdown" data-nav-key="struktur">
                <button class="dropdown-toggle <?= ($active_menu === 'pd_dmi') ? 'active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Struktur Organisasi
                </button>
                <ul class="dropdown-menu simas-dropdown-menu simas-dropdown-scroll">
                  <li><a class="dropdown-item fw-bold" href="<?= site_url('struktur-organisasi') ?>"><i class="fa-solid fa-layer-group"></i>Semua (Provinsi &amp; 14 Kab/Kota)</a></li>
                  <li><a class="dropdown-item fw-semibold" href="<?= site_url('struktur-organisasi/provinsi') ?>"><i class="fa-solid fa-building-columns"></i>PW DMI Provinsi Kalteng</a></li>
                  <li><hr class="dropdown-divider my-1"></li>
                  <?php foreach ($nav_pd_list as $npd): ?>
                    <li><a class="dropdown-item" href="<?= site_url('struktur-organisasi/' . (int)$npd->id) ?>"><i class="fa-solid fa-location-dot"></i><?= e($npd->nama) ?></a></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php break;
            case 'tayangan': ?>
              <a href="<?= site_url('tayangan') ?>" data-nav-key="tayangan" class="nav-item-link <?= ($active_menu === 'program') ? 'active' : '' ?>">Tayangan DMI</a>
            <?php break;
            case 'pendaftaran':
              if (!empty($public_pendaftaran_enabled)): ?>
                <div class="dropdown" data-nav-key="pendaftaran">
                  <button class="dropdown-toggle <?= ($active_menu === 'pengajuan') ? 'active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Pendaftaran &amp; Layanan
                  </button>
                  <ul class="dropdown-menu simas-dropdown-menu">
                    <li><a class="dropdown-item" href="<?= site_url('pengajuan') ?>"><i class="fa-solid fa-mosque"></i>Pendaftaran Masjid / Mushalla</a></li>
                    <li><a class="dropdown-item" href="<?= site_url('pengajuan/cek-status') ?>"><i class="fa-solid fa-magnifying-glass"></i>Cek Status Pendaftaran</a></li>
                  </ul>
                </div>
              <?php endif;
            break;
            case 'artikel': ?>
              <a href="<?= site_url('artikel') ?>" data-nav-key="artikel" class="nav-item-link <?= ($active_menu === 'artikel') ? 'active' : '' ?>">Artikel</a>
            <?php break;
            case 'info_terkini': ?>
              <a href="<?= site_url('info-terkini') ?>" data-nav-key="info_terkini" class="nav-item-link <?= ($active_menu === 'berita') ? 'active' : '' ?>">Info Terkini</a>
            <?php break;
            case 'tentang': ?>
              <div class="dropdown" data-nav-key="tentang">
                <button class="dropdown-toggle <?= ($active_menu === 'tentang') ? 'active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Tentang
                </button>
                <ul class="dropdown-menu simas-dropdown-menu">
                  <li><a class="dropdown-item" href="<?= site_url('tentang') ?>"><i class="fa-solid fa-circle-info"></i>Tentang PW DMI Kalteng</a></li>
                  <li><a class="dropdown-item" href="<?= site_url('faq') ?>"><i class="fa-solid fa-circle-question"></i>FAQ</a></li>
                  <li><a class="dropdown-item" href="<?= site_url('kontak') ?>"><i class="fa-solid fa-envelope"></i>Kontak Kami</a></li>
                </ul>
              </div>
            <?php break;
          endswitch;
        endforeach;
        ?>
      </nav>

      <!-- Right Action Button & Mobile Drawer Toggle -->
      <div class="d-flex align-items-center gap-2 flex-shrink-0">
        <?php if (!empty($is_logged_in)): ?>
          <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-simas-gold btn-simas-shimmer btn-sm px-3 py-2 d-none d-sm-inline-flex align-items-center gap-1 text-nowrap flex-shrink-0">
            <i class="fa-solid fa-gauge-high"></i><span>Dashboard</span>
          </a>
        <?php else: ?>
          <a href="<?= site_url('auth/login') ?>" class="btn btn-simas-gold btn-simas-shimmer btn-sm px-3 py-2 d-none d-sm-inline-flex align-items-center gap-1 text-nowrap flex-shrink-0">
            <i class="fa-solid fa-right-to-bracket"></i><span><?= e(ui_text('pub_btn_login', 'Login Admin')) ?></span>
          </a>
        <?php endif; ?>

        <button class="btn btn-outline-light btn-sm border-opacity-50 d-xl-none px-2 py-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#simasMobileDrawer" aria-controls="simasMobileDrawer" aria-label="Buka menu navigasi">
          <i class="fa-solid fa-bars fa-lg"></i>
        </button>
      </div>
    </div>
  </div>
  <div class="simas-header-gold-line"></div>
</header>

<!-- Mobile & Tablet Offcanvas Navigation Drawer -->
<div class="offcanvas offcanvas-end text-white" tabindex="-1" id="simasMobileDrawer" style="background:linear-gradient(180deg, #003d36 0%, #002621 100%); max-width:320px;">
  <div class="offcanvas-header border-bottom border-light border-opacity-25">
    <div class="d-flex align-items-center gap-2">
      <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Prov Kalteng" style="height:34px;width:34px;background:#fff;border-radius:50%;padding:2px;">
      <span class="fw-bold small">PW DMI Prov Kalteng</span>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column gap-1 small">
    <a href="<?= site_url() ?>" class="btn btn-link text-start text-white text-decoration-none fw-semibold py-2 px-3 rounded-3 <?= ($active_menu === 'beranda') ? 'bg-white bg-opacity-10 text-warning' : '' ?>">
      <i class="fa-solid fa-house fa-fw me-2 text-warning"></i>Beranda
    </a>

    <?php if (!empty($public_jumat_enabled)): ?>
      <a href="<?= site_url('jumat-ini') ?>" class="btn text-start text-decoration-none fw-bold py-2 px-3 rounded-pill mt-1 mb-1 d-flex align-items-center gap-2" style="background:linear-gradient(135deg,#fef3c7,#fde68a); color:#003d36; border:1px solid #f59e0b;">
        <span class="simas-nav-jumat-dot" aria-hidden="true"></span><span>Jum'at Ini &amp; Kajian Lokal</span>
      </a>
    <?php endif; ?>

    <div class="text-warning text-uppercase fw-bold px-3 pt-2" style="font-size:0.7rem; letter-spacing:0.08em;">Direktori Masjid &amp; Mushalla</div>
    <a href="<?= site_url('profil/masjid') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-mosque fa-fw me-2 text-warning"></i>Profil Masjid</a>
    <a href="<?= site_url('profil/mushalla') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-star-and-crescent fa-fw me-2 text-warning"></i>Profil Mushalla</a>
    <a href="<?= site_url('statistik') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-chart-column fa-fw me-2 text-warning"></i>Statistik Kalteng</a>
    <a href="<?= site_url('peta') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-map-location-dot fa-fw me-2 text-warning"></i>Peta Sebaran</a>
    <a href="<?= site_url('galeri') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-images fa-fw me-2 text-warning"></i>Galeri Foto</a>

    <div class="text-warning text-uppercase fw-bold px-3 pt-2" style="font-size:0.7rem; letter-spacing:0.08em;">Struktur Organisasi</div>
    <button type="button" class="btn btn-link text-start text-white text-decoration-none py-2 px-3" data-bs-toggle="offcanvas" data-bs-target="#simasPdDmiSidebar" aria-controls="simasPdDmiSidebar">
      <i class="fa-solid fa-sitemap fa-fw me-2 text-warning"></i>Struktur Organisasi per Kota / Kab.
    </button>

    <div class="text-warning text-uppercase fw-bold px-3 pt-2" style="font-size:0.7rem; letter-spacing:0.08em;">Tayangan &amp; Layanan</div>
    <a href="<?= site_url('tayangan') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-brands fa-youtube fa-fw me-2 text-warning"></i>Tayangan DMI</a>
    <?php if (!empty($public_pendaftaran_enabled)): ?>
      <a href="<?= site_url('pengajuan') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-mosque fa-fw me-2 text-warning"></i>Pendaftaran Masjid / Mushalla</a>
      <a href="<?= site_url('pengajuan/cek-status') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-magnifying-glass fa-fw me-2 text-warning"></i>Cek Status Pendaftaran</a>
    <?php endif; ?>

    <div class="text-warning text-uppercase fw-bold px-3 pt-2" style="font-size:0.7rem; letter-spacing:0.08em;">Publikasi &amp; Informasi</div>
    <a href="<?= site_url('artikel') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-book-open fa-fw me-2 text-warning"></i>Artikel</a>
    <a href="<?= site_url('info-terkini') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-newspaper fa-fw me-2 text-warning"></i>Info Terkini</a>
    <a href="<?= site_url('tentang') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-circle-info fa-fw me-2 text-warning"></i>Tentang PW DMI</a>
    <a href="<?= site_url('faq') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-circle-question fa-fw me-2 text-warning"></i>FAQ</a>
    <a href="<?= site_url('kontak') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-envelope fa-fw me-2 text-warning"></i>Kontak Kami</a>

    <div class="mt-3 pt-3 border-top border-light border-opacity-25 px-2">
      <?php if (!empty($is_logged_in)): ?>
        <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-simas-gold w-100 py-2"><i class="fa-solid fa-gauge-high me-1"></i>Dashboard Admin</a>
      <?php else: ?>
        <a href="<?= site_url('auth/login') ?>" class="btn btn-simas-gold w-100 py-2"><i class="fa-solid fa-right-to-bracket me-1"></i><?= e(ui_text('pub_btn_login', 'Login Admin')) ?></a>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Tombol Mengambang Sidebar Kiri Struktur Organisasi (Desktop, kecuali di halaman /struktur-organisasi yang sudah punya sidebar permanen) -->
<?php if ($active_menu !== 'pd_dmi'): ?>
<button type="button" class="simas-pddmi-rail-btn d-none d-lg-inline-flex" data-bs-toggle="offcanvas" data-bs-target="#simasPdDmiSidebar" aria-controls="simasPdDmiSidebar" title="Buka Struktur Organisasi per Kota / Kabupaten">
  <i class="fa-solid fa-sitemap"></i>
  <span>Struktur Organisasi</span>
</button>
<?php endif; ?>

<!-- Offcanvas Sidebar Menu Struktur Organisasi (14 Kota / Kabupaten se-Kalteng) -->
<?php
$hdr_pd_list = isset($public_pd_dmi_list) && is_array($public_pd_dmi_list) ? $public_pd_dmi_list : array();
$hdr_active_kid = isset($active_kab_id) ? (int)$active_kab_id : 0;
$hdr_total_all = 0;
foreach ($hdr_pd_list as $hp) { $hdr_total_all += (int)$hp->total_semua; }
?>
<div class="offcanvas offcanvas-start simas-pddmi-offcanvas" tabindex="-1" id="simasPdDmiSidebar" aria-labelledby="simasPdDmiSidebarLabel">
  <div class="offcanvas-header text-white border-bottom border-light border-opacity-25" style="background:linear-gradient(135deg,#004d44,#002d27);">
    <div class="d-flex align-items-center gap-2">
      <img src="<?= e(logo_dmi_url()) ?>" alt="Logo DMI" style="height:34px;width:34px;background:#fff;border-radius:50%;padding:2px;">
      <div>
        <h5 class="offcanvas-title h6 fw-bold mb-0" id="simasPdDmiSidebarLabel">Struktur Organisasi</h5>
        <div style="font-size:0.72rem; color:#ffe082;">PD DMI 14 Kota / Kab. Kalteng</div>
      </div>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
  </div>
  <div class="p-3 border-bottom bg-light">
    <div class="input-group input-group-sm">
      <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
      <input type="search" id="pdDmiSidebarSearch" class="form-control border-start-0 ps-0" placeholder="Cari Kota / Kabupaten...">
    </div>
  </div>
  <div class="offcanvas-body p-2 d-flex flex-column gap-1" id="pdDmiSidebarList">
    <a href="<?= site_url('struktur-organisasi') ?>" class="simas-pddmi-item <?= ($active_menu === 'pd_dmi' && $hdr_active_kid === 0) ? 'active' : '' ?>" data-pd-name="semua struktur organisasi pw pd dmi kalteng">
      <span class="d-flex align-items-center gap-2 min-w-0">
        <i class="fa-solid fa-sitemap fa-fw"></i>
        <span class="text-truncate">Semua (Provinsi &amp; 14 Kab/Kota)</span>
      </span>
      <span class="simas-pddmi-count"><?= count($hdr_pd_list) + 1 ?></span>
    </a>
    <a href="<?= site_url('struktur-organisasi/provinsi') ?>" class="simas-pddmi-item <?= ($active_menu === 'pd_dmi' && $hdr_active_kid === -1) ? 'active' : '' ?>" data-pd-name="pw dmi provinsi kalimantan tengah struktur organisasi provinsi">
      <span class="d-flex align-items-center gap-2 min-w-0">
        <i class="fa-solid fa-sitemap fa-fw"></i>
        <span class="text-truncate fw-bold">PW DMI Provinsi Kalteng</span>
      </span>
      <span class="simas-pddmi-count"><?= (int)$hdr_total_all ?></span>
    </a>
    <?php foreach ($hdr_pd_list as $pd): ?>
      <a href="<?= site_url('struktur-organisasi/' . (int)$pd->id) ?>" class="simas-pddmi-item <?= ($active_menu === 'pd_dmi' && $hdr_active_kid === (int)$pd->id) ? 'active' : '' ?>" data-pd-name="<?= e(strtolower('struktur organisasi pd dmi ' . $pd->nama)) ?>">
        <span class="d-flex align-items-center gap-2 min-w-0">
          <i class="fa-solid fa-sitemap fa-fw"></i>
          <span class="text-truncate"><?= e($pd->nama) ?></span>
        </span>
        <span class="simas-pddmi-count"><?= (int)$pd->total_semua ?></span>
      </a>
    <?php endforeach; ?>
    <div id="pdDmiSidebarEmpty" class="text-center small text-muted py-3 d-none">Wilayah Kota / Kabupaten tidak ditemukan.</div>
  </div>
</div>

<main class="flex-grow-1">
