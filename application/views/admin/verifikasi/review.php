<?php $is_locked = ($record->status_verifikasi !== 'menunggu'); ?>
<div class="adm-page-head">
  <div>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
      <span class="badge-simas-id"><?= e($record->kode_registrasi) ?></span>
      <?= badge_verifikasi($record->status_verifikasi) ?>
      <?php if ($is_locked): ?>
        <span class="badge bg-dark text-warning"><i class="fa-solid fa-lock me-1"></i>Status Terkunci Final</span>
      <?php endif; ?>
    </div>
    <h1 class="adm-page-title">Tinjau Verifikasi: <?= e($record->nama) ?></h1>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/rumah-ibadah?vstatus=' . urlencode($record->status_verifikasi) . '#secVerifikasi') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali ke Masjid &amp; Mushalla</a>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card mb-4">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Kelengkapan Data Pengajuan</h2></div>
      <div class="card-body">
        <div class="row g-2 mb-3">
          <?php if (!empty($record->fotos)): ?>
            <?php foreach ($record->fotos as $ft): ?>
              <div class="col-4"><img src="<?= e(foto_url($ft->file_path)) ?>" class="img-fluid rounded-3 border" style="height:110px;width:100%;object-fit:cover;" alt=""></div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12"><img src="<?= e(foto_url($record->foto_utama)) ?>" class="img-fluid rounded-3" style="max-height:180px;width:100%;object-fit:cover;" alt=""></div>
          <?php endif; ?>
        </div>

        <table class="table table-sm small mb-0">
          <tbody>
            <tr><th class="text-muted" style="width:34%;">Nama / Jenis</th><td><strong><?= e($record->nama) ?></strong> (<?= e($record->jenis) ?> &mdash; <?= e($record->tipologi_nama) ?>)</td></tr>
            <tr><th class="text-muted">Wilayah &amp; Alamat</th><td><?= e($record->alamat) ?>, <?= e($record->kelurahan_nama) ?>, Kec. <?= e($record->kecamatan_nama) ?>, <?= e($record->kabupaten_nama) ?></td></tr>
            <tr><th class="text-muted">Koordinat</th><td class="font-monospace"><?= e($record->latitude ?: '-') ?>, <?= e($record->longitude ?: '-') ?></td></tr>
            <tr><th class="text-muted">Luas Tanah / Bangunan</th><td><?= format_angka($record->luas_tanah, 2) ?> m&sup2; / <?= format_angka($record->luas_bangunan, 2) ?> m&sup2;</td></tr>
            <tr><th class="text-muted">Status Tanah</th><td><?= e($record->status_tanah_nama ?: '-') ?> <?= $record->no_sertifikat_tanah ? '(' . e($record->no_sertifikat_tanah) . ')' : '' ?></td></tr>
            <tr><th class="text-muted">Kapasitas &amp; SDM</th><td><?= format_angka($record->daya_tampung) ?> jamaah &bull; Pengurus <?= (int)$record->jumlah_pengurus ?>, Imam <?= (int)$record->jumlah_imam ?></td></tr>
            <tr><th class="text-muted">Ketua Takmir</th><td><?= e($record->nama_ketua_takmir ?: '-') ?> (<?= e($record->no_telp ?: '-') ?>)</td></tr>
            <tr><th class="text-muted">Fasilitas</th><td><?= count($record->fasilitas) ?> fasilitas terdaftar</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h2 class="adm-card-title">Riwayat Verifikasi &amp; Pembaruan</h2></div>
      <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-sm small mb-0">
          <thead><tr><th>Waktu</th><th>Aksi</th><th>Petugas</th><th>Keterangan yang Diverifikasi / Diperbarui</th></tr></thead>
          <tbody>
            <?php foreach ($record->logs as $lg): ?>
              <tr>
                <td class="text-muted text-nowrap"><?= e(format_tanggal_indo($lg->created_at, TRUE)) ?></td>
                <td><span class="badge badge-simas-slate text-uppercase"><?= e($lg->aksi) ?></span></td>
                <td><?= e($lg->actor_nama ?: '-') ?></td>
                <td class="text-secondary"><?= e($lg->catatan) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card sticky-lg-top" style="top: 82px;">
      <div class="card-header"><h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-gavel me-2 text-success"></i>Keputusan Verifikasi</h2></div>
      <div class="card-body">
        <?php if ($is_locked): ?>
          <?php if ($record->status_verifikasi === 'disetujui'): ?>
            <div class="p-4 rounded-3 border text-center" style="background:#ecfdf5; border-color:#a7f3d0 !important;">
              <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:52px;height:52px;background:#059669;color:#fff;">
                <i class="fa-solid fa-lock fa-lg"></i>
              </div>
              <h3 class="h6 fw-bold text-success mb-1">Status TERVERIFIKASI &amp; Terkunci</h3>
              <p class="small text-secondary mb-3">
                Profil ini sudah berstatus <strong>TERVERIFIKASI</strong> secara final dan terkunci oleh sistem. Status tidak dapat diubah kembali menjadi <strong>Ditolak</strong>.
              </p>
              <?php if (!empty($record->verifier_nama) || !empty($record->verified_at)): ?>
                <div class="small text-muted border-top pt-2">
                  Diverifikasi oleh <strong><?= e($record->verifier_nama ?: 'Admin Prov. (PW DMI)') ?></strong>
                  <?= $record->verified_at ? '<br>' . e(format_tanggal_indo($record->verified_at, TRUE)) : '' ?>
                </div>
              <?php endif; ?>
              <?php if (!empty($record->catatan_verifikasi)): ?>
                <div class="alert alert-light border small text-start mt-3 mb-0">
                  <strong>Catatan:</strong> <?= e($record->catatan_verifikasi) ?>
                </div>
              <?php endif; ?>
            </div>
          <?php else: ?>
            <div class="p-4 rounded-3 border text-center" style="background:#fef2f2; border-color:#fecaca !important;">
              <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:52px;height:52px;background:#dc2626;color:#fff;">
                <i class="fa-solid fa-lock fa-lg"></i>
              </div>
              <h3 class="h6 fw-bold text-danger mb-1">Verifikasi DITOLAK &amp; Terkunci</h3>
              <p class="small text-secondary mb-3">
                Profil ini sudah berstatus <strong>DITOLAK</strong> secara final dan terkunci oleh sistem. Status tidak dapat diubah kembali menjadi <strong>Disetujui</strong>.
              </p>
              <?php if (!empty($record->verifier_nama) || !empty($record->verified_at)): ?>
                <div class="small text-muted border-top pt-2">
                  Diputuskan oleh <strong><?= e($record->verifier_nama ?: 'Admin Prov. (PW DMI)') ?></strong>
                  <?= $record->verified_at ? '<br>' . e(format_tanggal_indo($record->verified_at, TRUE)) : '' ?>
                </div>
              <?php endif; ?>
              <?php if (!empty($record->catatan_verifikasi)): ?>
                <div class="alert alert-light border small text-start mt-3 mb-0">
                  <strong>Alasan Penolakan:</strong> <?= e($record->catatan_verifikasi) ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        <?php else: ?>
          <div class="alert alert-warning small mb-3">
            <i class="fa-solid fa-shield-halved me-1"></i>
            <strong>Perhatian:</strong> Keputusan <strong>Disetujui</strong> maupun <strong>Ditolak</strong> bersifat final dan terkunci (tidak dapat dibalikkan setelah diputuskan).
          </div>
          <form id="formVerifDecision" action="<?= site_url('admin/verifikasi/proses/' . (int)$record->id) ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="decision" id="verifDecisionInput" value="setujui">
            <div class="mb-3">
              <label for="catatanVerif" class="form-label small">Catatan Verifikasi / Alasan Penolakan</label>
              <textarea name="catatan" id="catatanVerif" rows="4" class="form-control" placeholder="Tuliskan rincian hasil verifikasi atau alasan penolakan (wajib jika menolak)..."><?= e($record->catatan_verifikasi) ?></textarea>
              <div id="catatanErr" class="invalid-feedback">Catatan alasan penolakan wajib diisi terlebih dahulu.</div>
            </div>
            <div class="d-grid gap-2">
              <button type="button" id="btnApproveVerif" class="btn btn-adm-primary py-2">
                <i class="fa-solid fa-circle-check me-2"></i>Setujui, Publikasikan &amp; Kunci
              </button>
              <button type="button" id="btnRejectVerif" class="btn btn-outline-danger py-2 fw-semibold">
                <i class="fa-solid fa-circle-xmark me-2"></i>Tolak &amp; Kunci Final
              </button>
            </div>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php if (!$is_locked):
