<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Audit Log &amp; Kesiapan Produksi</h1>
    <p class="adm-page-sub">Pantau status keamanan lingkungan hosting serta kronologi aktivitas sistem (200 terbaru).</p>
  </div>
</div>

<!-- Hosting Production Readiness Checklist -->
<?php if (!empty($checks)): ?>
  <div class="card mb-4">
    <div class="card-header">
      <h2 class="adm-card-title"><i class="fa-solid fa-server" style="color:var(--adm-brand);"></i>Status Sistem &amp; Kesiapan Hosting</h2>
      <span class="badge badge-simas-slate">PHP <?= e(PHP_VERSION) ?></span>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <?php foreach ($checks as $ck): ?>
          <div class="col-md-6 col-xl-4">
            <div class="d-flex align-items-start gap-2 p-3 rounded-3 border h-100" style="background:<?= $ck['ok'] ? '#f2fbf7' : '#fffbeb' ?>; border-color:<?= $ck['ok'] ? '#bfe7d6' : '#fde68a' ?> !important;">
              <i class="fa-solid <?= $ck['ok'] ? 'fa-circle-check text-success' : 'fa-triangle-exclamation text-warning' ?> mt-1"></i>
              <div class="small min-w-0">
                <div class="fw-bold text-dark"><?= e($ck['label']) ?></div>
                <div class="text-muted text-break" style="font-size:0.77rem;"><?= e($ck['detail']) ?></div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h2 class="adm-card-title"><i class="fa-solid fa-shield-halved text-success"></i>Catatan Aktivitas Keamanan (<?= count($items) ?>)</h2>
    <input type="search" class="form-control form-control-sm adm-data-search" style="max-width:260px;" placeholder="Filter username, aksi, IP..." data-table-filter="#tblAudit">
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table id="tblAudit" class="table table-hover align-middle small mb-0">
        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Detail</th><th>Alamat IP</th></tr></thead>
        <tbody>
          <?php if (empty($items)): ?>
            <tr><td colspan="5" class="text-center text-muted py-5">Belum ada catatan audit.</td></tr>
          <?php else: ?>
            <?php foreach ($items as $it):
              $cls = 'bg-light text-dark border';
              if (strpos($it->aksi, 'gagal') !== FALSE || strpos($it->aksi, 'terkunci') !== FALSE || strpos($it->aksi, 'hapus') !== FALSE) {
                  $cls = 'bg-danger-subtle text-danger';
              } elseif (strpos($it->aksi, 'berhasil') !== FALSE || strpos($it->aksi, 'setujui') !== FALSE) {
                  $cls = 'bg-success-subtle text-success';
              }
            ?>
              <tr>
                <td class="text-muted text-nowrap"><?= e(format_tanggal_indo($it->created_at, TRUE)) ?></td>
                <td class="fw-semibold text-dark"><?= e($it->username ?: 'Anonim') ?></td>
                <td><span class="badge <?= $cls ?>"><?= e($it->aksi) ?></span></td>
                <td class="text-secondary"><?= e($it->detail ?: '-') ?></td>
                <td class="font-monospace text-muted"><?= e($it->ip ?: '-') ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
