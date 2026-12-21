<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Verifikasi Data Rumah Ibadah</h1>
    <p class="small text-muted mb-0">Tinjau pengajuan baru maupun pembaruan dari Operator KUA sebelum tampil di portal publik.</p>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="adm-pill-tabs">
      <a class="adm-pill-tab <?= ($status_tab === 'menunggu') ? 'active' : '' ?>" href="<?= site_url('admin/verifikasi?status=menunggu') ?>">
        Menunggu <span class="badge bg-warning-subtle text-dark ms-1"><?= (int)$stats['status_menunggu'] ?></span>
      </a>
      <a class="adm-pill-tab <?= ($status_tab === 'disetujui') ? 'active' : '' ?>" href="<?= site_url('admin/verifikasi?status=disetujui') ?>">
        Disetujui <span class="badge bg-success-subtle text-success ms-1"><?= (int)$stats['status_disetujui'] ?></span>
      </a>
      <a class="adm-pill-tab <?= ($status_tab === 'ditolak') ? 'active' : '' ?>" href="<?= site_url('admin/verifikasi?status=ditolak') ?>">
        Ditolak <span class="badge bg-danger-subtle text-danger ms-1"><?= (int)$stats['status_ditolak'] ?></span>
      </a>
    </div>
    <input type="search" class="form-control form-control-sm" style="max-width:260px;" placeholder="Cari di tabel..." data-table-filter="#tblVerifikasi">
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table id="tblVerifikasi" class="table table-hover align-middle small mb-0">
        <thead>
          <tr>
            <th>Nomor ID SIMAS</th>
            <th>Nama &amp; Alamat</th>
            <th>Tipologi</th>
            <th>Wilayah</th>
            <th>Pengaju</th>
            <th>Status</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($items)): ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-5">
                <i class="fa-regular fa-circle-check fa-2x mb-2 opacity-50"></i>
                <div>Tidak ada data dengan status <strong><?= e($status_tab) ?></strong>.</div>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><span class="badge-simas-id"><?= e($it->nomor_id_simas) ?></span></td>
                <td><div class="fw-semibold text-dark"><?= e($it->nama) ?></div><div class="text-muted"><?= e($it->alamat) ?></div></td>
                <td><?= badge_tipologi($it->tipologi_nama, $it->tipologi_badge) ?></td>
                <td><strong><?= e($it->kabupaten_nama) ?></strong><br><span class="text-muted">Kec. <?= e($it->kecamatan_nama) ?></span></td>
                <td><?= e($it->creator_nama ?: '-') ?><br><span class="text-muted"><?= e(format_tanggal_indo($it->updated_at, TRUE)) ?></span></td>
                <td><?= badge_verifikasi($it->status_verifikasi) ?></td>
                <td class="text-center">
                  <a href="<?= site_url('admin/verifikasi/tinjau/' . (int)$it->id) ?>" class="btn btn-adm-primary btn-sm px-3">Tinjau</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
