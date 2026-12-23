<?php
$role     = $current_user->role_slug;
$is_super = ($role === 'super_admin');
$is_kab   = ($role === 'admin_kabkota');
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $is_kab ? 'Ajukan &amp; Teruskan Berkas ke Provinsi' : 'Buat Pengajuan &amp; Kirim Berkas' ?></h1>
    <p class="adm-page-sub">
      <?= $is_kab
        ? 'Kirim pengajuan beserta berkas dari PD DMI ' . e($current_user->kabupaten_nama) . ' langsung masuk ke PW DMI Prov Kalteng.'
        : 'Kirim pengajuan beserta lampiran berkas secara daring (verifikasi berjenjang PD DMI Kab/Kota &rarr; PW DMI Prov Kalteng).' ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/pengajuan') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger small mb-4"><ul class="mb-0 ps-3"><?php foreach ($errors as $e_msg): ?><li><?= e($e_msg) ?></li><?php endforeach; ?></ul></div>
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
        <select name="rumah_ibadah_id" class="form-select" required>
          <option value="">-- Pilih Masjid/Mushalla --</option>
          <?php foreach ($masjids as $m): ?>
            <option value="<?= (int)$m->id ?>">[<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php elseif ($my_masjid): ?>
      <div class="col-12">
        <div class="alert alert-light border small mb-0">
          <i class="fa-solid fa-mosque text-success me-2"></i>Mengajukan atas nama: <strong><?= e($my_masjid->nama) ?></strong> (<?= e($my_masjid->kode_registrasi) ?>) &mdash; <?= e($my_masjid->kabupaten_nama) ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="col-md-6">
      <label class="form-label small fw-semibold">Kategori Pengajuan <span class="text-danger">*</span></label>
      <select name="kategori" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold">Estimasi Nominal Diajukan (Rp, isi 0 jika non-dana)</label>
      <input type="number" name="nominal_diajukan" class="form-control" min="0" step="1000" value="0">
    </div>

    <div class="col-md-8">
      <label class="form-label small fw-semibold">Judul / Perihal Pengajuan <span class="text-danger">*</span></label>
      <input type="text" name="judul" class="form-control" placeholder="Contoh: Permohonan Bantuan Penataan Akustik / Rehabilitasi Atap" required>
    </div>

    <div class="col-md-4">
      <label class="form-label small fw-semibold">Nomor HP / WhatsApp Narahubung</label>
      <input type="text" name="pemohon_hp" class="form-control" value="<?= e($current_user->no_hp) ?>" required>
    </div>

    <div class="col-12">
      <label class="form-label small fw-semibold">Uraian &amp; Rincian Kebutuhan <span class="text-danger">*</span></label>
      <textarea name="uraian" rows="5" class="form-control" placeholder="Jelaskan latar belakang, rincian kebutuhan, dan tujuan pengajuan..." required></textarea>
    </div>

    <div class="col-12">
      <div class="p-3 rounded-3 border bg-light">
        <label class="form-label small fw-bold mb-1"><i class="fa-solid fa-paperclip me-1 text-success"></i>Lampiran Berkas Pendukung (Maks. 5 File, @8 MB)</label>
        <input type="file" name="berkas[]" class="form-control form-control-sm" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp">
        <div class="form-text">Format: PDF, DOCX, XLSX, JPG, PNG. Berkas tersimpan terproteksi (hanya dapat diunduh oleh Admin Masjid pemilik dan Super Admin PW DMI Prov Kalteng).</div>
      </div>
    </div>

    <div class="col-12 pt-3 mt-2 border-top d-flex flex-wrap gap-2">
      <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-paper-plane"></i>Kirim Pengajuan &amp; Berkas</button>
      <a href="<?= site_url('admin/pengajuan') ?>" class="btn btn-adm-ghost">Batal</a>
    </div>
  </form>
  </div>
</div>
