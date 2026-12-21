<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h1 class="h3 fw-bold mb-1"><i class="fa-solid fa-images me-2" style="color:#ffe082;"></i>Galeri Foto Masjid &amp; Mushalla Kalteng</h1>
        <p class="small opacity-85 mb-0">Dokumentasi visual arsitektur rumah ibadah di Provinsi Kalimantan Tengah</p>
      </div>
      <div class="btn-group btn-group-sm">
        <a href="<?= site_url('galeri') ?>" class="btn <?= $jenis === '' ? 'btn-simas-gold' : 'btn-outline-light' ?>">Semua (<?= format_angka($total) ?>)</a>
        <a href="<?= site_url('galeri?jenis=Masjid') ?>" class="btn <?= $jenis === 'Masjid' ? 'btn-simas-gold' : 'btn-outline-light' ?>">Masjid</a>
        <a href="<?= site_url('galeri?jenis=Mushalla') ?>" class="btn <?= $jenis === 'Mushalla' ? 'btn-simas-gold' : 'btn-outline-light' ?>">Mushalla</a>
      </div>
    </div>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <?php if (empty($photos)): ?>
    <div class="alert alert-light border text-center py-5 rounded-4">Belum ada foto dalam galeri.</div>
  <?php else: ?>
    <div class="row g-3 g-lg-4">
      <?php foreach ($photos as $ft): ?>
        <div class="col-sm-6 col-lg-4 col-xl-3">
          <div class="simas-mosque-card">
            <div class="simas-mosque-thumb" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#galeriLightbox"
                 data-src="<?= e(foto_url($ft->file_path)) ?>" data-title="<?= e($ft->nama) ?>"
                 data-caption="<?= e($ft->caption ?: $ft->kabupaten_nama) ?>"
                 data-link="<?= site_url('profil/detail/' . (int)$ft->rumah_ibadah_id) ?>">
              <img src="<?= e(foto_url($ft->file_path)) ?>" alt="<?= e($ft->nama) ?>" loading="lazy">
              <div class="simas-thumb-badges">
                <span class="badge <?= $ft->jenis === 'Mushalla' ? 'badge-simas-gold' : 'badge-simas-emerald' ?>"><?= e($ft->jenis) ?></span>
              </div>
            </div>
            <div class="p-3">
              <div class="fw-bold small text-truncate">
                <a href="<?= site_url('profil/detail/' . (int)$ft->rumah_ibadah_id) ?>" class="text-dark text-decoration-none"><?= e($ft->nama) ?></a>
              </div>
              <div class="text-muted" style="font-size:0.75rem;"><?= e($ft->kabupaten_nama) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
      <nav class="mt-4">
        <ul class="pagination justify-content-center">
          <?php for ($p = 1; $p <= $pages; $p++): ?>
            <li class="page-item <?= $p === $page ? 'active' : '' ?>">
              <a class="page-link" href="<?= site_url('galeri?' . http_build_query(array('jenis' => $jenis, 'page' => $p))) ?>"><?= $p ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>

<!-- Lightbox Modal -->
<div class="modal fade" id="galeriLightbox" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 overflow-hidden border-0 shadow-lg">
      <div class="modal-header text-white" style="background:#003d36;">
        <h5 class="modal-title h6 fw-bold" id="lbTitle"></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0 bg-dark text-center">
        <img id="lbImg" src="" alt="" class="img-fluid" style="max-height:70vh;">
      </div>
      <div class="modal-footer justify-content-between">
        <small id="lbCaption" class="text-muted"></small>
        <a id="lbLink" href="#" class="btn btn-simas-teal btn-sm">Lihat Profil Lengkap &rarr;</a>
      </div>
    </div>
  </div>
</div>

<?php
$page_script = '<script>
$(function() {
  $("#galeriLightbox").on("show.bs.modal", function(ev) {
    var $tr = $(ev.relatedTarget);
    $("#lbImg").attr("src", $tr.data("src"));
    $("#lbTitle").text($tr.data("title"));
    $("#lbCaption").text($tr.data("caption"));
    $("#lbLink").attr("href", $tr.data("link"));
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
