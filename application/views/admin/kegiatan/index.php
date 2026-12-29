<?php
$role     = $current_user->role_slug;
$can_pick = ($role !== 'admin_masjid');
$base_qs  = array_filter(array('jenis' => $filter_jenis, 'rumah_ibadah_id' => $filter_mid, 'kategori' => $filter_kat, 'masjid_q' => $filter_mq));
$st_link  = function($val) use ($base_qs) {
    $q = $base_qs;
    if ($val !== '') $q['status_waktu'] = $val;
    return site_url('admin/kegiatan') . (!empty($q) ? '?' . http_build_query($q) : '');
};
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= e(ui_text('kg_title', 'Jadwal Kegiatan & Layanan Sosial')) ?></h1>
    <p class="adm-page-sub"><?= e(ui_text('kg_sub', 'Kelola & pantau jadwal kajian rutin, PHBI, Ramadhan, kurban & layanan sosial beserta gambar publikasi dan status pelaksanaannya.')) ?></p>
  </div>
  <div class="adm-page-actions">
    <button type="button" class="btn btn-adm-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahKegiatan">
      <i class="fa-solid fa-calendar-plus"></i><?= e(ui_text('kg_btn_tambah', 'Tambah Jadwal Kegiatan')) ?>
    </button>
  </div>
</div>

<!-- 4 Card Warna Berbeda per Status Jadwal Kegiatan (Klik untuk Filter Langsung) -->
<?php
  $ckg_all = card_enabled('card_kg_stat_semua', $role);
  $ckg_run = card_enabled('card_kg_stat_berlangsung', $role);
  $ckg_up  = card_enabled('card_kg_stat_datang', $role);
  $ckg_end = card_enabled('card_kg_stat_selesai', $role);
?>
<?php if ($ckg_all || $ckg_run || $ckg_up || $ckg_end): ?>
<div class="row g-3 mb-4">
  <?php if ($ckg_all): ?>
  <div class="col-6 col-xl">
    <a href="<?= e($st_link('')) ?>" class="adm-stat-card adm-stat-soft soft-indigo text-decoration-none <?= ($filter_st === '') ? 'is-active-filter' : '' ?>">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><rect x="16" y="22" width="68" height="62" rx="10" opacity="0.55"/><rect x="16" y="22" width="68" height="18" rx="6"/><circle cx="34" cy="58" r="6"/><circle cx="54" cy="58" r="6"/><circle cx="72" cy="58" r="6"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Semua Jadwal</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-calendar-days"></i></span>
      </div>
      <div class="adm-stat-value"><?= format_angka($counts['semua']) ?></div>
      <div class="adm-stat-foot">Seluruh agenda tercatat</div>
    </a>
  </div>
  <?php endif; ?>
  <?php if ($ckg_run): ?>
  <div class="col-6 col-xl">
    <a href="<?= e($st_link('berlangsung')) ?>" class="adm-stat-card adm-stat-soft soft-emerald text-decoration-none <?= ($filter_st === 'berlangsung') ? 'is-active-filter' : '' ?>">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><circle cx="50" cy="50" r="36" opacity="0.35"/><circle cx="50" cy="50" r="20"/><circle cx="50" cy="50" r="8" fill="#ffffff"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Sedang Berlangsung</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-circle-dot"></i></span>
      </div>
      <div class="adm-stat-value"><?= format_angka($counts['berlangsung']) ?></div>
      <div class="adm-stat-foot">Aktif dilaksanakan hari ini</div>
    </a>
  </div>
  <?php endif; ?>
  <?php if ($ckg_up): ?>
  <div class="col-6 col-xl">
    <a href="<?= e($st_link('akan_datang')) ?>" class="adm-stat-card adm-stat-soft soft-ocean text-decoration-none <?= ($filter_st === 'akan_datang') ? 'is-active-filter' : '' ?>">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round" aria-hidden="true"><circle cx="50" cy="50" r="34"/><polyline points="50 30 50 52 66 60"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Akan Datang</span>
        <span class="adm-stat-icon"><i class="fa-regular fa-clock"></i></span>
      </div>
      <div class="adm-stat-value"><?= format_angka($counts['akan_datang']) ?></div>
      <div class="adm-stat-foot">Terjadwal mendatang</div>
    </a>
  </div>
  <?php endif; ?>
  <?php if ($ckg_end): ?>
  <div class="col-6 col-xl">
    <a href="<?= e($st_link('selesai')) ?>" class="adm-stat-card adm-stat-soft soft-amber text-decoration-none <?= ($filter_st === 'selesai') ? 'is-active-filter' : '' ?>">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="50" cy="50" r="34" opacity="0.5"/><polyline points="32 52 45 64 70 38"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Sudah Dilaksanakan</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-circle-check"></i></span>
      </div>
      <div class="adm-stat-value"><?= format_angka($counts['selesai']) ?></div>
      <div class="adm-stat-foot">Agenda selesai terlaksana</div>
    </a>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- Filter Bar Proporsional per Masjid / Mushalla (Ketik Manual) + Status Waktu -->
