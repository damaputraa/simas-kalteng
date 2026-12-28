<?php
$is_kab_kas = ($current_user->role_slug === 'admin_kabkota');
$unit_label = ($jenis_filter === 'Masjid')
    ? 'Unit Masjid'
    : (($jenis_filter === 'Mushalla') ? 'Unit Mushalla' : 'Unit Masjid & Mushalla');
$scope_foot = ($jenis_filter === 'Masjid')
    ? ($is_kab_kas ? ('Khusus buku kas Masjid ' . $current_user->kabupaten_nama) : 'Khusus seluruh buku kas Masjid')
    : (($jenis_filter === 'Mushalla')
        ? ($is_kab_kas ? ('Khusus buku kas Mushalla ' . $current_user->kabupaten_nama) : 'Khusus seluruh buku kas Mushalla')
        : ($is_kab_kas ? ('Akumulasi Masjid & Mushalla ' . $current_user->kabupaten_nama) : 'Akumulasi seluruh Masjid & Mushalla'));
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">
      <?= $is_kab_kas ? ('Kas Keuangan Wilayah — ' . e($current_user->kabupaten_nama)) : e(ui_text('kas_title', 'Kas Keuangan per Masjid & Mushalla')) ?>
    </h1>
    <p class="adm-page-sub">
      <?php if ($is_kab_kas): ?>
        Pantau rekap dan buku kas Masjid &amp; Mushalla khusus di wilayah <strong><?= e($current_user->kabupaten_nama) ?></strong> (mode lihat saja). Klik <strong>Lihat Buku Kas</strong> pada unit terkait untuk rincian transaksi.
      <?php else: ?>
        <?= e(ui_text('kas_sub', 'Pilih tab filter di bawah untuk melihat totalan kas semua unit, khusus Masjid, atau khusus Mushalla secara otomatis, lalu klik Lihat Buku Kas pada unit terkait.')) ?>
      <?php endif; ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <?php if (feature_enabled('kas_export_excel', $current_user->role_slug)): ?>
      <a href="<?= site_url('admin/kas/export-excel') ?>" class="btn btn-adm-ghost btn-sm">
        <i class="fa-solid fa-file-excel text-success"></i>Export Rekap Semua (.xlsx)
      </a>
    <?php endif; ?>
  </div>
</div>

<!-- 4 Soft-Color KPI Cards dengan Ornamen Vektor SVG -->
<?php
  $r_kas = $current_user->role_slug;
  $ck_u  = card_enabled('card_kas_stat_unit', $r_kas);
  $ck_m  = card_enabled('card_kas_stat_masuk', $r_kas);
  $ck_k  = card_enabled('card_kas_stat_keluar', $r_kas);
  $ck_s  = card_enabled('card_kas_stat_saldo', $r_kas);
?>
<?php if ($ck_u || $ck_m || $ck_k || $ck_s): ?>
<div class="row g-3 mb-4">
  <?php if ($ck_u): ?>
  <div class="col-sm-6 col-xl">
    <div class="adm-stat-card adm-stat-soft soft-indigo">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><path d="M50 12c-8 10-20 18-20 32v6H20v38h60V50H70v-6c0-14-12-22-20-32zm-12 52h8v24h-8V64zm16 0h8v24h-8V64zM10 38c0-6 4-10 4-10s4 4 4 10v50h-8V38zm72 0c0-6 4-10 4-10s4 4 4 10v50h-8V38z"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label" id="kasCardUnitLabel"><?= e($unit_label) ?></span>
        <span class="adm-stat-icon"><i class="fa-solid fa-mosque"></i></span>
      </div>
      <div class="adm-stat-value" id="kasCardUnitVal"><?= format_angka(count($rows)) ?></div>
      <div class="adm-stat-foot" id="kasCardTrxFoot">Total <?= format_angka($global_summary['total_transaksi']) ?> transaksi tercatat</div>
    </div>
  </div>
  <?php endif; ?>
  <?php if ($ck_m): ?>
  <div class="col-sm-6 col-xl">
    <div class="adm-stat-card adm-stat-soft soft-emerald">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="12 74 36 50 54 64 86 24"/><polyline points="64 24 86 24 86 46"/><line x1="12" y1="88" x2="88" y2="88" stroke-width="4"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Pemasukan</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-arrow-trend-up"></i></span>
      </div>
      <div class="adm-stat-value" id="kasCardMasukVal" style="font-size:1.38rem;"><?= format_rupiah($global_summary['total_masuk']) ?></div>
      <div class="adm-stat-foot"><?= e($scope_foot) ?></div>
    </div>
  </div>
  <?php endif; ?>
  <?php if ($ck_k): ?>
  <div class="col-sm-6 col-xl">
    <div class="adm-stat-card adm-stat-soft soft-rose">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="12 26 36 50 54 36 86 76"/><polyline points="64 76 86 76 86 54"/><line x1="12" y1="88" x2="88" y2="88" stroke-width="4"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Pengeluaran</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-arrow-trend-down"></i></span>
      </div>
      <div class="adm-stat-value" id="kasCardKeluarVal" style="font-size:1.38rem;"><?= format_rupiah($global_summary['total_keluar']) ?></div>
      <div class="adm-stat-foot"><?= e($scope_foot) ?></div>
    </div>
  </div>
  <?php endif; ?>
  <?php if ($ck_s): ?>
  <div class="col-sm-6 col-xl">
    <div class="adm-stat-card adm-stat-soft soft-ocean">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><rect x="12" y="28" width="76" height="54" rx="10" opacity="0.55"/><rect x="18" y="18" width="58" height="14" rx="6" opacity="0.35"/><rect x="60" y="46" width="28" height="18" rx="6"/><circle cx="70" cy="55" r="4" fill="#ffffff"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total Saldo Kas</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-wallet"></i></span>
      </div>
      <div class="adm-stat-value" id="kasCardSaldoVal" style="font-size:1.38rem;"><?= format_rupiah($global_summary['saldo']) ?></div>
      <div class="adm-stat-foot"><?= ($jenis_filter !== '') ? ('Saldo aktif khusus ' . e($jenis_filter)) : 'Saldo gabungan aktif' ?></div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- Strip Perbandingan Cepat (Klik langsung untuk berpindah filter Semua / Masjid / Mushalla) -->
