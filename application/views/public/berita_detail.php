<?php
$news_url   = site_url('info-terkini/' . e($item->slug));
$share_text = urlencode($item->judul . ' — PW DMI Prov Kalteng ' . $news_url);
?>
<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('info-terkini') ?>" class="text-warning text-decoration-none">Info Terkini</a></li>
        <li class="breadcrumb-item active text-white">Detail Berita</li>
      </ol>
    </nav>
    <span class="badge badge-simas-gold px-3 py-1 mb-2"><?= e($item->kategori) ?></span>
    <h1 class="h2 fw-bold mb-2" style="max-width:880px; line-height:1.3;"><?= e($item->judul) ?></h1>
    <small class="opacity-90"><i class="fa-regular fa-calendar me-1 text-warning"></i>Dipublikasikan <?= e(format_tanggal_indo($item->published_at, TRUE)) ?></small>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4 my-lg-5">
  <div class="row g-4">
    <div class="col-lg-8">
      <article class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <?php if (!empty($item->gambar)): ?>
          <img src="<?= e(foto_url($item->gambar)) ?>" class="w-100" style="max-height:430px; object-fit:cover;" alt="<?= e($item->judul) ?>">
        <?php endif; ?>
        <div class="card-body p-4 p-lg-5">
          <?php if (!empty($item->ringkasan)): ?>
            <p class="lead fw-semibold text-dark mb-4 pb-3 border-bottom" style="font-size:1.05rem; line-height:1.7;">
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

          <hr class="my-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="<?= site_url('info-terkini') ?>" class="btn btn-simas-frost btn-sm px-3">&larr; Kembali ke Info Terkini</a>
            <div class="d-flex gap-2">
              <a href="https://wa.me/?text=<?= $share_text ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm px-3"><i class="fa-brands fa-whatsapp me-1"></i>Bagikan</a>
              <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-copy-text="<?= e($news_url) ?>"><i class="fa-solid fa-link me-1"></i>Salin Link</button>
            </div>
          </div>
        </div>
      </article>
    </div>

    <div class="col-lg-4">
      <div class="sticky-lg-top" style="top:96px;">
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
          <div class="card-header bg-white py-3 fw-bold" style="color:#004d44;">
            <i class="fa-solid fa-newspaper me-2 text-success"></i>Berita Lainnya
          </div>
          <div class="list-group list-group-flush">
            <?php foreach ($lainnya as $l): if ((int)$l->id === (int)$item->id) continue; ?>
              <a href="<?= site_url('info-terkini/' . e($l->slug)) ?>" class="list-group-item list-group-item-action py-3 px-3">
                <div class="d-flex gap-3 align-items-start">
                  <img src="<?= e(foto_url($l->gambar)) ?>" alt="" class="rounded-3 flex-shrink-0 border" style="width:70px;height:54px;object-fit:cover;">
                  <div class="min-w-0">
                    <div class="fw-semibold small text-dark" style="line-height:1.35;"><?= e($l->judul) ?></div>
                    <small class="text-muted" style="font-size:0.72rem;"><?= e(format_tanggal_indo($l->published_at)) ?></small>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
          <h3 class="h6 fw-bold mb-2" style="color:#004d44;"><i class="fa-solid fa-book-open me-2 text-success"></i>Baca Artikel Kemasjidan</h3>
          <p class="small text-muted mb-3">Telusuri artikel mendalam seputar tata kelola masjid, imam &amp; marbot, dan keuangan masjid.</p>
          <a href="<?= site_url('artikel') ?>" class="btn btn-simas-teal btn-sm w-100">Lihat Semua Artikel &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</section>
