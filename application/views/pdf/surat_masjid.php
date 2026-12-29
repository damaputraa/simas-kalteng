<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
  @page { margin: 20mm 18mm; }
  body { font-family: DejaVu Serif, Times New Roman, serif; font-size: 12px; color: #111827; line-height: 1.65; }
  .kop { border-bottom: 3px double #004d44; padding-bottom: 10px; margin-bottom: 18px; }
  .kop table { width: 100%; border-collapse: collapse; }
  .kop-org { font-size: 11px; font-weight: bold; color: #004d44; letter-spacing: 1px; text-transform: uppercase; }
  .kop-name { font-size: 17px; font-weight: bold; color: #003630; text-transform: uppercase; margin: 2px 0; }
  .kop-addr { font-size: 10px; color: #374151; }
  .meta-tbl { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 11.5px; }
  .meta-tbl td { padding: 2px 4px; vertical-align: top; }
  .sk-title { text-align: center; margin: 10px 0 16px; }
  .sk-title h2 { margin: 0; font-size: 14px; text-decoration: underline; text-transform: uppercase; }
  .detail-box { margin: 10px 0 14px 28px; }
  .detail-box table { border-collapse: collapse; }
  .detail-box td { padding: 2px 6px; vertical-align: top; }
  .ttd-tbl { width: 100%; margin-top: 34px; border-collapse: collapse; }
  .ttd-tbl td { width: 50%; text-align: center; vertical-align: top; }
</style>
</head>
<body>
  <div class="kop">
    <table>
      <tr>
        <td style="width:68px; vertical-align:middle;">
          <?php if (!empty($logo_dmi)): ?>
            <img src="<?= $logo_dmi ?>" style="width:58px;height:58px;" alt="Logo DMI">
          <?php endif; ?>
        </td>
        <td style="text-align:center; vertical-align:middle;">
          <div class="kop-org">PENGURUS TAKMIR / DEWAN KEMAKMURAN <?= strtoupper(e($surat->masjid_jenis ?: 'MASJID')) ?></div>
          <div class="kop-name"><?= e($surat->masjid_nama) ?></div>
          <div class="kop-addr">
            <?= e($surat->masjid_alamat) ?><?= $surat->kelurahan_nama ? (', Kel. ' . e($surat->kelurahan_nama)) : '' ?><?= $surat->kecamatan_nama ? (', Kec. ' . e($surat->kecamatan_nama)) : '' ?>, <?= e($surat->kabupaten_nama) ?>, Kalimantan Tengah
            <?php if ($surat->masjid_telp || $surat->masjid_email): ?>
              <br><?= $surat->masjid_telp ? ('Telp/WA: ' . e($surat->masjid_telp)) : '' ?><?= ($surat->masjid_telp && $surat->masjid_email) ? ' | ' : '' ?><?= $surat->masjid_email ? ('Email: ' . e($surat->masjid_email)) : '' ?>
            <?php endif; ?>
          </div>
        </td>
        <td style="width:68px;"></td>
      </tr>
    </table>
  </div>

  <?php if (in_array($surat->jenis_surat, array('sk_kepengurusan', 'keterangan_marbot'), TRUE)): ?>
    <div class="sk-title">
      <h2><?= ($surat->jenis_surat === 'sk_kepengurusan') ? 'SURAT KEPUTUSAN PENGURUS TAKMIR' : 'SURAT KETERANGAN RESMI' ?></h2>
      <div>Nomor: <strong><?= e($surat->nomor_surat) ?></strong></div>
      <div style="margin-top:4px; font-weight:bold;">TENTANG: <?= strtoupper(e($surat->perihal)) ?></div>
    </div>

    <p style="text-align:justify;"><em>Bismillahirrahmanirrahim.</em><br>
    Yang bertanda tangan di bawah ini, Pengurus Takmir <strong><?= e($surat->masjid_nama) ?></strong> (<?= e($surat->kabupaten_nama) ?>), dengan ini <?= ($surat->jenis_surat === 'sk_kepengurusan') ? 'memutuskan dan menetapkan' : 'menerangkan dengan sesungguhnya bahwa' ?>:</p>

    <div class="detail-box">
      <table>
        <?php if (!empty($isi['nama_personel'])): ?><tr><td style="width:140px;">Nama Lengkap</td><td>: <strong><?= e($isi['nama_personel']) ?></strong></td></tr><?php endif; ?>
        <?php if (!empty($isi['jabatan_peran'])): ?><tr><td>Jabatan / Peran</td><td>: <strong><?= e($isi['jabatan_peran']) ?></strong></td></tr><?php endif; ?>
        <?php if (!empty($isi['masa_bakti'])): ?><tr><td>Masa Bakti / Periode</td><td>: <?= e($isi['masa_bakti']) ?></td></tr><?php endif; ?>
        <tr><td>Unit Rumah Ibadah</td><td>: <?= e($surat->masjid_nama) ?> (<?= e($surat->kabupaten_nama) ?>)</td></tr>
      </table>
    </div>

    <?php if (!empty($isi['isi_paragraf'])): ?>
      <p style="text-align:justify;"><?= nl2br(e($isi['isi_paragraf'])) ?></p>
    <?php else: ?>
      <p style="text-align:justify;">Adalah benar aktif menjalankan amanah pengabdian pada <?= e($surat->masjid_nama) ?> sesuai ketentuan organisasi Dewan Masjid Indonesia (DMI). Demikian surat ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
    <?php endif; ?>

  <?php else: ?>
    <table class="meta-tbl">
      <tr>
        <td style="width:70px;">Nomor</td><td style="width:12px;">:</td><td><?= e($surat->nomor_surat) ?></td>
        <td style="text-align:right;"><?= e($surat->kabupaten_nama) ?>, <?= e(format_tanggal_indo($surat->tanggal_surat)) ?></td>
      </tr>
      <tr><td>Lampiran</td><td>:</td><td colspan="2"><?= ($surat->jenis_surat === 'proposal_bantuan') ? '1 (Satu) Berkas Proposal' : '-' ?></td></tr>
      <tr><td>Perihal</td><td>:</td><td colspan="2"><strong><?= e($surat->perihal) ?></strong></td></tr>
    </table>

    <div style="margin-bottom:14px;">
      Kepada Yth.<br>
      <strong><?= e($surat->kepada ?: 'Bapak / Ibu / Saudara/i Jamaah') ?></strong><br>
      Di Tempat
    </div>

    <p><em>Assalamu'alaikum Warahmatullahi Wabarakatuh.</em></p>
    <p style="text-align:justify;">
      Puji syukur ke hadirat Allah SWT, shalawat dan salam semoga senantiasa tercurah kepada junjungan kita Nabi Muhammad SAW.
      <?php if ($surat->jenis_surat === 'undangan_rapat'): ?>
        Sehubungan dengan agenda kegiatan <strong><?= e($surat->perihal) ?></strong>, kami Pengurus Takmir <strong><?= e($surat->masjid_nama) ?></strong> mengharapkan kehadiran Bapak/Ibu pada:
      <?php elseif ($surat->jenis_surat === 'proposal_bantuan'): ?>
        Bersama ini kami Pengurus Takmir <strong><?= e($surat->masjid_nama) ?></strong> mengajukan permohonan bantuan/dukungan untuk <strong><?= e($surat->perihal) ?></strong><?= !empty($isi['nominal_ajuan']) ? (' dengan estimasi kebutuhan anggaran sebesar <strong>' . e($isi['nominal_ajuan']) . '</strong>') : '' ?>.
      <?php else: ?>
        Sehubungan dengan hal tersebut pada perihal surat di atas, bersama ini kami Pengurus Takmir <strong><?= e($surat->masjid_nama) ?></strong> menyampaikan:
      <?php endif; ?>
    </p>

    <?php if ($surat->jenis_surat === 'undangan_rapat' && (!empty($isi['hari_tanggal']) || !empty($isi['waktu_acara']) || !empty($isi['tempat_acara']))): ?>
      <div class="detail-box">
        <table>
          <?php if (!empty($isi['hari_tanggal'])): ?><tr><td style="width:110px;">Hari / Tanggal</td><td>: <strong><?= e($isi['hari_tanggal']) ?></strong></td></tr><?php endif; ?>
          <?php if (!empty($isi['waktu_acara'])): ?><tr><td>Waktu</td><td>: <?= e($isi['waktu_acara']) ?></td></tr><?php endif; ?>
          <?php if (!empty($isi['tempat_acara'])): ?><tr><td>Tempat</td><td>: <?= e($isi['tempat_acara']) ?></td></tr><?php endif; ?>
        </table>
      </div>
    <?php endif; ?>

    <?php if (!empty($isi['isi_paragraf'])): ?>
      <p style="text-align:justify;"><?= nl2br(e($isi['isi_paragraf'])) ?></p>
    <?php endif; ?>

    <p style="text-align:justify;">Demikian surat ini kami sampaikan. Atas perhatian, kehadiran, dan dukungan Bapak/Ibu kami ucapkan <em>jazakumullahu khairan katsiran</em>.</p>
    <p><em>Wassalamu'alaikum Warahmatullahi Wabarakatuh.</em></p>
  <?php endif; ?>

  <table class="ttd-tbl">
    <tr>
      <td>
        <?php if (!empty($surat->sekretaris_nama)): ?>
          Sekretaris Takmir,<br>
          <div style="height:56px;"></div>
          <u><strong><?= e($surat->sekretaris_nama) ?></strong></u>
        <?php endif; ?>
      </td>
      <td>
        Ditetapkan di <?= e($surat->kabupaten_nama) ?><br>
        Pada tanggal <?= e(format_tanggal_indo($surat->tanggal_surat)) ?><br>
        <strong><?= e($surat->penandatangan_jabatan ?: 'Ketua Takmir') ?></strong>
        <div style="height:52px;"></div>
        <u><strong><?= e($surat->penandatangan_nama ?: '______________________') ?></strong></u>
      </td>
    </tr>
  </table>
</body>
</html>
