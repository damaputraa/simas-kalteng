<?php
$is_kab    = ($current_user->role_slug === 'admin_kabkota');
$query_str = http_build_query(array_filter($filters));
$excel_url = site_url('admin/laporan/export-excel') . ($query_str ? '?' . $query_str : '');
$pdf_url   = site_url('admin/laporan/export-pdf') . ($query_str ? '?' . $query_str : '');

$tab_url = function($t) use ($filters) {
    $q = array_filter($filters);
    $q['tab'] = $t;
    return site_url('admin/laporan') . '?' . http_build_query($q);
};
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $is_kab ? ('Laporan &amp; Monitoring Wilayah ' . e($current_user->kabupaten_nama)) : e(ui_text('lap_title_prov', 'Laporan & Monitoring Terperinci Provinsi')) ?></h1>
    <p class="adm-page-sub">
      <?= $is_kab
        ? 'Pantau rincian data Masjid/Mushalla, kegiatan, pengajuan dana, dan perubahan identitas khusus masjid di wilayah <strong>' . e($current_user->kabupaten_nama) . '</strong> serta ekspor Excel/PDF.'
        : e(ui_text('lap_sub_prov', 'Pantau rincian data Masjid/Mushalla, kegiatan, pengajuan dana, dan riwayat perubahan identitas lintas PD DMI Kab/Kota & Masjid se-Kalimantan Tengah.')) ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <?php if (feature_enabled('laporan_export_excel', $current_user->role_slug)): ?>
      <a href="<?= e($excel_url) ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-file-excel"></i>Export Excel (.xlsx)</a>
    <?php endif; ?>
    <?php if (feature_enabled('laporan_export_pdf', $current_user->role_slug)): ?>
      <a href="<?= e($pdf_url) ?>" target="_blank" class="btn btn-adm-secondary btn-sm"><i class="fa-solid fa-file-pdf"></i>Export PDF Resmi</a>
    <?php endif; ?>
  </div>
</div>

<!-- 4 Ringkasan Monitoring (Soft Pastel Smooth Cards seperti Kas Keuangan) -->
<?php
  $r_lap  = $current_user->role_slug;
  $clap_m = card_enabled('card_lap_stat_masjid', $r_lap);
  $clap_k = card_enabled('card_lap_stat_kegiatan', $r_lap);
  $clap_p = card_enabled('card_lap_stat_pengajuan', $r_lap);
  $clap_u = card_enabled('card_lap_stat_perubahan', $r_lap);
