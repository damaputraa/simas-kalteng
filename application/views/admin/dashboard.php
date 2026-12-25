<?php
$role       = $current_user->role_slug;
$is_dewaman = ($role === 'dewaman');
$is_super   = in_array($role, array('super_admin', 'dewaman'), TRUE);
$is_kab     = ($role === 'admin_kabkota');
$is_masjid  = ($role === 'admin_masjid');
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Selamat datang, <?= e($current_user->nama_lengkap) ?></h1>
    <p class="adm-page-sub">
      <?php if ($is_dewaman): ?>
        Panel Master <strong class="text-dark">Dewaman</strong> &mdash; Kendali penuh lintas sistem dan pengaturan aktif/nonaktif menu Admin Prov. &amp; Admin Kab/Kota.
      <?php elseif ($is_super): ?>
        <strong class="text-dark">Admin Prov. (PW DMI Kalteng)</strong> &mdash; Pengelolaan data dan pembinaan 14 Kabupaten/Kota Kalimantan Tengah.
      <?php elseif ($is_kab): ?>
        Dashboard Wilayah <strong class="text-dark">PD DMI <?= e($current_user->kabupaten_nama) ?></strong> &mdash; Kelola data masjid/mushalla, verifikasi pengajuan, undangan akun pengurus, dan laporan wilayah Anda.
      <?php else: ?>
        Workspace <strong class="text-dark"><?= e($my_masjid ? $my_masjid->nama : 'Masjid Binaan') ?></strong> &mdash; Kelola profil, SDM kaum/marbot, buku kas, jadwal, dan pengajuan masjid Anda.
      <?php endif; ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <?php if ($is_dewaman): ?>
      <a href="<?= site_url('admin/fitur-akses') ?>" class="btn btn-dark btn-sm"><i class="fa-solid fa-sliders text-warning me-1"></i>Kontrol Menu &amp; Fitur</a>
    <?php endif; ?>
    <?php if ($is_super): ?>
      <?php if (feature_enabled('pengumuman', $role)): ?><a href="<?= site_url('admin/pengumuman') ?>" class="btn btn-adm-cta-bright btn-sm px-3"><i class="fa-solid fa-bullhorn"></i>Kirim Pengumuman</a><?php endif; ?>
    <?php elseif ($is_kab): ?>
      <?php if (feature_enabled('undangan_akun', $role)): ?><a href="<?= site_url('admin/undangan-akun') ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-user-plus"></i>Buat Link Akun Masjid</a><?php endif; ?>
    <?php elseif ($is_masjid && $my_masjid): ?>
      <a href="<?= e(masjid_public_url($my_masjid)) ?>" target="_blank" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-globe"></i>Halaman Publik</a>
      <?php if (feature_enabled('pengajuan', $role)): ?><a href="<?= site_url('admin/pengajuan/tambah') ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-file-arrow-up"></i>Buat Pengajuan</a><?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Pengumuman Terbaru Banner (Untuk PD DMI Kab/Kota & Admin Masjid) -->
