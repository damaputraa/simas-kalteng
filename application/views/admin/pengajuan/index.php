<?php
$role      = $current_user->role_slug;
$is_super  = ($role === 'super_admin');
$is_kab    = ($role === 'admin_kabkota');
$is_masjid = ($role === 'admin_masjid');
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">
      <?php if ($is_super): ?>
        Pengajuan &amp; Berkas Masuk Provinsi
      <?php elseif ($is_kab): ?>
        Verifikasi Pengajuan &amp; Teruskan ke Provinsi
      <?php else: ?>
        Pengajuan, Kirim Berkas &amp; LPJ Masjid Saya
      <?php endif; ?>
    </h1>
    <p class="adm-page-sub">
      <?php if ($is_super): ?>
        Alur berjenjang: berkas dari Masjid diverifikasi terlebih dahulu oleh PD DMI Kab/Kota sebelum masuk ke kotak masuk PW DMI Prov Kalteng.
      <?php elseif ($is_kab): ?>
        Periksa kelengkapan berkas pengajuan dari Masjid/Mushalla di wilayah <strong><?= e($current_user->kabupaten_nama) ?></strong>, lalu teruskan ke PW DMI Prov Kalteng.
      <?php else: ?>
        Ajukan permohonan &amp; berkas secara daring. Pengajuan akan diverifikasi PD DMI Kabupaten/Kota terlebih dahulu sebelum diteruskan ke PW DMI Prov Kalteng.
      <?php endif; ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/pengajuan/tambah') ?>" class="btn btn-adm-primary btn-sm <?= !empty($overdue_lpj) ? 'disabled' : '' ?>">
      <i class="fa-solid fa-file-arrow-up"></i><?= $is_kab ? 'Ajukan Berkas ke Provinsi' : 'Buat Pengajuan Baru' ?>
    </a>
  </div>
</div>

<!-- Info Strip Alur Berjenjang -->
<div class="alert alert-info small mb-4">
  <i class="fa-solid fa-diagram-project me-2"></i>
  <strong>Alur Resmi Berjenjang:</strong>
  <strong>1. Masjid / DKM</strong> Mengajukan Berkas &rarr;
  <strong>2. PD DMI Kabupaten/Kota</strong> Memeriksa &amp; Meneruskan Berkas &rarr;
  <strong>3. PW DMI Provinsi</strong> Menyetujui, Mencairkan &amp; Verifikasi LPJ.
</div>

<?php if (!empty($overdue_lpj)): ?>
  <div class="alert alert-danger small mb-4">
    <i class="fa-solid fa-triangle-exclamation me-2"></i>
    <strong>Pengajuan baru ditangguhkan sementara:</strong> Terdapat bantuan yang telah dicairkan dan melewati tenggat unggah LPJ. Buka detail pengajuan di bawah lalu unggah LPJ terlebih dahulu.
  </div>
<?php endif; ?>

<!-- Filter Bar + Stage Switcher -->
<div class="adm-card mb-4">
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
              <i class="fa-solid fa-clock"></i>Perlu Diverifikasi Kab/Kota <span class="badge bg-warning-subtle ms-1"><?= (int)$stage_counts['kabkota'] ?></span>
            </a>
            <a class="adm-pill-tab <?= ($stage === 'provinsi') ? 'active' : '' ?>" href="<?= site_url('admin/pengajuan?tahap=provinsi') ?>">
              <i class="fa-solid fa-share-from-square"></i>Sudah Diteruskan ke Provinsi <span class="badge badge-simas-emerald ms-1"><?= (int)$stage_counts['provinsi'] ?></span>
            </a>
            <a class="adm-pill-tab <?= ($stage === 'semua') ? 'active' : '' ?>" href="<?= site_url('admin/pengajuan?tahap=semua') ?>">
              Semua <span class="badge badge-simas-slate ms-1"><?= (int)$stage_counts['semua'] ?></span>
            </a>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <form method="get" action="<?= site_url('admin/pengajuan') ?>" class="row g-3 align-items-end">
      <input type="hidden" name="tahap" value="<?= e($stage) ?>">
      <div class="col-sm-6 col-md-4">
        <label class="form-label mb-1">Status Pengajuan</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">-- Semua Status --</option>
          <?php foreach ($status_map as $k => $lbl): ?>
            <option value="<?= e($k) ?>" <?= ($status === $k) ? 'selected' : '' ?>><?= e($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-6 col-md-5">
        <label class="form-label mb-1">Kategori</label>
        <select name="kategori" class="form-select form-select-sm">
          <option value="">-- Semua Kategori --</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= ($kategori === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-adm-primary btn-sm flex-fill"><i class="fa-solid fa-filter"></i>Filter</button>
        <a href="<?= site_url('admin/pengajuan') ?>" class="btn btn-adm-ghost btn-sm">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-inbox text-success"></i>Daftar Pengajuan &amp; Berkas (<?= count($items) ?>)</h2>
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
          <?php foreach ($items as $p): ?>
            <tr>
              <td data-order="<?= e($p->created_at) ?>">
                <code><?= e($p->kode_tiket) ?></code>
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
                <?php if ((float)$p->nominal_diajukan > 0): ?>
                  <div>Ajuan: <strong><?= format_rupiah($p->nominal_diajukan) ?></strong></div>
                  <?php if ((float)$p->nominal_disetujui > 0): ?><div class="text-success fw-semibold">Disetujui: <?= format_rupiah($p->nominal_disetujui) ?></div><?php endif; ?>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td class="text-nowrap">
                <span class="badge bg-secondary-subtle border"><i class="fa-solid fa-paperclip me-1"></i><?= (int)$p->total_berkas ?></span>
                <?php if (!empty($p->lpj_file_path)): ?><span class="badge bg-success text-white ms-1">LPJ OK</span><?php endif; ?>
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