$page_script = '<script>
$(function() {
  $("#btnApproveVerif").on("click", function() {
    $("#catatanVerif").removeClass("is-invalid");
    $("#verifDecisionInput").val("setujui");
    var $f = $("#formVerifDecision");
    $f.attr("data-confirm", "Profil ini akan DISETUJUI, dipublikasikan, dan DIKUNCI sehingga tidak dapat diubah menjadi Ditolak.")
      .attr("data-confirm-title", "Setujui & Kunci Profil?")
      .attr("data-confirm-btn", "Ya, Setujui & Kunci")
      .attr("data-confirm-variant", "primary");
    $f.trigger("submit");
  });
  $("#btnRejectVerif").on("click", function() {
    var note = $("#catatanVerif").val().trim();
    if (!note) {
      $("#catatanVerif").addClass("is-invalid").trigger("focus");
      return;
    }
    $("#catatanVerif").removeClass("is-invalid");
    $("#verifDecisionInput").val("tolak");
    var $f = $("#formVerifDecision");
    $f.attr("data-confirm", "Profil ini akan DITOLAK dan DIKUNCI sehingga tidak dapat diubah menjadi Disetujui.")
      .attr("data-confirm-title", "Tolak & Kunci Profil?")
      .attr("data-confirm-btn", "Ya, Tolak & Kunci")
      .attr("data-confirm-variant", "danger");
    $f.trigger("submit");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
endif; ?>
