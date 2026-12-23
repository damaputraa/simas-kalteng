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
?>

<!-- 1. HERO SECTION -->
<section class="simas-hero-modern">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">

    <!-- Banner Carousel (Bundaran Besar Palangka Raya & Masjid Raya Darussalam) -->
    <div id="heroBannerCarousel" class="carousel slide carousel-fade simas-hero-slider mb-4" data-bs-ride="carousel" data-bs-interval="5500">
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
                <span class="badge rounded-pill mb-3 px-3 py-2 shadow-sm" style="background:rgba(0,137,123,0.95); color:#fff;">Pengajuan Berkas Berjenjang</span>
                <div class="h2 fw-bold mb-2" style="line-height:1.22;">Ajukan Permohonan &amp; Kirim Berkas dari Kabupaten/Kota ke Provinsi</div>
                <p class="opacity-90 mb-0 d-none d-sm-block" style="font-size:0.95rem; line-height:1.65;">Alur verifikasi rapi dari Masjid ke PD DMI Kabupaten/Kota lalu diteruskan ke PW DMI Prov Kalteng lengkap dengan pelacakan kode tiket.</p>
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
                <p class="opacity-90 mb-0 d-none d-sm-block" style="font-size:0.95rem; line-height:1.65;">Telusuri profil rumah ibadah, peta sebaran interaktif, jadwal khutbah &amp; kajian, transparansi kas, serta artikel kemasjidan.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="simas-hero-slide" style="background-image:url('<?= e(base_url('assets/uploads/rumah_ibadah/masjid-dmi-2.jpg')) ?>');">
            <div class="simas-hero-slide-overlay">
              <div style="max-width: 660px;">
                <span class="badge rounded-pill mb-3 px-3 py-2 shadow-sm" style="background:rgba(220,38,38,0.92); color:#fff;"><i class="fa-brands fa-youtube me-1"></i>Tayangan DMI Prov Kalteng</span>
                <div class="h2 fw-bold mb-2" style="line-height:1.22;">Saksikan Tayangan DMI, Artikel &amp; Pembinaan Takmir Kalteng</div>
                <p class="opacity-90 mb-0 d-none d-sm-block" style="font-size:0.95rem; line-height:1.65;">Dokumentasi video penataan akustik, gerakan masjid ramah jamaah, pemberdayaan ekonomi umat, dan info terkini PW DMI Prov Kalteng.</p>
              </div>
            </div>
          </div>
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

    <!-- Headline -->
    <div class="mb-3">
      <h1 class="simas-headline mb-2">
        Direktori &amp; Layanan <span class="simas-headline-accent">Masjid &amp; Mushalla</span> Kalimantan Tengah
      </h1>
      <p class="text-secondary mb-0" style="max-width: 790px; font-size: 0.98rem;">
        Temukan profil masjid &amp; mushalla, data pengurus, imam tetap/pengganti &amp; marbot, tayangan DMI, artikel kemasjidan, serta ajukan permohonan berkas secara daring melalui portal resmi
        <strong style="color:#005f54;">PW DMI Prov Kalteng</strong>.
      </p>
    </div>

    <!-- 4 Quick Action Pills -->
    <div class="d-flex flex-wrap gap-2 mb-4">
      <a href="<?= site_url('pengajuan') ?>" class="btn btn-simas-gold btn-simas-shimmer px-3 py-2 d-inline-flex align-items-center gap-2 small">
        <i class="fa-solid fa-file-arrow-up"></i><span>Pengajuan &amp; Kirim Berkas</span>
      </a>
      <a href="<?= site_url('pengajuan/cek-status') ?>" class="btn btn-simas-teal btn-simas-shimmer px-3 py-2 d-inline-flex align-items-center gap-2 small">
        <i class="fa-solid fa-magnifying-glass"></i><span>Cek Status Pengajuan</span>
      </a>
      <a href="<?= site_url('tayangan') ?>" class="btn btn-simas-dark btn-simas-shimmer px-3 py-2 d-inline-flex align-items-center gap-2 small">
        <i class="fa-brands fa-youtube"></i><span>Tayangan DMI</span>
      </a>
      <a href="<?= site_url('artikel') ?>" class="btn btn-simas-frost btn-simas-shimmer px-3 py-2 d-inline-flex align-items-center gap-2 small">
        <i class="fa-solid fa-book-open"></i><span>Artikel Kemasjidan</span>
      </a>
    </div>

    <!-- Unified Search Card -->
    <div class="simas-search-card p-3 p-md-4 mb-3">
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
          <label for="heroQ" class="form-label small fw-semibold mb-1">Kata Kunci / Kode Registrasi</label>
          <input type="text" name="q" id="heroQ" class="form-control" placeholder="Ketik nama masjid/mushalla, alamat, atau kode DMI-62...">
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

    <!-- 2 Quick Utility Cards -->
    <div class="row g-3">
      <div class="col-md-6">
        <a href="<?= site_url('tayangan') ?>" class="simas-quick-card teal">
          <div class="d-flex align-items-center gap-3">
            <span class="simas-quick-icon" style="background:linear-gradient(135deg,#00897b,#005f54);">
              <i class="fa-brands fa-youtube"></i>
            </span>
            <div>
              <div class="fw-bold">Tayangan DMI Prov Kalteng</div>
              <small class="text-muted">Lihat video dokumentasi &amp; tayangan kemakmuran masjid se-Kalteng</small>
            </div>
          </div>
          <i class="fa-solid fa-arrow-right opacity-75"></i>
        </a>
      </div>
      <div class="col-md-6">
        <a href="<?= site_url('pengajuan') ?>" class="simas-quick-card gold">
          <div class="d-flex align-items-center gap-3">
            <span class="simas-quick-icon" style="background:linear-gradient(135deg,#e8a820,#c8941a);">
              <i class="fa-solid fa-folder-open"></i>
            </span>
            <div>
              <div class="fw-bold">Pengajuan Online &amp; Kirim Berkas</div>
              <small style="color:#8b6914;">Ajukan bantuan, sound system, surat rekomendasi, atau pendaftaran masjid via web</small>
            </div>
          </div>
          <i class="fa-solid fa-arrow-right opacity-75"></i>
        </a>
      </div>
    </div>

  </div>
