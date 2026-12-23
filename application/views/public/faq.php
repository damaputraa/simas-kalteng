<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <h1 class="h3 fw-bold mb-1"><i class="fa-solid fa-circle-question me-2" style="color:#ffe082;"></i>Pertanyaan yang Sering Diajukan (FAQ)</h1>
    <p class="small opacity-85 mb-0">Jawaban cepat seputar direktori masjid, pengurus &amp; marbot masjid, pengajuan berkas berjenjang, artikel, dan Tayangan DMI Prov Kalteng</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="mb-4">
        <input type="search" id="faqSearch" class="form-control form-control-lg rounded-4 shadow-sm" placeholder="Ketik kata kunci pertanyaan (misal: pengajuan, marbot, tayangan, alamat)...">
      </div>

      <div class="accordion shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
        <?php foreach ($faqs as $i => $f): ?>
          <div class="accordion-item faq-item border-0 border-bottom">
            <h2 class="accordion-header">
              <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?> fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqItem<?= (int)$f->id ?>">
                <?= e($f->pertanyaan) ?>
              </button>
            </h2>
            <div id="faqItem<?= (int)$f->id ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-secondary small" style="line-height:1.75;">
                <?= nl2br(e($f->jawaban)) ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="text-center mt-4">
        <p class="small text-muted mb-2">Masih memiliki pertanyaan lain?</p>
        <a href="<?= site_url('kontak') ?>" class="btn btn-simas-teal btn-simas-shimmer btn-sm px-4">Hubungi PW DMI Prov Kalteng</a>
      </div>
    </div>
  </div>
</section>

<?php
$page_script = '<script>
$(function() {
  $("#faqSearch").on("input", function() {
    var q = $(this).val().toLowerCase().trim();
    $(".faq-item").each(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(q) !== -1);
    });
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
