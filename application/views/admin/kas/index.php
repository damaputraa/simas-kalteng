<?php
$is_super   = is_prov_admin($current_user->role_slug);
$is_kab     = ($current_user->role_slug === 'admin_kabkota');
$is_monitor = ($is_super || $is_kab);
$can_manage = ($current_user->role_slug === 'admin_masjid');
?>
<div class="adm-page-head">
  <div>
    <?php if ($is_monitor): ?>
      <div class="mb-2">
        <a href="<?= site_url('admin/kas') ?>" class="small fw-semibold text-decoration-none">&larr; <?= $is_kab ? ('Semua Buku Kas Wilayah ' . e($current_user->kabupaten_nama)) : 'Semua Buku Kas Masjid &amp; Mushalla' ?></a>
      </div>
    <?php endif; ?>
    <h1 class="adm-page-title">Buku Kas — <?= e($masjid ? $masjid->nama : 'Masjid Saya') ?></h1>
    <p class="adm-page-sub">
      <?php if ($masjid): ?>
        <span class="badge <?= ($masjid->jenis === 'Masjid') ? 'badge-simas-emerald' : 'badge-simas-gold' ?> me-1"><?= e($masjid->jenis) ?></span>
        <code><?= e($masjid->kode_registrasi) ?></code> &bull; Kec. <?= e($masjid->kecamatan_nama) ?>, <?= e($masjid->kabupaten_nama) ?>
      <?php else: ?>
        <?= e(ui_text('kas_masjid_sub', 'Pencatatan pemasukan & pengeluaran kas masjid yang transparan dan siap ekspor ke Excel')) ?>
      <?php endif; ?>
    </p>
  </div>
  <div class="adm-page-actions align-items-center">
    <?php if ($is_monitor && !empty($masjids)): ?>
      <div class="adm-filter-bar" style="width:230px; max-width:100%;">
        <select class="form-select form-select-sm adm-select-search" data-search-placeholder="Pindah masjid/mushalla..." onchange="if(this.value) location.href='<?= site_url('admin/kas?rumah_ibadah_id=') ?>'+this.value;" aria-label="Pindah ke Buku Kas Masjid Lain">
          <?php foreach ($masjids as $m): ?>
            <option value="<?= (int)$m->id ?>" <?= ((int)$filters['rumah_ibadah_id'] === (int)$m->id) ? 'selected' : '' ?>>[<?= e($m->jenis) ?>] <?= e($m->nama) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php endif; ?>
    <?php if ($masjid): ?>
      <a href="<?= site_url('admin/rumah-ibadah/detail/' . (int)$masjid->id) ?>" class="btn btn-adm-ghost btn-sm" style="height:36px;">
        <i class="fa-solid fa-mosque"></i>Profil
      </a>
    <?php endif; ?>
    <?php if (feature_enabled('kas_export_excel', $current_user->role_slug)): ?>
      <a href="<?= site_url('admin/kas/export-excel') . ($filters['rumah_ibadah_id'] ? '?rumah_ibadah_id=' . (int)$filters['rumah_ibadah_id'] : '') ?>" class="btn btn-adm-ghost btn-sm" style="height:36px;">
        <i class="fa-solid fa-file-excel text-success"></i>Export Excel (.xlsx)
      </a>
    <?php endif; ?>
  </div>
</div>

<!-- 3 Kolom Ringkasan Warna Soft dengan Ornamen Vektor -->
<?php
  $r_ki  = $current_user->role_slug;
  $cki_m = card_enabled('card_kas_stat_masuk', $r_ki);
  $cki_k = card_enabled('card_kas_stat_keluar', $r_ki);
  $cki_s = card_enabled('card_kas_stat_saldo', $r_ki);
  $cki_f = $can_manage && card_enabled('card_kas_form', $r_ki);
  $cki_t = card_enabled('card_kas_tabel', $r_ki);
?>
<?php if ($cki_m || $cki_k || $cki_s): ?>
<div class="row g-3 mb-4">
  <?php if ($cki_m): ?>
  <div class="col-md">
    <div class="adm-stat-card adm-stat-soft soft-emerald">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="12 74 36 50 54 64 86 24"/><polyline points="64 24 86 24 86 46"/><line x1="12" y1="88" x2="88" y2="88" stroke-width="4"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Pemasukan</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-arrow-trend-up"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.5rem;"><?= format_rupiah($summary['total_masuk']) ?></div>
      <div class="adm-stat-foot">Akumulasi infak, donasi &amp; penerimaan kas</div>
    </div>
  </div>
  <?php endif; ?>
  <?php if ($cki_k): ?>
  <div class="col-md">
    <div class="adm-stat-card adm-stat-soft soft-rose">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="12 26 36 50 54 36 86 76"/><polyline points="64 76 86 76 86 54"/><line x1="12" y1="88" x2="88" y2="88" stroke-width="4"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Pengeluaran</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-arrow-trend-down"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.5rem;"><?= format_rupiah($summary['total_keluar']) ?></div>
      <div class="adm-stat-foot">Akumulasi operasional, utilitas &amp; kegiatan</div>
    </div>
  </div>
  <?php endif; ?>
  <?php if ($cki_s): ?>
  <div class="col-md">
    <div class="adm-stat-card adm-stat-soft soft-ocean">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><rect x="12" y="28" width="76" height="54" rx="10" opacity="0.55"/><rect x="18" y="18" width="58" height="14" rx="6" opacity="0.35"/><rect x="60" y="46" width="28" height="18" rx="6"/><circle cx="70" cy="55" r="4" fill="#ffffff"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Saldo Kas Tercatat</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-wallet"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.5rem;"><?= format_rupiah($summary['saldo']) ?></div>
      <div class="adm-stat-foot">Total <?= format_angka($summary['total_transaksi']) ?> transaksi tercatat</div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($cki_f || $cki_t): ?>