?>
<?php if ($clap_m || $clap_k || $clap_p || $clap_u): ?>
<div class="row g-3 mb-4">
  <?php if ($clap_m): ?>
  <div class="col-sm-6 col-xl">
    <a href="<?= e($tab_url('masjid')) ?>" class="adm-stat-card adm-stat-soft soft-indigo text-decoration-none <?= ($active_tab === 'masjid') ? 'is-active-filter' : '' ?>">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><path d="M50 12c-8 10-20 18-20 32v6H20v38h60V50H70v-6c0-14-12-22-20-32zm-12 52h8v24h-8V64zm16 0h8v24h-8V64zM10 38c0-6 4-10 4-10s4 4 4 10v50h-8V38zm72 0c0-6 4-10 4-10s4 4 4 10v50h-8V38z"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Masjid &amp; Mushalla</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-mosque"></i></span>
      </div>
      <div class="adm-stat-value"><?= format_angka($totals['masjid']) ?></div>
      <div class="adm-stat-foot">Unit sesuai filter wilayah</div>
    </a>
  </div>
  <?php endif; ?>
  <?php if ($clap_k): ?>
  <div class="col-sm-6 col-xl">
    <a href="<?= e($tab_url('kegiatan')) ?>" class="adm-stat-card adm-stat-soft soft-emerald text-decoration-none <?= ($active_tab === 'kegiatan') ? 'is-active-filter' : '' ?>">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><rect x="16" y="22" width="68" height="62" rx="10" opacity="0.55"/><rect x="16" y="22" width="68" height="18" rx="6"/><circle cx="34" cy="58" r="6"/><circle cx="54" cy="58" r="6"/><circle cx="72" cy="58" r="6"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Rincian Kegiatan</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-calendar-days"></i></span>
      </div>
      <div class="adm-stat-value"><?= format_angka($totals['kegiatan']) ?></div>
      <div class="adm-stat-foot">Agenda kajian, pembinaan &amp; sosial</div>
    </a>
  </div>
  <?php endif; ?>
  <?php if ($clap_p): ?>
  <div class="col-sm-6 col-xl">
    <a href="<?= e($tab_url('pengajuan')) ?>" class="adm-stat-card adm-stat-soft soft-ocean text-decoration-none <?= ($active_tab === 'pengajuan') ? 'is-active-filter' : '' ?>">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true"><rect x="12" y="28" width="76" height="54" rx="10" opacity="0.55"/><rect x="18" y="18" width="58" height="14" rx="6" opacity="0.35"/><rect x="60" y="46" width="28" height="18" rx="6"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Pengajuan Dana &amp; Berkas</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-hand-holding-dollar"></i></span>
      </div>
      <div class="adm-stat-value"><?= format_angka($totals['pengajuan']) ?></div>
      <div class="adm-stat-foot">Disetujui: <?= format_rupiah($totals['total_setuju']) ?></div>
    </a>
  </div>
  <?php endif; ?>
  <?php if ($clap_u): ?>
  <div class="col-sm-6 col-xl">
    <a href="<?= e($tab_url('perubahan')) ?>" class="adm-stat-card adm-stat-soft soft-amber text-decoration-none <?= ($active_tab === 'perubahan') ? 'is-active-filter' : '' ?>">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round" aria-hidden="true"><circle cx="50" cy="50" r="34" opacity="0.65"/><polyline points="50 30 50 52 66 60"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Perubahan Identitas</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-clock-rotate-left"></i></span>
      </div>
      <div class="adm-stat-value"><?= format_angka($totals['perubahan']) ?></div>
      <div class="adm-stat-foot">Riwayat pembaruan &amp; verifikasi</div>
    </a>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- Filter Bar (Proporsional Penuh 12 Kolom di Setiap Baris) -->
