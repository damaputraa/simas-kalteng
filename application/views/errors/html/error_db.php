<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gangguan Layanan Database | SIMAS Kalimantan Tengah</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; background: #f4f8f7; color: #1a2e2a; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
    .card { max-width: 520px; width: 100%; background: #fff; border: 1px solid #dce7e4; border-top: 4px solid #dc2626; border-radius: 16px; padding: 36px 32px; text-align: center; box-shadow: 0 16px 36px -14px rgba(0, 61, 54, 0.16); }
    h1 { margin: 0 0 12px; font-size: 20px; color: #0f172a; }
    .msg { margin: 0 0 22px; font-size: 14px; color: #475569; line-height: 1.65; text-align: left; }
    .btn { display: inline-block; background: #005f54; color: #fff; text-decoration: none; font-weight: 600; font-size: 14px; padding: 10px 22px; border-radius: 9px; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Gangguan Sementara Koneksi Basis Data</h1>
    <div class="msg">
      <?php if (defined('ENVIRONMENT') && ENVIRONMENT !== 'production'): ?>
        <?php echo $message; ?>
      <?php else: ?>
        Mohon maaf, sistem sedang mengalami gangguan koneksi ke basis data. Silakan coba beberapa saat lagi atau hubungi administrator SIMAS Kalimantan Tengah.
      <?php endif; ?>
    </div>
    <a class="btn" href="/">Muat Ulang</a>
  </div>
</body>
</html>
