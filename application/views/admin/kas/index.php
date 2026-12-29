<?php
$is_super   = is_prov_admin($current_user->role_slug);
$is_kab     = ($current_user->role_slug === 'admin_kabkota');
$is_monitor = ($is_super || $is_kab);
$can_manage = ($current_user->role_slug === 'admin_masjid');
?>
<div class="adm-page-head">
  <div>
    <?php if ($is_monitor): ?>
      <div class="mb-2">
        <a href="<?= site_url('admin/kas') ?>" class="small fw-semibold text-decoration-none">&larr; <?= $is_kab ? ('Semua Buku Kas Wilayah ' . e($current_user->kabupaten_nama)) : 'Semua Buku Kas Masjid &amp; Mushalla' ?></a>
      </div>
    <?php endif; ?>
    <h1 class="adm-page-title">Buku Kas — <?= e($masjid ? $masjid->nama : 'Masjid Saya') ?></h1>
    <p class="adm-page-sub">
      <?php if ($masjid): ?>
        <span class="badge <?= ($masjid->jenis === 'Masjid') ? 'badge-simas-emerald' : 'badge-simas-gold' ?> me-1"><?= e($masjid->jenis) ?></span>
        <code><?= e($masjid->kode_registrasi) ?></code> &bull; Kec. <?= e($masjid->kecamatan_nama) ?>, <?= e($masjid->kabupaten_nama) ?>
      <?php else: ?>
        <?= e(ui_text('kas_masjid_sub', 'Pencatatan pemasukan & pengeluaran kas masjid yang transparan dan siap ekspor ke Excel')) ?>
      <?php endif; ?>
    </p>
  </div>
  <div class="adm-page-actions align-items-center">
    <?php if ($is_monitor && !empty($masjids)): ?>
      <div class="adm-filter-bar" style="width:230px; max-width:100%;">
        <select class="form-select form-select-sm adm-select-search" data-search-placeholder="Pindah masjid/mushalla..." onchange="if(this.value) location.href='<?= site_url('admin/kas?rumah_ibadah_id=') ?>'+this.value;" aria-label="Pindah ke Buku Kas Masjid Lain">
          <?php foreach ($masjids as $m): ?>
            <option value="<?= (int)$m->id ?>" <?= ((int)$filters['rumah_ibadah_id'] === (int)$m->id) ? 'selected' : '' ?>>[<?= e($m->jenis) ?>] <?= e($m->nama) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php endif; ?>
    <?php if ($masjid): ?>
      <a href="<?= site_url('admin/rumah-ibadah/detail/' . (int)$masjid->id) ?>" class="btn btn-adm-ghost btn-sm" style="height:36px;">
        <i class="fa-solid fa-mosque"></i>Profil
      </a>
    <?php endif; ?>
    <?php if ($masjid && feature_enabled('kas_laporan_jumat', $current_user->role_slug)): ?>
      <button type="button" class="btn btn-adm-cta-bright btn-sm" style="height:36px;" data-bs-toggle="modal" data-bs-target="#modalLaporanJumatKas">
        <i class="fa-solid fa-file-invoice-dollar"></i>Laporan Jumat (PDF / PNG)
      </button>
    <?php endif; ?>
    <?php if (feature_enabled('kas_export_excel', $current_user->role_slug)): ?>
      <a href="<?= site_url('admin/kas/export-excel') . ($filters['rumah_ibadah_id'] ? '?rumah_ibadah_id=' . (int)$filters['rumah_ibadah_id'] : '') ?>" class="btn btn-adm-ghost btn-sm" style="height:36px;">
        <i class="fa-solid fa-file-excel text-success"></i>Export Excel (.xlsx)
      </a>
    <?php endif; ?>
  </div>
</div>

<!-- 3 Kolom Ringkasan Warna Soft dengan Ornamen Vektor -->
<?php
  $r_ki  = $current_user->role_slug;
  $cki_m = card_enabled('card_kas_stat_masuk', $r_ki);
  $cki_k = card_enabled('card_kas_stat_keluar', $r_ki);
  $cki_s = card_enabled('card_kas_stat_saldo', $r_ki);
  $cki_f = $can_manage && card_enabled('card_kas_form', $r_ki);
  $cki_t = card_enabled('card_kas_tabel', $r_ki);
