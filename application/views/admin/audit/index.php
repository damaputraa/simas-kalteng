<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Audit Log &amp; Kesiapan Produksi</h1>
    <p class="small text-muted mb-0">Pantau status keamanan lingkungan hosting serta kronologi aktivitas sistem (200 terbaru).</p>
  </div>
</div>

<!-- Hosting Production Readiness Checklist -->
<?php if (!empty($checks)): ?>
  <div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-server me-2" style="color:var(--adm-brand);"></i>Status Sistem &amp; Kesiapan Hosting</h2>
      <span class="badge bg-light text-secondary border">PHP <?= e(PHP_VERSION) ?></span>
    </div>
    <div class="card-body">
      <div class="row g-2">
        <?php foreach ($checks as $ck): ?>
          <div class="col-md-6 col-xl-4">
            <div class="d-flex align-items-start gap-2 p-2 rounded-3 border h-100" style="background:<?= $ck['ok'] ? '#f6fbf9' : '#fffbeb' ?>;">
              <i class="fa-solid <?= $ck['ok'] ? 'fa-circle-check text-success' : 'fa-triangle-exclamation text-warning' ?> mt-1"></i>
              <div class="small">
                <div class="fw-semibold text-dark"><?= e($ck['label']) ?></div>
                <div class="text-muted" style="font-size:0.76rem;"><?= e($ck['detail']) ?></div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center gap-2">
    <span class="fw-bold small">Catatan Aktivitas Keamanan (<?= count($items) ?>)</span>
    <input type="search" class="form-control form-control-sm" style="max-width:260px;" placeholder="Filter username, aksi, IP..." data-table-filter="#tblAudit">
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
