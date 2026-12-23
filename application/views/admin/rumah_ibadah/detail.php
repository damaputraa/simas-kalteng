<?php $is_super = ($current_user->role_slug === 'super_admin'); ?>
<div class="adm-page-head">
  <div>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
      <span class="badge-simas-id"><?= e($record->kode_registrasi) ?></span>
      <?= badge_tipologi($record->tipologi_nama, $record->tipologi_badge) ?>
      <?= badge_kondisi($record->kondisi_fisik) ?>
      <?= badge_verifikasi($record->status_verifikasi) ?>
    </div>
    <h1 class="adm-page-title"><?= e($record->nama) ?></h1>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/rumah-ibadah/edit/' . (int)$record->id) ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-pen-to-square"></i>Edit Profil &amp; Legalitas</a>
    <a href="<?= site_url('admin/kas?rumah_ibadah_id=' . (int)$record->id) ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-wallet text-success"></i>Buku Kas</a>
    <a href="<?= site_url('admin/sdm?rumah_ibadah_id=' . (int)$record->id) ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-people-group"></i>Pengurus (<?= count($sdm_list) ?>)</a>
    <?php if ($is_super): ?>
      <a href="<?= site_url('admin/verifikasi/tinjau/' . (int)$record->id) ?>" class="btn btn-adm-secondary btn-sm"><i class="fa-solid fa-clipboard-check"></i>Verifikasi</a>
    <?php endif; ?>
    <a href="<?= site_url('profil/cetak/' . (int)$record->id) ?>" target="_blank" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-pdf"></i>PDF</a>
    <a href="<?= e(masjid_public_url($record)) ?>" target="_blank" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-globe"></i>Publik</a>
  </div>
</div>

