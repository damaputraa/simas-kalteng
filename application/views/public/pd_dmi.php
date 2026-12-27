<?php
$pd_list = isset($public_pd_dmi_list) && is_array($public_pd_dmi_list) ? $public_pd_dmi_list : array();
$active_kid = isset($active_kab_id) ? (int)$active_kab_id : 0;
$pd_total_all = 0;
foreach ($pd_list as $pdi) { $pd_total_all += (int)$pdi->total_semua; }
?>

<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <?php if ($selected_kab): ?>
          <li class="breadcrumb-item"><a href="<?= site_url('pd-dmi') ?>" class="text-warning text-decoration-none">PD DMI Kota / Kab.</a></li>
          <li class="breadcrumb-item active text-white" aria-current="page">PD DMI <?= e($selected_kab->nama) ?></li>
        <?php else: ?>
          <li class="breadcrumb-item active text-white" aria-current="page">PD DMI Kota / Kab.</li>
        <?php endif; ?>
      </ol>
    </nav>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div>
        <span class="badge rounded-pill mb-2 px-3 py-1" style="background:rgba(232,168,32,0.22); color:#ffe082; border:1px solid rgba(232,168,32,0.45);">
          <i class="fa-solid fa-sitemap me-1"></i>Pimpinan Daerah Dewan Masjid Indonesia
        </span>
        <?php if ($selected_kab): ?>
          <h1 class="h3 fw-bold mb-1">PD DMI <?= e($selected_kab->nama) ?></h1>
          <p class="small opacity-90 mb-0">Data terverifikasi Masjid, Mushalla, serta rekapitulasi wilayah binaan PD DMI <?= e($selected_kab->nama) ?>, Kalimantan Tengah.</p>
        <?php else: ?>
          <h1 class="h3 fw-bold mb-1">PD DMI Kota / Kabupaten se-Kalimantan Tengah</h1>
          <p class="small opacity-90 mb-0">Pilih salah satu dari 14 Pimpinan Daerah (PD DMI) Kota dan Kabupaten untuk melihat direktori Masjid &amp; Mushalla per wilayah.</p>
        <?php endif; ?>
      </div>
      <div class="d-lg-none">
        <button type="button" class="btn btn-simas-gold btn-sm px-3 py-2" data-bs-toggle="offcanvas" data-bs-target="#simasPdDmiSidebar" aria-controls="simasPdDmiSidebar">
          <i class="fa-solid fa-bars-staggered me-1"></i>Pilih PD DMI Kota / Kab.
        </button>
      </div>
    </div>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 py-4 mb-4">
  <div class="row g-4 align-items-start">
    <!-- Sidebar Menu PD DMI Kota / Kab. (Persistent Desktop Sidebar) -->
    <aside class="col-lg-3 d-none d-lg-block">
      <div class="simas-pddmi-sidebar-card sticky-lg-top" style="top:86px;">
        <div class="p-3 border-bottom" style="background:linear-gradient(135deg,#004d44,#003630); color:#fff; border-radius:1rem 1rem 0 0;">
          <div class="d-flex align-items-center gap-2 mb-1">
            <i class="fa-solid fa-map-location-dot text-warning"></i>
            <h2 class="h6 fw-bold mb-0">PD DMI Kota / Kab.</h2>
          </div>
          <div style="font-size:0.74rem; opacity:0.85;">14 Daerah Provinsi Kalimantan Tengah</div>
        </div>
        <div class="p-2 border-bottom bg-light">
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input type="search" id="pdDmiPageSidebarSearch" class="form-control border-start-0 ps-0" placeholder="Cari Kota / Kab...">
          </div>
        </div>
        <div class="p-2 simas-pddmi-list-scroll" id="pdDmiPageSidebarList">
          <a href="<?= site_url('pd-dmi') ?>" class="simas-pddmi-item <?= ($active_kid === 0) ? 'active' : '' ?>" data-pd-name="semua pd dmi se kalteng">
            <span class="d-flex align-items-center gap-2 min-w-0">
              <i class="fa-solid fa-layer-group fa-fw"></i>
              <span class="text-truncate">Semua PD DMI (14)</span>
            </span>
            <span class="simas-pddmi-count"><?= format_angka($pd_total_all) ?></span>
          </a>
          <?php foreach ($pd_list as $pd):
            $is_act = ($active_kid === (int)$pd->id);
          ?>
            <a href="<?= site_url('pd-dmi/' . (int)$pd->id) ?>" class="simas-pddmi-item <?= $is_act ? 'active' : '' ?>" data-pd-name="<?= e(strtolower('pd dmi ' . $pd->nama)) ?>">
              <span class="d-flex align-items-center gap-2 min-w-0">
                <i class="fa-solid <?= ($pd->tipe === 'Kota') ? 'fa-city' : 'fa-mosque' ?> fa-fw"></i>
                <span class="text-truncate">PD DMI <?= e($pd->nama) ?></span>
              </span>
              <span class="simas-pddmi-count"><?= (int)$pd->total_semua ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </aside>

    <!-- Konten Utama -->
    <div class="col-lg-9">
      <?php if (!$selected_kab): ?>
        <!-- Ringkasan Provinsi -->
        <div class="row g-3 mb-4">
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-teal">
              <div class="small fw-semibold opacity-75">Total PD DMI</div>
              <div class="h3 fw-bold mb-0"><?= count($pd_list) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">1 Kota &bull; 13 Kabupaten</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-emerald">
              <div class="small fw-semibold opacity-75">Masjid Terverifikasi</div>
              <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_masjid']) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Se-Kalimantan Tengah</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-amber">
              <div class="small fw-semibold opacity-75">Mushalla Terverifikasi</div>
              <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_mushalla']) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Se-Kalimantan Tengah</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-indigo">
              <div class="small fw-semibold opacity-75">Daya Tampung</div>
              <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_jamaah']) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Estimasi Jamaah</div>
            </div>
          </div>
        </div>

        <!-- Grid 14 PD DMI Kota / Kab. -->
        <div class="row g-3">
          <?php foreach ($pd_list as $pd):
            $jml_kec = isset($kec_count_map[(int)$pd->id]) ? (int)$kec_count_map[(int)$pd->id] : 0;
          ?>
            <div class="col-sm-6 col-xl-4">
              <a href="<?= site_url('pd-dmi/' . (int)$pd->id) ?>" class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none simas-pddmi-grid-card">
                <div class="card-body p-3 d-flex flex-column">
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:<?= ($pd->tipe === 'Kota') ? '#fef3c7;color:#b45309;' : '#dcfce7;color:#15803d;' ?>">
                      <i class="fa-solid <?= ($pd->tipe === 'Kota') ? 'fa-city' : 'fa-mosque' ?>"></i>
                    </div>
                    <span class="badge rounded-pill <?= ($pd->tipe === 'Kota') ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-success-subtle text-success border border-success-subtle' ?>">
                      <?= e($pd->tipe) ?>
                    </span>
                  </div>
                  <h3 class="h6 fw-bold text-dark mb-1">PD DMI <?= e($pd->nama) ?></h3>
                  <div class="small text-muted mb-3"><?= $jml_kec ?> Kecamatan binaan</div>
                  <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small">
                    <span class="text-secondary">
                      <strong class="text-success"><?= (int)$pd->total_masjid ?></strong> Masjid &bull;
                      <strong class="text-warning-emphasis"><?= (int)$pd->total_mushalla ?></strong> Mushalla
                    </span>
                    <span class="fw-bold" style="color:#005f54;">Buka &rarr;</span>
                  </div>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>

      <?php else: ?>
        <!-- KPI Wilayah Terpilih -->
        <div class="row g-3 mb-4">
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-emerald">
              <div class="small fw-semibold opacity-75">Masjid</div>
              <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_masjid']) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Terverifikasi PW DMI</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-amber">
              <div class="small fw-semibold opacity-75">Mushalla</div>
              <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_mushalla']) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Terverifikasi PW DMI</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-teal">
              <div class="small fw-semibold opacity-75">Kecamatan</div>
              <div class="h3 fw-bold mb-0"><?= count($rekap_kec) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Wilayah <?= e($selected_kab->nama) ?></div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-indigo">
              <div class="small fw-semibold opacity-75">Daya Tampung</div>
              <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_jamaah']) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Estimasi Jamaah</div>
            </div>
          </div>
        </div>

        <!-- Tautan Cepat Wilayah -->
        <div class="d-flex flex-wrap gap-2 mb-4">
          <a href="<?= site_url('peta?kabupaten_kota_id=' . (int)$selected_kab->id) ?>" class="btn btn-simas-teal btn-sm px-3">
            <i class="fa-solid fa-map-location-dot me-1"></i>Lihat di Peta Sebaran
          </a>
          <a href="<?= site_url('statistik/kabupaten/' . (int)$selected_kab->id) ?>" class="btn btn-simas-frost btn-sm px-3">
            <i class="fa-solid fa-chart-column me-1"></i>Statistik per Kecamatan
          </a>
          <a href="<?= site_url('profil/masjid?kabupaten_kota_id=' . (int)$selected_kab->id) ?>" class="btn btn-simas-frost btn-sm px-3">
            <i class="fa-solid fa-mosque me-1"></i>Direktori Masjid
          </a>
          <a href="<?= site_url('profil/mushalla?kabupaten_kota_id=' . (int)$selected_kab->id) ?>" class="btn btn-simas-frost btn-sm px-3">
            <i class="fa-solid fa-star-and-crescent me-1"></i>Direktori Mushalla
          </a>
        </div>

        <!-- Rekap per Kecamatan -->
        <?php if (!empty($rekap_kec)): ?>
          <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
              <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                <i class="fa-solid fa-table-list text-warning me-2"></i>Rekapitulasi per Kecamatan &mdash; <?= e($selected_kab->nama) ?>
              </h2>
              <span class="badge bg-light text-dark border"><?= count($rekap_kec) ?> Kecamatan</span>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-sm table-hover align-middle small mb-0">
                  <thead class="table-light">
                    <tr>
                      <th class="ps-3">Kecamatan</th>
                      <th class="text-center">Masjid</th>
                      <th class="text-center">Mushalla</th>
                      <th class="text-center">Total</th>
                      <th class="text-end pe-3">Kapasitas Jamaah</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($rekap_kec as $rk): ?>
                      <tr>
                        <td class="ps-3 fw-semibold text-dark">
                          <a href="<?= site_url('statistik/kecamatan/' . (int)$rk->id) ?>" class="text-decoration-none text-dark">
                            Kec. <?= e($rk->kecamatan_nama) ?>
                          </a>
                        </td>
                        <td class="text-center fw-semibold text-success"><?= (int)$rk->total_masjid ?></td>
                        <td class="text-center fw-semibold text-warning-emphasis"><?= (int)$rk->total_mushalla ?></td>
                        <td class="text-center fw-bold"><?= (int)$rk->total_semua ?></td>
                        <td class="text-end pe-3 text-muted"><?= format_angka($rk->total_jamaah) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- Daftar Masjid & Mushalla Terverifikasi di Kab/Kota Ini -->
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-header bg-white py-3 px-3 px-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
              <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                <i class="fa-solid fa-mosque text-success me-2"></i>Masjid &amp; Mushalla di <?= e($selected_kab->nama) ?>
              </h2>
              <form method="get" action="<?= site_url('pd-dmi/' . (int)$selected_kab->id) ?>" class="d-flex flex-wrap gap-2">
                <select name="jenis" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                  <option value="">Semua Jenis</option>
                  <option value="Masjid" <?= ($filter_jenis === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
                  <option value="Mushalla" <?= ($filter_jenis === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
                </select>
                <div class="input-group input-group-sm" style="width:210px;">
                  <input type="search" name="q" class="form-control" value="<?= e($filter_q) ?>" placeholder="Cari nama / kecamatan...">
                  <button type="submit" class="btn btn-simas-teal"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
              </form>
            </div>
          </div>
          <div class="card-body p-3 p-md-4">
            <?php if (empty($items)): ?>
              <div class="text-center py-4 text-muted small">
                <i class="fa-solid fa-mosque fa-2x opacity-25 mb-2 d-block"></i>
                Belum ada data Masjid atau Mushalla terverifikasi untuk filter wilayah <strong><?= e($selected_kab->nama) ?></strong> saat ini.
              </div>
            <?php else: ?>
              <div class="row g-3">
                <?php foreach ($items as $it): ?>
                  <div class="col-md-6">
                    <article class="simas-mosque-card">
                      <div class="simas-mosque-thumb" style="height:175px;">
                        <img src="<?= e(foto_url($it->foto_utama)) ?>" alt="<?= e($it->nama) ?>" loading="lazy">
                        <div class="simas-thumb-badges">
                          <?= badge_tipologi($it->tipologi_nama, $it->tipologi_badge) ?>
                        </div>
                      </div>
                      <div class="p-3 d-flex flex-column flex-grow-1">
                        <h3 class="h6 fw-bold mb-1">
                          <a href="<?= e(masjid_public_url($it)) ?>" class="text-decoration-none text-dark"><?= e($it->nama) ?></a>
                        </h3>
                        <p class="small text-muted mb-2 flex-grow-1">
                          <i class="fa-solid fa-location-dot me-1" style="color:#00897b;"></i><?= e($it->alamat) ?>, <?= e($it->kelurahan_nama) ?>, Kec. <?= e($it->kecamatan_nama) ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                          <span class="text-muted"><i class="fa-solid fa-users me-1" style="color:#00897b;"></i><?= format_angka($it->daya_tampung) ?> jamaah</span>
                          <a href="<?= e(masjid_public_url($it)) ?>" class="btn btn-simas-teal btn-sm px-3">Detail &rarr;</a>
                        </div>
                      </div>
                    </article>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
