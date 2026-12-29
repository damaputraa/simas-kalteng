<?php
$tip_color_map    = array();
$tip_masjid_all   = array();
$tip_mushalla_all = array();
foreach ($tipologis as $tp) {
    $hex = !empty($tp->warna) ? $tp->warna : ($tp->jenis === 'Mushalla' ? '#E8A820' : '#00897B');
    $tip_color_map[(int)$tp->id] = $hex;
    if ($tp->jenis === 'Masjid') $tip_masjid_all[] = $tp; else $tip_mushalla_all[] = $tp;
}

$cov_kab = isset($coverage['kabupaten']) ? $coverage['kabupaten'] : array(0, 14);
$cov_kec = isset($coverage['kecamatan']) ? $coverage['kecamatan'] : array(0, 34);
$cov_kel = isset($coverage['kelurahan']) ? $coverage['kelurahan'] : array(0, 72);
$pct_kab = $cov_kab[1] > 0 ? round(($cov_kab[0] / $cov_kab[1]) * 100, 1) : 0;
$pct_kec = $cov_kec[1] > 0 ? round(($cov_kec[0] / $cov_kec[1]) * 100, 1) : 0;
$pct_kel = $cov_kel[1] > 0 ? round(($cov_kel[0] / $cov_kel[1]) * 100, 1) : 0;
$total_pengurus = isset($coverage['pengurus']) ? (int)$coverage['pengurus'] : 0;

$cpb_banner = card_enabled('card_pub_hero_banner', 'public');
$cpb_sholat = card_enabled('card_pub_jadwal_sholat', 'public');
$cpb_search = card_enabled('card_pub_pencarian', 'public');
$cpb_quick  = card_enabled('card_pub_quick_cards', 'public');
$sh_today   = isset($sholat_init['today']) ? $sholat_init['today'] : array();
$sh_kab_id  = isset($sholat_init['kab_id']) ? (int)$sholat_init['kab_id'] : 1;
$sh_items   = array(
    'imsak'   => 'Imsak',
    'subuh'   => 'Subuh',
    'dzuhur'  => 'Dzuhur',
    'ashar'   => 'Ashar',
    'maghrib' => 'Maghrib',
    'isya'    => 'Isya'
);

$portal_sections = (isset($portal_layout) && is_array($portal_layout) && !empty($portal_layout))
    ? $portal_layout
    : array();
if (empty($portal_sections)) {
    foreach (Feature_model::portal_beranda_defaults() as $_pk => $_pd) {
        $portal_sections[] = array(
            'key'    => $_pk,
            'layout' => $_pd['default_layout'],
            'cols'   => $_pd['default_cols'],
            'items'  => isset($_pd['default_items']) ? $_pd['default_items'] : array()
        );
    }
}
$hero_section_keys = array('hero_banner', 'travel_strip', 'hero_headline_sholat', 'hero_search', 'hero_quick_cards');
$in_hero_wrap = FALSE;
?>

<?php foreach ($portal_sections as $sec_cfg):
  $skey       = isset($sec_cfg['key']) ? (string)$sec_cfg['key'] : '';
  $sec_layout = isset($sec_cfg['layout']) ? (string)$sec_cfg['layout'] : 'row';
  $sec_cols   = isset($sec_cfg['cols']) ? (string)$sec_cfg['cols'] : '';
  $sec_items  = (isset($sec_cfg['items']) && is_array($sec_cfg['items'])) ? $sec_cfg['items'] : array();
  $is_hero_k  = in_array($skey, $hero_section_keys, TRUE);

  if ($is_hero_k && !$in_hero_wrap):
    $in_hero_wrap = TRUE;
?>
<section class="simas-hero-modern">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
<?php elseif (!$is_hero_k && $in_hero_wrap):
    $in_hero_wrap = FALSE;
?>
  </div>
</section>
<?php endif; ?>

<?php switch ($skey):
case 'hero_banner': ?>
    <!-- Banner Carousel (Bundaran Besar Palangka Raya & Masjid Raya Darussalam) -->
    <?php if ($cpb_banner): ?>
    <div id="heroBannerCarousel" data-portal-section="hero_banner" class="carousel slide carousel-fade simas-hero-slider mb-4" data-bs-ride="carousel" data-bs-interval="5500">
      <div class="carousel-indicators mb-3">
        <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="simas-hero-slide" style="background-image:url('<?= e(base_url('assets/img/banner-bundaran-senja.jpg')) ?>');">
            <div class="simas-hero-slide-overlay">
              <div style="max-width: 660px;">
                <span class="badge rounded-pill mb-3 px-3 py-2 shadow-sm" style="background:rgba(232,168,32,0.95); color:#002621;">Portal Resmi PW DMI Prov Kalteng</span>
                <div class="h2 fw-bold mb-2" style="line-height:1.22;">Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah</div>
                <p class="opacity-90 mb-0 d-none d-sm-block" style="font-size:0.95rem; line-height:1.65;">Satu pintu direktori Masjid &amp; Mushalla, data pengurus, imam tetap/pengganti &amp; marbot, buku kas transparan, serta Tayangan DMI di 14 Kabupaten/Kota.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="simas-hero-slide" style="background-image:url('<?= e(base_url('assets/img/banner-bundaran-malam.jpg')) ?>');">
            <div class="simas-hero-slide-overlay">
              <div style="max-width: 660px;">
                <?php if (!empty($public_pendaftaran_enabled)): ?>
                  <span class="badge rounded-pill mb-3 px-3 py-2 shadow-sm" style="background:rgba(0,137,123,0.95); color:#fff;">Pendaftaran Masjid / Mushalla</span>
                  <div class="h2 fw-bold mb-2" style="line-height:1.22;">Daftarkan Masjid &amp; Mushalla Anda ke Direktori PW DMI Kalteng</div>
                  <p class="opacity-90 mb-0 d-none d-sm-block" style="font-size:0.95rem; line-height:1.65;">Pendaftaran rumah ibadah baru terverifikasi berjenjang melalui PD DMI Kabupaten/Kota hingga PW DMI Prov Kalteng.</p>
                <?php else: ?>
                  <span class="badge rounded-pill mb-3 px-3 py-2 shadow-sm" style="background:rgba(0,137,123,0.95); color:#fff;">Data &amp; Pemetaan Terpadu</span>
                  <div class="h2 fw-bold mb-2" style="line-height:1.22;">Pantau Statistik &amp; Peta Sebaran di 14 Kabupaten/Kota</div>
                  <p class="opacity-90 mb-0 d-none d-sm-block" style="font-size:0.95rem; line-height:1.65;">Akses profil terverifikasi, distribusi tipologi, kapasitas jamaah, dan peta geografis Masjid &amp; Mushalla Kalimantan Tengah.</p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="simas-hero-slide" style="background-image:url('<?= e(base_url('assets/uploads/rumah_ibadah/masjid-dmi-1.jpg')) ?>');">
            <div class="simas-hero-slide-overlay">
              <div style="max-width: 660px;">
                <span class="badge rounded-pill mb-3 px-3 py-2 shadow-sm" style="background:rgba(232,168,32,0.95); color:#002621;">Memakmurkan &amp; Dimakmurkan Masjid</span>
                <div class="h2 fw-bold mb-2" style="line-height:1.22;">Direktori Masjid &amp; Mushalla Terverifikasi se-Kalimantan Tengah</div>
                <p class="opacity-90 mb-0 d-none d-sm-block" style="font-size:0.95rem; line-height:1.65;">Telusuri profil rumah ibadah, peta sebaran interaktif, jadwal kajian &amp; kegiatan, serta artikel kemasjidan.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <a href="<?= site_url('tayangan') ?>" class="d-block text-decoration-none text-white simas-hero-slide-link" aria-label="Buka halaman Tayangan DMI Prov Kalteng">
            <div class="simas-hero-slide" style="background-image:url('<?= e(base_url('assets/uploads/rumah_ibadah/masjid-dmi-2.jpg')) ?>');">
              <div class="simas-hero-slide-overlay">
                <div style="max-width: 660px;">
                  <span class="badge rounded-pill mb-3 px-3 py-2 shadow-sm simas-hero-cta-badge d-inline-flex align-items-center gap-1" style="background:rgba(220,38,38,0.95); color:#fff;">
                    <i class="fa-brands fa-youtube"></i><span>Tayangan DMI Prov Kalteng</span><i class="fa-solid fa-arrow-right ms-1" style="font-size:0.72rem;"></i>
                  </span>
                  <div class="h2 fw-bold mb-2 text-white" style="line-height:1.22;">Saksikan Tayangan DMI, Artikel &amp; Pembinaan Takmir Kalteng</div>
                  <p class="opacity-90 mb-0 d-none d-sm-block text-white" style="font-size:0.95rem; line-height:1.65;">Dokumentasi video penataan akustik, gerakan masjid ramah jamaah, pemberdayaan ekonomi umat, dan info terkini PW DMI Prov Kalteng.</p>
                </div>
              </div>
            </div>
          </a>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="prev" style="width:48px;">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Sebelumnya</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="next" style="width:48px;">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Berikutnya</span>
      </button>
    </div>
    <?php endif; ?>
<?php break;

case 'travel_strip': ?>
    <!-- Strip Animasi "Sedang di Perjalanan?" -->
    <?php if (!empty($public_travel_enabled) && card_enabled('card_pub_travel_banner', 'public')): ?>
    <div class="simas-travel-strip mb-4" id="simasTravelStrip" data-portal-section="travel_strip">
      <div class="simas-travel-stars" aria-hidden="true"></div>
      <div class="simas-travel-inner">
        <div class="d-flex align-items-center gap-3 flex-grow-1 min-w-0">
          <svg class="simas-travel-mosque" viewBox="0 0 140 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect x="18" y="34" width="12" height="72" rx="2" fill="#e8dcc8"/>
            <path d="M16 34 L24 14 L32 34 Z" fill="#38bdf8"/>
            <circle cx="24" cy="11" r="2.5" fill="#fbbf24"/>
            <rect x="110" y="34" width="12" height="72" rx="2" fill="#e8dcc8"/>
            <path d="M108 34 L116 14 L124 34 Z" fill="#38bdf8"/>
            <circle cx="116" cy="11" r="2.5" fill="#fbbf24"/>
            <path d="M38 60 C38 30, 102 30, 102 60 Z" fill="url(#travelDomeGrad)"/>
            <rect x="69" y="18" width="2" height="14" fill="#fbbf24"/>
            <circle cx="70" cy="17" r="3" fill="#fbbf24"/>
            <rect x="30" y="58" width="80" height="48" rx="4" fill="#f3ead9"/>
            <path d="M58 106 V78 C58 70, 82 70, 82 78 V106 Z" fill="#92400e"/>
            <path d="M62 106 V81 C62 75, 78 75, 78 81 V106 Z" fill="#b45309"/>
            <rect x="38" y="72" width="10" height="18" rx="5" fill="#0f766e"/>
            <rect x="92" y="72" width="10" height="18" rx="5" fill="#0f766e"/>
            <rect x="96" y="78" width="16" height="16" rx="3" fill="#15803d" stroke="#ffffff" stroke-width="1.5"/>
            <path d="M100 90 V84 C100 81, 108 81, 108 84 V90 Z" fill="#ffffff"/>
            <defs>
              <linearGradient id="travelDomeGrad" x1="38" y1="30" x2="102" y2="60" gradientUnits="userSpaceOnUse">
                <stop stop-color="#67e8f9"/>
                <stop offset="1" stop-color="#0e7490"/>
              </linearGradient>
            </defs>
          </svg>
          <div class="min-w-0">
            <h2 class="h4 fw-bold text-white mb-1" style="letter-spacing:-0.02em;">Sedang di Perjalanan?</h2>
            <p class="mb-0 small" style="color:rgba(255,255,255,0.9); font-size:0.93rem;">
              <strong style="color:#fde047; font-weight:800;"><?= format_angka($stats['total_semua']) ?></strong> masjid dan mushalla Kalimantan Tengah siap jadi tempat Anda shalat dan beristirahat.
            </p>
          </div>
        </div>
        <button type="button" class="simas-travel-cta" data-bs-toggle="modal" data-bs-target="#modalMasjidTerdekat">
          <i class="fa-solid fa-location-crosshairs"></i>
          <span>Cari Masjid Terdekat</span>
        </button>
      </div>

      <svg class="simas-travel-car" viewBox="0 0 84 46" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect x="24" y="4" width="26" height="8" rx="3" fill="#475569"/>
        <rect x="28" y="2" width="12" height="5" rx="2" fill="#f59e0b"/>
        <path d="M14 24 L22 12 H54 L64 24 H76 C79 24 81 26 81 29 V36 H7 V29 C7 26 10 24 14 24 Z" fill="#ef4444"/>
        <path d="M24 14 H37 V23 H17 Z" fill="#bae6fd"/>
        <path d="M40 14 H52 L59 23 H40 Z" fill="#bae6fd"/>
        <circle cx="23" cy="36" r="7" fill="#1e293b"/>
        <circle cx="23" cy="36" r="3" fill="#cbd5e1"/>
        <circle cx="62" cy="36" r="7" fill="#1e293b"/>
        <circle cx="62" cy="36" r="3" fill="#cbd5e1"/>
        <rect x="74" y="27" width="6" height="4" rx="1.5" fill="#fef08a"/>
      </svg>
      <div class="simas-travel-road" aria-hidden="true"></div>
    </div>
    <?php endif; ?>
<?php break;

case 'hero_headline_sholat':
  $hs_row_cls = ($sec_layout === 'row-reverse') ? 'flex-lg-row-reverse' : '';
  $hs_left_col  = ($sec_layout === 'column' || !$cpb_sholat) ? 'col-12' : 'col-lg-7';
  $hs_right_col = ($sec_layout === 'column') ? 'col-12' : 'col-lg-5';
