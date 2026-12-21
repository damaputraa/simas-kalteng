<section class="simas-page-banner">
  <div class="container">
    <h1 class="h3 fw-bold mb-1"><i class="fa-solid fa-qrcode me-2 text-warning"></i>Cek Nomor ID Registrasi SIMAS</h1>
    <p class="small opacity-85 mb-0">Validasi keterdaftaran resmi Masjid dan Mushalla di Provinsi Kalimantan Tengah</p>
  </div>
</section>

<section class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
          <form action="<?= site_url('profil/cek-id') ?>" method="get" class="row g-2">
            <div class="col-sm-9">
              <input type="text" name="nomor_id" class="form-control font-monospace" value="<?= e($nomor_id) ?>" placeholder="Masukkan Nomor ID SIMAS, misal: 01.1.21.01.01.000001" required>
            </div>
            <div class="col-sm-3 d-grid">
              <button type="submit" class="btn btn-simas-emerald">
                <i class="fa-solid fa-search me-1"></i>Cek ID
              </button>
            </div>
          </form>
        </div>
      </div>

      <?php if ($searched): ?>
        <?php if ($result): ?>
          <div class="card border-0 shadow-sm rounded-4 border-top border-4 border-success">
            <div class="card-body p-4">
              <div class="d-flex align-items-center gap-2 text-success fw-bold mb-3">
                <i class="fa-solid fa-circle-check fa-lg"></i>
                <span>TERDAFTAR &amp; TERVERIFIKASI RESMI DI SIMAS KALIMANTAN TENGAH</span>
              </div>
              <h2 class="h4 fw-bold mb-1"><?= e($result->nama) ?></h2>
              <div class="mb-3">
                <span class="badge-simas-id me-2"><?= e($result->nomor_id_simas) ?></span>
                <?= badge_tipologi($result->tipologi_nama, $result->tipologi_badge) ?>
              </div>
              <p class="small text-muted mb-3">
                <i class="fa-solid fa-location-dot text-success me-1"></i>
                <?= e($result->alamat) ?>, <?= e($result->kelurahan_nama) ?>, Kec. <?= e($result->kecamatan_nama) ?>, <?= e($result->kabupaten_nama) ?>
              </p>
              <div class="d-flex gap-2">
                <a href="<?= site_url('profil/detail/' . (int)$result->id) ?>" class="btn btn-simas-emerald btn-sm">
                  <i class="fa-solid fa-eye me-1"></i>Lihat Profil Lengkap
                </a>
                <a href="<?= site_url('profil/cetak/' . (int)$result->id) ?>" target="_blank" class="btn btn-outline-success btn-sm">
                  <i class="fa-solid fa-file-pdf me-1"></i>Cetak Profil PDF
                </a>
              </div>
            </div>
          </div>
        <?php else: ?>
          <div class="alert alert-warning rounded-4 border-0 shadow-sm">
            <h3 class="h6 fw-bold"><i class="fa-solid fa-triangle-exclamation me-2"></i>Nomor ID Tidak Ditemukan</h3>
            <p class="small mb-0">Nomor ID <code><?= e($nomor_id) ?></code> belum terdaftar atau masih dalam proses verifikasi di SIMAS Kalimantan Tengah. Pastikan format penulisan sudah benar.</p>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
