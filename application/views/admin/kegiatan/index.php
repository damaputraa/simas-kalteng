<?php
$role     = $current_user->role_slug;
$can_pick = ($role !== 'admin_masjid');
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Jadwal Kegiatan, Khutbah &amp; Layanan Sosial</h1>
    <p class="adm-page-sub">Kelola &amp; pantau jadwal khutbah Jumat, kajian rutin, PHBI, Ramadhan, kurban &amp; layanan sosial beserta status pelaksanaannya.</p>
  </div>
  <div class="adm-page-actions">
    <button type="button" class="btn btn-adm-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahKegiatan">
      <i class="fa-solid fa-calendar-plus"></i>Tambah Jadwal Kegiatan
    </button>
  </div>
</div>

<!-- Filter Bar Proporsional per Masjid / Mushalla (Ketik Manual) + Status Waktu -->
<div class="adm-card mb-4">
  <div class="adm-card-body py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
      <div class="adm-pill-tabs">
        <?php
        $base_qs = array_filter(array('jenis' => $filter_jenis, 'rumah_ibadah_id' => $filter_mid, 'kategori' => $filter_kat, 'masjid_q' => $filter_mq));
        $st_link = function($val) use ($base_qs) {
            $q = $base_qs;
            if ($val !== '') $q['status_waktu'] = $val;
            return site_url('admin/kegiatan') . (!empty($q) ? '?' . http_build_query($q) : '');
        };
        ?>
        <a class="adm-pill-tab <?= ($filter_st === '') ? 'active' : '' ?>" href="<?= e($st_link('')) ?>">
          Semua <span class="badge badge-simas-slate ms-1"><?= (int)$counts['semua'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($filter_st === 'berlangsung') ? 'active' : '' ?>" href="<?= e($st_link('berlangsung')) ?>">
          <i class="fa-solid fa-circle-dot text-success"></i>Sedang Berlangsung <span class="badge bg-success text-white ms-1"><?= (int)$counts['berlangsung'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($filter_st === 'akan_datang') ? 'active' : '' ?>" href="<?= e($st_link('akan_datang')) ?>">
          <i class="fa-regular fa-clock text-primary"></i>Akan Datang <span class="badge bg-primary-subtle text-primary ms-1"><?= (int)$counts['akan_datang'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($filter_st === 'selesai') ? 'active' : '' ?>" href="<?= e($st_link('selesai')) ?>">
          <i class="fa-solid fa-circle-check text-secondary"></i>Sudah Dilaksanakan <span class="badge bg-secondary-subtle text-secondary ms-1"><?= (int)$counts['selesai'] ?></span>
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

<!-- Daftar Jadwal Kegiatan (Full Width) -->
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-calendar-days text-success"></i>Daftar Jadwal Kegiatan (<?= count($items) ?>)</h2>
  </div>
  <div class="adm-card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Ketik judul, penceramah, kategori, masjid/mushalla, atau status..." data-dt-empty="Belum ada jadwal kegiatan tercatat.">
        <thead>
          <tr>
            <th>Tanggal &amp; Waktu</th>
            <?php if ($can_pick): ?><th>Masjid / Mushalla</th><?php endif; ?>
            <th>Kegiatan &amp; Khatib</th>
            <th>Status Pelaksanaan</th>
            <th class="text-end" data-no-sort="true">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $kg):
            $st = isset($kg->status_info) ? $kg->status_info : kegiatan_status_info($kg->tanggal, $kg->waktu);
          ?>
            <tr>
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

<!-- Modal Popup Tambah Jadwal Kegiatan -->
<div class="modal fade" id="modalTambahKegiatan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 bg-white">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold text-dark"><i class="fa-solid fa-calendar-plus text-success me-2"></i>Tambah Jadwal Kegiatan Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/kegiatan/simpan') ?>" method="post">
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
            <label class="form-label small fw-semibold">Judul Kegiatan / Tema Khutbah <span class="text-danger">*</span></label>
            <input type="text" name="judul" class="form-control form-control-sm" placeholder="Contoh: Kajian Rutin Malam Jumat / Khutbah Jumat" required>
          </div>
          <div class="row g-3">
            <div class="col-sm-4">
              <label class="form-label small fw-semibold">Kategori</label>
              <select name="kategori" class="form-select form-select-sm">
                <?php foreach ($categories as $cat): ?><option value="<?= e($cat) ?>"><?= e($cat) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-sm-4">
              <label class="form-label small fw-semibold">Tanggal <span class="text-danger">*</span></label>
              <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-sm-4">
              <label class="form-label small fw-semibold">Waktu</label>
              <input type="text" name="waktu" class="form-control form-control-sm" placeholder="11:45 - 12:45 WIB">
            </div>
          </div>
          <div class="row g-3">
            <div class="col-sm-6">
              <label class="form-label small fw-semibold">Penceramah / Khatib</label>
              <input type="text" name="penceramah" class="form-control form-control-sm" placeholder="Ust. ...">
            </div>
            <div class="col-sm-6">
              <label class="form-label small fw-semibold">Lokasi / Ruang</label>
              <input type="text" name="lokasi" class="form-control form-control-sm" placeholder="Ruang Utama Masjid">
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
