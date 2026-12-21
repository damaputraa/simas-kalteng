<?php
$query_str = http_build_query(array_filter($filters));
$excel_url = site_url('admin/laporan/export-excel') . ($query_str ? '?' . $query_str : '');
$pdf_url   = site_url('admin/laporan/export-pdf') . ($query_str ? '?' . $query_str : '');
?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Laporan &amp; Export Rekap</h1>
    <p class="small text-muted mb-0">Unduh rekap data Masjid &amp; Mushalla dalam format Microsoft Excel (.xlsx) dan PDF resmi ber-kop lembaga.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= e($excel_url) ?>" class="btn btn-adm-primary btn-sm px-3 py-2"><i class="fa-solid fa-file-excel me-1"></i>Export Excel (.xlsx)</a>
    <a href="<?= e($pdf_url) ?>" target="_blank" class="btn btn-adm-secondary btn-sm px-3 py-2"><i class="fa-solid fa-file-pdf me-1"></i>Export PDF Resmi</a>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body py-3">
    <form method="get" action="<?= site_url('admin/laporan') ?>" class="row g-2 align-items-end">
      <div class="col-6 col-md-3">
        <label class="form-label small mb-1">Kabupaten / Kota</label>
        <select name="kabupaten_kota_id" id="lapKab" class="form-select form-select-sm" <?= !empty($user_scope['kabupaten_kota_id']) ? 'disabled' : '' ?>>
          <?php if (empty($user_scope['kabupaten_kota_id'])): ?><option value="">Seluruh Kalteng</option><?php endif; ?>
          <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ((int)$filters['kabupaten_kota_id'] === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Kecamatan</label>
        <select name="kecamatan_id" id="lapKec" class="form-select form-select-sm" data-selected="<?= (int)$filters['kecamatan_id'] ?>"><option value="">Semua Kec.</option></select>
      </div>
      <div class="col-4 col-md-2">
        <label class="form-label small mb-1">Jenis</label>
        <select name="jenis" class="form-select form-select-sm">
          <option value="">Semua</option>
          <option value="Masjid" <?= ($filters['jenis'] === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
          <option value="Mushalla" <?= ($filters['jenis'] === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
        </select>
      </div>
      <div class="col-4 col-md-2">
        <label class="form-label small mb-1">Tipologi</label>
        <select name="tipologi_id" class="form-select form-select-sm">
          <option value="">Semua</option>
          <?php foreach ($tipologis as $t): ?><option value="<?= (int)$t->id ?>" <?= ((int)$filters['tipologi_id'] === (int)$t->id) ? 'selected' : '' ?>><?= e($t->nama) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-4 col-md-2">
        <label class="form-label small mb-1">Status</label>
        <select name="status_verifikasi" class="form-select form-select-sm">
          <option value="">Semua</option>
          <option value="disetujui" <?= ($filters['status_verifikasi'] === 'disetujui') ? 'selected' : '' ?>>Disetujui</option>
          <option value="menunggu" <?= ($filters['status_verifikasi'] === 'menunggu') ? 'selected' : '' ?>>Menunggu</option>
          <option value="ditolak" <?= ($filters['status_verifikasi'] === 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
        </select>
      </div>
      <div class="col-md-1 d-grid"><button type="submit" class="btn btn-adm-primary btn-sm">Tampil</button></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center gap-2">
    <span class="fw-bold small">Pratinjau Laporan (<?= count($rows) ?> baris)</span>
    <input type="search" class="form-control form-control-sm" style="max-width:240px;" placeholder="Cari di pratinjau..." data-table-filter="#tblLaporan">
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table id="tblLaporan" class="table table-hover align-middle small mb-0">
        <thead>
          <tr><th>No</th><th>Nomor ID SIMAS</th><th>Nama Masjid / Mushalla</th><th>Tipologi</th><th>Wilayah</th><th>Status Tanah</th><th class="text-end">Kapasitas</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr><td colspan="8" class="text-center text-muted py-5">Tidak ada data sesuai filter.</td></tr>
          <?php else: ?>
            <?php foreach ($rows as $i => $r): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><span class="badge-simas-id"><?= e($r->nomor_id_simas) ?></span></td>
                <td class="fw-semibold text-dark"><?= e($r->nama) ?></td>
                <td><?= e($r->tipologi_nama) ?></td>
                <td><?= e($r->kelurahan_nama) ?>, Kec. <?= e($r->kecamatan_nama) ?>, <?= e($r->kabupaten_nama) ?></td>
                <td><?= e($r->status_tanah_nama ?: '-') ?></td>
                <td class="text-end tabular-nums"><?= format_angka($r->daya_tampung) ?></td>
                <td><?= badge_verifikasi($r->status_verifikasi) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
$page_script = '<script>
$(function() {
  SimasApp.bindWilayahCascade({
    kabSelector: "#lapKab", kecSelector: "#lapKec",
    selectedKab: "' . (int)$filters['kabupaten_kota_id'] . '",
    selectedKec: "' . (int)$filters['kecamatan_id'] . '"
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
