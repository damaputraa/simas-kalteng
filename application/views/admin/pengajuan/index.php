<?php
$role      = $current_user->role_slug;
$is_super  = is_prov_admin($role);
$is_kab    = ($role === 'admin_kabkota');
$is_masjid = ($role === 'admin_masjid');
$has_tpl   = !empty($templates_all);
$show_tpl_side = (!$is_super && $has_tpl);
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">
      <?php if ($is_super): ?>
        <?= e(ui_text('pj_title_prov', 'Pengajuan & Berkas Masuk Provinsi')) ?>
      <?php elseif ($is_kab): ?>
        <?= e(ui_text('pj_title_kab', 'Pengajuan & Berkas Wilayah')) ?>
      <?php else: ?>
        <?= e(ui_text('pj_title_masjid', 'Pengajuan, Kirim Berkas & LPJ Masjid Saya')) ?>
      <?php endif; ?>
    </h1>
    <p class="adm-page-sub">
      <?php if ($is_super): ?>
        <?= e(ui_text('pj_sub_prov', 'Alur berjenjang: berkas dari Masjid diperiksa oleh PD DMI Kab/Kota lalu diajukan ke Admin Prov. (PW DMI) untuk diproses atau diminta revisi.')) ?>
      <?php elseif ($is_kab): ?>
        Periksa kelengkapan berkas pengajuan dari Masjid/Mushalla di wilayah <strong><?= e($current_user->kabupaten_nama) ?></strong>, minta revisi atau ajukan ke Admin Prov. (PW DMI).
      <?php else: ?>
        Ajukan laporan/permohonan berkas secara daring. Pengajuan akan diperiksa PD DMI Kab/Kota terlebih dahulu lalu diajukan ke Admin Prov. (PW DMI).
      <?php endif; ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <?php if ($show_tpl_side): ?>
      <a href="<?= site_url('admin/pengajuan/format-dokumen') ?>" class="btn btn-adm-secondary btn-sm">
        <i class="fa-solid fa-file-arrow-down"></i>Unduh Format Pengajuan &amp; LPJ
      </a>
    <?php endif; ?>
    <a href="<?= site_url('admin/pengajuan/tambah') ?>" class="btn btn-adm-primary btn-sm <?= !empty($overdue_lpj) ? 'disabled' : '' ?>">
      <i class="fa-solid fa-file-arrow-up"></i><?= $is_kab ? 'Ajukan Berkas ke Provinsi' : e(ui_text('pj_btn_baru', 'Buat Pengajuan Baru')) ?>
    </a>
  </div>
</div>

<!-- Info Strip Alur Berjenjang -->
<?php if (card_enabled('card_pj_alur', $role)): ?>
<div class="alert alert-info small mb-4">
  <i class="fa-solid fa-diagram-project me-2"></i>
  <strong>Alur Resmi Berjenjang:</strong>
  <strong>1. Pengurus Masjid/Mushalla</strong> Mengajukan Berkas &rarr;
  <strong>2. Admin Kab/Kota (PD DMI)</strong> Memeriksa / Revisi &amp; Mengajukan ke Provinsi &rarr;
  <strong>3. Admin Prov. (PW DMI)</strong> Memproses / Revisi / Menyetujui.
</div>
<?php endif; ?>

<?php if ($is_kab && !empty($pengajuan_baru)): ?>
  <div class="alert alert-warning small d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4" style="border-left:4px solid #dc2626 !important;">
    <div>
      <span class="badge bg-danger text-white me-2"><?= (int)$pengajuan_baru ?> Baru</span>
      <strong>Notifikasi Pengajuan Masuk:</strong> Ada <strong><?= (int)$pengajuan_baru ?></strong> pengajuan baru / perlu tindak lanjut di wilayah <strong><?= e($current_user->kabupaten_nama) ?></strong>.
    </div>
    <a href="<?= site_url('admin/pengajuan?tahap=kabkota') ?>" class="btn btn-danger btn-sm">Lihat Antrean Baru</a>
  </div>
