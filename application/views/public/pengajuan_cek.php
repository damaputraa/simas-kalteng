<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <h1 class="h3 fw-bold mb-1"><i class="fa-solid fa-magnifying-glass me-2" style="color:#ffe082;"></i>Cek Status Pendaftaran Masjid / Mushalla</h1>
    <p class="small opacity-85 mb-0">Masukkan kode tiket pendaftaran Anda untuk melihat progres verifikasi dari PD DMI Kab/Kota &amp; PW DMI Prov Kalteng</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
          <form action="<?= site_url('pengajuan/cek-status') ?>" method="get" class="row g-2 align-items-end">
            <div class="col-sm-9">
              <label class="form-label small fw-semibold">Kode Tiket Pengajuan</label>
              <input type="text" name="kode" class="form-control form-control-lg font-monospace" value="<?= e($kode) ?>" placeholder="Contoh: DMI-20260001" required>
            </div>
            <div class="col-sm-3 d-grid">
              <button type="submit" class="btn btn-simas-teal btn-lg">Periksa</button>
            </div>
          </form>
        </div>
      </div>

      <?php if ($kode !== '' && !$hasil): ?>
        <div class="alert alert-warning rounded-4 text-center py-4">
          <i class="fa-solid fa-circle-info fa-2x mb-2"></i>
          <div class="fw-bold">Kode tiket <code><?= e($kode) ?></code> tidak ditemukan.</div>
          <small class="text-muted">Periksa kembali huruf besar dan angka pada kode tiket pengajuan Anda.</small>
        </div>
      <?php elseif ($hasil): ?>
        <?php
        $step_map = array(
            'diajukan'            => 1,
            'verifikasi_kabkota'  => 2,
            'revisi_kabkota'      => 2,
            'ditolak_kabkota'     => 2,
            'diteruskan_provinsi' => 3,
            'verifikasi'          => 3,
            'revisi_provinsi'     => 3,
            'disetujui'           => 4,
            'dicairkan'           => 4,
            'ditolak'             => 4,
            'selesai'             => 5
        );
        $is_reg = Pengajuan_model::is_registrasi_kategori($hasil->kategori, $hasil->judul);
        $steps = $is_reg
            ? array(1 => 'Diajukan', 2 => 'Verifikasi Kab/Kota', 3 => 'Masuk Provinsi', 4 => 'Disetujui Provinsi', 5 => 'Terdaftar')
            : array(1 => 'Diajukan', 2 => 'Verifikasi Kab/Kota', 3 => 'Masuk Provinsi', 4 => 'Disetujui / Cair', 5 => 'Selesai');
        $cur_step = isset($step_map[$hasil->status]) ? $step_map[$hasil->status] : 1;
        $is_rej = in_array($hasil->status, array('ditolak_kabkota', 'ditolak'), TRUE);
        ?>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
          <div class="card-header text-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background:linear-gradient(100deg,#003d36,#005f54);">
            <div>
              <div class="small opacity-75">Kode Tiket Pengajuan</div>
              <div class="h5 fw-bold font-monospace mb-0"><?= e($hasil->kode_tiket) ?></div>
            </div>
            <div><?= badge_pengajuan($hasil->status) ?></div>
          </div>
          <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-4 position-relative gap-1">
              <?php foreach ($steps as $num => $lbl):
                $done = ($num < $cur_step) || ($num === $cur_step && !$is_rej);
                $fail = ($num === $cur_step && $is_rej);
              ?>
                <div class="text-center flex-fill">
                  <div class="mx-auto mb-1 rounded-circle d-flex align-items-center justify-content-center fw-bold small"
                       style="width:32px;height:32px;background:<?= $fail ? '#dc2626' : ($done ? '#00897b' : '#e5e7eb') ?>;color:<?= ($done || $fail) ? '#fff' : '#6b7280' ?>;">
                    <?= $fail ? '<i class="fa-solid fa-xmark"></i>' : ($done ? '<i class="fa-solid fa-check"></i>' : $num) ?>
                  </div>
                  <div style="font-size:0.72rem;" class="<?= $fail ? 'fw-bold text-danger' : ($done ? 'fw-bold text-success' : 'text-muted') ?>"><?= e($lbl) ?></div>
                </div>
              <?php endforeach; ?>
            </div>

            <table class="table table-sm table-borderless small mb-3">
              <tr class="border-bottom"><th class="text-muted py-2" style="width:34%;">Kategori</th><td class="py-2"><span class="badge bg-light text-dark border"><?= e($hasil->kategori) ?></span></td></tr>
              <tr class="border-bottom"><th class="text-muted py-2">Judul Pengajuan</th><td class="fw-bold py-2"><?= e($hasil->judul) ?></td></tr>
              <tr class="border-bottom"><th class="text-muted py-2">Masjid / Mushalla</th><td class="py-2"><?= e($hasil->nama_masjid) ?> (<?= e($hasil->jenis_rumah_ibadah) ?>)</td></tr>
              <tr class="border-bottom"><th class="text-muted py-2">Wilayah</th><td class="py-2"><?= e($hasil->kabupaten_nama ?: '-') ?><?= $hasil->kecamatan_nama ? ', Kec. ' . e($hasil->kecamatan_nama) : '' ?></td></tr>
              <tr class="border-bottom"><th class="text-muted py-2">Pemohon</th><td class="py-2"><?= e($hasil->pemohon_nama) ?> (<?= e(mask_phone($hasil->pemohon_hp)) ?>)</td></tr>
              <tr class="border-bottom"><th class="text-muted py-2">Tanggal Diajukan</th><td class="py-2"><?= e(format_tanggal_indo($hasil->created_at, TRUE)) ?></td></tr>
              <tr class="border-bottom"><th class="text-muted py-2">Berkas Terlampir</th><td class="py-2"><strong><?= count($hasil->berkas) ?></strong> berkas dokumen tercatat aman di sistem</td></tr>
              <?php if (!$is_reg && (float)$hasil->nominal_diajukan > 0): ?>
                <tr class="border-bottom"><th class="text-muted py-2">Nominal Diajukan / Disetujui</th><td class="py-2"><?= format_rupiah($hasil->nominal_diajukan) ?> / <strong class="text-success"><?= format_rupiah($hasil->nominal_disetujui) ?></strong></td></tr>
              <?php endif; ?>
              <?php if (!$is_reg && !empty($hasil->tenggat_lpj)): ?>
                <tr class="border-bottom"><th class="text-muted py-2">Status LPJ</th><td class="py-2"><?= !empty($hasil->lpj_file_path) ? '<span class="badge bg-success">LPJ Sudah Diunggah</span>' : '<span class="badge bg-warning text-dark">Menunggu LPJ (Tenggat: ' . e(format_tanggal_indo($hasil->tenggat_lpj)) . ')</span>' ?></td></tr>
              <?php endif; ?>
              <?php if (!empty($hasil->catatan_kabkota)): ?>
                <tr class="border-bottom"><th class="text-muted py-2">Catatan PD DMI Kab/Kota</th><td class="py-2"><?= nl2br(e($hasil->catatan_kabkota)) ?></td></tr>
              <?php endif; ?>
              <tr><th class="text-muted py-2">Catatan PW DMI Prov Kalteng</th><td class="py-2"><?= !empty($hasil->catatan_admin) ? nl2br(e($hasil->catatan_admin)) : '<span class="text-muted">Belum ada catatan tambahan.</span>' ?></td></tr>
            </table>

            <div class="small text-muted bg-light p-3 rounded-3">
              <i class="fa-solid fa-lock me-1 text-success"></i>Demi keamanan data sensitif, file berkas lampiran hanya dapat diunduh melalui akun <strong>Admin Masjid</strong> pemilik, <strong>PD DMI Kab/Kota</strong>, atau <strong>Admin Prov. (PW DMI)</strong>.
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