?>
    <!-- Headline + Jadwal Sholat Kalimantan Tengah -->
    <div class="row g-4 align-items-center mb-4 <?= $hs_row_cls ?>" data-portal-section="hero_headline_sholat" data-portal-layout="<?= e($sec_layout) ?>">
      <div class="<?= $hs_left_col ?>">
        <div class="mb-3">
          <h1 class="simas-headline mb-2">
            Direktori dan Layanan <span class="simas-headline-accent">Masjid &amp; Mushalla</span> Kalimantan Tengah
          </h1>
          <p class="text-secondary mb-0" style="max-width: 720px; font-size: 0.97rem; line-height: 1.65;">
            <?= e(ui_text('pub_hero_sub', 'Temukan profil masjid & mushalla, data pengurus, imam tetap/pengganti & marbot, tayangan DMI, artikel kemasjidan, serta statistik rumah ibadah melalui portal resmi PW DMI Prov Kalteng.')) ?>
          </p>
        </div>

        <!-- 4 Quick Action Pills -->
        <div class="d-flex flex-wrap gap-2">
          <?php if (!empty($public_pendaftaran_enabled)): ?>
            <a href="<?= site_url('pengajuan') ?>" class="btn btn-simas-gold btn-simas-shimmer px-3 py-2 d-inline-flex align-items-center gap-2 small">
              <i class="fa-solid fa-mosque"></i><span>Pendaftaran Masjid / Mushalla</span>
            </a>
            <a href="<?= site_url('pengajuan/cek-status') ?>" class="btn btn-simas-teal btn-simas-shimmer px-3 py-2 d-inline-flex align-items-center gap-2 small">
              <i class="fa-solid fa-magnifying-glass"></i><span>Cek Status Pendaftaran</span>
            </a>
          <?php else: ?>
            <a href="<?= site_url('peta') ?>" class="btn btn-simas-gold btn-simas-shimmer px-3 py-2 d-inline-flex align-items-center gap-2 small">
              <i class="fa-solid fa-map-location-dot"></i><span>Peta Sebaran Masjid</span>
            </a>
            <a href="<?= site_url('statistik') ?>" class="btn btn-simas-teal btn-simas-shimmer px-3 py-2 d-inline-flex align-items-center gap-2 small">
              <i class="fa-solid fa-chart-column"></i><span>Statistik Kalteng</span>
            </a>
          <?php endif; ?>
          <a href="<?= site_url('tayangan') ?>" class="btn btn-simas-dark btn-simas-shimmer px-3 py-2 d-inline-flex align-items-center gap-2 small">
            <i class="fa-brands fa-youtube"></i><span>Tayangan DMI</span>
          </a>
          <a href="<?= site_url('artikel') ?>" class="btn btn-simas-frost btn-simas-shimmer px-3 py-2 d-inline-flex align-items-center gap-2 small">
            <i class="fa-solid fa-book-open"></i><span>Artikel Kemasjidan</span>
          </a>
        </div>
      </div>

      <!-- Widget Jadwal Sholat Wilayah Kalimantan Tengah -->
      <?php if ($cpb_sholat): ?>
      <div class="<?= $hs_right_col ?>">
        <div class="simas-sholat-card" id="simasSholatWidget">
          <svg class="simas-sholat-watermark" viewBox="0 0 120 120" fill="currentColor" aria-hidden="true">
            <path d="M60 4 L75 45 L116 60 L75 75 L60 116 L45 75 L4 60 L45 45 Z"/>
          </svg>
          <div class="simas-sholat-inner">
            <div class="simas-sholat-eyebrow">
              <span><i class="fa-solid fa-moon me-1"></i>JADWAL SHOLAT &middot;</span>
              <select id="sholatKabSelect" class="simas-sholat-city-select" aria-label="Pilih Wilayah Kalimantan Tengah">
                <?php foreach ($kabupatens as $kb): ?>
                  <option value="<?= (int)$kb->id ?>" <?= ((int)$kb->id === $sh_kab_id) ? 'selected' : '' ?>>
                    <?= e(Jadwal_sholat_lib::format_kota_label($kb->nama)) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="simas-sholat-date" id="sholatDateLabel">
              <?= e(isset($sh_today['tanggal_indo']) ? $sh_today['tanggal_indo'] : format_tanggal_indo(date('Y-m-d'))) ?>
            </div>

            <div class="simas-sholat-countdown" id="sholatCountdown">
              Menghitung waktu sholat berikutnya...
            </div>

            <div class="simas-sholat-grid">
              <?php foreach ($sh_items as $sk => $slbl): ?>
                <div class="simas-sholat-tile" data-sholat-key="<?= e($sk) ?>">
                  <div class="simas-sholat-tile-name"><?= e($slbl) ?></div>
                  <div class="simas-sholat-tile-time" id="shTime_<?= e($sk) ?>">
                    <?= e(isset($sh_today[$sk]) ? $sh_today[$sk] : '--.--') ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="simas-sholat-foot">
              <span>Sumber: Kemenag RI &middot; Waktu WIB</span>
              <button type="button" class="simas-sholat-foot-link" id="btnBukaJadwalSebulan" data-bs-toggle="modal" data-bs-target="#modalJadwalSebulan">
                Jadwal sebulan &rarr;
              </button>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
<?php break;