<?php endif; ?>

<?php if (!empty($overdue_lpj)): ?>
  <div class="alert alert-danger small mb-4">
    <i class="fa-solid fa-triangle-exclamation me-2"></i>
    <strong>Pengajuan baru ditangguhkan sementara:</strong> Terdapat bantuan yang telah dicairkan dan melewati tenggat unggah LPJ. Buka detail pengajuan di bawah lalu unggah LPJ terlebih dahulu.
  </div>
<?php endif; ?>

<!-- Card Filter & Card Link Format Template Bersebelahan (untuk Kab/Kota & Masjid saat template tersedia; kolom Google Drive Admin Prov. dipusatkan di Master & Sistem) -->
<?php
  $cpj_flt = card_enabled('card_pj_filter', $role);
  $cpj_tpl = $show_tpl_side && card_enabled('card_pj_template', $role);
?>
<?php if ($cpj_flt || $cpj_tpl): ?>
<div class="row g-3 mb-4 align-items-stretch">
  <?php if ($cpj_flt): ?>
  <div class="<?= $cpj_tpl ? 'col-lg-7' : 'col-12' ?>">
    <div class="adm-card h-100">
      <div class="adm-card-body py-3">
        <?php if ($is_super || $is_kab): ?>
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
            <div class="adm-pill-tabs">
              <?php if ($is_super): ?>
                <a class="adm-pill-tab <?= ($stage === 'provinsi') ? 'active' : '' ?>" href="<?= site_url('admin/pengajuan?tahap=provinsi') ?>">
                  <i class="fa-solid fa-inbox"></i>Masuk dari Kab/Kota <span class="badge badge-simas-emerald ms-1"><?= (int)$stage_counts['provinsi'] ?></span>
                </a>
                <a class="adm-pill-tab <?= ($stage === 'kabkota') ? 'active' : '' ?>" href="<?= site_url('admin/pengajuan?tahap=kabkota') ?>">
                  <i class="fa-solid fa-hourglass-half"></i>Menunggu di Kab/Kota <span class="badge bg-warning-subtle ms-1"><?= (int)$stage_counts['kabkota'] ?></span>
                </a>
                <a class="adm-pill-tab <?= ($stage === 'semua') ? 'active' : '' ?>" href="<?= site_url('admin/pengajuan?tahap=semua') ?>">
                  Semua <span class="badge badge-simas-slate ms-1"><?= (int)$stage_counts['semua'] ?></span>
                </a>
              <?php else: ?>
                <a class="adm-pill-tab <?= ($stage === 'kabkota') ? 'active' : '' ?>" href="<?= site_url('admin/pengajuan?tahap=kabkota') ?>">
                  <i class="fa-solid fa-clock"></i>Perlu Diverifikasi
                  <span class="badge <?= !empty($stage_counts['baru_kabkota']) ? 'bg-danger text-white' : 'bg-warning-subtle' ?> ms-1"><?= (int)$stage_counts['kabkota'] ?></span>
                </a>
                <a class="adm-pill-tab <?= ($stage === 'provinsi') ? 'active' : '' ?>" href="<?= site_url('admin/pengajuan?tahap=provinsi') ?>">
                  <i class="fa-solid fa-share-from-square"></i>Diajukan ke Provinsi <span class="badge badge-simas-emerald ms-1"><?= (int)$stage_counts['provinsi'] ?></span>
                </a>
                <a class="adm-pill-tab <?= ($stage === 'semua') ? 'active' : '' ?>" href="<?= site_url('admin/pengajuan?tahap=semua') ?>">
                  Semua <span class="badge badge-simas-slate ms-1"><?= (int)$stage_counts['semua'] ?></span>
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

        <form method="get" action="<?= site_url('admin/pengajuan') ?>" class="row g-2 align-items-end adm-filter-bar">
          <input type="hidden" name="tahap" value="<?= e($stage) ?>">
          <div class="<?= $show_tpl_side ? 'col-sm-6 col-md-5' : 'col-sm-6 col-md-4' ?>">
            <label class="form-label mb-1">Status Pengajuan</label>
            <select name="status" class="form-select form-select-sm">
              <option value="">-- Semua Status --</option>
              <?php foreach ($status_map as $k => $lbl): ?>
                <option value="<?= e($k) ?>" <?= ($status === $k) ? 'selected' : '' ?>><?= e($lbl) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="<?= $show_tpl_side ? 'col-sm-6 col-md-4' : 'col-sm-6 col-md-5' ?>">
            <label class="form-label mb-1">Kategori (Pilih / Ketik Manual)</label>
            <input type="text" name="kategori" list="pjKatFilterList" class="form-control form-control-sm" value="<?= e($kategori) ?>" placeholder="Pilih atau ketik kategori..." autocomplete="off">
            <datalist id="pjKatFilterList">
              <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat) ?>"></option>
              <?php endforeach; ?>
            </datalist>
          </div>
          <div class="<?= $show_tpl_side ? 'col-12 col-md-3' : 'col-md-3' ?> d-flex gap-2">
            <button type="submit" class="btn btn-adm-primary btn-sm flex-fill"><i class="fa-solid fa-filter"></i>Filter</button>
            <a href="<?= site_url('admin/pengajuan') ?>" class="btn btn-adm-ghost btn-sm">Reset</a>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($cpj_tpl): ?>
    <div class="<?= $cpj_flt ? 'col-lg-5' : 'col-12' ?>">
      <div class="adm-card h-100" style="border-left:4px solid #0284c7 !important;">
        <div class="adm-card-head py-2 px-3">
          <h2 class="adm-card-title" style="font-size:0.88rem;">
            <i class="fa-solid fa-file-arrow-down text-primary"></i>Format Template Resmi
          </h2>
          <a href="<?= site_url('admin/pengajuan/format-dokumen') ?>" class="btn btn-adm-ghost btn-sm py-1 px-2" style="font-size:0.75rem;">Semua &rarr;</a>
        </div>
        <div class="adm-card-body py-2 px-3">
          <div class="d-grid gap-2">
            <?php if (!empty($tpl_pengajuan)): ?>
              <div class="small fw-semibold text-dark"><i class="fa-solid fa-file-lines text-success me-1"></i>Format Pengajuan (<?= count($tpl_pengajuan) ?>)</div>
              <?php foreach (array_slice($tpl_pengajuan, 0, 2) as $tp): ?>
                <div class="p-2 rounded-3 border bg-light d-flex justify-content-between align-items-center gap-2 small">
                  <div class="min-w-0">
                    <div class="fw-semibold text-dark text-truncate" style="font-size:0.8rem;"><?= e($tp->judul) ?></div>
                    <span class="badge badge-simas-emerald" style="font-size:0.65rem;"><?= e($tp->kategori) ?></span>
                  </div>
                  <a href="<?= e($tp->gdrive_url) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm py-1 px-2 flex-shrink-0" style="font-size:0.74rem;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>Buka
                  </a>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>

            <?php if (!empty($tpl_lpj)): ?>
              <div class="small fw-semibold text-dark mt-1"><i class="fa-solid fa-file-circle-check text-primary me-1"></i>Format LPJ (<?= count($tpl_lpj) ?>)</div>
              <?php foreach (array_slice($tpl_lpj, 0, 2) as $tl): ?>
                <div class="p-2 rounded-3 border bg-light d-flex justify-content-between align-items-center gap-2 small">
                  <div class="min-w-0">
                    <div class="fw-semibold text-dark text-truncate" style="font-size:0.8rem;"><?= e($tl->judul) ?></div>
                    <span class="badge badge-simas-teal" style="font-size:0.65rem;"><?= e($tl->kategori) ?></span>
                  </div>
                  <a href="<?= e($tl->gdrive_url) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm py-1 px-2 flex-shrink-0" style="font-size:0.74rem;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>Buka
                  </a>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php if (card_enabled('card_pj_tabel', $role)): ?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title">
      <i class="fa-solid fa-inbox text-success"></i>Daftar Pengajuan &amp; Berkas (<?= count($items) ?>)
      <?php if ($is_kab && !empty($pengajuan_baru)): ?>
        <span class="badge bg-danger text-white ms-2"><i class="fa-solid fa-bell me-1"></i><?= (int)$pengajuan_baru ?> Baru</span>
      <?php endif; ?>
    </h2>
  </div>
  <div class="adm-card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Cari kode tiket, judul, masjid, kab/kota..." data-dt-empty="Belum ada data pengajuan pada tahap ini.">
        <thead>
          <tr>
            <th>Kode Tiket</th>
            <th>Judul &amp; Kategori</th>
            <th>Masjid / Wilayah</th>
            <th>Nominal</th>
            <th>Berkas</th>
            <th>Status Alur</th>
            <th class="text-end" data-no-sort="true">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $p):
            $is_reg = Pengajuan_model::is_registrasi_kategori($p->kategori, $p->judul);
            $is_new_row = ($is_kab && in_array($p->status, array('diajukan', 'revisi_provinsi'), TRUE))
                       || ($is_super && $p->status === 'diteruskan_provinsi')
                       || ($is_masjid && in_array($p->status, array('revisi_kabkota', 'revisi_provinsi'), TRUE));
          ?>
            <tr class="<?= $is_new_row ? 'table-warning' : '' ?>">
              <td data-order="<?= e($p->created_at) ?>">
                <div class="d-flex align-items-center gap-1">
                  <code><?= e($p->kode_tiket) ?></code>
                  <?php if ($is_new_row): ?><span class="badge bg-danger text-white" style="font-size:0.65rem;">BARU</span><?php endif; ?>
                </div>
                <div class="text-muted mt-1" style="font-size:0.73rem;"><?= e(format_tanggal_indo($p->created_at)) ?></div>
              </td>
              <td>
                <div class="fw-bold text-dark"><?= e($p->judul) ?></div>
                <span class="badge badge-simas-slate mt-1"><?= e($p->kategori) ?></span>
              </td>
              <td>
                <div class="fw-semibold text-dark"><?= e($p->nama_masjid) ?></div>
                <div class="text-muted" style="font-size:0.75rem;"><?= e($p->kabupaten_nama ?: '-') ?></div>
              </td>
              <td class="text-nowrap tabular-nums">
                <?php if ($is_reg): ?>
                  <span class="badge bg-light text-secondary border">Registrasi Direktori</span>
                <?php elseif ((float)$p->nominal_diajukan > 0): ?>
                  <div>Ajuan: <strong><?= format_rupiah($p->nominal_diajukan) ?></strong></div>
                  <?php if ((float)$p->nominal_disetujui > 0): ?><div class="text-success fw-semibold">Disetujui: <?= format_rupiah($p->nominal_disetujui) ?></div><?php endif; ?>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td class="text-nowrap">
                <span class="badge bg-secondary-subtle border"><i class="fa-solid fa-paperclip me-1"></i><?= (int)$p->total_berkas ?></span>
                <?php if (!$is_reg && !empty($p->lpj_file_path)): ?><span class="badge bg-success text-white ms-1">LPJ OK</span><?php endif; ?>
              </td>
              <td class="text-nowrap"><?= badge_pengajuan($p->status) ?></td>
              <td class="text-end text-nowrap">
                <a href="<?= site_url('admin/pengajuan/tinjau/' . (int)$p->id) ?>" class="btn btn-adm-primary btn-sm">
                  <i class="fa-solid fa-folder-open"></i><?= $is_kab ? 'Periksa' : ($is_super ? 'Tinjau' : 'Detail') ?>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>
