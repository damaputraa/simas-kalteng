<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
  @page { margin: 16mm 14mm; }
  body { font-family: DejaVu Sans, Arial, sans-serif; color: #0f172a; font-size: 11px; line-height: 1.45; }
  .kop { border-bottom: 3px double #004d44; padding-bottom: 10px; margin-bottom: 14px; }
  .kop-table { width: 100%; border-collapse: collapse; }
  .kop-title { font-size: 16px; font-weight: bold; color: #004d44; margin: 0; text-transform: uppercase; }
  .kop-sub { font-size: 10px; color: #475569; margin: 2px 0 0; }
  .banner { background: #004d44; color: #fff; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; text-align: center; }
  .banner h2 { margin: 0; font-size: 14px; letter-spacing: 0.5px; color: #ffe082; text-transform: uppercase; }
  .banner p { margin: 3px 0 0; font-size: 10.5px; color: #e2f5f2; }
  .kpi-tbl { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin: 0 -6px 14px; }
  .kpi-box { border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 10px; text-align: center; }
  .kpi-lbl { font-size: 9px; text-transform: uppercase; color: #64748b; font-weight: bold; }
  .kpi-val { font-size: 13px; font-weight: bold; margin-top: 4px; }
  .c-em { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
  .c-rs { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
  .c-bl { background: #f0f9ff; border-color: #bae6fd; color: #075985; }
  .c-sl { background: #f8fafc; border-color: #cbd5e1; color: #1e293b; }
  table.trx { width: 100%; border-collapse: collapse; margin-top: 6px; }
  table.trx th { background: #004d44; color: #fff; padding: 7px 8px; font-size: 10px; text-align: left; border: 1px solid #003d36; }
  table.trx td { padding: 6px 8px; border: 1px solid #cbd5e1; font-size: 10px; vertical-align: top; }
  table.trx tr:nth-child(even) td { background: #f8fafc; }
  .num { text-align: right; white-space: nowrap; }
  .in { color: #047857; font-weight: bold; }
  .out { color: #b91c1c; font-weight: bold; }
  .ttd { width: 100%; margin-top: 26px; border-collapse: collapse; }
  .ttd td { width: 50%; text-align: center; vertical-align: top; padding: 6px; }
  .foot { margin-top: 18px; border-top: 1px solid #e2e8f0; padding-top: 6px; font-size: 9px; color: #64748b; text-align: center; }
</style>
</head>
<body>
  <div class="kop">
    <table class="kop-table">
      <tr>
        <td style="width:62px; vertical-align:middle;">
          <?php if (!empty($logo_dmi)): ?>
            <img src="<?= $logo_dmi ?>" style="width:52px;height:52px;" alt="Logo DMI">
          <?php endif; ?>
        </td>
        <td style="vertical-align:middle; text-align:center;">
          <div style="font-size:10px; color:#0f766e; font-weight:bold; letter-spacing:1px;">DEWAN KEMAKMURAN MASJID / TAKMIR</div>
          <div class="kop-title"><?= e($masjid->nama) ?></div>
          <div class="kop-sub"><?= e($masjid->alamat) ?>, Kec. <?= e($masjid->kecamatan_nama) ?>, <?= e($masjid->kabupaten_nama) ?>, Kalimantan Tengah</div>
        </td>
        <td style="width:62px;"></td>
      </tr>
    </table>
  </div>

  <div class="banner">
    <h2>Laporan Keuangan Kas Mingguan / Jumat</h2>
    <p>Periode: <?= e(format_tanggal_indo($laporan['dari'])) ?> s/d <?= e(format_tanggal_indo($laporan['sampai'])) ?></p>
  </div>

  <table class="kpi-tbl">
    <tr>
      <td class="kpi-box c-sl"><div class="kpi-lbl">Saldo Awal</div><div class="kpi-val"><?= format_rupiah($laporan['saldo_awal']) ?></div></td>
      <td class="kpi-box c-em"><div class="kpi-lbl">Pemasukan (+)</div><div class="kpi-val"><?= format_rupiah($laporan['masuk']) ?></div></td>
      <td class="kpi-box c-rs"><div class="kpi-lbl">Pengeluaran (-)</div><div class="kpi-val"><?= format_rupiah($laporan['keluar']) ?></div></td>
      <td class="kpi-box c-bl"><div class="kpi-lbl">Saldo Akhir Kas</div><div class="kpi-val"><?= format_rupiah($laporan['saldo_akhir']) ?></div></td>
    </tr>
  </table>

  <div style="font-weight:bold; color:#004d44; font-size:11px; margin-bottom:4px;">Rincian Transaksi Periode Ini (<?= count($laporan['rows']) ?> Transaksi)</div>
  <table class="trx">
    <thead>
      <tr>
        <th style="width:26px;">No</th>
        <th style="width:88px;">Tanggal</th>
        <th>Uraian / Kategori</th>
        <th style="width:105px;" class="num">Pemasukan</th>
        <th style="width:105px;" class="num">Pengeluaran</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($laporan['rows'])): ?>
        <tr><td colspan="5" style="text-align:center; color:#64748b; padding:14px;">Tidak ada mutasi transaksi kas pada periode ini.</td></tr>
      <?php else: foreach ($laporan['rows'] as $i => $r): ?>
        <tr>
          <td style="text-align:center;"><?= $i + 1 ?></td>
          <td><?= e(format_tanggal_indo($r->tanggal)) ?></td>
          <td>
            <strong><?= e($r->kategori) ?></strong>
            <?php if (!empty($r->keterangan)): ?><div style="color:#475569; font-size:9.5px;"><?= e($r->keterangan) ?></div><?php endif; ?>
          </td>
          <td class="num in"><?= ($r->jenis === 'pemasukan') ? format_rupiah($r->nominal) : '-' ?></td>
          <td class="num out"><?= ($r->jenis === 'pengeluaran') ? format_rupiah($r->nominal) : '-' ?></td>
        </tr>
      <?php endforeach; endif; ?>
      <tr style="background:#f1f5f9; font-weight:bold;">
        <td colspan="3" style="text-align:right;">TOTAL MUTASI PERIODE INI</td>
        <td class="num in"><?= format_rupiah($laporan['masuk']) ?></td>
        <td class="num out"><?= format_rupiah($laporan['keluar']) ?></td>
      </tr>
    </tbody>
  </table>

  <table class="ttd">
    <tr>
      <td>
        Mengetahui,<br><strong>Ketua Takmir <?= e($masjid->nama) ?></strong>
        <div style="height:52px;"></div>
        <u><strong><?= e($masjid->nama_ketua_takmir ?: '________________________') ?></strong></u>
      </td>
      <td>
        <?= e($masjid->kabupaten_nama) ?>, <?= e(format_tanggal_indo(date('Y-m-d'))) ?><br><strong>Bendahara Masjid</strong>
        <div style="height:52px;"></div>
        <u><strong>________________________</strong></u>
      </td>
    </tr>
  </table>

  <div class="foot">
    Dicetak otomatis melalui Portal Resmi <strong>PW DMI Prov Kalteng</strong> &bull; <?= e(format_tanggal_indo($printed_at, TRUE)) ?> &bull; Siap ditempel pada papan pengumuman (mading) masjid.
  </div>
</body>
</html>
