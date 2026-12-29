<?php
$cur_role    = $current_user->role_slug;
$can_exp_xls = feature_enabled('pd_dmi_export_excel', $cur_role);
$can_exp_pdf = feature_enabled('pd_dmi_export_pdf', $cur_role);
$qs = http_build_query(array_filter($filters));
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= e(ui_text('pddmi_title', 'PD DMI Kab/Kota & Struktur Organisasi')) ?></h1>
    <p class="adm-page-sub"><?= e(ui_text('pddmi_sub', 'Kelola profil kepengurusan, struktur organisasi, masa bakti SK, arsip dokumen SK, serta akun Admin PD DMI di 14 Kabupaten/Kota Kalimantan Tengah.')) ?></p>
  </div>
  <div class="adm-page-actions">
    <?php if ($can_exp_xls): ?>
      <a href="<?= site_url('admin/pd-dmi/export-excel') . ($qs ? '?' . $qs : '') ?>" class="btn btn-adm-ghost btn-sm">
        <i class="fa-solid fa-file-excel text-success"></i>Export Excel
      </a>
    <?php endif; ?>
    <?php if ($can_exp_pdf): ?>
      <a href="<?= site_url('admin/pd-dmi/export-pdf') . ($qs ? '?' . $qs : '') ?>" target="_blank" class="btn btn-adm-ghost btn-sm">
        <i class="fa-solid fa-file-pdf text-danger"></i>Export PDF
      </a>
    <?php endif; ?>
    <a href="<?= site_url('struktur-organisasi') ?>" target="_blank" class="btn btn-adm-ghost btn-sm">
      <i class="fa-solid fa-globe text-primary"></i>Lihat Halaman Publik
    </a>
    <a href="<?= site_url('admin/pd-dmi/form') ?>" class="btn btn-adm-primary btn-sm">
      <i class="fa-solid fa-plus"></i><?= e(ui_text('pddmi_btn_tambah', 'Tambah / Input PD DMI')) ?>
    </a>
  </div>
</div>

<!-- 1. Kartu Ringkasan (Statistik Atas — 4 Kartu) -->
<?php
  $cpd_tot = card_enabled('card_pd_stat_total', $cur_role);
  $cpd_akt = card_enabled('card_pd_stat_aktif', $cur_role);
  $cpd_prh = card_enabled('card_pd_stat_perhatian', $cur_role);
  $cpd_blm = card_enabled('card_pd_stat_belum', $cur_role);
  $show_pc_meta = !empty($can_pc_kecamatan);
