<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="adm-page-head">
      <div>
        <h1 class="adm-page-title">Keamanan Akun &amp; Password</h1>
        <p class="adm-page-sub">Perbarui kata sandi secara berkala untuk menjaga keamanan akses panel admin.</p>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h2 class="adm-card-title"><i class="fa-solid fa-key text-success"></i>Informasi Akun &amp; Ganti Password</h2>
      </div>
      <div class="card-body">
        <div class="p-3 rounded-3 mb-4 small border" style="background:var(--adm-surface-alt);">
          <div class="d-flex justify-content-between py-1"><span class="text-muted">Nama Lengkap</span><strong class="text-dark"><?= e($current_user->nama_lengkap) ?></strong></div>
          <div class="d-flex justify-content-between py-1"><span class="text-muted">Username</span><code><?= e($current_user->username) ?></code></div>
          <div class="d-flex justify-content-between py-1"><span class="text-muted">Role</span><span class="fw-semibold"><?= e($current_user->role_nama) ?></span></div>
        </div>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger border-0 small rounded-3">
            <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
          </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/akun/password') ?>" method="post" class="d-grid gap-3">
          <?= csrf_field() ?>
          <div>
            <label class="form-label small">Password Saat Ini <span class="text-danger">*</span></label>
            <input type="password" name="current_password" class="form-control" required>
          </div>
          <div>
            <label class="form-label small">Password Baru <span class="text-danger">*</span></label>
            <input type="password" name="new_password" class="form-control" data-pw-meter="#akunPwMeter" minlength="8" required>
            <div id="akunPwMeter"></div>
            <div class="form-text small">Min. 8 karakter, wajib kombinasi huruf besar, huruf kecil, dan angka.</div>
          </div>
          <div>
            <label class="form-label small">Konfirmasi Password Baru <span class="text-danger">*</span></label>
            <input type="password" name="confirm_password" class="form-control" minlength="8" required>
          </div>
          <button type="submit" class="btn btn-adm-primary py-2">Perbarui Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
