<?php
$ov = function($k, $d = '') use ($old) { return isset($old[$k]) ? $old[$k] : $d; };
?>
<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white">Pendaftaran Masjid / Mushalla</li>
      </ol>
    </nav>
    <h1 class="h3 fw-bold mb-1"><i class="fa-solid fa-mosque me-2" style="color:#ffe082;"></i>Pendaftaran Masjid / Mushalla</h1>
    <p class="small opacity-85 mb-0">Formulir khusus pendaftaran Masjid atau Mushalla baru ke basis data PW DMI Prov Kalteng</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row g-4">
    <div class="col-lg-8">
      <?php if ($tiket): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4" style="border-left:5px solid #00897b !important; background:#f0faf9;">
          <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
              <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white" style="width:46px;height:46px;background:#00897b;"><i class="fa-solid fa-check fa-lg"></i></span>
              <div>
                <h2 class="h5 fw-bold text-success mb-0">Pendaftaran Masjid / Mushalla Berhasil Dikirim!</h2>
                <small class="text-muted">Simpan kode tiket berikut untuk melacak proses verifikasi oleh PD DMI Kab/Kota &amp; PW DMI Prov Kalteng</small>
              </div>
            </div>
            <div class="p-3 bg-white rounded-3 border d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <div>
                <div class="small text-muted">Kode Tiket Pendaftaran Anda</div>
                <div class="fs-4 fw-bold font-monospace" style="color:#004d44;"><?= e($tiket) ?></div>
              </div>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-simas-frost btn-sm" data-copy-text="<?= e($tiket) ?>"><i class="fa-regular fa-copy me-1"></i>Salin Kode</button>
                <a href="<?= site_url('pengajuan/cek-status?kode=' . urlencode($tiket)) ?>" class="btn btn-simas-teal btn-sm">Lacak Status &rarr;</a>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger rounded-4 small">
          <div class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Periksa kembali isian formulir:</div>
          <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
          <form action="<?= site_url('pengajuan') ?>" method="post" enctype="multipart/form-data" class="row g-3">
            <?= csrf_field() ?>
            <?= form_guard_field('pengajuan') ?>

            <div class="col-12">
              <div class="alert alert-success py-2 px-3 small mb-0 d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-info"></i>
                <span>Formulir ini khusus untuk <strong>Pendaftaran Masjid / Mushalla Baru</strong>. Untuk pengajuan program/berkas lainnya, silakan masuk melalui Panel Admin Masjid atau PD DMI Kab/Kota.</span>
              </div>
              <input type="hidden" name="kategori" value="Pendaftaran Masjid / Mushalla">
            </div>

            <div class="col-md-8">
              <label class="form-label small fw-semibold">Nama Masjid / Mushalla <span class="text-danger">*</span></label>
              <input type="text" name="nama_masjid" id="pjNamaMasjid" class="form-control" value="<?= e($ov('nama_masjid')) ?>" placeholder="Contoh: Masjid Al-Ikhlas / Mushalla Nurul Iman" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Jenis <span class="text-danger">*</span></label>
              <select name="jenis_rumah_ibadah" id="pjJenis" class="form-select">
                <option value="Masjid" <?= ($ov('jenis_rumah_ibadah', 'Masjid') === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
                <option value="Mushalla" <?= ($ov('jenis_rumah_ibadah') === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">Perihal / Judul Pendaftaran <span class="text-danger">*</span></label>
              <input type="text" name="judul" class="form-control" value="<?= e($ov('judul')) ?>" placeholder="Contoh: Pendaftaran Masjid Al-Ikhlas Kel. Menteng Palangka Raya" required>
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Kabupaten / Kota <span class="text-danger">*</span></label>
              <select name="kabupaten_kota_id" id="pjKab" class="form-select" required>
                <option value="">-- Pilih Kab/Kota --</option>
                <?php foreach ($kabupatens as $k): ?>
                  <option value="<?= (int)$k->id ?>" <?= ((int)$ov('kabupaten_kota_id') === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Kecamatan</label>
              <select name="kecamatan_id" id="pjKec" class="form-select" data-selected="<?= (int)$ov('kecamatan_id') ?>">
                <option value="">-- Pilih Kecamatan --</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Kelurahan / Desa</label>
              <select name="kelurahan_id" id="pjKel" class="form-select" data-selected="<?= (int)$ov('kelurahan_id') ?>">
                <option value="">-- Pilih Kel/Desa --</option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">Alamat Lengkap Masjid/Mushalla</label>
              <input type="text" name="alamat" class="form-control" value="<?= e($ov('alamat')) ?>" placeholder="Jl. ..., RT/RW ...">
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">Uraian Profil Singkat Masjid / Mushalla <span class="text-danger">*</span></label>
              <textarea name="uraian" rows="4" class="form-control" placeholder="Jelaskan tahun berdiri, perkiraan daya tampung jamaah, status tanah, dan kondisi singkat bangunan..." required><?= e($ov('uraian')) ?></textarea>
            </div>

            <div class="col-12">
              <div class="p-3 rounded-3 border" style="background:#f8fbfa;">
                <label class="form-label small fw-bold mb-1" style="color:#004d44;">
                  <i class="fa-solid fa-paperclip me-1"></i>Unggah Berkas Pendukung Pendaftaran (Maks. 5 Berkas)
                </label>
                <input type="file" name="berkas[]" class="form-control form-control-sm" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp">
                <div class="form-text small">Format diizinkan: PDF, DOCX, XLSX, JPG, PNG (maksimal 500 KB per file). Contoh: SK Takmir, Surat Keterangan Domisili, Foto Bangunan Tampak Depan.</div>
              </div>
            </div>

            <div class="col-12 pt-2 border-top"><h3 class="h6 fw-bold mb-0" style="color:#004d44;">Identitas Pengurus / Pendaftar</h3></div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Nama Pendaftar <span class="text-danger">*</span></label>
              <input type="text" name="pemohon_nama" class="form-control" value="<?= e($ov('pemohon_nama')) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">No. HP / WhatsApp <span class="text-danger">*</span></label>
              <input type="text" name="pemohon_hp" class="form-control" value="<?= e($ov('pemohon_hp')) ?>" placeholder="08xxxxxxxxxx" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Email (Opsional)</label>
              <input type="email" name="pemohon_email" class="form-control" value="<?= e($ov('pemohon_email')) ?>" placeholder="nama@email.com">
            </div>

            <div class="col-12 pt-2">
              <button type="submit" class="btn btn-simas-teal btn-simas-shimmer px-4 py-2 fw-bold">
                <i class="fa-solid fa-paper-plane me-2"></i>Kirim Pendaftaran Masjid / Mushalla
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 mb-4" style="background:#f0faf9;">
        <div class="card-body p-4 small">
          <h2 class="h6 fw-bold mb-3" style="color:#004d44;"><i class="fa-solid fa-list-check me-2 text-success"></i>Alur Pendaftaran Masjid / Mushalla</h2>
          <ol class="ps-3 d-grid gap-2 text-secondary mb-0">
            <li><strong>Isi Data &amp; Unggah Dokumen:</strong> Lengkapi identitas Masjid/Mushalla serta lampirkan SK Takmir / foto bangunan.</li>
            <li><strong>Verifikasi PD DMI Kabupaten/Kota:</strong> Data pendaftaran diverifikasi oleh PD DMI Kab/Kota setempat.</li>
            <li><strong>Pengesahan PW DMI Provinsi:</strong> Admin Prov. (PW DMI) melakukan verifikasi final sebelum tampil di direktori.</li>
            <li><strong>Pantau Kode Tiket:</strong> Lacak progres pendaftaran menggunakan kode <code>DMI-XXXXXXXX</code> di halaman Cek Status.</li>
          </ol>
        </div>
      </div>

      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 small">
          <h3 class="h6 fw-bold mb-2" style="color:#004d44;"><i class="fa-solid fa-magnifying-glass me-1 text-warning"></i>Sudah Punya Kode Tiket?</h3>
          <p class="text-muted">Pantau perkembangan pendaftaran Masjid/Mushalla Anda secara langsung.</p>
          <form action="<?= site_url('pengajuan/cek-status') ?>" method="get" class="d-flex gap-2">
            <input type="text" name="kode" class="form-control form-control-sm font-monospace" placeholder="DMI-20260001" required>
            <button type="submit" class="btn btn-simas-gold btn-sm">Cek</button>
          </form>
          <hr>
          <div class="text-muted">
            Admin Masjid yang sudah memiliki akun dapat mengelola profil dan pengajuan langsung dari <a href="<?= site_url('auth/login') ?>" class="fw-semibold text-success">Panel Admin Masjid</a>.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$page_script = '<script>
$(function() {
  SimasApp.bindWilayahCascade({
    kabSelector: "#pjKab", kecSelector: "#pjKec", kelSelector: "#pjKel",
    selectedKab: "' . (int)$ov('kabupaten_kota_id') . '",
    selectedKec: "' . (int)$ov('kecamatan_id') . '",
    selectedKel: "' . (int)$ov('kelurahan_id') . '"
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