<?php if (card_enabled('card_kg_filter', $role)): ?>
<div class="adm-card mb-4">
  <div class="adm-card-body py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
      <div class="adm-pill-tabs">
        <a class="adm-pill-tab <?= ($filter_st === '') ? 'active' : '' ?>" href="<?= e($st_link('')) ?>">
          Semua <span class="badge ms-1" style="background:#e0e7ff;color:#3730a3;border:1px solid #c7d2fe;"><?= (int)$counts['semua'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($filter_st === 'berlangsung') ? 'active' : '' ?>" href="<?= e($st_link('berlangsung')) ?>">
          <i class="fa-solid fa-circle-dot text-success"></i>Sedang Berlangsung <span class="badge bg-success text-white ms-1"><?= (int)$counts['berlangsung'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($filter_st === 'akan_datang') ? 'active' : '' ?>" href="<?= e($st_link('akan_datang')) ?>">
          <i class="fa-regular fa-clock text-primary"></i>Akan Datang <span class="badge ms-1" style="background:#0284c7;color:#ffffff;"><?= (int)$counts['akan_datang'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($filter_st === 'selesai') ? 'active' : '' ?>" href="<?= e($st_link('selesai')) ?>">
          <i class="fa-solid fa-circle-check" style="color:#d97706;"></i>Sudah Dilaksanakan <span class="badge ms-1" style="background:#d97706;color:#ffffff;"><?= (int)$counts['selesai'] ?></span>
        </a>
      </div>
    </div>

    <form method="get" action="<?= site_url('admin/kegiatan') ?>" class="row g-2 g-md-3 align-items-end adm-filter-bar">
      <input type="hidden" name="status_waktu" value="<?= e($filter_st) ?>">
      <?php if ($can_pick): ?>
        <div class="col-6 col-md-2">
          <label class="form-label mb-1">Jenis</label>
          <select name="jenis" class="form-select form-select-sm">
            <option value="">Semua Jenis</option>
            <option value="Masjid" <?= ($filter_jenis === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
            <option value="Mushalla" <?= ($filter_jenis === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
          </select>
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label mb-1">Masjid / Mushalla (Ketik Manual)</label>
          <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" data-search-placeholder="Ketik nama masjid atau mushalla...">
            <option value="">-- Semua Masjid &amp; Mushalla --</option>
            <?php foreach ($masjids as $m): ?>
              <option value="<?= (int)$m->id ?>" data-search="<?= e($m->jenis . ' ' . $m->kode_registrasi . ' ' . $m->kabupaten_nama) ?>" <?= ((int)$filter_mid === (int)$m->id) ? 'selected' : '' ?>>
                [<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label mb-1">Kata Kunci Unit</label>
          <input type="text" name="masjid_q" class="form-control form-control-sm" value="<?= e($filter_mq) ?>" placeholder="Cari nama...">
        </div>
      <?php endif; ?>
      <div class="col-6 col-md-<?= $can_pick ? '2' : '8' ?>">
        <label class="form-label mb-1">Kategori Kegiatan</label>
        <select name="kategori" class="form-select form-select-sm">
          <option value="">Semua Kategori</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= ($filter_kat === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 col-md-<?= $can_pick ? '2' : '4' ?> d-flex gap-2">
        <button type="submit" class="btn btn-adm-primary btn-sm flex-fill"><i class="fa-solid fa-filter"></i>Filter</button>
        <a href="<?= site_url('admin/kegiatan') ?>" class="btn btn-adm-ghost btn-sm">Reset</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- Daftar Jadwal Kegiatan (Full Width) -->
<?php if (card_enabled('card_kg_tabel', $role)): ?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-calendar-days text-success"></i>Daftar Jadwal Kegiatan (<?= count($items) ?>)</h2>
  </div>
  <div class="adm-card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Ketik judul, penceramah, kategori, masjid/mushalla, atau status..." data-dt-empty="Belum ada jadwal kegiatan tercatat.">
        <thead>
          <tr>
            <th style="width:74px;" data-no-sort="true">Gambar</th>
            <th>Tanggal &amp; Waktu</th>
            <?php if ($can_pick): ?><th>Masjid / Mushalla</th><?php endif; ?>
            <th>Kegiatan &amp; Pengisi</th>
            <th>Status Pelaksanaan</th>
            <th class="text-end" data-no-sort="true">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $kg):
            $st = isset($kg->status_info) ? $kg->status_info : kegiatan_status_info($kg->tanggal, $kg->waktu);
            $has_img = !empty($kg->gambar);
          ?>
            <tr>
              <td>
                <?php if ($has_img): ?>
                  <img src="<?= e(foto_url($kg->gambar)) ?>" alt="" class="rounded-3 border" style="width:62px;height:46px;object-fit:cover;">
                <?php else: ?>
                  <div class="rounded-3 border bg-light d-flex align-items-center justify-content-center text-muted" style="width:62px;height:46px;">
                    <i class="fa-regular fa-image"></i>
                  </div>
                <?php endif; ?>
              </td>
              <td class="text-nowrap" data-order="<?= e($kg->tanggal) ?>">
                <strong><?= e(format_tanggal_indo($kg->tanggal)) ?></strong>
                <div class="text-muted" style="font-size:0.74rem;"><?= e($kg->waktu ?: '-') ?></div>
              </td>
              <?php if ($can_pick): ?>
                <td>
                  <span class="badge <?= ($kg->jenis_ri === 'Masjid') ? 'badge-simas-emerald' : 'badge-simas-gold' ?> mb-1"><?= e($kg->jenis_ri) ?></span>
                  <div class="fw-semibold text-dark"><?= e($kg->masjid_nama) ?></div>
                </td>
              <?php endif; ?>
              <td>
                <div class="fw-bold text-dark"><?= e($kg->judul) ?></div>
                <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                  <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.7rem;"><?= e($kg->kategori) ?></span>
                  <?php if ($kg->penceramah): ?><span class="text-muted" style="font-size:0.75rem;"><i class="fa-solid fa-user-tie me-1"></i><?= e($kg->penceramah) ?></span><?php endif; ?>
                </div>
              </td>
              <td class="text-nowrap"><?= $st['badge'] ?></td>
              <td class="text-end">
                <form action="<?= site_url('admin/kegiatan/hapus/' . (int)$kg->id) ?>" method="post" class="d-inline" data-confirm="Hapus jadwal kegiatan ini?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Modal Popup Tambah Jadwal Kegiatan (dengan Upload Gambar) -->
<div class="modal fade" id="modalTambahKegiatan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 bg-white">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold text-dark"><i class="fa-solid fa-calendar-plus text-success me-2"></i>Tambah Jadwal Kegiatan Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/kegiatan/simpan') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body bg-white d-grid gap-3">
          <?php if ($can_pick): ?>
            <div>
              <label class="form-label small fw-semibold">Masjid / Mushalla <span class="text-danger">*</span></label>
              <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" data-search-placeholder="Ketik nama masjid atau mushalla..." required>
                <option value="">-- Pilih Masjid / Mushalla --</option>
                <?php foreach ($masjids as $m): ?>
                  <option value="<?= (int)$m->id ?>" <?= ((int)$filter_mid === (int)$m->id) ? 'selected' : '' ?>>[<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>
          <div>
            <label class="form-label small fw-semibold">Judul Kegiatan <span class="text-danger">*</span></label>
            <input type="text" name="judul" class="form-control form-control-sm" placeholder="Contoh: Kajian Rutin Malam Jumat / Peringatan Maulid Nabi" required>
          </div>
          <div class="row g-3">
            <div class="col-sm-4">
              <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
              <select name="kategori" id="selKategoriKegiatan" class="form-select form-select-sm" required>
                <?php $modal_cats = isset($default_cats) ? $default_cats : $categories; ?>
                <?php foreach ($modal_cats as $cat): ?><option value="<?= e($cat) ?>"><?= e($cat) ?></option><?php endforeach; ?>
                <option value="__lainnya__">Lainnya (Isi Sendiri)...</option>
              </select>
              <div id="wrapKategoriLainnya" class="mt-2 d-none">
                <input type="text" name="kategori_lainnya" id="inpKategoriLainnya" class="form-control form-control-sm" maxlength="80" placeholder="Ketik kategori kegiatan lainnya...">
              </div>
            </div>
            <div class="col-sm-4">
              <label class="form-label small fw-semibold">Tanggal <span class="text-danger">*</span></label>
              <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-sm-4">
              <label class="form-label small fw-semibold">Waktu</label>
              <input type="text" name="waktu" class="form-control form-control-sm" placeholder="19:30 - 21:00 WIB">
            </div>
          </div>
          <div class="row g-3">
            <div class="col-sm-6">
              <label class="form-label small fw-semibold">Penceramah / Pemateri</label>
              <input type="text" name="penceramah" class="form-control form-control-sm" placeholder="Ust. ...">
            </div>
            <div class="col-sm-6">
              <label class="form-label small fw-semibold">Lokasi / Ruang</label>
              <input type="text" name="lokasi" class="form-control form-control-sm" placeholder="Ruang Utama Masjid">
            </div>
          </div>
          <div>
            <label class="form-label small fw-semibold"><i class="fa-regular fa-image text-success me-1"></i>Upload Gambar / Poster Kegiatan (Opsional — tampil menarik saat dipublikasikan)</label>
            <input type="file" name="gambar" id="inpGambarKegiatan" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
            <div class="form-text">Format JPG, PNG, atau WEBP (maks. 500 KB).</div>
            <div id="previewGambarKegiatan" class="mt-2 d-none">
              <img src="" alt="Pratinjau" class="rounded-3 border" style="max-height:140px;object-fit:cover;">
            </div>
          </div>
          <div>
            <label class="form-label small fw-semibold">Keterangan</label>
            <textarea name="keterangan" rows="2" class="form-control form-control-sm" placeholder="Keterangan tambahan kegiatan..."></textarea>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="kgPub" checked>
            <label class="form-check-label small" for="kgPub">Tampilkan di halaman publik masjid</label>
          </div>
        </div>
        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-4"><i class="fa-solid fa-floppy-disk"></i>Simpan Jadwal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
$page_script = '<script>
$(function() {
  $("#inpGambarKegiatan").on("change", function() {
    var f = this.files && this.files[0];
    var $wrap = $("#previewGambarKegiatan");
    if (!f) { $wrap.addClass("d-none"); return; }
    var reader = new FileReader();
    reader.onload = function(ev) {
      $wrap.find("img").attr("src", ev.target.result);
      $wrap.removeClass("d-none");
    };
    reader.readAsDataURL(f);
  });

  function toggleKategoriLainnya() {
    var isOther = $("#selKategoriKegiatan").val() === "__lainnya__";
    $("#wrapKategoriLainnya").toggleClass("d-none", !isOther);
    $("#inpKategoriLainnya").prop("required", isOther);
    if (isOther) $("#inpKategoriLainnya").trigger("focus");
  }
  $("#selKategoriKegiatan").on("change", toggleKategoriLainnya);
  toggleKategoriLainnya();
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