?>
<?php if ($cpd_tot || $cpd_akt || $cpd_prh || $cpd_blm): ?>
<div class="row g-3 mb-4">
  <?php if ($cpd_tot): ?>
  <div class="col-sm-6 col-xl">
    <a href="<?= site_url('admin/pd-dmi') ?>" class="adm-stat-card adm-stat-soft soft-indigo text-decoration-none">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="5" aria-hidden="true"><rect x="34" y="14" width="32" height="18" rx="4"/><line x1="50" y1="32" x2="50" y2="52"/><line x1="20" y1="52" x2="80" y2="52"/><line x1="20" y1="52" x2="20" y2="66"/><line x1="50" y1="52" x2="50" y2="66"/><line x1="80" y1="52" x2="80" y2="66"/><rect x="8" y="66" width="24" height="16" rx="3"/><rect x="38" y="66" width="24" height="16" rx="3"/><rect x="68" y="66" width="24" height="16" rx="3"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Total PD DMI</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-sitemap"></i></span>
      </div>
      <div class="adm-stat-value"><?= (int)$kpi['total_pd'] ?></div>
      <div class="adm-stat-foot">Kab/Kota se-Kalimantan Tengah &bull; <?= format_angka($kpi['total_pengurus']) ?> pengurus</div>
    </a>
  </div>
  <?php endif; ?>

  <?php if ($cpd_akt): ?>
  <div class="col-sm-6 col-xl">
    <a href="<?= site_url('admin/pd-dmi?status_sk=aktif') ?>" class="adm-stat-card adm-stat-soft soft-emerald text-decoration-none">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="5" aria-hidden="true"><circle cx="50" cy="50" r="36"/><polyline points="32 52 45 65 70 38"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Status Aktif</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-circle-check"></i></span>
      </div>
      <div class="adm-stat-value"><?= (int)$kpi['aktif'] ?></div>
      <div class="adm-stat-foot">Kepengurusan berjalan &amp; SK berlaku</div>
    </a>
  </div>
  <?php endif; ?>

  <?php if ($cpd_prh): ?>
  <div class="col-sm-6 col-xl">
    <a href="<?= site_url('admin/pd-dmi?status_sk=perhatian') ?>" class="adm-stat-card adm-stat-soft soft-rose text-decoration-none">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="5" aria-hidden="true"><circle cx="50" cy="50" r="36"/><polyline points="50 28 50 52 66 60"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Segera Habis / Kedaluwarsa</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-clock-rotate-left"></i></span>
      </div>
      <div class="adm-stat-value"><?= (int)$kpi['perhatian_sk'] ?></div>
      <div class="adm-stat-foot">Segera habis: <strong><?= (int)$kpi['segera_habis'] ?></strong> &bull; Kedaluwarsa: <strong><?= (int)$kpi['kedaluwarsa'] ?></strong></div>
    </a>
  </div>
  <?php endif; ?>

  <?php if ($cpd_blm): ?>
  <div class="col-sm-6 col-xl">
    <a href="<?= site_url('admin/pd-dmi?status_sk=belum_lengkap_akun') ?>" class="adm-stat-card adm-stat-soft soft-ocean text-decoration-none">
      <svg class="adm-stat-vector" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="5" aria-hidden="true"><circle cx="42" cy="36" r="16"/><path d="M16 80c2-16 14-24 26-24s24 8 26 24"/><line x1="74" y1="30" x2="74" y2="52"/><line x1="63" y1="41" x2="85" y2="41"/></svg>
      <div class="adm-stat-top">
        <span class="adm-stat-label">Belum Ada Data / Akun</span>
        <span class="adm-stat-icon"><i class="fa-solid fa-user-clock"></i></span>
      </div>
      <div class="adm-stat-value"><?= (int)$kpi['belum_lengkap_all'] ?></div>
      <div class="adm-stat-foot">Data belum diisi: <strong><?= (int)$kpi['belum_ada_data'] ?></strong> &bull; Tanpa akun PD: <strong><?= (int)$kpi['belum_ada_akun'] ?></strong></div>
    </a>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- 1B. Kartu Struktur PW DMI Provinsi Kalimantan Tengah -->
<?php if ($cur_role === 'dewaman'):
  $pub_wa_on = !empty($pub_wa_enabled);
?>
<div class="adm-card mb-3" style="border-left:4px solid #1e293b !important; background:linear-gradient(135deg,#f8fafc,#ffffff);">
  <div class="adm-card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small">
    <div class="d-flex flex-wrap align-items-center gap-2">
      <span class="badge bg-dark text-warning px-2 py-1"><i class="fa-solid fa-crown me-1"></i>Kontrol Dewaman</span>
      <span class="fw-bold text-dark"><i class="fa-brands fa-whatsapp text-success me-1"></i>Tombol &ldquo;Hubungi via WhatsApp&rdquo; (Portal Publik PW &amp; PD DMI):</span>
      <span class="badge <?= $pub_wa_on ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
        <?= $pub_wa_on ? 'ON (Tampil di Publik)' : 'OFF (Disembunyikan)' ?>
      </span>
    </div>
    <form action="<?= site_url('admin/pd-dmi/wa-toggle/0') ?>" method="post" class="d-inline">
      <?= csrf_field() ?>
      <input type="hidden" name="enabled" value="<?= $pub_wa_on ? '0' : '1' ?>">
      <input type="hidden" name="redirect_to" value="index">
      <button type="submit" class="btn btn-sm <?= $pub_wa_on ? 'btn-outline-danger' : 'btn-success' ?> py-1 px-3" style="font-size:0.76rem;">
        <i class="fa-solid <?= $pub_wa_on ? 'fa-toggle-off' : 'fa-toggle-on' ?> me-1"></i><?= $pub_wa_on ? 'Matikan Hubungi via WA' : 'Aktifkan Hubungi via WA' ?>
      </button>
    </form>
  </div>
