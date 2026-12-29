<?php
$is_super = is_prov_admin($current_user->role_slug);
$is_kab   = ($current_user->role_slug === 'admin_kabkota');
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= e(ui_text('pg_title', 'Pengumuman & Edaran Resmi')) ?></h1>
    <p class="adm-page-sub"><?= e(ui_text('pg_sub', 'Informasi dan edaran resmi PW DMI Prov Kalteng serta PD DMI Kab/Kota.')) ?></p>
  </div>
  <?php if ($can_publish): ?>
    <div class="adm-page-actions">
      <button type="button" class="btn btn-adm-cta-bright btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalBuatPengumuman">
        <i class="fa-solid fa-bullhorn"></i><?= e(ui_text('pg_btn_baru', 'Buat & Kirim Pengumuman Baru')) ?>
      </button>
    </div>
  <?php endif; ?>
</div>

<!-- Legenda Warna Prioritas Pengumuman -->
<?php $r_pg = $current_user->role_slug; ?>
<?php if (card_enabled('card_pg_legenda', $r_pg)): ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 small">
  <div class="d-flex flex-wrap gap-2">
    <span class="badge rounded-pill px-3 py-2" style="background:linear-gradient(135deg,#fff5f6,#fde4e7); color:#a3313d; border:1px solid #f6ccd1;"><i class="fa-solid fa-triangle-exclamation me-1"></i>Darurat / Segera</span>
    <span class="badge rounded-pill px-3 py-2" style="background:linear-gradient(135deg,#fffdf3,#fef2cf); color:#925d0e; border:1px solid #f5dfa2;"><i class="fa-solid fa-star me-1"></i>Penting</span>
    <span class="badge rounded-pill px-3 py-2" style="background:linear-gradient(135deg,#f3fcf9,#dff6f0); color:#0f6b5e; border:1px solid #bfeae0;"><i class="fa-solid fa-circle-info me-1"></i>Informasi</span>
  </div>
  <?php if (!empty($items)): ?>
    <div style="min-width:260px; max-width:360px;" class="flex-grow-1 flex-md-grow-0">
      <div class="input-group input-group-sm">
        <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
        <input type="search" class="form-control border-start-0 ps-0" placeholder="Cari judul, pengirim, atau isi pengumuman..." data-card-filter=".adm-pg-card" data-card-empty="#pgSearchEmpty">
      </div>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<div id="pgSearchEmpty" class="adm-card d-none mb-3">
  <div class="adm-empty py-4"><div class="small">Tidak ada pengumuman yang cocok dengan kata kunci pencarian.</div></div>
</div>

