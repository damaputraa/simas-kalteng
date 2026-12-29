<?php
$cur_role  = $current_user->role_slug;
$is_super  = is_prov_admin($cur_role);
$is_kab    = ($cur_role === 'admin_kabkota');
$is_masjid = ($cur_role === 'admin_masjid');
$c_rid_prof = card_enabled('card_rid_profil', $cur_role);
$c_rid_sens = !empty($can_sens) && card_enabled('card_rid_sensitif', $cur_role);
$c_rid_riw  = card_enabled('card_rid_riwayat', $cur_role);
$c_rid_sdm  = !empty($can_sens) && card_enabled('card_rid_sdm', $cur_role);
$c_rid_peta = card_enabled('card_rid_peta', $cur_role);
$c_rid_kas  = !empty($can_sens) && card_enabled('card_rid_kas', $cur_role);
$has_rid_left  = ($c_rid_prof || $c_rid_sens || $c_rid_riw);
$has_rid_right = ($c_rid_sdm || $c_rid_peta || $c_rid_kas);
?>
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
    <?php if ($is_masjid): ?>
      <a href="<?= site_url('admin/kas?rumah_ibadah_id=' . (int)$record->id) ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-wallet text-success"></i>Buku Kas</a>
    <?php endif; ?>
    <?php if (!empty($can_sens)): ?>
      <a href="<?= site_url('admin/sdm?rumah_ibadah_id=' . (int)$record->id) ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-people-group text-primary"></i>Pengurus &amp; Marbot (<?= count($sdm_list) ?>)</a>
    <?php endif; ?>
    <?php if ($is_super): ?>
      <a href="<?= site_url('admin/verifikasi/tinjau/' . (int)$record->id) ?>" class="btn btn-adm-secondary btn-sm"><i class="fa-solid fa-clipboard-check"></i>Verifikasi</a>
    <?php elseif ($is_kab): ?>
      <?php if ($record->status_verifikasi === 'disetujui'): ?>
        <a href="<?= site_url('admin/undangan-akun?rumah_ibadah_id=' . (int)$record->id) ?>" class="btn btn-adm-secondary btn-sm"><i class="fa-solid fa-user-plus"></i>Kirim Link Akun Pengurus</a>
      <?php else: ?>
        <button type="button" class="btn btn-adm-ghost btn-sm" disabled title="Menunggu verifikasi (Terverifikasi) dari Admin Prov. sebelum membuat link akun pengurus"><i class="fa-solid fa-lock text-warning"></i>Link Akun (Menunggu Verifikasi Prov.)</button>
      <?php endif; ?>
    <?php endif; ?>
    <?php if (feature_enabled('ri_export_pdf', $current_user->role_slug)): ?>
      <a href="<?= site_url('profil/cetak/' . (int)$record->id) ?>" target="_blank" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-pdf"></i>PDF</a>
    <?php endif; ?>
    <?php if (!$is_masjid): ?>
      <a href="<?= e(masjid_public_url($record)) ?>" target="_blank" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-globe"></i>Publik</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($is_masjid && !empty($missing_stages)): ?>
  <div class="alert alert-warning border-0 rounded-3 small mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <div class="fw-bold text-dark"><i class="fa-solid fa-triangle-exclamation text-warning me-1"></i>Data Wajib Tahap 2&ndash;6 Belum Lengkap!</div>
      <div>Bagian yang perlu segera dilengkapi oleh Pengurus Masjid: <strong><?= e(implode(', ', $missing_stages)) ?></strong>.</div>
    </div>
    <a href="<?= site_url('admin/rumah-ibadah/edit/' . (int)$record->id) ?>" class="btn btn-adm-cta-bright btn-sm"><i class="fa-solid fa-pen-to-square"></i>Lengkapi Tahap 2&ndash;6 Sekarang</a>
  </div>
<?php endif; ?>

<?php if (!empty($record->catatan_verifikasi) && $record->status_verifikasi !== 'menunggu'): ?>
  <div class="alert <?= $record->status_verifikasi === 'ditolak' ? 'alert-danger' : 'alert-success' ?> border-0 rounded-3 small mb-3">
    <strong>Catatan Verifikasi PW DMI Prov Kalteng:</strong> <?= e($record->catatan_verifikasi) ?>
  </div>
<?php endif; ?>

