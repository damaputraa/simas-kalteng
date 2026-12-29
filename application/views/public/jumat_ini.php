<?php
$today_iso = date('Y-m-d');
$cnt_jumat  = count($jumat_list);
$cnt_kajian = count($kajian_list);
?>

<section class="simas-page-banner py-4">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Info Jumat Ini &amp; Agenda Kajian Lokal</li>
      </ol>
    </nav>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
      <div>
        <span class="badge rounded-pill px-3 py-1 mb-2" style="background:rgba(250,204,21,0.2); color:#fde047; border:1px solid rgba(250,204,21,0.4);">
          <i class="fa-solid fa-mosque me-1"></i>Layanan Rutin Jamaah Kalimantan Tengah
        </span>
        <h1 class="h3 fw-bold mb-1">Info &ldquo;Jumat Ini&rdquo; &amp; Agenda Kajian Lokal</h1>
        <p class="small opacity-90 mb-0" style="max-width:680px;">Temukan lokasi masjid, nama Khatib &amp; Imam Shalat Jumat terdekat dari posisi Anda, serta jadwal kajian dan pengajian rutin di Kalimantan Tengah.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" id="btnSortGps" class="btn btn-simas-gold btn-simas-shimmer btn-sm rounded-pill px-4 py-2 fw-bold w-100 w-sm-auto">
          <i class="fa-solid fa-location-crosshairs me-1"></i>Urutkan Terdekat dari Lokasi Saya
        </button>
      </div>
    </div>
  </div>
</section>