?>
<?php if ($cki_m || $cki_k || $cki_s): ?>
<div class="row g-3 mb-4">
  <?php if ($cki_m): ?>
  <div class="col-md">
    <div class="adm-stat-card adm-stat-soft soft-emerald">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="12 74 36 50 54 64 86 24"/><polyline points="64 24 86 24 86 46"/><line x1="12" y1="88" x2="88" y2="88" stroke-width="4"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Pemasukan</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-arrow-trend-up"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.5rem;"><?= format_rupiah($summary['total_masuk']) ?></div>
      <div class="adm-stat-foot">Akumulasi infak, donasi &amp; penerimaan kas</div>
    </div>
  </div>
  <?php endif; ?>
  <?php if ($cki_k): ?>
  <div class="col-md">
    <div class="adm-stat-card adm-stat-soft soft-rose">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="12 26 36 50 54 36 86 76"/><polyline points="64 76 86 76 86 54"/><line x1="12" y1="88" x2="88" y2="88" stroke-width="4"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Pengeluaran</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-arrow-trend-down"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.5rem;"><?= format_rupiah($summary['total_keluar']) ?></div>
      <div class="adm-stat-foot">Akumulasi operasional, utilitas &amp; kegiatan</div>
    </div>
  </div>
  <?php endif; ?>
  <?php if ($cki_s): ?>
  <div class="col-md">
    <div class="adm-stat-card adm-stat-soft soft-ocean">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><rect x="12" y="28" width="76" height="54" rx="10" opacity="0.55"/><rect x="18" y="18" width="58" height="14" rx="6" opacity="0.35"/><rect x="60" y="46" width="28" height="18" rx="6"/><circle cx="70" cy="55" r="4" fill="#ffffff"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Saldo Kas Tercatat</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-wallet"></i></span>
      </div>
      <div class="adm-stat-value" style="font-size:1.5rem;"><?= format_rupiah($summary['saldo']) ?></div>
      <div class="adm-stat-foot">Total <?= format_angka($summary['total_transaksi']) ?> transaksi tercatat</div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($cki_f || $cki_t): ?>
<div class="row g-4">
  <?php if ($cki_f): ?>
    <div class="<?= $cki_t ? 'col-lg-4' : 'col-12' ?>">
      <div class="adm-card sticky-lg-top" style="top:84px;">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-circle-plus text-success"></i>Catat Transaksi Kas</h2>
        </div>
        <div class="adm-card-body">
          <form action="<?= site_url('admin/kas/simpan') ?>" method="post" enctype="multipart/form-data" class="d-grid gap-3">
            <?= csrf_field() ?>
            <div class="row g-2">
              <div class="col-6">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
              </div>
              <div class="col-6">
                <label class="form-label">Jenis</label>
                <select name="jenis" class="form-select form-select-sm">
                  <option value="pemasukan">Pemasukan (+)</option>
                  <option value="pengeluaran">Pengeluaran (-)</option>
                </select>
              </div>
            </div>
            <div>
              <label class="form-label">Kategori</label>
              <input type="text" name="kategori" list="kasKatList" class="form-control form-control-sm" placeholder="Contoh: Infak Shalat Jumat / Honor Marbot" required>
              <datalist id="kasKatList">
                <?php foreach (array_merge($kat_masuk, $kat_keluar) as $kt): ?><option value="<?= e($kt) ?>"><?php endforeach; ?>
              </datalist>
            </div>
            <div>
              <label class="form-label">Nominal (Rp)</label>
              <input type="number" name="nominal" class="form-control form-control-sm" min="100" step="100" required>
            </div>
            <div>
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" rows="2" class="form-control form-control-sm" placeholder="Uraian singkat transaksi..."></textarea>
            </div>
            <div>
              <label class="form-label">Bukti Nota / Kwitansi (Opsional)</label>
              <input type="file" name="bukti" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf">
            </div>
            <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-floppy-disk"></i>Simpan Transaksi</button>
          </form>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($cki_t): ?>
  <div class="<?= $cki_f ? 'col-lg-8' : 'col-12' ?>">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-receipt text-success"></i>Riwayat Transaksi Kas (<?= count($items) ?>)</h2>
        <?php if (!$can_manage): ?>
          <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle"><i class="fa-solid fa-eye me-1"></i>Mode Lihat Saja (<?= $is_kab ? 'PD DMI Kab/Kota' : 'Admin Prov.' ?>)</span>
        <?php endif; ?>
      </div>
      <div class="adm-card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Ketik kategori, keterangan, atau tanggal..." data-dt-empty="Belum ada catatan transaksi kas pada unit ini.">
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>Kategori &amp; Keterangan</th>
                <th>Jenis</th>
                <th class="text-end">Nominal</th>
                <?php if ($can_manage): ?><th class="text-end" data-no-sort="true">Aksi</th><?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $k): ?>
                <tr>
                  <td class="text-nowrap" data-order="<?= e($k->tanggal) ?>"><?= e(format_tanggal_indo($k->tanggal)) ?></td>
                  <td>
                    <div class="fw-semibold text-dark"><?= e($k->kategori) ?></div>
                    <div class="text-muted" style="font-size:0.76rem;"><?= e($k->keterangan ?: '-') ?></div>
                  </td>
                  <td><?= ($k->jenis === 'pemasukan') ? '<span class="badge bg-success-subtle text-success">Masuk</span>' : '<span class="badge bg-danger-subtle text-danger">Keluar</span>' ?></td>
                  <td class="text-end text-nowrap tabular-nums fw-bold <?= ($k->jenis === 'pemasukan') ? 'text-success' : 'text-danger' ?>" data-order="<?= (float)$k->nominal ?>"><?= format_rupiah($k->nominal) ?></td>
                  <?php if ($can_manage): ?>
                    <td class="text-end">
                      <form action="<?= site_url('admin/kas/hapus/' . (int)$k->id) ?>" method="post" class="d-inline" data-confirm="Hapus transaksi kas ini?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                      </form>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($masjid && feature_enabled('kas_laporan_jumat', $current_user->role_slug)):
  $lj_sampai = date('Y-m-d');
  $lj_dari   = date('Y-m-d', strtotime('-6 days'));
  $lj_recent = array_slice($items, 0, 8);