<?php if ($has_rid_left || $has_rid_right): ?>
<div class="row g-4">
  <?php if ($has_rid_left): ?>
  <div class="<?= $has_rid_right ? 'col-lg-8' : 'col-12' ?>">
    <?php if ($c_rid_prof): ?>
    <div class="card mb-4">
      <div class="card-body">
        <!-- Jumbotron Foto Masjid / Mushalla yang Diunggah -->
        <?php
        $detail_fotos = array();
        if (!empty($record->fotos)) {
            foreach ($record->fotos as $ft) {
                $clean_fp = ltrim(str_replace('\\', '/', (string)$ft->file_path), '/');
                if ($clean_fp !== '' && is_file(FCPATH . $clean_fp)) {
                    $detail_fotos[] = $ft;
                }
            }
        }
        ?>
        <div class="mb-3">
          <?php if (!empty($detail_fotos)): ?>
            <div id="carouselDetailFotoRI" class="carousel slide rounded-4 overflow-hidden shadow-sm border" data-bs-ride="carousel" data-bs-interval="5000">
              <?php if (count($detail_fotos) > 1): ?>
                <div class="carousel-indicators mb-2">
                  <?php foreach ($detail_fotos as $fi => $ft): ?>
                    <button type="button" data-bs-target="#carouselDetailFotoRI" data-bs-slide-to="<?= $fi ?>" class="<?= ($fi === 0) ? 'active' : '' ?>" aria-label="Foto <?= $fi + 1 ?>"></button>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <div class="carousel-inner">
                <?php foreach ($detail_fotos as $fi => $ft): ?>
                  <div class="carousel-item <?= ($fi === 0) ? 'active' : '' ?> position-relative">
                    <img src="<?= e(foto_url($ft->file_path)) ?>" class="d-block w-100 simas-photo-preview" data-preview-src="<?= e(foto_url($ft->file_path)) ?>" data-preview-title="<?= e($record->nama) ?>" data-preview-sub="<?= e($ft->caption ?: ($record->tipologi_nama . ' — ' . $record->kabupaten_nama)) ?>" title="Klik untuk memperbesar foto" style="height:270px;object-fit:cover;" alt="<?= e($record->nama) ?>">
                    <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background:linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,38,33,0.82) 100%);">
                      <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
                        <div>
                          <div class="fw-bold"><?= e($record->nama) ?></div>
                          <?php if (!empty($ft->caption)): ?><div class="small opacity-85"><?= e($ft->caption) ?></div><?php endif; ?>
                        </div>
                        <span class="badge bg-dark bg-opacity-75 text-white"><i class="fa-regular fa-images me-1"></i><?= ($fi + 1) ?> / <?= count($detail_fotos) ?></span>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
              <?php if (count($detail_fotos) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselDetailFotoRI" data-bs-slide="prev" style="width:44px;">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Sebelumnya</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselDetailFotoRI" data-bs-slide="next" style="width:44px;">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Berikutnya</span>
                </button>
              <?php endif; ?>
            </div>
            <?php if (count($detail_fotos) > 1): ?>
              <div class="d-flex flex-wrap gap-2 mt-2">
                <?php foreach ($detail_fotos as $fi => $ft): ?>
                  <button type="button" class="p-0 border rounded-3 overflow-hidden bg-transparent" data-bs-target="#carouselDetailFotoRI" data-bs-slide-to="<?= $fi ?>" style="width:76px;height:52px;" title="Tampilkan Foto <?= $fi + 1 ?>">
                    <img src="<?= e(foto_url($ft->file_path)) ?>" style="width:100%;height:100%;object-fit:cover;" alt="">
                  </button>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          <?php else: ?>
            <div class="position-relative rounded-4 overflow-hidden border">
              <img src="<?= e(foto_url($record->foto_utama)) ?>" class="d-block w-100" style="height:230px;object-fit:cover;" alt="<?= e($record->nama) ?>">
              <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white d-flex flex-wrap justify-content-between align-items-center gap-2" style="background:linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,48,38,0.86) 100%);">
                <div class="small"><i class="fa-regular fa-image me-1 text-warning"></i>Belum ada foto asli yang diunggah untuk <?= e($record->nama) ?>.</div>
                <?php if ($is_masjid): ?>
                  <a href="<?= site_url('admin/rumah-ibadah/edit/' . (int)$record->id) ?>" class="btn btn-warning btn-sm fw-bold py-1 px-3 text-dark">
                    <i class="fa-solid fa-camera me-1"></i>Unggah Foto Masjid
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <div class="table-responsive">
        <table class="table table-sm small mb-0">
          <tbody>
            <tr><th class="text-muted" style="width:32%;">URL Profil Publik</th><td class="text-break"><a href="<?= e(masjid_public_url($record)) ?>" target="_blank" class="font-monospace text-success"><?= e(masjid_public_url($record)) ?></a></td></tr>
            <tr><th class="text-muted">Alamat &amp; Wilayah</th><td><?= e($record->alamat) ?>, <?= e($record->kelurahan_jenis) ?> <?= e($record->kelurahan_nama) ?>, Kec. <?= e($record->kecamatan_nama) ?>, <?= e($record->kabupaten_nama) ?></td></tr>
            <tr><th class="text-muted">Tahun Berdiri / Kondisi</th><td><?= e($record->tahun_berdiri ?: '-') ?> &bull; <?= badge_kondisi($record->kondisi_fisik) ?></td></tr>
            <tr><th class="text-muted">Luas Tanah / Bangunan</th><td><?= format_angka($record->luas_tanah, 2) ?> m&sup2; / <?= format_angka($record->luas_bangunan, 2) ?> m&sup2;</td></tr>
            <tr><th class="text-muted">Status Tanah</th><td><?= e($record->status_tanah_nama ?: '-') ?> <?= $record->no_sertifikat_tanah ? '(' . e($record->no_sertifikat_tanah) . ')' : '' ?></td></tr>
            <tr><th class="text-muted">Daya Tampung</th><td><strong><?= format_angka($record->daya_tampung) ?></strong> Jamaah</td></tr>
            <tr><th class="text-muted">Ringkasan Pengurus &amp; Imam</th><td>Pengurus: <?= (int)$record->jumlah_pengurus ?>, Imam Tetap: <strong><?= (int)$record->jumlah_imam ?></strong>, Imam Pengganti: <strong><?= (int)$record->jumlah_imam_pengganti ?></strong>, Khatib: <?= (int)$record->jumlah_khatib ?>, Muadzin: <?= (int)$record->jumlah_muadzin ?>, Marbot/Kaum: <?= (int)$record->jumlah_marbot ?>, Remaja: <?= (int)$record->jumlah_remaja_masjid ?></td></tr>
            <tr><th class="text-muted">Ketua Takmir / Kontak</th><td><span class="adm-person-name fw-semibold text-dark"><?= e(format_nama_gelar($record->nama_ketua_takmir) ?: '-') ?></span> &bull; <?= e($record->no_telp ?: '-') ?></td></tr>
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
    <?php endif; ?>

    <?php if ($c_rid_sens): ?>
    <!-- Data Sensitif & Legalitas (Hanya Admin Prov. PW DMI & Admin Masjid Pemilik!) -->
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
    <?php endif; ?>

    <!-- Riwayat Verifikasi & Pembaruan (dengan Keterangan Spesifik apa yang diperbarui/diverifikasi) -->
    <?php if ($c_rid_riw): ?>
    <div class="card">
      <div class="card-header"><h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-clock-rotate-left text-success me-2"></i>Riwayat Verifikasi &amp; Pembaruan</h2></div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Aksi</th>
                <th>Status</th>
                <th>Petugas</th>
                <th>Keterangan yang Diverifikasi / Diperbarui</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($record->logs)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada catatan riwayat verifikasi atau pembaruan.</td></tr>
              <?php else: foreach ($record->logs as $lg):
                $aksi_label = array(
                    'ajukan'   => array('bg-info-subtle text-info-emphasis', 'Pendaftaran Awal'),
                    'perbarui' => array('bg-warning-subtle text-warning-emphasis', 'Pembaruan Data'),
                    'setujui'  => array('bg-success-subtle text-success', 'Terverifikasi'),
                    'tolak'    => array('bg-danger-subtle text-danger', 'Verifikasi Ditolak')
                );
                $al = isset($aksi_label[$lg->aksi]) ? $aksi_label[$lg->aksi] : array('bg-light text-dark', strtoupper($lg->aksi));
              ?>
                <tr>
                  <td class="text-nowrap text-muted"><?= e(format_tanggal_indo($lg->created_at, TRUE)) ?></td>
                  <td class="text-nowrap"><span class="badge border <?= $al[0] ?>"><?= e($al[1]) ?></span></td>
                  <td class="text-nowrap"><?= badge_verifikasi($lg->status_sesudah) ?></td>
                  <td><?= e($lg->actor_nama ?: '-') ?></td>
                  <td class="text-dark"><?= e($lg->catatan ?: '-') ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <?php if ($has_rid_right): ?>
  <div class="<?= $has_rid_left ? 'col-lg-4' : 'col-12' ?>">
    <?php if ($c_rid_sdm): ?>
    <!-- Pengurus & Marbot (Diposisikan di ATAS Titik Koordinat) -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="adm-card-title"><i class="fa-solid fa-people-group text-primary"></i>Pengurus &amp; Marbot (<?= count($sdm_list) ?>)</h2>
        <a href="<?= site_url('admin/sdm?rumah_ibadah_id=' . (int)$record->id) ?>" class="small fw-semibold text-decoration-none">Kelola &rarr;</a>
      </div>
      <div class="card-body p-3 d-grid gap-2 small">
        <?php if (empty($sdm_list)): ?>
          <div class="text-center text-muted py-3">Belum ada personel SDM terdata.</div>
        <?php else: foreach (array_slice($sdm_list, 0, 6) as $s): ?>
          <div class="p-2 px-3 rounded-3 border bg-light d-flex justify-content-between align-items-center gap-2">
            <div class="min-w-0 flex-grow-1"><div class="fw-semibold text-dark adm-person-name"><?= e(format_nama_gelar($s->nama_lengkap)) ?></div><div class="text-muted text-truncate" style="font-size:0.75rem;"><?= e($s->jabatan) ?></div></div>
            <span class="badge badge-simas-slate flex-shrink-0"><?= e($s->masa_bakti ?: 'Aktif') ?></span>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if ($c_rid_peta): ?>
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
    <?php endif; ?>

    <?php if ($c_rid_kas): ?>
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="adm-card-title"><i class="fa-solid fa-wallet text-success"></i>Buku Kas <?= e($record->jenis) ?></h2>
        <a href="<?= site_url('admin/kas?rumah_ibadah_id=' . (int)$record->id) ?>" class="btn <?= $is_masjid ? 'btn-adm-primary' : 'btn-adm-ghost' ?> btn-sm"><?= $is_masjid ? 'Kelola Kas' : 'Lihat Kas' ?></a>
      </div>
      <div class="card-body small d-grid gap-2">
        <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3" style="background:#ecfdf5; border:1px solid #a7f3d0;">
          <span class="fw-semibold text-success">Total Pemasukan</span>
          <strong class="text-success tabular-nums"><?= format_rupiah(isset($kas_summary['total_masuk']) ? $kas_summary['total_masuk'] : 0) ?></strong>
        </div>
        <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3" style="background:#fef2f2; border:1px solid #fecaca;">
          <span class="fw-semibold text-danger">Total Pengeluaran</span>
          <strong class="text-danger tabular-nums"><?= format_rupiah(isset($kas_summary['total_keluar']) ? $kas_summary['total_keluar'] : 0) ?></strong>
        </div>
        <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3" style="background:#f0f9ff; border:1px solid #bae6fd;">
          <span class="fw-bold" style="color:#0369a1;">Saldo Kas Tercatat</span>
          <strong class="fs-6 tabular-nums" style="color:#0369a1;"><?= format_rupiah(isset($kas_summary['saldo']) ? $kas_summary['saldo'] : 0) ?></strong>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php
if ($record->latitude && $record->longitude) {
    $page_script = '<script>
    $(function() {
      var elMap = document.getElementById("mapAdminDetail");
      if (!elMap) return;
      var lat = ' . json_encode((float)$record->latitude) . ', lng = ' . json_encode((float)$record->longitude) . ';
      var map = L.map(elMap).setView([lat, lng], 15);
      L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { attribution: "&copy; OpenStreetMap" }).addTo(map);
      L.marker([lat, lng]).addTo(map).bindPopup(SimasApp.escapeHtml(' . json_encode($record->nama) . ')).openPopup();
    });
    </script>';
    $this->load->vars(array('page_script' => $page_script));
}
?>
