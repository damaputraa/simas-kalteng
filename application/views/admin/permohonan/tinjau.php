<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
  <div>
    <div class="d-flex align-items-center gap-2 mb-1">
      <span class="badge-simas-id"><?= e($item->kode_tiket) ?></span>
      <?= badge_permohonan($item->status) ?>
    </div>
    <h1 class="h4 fw-bold mb-0" style="letter-spacing:-0.02em;"><?= e($item->nama_rumah_ibadah) ?></h1>
  </div>
  <a href="<?= site_url('admin/permohonan') ?>" class="btn btn-adm-ghost btn-sm px-3">&larr; Kembali</a>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Rincian Tiket (<?= $item->tipe === 'bantuan' ? 'Permohonan Bantuan' : 'Pendaftaran Baru' ?>)</h2></div>
      <div class="card-body">
        <table class="table table-sm small mb-0">
          <tbody>
            <tr><th class="text-muted" style="width:34%;">Kode Tiket</th><td class="font-monospace fw-bold"><?= e($item->kode_tiket) ?></td></tr>
            <tr><th class="text-muted">Diajukan Pada</th><td><?= e(format_tanggal_indo($item->created_at, TRUE)) ?></td></tr>
            <tr><th class="text-muted">Masjid / Mushalla</th><td class="fw-semibold"><?= e($item->nama_rumah_ibadah) ?> (<?= e($item->jenis) ?>)</td></tr>
            <?php if ($item->nomor_id_simas): ?><tr><th class="text-muted">Nomor ID SIMAS</th><td class="font-monospace"><?= e($item->nomor_id_simas) ?></td></tr><?php endif; ?>
            <?php if ($item->tipologi_nama): ?><tr><th class="text-muted">Tipologi</th><td><?= e($item->tipologi_nama) ?></td></tr><?php endif; ?>
            <?php if ($item->jenis_bantuan): ?><tr><th class="text-muted">Kategori Bantuan</th><td class="fw-semibold"><?= e($item->jenis_bantuan) ?></td></tr><?php endif; ?>
            <tr><th class="text-muted">Alamat &amp; Wilayah</th><td><?= e($item->alamat ?: '-') ?>, <?= e($item->kelurahan_nama ?: '-') ?>, Kec. <?= e($item->kecamatan_nama ?: '-') ?>, <?= e($item->kabupaten_nama ?: '-') ?></td></tr>
            <tr><th class="text-muted">Pemohon</th><td><?= e($item->pemohon_nama) ?> &bull; HP: <?= e($item->pemohon_hp) ?><?= $item->pemohon_email ? ' &bull; ' . e($item->pemohon_email) : '' ?></td></tr>
            <tr><th class="text-muted">Uraian</th><td><?= nl2br(e($item->uraian ?: '-')) ?></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card sticky-lg-top" style="top: 82px;">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Tindak Lanjut Status Tiket</h2></div>
      <div class="card-body">
        <form action="<?= site_url('admin/permohonan/proses/' . (int)$item->id) ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small">Status Tiket</label>
            <select name="status" class="form-select">
              <option value="baru" <?= ($item->status === 'baru') ? 'selected' : '' ?>>Baru Masuk</option>
              <option value="diproses" <?= ($item->status === 'diproses') ? 'selected' : '' ?>>Sedang Diproses</option>
              <option value="disetujui" <?= ($item->status === 'disetujui') ? 'selected' : '' ?>>Disetujui</option>
              <option value="ditolak" <?= ($item->status === 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small">Catatan Tindak Lanjut (Tampil di Cek Status Publik)</label>
            <textarea name="catatan" rows="4" class="form-control" placeholder="Tuliskan progres atau informasi untuk pemohon..."><?= e($item->catatan) ?></textarea>
          </div>
          <button type="submit" class="btn btn-adm-primary w-100 py-2">Simpan Status Tiket</button>
        </form>
      </div>
    </div>
  </div>
</div>