<?php if (!$is_super && !empty($pengumuman)): ?>
  <div class="adm-card adm-card-accent mb-4">
    <div class="adm-card-head py-3">
      <h2 class="adm-card-title" style="color:var(--adm-brand);"><i class="fa-solid fa-bullhorn"></i>Pengumuman Terbaru PW DMI / PD DMI</h2>
      <a href="<?= site_url('admin/pengumuman') ?>" class="btn btn-adm-ghost btn-sm">Lihat Semua (<?= count($pengumuman) ?>) &rarr;</a>
    </div>
    <div class="adm-card-body py-3">
      <div class="d-grid gap-2">
        <?php foreach (array_slice($pengumuman, 0, 2) as $pg): ?>
          <div class="adm-announce-item">
            <div class="adm-announce-main d-flex align-items-center gap-2 min-w-0 flex-grow-1">
              <?= badge_prioritas($pg->prioritas) ?>
              <?php if ((int)$pg->is_read === 0 && (int)$pg->created_by !== (int)$current_user->id): ?>
                <span class="badge bg-danger text-white">Baru</span>
              <?php endif; ?>
              <a href="<?= site_url('admin/pengumuman#pg-' . (int)$pg->id) ?>" class="adm-announce-title fw-semibold text-dark text-decoration-none text-truncate min-w-0"><?= e($pg->judul) ?></a>
            </div>
            <span class="text-muted flex-shrink-0" style="font-size:0.76rem;"><?= e(format_tanggal_indo($pg->created_at)) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php if ($is_masjid): ?>
  <!-- ==================== DASHBOARD ADMIN MASJID (DKM / TAKMIR) ==================== -->
  <?php if (!$my_masjid): ?>
    <div class="alert alert-warning">
      <i class="fa-solid fa-triangle-exclamation me-2"></i>
      Akun Anda belum terhubung ke data Masjid/Mushalla. Hubungi Sekretariat PW DMI Prov Kalteng (0536 123456).
    </div>
  <?php else: ?>
    <?php if (!empty($my_missing_stages)): ?>
      <div class="alert alert-warning border-0 rounded-3 small mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2 shadow-sm">
        <div>
          <div class="fw-bold text-dark"><i class="fa-solid fa-clipboard-check text-warning me-1"></i>Lengkapi Data Wajib Masjid Anda (Tahap 2&ndash;6)!</div>
          <div>Masih belum lengkap: <strong><?= e(implode(', ', $my_missing_stages)) ?></strong>.</div>
        </div>
        <a href="<?= site_url('admin/rumah-ibadah/edit/' . (int)$my_masjid->id) ?>" class="btn btn-adm-cta-bright btn-sm px-3"><i class="fa-solid fa-pen-to-square"></i>Lengkapi Sekarang</a>
      </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="adm-stat-card">
          <div class="adm-stat-top">
            <span class="adm-stat-label">Status Profil Masjid</span>
            <span class="adm-stat-icon teal"><i class="fa-solid fa-mosque"></i></span>
          </div>
          <div class="my-1"><?= badge_verifikasi($my_masjid->status_verifikasi) ?></div>
          <div class="adm-stat-foot">Kode: <code><?= e($my_masjid->kode_registrasi) ?></code></div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="adm-stat-card">
          <div class="adm-stat-top">
            <span class="adm-stat-label">Data SDM &amp; Marbot</span>
            <span class="adm-stat-icon blue"><i class="fa-solid fa-people-group"></i></span>
          </div>
          <div class="adm-stat-value" data-countup="<?= (int)$my_sdm_count ?>"><?= format_angka($my_sdm_count) ?></div>
          <div class="adm-stat-foot"><a href="<?= site_url('admin/sdm') ?>">Kelola / Impor SDM &rarr;</a></div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="adm-stat-card">
          <div class="adm-stat-top">
            <span class="adm-stat-label">Saldo Buku Kas</span>
            <span class="adm-stat-icon gold"><i class="fa-solid fa-wallet"></i></span>
          </div>
          <div class="adm-stat-value" style="font-size:1.38rem;"><?= format_rupiah($my_kas ? $my_kas['saldo'] : 0) ?></div>
          <div class="adm-stat-foot"><a href="<?= site_url('admin/kas') ?>">Catat Pemasukan / Keluar &rarr;</a></div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="adm-stat-card">
          <div class="adm-stat-top">
            <span class="adm-stat-label">Pengajuan Masjid</span>
            <span class="adm-stat-icon slate"><i class="fa-solid fa-file-arrow-up"></i></span>
          </div>
          <div class="adm-stat-value" data-countup="<?= count($my_pengajuan) ?>"><?= count($my_pengajuan) ?></div>
          <div class="adm-stat-foot"><a href="<?= site_url('admin/pengajuan') ?>">Lihat Status &amp; LPJ &rarr;</a></div>
        </div>
      </div>
    </div>

    <!-- Akses Cepat Pengelola Masjid -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <a href="<?= site_url('admin/masjid-saya') ?>" class="adm-quick-tile">
          <span class="adm-stat-icon teal"><i class="fa-solid fa-mosque"></i></span>
          <div class="min-w-0">
            <div class="fw-bold small text-truncate">Profil &amp; Legalitas</div>
            <div class="text-muted text-truncate" style="font-size:0.75rem;">Identitas, foto &amp; SK</div>
          </div>
        </a>
      </div>
      <div class="col-6 col-lg-3">
        <a href="<?= site_url('admin/sdm/tambah') ?>" class="adm-quick-tile">
          <span class="adm-stat-icon blue"><i class="fa-solid fa-user-plus"></i></span>
          <div class="min-w-0">
            <div class="fw-bold small text-truncate">Tambah SDM / Marbot</div>
            <div class="text-muted text-truncate" style="font-size:0.75rem;">Imam, takmir &amp; kaum</div>
          </div>
        </a>
      </div>
      <div class="col-6 col-lg-3">
        <a href="<?= site_url('admin/kas') ?>" class="adm-quick-tile">
          <span class="adm-stat-icon gold"><i class="fa-solid fa-coins"></i></span>
          <div class="min-w-0">
            <div class="fw-bold small text-truncate">Catat Kas Masjid</div>
            <div class="text-muted text-truncate" style="font-size:0.75rem;">Infak &amp; pengeluaran</div>
          </div>
        </a>
      </div>
      <div class="col-6 col-lg-3">
        <a href="<?= site_url('admin/kegiatan') ?>" class="adm-quick-tile">
          <span class="adm-stat-icon emerald"><i class="fa-solid fa-calendar-plus"></i></span>
          <div class="min-w-0">
            <div class="fw-bold small text-truncate">Jadwal &amp; Khutbah</div>
            <div class="text-muted text-truncate" style="font-size:0.75rem;">Agenda rutin masjid</div>
          </div>
        </a>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-lg-6">
        <div class="adm-card h-100">
          <div class="adm-card-head">
            <h2 class="adm-card-title"><i class="fa-solid fa-file-arrow-up text-success"></i>Pengajuan &amp; Bantuan Terbaru</h2>
            <a href="<?= site_url('admin/pengajuan/tambah') ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-plus"></i>Ajukan Baru</a>
          </div>
          <div class="adm-card-body">
            <?php if (empty($my_pengajuan)): ?>
              <div class="adm-empty">
                <div class="adm-empty-icon"><i class="fa-regular fa-folder-open"></i></div>
                <div class="fw-semibold text-dark small mb-1">Belum ada pengajuan tercatat</div>
                <div class="small">Ajukan proposal program, bantuan, atau rekomendasi secara daring.</div>
              </div>
            <?php else: ?>
              <div class="d-grid gap-2">
                <?php foreach ($my_pengajuan as $pj): ?>
                  <a href="<?= site_url('admin/pengajuan/tinjau/' . (int)$pj->id) ?>" class="adm-ticket-item">
                    <div class="adm-ticket-head">
                      <code><?= e($pj->kode_tiket) ?></code>
                      <?= badge_pengajuan($pj->status) ?>
                    </div>
                    <div class="adm-ticket-title"><?= e($pj->judul) ?></div>
                    <div class="adm-ticket-meta"><?= e($pj->kategori) ?> &bull; <?= e(format_tanggal_indo($pj->created_at)) ?></div>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="adm-card h-100">
          <div class="adm-card-head">
            <h2 class="adm-card-title"><i class="fa-solid fa-calendar-days" style="color:var(--adm-warning);"></i>Jadwal Kegiatan &amp; Khutbah</h2>
            <a href="<?= site_url('admin/kegiatan') ?>" class="btn btn-adm-ghost btn-sm">Kelola</a>
          </div>
          <div class="adm-card-body">
            <?php if (empty($my_kegiatan)): ?>
              <div class="adm-empty">
                <div class="adm-empty-icon"><i class="fa-regular fa-calendar"></i></div>
                <div class="fw-semibold text-dark small mb-1">Belum ada jadwal kegiatan</div>
                <div class="small">Tambahkan jadwal khutbah Jumat atau kajian rutin masjid.</div>
              </div>
            <?php else: ?>
              <div class="d-grid gap-2">
                <?php foreach ($my_kegiatan as $kg): $kst = kegiatan_status_info($kg->tanggal, $kg->waktu); ?>
                  <div class="adm-ticket-item">
                    <div class="adm-ticket-head">
                      <div class="d-flex flex-wrap gap-1 align-items-center">
                        <span class="badge bg-success-subtle text-success border"><?= e($kg->kategori) ?></span>
                        <?= $kst['badge'] ?>
                      </div>
                      <span class="text-muted" style="font-size:0.76rem;"><i class="fa-regular fa-calendar me-1"></i><?= e(format_tanggal_indo($kg->tanggal)) ?></span>
                    </div>
                    <div class="adm-ticket-title"><?= e($kg->judul) ?></div>
                    <?php if ($kg->penceramah || $kg->waktu): ?>
                      <div class="adm-ticket-meta">
                        <?= $kg->penceramah ? 'Pengisi: ' . e($kg->penceramah) : '' ?>
                        <?= ($kg->penceramah && $kg->waktu) ? ' &bull; ' : '' ?>
                        <?= $kg->waktu ? e($kg->waktu) : '' ?>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

