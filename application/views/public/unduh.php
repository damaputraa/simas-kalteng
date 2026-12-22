<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <h1 class="h3 fw-bold mb-1"><i class="fa-solid fa-download me-2" style="color:#ffe082;"></i>Unduh Data Masjid &amp; Mushalla Kalteng</h1>
    <p class="small opacity-85 mb-0">Dataset terbuka rumah ibadah terverifikasi se-Kalimantan Tengah dalam format Microsoft Excel (.xlsx) &amp; CSV</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
      <form action="<?= site_url('unduh-data') ?>" method="get" class="row g-3 align-items-end">
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Tipe</label>
          <select name="jenis" class="form-select">
            <option value="">Masjid &amp; Mushalla</option>
            <option value="Masjid" <?= ($filters['jenis'] === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
            <option value="Mushalla" <?= ($filters['jenis'] === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Kabupaten / Kota</label>
          <select name="kabupaten_kota_id" class="form-select">
            <option value="">Seluruh Kalimantan Tengah (14 Kab/Kota)</option>
            <?php foreach ($kabupatens as $k): ?>
              <option value="<?= (int)$k->id ?>" <?= ((int)$filters['kabupaten_kota_id'] === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Tipologi</label>
          <select name="tipologi_id" class="form-select">
            <option value="">Semua Tipologi</option>
            <?php foreach ($tipologis as $t): ?>
              <option value="<?= (int)$t->id ?>" <?= ((int)$filters['tipologi_id'] === (int)$t->id) ? 'selected' : '' ?>><?= e($t->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2 d-grid">
          <button type="submit" class="btn btn-simas-teal">Terapkan</button>
        </div>
      </form>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-4 d-flex flex-column">
          <div class="d-flex align-items-center gap-3 mb-3">
            <span class="simas-kpi-icon" style="background:#e0f2f1; color:#00695c;"><i class="fa-solid fa-file-excel"></i></span>
            <div>
              <h2 class="h5 fw-bold mb-0">Format Microsoft Excel (.xlsx)</h2>
              <small class="text-muted">Siap olah di Excel, LibreOffice &amp; Google Sheets</small>
            </div>
          </div>
          <p class="small text-muted flex-grow-1">Mencakup <strong><?= format_angka($jumlah) ?></strong> baris data terverifikasi lengkap dengan kode registrasi, tipologi, kondisi fisik, alamat, status tanah, kapasitas, dan koordinat GPS.</p>
          <a href="<?= site_url('unduh-data/excel') . ($qs ? '?' . $qs : '') ?>" class="btn btn-simas-teal btn-simas-shimmer py-2">
            <i class="fa-solid fa-download me-2"></i>Unduh Excel (.xlsx)
          </a>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-4 d-flex flex-column">
          <div class="d-flex align-items-center gap-3 mb-3">
            <span class="simas-kpi-icon" style="background:#fff8e1; color:#8b6914;"><i class="fa-solid fa-file-csv"></i></span>
            <div>
              <h2 class="h5 fw-bold mb-0">Format Open Data CSV (.csv)</h2>
              <small class="text-muted">UTF-8 dengan proteksi formula injection</small>
            </div>
          </div>
          <p class="small text-muted flex-grow-1">Cocok untuk integrasi sistem, analisis GIS (QGIS/ArcGIS), maupun pengolahan data statistik dengan <strong><?= format_angka($jumlah) ?></strong> entri terverifikasi.</p>
          <a href="<?= site_url('unduh-data/csv') . ($qs ? '?' . $qs : '') ?>" class="btn btn-simas-gold btn-simas-shimmer py-2">
            <i class="fa-solid fa-download me-2"></i>Unduh CSV (.csv)
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
