<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Profil Resmi PW DMI Prov Kalteng - <?= e($item->nama) ?></title>
  <style>
    @page { margin: 15mm 14mm 15mm 14mm; }
    body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 9.8px; color: #1F2937; line-height: 1.42; }
    .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px solid #004D44; padding-bottom: 6px; margin-bottom: 12px; }
    .kop-table td { vertical-align: middle; padding-bottom: 8px; }
    .kop-logo { width: 62px; height: 62px; }
    .kop-center { text-align: center; padding: 0 8px; }
    .kop-instansi { font-size: 10px; font-weight: bold; color: #004D44; letter-spacing: 0.4px; }
    .kop-title { font-size: 13.5px; font-weight: bold; color: #004D44; margin: 2px 0; }
    .kop-sub { font-size: 8.6px; color: #4B5563; }
    .gold-line { height: 2px; background-color: #D4AF37; margin-top: -10px; margin-bottom: 14px; }

    .doc-banner { background-color: #004D44; color: #FFFFFF; padding: 8px 12px; border-radius: 4px; margin-bottom: 11px; }
    .doc-banner h1 { font-size: 12.5px; margin: 0 0 2px 0; }
    .id-badge { display: inline-block; background-color: #E8A820; color: #002621; font-weight: bold; padding: 2px 8px; border-radius: 3px; font-size: 9.8px; }

    .section-hdr { background-color: #E6F4F1; color: #004D44; font-weight: bold; padding: 5px 8px; border-left: 4px solid #00897B; margin: 10px 0 6px 0; font-size: 10px; }
    table.info-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
    table.info-table th, table.info-table td { border: 1px solid #D1D5DB; padding: 4px 7px; vertical-align: top; }
    table.info-table th { background-color: #F8F9FA; text-align: left; width: 32%; color: #374151; }

    .sdm-table { width: 100%; border-collapse: collapse; text-align: center; margin-bottom: 8px; }
    .sdm-table th { background-color: #00695C; color: #FFFFFF; border: 1px solid #004D44; padding: 4px; font-size: 9px; }
    .sdm-table td { border: 1px solid #D1D5DB; padding: 5px; font-weight: bold; font-size: 10.5px; }

    .sdm-list-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; font-size: 8.8px; }
    .sdm-list-table th { background-color: #F1F5F9; border: 1px solid #D1D5DB; padding: 4px 6px; text-align: left; }
    .sdm-list-table td { border: 1px solid #D1D5DB; padding: 4px 6px; }

    .fas-badge { display: inline-block; border: 1px solid #00897B; background-color: #F0FAF9; color: #004D44; padding: 2px 7px; margin: 2px 3px 2px 0; border-radius: 3px; font-size: 8.8px; }
    .photo-box { text-align: center; margin-bottom: 10px; }
    .photo-box img { max-width: 100%; max-height: 165px; border: 2px solid #E8A820; border-radius: 4px; }
    .ttd-table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    .ttd-table td { width: 50%; vertical-align: top; }
    .footer-note { margin-top: 14px; border-top: 1px solid #D1D5DB; padding-top: 5px; font-size: 8.2px; color: #6B7280; text-align: center; }
  </style>
</head>
<body>
  <table class="kop-table">
    <tr>
      <td style="width: 72px; text-align: left;">
        <?php if (!empty($logo_dmi)): ?><img src="<?= $logo_dmi ?>" class="kop-logo" alt="Logo PW DMI Prov Kalteng"><?php endif; ?>
      </td>
      <td class="kop-center">
        <div class="kop-instansi">PIMPINAN WILAYAH DEWAN MASJID INDONESIA</div>
        <div class="kop-title">PW DMI PROVINSI KALIMANTAN TENGAH</div>
        <div class="kop-sub">Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya, Kalimantan Tengah 73111</div>
        <div class="kop-sub">Telp: 0536 123456 &bull; Email: kalteng@dmikalteng.com</div>
      </td>
      <td style="width: 72px;"></td>
    </tr>
  </table>
  <div class="gold-line"></div>

  <div class="doc-banner">
    <table style="width:100%; border-collapse:collapse;">
      <tr>
        <td>
          <h1>PROFIL RESMI <?= e(strtoupper($item->jenis)) ?>: <?= e(strtoupper($item->nama)) ?></h1>
          <div style="font-size:9px; color:#FCE8A6;">Tipologi: <?= e($item->tipologi_nama) ?> &bull; Kondisi Fisik: <?= e($item->kondisi_fisik) ?> &bull; Status: <?= e(strtoupper($item->status_verifikasi)) ?></div>
        </td>
        <td style="text-align:right; vertical-align:middle;">
          <div style="font-size:7.8px; color:#E5E7EB; margin-bottom:2px;">KODE REGISTRASI DMI</div>
          <span class="id-badge"><?= e($item->kode_registrasi) ?></span>
        </td>
      </tr>
    </table>
  </div>

  <?php if (!empty($foto_base64)): ?>
    <div class="photo-box"><img src="<?= $foto_base64 ?>" alt="<?= e($item->nama) ?>"></div>
  <?php endif; ?>

  <div class="section-hdr">A. IDENTITAS &amp; LOKASI</div>
  <table class="info-table">
    <tr><th>Nama Rumah Ibadah</th><td><strong><?= e($item->nama) ?></strong></td></tr>
    <tr><th>Kode Registrasi</th><td><strong><?= e($item->kode_registrasi) ?></strong></td></tr>
    <tr><th>Jenis / Tipologi</th><td><?= e($item->jenis) ?> &mdash; <?= e($item->tipologi_nama) ?></td></tr>
    <tr><th>Tahun Berdiri / Kondisi</th><td><?= e($item->tahun_berdiri ?: '-') ?> &bull; Kondisi Fisik: <strong><?= e($item->kondisi_fisik) ?></strong></td></tr>
    <tr><th>Alamat Lengkap</th><td><?= e($item->alamat) ?><?= $item->rt_rw ? ' RT/RW ' . e($item->rt_rw) : '' ?><?= $item->kode_pos ? ', Kode Pos ' . e($item->kode_pos) : '' ?></td></tr>
    <tr><th>Akses Sungai / DAS</th><td><?= e($item->akses_sungai_das ?: '-') ?></td></tr>
    <tr><th>Wilayah Administratif</th><td><?= e($item->kelurahan_jenis) ?> <?= e($item->kelurahan_nama) ?>, Kec. <?= e($item->kecamatan_nama) ?>, <?= e($item->kabupaten_nama) ?>, Kalimantan Tengah</td></tr>
    <tr><th>Koordinat GPS</th><td>Latitude: <?= e($item->latitude ?: '-') ?> &nbsp;|&nbsp; Longitude: <?= e($item->longitude ?: '-') ?></td></tr>
  </table>

  <div class="section-hdr">B. DATA FISIK, STATUS TANAH &amp; RINGKASAN SDM</div>
  <table class="info-table">
    <tr><th>Luas Tanah / Bangunan</th><td><?= format_angka($item->luas_tanah, 2) ?> m&sup2; / <?= format_angka($item->luas_bangunan, 2) ?> m&sup2;</td></tr>
    <tr><th>Status Tanah</th><td><?= e($item->status_tanah_nama ?: '-') ?></td></tr>
    <tr><th>Daya Tampung Jamaah</th><td><strong><?= format_angka($item->daya_tampung) ?> Orang</strong></td></tr>
    <tr><th>Ketua Takmir / Kontak</th><td><?= e($item->nama_ketua_takmir ?: '-') ?> &bull; Telp: <?= e($item->no_telp ?: '-') ?><?= $item->email ? ' &bull; ' . e($item->email) : '' ?></td></tr>
  </table>

  <table class="sdm-table">
    <tr><th>Pengurus</th><th>Imam</th><th>Khatib</th><th>Muadzin</th><th>Marbot / Kaum</th><th>Remaja</th></tr>
    <tr>
      <td><?= format_angka($item->jumlah_pengurus) ?></td>
      <td><?= format_angka($item->jumlah_imam) ?></td>
      <td><?= format_angka($item->jumlah_khatib) ?></td>
      <td><?= format_angka($item->jumlah_muadzin) ?></td>
      <td><?= format_angka($item->jumlah_marbot) ?></td>
      <td><?= format_angka($item->jumlah_remaja_masjid) ?></td>
    </tr>
  </table>

  <?php if (!empty($sdm_list)): ?>
    <div class="section-hdr">C. DAFTAR SDM &amp; PENGURUS / KAUM / MARBOT TERDATA</div>
    <table class="sdm-list-table">
      <thead><tr><th style="width:24px;">No</th><th>Nama Lengkap</th><th>Jabatan</th><th>Pendidikan / Sertifikasi</th><th>Masa Bakti</th></tr></thead>
      <tbody>
        <?php foreach ($sdm_list as $idx => $s): ?>
          <tr>
            <td><?= $idx + 1 ?></td>
            <td><strong><?= e($s->nama_lengkap) ?></strong></td>
            <td><?= e($s->jabatan) ?></td>
            <td><?= e($s->pendidikan ?: '-') ?><?= $s->sertifikasi ? ' &bull; ' . e($s->sertifikasi) : '' ?></td>
            <td><?= e($s->masa_bakti ?: '-') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <div class="section-hdr">D. FASILITAS &amp; SARANA PRASARANA</div>
  <div style="padding: 3px 2px;">
    <?php if (empty($item->fasilitas)): ?>
      <span>Belum ada data fasilitas tercatat.</span>
    <?php else: ?>
      <?php foreach ($item->fasilitas as $fas): ?>
        <span class="fas-badge">&#10003; <?= e($fas->nama) ?></span>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <?php if (!empty($item->sejarah_singkat) || !empty($item->kegiatan_rutin)): ?>
    <div class="section-hdr">E. GAMBARAN SINGKAT &amp; KEGIATAN RUTIN</div>
    <table class="info-table">
      <?php if (!empty($item->sejarah_singkat)): ?><tr><th>Sejarah Singkat</th><td><?= nl2br(e($item->sejarah_singkat)) ?></td></tr><?php endif; ?>
      <?php if (!empty($item->kegiatan_rutin)): ?><tr><th>Kegiatan Rutin</th><td><?= nl2br(e($item->kegiatan_rutin)) ?></td></tr><?php endif; ?>
    </table>
  <?php endif; ?>

  <table class="ttd-table">
    <tr>
      <td style="font-size: 8.6px; color: #4B5563;">
        <strong>Keterangan Verifikasi:</strong><br>
        Status: <?= e(strtoupper($item->status_verifikasi)) ?><br>
        <?php if (!empty($item->verified_at)): ?>Tanggal Verifikasi: <?= e(format_tanggal_indo($item->verified_at, TRUE)) ?><br><?php endif; ?>
        Dokumen ini dicetak secara elektronik melalui Portal Resmi PW DMI Prov Kalteng.
      </td>
      <td style="text-align: center;">
        Palangka Raya, <?= e(format_tanggal_indo($printed_at)) ?><br>
        <strong>Sekretariat PW DMI Prov Kalteng</strong><br>
        Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng)
        <br><br><br>
        <u><strong>Terverifikasi Secara Elektronik</strong></u>
      </td>
    </tr>
  </table>

  <div class="footer-note">
    PW DMI Prov Kalteng &bull; Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya &bull; 0536 123456 &bull; kalteng@dmikalteng.com &bull; Dicetak <?= e(format_tanggal_indo($printed_at, TRUE)) ?>
  </div>
</body>
</html>
