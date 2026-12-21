<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Permohonan Layanan Publik</h1>
    <p class="small text-muted mb-0">Kelola tiket Pendaftaran Masjid/Mushalla baru dan Permohonan Bantuan dari masyarakat.</p>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <form method="get" action="<?= site_url('admin/permohonan') ?>" class="d-flex flex-wrap gap-2 align-items-center">
      <select name="tipe" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
        <option value="">Semua Layanan</option>
        <option value="pendaftaran" <?= ($tipe === 'pendaftaran') ? 'selected' : '' ?>>Pendaftaran Baru</option>
        <option value="bantuan" <?= ($tipe === 'bantuan') ? 'selected' : '' ?>>Permohonan Bantuan</option>
      </select>
      <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="baru" <?= ($status === 'baru') ? 'selected' : '' ?>>Baru Masuk</option>
        <option value="diproses" <?= ($status === 'diproses') ? 'selected' : '' ?>>Diproses</option>
        <option value="disetujui" <?= ($status === 'disetujui') ? 'selected' : '' ?>>Disetujui</option>
        <option value="ditolak" <?= ($status === 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
      </select>
    </form>
    <input type="search" class="form-control form-control-sm" style="max-width:250px;" placeholder="Cari tiket / pemohon..." data-table-filter="#tblPermohonan">
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table id="tblPermohonan" class="table table-hover align-middle small mb-0">
        <thead>
          <tr>
            <th>Kode Tiket</th>
            <th>Tipe</th>
            <th>Masjid / Mushalla</th>
            <th>Wilayah</th>
            <th>Pemohon</th>
            <th>Status</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($items)): ?>
            <tr><td colspan="7" class="text-center text-muted py-5">Belum ada permohonan masuk sesuai filter.</td></tr>
          <?php else: ?>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><span class="badge-simas-id"><?= e($it->kode_tiket) ?></span></td>
                <td><span class="badge <?= $it->tipe === 'bantuan' ? 'badge-simas-gold' : 'badge-simas-emerald' ?>"><?= $it->tipe === 'bantuan' ? 'Bantuan' : 'Pendaftaran' ?></span></td>
                <td><div class="fw-semibold text-dark"><?= e($it->nama_rumah_ibadah) ?></div><div class="text-muted"><?= e($it->jenis_bantuan ?: ($it->tipologi_nama ?: $it->jenis)) ?></div></td>
                <td><?= e($it->kabupaten_nama ?: '-') ?><br><span class="text-muted"><?= $it->kecamatan_nama ? 'Kec. ' . e($it->kecamatan_nama) : '' ?></span></td>
                <td><?= e($it->pemohon_nama) ?><br><span class="text-muted"><?= e($it->pemohon_hp) ?></span></td>
                <td><?= badge_permohonan($it->status) ?></td>
                <td class="text-center"><a href="<?= site_url('admin/permohonan/tinjau/' . (int)$it->id) ?>" class="btn btn-adm-primary btn-sm px-3">Tinjau</a></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