</div>
<?php endif; ?>
<?php if (!empty($prov_row) && card_enabled('card_pd_prov_banner', $cur_role)): ?>
<div class="adm-card mb-4" style="border-left:5px solid #005f54 !important; background:linear-gradient(135deg, #f4fbf8 0%, #ffffff 70%);">
  <div class="adm-card-body py-3 px-3 px-md-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
      <div class="min-w-0">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
          <span class="badge badge-simas-gold"><i class="fa-solid fa-crown me-1"></i>Tingkat Provinsi</span>
          <?= Pd_dmi_model::badge_sk_status($prov_row->sk_status) ?>
          <?php if (!empty($prov_row->periode_text)): ?><span class="badge-simas-id">Periode <?= e($prov_row->periode_text) ?></span><?php endif; ?>
          <span class="badge bg-white text-dark border"><i class="fa-solid fa-people-group text-success me-1"></i><?= (int)$prov_row->total_pengurus ?> Pengurus</span>
          <span class="badge bg-white text-dark border"><i class="fa-solid fa-user-shield text-primary me-1"></i>Akun Prov: <?= (int)$prov_row->total_admin_pd ?>/2</span>
        </div>
        <h2 class="h5 fw-bold text-dark mb-1">PW DMI Provinsi Kalimantan Tengah</h2>
        <div class="small text-secondary d-flex flex-wrap gap-3">
          <span><strong>Ketua:</strong> <span class="adm-person-name"><?= e(format_nama_gelar($prov_row->nama_ketua) ?: '-') ?></span></span>
          <?php if (!empty($prov_row->nama_ketua_harian)): ?>
            <span><strong>Ketua Harian:</strong> <span class="adm-person-name"><?= e(format_nama_gelar($prov_row->nama_ketua_harian)) ?></span></span>
          <?php endif; ?>
          <span><strong>Sekretaris:</strong> <span class="adm-person-name"><?= e(format_nama_gelar($prov_row->nama_sekretaris) ?: '-') ?></span></span>
          <?php if (!empty($prov_row->nomor_sk)): ?>
            <span><strong>No. SK:</strong> <code><?= e($prov_row->nomor_sk) ?></code></span>
          <?php endif; ?>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2 flex-shrink-0">
        <a href="<?= site_url('struktur-organisasi/provinsi') ?>" target="_blank" class="btn btn-adm-ghost btn-sm">
          <i class="fa-solid fa-globe text-primary"></i>Publik Provinsi
        </a>
        <a href="<?= site_url('admin/pd-dmi/provinsi/form') ?>" class="btn btn-outline-success btn-sm">
          <i class="fa-solid fa-pen"></i>Edit Profil &amp; SK
        </a>
        <a href="<?= site_url('admin/pd-dmi/provinsi') ?>" class="btn btn-adm-primary btn-sm px-3">
          <i class="fa-solid fa-sitemap"></i>Kelola Struktur Provinsi
        </a>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- 2. Filter & Aksi Utama -->
