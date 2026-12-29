<?php
$is_super      = is_prov_admin($current_user->role_slug);
$can_sdm_exp   = feature_enabled('sdm_export_excel', $current_user->role_slug);
$can_sdm_imp   = feature_enabled('sdm_import_excel', $current_user->role_slug);
$qs_export = http_build_query(array_filter(array(
    'rumah_ibadah_id' => $filters['rumah_ibadah_id'],
    'jabatan'         => $filters['jabatan']
)));
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= e(ui_text('sdm_title', 'Pengurus dan Marbot Masjid')) ?></h1>
    <p class="adm-page-sub"><?= e(ui_text('sdm_sub', 'Kelola data diri lengkap & foto Takmir, Imam Tetap, Imam Pengganti, Khatib, Muadzin, Kaum/Marbot, Guru TPQ & Remaja Masjid.')) ?></p>
  </div>
  <div class="adm-page-actions">
    <?php if ($can_sdm_exp): ?>
      <a href="<?= site_url('admin/sdm/export-excel') . ($qs_export ? '?' . $qs_export : '') ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-excel text-success"></i>Export Excel</a>
    <?php endif; ?>
    <?php if ($can_sdm_imp): ?>
      <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#modalImportSdm">
        <i class="fa-solid fa-file-import text-primary"></i>Impor / Template Excel
      </button>
    <?php endif; ?>
    <a href="<?= site_url('admin/sdm/tambah') ?>" class="btn btn-adm-primary btn-sm">
      <i class="fa-solid fa-user-plus"></i><?= e(ui_text('sdm_btn_tambah', 'Tambah Pengurus / Marbot')) ?>
    </a>
  </div>
</div>

<!-- Filter Bar -->
<?php $r_sdm = $current_user->role_slug; ?>
<?php if (card_enabled('card_sdm_filter', $r_sdm)): ?>
<div class="adm-card mb-4">
  <div class="adm-card-body py-3">
    <form method="get" action="<?= site_url('admin/sdm') ?>" class="row g-2 g-md-3 align-items-end adm-filter-bar">
      <?php if ($is_super): ?>
        <div class="col-sm-6 col-lg-4">
          <label class="form-label mb-1">Masjid / Mushalla (Ketik Manual)</label>
          <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" data-search-placeholder="Ketik nama masjid / mushalla...">
            <option value="">-- Semua Masjid/Mushalla --</option>
            <?php foreach ($masjids as $m): ?>
              <option value="<?= (int)$m->id ?>" <?= ((int)$filters['rumah_ibadah_id'] === (int)$m->id) ? 'selected' : '' ?>>[<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>
      <div class="col-sm-6 col-lg-<?= $is_super ? '3' : '4' ?>">
        <label class="form-label mb-1">Jabatan / Peran (Bisa Ketik Manual)</label>
        <input type="text" name="jabatan" list="sdmJabatanFilterList" class="form-control form-control-sm" value="<?= e($filters['jabatan']) ?>" placeholder="Ketik atau pilih jabatan/peran...">
        <datalist id="sdmJabatanFilterList">
          <?php foreach ($jabatan_options as $jb): ?>
            <option value="<?= e($jb) ?>">
          <?php endforeach; ?>
        </datalist>
      </div>
      <div class="col-sm-8 col-lg-<?= $is_super ? '3' : '5' ?>">
        <label class="form-label mb-1">Cari Nama / NIK / HP</label>
        <input type="text" name="q" class="form-control form-control-sm" value="<?= e($filters['q']) ?>" placeholder="Ketik nama, NIK, atau nomor HP...">
      </div>
      <div class="col-sm-4 col-lg-<?= $is_super ? '2' : '3' ?> d-flex gap-2">
        <button type="submit" class="btn btn-adm-primary btn-sm flex-fill"><i class="fa-solid fa-filter"></i>Filter</button>
        <a href="<?= site_url('admin/sdm') ?>" class="btn btn-adm-ghost btn-sm" title="Reset Filter">Reset</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- Table -->
<?php if (card_enabled('card_sdm_tabel', $r_sdm)): ?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-people-group text-success"></i>Daftar Pengurus &amp; Marbot Terdata (<?= count($items) ?> Orang)</h2>
    <?php if ($can_sdm_imp): ?>
      <div class="d-flex gap-2 small">
        <a href="<?= site_url('admin/sdm/template-excel') ?>" class="text-success text-decoration-none fw-semibold"><i class="fa-solid fa-download me-1"></i>Template Excel (.xlsx)</a>
      </div>
    <?php endif; ?>
  </div>
  <div class="adm-card-body">
  <div class="table-responsive">
    <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Cari nama, jabatan (Imam Tetap/Pengganti), NIK..." data-dt-empty="Belum ada data pengurus / marbot tercatat.">
      <thead>
        <tr>
          <th>Personel &amp; Foto</th>
          <th>Jabatan</th>
          <?php if ($is_super): ?><th>Masjid / Mushalla</th><?php endif; ?>
          <th>Identitas (NIK / HP)</th>
          <th>Pendidikan &amp; Sertifikasi</th>
          <th>Masa Bakti</th>
          <th class="text-end" data-no-sort="true">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $s):
            $av = avatar_sdm_url($s->foto_path);
            $ini = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $s->nama_lengkap), 0, 2) ?: 'SD');
            $jb_cls = ($s->jabatan === 'Imam Pengganti')
                ? 'badge-simas-teal'
                : (($s->jabatan === 'Imam Tetap') ? 'badge-simas-emerald' : (($s->jabatan === 'Marbot / Kaum') ? 'badge-simas-gold' : 'bg-success-subtle text-success border border-success-subtle'));
          ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <?php if ($av !== ''): ?>
                    <img src="<?= e($av) ?>" alt="<?= e($s->nama_lengkap) ?>" class="rounded-circle border flex-shrink-0 simas-photo-preview" data-preview-src="<?= e($av) ?>" data-preview-title="<?= e($s->nama_lengkap) ?>" data-preview-sub="<?= e($s->jabatan . (!empty($s->masjid_nama) ? (' — ' . $s->masjid_nama) : '')) ?>" title="Klik untuk melihat foto profil" style="width:40px;height:40px;object-fit:cover;">
                  <?php else: ?>
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width:40px;height:40px;background:#00695c;font-size:0.78rem;"><?= e($ini) ?></div>
                  <?php endif; ?>
                  <div>
                    <div class="fw-bold text-dark adm-person-name"><?= e(format_nama_gelar($s->nama_lengkap)) ?></div>
                    <div class="text-muted" style="font-size:0.73rem;"><?= ($s->jenis_kelamin === 'P') ? 'Perempuan' : 'Laki-laki' ?><?= $s->alamat ? ' &bull; ' . e(mb_strimwidth($s->alamat, 0, 30, '...')) : '' ?></div>
                  </div>
                </div>
              </td>
              <td><span class="badge <?= $jb_cls ?>"><?= e($s->jabatan) ?></span></td>
              <?php if ($is_super): ?>
                <td><div class="fw-semibold text-dark"><?= e($s->masjid_nama) ?></div><div class="text-muted" style="font-size:0.74rem;"><?= e($s->kabupaten_nama) ?></div></td>
              <?php endif; ?>
              <td>
                <div class="font-monospace" style="font-size:0.78rem;">NIK: <?= e($s->nik ?: '-') ?></div>
                <div class="text-muted" style="font-size:0.76rem;"><i class="fa-solid fa-phone me-1"></i><?= e($s->no_hp ?: '-') ?></div>
              </td>
              <td>
                <div><?= e($s->pendidikan ?: '-') ?></div>
                <?php if ($s->sertifikasi): ?><div class="text-muted" style="font-size:0.74rem;"><i class="fa-solid fa-award text-warning me-1"></i><?= e($s->sertifikasi) ?></div><?php endif; ?>
              </td>
              <td><?= e($s->masa_bakti ?: '-') ?></td>
              <td class="text-end text-nowrap">
                <div class="d-inline-flex gap-1">
                  <a href="<?= site_url('admin/sdm/edit/' . (int)$s->id) ?>" class="btn btn-outline-success adm-action-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                  <form action="<?= site_url('admin/sdm/hapus/' . (int)$s->id) ?>" method="post" class="d-inline" data-confirm="Hapus data <?= e($s->nama_lengkap) ?>?">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  </div>
