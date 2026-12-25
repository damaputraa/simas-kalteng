<?php
$tab = isset($active_tab) ? $active_tab : 'masjid';
$title_map = array(
    'masjid'    => 'LAPORAN REKAPITULASI DATA MASJID &amp; MUSHALLA',
    'kegiatan'  => 'LAPORAN RINCIAN KEGIATAN MASJID &amp; MUSHALLA',
    'pengajuan' => 'LAPORAN RINCIAN PENGAJUAN DANA &amp; BERKAS',
    'perubahan' => 'LAPORAN RIWAYAT PERUBAHAN IDENTITAS &amp; VERIFIKASI'
);
$kop_title = isset($title_map[$tab]) ? $title_map[$tab] : $title_map['masjid'];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan PW DMI Prov Kalteng</title>
  <style>
    @page { margin: 12mm 12mm 14mm 12mm; }
    body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 8.3px; color: #1F2937; }
    .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px solid #004D44; margin-bottom: 8px; }
    .kop-table td { vertical-align: middle; padding-bottom: 6px; }
    .kop-logo { width: 54px; height: 54px; }
    .kop-center { text-align: center; }
    .kop-instansi { font-size: 9.5px; font-weight: bold; color: #004D44; }
    .kop-title { font-size: 12.5px; font-weight: bold; color: #004D44; margin: 2px 0; }
    .kop-sub { font-size: 8.2px; color: #4B5563; }
    .gold-line { height: 2px; background-color: #E8A820; margin-top: -6px; margin-bottom: 10px; }
    .report-meta { text-align: center; font-size: 8.3px; color: #4B5563; margin-bottom: 10px; }
    table.data-table { width: 100%; border-collapse: collapse; }
    table.data-table th { background-color: #004D44; color: #FFFFFF; border: 1px solid #002621; padding: 5px 4px; text-align: left; font-size: 7.8px; }
    table.data-table td { border: 1px solid #D1D5DB; padding: 4px; vertical-align: top; font-size: 7.8px; }
    table.data-table tr:nth-child(even) td { background-color: #F8F9FA; }
    .num { text-align: right; }
    .ctr { text-align: center; }
    .summary-strip { margin-top: 10px; padding: 6px 10px; background: #E6F4F1; border: 1px solid #00897B; font-size: 8.8px; font-weight: bold; color: #004D44; }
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
        <div class="kop-title"><?= $kop_title ?></div>
        <div class="kop-sub">Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya &bull; Telp: 0536 123456 &bull; kalteng@dmikalteng.com</div>
        <div class="kop-sub">Wilayah Laporan: <strong><?= e($wilayah_label) ?></strong></div>
      </td>
      <td style="width: 64px;"></td>
    </tr>
  </table>
  <div class="gold-line"></div>

  <div class="report-meta">
    Dicetak pada <?= e(format_tanggal_indo($printed_at, TRUE)) ?> oleh <?= e($current_user->nama_lengkap) ?> (<?= e(role_display_label($current_user->role_slug)) ?>)
  </div>

  <?php if ($tab === 'kegiatan'): ?>
    <table class="data-table">
      <thead>
        <tr>
          <th class="ctr" style="width:24px;">No</th>
          <th style="width:76px;">Tanggal &amp; Waktu</th>
          <th>Masjid / Mushalla &amp; Wilayah</th>
          <th style="width:74px;">Kategori</th>
          <th>Judul Kegiatan &amp; Keterangan</th>
          <th style="width:96px;">Penceramah &amp; Lokasi</th>
          <th class="ctr" style="width:72px;">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($kegiatan_rows)): ?>
          <tr><td colspan="7" class="ctr" style="padding:14px;">Belum ada rincian kegiatan tercatat.</td></tr>
        <?php else: foreach ($kegiatan_rows as $i => $kg): $st = kegiatan_status_info($kg->tanggal, $kg->waktu); ?>
          <tr>
            <td class="ctr"><?= $i + 1 ?></td>
            <td><strong><?= e(format_tanggal_indo($kg->tanggal)) ?></strong><br><?= e($kg->waktu ?: '-') ?></td>
            <td><strong><?= e($kg->masjid_nama) ?></strong> (<?= e($kg->jenis_ri) ?>)<br><span style="color:#6B7280;"><?= e($kg->kabupaten_nama ?: '-') ?></span></td>
            <td><?= e($kg->kategori) ?></td>
            <td><strong><?= e($kg->judul) ?></strong><?= $kg->keterangan ? '<br>' . e(mb_strimwidth($kg->keterangan, 0, 120, '...')) : '' ?></td>
            <td><?= e($kg->penceramah ?: '-') ?><br><span style="color:#6B7280;"><?= e($kg->lokasi ?: '-') ?></span></td>
            <td class="ctr"><?= e($st['label']) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    <div class="summary-strip">Total Kegiatan Tercatat: <?= format_angka(count($kegiatan_rows)) ?> kegiatan</div>

  <?php elseif ($tab === 'pengajuan'): ?>
    <?php $st_map = Pengajuan_model::all_statuses(); ?>
    <table class="data-table">
      <thead>
        <tr>
          <th class="ctr" style="width:24px;">No</th>
          <th style="width:78px;">Kode Tiket</th>
          <th>Masjid / Wilayah</th>
          <th>Judul &amp; Kategori</th>
          <th class="num" style="width:76px;">Diajukan</th>
          <th class="num" style="width:76px;">Disetujui</th>
          <th style="width:88px;">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pengajuan_rows)): ?>
          <tr><td colspan="7" class="ctr" style="padding:14px;">Belum ada rincian pengajuan dana tercatat.</td></tr>
        <?php else: foreach ($pengajuan_rows as $i => $pj): ?>
          <tr>
            <td class="ctr"><?= $i + 1 ?></td>
            <td><strong><?= e($pj->kode_tiket) ?></strong><br><?= e(format_tanggal_indo($pj->created_at)) ?></td>
            <td><strong><?= e($pj->nama_masjid) ?></strong><br><span style="color:#6B7280;"><?= e($pj->kabupaten_nama ?: '-') ?></span></td>
            <td><strong><?= e($pj->judul) ?></strong><br><span style="color:#6B7280;"><?= e($pj->kategori) ?></span></td>
            <td class="num"><?= format_rupiah($pj->nominal_diajukan) ?></td>
            <td class="num"><strong><?= format_rupiah($pj->nominal_disetujui) ?></strong></td>
            <td><?= e(isset($st_map[$pj->status]) ? $st_map[$pj->status] : $pj->status) ?><?= !empty($pj->lpj_file_path) ? ' (LPJ OK)' : '' ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    <div class="summary-strip">
      Total Pengajuan: <?= format_angka(count($pengajuan_rows)) ?> &nbsp;|&nbsp;
      Total Diajukan: <?= format_rupiah($totals['total_ajukan']) ?> &nbsp;|&nbsp;
      Total Disetujui: <?= format_rupiah($totals['total_setuju']) ?>
    </div>

  <?php elseif ($tab === 'perubahan'): ?>
    <table class="data-table">
      <thead>
        <tr>
          <th class="ctr" style="width:24px;">No</th>
          <th style="width:84px;">Waktu</th>
          <th>Masjid / Mushalla &amp; Wilayah</th>
          <th class="ctr" style="width:68px;">Aksi / Status</th>
          <th style="width:92px;">Petugas</th>
          <th>Rincian Perubahan / Verifikasi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($perubahan_rows)): ?>
          <tr><td colspan="6" class="ctr" style="padding:14px;">Belum ada riwayat perubahan identitas tercatat.</td></tr>
        <?php else: foreach ($perubahan_rows as $i => $lg): ?>
          <tr>
            <td class="ctr"><?= $i + 1 ?></td>
            <td><?= e(format_tanggal_indo($lg->created_at, TRUE)) ?></td>
            <td><strong><?= e($lg->rumah_ibadah_nama) ?></strong> (<?= e($lg->kode_registrasi) ?>)<br><span style="color:#6B7280;"><?= e($lg->kabupaten_nama) ?></span></td>
            <td class="ctr"><strong><?= e(strtoupper($lg->aksi)) ?></strong><br><?= e(strtoupper($lg->status_sesudah)) ?></td>
            <td><?= e($lg->actor_nama ?: '-') ?><br><span style="color:#6B7280;"><?= e($lg->actor_role_slug ? role_display_label($lg->actor_role_slug) : '-') ?></span></td>
            <td><?= e($lg->catatan ?: '-') ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    <div class="summary-strip">Total Catatan Perubahan &amp; Verifikasi: <?= format_angka(count($perubahan_rows)) ?> entri</div>

  <?php else: ?>
    <?php
    $cnt_masjid = 0; $cnt_mushalla = 0; $sum_cap = 0;
    foreach ($masjid_rows as $r) {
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
        <?php if (empty($masjid_rows)): ?>
          <tr><td colspan="9" class="ctr" style="padding:14px;">Tidak ada data yang tersedia untuk filter ini.</td></tr>
        <?php else: ?>
          <?php foreach ($masjid_rows as $i => $r): ?>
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
      Ringkasan Laporan &mdash; Total Data: <?= format_angka(count($masjid_rows)) ?> &nbsp;|&nbsp;
      Masjid: <?= format_angka($cnt_masjid) ?> &nbsp;|&nbsp;
      Mushalla: <?= format_angka($cnt_mushalla) ?> &nbsp;|&nbsp;
      Total Estimasi Daya Tampung: <?= format_angka($sum_cap) ?> Jamaah
    </div>
  <?php endif; ?>
</body>
</html>
