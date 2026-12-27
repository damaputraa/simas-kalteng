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
  <link href="<?= e(base_url('assets/css/admin.css')) ?>?v=<?= e(@filemtime(FCPATH . 'assets/css/admin.css') ?: '20261225') ?>" rel="stylesheet">
</head>
<body class="adm-body py-4 px-3">
  <div class="container" style="max-width:680px;">
    <div class="text-center mb-4">
      <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Prov Kalteng" style="height:56px;width:56px;background:#fff;border-radius:50%;padding:3px;" class="shadow-sm mb-2">
      <h1 class="h4 fw-bold text-dark mb-1">Aktivasi Akun Pengurus Masjid</h1>
      <p class="small text-muted mb-0">Portal Resmi PW DMI Prov Kalteng &amp; PD DMI Kabupaten/Kota</p>
    </div>

    <?php if (!empty($invalid_reason)): ?>
      <div class="adm-card p-4 text-center">
        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:54px;height:54px;background:#fee2e2;color:#dc2626;">
          <i class="fa-solid fa-link-slash fa-lg"></i>
        </div>
        <h2 class="h6 fw-bold text-dark mb-2">Tautan Tidak Berlaku</h2>
        <p class="small text-muted mb-4"><?= e($invalid_reason) ?></p>
        <a href="<?= site_url('auth/login') ?>" class="btn btn-adm-primary btn-sm px-4">Ke Halaman Login</a>
      </div>
    <?php else: ?>
      <!-- Info Masjid Terdaftar -->
      <div class="adm-card mb-3" style="border-left:5px solid #005f54 !important;">
        <div class="adm-card-body py-3">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
            <span class="badge badge-simas-emerald"><?= e($invite->jenis_ri) ?> Terdaftar</span>
            <code><?= e($invite->kode_registrasi) ?></code>
          </div>
          <div class="fw-bold text-dark fs-6"><?= e($invite->masjid_nama) ?></div>
          <div class="small text-muted"><?= e($invite->masjid_alamat) ?>, Kec. <?= e($invite->kecamatan_nama) ?>, <?= e($invite->kabupaten_nama) ?></div>
          <?php if (!empty($invite->instruksi)):
            // Normalisasi instruksi lama bila masih memuat poin 1/4 versi sebelumnya
            $inst_raw = (string)$invite->instruksi;
            $inst_lines = preg_split('/\r\n|\r|\n/', $inst_raw);
            $inst_clean = array();
            $step_no = 0;
            $in_steps = FALSE;
            foreach ($inst_lines as $ln) {
                $trim_ln = trim($ln);
                if (stripos($trim_ln, 'Langkah aktivasi') === 0) {
                    $in_steps = TRUE;
                    $inst_clean[] = $ln;
                    continue;
                }
                if ($in_steps && preg_match('/^\d+\.\s*(.+)$/', $trim_ln, $mm)) {
                    $txt_step = trim($mm[1]);
                    if (stripos($txt_step, 'Buka tautan pendaftaran akun di bawah ini') === 0) {
                        continue;
                    }
                    if (stripos($txt_step, 'Setelah selesai, masuk ke Panel Admin Masjid untuk melengkapi') === 0) {
                        $txt_step = 'Setelah selesai, masuk ke Panel Admin Masjid untuk melengkapi data bangunan masjid/mushalla, pengurus/marbot, buku kas, jadwal kegiatan, dan data lainnya.';
                    }
                    $step_no++;
                    $inst_clean[] = $step_no . '. ' . $txt_step;
                } else {
                    $inst_clean[] = $ln;
                }
            }
            $inst_display = implode("\n", $inst_clean);
          ?>
            <div class="mt-3 p-3 rounded-3 bg-light border small text-secondary" style="line-height:1.6;">
              <div class="fw-bold text-dark mb-1"><i class="fa-solid fa-circle-info text-success me-1"></i>Instruksi dari PD DMI <?= e($invite->kabupaten_nama) ?>:</div>
              <?= nl2br(e($inst_display)) ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger small rounded-3">
          <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <div class="adm-card">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-user-plus text-success"></i>Buat Akun Pengurus (Admin Masjid)</h2>
        </div>
        <div class="adm-card-body">
          <form method="post" class="row g-3 small">
            <?= csrf_field() ?>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Nama Lengkap Pengurus <span class="text-danger">*</span></label>
              <input type="text" name="nama_lengkap" class="form-control" value="<?= e(set_value('nama_lengkap', $invite->nama_penerima)) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Jabatan di Masjid</label>
              <?php
              $jab_opts_da = array('Ketua Masjid / Takmir', 'Sekretaris Masjid', 'Bendahara Masjid', 'Pengurus Masjid', 'Remaja Masjid');
              $da_jab_sel = set_value('jabatan_select', 'Pengurus Masjid');
              ?>
              <select name="jabatan_select" id="daJabSel" class="form-select">
                <?php foreach ($jab_opts_da as $jo): ?>
                  <option value="<?= e($jo) ?>" <?= ($da_jab_sel === $jo) ? 'selected' : '' ?>><?= e($jo) ?></option>
                <?php endforeach; ?>
                <option value="__lainnya__" <?= ($da_jab_sel === '__lainnya__') ? 'selected' : '' ?>>Lainnya (Ketik Sendiri)...</option>
              </select>
              <div id="daJabCustomWrap" class="mt-2 <?= ($da_jab_sel === '__lainnya__') ? '' : 'd-none' ?>">
                <input type="text" name="jabatan_custom" id="daJabCustom" class="form-control form-control-sm" value="<?= e(set_value('jabatan_custom')) ?>" placeholder="Ketik jabatan sendiri...">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Username Login <span class="text-danger">*</span></label>
              <input type="text" name="username" class="form-control font-monospace" value="<?= e(set_value('username')) ?>" placeholder="contoh: dkm_alikhlas" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" value="<?= e(set_value('email')) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">No. HP / WhatsApp</label>
              <input type="text" name="no_hp" class="form-control" value="<?= e(set_value('no_hp', $invite->no_hp_penerima)) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Password Baru <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="password" name="password" id="daPw1" class="form-control" minlength="8" placeholder="Min. 8 karakter (huruf besar, kecil & angka)" required>
                <button type="button" class="btn btn-adm-ghost px-3 btn-toggle-pw" data-target="#daPw1" aria-label="Lihat kata sandi"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="password" name="password_confirm" id="daPw2" class="form-control" minlength="8" required>
                <button type="button" class="btn btn-adm-ghost px-3 btn-toggle-pw" data-target="#daPw2" aria-label="Lihat konfirmasi sandi"><i class="fa-regular fa-eye"></i></button>
              </div>
            </div>
            <div class="col-12 pt-2 d-flex flex-wrap justify-content-end align-items-center gap-2">
              <button type="submit" class="btn btn-adm-primary px-4 py-2"><i class="fa-solid fa-check me-1"></i>Aktifkan Akun Pengurus</button>
            </div>
          </form>
        </div>
      </div>
    <?php endif; ?>
  </div>
  <script>
    document.querySelectorAll('.btn-toggle-pw').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var inp = document.querySelector(this.getAttribute('data-target'));
        var ic = this.querySelector('i');
        if (!inp) return;
        if (inp.type === 'password') {
          inp.type = 'text';
          ic.className = 'fa-regular fa-eye-slash';
        } else {
          inp.type = 'password';
          ic.className = 'fa-regular fa-eye';
        }
      });
    });
    var daJabSel = document.getElementById('daJabSel');
    if (daJabSel) {
      var syncDaJab = function () {
        var isOther = daJabSel.value === '__lainnya__';
        var wrap = document.getElementById('daJabCustomWrap');
        var cust = document.getElementById('daJabCustom');
        if (wrap) wrap.classList.toggle('d-none', !isOther);
        if (cust) cust.required = isOther;
      };
      daJabSel.addEventListener('change', syncDaJab);
      syncDaJab();
    }
  </script>
</body>
</html>