</div>
<?php endif; ?>

<?php if ($can_sdm_imp): ?>
<!-- Modal Import Excel SDM -->
<div class="modal fade" id="modalImportSdm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header">
        <h5 class="modal-title h6 fw-bold"><i class="fa-solid fa-file-import me-2 text-success"></i>Impor Data SDM &amp; Marbot (Excel)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/sdm/import') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body small">
          <div class="p-3 rounded-3 border bg-light mb-3">
            <div class="fw-bold mb-1">1. Unduh Template Resmi Excel Terlebih Dahulu</div>
            <p class="text-muted mb-2">Isi daftar nama pengurus, imam, khatib, muadzin, dan kaum/marbot pada template Excel lalu unggah kembali. Jika NIK sama sudah ada di masjid yang sama, data otomatis diperbarui.</p>
            <div class="d-flex gap-2">
              <a href="<?= site_url('admin/sdm/template-excel') ?>" class="btn btn-outline-success btn-sm"><i class="fa-solid fa-file-excel me-1"></i>Template Excel (.xlsx)</a>
            </div>
          </div>

          <?php if ($is_super): ?>
            <div class="mb-3">
              <label class="form-label fw-semibold">2. Pilih Masjid / Mushalla Tujuan <span class="text-danger">*</span></label>
              <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" data-search-placeholder="Ketik nama masjid/mushalla..." required>
                <option value="">-- Pilih Masjid/Mushalla --</option>
                <?php foreach ($masjids as $m): ?>
                  <option value="<?= (int)$m->id ?>">[<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>

          <div class="mb-2">
            <label class="form-label fw-semibold">Pilih Berkas Excel (.xlsx) <span class="text-danger">*</span></label>
            <input type="file" name="file_import" class="form-control form-control-sm" accept=".xlsx" required>
            <div class="form-text">Maksimal ukuran file 500 KB. Foto profil tiap personel dapat ditambahkan melalui tombol Edit setelah impor.</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-upload me-1"></i>Mulai Impor</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