<section class="py-4 py-lg-5" style="background:linear-gradient(180deg,#f5fbf9 0%, #fcfdfb 55%, #ffffff 100%);">
  <div class="container-xxl px-3 px-lg-4">

    <!-- 2 Soft Gradient Summary Strip Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <button type="button" class="simas-jumat-stat-card stat-emerald w-100 text-start" data-jump-tab="#tabBtnKhatib">
          <div class="d-flex align-items-center justify-content-between gap-2 gap-sm-3 w-100">
            <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0 flex-grow-1">
              <span class="simas-jumat-stat-icon icon-emerald"><i class="fa-solid fa-person-praying"></i></span>
              <div class="min-w-0 flex-grow-1">
                <div class="small fw-bold text-uppercase" style="color:#047857; letter-spacing:0.05em; font-size:0.7rem;">Shalat Jumat</div>
                <div class="fw-bold text-dark lh-sm">Jadwal Khatib &amp; Imam Jumat</div>
                <div class="text-muted mt-1" style="font-size:0.77rem; line-height:1.35;">Daftar khatib, imam &amp; jadwal shalat Jumat masjid terdekat</div>
              </div>
            </div>
            <div class="text-end flex-shrink-0 ps-1">
              <div class="h3 fw-bold mb-0 tabular-nums" style="color:#005f54;"><?= format_angka($cnt_jumat) ?></div>
              <div class="text-muted" style="font-size:0.72rem;">Jadwal</div>
            </div>
          </div>
        </button>
      </div>
      <div class="col-md-6">
        <button type="button" class="simas-jumat-stat-card stat-amber w-100 text-start" data-jump-tab="#tabBtnKajian">
          <div class="d-flex align-items-center justify-content-between gap-2 gap-sm-3 w-100">
            <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0 flex-grow-1">
              <span class="simas-jumat-stat-icon icon-amber"><i class="fa-solid fa-book-quran"></i></span>
              <div class="min-w-0 flex-grow-1">
                <div class="small fw-bold text-uppercase" style="color:#b45309; letter-spacing:0.05em; font-size:0.7rem;">Pengajian &amp; Majelis</div>
                <div class="fw-bold text-dark lh-sm">Agenda Kajian Lokal</div>
                <div class="text-muted mt-1" style="font-size:0.77rem; line-height:1.35;">Kajian rutin, tabligh &amp; kegiatan hari ini / mendatang</div>
              </div>
            </div>
            <div class="text-end flex-shrink-0 ps-1">
              <div class="h3 fw-bold mb-0 tabular-nums" style="color:#92400e;"><?= format_angka($cnt_kajian) ?></div>
              <div class="text-muted" style="font-size:0.72rem;">Agenda</div>
            </div>
          </div>
        </button>
      </div>
    </div>

    <!-- Soft Filter & Live Search Bar -->
    <div class="simas-jumat-filter-box mb-4">
      <form method="get" action="<?= site_url('jumat-ini') ?>" class="row g-3 align-items-end">
        <div class="col-md-4 col-lg-4">
          <label class="form-label small fw-bold text-secondary mb-1"><i class="fa-solid fa-map-pin text-success me-1"></i>Filter Kabupaten / Kota</label>
          <select name="kabupaten_kota_id" class="form-select" onchange="this.form.submit()">
            <option value="">Seluruh Kalimantan Tengah (14 Kab/Kota)</option>
            <?php foreach ($kabupatens as $kb): ?>
              <option value="<?= (int)$kb->id ?>" <?= ((int)$selected_kab === (int)$kb->id) ? 'selected' : '' ?>><?= e($kb->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-5 col-lg-4">
          <label class="form-label small fw-bold text-secondary mb-1"><i class="fa-solid fa-magnifying-glass text-success me-1"></i>Cari Cepat</label>
          <input type="search" id="jumatLiveSearch" class="form-control" placeholder="Ketik nama masjid, khatib, pemateri, atau tema...">
        </div>
        <div class="col-md-3 col-lg-4 d-flex flex-wrap align-items-center justify-content-lg-end gap-2">
          <div id="gpsStatusPill" class="simas-gps-pill">
            <i class="fa-solid fa-compass text-success me-1"></i><span>Aktifkan GPS untuk urutan terdekat</span>
          </div>
          <?php if ($selected_kab > 0): ?>
            <a href="<?= site_url('jumat-ini') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Reset</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- Clean Soft Segmented Pill Tabs (2 Focused Tabs Only) -->
    <div class="d-flex justify-content-center justify-content-md-start mb-4">
      <ul class="nav simas-jumat-tabs" id="jumatTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button id="tabBtnKhatib" class="nav-link active" data-bs-toggle="pill" data-bs-target="#paneKhatib" type="button" role="tab">
            <i class="fa-solid fa-person-praying me-2"></i>Khatib &amp; Imam Jumat
            <span class="simas-tab-count"><?= $cnt_jumat ?></span>
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button id="tabBtnKajian" class="nav-link" data-bs-toggle="pill" data-bs-target="#paneKajian" type="button" role="tab">
            <i class="fa-solid fa-book-quran me-2"></i>Agenda Kajian Lokal
            <span class="simas-tab-count"><?= $cnt_kajian ?></span>
          </button>
        </li>
      </ul>
    </div>

    <div class="tab-content">
      <!-- TAB 1: JADWAL KHATIB & IMAM SHALAT JUMAT -->
      <div class="tab-pane fade show active" id="paneKhatib" role="tabpanel">
        <?php if (empty($jumat_list)): ?>
          <div class="simas-jumat-empty">
            <div class="simas-jumat-empty-icon icon-emerald"><i class="fa-solid fa-mosque"></i></div>
            <h2 class="h5 fw-bold text-dark mb-1">Belum Ada Jadwal Khatib &amp; Imam Jumat Terpublikasi</h2>
            <p class="small text-muted mx-auto mb-4" style="max-width:460px;">Jadwal Khatib, Imam, dan Muadzin mingguan yang diperbarui pengurus takmir melalui Panel Admin Masjid akan tampil otomatis di sini.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
              <a href="<?= site_url('profil/masjid') ?>" class="btn btn-simas-teal rounded-pill px-4 py-2 fw-semibold">Telusuri Direktori Masjid &rarr;</a>
              <a href="<?= site_url('peta') ?>" class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold"><i class="fa-solid fa-map-location-dot me-1"></i>Lihat Peta Sebaran</a>
            </div>
          </div>
        <?php else: ?>
          <div class="row g-3 g-lg-4" id="jumatGrid">
            <?php foreach ($jumat_list as $jm):
              $detail_url = !empty($jm->masjid_slug) ? site_url('masjid/' . e($jm->masjid_slug)) : site_url('profil/detail/' . (int)$jm->rumah_ibadah_id);
              $has_coord  = !empty($jm->latitude) && !empty($jm->longitude);
              $search_blob = strtolower(trim($jm->masjid_nama . ' ' . $jm->nama_khatib . ' ' . $jm->nama_imam . ' ' . $jm->tema_khutbah . ' ' . $jm->kabupaten_nama . ' ' . $jm->kecamatan_nama));
            ?>
              <div class="col-md-6 col-lg-4 gps-sortable-card jumat-filter-item" data-lat="<?= $has_coord ? e($jm->latitude) : '' ?>" data-lng="<?= $has_coord ? e($jm->longitude) : '' ?>" data-search="<?= e($search_blob) ?>">
                <article class="simas-jumat-card h-100">
                  <div class="simas-jumat-card-head head-emerald">
                    <span class="small fw-bold" style="color:#005f54;"><i class="fa-regular fa-calendar me-1 text-success"></i><?= e(format_tanggal_indo($jm->tanggal_jumat)) ?></span>
                    <span class="badge rounded-pill px-3 py-1 fw-bold" style="background:#ffffff; color:#005f54; border:1px solid #a7f3d0;"><?= e(!empty($jm->waktu_jumat) ? $jm->waktu_jumat : '11:45 WIB') ?></span>
                  </div>
                  <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                      <h3 class="h6 fw-bold mb-0"><a href="<?= $detail_url ?>" class="text-decoration-none text-dark"><?= e($jm->masjid_nama) ?></a></h3>
                      <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle d-none gps-dist-badge text-nowrap"></span>
                    </div>
                    <div class="small text-muted mb-3">
                      <i class="fa-solid fa-location-dot text-success me-1"></i><?= e($jm->masjid_alamat) ?><?= !empty($jm->kecamatan_nama) ? ', Kec. ' . e($jm->kecamatan_nama) : '' ?>, <?= e($jm->kabupaten_nama) ?>
                    </div>

                    <div class="simas-jumat-info-box mb-3 flex-grow-1">
                      <div class="d-flex justify-content-between gap-2 mb-1 small">
                        <span class="text-muted">Khatib</span>
                        <strong class="text-dark text-end"><?= e($jm->nama_khatib) ?></strong>
                      </div>
                      <?php if (!empty($jm->nama_imam)): ?>
                        <div class="d-flex justify-content-between gap-2 mb-1 small">
                          <span class="text-muted">Imam</span>
                          <strong class="text-dark text-end"><?= e($jm->nama_imam) ?></strong>
                        </div>
                      <?php endif; ?>
                      <?php if (!empty($jm->nama_muadzin)): ?>
                        <div class="d-flex justify-content-between gap-2 mb-1 small">
                          <span class="text-muted">Muadzin</span>
                          <span class="text-dark text-end"><?= e($jm->nama_muadzin) ?></span>
                        </div>
                      <?php endif; ?>
                      <?php if (!empty($jm->tema_khutbah)): ?>
                        <div class="mt-2 pt-2 border-top small fw-semibold" style="color:#005f54;">
                          <i class="fa-solid fa-quote-left me-1 opacity-50"></i><?= e($jm->tema_khutbah) ?>
                        </div>
                      <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2 mt-auto">
                      <a href="<?= $detail_url ?>" class="btn btn-simas-teal btn-sm rounded-pill flex-fill fw-semibold">Profil Masjid</a>
                      <?php if ($has_coord): ?>
                        <a href="https://www.google.com/maps?q=<?= urlencode($jm->latitude . ',' . $jm->longitude) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm rounded-pill px-3" title="Petunjuk Arah Google Maps">
                          <i class="fa-solid fa-diamond-turn-right me-1"></i>Rute
                        </a>
                      <?php endif; ?>
                    </div>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
          <div id="jumatSearchEmpty" class="simas-jumat-empty d-none mt-3">
            <div class="small text-muted">Tidak ditemukan jadwal khatib yang cocok dengan kata kunci pencarian.</div>
          </div>
        <?php endif; ?>
      </div>

      <!-- TAB 2: AGENDA KAJIAN & PENGAJIAN LOKAL -->
      <div class="tab-pane fade" id="paneKajian" role="tabpanel">
        <?php if (empty($kajian_list)): ?>
          <div class="simas-jumat-empty">
            <div class="simas-jumat-empty-icon icon-amber"><i class="fa-solid fa-book-quran"></i></div>
            <h2 class="h5 fw-bold text-dark mb-1">Belum Ada Agenda Kajian Lokal Mendatang</h2>
            <p class="small text-muted mx-auto mb-4" style="max-width:460px;">Jadwal kajian rutin, pengajian, dan kegiatan keislaman yang diinput pengurus masjid akan tampil otomatis di sini.</p>
            <a href="<?= site_url('profil/masjid') ?>" class="btn btn-simas-teal rounded-pill px-4 py-2 fw-semibold">Lihat Daftar Masjid &amp; Mushalla &rarr;</a>
          </div>
        <?php else: ?>
          <div class="row g-3 g-lg-4" id="kajianGrid">
            <?php foreach ($kajian_list as $kg):
              $is_today   = ($kg->tanggal === $today_iso);
              $has_coord  = !empty($kg->latitude) && !empty($kg->longitude);
              $detail_url = !empty($kg->masjid_slug) ? site_url('masjid/' . e($kg->masjid_slug)) : site_url('profil/detail/' . (int)$kg->rumah_ibadah_id);
              $search_blob = strtolower(trim($kg->judul . ' ' . $kg->kategori . ' ' . $kg->penceramah . ' ' . $kg->masjid_nama . ' ' . $kg->kabupaten_nama));
            ?>
              <div class="col-md-6 col-lg-4 gps-sortable-card jumat-filter-item" data-lat="<?= $has_coord ? e($kg->latitude) : '' ?>" data-lng="<?= $has_coord ? e($kg->longitude) : '' ?>" data-search="<?= e($search_blob) ?>">
                <article class="simas-jumat-card h-100">
                  <div class="simas-jumat-card-head head-amber">
                    <div class="d-flex flex-wrap align-items-center gap-1">
                      <span class="badge rounded-pill px-2 py-1 fw-bold" style="background:#ffffff; color:#92400e; border:1px solid #fde68a;"><?= e($kg->kategori) ?></span>
                      <?php if ($is_today): ?>
                        <span class="badge rounded-pill bg-danger text-white">Hari Ini</span>
                      <?php endif; ?>
                    </div>
                    <span class="badge rounded-pill bg-white text-success border d-none gps-dist-badge"></span>
                  </div>
                  <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                    <h3 class="h6 fw-bold mb-2 text-dark" style="line-height:1.4;"><?= e($kg->judul) ?></h3>
                    <div class="small fw-semibold mb-2" style="color:#00695c;">
                      <i class="fa-regular fa-calendar me-1 text-warning"></i><?= e(format_tanggal_indo($kg->tanggal)) ?>
                      <?= !empty($kg->waktu) ? ' &bull; ' . e($kg->waktu) : '' ?>
                    </div>
                    <?php if (!empty($kg->penceramah)): ?>
                      <div class="small text-dark mb-2"><i class="fa-solid fa-user-tie text-warning me-1"></i>Pemateri: <strong><?= e($kg->penceramah) ?></strong></div>
                    <?php endif; ?>
                    <div class="small text-muted mb-3 flex-grow-1">
                      <i class="fa-solid fa-mosque text-success me-1"></i><strong><?= e($kg->masjid_nama) ?></strong> &mdash; <?= !empty($kg->kecamatan_nama) ? 'Kec. ' . e($kg->kecamatan_nama) . ', ' : '' ?><?= e($kg->kabupaten_nama) ?>
                    </div>
                    <div class="d-flex gap-2 pt-3 border-top mt-auto">
                      <a href="<?= $detail_url ?>" class="btn btn-simas-teal btn-sm rounded-pill flex-fill fw-semibold">Lihat Masjid</a>
                      <?php if ($has_coord): ?>
                        <a href="https://www.google.com/maps?q=<?= urlencode($kg->latitude . ',' . $kg->longitude) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm rounded-pill px-3" title="Petunjuk Arah Google Maps"><i class="fa-solid fa-diamond-turn-right me-1"></i>Rute</a>
                      <?php endif; ?>
                    </div>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
          <div id="kajianSearchEmpty" class="simas-jumat-empty d-none mt-3">
            <div class="small text-muted">Tidak ditemukan agenda kajian yang cocok dengan kata kunci pencarian.</div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php
$page_script = '<script>
$(function() {
  // Klik kartu ringkasan atas langsung mengaktifkan tab terkait
  $("[data-jump-tab]").on("click", function() {
    var sel = $(this).data("jump-tab");
    var btn = document.querySelector(sel);
    if (btn && typeof bootstrap !== "undefined") {
      bootstrap.Tab.getOrCreateInstance(btn).show();
    }
  });

  // Pencarian real-time lintas Khatib & Kajian
  $("#jumatLiveSearch").on("input", function() {
    var q = $.trim($(this).val()).toLowerCase();
    [["#jumatGrid", "#jumatSearchEmpty"], ["#kajianGrid", "#kajianSearchEmpty"]].forEach(function(pair) {
      var $grid = $(pair[0]);
      if (!$grid.length) return;
      var shown = 0;
      $grid.find(".jumat-filter-item").each(function() {
        var txt = ($(this).attr("data-search") || "").toLowerCase();
        var ok = (q === "" || txt.indexOf(q) !== -1);
        $(this).toggleClass("d-none", !ok);
        if (ok) shown++;
      });
      $(pair[1]).toggleClass("d-none", shown > 0);
    });
  });

  function haversineKm(lat1, lon1, lat2, lon2) {
    var R = 6371;
    var dLat = (lat2 - lat1) * Math.PI / 180;
    var dLon = (lon2 - lon1) * Math.PI / 180;
    var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2);
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  }

  function sortGridByGps(gridSelector, userLat, userLng) {
    var $grid = $(gridSelector);
    if (!$grid.length) return;
    var cards = $grid.children(".gps-sortable-card").get();
    cards.forEach(function(el) {
      var $el = $(el);
      var lat = parseFloat($el.attr("data-lat"));
      var lng = parseFloat($el.attr("data-lng"));
      if (!isNaN(lat) && !isNaN(lng)) {
        var km = haversineKm(userLat, userLng, lat, lng);
        $el.data("dist-km", km);
        $el.find(".gps-dist-badge").removeClass("d-none").html("<i class=\"fa-solid fa-location-arrow me-1\"></i>" + km.toFixed(1) + " km");
      } else {
        $el.data("dist-km", 999999);
      }
    });
    cards.sort(function(a, b) {
      return ($(a).data("dist-km") || 999999) - ($(b).data("dist-km") || 999999);
    });
    $.each(cards, function(_, card) { $grid.append(card); });
  }

  $("#btnSortGps").on("click", function() {
    var $btn = $(this);
    if (!navigator.geolocation) {
      $("#gpsStatusPill").html("<i class=\"fa-solid fa-triangle-exclamation text-danger me-1\"></i><span class=\"text-danger\">Browser tidak mendukung GPS.</span>");
      return;
    }
    $btn.prop("disabled", true).html("<i class=\"fa-solid fa-spinner fa-spin me-1\"></i>Mendeteksi lokasi...");
    navigator.geolocation.getCurrentPosition(function(pos) {
      var lat = pos.coords.latitude, lng = pos.coords.longitude;
      sortGridByGps("#jumatGrid", lat, lng);
      sortGridByGps("#kajianGrid", lat, lng);
      $("#gpsStatusPill").html("<i class=\"fa-solid fa-circle-check text-success me-1\"></i><span class=\"text-success fw-semibold\">Diurutkan dari lokasi Anda</span>");
      $btn.prop("disabled", false).html("<i class=\"fa-solid fa-location-crosshairs me-1\"></i>Perbarui Lokasi Saya");
    }, function() {
      $("#gpsStatusPill").html("<i class=\"fa-solid fa-triangle-exclamation text-danger me-1\"></i><span class=\"text-danger\">Izin lokasi ditolak di browser.</span>");
      $btn.prop("disabled", false).html("<i class=\"fa-solid fa-location-crosshairs me-1\"></i>Urutkan Terdekat dari Lokasi Saya");
    }, { enableHighAccuracy: true, timeout: 8000 });
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
