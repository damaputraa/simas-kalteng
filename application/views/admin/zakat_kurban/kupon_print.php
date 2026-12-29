<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Cetak Kupon Antrean QR — <?= e($kamp->judul) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background: #f1f5f9; font-family: 'Plus Jakarta Sans', Arial, sans-serif; }
  .kupon-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; max-width: 820px; margin: 16px auto; }
  .kupon-card { background: #fff; border: 2px dashed #005f54; border-radius: 12px; padding: 12px 14px; display: flex; align-items: center; justify-content: space-between; gap: 12px; page-break-inside: avoid; }
  .kupon-qr { width: 88px; height: 88px; flex-shrink: 0; padding: 4px; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff; }
  @media print {
    body { background: #fff; }
    .no-print { display: none !important; }
    .kupon-grid { margin: 0; max-width: 100%; }
  }
</style>
</head>
<body>
  <div class="no-print bg-dark text-white py-2 px-4 d-flex justify-content-between align-items-center">
    <div class="small"><strong>Cetak Kupon Antrean QR Code</strong> — <?= e($kamp->judul) ?> (<?= count($distribusi) ?> kupon)</div>
    <div class="d-flex gap-2">
      <button type="button" onclick="window.print()" class="btn btn-warning btn-sm fw-bold">Cetak / Simpan PDF</button>
      <button type="button" onclick="window.close()" class="btn btn-outline-light btn-sm">Tutup</button>
    </div>
  </div>

  <?php if (empty($distribusi)): ?>
    <div class="alert alert-warning m-4 text-center">Belum ada kupon yang digenerate untuk program ini.</div>
  <?php else: ?>
    <div class="kupon-grid">
      <?php foreach ($distribusi as $idx => $p): ?>
        <div class="kupon-card">
          <div class="min-w-0 flex-grow-1">
            <div style="font-size:10px; font-weight:800; color:#005f54; text-transform:uppercase; letter-spacing:0.5px;">
              KUPON PENGAMBILAN • <?= e($kamp->tahun_hijriah) ?>
            </div>
            <div style="font-size:14px; font-weight:800; color:#0f172a; line-height:1.25; margin:2px 0;"><?= e($kamp->masjid_nama) ?></div>
            <div style="font-size:11px; color:#475569; margin-bottom:6px;"><?= e($kamp->judul) ?></div>
            <div style="font-size:12px; font-weight:700; color:#004d44;">#<?= $idx + 1 ?> — <?= e($p->nama_penerima) ?></div>
            <div style="font-size:11px; color:#334155;">Wilayah: <strong><?= e($p->rt_rw) ?></strong> &bull; <?= e($p->jatah_paket) ?></div>
            <div style="font-size:10px; color:#64748b; margin-top:4px; font-family:monospace;">Kode: <strong><?= e($p->kode_kupon) ?></strong></div>
          </div>
          <div class="kupon-qr" data-qr="<?= e($p->kode_kupon . '|' . $kamp->masjid_nama . '|' . $p->rt_rw) ?>"></div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
  <script>
    document.querySelectorAll('.kupon-qr').forEach(function(el) {
      var val = el.getAttribute('data-qr') || 'DMI';
      if (window.QRCode) {
        new QRCode(el, { text: val, width: 78, height: 78, colorDark: '#003d36', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
      }
    });
  </script>
</body>
</html>
