<?php $is_super = ($current_user->role_slug === 'super_admin'); ?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Detail Pengajuan <code><?= e($item->kode_tiket) ?></code></h1>
    <p class="adm-page-sub"><?= e($item->judul) ?></p>
  </div>
  <div class="adm-page-actions">
    <?= badge_pengajuan($item->status) ?>
    <a href="<?= site_url('admin/pengajuan') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<div class="row g-4">
  <!-- Left: Detail, Berkas & LPJ -->
  <div class="col-lg-7">
    <div class="adm-card mb-4">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-file-lines text-success"></i>Informasi Pengajuan</h2>
      </div>
      <div class="adm-card-body">
      <div class="table-responsive">
      <table class="table table-sm table-borderless small mb-0">
        <tr class="border-bottom"><th class="text-muted py-2" style="width:34%;">Kode Tiket</th><td class="py-2"><code><?= e($item->kode_tiket) ?></code></td></tr>
        <tr class="border-bottom"><th class="text-muted py-2">Kategori</th><td class="py-2"><span class="badge badge-simas-slate"><?= e($item->kategori) ?></span></td></tr>
        <tr class="border-bottom"><th class="text-muted py-2">Masjid / Mushalla</th><td class="py-2 fw-bold text-dark"><?= e($item->nama_masjid) ?> (<?= e($item->jenis_rumah_ibadah) ?>)</td></tr>
        <tr class="border-bottom"><th class="text-muted py-2">Wilayah &amp; Alamat</th><td class="py-2"><?= e($item->alamat ?: '-') ?><?= $item->kabupaten_nama ? ' &mdash; ' . e($item->kabupaten_nama) : '' ?></td></tr>
        <tr class="border-bottom"><th class="text-muted py-2">Pemohon</th><td class="py-2"><?= e($item->pemohon_nama) ?> &bull; HP: <?= e($item->pemohon_hp) ?><?= $item->pemohon_email ? ' &bull; ' . e($item->pemohon_email) : '' ?></td></tr>
        <tr class="border-bottom"><th class="text-muted py-2">Nominal Diajukan</th><td class="py-2 fw-semibold text-dark"><?= format_rupiah($item->nominal_diajukan) ?></td></tr>
        <tr class="border-bottom"><th class="text-muted py-2">Nominal Disetujui</th><td class="py-2 fw-bold text-success"><?= format_rupiah($item->nominal_disetujui) ?></td></tr>
        <tr class="border-bottom"><th class="text-muted py-2">Tanggal Diajukan</th><td class="py-2"><?= e(format_tanggal_indo($item->created_at, TRUE)) ?></td></tr>
        <tr><th class="text-muted py-2">Uraian Pengajuan</th><td class="py-2"><?= nl2br(e($item->uraian)) ?></td></tr>
      </table>
      </div>

      <?php if ($sensitif && !empty($sensitif->nomor_rekening)): ?>
        <div class="mt-3 p-3 rounded-3 border bg-light small">
          <div class="fw-bold text-success mb-1"><i class="fa-solid fa-building-columns me-1"></i>Data Rekening Resmi Masjid (Terlindungi)</div>
          <div>Bank: <strong><?= e($sensitif->nama_bank) ?></strong> &bull; No. Rekening: <code><?= e($sensitif->nomor_rekening) ?></code></div>
          <div>Atas Nama: <strong><?= e($sensitif->atas_nama_rekening) ?></strong></div>
        </div>
      <?php endif; ?>
      </div>
    </div>

    <!-- Daftar Berkas Lampiran (RBAC Protected Download!) -->
    <div class="adm-card mb-4">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-paperclip text-success"></i>Berkas Lampiran (<?= count($item->berkas) ?>)</h2>
      </div>
      <div class="adm-card-body">
      <?php if (empty($item->berkas)): ?>
        <p class="small text-muted mb-0">Tidak ada berkas lampiran yang diunggah pada pengajuan ini.</p>
      <?php else: ?>
        <div class="d-grid gap-2">
          <?php foreach ($item->berkas as $b): ?>
            <div class="p-2 px-3 rounded-3 border bg-light d-flex flex-wrap justify-content-between align-items-center gap-2 small">
              <div class="text-truncate min-w-0 flex-grow-1">
                <i class="fa-regular fa-file-lines text-success me-2"></i>
                <strong class="text-dark"><?= e($b->nama_berkas) ?></strong>
                <span class="text-muted ms-1">(<?= number_format($b->ukuran_bytes / 1024, 1) ?> KB)</span>
              </div>
              <a href="<?= site_url('admin/pengajuan/berkas/' . (int)$b->id) ?>" class="btn btn-outline-success btn-sm flex-shrink-0">
                <i class="fa-solid fa-download"></i>Unduh
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($item->bukti_transfer_path)): ?>
        <div class="mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small">
          <div><i class="fa-solid fa-receipt text-success me-2"></i><strong>Bukti Transfer / Pencairan</strong> <?= $item->tanggal_cair ? '(' . e(format_tanggal_indo($item->tanggal_cair)) . ')' : '' ?></div>
          <a href="<?= site_url('admin/pengajuan/file/' . (int)$item->id . '/bukti') ?>" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-download"></i>Unduh Bukti</a>
        </div>
      <?php endif; ?>
      </div>
    </div>

    <!-- Bagian Unggah & Status LPJ -->
    <div class="adm-card">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-file-circle-check" style="color:var(--adm-warning);"></i>Laporan Pertanggungjawaban (LPJ)</h2>
      </div>
      <div class="adm-card-body">
      <?php if (!empty($item->tenggat_lpj)): ?>
        <div class="small text-muted mb-2">Tenggat Pengumpulan LPJ: <strong><?= e(format_tanggal_indo($item->tenggat_lpj)) ?></strong></div>
      <?php endif; ?>

      <?php if (!empty($item->lpj_file_path)): ?>
        <div class="alert alert-success small d-flex justify-content-between align-items-center gap-2">
          <div>
            <strong>LPJ sudah diunggah</strong> (<?= e(format_tanggal_indo($item->lpj_submitted_at, TRUE)) ?>)
            <?php if (!empty($item->lpj_catatan)): ?><div class="mt-1"><?= e($item->lpj_catatan) ?></div><?php endif; ?>
          </div>
          <a href="<?= site_url('admin/pengajuan/file/' . (int)$item->id . '/lpj') ?>" class="btn btn-success btn-sm flex-shrink-0"><i class="fa-solid fa-download me-1"></i>Unduh LPJ</a>
        </div>
      <?php endif; ?>

      <?php if (in_array($item->status, array('dicairkan', 'disetujui'), TRUE)): ?>
        <form action="<?= site_url('admin/pengajuan/lpj/' . (int)$item->id) ?>" method="post" enctype="multipart/form-data" class="row g-2 mt-2">
          <?= csrf_field() ?>
          <div class="col-12">
            <label class="form-label small fw-semibold">Unggah Berkas LPJ (Nota / Kwitansi / Foto Hasil — PDF/DOCX/JPG)</label>
            <input type="file" name="file_lpj" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" required>
          </div>
          <div class="col-12">
            <textarea name="lpj_catatan" rows="2" class="form-control form-control-sm" placeholder="Ringkasan realisasi penggunaan dana / kegiatan..."></textarea>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-upload me-1"></i>Unggah LPJ</button>
          </div>
        </form>
      <?php else: ?>
        <p class="small text-muted mb-0">Unggah LPJ tersedia setelah pengajuan berstatus <strong>Disetujui / Dicairkan</strong>.</p>
      <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Right: Panel Keputusan Super Admin PW DMI Prov Kalteng -->
  <div class="col-lg-5">
    <div class="adm-card sticky-lg-top" style="top:84px;">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-gavel text-success"></i>Status &amp; Tindak Lanjut PW DMI</h2>
      </div>
      <div class="adm-card-body">
      <?php if (!empty($item->catatan_admin)): ?>
        <div class="alert alert-light border small mb-3">
          <div class="fw-bold mb-1">Catatan Terakhir PW DMI Prov Kalteng:</div>
          <div><?= nl2br(e($item->catatan_admin)) ?></div>
          <?php if ($item->handler_nama): ?><div class="text-muted mt-1" style="font-size:0.74rem;">Diproses oleh <?= e($item->handler_nama) ?> &bull; <?= e(format_tanggal_indo($item->handled_at, TRUE)) ?></div><?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($is_super): ?>
        <form action="<?= site_url('admin/pengajuan/proses/' . (int)$item->id) ?>" method="post" enctype="multipart/form-data" class="d-grid gap-3">
          <?= csrf_field() ?>
          <div>
            <label class="form-label small fw-semibold">Ubah Status Pengajuan</label>
            <select name="status" class="form-select form-select-sm" required>
              <?php foreach (array('diajukan' => 'Diajukan', 'verifikasi' => 'Verifikasi Administrasi & Survei', 'disetujui' => 'Disetujui PW DMI', 'dicairkan' => 'Dicairkan (Menunggu LPJ)', 'selesai' => 'Selesai (LPJ Terverifikasi)', 'ditolak' => 'Ditolak') as $st_k => $st_v): ?>
                <option value="<?= $st_k ?>" <?= ($item->status === $st_k) ? 'selected' : '' ?>><?= e($st_v) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="form-label small fw-semibold">Nominal Disetujui (Rp)</label>
            <input type="number" name="nominal_disetujui" class="form-control form-control-sm" min="0" step="1000" value="<?= (float)$item->nominal_disetujui ?>">
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-semibold">Tanggal Pencairan</label>
              <input type="date" name="tanggal_cair" class="form-control form-control-sm" value="<?= e($item->tanggal_cair) ?>">
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">Tenggat LPJ</label>
              <input type="date" name="tenggat_lpj" class="form-control form-control-sm" value="<?= e($item->tenggat_lpj) ?>">
            </div>
          </div>
          <div>
            <label class="form-label small fw-semibold">Unggah Bukti Transfer / SK Persetujuan (Opsional)</label>
            <input type="file" name="bukti_transfer" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
          </div>
          <div>
            <label class="form-label small fw-semibold">Catatan / Keputusan untuk Admin Masjid</label>
            <textarea name="catatan_admin" rows="4" class="form-control form-control-sm" placeholder="Tuliskan hasil verifikasi, instruksi perbaikan, atau keterangan pencairan..."><?= e($item->catatan_admin) ?></textarea>
          </div>
          <button type="submit" class="btn btn-adm-primary btn-sm py-2"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Keputusan</button>
        </form>
      <?php else: ?>
        <div class="small text-muted">
          Status verifikasi dan pencairan hanya dapat diperbarui oleh <strong>Super Admin PW DMI Prov Kalteng</strong>. Anda akan melihat pembaruan catatan secara langsung di halaman ini.
        </div>
      <?php endif; ?>
      </div>
    </div>
  </div>
</div>
