<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?></title>
  <link rel="icon" type="image/png" href="<?= e(logo_dmi_url()) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="<?= e(base_url('assets/css/admin.css')) ?>?v=<?= e(@filemtime(FCPATH . 'assets/css/admin.css') ?: '20261222') ?>" rel="stylesheet">
</head>
<body class="adm-body">
  <div class="adm-login-wrap">
    <!-- Left Institutional Showcase Panel -->
    <div class="adm-login-visual" style="background-image:url('<?= e(base_url('assets/uploads/rumah_ibadah/masjid-raya-darussalam.jpg')) ?>');">
      <div class="d-flex align-items-center gap-3">
        <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Prov Kalteng" style="height:52px;width:52px;object-fit:contain;background:#fff;border-radius:50%;padding:3px;">
        <div>
          <div class="fw-bold" style="font-size:1.05rem;">PW DMI Prov Kalteng</div>
          <div class="small opacity-75">Dewan Masjid Indonesia Provinsi Kalimantan Tengah</div>
        </div>
      </div>

      <div style="max-width:460px;">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.25);">
          Panel Manajemen Masjid Berjenjang
        </span>
        <h2 class="h3 fw-bold mb-3" style="line-height:1.25;">Tata Kelola Masjid, SDM Marbot &amp; Layanan Pengajuan se-Kalimantan Tengah</h2>
        <p class="small opacity-85 mb-4" style="line-height:1.7;">
          Akses terpisah dan aman untuk Super Admin PW DMI Prov Kalteng, PD DMI Kabupaten/Kota (mode agregat), dan Admin Masjid (DKM/Takmir).
        </p>
        <div class="d-flex flex-wrap gap-3 small opacity-90">
          <span><i class="fa-solid fa-shield-halved me-1 text-warning"></i>Proteksi Data Sensitif &amp; CSRF</span>
          <span><i class="fa-solid fa-map-pin me-1 text-warning"></i>14 Kab/Kota Kalimantan Tengah</span>
        </div>
      </div>

      <div class="small opacity-75">
        &copy; <?= date('Y') ?> <strong>PW DMI Prov Kalteng</strong> &bull; Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya
      </div>
    </div>

    <!-- Right Clean Login Form Panel -->
    <div class="adm-login-pane">
      <div class="adm-login-box">
        <div class="d-flex d-lg-none align-items-center gap-2 mb-4">
          <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Prov Kalteng" style="height:42px;width:42px;object-fit:contain;">
          <div>
            <div class="fw-bold">PW DMI Prov Kalteng</div>
            <div class="small text-muted">Panel Administrasi Berjenjang</div>
          </div>
        </div>

        <div class="mb-4">
          <h1 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Masuk Panel Admin</h1>
          <p class="small text-muted mb-0">Gunakan akun Super Admin PW DMI, PD DMI Kab/Kota, atau Admin Masjid (DKM/Takmir).</p>
        </div>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger small py-2 px-3 rounded-3 border-0 mb-3">
            <i class="fa-solid fa-circle-exclamation me-1"></i><?= e($error) ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
          <div class="alert alert-success small py-2 px-3 rounded-3 border-0 mb-3">
            <i class="fa-solid fa-circle-check me-1"></i><?= e($success) ?>
          </div>
        <?php endif; ?>

        <form action="<?= site_url('auth/login') ?>" method="post" autocomplete="on">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="identifier" class="form-label small">Username atau Email</label>
            <input type="text" class="form-control py-2" id="identifier" name="identifier" value="<?= set_value('identifier') ?>" placeholder="contoh: superadmin" required autofocus>
          </div>

          <div class="mb-4">
            <label for="password" class="form-label small">Password</label>
            <div class="input-group">
              <input type="password" class="form-control py-2" id="password" name="password" placeholder="Masukkan password" required>
              <button class="btn btn-adm-ghost px-3" type="button" id="togglePw" aria-label="Tampilkan password"><i class="fa-regular fa-eye"></i></button>
            </div>
          </div>

          <div class="d-grid mb-4">
            <button type="submit" class="btn btn-adm-primary py-2">
              Masuk ke Dashboard <i class="fa-solid fa-arrow-right ms-2"></i>
            </button>
          </div>
        </form>

        <?php if (function_exists('simas_env_bool') && simas_env_bool('APP_SHOW_DEMO_ACCOUNTS', FALSE)): ?>
        <div class="pt-3 border-top">
          <div class="small fw-semibold text-muted mb-2">Akses cepat akun demo (klik untuk mengisi):</div>
          <div class="d-grid gap-2">
            <button type="button" class="adm-demo-chip" data-demo-user="superadmin">
              <span><strong>Super Admin</strong> &mdash; PW DMI Prov Kalteng</span>
              <code>superadmin</code>
            </button>
            <button type="button" class="adm-demo-chip" data-demo-user="pd_palangkaraya">
              <span><strong>Admin Kab/Kota</strong> &mdash; PD DMI Palangka Raya</span>
              <code>pd_palangkaraya</code>
            </button>
            <button type="button" class="adm-demo-chip" data-demo-user="dkm_darussalam">
              <span><strong>Admin Masjid</strong> &mdash; Masjid Raya Darussalam</span>
              <code>dkm_darussalam</code>
            </button>
          </div>
        </div>
        <?php endif; ?>

        <div class="mt-4 text-center">
          <a href="<?= site_url() ?>" class="small text-decoration-none fw-semibold" style="color:var(--adm-brand);">
            &larr; Kembali ke Portal Publik PW DMI Prov Kalteng
          </a>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('togglePw').addEventListener('click', function () {
      var el = document.getElementById('password');
      var icon = this.querySelector('i');
      if (el.type === 'password') {
        el.type = 'text';
        icon.className = 'fa-regular fa-eye-slash';
      } else {
        el.type = 'password';
        icon.className = 'fa-regular fa-eye';
      }
    });
    <?php if (function_exists('simas_env_bool') && simas_env_bool('APP_SHOW_DEMO_ACCOUNTS', FALSE)): ?>
    document.querySelectorAll('[data-demo-user]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('identifier').value = this.getAttribute('data-demo-user');
        document.getElementById('password').value = 'DmiKalteng2026!';
        document.getElementById('password').focus();
      });
    });
    <?php endif; ?>
  </script>
</body>
</html>
