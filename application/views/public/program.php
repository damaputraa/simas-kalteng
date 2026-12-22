<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Program PW DMI Prov Kalteng</li>
      </ol>
    </nav>
    <h1 class="h3 fw-bold mb-1"><i class="fa-brands fa-youtube me-2" style="color:#ffe082;"></i>Program PW DMI Prov Kalteng</h1>
    <p class="small opacity-85 mb-0">Katalog program kerja, dokumentasi video YouTube, dan gerakan kemakmuran masjid se-Kalimantan Tengah</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <!-- Category Filter Pills -->
  <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <a href="<?= site_url('program') ?>" class="btn btn-sm rounded-pill <?= ($kategori === '') ? 'btn-simas-teal' : 'btn-simas-frost' ?>">
      Semua Program (<?= count($programs) ?>)
    </a>
    <?php foreach ($categories as $cat): ?>
      <a href="<?= site_url('program?kategori=' . urlencode($cat->kategori)) ?>" class="btn btn-sm rounded-pill <?= ($kategori === $cat->kategori) ? 'btn-simas-teal' : 'btn-simas-frost' ?>">
        <?= e($cat->kategori) ?> <span class="badge bg-white text-dark ms-1"><?= (int)$cat->jml ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <?php if (empty($programs)): ?>
    <div class="alert alert-light border text-center py-5 rounded-4">
      <i class="fa-brands fa-youtube fa-3x text-muted mb-3"></i>
      <h2 class="h5 fw-bold">Belum ada program pada kategori ini</h2>
      <p class="small text-muted mb-0">Program PW DMI Prov Kalteng akan ditampilkan di sini segera setelah dipublikasikan.</p>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($programs as $pr):
        $yt_id = !empty($pr->youtube_id) ? $pr->youtube_id : youtube_id($pr->youtube_url);
        $thumb = youtube_thumb($pr->youtube_url, $pr->thumbnail_path);
      ?>
        <div class="col-md-6 col-lg-4">
          <article class="simas-mosque-card h-100">
            <div class="simas-mosque-thumb position-relative" style="cursor:pointer; height:215px;"
                 data-bs-toggle="modal" data-bs-target="#ytProgramModal"
                 data-yt-id="<?= e($yt_id) ?>" data-yt-title="<?= e($pr->judul) ?>" data-yt-url="<?= e($pr->youtube_url) ?>">
              <img src="<?= e($thumb) ?>" alt="<?= e($pr->judul) ?>" loading="lazy">
              <div class="position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center rounded-circle shadow-lg"
                   style="width:58px;height:58px;background:rgba(220,38,38,0.92);color:#fff;">
                <i class="fa-solid fa-play fa-lg ms-1"></i>
              </div>
              <div class="simas-thumb-badges">
                <span class="badge badge-simas-gold"><?= e($pr->kategori) ?></span>
                <?php if ((int)$pr->is_featured === 1): ?>
                  <span class="badge bg-success"><i class="fa-solid fa-star me-1"></i>Unggulan</span>
                <?php endif; ?>
              </div>
            </div>
            <div class="p-4 d-flex flex-column flex-grow-1">
              <?php if (!empty($pr->tanggal_program)): ?>
                <div class="small text-muted mb-1"><i class="fa-regular fa-calendar me-1"></i><?= e(format_tanggal_indo($pr->tanggal_program)) ?></div>
              <?php endif; ?>
              <h2 class="h5 fw-bold mb-2"><?= e($pr->judul) ?></h2>
              <p class="small text-secondary mb-3 flex-grow-1" style="line-height:1.65;"><?= nl2br(e($pr->deskripsi)) ?></p>
              <div class="d-flex gap-2 pt-3 border-top">
                <button type="button" class="btn btn-simas-teal btn-sm flex-fill"
                        data-bs-toggle="modal" data-bs-target="#ytProgramModal"
                        data-yt-id="<?= e($yt_id) ?>" data-yt-title="<?= e($pr->judul) ?>" data-yt-url="<?= e($pr->youtube_url) ?>">
                  <i class="fa-solid fa-play me-1"></i>Tonton Video
                </button>
                <a href="<?= e($pr->youtube_url) ?>" target="_blank" rel="noopener" class="btn btn-outline-danger btn-sm px-3">
                  <i class="fa-brands fa-youtube me-1"></i>YouTube
                </a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Modal YouTube Player -->
<div class="modal fade" id="ytProgramModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
      <div class="modal-header text-white" style="background:#003d36;">
        <h5 class="modal-title h6 fw-bold" id="ytModalTitle">Video Program PW DMI Prov Kalteng</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0 bg-dark">
        <div class="ratio ratio-16x9">
          <iframe id="ytModalFrame" src="" title="Video Program PW DMI Prov Kalteng" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <span class="small text-muted">PW DMI Prov Kalteng &bull; Jl. G. Obos, Palangka Raya</span>
        <a id="ytModalLink" href="#" target="_blank" rel="noopener" class="btn btn-danger btn-sm"><i class="fa-brands fa-youtube me-1"></i>Buka di YouTube</a>
      </div>
    </div>
  </div>
</div>

<?php
$page_script = '<script>
$(function() {
  $("#ytProgramModal").on("show.bs.modal", function(ev) {
    var $btn = $(ev.relatedTarget);
    var ytId = $btn.data("yt-id");
    $("#ytModalTitle").text($btn.data("yt-title") || "Program PW DMI Prov Kalteng");
    $("#ytModalLink").attr("href", $btn.data("yt-url") || "#");
    if (ytId) {
      $("#ytModalFrame").attr("src", "https://www.youtube-nocookie.com/embed/" + encodeURIComponent(ytId) + "?autoplay=1&rel=0");
    }
  }).on("hidden.bs.modal", function() {
    $("#ytModalFrame").attr("src", "");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
