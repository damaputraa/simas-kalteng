<?php
$role          = $current_user->role_slug;
$is_super      = is_prov_admin($role);
$is_kab        = ($role === 'admin_kabkota');
$is_masjid     = ($role === 'admin_masjid');
$is_registrasi = Pengajuan_model::is_registrasi_kategori($item->kategori, $item->judul);

$step_index_map = array(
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
$cur_step = isset($step_index_map[$item->status]) ? $step_index_map[$item->status] : 1;
$is_rejected = in_array($item->status, array('ditolak_kabkota', 'ditolak'), TRUE);
$is_revisi   = in_array($item->status, array('revisi_kabkota', 'revisi_provinsi'), TRUE);
$flow_steps  = $is_registrasi
    ? array(
        1 => 'Diajukan',
        2 => 'Verifikasi Kab/Kota',
        3 => 'Masuk Admin Prov.',
        4 => 'Disetujui Provinsi',
        5 => 'Terdaftar di Direktori'
    )
    : array(
        1 => 'Diajukan Masjid',
        2 => 'Verifikasi Kab/Kota',
        3 => 'Masuk Admin Prov.',
        4 => 'Persetujuan & Cair',
        5 => 'LPJ & Selesai'
    );
$kab_locked = in_array($item->status, array('verifikasi', 'disetujui', 'dicairkan', 'selesai', 'ditolak'), TRUE);
$can_upload_lpj = !$is_registrasi && ($is_masjid || $is_kab) && in_array($item->status, array('dicairkan', 'disetujui'), TRUE);
$can_submit_revisi = ($is_masjid && in_array($item->status, array('revisi_kabkota', 'ditolak_kabkota', 'revisi_provinsi'), TRUE))
                  || ($is_kab && $item->status === 'revisi_provinsi');
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">
      <?= $is_registrasi ? 'Detail Registrasi Masjid / Mushalla' : 'Detail Pengajuan' ?> <code><?= e($item->kode_tiket) ?></code>
    </h1>
    <p class="adm-page-sub"><?= e($item->judul) ?></p>
  </div>
  <div class="adm-page-actions">
    <?= badge_pengajuan($item->status) ?>
    <a href="<?= site_url('admin/pengajuan') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<!-- Stepper Alur Berjenjang Kab/Kota -> Provinsi -->
<div class="adm-card mb-4">
  <div class="adm-card-body py-3">
    <div class="row g-2 text-center">
      <?php foreach ($flow_steps as $num => $lbl):
        $done = ($num < $cur_step) || ($num === $cur_step && !$is_rejected && !$is_revisi);
        $fail = ($num === $cur_step && $is_rejected);
        $rev  = ($num === $cur_step && $is_revisi);
        $bg   = $fail ? '#dc2626' : ($rev ? '#d97706' : ($done ? '#005f54' : '#e2e8f0'));
        $fg   = ($fail || $rev || $done) ? '#ffffff' : '#64748b';
      ?>
        <div class="col">
          <div class="mx-auto mb-1 rounded-circle d-flex align-items-center justify-content-center fw-bold small" style="width:32px;height:32px;background:<?= $bg ?>;color:<?= $fg ?>;">
            <?php if ($fail): ?><i class="fa-solid fa-xmark"></i><?php elseif ($rev): ?><i class="fa-solid fa-rotate-left"></i><?php elseif ($done): ?><i class="fa-solid fa-check"></i><?php else: ?><?= $num ?><?php endif; ?>
          </div>
          <div class="small <?= $fail ? 'text-danger fw-bold' : ($rev ? 'text-warning-emphasis fw-bold' : ($done ? 'fw-bold text-dark' : 'text-muted')) ?>" style="font-size:0.75rem;"><?= e($lbl) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Left: Detail, Berkas, Revisi & LPJ -->
  <div class="col-lg-7">
    <div class="adm-card mb-4">
      <div class="adm-card-head">
        <h2 class="adm-card-title">
          <i class="fa-solid <?= $is_registrasi ? 'fa-mosque' : 'fa-file-lines' ?> text-success"></i>
          <?= $is_registrasi ? 'Informasi Registrasi Masjid / Mushalla (Direktori Portal)' : 'Informasi Pengajuan' ?>
        </h2>
      </div>
      <div class="adm-card-body">
        <div class="table-responsive">
          <table class="table table-sm table-borderless small mb-0">
            <tr class="border-bottom"><th class="text-muted py-2" style="width:34%;">Kode Tiket</th><td class="py-2"><code><?= e($item->kode_tiket) ?></code></td></tr>
            <tr class="border-bottom"><th class="text-muted py-2">Kategori</th><td class="py-2"><span class="badge badge-simas-slate"><?= e($item->kategori) ?></span></td></tr>
            <tr class="border-bottom"><th class="text-muted py-2">Masjid / Mushalla</th><td class="py-2 fw-bold text-dark"><?= e($item->nama_masjid) ?> (<?= e($item->jenis_rumah_ibadah) ?>)</td></tr>
            <tr class="border-bottom"><th class="text-muted py-2">Wilayah &amp; Alamat</th><td class="py-2"><?= e($item->alamat ?: '-') ?><?= $item->kabupaten_nama ? ' &mdash; ' . e($item->kabupaten_nama) : '' ?></td></tr>
            <tr class="border-bottom"><th class="text-muted py-2"><?= $is_registrasi ? 'Pendaftar / Narahubung' : 'Pemohon' ?></th><td class="py-2"><?= e($item->pemohon_nama) ?> &bull; HP: <?= e($item->pemohon_hp) ?><?= $item->pemohon_email ? ' &bull; ' . e($item->pemohon_email) : '' ?></td></tr>
            <?php if (!$is_registrasi): ?>
              <tr class="border-bottom"><th class="text-muted py-2">Nominal Diajukan</th><td class="py-2 fw-semibold text-dark"><?= format_rupiah($item->nominal_diajukan) ?></td></tr>
              <tr class="border-bottom"><th class="text-muted py-2">Nominal Disetujui</th><td class="py-2 fw-bold text-success"><?= format_rupiah($item->nominal_disetujui) ?></td></tr>
            <?php endif; ?>
            <tr class="border-bottom"><th class="text-muted py-2">Tanggal Diajukan</th><td class="py-2"><?= e(format_tanggal_indo($item->created_at, TRUE)) ?></td></tr>
            <tr><th class="text-muted py-2"><?= $is_registrasi ? 'Uraian Profil &amp; Keterangan' : 'Uraian Pengajuan' ?></th><td class="py-2"><?= nl2br(e($item->uraian)) ?></td></tr>
          </table>
        </div>

        <?php if (!$is_registrasi && $sensitif && !empty($sensitif->nomor_rekening)): ?>
          <div class="mt-3 p-3 rounded-3 border bg-light small">
            <div class="fw-bold text-success mb-1"><i class="fa-solid fa-building-columns me-1"></i>Data Rekening Resmi Masjid (Terlindungi)</div>
            <div>Bank: <strong><?= e($sensitif->nama_bank) ?></strong> &bull; No. Rekening: <code><?= e($sensitif->nomor_rekening) ?></code></div>
            <div>Atas Nama: <strong><?= e($sensitif->atas_nama_rekening) ?></strong></div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Form Pengiriman Ulang Revisi (Jika Diminta Revisi oleh Kab/Kota atau Provinsi) -->
    <?php if ($can_submit_revisi): ?>
      <div class="adm-card mb-4 border-warning">
        <div class="adm-card-head bg-warning-subtle">
          <h2 class="adm-card-title" style="color:#92400e;"><i class="fa-solid fa-pen-to-square"></i>Kirim Perbaikan / Revisi <?= $is_registrasi ? 'Registrasi' : 'Pengajuan' ?></h2>
        </div>
        <div class="adm-card-body">
          <p class="small text-secondary mb-3">
            <?= $is_kab
              ? 'Admin Prov. (PW DMI) meminta revisi untuk berkas ini. Perbarui uraian/lampiran revisi lalu ajukan kembali ke Provinsi.'
              : 'Lengkapi catatan atau berkas revisi sesuai arahan, lalu kirim ulang ke PD DMI Kabupaten/Kota untuk diproses kembali ke Provinsi.' ?>
          </p>
          <form action="<?= site_url('admin/pengajuan/revisi-kirim/' . (int)$item->id) ?>" method="post" enctype="multipart/form-data" class="row g-3 small">
            <?= csrf_field() ?>
            <?php if ($is_registrasi): ?>
              <input type="hidden" name="nominal_diajukan" value="0">
              <div class="col-12">
                <label class="form-label fw-semibold">Tambah Berkas Revisi Pendaftaran (Opsional, Maks 5 File)</label>
                <input type="file" name="berkas[]" class="form-control form-control-sm" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp">
              </div>
            <?php else: ?>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Nominal Diajukan (Rp)</label>
                <input type="number" name="nominal_diajukan" class="form-control form-control-sm" min="0" step="1000" value="<?= (float)$item->nominal_diajukan ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Tambah Berkas Revisi (Opsional, Maks 5 File)</label>
                <input type="file" name="berkas[]" class="form-control form-control-sm" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp">
              </div>
            <?php endif; ?>
            <div class="col-12">
              <label class="form-label fw-semibold"><?= $is_registrasi ? 'Uraian Profil &amp; Keterangan (Perbarui bila perlu)' : 'Uraian Pengajuan (Perbarui bila perlu)' ?></label>
              <textarea name="uraian" rows="3" class="form-control form-control-sm"><?= e($item->uraian) ?></textarea>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Catatan Perbaikan / Revisi</label>
              <input type="text" name="catatan_revisi" class="form-control form-control-sm" placeholder="<?= $is_registrasi ? 'Contoh: Sudah melampirkan SK Takmir dan foto bangunan terbaru' : 'Contoh: Sudah melampirkan RAB revisi dan surat pengantar terbaru' ?>">
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-adm-primary btn-sm px-4"><i class="fa-solid fa-paper-plane me-1"></i>Kirim Ulang Revisi</button>
            </div>
          </form>
        </div>
      </div>
    <?php endif; ?>

    <!-- Daftar Berkas Lampiran (RBAC Protected Download) -->
    <?php $r_pjt = $current_user->role_slug; ?>
    <?php if (card_enabled('card_pjt_berkas', $r_pjt)): ?>
    <div class="adm-card mb-4">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-paperclip text-success"></i>Berkas Lampiran (<?= count($item->berkas) ?>)</h2>
      </div>
      <div class="adm-card-body">
        <?php if (empty($item->berkas)): ?>
          <p class="small text-muted mb-0">Tidak ada berkas lampiran yang diunggah pada pengajuan ini.</p>
        <?php else: ?>
          <div class="d-grid gap-2">
            <?php foreach ($item->berkas as $b): ?>
              <div class="p-2 px-3 rounded-3 border bg-light d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                <div class="text-truncate min-w-0 flex-grow-1">
                  <i class="fa-regular fa-file-lines text-success me-2"></i>
                  <strong class="text-dark"><?= e($b->nama_berkas) ?></strong>
                  <span class="text-muted ms-1">(<?= number_format($b->ukuran_bytes / 1024, 1) ?> KB)</span>
                </div>
                <a href="<?= site_url('admin/pengajuan/berkas/' . (int)$b->id) ?>" class="btn btn-outline-success btn-sm flex-shrink-0">
                  <i class="fa-solid fa-download"></i>Unduh
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($item->bukti_transfer_path)): ?>
          <div class="mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small">
            <div>
              <i class="fa-solid <?= $is_registrasi ? 'fa-file-shield' : 'fa-receipt' ?> text-success me-2"></i>
              <strong><?= $is_registrasi ? 'SK / Surat Keterangan Registrasi' : 'Bukti Transfer / Pencairan' ?></strong>
              <?= (!$is_registrasi && $item->tanggal_cair) ? '(' . e(format_tanggal_indo($item->tanggal_cair)) . ')' : '' ?>
            </div>
            <a href="<?= site_url('admin/pengajuan/file/' . (int)$item->id . '/bukti') ?>" class="btn btn-outline-primary btn-sm">
              <i class="fa-solid fa-download"></i><?= $is_registrasi ? 'Unduh Dokumen' : 'Unduh Bukti' ?>
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!$is_registrasi && card_enabled('card_pjt_lpj', $r_pjt)): ?>
      <!-- Bagian Status & Unggah LPJ (Khusus pengajuan bantuan dana; tidak tampil pada registrasi direktori portal) -->
      <div class="adm-card">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-file-circle-check" style="color:var(--adm-warning);"></i>Laporan Pertanggungjawaban (LPJ)</h2>
          <?php if (($is_masjid || $is_kab) && !empty($tpl_lpj)): ?>
            <a href="<?= site_url('admin/pengajuan/format-dokumen') ?>" target="_blank" class="btn btn-adm-ghost btn-sm">
              <i class="fa-brands fa-google-drive text-primary"></i>Unduh Format LPJ
            </a>
          <?php endif; ?>
        </div>
        <div class="adm-card-body">
          <?php if (!empty($item->tenggat_lpj)): ?>
            <div class="small text-muted mb-2">Tenggat Pengumpulan LPJ: <strong><?= e(format_tanggal_indo($item->tenggat_lpj)) ?></strong></div>
          <?php endif; ?>

          <?php if (!empty($item->lpj_file_path)): ?>
            <div class="alert alert-success small d-flex flex-wrap justify-content-between align-items-center gap-2">
              <div>
                <strong>LPJ sudah diunggah</strong> (<?= e(format_tanggal_indo($item->lpj_submitted_at, TRUE)) ?>)
                <?php if (!empty($item->lpj_catatan)): ?><div class="mt-1"><?= e($item->lpj_catatan) ?></div><?php endif; ?>
              </div>
              <a href="<?= site_url('admin/pengajuan/file/' . (int)$item->id . '/lpj') ?>" class="btn btn-adm-primary btn-sm flex-shrink-0"><i class="fa-solid fa-download"></i>Unduh LPJ</a>
            </div>
          <?php endif; ?>

          <?php if ($is_super): ?>
            <?php if (empty($item->lpj_file_path)): ?>
              <p class="small text-muted mb-0">
                <i class="fa-solid fa-circle-info me-1 text-primary"></i>
                Pengunggahan berkas LPJ dilakukan oleh <strong>Pengurus</strong> atau <strong>Admin Kab/Kota (PD DMI)</strong> setelah dana disetujui/dicairkan. Admin Prov. (PW DMI) bertugas meninjau &amp; mengunduh LPJ yang masuk.
              </p>
            <?php endif; ?>
          <?php elseif ($can_upload_lpj): ?>
            <?php if (!empty($tpl_lpj)): ?>
              <div class="p-2 px-3 rounded-3 border bg-light small mb-3">
                <div class="fw-semibold text-dark mb-1"><i class="fa-brands fa-google-drive text-primary me-1"></i>Unduh Format LPJ dari Provinsi:</div>
                <div class="d-flex flex-wrap gap-2">
                  <?php foreach ($tpl_lpj as $tl): ?>
                    <a href="<?= e($tl->gdrive_url) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size:0.76rem;">
                      <i class="fa-solid fa-download me-1"></i><?= e($tl->judul) ?>
                    </a>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>
            <form action="<?= site_url('admin/pengajuan/lpj/' . (int)$item->id) ?>" method="post" enctype="multipart/form-data" class="row g-2 mt-1">
              <?= csrf_field() ?>
              <div class="col-12">
                <label class="form-label">Unggah Berkas LPJ (Nota / Kwitansi / Foto Hasil — PDF/DOCX/JPG)</label>
                <input type="file" name="file_lpj" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" required>
              </div>
              <div class="col-12">
                <textarea name="lpj_catatan" rows="2" class="form-control form-control-sm" placeholder="Ringkasan realisasi penggunaan dana / kegiatan..."></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-upload"></i>Unggah LPJ</button>
              </div>
            </form>
          <?php else: ?>
            <p class="small text-muted mb-0">Unggah LPJ tersedia setelah pengajuan berstatus <strong>Disetujui / Dicairkan</strong> oleh Admin Prov. (PW DMI).</p>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Right Column: Panel Berjenjang (Tahap 1 Kab/Kota -> Tahap 2 Admin Prov. PW DMI) -->
  <?php $cpjt_1 = card_enabled('card_pjt_tahap1', $r_pjt); $cpjt_2 = card_enabled('card_pjt_tahap2', $r_pjt); ?>
  <?php if ($cpjt_1 || $cpjt_2): ?>
  <div class="col-lg-5">
    <!-- Tahap 1: Verifikasi PD DMI Kabupaten/Kota -->
    <?php if ($cpjt_1): ?>
    <div class="adm-card mb-4">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-share-from-square text-primary"></i>Tahap 1: Proses PD DMI Kab/Kota</h2>
      </div>
      <div class="adm-card-body">
        <?php if (!empty($item->catatan_kabkota)): ?>
          <div class="alert alert-light small mb-3">
            <div class="fw-bold mb-1">Catatan Rekomendasi PD DMI Kab/Kota:</div>
            <div><?= nl2br(e($item->catatan_kabkota)) ?></div>
            <?php if (!empty($item->kabkota_handler_nama)): ?>
              <div class="text-muted mt-1" style="font-size:0.75rem;">Diproses oleh <?= e($item->kabkota_handler_nama) ?> &bull; <?= e(format_tanggal_indo($item->kabkota_handled_at, TRUE)) ?></div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if ($is_kab && !$kab_locked): ?>
          <form action="<?= site_url('admin/pengajuan/verifikasi-kabkota/' . (int)$item->id) ?>" method="post" class="d-grid gap-3">
            <?= csrf_field() ?>
            <div>
              <label class="form-label">Tindakan PD DMI <?= e($current_user->kabupaten_nama) ?></label>
              <select name="aksi_kabkota" class="form-select form-select-sm" required>
                <option value="diteruskan_provinsi" selected>Verifikasi &amp; Ajukan ke Admin Prov. (PW DMI)</option>
                <option value="verifikasi_kabkota" <?= ($item->status === 'verifikasi_kabkota') ? 'selected' : '' ?>>Tandai Sedang Diperiksa Kab/Kota</option>
                <option value="revisi_kabkota" <?= ($item->status === 'revisi_kabkota') ? 'selected' : '' ?>>Minta Revisi ke Pengurus Masjid</option>
                <option value="ditolak_kabkota">Tolak di Tingkat Kab/Kota</option>
              </select>
            </div>
            <div>
              <label class="form-label">Catatan / Rekomendasi PD DMI Kab/Kota</label>
              <textarea name="catatan_kabkota" rows="3" class="form-control form-control-sm" placeholder="Tuliskan hasil verifikasi, instruksi revisi, atau rekomendasi untuk Provinsi..."><?= e($item->catatan_kabkota) ?></textarea>
            </div>
            <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-paper-plane"></i>Simpan &amp; Proses</button>
          </form>
        <?php elseif ($is_kab && $kab_locked): ?>
          <div class="small text-muted">Berkas ini telah masuk dan diproses di tingkat <strong>Admin Prov. (PW DMI)</strong>.</div>
        <?php elseif (empty($item->catatan_kabkota)): ?>
          <div class="small text-muted">Menunggu pemeriksaan dan penerusan berkas oleh PD DMI Kabupaten/Kota (<?= e($item->kabupaten_nama ?: 'wilayah setempat') ?>).</div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Tahap 2: Keputusan Akhir Admin Prov. (PW DMI) -->
    <?php if ($cpjt_2): ?>
    <div class="adm-card sticky-lg-top" style="top:84px;">
      <div class="adm-card-head">
        <h2 class="adm-card-title">
          <i class="fa-solid fa-gavel text-success"></i>
          <?= $is_registrasi ? 'Tahap 2: Verifikasi &amp; Pengesahan Provinsi' : 'Tahap 2: Keputusan Admin Prov. (PW DMI)' ?>
        </h2>
      </div>
      <div class="adm-card-body">
        <?php if (!empty($item->catatan_admin)): ?>
          <div class="alert alert-light small mb-3">
            <div class="fw-bold mb-1">Catatan Terakhir Admin Prov. (PW DMI):</div>
            <div><?= nl2br(e($item->catatan_admin)) ?></div>
            <?php if ($item->handler_nama): ?><div class="text-muted mt-1" style="font-size:0.75rem;">Diproses oleh <?= e($item->handler_nama) ?> &bull; <?= e(format_tanggal_indo($item->handled_at, TRUE)) ?></div><?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if ($is_super): ?>
          <?php if (in_array($item->status, array('diajukan', 'verifikasi_kabkota', 'revisi_kabkota', 'ditolak_kabkota'), TRUE)): ?>
            <div class="alert alert-warning small mb-3">
              <i class="fa-solid fa-clock me-1"></i>
              <strong>Catatan Alur:</strong> Berkas ini masih berada pada tahap <strong>PD DMI Kab/Kota</strong> (belum diajukan ke Provinsi). Sebagai Admin Prov. (PW DMI), Anda tetap dapat mengambil alih atau menunggu penerusan Kab/Kota.
            </div>
          <?php endif; ?>
          <form action="<?= site_url('admin/pengajuan/proses/' . (int)$item->id) ?>" method="post" enctype="multipart/form-data" class="d-grid gap-3">
            <?= csrf_field() ?>
            <?php
            $prov_statuses = $is_registrasi
                ? array(
                    'diteruskan_provinsi' => 'Masuk Admin Prov. (PW DMI)',
                    'verifikasi'          => 'Verifikasi Kelengkapan Data & Lapangan',
                    'revisi_provinsi'     => 'Minta Revisi Berkas (Kembalikan ke Kab/Kota & Pemohon)',
                    'disetujui'           => 'Disetujui & Terverifikasi Admin Prov. (PW DMI)',
                    'selesai'             => 'Selesai (Terdaftar pada Direktori Portal)',
                    'ditolak'             => 'Ditolak Admin Prov. (PW DMI)'
                )
                : array(
                    'diteruskan_provinsi' => 'Masuk Admin Prov. (PW DMI)',
                    'verifikasi'          => 'Verifikasi Administrasi & Survei Provinsi',
                    'revisi_provinsi'     => 'Minta Revisi (Kembalikan ke Kab/Kota & Masjid)',
                    'disetujui'           => 'Disetujui Admin Prov. (PW DMI)',
                    'dicairkan'           => 'Dicairkan (Menunggu LPJ)',
                    'selesai'             => 'Selesai (LPJ Terverifikasi)',
                    'ditolak'             => 'Ditolak Admin Prov. (PW DMI)'
                );
            ?>
            <div>
              <label class="form-label"><?= $is_registrasi ? 'Status Verifikasi Registrasi Provinsi' : 'Ubah Status Keputusan Provinsi' ?></label>
              <select name="status" class="form-select form-select-sm" required>
                <?php foreach ($prov_statuses as $st_k => $st_v): ?>
                  <option value="<?= $st_k ?>" <?= ($item->status === $st_k) ? 'selected' : '' ?>><?= e($st_v) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <?php if (!$is_registrasi): ?>
              <div>
                <label class="form-label">Nominal Disetujui (Rp)</label>
                <input type="number" name="nominal_disetujui" class="form-control form-control-sm" min="0" step="1000" value="<?= (float)$item->nominal_disetujui ?>">
              </div>
              <div class="row g-2">
                <div class="col-6">
                  <label class="form-label">Tanggal Pencairan</label>
                  <input type="date" name="tanggal_cair" class="form-control form-control-sm" value="<?= e($item->tanggal_cair) ?>">
                </div>
                <div class="col-6">
                  <label class="form-label">Tenggat LPJ</label>
                  <input type="date" name="tenggat_lpj" class="form-control form-control-sm" value="<?= e($item->tenggat_lpj) ?>">
                </div>
              </div>
            <?php endif; ?>

            <div>
              <label class="form-label"><?= $is_registrasi ? 'Unggah SK / Surat Keterangan Registrasi (Opsional)' : 'Unggah Bukti Transfer / SK Persetujuan (Opsional)' ?></label>
              <input type="file" name="bukti_transfer" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
            </div>
            <div>
              <label class="form-label"><?= $is_registrasi ? 'Catatan Verifikasi / Revisi / Pengesahan' : 'Catatan / Instruksi Revisi / Keputusan' ?></label>
              <textarea name="catatan_admin" rows="4" class="form-control form-control-sm" placeholder="<?= $is_registrasi ? 'Tuliskan hasil verifikasi identitas masjid/mushalla, berkas revisi yang diperlukan, atau keterangan pengesahan registrasi...' : 'Tuliskan hasil verifikasi, rincian revisi yang diperlukan, atau keterangan pencairan...' ?>"><?= e($item->catatan_admin) ?></textarea>
            </div>
            <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-floppy-disk"></i><?= $is_registrasi ? 'Simpan Keputusan Registrasi' : 'Simpan Keputusan Provinsi' ?></button>
          </form>
        <?php else: ?>
          <div class="small text-muted">
            <?= $is_registrasi
              ? 'Verifikasi akhir, permintaan revisi berkas, dan pengesahan registrasi pada direktori portal ditetapkan oleh <strong>Admin Prov. (PW DMI)</strong> setelah berkas diteruskan oleh PD DMI Kabupaten/Kota.'
              : 'Keputusan persetujuan akhir, permintaan revisi provinsi, dan pencairan ditetapkan oleh <strong>Admin Prov. (PW DMI)</strong> setelah berkas diajukan oleh PD DMI Kabupaten/Kota.' ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</div>
