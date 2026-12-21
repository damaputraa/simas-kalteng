<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Profil Resmi SIMAS - <?= e($item->nama) ?></title>
  <style>
    @page { margin: 16mm 15mm 16mm 15mm; }
    body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1F2937; line-height: 1.45; }
    .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px solid #0F5132; padding-bottom: 6px; margin-bottom: 12px; }
    .kop-table td { vertical-align: middle; padding-bottom: 8px; }
    .kop-logo { width: 64px; height: 64px; }
    .kop-center { text-align: center; padding: 0 8px; }
    .kop-instansi { font-size: 10px; font-weight: bold; color: #0F5132; letter-spacing: 0.4px; }
    .kop-title { font-size: 14px; font-weight: bold; color: #0F5132; margin: 2px 0; }
    .kop-sub { font-size: 9px; color: #4B5563; }
    .gold-line { height: 2px; background-color: #D4AF37; margin-top: -10px; margin-bottom: 14px; }

    .doc-banner { background-color: #0F5132; color: #FFFFFF; padding: 8px 12px; border-radius: 4px; margin-bottom: 12px; }
    .doc-banner h1 { font-size: 13px; margin: 0 0 2px 0; }
    .id-badge { display: inline-block; background-color: #D4AF37; color: #0A3822; font-weight: bold; padding: 2px 8px; border-radius: 3px; font-size: 10px; }

    .section-hdr { background-color: #E8F5EE; color: #0F5132; font-weight: bold; padding: 5px 8px; border-left: 4px solid #198754; margin: 10px 0 6px 0; font-size: 10.5px; }
    table.info-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
    table.info-table th, table.info-table td { border: 1px solid #D1D5DB; padding: 5px 7px; vertical-align: top; }
    table.info-table th { background-color: #F8F9FA; text-align: left; width: 32%; color: #374151; }

    .sdm-table { width: 100%; border-collapse: collapse; text-align: center; margin-bottom: 8px; }
    .sdm-table th { background-color: #198754; color: #FFFFFF; border: 1px solid #0F5132; padding: 5px; font-size: 9.5px; }
    .sdm-table td { border: 1px solid #D1D5DB; padding: 6px; font-weight: bold; font-size: 11px; }

    .fas-list { margin: 0; padding: 0; list-style: none; }
    .fas-badge { display: inline-block; border: 1px solid #198754; background-color: #F0FDF4; color: #0F5132; padding: 2px 7px; margin: 2px 3px 2px 0; border-radius: 3px; font-size: 9px; }

    .photo-box { text-align: center; margin-bottom: 10px; }
    .photo-box img { max-width: 100%; max-height: 175px; border: 2px solid #D4AF37; border-radius: 4px; }

    .ttd-table { width: 100%; border-collapse: collapse; margin-top: 18px; }
    .ttd-table td { width: 50%; vertical-align: top; }
    .footer-note { margin-top: 16px; border-top: 1px solid #D1D5DB; padding-top: 5px; font-size: 8.5px; color: #6B7280; text-align: center; }
  </style>
</head>
<body>

  <!-- Official Dual-Logo Header (Pemprov Kalteng & DMI Kalteng) -->
  <table class="kop-table">
    <tr>
      <td style="width: 72px; text-align: left;">
        <?php if (!empty($logo_pemprov)): ?>
          <img src="<?= $logo_pemprov ?>" class="kop-logo" alt="Logo Pemprov Kalteng">
        <?php endif; ?>
      </td>
      <td class="kop-center">
        <div class="kop-instansi">PEMERINTAH PROVINSI KALIMANTAN TENGAH &bull; KANWIL KEMENAG KALTENG</div>
        <div class="kop-instansi">DEWAN MASJID INDONESIA (DMI) PROVINSI KALIMANTAN TENGAH</div>
        <div class="kop-title">SISTEM INFORMASI MASJID &amp; MUSHALLA (SIMAS)</div>
        <div class="kop-sub">Jl. Brigjen Katamso No. 3, Kota Palangka Raya, Kalimantan Tengah 73111 &bull; Email: simas@kalteng.kemenag.go.id</div>
      </td>
      <td style="width: 72px; text-align: right;">
        <?php if (!empty($logo_dmi)): ?>
          <img src="<?= $logo_dmi ?>" class="kop-logo" alt="Logo DMI Kalteng">
        <?php endif; ?>
      </td>
    </tr>
  </table>
  <div class="gold-line"></div>

  <!-- Title & Registration Number -->
  <div class="doc-banner">
    <table style="width:100%; border-collapse:collapse;">
      <tr>
        <td>
          <h1>PROFIL RESMI <?= e(strtoupper($item->jenis)) ?>: <?= e(strtoupper($item->nama)) ?></h1>
          <div style="font-size:9.5px; color:#FCE8A6;">Tipologi: <?= e($item->tipologi_nama) ?> &bull; Status Data: <?= e(strtoupper($item->status_verifikasi)) ?></div>
        </td>
        <td style="text-align:right; vertical-align:middle;">
          <div style="font-size:8px; color:#E5E7EB; margin-bottom:2px;">NOMOR ID REGISTRASI SIMAS</div>
          <span class="id-badge"><?= e($item->nomor_id_simas) ?></span>
        </td>
      </tr>
    </table>
  </div>

  <?php if (!empty($foto_base64)): ?>
    <div class="photo-box">
      <img src="<?= $foto_base64 ?>" alt="<?= e($item->nama) ?>">
    </div>
  <?php endif; ?>

  <div class="section-hdr">A. IDENTITAS &amp; LOKASI</div>
  <table class="info-table">
    <tr><th>Nama Rumah Ibadah</th><td><strong><?= e($item->nama) ?></strong></td></tr>
    <tr><th>Nomor ID SIMAS</th><td><strong><?= e($item->nomor_id_simas) ?></strong></td></tr>
    <tr><th>Jenis / Tipologi</th><td><?= e($item->jenis) ?> &mdash; <?= e($item->tipologi_nama) ?></td></tr>
    <tr><th>Tahun Berdiri</th><td><?= e($item->tahun_berdiri ? $item->tahun_berdiri : '-') ?></td></tr>
    <tr><th>Alamat Lengkap</th><td><?= e($item->alamat) ?><?= $item->rt_rw ? ' RT/RW ' . e($item->rt_rw) : '' ?><?= $item->kode_pos ? ', Kode Pos ' . e($item->kode_pos) : '' ?></td></tr>
    <tr><th>Wilayah Administratif</th><td><?= e($item->kelurahan_jenis) ?> <?= e($item->kelurahan_nama) ?>, Kec. <?= e($item->kecamatan_nama) ?>, <?= e($item->kabupaten_nama) ?>, Provinsi Kalimantan Tengah</td></tr>
    <tr><th>Koordinat Geografis</th><td>Latitude: <?= e($item->latitude ? $item->latitude : '-') ?> &nbsp;|&nbsp; Longitude: <?= e($item->longitude ? $item->longitude : '-') ?></td></tr>
  </table>

  <div class="section-hdr">B. DATA FISIK, STATUS TANAH &amp; PENGURUS</div>
  <table class="info-table">
    <tr><th>Luas Tanah / Luas Bangunan</th><td><?= format_angka($item->luas_tanah, 2) ?> m&sup2; / <?= format_angka($item->luas_bangunan, 2) ?> m&sup2;</td></tr>
    <tr><th>Status Tanah &amp; Dokumen</th><td><?= e($item->status_tanah_nama ? $item->status_tanah_nama : '-') ?><?= $item->no_sertifikat_tanah ? ' (No: ' . e($item->no_sertifikat_tanah) . ')' : '' ?></td></tr>
    <tr><th>Daya Tampung Jamaah</th><td><strong><?= format_angka($item->daya_tampung) ?> Orang</strong></td></tr>
    <tr><th>Ketua Takmir / Kontak</th><td><?= e($item->nama_ketua_takmir ? $item->nama_ketua_takmir : '-') ?> &bull; Telp: <?= e($item->no_telp ? $item->no_telp : '-') ?> <?= $item->email ? '&bull; Email: ' . e($item->email) : '' ?></td></tr>
  </table>

  <table class="sdm-table">
    <tr>
      <th>Jumlah Pengurus</th>
      <th>Jumlah Imam</th>
      <th>Jumlah Khatib</th>
      <th>Jumlah Muadzin</th>
      <th>Remaja Masjid</th>
    </tr>
    <tr>
      <td><?= format_angka($item->jumlah_pengurus) ?></td>
      <td><?= format_angka($item->jumlah_imam) ?></td>
      <td><?= format_angka($item->jumlah_khatib) ?></td>
      <td><?= format_angka($item->jumlah_muadzin) ?></td>
      <td><?= format_angka($item->jumlah_remaja_masjid) ?></td>
    </tr>
  </table>

  <div class="section-hdr">C. FASILITAS &amp; SARANA PRASARANA</div>
  <div style="padding: 4px 2px;">
    <?php if (empty($item->fasilitas)): ?>
      <span>Belum ada data fasilitas tercatat.</span>
    <?php else: ?>
      <?php foreach ($item->fasilitas as $fas): ?>
        <span class="fas-badge">&#10003; <?= e($fas->nama) ?></span>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <?php if (!empty($item->sejarah_singkat) || !empty($item->kegiatan_rutin)): ?>
    <div class="section-hdr">D. GAMBARAN SINGKAT &amp; KEGIATAN RUTIN</div>
    <table class="info-table">
      <?php if (!empty($item->sejarah_singkat)): ?>
        <tr><th>Sejarah Singkat</th><td><?= nl2br(e($item->sejarah_singkat)) ?></td></tr>
      <?php endif; ?>
      <?php if (!empty($item->kegiatan_rutin)): ?>
        <tr><th>Kegiatan Rutin</th><td><?= nl2br(e($item->kegiatan_rutin)) ?></td></tr>
      <?php endif; ?>
    </table>
  <?php endif; ?>

  <table class="ttd-table">
    <tr>
      <td style="font-size: 9px; color: #4B5563;">
        <strong>Keterangan Verifikasi:</strong><br>
        Status: <?= e(strtoupper($item->status_verifikasi)) ?><br>
        <?php if (!empty($item->verified_at)): ?>
          Tanggal Verifikasi: <?= e(format_tanggal_indo($item->verified_at, TRUE)) ?><br>
        <?php endif; ?>
        Dokumen ini dicetak secara elektronik melalui Portal SIMAS Kalimantan Tengah.
      </td>
      <td style="text-align: center;">
        Palangka Raya, <?= e(format_tanggal_indo($printed_at)) ?><br>
        <strong>Sekretariat SIMAS Kalimantan Tengah</strong><br>
        Kanwil Kemenag Prov. Kalteng &amp; PW DMI Kalteng
        <br><br><br><br>
        <u><strong>Terverifikasi Secara Elektronik</strong></u>
      </td>
    </tr>
  </table>

  <div class="footer-note">
    SIMAS Kalimantan Tengah &mdash; Pemerintah Provinsi Kalimantan Tengah &bull; Kanwil Kemenag Kalteng &bull; DMI Kalteng &bull; Dicetak <?= e(format_tanggal_indo($printed_at, TRUE)) ?>
  </div>
</body>
</html>
