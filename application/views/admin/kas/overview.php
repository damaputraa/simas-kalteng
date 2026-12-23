<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kas Keuangan per Masjid &amp; Mushalla</h1>
    <p class="adm-page-sub">Pilih Masjid atau Mushalla di bawah untuk mengelola buku kas, mencatat pemasukan/pengeluaran, dan mengekspor laporan masing-masing.</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/kas/export-excel') ?>" class="btn btn-adm-ghost btn-sm">
      <i class="fa-solid fa-file-excel text-success"></i>Export Rekap Semua (.xlsx)
    </a>
  </div>
</div>

<!-- Ringkasan Global -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="adm-stat-card">
      <div class="adm-stat-top">
        <span class="adm-stat-label">Unit Masjid &amp; Mushalla</span>
        <span class="adm-stat-icon slate"><i class="fa-solid fa-mosque"></i></span>
      </div>
      <div class="adm-stat-value" data-countup="<?= count($rows) ?>"><?= format_angka(count($rows)) ?></div>
      <div class="adm-stat-foot">Total <?= format_angka($global_summary['total_transaksi']) ?> transaksi tercatat</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="adm-stat-card">
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Pemasukan</span>
        <span class="adm-stat-icon emerald"><i class="fa-solid fa-arrow-trend-up"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.38rem;color:var(--adm-success);"><?= format_rupiah($global_summary['total_masuk']) ?></div>
      <div class="adm-stat-foot">Akumulasi seluruh buku kas</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="adm-stat-card">
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Pengeluaran</span>
        <span class="adm-stat-icon rose"><i class="fa-solid fa-arrow-trend-down"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.38rem;color:var(--adm-danger);"><?= format_rupiah($global_summary['total_keluar']) ?></div>
      <div class="adm-stat-foot">Akumulasi seluruh buku kas</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="adm-stat-card">
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Saldo Kas</span>
        <span class="adm-stat-icon teal"><i class="fa-solid fa-wallet"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.38rem;color:var(--adm-brand);"><?= format_rupiah($global_summary['saldo']) ?></div>
      <div class="adm-stat-foot">Saldo gabungan aktif</div>
    </div>
  </div>
</div>

<!-- Daftar Buku Kas Masing-Masing Masjid & Mushalla -->
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-book-open text-success"></i>Buku Kas Masing-Masing Masjid &amp; Mushalla</h2>
    <div class="adm-pill-tabs">
      <a class="adm-pill-tab <?= ($jenis_filter === '') ? 'active' : '' ?>" href="<?= site_url('admin/kas') ?>">Semua</a>
      <a class="adm-pill-tab <?= ($jenis_filter === 'Masjid') ? 'active' : '' ?>" href="<?= site_url('admin/kas?jenis=Masjid') ?>">Masjid</a>
      <a class="adm-pill-tab <?= ($jenis_filter === 'Mushalla') ? 'active' : '' ?>" href="<?= site_url('admin/kas?jenis=Mushalla') ?>">Mushalla</a>
    </div>
  </div>
  <div class="adm-card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Cari masjid/mushalla, kode, wilayah...">
        <thead>
          <tr>
            <th>Masjid / Mushalla</th>
            <th>Jenis</th>
            <th>Wilayah</th>
            <th class="text-end">Pemasukan</th>
            <th class="text-end">Pengeluaran</th>
            <th class="text-end">Saldo Kas</th>
            <th class="text-center">Transaksi</th>
            <th class="text-end" data-no-sort="true">Buku Kas</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <img src="<?= e(foto_url($r->foto_utama)) ?>" alt="" class="rounded-2 border flex-shrink-0" style="width:44px;height:34px;object-fit:cover;">
                  <div class="min-w-0">
                    <div class="fw-bold text-dark"><?= e($r->nama) ?></div>
                    <div class="font-monospace text-muted" style="font-size:0.74rem;"><?= e($r->kode_registrasi) ?></div>
                  </div>
                </div>
              </td>
              <td>
                <span class="badge <?= ($r->jenis === 'Masjid') ? 'badge-simas-emerald' : 'badge-simas-gold' ?>"><?= e($r->jenis) ?></span>
              </td>
              <td>
                <div class="fw-semibold text-dark"><?= e($r->kabupaten_nama) ?></div>
                <div class="text-muted" style="font-size:0.75rem;">Kec. <?= e($r->kecamatan_nama) ?></div>
              </td>
              <td class="text-end text-nowrap tabular-nums text-success fw-semibold"><?= format_rupiah($r->total_masuk) ?></td>
              <td class="text-end text-nowrap tabular-nums text-danger fw-semibold"><?= format_rupiah($r->total_keluar) ?></td>
              <td class="text-end text-nowrap tabular-nums fw-bold" style="color:var(--adm-brand);"><?= format_rupiah($r->saldo) ?></td>
              <td class="text-center">
                <span class="badge badge-simas-slate"><?= (int)$r->total_transaksi ?></span>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= site_url('admin/kas?rumah_ibadah_id=' . (int)$r->id) ?>" class="btn btn-adm-primary btn-sm">
                  <i class="fa-solid fa-wallet"></i>Kelola Kas
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
