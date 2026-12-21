<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Rekapitulasi SIMAS Kalimantan Tengah</title>
  <style>
    @page { margin: 12mm 12mm 14mm 12mm; }
    body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 8.5px; color: #1F2937; }
    .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px solid #0F5132; margin-bottom: 8px; }
    .kop-table td { vertical-align: middle; padding-bottom: 6px; }
    .kop-logo { width: 54px; height: 54px; }
    .kop-center { text-align: center; }
    .kop-instansi { font-size: 9.5px; font-weight: bold; color: #0F5132; }
    .kop-title { font-size: 13px; font-weight: bold; color: #0F5132; margin: 2px 0; }
    .kop-sub { font-size: 8.5px; color: #4B5563; }
    .gold-line { height: 2px; background-color: #D4AF37; margin-top: -6px; margin-bottom: 10px; }

    .report-title { text-align: center; font-size: 11px; font-weight: bold; color: #0F5132; margin-bottom: 3px; }
    .report-meta { text-align: center; font-size: 8.5px; color: #4B5563; margin-bottom: 10px; }

    table.data-table { width: 100%; border-collapse: collapse; }
    table.data-table th { background-color: #0F5132; color: #FFFFFF; border: 1px solid #0A3822; padding: 5px 4px; text-align: left; font-size: 8px; }
    table.data-table td { border: 1px solid #D1D5DB; padding: 4px; vertical-align: top; font-size: 8px; }
    table.data-table tr:nth-child(even) td { background-color: #F8F9FA; }
    .num { text-align: right; }
    .ctr { text-align: center; }
    .summary-strip { margin-top: 10px; padding: 6px 10px; background: #E8F5EE; border: 1px solid #198754; font-size: 9px; font-weight: bold; color: #0F5132; }
  </style>
</head>
<body>
  <table class="kop-table">
    <tr>
      <td style="width: 64px; text-align: left;">
        <?php if (!empty($logo_pemprov)): ?><img src="<?= $logo_pemprov ?>" class="kop-logo" alt="Logo Pemprov Kalteng"><?php endif; ?>
      </td>
      <td class="kop-center">
        <div class="kop-instansi">PEMERINTAH PROVINSI KALIMANTAN TENGAH &bull; KANWIL KEMENAG KALTENG &bull; DMI KALIMANTAN TENGAH</div>
        <div class="kop-title">LAPORAN REKAPITULASI DATA MASJID &amp; MUSHALLA (SIMAS KALTENG)</div>
        <div class="kop-sub">Wilayah Laporan: <strong><?= e($wilayah_label) ?></strong></div>
      </td>
      <td style="width: 64px; text-align: right;">
        <?php if (!empty($logo_dmi)): ?><img src="<?= $logo_dmi ?>" class="kop-logo" alt="Logo DMI Kalteng"><?php endif; ?>
      </td>
    </tr>
  </table>
  <div class="gold-line"></div>

  <div class="report-meta">
    Dicetak pada <?= e(format_tanggal_indo($printed_at, TRUE)) ?> oleh <?= e($current_user->nama_lengkap) ?> (<?= e($current_user->role_nama) ?>)
  </div>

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
        <th style="width:92px;">Nomor ID SIMAS</th>
        <th>Nama Masjid / Mushalla</th>
        <th style="width:95px;">Tipologi</th>
        <th>Alamat &amp; Wilayah</th>
        <th style="width:65px;">Status Tanah</th>
        <th class="num" style="width:52px;">Luas (m&sup2;)</th>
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
            <td><?= e($r->nomor_id_simas) ?></td>
            <td><strong><?= e($r->nama) ?></strong><br><span style="color:#6B7280;">Takmir: <?= e($r->nama_ketua_takmir ?: '-') ?></span></td>
            <td><?= e($r->tipologi_nama) ?></td>
            <td><?= e($r->alamat) ?>, <?= e($r->kelurahan_nama) ?>, Kec. <?= e($r->kecamatan_nama) ?>, <?= e($r->kabupaten_nama) ?></td>
            <td><?= e($r->status_tanah_nama ?: '-') ?></td>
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
</body>
</html>
