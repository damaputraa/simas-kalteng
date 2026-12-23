<?php $is_super = ($current_user->role_slug === 'super_admin'); ?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Jadwal Kegiatan, Khutbah &amp; Layanan Sosial</h1>
    <p class="adm-page-sub">Kelola jadwal khutbah Jumat, kajian rutin, PHBI, Ramadhan, kurban &amp; layanan sosial yang tampil otomatis di halaman publik masjid</p>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="adm-card sticky-lg-top" style="top:84px;">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-calendar-plus text-success"></i>Tambah Jadwal Kegiatan</h2>
      </div>
      <div class="adm-card-body">
      <form action="<?= site_url('admin/kegiatan/simpan') ?>" method="post" class="d-grid gap-3">
        <?= csrf_field() ?>
        <?php if ($is_super): ?>
          <div>
            <label class="form-label small fw-semibold">Masjid / Mushalla</label>
            <select name="rumah_ibadah_id" class="form-select form-select-sm" required>
              <option value="">-- Pilih Masjid --</option>
              <?php foreach ($masjids as $m): ?><option value="<?= (int)$m->id ?>"><?= e($m->nama) ?></option><?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>
        <div>
          <label class="form-label small fw-semibold">Judul Kegiatan / Tema Khutbah <span class="text-danger">*</span></label>
          <input type="text" name="judul" class="form-control form-control-sm" required>
        </div>
        <div class="row g-2">
          <div class="col-6">
            <label class="form-label small fw-semibold">Kategori</label>
            <select name="kategori" class="form-select form-select-sm">
              <?php foreach ($categories as $cat): ?><option value="<?= e($cat) ?>"><?= e($cat) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label small fw-semibold">Tanggal</label>
            <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
          </div>
        </div>
        <div class="row g-2">
          <div class="col-6">
            <label class="form-label small fw-semibold">Waktu</label>
            <input type="text" name="waktu" class="form-control form-control-sm" placeholder="11:45 - 12:45 WIB">
          </div>
          <div class="col-6">
            <label class="form-label small fw-semibold">Penceramah / Khatib</label>
            <input type="text" name="penceramah" class="form-control form-control-sm" placeholder="Ust. ...">
          </div>
        </div>
        <div>
          <label class="form-label small fw-semibold">Lokasi / Ruang</label>
          <input type="text" name="lokasi" class="form-control form-control-sm" placeholder="Ruang Utama Masjid">
        </div>
        <div>
          <label class="form-label small fw-semibold">Keterangan</label>
          <textarea name="keterangan" rows="2" class="form-control form-control-sm"></textarea>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_published" value="1" id="kgPub" checked>
          <label class="form-check-label small" for="kgPub">Tampilkan di halaman publik masjid</label>
        </div>
        <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-floppy-disk"></i>Simpan Jadwal</button>
      </form>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="adm-card">
      <div class="adm-card-head"><h2 class="adm-card-title"><i class="fa-solid fa-calendar-days text-success"></i>Daftar Jadwal Kegiatan (<?= count($items) ?>)</h2></div>
      <div class="adm-card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Ketik judul kegiatan, penceramah, kategori, atau masjid..." data-dt-empty="Belum ada jadwal kegiatan tercatat.">
            <thead><tr><th>Tanggal &amp; Waktu</th><?php if ($is_super): ?><th>Masjid</th><?php endif; ?><th>Kegiatan &amp; Khatib</th><th>Kategori</th><th class="text-end" data-no-sort="true">Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($items as $kg): ?>
                <tr>
                  <td class="text-nowrap" data-order="<?= e($kg->tanggal) ?>"><strong><?= e(format_tanggal_indo($kg->tanggal)) ?></strong><div class="text-muted" style="font-size:0.74rem;"><?= e($kg->waktu ?: '-') ?></div></td>
                  <?php if ($is_super): ?><td class="fw-semibold text-dark"><?= e($kg->masjid_nama) ?></td><?php endif; ?>
                  <td>
                    <div class="fw-bold text-dark"><?= e($kg->judul) ?></div>
                    <?php if ($kg->penceramah): ?><div class="text-muted" style="font-size:0.75rem;"><i class="fa-solid fa-user-tie me-1"></i><?= e($kg->penceramah) ?></div><?php endif; ?>
                  </td>
                  <td><span class="badge bg-success-subtle text-success border border-success-subtle"><?= e($kg->kategori) ?></span></td>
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
  </div>
</div>