<?php if (card_enabled('card_pd_filter', $cur_role)): ?>
<div class="adm-card mb-4">
  <div class="adm-card-body py-3">
    <form method="get" action="<?= site_url('admin/pd-dmi') ?>" class="row g-2 align-items-end adm-filter-bar">
      <div class="col-sm-6 col-md-5">
        <label class="form-label mb-1">Cari Wilayah Kab/Kota, Ketua, Sekretaris, atau No. SK</label>
        <input type="text" name="q" class="form-control form-control-sm" value="<?= e($filters['q']) ?>" placeholder="Ketik nama Kab/Kota, nama ketua, atau nomor SK...">
      </div>
      <div class="col-sm-6 col-md-4">
        <label class="form-label mb-1">Filter Status SK</label>
        <select name="status_sk" class="form-select form-select-sm">
          <option value="">-- Semua Status SK --</option>
          <?php foreach ($status_opts as $sk_k => $sk_lbl): ?>
            <option value="<?= e($sk_k) ?>" <?= ($filters['status_sk'] === $sk_k) ? 'selected' : '' ?>><?= e($sk_lbl) ?></option>
          <?php endforeach; ?>
          <option value="perhatian" <?= ($filters['status_sk'] === 'perhatian') ? 'selected' : '' ?>>Perlu Perpanjangan (Segera Habis &amp; Kedaluwarsa)</option>
          <option value="belum_lengkap_akun" <?= ($filters['status_sk'] === 'belum_lengkap_akun') ? 'selected' : '' ?>>Belum Ada Data / Belum Punya Akun Admin PD</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-adm-primary btn-sm flex-fill"><i class="fa-solid fa-filter"></i>Filter</button>
        <a href="<?= site_url('admin/pd-dmi') ?>" class="btn btn-adm-ghost btn-sm">Reset</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- 3. Tabel Daftar PD DMI Kab/Kota -->