<?php if (card_enabled('card_kas_strip', $r_kas)): ?>
<div class="row g-2 mb-4">
  <div class="col-md-4">
    <a href="<?= site_url('admin/kas') ?>" class="text-decoration-none d-block p-3 rounded-3 border <?= ($jenis_filter === '') ? 'border-primary bg-primary-subtle' : 'bg-white' ?>">
      <div class="d-flex justify-content-between align-items-center small">
        <span class="fw-bold text-dark"><i class="fa-solid fa-layer-group me-1 text-primary"></i>Semua (<?= format_angka($cnt_masjid + $cnt_mushalla) ?> Unit)</span>
        <strong class="tabular-nums text-primary"><?= format_rupiah($summary_all['saldo']) ?></strong>
      </div>
    </a>
  </div>
  <div class="col-md-4">
    <a href="<?= site_url('admin/kas?jenis=Masjid') ?>" class="text-decoration-none d-block p-3 rounded-3 border <?= ($jenis_filter === 'Masjid') ? 'border-success bg-success-subtle' : 'bg-white' ?>">
      <div class="d-flex justify-content-between align-items-center small">
        <span class="fw-bold text-dark"><i class="fa-solid fa-mosque me-1 text-success"></i>Total Kas Masjid (<?= format_angka($cnt_masjid) ?>)</span>
        <strong class="tabular-nums text-success"><?= format_rupiah($summary_masjid['saldo']) ?></strong>
      </div>
    </a>
  </div>
  <div class="col-md-4">
    <a href="<?= site_url('admin/kas?jenis=Mushalla') ?>" class="text-decoration-none d-block p-3 rounded-3 border <?= ($jenis_filter === 'Mushalla') ? 'border-warning bg-warning-subtle' : 'bg-white' ?>">
      <div class="d-flex justify-content-between align-items-center small">
        <span class="fw-bold text-dark"><i class="fa-solid fa-star-and-crescent me-1 text-warning"></i>Total Kas Mushalla (<?= format_angka($cnt_mushalla) ?>)</span>
        <strong class="tabular-nums text-warning-emphasis"><?= format_rupiah($summary_mushalla['saldo']) ?></strong>
      </div>
    </a>
  </div>
</div>
<?php endif; ?>

