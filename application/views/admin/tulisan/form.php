<?php $is_masjid = ($current_user->role_slug === 'admin_masjid'); ?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $item ? 'Edit Artikel Kemasjidan' : 'Tulis Artikel Baru' ?></h1>
    <p class="adm-page-sub">Lengkapi judul, penulis, kategori, ringkasan, isi artikel, dan gambar sampul untuk halaman Artikel publik.</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/tulisan') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger small mb-4">
    <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-book-open text-success"></i>Formulir Artikel Editorial</h2>
  </div>
  <div class="adm-card-body">
    <form action="<?= $item ? site_url('admin/tulisan/edit/' . (int)$item->id) : site_url('admin/tulisan/tambah') ?>" method="post" enctype="multipart/form-data" class="row g-3">
      <?= csrf_field() ?>
      <div class="col-md-8">
        <label class="form-label">Judul Artikel <span class="text-danger">*</span></label>
        <input type="text" name="judul" class="form-control" value="<?= e($item ? $item->judul : set_value('judul')) ?>" placeholder="Contoh: Strategi Memakmurkan Masjid Berbasis Jamaah" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" list="katArtikelList" class="form-control" value="<?= e($item ? $item->kategori : 'Kemasjidan') ?>">
        <datalist id="katArtikelList">
          <option value="Kemasjidan">
          <option value="Pembinaan SDM">
          <option value="Manajemen Keuangan">
          <option value="Sarana & Akustik">
          <option value="Dakwah & Ekonomi Umat">
        </datalist>
      </div>

      <?php if ($is_masjid): ?>
        <div class="col-md-6">
          <label class="form-label">Asal Artikel (Otomatis Terkunci)</label>
          <div class="form-control bg-light d-flex align-items-center gap-2 text-dark fw-semibold">
            <i class="fa-solid fa-mosque text-success"></i>
            <span><?= e(!empty($my_masjid) ? ($my_masjid->nama . ' (' . $my_masjid->kabupaten_nama . ')') : 'Masjid / Mushalla Anda') ?></span>
          </div>
          <div class="form-text">Artikel otomatis dibuat atas nama Masjid/Mushalla akun Anda.</div>
        </div>
      <?php else: ?>
        <div class="col-md-6">
          <label class="form-label">Terkait Masjid / Mushalla (Opsional — Ketik Manual)</label>
          <select name="rumah_ibadah_id" class="form-select adm-select-search" data-search-placeholder="Kosongkan untuk artikel umum DMI, atau ketik nama masjid...">
            <option value="">-- Artikel Umum PW / PD DMI --</option>
            <?php $sel_msj_id = (int)($item && isset($item->rumah_ibadah_id) ? $item->rumah_ibadah_id : set_value('rumah_ibadah_id')); ?>
            <?php foreach ($masjids as $m): ?>
              <option value="<?= (int)$m->id ?>" <?= ($sel_msj_id === (int)$m->id) ? 'selected' : '' ?>>[<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>
      <div class="col-md-6">
        <label class="form-label">Nama Penulis</label>
        <input type="text" name="penulis" class="form-control" value="<?= e($item ? $item->penulis : $current_user->nama_lengkap) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Estimasi Waktu Baca (Menit)</label>
        <input type="number" name="waktu_baca" class="form-control" min="1" max="60" value="<?= (int)($item ? $item->waktu_baca : 4) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Gambar Sampul (JPG/PNG/WEBP)</label>
        <input type="file" name="gambar" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
      </div>

      <div class="col-12">
        <label class="form-label">Ringkasan Singkat (Lead Paragraph)</label>
        <input type="text" name="ringkasan" class="form-control" value="<?= e($item ? $item->ringkasan : '') ?>" maxlength="360" placeholder="Ringkasan singkat yang tampil pada kartu artikel...">
      </div>

      <div class="col-12">
        <label class="form-label">Isi Lengkap Artikel <span class="text-danger">*</span></label>
        <textarea name="isi" rows="10" class="form-control" placeholder="Tulis paragraf artikel di sini (gunakan baris kosong antar paragraf agar nyaman dibaca)..." required><?= e($item ? $item->isi : '') ?></textarea>
      </div>

      <div class="col-12 d-flex flex-wrap gap-4 pt-1">
        <?php if (!$is_masjid): ?>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="artFeat" <?= ($item && (int)$item->is_featured === 1) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="artFeat">Tandai sebagai Artikel Pilihan / Utama</label>
          </div>
        <?php endif; ?>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="is_published" value="1" id="artPub" <?= (!$item || (int)$item->is_published === 1) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="artPub">Publikasikan di Portal Publik</label>
        </div>
      </div>

      <div class="col-12 pt-3 mt-2 border-top d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-floppy-disk"></i>Simpan Artikel</button>
        <a href="<?= site_url('admin/tulisan') ?>" class="btn btn-adm-ghost">Batal</a>
      </div>
    </form>
  </div>
</div>
