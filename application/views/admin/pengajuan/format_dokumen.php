<?php
$is_super = is_prov_admin($current_user->role_slug);
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $is_super ? 'Link Template Google Drive (Format Pengajuan &amp; LPJ)' : 'Unduh Format Pengajuan &amp; Format LPJ' ?></h1>
    <p class="adm-page-sub">
      <?= $is_super
        ? 'Unggah tautan Google Drive berisi format template sesuai kategori pengajuan dan format LPJ. Link yang ditambahkan otomatis tampil dan dapat diklik oleh Admin Kab/Kota &amp; Admin Masjid.'
        : 'Klik tautan Google Drive di bawah untuk mengunduh format resmi pengajuan dan format LPJ dari Admin Prov. (PW DMI).' ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/pengajuan') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali ke Pengajuan</a>
  </div>
</div>

<div class="row g-4">
  <?php if ($is_super): ?>
    <div class="col-lg-4">
      <div class="adm-card sticky-lg-top" style="top:84px;">
        <div class="adm-card-head">
          <h2 class="adm-card-title" id="tplFormHeading"><i class="fa-brands fa-google-drive text-success"></i>Tambah Link Template</h2>
        </div>
        <div class="adm-card-body">
          <form action="<?= site_url('admin/pengajuan/template-simpan') ?>" method="post" class="d-grid gap-3 small">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="tplId" value="0">
            <input type="hidden" name="redirect_to" value="format_dokumen">
            <div>
              <label class="form-label fw-semibold">Jenis Dokumen <span class="text-danger">*</span></label>
              <select name="jenis_dokumen" id="tplJenis" class="form-select form-select-sm" required>
                <option value="format_pengajuan">Format Pengajuan</option>
                <option value="format_lpj">Format LPJ</option>
              </select>
            </div>
            <div>
              <label class="form-label fw-semibold">Kategori Pengajuan <span class="text-danger">*</span></label>
              <select name="kategori" id="tplKategori" class="form-select form-select-sm" required>
                <?php foreach ($categories as $cat):
                  if ($cat === 'Pengajuan Lainnya') continue;
                ?>
                  <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                <?php endforeach; ?>
                <option value="Pengajuan Lainnya">Pengajuan Lainnya (Ketik Manual)</option>
              </select>
              <input type="text" name="kategori_custom" id="tplKatCustom" class="form-control form-control-sm mt-2 d-none" placeholder="Ketik kategori pengajuan secara manual...">
            </div>
            <div>
              <label class="form-label fw-semibold">Judul Template <span class="text-danger">*</span></label>
              <input type="text" name="judul" id="tplJudul" class="form-control form-control-sm" placeholder="Contoh: Format Proposal Bantuan Rehabilitasi" required>
            </div>
            <div>
              <label class="form-label fw-semibold">Link Google Drive <span class="text-danger">*</span></label>
              <input type="url" name="gdrive_url" id="tplUrl" class="form-control form-control-sm" placeholder="https://drive.google.com/drive/folders/..." required>
              <div class="form-text">Salin tautan folder atau file Google Drive (pastikan akses publik/link aktif).</div>
            </div>
            <div>
              <label class="form-label fw-semibold">Keterangan Singkat</label>
              <textarea name="keterangan" id="tplKet" rows="2" class="form-control form-control-sm" placeholder="Catatan isi dokumen/panduan pengisian..."></textarea>
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-adm-primary btn-sm flex-fill py-2"><i class="fa-solid fa-floppy-disk"></i>Simpan Link</button>
              <button type="button" id="btnResetTpl" class="btn btn-adm-ghost btn-sm d-none">Batal</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <div class="<?= $is_super ? 'col-lg-8' : 'col-12' ?>">
    <!-- Daftar Format Pengajuan -->
    <div class="adm-card mb-4">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-file-lines text-success"></i>Format Template Pengajuan (<?= count($tpl_pengajuan) ?>)</h2>
      </div>
      <div class="adm-card-body">
        <?php if (empty($tpl_pengajuan)): ?>
          <div class="adm-empty py-4"><div class="small">Belum ada link template Format Pengajuan.</div></div>
        <?php else: ?>
          <div class="row g-3">
            <?php foreach ($tpl_pengajuan as $tp): ?>
              <div class="col-md-6">
                <div class="p-3 rounded-3 border h-100 d-flex flex-column justify-content-between" style="background:#f8fbfa; border-left:4px solid #059669 !important;">
                  <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                      <span class="badge badge-simas-emerald"><?= e($tp->kategori) ?></span>
                      <small class="text-muted" style="font-size:0.72rem;"><?= e(format_tanggal_indo($tp->updated_at)) ?></small>
                    </div>
                    <h3 class="h6 fw-bold text-dark mb-1"><?= e($tp->judul) ?></h3>
                    <?php if (!empty($tp->keterangan)): ?>
                      <p class="small text-muted mb-2"><?= e($tp->keterangan) ?></p>
                    <?php endif; ?>
                  </div>
                  <div class="pt-2 mt-2 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a href="<?= e($tp->gdrive_url) ?>" target="_blank" rel="noopener" class="btn btn-adm-primary btn-sm">
                      <i class="fa-brands fa-google-drive"></i>Buka / Unduh Google Drive
                    </a>
                    <?php if ($is_super): ?>
                      <div class="d-inline-flex gap-1">
                        <button type="button" class="btn btn-adm-ghost adm-action-btn btn-edit-tpl"
                          data-id="<?= (int)$tp->id ?>"
                          data-jenis="<?= e($tp->jenis_dokumen) ?>"
                          data-kategori="<?= e($tp->kategori) ?>"
                          data-judul="<?= e($tp->judul) ?>"
                          data-url="<?= e($tp->gdrive_url) ?>"
                          data-ket="<?= e($tp->keterangan) ?>" title="Edit">
                          <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="<?= site_url('admin/pengajuan/template-hapus/' . (int)$tp->id) ?>" method="post" class="d-inline" data-confirm="Hapus link template ini?">
                          <?= csrf_field() ?>
                          <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                        </form>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Daftar Format LPJ -->
    <div class="adm-card">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-file-circle-check text-primary"></i>Format Template LPJ (<?= count($tpl_lpj) ?>)</h2>
      </div>
      <div class="adm-card-body">
        <?php if (empty($tpl_lpj)): ?>
          <div class="adm-empty py-4"><div class="small">Belum ada link template Format LPJ.</div></div>
        <?php else: ?>
          <div class="row g-3">
            <?php foreach ($tpl_lpj as $tl): ?>
              <div class="col-md-6">
                <div class="p-3 rounded-3 border h-100 d-flex flex-column justify-content-between" style="background:#f5faff; border-left:4px solid #0284c7 !important;">
                  <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                      <span class="badge badge-simas-teal"><?= e($tl->kategori) ?></span>
                      <small class="text-muted" style="font-size:0.72rem;"><?= e(format_tanggal_indo($tl->updated_at)) ?></small>
                    </div>
                    <h3 class="h6 fw-bold text-dark mb-1"><?= e($tl->judul) ?></h3>
                    <?php if (!empty($tl->keterangan)): ?>
                      <p class="small text-muted mb-2"><?= e($tl->keterangan) ?></p>
                    <?php endif; ?>
                  </div>
                  <div class="pt-2 mt-2 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a href="<?= e($tl->gdrive_url) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">
                      <i class="fa-brands fa-google-drive me-1"></i>Buka / Unduh Format LPJ
                    </a>
                    <?php if ($is_super): ?>
                      <div class="d-inline-flex gap-1">
                        <button type="button" class="btn btn-adm-ghost adm-action-btn btn-edit-tpl"
                          data-id="<?= (int)$tl->id ?>"
                          data-jenis="<?= e($tl->jenis_dokumen) ?>"
                          data-kategori="<?= e($tl->kategori) ?>"
                          data-judul="<?= e($tl->judul) ?>"
                          data-url="<?= e($tl->gdrive_url) ?>"
                          data-ket="<?= e($tl->keterangan) ?>" title="Edit">
                          <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="<?= site_url('admin/pengajuan/template-hapus/' . (int)$tl->id) ?>" method="post" class="d-inline" data-confirm="Hapus link template LPJ ini?">
                          <?= csrf_field() ?>
                          <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                        </form>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php if ($is_super):
