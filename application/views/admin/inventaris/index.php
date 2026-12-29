<?php
$is_msj = ($current_user->role_slug === 'admin_masjid');
$today  = date('Y-m-d');
$soon   = date('Y-m-d', strtotime('+7 days'));
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Inventaris &amp; Pengingat Perawatan Aset Masjid</h1>
    <p class="adm-page-sub">Catat inventaris masjid (AC, karpet, audio/mikrofon, genset, tempat wudhu) beserta jadwal servis rutin agar tidak terlewat.</p>
  </div>
  <div class="adm-page-actions">
    <button type="button" class="btn btn-adm-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAsetMasjid">
      <i class="fa-solid fa-plus"></i>Tambah Aset &amp; Jadwal Servis
    </button>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="adm-stat-card adm-stat-soft soft-indigo">
      <div class="adm-stat-top"><span class="adm-stat-label">Total Aset Terdata</span><span class="adm-stat-icon"><i class="fa-solid fa-boxes-stacked"></i></span></div>
      <div class="adm-stat-value"><?= (int)$counts['total'] ?></div>
      <div class="adm-stat-foot">Seluruh inventaris masjid</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="adm-stat-card adm-stat-soft soft-emerald">
      <div class="adm-stat-top"><span class="adm-stat-label">Kondisi Baik</span><span class="adm-stat-icon"><i class="fa-solid fa-circle-check"></i></span></div>
      <div class="adm-stat-value"><?= (int)$counts['baik'] ?></div>
      <div class="adm-stat-foot">Berfungsi optimal</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="adm-stat-card adm-stat-soft soft-amber">
      <div class="adm-stat-top"><span class="adm-stat-label">Jadwal Servis ≤ 7 Hari</span><span class="adm-stat-icon"><i class="fa-solid fa-bell"></i></span></div>
      <div class="adm-stat-value"><?= (int)$counts['due_soon'] ?></div>
      <div class="adm-stat-foot">Segera masuk jadwal perawatan</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="adm-stat-card adm-stat-soft soft-rose">
      <div class="adm-stat-top"><span class="adm-stat-label">Melewati Jadwal Servis</span><span class="adm-stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></span></div>
      <div class="adm-stat-value"><?= (int)$counts['overdue'] ?></div>
      <div class="adm-stat-foot">Perlu segera dicek / diservis</div>
    </div>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-screwdriver-wrench text-success"></i>Daftar Inventaris &amp; Jadwal Perawatan Rutin (<?= count($items) ?>)</h2>
  </div>
  <div class="adm-card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Cari nama aset, kategori, ruang, atau kondisi..." data-dt-empty="Belum ada data aset inventaris. Klik Tambah Aset untuk mulai mencatat.">
        <thead>
          <tr>
            <th>Nama Aset &amp; Kategori</th>
            <?php if (!$is_msj): ?><th>Masjid</th><?php endif; ?>
            <th>Jml &amp; Ruang</th>
            <th>Kondisi</th>
            <th>Servis Terakhir &amp; Berikutnya</th>
            <th class="text-end" data-no-sort="true">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it):
            $is_over = (!empty($it->jadwal_servis_berikutnya) && $it->jadwal_servis_berikutnya < $today);
            $is_soon = (!$is_over && !empty($it->jadwal_servis_berikutnya) && $it->jadwal_servis_berikutnya <= $soon);
          ?>
            <tr>
              <td>
                <div class="fw-bold text-dark"><?= e($it->nama_aset) ?></div>
                <div class="d-flex flex-wrap gap-1 mt-1">
                  <span class="badge badge-simas-slate"><?= e($it->kategori) ?></span>
                  <?php if ($it->kode_aset): ?><code style="font-size:0.72rem;"><?= e($it->kode_aset) ?></code><?php endif; ?>
                </div>
              </td>
              <?php if (!$is_msj): ?>
                <td><div class="fw-semibold"><?= e($it->masjid_nama) ?></div><div class="text-muted" style="font-size:0.73rem;"><?= e($it->kabupaten_nama) ?></div></td>
              <?php endif; ?>
              <td>
                <div class="fw-bold"><?= (int)$it->jumlah ?> unit</div>
                <div class="text-muted" style="font-size:0.74rem;"><?= e($it->lokasi_ruang ?: '-') ?></div>
              </td>
              <td>
                <?php if ($it->kondisi === 'Baik'): ?>
                  <span class="badge bg-success-subtle text-success">Baik</span>
                <?php elseif ($it->kondisi === 'Perlu Servis'): ?>
                  <span class="badge bg-warning-subtle text-dark">Perlu Servis</span>
                <?php else: ?>
                  <span class="badge bg-danger-subtle text-danger">Rusak</span>
                <?php endif; ?>
              </td>
              <td class="text-nowrap">
                <div class="text-muted" style="font-size:0.73rem;">Terakhir: <?= e(format_tanggal_indo($it->terakhir_servis)) ?> (tiap <?= (int)$it->interval_hari ?> hr)</div>
                <div class="mt-1">
                  <?php if ($is_over): ?>
                    <span class="badge bg-danger text-white"><i class="fa-solid fa-triangle-exclamation me-1"></i>Lewat: <?= e(format_tanggal_indo($it->jadwal_servis_berikutnya)) ?></span>
                  <?php elseif ($is_soon): ?>
                    <span class="badge bg-warning text-dark"><i class="fa-solid fa-bell me-1"></i>Segera: <?= e(format_tanggal_indo($it->jadwal_servis_berikutnya)) ?></span>
                  <?php else: ?>
                    <span class="badge bg-success-subtle text-success">Berikut: <?= e(format_tanggal_indo($it->jadwal_servis_berikutnya)) ?></span>
                  <?php endif; ?>
                </div>
              </td>
              <td class="text-end text-nowrap">
                <div class="d-inline-flex gap-1">
                  <form action="<?= site_url('admin/inventaris/servis/' . (int)$it->id) ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-success btn-sm py-1 px-2" title="Tandai Selesai Servis Hari Ini & Perbarui Jadwal"><i class="fa-solid fa-check me-1"></i>Selesai Servis</button>
                  </form>
                  <form action="<?= site_url('admin/inventaris/hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Hapus aset ini?">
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