</section>

<!-- 2. STATISTIK KALIMANTAN TENGAH -->
<section class="simas-section-stats">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <div class="text-center mb-4 simas-reveal">
      <span class="simas-section-eyebrow"><i class="fa-solid fa-chart-pie"></i>Statistik Kalimantan Tengah</span>
      <h2 class="simas-section-heading mb-2">Data Rumah Ibadah Terverifikasi PW DMI Prov Kalteng</h2>
      <p class="text-muted small mx-auto mb-0" style="max-width:620px;">
        Distribusi data masjid, mushalla, kapasitas jamaah, serta pengurus takmir &amp; kaum/marbot yang terdata di 14 Kabupaten/Kota Kalimantan Tengah.
      </p>
    </div>

    <div class="row g-3 g-lg-4">
      <div class="col-sm-6 col-xl-3 simas-reveal">
        <div class="simas-kpi-card kpi-teal">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="simas-kpi-icon"><i class="fa-solid fa-mosque"></i></span>
            <span class="badge rounded-pill" style="background:#e0f2f1; color:#00695c;">Terverifikasi</span>
          </div>
          <div class="display-6 fw-bold tabular-nums mb-1" style="color:#004d44;" data-countup="<?= (int)$stats['total_masjid'] ?>"><?= format_angka($stats['total_masjid']) ?></div>
          <div class="fw-bold small">Masjid Terdaftar</div>
          <div class="text-muted" style="font-size:0.78rem;">Menyelenggarakan shalat Jumat &amp; syiar</div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3 simas-reveal">
        <div class="simas-kpi-card kpi-gold">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="simas-kpi-icon"><i class="fa-solid fa-star-and-crescent"></i></span>
            <span class="badge rounded-pill" style="background:#fff8e1; color:#8b6914;">Terverifikasi</span>
          </div>
          <div class="display-6 fw-bold tabular-nums mb-1" style="color:#8b6914;" data-countup="<?= (int)$stats['total_mushalla'] ?>"><?= format_angka($stats['total_mushalla']) ?></div>
          <div class="fw-bold small">Mushalla Terdaftar</div>
          <div class="text-muted" style="font-size:0.78rem;">Perumahan, perkantoran, pendidikan &amp; publik</div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3 simas-reveal">
        <div class="simas-kpi-card kpi-blue">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="simas-kpi-icon"><i class="fa-solid fa-building-columns"></i></span>
            <span class="badge rounded-pill d-inline-flex align-items-center gap-1" style="background:#e1f5fe; color:#0277bd;">
              <span class="simas-live-dot"></span>Live
            </span>
          </div>
          <div class="display-6 fw-bold tabular-nums mb-1" style="color:#0277bd;" data-countup="<?= (int)$stats['total_semua'] ?>"><?= format_angka($stats['total_semua']) ?></div>
          <div class="fw-bold small">Total Masjid &amp; Mushalla</div>
          <div class="text-muted" style="font-size:0.78rem;">Akumulasi <?= format_angka($stats['total_jamaah']) ?> kapasitas jamaah</div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3 simas-reveal">
        <div class="simas-kpi-card kpi-terra">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="simas-kpi-icon"><i class="fa-solid fa-people-group"></i></span>
            <span class="badge rounded-pill" style="background:#fbe9e7; color:#d84315;">Aktif</span>
          </div>
          <div class="display-6 fw-bold tabular-nums mb-1" style="color:#d84315;" data-countup="<?= $total_pengurus ?>"><?= format_angka($total_pengurus) ?></div>
          <div class="fw-bold small">Pengurus &amp; Takmir Aktif</div>
          <div class="text-muted" style="font-size:0.78rem;">DKM, Imam, Khatib &amp; Kaum/Marbot</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3. TAYANGAN DMI PROV KALTENG (YouTube Preview Showcase) -->
