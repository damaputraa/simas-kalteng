<?php
$is_super = ($current_user->role_slug === 'super_admin');
$is_kab   = ($current_user->role_slug === 'admin_kabkota');
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Pengumuman &amp; Edaran Resmi Web</h1>
    <p class="adm-page-sub">Saluran informasi resmi dari PW DMI Prov Kalteng dan PD DMI Kabupaten/Kota kepada seluruh pengurus daerah &amp; Admin Masjid</p>
  </div>
</div>

<div class="row g-4">
  <?php if ($can_publish): ?>
    <div class="col-lg-5">
      <div class="adm-card sticky-lg-top" style="top:84px;">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-paper-plane text-success"></i>Buat &amp; Kirim Pengumuman Baru</h2>
        </div>
        <div class="adm-card-body">
        <form action="<?= site_url('admin/pengumuman/simpan') ?>" method="post" enctype="multipart/form-data" class="d-grid gap-3">
          <?= csrf_field() ?>
          <div>
            <label class="form-label small fw-semibold">Judul Pengumuman <span class="text-danger">*</span></label>
            <input type="text" name="judul" class="form-control form-control-sm" placeholder="Contoh: Edaran Rapat Koordinasi / Bantuan Masjid" required>
          </div>
          <div class="row g-2">
            <?php if ($is_super): ?>
              <div class="col-sm-6">
                <label class="form-label small fw-semibold">Penerima</label>
                <select name="target_role" class="form-select form-select-sm">
                  <option value="semua">Semua (PD DMI + Admin Masjid)</option>
                  <option value="admin_kabkota">Khusus PD DMI Kab/Kota</option>
                  <option value="admin_masjid">Khusus Admin Masjid (DKM)</option>
                </select>
              </div>
              <div class="col-sm-6">
                <label class="form-label small fw-semibold">Cakupan Wilayah</label>
                <select name="kabupaten_kota_id" class="form-select form-select-sm">
                  <option value="">Seluruh Kalteng (14 Kab/Kota)</option>
                  <?php foreach ($kabupatens as $k): ?>
                    <option value="<?= (int)$k->id ?>"><?= e($k->nama) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            <?php else: ?>
              <div class="col-12">
                <div class="alert alert-light border small py-2 mb-0">
                  <i class="fa-solid fa-location-dot text-success me-1"></i>
                  Pengumuman akan dikirimkan ke seluruh <strong>Admin Masjid (DKM)</strong> di wilayah <strong><?= e($current_user->kabupaten_nama) ?></strong>.
                </div>
              </div>
            <?php endif; ?>
          </div>
          <div>
            <label class="form-label small fw-semibold">Tingkat Prioritas</label>
            <select name="prioritas" class="form-select form-select-sm">
              <option value="normal">Informasi Biasa</option>
              <option value="penting">Penting</option>
              <option value="darurat">Darurat / Segera</option>
            </select>
          </div>
          <div>
            <label class="form-label small fw-semibold">Isi Pengumuman <span class="text-danger">*</span></label>
            <textarea name="isi" rows="5" class="form-control form-control-sm" placeholder="Tuliskan detail edaran atau instruksi di sini..." required></textarea>
          </div>
          <div>
            <label class="form-label small fw-semibold">Lampiran Surat / Edaran (Opsional, PDF/DOCX/JPG)</label>
            <input type="file" name="lampiran" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
          </div>
          <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-bullhorn"></i>Publikasikan Pengumuman</button>
        </form>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <div class="<?= $can_publish ? 'col-lg-7' : 'col-12' ?>">
    <?php if (!empty($items)): ?>
      <div class="adm-card mb-3">
        <div class="adm-card-body py-2 px-3 d-flex align-items-center gap-2">
          <i class="fa-solid fa-magnifying-glass text-muted"></i>
          <input type="search" class="form-control form-control-sm border-0 shadow-none px-1" placeholder="Ketik untuk mencari pengumuman secara langsung..." data-card-filter=".adm-pg-card" data-card-empty="#pgSearchEmpty">
        </div>
      </div>
    <?php endif; ?>
    <div id="pgSearchEmpty" class="adm-card d-none mb-3">
      <div class="adm-empty py-4"><div class="small">Tidak ada pengumuman yang cocok dengan kata kunci pencarian.</div></div>
    </div>
    <div class="d-grid gap-3">
      <?php if (empty($items)): ?>
        <div class="adm-card">
          <div class="adm-empty">
            <div class="adm-empty-icon"><i class="fa-solid fa-bullhorn"></i></div>
            <div class="fw-semibold text-dark small mb-1">Belum ada pengumuman</div>
            <div class="small">Pengumuman resmi dari PW DMI Prov Kalteng &amp; PD DMI akan tampil di sini.</div>
          </div>
        </div>
      <?php else: ?>
        <?php foreach ($items as $pg):
          $unread = ((int)$pg->is_read === 0 && (int)$pg->created_by !== (int)$current_user->id && !$is_super);
        ?>
          <div id="pg-<?= (int)$pg->id ?>" class="adm-card adm-pg-card <?= $unread ? 'adm-card-accent' : '' ?>">
            <div class="adm-card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
              <div class="d-flex flex-wrap align-items-center gap-2">
                <?= badge_prioritas($pg->prioritas) ?>
                <?php if ($unread): ?><span class="badge bg-danger text-white">Belum Dibaca</span><?php endif; ?>
                <span class="badge badge-simas-slate">
                  <?= ($pg->target_role === 'semua') ? 'Semua PD DMI &amp; DKM' : (($pg->target_role === 'admin_kabkota') ? 'PD DMI Kab/Kota' : 'Admin Masjid') ?>
                  &bull; <?= e($pg->kabupaten_nama ?: 'Seluruh Kalteng') ?>
                </span>
              </div>
              <small class="text-muted"><?= e(format_tanggal_indo($pg->created_at, TRUE)) ?></small>
            </div>

            <h3 class="h6 fw-bold text-dark mb-2" style="line-height:1.4;"><?= e($pg->judul) ?></h3>
            <p class="small text-secondary mb-3" style="line-height:1.7;"><?= nl2br(e($pg->isi)) ?></p>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top small">
              <span class="text-muted"><i class="fa-solid fa-user-tie me-1"></i>Dari: <strong class="text-dark"><?= e($pg->pengirim_nama ?: 'PW DMI Prov Kalteng') ?></strong></span>
              <div class="d-flex flex-wrap gap-2">
                <?php if (!empty($pg->lampiran_path)): ?>
                  <a href="<?= site_url('admin/pengumuman/lampiran/' . (int)$pg->id) ?>" class="btn btn-outline-success btn-sm"><i class="fa-solid fa-paperclip"></i>Unduh Lampiran</a>
                <?php endif; ?>
                <?php if ($unread): ?>
                  <a href="<?= site_url('admin/pengumuman/baca/' . (int)$pg->id) ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-check"></i>Tandai Dibaca</a>
                <?php endif; ?>
                <?php if ($is_super || (int)$pg->created_by === (int)$current_user->id): ?>
                  <form action="<?= site_url('admin/pengumuman/hapus/' . (int)$pg->id) ?>" method="post" class="d-inline" data-confirm="Hapus pengumuman ini?">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
