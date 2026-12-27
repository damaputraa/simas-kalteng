<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
  body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 9.5px; color: #1e293b; margin: 18px; }
  .head { border-bottom: 2px solid #005f54; padding-bottom: 8px; margin-bottom: 12px; }
  .head table { width: 100%; border-collapse: collapse; }
  .title { font-size: 13px; font-weight: bold; color: #004d44; }
  .sub { font-size: 9px; color: #475569; margin-top: 2px; }
  .kpi { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
  .kpi td { border: 1px solid #cbd5e1; padding: 6px 8px; background: #f8fafc; width: 25%; }
  .kpi .v { font-size: 14px; font-weight: bold; color: #005f54; }
  .tbl { width: 100%; border-collapse: collapse; }
  .tbl th { background: #005f54; color: #fff; padding: 6px 5px; text-align: left; font-size: 8.5px; border: 1px solid #004d44; }
  .tbl td { padding: 5px; border: 1px solid #cbd5e1; vertical-align: top; }
  .tbl tr:nth-child(even) td { background: #f8fbfa; }
  .badge { display: inline-block; padding: 2px 5px; border-radius: 3px; font-size: 8px; font-weight: bold; }
  .b-ok { background: #dcfce7; color: #166534; }
  .b-warn { background: #fef3c7; color: #92400e; }
  .b-err { background: #fee2e2; color: #991b1b; }
  .b-na { background: #e2e8f0; color: #475569; }
</style>
</head>
<body>
  <div class="head">
    <table>
      <tr>
        <td style="width:48px;"><?php if (!empty($logo_dmi)): ?><img src="<?= $logo_dmi ?>" style="width:42px;height:42px;"><?php endif; ?></td>
        <td>
          <div class="title">REKAPITULASI PD DMI KABUPATEN / KOTA SE-KALIMANTAN TENGAH</div>
          <div class="sub">Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah (PW DMI Prov Kalteng) &bull; Dicetak <?= e(format_tanggal_indo($printed_at, TRUE)) ?></div>
        </td>
      </tr>
    </table>
  </div>

  <table class="kpi">
    <tr>
      <td><div>Total PD DMI</div><div class="v"><?= (int)$kpi['total_pd'] ?> Daerah</div></td>
      <td><div>Status SK Aktif</div><div class="v"><?= (int)$kpi['aktif'] ?> Daerah</div></td>
      <td><div>Segera Habis / Kedaluwarsa</div><div class="v"><?= (int)$kpi['perhatian_sk'] ?> Daerah</div></td>
      <td><div>Belum Ada Data / Akun</div><div class="v"><?= (int)$kpi['belum_lengkap_all'] ?> Daerah</div></td>
    </tr>
  </table>

  <table class="tbl">
    <thead>
      <tr>
        <th style="width:24px;">No</th>
        <th>Wilayah (Kab/Kota)</th>
        <th>Ketua &amp; Sekretaris</th>
        <th>Periode &amp; No. SK</th>
        <th>Status SK</th>
        <th>Binaan</th>
        <th>Pengurus</th>
        <th>Akun PD</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $st_map = array(
          'aktif'        => array('b-ok', 'Aktif'),
          'segera_habis' => array('b-warn', 'Segera Habis'),
          'kedaluwarsa'  => array('b-err', 'Kedaluwarsa'),
          'belum_ada'    => array('b-na', 'Belum Lengkap')
      );
      foreach ($rows as $i => $r):
        $sm = isset($st_map[$r->sk_status]) ? $st_map[$r->sk_status] : $st_map['belum_ada'];
      ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><strong><?= e($r->kabupaten_nama) ?></strong></td>
          <td>
            Ketua: <?= e($r->nama_ketua ?: '-') ?><?= !empty($r->hp_ketua) ? (' (' . e($r->hp_ketua) . ')') : '' ?><br>
            Sekr.: <?= e($r->nama_sekretaris ?: '-') ?>
          </td>
          <td>
            <?= e($r->periode_text ?: '-') ?><br>
            <?= e($r->nomor_sk ?: '-') ?>
          </td>
          <td><span class="badge <?= $sm[0] ?>"><?= $sm[1] ?></span></td>
          <td><?= (int)$r->total_masjid ?> Masjid, <?= (int)$r->total_mushalla ?> Mushalla</td>
          <td><?= (int)$r->total_pengurus ?> orang</td>
          <td><?= (int)$r->total_admin_pd > 0 ? e($r->admin_usernames) : 'Belum Ada' ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
