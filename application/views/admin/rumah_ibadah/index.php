<?php
$cur_role = $current_user->role_slug;
$can_ri_import = feature_enabled('ri_import_excel', $cur_role);
$can_lap_exp   = feature_enabled('laporan_export_excel', $cur_role) || feature_enabled('laporan_export_pdf', $cur_role);
?>
<?php if (empty($selected_jenis)): ?>
  <!-- ==================== PILIH KATEGORI: MASJID ATAU MUSHALLA ==================== -->
  <div class="adm-page-head">
    <div>
      <h1 class="adm-page-title"><?= !empty($is_readonly) ? 'Ringkasan Masjid &amp; Mushalla Wilayah' : e(ui_text('ri_title', 'Masjid & Mushalla')) ?></h1>
      <p class="adm-page-sub"><?= e(ui_text('ri_sub', 'Pilih kategori rumah ibadah untuk melihat daftar lengkap, memantau status verifikasi, dan mengelola profil Masjid maupun Mushalla.')) ?></p>
    </div>
    <div class="adm-page-actions">
      <?php if ($can_ri_import): ?>
        <a href="<?= site_url('admin/rumah-ibadah/template-excel') ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-excel text-success"></i>Unduh Template Excel</a>
        <button type="button" class="btn btn-adm-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalImportRI"><i class="fa-solid fa-file-import"></i>Import Excel (.xlsx)</button>
      <?php endif; ?>
      <a href="<?= site_url('admin/rumah-ibadah/tambah') ?>" class="btn btn-adm-cta-bright btn-sm"><i class="fa-solid fa-mosque"></i><?= e(ui_text('ri_btn_daftar', 'Daftarkan Masjid / Mushalla')) ?></a>
      <?php if ($can_lap_exp): ?>
        <a href="<?= site_url('admin/laporan') ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-export"></i>Export Laporan</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Jumbotron Galeri Foto Masjid & Mushalla yang Sudah Diunggah Pengguna Masjid -->
  <?php if (card_enabled('card_ri_jumbotron', $cur_role)): ?>
  <?php $jphotos = isset($jumbotron_photos) && is_array($jumbotron_photos) ? $jumbotron_photos : array(); ?>
  <div class="adm-card mb-4 overflow-hidden">
    <div class="adm-card-body p-2 p-md-3">
      <?php if (!empty($jphotos)): ?>
        <div id="jumbotronFotoRI" class="carousel slide rounded-4 overflow-hidden shadow-sm" data-bs-ride="carousel" data-bs-interval="5000">
          <?php if (count($jphotos) > 1): ?>
            <div class="carousel-indicators mb-2">
              <?php foreach ($jphotos as $ji => $jp): ?>
                <button type="button" data-bs-target="#jumbotronFotoRI" data-bs-slide-to="<?= $ji ?>" class="<?= ($ji === 0) ? 'active' : '' ?>" aria-label="Slide <?= $ji + 1 ?>"></button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <div class="carousel-inner">
            <?php foreach ($jphotos as $ji => $jp): ?>
              <div class="carousel-item <?= ($ji === 0) ? 'active' : '' ?> position-relative">
                <img src="<?= e(foto_url($jp->file_path)) ?>" class="d-block w-100 simas-photo-preview" data-preview-src="<?= e(foto_url($jp->file_path)) ?>" data-preview-title="<?= e($jp->nama) ?>" data-preview-sub="<?= e(($jp->tipologi_nama ? ($jp->tipologi_nama . ' — ') : '') . $jp->kabupaten_nama) ?>" title="Klik untuk memperbesar foto" style="height:250px; object-fit:cover;" alt="<?= e($jp->nama) ?>">
                <div class="position-absolute bottom-0 start-0 end-0 p-3 p-md-4 text-white" style="background:linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,38,33,0.88) 100%);">
                  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
                    <div>
                      <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="badge rounded-pill px-2 py-1" style="background:rgba(250,204,21,0.92); color:#1c1917; font-size:0.7rem;">
                          <i class="fa-solid fa-camera me-1"></i>Foto Unggahan Masjid
                        </span>
                        <?php if (!empty($jp->tipologi_nama)): ?>
                          <span class="badge bg-white bg-opacity-25 text-white border border-light border-opacity-25" style="font-size:0.7rem;"><?= e($jp->tipologi_nama) ?></span>
                        <?php endif; ?>
                      </div>
                      <h2 class="h5 fw-bold mb-0 text-white"><?= e($jp->nama) ?></h2>
                      <div class="small opacity-85">
                        <i class="fa-solid fa-location-dot me-1 text-warning"></i><?= e($jp->kecamatan_nama ? ('Kec. ' . $jp->kecamatan_nama . ', ') : '') ?><?= e($jp->kabupaten_nama) ?>
                        <?php if (!empty($jp->caption)): ?> &bull; <?= e($jp->caption) ?><?php endif; ?>
                      </div>
                    </div>
                    <a href="<?= site_url('admin/rumah-ibadah/detail/' . (int)$jp->rumah_ibadah_id) ?>" class="btn btn-light btn-sm fw-bold px-3 flex-shrink-0" style="color:#004d44;">
                      Lihat Profil &rarr;
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <?php if (count($jphotos) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#jumbotronFotoRI" data-bs-slide="prev" style="width:48px;">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Sebelumnya</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#jumbotronFotoRI" data-bs-slide="next" style="width:48px;">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Berikutnya</span>
            </button>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div id="jumbotronFotoRI" class="position-relative rounded-4 overflow-hidden">
          <img src="<?= e(base_url('assets/img/no-photo-mosque.svg')) ?>" class="d-block w-100" style="height:220px; object-fit:cover;" alt="Galeri Foto Masjid &amp; Mushalla">
          <div class="position-absolute bottom-0 start-0 end-0 p-3 p-md-4 text-white" style="background:linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,48,38,0.88) 100%);">
            <span class="badge rounded-pill px-2 py-1 mb-1" style="background:rgba(250,204,21,0.92); color:#1c1917; font-size:0.7rem;">
              <i class="fa-solid fa-images me-1"></i>Jumbotron Foto Masjid &amp; Mushalla
            </span>
            <h2 class="h6 fw-bold mb-0 text-white">Belum Ada Foto Masjid yang Diunggah Pengguna</h2>
            <div class="small opacity-85">Foto Masjid &amp; Mushalla yang diunggah melalui akun pengurus masjid akan tampil otomatis pada jumbotron ini.</div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>

  <?php
    $cri_m  = card_enabled('card_ri_pilih_masjid', $cur_role);
    $cri_mu = card_enabled('card_ri_pilih_mushalla', $cur_role);
  ?>
  <?php if ($cri_m || $cri_mu): ?>
  <div class="row g-4 mb-4">
    <!-- Pilihan 1: Data Masjid (Colorful Soft Pastel & User-Friendly) -->
    <?php if ($cri_m): ?>
    <div class="<?= $cri_mu ? 'col-md-6' : 'col-12' ?>">
      <div class="adm-card adm-choice-card choice-masjid h-100">
        <div class="adm-choice-orb orb-1" aria-hidden="true"></div>
        <div class="adm-choice-orb orb-2" aria-hidden="true"></div>
        <svg class="adm-choice-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><path d="M50 10c-9 11-22 20-22 35v6H18v39h64V51H72v-6c0-15-13-24-22-35zm-12 54h8v26h-8V64zm16 0h8v26h-8V64zM8 38c0-6 4-10 4-10s4 4 4 10v52H8V38zm76 0c0-6 4-10 4-10s4 4 4 10v52h-8V38z"/></svg>
        <div class="adm-card-body p-4 d-flex flex-column h-100">
          <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
            <div>
              <span class="adm-choice-pill pill-teal mb-2">
                <i class="fa-solid fa-mosque"></i>Rumah Ibadah Utama
              </span>
              <h2 class="h4 fw-bold mb-1" style="color:#064e3b; letter-spacing:-0.015em;"><?= e(ui_text('ri_card_masjid', 'Data Masjid')) ?></h2>
              <p class="small mb-0" style="color:#2b6e5f; line-height:1.5;">Masjid Raya, Masjid Agung, Masjid Besar, Masjid Jami, Masjid Bersejarah, Masjid Sekitar Permukiman &amp; Tempat Publik.</p>
            </div>
            <span class="adm-choice-icon icon-masjid flex-shrink-0">
              <i class="fa-solid fa-mosque"></i>
            </span>
          </div>

          <div class="row g-2 my-3">
            <div class="col-4">
              <a href="<?= site_url('admin/rumah-ibadah?jenis=Masjid') ?>" class="adm-choice-metric metric-sky text-decoration-none d-block text-center">
                <span class="adm-metric-dot"><i class="fa-solid fa-layer-group"></i></span>
                <div class="fs-4 fw-bold tabular-nums adm-metric-val"><?= format_angka($jenis_cards['Masjid']['total']) ?></div>
                <div class="adm-metric-lbl">Total</div>
              </a>
            </div>
            <div class="col-4">
              <a href="<?= site_url('admin/rumah-ibadah?jenis=Masjid&status=disetujui') ?>" class="adm-choice-metric metric-emerald text-decoration-none d-block text-center">
                <span class="adm-metric-dot"><i class="fa-solid fa-circle-check"></i></span>
                <div class="fs-4 fw-bold tabular-nums adm-metric-val"><?= format_angka($jenis_cards['Masjid']['disetujui']) ?></div>
                <div class="adm-metric-lbl">Terverifikasi</div>
              </a>
            </div>
            <div class="col-4">
              <a href="<?= site_url('admin/rumah-ibadah?jenis=Masjid&status=menunggu') ?>" class="adm-choice-metric metric-amber text-decoration-none d-block text-center">
                <span class="adm-metric-dot"><i class="fa-solid fa-clock"></i></span>
                <div class="fs-4 fw-bold tabular-nums adm-metric-val"><?= format_angka($jenis_cards['Masjid']['menunggu']) ?></div>
                <div class="adm-metric-lbl">Menunggu</div>
              </a>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="adm-choice-chip chip-violet flex-fill">
              <i class="fa-solid fa-users"></i><span>Kapasitas: <strong><?= format_angka($jenis_cards['Masjid']['jamaah']) ?></strong> jamaah</span>
            </span>
            <span class="adm-choice-chip chip-mint">
              <i class="fa-solid fa-shield-check"></i><span>Layak: <strong><?= format_angka($jenis_cards['Masjid']['layak']) ?></strong></span>
            </span>
            <span class="adm-choice-chip chip-rose">
              <i class="fa-solid fa-screwdriver-wrench"></i><span>Renovasi: <strong><?= format_angka($jenis_cards['Masjid']['renovasi']) ?></strong></span>
            </span>
          </div>

          <div class="mt-auto pt-2">
            <a href="<?= site_url('admin/rumah-ibadah?jenis=Masjid') ?>" class="btn adm-choice-cta cta-masjid w-100">
              <span class="d-inline-flex align-items-center gap-2"><i class="fa-solid fa-folder-open"></i><span>Buka Data Masjid</span></span>
              <i class="fa-solid fa-arrow-right adm-choice-arrow"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Pilihan 2: Data Mushalla (Colorful Soft Pastel & User-Friendly) -->
    <?php if ($cri_mu): ?>
    <div class="<?= $cri_m ? 'col-md-6' : 'col-12' ?>">
      <div class="adm-card adm-choice-card choice-mushalla h-100">
        <div class="adm-choice-orb orb-1" aria-hidden="true"></div>
        <div class="adm-choice-orb orb-2" aria-hidden="true"></div>
        <svg class="adm-choice-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><path d="M54 14a36 36 0 1 0 32 52A28 28 0 1 1 54 14z"/><polygon points="73,20 76,29 86,29 78,35 81,44 73,38 65,44 68,35 60,29 70,29"/></svg>
        <div class="adm-card-body p-4 d-flex flex-column h-100">
          <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
            <div>
              <span class="adm-choice-pill pill-amber mb-2">
                <i class="fa-solid fa-star-and-crescent"></i>Mushalla &amp; Langgar
              </span>
              <h2 class="h4 fw-bold mb-1" style="color:#7c2d12; letter-spacing:-0.015em;"><?= e(ui_text('ri_card_mushalla', 'Data Mushalla')) ?></h2>
              <p class="small mb-0" style="color:#9a5b13; line-height:1.5;">Mushalla di Perumahan, Perkantoran, Lembaga Pendidikan, dan Mushalla di Tempat Publik se-Kalteng.</p>
            </div>
            <span class="adm-choice-icon icon-mushalla flex-shrink-0">
              <i class="fa-solid fa-star-and-crescent"></i>
            </span>
          </div>

          <div class="row g-2 my-3">
            <div class="col-4">
              <a href="<?= site_url('admin/rumah-ibadah?jenis=Mushalla') ?>" class="adm-choice-metric metric-sky text-decoration-none d-block text-center">
                <span class="adm-metric-dot"><i class="fa-solid fa-layer-group"></i></span>
                <div class="fs-4 fw-bold tabular-nums adm-metric-val"><?= format_angka($jenis_cards['Mushalla']['total']) ?></div>
                <div class="adm-metric-lbl">Total</div>
              </a>
            </div>
            <div class="col-4">
              <a href="<?= site_url('admin/rumah-ibadah?jenis=Mushalla&status=disetujui') ?>" class="adm-choice-metric metric-emerald text-decoration-none d-block text-center">
                <span class="adm-metric-dot"><i class="fa-solid fa-circle-check"></i></span>
                <div class="fs-4 fw-bold tabular-nums adm-metric-val"><?= format_angka($jenis_cards['Mushalla']['disetujui']) ?></div>
                <div class="adm-metric-lbl">Terverifikasi</div>
              </a>
            </div>
            <div class="col-4">
              <a href="<?= site_url('admin/rumah-ibadah?jenis=Mushalla&status=menunggu') ?>" class="adm-choice-metric metric-amber text-decoration-none d-block text-center">
                <span class="adm-metric-dot"><i class="fa-solid fa-clock"></i></span>
                <div class="fs-4 fw-bold tabular-nums adm-metric-val"><?= format_angka($jenis_cards['Mushalla']['menunggu']) ?></div>
                <div class="adm-metric-lbl">Menunggu</div>
              </a>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="adm-choice-chip chip-violet flex-fill">
              <i class="fa-solid fa-users"></i><span>Kapasitas: <strong><?= format_angka($jenis_cards['Mushalla']['jamaah']) ?></strong> jamaah</span>
            </span>
            <span class="adm-choice-chip chip-mint">
              <i class="fa-solid fa-shield-check"></i><span>Layak: <strong><?= format_angka($jenis_cards['Mushalla']['layak']) ?></strong></span>
            </span>
            <span class="adm-choice-chip chip-rose">
              <i class="fa-solid fa-screwdriver-wrench"></i><span>Renovasi: <strong><?= format_angka($jenis_cards['Mushalla']['renovasi']) ?></strong></span>
            </span>
          </div>

          <div class="mt-auto pt-2">
            <a href="<?= site_url('admin/rumah-ibadah?jenis=Mushalla') ?>" class="btn adm-choice-cta cta-mushalla w-100">
              <span class="d-inline-flex align-items-center gap-2"><i class="fa-solid fa-folder-open"></i><span>Buka Data Mushalla</span></span>
              <i class="fa-solid fa-arrow-right adm-choice-arrow"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <!-- Pengajuan & Verifikasi Data Masjid dan Mushalla (Terverifikasi, Menunggu, Ditolak) -->
  <?php $is_prov_ri = is_prov_admin($current_user->role_slug); ?>
  <?php if (card_enabled('card_ri_verif_tabel', $cur_role)): ?>
  <div class="adm-card" id="secVerifikasi">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title"><i class="fa-solid fa-clipboard-check text-success"></i><?= e(ui_text('ri_verif_title', 'Pengajuan & Verifikasi Data Masjid dan Mushalla')) ?></h2>
        <div class="small text-muted mt-1"><?= e(ui_text('ri_verif_sub', 'Daftar pengajuan pendaftaran dan status verifikasi profil Masjid & Mushalla (Menunggu, Terverifikasi, dan Ditolak).')) ?></div>
      </div>
      <div class="adm-pill-tabs">
        <a class="adm-pill-tab <?= ($verif_status === '') ? 'active' : '' ?>" href="<?= site_url('admin/rumah-ibadah#secVerifikasi') ?>">
          Semua <span class="badge badge-simas-slate ms-1"><?= (int)$verif_counts['semua'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($verif_status === 'menunggu') ? 'active' : '' ?>" href="<?= site_url('admin/rumah-ibadah?vstatus=menunggu#secVerifikasi') ?>">
          Menunggu <span class="badge bg-warning-subtle text-dark ms-1"><?= (int)$verif_counts['menunggu'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($verif_status === 'disetujui') ? 'active' : '' ?>" href="<?= site_url('admin/rumah-ibadah?vstatus=disetujui#secVerifikasi') ?>">
          Terverifikasi <span class="badge bg-success-subtle text-success ms-1"><?= (int)$verif_counts['disetujui'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($verif_status === 'ditolak') ? 'active' : '' ?>" href="<?= site_url('admin/rumah-ibadah?vstatus=ditolak#secVerifikasi') ?>">
          Ditolak <span class="badge bg-danger-subtle text-danger ms-1"><?= (int)$verif_counts['ditolak'] ?></span>
        </a>
      </div>
    </div>
    <div class="adm-card-body">
      <div class="table-responsive">
        <table id="tblPengajuanDataRI" class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Ketik nama masjid/mushalla, wilayah, tipologi, atau pengaju..." data-dt-empty="Belum ada data pengajuan masjid atau mushalla.">
          <thead>
            <tr>
              <th>Masjid / Mushalla</th>
              <th>Tipologi</th>
              <th>Wilayah</th>
              <th>Pengaju &amp; Pembaruan</th>
              <th>Status</th>
              <th class="text-center" data-no-sort="true">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($verif_items as $vi): ?>
              <tr class="<?= ($vi->jenis === 'Mushalla') ? 'ri-row-mushalla' : 'ri-row-masjid' ?>">
                <td>
                  <a href="<?= site_url('admin/rumah-ibadah/detail/' . (int)$vi->id) ?>" class="fw-bold text-dark text-decoration-none"><?= e($vi->nama) ?></a>
                  <div class="text-muted" style="font-size:0.75rem;"><?= e($vi->alamat) ?></div>
                </td>
                <td>
                  <?= badge_tipologi($vi->tipologi_nama, $vi->tipologi_badge) ?>
                </td>
                <td>
                  <div class="fw-semibold text-dark"><?= e($vi->kabupaten_nama) ?></div>
                  <div class="text-muted" style="font-size:0.74rem;">Kec. <?= e($vi->kecamatan_nama) ?></div>
                </td>
                <td>
                  <div><?= e($vi->creator_nama ?: '-') ?></div>
                  <div class="text-muted" style="font-size:0.74rem;"><?= e(format_tanggal_indo($vi->updated_at, TRUE)) ?></div>
                </td>
                <td><?= badge_verifikasi($vi->status_verifikasi) ?></td>
                <td class="text-center text-nowrap">
                  <?php if ($is_prov_ri): ?>
                    <?php if ($vi->status_verifikasi === 'menunggu'): ?>
                      <a href="<?= site_url('admin/verifikasi/tinjau/' . (int)$vi->id) ?>" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-clipboard-check"></i>Verifikasi</a>
                    <?php else: ?>
                      <a href="<?= site_url('admin/verifikasi/tinjau/' . (int)$vi->id) ?>" class="btn btn-adm-ghost btn-sm px-2"><i class="fa-solid fa-lock me-1"></i>Terkunci</a>
                    <?php endif; ?>
                  <?php else: ?>
                    <a href="<?= site_url('admin/rumah-ibadah/detail/' . (int)$vi->id) ?>" class="btn btn-adm-ghost btn-sm px-3"><i class="fa-solid fa-eye"></i>Detail</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <?php endif; ?>

<?php else: ?>
  <!-- ==================== DAFTAR TERPISAH: MASJID ATAU MUSHALLA ==================== -->
  <div class="adm-page-head">
    <div>
      <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <a href="<?= site_url('admin/rumah-ibadah') ?>" class="small fw-semibold text-decoration-none">&larr; Pilih Masjid / Mushalla</a>
        <span class="text-muted">&bull;</span>
        <div class="adm-pill-tabs">
          <a class="adm-pill-tab <?= ($selected_jenis === 'Masjid') ? 'active' : '' ?>" href="<?= site_url('admin/rumah-ibadah?jenis=Masjid') ?>">
            <i class="fa-solid fa-mosque"></i>Masjid (<?= (int)$jenis_cards['Masjid']['total'] ?>)
          </a>
          <a class="adm-pill-tab <?= ($selected_jenis === 'Mushalla') ? 'active' : '' ?>" href="<?= site_url('admin/rumah-ibadah?jenis=Mushalla') ?>">
            <i class="fa-solid fa-star-and-crescent"></i>Mushalla (<?= (int)$jenis_cards['Mushalla']['total'] ?>)
          </a>
        </div>
      </div>
      <h1 class="adm-page-title"><?= !empty($is_readonly) ? ('Ringkasan Data ' . e($selected_jenis)) : ('Data ' . e($selected_jenis)) ?></h1>
      <p class="adm-page-sub"><?= !empty($is_readonly) ? ('Daftar ringkas read-only ' . e($selected_jenis) . ' di wilayah Anda.') : ('Kelola profil, koordinat, pengurus, buku kas, dan verifikasi ' . e($selected_jenis) . ' se-Kalimantan Tengah.') ?></p>
    </div>
    <div class="adm-page-actions">
      <?php if ($can_ri_import): ?>
        <a href="<?= site_url('admin/rumah-ibadah/template-excel') ?>" class="btn btn-adm-ghost btn-sm">
          <i class="fa-solid fa-file-excel text-success"></i>Template Excel
        </a>
        <button type="button" class="btn btn-adm-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalImportRI">
          <i class="fa-solid fa-file-import"></i>Import Excel
        </button>
      <?php endif; ?>
      <?php if ($can_lap_exp): ?>
        <a href="<?= site_url('admin/laporan?jenis=' . urlencode($selected_jenis)) ?>" class="btn btn-adm-ghost btn-sm">
          <i class="fa-solid fa-file-export"></i>Export
        </a>
      <?php endif; ?>
      <?php if (empty($is_readonly)): ?>
        <a href="<?= site_url('admin/rumah-ibadah/tambah?jenis=' . urlencode($selected_jenis)) ?>" class="btn btn-adm-cta-bright btn-sm">
          <i class="fa-solid fa-mosque"></i>Daftarkan <?= e($selected_jenis) ?>
        </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Jumbotron Galeri Foto <?= e($selected_jenis) ?> yang Sudah Diunggah Pengguna -->
  <?php if (card_enabled('card_ri_jumbotron', $cur_role)): ?>
  <?php $jphotos = isset($jumbotron_photos) && is_array($jumbotron_photos) ? $jumbotron_photos : array(); ?>
  <div class="adm-card mb-4 overflow-hidden">
    <div class="adm-card-body p-2 p-md-3">
      <?php if (!empty($jphotos)): ?>
        <div id="jumbotronFotoRI" class="carousel slide rounded-4 overflow-hidden shadow-sm" data-bs-ride="carousel" data-bs-interval="5000">
          <?php if (count($jphotos) > 1): ?>
            <div class="carousel-indicators mb-2">
              <?php foreach ($jphotos as $ji => $jp): ?>
                <button type="button" data-bs-target="#jumbotronFotoRI" data-bs-slide-to="<?= $ji ?>" class="<?= ($ji === 0) ? 'active' : '' ?>" aria-label="Slide <?= $ji + 1 ?>"></button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <div class="carousel-inner">
            <?php foreach ($jphotos as $ji => $jp): ?>
              <div class="carousel-item <?= ($ji === 0) ? 'active' : '' ?> position-relative">
                <img src="<?= e(foto_url($jp->file_path)) ?>" class="d-block w-100 simas-photo-preview" data-preview-src="<?= e(foto_url($jp->file_path)) ?>" data-preview-title="<?= e($jp->nama) ?>" data-preview-sub="<?= e(($jp->tipologi_nama ? ($jp->tipologi_nama . ' — ') : '') . $jp->kabupaten_nama) ?>" title="Klik untuk memperbesar foto" style="height:240px; object-fit:cover;" alt="<?= e($jp->nama) ?>">
                <div class="position-absolute bottom-0 start-0 end-0 p-3 p-md-4 text-white" style="background:linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,38,33,0.88) 100%);">
                  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
                    <div>
                      <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="badge rounded-pill px-2 py-1" style="background:rgba(250,204,21,0.92); color:#1c1917; font-size:0.7rem;">
                          <i class="fa-solid fa-camera me-1"></i>Foto Unggahan <?= e($selected_jenis) ?>
                        </span>
                        <?php if (!empty($jp->tipologi_nama)): ?>
                          <span class="badge bg-white bg-opacity-25 text-white border border-light border-opacity-25" style="font-size:0.7rem;"><?= e($jp->tipologi_nama) ?></span>
                        <?php endif; ?>
                      </div>
                      <h2 class="h5 fw-bold mb-0 text-white"><?= e($jp->nama) ?></h2>
                      <div class="small opacity-85">
                        <i class="fa-solid fa-location-dot me-1 text-warning"></i><?= e($jp->kecamatan_nama ? ('Kec. ' . $jp->kecamatan_nama . ', ') : '') ?><?= e($jp->kabupaten_nama) ?>
                        <?php if (!empty($jp->caption)): ?> &bull; <?= e($jp->caption) ?><?php endif; ?>
                      </div>
                    </div>
                    <a href="<?= site_url('admin/rumah-ibadah/detail/' . (int)$jp->rumah_ibadah_id) ?>" class="btn btn-light btn-sm fw-bold px-3 flex-shrink-0" style="color:#004d44;">
                      Lihat Profil &rarr;
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <?php if (count($jphotos) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#jumbotronFotoRI" data-bs-slide="prev" style="width:48px;">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Sebelumnya</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#jumbotronFotoRI" data-bs-slide="next" style="width:48px;">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Berikutnya</span>
            </button>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div id="jumbotronFotoRI" class="position-relative rounded-4 overflow-hidden">
          <img src="<?= e(base_url('assets/img/no-photo-mosque.svg')) ?>" class="d-block w-100" style="height:210px; object-fit:cover;" alt="Galeri Foto <?= e($selected_jenis) ?>">
          <div class="position-absolute bottom-0 start-0 end-0 p-3 p-md-4 text-white" style="background:linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,48,38,0.88) 100%);">
            <span class="badge rounded-pill px-2 py-1 mb-1" style="background:rgba(250,204,21,0.92); color:#1c1917; font-size:0.7rem;">
              <i class="fa-solid fa-images me-1"></i>Jumbotron Foto <?= e($selected_jenis) ?>
            </span>
            <h2 class="h6 fw-bold mb-0 text-white">Belum Ada Foto <?= e($selected_jenis) ?> yang Diunggah Pengguna</h2>
            <div class="small opacity-85">Foto <?= e($selected_jenis) ?> yang diunggah melalui akun pengurus akan tampil otomatis pada jumbotron ini.</div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Toolbar Card: Status Quick Tabs + Compact Filters -->
  <div class="card mb-4">
    <div class="card-body py-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
        <div class="adm-pill-tabs" id="statusPillGroup">
          <button type="button" class="adm-pill-tab <?= ($filter_status === '' || !$filter_status) ? 'active' : '' ?>" data-status="">Semua</button>
          <button type="button" class="adm-pill-tab <?= ($filter_status === 'disetujui') ? 'active' : '' ?>" data-status="disetujui">Terverifikasi</button>
          <button type="button" class="adm-pill-tab <?= ($filter_status === 'menunggu') ? 'active' : '' ?>" data-status="menunggu">Menunggu</button>
          <button type="button" class="adm-pill-tab <?= ($filter_status === 'ditolak') ? 'active' : '' ?>" data-status="ditolak">Ditolak</button>
        </div>
        <input type="hidden" id="admStatus" value="<?= e($filter_status) ?>">
        <input type="hidden" id="admJenis" value="<?= e($selected_jenis) ?>">
        <button type="button" id="btnResetFilters" class="btn btn-adm-ghost btn-sm">
          <i class="fa-solid fa-rotate-left"></i>Reset Filter
        </button>
      </div>

      <div class="row g-3 align-items-end adm-filter-bar">
        <?php $pre_kab_ri = !empty($user_scope['kabupaten_kota_id']) ? (int)$user_scope['kabupaten_kota_id'] : (int)$this->input->get('kabupaten_kota_id'); ?>
        <div class="col-sm-6 col-md-4">
          <label class="form-label mb-1">Kabupaten / Kota</label>
          <select id="admKab" class="form-select form-select-sm" <?= !empty($user_scope['kabupaten_kota_id']) ? 'disabled' : '' ?>>
            <?php if (empty($user_scope['kabupaten_kota_id'])): ?>
              <option value="">Semua Kab/Kota (14)</option>
            <?php endif; ?>
            <?php foreach ($kabupatens as $k): ?>
              <option value="<?= (int)$k->id ?>" <?= ($pre_kab_ri === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-sm-6 col-md-4">
          <label class="form-label mb-1">Kecamatan</label>
          <select id="admKec" class="form-select form-select-sm" <?= !empty($user_scope['kecamatan_id']) ? 'disabled' : '' ?> data-selected="<?= (int)$user_scope['kecamatan_id'] ?>">
            <?php if (empty($user_scope['kecamatan_id'])): ?>
              <option value="">Semua Kecamatan</option>
            <?php endif; ?>
            <?php foreach ($kecamatans as $kc): ?>
              <option value="<?= (int)$kc->id ?>" <?= ((int)$user_scope['kecamatan_id'] === (int)$kc->id) ? 'selected' : '' ?>><?= e($kc->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label mb-1">Tipologi <?= e($selected_jenis) ?></label>
          <select id="admTipologi" class="form-select form-select-sm">
            <option value="">Semua Tipologi <?= e($selected_jenis) ?></option>
            <?php foreach ($tipologis as $t): ?>
              <option value="<?= (int)$t->id ?>"><?= e($t->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>
  </div>

  <!-- Server-Side DataTable -->
  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table id="tabelAdminRI" class="table table-hover align-middle w-100 small">
          <thead>
            <tr>
              <th>Kode Registrasi</th>
              <th>Nama &amp; Alamat</th>
              <th>Tipologi</th>
              <th>Wilayah</th>
              <th>Status</th>
              <th>Kapasitas</th>
              <th class="text-center" style="width:185px;">Aksi</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Clean Delete Modal -->
  <div class="modal fade" id="modalDeleteRI" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:410px;">
      <div class="modal-content border-0 shadow-lg rounded-4">
        <form id="formDeleteRI" method="post" action="">
          <?= csrf_field() ?>
          <div class="modal-body p-4">
            <div class="d-flex align-items-start gap-3">
              <div class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#fef2f2;color:#dc2626;">
                <i class="fa-solid fa-trash"></i>
              </div>
              <div>
                <h5 class="h6 fw-bold mb-1">Hapus Data <?= e($selected_jenis) ?>?</h5>
                <p class="small text-muted mb-0">Data <strong id="delRIName" class="text-dark"></strong> beserta galeri foto dan log verifikasinya akan dihapus permanen.</p>
              </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4">
              <button type="button" class="btn btn-adm-ghost btn-sm px-3" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-danger btn-sm px-3">Ya, Hapus Permanen</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php
  $is_super = is_prov_admin($current_user->role_slug) ? 'true' : 'false';
  $page_script = '<script>
  $(function() {
    if (' . $is_super . ') {
      SimasApp.bindWilayahCascade({
        kabSelector: "#admKab",
        kecSelector: "#admKec",
        scoped: true,
        kecPlaceholder: "Semua Kecamatan"
      });
    }

    var dt = $("#tabelAdminRI").DataTable({
      processing: true,
      serverSide: true,
      searchDelay: 250,
      pageLength: 10,
      order: [[1, "asc"]],
      language: {
        search: "",
        searchPlaceholder: "Ketik nama ' . strtolower($selected_jenis) . ', kode registrasi, alamat...",
        lengthMenu: "Tampilkan _MENU_",
        info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
        infoEmpty: "Menampilkan 0 data",
        emptyTable: "Belum ada data ' . strtolower($selected_jenis) . ' tercatat.",
        zeroRecords: "Tidak ada data yang cocok dengan pencarian Anda.",
        processing: "Memuat data...",
        paginate: { previous: "&lsaquo;", next: "&rsaquo;" }
      },
      ajax: {
        url: SimasApp.baseUrl + "admin/rumah-ibadah/datatables",
        type: "POST",
        data: function(d) {
          d[SimasApp.csrfName] = SimasApp.csrfHash;
          d.jenis             = $("#admJenis").val();
          d.kabupaten_kota_id = $("#admKab").val();
          d.kecamatan_id      = $("#admKec").val();
          d.tipologi_id       = $("#admTipologi").val();
          d.status_verifikasi = $("#admStatus").val();
        }
      },
      columnDefs: [{ orderable: false, targets: [6] }],
      createdRow: function(row) {
        var j = $(row).find("[data-ri-jenis]").attr("data-ri-jenis") || $("#admJenis").val();
        $(row).addClass(j === "Mushalla" ? "ri-row-mushalla" : "ri-row-masjid");
      }
    });

    $("#statusPillGroup .adm-pill-tab").on("click", function() {
      $("#statusPillGroup .adm-pill-tab").removeClass("active");
      $(this).addClass("active");
      $("#admStatus").val($(this).data("status"));
      dt.ajax.reload();
    });

    $("#admKab, #admKec, #admTipologi").on("change", function() {
      dt.ajax.reload();
    });

    $("#btnResetFilters").on("click", function() {
      $("#admTipologi, #admStatus").val("");
      if (' . $is_super . ') {
        $("#admKab").val("");
        $("#admKec").html("<option value=\"\">Semua Kecamatan</option>");
      }
      $("#statusPillGroup .adm-pill-tab").removeClass("active").first().addClass("active");
      dt.search("").ajax.reload();
    });

    $(document).on("click", ".btn-delete-ri", function() {
      $("#delRIName").text($(this).data("name"));
      $("#formDeleteRI").attr("action", SimasApp.baseUrl + "admin/rumah-ibadah/hapus/" + $(this).data("id"));
      new bootstrap.Modal(document.getElementById("modalDeleteRI")).show();
    });
  });
  </script>';
  $this->load->vars(array('page_script' => $page_script));
  ?>
<?php endif; ?>

<?php if ($can_ri_import): ?>
<!-- Modal Import Excel Masjid / Mushalla -->
<div class="modal fade" id="modalImportRI" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header border-bottom">
        <h5 class="modal-title h6 fw-bold"><i class="fa-solid fa-file-excel text-success me-2"></i>Import Data Dasar Masjid / Mushalla (.xlsx)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/rumah-ibadah/import-excel') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body small">
          <div class="alert alert-info border-0 py-2 px-3 mb-3">
            <strong>Petunjuk Pengisian Template:</strong>
            <ol class="mb-0 ps-3 mt-1">
              <li>Unduh template resmi Excel di bawah (sudah dilengkapi <strong>dropdown pilihan</strong> untuk Jenis, Tipologi, Kabupaten/Kota, Kecamatan, dan Kelurahan/Desa).</li>
              <li>Isi <strong>Identitas Dasar</strong> Masjid/Mushalla saja. Tahap 2&ndash;6 (koordinat, fisik, fasilitas, legalitas, foto) akan dilengkapi oleh Pengurus Masjid melalui akun masing-masing.</li>
              <li>Kode Registrasi DMI akan dibuat <strong>otomatis</strong> oleh sistem.</li>
            </ol>
          </div>
          <div class="mb-3">
            <a href="<?= site_url('admin/rumah-ibadah/template-excel') ?>" class="btn btn-outline-success btn-sm w-100 fw-semibold">
              <i class="fa-solid fa-download me-1"></i>Unduh Template Excel Tambah Masjid / Mushalla (.xlsx)
            </a>
          </div>
          <div>
            <label class="form-label fw-semibold">Unggah File Excel (.xlsx / .csv) <span class="text-danger">*</span></label>
            <input type="file" name="file_import" class="form-control form-control-sm" accept=".xlsx,.csv" required>
            <div class="form-text">Maksimal 500 KB. Baris contoh yang diawali <code>[CONTOH]</code> akan dilewati otomatis.</div>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-upload me-1"></i>Proses Import Sekarang</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