<?php if (card_enabled('card_pd_tabel', $cur_role)): ?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-sitemap text-success"></i>Daftar PD DMI Kabupaten / Kota (<?= count($items) ?>)</h2>
    <span class="small text-muted">Klik <strong>Detail</strong> untuk mengelola struktur pengurus lengkap<?= $show_pc_meta ? ', arsip SK, &amp; PC DMI Kecamatan' : ' &amp; arsip SK' ?></span>
  </div>
  <div class="adm-card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Cari wilayah, ketua, nomor SK..." data-dt-empty="Tidak ada data PD DMI sesuai filter.">
        <thead>
          <tr>
            <th>Wilayah (Kab/Kota)</th>
            <th>Ketua &amp; Sekretaris</th>
            <th>Periode &amp; No. SK</th>
            <th>Statistik Binaan</th>
            <th>Akun Admin PD</th>
            <th class="text-end" data-no-sort="true">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $r):
            $detail_url = site_url('admin/pd-dmi/detail/' . (int)$r->kabupaten_kota_id);
            $edit_url   = site_url('admin/pd-dmi/form/' . (int)$r->kabupaten_kota_id);
            $masjid_url = site_url('admin/rumah-ibadah?jenis=Masjid&kabupaten_kota_id=' . (int)$r->kabupaten_kota_id);
            $mush_url   = site_url('admin/rumah-ibadah?jenis=Mushalla&kabupaten_kota_id=' . (int)$r->kabupaten_kota_id);
            $akun_url   = ((int)$r->total_admin_pd > 0)
                ? site_url('admin/users?kabupaten_kota_id=' . (int)$r->kabupaten_kota_id)
                : site_url('admin/users/tambah?role=admin_kabkota&kabupaten_kota_id=' . (int)$r->kabupaten_kota_id);
          ?>
            <tr>
              <td>
                <a href="<?= $detail_url ?>" class="fw-bold text-dark text-decoration-none d-block"><?= e($r->kabupaten_nama) ?></a>
                <div class="text-muted" style="font-size:0.74rem;">
                  <span class="badge <?= ($r->kabupaten_tipe === 'Kota') ? 'badge-simas-gold' : 'badge-simas-emerald' ?> me-1" style="font-size:0.65rem;"><?= e($r->kabupaten_tipe) ?></span>
                  <?= (int)$r->total_pengurus ?> pengurus<?php if ($show_pc_meta): ?> &bull; <?= (int)$r->total_pc ?> PC Kec.<?php endif; ?>
                </div>
              </td>
              <td>
                <?php if (!empty($r->nama_ketua) || !empty($r->nama_sekretaris)): ?>
                  <div class="fw-semibold text-dark">
                    <span class="text-muted fw-normal">Ketua:</span> <span class="adm-person-name"><?= e(format_nama_gelar($r->nama_ketua) ?: '-') ?></span>
                    <?php if (!empty($r->hp_ketua)): ?>
                      <span class="text-muted ms-1" style="font-size:0.74rem;"><i class="fa-brands fa-whatsapp text-success"></i> <?= e($r->hp_ketua) ?></span>
                    <?php endif; ?>
                  </div>
                  <div class="text-secondary mt-1" style="font-size:0.76rem;">
                    <span>Sekr.:</span> <span class="adm-person-name"><?= e(format_nama_gelar($r->nama_sekretaris) ?: '-') ?></span>
                    <?php if (!empty($r->hp_sekretaris)): ?>
                      <span class="text-muted ms-1">(<?= e($r->hp_sekretaris) ?>)</span>
                    <?php endif; ?>
                  </div>
                <?php else: ?>
                  <span class="text-muted fst-italic">Belum diinput</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                  <?php if (!empty($r->periode_text)): ?>
                    <span class="badge-simas-id"><?= e($r->periode_text) ?></span>
                  <?php endif; ?>
                  <?= Pd_dmi_model::badge_sk_status($r->sk_status) ?>
                </div>
                <div class="text-muted text-truncate" style="max-width:210px; font-size:0.74rem;" title="<?= e($r->nomor_sk ?: '') ?>">
                  <?= !empty($r->nomor_sk) ? e($r->nomor_sk) : 'Nomor SK belum dicatat' ?>
                </div>
              </td>
              <td class="text-nowrap">
                <div class="d-flex flex-wrap gap-1">
                  <a href="<?= $masjid_url ?>" class="badge badge-simas-emerald text-decoration-none" title="Lihat daftar Masjid di <?= e($r->kabupaten_nama) ?>">
                    <i class="fa-solid fa-mosque me-1"></i><?= (int)$r->total_masjid ?> Masjid
                  </a>
                  <a href="<?= $mush_url ?>" class="badge badge-simas-gold text-decoration-none" title="Lihat daftar Mushalla di <?= e($r->kabupaten_nama) ?>">
                    <i class="fa-solid fa-star-and-crescent me-1"></i><?= (int)$r->total_mushalla ?> Mushalla
                  </a>
                </div>
                <div class="text-muted mt-1" style="font-size:0.73rem;"><?= (int)$r->total_kecamatan ?> kecamatan</div>
              </td>
              <td class="text-nowrap">
                <?php if ((int)$r->total_admin_pd > 0): ?>
                  <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-user-check me-1"></i>Aktif (<?= (int)$r->total_admin_pd ?>)</span>
                  <div class="text-muted mt-1" style="font-size:0.73rem;"><code><?= e($r->admin_usernames) ?></code></div>
                <?php else: ?>
                  <span class="badge bg-warning-subtle text-dark border border-warning-subtle"><i class="fa-solid fa-user-xmark me-1"></i>Belum Ada</span>
                <?php endif; ?>
              </td>
              <td class="text-end text-nowrap">
                <div class="d-inline-flex gap-1">
                  <a href="<?= $detail_url ?>" class="btn btn-adm-primary adm-action-btn" title="Detail &amp; Kelola Struktur Pengurus">
                    <i class="fa-solid fa-eye"></i>Detail
                  </a>
                  <a href="<?= $edit_url ?>" class="btn btn-outline-success adm-action-btn" title="Edit Profil &amp; SK">
                    <i class="fa-solid fa-pen"></i>
                  </a>
                  <?php if (!empty($r->sk_file_path)): ?>
                    <a href="<?= site_url('admin/pd-dmi/sk-utama/' . (int)$r->kabupaten_kota_id) ?>" target="_blank" class="btn btn-outline-primary adm-action-btn" title="Lihat / Unduh Berkas SK">
                      <i class="fa-solid fa-file-pdf"></i>
                    </a>
                  <?php endif; ?>
                  <a href="<?= $akun_url ?>" class="btn btn-adm-ghost adm-action-btn" title="<?= ((int)$r->total_admin_pd > 0) ? 'Kelola Akun Admin PD' : 'Buat Akun Admin PD' ?>">
                    <i class="fa-solid fa-user-plus text-primary"></i>
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>
