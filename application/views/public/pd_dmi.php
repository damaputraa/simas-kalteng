<?php
$pd_list = isset($public_pd_dmi_list) && is_array($public_pd_dmi_list) ? $public_pd_dmi_list : array();
$active_kid = isset($active_kab_id) ? (int)$active_kab_id : 0;
?>

<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <?php if ($selected_kab): ?>
          <li class="breadcrumb-item"><a href="<?= site_url('struktur-organisasi') ?>" class="text-warning text-decoration-none">Struktur Organisasi</a></li>
          <li class="breadcrumb-item active text-white" aria-current="page">PD DMI <?= e($selected_kab->nama) ?></li>
        <?php else: ?>
          <li class="breadcrumb-item active text-white" aria-current="page">Struktur Organisasi</li>
        <?php endif; ?>
      </ol>
    </nav>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div>
        <span class="badge rounded-pill mb-2 px-3 py-1" style="background:rgba(232,168,32,0.22); color:#ffe082; border:1px solid rgba(232,168,32,0.45);">
          <i class="fa-solid fa-sitemap me-1"></i>Struktur Organisasi &amp; Kepengurusan DMI Kalteng
        </span>
        <?php if ($selected_kab): ?>
          <h1 class="h3 fw-bold mb-1">Struktur Organisasi PD DMI <?= e($selected_kab->nama) ?></h1>
          <p class="small opacity-90 mb-0"><?= e(ui_text('pub_so_detail_sub', 'Susunan pengurus resmi, profil sekretariat, PC DMI Kecamatan, serta wilayah binaan.')) ?></p>
        <?php else: ?>
          <h1 class="h3 fw-bold mb-1"><?= e(ui_text('pub_so_title', 'Struktur Organisasi PD DMI Kota & Kabupaten')) ?></h1>
          <p class="small opacity-90 mb-0"><?= e(ui_text('pub_so_sub', 'Klik salah satu dari 14 Kota/Kabupaten di Kalimantan Tengah untuk melihat susunan pengurus lengkap, periode SK, dan sekretariat resmi.')) ?></p>
        <?php endif; ?>
      </div>
      <div class="d-lg-none">
        <button type="button" class="btn btn-simas-gold btn-sm px-3 py-2" data-bs-toggle="offcanvas" data-bs-target="#simasPdDmiSidebar" aria-controls="simasPdDmiSidebar">
          <i class="fa-solid fa-bars-staggered me-1"></i>Pilih Kota / Kabupaten
        </button>
      </div>
    </div>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 py-4 mb-4">
  <div class="row g-4 align-items-start">
    <!-- Sidebar Daftar 14 Kota / Kabupaten -->
    <aside class="col-lg-3 d-none d-lg-block">
      <div class="simas-pddmi-sidebar-card sticky-lg-top" style="top:86px;">
        <div class="p-3 border-bottom" style="background:linear-gradient(135deg,#004d44,#003630); color:#fff; border-radius:1rem 1rem 0 0;">
          <div class="d-flex align-items-center gap-2 mb-1">
            <i class="fa-solid fa-sitemap text-warning"></i>
            <h2 class="h6 fw-bold mb-0">Struktur Organisasi</h2>
          </div>
          <div style="font-size:0.74rem; opacity:0.85;">Pilih 14 Kota / Kabupaten Kalteng</div>
        </div>
        <div class="p-2 border-bottom bg-light">
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input type="search" id="pdDmiPageSidebarSearch" class="form-control border-start-0 ps-0" placeholder="Cari Kota / Kab...">
          </div>
        </div>
        <div class="p-2 simas-pddmi-list-scroll" id="pdDmiPageSidebarList">
          <a href="<?= site_url('struktur-organisasi') ?>" class="simas-pddmi-item <?= ($active_kid === 0) ? 'active' : '' ?>" data-pd-name="semua struktur organisasi pd dmi kalteng">
            <span class="d-flex align-items-center gap-2 min-w-0">
              <i class="fa-solid fa-layer-group fa-fw"></i>
              <span class="text-truncate">Semua Kota / Kab. (14)</span>
            </span>
            <span class="simas-pddmi-count"><?= count($pd_list) ?></span>
          </a>
          <?php foreach ($pd_list as $pd):
            $is_act = ($active_kid === (int)$pd->id);
          ?>
            <a href="<?= site_url('struktur-organisasi/' . (int)$pd->id) ?>" class="simas-pddmi-item <?= $is_act ? 'active' : '' ?>" data-pd-name="<?= e(strtolower('struktur organisasi pd dmi ' . $pd->nama)) ?>">
              <span class="d-flex align-items-center gap-2 min-w-0">
                <i class="fa-solid <?= ($pd->tipe === 'Kota') ? 'fa-city' : 'fa-sitemap' ?> fa-fw"></i>
                <span class="text-truncate"><?= e($pd->nama) ?></span>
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
              <div class="h3 fw-bold mb-0"><?= (int)$pd_kpi['total_pd'] ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">1 Kota &bull; 13 Kabupaten</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-emerald">
              <div class="small fw-semibold opacity-75">Kepengurusan Aktif</div>
              <div class="h3 fw-bold mb-0"><?= (int)$pd_kpi['aktif'] ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">SK Kepengurusan Berlaku</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-amber">
              <div class="small fw-semibold opacity-75">Pengurus Terdata</div>
              <div class="h3 fw-bold mb-0"><?= format_angka($pd_kpi['total_pengurus']) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Pimpinan &amp; Bidang PD DMI</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-indigo">
              <div class="small fw-semibold opacity-75">Masjid &amp; Mushalla</div>
              <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_semua']) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Terverifikasi se-Kalteng</div>
            </div>
          </div>
        </div>

        <!-- Grid 14 Kota / Kabupaten (Bisa Langsung Diklik!) -->
        <div class="row g-3">
          <?php foreach ($pd_rows as $r): ?>
            <div class="col-sm-6 col-xl-4">
              <a href="<?= site_url('struktur-organisasi/' . (int)$r->kabupaten_kota_id) ?>" class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none simas-pddmi-grid-card">
                <div class="card-body p-3 d-flex flex-column">
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:<?= ($r->kabupaten_tipe === 'Kota') ? '#fef3c7;color:#b45309;' : '#dcfce7;color:#15803d;' ?>">
                      <i class="fa-solid <?= ($r->kabupaten_tipe === 'Kota') ? 'fa-city' : 'fa-sitemap' ?>"></i>
                    </div>
                    <?= Pd_dmi_model::badge_sk_status($r->sk_status) ?>
                  </div>
                  <h3 class="h6 fw-bold text-dark mb-1">PD DMI <?= e($r->kabupaten_nama) ?></h3>
                  <div class="small text-secondary mb-2">
                    <?php if (!empty($r->nama_ketua)): ?>
                      <div class="text-truncate"><i class="fa-solid fa-user-tie text-success me-1"></i><strong><?= e($r->nama_ketua) ?></strong></div>
                    <?php else: ?>
                      <div class="text-muted fst-italic">Struktur pengurus belum dilengkapi</div>
                    <?php endif; ?>
                    <?php if (!empty($r->periode_text)): ?>
                      <div class="text-muted mt-1" style="font-size:0.75rem;"><i class="fa-regular fa-calendar me-1"></i>Periode <?= e($r->periode_text) ?></div>
                    <?php endif; ?>
                  </div>
                  <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small">
                    <span class="text-muted">
                      <strong class="text-dark"><?= (int)$r->total_pengurus ?></strong> Pengurus &bull;
                      <strong class="text-success"><?= (int)$r->total_semua ?></strong> Binaan
                    </span>
                    <span class="fw-bold" style="color:#005f54;">Lihat &rarr;</span>
                  </div>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>

      <?php else:
        $profil   = $pd_detail['profil'];
        $sk_st    = $pd_detail['sk_status'];
        $grouped  = $pd_detail['grouped_pengurus'];
        $pengurus = $pd_detail['pengurus'];
        $pc_list  = $pd_detail['pc_kecamatan'];
        $periode_txt = $profil
            ? (!empty($profil->periode_label) ? $profil->periode_label : ((!empty($profil->periode_mulai) && !empty($profil->periode_selesai)) ? ($profil->periode_mulai . '-' . $profil->periode_selesai) : ''))
            : '';
      ?>
        <!-- 1. Profil & Alamat Sekretariat PD DMI -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
          <div class="card-header bg-white py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
              <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                <i class="fa-solid fa-building text-warning me-2"></i>Profil &amp; Sekretariat PD DMI <?= e($selected_kab->nama) ?>
              </h2>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
              <?php if ($periode_txt !== ''): ?>
                <span class="badge bg-light text-dark border">Periode <?= e($periode_txt) ?></span>
              <?php endif; ?>
              <?= Pd_dmi_model::badge_sk_status($sk_st) ?>
              <?php if ($profil && !empty($profil->sk_file_path)): ?>
                <a href="<?= site_url('struktur-organisasi/sk/' . (int)$selected_kab->id) ?>" target="_blank" class="btn btn-simas-teal btn-sm py-1 px-3">
                  <i class="fa-solid fa-file-pdf me-1"></i>Lihat SK (PDF)
                </a>
              <?php endif; ?>
            </div>
          </div>
          <div class="card-body p-3 p-md-4">
            <?php if (!$profil): ?>
              <div class="text-center py-3 text-muted small">
                <i class="fa-solid fa-sitemap fa-2x opacity-25 mb-2 d-block"></i>
                Data profil sekretariat dan susunan pengurus <strong>PD DMI <?= e($selected_kab->nama) ?></strong> sedang dalam tahap pembaruan oleh Admin.
              </div>
            <?php else: ?>
              <div class="row g-3 small">
                <div class="col-md-4">
                  <div class="p-3 rounded-3 border h-100" style="background:#f4fbf8; border-color:#cbe9dd !important;">
                    <div class="text-muted text-uppercase fw-bold" style="font-size:0.68rem; letter-spacing:0.06em;">Ketua PD DMI</div>
                    <div class="fw-bold text-dark fs-6 mt-1"><?= e($profil->nama_ketua ?: '-') ?></div>
                    <?php if (!empty($profil->hp_ketua)): ?>
                      <div class="text-success mt-1"><i class="fa-brands fa-whatsapp me-1"></i><?= e($profil->hp_ketua) ?></div>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="p-3 rounded-3 border h-100 bg-light">
                    <div class="text-muted text-uppercase fw-bold" style="font-size:0.68rem; letter-spacing:0.06em;">Sekretaris</div>
                    <div class="fw-bold text-dark fs-6 mt-1"><?= e($profil->nama_sekretaris ?: '-') ?></div>
                    <?php if (!empty($profil->hp_sekretaris)): ?>
                      <div class="text-muted mt-1"><i class="fa-solid fa-phone me-1"></i><?= e($profil->hp_sekretaris) ?></div>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="p-3 rounded-3 border h-100 bg-light">
                    <div class="text-muted text-uppercase fw-bold" style="font-size:0.68rem; letter-spacing:0.06em;">Bendahara</div>
                    <div class="fw-bold text-dark fs-6 mt-1"><?= e($profil->nama_bendahara ?: '-') ?></div>
                    <?php if (!empty($profil->hp_bendahara)): ?>
                      <div class="text-muted mt-1"><i class="fa-solid fa-phone me-1"></i><?= e($profil->hp_bendahara) ?></div>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-12">
                  <div class="row g-2 pt-2 border-top text-secondary">
                    <div class="col-md-6">
                      <i class="fa-solid fa-location-dot text-success me-2"></i><strong>Sekretariat:</strong> <?= e($profil->alamat_sekretariat ?: '-') ?>
                    </div>
                    <div class="col-md-6">
                      <i class="fa-solid fa-file-signature text-warning me-2"></i><strong>Nomor SK:</strong> <?= e($profil->nomor_sk ?: '-') ?>
                      <?= !empty($profil->berlaku_sampai) ? (' (s/d ' . e(format_tanggal_indo($profil->berlaku_sampai)) . ')') : '' ?>
                    </div>
                    <?php if (!empty($profil->email) || !empty($profil->kontak_resmi)): ?>
                      <div class="col-md-6">
                        <i class="fa-solid fa-envelope text-success me-2"></i><strong>Kontak:</strong>
                        <?= e($profil->kontak_resmi ?: '-') ?><?= !empty($profil->email) ? (' &bull; ' . e($profil->email)) : '' ?>
                      </div>
                    <?php endif; ?>
                    <?php if (!empty($profil->website) || !empty($profil->media_sosial)): ?>
                      <div class="col-md-6">
                        <i class="fa-solid fa-globe text-primary me-2"></i><strong>Kanal Resmi:</strong>
                        <?= e($profil->website ?: '') ?><?= (!empty($profil->website) && !empty($profil->media_sosial)) ? ' &bull; ' : '' ?><?= e($profil->media_sosial ?: '') ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- 2. Susunan Pengurus (Kiri) + 4 Kartu Binaan & Sosmed (Kanan) -->
        <div class="row g-4 align-items-start">
          <div class="col-xl-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
              <div class="card-header bg-white py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                  <i class="fa-solid fa-people-group text-success me-2"></i>Susunan Pengurus &amp; Struktur Organisasi
                </h2>
                <span class="badge bg-success-subtle text-success border border-success-subtle"><?= count($pengurus) ?> Pengurus Terdata</span>
              </div>
              <div class="card-body p-3 p-md-4">
                <?php if (empty($grouped)): ?>
                  <div class="text-center py-4 text-muted small">
                    <i class="fa-solid fa-users fa-2x opacity-25 mb-2 d-block"></i>
                    Daftar lengkap pengurus <strong>PD DMI <?= e($selected_kab->nama) ?></strong> belum diinput.
                  </div>
                <?php else: ?>
                  <div class="d-grid gap-4">
                    <?php foreach ($grouped as $grp_name => $members):
                      $is_harian = (stripos($grp_name, 'Pimpinan Harian') !== FALSE);
                    ?>
                      <div>
                        <div class="d-flex align-items-center gap-2 mb-3">
                          <span class="rounded-pill px-3 py-1 fw-bold small" style="background:<?= $is_harian ? '#005f54;color:#fff;' : '#e8f5ef;color:#005f54;' ?>">
                            <i class="fa-solid <?= $is_harian ? 'fa-star' : 'fa-layer-group' ?> me-1"></i><?= e($grp_name) ?>
                          </span>
                          <span class="flex-grow-1 border-bottom"></span>
                        </div>
                        <div class="row g-3">
                          <?php foreach ($members as $m):
                            $av = avatar_sdm_url($m->foto_path);
                            $ini = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $m->nama_lengkap), 0, 2) ?: 'DM');
                          ?>
                            <div class="<?= (count($members) === 1) ? 'col-12' : 'col-sm-6' ?>">
                              <div class="p-3 rounded-3 border h-100 d-flex align-items-center gap-3 <?= $is_harian ? '' : 'bg-light' ?>" style="<?= $is_harian ? 'background:#f8fbfa; border-color:#cce7dc !important;' : '' ?>">
                                <?php if ($av): ?>
                                  <img src="<?= e($av) ?>" alt="<?= e($m->nama_lengkap) ?>" class="rounded-circle border flex-shrink-0" style="width:48px;height:48px;object-fit:cover;">
                                <?php else: ?>
                                  <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:46px;height:46px;background:<?= $is_harian ? 'linear-gradient(135deg,#00695c,#004d44);color:#ffe082;' : '#d9efe6;color:#004d44;' ?>;font-size:0.85rem;">
                                    <?= e($ini) ?>
                                  </span>
                                <?php endif; ?>
                                <div class="min-w-0">
                                  <div class="small fw-semibold text-success"><?= e($m->jabatan) ?></div>
                                  <div class="fw-bold text-dark"><?= e($m->nama_lengkap) ?></div>
                                </div>
                              </div>
                            </div>
                          <?php endforeach; ?>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- Daftar PC DMI Kecamatan (Jika Ada) -->
            <?php if (!empty($pc_list)): ?>
              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                  <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                    <i class="fa-solid fa-map-pin text-warning me-2"></i>Pimpinan Cabang (PC DMI) Tingkat Kecamatan
                  </h2>
                  <span class="badge bg-light text-dark border"><?= count($pc_list) ?> Kecamatan</span>
                </div>
                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle small mb-0">
                      <thead class="table-light">
                        <tr>
                          <th class="ps-3">Kecamatan</th>
                          <th>Ketua PC DMI</th>
                          <th>Periode</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($pc_list as $pc): ?>
                          <tr>
                            <td class="ps-3 fw-semibold text-dark">Kec. <?= e($pc->nama_kecamatan) ?></td>
                            <td><?= e($pc->nama_ketua) ?></td>
                            <td><?= e($pc->periode_label ?: '-') ?></td>
                            <td><?= Pd_dmi_model::badge_sk_status($pc->status_aktif) ?></td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          </div>

          <!-- Kolom Kanan: 4 Kartu Statistik Binaan (Masjid, Mushalla, Kecamatan, Kapasitas) + Tautan & Sosmed -->
          <div class="col-xl-5">
            <div class="sticky-xl-top d-grid gap-3" style="top:86px;">
              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 px-3 px-md-4">
                  <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                    <i class="fa-solid fa-chart-pie text-success me-2"></i>Statistik Binaan <?= e($selected_kab->nama) ?>
                  </h2>
                </div>
                <div class="card-body p-3">
                  <div class="row g-3 mb-3">
                    <div class="col-6">
                      <div class="simas-pddmi-kpi kpi-emerald h-100">
                        <div class="small fw-semibold opacity-75">Masjid Binaan</div>
                        <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_masjid']) ?></div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="simas-pddmi-kpi kpi-amber h-100">
                        <div class="small fw-semibold opacity-75">Mushalla Binaan</div>
                        <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_mushalla']) ?></div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="simas-pddmi-kpi kpi-teal h-100">
                        <div class="small fw-semibold opacity-75">Kecamatan</div>
                        <div class="h3 fw-bold mb-0"><?= count($rekap_kec) ?></div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="simas-pddmi-kpi kpi-indigo h-100">
                        <div class="small fw-semibold opacity-75">Kapasitas Jamaah</div>
                        <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_jamaah']) ?></div>
                      </div>
                    </div>
                  </div>

                  <div class="d-grid gap-2">
                    <a href="<?= site_url('profil/masjid?kabupaten_kota_id=' . (int)$selected_kab->id) ?>" class="btn btn-simas-teal btn-sm">
                      <i class="fa-solid fa-mosque me-1"></i>Lihat Direktori Masjid <?= e($selected_kab->nama) ?>
                    </a>
                    <div class="d-flex gap-2">
                      <a href="<?= site_url('profil/mushalla?kabupaten_kota_id=' . (int)$selected_kab->id) ?>" class="btn btn-simas-frost btn-sm flex-fill">
                        <i class="fa-solid fa-star-and-crescent me-1"></i>Mushalla
                      </a>
                      <a href="<?= site_url('peta?kabupaten_kota_id=' . (int)$selected_kab->id) ?>" class="btn btn-simas-frost btn-sm flex-fill">
                        <i class="fa-solid fa-map-location-dot me-1"></i>Peta Sebaran
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <?php if (!empty($pd_sosmed)): ?>
                <div class="card border-0 shadow-sm rounded-4">
                  <div class="card-header bg-white py-3 px-3 px-md-4">
                    <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                      <i class="fa-solid fa-share-nodes text-warning me-2"></i>Media Sosial Resmi PD DMI
                    </h2>
                  </div>
                  <div class="card-body p-3 d-grid gap-2">
                    <?php foreach ($pd_sosmed as $sm):
                      $pm = Sosmed_model::platform_meta($sm->platform);
                    ?>
                      <a href="<?= e($sm->url) ?>" target="_blank" rel="noopener" class="p-2 px-3 rounded-3 border text-decoration-none d-flex align-items-center justify-content-between gap-2" style="background:<?= e($pm['bg']) ?>;">
                        <span class="d-flex align-items-center gap-2 min-w-0">
                          <i class="<?= e($pm['icon']) ?> fa-fw" style="color:<?= e($pm['color']) ?>; font-size:1.05rem;"></i>
                          <span class="min-w-0">
                            <span class="d-block fw-bold text-dark small text-truncate"><?= e($sm->nama_akun) ?></span>
                            <span class="d-block text-muted" style="font-size:0.72rem;"><?= e($sm->platform) ?></span>
                          </span>
                        </span>
                        <i class="fa-solid fa-arrow-up-right-from-square small text-muted"></i>
                      </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
