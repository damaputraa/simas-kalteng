<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $item ? 'Edit Info Terkini' : 'Tulis Info Terkini Baru' ?></h1>
    <p class="adm-page-sub">Lengkapi judul, ringkasan, isi berita, dan gambar utama.</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/artikel') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger small mb-4">
    <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h2 class="adm-card-title"><i class="fa-solid fa-pen-nib text-success"></i>Konten Artikel / Berita</h2>
  </div>
  <div class="card-body">
    <form action="<?= $item ? site_url('admin/artikel/edit/' . (int)$item->id) : site_url('admin/artikel/tambah') ?>" method="post" enctype="multipart/form-data" class="row g-3">
      <?= csrf_field() ?>
      <div class="col-md-8"><label class="form-label small">Judul Berita <span class="text-danger">*</span></label><input type="text" name="judul" class="form-control" value="<?= e($item ? $item->judul : set_value('judul')) ?>" required></div>
      <div class="col-md-4"><label class="form-label small">Kategori</label><input type="text" name="kategori" class="form-control" value="<?= e($item ? $item->kategori : 'Informasi') ?>"></div>
      <div class="col-12"><label class="form-label small">Ringkasan Singkat</label><input type="text" name="ringkasan" class="form-control" value="<?= e($item ? $item->ringkasan : '') ?>" maxlength="300"></div>
      <div class="col-12"><label class="form-label small">Isi Berita <span class="text-danger">*</span></label><textarea name="isi" rows="8" class="form-control" required><?= e($item ? $item->isi : '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label small">Gambar Utama (JPG/PNG/WEBP, Maks. 500 KB)</label><input type="file" name="gambar" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp"></div>
      <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pubSwitch" <?= (!$item || (int)$item->is_published === 1) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="pubSwitch">Publikasikan di Portal Publik</label>
        </div>
      </div>
      <div class="col-12 d-flex gap-2 pt-2">
        <button type="submit" class="btn btn-adm-primary px-4">Simpan Berita</button>
        <a href="<?= site_url('admin/artikel') ?>" class="btn btn-adm-ghost">Batal</a>
      </div>
    </form>
  </div>
</div>