<?php elseif ($is_kab): ?>
  <!-- ==================== DASHBOARD PD DMI KAB/KOTA ==================== -->
  <?php if (!empty($pengajuan_baru)): ?>
    <div class="alert alert-warning small d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
        <i class="fa-solid fa-bell me-2 text-danger"></i>
        Terdapat <strong class="text-danger"><?= (int)$pengajuan_baru ?> pengajuan baru</strong> dari Masjid/Mushalla di wilayah <strong><?= e($current_user->kabupaten_nama) ?></strong> yang menunggu pemeriksaan Anda.
      </div>
      <a href="<?= site_url('admin/pengajuan?tahap=kabkota') ?>" class="btn btn-adm-primary btn-sm">Periksa Pengajuan &rarr;</a>
    </div>
  <?php endif; ?>

  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="adm-stat-card">
        <div class="adm-stat-top">
          <span class="adm-stat-label">Masjid Terdata</span>
          <span class="adm-stat-icon teal"><i class="fa-solid fa-mosque"></i></span>
        </div>
        <div class="adm-stat-value" data-countup="<?= (int)$stats_all['total_masjid'] ?>"><?= format_angka($stats_all['total_masjid']) ?></div>
        <div class="adm-stat-foot">Wilayah <?= e($current_user->kabupaten_nama) ?></div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="adm-stat-card">
        <div class="adm-stat-top">
          <span class="adm-stat-label">Mushalla Terdata</span>
          <span class="adm-stat-icon gold"><i class="fa-solid fa-star-and-crescent"></i></span>
        </div>
        <div class="adm-stat-value" data-countup="<?= (int)$stats_all['total_mushalla'] ?>"><?= format_angka($stats_all['total_mushalla']) ?></div>
        <div class="adm-stat-foot">Terverifikasi: <strong><?= format_angka($stats_approved['total_mushalla']) ?></strong></div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="adm-stat-card">
        <div class="adm-stat-top">
          <span class="adm-stat-label">Kondisi Perlu Renovasi</span>
          <span class="adm-stat-icon slate"><i class="fa-solid fa-screwdriver-wrench"></i></span>
        </div>
        <div class="adm-stat-value" data-countup="<?= (int)($stats_all['kondisi_ringan'] + $stats_all['kondisi_berat']) ?>"><?= format_angka($stats_all['kondisi_ringan'] + $stats_all['kondisi_berat']) ?></div>
        <div class="adm-stat-foot">Ringan: <?= (int)$stats_all['kondisi_ringan'] ?> &bull; Berat: <?= (int)$stats_all['kondisi_berat'] ?></div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="adm-stat-card">
        <div class="adm-stat-top">
          <span class="adm-stat-label">Pengajuan Masuk Wilayah</span>
          <span class="adm-stat-icon blue"><i class="fa-solid fa-share-from-square"></i></span>
        </div>
        <div class="adm-stat-value" data-countup="<?= (int)($kab_pengajuan ? $kab_pengajuan['total'] : 0) ?>"><?= format_angka($kab_pengajuan ? $kab_pengajuan['total'] : 0) ?></div>
        <div class="adm-stat-foot"><a href="<?= site_url('admin/pengajuan') ?>">Verifikasi &amp; Teruskan &rarr;</a></div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="adm-card h-100">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-chart-column text-success"></i><?= e($chart_title) ?></h2>
        </div>
        <div class="adm-card-body">
          <div style="position:relative; height:300px;"><canvas id="admBarChart"></canvas></div>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="adm-card h-100">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-table-list text-success"></i>Rekap per Kecamatan</h2>
          <a href="<?= site_url('admin/laporan') ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-lines"></i>Lihat Laporan</a>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle adm-table mb-0 small">
            <thead>
              <tr>
                <th>Kecamatan</th>
                <th class="text-end">Masjid</th>
                <th class="text-end">Mushalla</th>
                <th class="text-end">Layak</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($kab_agg_rows)): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada data kecamatan.</td></tr>
              <?php else: foreach ($kab_agg_rows as $ar): ?>
                <tr>
                  <td class="fw-semibold text-dark"><?= e($ar->kecamatan_nama) ?></td>
                  <td class="text-end tabular-nums"><?= (int)$ar->total_masjid ?></td>
                  <td class="text-end tabular-nums"><?= (int)$ar->total_mushalla ?></td>
                  <td class="text-end tabular-nums fw-bold" style="color:var(--adm-success);"><?= (int)$ar->kondisi_layak ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php else: ?>
  <!-- ==================== DASHBOARD ADMIN PROV. (PW DMI PROV KALTENG) ==================== -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="adm-stat-card">
        <div class="adm-stat-top">
          <span class="adm-stat-label">Total Masjid &amp; Mushalla</span>
          <span class="adm-stat-icon teal"><i class="fa-solid fa-mosque"></i></span>
        </div>
        <div class="adm-stat-value" data-countup="<?= (int)$stats_all['total_semua'] ?>"><?= format_angka($stats_all['total_semua']) ?></div>
        <div class="adm-stat-foot">Masjid: <strong class="text-dark"><?= format_angka($stats_all['total_masjid']) ?></strong> &bull; Mushalla: <strong class="text-dark"><?= format_angka($stats_all['total_mushalla']) ?></strong></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="adm-stat-card">
        <div class="adm-stat-top">
          <span class="adm-stat-label">Pengurus &amp; Marbot Masjid</span>
          <span class="adm-stat-icon slate"><i class="fa-solid fa-people-group"></i></span>
        </div>
        <div class="adm-stat-value" data-countup="<?= (int)$sys_counts['sdm'] ?>"><?= format_angka($sys_counts['sdm']) ?></div>
        <div class="adm-stat-foot">Akun User Terdaftar: <strong class="text-dark"><?= (int)$sys_counts['users'] ?></strong></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="adm-stat-card">
        <div class="adm-stat-top">
          <span class="adm-stat-label">Antrean Verifikasi</span>
          <span class="adm-stat-icon gold"><i class="fa-solid fa-clipboard-check"></i></span>
        </div>
        <div class="adm-stat-value" data-countup="<?= (int)$stats_all['status_menunggu'] ?>"><?= format_angka($stats_all['status_menunggu']) ?></div>
        <div class="adm-stat-foot"><a href="<?= site_url('admin/rumah-ibadah#secVerifikasi') ?>">Tinjau antrean &rarr;</a></div>
      </div>
    </div>
  </div>

  <!-- Akses Cepat Admin Prov. -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <a href="<?= site_url('admin/sdm') ?>" class="adm-quick-tile">
        <span class="adm-stat-icon teal"><i class="fa-solid fa-people-group"></i></span>
        <div class="min-w-0">
          <div class="fw-bold small text-truncate">Pengurus &amp; Marbot</div>
          <div class="text-muted text-truncate" style="font-size:0.75rem;">Imam tetap/pengganti &amp; kaum</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-lg-3">
      <a href="<?= site_url('admin/program') ?>" class="adm-quick-tile">
        <span class="adm-stat-icon rose"><i class="fa-brands fa-youtube"></i></span>
        <div class="min-w-0">
          <div class="fw-bold small text-truncate">Tayangan DMI</div>
          <div class="text-muted text-truncate" style="font-size:0.75rem;">Video &amp; YouTube DMI</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-lg-3">
      <a href="<?= site_url('admin/kas') ?>" class="adm-quick-tile">
        <span class="adm-stat-icon emerald"><i class="fa-solid fa-wallet"></i></span>
        <div class="min-w-0">
          <div class="fw-bold small text-truncate">Kas Keuangan</div>
          <div class="text-muted text-truncate" style="font-size:0.75rem;">Rekap kas masjid &amp; mushalla</div>
        </div>
      </a>
    </div>
    <div class="col-6 col-lg-3">
      <a href="<?= site_url('admin/tulisan') ?>" class="adm-quick-tile">
        <span class="adm-stat-icon gold"><i class="fa-solid fa-book-open"></i></span>
        <div class="min-w-0">
          <div class="fw-bold small text-truncate">Artikel Kemasjidan</div>
          <div class="text-muted text-truncate" style="font-size:0.75rem;">Kelola artikel publik</div>
        </div>
      </a>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="adm-card h-100">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-chart-column text-success"></i><?= e($chart_title) ?></h2>
          <a href="<?= site_url('admin/laporan') ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-lines"></i>Laporan Lengkap</a>
        </div>
        <div class="adm-card-body">
          <div style="position:relative; height:320px;"><canvas id="admBarChart"></canvas></div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="adm-card h-100 bg-white">
        <div class="adm-card-head bg-white">
          <h2 class="adm-card-title"><i class="fa-solid fa-inbox text-primary"></i>Pengajuan Masuk dari Kab/Kota</h2>
          <span class="badge bg-primary-subtle text-primary border"><?= format_angka($pengajuan_open) ?> Masuk</span>
        </div>
        <div class="adm-card-body">
          <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3 border bg-light small mb-3">
            <span class="text-muted">Total Pengajuan Masuk Provinsi</span>
            <a href="<?= site_url('admin/pengajuan') ?>" class="fw-bold text-decoration-none">Proses Semua (<strong class="tabular-nums"><?= format_angka($pengajuan_open) ?></strong>) &rarr;</a>
          </div>
          <?php if (empty($open_tickets)): ?>
            <div class="adm-empty">
              <div class="adm-empty-icon"><i class="fa-regular fa-circle-check"></i></div>
              <div class="fw-semibold text-dark small mb-1">Semua pengajuan telah diproses</div>
              <div class="small">Tidak ada pengajuan baru menunggu tinjauan saat ini.</div>
            </div>
          <?php else: ?>
            <div class="d-grid gap-2">
              <?php foreach ($open_tickets as $tk): ?>
                <a href="<?= site_url('admin/pengajuan/tinjau/' . (int)$tk->id) ?>" class="adm-ticket-item bg-white">
                  <div class="adm-ticket-head">
                    <code><?= e($tk->kode_tiket) ?></code>
                    <?= badge_pengajuan($tk->status) ?>
                  </div>
                  <div class="adm-ticket-title"><?= e($tk->judul) ?></div>
                  <div class="adm-ticket-meta"><i class="fa-solid fa-mosque me-1"></i><?= e($tk->nama_masjid) ?></div>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php if (!$is_masjid):
