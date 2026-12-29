<?php
$public_url = masjid_public_url($item);
$share_text = urlencode($item->nama . ' — PW DMI Prov Kalteng ' . $public_url);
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
          <span class="badge bg-white text-success fw-bold"><i class="fa-solid fa-circle-check me-1"></i>Terverifikasi PW DMI</span>
          <?= badge_kondisi($item->kondisi_fisik) ?>
          <?php if ((int)$item->is_unggulan === 1): ?>
            <span class="badge bg-warning text-dark"><i class="fa-solid fa-star me-1"></i>Unggulan</span>
          <?php endif; ?>
          <?php if (!empty($public_gamifikasi_enabled) && !empty($gamifikasi_info['badges'])): ?>
            <?php foreach ($gamifikasi_info['badges'] as $gb): ?>
              <span class="badge rounded-pill" style="background:<?= e($gb['bg']) ?>; color:<?= e($gb['color']) ?>; border:1px solid rgba(255,255,255,0.45);"><i class="<?= e($gb['icon']) ?> me-1"></i><?= e($gb['label']) ?></span>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
        <h1 class="h2 fw-bold mb-1"><?= e($item->nama) ?></h1>
        <p class="small opacity-90 mb-0">
          <i class="fa-solid fa-location-dot text-warning me-1"></i>
          <?= e($item->alamat) ?>, <?= e($item->kelurahan_jenis) ?> <?= e($item->kelurahan_nama) ?>, Kec. <?= e($item->kecamatan_nama) ?>, <?= e($item->kabupaten_nama) ?>, Kalimantan Tengah
        </p>
      </div>

      <div class="d-flex flex-wrap gap-2">
        <a href="https://wa.me/?text=<?= $share_text ?>" target="_blank" rel="noopener" class="btn btn-simas-gold btn-simas-shimmer btn-sm px-3 py-2">
          <i class="fa-brands fa-whatsapp me-1"></i>Bagikan
        </a>
        <button type="button" class="btn btn-outline-light btn-sm px-3 py-2" data-copy-text="<?= e($public_url) ?>">
          <i class="fa-solid fa-link me-1"></i>Salin Link
        </button>
      </div>
    </div>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row g-4">
    <div class="col-lg-8">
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
                <button type="button" data-bs-target="#carouselFotoMasjid" data-bs-slide-to="<?= $idx ?>" class="<?= ($idx === 0) ? 'active' : '' ?>"></button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <div class="carousel-inner">
            <?php foreach ($photos as $idx => $ft): ?>
              <div class="carousel-item <?= ($idx === 0) ? 'active' : '' ?>">
                <img src="<?= e(foto_url($ft->file_path)) ?>" class="simas-carousel-img simas-photo-preview" data-preview-src="<?= e(foto_url($ft->file_path)) ?>" data-preview-title="<?= e($item->nama) ?>" data-preview-sub="<?= e($ft->caption ?: ($item->tipologi_nama . ' — ' . $item->kabupaten_nama)) ?>" title="Klik untuk memperbesar foto" alt="<?= e($ft->caption ?: $item->nama) ?>">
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

      <!-- Tabbed Profile Card -->
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom pt-3 px-3 px-md-4">
          <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item"><button class="nav-link active fw-semibold small" data-bs-toggle="tab" data-bs-target="#tabUmum" type="button">Profil &amp; Fisik</button></li>
            <li class="nav-item"><button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#tabSdm" type="button">SDM &amp; Pengurus (<?= count($sdm_list) ?>)</button></li>
            <li class="nav-item"><button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#tabFasilitas" type="button">Fasilitas (<?= count($item->fasilitas) ?>)</button></li>
            <li class="nav-item"><button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#tabKegiatan" type="button">Jadwal &amp; Kegiatan</button></li>
          </ul>
        </div>
        <div class="card-body p-3 p-md-4 tab-content">
          <!-- Tab 1: Profil & Fisik -->
          <div class="tab-pane fade show active" id="tabUmum">
            <div class="table-responsive">
              <table class="table table-sm table-borderless small mb-0">
                <tbody>
                  <tr class="border-bottom"><th class="text-muted py-2" style="width:36%;">Nama Rumah Ibadah</th><td class="fw-semibold py-2"><?= e($item->nama) ?></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Jenis / Tipologi</th><td class="py-2"><?= e($item->jenis) ?> &mdash; <strong><?= e($item->tipologi_nama) ?></strong></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Tahun Berdiri</th><td class="py-2"><?= e($item->tahun_berdiri ?: '-') ?></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Kondisi Fisik Bangunan</th><td class="py-2"><?= badge_kondisi($item->kondisi_fisik) ?></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Alamat Lengkap</th><td class="py-2"><?= e($item->alamat) ?><?= $item->rt_rw ? ' RT/RW ' . e($item->rt_rw) : '' ?><?= $item->kode_pos ? ', Kode Pos ' . e($item->kode_pos) : '' ?></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Wilayah</th><td class="py-2"><?= e($item->kelurahan_jenis) ?> <?= e($item->kelurahan_nama) ?>, Kec. <?= e($item->kecamatan_nama) ?>, <?= e($item->kabupaten_nama) ?></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Luas Tanah / Bangunan</th><td class="py-2"><strong><?= format_angka($item->luas_tanah, 2) ?> m&sup2;</strong> / <strong><?= format_angka($item->luas_bangunan, 2) ?> m&sup2;</strong></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Status Tanah</th><td class="py-2"><span class="badge bg-success-subtle text-success border border-success-subtle"><?= e($item->status_tanah_nama ?: '-') ?></span></td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Daya Tampung Jamaah</th><td class="py-2"><strong style="color:#005f54;"><?= format_angka($item->daya_tampung) ?></strong> Jamaah</td></tr>
                  <tr class="border-bottom"><th class="text-muted py-2">Ketua Takmir</th><td class="py-2"><span class="simas-person-name-inline fw-semibold text-dark"><?= e(format_nama_gelar($item->nama_ketua_takmir) ?: '-') ?></span></td></tr>
                  <tr><th class="text-muted py-2">Kontak &amp; Media Sosial</th><td class="py-2"><?= e($item->no_telp ?: '-') ?><?= $item->email ? ' &bull; ' . e($item->email) : '' ?><?= $item->media_sosial ? ' &bull; <span class="text-success">' . e($item->media_sosial) . '</span>' : '' ?></td></tr>
                </tbody>
              </table>
            </div>
            <?php if (!empty($item->sejarah_singkat)): ?>
              <div class="mt-3 pt-3 border-top">
                <h3 class="h6 fw-bold" style="color:#004d44;">Gambaran &amp; Sejarah Singkat</h3>
                <p class="small text-secondary mb-0"><?= nl2br(e($item->sejarah_singkat)) ?></p>
              </div>
            <?php endif; ?>
          </div>

          <!-- Tab 2: Daftar SDM & Pengurus / Kaum / Marbot (dengan Foto, PII masked!) -->
          <div class="tab-pane fade" id="tabSdm">
            <?php if (empty($sdm_list)): ?>
              <div class="alert alert-light border small text-muted mb-0">
                Data rinci personel SDM &amp; Pengurus (Takmir, Imam, Khatib, Muadzin, Kaum/Marbot) belum dilengkapi oleh Admin Masjid.
              </div>
            <?php else: ?>
              <div class="row g-3">
                <?php foreach ($sdm_list as $p):
                  $av = avatar_sdm_url($p->foto_path);
                  $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $p->nama_lengkap), 0, 2) ?: 'DM');
                ?>
                  <div class="col-12">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 border h-100" style="background:#f8fbfa;">
                      <?php if ($av !== ''): ?>
                        <img src="<?= e($av) ?>" alt="<?= e(format_nama_gelar($p->nama_lengkap)) ?>" class="rounded-circle flex-shrink-0 border simas-photo-preview" data-preview-src="<?= e($av) ?>" data-preview-title="<?= e(format_nama_gelar($p->nama_lengkap)) ?>" data-preview-sub="<?= e($p->jabatan . ' — ' . $item->nama) ?>" title="Klik untuk melihat foto profil" style="width:52px;height:52px;object-fit:cover;">
                      <?php else: ?>
                        <div class="rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center fw-bold text-white" style="width:52px;height:52px;background:linear-gradient(135deg,#00897b,#004d44);"><?= e($initials) ?></div>
                      <?php endif; ?>
                      <div class="min-w-0 flex-grow-1">
                        <span class="badge rounded-pill mb-1" style="background:#e0f2f1; color:#005f54; font-size:0.72rem;"><?= e($p->jabatan) ?></span>
                        <div class="fw-bold small text-dark simas-person-name"><?= e(format_nama_gelar($p->nama_lengkap)) ?></div>
                        <?php if (!empty($p->sertifikasi)): ?>
                          <div class="text-muted" style="font-size:0.75rem;"><i class="fa-solid fa-award text-warning me-1"></i><?= e($p->sertifikasi) ?></div>
                        <?php endif; ?>
                        <div class="text-muted mt-1" style="font-size:0.73rem;">
                          <?= $p->pendidikan ? e($p->pendidikan) : '' ?>
                          <?= $p->masa_bakti ? ($p->pendidikan ? ' &bull; ' : '') . 'Masa Bakti ' . e($p->masa_bakti) : '' ?>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
              <div class="small text-muted mt-3">
                <i class="fa-solid fa-shield-halved text-success me-1"></i>Data identitas pribadi (NIK &amp; nomor pribadi) dilindungi dan hanya dapat diakses oleh Admin Masjid pemilik serta Admin Prov. (PW DMI) Prov Kalteng.
              </div>
            <?php endif; ?>
          </div>

          <!-- Tab 3: Fasilitas -->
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

          <!-- Tab 4: Jadwal Kegiatan -->
          <div class="tab-pane fade" id="tabKegiatan">
            <?php if (!empty($kegiatan)): ?>
              <div class="d-grid gap-3 mb-3">
                <?php foreach ($kegiatan as $kg):
                  $st_kg = kegiatan_status_info($kg->tanggal, isset($kg->waktu) ? $kg->waktu : '');
                ?>
                  <div class="p-3 rounded-3 border" style="background:#f8fbfa;">
                    <div class="row g-3 align-items-center">
                      <?php if (!empty($kg->gambar)): ?>
                        <div class="col-sm-4">
                          <img src="<?= e(foto_url($kg->gambar)) ?>" alt="<?= e($kg->judul) ?>" class="img-fluid rounded-3 border w-100" style="height:125px;object-fit:cover;">
                        </div>
                      <?php endif; ?>
                      <div class="<?= !empty($kg->gambar) ? 'col-sm-8' : 'col-12' ?>">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                          <div class="d-flex flex-wrap align-items-center gap-1">
                            <span class="badge bg-success-subtle text-success border border-success-subtle"><?= e($kg->kategori) ?></span>
                            <?= $st_kg['badge'] ?>
                          </div>
                          <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i><?= e(format_tanggal_indo($kg->tanggal)) ?><?= $kg->waktu ? ' &bull; ' . e($kg->waktu) : '' ?></small>
                        </div>
                        <div class="fw-bold small text-dark"><?= e($kg->judul) ?></div>
                        <?php if (!empty($kg->penceramah)): ?>
                          <div class="small text-muted mt-1"><i class="fa-solid fa-user-tie me-1 text-success"></i>Pengisi / Pemateri: <?= e($kg->penceramah) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($kg->keterangan)): ?>
                          <div class="small text-secondary mt-1"><?= e($kg->keterangan) ?></div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <?php if (!empty($item->kegiatan_rutin)): ?>
              <h3 class="h6 fw-bold" style="color:#004d44;">Kegiatan Rutin Masjid</h3>
              <p class="small text-secondary mb-0"><?= nl2br(e($item->kegiatan_rutin)) ?></p>
            <?php elseif (empty($kegiatan)): ?>
              <p class="small text-muted mb-0">Belum ada jadwal kegiatan tercatat.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column -->
    <?php
      $cpd_sdm = card_enabled('card_pub_pd_sdm', 'public');
      $cpd_pet = card_enabled('card_pub_pd_peta', 'public');
      $cpd_sos = !empty($masjid_sosmed) && card_enabled('card_pub_pd_sosmed', 'public');
      $cpd_lpr = card_enabled('card_pub_pd_lapor', 'public');
    ?>
    <div class="col-lg-4">
      <!-- Ringkasan SDM -->
      <?php if ($cpd_sdm): ?>
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header text-white fw-bold rounded-top-4" style="background:linear-gradient(100deg,#003d36,#005f54);">
          <i class="fa-solid fa-people-group me-2" style="color:#ffe082;"></i>Ringkasan SDM &amp; Pengurus
        </div>
        <div class="card-body">
          <div class="row g-2 text-center">
            <div class="col-6 col-sm-4"><div class="p-2 rounded-3 border" style="background:#f8fbfa;"><div class="fs-5 fw-bold tabular-nums" style="color:#005f54;"><?= format_angka($item->jumlah_pengurus) ?></div><div class="text-muted" style="font-size:0.73rem;">Pengurus</div></div></div>
            <div class="col-6 col-sm-4"><div class="p-2 rounded-3 border" style="background:#e6f4f1;"><div class="fs-5 fw-bold tabular-nums" style="color:#005f54;"><?= format_angka($item->jumlah_imam) ?></div><div class="text-muted" style="font-size:0.73rem;">Imam Tetap</div></div></div>
            <div class="col-6 col-sm-4"><div class="p-2 rounded-3 border" style="background:#e0f2fe;"><div class="fs-5 fw-bold tabular-nums" style="color:#075985;"><?= format_angka(isset($item->jumlah_imam_pengganti) ? $item->jumlah_imam_pengganti : 0) ?></div><div class="text-muted" style="font-size:0.73rem;">Imam Pengganti</div></div></div>
            <div class="col-6 col-sm-4"><div class="p-2 rounded-3 border" style="background:#f8fbfa;"><div class="fs-5 fw-bold tabular-nums" style="color:#005f54;"><?= format_angka($item->jumlah_khatib) ?></div><div class="text-muted" style="font-size:0.73rem;">Khatib</div></div></div>
            <div class="col-4"><div class="p-2 rounded-3 border" style="background:#f8fbfa;"><div class="fs-5 fw-bold tabular-nums" style="color:#005f54;"><?= format_angka($item->jumlah_muadzin) ?></div><div class="text-muted" style="font-size:0.73rem;">Muadzin</div></div></div>
            <div class="col-4"><div class="p-2 rounded-3 border" style="background:#fff8e1;"><div class="fs-5 fw-bold tabular-nums" style="color:#8b6914;"><?= format_angka($item->jumlah_marbot) ?></div><div class="text-muted" style="font-size:0.73rem;">Marbot/Kaum</div></div></div>
            <div class="col-4"><div class="p-2 rounded-3 border" style="background:#f0faf9;"><div class="fs-5 fw-bold tabular-nums" style="color:#004d44;"><?= format_angka($item->jumlah_remaja_masjid) ?></div><div class="text-muted" style="font-size:0.73rem;">Remaja</div></div></div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <!-- Peta Lokasi -->
      <?php if ($cpd_pet): ?>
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
      <?php endif; ?>

      <!-- Media Sosial Resmi Masjid -->
      <?php if ($cpd_sos): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4">
          <div class="card-header bg-white border-bottom py-3">
            <h2 class="h6 fw-bold mb-0" style="color:#004d44;"><i class="fa-solid fa-share-nodes me-2 text-warning"></i>Media Sosial Resmi</h2>
          </div>
          <div class="card-body d-grid gap-2">
            <?php foreach ($masjid_sosmed as $msm):
              $pm = Sosmed_model::platform_meta($msm->platform);
            ?>
              <a href="<?= e($msm->url) ?>" target="_blank" rel="noopener" class="p-2 px-3 rounded-3 border text-decoration-none d-flex align-items-center justify-content-between gap-2" style="background:<?= e($pm['bg']) ?>;">
                <span class="d-flex align-items-center gap-2 min-w-0">
                  <i class="<?= e($pm['icon']) ?> fa-fw" style="color:<?= e($pm['color']) ?>; font-size:1.05rem;"></i>
                  <span class="min-w-0">
                    <span class="d-block fw-bold text-dark small text-truncate"><?= e($msm->nama_akun) ?></span>
                    <span class="d-block text-muted" style="font-size:0.72rem;"><?= e($msm->platform) ?></span>
                  </span>
                </span>
                <i class="fa-solid fa-arrow-up-right-from-square small text-muted"></i>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- Aksi Pembaruan -->
      <?php if ($cpd_lpr): ?>
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body small">
          <div class="d-grid gap-2">
            <a href="<?= site_url('kontak') ?>" class="btn btn-outline-secondary btn-sm">
              <i class="fa-solid fa-flag me-1"></i>Laporkan Pembaruan Data
            </a>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
$map_js = '';
if ($item->latitude && $item->longitude) {
    $map_js = '
      var mapEl = document.getElementById("mapDetailLokasi");
      if (mapEl) {
        var lat = ' . json_encode((float)$item->latitude) . ';
        var lng = ' . json_encode((float)$item->longitude) . ';
        var map = L.map(mapEl).setView([lat, lng], 15);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { attribution: "&copy; OpenStreetMap" }).addTo(map);
        var marker = L.marker([lat, lng], {
          icon: SimasApp.createLeafletIcon(' . json_encode($item->jenis) . ', ' . json_encode($pin_color) . ')
        }).addTo(map);
        marker.bindPopup("<strong>" + SimasApp.escapeHtml(' . json_encode($item->nama) . ') + "</strong>").openPopup();
      }
    ';
}
$page_script = '<script>
$(function() {' . $map_js . '});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