<?php if (!empty($programs)): ?>
<section class="py-5 bg-white">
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
        <div class="col-md-6 col-lg-3 simas-reveal">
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

<!-- 4. RINGKASAN DATA PROVINSI -->
<section class="simas-section-summary">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <div class="text-center mb-4 simas-reveal">
      <span class="simas-section-eyebrow"><i class="fa-solid fa-layer-group"></i>Ringkasan Data Provinsi</span>
      <h2 class="simas-section-heading mb-2">Tipologi, Cakupan Wilayah &amp; Update Terbaru</h2>
    </div>

    <div class="row g-3 g-lg-4">
      <!-- Data Masjid -->
      <div class="col-md-6 col-xl-3 simas-reveal">
        <div class="simas-summary-card">
          <div class="simas-summary-bar" style="background:linear-gradient(90deg,#00897b,#005f54);"></div>
          <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div><h3 class="h6 fw-bold mb-0" style="color:#004d44;">Data Masjid</h3><small class="text-muted">Distribusi per tipologi</small></div>
              <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;background:#e0f2f1;color:#00695c;"><i class="fa-solid fa-mosque"></i></span>
            </div>
            <div class="d-grid gap-1 flex-grow-1">
              <?php foreach ($stats['tipologi_masjid'] as $tm):
                $dot = isset($tip_color_map[(int)$tm->id]) ? $tip_color_map[(int)$tm->id] : '#00897B';
              ?>
                <a href="<?= site_url('profil/masjid?tipologi_id=' . (int)$tm->id) ?>" class="simas-tip-row">
                  <span class="d-flex align-items-center gap-2"><span class="simas-color-dot" style="background:<?= e($dot) ?>;"></span><span><?= e($tm->nama) ?></span></span>
                  <strong class="tabular-nums" style="color:#005f54;"><?= format_angka($tm->total) ?></strong>
                </a>
              <?php endforeach; ?>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top fw-bold small">
              <span>Total Masjid</span>
              <span class="badge rounded-pill px-3 py-2" style="background:#005f54;"><?= format_angka($stats['total_masjid']) ?></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Data Mushalla -->
      <div class="col-md-6 col-xl-3 simas-reveal">
        <div class="simas-summary-card">
          <div class="simas-summary-bar" style="background:linear-gradient(90deg,#e8a820,#c8941a);"></div>
          <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div><h3 class="h6 fw-bold mb-0" style="color:#7a5508;">Data Mushalla</h3><small class="text-muted">Distribusi per tipologi</small></div>
              <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;background:#fff8e1;color:#8b6914;"><i class="fa-solid fa-star-and-crescent"></i></span>
            </div>
            <div class="d-grid gap-1 flex-grow-1">
              <?php foreach ($stats['tipologi_mushalla'] as $tmu):
                $dot = isset($tip_color_map[(int)$tmu->id]) ? $tip_color_map[(int)$tmu->id] : '#C8941A';
              ?>
                <a href="<?= site_url('profil/mushalla?tipologi_id=' . (int)$tmu->id) ?>" class="simas-tip-row">
                  <span class="d-flex align-items-center gap-2"><span class="simas-color-dot" style="background:<?= e($dot) ?>;"></span><span><?= e($tmu->nama) ?></span></span>
                  <strong class="tabular-nums" style="color:#8b6914;"><?= format_angka($tmu->total) ?></strong>
                </a>
              <?php endforeach; ?>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top fw-bold small">
              <span>Total Mushalla</span>
              <span class="badge rounded-pill px-3 py-2" style="background:#c8941a; color:#fff;"><?= format_angka($stats['total_mushalla']) ?></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Cakupan Wilayah -->
      <div class="col-md-6 col-xl-3 simas-reveal">
        <div class="simas-summary-card">
          <div class="simas-summary-bar" style="background:linear-gradient(90deg,#d84315,#ff8a65);"></div>
          <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div><h3 class="h6 fw-bold mb-0" style="color:#bf360c;">Cakupan Wilayah</h3><small class="text-muted">Provinsi Kalimantan Tengah</small></div>
              <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;background:#fbe9e7;color:#d84315;"><i class="fa-solid fa-map-pin"></i></span>
            </div>
            <div class="d-grid gap-3 flex-grow-1 align-content-start">
              <div>
                <div class="d-flex justify-content-between small mb-1"><span class="fw-semibold">Kabupaten / Kota</span><span class="tabular-nums"><strong><?= $cov_kab[0] ?></strong> / <?= $cov_kab[1] ?> <span class="text-success fw-bold">(<?= $pct_kab ?>%)</span></span></div>
                <div class="progress" style="height:8px; border-radius:99px;"><div class="progress-bar" style="width:<?= $pct_kab ?>%; background:linear-gradient(90deg,#00897b,#005f54);"></div></div>
              </div>
              <div>
                <div class="d-flex justify-content-between small mb-1"><span class="fw-semibold">Kecamatan Terdata</span><span class="tabular-nums"><strong><?= $cov_kec[0] ?></strong> / <?= $cov_kec[1] ?> <span class="fw-bold" style="color:#c8941a;">(<?= $pct_kec ?>%)</span></span></div>
                <div class="progress" style="height:8px; border-radius:99px;"><div class="progress-bar" style="width:<?= $pct_kec ?>%; background:linear-gradient(90deg,#e8a820,#c8941a);"></div></div>
              </div>
              <div>
                <div class="d-flex justify-content-between small mb-1"><span class="fw-semibold">Kelurahan / Desa</span><span class="tabular-nums"><strong><?= $cov_kel[0] ?></strong> / <?= $cov_kel[1] ?> <span class="fw-bold" style="color:#0277bd;">(<?= $pct_kel ?>%)</span></span></div>
                <div class="progress" style="height:8px; border-radius:99px;"><div class="progress-bar" style="width:<?= $pct_kel ?>%; background:linear-gradient(90deg,#0277bd,#29b6f6);"></div></div>
              </div>
            </div>
            <div class="pt-3 mt-3 border-top">
              <a href="<?= site_url('statistik') ?>" class="btn btn-simas-frost btn-sm w-100 fw-semibold">Lihat Rekap &amp; Drill-Down &rarr;</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Update Terbaru -->
      <div class="col-md-6 col-xl-3 simas-reveal">
        <div class="simas-summary-card">
          <div class="simas-summary-bar" style="background:linear-gradient(90deg,#0277bd,#29b6f6);"></div>
          <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h3 class="h6 fw-bold mb-0" style="color:#01579b;">Update Terbaru</h3>
              <span class="badge rounded-pill d-inline-flex align-items-center gap-1" style="background:#e8f5e9; color:#1b5e20; font-size:0.7rem;"><span class="simas-live-dot"></span>Live</span>
            </div>
            <ul class="nav nav-pills nav-fill gap-1 p-1 rounded-3 mb-3" style="background:#f1f5f4;" role="tablist">
              <li class="nav-item"><button class="nav-link active py-1 small fw-semibold" data-bs-toggle="pill" data-bs-target="#tabLatestMasjid" type="button">Masjid</button></li>
              <li class="nav-item"><button class="nav-link py-1 small fw-semibold" data-bs-toggle="pill" data-bs-target="#tabLatestMushalla" type="button">Mushalla</button></li>
            </ul>
            <div class="tab-content flex-grow-1">
              <div class="tab-pane fade show active" id="tabLatestMasjid">
                <div class="d-grid gap-1">
                  <?php foreach ($latest_masjid as $lm): ?>
                    <a href="<?= e(masjid_public_url($lm)) ?>" class="simas-tip-row">
                      <div class="text-truncate pe-2"><div class="fw-semibold text-truncate" style="font-size:0.83rem;"><?= e($lm->nama) ?></div><div class="text-muted text-truncate" style="font-size:0.72rem;"><?= e($lm->kabupaten_nama) ?></div></div>
                      <i class="fa-solid fa-angle-right text-muted small"></i>
                    </a>
                  <?php endforeach; ?>
                </div>
              </div>
              <div class="tab-pane fade" id="tabLatestMushalla">
                <div class="d-grid gap-1">
                  <?php foreach ($latest_mushalla as $lmu): ?>
                    <a href="<?= e(masjid_public_url($lmu)) ?>" class="simas-tip-row">
                      <div class="text-truncate pe-2"><div class="fw-semibold text-truncate" style="font-size:0.83rem;"><?= e($lmu->nama) ?></div><div class="text-muted text-truncate" style="font-size:0.72rem;"><?= e($lmu->kabupaten_nama) ?></div></div>
                      <i class="fa-solid fa-angle-right text-muted small"></i>
                    </a>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
            <div class="small text-muted text-center pt-2 mt-2 border-top" style="font-size:0.75rem;">5 profil terverifikasi terbaru</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bar Chart -->
    <div class="card border-0 rounded-4 mt-4 simas-reveal" style="box-shadow: var(--simas-shadow-sm);">
      <div class="card-body p-3 p-lg-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h3 class="h6 fw-bold mb-0" style="color:#004d44;"><i class="fa-solid fa-chart-column me-2" style="color:#00897b;"></i>Grafik Sebaran Masjid &amp; Mushalla per 14 Kabupaten/Kota</h3>
            <small class="text-muted">Perbandingan jumlah Masjid dan Mushalla terverifikasi di Kalimantan Tengah</small>
          </div>
          <a href="<?= site_url('statistik') ?>" class="btn btn-simas-frost btn-sm fw-semibold"><i class="fa-solid fa-table me-1"></i>Tabel Statistik Lengkap</a>
        </div>
        <div style="position:relative; height:310px;"><canvas id="chartSebaranKabKota"></canvas></div>
      </div>
    </div>
  </div>
