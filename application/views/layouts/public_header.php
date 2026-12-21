<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="base-url" content="<?= e(base_url()) ?>">
  <meta name="csrf-name" content="<?= e($csrf_name) ?>">
  <meta name="csrf-hash" content="<?= e($csrf_hash) ?>">
  <title><?= e($page_title) ?></title>
  <link rel="icon" type="image/png" href="<?= e(logo_pemprov_url()) ?>">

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
  <link href="<?= e(base_url('assets/css/simas.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Sticky Header matching simas.kemenag.go.id -->
<header class="simas-header">
  <div class="container-xxl px-3 px-lg-4">
    <div class="simas-nav-inner d-flex align-items-center justify-content-between gap-3">
      <!-- Brand: Gold Accent Bar + Logo Pemprov Kalteng & Logo DMI Kalteng -->
      <a href="<?= site_url() ?>" class="simas-brand-link d-flex align-items-center gap-2 text-decoration-none">
        <span class="simas-brand-bar" aria-hidden="true"></span>
        <span class="simas-brand-logos">
          <img src="<?= e(logo_pemprov_url()) ?>" alt="Logo Pemerintah Provinsi Kalimantan Tengah" title="Pemerintah Provinsi Kalimantan Tengah">
          <img src="<?= e(logo_dmi_url()) ?>" alt="Logo DMI Provinsi Kalimantan Tengah" title="Dewan Masjid Indonesia Provinsi Kalimantan Tengah">
        </span>
        <span class="simas-brand-text ms-1">
          <span class="brand-main d-block">SIMAS Kalimantan Tengah</span>
          <span class="brand-sub d-none d-sm-block">Sistem Informasi Masjid &amp; Mushalla</span>
        </span>
      </a>

      <!-- Centered Desktop Dropdown Navigation (matching simas.kemenag.go.id) -->
      <nav class="simas-desktop-nav d-none d-xl-flex align-items-center gap-1" aria-label="Navigasi utama">
        <a href="<?= site_url() ?>" class="nav-item-link <?= ($active_menu === 'beranda') ? 'active' : '' ?>">Beranda</a>

        <div class="dropdown">
          <button class="dropdown-toggle <?= ($active_menu === 'data') ? 'active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            Data Masjid/Mushalla
          </button>
          <ul class="dropdown-menu simas-dropdown-menu">
            <li><a class="dropdown-item" href="<?= site_url('profil/masjid') ?>"><i class="fa-solid fa-mosque"></i>Profil Masjid</a></li>
            <li><a class="dropdown-item" href="<?= site_url('profil/mushalla') ?>"><i class="fa-solid fa-star-and-crescent"></i>Profil Mushalla</a></li>
            <li><a class="dropdown-item" href="<?= site_url('statistik') ?>"><i class="fa-solid fa-chart-column"></i>Statistik Kalteng</a></li>
            <li><a class="dropdown-item" href="<?= site_url('peta') ?>"><i class="fa-solid fa-map-location-dot"></i>Peta Sebaran</a></li>
            <li><a class="dropdown-item" href="<?= site_url('galeri') ?>"><i class="fa-solid fa-images"></i>Galeri Foto</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= site_url('profil/cek-id') ?>"><i class="fa-solid fa-qrcode"></i>Cek ID Masjid / Mushalla</a></li>
          </ul>
        </div>

        <div class="dropdown">
          <button class="dropdown-toggle <?= ($active_menu === 'bantuan') ? 'active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            Bantuan &amp; Layanan
          </button>
          <ul class="dropdown-menu simas-dropdown-menu">
            <li><a class="dropdown-item" href="<?= site_url('layanan/bantuan') ?>"><i class="fa-solid fa-hand-holding-heart"></i>Permohonan Bantuan</a></li>
            <li><a class="dropdown-item" href="<?= site_url('layanan/cek-bantuan') ?>"><i class="fa-solid fa-circle-check"></i>Cek Status Bantuan</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= site_url('layanan/daftar') ?>"><i class="fa-solid fa-file-signature"></i>Daftar Masjid / Mushalla</a></li>
            <li><a class="dropdown-item" href="<?= site_url('layanan/cek-pendaftaran') ?>"><i class="fa-solid fa-magnifying-glass"></i>Cek Status Pendaftaran</a></li>
          </ul>
        </div>

        <a href="<?= site_url('info-terkini') ?>" class="nav-item-link <?= ($active_menu === 'berita') ? 'active' : '' ?>">Info Terkini</a>
        <a href="<?= site_url('unduh-data') ?>" class="nav-item-link <?= ($active_menu === 'unduh') ? 'active' : '' ?>">Unduh Data</a>

        <div class="dropdown">
          <button class="dropdown-toggle <?= ($active_menu === 'tentang') ? 'active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            Tentang
          </button>
          <ul class="dropdown-menu simas-dropdown-menu">
            <li><a class="dropdown-item" href="<?= site_url('tentang') ?>"><i class="fa-solid fa-circle-info"></i>Tentang &amp; Panduan</a></li>
            <li><a class="dropdown-item" href="<?= site_url('faq') ?>"><i class="fa-solid fa-circle-question"></i>FAQ</a></li>
            <li><a class="dropdown-item" href="<?= site_url('kontak') ?>"><i class="fa-solid fa-envelope"></i>Kontak Kami</a></li>
          </ul>
        </div>
      </nav>

      <!-- Right Action Button & Mobile Drawer Toggle -->
      <div class="d-flex align-items-center gap-2">
        <?php if (!empty($is_logged_in)): ?>
          <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-simas-gold btn-simas-shimmer btn-sm px-3 py-2 d-none d-sm-inline-flex align-items-center gap-1">
            <i class="fa-solid fa-gauge-high"></i><span>Dashboard</span>
          </a>
        <?php else: ?>
          <a href="<?= site_url('auth/login') ?>" class="btn btn-simas-gold btn-simas-shimmer btn-sm px-3 py-2 d-none d-sm-inline-flex align-items-center gap-1">
            <i class="fa-solid fa-right-to-bracket"></i><span>Login Admin</span>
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
      <img src="<?= e(logo_pemprov_url()) ?>" alt="" style="height:32px;width:32px;background:#fff;border-radius:50%;padding:2px;">
      <img src="<?= e(logo_dmi_url()) ?>" alt="" style="height:32px;width:32px;background:#fff;border-radius:50%;padding:2px;">
      <span class="fw-bold small">SIMAS Kalteng</span>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column gap-1 small">
    <a href="<?= site_url() ?>" class="btn btn-link text-start text-white text-decoration-none fw-semibold py-2 px-3 rounded-3 <?= ($active_menu === 'beranda') ? 'bg-white bg-opacity-10 text-warning' : '' ?>">
      <i class="fa-solid fa-house fa-fw me-2 text-warning"></i>Beranda
    </a>

    <div class="text-warning text-uppercase fw-bold px-3 pt-2" style="font-size:0.7rem; letter-spacing:0.08em;">Data Masjid / Mushalla</div>
    <a href="<?= site_url('profil/masjid') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-mosque fa-fw me-2 text-warning"></i>Profil Masjid</a>
    <a href="<?= site_url('profil/mushalla') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-star-and-crescent fa-fw me-2 text-warning"></i>Profil Mushalla</a>
    <a href="<?= site_url('statistik') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-chart-column fa-fw me-2 text-warning"></i>Statistik Kalteng</a>
    <a href="<?= site_url('peta') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-map-location-dot fa-fw me-2 text-warning"></i>Peta Sebaran</a>
    <a href="<?= site_url('galeri') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-images fa-fw me-2 text-warning"></i>Galeri Foto</a>
    <a href="<?= site_url('profil/cek-id') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-qrcode fa-fw me-2 text-warning"></i>Cek ID SIMAS</a>

    <div class="text-warning text-uppercase fw-bold px-3 pt-2" style="font-size:0.7rem; letter-spacing:0.08em;">Bantuan &amp; Layanan</div>
    <a href="<?= site_url('layanan/bantuan') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-hand-holding-heart fa-fw me-2 text-warning"></i>Permohonan Bantuan</a>
    <a href="<?= site_url('layanan/cek-bantuan') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-circle-check fa-fw me-2 text-warning"></i>Cek Status Bantuan</a>
    <a href="<?= site_url('layanan/daftar') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-file-signature fa-fw me-2 text-warning"></i>Daftar Masjid / Mushalla</a>
    <a href="<?= site_url('layanan/cek-pendaftaran') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-magnifying-glass fa-fw me-2 text-warning"></i>Cek Status Pendaftaran</a>

    <div class="text-warning text-uppercase fw-bold px-3 pt-2" style="font-size:0.7rem; letter-spacing:0.08em;">Informasi</div>
    <a href="<?= site_url('info-terkini') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-newspaper fa-fw me-2 text-warning"></i>Info Terkini</a>
    <a href="<?= site_url('unduh-data') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-download fa-fw me-2 text-warning"></i>Unduh Data</a>
    <a href="<?= site_url('tentang') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-circle-info fa-fw me-2 text-warning"></i>Tentang &amp; Panduan</a>
    <a href="<?= site_url('faq') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-circle-question fa-fw me-2 text-warning"></i>FAQ</a>
    <a href="<?= site_url('kontak') ?>" class="btn btn-link text-start text-white text-decoration-none py-2 px-3"><i class="fa-solid fa-envelope fa-fw me-2 text-warning"></i>Kontak Kami</a>

    <div class="mt-3 pt-3 border-top border-light border-opacity-25 px-2">
      <?php if (!empty($is_logged_in)): ?>
        <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-simas-gold w-100 py-2"><i class="fa-solid fa-gauge-high me-1"></i>Dashboard Admin</a>
      <?php else: ?>
        <a href="<?= site_url('auth/login') ?>" class="btn btn-simas-gold w-100 py-2"><i class="fa-solid fa-right-to-bracket me-1"></i>Login Admin</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<main class="flex-grow-1">