<!-- Daftar Pengumuman (Default terlipat tanpa isi; klik untuk melebar ke bawah & lihat isi!) -->
<?php if (card_enabled('card_pg_daftar', $r_pg)): ?>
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
      $prio_cls = ($pg->prioritas === 'darurat') ? 'pg-darurat' : (($pg->prioritas === 'penting') ? 'pg-penting' : 'pg-normal');

      $sender_name = $pg->pengirim_nama ?: 'PW DMI Prov Kalteng';
      $sender_jab  = !empty($pg->pengirim_jabatan) ? $pg->pengirim_jabatan : (!empty($pg->pengirim_role_slug) ? role_display_label($pg->pengirim_role_slug) : 'Pengurus PW DMI');
      $sender_asal = (!empty($pg->pengirim_role_slug) && $pg->pengirim_role_slug === 'admin_kabkota' && !empty($pg->pengirim_kab_nama))
          ? ('PD DMI ' . $pg->pengirim_kab_nama)
          : 'PW DMI Prov Kalteng';

      $target_role_lbl = ($pg->target_role === 'semua')
          ? 'Seluruh PD DMI Kab/Kota &amp; Admin Masjid'
          : (($pg->target_role === 'admin_kabkota') ? 'Khusus PD DMI Kab/Kota' : 'Khusus Admin Masjid (DKM / Takmir)');
      $target_wilayah_lbl = !empty($pg->kabupaten_nama)
          ? ('Wilayah ' . $pg->kabupaten_nama)
          : 'Seluruh Kalimantan Tengah (14 Kab/Kota)';
      $collapse_id = 'pgBody-' . (int)$pg->id;
    ?>
      <div id="pg-<?= (int)$pg->id ?>" class="adm-card adm-pg-card <?= $prio_cls ?> <?= $unread ? 'pg-unread' : '' ?>">
        <!-- Header Ringkas yang Bisa Diklik untuk Membuka/Menutup Isi Pengumuman -->
        <div class="adm-pg-head-strip px-3 py-3 adm-pg-toggle" data-target-collapse="#<?= $collapse_id ?>" style="cursor:pointer;">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div class="min-w-0 flex-grow-1">
              <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <?= badge_prioritas($pg->prioritas) ?>
                <?php if ($unread): ?><span class="badge bg-danger text-white">Belum Dibaca</span><?php endif; ?>
                <?php if (!empty($pg->lampiran_path)): ?><span class="badge bg-white text-success border"><i class="fa-solid fa-paperclip me-1"></i>Lampiran</span><?php endif; ?>
                <small class="text-muted"><i class="fa-regular fa-clock me-1"></i><?= e(format_tanggal_indo($pg->created_at, TRUE)) ?></small>
              </div>
              <h3 class="h6 fw-bold text-dark mb-2" style="line-height:1.4;"><?= e($pg->judul) ?></h3>
              <div class="row g-2 small">
                <div class="col-md-6">
                  <span class="text-muted">Dari:</span>
                  <strong class="text-dark"><?= e($sender_name) ?></strong>
                  <span class="text-secondary">(<?= e($sender_jab) ?> &bull; <?= e($sender_asal) ?>)</span>
                </div>
                <div class="col-md-6">
                  <span class="text-muted">Tujuan:</span>
                  <strong class="text-dark"><?= $target_role_lbl ?></strong>
                  <span class="text-secondary">&mdash; <?= e($target_wilayah_lbl) ?></span>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0 pt-1">
              <span class="small text-muted fw-medium">Membaca isi</span>
              <button type="button" class="btn btn-adm-primary btn-sm px-3 adm-pg-toggle-btn" data-bs-toggle="collapse" data-bs-target="#<?= $collapse_id ?>" aria-expanded="false" aria-controls="<?= $collapse_id ?>">
                <span class="adm-pg-toggle-txt"><?= e(ui_text('pg_btn_selengkapnya', 'Selengkapnya')) ?></span>
                <i class="fa-solid fa-chevron-down ms-1 adm-pg-chevron"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Isi Pengumuman (Default tersembunyi / collapsed; melebar ke bawah saat diklik!) -->
        <div id="<?= $collapse_id ?>" class="collapse adm-pg-collapse">
          <div class="adm-card-body py-3 bg-white border-top">
            <div class="row g-2 mb-3 p-2 px-3 rounded-3 bg-light border small">
              <div class="col-md-6">
                <div class="text-muted" style="font-size:0.71rem; text-transform:uppercase;">Dari / Pengirim</div>
                <div class="fw-bold text-dark"><i class="fa-solid fa-user-tie text-success me-1"></i><?= e($sender_name) ?></div>
                <div class="text-secondary" style="font-size:0.76rem;"><strong>Jabatan:</strong> <?= e($sender_jab) ?> &bull; <strong>Asal:</strong> <?= e($sender_asal) ?></div>
              </div>
              <div class="col-md-6">
                <div class="text-muted" style="font-size:0.71rem; text-transform:uppercase;">Tujuan Pengumuman</div>
                <div class="fw-bold text-dark"><i class="fa-solid fa-bullseye text-primary me-1"></i><?= $target_role_lbl ?></div>
                <div class="text-secondary" style="font-size:0.76rem;"><i class="fa-solid fa-location-dot text-warning me-1"></i><?= e($target_wilayah_lbl) ?></div>
              </div>
            </div>

            <div class="small text-dark mb-0" style="line-height:1.75;"><?= nl2br(e($pg->isi)) ?></div>
          </div>

          <div class="adm-pg-foot-strip px-3 py-2 d-flex flex-wrap justify-content-between align-items-center gap-2 small">
            <span class="text-muted">Asal: <strong class="text-dark"><?= e($sender_asal) ?></strong></span>
            <div class="d-flex flex-wrap gap-2">
              <?php if (!empty($pg->lampiran_path)): ?>
                <a href="<?= site_url('admin/pengumuman/lampiran/' . (int)$pg->id) ?>" class="btn btn-outline-success btn-sm bg-white"><i class="fa-solid fa-paperclip"></i>Unduh Lampiran</a>
              <?php endif; ?>
              <?php if ($unread): ?>
                <a href="<?= site_url('admin/pengumuman/baca/' . (int)$pg->id) ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-check"></i>Tandai Dibaca</a>
              <?php endif; ?>
              <?php if ($is_super || (int)$pg->created_by === (int)$current_user->id): ?>
                <form action="<?= site_url('admin/pengumuman/hapus/' . (int)$pg->id) ?>" method="post" class="d-inline" data-confirm="Hapus pengumuman ini?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-outline-danger bg-white adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($can_publish): ?>
