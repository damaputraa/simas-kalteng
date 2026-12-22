<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Rekap Pengajuan Wilayah (Mode Agregat)</h1>
    <p class="adm-page-sub">Ringkasan jumlah pengajuan masuk vs tersalurkan di <strong class="text-dark"><?= e($current_user->kabupaten_nama) ?></strong> tanpa membuka data sensitif / dokumen detail masjid</p>
  </div>
</div>

<div class="alert alert-info small mb-4">
  <i class="fa-solid fa-lock me-2"></i>
  Sesuai kebijakan keamanan data PW DMI Prov Kalteng, akun <strong>PD DMI Kabupaten/Kota</strong> hanya menampilkan angka statistik agregat pengajuan. Detail proposal, RAB, nomor rekening, dan berkas lampiran hanya dapat dilihat oleh Admin Masjid pemilik dan Super Admin PW DMI Prov Kalteng.
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-4 col-xl-2">
    <div class="adm-stat-card">
      <div class="adm-stat-label">Total Masuk</div>
      <div class="adm-stat-value" data-countup="<?= (int)$agg['total'] ?>"><?= format_angka($agg['total']) ?></div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="adm-stat-card">
      <div class="adm-stat-label">Diajukan</div>
      <div class="adm-stat-value" style="color:var(--adm-info);" data-countup="<?= (int)$agg['by_status']['diajukan'] ?>"><?= format_angka($agg['by_status']['diajukan']) ?></div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="adm-stat-card">
      <div class="adm-stat-label">Verifikasi</div>
      <div class="adm-stat-value" style="color:var(--adm-warning);" data-countup="<?= (int)$agg['by_status']['verifikasi'] ?>"><?= format_angka($agg['by_status']['verifikasi']) ?></div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="adm-stat-card">
      <div class="adm-stat-label">Disetujui</div>
      <div class="adm-stat-value" style="color:#1d4ed8;" data-countup="<?= (int)$agg['by_status']['disetujui'] ?>"><?= format_angka($agg['by_status']['disetujui']) ?></div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="adm-stat-card">
      <div class="adm-stat-label">Dicairkan</div>
      <div class="adm-stat-value" style="color:var(--adm-brand);" data-countup="<?= (int)$agg['by_status']['dicairkan'] ?>"><?= format_angka($agg['by_status']['dicairkan']) ?></div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="adm-stat-card">
      <div class="adm-stat-label">Selesai</div>
      <div class="adm-stat-value" style="color:var(--adm-success);" data-countup="<?= (int)$agg['by_status']['selesai'] ?>"><?= format_angka($agg['by_status']['selesai']) ?></div>
    </div>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-chart-pie text-success"></i>Distribusi Pengajuan per Kategori</h2>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle adm-table mb-0 small">
      <thead>
        <tr>
          <th>Kategori Pengajuan</th>
          <th class="text-end">Total Masuk</th>
          <th class="text-end">Disetujui / Tersalurkan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($agg['by_kategori'])): ?>
          <tr><td colspan="3" class="text-center py-5 text-muted">Belum ada pengajuan dari wilayah <?= e($current_user->kabupaten_nama) ?>.</td></tr>
        <?php else: ?>
          <?php foreach ($agg['by_kategori'] as $bk): ?>
            <tr>
              <td class="fw-semibold text-dark"><?= e($bk->kategori) ?></td>
              <td class="text-end tabular-nums"><?= format_angka($bk->total) ?></td>
              <td class="text-end tabular-nums fw-bold" style="color:var(--adm-success);"><?= format_angka($bk->disetujui) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