</section>

<!-- 5. PETA SEBARAN INTERAKTIF -->
<section class="py-5 bg-white">
  <div class="container-xxl px-3 px-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 simas-reveal">
      <div>
        <span class="simas-section-eyebrow"><i class="fa-solid fa-map-location-dot"></i>Peta Geografis</span>
        <h2 class="simas-section-heading mb-1">Sebaran Masjid &amp; Mushalla Kalimantan Tengah</h2>
        <p class="text-muted small mb-0">Filter berdasarkan Kabupaten/Kota, Kecamatan, tipe, tipologi, atau status tanah.</p>
      </div>
      <a href="<?= site_url('peta') ?>" class="btn btn-simas-teal btn-simas-shimmer btn-sm px-3 py-2"><i class="fa-solid fa-expand me-1"></i>Buka Peta Layar Penuh</a>
    </div>

    <div class="row g-3 g-lg-4 simas-reveal">
      <div class="col-lg-4 col-xl-3">
        <div class="card border-0 rounded-4 h-100" style="background:#f8fbfa; border:1px solid var(--simas-border) !important;">
          <div class="card-body p-3">
            <div class="fw-bold small mb-3 d-flex align-items-center justify-content-between" style="color:#004d44;">
              <span><i class="fa-solid fa-sliders me-2 text-success"></i>Filter Peta</span>
              <span class="badge rounded-pill" id="homeMapCount" style="background:#005f54;">Memuat...</span>
            </div>
            <form id="homeMapFilter" class="d-grid gap-2">
              <div><label for="hmKab" class="form-label small fw-semibold mb-1">Kabupaten / Kota</label><select id="hmKab" class="form-select form-select-sm"><option value="">Seluruh Kalteng (14)</option><?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>"><?= e($k->nama) ?></option><?php endforeach; ?></select></div>
              <div><label for="hmKec" class="form-label small fw-semibold mb-1">Kecamatan</label><select id="hmKec" class="form-select form-select-sm"><option value="">Semua Kecamatan</option></select></div>
              <div><label for="hmJenis" class="form-label small fw-semibold mb-1">Tipe</label><select id="hmJenis" class="form-select form-select-sm"><option value="">Masjid &amp; Mushalla</option><option value="Masjid">Masjid</option><option value="Mushalla">Mushalla</option></select></div>
              <div><label for="hmTipologi" class="form-label small fw-semibold mb-1">Tipologi</label><select id="hmTipologi" class="form-select form-select-sm"><option value="">Semua Tipologi</option><?php foreach ($tipologis as $tp): ?><option value="<?= (int)$tp->id ?>" data-jenis="<?= e($tp->jenis) ?>"><?= e($tp->nama) ?></option><?php endforeach; ?></select></div>
              <div><label for="hmStatusTanah" class="form-label small fw-semibold mb-1">Status Tanah</label><select id="hmStatusTanah" class="form-select form-select-sm"><option value="">Semua Status</option><?php foreach ($status_tanah as $st): ?><option value="<?= (int)$st->id ?>"><?= e($st->nama) ?></option><?php endforeach; ?></select></div>
              <div class="d-flex gap-2 pt-2">
                <button type="button" id="hmReset" class="btn btn-outline-secondary btn-sm flex-fill">Reset</button>
                <button type="submit" class="btn btn-simas-teal btn-sm flex-fill">Tampilkan</button>
              </div>
            </form>
            <div class="mt-3 pt-3 border-top">
              <div class="small fw-semibold mb-2 text-muted">Fokus Cepat:</div>
              <div class="d-flex flex-wrap gap-1">
                <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 hm-quick" data-kab="1" data-kec="1">Kec. Jekan Raya</button>
                <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 hm-quick" data-kab="1" data-kec="">Palangka Raya</button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-8 col-xl-9">
        <div id="homeMapSebaran" class="simas-map-embed mb-3"></div>
        <div class="p-3 rounded-4 border" style="background:#f8fbfa;">
          <div class="row g-2 small">
            <div class="col-md-7">
              <div class="fw-bold mb-1" style="color:#004d44;">Legenda Masjid</div>
              <div class="d-flex flex-wrap gap-1">
                <?php foreach ($tip_masjid_all as $tm): ?><span class="simas-legend-pill"><span class="simas-color-dot" style="background:<?= e($tm->warna ?: '#00897B') ?>;"></span><?= e(str_replace('Masjid ', '', $tm->nama)) ?></span><?php endforeach; ?>
              </div>
            </div>
            <div class="col-md-5">
              <div class="fw-bold mb-1" style="color:#8b6914;">Legenda Mushalla</div>
              <div class="d-flex flex-wrap gap-1">
                <?php foreach ($tip_mushalla_all as $tmu): ?><span class="simas-legend-pill"><span class="simas-color-dot" style="background:<?= e($tmu->warna ?: '#E8A820') ?>;"></span><?= e(str_replace('Mushalla ', '', $tmu->nama)) ?></span><?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 6. CTA PENGAJUAN & BERKAS -->
