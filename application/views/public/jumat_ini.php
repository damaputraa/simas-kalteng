<?php
$today_iso = date('Y-m-d');
$tipe_zk_label = array(
    'zakat_fitrah' => array('label' => 'Zakat Fitrah', 'cls' => 'bg-success-subtle text-success border-success-subtle'),
    'zakat_mal'    => array('label' => 'Zakat Mal / Infak', 'cls' => 'bg-primary-subtle text-primary border-primary-subtle'),
    'kurban'       => array('label' => 'Penyaluran Kurban', 'cls' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle')
);
?>

<section class="simas-page-banner py-4">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Info Jumat Ini &amp; Kajian Lokal</li>
      </ol>
    </nav>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
      <div>
        <span class="badge rounded-pill px-3 py-1 mb-2" style="background:rgba(250,204,21,0.2); color:#fde047; border:1px solid rgba(250,204,21,0.4);">
          <i class="fa-solid fa-mosque me-1"></i>Layanan Rutin Jamaah Kalimantan Tengah
        </span>
        <h1 class="h3 fw-bold mb-1">Info &ldquo;Jumat Ini&rdquo;, Agenda Kajian &amp; Zakat/Kurban</h1>
        <p class="small opacity-90 mb-0">Temukan lokasi &amp; nama khatib Shalat Jumat terdekat dari posisi Anda, jadwal kajian hari ini, serta informasi penyaluran zakat &amp; kurban masjid.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" id="btnSortGps" class="btn btn-simas-gold btn-simas-shimmer btn-sm px-3 py-2 fw-bold">
          <i class="fa-solid fa-location-crosshairs me-1"></i>Urutkan Terdekat dari Lokasi Saya
        </button>
      </div>
    </div>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <!-- Filter Wilayah & Status GPS -->
  <div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
      <form method="get" action="<?= site_url('jumat-ini') ?>" class="row g-2 align-items-end">
        <div class="col-md-5 col-lg-4">
          <label class="form-label small fw-semibold mb-1">Filter Kabupaten / Kota</label>
          <select name="kabupaten_kota_id" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Seluruh Kalimantan Tengah (14 Kab/Kota)</option>
            <?php foreach ($kabupatens as $kb): ?>
              <option value="<?= (int)$kb->id ?>" <?= ((int)$selected_kab === (int)$kb->id) ? 'selected' : '' ?>><?= e($kb->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-7 col-lg-8 d-flex flex-wrap align-items-center justify-content-md-end gap-2">
          <div id="gpsStatusPill" class="small text-muted">
            <i class="fa-solid fa-compass me-1 text-success"></i>Aktifkan lokasi untuk melihat jarak (km) ke masjid terdekat.
          </div>
          <?php if ($selected_kab > 0): ?>
            <a href="<?= site_url('jumat-ini') ?>" class="btn btn-outline-secondary btn-sm">Reset Wilayah</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <!-- Navigation Pills -->
  <ul class="nav nav-pills gap-2 mb-4" id="jumatTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active fw-semibold rounded-pill px-3" data-bs-toggle="pill" data-bs-target="#paneKhatib" type="button">
        <i class="fa-solid fa-person-praying me-1"></i>Khatib &amp; Imam Jumat <span class="badge bg-white text-success ms-1"><?= count($jumat_list) ?></span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-semibold rounded-pill px-3" data-bs-toggle="pill" data-bs-target="#paneKajian" type="button">
        <i class="fa-solid fa-book-quran me-1"></i>Agenda Kajian Lokal <span class="badge bg-success-subtle text-success ms-1"><?= count($kajian_list) ?></span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-semibold rounded-pill px-3" data-bs-toggle="pill" data-bs-target="#paneZakat" type="button">
        <i class="fa-solid fa-hand-holding-heart me-1"></i>Info Zakat &amp; Kurban <span class="badge bg-warning-subtle text-warning-emphasis ms-1"><?= count($zakat_list) ?></span>
      </button>
    </li>
  </ul>

  <div class="tab-content">
    <!-- TAB 1: JADWAL KHATIB & IMAM SHALAT JUMAT -->
    <div class="tab-pane fade show active" id="paneKhatib">
      <?php if (empty($jumat_list)): ?>
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body text-center py-5">
            <div class="fs-1 text-muted opacity-50 mb-2"><i class="fa-solid fa-mosque"></i></div>
            <h2 class="h6 fw-bold mb-1">Belum Ada Jadwal Khatib Jumat Terpublikasi</h2>
            <p class="small text-muted mb-3">Pengurus takmir masjid dapat memperbarui jadwal Imam &amp; Khatib mingguan melalui Panel Admin Masjid.</p>
            <a href="<?= site_url('profil/masjid') ?>" class="btn btn-simas-teal btn-sm px-3">Telusuri Direktori Masjid &rarr;</a>
          </div>
        </div>
      <?php else: ?>
        <div class="row g-3" id="jumatGrid">
          <?php foreach ($jumat_list as $jm):
            $detail_url = !empty($jm->masjid_slug) ? site_url('masjid/' . e($jm->masjid_slug)) : site_url('profil/detail/' . (int)$jm->rumah_ibadah_id);
            $has_coord  = !empty($jm->latitude) && !empty($jm->longitude);
          ?>
            <div class="col-md-6 col-lg-4 gps-sortable-card" data-lat="<?= $has_coord ? e($jm->latitude) : '' ?>" data-lng="<?= $has_coord ? e($jm->longitude) : '' ?>">
              <article class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="px-3 py-2 d-flex justify-content-between align-items-center" style="background:linear-gradient(120deg,#004d44,#00695c); color:#fff;">
                  <span class="small fw-bold"><i class="fa-regular fa-calendar me-1 text-warning"></i><?= e(format_tanggal_indo($jm->tanggal_jumat)) ?></span>
                  <span class="badge bg-warning text-dark fw-bold"><?= e($jm->waktu_jumat ?: '11:45 WIB') ?></span>
                </div>
                <div class="card-body p-3 d-flex flex-column">
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                    <h3 class="h6 fw-bold mb-0"><a href="<?= $detail_url ?>" class="text-decoration-none text-dark"><?= e($jm->masjid_nama) ?></a></h3>
                    <span class="badge bg-success-subtle text-success border border-success-subtle d-none gps-dist-badge text-nowrap"></span>
                  </div>
                  <div class="small text-muted mb-3">
                    <i class="fa-solid fa-location-dot text-success me-1"></i><?= e($jm->masjid_alamat) ?>, Kec. <?= e($jm->kecamatan_nama) ?>, <?= e($jm->kabupaten_nama) ?>
                  </div>

                  <div class="p-2 px-3 rounded-3 mb-3 small flex-grow-1" style="background:#f8fbfa; border:1px solid #e2efec;">
                    <div class="mb-1"><span class="text-muted">Khatib:</span> <strong class="text-dark"><?= e($jm->nama_khatib) ?></strong></div>
                    <?php if (!empty($jm->nama_imam)): ?>
                      <div class="mb-1"><span class="text-muted">Imam:</span> <strong><?= e($jm->nama_imam) ?></strong></div>
                    <?php endif; ?>
                    <?php if (!empty($jm->nama_muadzin)): ?>
                      <div class="mb-1"><span class="text-muted">Muadzin:</span> <?= e($jm->nama_muadzin) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($jm->tema_khutbah)): ?>
                      <div class="mt-2 pt-2 border-top text-success fw-semibold"><i class="fa-solid fa-quote-left me-1 opacity-50"></i><?= e($jm->tema_khutbah) ?></div>
                    <?php endif; ?>
                  </div>

                  <div class="d-flex gap-2">
                    <a href="<?= $detail_url ?>" class="btn btn-simas-teal btn-sm flex-fill">Profil Masjid</a>
                    <?php if ($has_coord): ?>
                      <a href="https://www.google.com/maps?q=<?= urlencode($jm->latitude . ',' . $jm->longitude) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm" title="Petunjuk Arah Google Maps">
                        <i class="fa-solid fa-diamond-turn-right"></i> Rute
                      </a>
                    <?php endif; ?>
                  </div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- TAB 2: AGENDA KAJIAN & PENGAJIAN LOKAL -->
    <div class="tab-pane fade" id="paneKajian">
      <?php if (empty($kajian_list)): ?>
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body text-center py-5">
            <div class="fs-1 text-muted opacity-50 mb-2"><i class="fa-regular fa-calendar"></i></div>
            <h2 class="h6 fw-bold mb-1">Belum Ada Agenda Kajian Mendatang</h2>
            <p class="small text-muted mb-0">Jadwal kajian dan pengajian rutin yang diinput pengurus masjid akan tampil otomatis di sini.</p>
          </div>
        </div>
      <?php else: ?>
        <div class="row g-3" id="kajianGrid">
          <?php foreach ($kajian_list as $kg):
            $is_today = ($kg->tanggal === $today_iso);
            $has_coord = !empty($kg->latitude) && !empty($kg->longitude);
            $detail_url = !empty($kg->masjid_slug) ? site_url('masjid/' . e($kg->masjid_slug)) : site_url('profil/detail/' . (int)$kg->rumah_ibadah_id);
          ?>
            <div class="col-md-6 col-lg-4 gps-sortable-card" data-lat="<?= $has_coord ? e($kg->latitude) : '' ?>" data-lng="<?= $has_coord ? e($kg->longitude) : '' ?>">
              <article class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex flex-column">
                  <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                    <div class="d-flex flex-wrap gap-1">
                      <span class="badge bg-success-subtle text-success border border-success-subtle"><?= e($kg->kategori) ?></span>
                      <?php if ($is_today): ?>
                        <span class="badge bg-danger text-white">Hari Ini</span>
                      <?php endif; ?>
                    </div>
                    <span class="badge bg-light text-success border d-none gps-dist-badge"></span>
                  </div>
                  <h3 class="h6 fw-bold mb-1 text-dark"><?= e($kg->judul) ?></h3>
                  <div class="small text-success fw-semibold mb-2">
                    <i class="fa-regular fa-calendar me-1"></i><?= e(format_tanggal_indo($kg->tanggal)) ?>
                    <?= !empty($kg->waktu) ? ' &bull; ' . e($kg->waktu) : '' ?>
                  </div>
                  <?php if (!empty($kg->penceramah)): ?>
                    <div class="small text-dark mb-1"><i class="fa-solid fa-user-tie text-warning me-1"></i>Pemateri: <strong><?= e($kg->penceramah) ?></strong></div>
                  <?php endif; ?>
                  <div class="small text-muted mb-3 flex-grow-1">
                    <i class="fa-solid fa-mosque text-success me-1"></i><strong><?= e($kg->masjid_nama) ?></strong> &mdash; <?= e($kg->kecamatan_nama) ?>, <?= e($kg->kabupaten_nama) ?>
                  </div>
                  <div class="d-flex gap-2 pt-2 border-top">
                    <a href="<?= $detail_url ?>" class="btn btn-outline-success btn-sm flex-fill">Lihat Masjid</a>
                    <?php if ($has_coord): ?>
                      <a href="https://www.google.com/maps?q=<?= urlencode($kg->latitude . ',' . $kg->longitude) ?>" target="_blank" rel="noopener" class="btn btn-simas-teal btn-sm"><i class="fa-solid fa-diamond-turn-right"></i></a>
                    <?php endif; ?>
                  </div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- TAB 3: PENYALURAN ZAKAT & KURBAN AKTIF -->
    <div class="tab-pane fade" id="paneZakat">
      <?php if (empty($zakat_list)): ?>
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body text-center py-5">
            <div class="fs-1 text-muted opacity-50 mb-2"><i class="fa-solid fa-hand-holding-heart"></i></div>
            <h2 class="h6 fw-bold mb-1">Belum Ada Info Penyaluran Zakat / Kurban Aktif</h2>
            <p class="small text-muted mb-0">Informasi penerimaan dan penyaluran Zakat Fitrah, Zakat Mal, dan Hewan Kurban dari takmir masjid akan tampil di sini pada momen Ramadhan &amp; Idul Adha.</p>
          </div>
        </div>
      <?php else: ?>
        <div class="row g-3">
          <?php foreach ($zakat_list as $zk):
            $tm = isset($tipe_zk_label[$zk->tipe]) ? $tipe_zk_label[$zk->tipe] : array('label' => $zk->tipe, 'cls' => 'bg-light text-dark');
            $detail_url = !empty($zk->masjid_slug) ? site_url('masjid/' . e($zk->masjid_slug)) : site_url('profil/detail/' . (int)$zk->rumah_ibadah_id);
          ?>
            <div class="col-md-6 col-lg-4">
              <article class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex flex-column">
                  <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                    <span class="badge border <?= e($tm['cls']) ?>"><?= e($tm['label']) ?></span>
                    <small class="text-muted"><?= e(format_tanggal_indo($zk->tanggal_pelaksanaan)) ?></small>
                  </div>
                  <h3 class="h6 fw-bold text-dark mb-1"><?= e($zk->judul) ?></h3>
                  <div class="small text-muted mb-3">
                    <i class="fa-solid fa-mosque text-success me-1"></i><?= e($zk->masjid_nama) ?> &mdash; <?= e($zk->kabupaten_nama) ?>
                  </div>
                  <div class="row g-2 text-center mb-3 small">
                    <div class="col-4"><div class="p-2 rounded-3 bg-light border"><div class="fw-bold text-success"><?= format_angka($zk->total_donatur) ?></div><div style="font-size:0.7rem;" class="text-muted"><?= $zk->tipe === 'kurban' ? 'Mudhohi' : 'Muzakki' ?></div></div></div>
                    <div class="col-4"><div class="p-2 rounded-3 bg-light border"><div class="fw-bold text-dark"><?= format_angka($zk->total_berat_kg, 1) ?> kg</div><div style="font-size:0.7rem;" class="text-muted"><?= $zk->tipe === 'kurban' ? 'Daging' : 'Beras' ?></div></div></div>
                    <div class="col-4"><div class="p-2 rounded-3 bg-light border"><div class="fw-bold text-primary"><?= format_angka($zk->total_kupon) ?></div><div style="font-size:0.7rem;" class="text-muted">Kupon</div></div></div>
                  </div>
                  <?php if (!empty($zk->catatan)): ?>
                    <p class="small text-secondary mb-3 flex-grow-1"><?= e(mb_strimwidth($zk->catatan, 0, 120, '...')) ?></p>
                  <?php endif; ?>
                  <a href="<?= $detail_url ?>" class="btn btn-simas-teal btn-sm mt-auto">Lihat Profil Masjid &rarr;</a>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
$page_script = '<script>
$(function() {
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
      $("#gpsStatusPill").html("<span class=\"text-danger\"><i class=\"fa-solid fa-triangle-exclamation me-1\"></i>Browser tidak mendukung Geolocation.</span>");
      return;
    }
    $btn.prop("disabled", true).html("<i class=\"fa-solid fa-spinner fa-spin me-1\"></i>Mendeteksi lokasi...");
    navigator.geolocation.getCurrentPosition(function(pos) {
      var lat = pos.coords.latitude, lng = pos.coords.longitude;
      sortGridByGps("#jumatGrid", lat, lng);
      sortGridByGps("#kajianGrid", lat, lng);
      $("#gpsStatusPill").html("<span class=\"text-success fw-semibold\"><i class=\"fa-solid fa-circle-check me-1\"></i>Diurutkan dari lokasi Anda (" + lat.toFixed(4) + ", " + lng.toFixed(4) + ")</span>");
      $btn.prop("disabled", false).html("<i class=\"fa-solid fa-location-crosshairs me-1\"></i>Perbarui Lokasi Saya");
    }, function() {
      $("#gpsStatusPill").html("<span class=\"text-danger\"><i class=\"fa-solid fa-triangle-exclamation me-1\"></i>Izin lokasi ditolak. Pastikan izin GPS browser aktif.</span>");
      $btn.prop("disabled", false).html("<i class=\"fa-solid fa-location-crosshairs me-1\"></i>Urutkan Terdekat dari Lokasi Saya");
    }, { enableHighAccuracy: true, timeout: 8000 });
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
