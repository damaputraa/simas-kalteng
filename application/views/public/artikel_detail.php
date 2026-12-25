<?php
$article_url = site_url('artikel/' . e($item->slug));
$share_text  = urlencode($item->judul . ' — Artikel PW DMI Prov Kalteng ' . $article_url);
$author_ini  = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $item->penulis), 0, 2) ?: 'DM');
?>

<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('artikel') ?>" class="text-warning text-decoration-none">Artikel</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Baca Artikel</li>
      </ol>
    </nav>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
      <span class="badge badge-simas-gold px-3 py-1"><?= e($item->kategori) ?></span>
      <span class="badge bg-white bg-opacity-10 text-white border border-light border-opacity-25"><i class="fa-regular fa-clock me-1"></i><?= (int)$item->waktu_baca ?> menit baca</span>
      <span class="badge bg-white bg-opacity-10 text-white border border-light border-opacity-25"><i class="fa-regular fa-eye me-1"></i><?= format_angka($item->views) ?> dibaca</span>
    </div>
    <h1 class="h2 fw-bold mb-2" style="max-width:900px; line-height:1.3;"><?= e($item->judul) ?></h1>
    <div class="d-flex flex-wrap align-items-center gap-3 small opacity-90">
      <div>
        <div><i class="fa-solid fa-user-pen me-1 text-warning"></i><strong><?= e($item->penulis) ?></strong></div>
        <div class="opacity-85" style="font-size:0.78rem;"><i class="fa-solid <?= !empty($item->masjid_nama) ? 'fa-mosque' : 'fa-building' ?> me-1 text-warning"></i><?= e(artikel_asal_label($item)) ?></div>
      </div>
      <span><i class="fa-regular fa-calendar me-1 text-warning"></i><?= e(format_tanggal_indo($item->published_at, TRUE)) ?></span>
    </div>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4 my-lg-5">
  <div class="row g-4">
    <div class="col-lg-8">
      <article class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <?php if (!empty($item->gambar)): ?>
          <div class="position-relative" style="max-height:440px; overflow:hidden;">
            <img src="<?= e(foto_url($item->gambar)) ?>" class="w-100" style="max-height:440px; object-fit:cover;" alt="<?= e($item->judul) ?>">
          </div>
        <?php endif; ?>

        <div class="card-body p-4 p-lg-5">
          <?php if (!empty($item->ringkasan)): ?>
            <p class="lead fw-semibold text-dark mb-4 pb-3 border-bottom" style="font-size:1.06rem; line-height:1.7;">
              <?= e($item->ringkasan) ?>
            </p>
          <?php endif; ?>

          <div class="simas-article-prose">
            <?php
            $paragraphs = preg_split('/\R{2,}/', trim((string)$item->isi));
            foreach ($paragraphs as $para):
              $para = trim($para);
              if ($para === '') continue;
            ?>
              <p><?= nl2br(e($para)) ?></p>
            <?php endforeach; ?>
          </div>

          <!-- Author & Share Footer -->
          <div class="mt-5 pt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
              <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white" style="width:44px;height:44px;background:linear-gradient(135deg,#00897b,#004d44);"><?= e($author_ini) ?></span>
              <div>
                <div class="fw-bold text-dark small"><?= e($item->penulis) ?></div>
                <div class="text-success fw-semibold" style="font-size:0.76rem;"><i class="fa-solid <?= !empty($item->masjid_nama) ? 'fa-mosque' : 'fa-building' ?> me-1"></i><?= e(artikel_asal_label($item)) ?></div>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <a href="https://wa.me/?text=<?= $share_text ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm px-3">
                <i class="fa-brands fa-whatsapp me-1"></i>Bagikan
              </a>
              <button type="button" class="btn btn-simas-frost btn-sm px-3" data-copy-text="<?= e($article_url) ?>">
                <i class="fa-solid fa-link me-1"></i>Salin Link
              </button>
              <a href="<?= site_url('artikel') ?>" class="btn btn-outline-secondary btn-sm px-3">&larr; Semua Artikel</a>
            </div>
          </div>
        </div>
      </article>
    </div>

    <!-- Sidebar Artikel Lainnya -->
    <div class="col-lg-4">
      <div class="sticky-lg-top" style="top:96px;">
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
          <div class="card-header bg-white py-3 fw-bold" style="color:#004d44;">
            <i class="fa-solid fa-book-open-reader me-2 text-success"></i>Artikel Lainnya
          </div>
          <div class="list-group list-group-flush">
            <?php foreach ($lainnya as $l): if ((int)$l->id === (int)$item->id) continue; ?>
              <a href="<?= site_url('artikel/' . e($l->slug)) ?>" class="list-group-item list-group-item-action py-3 px-3">
                <div class="d-flex gap-3 align-items-start">
                  <img src="<?= e(foto_url($l->gambar)) ?>" alt="" class="rounded-3 flex-shrink-0 border" style="width:74px;height:56px;object-fit:cover;">
                  <div class="min-w-0">
                    <span class="badge badge-simas-emerald mb-1" style="font-size:0.68rem;"><?= e($l->kategori) ?></span>
                    <div class="fw-bold small text-dark" style="line-height:1.35;"><?= e($l->judul) ?></div>
                    <small class="text-muted" style="font-size:0.72rem;"><?= e(format_tanggal_indo($l->published_at)) ?></small>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background:linear-gradient(135deg,#003d36,#00695c);">
          <h3 class="h6 fw-bold mb-2"><i class="fa-brands fa-youtube me-2 text-warning"></i>Tonton Tayangan DMI</h3>
          <p class="small opacity-85 mb-3">Saksikan video dokumentasi pembinaan takmir, penataan akustik, dan kemakmuran masjid se-Kalimantan Tengah.</p>
          <a href="<?= site_url('tayangan') ?>" class="btn btn-simas-gold btn-sm w-100">Buka Tayangan DMI &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</section>