<section class="py-4 bg-white">
  <div class="container-xxl px-3 px-lg-4 simas-reveal">
    <div class="simas-cta-banner p-4 p-lg-5">
      <div class="row align-items-center g-4 position-relative" style="z-index:2;">
        <div class="col-lg-5">
          <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(232,168,32,0.22); color:#ffe082; border:1px solid rgba(232,168,32,0.45);">
            <i class="fa-solid fa-paper-plane me-1"></i>Layanan Pengajuan Web PW DMI Prov Kalteng
          </span>
          <h2 class="h3 fw-bold mb-2">Ajukan Permohonan &amp; Kirim Berkas Melalui Web</h2>
          <p class="small opacity-85 mb-4">
            Takmir Masjid dan Mushalla di seluruh Kalimantan Tengah dapat mengajukan bantuan operasional, rehabilitasi, penataan akustik, insentif marbot, atau registrasi baru lengkap dengan unggah berkas secara daring.
          </p>
          <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('pengajuan') ?>" class="btn btn-simas-gold btn-simas-shimmer px-3 py-2 small">
              <i class="fa-solid fa-file-arrow-up me-1"></i>Buat Pengajuan Sekarang
            </a>
            <a href="<?= site_url('pengajuan/cek-status') ?>" class="btn btn-light fw-bold px-3 py-2 small" style="color:#004d44;">
              <i class="fa-solid fa-magnifying-glass me-1"></i>Cek Status Tiket
            </a>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="row g-3">
            <div class="col-md-4"><div class="simas-req-card"><i class="fa-solid fa-file-pdf fa-lg mb-2" style="color:#ffe082;"></i><h3 class="h6 fw-bold mb-1">Unggah Berkas Mudah</h3><p class="small opacity-85 mb-0">Lampirkan proposal, RAB, SK Takmir, atau surat pengantar (PDF/DOCX/XLSX/Foto).</p></div></div>
            <div class="col-md-4"><div class="simas-req-card"><i class="fa-solid fa-ticket fa-lg mb-2" style="color:#ffe082;"></i><h3 class="h6 fw-bold mb-1">Pantau Real-Time</h3><p class="small opacity-85 mb-0">Dapatkan kode tiket otomatis untuk melacak verifikasi, persetujuan, hingga pencairan.</p></div></div>
            <div class="col-md-4"><div class="simas-req-card"><i class="fa-solid fa-shield-halved fa-lg mb-2" style="color:#ffe082;"></i><h3 class="h6 fw-bold mb-1">Data Sensitif Aman</h3><p class="small opacity-85 mb-0">Dokumen dan rekening masjid dilindungi akses ketat khusus PW DMI Prov Kalteng &amp; Takmir.</p></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 7. MASJID UNGGULAN & INFO TERKINI -->
