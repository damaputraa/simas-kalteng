<?php $is_super = ($current_user->role_slug === 'super_admin'); ?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $is_super ? 'Pengajuan, Berkas &amp; Pencairan Bantuan' : 'Pengajuan, Kirim Berkas &amp; LPJ Masjid Saya' ?></h1>
    <p class="adm-page-sub"><?= $is_super ? 'Tinjau seluruh pengajuan masuk, unduh berkas lampiran, tetapkan persetujuan/pencairan, dan verifikasi LPJ.' : 'Ajukan permohonan bantuan, program, atau surat rekomendasi beserta berkas dan pantau proses verifikasinya.' ?></p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/pengajuan/tambah') ?>" class="btn btn-adm-primary btn-sm <?= !empty($overdue_lpj) ? 'disabled' : '' ?>">
      <i class="fa-solid fa-file-arrow-up"></i>Buat Pengajuan Baru
    </a>
  </div>
</div>

<?php if (!empty($overdue_lpj)): ?>
  <div class="alert alert-danger small mb-4">
    <i class="fa-solid fa-triangle-exclamation me-2"></i>
    <strong>Pengajuan baru ditangguhkan sementara:</strong> Terdapat bantuan yang telah dicairkan dan melewati tenggat unggah LPJ. Buka detail pengajuan di bawah lalu unggah LPJ terlebih dahulu.
  </div>
<?php endif; ?>

<div class="adm-card mb-4">
  <div class="adm-card-body py-3">
    <form method="get" action="<?= site_url('admin/pengajuan') ?>" class="row g-3 align-items-end">
      <div class="col-sm-6 col-md-4">
        <label class="form-label mb-1">Status Pengajuan</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">-- Semua Status --</option>
          <?php foreach (array('diajukan' => 'Diajukan', 'verifikasi' => 'Verifikasi', 'disetujui' => 'Disetujui', 'dicairkan' => 'Dicairkan / Menunggu LPJ', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak') as $k => $lbl): ?>
            <option value="<?= $k ?>" <?= ($status === $k) ? 'selected' : '' ?>><?= e($lbl) ?></option>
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
    <h2 class="adm-card-title"><i class="fa-solid fa-inbox text-success"></i>Daftar Pengajuan (<?= count($items) ?>)</h2>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle adm-table mb-0 small">
      <thead>
        <tr>
          <th>Kode Tiket</th>
          <th>Judul &amp; Kategori</th>
          <th>Masjid / Wilayah</th>
          <th>Nominal</th>
          <th>Berkas</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada data pengajuan.</td></tr>
        <?php else: ?>
          <?php foreach ($items as $p): ?>
            <tr>
              <td>
                <code class="fw-bold text-dark"><?= e($p->kode_tiket) ?></code>
                <div class="text-muted" style="font-size:0.72rem;"><?= e(format_tanggal_indo($p->created_at)) ?></div>
              </td>
              <td>
                <div class="fw-bold text-dark"><?= e($p->judul) ?></div>
                <span class="badge bg-light text-dark border mt-1"><?= e($p->kategori) ?></span>
              </td>
              <td>
                <div class="fw-semibold"><?= e($p->nama_masjid) ?></div>
                <div class="text-muted" style="font-size:0.74rem;"><?= e($p->kabupaten_nama ?: '-') ?></div>
              </td>
              <td>
                <?php if ((float)$p->nominal_diajukan > 0): ?>
                  <div>Ajuan: <?= format_rupiah($p->nominal_diajukan) ?></div>
                  <?php if ((float)$p->nominal_disetujui > 0): ?><div class="text-success fw-semibold">Disetujui: <?= format_rupiah($p->nominal_disetujui) ?></div><?php endif; ?>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge bg-secondary-subtle text-dark border"><i class="fa-solid fa-paperclip me-1"></i><?= (int)$p->total_berkas ?></span>
                <?php if (!empty($p->lpj_file_path)): ?><span class="badge bg-success ms-1">LPJ OK</span><?php endif; ?>
              </td>
              <td><?= badge_pengajuan($p->status) ?></td>
              <td class="text-end">
                <a href="<?= site_url('admin/pengajuan/tinjau/' . (int)$p->id) ?>" class="btn btn-adm-primary btn-sm">
                  <i class="fa-solid fa-folder-open me-1"></i><?= $is_super ? 'Tinjau / Proses' : 'Detail / LPJ' ?>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