<?php if (card_enabled('card_lap_filter', $r_lap)): ?>
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="get" action="<?= site_url('admin/laporan') ?>" class="row g-2 g-md-3 align-items-end adm-filter-bar">
      <input type="hidden" name="tab" value="<?= e($active_tab) ?>">
      <?php if (!$is_kab): ?>
        <div class="col-sm-6 col-md-3">
          <label class="form-label mb-1">Kabupaten / Kota</label>
          <select name="kabupaten_kota_id" id="lapKab" class="form-select form-select-sm">
            <option value="">Seluruh Kalteng (14)</option>
            <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ((int)$filters['kabupaten_kota_id'] === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
          </select>
        </div>
      <?php else: ?>
        <input type="hidden" id="lapKab" value="<?= (int)$current_user->kabupaten_kota_id ?>">
      <?php endif; ?>

      <div class="col-sm-6 col-md-<?= $is_kab ? '3' : '2' ?>">
        <label class="form-label mb-1">Kecamatan</label>
        <select name="kecamatan_id" id="lapKec" class="form-select form-select-sm" data-selected="<?= (int)$filters['kecamatan_id'] ?>">
          <option value="">Semua Kec.</option>
        </select>
      </div>

      <div class="col-sm-6 col-md-<?= $is_kab ? '5' : '3' ?>">
        <label class="form-label mb-1">Masjid / Mushalla (Ketik Manual)</label>
        <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" data-search-placeholder="Ketik nama masjid/mushalla...">
          <option value="">-- Semua Masjid/Mushalla --</option>
          <?php foreach ($masjids as $m): ?>
            <option value="<?= (int)$m->id ?>" <?= ((int)$filters['rumah_ibadah_id'] === (int)$m->id) ? 'selected' : '' ?>>[<?= e($m->jenis) ?>] <?= e($m->nama) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label mb-1">Jenis</label>
        <select name="jenis" class="form-select form-select-sm">
          <option value="">Semua</option>
          <option value="Masjid" <?= ($filters['jenis'] === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
          <option value="Mushalla" <?= ($filters['jenis'] === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
        </select>
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label mb-1">Status Profil</label>
        <select name="status_verifikasi" class="form-select form-select-sm">
          <option value="">Semua</option>
          <option value="disetujui" <?= ($filters['status_verifikasi'] === 'disetujui') ? 'selected' : '' ?>>Terverifikasi</option>
          <option value="menunggu" <?= ($filters['status_verifikasi'] === 'menunggu') ? 'selected' : '' ?>>Menunggu</option>
          <option value="ditolak" <?= ($filters['status_verifikasi'] === 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
        </select>
      </div>

      <div class="col-6 col-md-4">
        <label class="form-label mb-1">Dari Tanggal</label>
        <input type="date" name="dari" class="form-control form-control-sm" value="<?= e($filters['dari']) ?>">
      </div>
      <div class="col-6 col-md-4">
        <label class="form-label mb-1">Sampai Tanggal</label>
        <input type="date" name="sampai" class="form-control form-control-sm" value="<?= e($filters['sampai']) ?>">
      </div>
      <div class="col-12 col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-adm-primary btn-sm flex-fill"><i class="fa-solid fa-filter"></i>Tampilkan</button>
        <a href="<?= site_url('admin/laporan?tab=' . urlencode($active_tab)) ?>" class="btn btn-adm-ghost btn-sm px-3">Reset</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- Tab Navigation & Detailed Monitoring Table -->
<?php if (card_enabled('card_lap_tabel', $r_lap)): ?>
<div class="card">
  <div class="card-header">
    <div class="adm-pill-tabs">
      <a class="adm-pill-tab <?= ($active_tab === 'masjid') ? 'active' : '' ?>" href="<?= e($tab_url('masjid')) ?>">
        <i class="fa-solid fa-mosque"></i>Masjid &amp; Mushalla <span class="badge badge-simas-slate ms-1"><?= (int)$totals['masjid'] ?></span>
      </a>
      <a class="adm-pill-tab <?= ($active_tab === 'kegiatan') ? 'active' : '' ?>" href="<?= e($tab_url('kegiatan')) ?>">
        <i class="fa-solid fa-calendar-days"></i>Rincian Kegiatan <span class="badge badge-simas-emerald ms-1"><?= (int)$totals['kegiatan'] ?></span>
      </a>
      <a class="adm-pill-tab <?= ($active_tab === 'pengajuan') ? 'active' : '' ?>" href="<?= e($tab_url('pengajuan')) ?>">
        <i class="fa-solid fa-hand-holding-dollar"></i>Pengajuan Dana <span class="badge bg-info-subtle text-dark ms-1"><?= (int)$totals['pengajuan'] ?></span>
      </a>
      <a class="adm-pill-tab <?= ($active_tab === 'perubahan') ? 'active' : '' ?>" href="<?= e($tab_url('perubahan')) ?>">
        <i class="fa-solid fa-clock-rotate-left"></i>Perubahan Identitas <span class="badge bg-warning-subtle text-dark ms-1"><?= (int)$totals['perubahan'] ?></span>
      </a>
    </div>
  </div>

  <div class="card-body">
    <?php if ($active_tab === 'masjid'): ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Ketik nama masjid, kode, tipologi, atau wilayah..." data-dt-empty="Belum ada data Masjid/Mushalla sesuai filter.">
          <thead><tr><th>No</th><th>Kode Registrasi</th><th>Nama Masjid / Mushalla</th><th>Tipologi</th><th>Wilayah</th><th>Kondisi</th><th class="text-end">Kapasitas</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($masjid_rows as $i => $r): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><span class="badge-simas-id"><?= e($r->kode_registrasi) ?></span></td>
                <td>
                  <a href="<?= site_url('admin/rumah-ibadah/detail/' . (int)$r->id) ?>" class="fw-semibold text-dark text-decoration-none"><?= e($r->nama) ?></a>
                  <div class="text-muted" style="font-size:0.74rem;"><?= e($r->jenis) ?> &bull; Takmir: <?= e($r->nama_ketua_takmir ?: '-') ?></div>
                </td>
                <td><?= e($r->tipologi_nama) ?></td>
                <td><?= e($r->kelurahan_nama) ?>, Kec. <?= e($r->kecamatan_nama) ?>, <strong><?= e($r->kabupaten_nama) ?></strong></td>
                <td><?= badge_kondisi($r->kondisi_fisik) ?></td>
                <td class="text-end tabular-nums" data-order="<?= (int)$r->daya_tampung ?>"><?= format_angka($r->daya_tampung) ?></td>
                <td><?= badge_verifikasi($r->status_verifikasi) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    <?php elseif ($active_tab === 'kegiatan'): ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Cari judul kegiatan, masjid/mushalla, penceramah, wilayah..." data-dt-empty="Belum ada rincian kegiatan tercatat sesuai filter.">
          <thead><tr><th>Tanggal &amp; Waktu</th><th>Masjid / Mushalla</th><th>Judul &amp; Kategori</th><th>Penceramah &amp; Lokasi</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($kegiatan_rows as $kg): $st = kegiatan_status_info($kg->tanggal, $kg->waktu); ?>
              <tr>
                <td class="text-nowrap" data-order="<?= e($kg->tanggal) ?>">
                  <strong><?= e(format_tanggal_indo($kg->tanggal)) ?></strong>
                  <div class="text-muted" style="font-size:0.74rem;"><?= e($kg->waktu ?: '-') ?></div>
                </td>
                <td>
                  <span class="badge <?= ($kg->jenis_ri === 'Masjid') ? 'badge-simas-emerald' : 'badge-simas-gold' ?> mb-1"><?= e($kg->jenis_ri) ?></span>
                  <div class="fw-semibold text-dark"><?= e($kg->masjid_nama) ?></div>
                  <div class="text-muted" style="font-size:0.74rem;"><?= e($kg->kabupaten_nama ?: '-') ?></div>
                </td>
                <td>
                  <div class="fw-bold text-dark"><?= e($kg->judul) ?></div>
                  <span class="badge bg-success-subtle text-success border border-success-subtle mt-1"><?= e($kg->kategori) ?></span>
                  <?php if (!empty($kg->keterangan)): ?><div class="text-muted mt-1" style="font-size:0.75rem;"><?= e(mb_strimwidth($kg->keterangan, 0, 100, '...')) ?></div><?php endif; ?>
                </td>
                <td>
                  <div><i class="fa-solid fa-user-tie me-1 text-muted"></i><?= e($kg->penceramah ?: '-') ?></div>
                  <div class="text-muted" style="font-size:0.74rem;"><i class="fa-solid fa-location-dot me-1"></i><?= e($kg->lokasi ?: '-') ?></div>
                </td>
                <td class="text-nowrap"><?= $st['badge'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    <?php elseif ($active_tab === 'pengajuan'): ?>
      <div class="alert alert-light border small d-flex flex-wrap justify-content-between gap-2 mb-3">
        <span>Total Nilai Diajukan: <strong class="text-dark"><?= format_rupiah($totals['total_ajukan']) ?></strong></span>
        <span>Total Nilai Disetujui: <strong class="text-success"><?= format_rupiah($totals['total_setuju']) ?></strong></span>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Cari kode tiket, judul, kategori, masjid, atau status..." data-dt-empty="Belum ada rincian pengajuan dana sesuai filter.">
          <thead><tr><th>Kode Tiket &amp; Tanggal</th><th>Masjid / Wilayah</th><th>Judul &amp; Kategori</th><th class="text-end">Nominal Diajukan</th><th class="text-end">Disetujui</th><th>Status &amp; LPJ</th></tr></thead>
          <tbody>
            <?php foreach ($pengajuan_rows as $pj):
              $is_reg_lap = Pengajuan_model::is_registrasi_kategori($pj->kategori, $pj->judul);
            ?>
              <tr>
                <td class="text-nowrap" data-order="<?= e($pj->created_at) ?>">
                  <a href="<?= site_url('admin/pengajuan/tinjau/' . (int)$pj->id) ?>" class="text-decoration-none"><code><?= e($pj->kode_tiket) ?></code></a>
                  <div class="text-muted mt-1" style="font-size:0.73rem;"><?= e(format_tanggal_indo($pj->created_at)) ?></div>
                </td>
                <td>
                  <div class="fw-semibold text-dark"><?= e($pj->nama_masjid) ?></div>
                  <div class="text-muted" style="font-size:0.74rem;"><?= e($pj->kabupaten_nama ?: '-') ?></div>
                </td>
                <td>
                  <div class="fw-bold text-dark"><?= e($pj->judul) ?></div>
                  <span class="badge badge-simas-slate mt-1"><?= e($pj->kategori) ?></span>
                </td>
                <td class="text-end text-nowrap tabular-nums" data-order="<?= $is_reg_lap ? 0 : (float)$pj->nominal_diajukan ?>"><?= $is_reg_lap ? '<span class="text-muted">-</span>' : format_rupiah($pj->nominal_diajukan) ?></td>
                <td class="text-end text-nowrap tabular-nums fw-bold text-success" data-order="<?= $is_reg_lap ? 0 : (float)$pj->nominal_disetujui ?>"><?= $is_reg_lap ? '<span class="text-muted fw-normal">-</span>' : format_rupiah($pj->nominal_disetujui) ?></td>
                <td class="text-nowrap">
                  <?= badge_pengajuan($pj->status) ?>
                  <?php if (!$is_reg_lap && !empty($pj->lpj_file_path)): ?><div class="mt-1"><span class="badge bg-success text-white">LPJ Terunggah</span></div><?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Cari nama masjid, petugas, aksi, atau rincian perubahan..." data-dt-empty="Belum ada riwayat perubahan identitas sesuai filter.">
          <thead><tr><th>Waktu</th><th>Masjid / Mushalla &amp; Wilayah</th><th>Aksi &amp; Status</th><th>Petugas</th><th>Rincian Perubahan / Verifikasi</th></tr></thead>
          <tbody>
            <?php foreach ($perubahan_rows as $lg): ?>
              <tr>
                <td class="text-nowrap text-muted" data-order="<?= e($lg->created_at) ?>"><?= e(format_tanggal_indo($lg->created_at, TRUE)) ?></td>
                <td>
                  <a href="<?= site_url('admin/rumah-ibadah/detail/' . (int)$lg->rumah_ibadah_id) ?>" class="fw-semibold text-dark text-decoration-none"><?= e($lg->rumah_ibadah_nama) ?></a>
                  <div class="text-muted" style="font-size:0.74rem;"><code><?= e($lg->kode_registrasi) ?></code> &bull; <?= e($lg->kabupaten_nama) ?></div>
                </td>
                <td class="text-nowrap">
                  <span class="badge badge-simas-slate text-uppercase me-1"><?= e($lg->aksi) ?></span>
                  <?= badge_verifikasi($lg->status_sesudah) ?>
                </td>
                <td>
                  <div class="fw-semibold text-dark"><?= e($lg->actor_nama ?: '-') ?></div>
                  <?php if (!empty($lg->actor_role_slug)): ?>
                    <div class="text-muted" style="font-size:0.73rem;"><?= e(role_display_label($lg->actor_role_slug)) ?></div>
                  <?php endif; ?>
                </td>
                <td class="text-secondary"><?= e($lg->catatan ?: '-') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<?php
$page_script = '<script>
$(function() {
  SimasApp.bindWilayahCascade({
    kabSelector: "#lapKab", kecSelector: "#lapKec",
    selectedKab: "' . (int)$filters['kabupaten_kota_id'] . '",
    selectedKec: "' . (int)$filters['kecamatan_id'] . '"
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
