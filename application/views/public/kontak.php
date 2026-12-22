<?php
$ov = function($k, $d = '') use ($old) { return isset($old[$k]) ? $old[$k] : $d; };
?>
<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <h1 class="h3 fw-bold mb-1"><i class="fa-solid fa-envelope me-2" style="color:#ffe082;"></i>Kontak Kami</h1>
    <p class="small opacity-85 mb-0">Kirim pertanyaan, saran, atau laporan pembaruan data ke Sekretariat PW DMI Prov Kalteng</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
          <?php if ($sent): ?>
            <div class="alert alert-success rounded-3 small">
              <i class="fa-solid fa-circle-check me-1"></i><strong>Terima kasih!</strong> Pesan Anda telah diterima oleh Sekretariat PW DMI Prov Kalteng.
            </div>
          <?php endif; ?>
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger rounded-3 small">
              <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
          <?php endif; ?>

          <form action="<?= site_url('kontak') ?>" method="post" class="row g-3">
            <?= csrf_field() ?>
            <?= form_guard_field('kontak') ?>

            <div class="col-md-6">
              <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="nama" class="form-control" value="<?= e($ov('nama')) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" value="<?= e($ov('email')) ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Subjek <span class="text-danger">*</span></label>
              <input type="text" name="subjek" class="form-control" value="<?= e($ov('subjek')) ?>" placeholder="Contoh: Pembaruan data profil Masjid / Permohonan akun Admin Masjid" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Pesan <span class="text-danger">*</span></label>
              <textarea name="pesan" rows="5" class="form-control" required><?= e($ov('pesan')) ?></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-simas-teal btn-simas-shimmer px-4 py-2">
                <i class="fa-solid fa-paper-plane me-2"></i>Kirim Pesan
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card border-0 shadow-sm rounded-4 h-100" style="background:#f0faf9;">
        <div class="card-body p-4 small">
          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Prov Kalteng" style="height:54px;width:54px;object-fit:contain;">
            <div>
              <h2 class="h6 fw-bold mb-0" style="color:#004d44;">PW DMI Prov Kalteng</h2>
              <small class="text-muted">Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah</small>
            </div>
          </div>
          <ul class="list-unstyled d-grid gap-3 text-secondary">
            <li><i class="fa-solid fa-location-dot me-2 text-success"></i><strong>Alamat Sekretariat:</strong><br>Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng)<br>Palangka Raya, Kalimantan Tengah 73111</li>
            <li><i class="fa-solid fa-phone me-2 text-success"></i><strong>Telepon:</strong> 0536 123456</li>
            <li><i class="fa-solid fa-envelope me-2 text-success"></i><strong>Email:</strong> kalteng@dmikalteng.com</li>
            <li><i class="fa-solid fa-clock me-2 text-success"></i><strong>Jam Layanan:</strong> Senin &ndash; Jumat, 08.00 &ndash; 16.00 WIB</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
