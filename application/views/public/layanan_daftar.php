<?php
$ov = function($k, $d = '') use ($old) { return isset($old[$k]) ? $old[$k] : $d; };
?>
<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white">Daftar Masjid / Mushalla</li>
      </ol>
    </nav>
    <h1 class="h3 fw-bold mb-1">Pendaftaran Masjid &amp; Mushalla Baru</h1>
    <p class="small opacity-85 mb-0">Ajukan registrasi Nomor ID SIMAS 15-digit secara daring untuk wilayah Provinsi Kalimantan Tengah</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger small rounded-3">
              <div class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Periksa isian formulir:</div>
              <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
          <?php endif; ?>

          <form action="<?= site_url('layanan/daftar') ?>" method="post" class="row g-3">
            <?= csrf_field() ?>
            <?= form_guard_field('daftar') ?>

            <div class="col-md-4">
              <label for="dlJenis" class="form-label small fw-semibold">Tipe <span class="text-danger">*</span></label>
              <select name="jenis" id="dlJenis" class="form-select" required>
                <option value="Masjid" <?= ($ov('jenis', 'Masjid') === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
                <option value="Mushalla" <?= ($ov('jenis') === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
              </select>
            </div>
            <div class="col-md-8">
              <label for="dlTipologi" class="form-label small fw-semibold">Tipologi <span class="text-danger">*</span></label>
              <select name="tipologi_id" id="dlTipologi" class="form-select" required>
                <option value="">-- Pilih Tipologi --</option>
                <?php foreach ($tipologis as $t): ?>
                  <option value="<?= (int)$t->id ?>" data-jenis="<?= e($t->jenis) ?>" <?= ((int)$ov('tipologi_id') === (int)$t->id) ? 'selected' : '' ?>><?= e($t->nama) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">Nama Masjid / Mushalla <span class="text-danger">*</span></label>
              <input type="text" name="nama_rumah_ibadah" class="form-control" value="<?= e($ov('nama_rumah_ibadah')) ?>" placeholder="Contoh: Masjid Jami Al-Ikhlas" required>
            </div>

            <div class="col-md-4">
              <label for="dlKab" class="form-label small fw-semibold">Kabupaten / Kota <span class="text-danger">*</span></label>
              <select name="kabupaten_kota_id" id="dlKab" class="form-select" required>
                <option value="">-- Pilih Kab/Kota --</option>
                <?php foreach ($kabupatens as $k): ?>
                  <option value="<?= (int)$k->id ?>" <?= ((int)$ov('kabupaten_kota_id') === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label for="dlKec" class="form-label small fw-semibold">Kecamatan <span class="text-danger">*</span></label>
              <select name="kecamatan_id" id="dlKec" class="form-select" data-selected="<?= (int)$ov('kecamatan_id') ?>" required>
                <option value="">-- Pilih Kecamatan --</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="dlKel" class="form-label small fw-semibold">Kelurahan / Desa <span class="text-danger">*</span></label>
              <select name="kelurahan_id" id="dlKel" class="form-select" data-selected="<?= (int)$ov('kelurahan_id') ?>" required>
                <option value="">-- Pilih Kel/Desa --</option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="alamat" class="form-control" value="<?= e($ov('alamat')) ?>" placeholder="Jl. ... RT/RW ..." required>
            </div>

            <div class="col-12"><hr class="my-1"><div class="small fw-bold" style="color:#004d44;">Identitas Pemohon / Pengurus Takmir</div></div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Nama Pemohon <span class="text-danger">*</span></label>
              <input type="text" name="pemohon_nama" class="form-control" value="<?= e($ov('pemohon_nama')) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">No. HP / WhatsApp <span class="text-danger">*</span></label>
              <input type="text" name="pemohon_hp" class="form-control" value="<?= e($ov('pemohon_hp')) ?>" placeholder="0812xxxxxxxx" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Email (Opsional)</label>
              <input type="email" name="pemohon_email" class="form-control" value="<?= e($ov('pemohon_email')) ?>">
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">Keterangan Tambahan (Status tanah, tahun berdiri, dll)</label>
              <textarea name="uraian" rows="3" class="form-control" placeholder="Tuliskan informasi pendukung..."><?= e($ov('uraian')) ?></textarea>
            </div>

            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
              <button type="submit" class="btn btn-simas-teal btn-simas-shimmer px-4 py-2">
                <i class="fa-solid fa-paper-plane me-2"></i>Kirim Pengajuan Pendaftaran
              </button>
              <a href="<?= site_url('layanan/cek-pendaftaran') ?>" class="btn btn-simas-frost px-3 py-2">Cek Status Pendaftaran</a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 mb-3" style="background:#f0faf9;">
        <div class="card-body p-4 small">
          <h2 class="h6 fw-bold mb-3" style="color:#004d44;"><i class="fa-solid fa-clipboard-list me-2 text-success"></i>Persyaratan Verifikasi KUA</h2>
          <ol class="ps-3 d-grid gap-2 text-secondary mb-0">
            <li>Surat Keputusan (SK) Pendirian atau Pembentukan Takmir Masjid/Mushalla.</li>
            <li>Surat Keterangan Status Tanah (AIW Wakaf / Sertifikat / SKT).</li>
            <li>Foto tampak depan &amp; ruang utama bangunan.</li>
          </ol>
          <hr>
          <p class="mb-0 text-muted">Setelah mengirim formulir ini, Anda akan memperoleh <strong>Kode Tiket</strong> untuk memantau progres verifikasi oleh KUA Kecamatan dan Kankemenag Kab/Kota.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$page_script = '<script>
$(function() {
  SimasApp.bindJenisTipologi("#dlJenis", "#dlTipologi");
  SimasApp.bindWilayahCascade({
    kabSelector: "#dlKab",
    kecSelector: "#dlKec",
    kelSelector: "#dlKel",
    kecPlaceholder: "-- Pilih Kecamatan --",
    kelPlaceholder: "-- Pilih Kel/Desa --",
    selectedKab: "' . (int)$ov('kabupaten_kota_id') . '",
    selectedKec: "' . (int)$ov('kecamatan_id') . '",
    selectedKel: "' . (int)$ov('kelurahan_id') . '"
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
