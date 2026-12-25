<div class="adm-page-head">
  <div>
    <div class="d-flex align-items-center gap-2 mb-1">
      <span class="badge bg-dark text-warning px-3 py-1"><i class="fa-solid fa-crown me-1"></i>Akses Eksklusif Dewaman</span>
    </div>
    <h1 class="adm-page-title">Kontrol Menu &amp; Fitur Sistem</h1>
    <p class="adm-page-sub">Aktifkan atau nonaktifkan menu dan fitur pada akun <strong>Admin Prov. (PW DMI)</strong>, <strong>Admin Kab/Kota (PD DMI)</strong>, <strong>Admin Masjid</strong>, maupun Portal Publik secara real-time.</p>
  </div>
</div>

<!-- Role Tabs -->
<div class="adm-card mb-4">
  <div class="adm-card-head">
    <div class="adm-pill-tabs">
      <?php foreach ($registry as $rk => $rm):
        $active_cnt = count(array_filter($maps[$rk]));
        $total_cnt  = count($rm['items']);
      ?>
        <a href="<?= site_url('admin/fitur-akses?role=' . urlencode($rk)) ?>" class="adm-pill-tab <?= ($active_tab === $rk) ? 'active' : '' ?>">
          <?= e($rm['label']) ?>
          <span class="badge <?= ($active_cnt === $total_cnt) ? 'badge-simas-emerald' : 'bg-warning-subtle text-dark' ?> ms-1"><?= $active_cnt ?>/<?= $total_cnt ?></span>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="d-flex gap-2">
      <button type="button" id="btnCheckAllFitur" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-check-double text-success"></i>Aktifkan Semua</button>
      <button type="button" id="btnUncheckAllFitur" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-ban text-danger"></i>Nonaktifkan Semua</button>
    </div>
  </div>

  <?php $cur_meta = $registry[$active_tab]; $cur_map = $maps[$active_tab]; ?>
  <div class="adm-card-body">
    <p class="small text-muted mb-3"><?= e($cur_meta['desc']) ?></p>

    <form action="<?= site_url('admin/fitur-akses/simpan') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="role_slug" value="<?= e($active_tab) ?>">

      <?php
      $menu_items = array();
      $exp_items  = array();
      foreach ($cur_meta['items'] as $fkey => $fmeta) {
          if (isset($fmeta['group']) && $fmeta['group'] === 'export_import') {
              $exp_items[$fkey] = $fmeta;
          } else {
              $menu_items[$fkey] = $fmeta;
          }
      }
      ?>

      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="small fw-bold text-uppercase text-muted" style="letter-spacing:0.05em;"><i class="fa-solid fa-bars me-1 text-success"></i>Menu &amp; Modul Utama</div>
      </div>
      <div class="row g-3">
        <?php foreach ($menu_items as $fkey => $fmeta):
          $is_on = !empty($cur_map[$fkey]);
        ?>
          <div class="col-md-6 col-xl-4">
            <label class="adm-feature-card d-flex align-items-start gap-3 p-3 rounded-3 border h-100 <?= $is_on ? 'is-on' : 'is-off' ?>" style="cursor:pointer;">
              <span class="adm-stat-icon <?= $is_on ? 'emerald' : 'rose' ?>" style="width:40px;height:40px;">
                <i class="<?= e($fmeta['icon']) ?>"></i>
              </span>
              <div class="flex-grow-1 min-w-0">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                  <span class="fw-bold small text-dark"><?= e($fmeta['label']) ?></span>
                  <div class="form-check form-switch m-0">
                    <input class="form-check-input adm-fitur-chk" type="checkbox" name="features[]" value="<?= e($fkey) ?>" <?= $is_on ? 'checked' : '' ?>>
                  </div>
                </div>
                <div class="text-muted" style="font-size:0.76rem;line-height:1.45;"><?= e($fmeta['desc']) ?></div>
                <div class="mt-2">
                  <span class="badge adm-fitur-badge <?= $is_on ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                    <?= $is_on ? 'Aktif' : 'Dinonaktifkan' ?>
                  </span>
                </div>
              </div>
            </label>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($exp_items)): ?>
        <div class="mt-4 pt-4 border-top">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
              <div class="small fw-bold text-uppercase text-dark" style="letter-spacing:0.05em;"><i class="fa-solid fa-file-arrow-down me-1 text-primary"></i>Fitur Unduh Data (Excel, PDF), Import Excel &amp; Export Laporan</div>
              <div class="text-muted" style="font-size:0.76rem;">Secara default fitur unduh/import/export di bawah ini disembunyikan. Aktifkan per menu bila diperlukan.</div>
            </div>
          </div>
          <div class="row g-3">
            <?php foreach ($exp_items as $fkey => $fmeta):
              $is_on = !empty($cur_map[$fkey]);
            ?>
              <div class="col-md-6 col-xl-4">
                <label class="adm-feature-card d-flex align-items-start gap-3 p-3 rounded-3 border h-100 <?= $is_on ? 'is-on' : 'is-off' ?>" style="cursor:pointer;">
                  <span class="adm-stat-icon <?= $is_on ? 'emerald' : 'rose' ?>" style="width:40px;height:40px;">
                    <i class="<?= e($fmeta['icon']) ?>"></i>
                  </span>
                  <div class="flex-grow-1 min-w-0">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                      <span class="fw-bold small text-dark"><?= e($fmeta['label']) ?></span>
                      <div class="form-check form-switch m-0">
                        <input class="form-check-input adm-fitur-chk" type="checkbox" name="features[]" value="<?= e($fkey) ?>" <?= $is_on ? 'checked' : '' ?>>
                      </div>
                    </div>
                    <div class="text-muted" style="font-size:0.76rem;line-height:1.45;"><?= e($fmeta['desc']) ?></div>
                    <div class="mt-2">
                      <span class="badge adm-fitur-badge <?= $is_on ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                        <?= $is_on ? 'Aktif' : 'Disembunyikan' ?>
                      </span>
                    </div>
                  </div>
                </label>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="pt-4 mt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="small text-muted"><i class="fa-solid fa-circle-info me-1 text-primary"></i>Menu yang dinonaktifkan akan otomatis disembunyikan dari sidebar dan diblokir (403) jika diakses langsung. Akun Dewaman tetap memiliki akses penuh.</div>
        <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-floppy-disk"></i>Simpan Pengaturan Fitur</button>
      </div>
    </form>
  </div>
