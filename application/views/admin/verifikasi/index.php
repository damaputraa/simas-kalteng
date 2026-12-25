<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Verifikasi Data Rumah Ibadah</h1>
    <p class="adm-page-sub">Tinjau pengajuan baru maupun pembaruan profil masjid sebelum dipublikasikan pada portal PW DMI Prov Kalteng.</p>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <div class="adm-pill-tabs">
      <a class="adm-pill-tab <?= ($status_tab === 'menunggu') ? 'active' : '' ?>" href="<?= site_url('admin/verifikasi?status=menunggu') ?>">
        Menunggu <span class="badge bg-warning-subtle ms-1"><?= (int)$stats['status_menunggu'] ?></span>
      </a>
      <a class="adm-pill-tab <?= ($status_tab === 'disetujui') ? 'active' : '' ?>" href="<?= site_url('admin/verifikasi?status=disetujui') ?>">
        Terverifikasi <span class="badge bg-success-subtle text-success ms-1"><?= (int)$stats['status_disetujui'] ?></span>
      </a>
      <a class="adm-pill-tab <?= ($status_tab === 'ditolak') ? 'active' : '' ?>" href="<?= site_url('admin/verifikasi?status=ditolak') ?>">
        Ditolak <span class="badge bg-danger-subtle text-danger ms-1"><?= (int)$stats['status_ditolak'] ?></span>
      </a>
    </div>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table id="tblVerifikasi" class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Ketik nama masjid, kode, wilayah, atau pengaju..." data-dt-empty="Tidak ada data dengan status <?= e($status_tab) ?>.">
        <thead>
          <tr>
            <th>Kode Registrasi</th>
            <th>Nama &amp; Alamat</th>
            <th>Tipologi</th>
            <th>Wilayah</th>
            <th>Pengaju</th>
            <th>Status</th>
            <th class="text-center" data-no-sort="true">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><span class="badge-simas-id"><?= e($it->kode_registrasi) ?></span></td>
              <td><div class="fw-semibold text-dark"><?= e($it->nama) ?></div><div class="text-muted"><?= e($it->alamat) ?></div></td>
              <td><?= badge_tipologi($it->tipologi_nama, $it->tipologi_badge) ?></td>
              <td><strong><?= e($it->kabupaten_nama) ?></strong><br><span class="text-muted">Kec. <?= e($it->kecamatan_nama) ?></span></td>
              <td><?= e($it->creator_nama ?: '-') ?><br><span class="text-muted"><?= e(format_tanggal_indo($it->updated_at, TRUE)) ?></span></td>
              <td><?= badge_verifikasi($it->status_verifikasi) ?></td>
              <td class="text-center">
                <?php if ($it->status_verifikasi === 'menunggu'): ?>
                  <a href="<?= site_url('admin/verifikasi/tinjau/' . (int)$it->id) ?>" class="btn btn-adm-primary btn-sm px-3">Tinjau</a>
                <?php else: ?>
                  <a href="<?= site_url('admin/verifikasi/tinjau/' . (int)$it->id) ?>" class="btn btn-adm-ghost btn-sm px-3"><i class="fa-solid fa-lock me-1"></i>Terkunci</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