<!-- Daftar Buku Kas Masing-Masing Masjid & Mushalla -->
<?php if (card_enabled('card_kas_tabel', $r_kas)): ?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-book-open text-success"></i>Buku Kas Masing-Masing Masjid &amp; Mushalla</h2>
    <div class="adm-pill-tabs">
      <a class="adm-pill-tab <?= ($jenis_filter === '') ? 'active' : '' ?>" href="<?= site_url('admin/kas') ?>">Semua</a>
      <a class="adm-pill-tab <?= ($jenis_filter === 'Masjid') ? 'active' : '' ?>" href="<?= site_url('admin/kas?jenis=Masjid') ?>">Masjid</a>
      <a class="adm-pill-tab <?= ($jenis_filter === 'Mushalla') ? 'active' : '' ?>" href="<?= site_url('admin/kas?jenis=Mushalla') ?>">Mushalla</a>
    </div>
  </div>
  <div class="adm-card-body">
    <div class="table-responsive">
      <table id="tblKasOverview" class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Ketik nama masjid/mushalla, kode, atau wilayah...">
        <thead>
          <tr>
            <th>Masjid / Mushalla</th>
            <th>Jenis</th>
            <th>Wilayah</th>
            <th class="text-end">Pemasukan</th>
            <th class="text-end">Pengeluaran</th>
            <th class="text-end">Saldo Kas</th>
            <th class="text-center">Transaksi</th>
            <th class="text-end" data-no-sort="true">Buku Kas</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr data-masuk="<?= (float)$r->total_masuk ?>" data-keluar="<?= (float)$r->total_keluar ?>" data-saldo="<?= (float)$r->saldo ?>" data-trx="<?= (int)$r->total_transaksi ?>">
              <td>
                <div class="d-flex align-items-center gap-2">
                  <img src="<?= e(foto_url($r->foto_utama)) ?>" alt="" class="rounded-2 border flex-shrink-0" style="width:44px;height:34px;object-fit:cover;">
                  <div class="min-w-0">
                    <div class="fw-bold text-dark"><?= e($r->nama) ?></div>
                    <div class="font-monospace text-muted" style="font-size:0.74rem;"><?= e($r->kode_registrasi) ?></div>
                  </div>
                </div>
              </td>
              <td>
                <span class="badge <?= ($r->jenis === 'Masjid') ? 'badge-simas-emerald' : 'badge-simas-gold' ?>"><?= e($r->jenis) ?></span>
              </td>
              <td>
                <div class="fw-semibold text-dark"><?= e($r->kabupaten_nama) ?></div>
                <div class="text-muted" style="font-size:0.75rem;">Kec. <?= e($r->kecamatan_nama) ?></div>
              </td>
              <td class="text-end text-nowrap tabular-nums text-success fw-semibold" data-order="<?= (float)$r->total_masuk ?>"><?= format_rupiah($r->total_masuk) ?></td>
              <td class="text-end text-nowrap tabular-nums text-danger fw-semibold" data-order="<?= (float)$r->total_keluar ?>"><?= format_rupiah($r->total_keluar) ?></td>
              <td class="text-end text-nowrap tabular-nums fw-bold" style="color:var(--adm-brand);" data-order="<?= (float)$r->saldo ?>"><?= format_rupiah($r->saldo) ?></td>
              <td class="text-center" data-order="<?= (int)$r->total_transaksi ?>">
                <span class="badge badge-simas-slate"><?= (int)$r->total_transaksi ?></span>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= site_url('admin/kas?rumah_ibadah_id=' . (int)$r->id) ?>" class="btn btn-adm-ghost btn-sm">
                  <i class="fa-solid fa-eye text-success"></i>Lihat Buku Kas
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<?php
$page_script = '<script>
$(function() {
  function fmtRp(n) {
    var num = Math.round(Number(n) || 0);
    var sign = num < 0 ? "-" : "";
    return sign + "Rp " + Math.abs(num).toLocaleString("id-ID");
  }
  var $tbl = $("#tblKasOverview");
  if ($.fn.DataTable && $.fn.DataTable.isDataTable($tbl)) {
    var dt = $tbl.DataTable();
    dt.on("search.dt draw.dt", function() {
      var nodes = dt.rows({ search: "applied" }).nodes();
      var units = nodes.length, masuk = 0, keluar = 0, saldo = 0, trx = 0;
      for (var i = 0; i < nodes.length; i++) {
        var $tr = $(nodes[i]);
        masuk  += parseFloat($tr.attr("data-masuk")) || 0;
        keluar += parseFloat($tr.attr("data-keluar")) || 0;
        saldo  += parseFloat($tr.attr("data-saldo")) || 0;
        trx    += parseInt($tr.attr("data-trx"), 10) || 0;
      }
      $("#kasCardUnitVal").text(units.toLocaleString("id-ID"));
      $("#kasCardTrxFoot").text("Total " + trx.toLocaleString("id-ID") + " transaksi tercatat");
      $("#kasCardMasukVal").text(fmtRp(masuk));
      $("#kasCardKeluarVal").text(fmtRp(keluar));
      $("#kasCardSaldoVal").text(fmtRp(saldo));
    });
  }
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
