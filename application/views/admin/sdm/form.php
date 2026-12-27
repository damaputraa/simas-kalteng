<?php
$is_super = is_prov_admin($current_user->role_slug);
$v = function($field, $default = '') use ($item) {
    $post = isset($_POST[$field]) ? $_POST[$field] : NULL;
    if ($post !== NULL) return $post;
    if ($item && isset($item->$field)) return $item->$field;
    return $default;
};
$cur_jabatan = $v('jabatan', 'Marbot / Kaum');
$is_custom_jb = ($cur_jabatan === '__lainnya__') || ($cur_jabatan !== '' && !in_array($cur_jabatan, $jabatan_options, TRUE));
$custom_jb_val = isset($_POST['jabatan_custom']) ? $_POST['jabatan_custom'] : ($is_custom_jb && $cur_jabatan !== '__lainnya__' ? $cur_jabatan : '');
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $item ? 'Edit Pengurus / Marbot Masjid' : 'Tambah Pengurus / Imam / Marbot Masjid' ?></h1>
    <p class="adm-page-sub">Lengkapi identitas diri, jabatan/peran (termasuk jabatan lain yang bisa diketik manual), sertifikasi, dan foto personel masjid.</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/sdm') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali ke Daftar</a>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger small mb-4">
    <ul class="mb-0 ps-3"><?php foreach ($errors as $e_msg): ?><li><?= e($e_msg) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-id-card text-success"></i>Formulir Biodata Personel</h2>
    <span class="small text-muted">Kolom bertanda <span class="text-danger">*</span> wajib diisi</span>
  </div>
  <div class="adm-card-body">
  <form method="post" enctype="multipart/form-data" class="row g-3">
    <?= csrf_field() ?>

    <?php if ($is_super): ?>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Masjid / Mushalla (Ketik Manual) <span class="text-danger">*</span></label>
        <select name="rumah_ibadah_id" class="form-select adm-select-search" data-search-placeholder="Ketik nama Masjid / Mushalla..." required>
          <option value="">-- Pilih Masjid/Mushalla --</option>
          <?php foreach ($masjids as $m): ?>
            <option value="<?= (int)$m->id ?>" <?= ((int)$v('rumah_ibadah_id') === (int)$m->id) ? 'selected' : '' ?>>[<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php endif; ?>

    <div class="col-md-6">
      <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
      <input type="text" name="nama_lengkap" class="form-control" value="<?= e($v('nama_lengkap')) ?>" required>
    </div>

    <div class="col-md-4">
      <label class="form-label small fw-semibold">Jabatan / Peran <span class="text-danger">*</span></label>
      <select name="jabatan" id="sdmJabatanSelect" class="form-select" required>
        <?php foreach ($jabatan_options as $jb): ?>
          <option value="<?= e($jb) ?>" <?= (!$is_custom_jb && $cur_jabatan === $jb) ? 'selected' : '' ?>><?= e($jb) ?></option>
        <?php endforeach; ?>
        <option value="__lainnya__" <?= $is_custom_jb ? 'selected' : '' ?>>+ Jabatan / Peran Lain (Ketik Manual)</option>
      </select>
      <div id="wrapSdmJabatanCustom" class="mt-2 <?= $is_custom_jb ? '' : 'd-none' ?>">
        <input type="text" name="jabatan_custom" id="sdmJabatanCustom" class="form-control form-control-sm" maxlength="100" value="<?= e($custom_jb_val) ?>" placeholder="Ketik jabatan/peran lain (mis: Bidang Humas, Keamanan, Penjaga Parkir...)" <?= $is_custom_jb ? 'required' : '' ?>>
      </div>
    </div>

    <div class="col-md-4">
      <label class="form-label small fw-semibold">NIK (16 Digit — Terlindungi)</label>
      <input type="text" name="nik" class="form-control font-monospace" value="<?= e($v('nik')) ?>" maxlength="20" placeholder="6271xxxxxxxxxxxx">
      <div class="form-text">NIK hanya terlihat oleh Admin Prov. (PW DMI) &amp; Admin Masjid pemilik.</div>
    </div>

    <div class="col-md-4">
      <label class="form-label small fw-semibold">Jenis Kelamin</label>
      <select name="jenis_kelamin" class="form-select">
        <option value="L" <?= ($v('jenis_kelamin', 'L') === 'L') ? 'selected' : '' ?>>Laki-laki</option>
        <option value="P" <?= ($v('jenis_kelamin') === 'P') ? 'selected' : '' ?>>Perempuan</option>
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label small fw-semibold">Tempat Lahir</label>
      <input type="text" name="tempat_lahir" class="form-control" value="<?= e($v('tempat_lahir')) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold">Tanggal Lahir</label>
      <input type="date" name="tanggal_lahir" class="form-control" value="<?= e($v('tanggal_lahir')) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold">Nomor HP / WhatsApp</label>
      <input type="text" name="no_hp" class="form-control" value="<?= e($v('no_hp')) ?>" placeholder="08xxxxxxxxxx">
    </div>

    <div class="col-md-4">
      <label class="form-label small fw-semibold">Pendidikan Terakhir</label>
      <input type="text" name="pendidikan" class="form-control" value="<?= e($v('pendidikan')) ?>" placeholder="SMA / S1 / Pesantren">
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold">Sertifikasi / Kompetensi</label>
      <input type="text" name="sertifikasi" class="form-control" value="<?= e($v('sertifikasi')) ?>" placeholder="Contoh: Pelatihan Marbot DMI / Imam Rawatib">
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold">Masa Bakti / Periode</label>
      <input type="text" name="masa_bakti" class="form-control" value="<?= e($v('masa_bakti')) ?>" placeholder="Contoh: 2025-2030">
    </div>

    <div class="col-md-8">
      <label class="form-label small fw-semibold">Alamat Domisili</label>
      <input type="text" name="alamat" class="form-control" value="<?= e($v('alamat')) ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label small fw-semibold">Foto Profil (JPG/PNG/WEBP, Maks. 500 KB)</label>
      <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
      <?php if ($item && !empty($item->foto_path)): ?>
        <div class="mt-2 d-flex align-items-center gap-2 small text-muted">
          <img src="<?= e(avatar_sdm_url($item->foto_path)) ?>" alt="<?= e($item->nama_lengkap) ?>" class="rounded-circle border simas-photo-preview" data-preview-src="<?= e(avatar_sdm_url($item->foto_path)) ?>" data-preview-title="<?= e($item->nama_lengkap) ?>" data-preview-sub="<?= e($item->jabatan) ?>" title="Klik untuk melihat foto profil" style="width:42px;height:42px;object-fit:cover;">
          <span>Foto saat ini tersimpan (klik foto untuk pratinjau)</span>
        </div>
      <?php endif; ?>
    </div>

    <div class="col-12">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="sdmActive" <?= ((int)$v('is_active', 1) === 1) ? 'checked' : '' ?>>
        <label class="form-check-label small" for="sdmActive">Status Aktif (tampilkan nama &amp; jabatan di profil publik masjid; NIK &amp; HP tetap disembunyikan)</label>
      </div>
    </div>

    <div class="col-12 pt-3 mt-2 border-top d-flex flex-wrap gap-2">
      <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-floppy-disk"></i>Simpan Data SDM</button>
      <a href="<?= site_url('admin/sdm') ?>" class="btn btn-adm-ghost">Batal</a>
    </div>
  </form>
  </div>
</div>

<?php
$page_script = '<script>
$(function() {
  $("#sdmJabatanSelect").on("change", function() {
    var isOther = ($(this).val() === "__lainnya__");
    $("#wrapSdmJabatanCustom").toggleClass("d-none", !isOther);
    $("#sdmJabatanCustom").prop("required", isOther);
    if (isOther) $("#sdmJabatanCustom").trigger("focus");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
