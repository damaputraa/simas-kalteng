<?php
$role     = $current_user->role_slug;
$is_super = is_prov_admin($role);
$is_kab   = ($role === 'admin_kabkota');
$old_kat  = (string)$this->input->post('kategori');
$old_cus  = (string)$this->input->post('kategori_custom');
$old_ri   = (int)$this->input->post('rumah_ibadah_id');
$old_nom  = $this->input->post('nominal_diajukan');
$old_jdl  = (string)$this->input->post('judul');
$old_hp   = $this->input->post('pemohon_hp') !== NULL ? (string)$this->input->post('pemohon_hp') : (string)$current_user->no_hp;
$old_ur   = (string)$this->input->post('uraian');
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $is_kab ? 'Ajukan &amp; Teruskan Berkas ke Provinsi' : 'Buat Pengajuan &amp; Kirim Berkas' ?></h1>
    <p class="adm-page-sub">
      <?= $is_kab
        ? 'Kirim pengajuan beserta berkas dari PD DMI ' . e($current_user->kabupaten_nama) . ' langsung masuk ke Admin Prov. (PW DMI).'
        : 'Kirim pengajuan beserta lampiran berkas secara daring (verifikasi berjenjang PD DMI Kab/Kota &rarr; Admin Prov. PW DMI).' ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <?php if (!empty($tpl_pengajuan)): ?>
      <a href="<?= site_url('admin/pengajuan/format-dokumen') ?>" target="_blank" class="btn btn-adm-secondary btn-sm">
        <i class="fa-solid fa-file-arrow-down"></i><?= e(ui_text('pj_btn_tpl', 'Unduh Template Pengajuan')) ?>
      </a>
    <?php else: ?>
      <a href="<?= site_url('admin/pengajuan/template-default') ?>" class="btn btn-adm-secondary btn-sm">
        <i class="fa-solid fa-file-arrow-down"></i><?= e(ui_text('pj_btn_tpl', 'Unduh Template Pengajuan')) ?>
      </a>
    <?php endif; ?>
    <a href="<?= site_url('admin/pengajuan') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger small mb-4"><ul class="mb-0 ps-3"><?php foreach ($errors as $e_msg): ?><li><?= e($e_msg) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<?php if (!empty($tpl_pengajuan)): ?>
  <div class="alert alert-info small mb-4">
    <div class="fw-bold mb-2"><i class="fa-brands fa-google-drive me-1"></i>Template Format Pengajuan Resmi dari Admin Prov. (PW DMI):</div>
    <div class="d-flex flex-wrap gap-2">
      <?php foreach ($tpl_pengajuan as $tp): ?>
        <a href="<?= e($tp->gdrive_url) ?>" target="_blank" rel="noopener" class="btn btn-light btn-sm border">
          <i class="fa-solid fa-download text-success me-1"></i><strong><?= e($tp->kategori) ?>:</strong> <?= e($tp->judul) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-file-arrow-up text-success"></i>Formulir Pengajuan &amp; Lampiran Berkas</h2>
    <span class="small text-muted">Kolom bertanda <span class="text-danger">*</span> wajib diisi</span>
  </div>
  <div class="adm-card-body">
  <form method="post" enctype="multipart/form-data" class="row g-3">
    <?= csrf_field() ?>

    <?php if ($is_super || $is_kab): ?>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Masjid / Mushalla <?= $is_kab ? '(Wilayah ' . e($current_user->kabupaten_nama) . ')' : '' ?> <span class="text-danger">*</span></label>
        <select name="rumah_ibadah_id" class="form-select adm-select-search" data-search-placeholder="Ketik nama Masjid / Mushalla..." required>
          <option value="">-- Pilih Masjid/Mushalla --</option>
          <?php foreach ($masjids as $m): ?>
            <option value="<?= (int)$m->id ?>" <?= ($old_ri === (int)$m->id) ? 'selected' : '' ?> data-search="<?= e($m->kode_registrasi . ' ' . $m->kabupaten_nama) ?>">[<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php elseif ($my_masjid): ?>
      <div class="col-12">
        <div class="alert alert-light border small mb-0">
          <i class="fa-solid fa-mosque text-success me-2"></i>Mengajukan atas nama: <strong><?= e($my_masjid->nama) ?></strong> &mdash; <?= e($my_masjid->kabupaten_nama) ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="col-md-6">
      <label class="form-label small fw-semibold">Kategori Pengajuan <span class="text-danger">*</span></label>
      <select name="kategori" id="inpKategoriPengajuan" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        <?php foreach ($categories as $cat):
          if ($cat === 'Pengajuan Lainnya') continue;
        ?>
          <option value="<?= e($cat) ?>" <?= ($old_kat === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option>
        <?php endforeach; ?>
        <option value="Pengajuan Lainnya" <?= ($old_kat === 'Pengajuan Lainnya' || $old_kat === '__lainnya__') ? 'selected' : '' ?>>Pengajuan Lainnya (Ketik Manual)</option>
      </select>
      <div id="wrapKategoriCustom" class="mt-2 d-none">
        <input type="text" name="kategori_custom" id="inpKategoriCustom" class="form-control form-control-sm" maxlength="120" value="<?= e($old_cus) ?>" placeholder="Ketik kategori pengajuan atau peran pengurus lainnya secara manual...">
        <div class="form-text">Contoh: Usulan Insentif Guru TPQ, Pengajuan Bidang Humas / Keamanan Masjid, dll.</div>
      </div>
    </div>

    <div class="col-md-6" id="wrapNominalAjuan">
      <label class="form-label small fw-semibold">Estimasi Nominal Diajukan (Rp, isi 0 jika non-dana)</label>
      <input type="number" name="nominal_diajukan" id="inpNominalAjuan" class="form-control" min="0" step="1000" value="<?= $old_nom !== NULL ? e($old_nom) : '0' ?>">
    </div>

    <div class="col-md-8">
      <label class="form-label small fw-semibold">Judul / Perihal Pengajuan <span class="text-danger">*</span></label>
      <input type="text" name="judul" class="form-control" value="<?= e($old_jdl) ?>" placeholder="Contoh: Permohonan Bantuan Penataan Akustik / Rehabilitasi Atap" required>
    </div>

    <div class="col-md-4">
      <label class="form-label small fw-semibold">Nomor HP / WhatsApp Narahubung</label>
      <input type="text" name="pemohon_hp" class="form-control" value="<?= e($old_hp) ?>" required>
    </div>

    <div class="col-12">
      <label class="form-label small fw-semibold">Uraian &amp; Rincian Kebutuhan <span class="text-danger">*</span></label>
      <textarea name="uraian" rows="5" class="form-control" placeholder="Jelaskan latar belakang, rincian kebutuhan, dan tujuan pengajuan..." required><?= e($old_ur) ?></textarea>
    </div>

    <div class="col-12">
      <div class="p-3 rounded-3 border bg-light">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <label class="form-label small fw-bold mb-0"><i class="fa-solid fa-paperclip me-1 text-success"></i>Lampiran Berkas Pendukung (Maks. 5 File, @500 KB)</label>
          <div class="d-flex flex-wrap gap-2">
            <?php if (!empty($tpl_pengajuan)): ?>
              <a href="<?= site_url('admin/pengajuan/format-dokumen') ?>" target="_blank" class="btn btn-outline-success btn-sm bg-white">
                <i class="fa-solid fa-file-arrow-down me-1"></i><?= e(ui_text('pj_btn_tpl', 'Unduh Template Pengajuan')) ?>
              </a>
            <?php else: ?>
              <a href="<?= site_url('admin/pengajuan/template-default') ?>" class="btn btn-outline-success btn-sm bg-white">
                <i class="fa-solid fa-file-arrow-down me-1"></i><?= e(ui_text('pj_btn_tpl', 'Unduh Template Pengajuan')) ?>
              </a>
            <?php endif; ?>
          </div>
        </div>
        <input type="file" name="berkas[]" class="form-control form-control-sm" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp">
        <div class="form-text">Format: PDF, DOCX, XLSX, JPG, PNG. Berkas tersimpan terproteksi sesuai hak akses berjenjang (Masjid &rarr; Kab/Kota &rarr; Admin Prov. PW DMI).</div>
      </div>
    </div>

    <div class="col-12 pt-3 mt-2 border-top d-flex flex-wrap gap-2">
      <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-paper-plane"></i><?= e(ui_text('pj_btn_kirim', 'Kirim Pengajuan & Berkas')) ?></button>
      <a href="<?= site_url('admin/pengajuan') ?>" class="btn btn-adm-ghost">Batal</a>
    </div>
  </form>
  </div>
</div>

<?php
$page_script = '<script>
$(function() {
  function syncKategoriForm(doFocus) {
    var val = String($("#inpKategoriPengajuan").val() || "");
    var isCustom = (val === "__lainnya__" || val === "Pengajuan Lainnya");
    $("#wrapKategoriCustom").toggleClass("d-none", !isCustom);
    $("#inpKategoriCustom").prop("required", isCustom);
    if (isCustom && doFocus) $("#inpKategoriCustom").trigger("focus");

    var effectiveKat = (isCustom ? String($("#inpKategoriCustom").val() || "") : val).toLowerCase();
    var isReg = (effectiveKat.indexOf("pendaftaran") !== -1 || effectiveKat.indexOf("registrasi") !== -1);
    $("#wrapNominalAjuan").toggleClass("d-none", isReg);
    if (isReg) $("#inpNominalAjuan").val("0");
  }
  $("#inpKategoriPengajuan").on("change", function() { syncKategoriForm(true); });
  $("#inpKategoriCustom").on("input", function() { syncKategoriForm(false); });
  syncKategoriForm(false);
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
