<?php
$share_url  = current_url();
$share_text = urlencode($item->nama . ' (' . $item->nomor_id_simas . ') — SIMAS Kalimantan Tengah ' . $share_url);
$pin_color  = !empty($item->tipologi_warna) ? $item->tipologi_warna : ($item->jenis === 'Mushalla' ? '#E8A820' : '#00897B');
?>

<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item">
          <a href="<?= site_url($item->jenis === 'Mushalla' ? 'profil/mushalla' : 'profil/masjid') ?>" class="text-warning text-decoration-none">
            Profil <?= e($item->jenis) ?>
          </a>
        </li>
        <li class="breadcrumb-item active text-white" aria-current="page"><?= e($item->nama) ?></li>
      </ol>
    </nav>

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
      <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
          <span class="badge px-3 py-1" style="background:<?= e($pin_color) ?>;"><?= e($item->tipologi_nama) ?></span>
          <span class="badge bg-white text-success fw-bold"><i class="fa-solid fa-circle-check me-1"></i>Terverifikasi SIMAS</span>
          <?php if ((int)$item->is_unggulan === 1): ?>
            <span class="badge bg-warning text-dark"><i class="fa-solid fa-star me-1"></i>Unggulan</span>
          <?php endif; ?>
        </div>
        <h1 class="h2 fw-bold mb-1"><?= e($item->nama) ?></h1>
        <p class="small opacity-90 mb-0">
          <i class="fa-solid fa-location-dot text-warning me-1"></i>
          <?= e($item->alamat) ?>, <?= e($item->kelurahan_jenis) ?> <?= e($item->kelurahan_nama) ?>, Kec. <?= e($item->kecamatan_nama) ?>, <?= e($item->kabupaten_nama) ?>, Kalimantan Tengah
        </p>
      </div>

      <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url('profil/cetak/' . (int)$item->id) ?>" target="_blank" class="btn btn-simas-gold btn-simas-shimmer px-3 py-2 small">
          <i class="fa-solid fa-file-pdf me-1"></i>Cetak Profil (PDF)
        </a>
        <a href="https://wa.me/?text=<?= $share_text ?>" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm px-3 py-2">
          <i class="fa-brands fa-whatsapp me-1"></i>Bagikan
        </a>
        <button type="button" class="btn btn-outline-light btn-sm px-3 py-2" data-copy-text="<?= e($share_url) ?>">
          <i class="fa-solid fa-link me-1"></i>Salin Link
        </button>
      </div>
    </div>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row g-4">
    <div class="col-lg-8">
      <!-- Registration ID Banner -->
      <div class="card border-0 shadow-sm rounded-4 mb-4" style="border-left:4px solid #00897b !important;">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
          <div>
            <div class="small text-muted">Nomor ID Registrasi Nasional SIMAS</div>
            <div class="fs-5 fw-bold font-monospace" style="color:#004d44;"><?= e($item->nomor_id_simas) ?></div>
          </div>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-simas-frost btn-sm" data-copy-text="<?= e($item->nomor_id_simas) ?>">
              <i class="fa-regular fa-copy me-1"></i>Salin ID
            </button>
            <a href="<?= site_url('layanan/bantuan') ?>" class="btn btn-outline-warning btn-sm text-dark fw-semibold">
              <i class="fa-solid fa-hand-holding-heart me-1"></i>Ajukan Bantuan
            </a>
          </div>
        </div>
      </div>

      <!-- Photo Carousel -->
      <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <?php
        $photos = !empty($item->fotos) ? $item->fotos : array();
        if (empty($photos)) {
            $fallback = new stdClass();
            $fallback->file_path = $item->foto_utama;
            $fallback->caption   = $item->nama;
            $photos = array($fallback);
        }
        ?>
        <div id="carouselFotoMasjid" class="carousel slide" data-bs-ride="carousel">
          <?php if (count($photos) > 1): ?>
            <div class="carousel-indicators">
              <?php foreach ($photos as $idx => $ft): ?>
                <button type="button" data-bs-target="#carouselFotoMasjid" data-bs-slide-to="<?= $idx ?>" class="<?= ($idx === 0) ? 'active' : '' ?>" aria-label="Foto <?= $idx + 1 ?>"></button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <div class="carousel-inner">
            <?php foreach ($photos as $idx => $ft): ?>
              <div class="carousel-item <?= ($idx === 0) ? 'active' : '' ?>">
                <img src="<?= e(foto_url($ft->file_path)) ?>" class="simas-carousel-img" alt="<?= e($ft->caption ?: $item->nama) ?>">
                <?php if (!empty($ft->caption)): ?>
                  <div class="carousel-caption d-none d-md-block py-2 px-3 rounded-3" style="background:rgba(0,61,54,0.82);">
                    <p class="mb-0 small"><?= e($ft->caption) ?></p>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
          <?php if (count($photos) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselFotoMasjid" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselFotoMasjid" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
          <?php endif; ?>
        </div>
      </div>

      <!-- Tabbed Profile Card (Clean & User-Friendly like SIMAS Kemenag) -->
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom pt-3 px-3 px-md-4">
          <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item"><button class="nav-link active fw-semibold small" data-bs-toggle="tab" data-bs-target="#tabUmum" type="button">Profil &amp; Data Fisik</button></li>
            <li class="nav-item"><button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#tabFasilitas" type="button">Fasilitas (<?= count($item->fasilitas) ?>)</button></li>
            <li class="nav-item"><button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#tabSejarah" type="button">Sejarah &amp; Kegiatan</button></li>
          </ul>
        </div>
        <div class="card-body p-3 p-md-4 tab-content">
          <div class="tab-pane fade show active" id="tabUmum">
            <div class="table-responsive">
              <table class="table table-sm table-borderless small mb-0">
                <tbody>
                  <tr class="border-bottom"><th class="text-muted py-2" style="width:36%;">Nama Rumah Ibadah</th><td class="fw-semibold py-2"><?= e($item->nama) ?></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Jenis / Tipologi</th><td class="py-2"><?= e($item->jenis) ?> &mdash; <strong><?= e($item->tipologi_nama) ?></strong></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Tahun Berdiri</th><td class="py-2"><?= e($item->tahun_berdiri ?: '-') ?></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Alamat Lengkap</th><td class="py-2"><?= e($item->alamat) ?><?= $item->rt_rw ? ' RT/RW ' . e($item->rt_rw) : '' ?><?= $item->kode_pos ? ', Kode Pos ' . e($item->kode_pos) : '' ?></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Wilayah</th><td class="py-2"><?= e($item->kelurahan_jenis) ?> <?= e($item->kelurahan_nama) ?>, Kec. <?= e($item->kecamatan_nama) ?>, <?= e($item->kabupaten_nama) ?></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Luas Tanah / Bangunan</th><td class="py-2"><strong><?= format_angka($item->luas_tanah, 2) ?> m&sup2;</strong> / <strong><?= format_angka($item->luas_bangunan, 2) ?> m&sup2;</strong></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Status Tanah</th><td class="py-2"><span class="badge bg-success-subtle text-success border border-success-subtle"><?= e($item->status_tanah_nama ?: '-') ?></span> <?= $item->no_sertifikat_tanah ? '<small class="text-muted ms-2">No: ' . e($item->no_sertifikat_tanah) . '</small>' : '' ?></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Daya Tampung Jamaah</th><td class="py-2"><strong style="color:#005f54;"><?= format_angka($item->daya_tampung) ?></strong> Jamaah</td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Ketua Takmir</th><td class="py-2"><?= e($item->nama_ketua_takmir ?: '-') ?></td></tr>
                  <tr><th class="text-muted py-2">Kontak</th><td class="py-2"><?= e($item->no_telp ?: '-') ?><?= $item->email ? ' &bull; ' . e($item->email) : '' ?></td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane fade" id="tabFasilitas">
            <?php if (empty($item->fasilitas)): ?>
              <p class="small text-muted mb-0">Belum ada data fasilitas tercatat.</p>
            <?php else: ?>
              <div class="row g-2">
                <?php foreach ($item->fasilitas as $fas): ?>
                  <div class="col-sm-6 col-md-4">
                    <div class="simas-facility-pill">
                      <i class="<?= e($fas->ikon) ?>"></i>
                      <span><?= e($fas->nama) ?></span>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="tab-pane fade" id="tabSejarah">
            <h3 class="h6 fw-bold" style="color:#004d44;">Sejarah / Gambaran Singkat</h3>
            <p class="small text-secondary mb-3"><?= !empty($item->sejarah_singkat) ? nl2br(e($item->sejarah_singkat)) : 'Belum ada catatan sejarah.' ?></p>
            <h3 class="h6 fw-bold" style="color:#004d44;">Kegiatan Rutin &amp; Pemberdayaan</h3>
            <p class="small text-secondary mb-0"><?= !empty($item->kegiatan_rutin) ? nl2br(e($item->kegiatan_rutin)) : 'Belum ada catatan kegiatan rutin.' ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: SDM & Interactive Location Map -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header text-white fw-bold rounded-top-4" style="background:linear-gradient(100deg,#003d36,#005f54);">
          <i class="fa-solid fa-people-group me-2" style="color:#ffe082;"></i>Data SDM &amp; Pengurus
        </div>
        <div class="card-body">
          <div class="row g-2 text-center">
            <div class="col-6"><div class="p-3 rounded-3 border" style="background:#f8fbfa;"><div class="fs-4 fw-bold tabular-nums" style="color:#005f54;"><?= format_angka($item->jumlah_pengurus) ?></div><div class="small text-muted">Pengurus</div></div></div>
            <div class="col-6"><div class="p-3 rounded-3 border" style="background:#f8fbfa;"><div class="fs-4 fw-bold tabular-nums" style="color:#005f54;"><?= format_angka($item->jumlah_imam) ?></div><div class="small text-muted">Imam</div></div></div>
            <div class="col-6"><div class="p-3 rounded-3 border" style="background:#f8fbfa;"><div class="fs-4 fw-bold tabular-nums" style="color:#005f54;"><?= format_angka($item->jumlah_khatib) ?></div><div class="small text-muted">Khatib</div></div></div>
            <div class="col-6"><div class="p-3 rounded-3 border" style="background:#f8fbfa;"><div class="fs-4 fw-bold tabular-nums" style="color:#005f54;"><?= format_angka($item->jumlah_muadzin) ?></div><div class="small text-muted">Muadzin</div></div></div>
            <div class="col-12"><div class="p-2 rounded-3 border small fw-semibold" style="background:#f0faf9; color:#004d44;">Remaja Masjid: <strong><?= format_angka($item->jumlah_remaja_masjid) ?> Orang</strong></div></div>
          </div>
        </div>
      </div>

      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom py-3">
          <h2 class="h6 fw-bold mb-0" style="color:#004d44;"><i class="fa-solid fa-map-location-dot me-2" style="color:#00897b;"></i>Peta Lokasi</h2>
        </div>
        <div class="card-body">
          <?php if ($item->latitude && $item->longitude): ?>
            <div id="mapDetailLokasi" class="simas-map-detail mb-3"></div>
            <div class="small text-muted font-monospace mb-3"><?= e($item->latitude) ?>, <?= e($item->longitude) ?></div>
            <a href="https://www.google.com/maps?q=<?= urlencode($item->latitude . ',' . $item->longitude) ?>" target="_blank" rel="noopener" class="btn btn-simas-teal btn-sm w-100">
              <i class="fa-solid fa-diamond-turn-right me-1"></i>Petunjuk Arah (Google Maps)
            </a>
          <?php else: ?>
            <div class="alert alert-light border small text-muted mb-0">Koordinat lokasi belum tersedia.</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body small">
          <div class="fw-bold mb-2" style="color:#004d44;"><i class="fa-solid fa-shield-check me-1 text-success"></i>Validitas &amp; Cetak</div>
          <div class="text-muted">Status: <?= badge_verifikasi($item->status_verifikasi) ?></div>
          <?php if (!empty($item->verified_at)): ?>
            <div class="text-muted mt-1">Diverifikasi: <?= e(format_tanggal_indo($item->verified_at, TRUE)) ?></div>
          <?php endif; ?>
          <div class="d-grid gap-2 mt-3">
            <a href="<?= site_url('profil/cetak/' . (int)$item->id) ?>" target="_blank" class="btn btn-simas-gold btn-sm">
              <i class="fa-solid fa-print me-1"></i>Unduh / Cetak Profil PDF
            </a>
            <a href="<?= site_url('kontak') ?>" class="btn btn-outline-secondary btn-sm">
              <i class="fa-solid fa-flag me-1"></i>Laporkan Koreksi Data
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
if ($item->latitude && $item->longitude) {
    $page_script = '<script>
    $(function() {
      var lat = ' . json_encode((float)$item->latitude) . ';
      var lng = ' . json_encode((float)$item->longitude) . ';
      var map = L.map("mapDetailLokasi").setView([lat, lng], 15);
      L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { attribution: "&copy; OpenStreetMap" }).addTo(map);
      var marker = L.marker([lat, lng], {
        icon: SimasApp.createLeafletIcon(' . json_encode($item->jenis) . ', ' . json_encode($pin_color) . ')
      }).addTo(map);
      marker.bindPopup("<strong>" + SimasApp.escapeHtml(' . json_encode($item->nama) . ') + "</strong>").openPopup();
    });
    </script>';
    $this->load->vars(array('page_script' => $page_script));
}
?>