<div class="row g-4">
  <?php if ($cki_f): ?>
    <div class="<?= $cki_t ? 'col-lg-4' : 'col-12' ?>">
      <div class="adm-card sticky-lg-top" style="top:84px;">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-circle-plus text-success"></i>Catat Transaksi Kas</h2>
        </div>
        <div class="adm-card-body">
          <form action="<?= site_url('admin/kas/simpan') ?>" method="post" enctype="multipart/form-data" class="d-grid gap-3">
            <?= csrf_field() ?>
            <div class="row g-2">
              <div class="col-6">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
              </div>
              <div class="col-6">
                <label class="form-label">Jenis</label>
                <select name="jenis" class="form-select form-select-sm">
                  <option value="pemasukan">Pemasukan (+)</option>
                  <option value="pengeluaran">Pengeluaran (-)</option>
                </select>
              </div>
            </div>
            <div>
              <label class="form-label">Kategori</label>
              <input type="text" name="kategori" list="kasKatList" class="form-control form-control-sm" placeholder="Contoh: Infak Shalat Jumat / Honor Marbot" required>
              <datalist id="kasKatList">
                <?php foreach (array_merge($kat_masuk, $kat_keluar) as $kt): ?><option value="<?= e($kt) ?>"><?php endforeach; ?>
              </datalist>
            </div>
            <div>
              <label class="form-label">Nominal (Rp)</label>
              <input type="number" name="nominal" class="form-control form-control-sm" min="100" step="100" required>
            </div>
            <div>
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" rows="2" class="form-control form-control-sm" placeholder="Uraian singkat transaksi..."></textarea>
            </div>
            <div>
              <label class="form-label">Bukti Nota / Kwitansi (Opsional)</label>
              <input type="file" name="bukti" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf">
            </div>
            <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-floppy-disk"></i>Simpan Transaksi</button>
          </form>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($cki_t): ?>
  <div class="<?= $cki_f ? 'col-lg-8' : 'col-12' ?>">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-receipt text-success"></i>Riwayat Transaksi Kas (<?= count($items) ?>)</h2>
        <?php if (!$can_manage): ?>
          <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle"><i class="fa-solid fa-eye me-1"></i>Mode Lihat Saja (<?= $is_kab ? 'PD DMI Kab/Kota' : 'Admin Prov.' ?>)</span>
        <?php endif; ?>
      </div>
      <div class="adm-card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Ketik kategori, keterangan, atau tanggal..." data-dt-empty="Belum ada catatan transaksi kas pada unit ini.">
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>Kategori &amp; Keterangan</th>
                <th>Jenis</th>
                <th class="text-end">Nominal</th>
                <?php if ($can_manage): ?><th class="text-end" data-no-sort="true">Aksi</th><?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $k): ?>
                <tr>
                  <td class="text-nowrap" data-order="<?= e($k->tanggal) ?>"><?= e(format_tanggal_indo($k->tanggal)) ?></td>
                  <td>
                    <div class="fw-semibold text-dark"><?= e($k->kategori) ?></div>
                    <div class="text-muted" style="font-size:0.76rem;"><?= e($k->keterangan ?: '-') ?></div>
                  </td>
                  <td><?= ($k->jenis === 'pemasukan') ? '<span class="badge bg-success-subtle text-success">Masuk</span>' : '<span class="badge bg-danger-subtle text-danger">Keluar</span>' ?></td>
                  <td class="text-end text-nowrap tabular-nums fw-bold <?= ($k->jenis === 'pemasukan') ? 'text-success' : 'text-danger' ?>" data-order="<?= (float)$k->nominal ?>"><?= format_rupiah($k->nominal) ?></td>
                  <?php if ($can_manage): ?>
                    <td class="text-end">
                      <form action="<?= site_url('admin/kas/hapus/' . (int)$k->id) ?>" method="post" class="d-inline" data-confirm="Hapus transaksi kas ini?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                      </form>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>
