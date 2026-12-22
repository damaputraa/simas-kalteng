<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Rekapitulasi PW DMI Prov Kalteng</title>
  <style>
    @page { margin: 12mm 12mm 14mm 12mm; }
    body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 8.5px; color: #1F2937; }
    .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px solid #004D44; margin-bottom: 8px; }
    .kop-table td { vertical-align: middle; padding-bottom: 6px; }
    .kop-logo { width: 54px; height: 54px; }
    .kop-center { text-align: center; }
    .kop-instansi { font-size: 9.5px; font-weight: bold; color: #004D44; }
    .kop-title { font-size: 13px; font-weight: bold; color: #004D44; margin: 2px 0; }
    .kop-sub { font-size: 8.3px; color: #4B5563; }
    .gold-line { height: 2px; background-color: #E8A820; margin-top: -6px; margin-bottom: 10px; }
    .report-meta { text-align: center; font-size: 8.5px; color: #4B5563; margin-bottom: 10px; }
    table.data-table { width: 100%; border-collapse: collapse; }
    table.data-table th { background-color: #004D44; color: #FFFFFF; border: 1px solid #002621; padding: 5px 4px; text-align: left; font-size: 8px; }
    table.data-table td { border: 1px solid #D1D5DB; padding: 4px; vertical-align: top; font-size: 8px; }
    table.data-table tr:nth-child(even) td { background-color: #F8F9FA; }
    .num { text-align: right; }
    .ctr { text-align: center; }
    .summary-strip { margin-top: 10px; padding: 6px 10px; background: #E6F4F1; border: 1px solid #00897B; font-size: 9px; font-weight: bold; color: #004D44; }
  </style>
</head>
<body>
  <table class="kop-table">
    <tr>
      <td style="width: 64px; text-align: left;">
        <?php if (!empty($logo_dmi)): ?><img src="<?= $logo_dmi ?>" class="kop-logo" alt="Logo PW DMI Prov Kalteng"><?php endif; ?>
      </td>
      <td class="kop-center">
        <div class="kop-instansi">PIMPINAN WILAYAH DEWAN MASJID INDONESIA (PW DMI) PROVINSI KALIMANTAN TENGAH</div>
        <div class="kop-title"><?= !empty($is_aggregate) ? 'LAPORAN REKAPITULASI STATISTIK AGREGAT WILAYAH' : 'LAPORAN REKAPITULASI DATA MASJID &amp; MUSHALLA' ?></div>
        <div class="kop-sub">Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya &bull; Telp: 0536 123456 &bull; kalteng@dmikalteng.com</div>
        <div class="kop-sub">Wilayah Laporan: <strong><?= e($wilayah_label) ?></strong></div>
      </td>
      <td style="width: 64px;"></td>
    </tr>
  </table>
  <div class="gold-line"></div>

  <div class="report-meta">
    Dicetak pada <?= e(format_tanggal_indo($printed_at, TRUE)) ?> oleh <?= e($current_user->nama_lengkap) ?> (<?= e($current_user->role_nama) ?>)
  </div>

  <?php if (!empty($is_aggregate)): ?>
    <table class="data-table">
      <thead>
        <tr>
          <th class="ctr" style="width:28px;">No</th>
          <th>Kecamatan</th>
          <th class="num">Masjid</th>
          <th class="num">Mushalla</th>
          <th class="num">Total</th>
          <th class="num">Terverifikasi</th>
          <th class="num">Layak</th>
          <th class="num">Renovasi Ringan</th>
          <th class="num">Rusak Berat</th>
          <th class="num">Kapasitas Jamaah</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $t_m = 0; $t_mu = 0; $t_all = 0; $t_cap = 0;
        foreach ($aggregate_rows as $i => $ar):
          $t_m += (int)$ar->total_masjid; $t_mu += (int)$ar->total_mushalla;
          $t_all += (int)$ar->total_semua; $t_cap += (int)$ar->total_daya_tampung;
        ?>
          <tr>
            <td class="ctr"><?= $i + 1 ?></td>
            <td><strong><?= e($ar->kecamatan_nama) ?></strong></td>
            <td class="num"><?= format_angka($ar->total_masjid) ?></td>
            <td class="num"><?= format_angka($ar->total_mushalla) ?></td>
            <td class="num"><strong><?= format_angka($ar->total_semua) ?></strong></td>
            <td class="num"><?= format_angka($ar->terverifikasi) ?></td>
            <td class="num"><?= format_angka($ar->kondisi_layak) ?></td>
            <td class="num"><?= format_angka($ar->kondisi_ringan) ?></td>
            <td class="num"><?= format_angka($ar->kondisi_berat) ?></td>
            <td class="num"><?= format_angka($ar->total_daya_tampung) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="summary-strip">
      Rekap Agregat Wilayah &mdash; Masjid: <?= format_angka($t_m) ?> | Mushalla: <?= format_angka($t_mu) ?> | Total: <?= format_angka($t_all) ?> | Kapasitas: <?= format_angka($t_cap) ?> Jamaah
    </div>
  <?php else: ?>
    <?php
    $cnt_masjid = 0; $cnt_mushalla = 0; $sum_cap = 0;
    foreach ($rows as $r) {
        if ($r->jenis === 'Masjid') $cnt_masjid++; else $cnt_mushalla++;
        $sum_cap += (int)$r->daya_tampung;
    }
    ?>
    <table class="data-table">
      <thead>
        <tr>
          <th class="ctr" style="width:24px;">No</th>
          <th style="width:88px;">Kode Registrasi</th>
          <th>Nama Masjid / Mushalla</th>
          <th style="width:92px;">Tipologi</th>
          <th>Alamat &amp; Wilayah</th>
          <th style="width:64px;">Kondisi</th>
          <th class="num" style="width:50px;">Luas (m&sup2;)</th>
          <th class="num" style="width:52px;">Kapasitas</th>
          <th class="ctr" style="width:58px;">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
          <tr><td colspan="9" class="ctr" style="padding:14px;">Tidak ada data yang tersedia untuk filter ini.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $i => $r): ?>
            <tr>
              <td class="ctr"><?= $i + 1 ?></td>
              <td><?= e($r->kode_registrasi) ?></td>
              <td><strong><?= e($r->nama) ?></strong><br><span style="color:#6B7280;">Takmir: <?= e($r->nama_ketua_takmir ?: '-') ?></span></td>
              <td><?= e($r->tipologi_nama) ?></td>
              <td><?= e($r->alamat) ?>, <?= e($r->kelurahan_nama) ?>, Kec. <?= e($r->kecamatan_nama) ?>, <?= e($r->kabupaten_nama) ?></td>
              <td><?= e($r->kondisi_fisik) ?></td>
              <td class="num"><?= format_angka($r->luas_bangunan, 0) ?></td>
              <td class="num"><?= format_angka($r->daya_tampung) ?></td>
              <td class="ctr"><?= e(strtoupper($r->status_verifikasi)) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
    <div class="summary-strip">
      Ringkasan Laporan &mdash; Total Data: <?= format_angka(count($rows)) ?> &nbsp;|&nbsp;
      Masjid: <?= format_angka($cnt_masjid) ?> &nbsp;|&nbsp;
      Mushalla: <?= format_angka($cnt_mushalla) ?> &nbsp;|&nbsp;
      Total Estimasi Daya Tampung: <?= format_angka($sum_cap) ?> Jamaah
    </div>
  <?php endif; ?>
</body>
</html>