<section class="py-5" style="background:#f8fbfa;">
  <div class="container-xxl px-3 px-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4 simas-reveal">
      <div><span class="simas-section-eyebrow"><i class="fa-solid fa-star"></i>Profil Pilihan</span><h2 class="simas-section-heading mb-0">Masjid &amp; Mushalla Unggulan Kalteng</h2></div>
      <div class="d-flex gap-2">
        <a href="<?= site_url('profil/masjid') ?>" class="btn btn-simas-frost btn-sm">Semua Masjid</a>
        <a href="<?= site_url('profil/mushalla') ?>" class="btn btn-simas-frost btn-sm">Semua Mushalla</a>
      </div>
    </div>

    <div class="row g-4 mb-5">
      <?php foreach ($unggulan as $item): ?>
        <div class="col-md-6 col-lg-4 simas-reveal">
          <article class="simas-mosque-card">
            <div class="simas-mosque-thumb">
              <img src="<?= e(foto_url($item->foto_utama)) ?>" alt="<?= e($item->nama) ?>" loading="lazy">
              <div class="simas-thumb-badges">
                <?= badge_tipologi($item->tipologi_nama, $item->tipologi_badge) ?>
                <?php if ((int)$item->is_unggulan === 1): ?><span class="badge bg-warning text-dark"><i class="fa-solid fa-star me-1"></i>Unggulan</span><?php endif; ?>
              </div>
            </div>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <div class="mb-2"><span class="badge-simas-id"><?= e($item->kode_registrasi) ?></span></div>
              <h3 class="h6 fw-bold mb-1"><a href="<?= e(masjid_public_url($item)) ?>" class="text-decoration-none text-dark"><?= e($item->nama) ?></a></h3>
              <p class="small text-muted mb-3 flex-grow-1"><i class="fa-solid fa-location-dot me-1" style="color:#00897b;"></i><?= e($item->kelurahan_nama) ?>, Kec. <?= e($item->kecamatan_nama) ?>, <?= e($item->kabupaten_nama) ?></p>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                <span class="text-muted"><i class="fa-solid fa-users me-1" style="color:#00897b;"></i><?= format_angka($item->daya_tampung) ?> jamaah</span>
                <a href="<?= e(masjid_public_url($item)) ?>" class="btn btn-simas-teal btn-sm px-3">Detail &rarr;</a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($artikels)): ?>
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4 simas-reveal">
        <div>
          <span class="simas-section-eyebrow"><i class="fa-solid fa-book-open"></i>Artikel Kemasjidan</span>
          <h2 class="simas-section-heading mb-0">Artikel Pilihan PW DMI Prov Kalteng</h2>
        </div>
        <a href="<?= site_url('artikel') ?>" class="btn btn-simas-teal btn-sm">Lihat Semua Artikel &rarr;</a>
      </div>
      <div class="row g-4 mb-5">
        <?php foreach ($artikels as $ar): ?>
          <div class="col-md-4 simas-reveal">
            <article class="simas-mosque-card h-100">
              <a href="<?= site_url('artikel/' . e($ar->slug)) ?>" class="simas-mosque-thumb d-block">
                <img src="<?= e(foto_url($ar->gambar)) ?>" alt="<?= e($ar->judul) ?>" loading="lazy">
                <div class="simas-thumb-badges">
                  <span class="badge badge-simas-emerald"><?= e($ar->kategori) ?></span>
                  <span class="badge bg-dark bg-opacity-75 text-white"><i class="fa-regular fa-clock me-1"></i><?= (int)$ar->waktu_baca ?> mnt</span>
                </div>
              </a>
              <div class="p-3 d-flex flex-column flex-grow-1">
                <div class="d-flex justify-content-between small text-muted mb-1">
                  <span><i class="fa-solid fa-user-pen me-1 text-success"></i><?= e($ar->penulis) ?></span>
                  <span><?= e(format_tanggal_indo($ar->published_at)) ?></span>
                </div>
                <h3 class="h6 fw-bold mb-2"><a href="<?= site_url('artikel/' . e($ar->slug)) ?>" class="text-decoration-none text-dark"><?= e($ar->judul) ?></a></h3>
                <p class="small text-muted mb-3 flex-grow-1"><?= e($ar->ringkasan) ?></p>
                <a href="<?= site_url('artikel/' . e($ar->slug)) ?>" class="small fw-bold text-decoration-none" style="color:#005f54;">Baca Artikel &rarr;</a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($berita)): ?>
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4 simas-reveal">
        <div><span class="simas-section-eyebrow"><i class="fa-solid fa-newspaper"></i>Info Terkini</span><h2 class="simas-section-heading mb-0">Berita &amp; Informasi PW DMI Prov Kalteng</h2></div>
        <a href="<?= site_url('info-terkini') ?>" class="btn btn-simas-frost btn-sm">Lihat Semua Berita &rarr;</a>
      </div>
      <div class="row g-4">
        <?php foreach ($berita as $b): ?>
          <div class="col-md-4 simas-reveal">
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

  var defaultCenter = [-1.85, 113.45], defaultZoom = 7;
  var map = L.map("homeMapSebaran", { scrollWheelZoom: false }).setView(defaultCenter, defaultZoom);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19, attribution: "&copy; OpenStreetMap | PW DMI Prov Kalteng"
  }).addTo(map);
  var clusterGroup = L.markerClusterGroup({ showCoverageOnHover: false, maxClusterRadius: 48 });
  map.addLayer(clusterGroup);

  SimasApp.bindJenisTipologi("#hmJenis", "#hmTipologi");
  SimasApp.bindWilayahCascade({ kabSelector: "#hmKab", kecSelector: "#hmKec", kecPlaceholder: "Semua Kecamatan" });

  function loadHomeMap() {
    $("#homeMapCount").text("Memuat...");
    var params = {
      kabupaten_kota_id: $("#hmKab").val(),
      kecamatan_id: $("#hmKec").val() || $("#hmKec").data("selected") || "",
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
      $("#homeMapCount").text(items.length + " Lokasi");
      if (res && res.focus) map.flyTo([res.focus.lat, res.focus.lng], res.focus.zoom, { duration: 0.8 });
      else if (bounds.length && (params.kabupaten_kota_id || params.kecamatan_id || params.tipologi_id || params.status_tanah_id)) map.fitBounds(bounds, { padding: [36, 36], maxZoom: 13 });
      else if (!params.kabupaten_kota_id && !params.kecamatan_id) map.setView(defaultCenter, defaultZoom);
    });
  }

  $("#homeMapFilter").on("submit", function(e) { e.preventDefault(); $("#hmKec").data("selected", ""); loadHomeMap(); });
  $("#hmReset").on("click", function() {
    $("#hmKab, #hmJenis, #hmTipologi, #hmStatusTanah").val("");
    $("#hmKec").html("<option value=\"\">Semua Kecamatan</option>").data("selected", "");
    loadHomeMap();
  });
  $(".hm-quick").on("click", function() {
    var kab = $(this).data("kab"), kec = $(this).data("kec");
    $("#hmKab").val(kab);
    $("#hmKec").data("selected", kec || "");
    SimasApp.bindWilayahCascade({ kabSelector: "#hmKab", kecSelector: "#hmKec", selectedKab: kab, selectedKec: kec || "", onKecLoaded: function() { loadHomeMap(); } });
  });
  loadHomeMap();
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