$page_script = '<script>
$(function() {
  function syncKat() {
    var v = $("#tplKategori").val();
    var show = (v === "__lainnya__" || v === "Pengajuan Lainnya");
    $("#tplKatCustom").toggleClass("d-none", !show).prop("required", show);
  }
  $("#tplKategori").on("change", syncKat);

  $(".btn-edit-tpl").on("click", function() {
    var $b = $(this);
    $("#tplId").val($b.data("id"));
    $("#tplJenis").val($b.data("jenis"));
    var kat = String($b.data("kategori") || "");
    if ($("#tplKategori option[value=\"" + kat.replace(/"/g, "\\\"") + "\"]").length && kat !== "Pengajuan Lainnya") {
      $("#tplKategori").val(kat);
      $("#tplKatCustom").val("").addClass("d-none").prop("required", false);
    } else {
      $("#tplKategori").val("Pengajuan Lainnya");
      $("#tplKatCustom").val(kat === "Pengajuan Lainnya" ? "" : kat).removeClass("d-none").prop("required", true);
    }
    $("#tplJudul").val($b.data("judul"));
    $("#tplUrl").val($b.data("url"));
    $("#tplKet").val($b.data("ket"));
    $("#tplFormHeading").html("<i class=\"fa-solid fa-pen text-warning\"></i>Edit Link Template");
    $("#btnResetTpl").removeClass("d-none");
    AdminUI.flashCard("#tplId");
  });

  $("#btnResetTpl").on("click", function() {
    $("#tplId").val("0");
    $("#tplJenis").val("format_pengajuan");
    $("#tplKategori").prop("selectedIndex", 0);
    $("#tplKatCustom").val("").addClass("d-none").prop("required", false);
    $("#tplJudul, #tplUrl, #tplKet").val("");
    $("#tplFormHeading").html("<i class=\"fa-brands fa-google-drive text-success\"></i>Tambah Link Template");
    $(this).addClass("d-none");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
endif; ?>
