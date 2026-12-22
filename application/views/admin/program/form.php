<?php
$v = function($field, $default = '') use ($item) {
    $post = isset($_POST[$field]) ? $_POST[$field] : NULL;
    if ($post !== NULL) return $post;
    if ($item && isset($item->$field)) return $item->$field;
    return $default;
};
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $item ? 'Edit Program PW DMI' : 'Tambah Program PW DMI Prov Kalteng' ?></h1>
    <p class="adm-page-sub">Masukkan tautan YouTube — thumbnail diambil otomatis dari YouTube (atau unggah thumbnail khusus)</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/program') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger small mb-4"><ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-brands fa-youtube text-danger"></i>Formulir Program PW DMI Prov Kalteng</h2>
  </div>
  <div class="adm-card-body">
  <form method="post" enctype="multipart/form-data" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-md-8">
      <label class="form-label small fw-semibold">Judul Program <span class="text-danger">*</span></label>
      <input type="text" name="judul" class="form-control" value="<?= e($v('judul')) ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold">Kategori</label>
      <input type="text" name="kategori" class="form-control" value="<?= e($v('kategori', 'Program Unggulan')) ?>" placeholder="Akustik / Pembinaan DKM / Ekonomi Umat">
    </div>
    <div class="col-md-8">
      <label class="form-label small fw-semibold">Tautan Video YouTube <span class="text-danger">*</span></label>
      <input type="url" name="youtube_url" class="form-control" value="<?= e($v('youtube_url')) ?>" placeholder="https://www.youtube.com/watch?v=..." required>
      <div class="form-text">Mendukung format youtube.com/watch?v=..., youtu.be/..., dan youtube.com/shorts/...</div>
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold">Tanggal Program</label>
      <input type="date" name="tanggal_program" class="form-control" value="<?= e($v('tanggal_program', date('Y-m-d'))) ?>">
    </div>
    <div class="col-12">
      <label class="form-label small fw-semibold">Deskripsi Program</label>
      <textarea name="deskripsi" rows="4" class="form-control"><?= e($v('deskripsi')) ?></textarea>
    </div>
    <div class="col-md-6">
      <label class="form-label small fw-semibold">Thumbnail Khusus (Opsional — jika kosong otomatis pakai thumbnail YouTube)</label>
      <input type="file" name="thumbnail" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>
    <div class="col-md-2">
      <label class="form-label small fw-semibold">Urutan</label>
      <input type="number" name="urutan" class="form-control" min="1" value="<?= (int)$v('urutan', 1) ?>">
    </div>
    <div class="col-md-4 d-flex align-items-end gap-4 pb-2">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="prFeat" <?= ((int)$v('is_featured', 1) === 1) ? 'checked' : '' ?>>
        <label class="form-check-label small" for="prFeat">Unggulan di Beranda</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="prPub" <?= ((int)$v('is_published', 1) === 1) ? 'checked' : '' ?>>
        <label class="form-check-label small" for="prPub">Publikasikan</label>
      </div>
    </div>
    <div class="col-12 pt-3 mt-2 border-top d-flex flex-wrap gap-2">
      <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-floppy-disk"></i>Simpan Program</button>
      <a href="<?= site_url('admin/program') ?>" class="btn btn-adm-ghost">Batal</a>
    </div>
  </form>
  </div>
</div>
