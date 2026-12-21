<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
  <div>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
      <span class="badge-simas-id"><?= e($record->nomor_id_simas) ?></span>
      <?= badge_tipologi($record->tipologi_nama, $record->tipologi_badge) ?>
      <?= badge_verifikasi($record->status_verifikasi) ?>
    </div>
    <h1 class="h4 fw-bold mb-0" style="letter-spacing:-0.02em;"><?= e($record->nama) ?></h1>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= site_url('admin/rumah-ibadah/edit/' . (int)$record->id) ?>" class="btn btn-adm-primary btn-sm px-3">
      <i class="fa-solid fa-pen-to-square me-1"></i>Edit
    </a>
    <?php if (in_array($current_user->role_slug, array('super_admin', 'admin_kabkota'), TRUE)): ?>
      <a href="<?= site_url('admin/verifikasi/tinjau/' . (int)$record->id) ?>" class="btn btn-adm-secondary btn-sm px-3">
        <i class="fa-solid fa-clipboard-check me-1"></i>Verifikasi
      </a>
    <?php endif; ?>
    <a href="<?= site_url('profil/cetak/' . (int)$record->id) ?>" target="_blank" class="btn btn-adm-ghost btn-sm px-3">
      <i class="fa-solid fa-file-pdf me-1"></i>PDF
    </a>
    <a href="<?= site_url('admin/rumah-ibadah') ?>" class="btn btn-adm-ghost btn-sm px-3">&larr; Kembali</a>
  </div>
</div>

<?php if (!empty($record->catatan_verifikasi)): ?>
  <div class="alert <?= $record->status_verifikasi === 'ditolak' ? 'alert-danger' : ($record->status_verifikasi === 'disetujui' ? 'alert-success' : 'alert-warning') ?> border-0 rounded-3 small mb-3">
    <strong>Catatan Verifikasi:</strong> <?= e($record->catatan_verifikasi) ?>
  </div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card mb-4">
      <div class="card-body">
        <div class="row g-2 mb-3">
          <?php if (!empty($record->fotos)): ?>
            <?php foreach ($record->fotos as $ft): ?>
              <div class="col-6 col-sm-4">
                <img src="<?= e(foto_url($ft->file_path)) ?>" class="img-fluid rounded-3 border" style="height:138px;width:100%;object-fit:cover;" alt="">
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12"><img src="<?= e(foto_url($record->foto_utama)) ?>" class="img-fluid rounded-3" style="max-height:220px;width:100%;object-fit:cover;" alt=""></div>
          <?php endif; ?>
        </div>

        <table class="table table-sm small mb-0">
          <tbody>
            <tr><th class="text-muted" style="width:32%;">Alamat &amp; Wilayah</th><td><?= e($record->alamat) ?>, <?= e($record->kelurahan_jenis) ?> <?= e($record->kelurahan_nama) ?>, Kec. <?= e($record->kecamatan_nama) ?>, <?= e($record->kabupaten_nama) ?></td></tr>
            <tr><th class="text-muted">Tahun Berdiri</th><td><?= e($record->tahun_berdiri ?: '-') ?></td></tr>
            <tr><th class="text-muted">Luas Tanah / Bangunan</th><td><?= format_angka($record->luas_tanah, 2) ?> m&sup2; / <?= format_angka($record->luas_bangunan, 2) ?> m&sup2;</td></tr>
            <tr><th class="text-muted">Status Tanah</th><td><?= e($record->status_tanah_nama ?: '-') ?> <?= $record->no_sertifikat_tanah ? '(' . e($record->no_sertifikat_tanah) . ')' : '' ?></td></tr>
            <tr><th class="text-muted">Daya Tampung</th><td><strong><?= format_angka($record->daya_tampung) ?></strong> Jamaah</td></tr>
            <tr><th class="text-muted">SDM</th><td>Pengurus: <?= (int)$record->jumlah_pengurus ?>, Imam: <?= (int)$record->jumlah_imam ?>, Khatib: <?= (int)$record->jumlah_khatib ?>, Muadzin: <?= (int)$record->jumlah_muadzin ?>, Remaja: <?= (int)$record->jumlah_remaja_masjid ?></td></tr>
            <tr><th class="text-muted">Ketua Takmir / Kontak</th><td><?= e($record->nama_ketua_takmir ?: '-') ?> &bull; <?= e($record->no_telp ?: '-') ?></td></tr>
            <tr>
              <th class="text-muted">Fasilitas</th>
              <td>
                <?php if (empty($record->fasilitas)): ?>-<?php else: ?>
                  <?php foreach ($record->fasilitas as $f): ?>
                    <span class="badge badge-simas-emerald me-1 mb-1"><i class="<?= e($f->ikon) ?> me-1"></i><?= e($f->nama) ?></span>
                  <?php endforeach; ?>
                <?php endif; ?>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Riwayat Log Verifikasi</h2></div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead><tr><th>Waktu</th><th>Aksi</th><th>Status</th><th>Petugas</th><th>Catatan</th></tr></thead>
            <tbody>
              <?php foreach ($record->logs as $lg): ?>
                <tr>
                  <td class="text-nowrap text-muted"><?= e(format_tanggal_indo($lg->created_at, TRUE)) ?></td>
                  <td><span class="badge bg-light text-dark border text-uppercase"><?= e($lg->aksi) ?></span></td>
                  <td><?= badge_verifikasi($lg->status_sesudah) ?></td>
                  <td><?= e($lg->actor_nama ?: '-') ?></td>
                  <td class="text-muted"><?= e($lg->catatan) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Titik Koordinat</h2></div>
      <div class="card-body">
        <?php if ($record->latitude && $record->longitude): ?>
          <div id="mapAdminDetail" style="height:290px;border-radius:10px;border:1px solid var(--adm-border);"></div>
          <div class="small text-muted mt-2 font-monospace"><?= e($record->latitude) ?>, <?= e($record->longitude) ?></div>
        <?php else: ?>
          <div class="small text-muted">Koordinat belum diisi.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php
if ($record->latitude && $record->longitude) {
    $page_script = '<script>
    $(function() {
      var lat = ' . json_encode((float)$record->latitude) . ', lng = ' . json_encode((float)$record->longitude) . ';
      var map = L.map("mapAdminDetail").setView([lat, lng], 15);
      L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { attribution: "&copy; OpenStreetMap" }).addTo(map);
      L.marker([lat, lng]).addTo(map).bindPopup(SimasApp.escapeHtml(' . json_encode($record->nama) . ')).openPopup();
    });
    </script>';
    $this->load->vars(array('page_script' => $page_script));
}
?>
