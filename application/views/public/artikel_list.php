<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Artikel</li>
      </ol>
    </nav>
    <h1 class="h2 fw-bold mb-1"><i class="fa-solid fa-book-open me-2" style="color:#ffe082;"></i>Artikel &amp; Wawasan Kemasjidan</h1>
    <p class="small opacity-90 mb-0" style="max-width:680px;">Kumpulan artikel mendalam, panduan tata kelola takmir, pembinaan imam &amp; marbot, serta gagasan kemakmuran masjid PW DMI Prov Kalteng.</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4 my-lg-5">
  <!-- Filter & Live Search Bar -->
  <div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
      <div class="row g-3 align-items-center">
        <div class="col-lg-8 d-flex flex-wrap gap-2">
          <a href="<?= site_url('artikel') ?>" class="btn btn-sm rounded-pill px-3 <?= ($kategori === '') ? 'btn-simas-teal' : 'btn-simas-frost' ?>">
            Semua Artikel <span class="badge bg-white text-dark ms-1"><?= (int)$total ?></span>
          </a>
          <?php foreach ($kategoris as $k): ?>
            <a href="<?= site_url('artikel?kategori=' . urlencode($k->kategori)) ?>" class="btn btn-sm rounded-pill px-3 <?= ($kategori === $k->kategori) ? 'btn-simas-teal' : 'btn-simas-frost' ?>">
              <?= e($k->kategori) ?> <span class="badge bg-white text-dark ms-1"><?= (int)$k->jml ?></span>
            </a>
          <?php endforeach; ?>
        </div>
        <div class="col-lg-4">
          <form action="<?= site_url('artikel') ?>" method="get" class="input-group input-group-sm">
            <?php if ($kategori !== ''): ?><input type="hidden" name="kategori" value="<?= e($kategori) ?>"><?php endif; ?>
            <input type="search" name="q" class="form-control" value="<?= e($q) ?>" placeholder="Cari judul, penulis, atau topik artikel...">
            <button class="btn btn-simas-teal px-3" type="submit" aria-label="Cari"><i class="fa-solid fa-magnifying-glass"></i></button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php if (empty($items)): ?>
    <div class="card border-0 shadow-sm rounded-4 text-center py-5 px-3">
      <i class="fa-solid fa-book-open fa-3x text-muted mb-3 opacity-50"></i>
      <h2 class="h5 fw-bold">Belum ada artikel yang cocok</h2>
      <p class="small text-muted mb-3">Coba kata kunci lain atau lihat seluruh kategori artikel kami.</p>
      <div><a href="<?= site_url('artikel') ?>" class="btn btn-simas-teal btn-sm px-4">Lihat Semua Artikel</a></div>
    </div>
  <?php else: ?>
    <?php
    $show_featured = ($page === 1 && $kategori === '' && $q === '' && count($items) > 0);
    $lead = $show_featured ? $items[0] : NULL;
    $grid_items = $show_featured ? array_slice($items, 1) : $items;
    ?>

    <!-- Featured Lead Editorial Card -->
    <?php if ($lead): ?>
      <article class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 simas-editorial-lead">
        <div class="row g-0 align-items-stretch">
          <div class="col-lg-6">
            <a href="<?= site_url('artikel/' . e($lead->slug)) ?>" class="d-block h-100 position-relative overflow-hidden" style="min-height:290px;">
              <img src="<?= e(foto_url($lead->gambar)) ?>" alt="<?= e($lead->judul) ?>" class="w-100 h-100" style="object-fit:cover; min-height:290px;">
              <span class="badge badge-simas-gold position-absolute top-0 start-0 m-3 px-3 py-2 shadow-sm">
                <i class="fa-solid fa-star me-1"></i>Artikel Pilihan
              </span>
            </a>
          </div>
          <div class="col-lg-6 d-flex flex-column justify-content-center p-4 p-lg-5 bg-white">
            <div class="d-flex flex-wrap align-items-center gap-2 small mb-2">
              <span class="badge badge-simas-emerald"><?= e($lead->kategori) ?></span>
              <span class="text-muted"><i class="fa-regular fa-clock me-1"></i><?= (int)$lead->waktu_baca ?> menit baca</span>
              <span class="text-muted">&bull;</span>
              <span class="text-muted"><i class="fa-regular fa-calendar me-1"></i><?= e(format_tanggal_indo($lead->published_at)) ?></span>
            </div>
            <h2 class="h3 fw-bold mb-3" style="line-height:1.3;">
              <a href="<?= site_url('artikel/' . e($lead->slug)) ?>" class="text-decoration-none text-dark"><?= e($lead->judul) ?></a>
            </h2>
            <p class="text-secondary mb-4" style="line-height:1.75;"><?= e($lead->ringkasan) ?></p>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 border-top">
              <div class="d-flex align-items-center gap-2 small">
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white" style="width:34px;height:34px;background:#005f54;font-size:0.75rem;">
                  <?= e(strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $lead->penulis), 0, 2) ?: 'DM')) ?>
                </span>
                <div>
                  <div class="fw-bold text-dark lh-1"><?= e($lead->penulis) ?></div>
                  <div class="text-success fw-semibold mt-1" style="font-size:0.74rem;"><i class="fa-solid <?= !empty($lead->masjid_nama) ? 'fa-mosque' : 'fa-building' ?> me-1"></i><?= e(artikel_asal_label($lead)) ?></div>
                  <div class="text-muted" style="font-size:0.72rem;"><i class="fa-regular fa-eye me-1"></i><?= format_angka($lead->views) ?> dibaca</div>
                </div>
              </div>
              <a href="<?= site_url('artikel/' . e($lead->slug)) ?>" class="btn btn-simas-teal btn-simas-shimmer btn-sm px-4 py-2">
                Baca Artikel &rarr;
              </a>
            </div>
          </div>
        </div>
      </article>
    <?php endif; ?>

    <!-- Article Grid -->
    <div class="row g-4">
      <?php foreach ($grid_items as $a): ?>
        <div class="col-md-6 col-lg-4">
          <article class="simas-mosque-card h-100">
            <a href="<?= site_url('artikel/' . e($a->slug)) ?>" class="simas-mosque-thumb d-block">
              <img src="<?= e(foto_url($a->gambar)) ?>" alt="<?= e($a->judul) ?>" loading="lazy">
              <div class="simas-thumb-badges">
                <span class="badge badge-simas-emerald"><?= e($a->kategori) ?></span>
                <span class="badge bg-dark bg-opacity-75 text-white"><i class="fa-regular fa-clock me-1"></i><?= (int)$a->waktu_baca ?> mnt</span>
              </div>
            </a>
            <div class="p-4 d-flex flex-column flex-grow-1">
              <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                <span><i class="fa-regular fa-calendar me-1"></i><?= e(format_tanggal_indo($a->published_at)) ?></span>
                <span><i class="fa-regular fa-eye me-1"></i><?= format_angka($a->views) ?></span>
              </div>
              <h3 class="h5 fw-bold mb-2" style="line-height:1.38;">
                <a href="<?= site_url('artikel/' . e($a->slug)) ?>" class="text-decoration-none text-dark"><?= e($a->judul) ?></a>
              </h3>
              <p class="small text-secondary mb-3 flex-grow-1" style="line-height:1.68;"><?= e($a->ringkasan) ?></p>
              <div class="d-flex justify-content-between align-items-center pt-3 border-top small">
                <div class="min-w-0 pe-2">
                  <div class="fw-semibold text-dark text-truncate"><i class="fa-solid fa-user-pen me-1 text-success"></i><?= e($a->penulis) ?></div>
                  <div class="text-muted text-truncate" style="font-size:0.73rem;"><i class="fa-solid <?= !empty($a->masjid_nama) ? 'fa-mosque' : 'fa-building' ?> me-1 text-warning"></i><?= e(artikel_asal_label($a)) ?></div>
                </div>
                <a href="<?= site_url('artikel/' . e($a->slug)) ?>" class="fw-bold text-decoration-none flex-shrink-0" style="color:#005f54;">Baca &rarr;</a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
      <nav class="mt-5" aria-label="Navigasi halaman artikel">
        <ul class="pagination justify-content-center">
          <?php for ($p = 1; $p <= $pages; $p++): ?>
            <li class="page-item <?= ($p === $page) ? 'active' : '' ?>">
              <a class="page-link" href="<?= site_url('artikel?' . http_build_query(array('kategori' => $kategori, 'q' => $q, 'page' => $p))) ?>"><?= $p ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>