<?php if (!empty($record->catatan_verifikasi)): ?>
  <div class="alert <?= $record->status_verifikasi === 'ditolak' ? 'alert-danger' : ($record->status_verifikasi === 'disetujui' ? 'alert-success' : 'alert-warning') ?> border-0 rounded-3 small mb-3">
    <strong>Catatan Verifikasi PW DMI Prov Kalteng:</strong> <?= e($record->catatan_verifikasi) ?>
  </div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card mb-4">
      <div class="card-body">
        <div class="row g-2 mb-3">
          <?php if (!empty($record->fotos)): foreach ($record->fotos as $ft): ?>
            <div class="col-6 col-sm-4"><img src="<?= e(foto_url($ft->file_path)) ?>" class="img-fluid rounded-3 border" style="height:135px;width:100%;object-fit:cover;" alt=""></div>
          <?php endforeach; else: ?>
            <div class="col-12"><img src="<?= e(foto_url($record->foto_utama)) ?>" class="img-fluid rounded-3" style="max-height:220px;width:100%;object-fit:cover;" alt=""></div>
          <?php endif; ?>
        </div>

        <div class="table-responsive">
        <table class="table table-sm small mb-0">
          <tbody>
            <tr><th class="text-muted" style="width:32%;">URL Profil Publik</th><td class="text-break"><a href="<?= e(masjid_public_url($record)) ?>" target="_blank" class="font-monospace text-success"><?= e(masjid_public_url($record)) ?></a></td></tr>
            <tr><th class="text-muted">Alamat &amp; Wilayah</th><td><?= e($record->alamat) ?>, <?= e($record->kelurahan_jenis) ?> <?= e($record->kelurahan_nama) ?>, Kec. <?= e($record->kecamatan_nama) ?>, <?= e($record->kabupaten_nama) ?></td></tr>
            <tr><th class="text-muted">Akses Sungai / DAS</th><td><?= e($record->akses_sungai_das ?: '-') ?></td></tr>
            <tr><th class="text-muted">Tahun Berdiri / Kondisi</th><td><?= e($record->tahun_berdiri ?: '-') ?> &bull; <?= badge_kondisi($record->kondisi_fisik) ?></td></tr>
            <tr><th class="text-muted">Luas Tanah / Bangunan</th><td><?= format_angka($record->luas_tanah, 2) ?> m&sup2; / <?= format_angka($record->luas_bangunan, 2) ?> m&sup2;</td></tr>
            <tr><th class="text-muted">Status Tanah</th><td><?= e($record->status_tanah_nama ?: '-') ?> <?= $record->no_sertifikat_tanah ? '(' . e($record->no_sertifikat_tanah) . ')' : '' ?></td></tr>
            <tr><th class="text-muted">Daya Tampung</th><td><strong><?= format_angka($record->daya_tampung) ?></strong> Jamaah</td></tr>
            <tr><th class="text-muted">Ringkasan Pengurus &amp; Imam</th><td>Pengurus: <?= (int)$record->jumlah_pengurus ?>, Imam Tetap: <strong><?= (int)$record->jumlah_imam ?></strong>, Imam Pengganti: <strong><?= (int)$record->jumlah_imam_pengganti ?></strong>, Khatib: <?= (int)$record->jumlah_khatib ?>, Muadzin: <?= (int)$record->jumlah_muadzin ?>, Marbot/Kaum: <?= (int)$record->jumlah_marbot ?>, Remaja: <?= (int)$record->jumlah_remaja_masjid ?></td></tr>
            <tr><th class="text-muted">Ketua Takmir / Kontak</th><td><?= e($record->nama_ketua_takmir ?: '-') ?> &bull; <?= e($record->no_telp ?: '-') ?></td></tr>
            <tr>
              <th class="text-muted">Fasilitas</th>
              <td>
                <?php if (empty($record->fasilitas)): ?>-<?php else: foreach ($record->fasilitas as $f): ?>
                  <span class="badge badge-simas-emerald me-1 mb-1"><i class="<?= e($f->ikon) ?> me-1"></i><?= e($f->nama) ?></span>
                <?php endforeach; endif; ?>
              </td>
            </tr>
          </tbody>
        </table>
        </div>
      </div>
    </div>

    <!-- Data Sensitif & Legalitas (Hanya Super Admin & Admin Masjid Pemilik!) -->
    <div class="card mb-4 border-warning">
      <div class="card-header bg-warning-subtle d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-lock me-2 text-warning"></i>Data Sensitif, Rekening &amp; Legalitas</h2>
        <span class="badge bg-dark text-warning">Terlindungi</span>
      </div>
      <div class="card-body small">
        <?php if (!$sensitif): ?>
          <p class="text-muted mb-0">Belum dilengkapi. Klik <strong>Edit Profil &amp; Legalitas</strong> untuk menambahkan rekening resmi dan scan SK/sertifikat.</p>
        <?php else: ?>
          <table class="table table-sm table-borderless mb-0">
            <tr><th class="text-muted" style="width:32%;">Bank &amp; No. Rekening</th><td><strong><?= e($sensitif->nama_bank ?: '-') ?></strong> &bull; <code><?= e($sensitif->nomor_rekening ?: '-') ?></code></td></tr>
            <tr><th class="text-muted">Atas Nama Rekening</th><td><?= e($sensitif->atas_nama_rekening ?: '-') ?></td></tr>
            <tr><th class="text-muted">Nomor SK Takmir</th><td><?= e($sensitif->no_sk_takmir ?: '-') ?></td></tr>
            <tr><th class="text-muted">Kontak Privat</th><td><?= e($sensitif->kontak_privat ?: '-') ?></td></tr>
            <tr>
              <th class="text-muted">Dokumen Scan</th>
              <td class="d-flex flex-wrap gap-2">
                <?php if (!empty($sensitif->file_sk_takmir)): ?>
                  <a href="<?= site_url('admin/rumah-ibadah/dokumen/' . (int)$record->id . '/sk') ?>" class="btn btn-outline-success btn-sm"><i class="fa-solid fa-download me-1"></i>Unduh Scan SK Takmir</a>
                <?php endif; ?>
                <?php if (!empty($sensitif->file_sertifikat_tanah)): ?>
                  <a href="<?= site_url('admin/rumah-ibadah/dokumen/' . (int)$record->id . '/sertifikat') ?>" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-download me-1"></i>Unduh Scan Sertifikat Tanah</a>
                <?php endif; ?>
                <?php if (empty($sensitif->file_sk_takmir) && empty($sensitif->file_sertifikat_tanah)): ?>
                  <span class="text-muted">Belum ada berkas scan diunggah.</span>
                <?php endif; ?>
              </td>
            </tr>
          </table>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Riwayat Verifikasi &amp; Pembaruan</h2></div>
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
    <div class="card mb-4">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Titik Koordinat</h2></div>
      <div class="card-body">
        <?php if ($record->latitude && $record->longitude): ?>
          <div id="mapAdminDetail" style="height:260px;border-radius:10px;border:1px solid var(--adm-border);"></div>
          <div class="small text-muted mt-2 font-monospace"><?= e($record->latitude) ?>, <?= e($record->longitude) ?></div>
        <?php else: ?>
          <div class="small text-muted">Koordinat belum diisi.</div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="adm-card-title"><i class="fa-solid fa-wallet text-success"></i>Buku Kas <?= e($record->jenis) ?></h2>
        <a href="<?= site_url('admin/kas?rumah_ibadah_id=' . (int)$record->id) ?>" class="btn btn-adm-primary btn-sm">Kelola Kas</a>
      </div>
      <div class="card-body small">
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-muted">Total Pemasukan</span>
          <strong class="text-success tabular-nums"><?= format_rupiah(isset($kas_summary['total_masuk']) ? $kas_summary['total_masuk'] : 0) ?></strong>
        </div>
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-muted">Total Pengeluaran</span>
          <strong class="text-danger tabular-nums"><?= format_rupiah(isset($kas_summary['total_keluar']) ? $kas_summary['total_keluar'] : 0) ?></strong>
        </div>
        <div class="d-flex justify-content-between pt-2">
          <span class="fw-bold text-dark">Saldo Tercatat</span>
          <strong class="fs-6 tabular-nums" style="color:var(--adm-brand);"><?= format_rupiah(isset($kas_summary['saldo']) ? $kas_summary['saldo'] : 0) ?></strong>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="adm-card-title">Pengurus &amp; Marbot (<?= count($sdm_list) ?>)</h2>
        <a href="<?= site_url('admin/sdm?rumah_ibadah_id=' . (int)$record->id) ?>" class="small fw-semibold text-decoration-none">Kelola &rarr;</a>
      </div>
      <div class="card-body p-3 d-grid gap-2 small">
        <?php if (empty($sdm_list)): ?>
          <div class="text-center text-muted py-3">Belum ada personel SDM terdata.</div>
        <?php else: foreach (array_slice($sdm_list, 0, 6) as $s): ?>
          <div class="p-2 px-3 rounded-3 border bg-light d-flex justify-content-between align-items-center gap-2">
            <div class="min-w-0 flex-grow-1"><div class="fw-semibold text-dark text-truncate"><?= e($s->nama_lengkap) ?></div><div class="text-muted text-truncate" style="font-size:0.75rem;"><?= e($s->jabatan) ?></div></div>
            <span class="badge badge-simas-slate flex-shrink-0"><?= e($s->masa_bakti ?: 'Aktif') ?></span>
          </div>
        <?php endforeach; endif; ?>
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
