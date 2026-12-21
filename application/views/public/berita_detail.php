<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('info-terkini') ?>" class="text-warning text-decoration-none">Info Terkini</a></li>
        <li class="breadcrumb-item active text-white">Detail Berita</li>
      </ol>
    </nav>
    <span class="badge badge-simas-gold mb-2"><?= e($item->kategori) ?></span>
    <h1 class="h3 fw-bold mb-1"><?= e($item->judul) ?></h1>
    <small class="opacity-85"><i class="fa-regular fa-calendar me-1"></i>Dipublikasikan <?= e(format_tanggal_indo($item->published_at, TRUE)) ?></small>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row g-4">
    <div class="col-lg-8">
      <article class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <?php if (!empty($item->gambar)): ?>
          <img src="<?= e(foto_url($item->gambar)) ?>" class="simas-carousel-img" alt="<?= e($item->judul) ?>">
        <?php endif; ?>
        <div class="card-body p-4">
          <div style="line-height:1.85; font-size:0.96rem;" class="text-secondary">
            <?= nl2br(e($item->isi)) ?>
          </div>
          <hr class="my-4">
          <a href="<?= site_url('info-terkini') ?>" class="btn btn-simas-frost btn-sm">&larr; Kembali ke Info Terkini</a>
        </div>
      </article>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white fw-bold" style="color:#004d44;">Berita Lainnya</div>
        <div class="list-group list-group-flush">
          <?php foreach ($lainnya as $l): if ((int)$l->id === (int)$item->id) continue; ?>
            <a href="<?= site_url('info-terkini/' . e($l->slug)) ?>" class="list-group-item list-group-item-action py-3">
              <div class="fw-semibold small text-dark"><?= e($l->judul) ?></div>
              <small class="text-muted"><?= e(format_tanggal_indo($l->published_at)) ?></small>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