<!-- Modal Popup Buat & Kirim Pengumuman Baru (Background Putih Bersih) -->
<div class="modal fade" id="modalBuatPengumuman" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 bg-white">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold text-dark"><i class="fa-solid fa-paper-plane text-success me-2"></i>Buat &amp; Kirim Pengumuman Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/pengumuman/simpan') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body bg-white d-grid gap-3">
          <div>
            <label class="form-label small fw-semibold">Judul Pengumuman <span class="text-danger">*</span></label>
            <input type="text" name="judul" class="form-control form-control-sm" placeholder="Contoh: Edaran Rapat Koordinasi / Bantuan Masjid" required>
          </div>
          <div class="row g-3">
            <?php if ($is_super): ?>
              <div class="col-sm-4">
                <label class="form-label small fw-semibold">Penerima</label>
                <select name="target_role" class="form-select form-select-sm">
                  <option value="semua">Semua (PD DMI + Admin Masjid)</option>
                  <option value="admin_kabkota">Khusus PD DMI Kab/Kota</option>
                  <option value="admin_masjid">Khusus Admin Masjid (DKM)</option>
                </select>
              </div>
              <div class="col-sm-4">
                <label class="form-label small fw-semibold">Cakupan Wilayah</label>
                <select name="kabupaten_kota_id" class="form-select form-select-sm">
                  <option value="">Seluruh Kalteng (14 Kab/Kota)</option>
                  <?php foreach ($kabupatens as $k): ?>
                    <option value="<?= (int)$k->id ?>"><?= e($k->nama) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-sm-4">
                <label class="form-label small fw-semibold">Tingkat Prioritas</label>
                <select name="prioritas" class="form-select form-select-sm">
                  <option value="normal">Informasi Biasa</option>
                  <option value="penting">Penting</option>
                  <option value="darurat">Darurat / Segera</option>
                </select>
              </div>
            <?php else: ?>
              <div class="col-sm-8">
                <div class="alert alert-light border small py-2 mb-0 h-100 d-flex align-items-center">
                  <div><i class="fa-solid fa-location-dot text-success me-1"></i>Tujuan: seluruh <strong>Admin Masjid (DKM)</strong> di <strong><?= e($current_user->kabupaten_nama) ?></strong>.</div>
                </div>
              </div>
              <div class="col-sm-4">
                <label class="form-label small fw-semibold">Tingkat Prioritas</label>
                <select name="prioritas" class="form-select form-select-sm">
                  <option value="normal">Informasi Biasa</option>
                  <option value="penting">Penting</option>
                  <option value="darurat">Darurat / Segera</option>
                </select>
              </div>
            <?php endif; ?>
          </div>
          <div>
            <label class="form-label small fw-semibold">Isi Pengumuman <span class="text-danger">*</span></label>
            <textarea name="isi" rows="5" class="form-control form-control-sm" placeholder="Tuliskan detail edaran atau instruksi di sini..." required></textarea>
          </div>
          <div>
            <label class="form-label small fw-semibold">Lampiran Surat / Edaran (Opsional, PDF/DOCX/JPG)</label>
            <input type="file" name="lampiran" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
          </div>
        </div>
        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-4"><i class="fa-solid fa-bullhorn"></i>Publikasikan Pengumuman</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<?php
$pg_btn_label = ui_text('pg_btn_selengkapnya', 'Selengkapnya');
$page_script = '<script>
$(function() {
  var pgBtnOpenLabel = ' . json_encode($pg_btn_label) . ';
  // Buka otomatis jika dibuka lewat hash #pg-ID dari dashboard
  if (window.location.hash && window.location.hash.indexOf("#pg-") === 0) {
    var $card = $(window.location.hash);
    var $col = $card.find(".adm-pg-collapse");
    if ($col.length && typeof bootstrap !== "undefined") {
      new bootstrap.Collapse($col[0], { show: true });
    }
  }
  $(".adm-pg-head-strip").on("click", function(e) {
    if ($(e.target).closest("button, a, form, input").length) return;
    var target = $(this).data("target-collapse");
    if (target && $(target).length && typeof bootstrap !== "undefined") {
      bootstrap.Collapse.getOrCreateInstance($(target)[0]).toggle();
    }
  });
  $(".adm-pg-collapse").on("show.bs.collapse", function() {
    var $card = $(this).closest(".adm-pg-card");
    $card.find(".adm-pg-toggle-txt").text("Tutup");
    $card.find(".adm-pg-chevron").css("transform", "rotate(180deg)");
  }).on("hide.bs.collapse", function() {
    var $card = $(this).closest(".adm-pg-card");
    $card.find(".adm-pg-toggle-txt").text(pgBtnOpenLabel);
    $card.find(".adm-pg-chevron").css("transform", "rotate(0deg)");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