</div>

<!-- Zona Khusus Dewaman: Kosongkan Data Operasional -->
<div class="adm-card border-danger">
  <div class="adm-card-head" style="background:#fef2f2 !important; border-bottom-color:#fecaca !important;">
    <h2 class="adm-card-title text-danger"><i class="fa-solid fa-triangle-exclamation"></i>Kosongkan Data Operasional (Mulai Bersih)</h2>
  </div>
  <div class="adm-card-body">
    <p class="small text-secondary mb-3">
      Gunakan fitur ini apabila database masih memuat data contoh/dummy dan Anda ingin mengosongkan seluruh isi data operasional
      (Masjid/Mushalla, SDM, Kas, Kegiatan, Pengajuan, Pengumuman, Berita, Artikel, Tayangan, dan akun demo Admin Masjid) agar <strong>Admin Kab/Kota</strong> &amp; <strong>Admin Prov. (PW DMI)</strong> dapat mengisi data asli dari nol.
      <br><strong>Master Data</strong> (14 Kab/Kota, Kecamatan, Kelurahan, Tipologi, Fasilitas, Status Tanah, FAQ) serta akun <strong>Dewaman, Admin Prov., dan PD DMI Kab/Kota</strong> tetap dipertahankan.
    </p>
    <form action="<?= site_url('admin/fitur-akses/reset-data') ?>" method="post" class="row g-2 align-items-end" data-confirm="PERINGATAN: Seluruh data Masjid, SDM, Kas, Kegiatan, Pengajuan, Berita, Artikel, dan akun Admin Masjid akan dihapus permanen!" data-confirm-title="Kosongkan Seluruh Data Operasional?" data-confirm-btn="Ya, Kosongkan Sekarang">
      <?= csrf_field() ?>
      <div class="col-sm-6 col-md-4">
        <label class="form-label small fw-semibold">Ketik <code>KOSONGKAN</code> untuk konfirmasi</label>
        <input type="text" name="konfirmasi" class="form-control form-control-sm font-monospace" placeholder="KOSONGKAN" required>
      </div>
      <div class="col-sm-6 col-md-4">
        <button type="submit" class="btn btn-danger btn-sm px-3 py-2"><i class="fa-solid fa-broom me-1"></i>Kosongkan Data Operasional</button>
      </div>
    </form>
  </div>
</div>

<?php
$page_script = '<script>
$(function() {
  function syncCard($chk) {
    var on = $chk.is(":checked");
    var $card = $chk.closest(".adm-feature-card");
    $card.toggleClass("is-on", on).toggleClass("is-off", !on);
    $card.find(".adm-stat-icon").toggleClass("emerald", on).toggleClass("rose", !on);
    $card.find(".adm-fitur-badge")
      .toggleClass("bg-success-subtle text-success", on)
      .toggleClass("bg-danger-subtle text-danger", !on)
      .text(on ? "Aktif" : "Dinonaktifkan");
  }
  $(".adm-fitur-chk").on("change", function() { syncCard($(this)); });
  $("#btnCheckAllFitur").on("click", function() { $(".adm-fitur-chk").prop("checked", true).each(function(){ syncCard($(this)); }); });
  $("#btnUncheckAllFitur").on("click", function() { $(".adm-fitur-chk").prop("checked", false).each(function(){ syncCard($(this)); }); });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