?>
<!-- Modal Generator Laporan Keuangan Jumat Otomatis (PDF Siap Cetak Mading + PNG Siap Kirim WA) -->
<div class="modal fade" id="modalLaporanJumatKas" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header text-white" style="background:linear-gradient(135deg,#004d44,#00695c);">
        <div>
          <h5 class="modal-title h6 fw-bold mb-0"><i class="fa-solid fa-file-invoice-dollar text-warning me-2"></i>Generator Laporan Keuangan Jumat Otomatis</h5>
          <div class="small opacity-85" style="font-size:0.76rem;">Siap cetak PDF untuk mading masjid atau unduh gambar PNG siap kirim ke grup WhatsApp jamaah</div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4 small">
        <div class="row g-3 align-items-end mb-3 pb-3 border-bottom">
          <div class="col-sm-4">
            <label class="form-label fw-semibold mb-1">Dari Tanggal</label>
            <input type="date" id="ljDari" class="form-control form-control-sm" value="<?= e($lj_dari) ?>">
          </div>
          <div class="col-sm-4">
            <label class="form-label fw-semibold mb-1">Sampai Tanggal</label>
            <input type="date" id="ljSampai" class="form-control form-control-sm" value="<?= e($lj_sampai) ?>">
          </div>
          <div class="col-sm-4 d-flex gap-2">
            <a id="btnLjPdf" href="<?= site_url('admin/kas/laporan-jumat-pdf?rumah_ibadah_id=' . (int)$masjid->id . '&dari=' . $lj_dari . '&sampai=' . $lj_sampai) ?>" target="_blank" class="btn btn-danger btn-sm flex-fill">
              <i class="fa-solid fa-file-pdf me-1"></i>Cetak PDF Mading
            </a>
          </div>
        </div>

        <div class="text-center mb-3">
          <div class="fw-bold text-dark mb-2"><i class="fa-regular fa-image text-success me-1"></i>Pratinjau Gambar Laporan Kas (Siap Kirim WA / Mading)</div>
          <canvas id="canvasKasJumat" width="1080" height="1350" style="width:100%; max-width:380px; border-radius:14px; border:1px solid #e2e8f0; box-shadow:0 12px 30px -12px rgba(0,61,54,0.28);"></canvas>
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-2">
          <button type="button" id="btnUnduhKasPng" class="btn btn-adm-primary btn-sm px-4 py-2">
            <i class="fa-solid fa-download me-1"></i>Unduh Gambar PNG (HD 1080×1350)
          </button>
          <a id="btnShareKasWa" href="#" target="_blank" rel="noopener" class="btn btn-success btn-sm px-4 py-2">
            <i class="fa-brands fa-whatsapp me-1"></i>Kirim Ringkasan ke WhatsApp
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
$kas_canvas_data = array(
    'masjid_id'   => (int)$masjid->id,
    'nama'        => $masjid->nama,
    'wilayah'     => trim(($masjid->kecamatan_nama ? 'Kec. ' . $masjid->kecamatan_nama . ', ' : '') . $masjid->kabupaten_nama),
    'masuk'       => (float)$summary['total_masuk'],
    'keluar'      => (float)$summary['total_keluar'],
    'saldo'       => (float)$summary['saldo'],
    'logo_url'    => logo_dmi_url(),
    'pdf_base'    => site_url('admin/kas/laporan-jumat-pdf'),
    'recent'      => array_map(function($r) {
        return array('tgl' => format_tanggal_indo($r->tanggal), 'kat' => $r->kategori, 'jenis' => $r->jenis, 'nom' => (float)$r->nominal);
    }, $lj_recent)
);
$page_script = '<script>
(function(){
  var kd = ' . json_encode($kas_canvas_data) . ';
  function fmtRp(n){ return "Rp " + Math.round(Number(n)||0).toLocaleString("id-ID"); }
  function updatePdfHref(){
    var d = $("#ljDari").val() || "", s = $("#ljSampai").val() || "";
    $("#btnLjPdf").attr("href", kd.pdf_base + "?rumah_ibadah_id=" + kd.masjid_id + "&dari=" + encodeURIComponent(d) + "&sampai=" + encodeURIComponent(s));
  }
  function drawKasCanvas(){
    var c = document.getElementById("canvasKasJumat");
    if (!c) return;
    var ctx = c.getContext("2d");
    var W = 1080, H = 1350;
    // Background gradient
    var g = ctx.createLinearGradient(0, 0, W, H);
    g.addColorStop(0, "#003d36"); g.addColorStop(0.45, "#005f54"); g.addColorStop(1, "#002621");
    ctx.fillStyle = g; ctx.fillRect(0, 0, W, H);
    // Decorative subtle circles
    ctx.fillStyle = "rgba(255,224,130,0.08)";
    ctx.beginPath(); ctx.arc(960, 140, 220, 0, Math.PI*2); ctx.fill();
    ctx.beginPath(); ctx.arc(100, 1240, 240, 0, Math.PI*2); ctx.fill();
    // Top gold line
    ctx.fillStyle = "#e8a820"; ctx.fillRect(0, 0, W, 14);
    // Header text
    ctx.textAlign = "center";
    ctx.fillStyle = "#ffe082"; ctx.font = "bold 28px Arial, sans-serif";
    ctx.fillText("LAPORAN KEUANGAN KAS JUMAT", W/2, 96);
    ctx.fillStyle = "#ffffff"; ctx.font = "bold 44px Arial, sans-serif";
    ctx.fillText(kd.nama.slice(0, 34), W/2, 158);
    ctx.fillStyle = "#b2dfdb"; ctx.font = "24px Arial, sans-serif";
    ctx.fillText(kd.wilayah + " • " + ($("#ljDari").val() || "") + " s/d " + ($("#ljSampai").val() || ""), W/2, 202);
    // White card body
    ctx.fillStyle = "#ffffff";
    ctx.beginPath(); ctx.roundRect(54, 240, W-108, 990, 32); ctx.fill();
    // 3 KPI boxes inside card
    function kpiBox(x, y, w, h, bg, bd, lbl, val, col){
      ctx.fillStyle = bg; ctx.strokeStyle = bd; ctx.lineWidth = 3;
      ctx.beginPath(); ctx.roundRect(x, y, w, h, 20); ctx.fill(); ctx.stroke();
      ctx.textAlign = "left";
      ctx.fillStyle = "#475569"; ctx.font = "bold 22px Arial, sans-serif"; ctx.fillText(lbl, x+24, y+44);
      ctx.fillStyle = col; ctx.font = "bold 36px Arial, sans-serif"; ctx.fillText(val, x+24, y+98);
    }
    kpiBox(92, 276, 434, 130, "#ecfdf5", "#a7f3d0", "TOTAL PEMASUKAN", fmtRp(kd.masuk), "#047857");
    kpiBox(554, 276, 434, 130, "#fef2f2", "#fecaca", "TOTAL PENGELUARAN", fmtRp(kd.keluar), "#b91c1c");
    kpiBox(92, 428, 896, 134, "#f0f9ff", "#7dd3fc", "SALDO KAS TERCATAT SAAT INI", fmtRp(kd.saldo), "#0369a1");
    // Recent transactions table
    ctx.textAlign = "left";
    ctx.fillStyle = "#004d44"; ctx.font = "bold 26px Arial, sans-serif";
    ctx.fillText("Transaksi Terbaru", 96, 616);
    ctx.strokeStyle = "#e2e8f0"; ctx.lineWidth = 2;
    ctx.beginPath(); ctx.moveTo(92, 634); ctx.lineTo(988, 634); ctx.stroke();
    var y = 682;
    if (!kd.recent || !kd.recent.length) {
      ctx.fillStyle = "#64748b"; ctx.font = "24px Arial, sans-serif";
      ctx.fillText("Belum ada rincian transaksi tercatat.", 96, y);
    } else {
      for (var i = 0; i < Math.min(kd.recent.length, 7); i++) {
        var r = kd.recent[i];
        ctx.textAlign = "left";
        ctx.fillStyle = "#0f172a"; ctx.font = "bold 24px Arial, sans-serif";
        ctx.fillText((r.kat || "-").slice(0, 34), 96, y);
        ctx.fillStyle = "#64748b"; ctx.font = "20px Arial, sans-serif";
        ctx.fillText(r.tgl, 96, y + 26);
        ctx.textAlign = "right";
        ctx.fillStyle = (r.jenis === "pemasukan") ? "#047857" : "#b91c1c";
        ctx.font = "bold 25px Arial, sans-serif";
        ctx.fillText(((r.jenis === "pemasukan") ? "+ " : "- ") + fmtRp(r.nom), 984, y + 10);
        ctx.strokeStyle = "#f1f5f9"; ctx.beginPath(); ctx.moveTo(92, y + 40); ctx.lineTo(988, y + 40); ctx.stroke();
        y += 74;
      }
    }
    // Footer stamp
    ctx.textAlign = "center";
    ctx.fillStyle = "#ffe082"; ctx.font = "bold 24px Arial, sans-serif";
    ctx.fillText("PW DMI PROVINSI KALIMANTAN TENGAH • TRANSPARANSI KAS MASJID", W/2, 1292);
    // WA text link
    var waMsg = "Assalamu\'alaikum Warahmatullahi Wabarakatuh.\\n*LAPORAN KAS JUMAT — " + kd.nama + "*\\n"
      + "Pemasukan: " + fmtRp(kd.masuk) + "\\nPengeluaran: " + fmtRp(kd.keluar) + "\\n*Saldo Akhir: " + fmtRp(kd.saldo) + "*\\n"
      + "Jazakumullahu khairan katsiran atas infak & sedekah jamaah.";
    $("#btnShareKasWa").attr("href", "https://wa.me/?text=" + encodeURIComponent(waMsg));
  }
  $("#modalLaporanJumatKas").on("shown.bs.modal", function(){ updatePdfHref(); drawKasCanvas(); });
  $("#ljDari, #ljSampai").on("change", function(){ updatePdfHref(); drawKasCanvas(); });
  $("#btnUnduhKasPng").on("click", function(){
    var c = document.getElementById("canvasKasJumat");
    if (!c) return;
    var a = document.createElement("a");
    a.download = "Laporan-Kas-Jumat-" + kd.nama.replace(/[^a-z0-9]+/gi, "-") + ".png";
    a.href = c.toDataURL("image/png");
    a.click();
  });
})();
</script>';
$this->load->vars(array('page_script' => $page_script));
endif; ?>
