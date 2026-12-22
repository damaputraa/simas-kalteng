<?php $is_super = ($current_user->role_slug === 'super_admin'); ?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Buku Kas Digital Masjid</h1>
    <p class="adm-page-sub">Pencatatan pemasukan &amp; pengeluaran kas masjid yang transparan dan siap ekspor ke Excel</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/kas/export-excel') . ($filters['rumah_ibadah_id'] ? '?rumah_ibadah_id=' . (int)$filters['rumah_ibadah_id'] : '') ?>" class="btn btn-adm-ghost btn-sm">
      <i class="fa-solid fa-file-excel text-success"></i>Export Buku Kas (.xlsx)
    </a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="adm-stat-card">
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Pemasukan</span>
        <span class="adm-stat-icon emerald"><i class="fa-solid fa-arrow-trend-up"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.5rem;color:var(--adm-success);"><?= format_rupiah($summary['total_masuk']) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="adm-stat-card">
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Pengeluaran</span>
        <span class="adm-stat-icon rose"><i class="fa-solid fa-arrow-trend-down"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.5rem;color:var(--adm-danger);"><?= format_rupiah($summary['total_keluar']) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="adm-stat-card">
      <div class="adm-stat-top">
        <span class="adm-stat-label">Saldo Kas Tercatat</span>
        <span class="adm-stat-icon teal"><i class="fa-solid fa-wallet"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.5rem;color:var(--adm-brand);"><?= format_rupiah($summary['saldo']) ?></div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="adm-card sticky-lg-top" style="top:84px;">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-circle-plus text-success"></i>Catat Transaksi Kas</h2>
      </div>
      <div class="adm-card-body">
      <form action="<?= site_url('admin/kas/simpan') ?>" method="post" enctype="multipart/form-data" class="d-grid gap-3">
        <?= csrf_field() ?>
        <?php if ($is_super): ?>
          <div>
            <label class="form-label small fw-semibold">Masjid / Mushalla</label>
            <select name="rumah_ibadah_id" class="form-select form-select-sm" required>
              <option value="">-- Pilih Masjid --</option>
              <?php foreach ($masjids as $m): ?><option value="<?= (int)$m->id ?>"><?= e($m->nama) ?></option><?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>
        <div class="row g-2">
          <div class="col-6">
            <label class="form-label small fw-semibold">Tanggal</label>
            <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="col-6">
            <label class="form-label small fw-semibold">Jenis</label>
            <select name="jenis" class="form-select form-select-sm">
              <option value="pemasukan">Pemasukan (+)</option>
              <option value="pengeluaran">Pengeluaran (-)</option>
            </select>
          </div>
        </div>
        <div>
          <label class="form-label small fw-semibold">Kategori</label>
          <input type="text" name="kategori" list="kasKatList" class="form-control form-control-sm" placeholder="Contoh: Infak Shalat Jumat / Honor Marbot" required>
          <datalist id="kasKatList">
            <?php foreach (array_merge($kat_masuk, $kat_keluar) as $kt): ?><option value="<?= e($kt) ?>"><?php endforeach; ?>
          </datalist>
        </div>
        <div>
          <label class="form-label small fw-semibold">Nominal (Rp)</label>
          <input type="number" name="nominal" class="form-control form-control-sm" min="100" step="100" required>
        </div>
        <div>
          <label class="form-label small fw-semibold">Keterangan</label>
          <textarea name="keterangan" rows="2" class="form-control form-control-sm" placeholder="Uraian singkat transaksi..."></textarea>
        </div>
        <div>
          <label class="form-label small fw-semibold">Bukti Nota / Kwitansi (Opsional)</label>
          <input type="file" name="bukti" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf">
        </div>
        <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-floppy-disk"></i>Simpan Transaksi</button>
      </form>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="adm-card">
      <div class="adm-card-head"><h2 class="adm-card-title">Riwayat Transaksi Kas (<?= count($items) ?>)</h2></div>
      <div class="table-responsive">
        <table class="table table-hover align-middle adm-table mb-0 small">
          <thead><tr><th>Tanggal</th><?php if ($is_super): ?><th>Masjid</th><?php endif; ?><th>Kategori &amp; Keterangan</th><th>Jenis</th><th class="text-end">Nominal</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            <?php if (empty($items)): ?>
              <tr><td colspan="<?= $is_super ? 6 : 5 ?>" class="text-center py-4 text-muted">Belum ada catatan transaksi kas.</td></tr>
            <?php else: ?>
              <?php foreach ($items as $k): ?>
                <tr>
                  <td class="text-nowrap"><?= e(format_tanggal_indo($k->tanggal)) ?></td>
                  <?php if ($is_super): ?><td class="fw-semibold"><?= e($k->masjid_nama) ?></td><?php endif; ?>
                  <td><div class="fw-semibold"><?= e($k->kategori) ?></div><div class="text-muted" style="font-size:0.75rem;"><?= e($k->keterangan ?: '-') ?></div></td>
                  <td><?= ($k->jenis === 'pemasukan') ? '<span class="badge bg-success-subtle text-success">Masuk</span>' : '<span class="badge bg-danger-subtle text-danger">Keluar</span>' ?></td>
                  <td class="text-end text-nowrap tabular-nums fw-bold <?= ($k->jenis === 'pemasukan') ? 'text-success' : 'text-danger' ?>"><?= format_rupiah($k->nominal) ?></td>
                  <td class="text-end">
                    <form action="<?= site_url('admin/kas/hapus/' . (int)$k->id) ?>" method="post" class="d-inline" data-confirm="Hapus transaksi kas ini?">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