case 'hero_search': ?>
    <!-- Unified Search Card -->
    <?php if ($cpb_search): ?>
    <div class="simas-search-card p-3 p-md-4 mb-3" data-portal-section="hero_search">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
            <i class="fa-solid fa-magnifying-glass me-2" style="color:#00897b;"></i>Cari Profil Masjid &amp; Mushalla
          </h2>
          <small class="text-muted">Cari berdasarkan wilayah Kalimantan Tengah, jenis, tipologi, nama, atau alamat</small>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background:#f0faf9; color:#005f54; border:1px solid rgba(0,137,123,0.22);">
          <i class="fa-solid fa-location-dot me-1"></i>PW DMI Prov Kalteng (14 Kab/Kota)
        </span>
      </div>

      <form action="<?= site_url('profil/cari') ?>" method="get" class="row g-2 g-md-3 align-items-end">
        <div class="col-sm-6 col-lg-3">
          <label for="heroJenis" class="form-label small fw-semibold mb-1">Tipe</label>
          <select name="jenis" id="heroJenis" class="form-select">
            <option value="">Masjid &amp; Mushalla</option>
            <option value="Masjid">Masjid</option>
            <option value="Mushalla">Mushalla</option>
          </select>
        </div>
        <div class="col-sm-6 col-lg-3">
          <label for="heroTipologi" class="form-label small fw-semibold mb-1">Tipologi</label>
          <select name="tipologi_id" id="heroTipologi" class="form-select">
            <option value="">Semua Tipologi</option>
            <?php foreach ($tipologis as $t): ?>
              <option value="<?= (int)$t->id ?>" data-jenis="<?= e($t->jenis) ?>"><?= e($t->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-lg-6">
          <label for="heroQ" class="form-label small fw-semibold mb-1">Kata Kunci Pencarian</label>
          <input type="text" name="q" id="heroQ" class="form-control" placeholder="Ketik nama masjid/mushalla atau alamat...">
        </div>

        <div class="col-sm-6 col-lg-3">
          <label for="heroKab" class="form-label small fw-semibold mb-1">Kabupaten / Kota</label>
          <select name="kabupaten_kota_id" id="heroKab" class="form-select">
            <option value="">Semua Kab/Kota (14)</option>
            <?php foreach ($kabupatens as $k): ?>
              <option value="<?= (int)$k->id ?>"><?= e($k->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-sm-6 col-lg-3">
          <label for="heroKec" class="form-label small fw-semibold mb-1">Kecamatan</label>
          <select name="kecamatan_id" id="heroKec" class="form-select">
            <option value="">Pilih Kab/Kota dulu</option>
          </select>
        </div>
        <div class="col-sm-6 col-lg-3">
          <label for="heroKel" class="form-label small fw-semibold mb-1">Kelurahan / Desa</label>
          <select name="kelurahan_id" id="heroKel" class="form-select">
            <option value="">Pilih Kecamatan dulu</option>
          </select>
        </div>
        <div class="col-sm-6 col-lg-3 d-grid">
          <button type="submit" class="btn btn-simas-teal btn-simas-shimmer py-2 fw-bold">
            <i class="fa-solid fa-magnifying-glass me-2"></i>CARI SEKARANG
          </button>
        </div>
      </form>
    </div>
    <?php endif; ?>
<?php break;

case 'hero_quick_cards':
  $hq_col = ($sec_cols === '1') ? 'col-12 d-flex' : 'col-md-6 d-flex';
  $hq_order = !empty($sec_items) ? $sec_items : array('tayangan', 'panel');
?>
    <!-- 2 Quick Utility Cards -->
    <?php if ($cpb_quick): ?>
    <div class="row g-3 align-items-stretch mb-2" data-portal-section="hero_quick_cards" data-portal-cols="<?= e($sec_cols ?: '2') ?>">
      <?php foreach ($hq_order as $hq_key): ?>
        <?php if ($hq_key === 'tayangan'): ?>
          <div class="<?= $hq_col ?>" data-portal-card="tayangan">
            <a href="<?= site_url('tayangan') ?>" class="simas-quick-card teal w-100 h-100">
              <div class="d-flex align-items-center gap-3">
                <span class="simas-quick-icon" style="background:linear-gradient(135deg,#00897b,#005f54);">
                  <i class="fa-brands fa-youtube"></i>
                </span>
                <div>
                  <div class="fw-bold">Tayangan DMI Prov Kalteng</div>
                  <small class="text-muted">Lihat video dokumentasi &amp; tayangan kemakmuran masjid se-Kalteng</small>
                </div>
              </div>
              <i class="fa-solid fa-arrow-right opacity-75 flex-shrink-0"></i>
            </a>
          </div>
        <?php elseif ($hq_key === 'panel'): ?>
          <div class="<?= $hq_col ?>" data-portal-card="panel">
            <?php if (!empty($public_pendaftaran_enabled)): ?>
              <a href="<?= site_url('pengajuan') ?>" class="simas-quick-card gold w-100 h-100">
                <div class="d-flex align-items-center gap-3">
                  <span class="simas-quick-icon" style="background:linear-gradient(135deg,#e8a820,#c8941a);">
                    <i class="fa-solid fa-mosque"></i>
                  </span>
                  <div>
                    <div class="fw-bold">Pendaftaran Masjid &amp; Mushalla</div>
                    <small style="color:#8b6914;">Daftarkan profil Masjid atau Mushalla baru ke basis data PW DMI Prov Kalteng</small>
                  </div>
                </div>
                <i class="fa-solid fa-arrow-right opacity-75 flex-shrink-0"></i>
              </a>
            <?php else: ?>
              <a href="<?= site_url('auth/login') ?>" class="simas-quick-card gold w-100 h-100">
                <div class="d-flex align-items-center gap-3">
                  <span class="simas-quick-icon" style="background:linear-gradient(135deg,#e8a820,#c8941a);">
                    <i class="fa-solid fa-user-shield"></i>
                  </span>
                  <div>
                    <div class="fw-bold">Panel Admin Pengurus &amp; PD DMI</div>
                    <small style="color:#8b6914;">Masuk ke panel resmi untuk pembaruan data masjid, buku kas, jadwal, dan administrasi berkas</small>
                  </div>
                </div>
                <i class="fa-solid fa-arrow-right opacity-75 flex-shrink-0"></i>
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
<?php break;

case 'artikel_sorotan': ?>
<!-- 2. SOROTAN: ARTIKEL KEMASJIDAN -->
<?php if (!empty($artikels) && card_enabled('card_pub_artikel', 'public')):
  $feat_artikel  = $artikels[0];
  $side_artikels = array_slice($artikels, 1, 4);
  $art_row_cls   = ($sec_layout === 'row-reverse') ? 'flex-lg-row-reverse' : '';
  $art_left_col  = ($sec_layout === 'column' || empty($side_artikels)) ? 'col-12' : 'col-lg-6 col-xl-7';
  $art_right_col = ($sec_layout === 'column') ? 'col-12' : 'col-lg-6 col-xl-5';
?>
<section class="simas-sorotan-section" id="secArtikelTerbaru" data-portal-section="artikel_sorotan" data-portal-layout="<?= e($sec_layout) ?>">
  <div class="container-xxl px-3 px-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 simas-reveal">
      <div>
        <div class="simas-sorotan-kicker">Sorotan</div>
        <h2 class="simas-section-heading mb-0">Artikel Terbaru</h2>
      </div>
      <a href="<?= site_url('artikel') ?>" class="simas-pill-more">Semua artikel &rarr;</a>
    </div>

    <div class="row g-4 align-items-stretch <?= $art_row_cls ?>">
      <!-- Artikel Utama -->
      <div class="<?= $art_left_col ?> simas-reveal">
        <article class="simas-artikel-featured">
          <a href="<?= site_url('artikel/' . e($feat_artikel->slug)) ?>" class="simas-artikel-featured-img">
            <img src="<?= e(foto_url($feat_artikel->gambar)) ?>" alt="<?= e($feat_artikel->judul) ?>" loading="lazy">
          </a>
          <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
            <div class="mb-2">
              <span class="simas-artikel-cat-pill"><?= e($feat_artikel->kategori) ?></span>
            </div>
            <h3 class="simas-artikel-featured-title mb-2">
              <a href="<?= site_url('artikel/' . e($feat_artikel->slug)) ?>"><?= e($feat_artikel->judul) ?></a>
            </h3>
            <p class="text-secondary small mb-3 flex-grow-1" style="line-height:1.65;">
              <?= e(mb_strimwidth((string)$feat_artikel->ringkasan, 0, 220, '...')) ?>
            </p>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top small text-muted">
              <div>
                <span class="fw-semibold text-dark"><i class="fa-solid fa-user-pen me-1 text-success"></i><?= e($feat_artikel->penulis) ?></span>
                <div style="font-size:0.74rem;"><i class="fa-solid <?= !empty($feat_artikel->masjid_nama) ? 'fa-mosque' : 'fa-building' ?> me-1 text-warning"></i><?= e(artikel_asal_label($feat_artikel)) ?></div>
              </div>
              <span><?= e(format_tanggal_indo($feat_artikel->published_at)) ?></span>
            </div>
          </div>
        </article>
      </div>

      <!-- Daftar 4 Artikel Lainnya -->
      <?php if (!empty($side_artikels)): ?>
        <div class="<?= $art_right_col ?> simas-reveal">
          <div class="simas-artikel-mini-list h-100">
            <?php foreach ($side_artikels as $ar): ?>
              <a href="<?= site_url('artikel/' . e($ar->slug)) ?>" class="simas-artikel-mini-item">
                <div class="simas-artikel-mini-thumb">
                  <img src="<?= e(foto_url($ar->gambar)) ?>" alt="<?= e($ar->judul) ?>" loading="lazy">
                </div>
                <div class="min-w-0 flex-grow-1">
                  <span class="simas-artikel-cat-pill" style="font-size:0.7rem; padding:0.18rem 0.6rem;"><?= e($ar->kategori) ?></span>
                  <h3 class="simas-artikel-mini-title"><?= e($ar->judul) ?></h3>
                  <div class="text-muted" style="font-size:0.75rem;">
                    <span><?= e(format_tanggal_indo($ar->published_at)) ?></span>
                    <span class="mx-1">&bull;</span>
                    <span class="text-truncate"><?= e(artikel_asal_label($ar)) ?></span>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php break;

case 'stat_kpi': ?>
<!-- 3. STATISTIK KALIMANTAN TENGAH -->
<?php if (card_enabled('card_pub_stat_kpi', 'public')):
  $kpi_col   = ($sec_cols === '1') ? 'col-12' : (($sec_cols === '2') ? 'col-md-6' : 'col-sm-6 col-xl-3');
  $kpi_order = !empty($sec_items) ? $sec_items : array('masjid', 'mushalla', 'total', 'pengurus');
?>
<section class="simas-section-stats" data-portal-section="stat_kpi" data-portal-cols="<?= e($sec_cols ?: '4') ?>">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <div class="text-center mb-4 simas-reveal">
      <span class="simas-section-eyebrow"><i class="fa-solid fa-chart-pie"></i>Statistik Kalimantan Tengah</span>
      <h2 class="simas-section-heading mb-2">Data Rumah Ibadah Terverifikasi PW DMI Prov Kalteng</h2>
      <p class="text-muted small mx-auto mb-0" style="max-width:620px;">
        Distribusi data masjid, mushalla, kapasitas jamaah, serta pengurus takmir &amp; kaum/marbot yang terdata di 14 Kabupaten/Kota Kalimantan Tengah.
      </p>
    </div>

    <div class="row g-3 g-lg-4">
      <?php foreach ($kpi_order as $kpi_key): ?>
        <?php if ($kpi_key === 'masjid'): ?>
          <div class="<?= $kpi_col ?> simas-reveal" data-portal-card="masjid">
            <div class="simas-kpi-card kpi-teal">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="simas-kpi-icon"><i class="fa-solid fa-mosque"></i></span>
                <span class="badge rounded-pill" style="background:#e0f2f1; color:#00695c;"><i class="fa-solid fa-arrow-trend-up me-1"></i>Terverifikasi</span>
              </div>
              <div class="display-6 fw-bold tabular-nums mb-1" style="color:#0f2924;" data-countup="<?= (int)$stats['total_masjid'] ?>"><?= format_angka($stats['total_masjid']) ?></div>
              <div class="fw-bold small">Masjid Terdaftar</div>
              <div class="text-muted" style="font-size:0.78rem;">Bangunan utama dengan shalat Jumat &amp; syiar</div>
              <div class="simas-kpi-bar"><div class="simas-kpi-bar-track"><div class="simas-kpi-bar-fill"></div></div></div>
            </div>
          </div>
        <?php elseif ($kpi_key === 'mushalla'): ?>
          <div class="<?= $kpi_col ?> simas-reveal" data-portal-card="mushalla">
            <div class="simas-kpi-card kpi-gold">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="simas-kpi-icon"><i class="fa-solid fa-star-and-crescent"></i></span>
                <span class="badge rounded-pill" style="background:#fff8e1; color:#8b6914;"><i class="fa-solid fa-arrow-trend-up me-1"></i>Terverifikasi</span>
              </div>
              <div class="display-6 fw-bold tabular-nums mb-1" style="color:#0f2924;" data-countup="<?= (int)$stats['total_mushalla'] ?>"><?= format_angka($stats['total_mushalla']) ?></div>
              <div class="fw-bold small">Mushalla Terdaftar</div>
              <div class="text-muted" style="font-size:0.78rem;">Perumahan, perkantoran, pendidikan &amp; publik</div>
              <div class="simas-kpi-bar"><div class="simas-kpi-bar-track"><div class="simas-kpi-bar-fill"></div></div></div>
            </div>
          </div>
        <?php elseif ($kpi_key === 'total'): ?>
          <div class="<?= $kpi_col ?> simas-reveal" data-portal-card="total">
            <div class="simas-kpi-card kpi-blue">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="simas-kpi-icon"><i class="fa-solid fa-building-columns"></i></span>
                <span class="badge rounded-pill d-inline-flex align-items-center gap-1" style="background:#e1f5fe; color:#0277bd;">
                  <span class="simas-live-dot"></span>Live
                </span>
              </div>
              <div class="display-6 fw-bold tabular-nums mb-1" style="color:#0f2924;" data-countup="<?= (int)$stats['total_semua'] ?>"><?= format_angka($stats['total_semua']) ?></div>
              <div class="fw-bold small">Total Masjid &amp; Mushalla</div>
              <div class="text-muted" style="font-size:0.78rem;">Akumulasi <?= format_angka($stats['total_jamaah']) ?> kapasitas jamaah</div>
              <div class="simas-kpi-bar"><div class="simas-kpi-bar-track"><div class="simas-kpi-bar-fill"></div></div></div>
            </div>
          </div>
        <?php elseif ($kpi_key === 'pengurus'): ?>
          <div class="<?= $kpi_col ?> simas-reveal" data-portal-card="pengurus">
            <div class="simas-kpi-card kpi-terra">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="simas-kpi-icon"><i class="fa-solid fa-people-group"></i></span>
                <span class="badge rounded-pill" style="background:#fbe9e7; color:#d84315;"><i class="fa-solid fa-arrow-trend-up me-1"></i>Aktif</span>
              </div>
              <div class="display-6 fw-bold tabular-nums mb-1" style="color:#0f2924;" data-countup="<?= $total_pengurus ?>"><?= format_angka($total_pengurus) ?></div>
              <div class="fw-bold small">Pengurus &amp; Takmir Aktif</div>
              <div class="text-muted" style="font-size:0.78rem;">DKM, Imam, Khatib &amp; Kaum/Marbot</div>
              <div class="simas-kpi-bar"><div class="simas-kpi-bar-track"><div class="simas-kpi-bar-fill"></div></div></div>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php break;

case 'jumat_ini': ?>
<!-- 3B. INFO "JUMAT INI" & AGENDA KAJIAN LOKAL -->
<?php if (!empty($public_jumat_enabled) && card_enabled('card_pub_jumat_ini', 'public')):
  $jm_row_cls = ($sec_layout === 'row-reverse') ? 'flex-lg-row-reverse' : '';
  $jm_col     = ($sec_layout === 'column') ? 'col-12' : 'col-lg-6';
?>
<section class="py-5" id="secInfoJumatIni" data-portal-section="jumat_ini" data-portal-layout="<?= e($sec_layout) ?>" style="background:linear-gradient(180deg,#f5fbf9 0%,#fffdf7 100%); border-top:1px solid #e6f0ed; border-bottom:1px solid #e6f0ed;">
  <div class="container-xxl px-3 px-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 simas-reveal">
      <div>
        <span class="simas-section-eyebrow"><i class="fa-solid fa-person-praying"></i>Info Rutin Jamaah</span>
        <h2 class="simas-section-heading mb-1">Info &ldquo;Jumat Ini&rdquo; &amp; Agenda Kajian Lokal</h2>
        <p class="text-muted small mb-0">Jadwal Khatib &amp; Imam Shalat Jumat terdekat serta agenda kajian dan pengajian di masjid Kalimantan Tengah.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-simas-gold btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalMasjidTerdekat">
          <i class="fa-solid fa-location-crosshairs me-1"></i>Masjid Terdekat
        </button>
        <a href="<?= site_url('jumat-ini') ?>" class="btn btn-simas-teal btn-sm rounded-pill px-3">Buka Info Jumat Ini &rarr;</a>
      </div>
    </div>

    <div class="row g-4 <?= $jm_row_cls ?>">
      <div class="<?= $jm_col ?> simas-reveal">
        <div class="simas-summary-card summary-emerald h-100">
          <div class="simas-summary-bar" style="background:linear-gradient(90deg,#0d9488,#005f54);"></div>
          <div class="px-3 px-md-4 pt-3 pb-2 d-flex justify-content-between align-items-center">
            <h3 class="h6 fw-bold mb-0" style="color:#004d44;"><i class="fa-solid fa-mosque me-2 text-success"></i>Jadwal Khatib &amp; Imam Jumat</h3>
            <a href="<?= site_url('jumat-ini') ?>" class="small fw-bold text-success text-decoration-none">Lihat Semua &rarr;</a>
          </div>
          <div class="p-3 p-md-4 pt-2 flex-grow-1">
            <?php if (empty($jumat_preview)): ?>
              <div class="text-center py-4 small text-muted">
                <i class="fa-regular fa-calendar fa-lg mb-2 d-block opacity-50"></i>
                Jadwal Khatib &amp; Imam Jumat terbaru akan tampil otomatis saat pengurus masjid memperbarui jadwal di Panel Admin Masjid.
              </div>
            <?php else: ?>
              <div class="d-grid gap-2">
                <?php foreach ($jumat_preview as $jp): ?>
                  <a href="<?= !empty($jp->masjid_slug) ? site_url('masjid/' . e($jp->masjid_slug)) : site_url('profil/detail/' . (int)$jp->rumah_ibadah_id) ?>" class="p-3 rounded-4 border text-decoration-none d-block bg-white bg-opacity-75">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                      <strong class="text-dark small"><?= e($jp->masjid_nama) ?></strong>
                      <span class="badge rounded-pill bg-success-subtle text-success border"><?= e(format_tanggal_indo($jp->tanggal_jumat)) ?></span>
                    </div>
                    <div class="small text-secondary">Khatib: <strong class="text-dark"><?= e($jp->nama_khatib) ?></strong><?= !empty($jp->nama_imam) ? ' &bull; Imam: ' . e($jp->nama_imam) : '' ?></div>
                    <?php if (!empty($jp->tema_khutbah)): ?>
                      <div class="text-success mt-1" style="font-size:0.75rem;"><i class="fa-solid fa-quote-left me-1 opacity-50"></i><?= e($jp->tema_khutbah) ?></div>
                    <?php endif; ?>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="<?= $jm_col ?> simas-reveal">
        <div class="simas-summary-card summary-amber h-100">
          <div class="simas-summary-bar" style="background:linear-gradient(90deg,#f59e0b,#c8941a);"></div>
          <div class="px-3 px-md-4 pt-3 pb-2 d-flex justify-content-between align-items-center">
            <h3 class="h6 fw-bold mb-0" style="color:#7a5508;"><i class="fa-solid fa-book-quran me-2 text-warning"></i>Agenda Kajian &amp; Pengajian Lokal</h3>
            <a href="<?= site_url('jumat-ini') ?>" class="small fw-bold text-decoration-none" style="color:#92400e;">Lihat Semua &rarr;</a>
          </div>
          <div class="p-3 p-md-4 pt-2 flex-grow-1">
            <?php if (empty($kajian_preview)): ?>
              <div class="text-center py-4 small text-muted">
                <i class="fa-solid fa-book-open fa-lg mb-2 d-block opacity-50"></i>
                Belum ada agenda kajian atau pengajian lokal mendatang saat ini.
              </div>
            <?php else: ?>
              <div class="d-grid gap-2">
                <?php foreach ($kajian_preview as $kp): ?>
                  <a href="<?= !empty($kp->masjid_slug) ? site_url('masjid/' . e($kp->masjid_slug)) : site_url('profil/detail/' . (int)$kp->rumah_ibadah_id) ?>" class="p-2 px-3 rounded-4 border text-decoration-none d-flex justify-content-between align-items-center gap-2 bg-white bg-opacity-75">
                    <div class="min-w-0">
                      <div class="fw-bold small text-dark text-truncate"><?= e($kp->judul) ?></div>
                      <div class="text-muted text-truncate" style="font-size:0.74rem;"><i class="fa-solid fa-mosque me-1 text-success"></i><?= e($kp->masjid_nama) ?><?= !empty($kp->penceramah) ? ' &bull; ' . e($kp->penceramah) : '' ?></div>
                    </div>
                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border flex-shrink-0"><?= e(format_tanggal_indo($kp->tanggal)) ?></span>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
<?php break;

case 'tayangan_dmi': ?>
<!-- 3. TAYANGAN DMI PROV KALTENG (YouTube Preview Showcase) -->
<?php if (!empty($programs) && card_enabled('card_pub_tayangan', 'public')):
  $ty_col = ($sec_cols === '1') ? 'col-12' : (($sec_cols === '2') ? 'col-md-6' : (($sec_cols === '3') ? 'col-md-6 col-lg-4' : 'col-md-6 col-lg-3'));
?>
<section class="py-5 bg-white" data-portal-section="tayangan_dmi" data-portal-cols="<?= e($sec_cols ?: '4') ?>">
  <div class="container-xxl px-3 px-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4 simas-reveal">
      <div>
        <span class="simas-section-eyebrow"><i class="fa-brands fa-youtube"></i>Tayangan DMI</span>
        <h2 class="simas-section-heading mb-1">Tayangan DMI Prov Kalteng</h2>
        <p class="text-muted small mb-0">Dokumentasi video kegiatan, pembinaan takmir, penataan akustik, dan pemberdayaan masjid di Kalimantan Tengah</p>
      </div>
      <a href="<?= site_url('tayangan') ?>" class="btn btn-simas-teal btn-sm px-3">Lihat Semua Tayangan &rarr;</a>
    </div>

    <div class="row g-4">
      <?php foreach ($programs as $pr):
        $yt_id = !empty($pr->youtube_id) ? $pr->youtube_id : youtube_id($pr->youtube_url);
        $thumb = youtube_thumb($pr->youtube_url, $pr->thumbnail_path);
      ?>
        <div class="<?= $ty_col ?> simas-reveal">
          <article class="simas-mosque-card h-100">
            <div class="simas-mosque-thumb position-relative" style="cursor:pointer;"
                 data-bs-toggle="modal" data-bs-target="#ytProgramModal"
                 data-yt-id="<?= e($yt_id) ?>" data-yt-title="<?= e($pr->judul) ?>" data-yt-url="<?= e($pr->youtube_url) ?>">
              <img src="<?= e($thumb) ?>" alt="<?= e($pr->judul) ?>" loading="lazy">
              <div class="position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center rounded-circle shadow"
                   style="width:52px;height:52px;background:rgba(220,38,38,0.92);color:#fff;">
                <i class="fa-solid fa-play ms-1"></i>
              </div>
              <div class="simas-thumb-badges">
                <span class="badge badge-simas-gold"><?= e($pr->kategori) ?></span>
              </div>
            </div>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <?php if (!empty($pr->tanggal_program)): ?>
                <div class="small text-muted mb-1"><i class="fa-regular fa-calendar me-1"></i><?= e(format_tanggal_indo($pr->tanggal_program)) ?></div>
              <?php endif; ?>
              <h3 class="h6 fw-bold mb-2"><?= e($pr->judul) ?></h3>
              <p class="small text-muted mb-3 flex-grow-1"><?= e(mb_strimwidth((string)$pr->deskripsi, 0, 115, '...')) ?></p>
              <div class="d-flex gap-2 pt-2 border-top">
                <button type="button" class="btn btn-simas-teal btn-sm flex-fill"
                        data-bs-toggle="modal" data-bs-target="#ytProgramModal"
                        data-yt-id="<?= e($yt_id) ?>" data-yt-title="<?= e($pr->judul) ?>" data-yt-url="<?= e($pr->youtube_url) ?>">
                  <i class="fa-solid fa-play me-1"></i>Putar
                </button>
                <a href="<?= e($pr->youtube_url) ?>" target="_blank" rel="noopener" class="btn btn-outline-danger btn-sm" title="Buka di YouTube">
                  <i class="fa-brands fa-youtube"></i>
                </a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php break;

case 'ringkasan_provinsi': ?>
<!-- 4. RINGKASAN DATA PROVINSI -->
<?php
  $cpb_ring = card_enabled('card_pub_ringkasan', 'public');
  $cpb_graf = card_enabled('card_pub_grafik', 'public');
  $rg_col   = ($sec_cols === '1') ? 'col-12' : (($sec_cols === '2') ? 'col-md-6' : 'col-md-6 col-xl-3');
  $rg_order = !empty($sec_items) ? $sec_items : array('data_masjid', 'data_mushalla', 'cakupan', 'update');
?>
<?php if ($cpb_ring || $cpb_graf): ?>
<section class="simas-section-summary" data-portal-section="ringkasan_provinsi" data-portal-cols="<?= e($sec_cols ?: '4') ?>">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <div class="text-center mb-4 simas-reveal">
      <span class="simas-section-eyebrow"><i class="fa-solid fa-layer-group"></i>Ringkasan Data Provinsi</span>
      <h2 class="simas-section-heading mb-2">Tipologi, Cakupan Wilayah &amp; Update Terbaru</h2>
    </div>

    <?php if ($cpb_ring): ?>
    <div class="row g-3 g-lg-4">
      <?php foreach ($rg_order as $rg_key): ?>
        <?php if ($rg_key === 'data_masjid'): ?>
          <div class="<?= $rg_col ?> simas-reveal" data-portal-card="data_masjid">
            <div class="simas-summary-card summary-emerald">
              <div class="simas-summary-bar" style="background:linear-gradient(90deg,#0d9488,#005f54);"></div>
              <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                  <div><h3 class="h6 fw-bold mb-0" style="color:#004d44;">Data Masjid</h3><small class="text-muted">Distribusi per tipologi</small></div>
                  <span class="rounded-4 d-inline-flex align-items-center justify-content-center shadow-sm" style="width:42px;height:42px;background:linear-gradient(135deg,#0d9488,#005f54);color:#ffffff;"><i class="fa-solid fa-mosque"></i></span>
                </div>
                <div class="d-grid gap-1 flex-grow-1">
                  <?php foreach ($stats['tipologi_masjid'] as $tm):
                    $dot = isset($tip_color_map[(int)$tm->id]) ? $tip_color_map[(int)$tm->id] : '#00897B';
                  ?>
                    <a href="<?= site_url('profil/masjid?tipologi_id=' . (int)$tm->id) ?>" class="simas-tip-row">
                      <span class="d-flex align-items-center gap-2 min-w-0"><span class="simas-color-dot" style="background:<?= e($dot) ?>;"></span><span class="text-truncate"><?= e($tm->nama) ?></span></span>
                      <strong class="tabular-nums flex-shrink-0" style="color:#005f54;"><?= format_angka($tm->total) ?></strong>
                    </a>
                  <?php endforeach; ?>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top border-success-subtle fw-bold small">
                  <span style="color:#004d44;">Total Masjid</span>
                  <span class="badge rounded-pill px-3 py-2 shadow-sm" style="background:linear-gradient(135deg,#0d9488,#005f54);"><?= format_angka($stats['total_masjid']) ?></span>
                </div>
              </div>
            </div>
          </div>
        <?php elseif ($rg_key === 'data_mushalla'): ?>
          <div class="<?= $rg_col ?> simas-reveal" data-portal-card="data_mushalla">
            <div class="simas-summary-card summary-amber">
              <div class="simas-summary-bar" style="background:linear-gradient(90deg,#f59e0b,#c8941a);"></div>
              <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                  <div><h3 class="h6 fw-bold mb-0" style="color:#7a5508;">Data Mushalla</h3><small class="text-muted">Distribusi per tipologi</small></div>
                  <span class="rounded-4 d-inline-flex align-items-center justify-content-center shadow-sm" style="width:42px;height:42px;background:linear-gradient(135deg,#f59e0b,#b47709);color:#ffffff;"><i class="fa-solid fa-star-and-crescent"></i></span>
                </div>
                <div class="d-grid gap-1 flex-grow-1">
                  <?php foreach ($stats['tipologi_mushalla'] as $tmu):
                    $dot = isset($tip_color_map[(int)$tmu->id]) ? $tip_color_map[(int)$tmu->id] : '#C8941A';
                  ?>
                    <a href="<?= site_url('profil/mushalla?tipologi_id=' . (int)$tmu->id) ?>" class="simas-tip-row">
                      <span class="d-flex align-items-center gap-2 min-w-0"><span class="simas-color-dot" style="background:<?= e($dot) ?>;"></span><span class="text-truncate"><?= e($tmu->nama) ?></span></span>
                      <strong class="tabular-nums flex-shrink-0" style="color:#8b6914;"><?= format_angka($tmu->total) ?></strong>
                    </a>
                  <?php endforeach; ?>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top border-warning-subtle fw-bold small">
                  <span style="color:#7a5508;">Total Mushalla</span>
                  <span class="badge rounded-pill px-3 py-2 shadow-sm" style="background:linear-gradient(135deg,#e8a820,#b47709); color:#fff;"><?= format_angka($stats['total_mushalla']) ?></span>
                </div>
              </div>
            </div>
          </div>
        <?php elseif ($rg_key === 'cakupan'): ?>
          <div class="<?= $rg_col ?> simas-reveal" data-portal-card="cakupan">
            <div class="simas-summary-card summary-coral">
              <div class="simas-summary-bar" style="background:linear-gradient(90deg,#ea580c,#fb923c);"></div>
              <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                  <div><h3 class="h6 fw-bold mb-0" style="color:#9a3412;">Cakupan Wilayah</h3><small class="text-muted">Provinsi Kalimantan Tengah</small></div>
                  <span class="rounded-4 d-inline-flex align-items-center justify-content-center shadow-sm" style="width:42px;height:42px;background:linear-gradient(135deg,#ea580c,#c2410c);color:#ffffff;"><i class="fa-solid fa-map-pin"></i></span>
                </div>
                <div class="d-grid gap-3 flex-grow-1 align-content-start">
                  <div class="p-2 px-3 rounded-4 bg-white bg-opacity-75 border border-light">
                    <div class="d-flex justify-content-between small mb-1"><span class="fw-semibold">Kabupaten / Kota</span><span class="tabular-nums"><strong><?= $cov_kab[0] ?></strong> / <?= $cov_kab[1] ?> <span class="text-success fw-bold">(<?= $pct_kab ?>%)</span></span></div>
                    <div class="progress" style="height:8px; border-radius:99px;"><div class="progress-bar" style="width:<?= $pct_kab ?>%; background:linear-gradient(90deg,#0d9488,#005f54);"></div></div>
                  </div>
                  <div class="p-2 px-3 rounded-4 bg-white bg-opacity-75 border border-light">
                    <div class="d-flex justify-content-between small mb-1"><span class="fw-semibold">Kecamatan Terdata</span><span class="tabular-nums"><strong><?= $cov_kec[0] ?></strong> / <?= $cov_kec[1] ?> <span class="fw-bold" style="color:#c8941a;">(<?= $pct_kec ?>%)</span></span></div>
                    <div class="progress" style="height:8px; border-radius:99px;"><div class="progress-bar" style="width:<?= $pct_kec ?>%; background:linear-gradient(90deg,#f59e0b,#c8941a);"></div></div>
                  </div>
                  <div class="p-2 px-3 rounded-4 bg-white bg-opacity-75 border border-light">
                    <div class="d-flex justify-content-between small mb-1"><span class="fw-semibold">Kelurahan / Desa</span><span class="tabular-nums"><strong><?= $cov_kel[0] ?></strong> / <?= $cov_kel[1] ?> <span class="fw-bold" style="color:#0277bd;">(<?= $pct_kel ?>%)</span></span></div>
                    <div class="progress" style="height:8px; border-radius:99px;"><div class="progress-bar" style="width:<?= $pct_kel ?>%; background:linear-gradient(90deg,#0284c7,#38bdf8);"></div></div>
                  </div>
                </div>
                <div class="pt-3 mt-3 border-top border-warning-subtle">
                  <a href="<?= site_url('statistik') ?>" class="btn btn-light btn-sm w-100 fw-bold shadow-sm rounded-pill border" style="color:#9a3412;">Lihat Rekap &amp; Drill-Down &rarr;</a>
                </div>
              </div>
            </div>
          </div>
        <?php elseif ($rg_key === 'update'): ?>
          <div class="<?= $rg_col ?> simas-reveal" data-portal-card="update">
            <div class="simas-summary-card summary-sky">
              <div class="simas-summary-bar" style="background:linear-gradient(90deg,#0284c7,#38bdf8);"></div>
              <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                  <div><h3 class="h6 fw-bold mb-0" style="color:#075985;">Update Terbaru</h3><small class="text-muted">Profil baru terverifikasi</small></div>
                  <span class="badge rounded-pill d-inline-flex align-items-center gap-1 px-2 py-1 shadow-sm" style="background:#ffffff; color:#047857; border:1px solid #a7f3d0; font-size:0.72rem;"><span class="simas-live-dot"></span>Live</span>
                </div>
                <ul class="nav nav-pills nav-fill gap-1 mb-3" role="tablist">
                  <li class="nav-item"><button class="nav-link active py-1 small fw-semibold" data-bs-toggle="pill" data-bs-target="#tabLatestMasjid" type="button">Masjid</button></li>
                  <li class="nav-item"><button class="nav-link py-1 small fw-semibold" data-bs-toggle="pill" data-bs-target="#tabLatestMushalla" type="button">Mushalla</button></li>
                </ul>
                <div class="tab-content flex-grow-1">
                  <div class="tab-pane fade show active" id="tabLatestMasjid">
                    <div class="d-grid gap-1">
                      <?php if (empty($latest_masjid)): ?>
                        <div class="small text-muted text-center py-3">Belum ada masjid terbaru.</div>
                      <?php else: foreach ($latest_masjid as $lm): ?>
                        <a href="<?= e(masjid_public_url($lm)) ?>" class="simas-tip-row">
                          <div class="text-truncate pe-2"><div class="fw-semibold text-truncate" style="font-size:0.83rem;"><?= e($lm->nama) ?></div><div class="text-muted text-truncate" style="font-size:0.72rem;"><?= e($lm->kabupaten_nama) ?></div></div>
                          <i class="fa-solid fa-angle-right text-muted small flex-shrink-0"></i>
                        </a>
                      <?php endforeach; endif; ?>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="tabLatestMushalla">
                    <div class="d-grid gap-1">
                      <?php if (empty($latest_mushalla)): ?>
                        <div class="small text-muted text-center py-3">Belum ada mushalla terbaru.</div>
                      <?php else: foreach ($latest_mushalla as $lmu): ?>
                        <a href="<?= e(masjid_public_url($lmu)) ?>" class="simas-tip-row">
                          <div class="text-truncate pe-2"><div class="fw-semibold text-truncate" style="font-size:0.83rem;"><?= e($lmu->nama) ?></div><div class="text-muted text-truncate" style="font-size:0.72rem;"><?= e($lmu->kabupaten_nama) ?></div></div>
                          <i class="fa-solid fa-angle-right text-muted small flex-shrink-0"></i>
                        </a>
                      <?php endforeach; endif; ?>
                    </div>
                  </div>
                </div>
                <div class="small text-muted text-center pt-2 mt-2 border-top border-info-subtle" style="font-size:0.75rem;">5 profil terverifikasi terbaru</div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Bar Chart -->
    <?php if ($cpb_graf): ?>
    <div class="card simas-chart-card mt-4 simas-reveal">
      <div class="card-body p-3 p-lg-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h3 class="h6 fw-bold mb-0" style="color:#004d44;"><i class="fa-solid fa-chart-column me-2" style="color:#00897b;"></i>Grafik Sebaran Masjid &amp; Mushalla per 14 Kabupaten/Kota</h3>
            <small class="text-muted">Perbandingan jumlah Masjid dan Mushalla terverifikasi di Kalimantan Tengah</small>
          </div>
          <a href="<?= site_url('statistik') ?>" class="btn btn-simas-frost btn-sm fw-semibold rounded-pill px-3"><i class="fa-solid fa-table me-1"></i>Tabel Statistik Lengkap</a>
        </div>
        <div style="position:relative; height:310px;"><canvas id="chartSebaranKabKota"></canvas></div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
<?php break;

case 'peta_sebaran': ?>
<!-- 5. PETA SEBARAN INTERAKTIF -->
<?php if (card_enabled('card_pub_peta', 'public')): ?>
<section class="py-5 bg-white" data-portal-section="peta_sebaran">
  <div class="container-xxl px-3 px-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 simas-reveal">
      <div>
        <span class="simas-section-eyebrow"><i class="fa-solid fa-map-location-dot"></i>Peta Geografis</span>
        <h2 class="simas-section-heading mb-1">Sebaran Masjid &amp; Mushalla Kalimantan Tengah</h2>
        <p class="text-muted small mb-0">Filter berdasarkan Kabupaten/Kota, Kecamatan, Kelurahan, tipe, tipologi, atau status tanah.</p>
      </div>
      <a href="<?= site_url('peta') ?>" class="btn btn-simas-teal btn-simas-shimmer btn-sm px-3 py-2"><i class="fa-solid fa-expand me-1"></i>Buka Peta Layar Penuh</a>
    </div>

    <div class="simas-map-panel simas-reveal">
      <div class="simas-map-filter-head">
        <div class="d-flex align-items-center gap-2 fw-bold" style="color:#004d44;">
          <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#e6f6f3;color:#00796b;">
            <i class="fa-solid fa-filter"></i>
          </span>
          <span>Filter Data Peta</span>
        </div>
        <span class="badge rounded-pill px-3 py-2 fw-bold" id="homeMapCount" style="background:#e6f6f3; color:#00695c; border:1px solid #b2dfdb;">
          <span class="simas-live-dot me-1"></span>Memuat...
        </span>
      </div>

      <div class="simas-map-filter-body">
        <form id="homeMapFilter">
          <div class="row g-3">
            <div class="col-md-4">
              <label for="hmKab" class="form-label">Kabupaten / Kota</label>
              <select id="hmKab" class="form-select">
                <option value="">Seluruh Kalteng (14)</option>
                <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>"><?= e($k->nama) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label for="hmKec" class="form-label">Kecamatan</label>
              <select id="hmKec" class="form-select"><option value="">Pilih kabupaten dulu</option></select>
            </div>
            <div class="col-md-4">
              <label for="hmKel" class="form-label">Kelurahan / Desa</label>
              <select id="hmKel" class="form-select"><option value="">Pilih kecamatan dulu</option></select>
            </div>

            <div class="col-md-4">
              <label for="hmJenis" class="form-label">Tipe</label>
              <select id="hmJenis" class="form-select">
                <option value="">Masjid &amp; Mushalla</option>
                <option value="Masjid">Masjid</option>
                <option value="Mushalla">Mushalla</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="hmTipologi" class="form-label">Tipologi</label>
              <select id="hmTipologi" class="form-select">
                <option value="">Semua Tipologi</option>
                <?php foreach ($tipologis as $tp): ?><option value="<?= (int)$tp->id ?>" data-jenis="<?= e($tp->jenis) ?>"><?= e($tp->nama) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label for="hmStatusTanah" class="form-label">Status Tanah</label>
              <select id="hmStatusTanah" class="form-select">
                <option value="">Pilih Status Tanah</option>
                <?php foreach ($status_tanah as $st): ?><option value="<?= (int)$st->id ?>"><?= e($st->nama) ?></option><?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
            <div class="d-flex flex-wrap align-items-center gap-1 small text-muted">
              <span class="me-1"><i class="fa-solid fa-circle-info text-success me-1"></i>Fokus cepat:</span>
              <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 hm-quick" data-kab="1" data-kec="">Palangka Raya</button>
              <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 hm-quick" data-kab="1" data-kec="1">Kec. Jekan Raya</button>
            </div>
            <div class="d-flex gap-2">
              <button type="button" id="hmReset" class="btn btn-outline-secondary btn-sm px-3"><i class="fa-solid fa-rotate-left me-1"></i>Reset</button>
              <button type="submit" class="btn btn-simas-teal btn-sm px-4 fw-bold"><i class="fa-solid fa-layer-group me-1"></i>Tampilkan Data</button>
            </div>
          </div>
        </form>
      </div>

      <div id="homeMapSebaran" class="simas-map-embed" style="border-radius:0; border:none; height:450px;"></div>

      <div class="simas-map-legend-bar">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2">
          <div class="d-grid gap-1">
            <div class="simas-map-legend-row">
              <span class="simas-map-legend-label">Legend Masjid</span>
              <?php foreach ($tip_masjid_all as $tm): ?><span class="simas-map-legend-chip"><span class="simas-color-dot" style="background:<?= e($tm->warna ?: '#00897B') ?>;"></span><?= e(str_replace('Masjid ', '', $tm->nama)) ?></span><?php endforeach; ?>
            </div>
            <div class="simas-map-legend-row">
              <span class="simas-map-legend-label">Legend Mushalla</span>
              <?php foreach ($tip_mushalla_all as $tmu): ?><span class="simas-map-legend-chip"><span class="simas-color-dot" style="background:<?= e($tmu->warna ?: '#E8A820') ?>;"></span><?= e(str_replace('Mushalla ', '', $tmu->nama)) ?></span><?php endforeach; ?>
            </div>
          </div>
          <div class="small text-muted text-nowrap">
            <i class="fa-solid fa-location-dot me-1"></i>Klik marker untuk detail &bull; Scroll untuk zoom
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
<?php break;

case 'cek_terdaftar': ?>
<!-- 6. SUDAHKAH MASJID / MUSHALLA ANDA TERDAFTAR? -->
<?php if (card_enabled('card_pub_cta', 'public')):
  $ck_row_cls   = ($sec_layout === 'row-reverse') ? 'flex-lg-row-reverse' : '';
  $ck_left_col  = ($sec_layout === 'column') ? 'col-12' : 'col-lg-5';
  $ck_right_col = ($sec_layout === 'column') ? 'col-12' : 'col-lg-7';
?>
<section class="py-5" id="secCekTerdaftar" data-portal-section="cek_terdaftar" data-portal-layout="<?= e($sec_layout) ?>" style="background:linear-gradient(180deg, #f5fbf9 0%, #ffffff 100%);">
  <div class="container-xxl px-3 px-lg-4">
    <div class="row g-4 g-lg-5 align-items-center simas-reveal <?= $ck_row_cls ?>">
      <div class="<?= $ck_left_col ?>">
        <div class="simas-reg-illus-card">
          <svg viewBox="0 0 260 215" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%; max-width:255px; height:auto;" aria-hidden="true">
            <rect x="44" y="54" width="22" height="128" rx="3" fill="#f6d5a4"/>
            <rect x="40" y="92" width="30" height="8" rx="3" fill="#e2b478"/>
            <rect x="40" y="50" width="30" height="7" rx="3" fill="#e2b478"/>
            <path d="M44 50 L55 18 L66 50 Z" fill="#f59e0b"/>
            <rect x="54" y="10" width="2" height="10" fill="#d97706"/>
            <path d="M84 108 C84 54, 186 54, 186 108 Z" fill="url(#regDomeGrad)"/>
            <rect x="134" y="34" width="2.5" height="22" fill="#d97706"/>
            <circle cx="135" cy="33" r="4" fill="#f59e0b"/>
            <rect x="74" y="106" width="122" height="76" rx="5" fill="#f6d5a4"/>
            <rect x="28" y="168" width="204" height="16" rx="4" fill="#e6be85"/>
            <path d="M112 182 V136 C112 122, 158 122, 158 136 V182 Z" fill="#8d7265"/>
            <path d="M123 182 V146 C123 137, 147 137, 147 146 V182 Z" fill="#5e4b43"/>
            <path d="M88 156 V134 C88 128, 102 128, 102 134 V156 Z" fill="#9c8273"/>
            <path d="M168 156 V134 C168 128, 182 128, 182 134 V156 Z" fill="#9c8273"/>
            <defs>
              <linearGradient id="regDomeGrad" x1="84" y1="54" x2="186" y2="108" gradientUnits="userSpaceOnUse">
                <stop stop-color="#fbbf24"/>
                <stop offset="1" stop-color="#d97706"/>
              </linearGradient>
            </defs>
          </svg>
        </div>
      </div>

      <div class="<?= $ck_right_col ?>">
        <h2 class="fw-bold mb-2" style="font-size:clamp(1.6rem, 2.8vw, 2.25rem); letter-spacing:-0.025em; color:#0f2924; line-height:1.2;">
          Sudahkah Masjid/Mushalla<br><span style="color:#00695c;">Anda Terdaftar?</span>
        </h2>
        <p class="text-secondary mb-4" style="font-size:0.95rem; line-height:1.65;">
          Jika belum, daftarkan segera Masjid dan Mushalla Anda melalui <strong>PD DMI Kabupaten/Kota</strong> atau Sekretariat <strong>PW DMI Prov Kalteng</strong> dengan menyiapkan dokumen berikut:
        </p>

        <div class="d-grid gap-3 mb-4">
          <div class="simas-reg-doc-row doc-teal">
            <div class="d-flex align-items-center gap-3">
              <span class="simas-reg-doc-icon" style="background:linear-gradient(135deg,#0d9488,#0f766e);"><i class="fa-solid fa-file-lines"></i></span>
              <div>
                <div class="fw-bold small text-dark">SK Pendirian Masjid / Mushalla</div>
                <div class="text-muted" style="font-size:0.79rem;">Surat Keputusan Pendirian resmi Masjid atau Mushalla dari pihak berwenang</div>
              </div>
            </div>
            <i class="fa-solid fa-arrow-right text-muted opacity-50"></i>
          </div>

          <div class="simas-reg-doc-row doc-gold">
            <div class="d-flex align-items-center gap-3">
              <span class="simas-reg-doc-icon" style="background:linear-gradient(135deg,#d99b16,#b47709);"><i class="fa-solid fa-users-rectangle"></i></span>
              <div>
                <div class="fw-bold small text-dark">SK Pengurus / Takmir</div>
                <div class="text-muted" style="font-size:0.79rem;">Surat Keputusan susunan Pengurus / DKM / Takmir Masjid atau Mushalla yang berlaku</div>
              </div>
            </div>
            <i class="fa-solid fa-arrow-right text-muted opacity-50"></i>
          </div>

          <div class="simas-reg-doc-row doc-blue">
            <div class="d-flex align-items-center gap-3">
              <span class="simas-reg-doc-icon" style="background:linear-gradient(135deg,#0284c7,#0369a1);"><i class="fa-solid fa-sitemap"></i></span>
              <div>
                <div class="fw-bold small text-dark">Koordinasi PD DMI Kabupaten / Kota</div>
                <div class="text-muted" style="font-size:0.79rem;">Hubungi pengurus PD DMI Kab/Kota setempat untuk pendaftaran awal &amp; link tindak lanjut akun masjid</div>
              </div>
            </div>
            <i class="fa-solid fa-arrow-right text-muted opacity-50"></i>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="btn btn-outline-success fw-bold px-4 py-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#modalCekIdMasjid">
            <i class="fa-solid fa-qrcode me-2"></i>Cek ID Masjid / Mushalla
          </button>
          <a href="<?= site_url('struktur-organisasi') ?>" class="btn btn-simas-teal btn-simas-shimmer fw-bold px-4 py-2 rounded-pill">
            <i class="fa-solid fa-circle-plus me-2"></i>Daftar Masjid / Mushalla &rarr;
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
<?php break;

case 'alur_pendaftaran': ?>
<!-- 6B. PILIH TIPE, PERSYARATAN & ALUR PENDAFTARAN 6 TAHAP + CEK ID -->
<?php if (!empty($public_alur_enabled) && card_enabled('card_pub_alur_daftar', 'public')):
  $daftar_pddmi_url = site_url('struktur-organisasi');
  $al_row_cls = ($sec_layout === 'row-reverse') ? 'flex-md-row-reverse' : '';
  $al_col     = ($sec_layout === 'column') ? 'col-12' : 'col-md-6';
?>
<section class="simas-alur-section" id="secAlurPendaftaran" data-portal-section="alur_pendaftaran" data-portal-layout="<?= e($sec_layout) ?>">
  <div class="container-xxl px-3 px-lg-4">
    <!-- A. Pilih Tipe yang akan Didaftarkan -->
    <div class="text-center mb-4 simas-reveal">
      <span class="simas-section-eyebrow"><i class="fa-solid fa-compass"></i>Langkah Awal</span>
      <h2 class="simas-section-heading mb-1">Pilih Tipe yang akan <span style="color:#00695c;">Didaftarkan</span></h2>
      <p class="text-muted small mb-0">Klik Mulai Daftar untuk memilih PD DMI Kabupaten/Kota sesuai wilayah Anda beserta informasi pengurusnya</p>
    </div>

    <div class="row g-4 mb-5 simas-reveal <?= $al_row_cls ?>">
      <div class="<?= $al_col ?>">
        <div class="simas-type-card type-masjid">
          <div>
            <span class="simas-type-icon-box"><i class="fa-solid fa-mosque"></i></span>
            <h3 class="h3 fw-bold text-white mb-2">Daftar Masjid</h3>
            <p class="small mb-4" style="color:rgba(255,255,255,0.85); max-width:390px;">Untuk bangunan ibadah utama dengan kapasitas besar, penyelenggaraan Shalat Jumat, dan fasilitas lengkap.</p>
          </div>
          <div>
            <a href="<?= $daftar_pddmi_url ?>" class="btn btn-light fw-bold px-4 py-2 rounded-pill" style="color:#004d44;">
              Mulai Daftar &rarr;
            </a>
          </div>
        </div>
      </div>

      <div class="<?= $al_col ?>">
        <div class="simas-type-card type-mushalla">
          <div>
            <span class="simas-type-icon-box"><i class="fa-solid fa-star-and-crescent"></i></span>
            <h3 class="h3 fw-bold text-white mb-2">Daftar Mushalla</h3>
            <p class="small mb-4" style="color:rgba(255,255,255,0.88); max-width:390px;">Untuk tempat ibadah berskala kecil seperti langgar, surau, mushalla perumahan, perkantoran, atau ruang shalat.</p>
          </div>
          <div>
            <a href="<?= $daftar_pddmi_url ?>" class="btn btn-light fw-bold px-4 py-2 rounded-pill" style="color:#8d6107;">
              Mulai Daftar &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- B. Persyaratan Dokumen Pendaftaran (SK Pendirian & SK Pengurus) -->
    <div class="text-center mb-4 pt-2 simas-reveal">
      <span class="simas-section-eyebrow" style="background:rgba(232,168,32,0.16); color:#8d6107;"><i class="fa-solid fa-clipboard-list"></i>Persiapan Dokumen</span>
      <h2 class="simas-section-heading mb-1">Persyaratan <span style="color:#00695c;">Pendaftaran</span></h2>
      <p class="text-muted small mb-0">Siapkan dokumen utama berikut sebelum menghubungi PD DMI Kabupaten/Kota setempat</p>
    </div>

    <div class="row g-3 justify-content-center mb-5 simas-reveal">
      <div class="col-md-6 col-lg-5">
        <div class="simas-step-num-card">
          <span class="simas-step-watermark">01</span>
          <span class="rounded-4 d-inline-flex align-items-center justify-content-center mb-3" style="width:44px;height:44px;background:#e6f6f3;color:#00695c;"><i class="fa-solid fa-file-lines fa-lg"></i></span>
          <h3 class="h6 fw-bold mb-1 text-dark">SK Pendirian</h3>
          <p class="small text-muted mb-0">Surat Keputusan Pendirian Masjid / Mushalla sebagai dokumen dasar legalitas tempat ibadah.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-5">
        <div class="simas-step-num-card">
          <span class="simas-step-watermark">02</span>
          <span class="rounded-4 d-inline-flex align-items-center justify-content-center mb-3" style="width:44px;height:44px;background:#fff8e1;color:#b47709;"><i class="fa-solid fa-users-rectangle fa-lg"></i></span>
          <h3 class="h6 fw-bold mb-1 text-dark">SK Pengurus</h3>
          <p class="small text-muted mb-0">Surat Keputusan penetapan susunan Pengurus / Takmir Masjid atau Mushalla yang masih berlaku.</p>
        </div>
      </div>
    </div>

    <!-- C. Alur Pendaftaran Zig-Zag Timeline (6 Tahap Resmi) -->
    <div class="text-center mb-4 pt-2 simas-reveal">
      <span class="simas-section-eyebrow"><i class="fa-solid fa-diagram-project"></i>Proses Pendaftaran</span>
      <h2 class="simas-section-heading mb-1">Alur <span style="color:#00695c;">Pendaftaran</span></h2>
      <p class="text-muted small mb-0">6 langkah mudah mendaftarkan Masjid/Mushalla hingga tampil di Portal PW DMI Prov Kalteng</p>
    </div>

    <div class="simas-timeline mb-5 simas-reveal">
      <div class="simas-tl-row is-left">
        <div class="simas-tl-card">
          <span class="simas-step-watermark" style="font-size:2.2rem;">01</span>
          <span class="badge bg-success-subtle text-success border mb-2">Tahap 1</span>
          <h3 class="h6 fw-bold text-dark mb-1">Pilih PD DMI Kabupaten / Kota</h3>
          <p class="small text-muted mb-0">Klik <strong>Mulai Daftar</strong> untuk diarahkan ke pilihan PD DMI Kab/Kota sesuai domisili, lengkap dengan informasi pengurus &amp; kontak sekretariat.</p>
        </div>
        <div class="simas-tl-dot"><i class="fa-solid fa-sitemap"></i><span class="simas-tl-badge">1</span></div>
      </div>

      <div class="simas-tl-row is-right">
        <div class="simas-tl-dot"><i class="fa-solid fa-file-shield"></i><span class="simas-tl-badge">2</span></div>
        <div class="simas-tl-card">
          <span class="simas-step-watermark" style="font-size:2.2rem;">02</span>
          <span class="badge bg-success-subtle text-success border mb-2">Tahap 2</span>
          <h3 class="h6 fw-bold text-dark mb-1">Siapkan Dokumen (SK Pendirian &amp; SK Pengurus)</h3>
          <p class="small text-muted mb-0">Serahkan atau sampaikan berkas persyaratan berupa <strong>SK Pendirian</strong> dan <strong>SK Pengurus</strong> Masjid/Mushalla kepada PD DMI Kab/Kota.</p>
        </div>
      </div>

      <div class="simas-tl-row is-left">
        <div class="simas-tl-card">
          <span class="simas-step-watermark" style="font-size:2.2rem;">03</span>
          <span class="badge bg-success-subtle text-success border mb-2">Tahap 3</span>
          <h3 class="h6 fw-bold text-dark mb-1">PD DMI Kota Mendaftarkan di Website</h3>
          <p class="small text-muted mb-0">Admin PD DMI Kabupaten/Kota menginput pendaftaran awal Masjid/Mushalla Anda ke dalam website PW DMI Prov Kalteng.</p>
        </div>
        <div class="simas-tl-dot"><i class="fa-solid fa-laptop-file"></i><span class="simas-tl-badge">3</span></div>
      </div>

      <div class="simas-tl-row is-right">
        <div class="simas-tl-dot"><i class="fa-solid fa-link"></i><span class="simas-tl-badge">4</span></div>
        <div class="simas-tl-card">
          <span class="simas-step-watermark" style="font-size:2.2rem;">04</span>
          <span class="badge bg-success-subtle text-success border mb-2">Tahap 4</span>
          <h3 class="h6 fw-bold text-dark mb-1">PD DMI Kota Mengirim Link Tindak Lanjut</h3>
          <p class="small text-muted mb-0">Setelah diverifikasi, PD DMI Kab/Kota mengirimkan <strong>link tindak lanjut pendaftaran</strong> &amp; pembuatan akun resmi Pengurus Masjid.</p>
        </div>
      </div>

      <div class="simas-tl-row is-left">
        <div class="simas-tl-card">
          <span class="simas-step-watermark" style="font-size:2.2rem;">05</span>
          <span class="badge bg-success-subtle text-success border mb-2">Tahap 5</span>
          <h3 class="h6 fw-bold text-dark mb-1">Pengurus Masjid Melengkapi Data &amp; Kepengurusan</h3>
          <p class="small text-muted mb-0">Pengurus Masjid masuk ke akun takmir untuk melengkapi informasi profil masjid, titik lokasi, foto bangunan, serta data kepengurusan &amp; marbot.</p>
        </div>
        <div class="simas-tl-dot"><i class="fa-solid fa-user-pen"></i><span class="simas-tl-badge">5</span></div>
      </div>

      <div class="simas-tl-row is-right">
        <div class="simas-tl-dot"><i class="fa-solid fa-circle-check"></i><span class="simas-tl-badge">6</span></div>
        <div class="simas-tl-card">
          <span class="simas-step-watermark" style="font-size:2.2rem;">06</span>
          <span class="badge bg-success-subtle text-success border mb-2">Tahap 6</span>
          <h3 class="h6 fw-bold text-dark mb-1">Data Masjid Terisi &amp; Tampil di Portal</h3>
          <p class="small text-muted mb-0">Data Masjid/Mushalla Anda telah lengkap, terverifikasi resmi, dan langsung dapat dilihat oleh jamaah di Portal PW DMI Prov Kalteng.</p>
        </div>
      </div>
    </div>

    <!-- D. Dark Emerald Banner "Sudah Pernah Mendaftar?" + Bar "Butuh Bantuan?" -->
    <div class="simas-cekid-banner mb-3 simas-reveal">
      <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3 shadow" style="width:54px;height:54px;background:linear-gradient(135deg,#fbbf24,#d97706);color:#1c1200;font-size:1.45rem;">
        <i class="fa-regular fa-circle-check"></i>
      </div>
      <h3 class="h3 fw-bold text-white mb-2">Sudah Pernah Mendaftar?</h3>
      <p class="small mb-4 mx-auto" style="color:rgba(255,255,255,0.85); max-width:460px;">
        Cek apakah ID Masjid/Mushalla Anda sudah terdaftar dan terverifikasi dalam sistem PW DMI Prov Kalteng.
      </p>
      <button type="button" class="btn btn-light fw-bold px-4 py-2 rounded-pill shadow-sm" style="color:#004d44;" data-bs-toggle="modal" data-bs-target="#modalCekIdMasjid">
        <i class="fa-solid fa-location-dot me-2 text-success"></i>Cek ID Sekarang &rarr;
      </button>
    </div>

    <a href="<?= site_url('struktur-organisasi') ?>" class="simas-help-bar simas-reveal">
      <div class="d-flex align-items-center gap-3">
        <span class="rounded-4 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px;background:linear-gradient(135deg,#0d9488,#005f54);color:#ffffff;">
          <i class="fa-solid fa-phone"></i>
        </span>
        <div>
          <div class="fw-bold small text-dark">Butuh Bantuan Pendaftaran?</div>
          <div class="text-muted" style="font-size:0.78rem;">Lihat daftar pengurus &amp; kontak resmi PD DMI Kabupaten/Kota atau Sekretariat PW DMI Prov Kalteng</div>
        </div>
      </div>
      <i class="fa-solid fa-arrow-right text-success"></i>
    </a>
  </div>
</section>
<?php endif; ?>
<?php break;

case 'gamifikasi': ?>
<!-- 6C. APRESIASI TRANSPARANSI & DATA TERLENGKAP (GAMIFIKASI RINGAN) -->
<?php if (!empty($public_gamifikasi_enabled) && !empty($gamifikasi_top) && card_enabled('card_pub_gamifikasi', 'public')):
  $gm_col = ($sec_cols === '1') ? 'col-12' : (($sec_cols === '2') ? 'col-md-6' : (($sec_cols === '3') ? 'col-md-6 col-lg-4' : 'col-md-6 col-xl-3'));
?>
<section class="py-5 border-top simas-award-section" id="secGamifikasiPublik" data-portal-section="gamifikasi" data-portal-cols="<?= e($sec_cols ?: '4') ?>">
  <div class="container-xxl px-3 px-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 simas-reveal">
      <div>
        <span class="simas-section-eyebrow" style="background:rgba(232,168,32,0.18); color:#8d6107;"><i class="fa-solid fa-trophy"></i>Transparansi &amp; Apresiasi</span>
        <h2 class="simas-section-heading mb-1">Masjid Teraktif &amp; Data Terlengkap Kalteng</h2>
        <p class="text-muted small mb-0">Apresiasi bagi takmir yang rutin melaporkan buku kas masjid, mengisi agenda kajian, dan melengkapi profil.</p>
      </div>
      <a href="<?= site_url('statistik') ?>" class="btn btn-simas-teal btn-sm rounded-pill px-4">Lihat Peringkat Lengkap &rarr;</a>
    </div>
    <div class="row g-4">
      <?php foreach ($gamifikasi_top as $gi => $gm):
        $rk_cls = ($gi === 0) ? 'rank-1' : (($gi === 1) ? 'rank-2' : (($gi === 2) ? 'rank-3' : ''));
        $rk_bg  = ($gi === 0) ? 'linear-gradient(135deg,#f59e0b,#d97706); color:#fff;' : (($gi === 1) ? 'linear-gradient(135deg,#0d9488,#0f766e); color:#fff;' : (($gi === 2) ? 'linear-gradient(135deg,#ea580c,#c2410c); color:#fff;' : 'background:#0f172a; color:#fff;'));
        $rk_ico = ($gi === 0) ? 'fa-crown' : 'fa-medal';
        $has_foto = !empty($gm->cnt_foto) && (int)$gm->cnt_foto > 0;
        $has_sdm  = !empty($gm->cnt_sdm) && (int)$gm->cnt_sdm > 0;
        $has_kas  = !empty($gm->cnt_kas) && (int)$gm->cnt_kas > 0;
        $has_keg  = !empty($gm->cnt_keg) && (int)$gm->cnt_keg > 0;
        $bar_w    = max(6, (int)$gm->skor_kelengkapan);
      ?>
        <div class="<?= $gm_col ?> simas-reveal">
          <a href="<?= e(masjid_public_url($gm)) ?>" class="simas-award-card <?= $rk_cls ?>">
            <div class="simas-award-banner">
              <img src="<?= e(foto_url($gm->foto_utama)) ?>" alt="<?= e($gm->nama) ?>" loading="lazy">
              <span class="simas-award-rank-pill" style="<?= $rk_bg ?>">
                <i class="fa-solid <?= $rk_ico ?>"></i>Peringkat #<?= $gi + 1 ?>
              </span>
              <span class="simas-award-score-pill"><?= (int)$gm->skor_kelengkapan ?>%</span>
            </div>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <div class="mb-1">
                <span class="badge rounded-pill" style="background:rgba(0,105,92,0.1); color:#005f54; font-size:0.7rem;"><?= e($gm->tipologi_nama ?: $gm->jenis) ?></span>
              </div>
              <h3 class="h6 fw-bold text-dark mb-1 text-truncate" title="<?= e($gm->nama) ?>"><?= e($gm->nama) ?></h3>
              <div class="text-muted text-truncate mb-3" style="font-size:0.76rem;"><i class="fa-solid fa-location-dot text-success me-1"></i><?= e($gm->kabupaten_nama) ?></div>

              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:0.72rem;">
                  <span class="fw-semibold text-secondary">Kelengkapan Profil</span>
                  <strong class="text-success"><?= (int)$gm->skor_kelengkapan ?>%</strong>
                </div>
                <div class="progress" style="height:7px; border-radius:99px; background:rgba(15,23,42,0.08);">
                  <div class="progress-bar" style="width:<?= $bar_w ?>%; border-radius:99px; background:linear-gradient(90deg,#0d9488,#f59e0b);"></div>
                </div>
              </div>

              <div class="d-flex flex-wrap gap-1 mb-2">
                <span class="simas-award-chip <?= $has_foto ? 'is-done' : 'is-pending' ?>"><i class="fa-solid <?= $has_foto ? 'fa-check' : 'fa-minus' ?>"></i>Foto</span>
                <span class="simas-award-chip <?= $has_sdm ? 'is-done' : 'is-pending' ?>"><i class="fa-solid <?= $has_sdm ? 'fa-check' : 'fa-minus' ?>"></i>SDM</span>
                <span class="simas-award-chip <?= $has_kas ? 'is-done' : 'is-pending' ?>"><i class="fa-solid <?= $has_kas ? 'fa-check' : 'fa-minus' ?>"></i>Kas</span>
                <span class="simas-award-chip <?= $has_keg ? 'is-done' : 'is-pending' ?>"><i class="fa-solid <?= $has_keg ? 'fa-check' : 'fa-minus' ?>"></i>Agenda</span>
              </div>

              <?php if (!empty($gm->badges)): ?>
                <div class="d-flex flex-wrap gap-1 pt-2 mt-auto border-top">
                  <?php foreach ($gm->badges as $bd): ?>
                    <span class="badge rounded-pill border <?= e($bd['cls']) ?>" style="font-size:0.67rem;"><i class="<?= e($bd['icon']) ?> me-1"></i><?= e($bd['label']) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php break;

case 'unggulan_berita': ?>
<!-- 7. MASJID UNGGULAN & INFO TERKINI -->
<?php
  $cpb_ungg = card_enabled('card_pub_unggulan', 'public');
  $cpb_brt  = !empty($berita) && card_enabled('card_pub_berita', 'public');
  $ug_col   = ($sec_cols === '1') ? 'col-12' : (($sec_cols === '2') ? 'col-md-6' : 'col-md-6 col-lg-4');
  $br_col   = ($sec_cols === '1') ? 'col-12' : (($sec_cols === '2') ? 'col-md-6' : 'col-md-4');
?>
<?php if ($cpb_ungg || $cpb_brt): ?>
<section class="py-5" style="background:#f8fbfa;" data-portal-section="unggulan_berita" data-portal-cols="<?= e($sec_cols ?: '3') ?>">
  <div class="container-xxl px-3 px-lg-4">
    <?php if ($cpb_ungg): ?>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4 simas-reveal">
      <div><span class="simas-section-eyebrow"><i class="fa-solid fa-star"></i>Profil Pilihan</span><h2 class="simas-section-heading mb-0">Masjid &amp; Mushalla Unggulan Kalteng</h2></div>
      <div class="d-flex gap-2">
        <a href="<?= site_url('profil/masjid') ?>" class="btn btn-simas-frost btn-sm">Semua Masjid</a>
        <a href="<?= site_url('profil/mushalla') ?>" class="btn btn-simas-frost btn-sm">Semua Mushalla</a>
      </div>
    </div>

    <div class="row g-4 mb-5">
      <?php foreach ($unggulan as $item): ?>
        <div class="<?= $ug_col ?> simas-reveal">
          <article class="simas-mosque-card">
            <div class="simas-mosque-thumb">
              <img src="<?= e(foto_url($item->foto_utama)) ?>" alt="<?= e($item->nama) ?>" loading="lazy">
              <div class="simas-thumb-badges">
                <?= badge_tipologi($item->tipologi_nama, $item->tipologi_badge) ?>
                <?php if ((int)$item->is_unggulan === 1): ?><span class="badge bg-warning text-dark"><i class="fa-solid fa-star me-1"></i>Unggulan</span><?php endif; ?>
              </div>
            </div>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <h3 class="h6 fw-bold mb-1"><a href="<?= e(masjid_public_url($item)) ?>" class="text-decoration-none text-dark"><?= e($item->nama) ?></a></h3>
              <p class="small text-muted mb-2 flex-grow-1"><i class="fa-solid fa-location-dot me-1" style="color:#00897b;"></i><?= e($item->kelurahan_nama) ?>, Kec. <?= e($item->kecamatan_nama) ?>, <?= e($item->kabupaten_nama) ?></p>
              <?php
                $ub = (!empty($public_gamifikasi_enabled) && isset($unggulan_badges[(int)$item->id]['badges'])) ? $unggulan_badges[(int)$item->id]['badges'] : array();
                if (!empty($ub)):
              ?>
                <div class="d-flex flex-wrap gap-1 mb-2">
                  <?php foreach ($ub as $b): ?>
                    <span class="badge rounded-pill" style="background:<?= e($b['bg']) ?>; color:<?= e($b['color']) ?>; font-size:0.68rem; border:1px solid rgba(0,0,0,0.06);"><i class="<?= e($b['icon']) ?> me-1"></i><?= e($b['label']) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                <span class="text-muted"><i class="fa-solid fa-users me-1" style="color:#00897b;"></i><?= format_angka($item->daya_tampung) ?> jamaah</span>
                <a href="<?= e(masjid_public_url($item)) ?>" class="btn btn-simas-teal btn-sm px-3">Detail &rarr;</a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($cpb_brt): ?>
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4 simas-reveal">
        <div><span class="simas-section-eyebrow"><i class="fa-solid fa-newspaper"></i>Info Terkini</span><h2 class="simas-section-heading mb-0">Berita &amp; Informasi PW DMI Prov Kalteng</h2></div>
        <a href="<?= site_url('info-terkini') ?>" class="btn btn-simas-frost btn-sm">Lihat Semua Berita &rarr;</a>
      </div>
      <div class="row g-4">
        <?php foreach ($berita as $b): ?>
          <div class="<?= $br_col ?> simas-reveal">
            <article class="simas-mosque-card">
              <div class="simas-mosque-thumb">
                <img src="<?= e(foto_url($b->gambar)) ?>" alt="<?= e($b->judul) ?>" loading="lazy">
                <div class="simas-thumb-badges"><span class="badge badge-simas-gold"><?= e($b->kategori) ?></span></div>
              </div>
              <div class="p-3 d-flex flex-column flex-grow-1">
                <div class="small text-muted mb-1"><i class="fa-regular fa-calendar me-1"></i><?= e(format_tanggal_indo($b->published_at)) ?></div>
                <h3 class="h6 fw-bold mb-2"><a href="<?= site_url('info-terkini/' . e($b->slug)) ?>" class="text-decoration-none text-dark"><?= e($b->judul) ?></a></h3>
                <p class="small text-muted mb-3 flex-grow-1"><?= e($b->ringkasan) ?></p>
                <a href="<?= site_url('info-terkini/' . e($b->slug)) ?>" class="small fw-bold text-decoration-none" style="color:#005f54;">Baca Selengkapnya &rarr;</a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
<?php break;
endswitch; ?>
<?php endforeach; ?>
<?php if ($in_hero_wrap): ?>
  </div>
</section>
<?php endif; ?>

<!-- Modal Jadwal Sholat Sebulan (14 Kabupaten/Kota Kalimantan Tengah) -->
<div class="modal fade" id="modalJadwalSebulan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
      <div class="modal-header text-white py-3" style="background:linear-gradient(135deg,#006640,#004c30);">
        <div>
          <div class="small fw-bold text-warning" style="letter-spacing:0.06em;"><i class="fa-solid fa-moon me-1"></i>JADWAL SHOLAT KALIMANTAN TENGAH (WIB)</div>
          <h5 class="modal-title h6 fw-bold mb-0 mt-1" id="modalSholatTitle">Jadwal Sholat Bulanan</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-3 p-md-4">
        <div class="row g-2 align-items-end mb-3">
          <div class="col-md-5">
            <label class="form-label small fw-semibold mb-1">Wilayah Kab/Kota Kalteng</label>
            <select id="shModalKab" class="form-select form-select-sm">
              <?php foreach ($kabupatens as $kb): ?>
                <option value="<?= (int)$kb->id ?>" <?= ((int)$kb->id === $sh_kab_id) ? 'selected' : '' ?>><?= e($kb->nama) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-7 col-md-4">
            <label class="form-label small fw-semibold mb-1">Bulan</label>
            <select id="shModalBulan" class="form-select form-select-sm">
              <?php
              $bln_names = array(1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember');
              $cur_bln = isset($sholat_init['bulan']) ? (int)$sholat_init['bulan'] : (int)date('n');
              $cur_thn = isset($sholat_init['tahun']) ? (int)$sholat_init['tahun'] : (int)date('Y');
              foreach ($bln_names as $bn => $blbl): ?>
                <option value="<?= $bn ?>" <?= ($bn === $cur_bln) ? 'selected' : '' ?>><?= $blbl ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-5 col-md-3">
            <label class="form-label small fw-semibold mb-1">Tahun</label>
            <select id="shModalTahun" class="form-select form-select-sm">
              <?php for ($yy = $cur_thn - 1; $yy <= $cur_thn + 2; $yy++): ?>
                <option value="<?= $yy ?>" <?= ($yy === $cur_thn) ? 'selected' : '' ?>><?= $yy ?></option>
              <?php endfor; ?>
            </select>
          </div>
        </div>

        <div class="table-responsive rounded-3 border">
          <table class="table table-sm table-hover align-middle mb-0 small text-center">
            <thead style="background:#f0faf5;">
              <tr>
                <th class="text-start ps-3 py-2">Tanggal</th>
                <th class="py-2">Imsak</th>
                <th class="py-2">Subuh</th>
                <th class="py-2">Dzuhur</th>
                <th class="py-2">Ashar</th>
                <th class="py-2">Maghrib</th>
                <th class="py-2">Isya</th>
              </tr>
            </thead>
            <tbody id="shModalTbody">
              <tr><td colspan="7" class="py-4 text-muted">Memuat jadwal sholat bulanan...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer justify-content-between bg-light py-2 px-4">
        <span class="small text-muted">Sumber perhitungan standar Kemenag RI &middot; Zona Waktu WIB (UTC+7)</span>
        <button type="button" class="btn btn-simas-teal btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal YouTube Player -->
<div class="modal fade" id="ytProgramModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
      <div class="modal-header text-white" style="background:#003d36;">
        <h5 class="modal-title h6 fw-bold" id="ytModalTitle">Tayangan DMI Prov Kalteng</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0 bg-dark">
        <div class="ratio ratio-16x9">
          <iframe id="ytModalFrame" src="" title="Tayangan DMI Prov Kalteng" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <span class="small text-muted">PW DMI Prov Kalteng</span>
        <a id="ytModalLink" href="#" target="_blank" rel="noopener" class="btn btn-danger btn-sm"><i class="fa-brands fa-youtube me-1"></i>Tonton di YouTube</a>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 1: WELCOME POP-UP MASJID RAMAH PEMUDIK & JAMAAH (Gambar 1 - On/Off Dewaman) -->
<?php if (!empty($public_popup_enabled)): ?>
<div class="modal fade simas-welcome-modal" id="modalMasjidRamah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width:830px;">
    <div class="modal-content position-relative">
      <button type="button" class="simas-welcome-close" data-bs-dismiss="modal" aria-label="Tutup">
        <i class="fa-solid fa-xmark"></i>
      </button>
      <div class="row g-0">
        <!-- Kiri: Poster Layanan Masjid Ramah -->
        <div class="col-md-6 simas-welcome-left">
          <div>
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
              <div class="d-flex align-items-center gap-2">
                <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Kalteng" style="width:32px;height:32px;background:#fff;border-radius:50%;padding:2px;">
                <span class="fw-bold small" style="color:#065f46;">PW DMI KALTENG</span>
              </div>
              <span class="badge rounded-pill px-3 py-1" style="background:#0c4a6e; color:#ffffff; font-size:0.72rem;">Yuk Mampir!</span>
            </div>
            <div class="fw-bold mb-1" style="font-size:1.5rem; line-height:1.12; color:#0f5132; letter-spacing:-0.02em;">
              MASJID RAMAH<br>PEMUDIK &amp; JAMAAH
            </div>
            <div class="small fw-semibold mb-2" style="color:#065f46;">Kalimantan Tengah &mdash; 14 Kabupaten / Kota</div>
            <div class="d-flex flex-wrap gap-2 mb-3">
              <span class="badge rounded-pill px-2 py-1" style="background:#157347; color:#fff; font-size:0.72rem;"><i class="fa-solid fa-mosque me-1 text-warning"></i>Masjid &amp; Mushalla: <strong><?= format_angka($stats['total_semua']) ?></strong></span>
              <span class="badge rounded-pill px-2 py-1" style="background:#d97706; color:#fff; font-size:0.72rem;"><i class="fa-solid fa-map-pin me-1"></i>14 Kab/Kota</span>
            </div>

            <div class="simas-welcome-facility-box mb-3">
              <div class="text-center fw-bold small mb-2" style="font-size:0.75rem;">Layanan dan Fasilitas</div>
              <div class="row g-2 text-center" style="font-size:0.68rem;">
                <div class="col-4"><i class="fa-regular fa-clock fa-lg d-block mb-1 text-warning"></i>Buka 24 Jam</div>
                <div class="col-4"><i class="fa-solid fa-square-parking fa-lg d-block mb-1 text-warning"></i>Area Parkir</div>
                <div class="col-4"><i class="fa-solid fa-restroom fa-lg d-block mb-1 text-warning"></i>Toilet Bersih</div>
                <div class="col-4"><i class="fa-solid fa-bed fa-lg d-block mb-1 text-warning"></i>Istirahat</div>
                <div class="col-4"><i class="fa-solid fa-circle-info fa-lg d-block mb-1 text-warning"></i>Informasi</div>
                <div class="col-4"><i class="fa-solid fa-charging-station fa-lg d-block mb-1 text-warning"></i>Charge HP</div>
              </div>
            </div>
          </div>
          <div class="small text-center fw-semibold" style="color:#065f46; font-size:0.72rem;">
            Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah
          </div>
        </div>

        <!-- Kanan: Dark Emerald CTA + Ilustrasi Masjid & Mobil -->
        <div class="col-md-6 simas-welcome-right">
          <div class="simas-travel-stars" aria-hidden="true"></div>
          <div class="position-relative" style="z-index:3;">
            <h3 class="fw-bold text-white mb-2" style="font-size:1.75rem; line-height:1.18; letter-spacing:-0.025em;">
              Lelah di Jalan?<br>Mampir Dulu.
            </h3>
            <p class="small mb-4" style="color:rgba(255,255,255,0.85); line-height:1.6;">
              Temukan masjid dan mushalla terdekat di Kalimantan Tengah untuk shalat dan beristirahat, lengkap dengan petunjuk arahnya.
            </p>
            <div class="d-flex flex-wrap gap-2 mb-4">
              <button type="button" id="btnWelcomeCariTerdekat" class="simas-travel-cta py-2 px-3" style="font-size:0.86rem;">
                <i class="fa-solid fa-location-crosshairs"></i><span>Cari Masjid Terdekat</span>
              </button>
              <button type="button" class="btn btn-outline-light btn-sm px-3 rounded-3" data-bs-dismiss="modal" style="border-color:rgba(255,255,255,0.35);">
                Nanti Saja
              </button>
            </div>
          </div>

          <div class="position-relative text-end mt-auto" style="z-index:3;">
            <svg viewBox="0 0 180 120" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:155px; height:auto; margin-bottom:-22px;" aria-hidden="true">
              <rect x="24" y="34" width="14" height="76" rx="2" fill="#e8dcc8"/>
              <path d="M22 34 L31 12 L40 34 Z" fill="#38bdf8"/>
              <rect x="142" y="34" width="14" height="76" rx="2" fill="#e8dcc8"/>
              <path d="M140 34 L149 12 L158 34 Z" fill="#38bdf8"/>
              <path d="M48 64 C48 30, 132 30, 132 64 Z" fill="#38bdf8"/>
              <rect x="89" y="16" width="2" height="16" fill="#fbbf24"/>
              <circle cx="90" cy="15" r="3" fill="#fbbf24"/>
              <rect x="40" y="62" width="100" height="48" rx="4" fill="#f3ead9"/>
              <path d="M74 110 V80 C74 71, 106 71, 106 80 V110 Z" fill="#b45309"/>
              <rect x="52" y="75" width="12" height="20" rx="6" fill="#0f766e"/>
              <rect x="116" y="75" width="12" height="20" rx="6" fill="#0f766e"/>
            </svg>
          </div>
          <div class="simas-travel-road" aria-hidden="true"></div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- MODAL 2: CEK ID MASJID / MUSHALLA (Live API Search - Gambar 6 & 10) -->
<div class="modal fade" id="modalCekIdMasjid" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
      <div class="modal-header text-white py-3" style="background:linear-gradient(135deg,#004d44,#00695c);">
        <div>
          <div class="small text-warning fw-bold"><i class="fa-solid fa-qrcode me-1"></i>VERIFIKASI PENDAFTARAN</div>
          <h5 class="modal-title h6 fw-bold mb-0">Cek ID &amp; Status Masjid / Mushalla</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-3 p-md-4">
        <form id="formCekIdMasjid" class="input-group mb-3">
          <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-success"></i></span>
          <input type="text" id="inputCekId" class="form-control" placeholder="Ketik Kode ID Registrasi, nama Masjid/Mushalla, atau alamat (min. 2 huruf)...">
          <button type="submit" class="btn btn-simas-teal fw-bold px-4">Cek ID</button>
        </form>
        <div id="cekIdResults" class="small text-muted text-center py-4">
          Masukkan kode registrasi atau nama masjid/mushalla untuk mengecek apakah sudah terdaftar di direktori PW DMI Prov Kalteng.
        </div>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 3: CARI MASJID TERDEKAT (Berbasis GPS Haversine - Gambar 1, 2, 3) -->
<div class="modal fade" id="modalMasjidTerdekat" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
      <div class="modal-header text-white py-3" style="background:linear-gradient(135deg,#02493d,#00695c);">
        <div>
          <div class="small text-warning fw-bold"><i class="fa-solid fa-location-crosshairs me-1"></i>MASJID RAMAH JAMAAH &amp; PEMUDIK</div>
          <h5 class="modal-title h6 fw-bold mb-0">Cari Masjid &amp; Mushalla Terdekat</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-3 p-md-4">
        <div class="row g-2 align-items-end mb-3">
          <div class="col-md-5">
            <label class="form-label small fw-semibold mb-1">Filter Wilayah (Opsional)</label>
            <select id="nearKab" class="form-select form-select-sm">
              <option value="">Seluruh Kalimantan Tengah</option>
              <?php foreach ($kabupatens as $kb): ?>
                <option value="<?= (int)$kb->id ?>"><?= e($kb->nama) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Tipe</label>
            <select id="nearJenis" class="form-select form-select-sm">
              <option value="">Semua</option>
              <option value="Masjid">Masjid</option>
              <option value="Mushalla">Mushalla</option>
            </select>
          </div>
          <div class="col-6 col-md-4 d-grid">
            <button type="button" id="btnDetectNearest" class="btn btn-simas-gold btn-sm fw-bold">
              <i class="fa-solid fa-location-crosshairs me-1"></i>Deteksi Lokasi GPS
            </button>
          </div>
        </div>
        <div id="nearStatusMsg" class="small text-muted mb-3"></div>
        <div id="nearResultsList" class="d-grid gap-2">
          <div class="text-center py-4 text-muted small">Memuat daftar masjid terdekat...</div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$chart_labels   = array();
$chart_masjid   = array();
$chart_mushalla = array();
foreach ($chart_kab as $ck) {
    $chart_labels[]   = str_replace('Kabupaten ', 'Kab. ', $ck->nama);
    $chart_masjid[]   = (int)$ck->total_masjid;
    $chart_mushalla[] = (int)$ck->total_mushalla;
}
$page_script = '<script>
$(function() {
  // ===== JADWAL SHOLAT KALIMANTAN TENGAH (LIVE COUNTDOWN WIB + 14 KAB/KOTA) =====
  var sholatState = ' . json_encode(array(
      'kab_id' => isset($sholat_init['kab_id']) ? (int)$sholat_init['kab_id'] : 1,
      'today'  => isset($sholat_init['today']) ? $sholat_init['today'] : NULL,
      'besok'  => isset($sholat_init['besok']) ? $sholat_init['besok'] : NULL
  )) . ';

  var sholatOrder = [
    { key: "imsak",   label: "Imsak" },
    { key: "subuh",   label: "Subuh" },
    { key: "dzuhur",  label: "Dzuhur" },
    { key: "ashar",   label: "Ashar" },
    { key: "maghrib", label: "Maghrib" },
    { key: "isya",    label: "Isya" }
  ];

  function getNowWibSeconds() {
    var now = new Date();
    var utcSec = now.getUTCHours() * 3600 + now.getUTCMinutes() * 60 + now.getUTCSeconds();
    return (utcSec + 7 * 3600) % 86400;
  }

  function renderSholatTimes() {
    if (!sholatState.today) return;
    $("#sholatDateLabel").text(sholatState.today.tanggal_indo || "");
    for (var i = 0; i < sholatOrder.length; i++) {
      var k = sholatOrder[i].key;
      $("#shTime_" + k).text(sholatState.today[k] || "--.--");
    }
    tickSholatCountdown();
  }

  function tickSholatCountdown() {
    if (!sholatState.today || !sholatState.today.minutes) return;
    var nowSec = getNowWibSeconds();
    var mins = sholatState.today.minutes;
    var nextKey = "imsak", nextLabel = "Imsak", diffSec = 0, found = false;

    for (var i = 0; i < sholatOrder.length; i++) {
      var item = sholatOrder[i];
      var targetSec = (parseInt(mins[item.key], 10) || 0) * 60;
      if (targetSec > nowSec) {
        nextKey = item.key;
        nextLabel = item.label;
        diffSec = targetSec - nowSec;
        found = true;
        break;
      }
    }
    if (!found) {
      var nextImsakMin = (sholatState.besok && sholatState.besok.minutes)
        ? parseInt(sholatState.besok.minutes.imsak, 10)
        : parseInt(mins.imsak, 10);
      nextKey = "imsak";
      nextLabel = "Imsak";
      diffSec = (86400 - nowSec) + (nextImsakMin * 60);
    }

    var hrs = Math.floor(diffSec / 3600);
    var mnt = Math.floor((diffSec % 3600) / 60);
    var sec = diffSec % 60;
    var parts = [];
    if (hrs > 0) parts.push(hrs + " jam");
    if (mnt > 0 || hrs > 0) parts.push(mnt + " menit");
    parts.push(sec + " detik");

    $("#sholatCountdown").text(nextLabel + " dalam " + parts.join(" "));
    $("#simasSholatWidget .simas-sholat-tile").removeClass("is-next");
    $("#simasSholatWidget .simas-sholat-tile[data-sholat-key=\"" + nextKey + "\"]").addClass("is-next");
  }

  function fetchSholatCity(kabId, syncModal) {
    $.getJSON(SimasApp.baseUrl + "api/jadwal-sholat", { kabupaten_kota_id: kabId }).done(function(res) {
      if (res && res.ok) {
        sholatState.kab_id = res.kabupaten.id;
        sholatState.today  = res.today;
        sholatState.besok  = res.besok;
        renderSholatTimes();
        if (syncModal) {
          $("#shModalKab").val(String(res.kabupaten.id));
        }
      }
    });
  }

  function loadMonthlySholat() {
    var kabId = $("#shModalKab").val();
    var bulan = $("#shModalBulan").val();
    var tahun = $("#shModalTahun").val();
    $("#shModalTbody").html("<tr><td colspan=\"7\" class=\"py-4 text-muted\"><i class=\"fa-solid fa-spinner fa-spin me-2\"></i>Memuat jadwal sholat...</td></tr>");
    $.getJSON(SimasApp.baseUrl + "api/jadwal-sholat", { kabupaten_kota_id: kabId, bulan: bulan, tahun: tahun }).done(function(res) {
      if (!res || !res.ok || !res.bulanan) {
        $("#shModalTbody").html("<tr><td colspan=\"7\" class=\"py-4 text-danger\">Gagal memuat jadwal bulanan.</td></tr>");
        return;
      }
      $("#modalSholatTitle").text(res.kabupaten.nama + " \u2014 " + res.bulanan.label);
      var rows = res.bulanan.hari_list || [];
      var todayIso = res.today_iso || "";
      var html = "";
      for (var i = 0; i < rows.length; i++) {
        var r = rows[i];
        var isToday = (r.tanggal === todayIso);
        html += "<tr class=\"" + (isToday ? "table-success fw-bold" : "") + "\">"
          + "<td class=\"text-start ps-3 text-nowrap\">" + SimasApp.escapeHtml(r.hari + ", " + r.tanggal_pendek) + (isToday ? " <span class=\"badge bg-success ms-1\">Hari ini</span>" : "") + "</td>"
          + "<td class=\"tabular-nums\">" + SimasApp.escapeHtml(r.imsak) + "</td>"
          + "<td class=\"tabular-nums\">" + SimasApp.escapeHtml(r.subuh) + "</td>"
          + "<td class=\"tabular-nums\">" + SimasApp.escapeHtml(r.dzuhur) + "</td>"
          + "<td class=\"tabular-nums\">" + SimasApp.escapeHtml(r.ashar) + "</td>"
          + "<td class=\"tabular-nums\">" + SimasApp.escapeHtml(r.maghrib) + "</td>"
          + "<td class=\"tabular-nums\">" + SimasApp.escapeHtml(r.isya) + "</td>"
          + "</tr>";
      }
      $("#shModalTbody").html(html);
    });
  }

  $("#sholatKabSelect").on("change", function() {
    var v = $(this).val();
    try { localStorage.setItem("dmi_sholat_kab", String(v)); } catch (e) {}
    fetchSholatCity(v, true);
  });

  $("#modalJadwalSebulan").on("show.bs.modal", function() {
    $("#shModalKab").val($("#sholatKabSelect").val());
    loadMonthlySholat();
  });
  $("#shModalKab, #shModalBulan, #shModalTahun").on("change", loadMonthlySholat);

  if (document.getElementById("simasSholatWidget")) {
    try {
      var savedKab = localStorage.getItem("dmi_sholat_kab");
      if (savedKab && $("#sholatKabSelect option[value=\"" + savedKab + "\"]").length && String(savedKab) !== String(sholatState.kab_id)) {
        $("#sholatKabSelect").val(savedKab);
        fetchSholatCity(savedKab, true);
      } else {
        renderSholatTimes();
      }
    } catch (e) {
      renderSholatTimes();
    }
    setInterval(tickSholatCountdown, 1000);
  }

  SimasApp.bindJenisTipologi("#heroJenis", "#heroTipologi");
  SimasApp.bindWilayahCascade({
    kabSelector: "#heroKab", kecSelector: "#heroKec", kelSelector: "#heroKel",
    kecPlaceholder: "Semua Kecamatan", kelPlaceholder: "Semua Kelurahan/Desa"
  });

  // YouTube Modal Player
  $("#ytProgramModal").on("show.bs.modal", function(ev) {
    var $btn = $(ev.relatedTarget);
    var ytId = $btn.data("yt-id");
    $("#ytModalTitle").text($btn.data("yt-title") || "Tayangan DMI Prov Kalteng");
    $("#ytModalLink").attr("href", $btn.data("yt-url") || "#");
    if (ytId) {
      $("#ytModalFrame").attr("src", "https://www.youtube-nocookie.com/embed/" + encodeURIComponent(ytId) + "?autoplay=1&rel=0");
    }
  }).on("hidden.bs.modal", function() {
    $("#ytModalFrame").attr("src", "");
  });

  var ctx = document.getElementById("chartSebaranKabKota");
  if (ctx) {
    new Chart(ctx, {
      type: "bar",
      data: {
        labels: ' . json_encode($chart_labels) . ',
        datasets: [
          { label: "Masjid", data: ' . json_encode($chart_masjid) . ', backgroundColor: "#00897B", borderRadius: 6 },
          { label: "Mushalla", data: ' . json_encode($chart_mushalla) . ', backgroundColor: "#E8A820", borderRadius: 6 }
        ]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: "top" } },
        scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  }

  // ===== WELCOME POP-UP (Gambar 1) =====
  var welcomeEl = document.getElementById("modalMasjidRamah");
  if (welcomeEl) {
    try {
      if (!sessionStorage.getItem("simas_welcome_seen")) {
        setTimeout(function() {
          bootstrap.Modal.getOrCreateInstance(welcomeEl).show();
          sessionStorage.setItem("simas_welcome_seen", "1");
        }, 700);
      }
    } catch (e) {}
    $("#btnWelcomeCariTerdekat").on("click", function() {
      bootstrap.Modal.getOrCreateInstance(welcomeEl).hide();
      setTimeout(function() {
        var nearEl = document.getElementById("modalMasjidTerdekat");
        if (nearEl) bootstrap.Modal.getOrCreateInstance(nearEl).show();
      }, 280);
    });
  }

  // ===== MODAL CEK ID MASJID / MUSHALLA =====
  function runCekId() {
    var q = $.trim($("#inputCekId").val());
    if (q.length < 2) {
      $("#cekIdResults").html("<div class=\"text-warning py-3\"><i class=\"fa-solid fa-circle-info me-1\"></i>Ketik minimal 2 karakter nama atau kode ID masjid/mushalla.</div>");
      return;
    }
    $("#cekIdResults").html("<div class=\"py-4 text-muted\"><i class=\"fa-solid fa-spinner fa-spin me-2\"></i>Mencari data terdaftar...</div>");
    $.getJSON(SimasApp.baseUrl + "api/cek-id", { q: q }).done(function(res) {
      var list = (res && res.data) ? res.data : [];
      if (!list.length) {
        $("#cekIdResults").html("<div class=\"alert alert-warning text-start small mb-0\"><i class=\"fa-solid fa-circle-exclamation me-1\"></i>Data dengan kata kunci <strong>" + SimasApp.escapeHtml(q) + "</strong> belum ditemukan. Silakan hubungi PD DMI Kabupaten/Kota setempat untuk pendaftaran.</div>");
        return;
      }
      var html = "<div class=\"d-grid gap-2 text-start\">";
      for (var i = 0; i < list.length; i++) {
        var it = list[i];
        var stBadge = it.status_verifikasi === "disetujui"
          ? "<span class=\"badge bg-success-subtle text-success border\">Terverifikasi</span>"
          : (it.status_verifikasi === "menunggu" ? "<span class=\"badge bg-warning-subtle text-warning-emphasis border\">Menunggu Verifikasi</span>" : "<span class=\"badge bg-danger-subtle text-danger border\">Perlu Perbaikan</span>");
        html += "<div class=\"p-3 rounded-3 border bg-light d-flex flex-wrap justify-content-between align-items-center gap-2\">"
          + "<div>"
          + "<div class=\"d-flex flex-wrap align-items-center gap-2 mb-1\"><code class=\"fw-bold text-success\">" + SimasApp.escapeHtml(it.kode_registrasi || "-") + "</code>" + stBadge + "<span class=\"badge bg-white text-dark border\">" + SimasApp.escapeHtml(it.tipologi_nama) + "</span></div>"
          + "<div class=\"fw-bold text-dark\">" + SimasApp.escapeHtml(it.nama) + "</div>"
          + "<div class=\"text-muted\" style=\"font-size:0.77rem;\"><i class=\"fa-solid fa-location-dot text-success me-1\"></i>" + SimasApp.escapeHtml(it.alamat) + (it.kecamatan_nama ? ", Kec. " + SimasApp.escapeHtml(it.kecamatan_nama) : "") + (it.kabupaten_nama ? ", " + SimasApp.escapeHtml(it.kabupaten_nama) : "") + "</div>"
          + "</div>"
          + (it.detail_url ? "<a href=\"" + SimasApp.escapeHtml(it.detail_url) + "\" class=\"btn btn-simas-teal btn-sm\">Lihat Profil &rarr;</a>" : "")
          + "</div>";
      }
      html += "</div>";
      $("#cekIdResults").html(html);
    });
  }
  $("#formCekIdMasjid").on("submit", function(e) { e.preventDefault(); runCekId(); });

  // ===== MODAL CARI MASJID TERDEKAT (GPS HAVERSINE) =====
  var nearCoords = { lat: null, lng: null };
  function fetchNearestMasjid() {
    $("#nearResultsList").html("<div class=\"text-center py-4 text-muted small\"><i class=\"fa-solid fa-spinner fa-spin me-2\"></i>Mencari masjid &amp; mushalla terdekat...</div>");
    var params = {
      kabupaten_kota_id: $("#nearKab").val() || "",
      jenis: $("#nearJenis").val() || "",
      limit: 12
    };
    if (nearCoords.lat !== null && nearCoords.lng !== null) {
      params.lat = nearCoords.lat;
      params.lng = nearCoords.lng;
    }
    $.getJSON(SimasApp.baseUrl + "api/masjid-terdekat", params).done(function(res) {
      var list = (res && res.data) ? res.data : [];
      if (!list.length) {
        $("#nearResultsList").html("<div class=\"alert alert-light border text-center small mb-0\">Tidak ditemukan masjid/mushalla dengan filter ini.</div>");
        return;
      }
      var html = "";
      for (var i = 0; i < list.length; i++) {
        var m = list[i];
        var distBadge = (m.jarak_km !== null && m.jarak_km !== undefined)
          ? "<span class=\"badge bg-success text-white\"><i class=\"fa-solid fa-route me-1\"></i>" + m.jarak_km + " km</span>"
          : "<span class=\"badge bg-light text-dark border\">" + SimasApp.escapeHtml(m.tipologi_nama) + "</span>";
        html += "<div class=\"simas-near-item d-flex flex-wrap align-items-center justify-content-between gap-3\">"
          + "<div class=\"d-flex align-items-center gap-3 min-w-0 flex-grow-1\">"
          + "<img src=\"" + SimasApp.escapeHtml(m.foto_url) + "\" alt=\"" + SimasApp.escapeHtml(m.nama) + "\" class=\"rounded-4 flex-shrink-0 border\" style=\"width:66px;height:54px;object-fit:cover;\">"
          + "<div class=\"min-w-0\">"
          + "<div class=\"d-flex flex-wrap align-items-center gap-1 mb-1\">" + distBadge + "<span class=\"badge rounded-pill bg-success-subtle text-success border\" style=\"font-size:0.7rem;\">" + SimasApp.escapeHtml(m.jenis) + "</span></div>"
          + "<div class=\"fw-bold small text-dark text-truncate\">" + SimasApp.escapeHtml(m.nama) + "</div>"
          + "<div class=\"text-muted text-truncate\" style=\"font-size:0.75rem;\"><i class=\"fa-solid fa-location-dot text-success me-1\"></i>" + SimasApp.escapeHtml(m.alamat) + ", " + SimasApp.escapeHtml(m.kabupaten_nama) + "</div>"
          + "</div></div>"
          + "<div class=\"d-flex gap-2 flex-shrink-0\">"
          + "<a href=\"" + SimasApp.escapeHtml(m.maps_url) + "\" target=\"_blank\" rel=\"noopener\" class=\"btn btn-outline-success btn-sm rounded-pill px-3\"><i class=\"fa-solid fa-diamond-turn-right me-1\"></i>Rute</a>"
          + "<a href=\"" + SimasApp.escapeHtml(m.detail_url) + "\" class=\"btn btn-simas-teal btn-sm rounded-pill px-3\">Detail</a>"
          + "</div></div>";
      }
      $("#nearResultsList").html(html);
    });
  }

  function detectGpsNearest() {
    if (!navigator.geolocation) {
      $("#nearStatusMsg").html("<span class=\"text-warning\"><i class=\"fa-solid fa-circle-info me-1\"></i>GPS tidak tersedia; menampilkan daftar masjid unggulan Kalteng.</span>");
      fetchNearestMasjid();
      return;
    }
    $("#nearStatusMsg").html("<span class=\"text-muted\"><i class=\"fa-solid fa-spinner fa-spin me-1\"></i>Mendeteksi koordinat Anda...</span>");
    navigator.geolocation.getCurrentPosition(function(pos) {
      nearCoords.lat = pos.coords.latitude;
      nearCoords.lng = pos.coords.longitude;
      $("#nearStatusMsg").html("<span class=\"text-success fw-semibold\"><i class=\"fa-solid fa-circle-check me-1\"></i>Lokasi terdeteksi — diurutkan dari jarak terdekat Anda.</span>");
      fetchNearestMasjid();
    }, function() {
      nearCoords.lat = null; nearCoords.lng = null;
      $("#nearStatusMsg").html("<span class=\"text-muted\"><i class=\"fa-solid fa-circle-info me-1\"></i>Izin lokasi tidak aktif — menampilkan rekomendasi masjid di Kalimantan Tengah.</span>");
      fetchNearestMasjid();
    }, { enableHighAccuracy: true, timeout: 6000 });
  }

  $("#modalMasjidTerdekat").on("shown.bs.modal", function() { detectGpsNearest(); });
  $("#btnDetectNearest").on("click", detectGpsNearest);
  $("#nearKab, #nearJenis").on("change", fetchNearestMasjid);

  var mapEl = document.getElementById("homeMapSebaran");
  if (!mapEl) return;
  var defaultCenter = [-1.85, 113.45], defaultZoom = 7;
  var map = L.map(mapEl, { scrollWheelZoom: false }).setView(defaultCenter, defaultZoom);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19, attribution: "&copy; OpenStreetMap | PW DMI Prov Kalteng"
  }).addTo(map);
  var clusterGroup = L.markerClusterGroup({ showCoverageOnHover: false, maxClusterRadius: 48 });
  map.addLayer(clusterGroup);

  SimasApp.bindJenisTipologi("#hmJenis", "#hmTipologi");
  SimasApp.bindWilayahCascade({
    kabSelector: "#hmKab",
    kecSelector: "#hmKec",
    kelSelector: "#hmKel",
    kecPlaceholder: "Pilih kabupaten dulu",
    kelPlaceholder: "Pilih kecamatan dulu"
  });

  function loadHomeMap() {
    $("#homeMapCount").html("<i class=\"fa-solid fa-spinner fa-spin me-1\"></i>Memuat...");
    var params = {
      kabupaten_kota_id: $("#hmKab").val(),
      kecamatan_id: $("#hmKec").val() || $("#hmKec").data("selected") || "",
      kelurahan_id: $("#hmKel").val() || "",
      jenis: $("#hmJenis").val(),
      tipologi_id: $("#hmTipologi").val(),
      status_tanah_id: $("#hmStatusTanah").val()
    };
    $.getJSON(SimasApp.baseUrl + "api/peta/markers", params).done(function(res) {
      clusterGroup.clearLayers();
      var items = (res && res.data) ? res.data : [];
      var bounds = [];
      for (var i = 0; i < items.length; i++) {
        var m = items[i];
        var marker = L.marker([m.latitude, m.longitude], { icon: SimasApp.createLeafletIcon(m.jenis, m.warna) });
        var html = "<div style=\"min-width:210px;max-width:255px;\">"
          + "<img src=\"" + SimasApp.escapeHtml(m.foto_url) + "\" style=\"width:100%;height:96px;object-fit:cover;border-radius:8px;margin-bottom:6px;\">"
          + "<div class=\"mb-1\"><span class=\"badge\" style=\"background:" + SimasApp.escapeHtml(m.warna || "#00897B") + ";\">" + SimasApp.escapeHtml(m.tipologi_nama) + "</span></div>"
          + "<div class=\"fw-bold small mb-1\">" + SimasApp.escapeHtml(m.nama) + "</div>"
          + "<div class=\"text-muted mb-2\" style=\"font-size:0.74rem;\">" + SimasApp.escapeHtml(m.kecamatan_nama) + ", " + SimasApp.escapeHtml(m.kabupaten_nama) + "</div>"
          + "<a href=\"" + SimasApp.escapeHtml(m.detail_url) + "\" class=\"btn btn-simas-teal btn-sm w-100 py-1\">Lihat Profil &rarr;</a></div>";
        marker.bindPopup(html);
        clusterGroup.addLayer(marker);
        bounds.push([m.latitude, m.longitude]);
      }
      $("#homeMapCount").html("<span class=\"simas-live-dot me-1\"></span>" + items.length + " titik");
      if (res && res.focus) map.flyTo([res.focus.lat, res.focus.lng], res.focus.zoom, { duration: 0.8 });
      else if (bounds.length && (params.kabupaten_kota_id || params.kecamatan_id || params.kelurahan_id || params.tipologi_id || params.status_tanah_id)) map.fitBounds(bounds, { padding: [36, 36], maxZoom: 13 });
      else if (!params.kabupaten_kota_id && !params.kecamatan_id) map.setView(defaultCenter, defaultZoom);
    });
  }

  $("#homeMapFilter").on("submit", function(e) { e.preventDefault(); $("#hmKec").data("selected", ""); loadHomeMap(); });
  $("#hmReset").on("click", function() {
    $("#hmKab, #hmJenis, #hmTipologi, #hmStatusTanah").val("");
    $("#hmKec").html("<option value=\"\">Pilih kabupaten dulu</option>").data("selected", "");
    $("#hmKel").html("<option value=\"\">Pilih kecamatan dulu</option>");
    loadHomeMap();
  });
  $(".hm-quick").on("click", function() {
    var kab = $(this).data("kab"), kec = $(this).data("kec");
    $("#hmKab").val(kab);
    $("#hmKec").data("selected", kec || "");
    SimasApp.bindWilayahCascade({ kabSelector: "#hmKab", kecSelector: "#hmKec", kelSelector: "#hmKel", selectedKab: kab, selectedKec: kec || "", onKecLoaded: function() { loadHomeMap(); } });
  });
  loadHomeMap();
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
