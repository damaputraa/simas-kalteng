<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <h1 class="h3 fw-bold mb-1"><?= e($judul) ?></h1>
    <p class="small opacity-85 mb-0">Masukkan Kode Tiket pengajuan (contoh: <code>SMS-DEMO0001</code>) untuk memantau status verifikasi</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <?php if (!empty($tiket_baru)): ?>
        <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
          <div class="fw-bold mb-1"><i class="fa-solid fa-circle-check me-1"></i>Pengajuan Berhasil Dikirim!</div>
          <div class="small">Simpan Kode Tiket Anda: <strong class="font-monospace fs-6"><?= e($tiket_baru) ?></strong></div>
        </div>
      <?php endif; ?>

      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
          <form action="<?= site_url($action) ?>" method="get" class="row g-2">
            <div class="col-sm-8">
              <input type="text" name="kode" class="form-control font-monospace text-uppercase" value="<?= e($kode) ?>" placeholder="Masukkan Kode Tiket (mis. SMS-DEMO0001)" required>
            </div>
            <div class="col-sm-4 d-grid">
              <button type="submit" class="btn btn-simas-teal btn-simas-shimmer">
                <i class="fa-solid fa-magnifying-glass me-1"></i>Cek Status
              </button>
            </div>
          </form>
        </div>
      </div>

      <?php if ($searched): ?>
        <?php if ($result): ?>
          <div class="card border-0 shadow-sm rounded-4 border-top border-4 border-success">
            <div class="card-body p-4">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <span class="badge-simas-id fs-6"><?= e($result->kode_tiket) ?></span>
                <?= badge_permohonan($result->status) ?>
              </div>
              <h2 class="h5 fw-bold mb-1"><?= e($result->nama_rumah_ibadah) ?></h2>
              <div class="small text-muted mb-3">
                <?= e($result->jenis) ?><?= $result->tipologi_nama ? ' &bull; ' . e($result->tipologi_nama) : '' ?>
                <?php if ($result->kabupaten_nama): ?>
                  &bull; Kec. <?= e($result->kecamatan_nama) ?>, <?= e($result->kabupaten_nama) ?>
                <?php endif; ?>
              </div>
              <table class="table table-sm small mb-0">
                <tbody>
                  <?php if ($result->jenis_bantuan): ?>
                    <tr><th class="text-muted" style="width:35%;">Kategori Bantuan</th><td class="fw-semibold"><?= e($result->jenis_bantuan) ?></td></tr>
                  <?php endif; ?>
                  <tr><th class="text-muted">Pemohon</th><td><?= e($result->pemohon_nama) ?></td></tr>
                  <tr><th class="text-muted">Tanggal Pengajuan</th><td><?= e(format_tanggal_indo($result->created_at, TRUE)) ?></td></tr>
                  <?php if ($result->handled_at): ?>
                    <tr><th class="text-muted">Terakhir Diproses</th><td><?= e(format_tanggal_indo($result->handled_at, TRUE)) ?></td></tr>
                  <?php endif; ?>
                  <?php if ($result->catatan): ?>
                    <tr><th class="text-muted">Catatan Petugas</th><td class="fw-semibold"><?= e($result->catatan) ?></td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php else: ?>
          <div class="alert alert-warning rounded-4 border-0 shadow-sm">
            <div class="fw-bold"><i class="fa-solid fa-triangle-exclamation me-1"></i>Kode Tiket Tidak Ditemukan</div>
            <p class="small mb-0">Pastikan kode tiket <code><?= e($kode) ?></code> sudah benar dan sesuai dengan jenis layanan.</p>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <div class="text-center mt-4">
        <a href="<?= site_url($form_url) ?>" class="btn btn-simas-frost btn-sm">
          <i class="fa-solid fa-plus me-1"></i>Buat Pengajuan Baru
        </a>
      </div>
    </div>
  </div>
</section>
