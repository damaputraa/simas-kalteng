<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <h1 class="h3 fw-bold mb-1"><i class="fa-solid fa-newspaper me-2" style="color:#ffe082;"></i>Info Terkini SIMAS Kalimantan Tengah</h1>
    <p class="small opacity-85 mb-0">Berita, pengumuman resmi, dan panduan layanan kemasjidan Provinsi Kalimantan Tengah</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row g-3 align-items-center mb-4">
    <div class="col-md-7 d-flex flex-wrap gap-1">
      <a href="<?= site_url('info-terkini') ?>" class="btn btn-sm <?= $kategori === '' ? 'btn-simas-teal' : 'btn-simas-frost' ?>">Semua</a>
      <?php foreach ($kategoris as $k): ?>
        <a href="<?= site_url('info-terkini?kategori=' . urlencode($k->kategori)) ?>" class="btn btn-sm <?= $kategori === $k->kategori ? 'btn-simas-teal' : 'btn-simas-frost' ?>">
          <?= e($k->kategori) ?> (<?= (int)$k->jml ?>)
        </a>
      <?php endforeach; ?>
    </div>
    <div class="col-md-5">
      <form action="<?= site_url('info-terkini') ?>" method="get" class="input-group input-group-sm">
        <?php if ($kategori !== ''): ?><input type="hidden" name="kategori" value="<?= e($kategori) ?>"><?php endif; ?>
        <input type="text" name="q" class="form-control" value="<?= e($q) ?>" placeholder="Cari judul berita...">
        <button class="btn btn-simas-teal" type="submit"><i class="fa-solid fa-search"></i></button>
      </form>
    </div>
  </div>

  <?php if (empty($items)): ?>
    <div class="alert alert-light border text-center py-5 rounded-4">Belum ada berita sesuai filter pencarian.</div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($items as $b): ?>
        <div class="col-md-6 col-lg-4">
          <article class="simas-mosque-card">
            <div class="simas-mosque-thumb">
              <img src="<?= e(foto_url($b->gambar)) ?>" alt="<?= e($b->judul) ?>" loading="lazy">
              <div class="simas-thumb-badges"><span class="badge badge-simas-gold"><?= e($b->kategori) ?></span></div>
            </div>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <div class="small text-muted mb-1"><i class="fa-regular fa-calendar me-1"></i><?= e(format_tanggal_indo($b->published_at)) ?></div>
              <h2 class="h6 fw-bold mb-2">
                <a href="<?= site_url('info-terkini/' . e($b->slug)) ?>" class="text-decoration-none text-dark"><?= e($b->judul) ?></a>
              </h2>
              <p class="small text-muted mb-3 flex-grow-1"><?= e($b->ringkasan) ?></p>
              <a href="<?= site_url('info-terkini/' . e($b->slug)) ?>" class="small fw-bold text-decoration-none" style="color:#005f54;">Baca Selengkapnya &rarr;</a>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
      <nav class="mt-4">
        <ul class="pagination justify-content-center">
          <?php for ($p = 1; $p <= $pages; $p++): ?>
            <li class="page-item <?= $p === $page ? 'active' : '' ?>">
              <a class="page-link" href="<?= site_url('info-terkini?' . http_build_query(array('kategori' => $kategori, 'q' => $q, 'page' => $p))) ?>"><?= $p ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>
