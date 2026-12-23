<?php
$query_str = http_build_query(array_filter($filters));
$excel_url = site_url('admin/laporan/export-excel') . ($query_str ? '?' . $query_str : '');
$pdf_url   = site_url('admin/laporan/export-pdf') . ($query_str ? '?' . $query_str : '');
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= !empty($is_aggregate) ? 'Export Rekap Statistik Agregat Wilayah' : 'Laporan &amp; Export Rekap PW DMI Prov Kalteng' ?></h1>
    <p class="adm-page-sub"><?= !empty($is_aggregate) ? 'Unduh ringkasan statistik per kecamatan wilayah Anda (mode terbatas PD DMI Kab/Kota tanpa data sensitif).' : 'Unduh rekap lengkap data Masjid &amp; Mushalla dalam format Microsoft Excel (.xlsx) dan PDF resmi ber-kop PW DMI Prov Kalteng.' ?></p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= e($excel_url) ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-file-excel"></i>Export Excel (.xlsx)</a>
    <a href="<?= e($pdf_url) ?>" target="_blank" class="btn btn-adm-secondary btn-sm"><i class="fa-solid fa-file-pdf"></i>Export PDF Resmi</a>
  </div>
</div>

<?php if (!empty($is_aggregate)): ?>
  <div class="card">
    <div class="card-header"><h2 class="adm-card-title"><i class="fa-solid fa-table text-success"></i>Pratinjau Rekap Agregat per Kecamatan &mdash; <?= e($current_user->kabupaten_nama) ?></h2></div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Ketik nama kecamatan...">
          <thead><tr><th>No</th><th>Kecamatan</th><th class="text-end">Masjid</th><th class="text-end">Mushalla</th><th class="text-end">Total</th><th class="text-end">Terverifikasi</th><th class="text-end">Layak</th><th class="text-end">Renovasi</th><th class="text-end">Kapasitas</th></tr></thead>
          <tbody>
            <?php foreach ($aggregate_rows as $i => $ar): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td class="fw-semibold text-dark"><?= e($ar->kecamatan_nama) ?></td>
                <td class="text-end tabular-nums"><?= format_angka($ar->total_masjid) ?></td>
                <td class="text-end tabular-nums"><?= format_angka($ar->total_mushalla) ?></td>
                <td class="text-end tabular-nums fw-bold"><?= format_angka($ar->total_semua) ?></td>
                <td class="text-end tabular-nums text-success"><?= format_angka($ar->terverifikasi) ?></td>
                <td class="text-end tabular-nums"><?= format_angka($ar->kondisi_layak) ?></td>
                <td class="text-end tabular-nums"><?= format_angka((int)$ar->kondisi_ringan + (int)$ar->kondisi_berat) ?></td>
                <td class="text-end tabular-nums"><?= format_angka($ar->total_daya_tampung) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php else: ?>
  <div class="card mb-4">
    <div class="card-body py-3">
      <form method="get" action="<?= site_url('admin/laporan') ?>" class="row g-3 align-items-end">
        <div class="col-6 col-md-3">
          <label class="form-label mb-1">Kabupaten / Kota</label>
          <select name="kabupaten_kota_id" id="lapKab" class="form-select form-select-sm">
            <option value="">Seluruh Kalteng</option>
            <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ((int)$filters['kabupaten_kota_id'] === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-6 col-md-2"><label class="form-label mb-1">Kecamatan</label><select name="kecamatan_id" id="lapKec" class="form-select form-select-sm" data-selected="<?= (int)$filters['kecamatan_id'] ?>"><option value="">Semua Kec.</option></select></div>
        <div class="col-4 col-md-2">
          <label class="form-label mb-1">Jenis</label>
          <select name="jenis" class="form-select form-select-sm"><option value="">Semua</option><option value="Masjid" <?= ($filters['jenis'] === 'Masjid') ? 'selected' : '' ?>>Masjid</option><option value="Mushalla" <?= ($filters['jenis'] === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option></select>
        </div>
        <div class="col-4 col-md-2">
          <label class="form-label mb-1">Tipologi</label>
          <select name="tipologi_id" class="form-select form-select-sm"><option value="">Semua</option><?php foreach ($tipologis as $t): ?><option value="<?= (int)$t->id ?>" <?= ((int)$filters['tipologi_id'] === (int)$t->id) ? 'selected' : '' ?>><?= e($t->nama) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-4 col-md-2">
          <label class="form-label mb-1">Status</label>
          <select name="status_verifikasi" class="form-select form-select-sm"><option value="">Semua</option><option value="disetujui" <?= ($filters['status_verifikasi'] === 'disetujui') ? 'selected' : '' ?>>Disetujui</option><option value="menunggu" <?= ($filters['status_verifikasi'] === 'menunggu') ? 'selected' : '' ?>>Menunggu</option><option value="ditolak" <?= ($filters['status_verifikasi'] === 'ditolak') ? 'selected' : '' ?>>Ditolak</option></select>
        </div>
        <div class="col-md-1 d-grid"><button type="submit" class="btn btn-adm-primary btn-sm">Tampil</button></div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h2 class="adm-card-title"><i class="fa-solid fa-table text-success"></i>Pratinjau Laporan (<?= count($rows) ?> baris)</h2>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="tblLaporan" class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Ketik nama masjid, kode, tipologi, atau wilayah..." data-dt-empty="Tidak ada data sesuai filter.">
          <thead><tr><th>No</th><th>Kode Registrasi</th><th>Nama Masjid / Mushalla</th><th>Tipologi</th><th>Wilayah</th><th>Kondisi</th><th class="text-end">Kapasitas</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $i => $r): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><span class="badge-simas-id"><?= e($r->kode_registrasi) ?></span></td>
                <td class="fw-semibold text-dark"><?= e($r->nama) ?></td>
                <td><?= e($r->tipologi_nama) ?></td>
                <td><?= e($r->kelurahan_nama) ?>, Kec. <?= e($r->kecamatan_nama) ?>, <?= e($r->kabupaten_nama) ?></td>
                <td><?= badge_kondisi($r->kondisi_fisik) ?></td>
                <td class="text-end tabular-nums" data-order="<?= (int)$r->daya_tampung ?>"><?= format_angka($r->daya_tampung) ?></td>
                <td><?= badge_verifikasi($r->status_verifikasi) ?></td>
              </tr>
            <?php endforeach; ?>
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
<?php endif; ?>