$page_script = '<script>
$(function() {
  var el = document.getElementById("admBarChart");
  if (el) {
    new Chart(el, {
      type: "bar",
      data: {
        labels: ' . json_encode($chart_labels) . ',
        datasets: [
          {
            label: "Masjid",
            data: ' . json_encode($chart_masjid) . ',
            backgroundColor: "#00695c",
            hoverBackgroundColor: "#004d40",
            borderRadius: 6,
            maxBarThickness: 28
          },
          {
            label: "Mushalla",
            data: ' . json_encode($chart_mushalla) . ',
            backgroundColor: "#d99212",
            hoverBackgroundColor: "#b4760a",
            borderRadius: 6,
            maxBarThickness: 28
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: "index", intersect: false },
        plugins: {
          legend: {
            position: "top",
            align: "end",
            labels: {
              usePointStyle: true,
              pointStyle: "circle",
              padding: 16,
              color: "#334155",
              font: { family: "Plus Jakarta Sans, sans-serif", size: 12, weight: "600" }
            }
          },
          tooltip: {
            backgroundColor: "#0f172a",
            titleFont: { family: "Plus Jakarta Sans, sans-serif", size: 12, weight: "700" },
            bodyFont: { family: "Plus Jakarta Sans, sans-serif", size: 12 },
            padding: 11,
            cornerRadius: 8
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: {
              color: "#475569",
              font: { family: "Plus Jakarta Sans, sans-serif", size: 11 },
              maxRotation: 38,
              minRotation: 0
            }
          },
          y: {
            beginAtZero: true,
            border: { display: false },
            grid: { color: "#e9eef4" },
            ticks: {
              precision: 0,
              color: "#526275",
              font: { family: "Plus Jakarta Sans, sans-serif", size: 11 }
            }
          }
        }
      }
    });
  }
});
</script>';
$this->load->vars(array('page_script' => $page_script));
endif; ?>