<!-- Modal Tambah Aset -->
<div class="modal fade" id="modalAsetMasjid" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold"><i class="fa-solid fa-screwdriver-wrench text-success me-2"></i>Tambah Inventaris &amp; Jadwal Servis Rutin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/inventaris/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body d-grid gap-3 small">
          <?php if (!$is_msj): ?>
            <div>
              <label class="form-label fw-semibold">Masjid / Mushalla <span class="text-danger">*</span></label>
              <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" required>
                <option value="">-- Pilih Masjid/Mushalla --</option>
                <?php foreach ($masjids as $m): ?><option value="<?= (int)$m->id ?>">[<?= e($m->jenis) ?>] <?= e($m->nama) ?></option><?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>
          <div>
            <label class="form-label fw-semibold">Nama Aset / Peralatan <span class="text-danger">*</span></label>
            <input type="text" name="nama_aset" class="form-control form-control-sm" placeholder="Contoh: AC Standing 5 PK Ruang Utama / Karpet Shaf Utama / Mixer Audio" required>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Kategori</label>
              <select name="kategori" class="form-select form-select-sm">
                <?php foreach ($categories as $ct): ?><option value="<?= e($ct) ?>"><?= e($ct) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-3">
              <label class="form-label fw-semibold">Jumlah</label>
              <input type="number" name="jumlah" class="form-control form-control-sm" min="1" value="1">
            </div>
            <div class="col-3">
              <label class="form-label fw-semibold">Kondisi</label>
              <select name="kondisi" class="form-select form-select-sm">
                <option value="Baik">Baik</option>
                <option value="Perlu Servis">Perlu Servis</option>
                <option value="Rusak">Rusak</option>
              </select>
            </div>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Lokasi / Ruangan</label>
              <input type="text" name="lokasi_ruang" class="form-control form-control-sm" placeholder="Contoh: Ruang Shalat Utama">
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Interval Servis Rutin (Hari)</label>
              <select name="interval_hari" class="form-select form-select-sm">
                <option value="30">Tiap 30 Hari (1 Bulan — Cuci Karpet)</option>
                <option value="60">Tiap 60 Hari (2 Bulan — Cek Audio/Mic)</option>
                <option value="90" selected>Tiap 90 Hari (3 Bulan — Servis AC)</option>
                <option value="180">Tiap 180 Hari (6 Bulan — Genset/Atap)</option>
                <option value="365">Tiap 365 Hari (Tahunan)</option>
              </select>
            </div>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Tanggal Terakhir Servis</label>
              <input type="date" name="terakhir_servis" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Jadwal Servis Berikutnya (Otomatis)</label>
              <input type="date" name="jadwal_servis_berikutnya" class="form-control form-control-sm" placeholder="Kosongkan untuk hitung otomatis">
            </div>
          </div>
        </div>
        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Aset</button>
        </div>
      </form>
    </div>
  </div>
</div>
