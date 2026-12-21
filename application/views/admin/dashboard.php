<?php
$hour = (int)date('G');
$greeting = ($hour < 11) ? 'Selamat Pagi' : (($hour < 15) ? 'Selamat Siang' : (($hour < 18) ? 'Selamat Sore' : 'Selamat Malam'));
$can_verify = in_array($current_user->role_slug, array('super_admin', 'admin_kabkota'), TRUE);
$pct_approved = $stats_all['total_semua'] > 0
    ? round(($stats_all['status_disetujui'] / $stats_all['total_semua']) * 100)
    : 0;
?>

<!-- Clean Executive Page Header -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <div class="small text-muted fw-semibold mb-1"><?= $greeting ?>, <?= e($current_user->nama_lengkap) ?></div>
    <h1 class="h4 fw-bold mb-0" style="letter-spacing:-0.02em;">Ringkasan Operasional</h1>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= site_url('admin/rumah-ibadah/tambah') ?>" class="btn btn-adm-primary btn-sm px-3 py-2">
      <i class="fa-solid fa-plus me-1"></i>Tambah Masjid / Mushalla
    </a>
    <?php if ($can_verify): ?>
      <a href="<?= site_url('admin/laporan') ?>" class="btn btn-adm-ghost btn-sm px-3 py-2">
        <i class="fa-solid fa-file-export me-1"></i>Export Laporan
      </a>
    <?php endif; ?>
  </div>
</div>

<!-- 4 Clickable Executive KPI Cards -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <a href="<?= site_url('admin/rumah-ibadah') ?>" class="adm-kpi">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <span class="small fw-semibold text-muted">Total Masjid</span>
        <span class="adm-kpi-icon" style="background:#ebf6f4; color:#005f54;"><i class="fa-solid fa-mosque"></i></span>
      </div>
      <div class="adm-kpi-val tabular-nums mb-1"><?= format_angka($stats_all['total_masjid']) ?></div>
      <div class="small text-muted mt-auto">
        <span class="fw-semibold text-success"><?= format_angka($stats_approved['total_masjid']) ?></span> tayang di portal publik
      </div>
    </a>
  </div>

  <div class="col-sm-6 col-xl-3">
    <a href="<?= site_url('admin/rumah-ibadah') ?>" class="adm-kpi">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <span class="small fw-semibold text-muted">Total Mushalla</span>
        <span class="adm-kpi-icon" style="background:#fef7e6; color:#b88212;"><i class="fa-solid fa-star-and-crescent"></i></span>
      </div>
      <div class="adm-kpi-val tabular-nums mb-1"><?= format_angka($stats_all['total_mushalla']) ?></div>
      <div class="small text-muted mt-auto">
        <span class="fw-semibold" style="color:#b88212;"><?= format_angka($stats_approved['total_mushalla']) ?></span> tayang di portal publik
      </div>
    </a>
  </div>

  <div class="col-sm-6 col-xl-3">
    <a href="<?= site_url($can_verify ? 'admin/verifikasi' : 'admin/rumah-ibadah?status=menunggu') ?>" class="adm-kpi">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <span class="small fw-semibold text-muted">Menunggu Verifikasi</span>
        <span class="adm-kpi-icon" style="background:#fffbeb; color:#d97706;"><i class="fa-solid fa-clock"></i></span>
      </div>
      <div class="adm-kpi-val tabular-nums mb-1"><?= format_angka($stats_all['status_menunggu']) ?></div>
      <div class="small text-muted mt-auto">
        <?= $can_verify ? 'Klik untuk meninjau antrean &rarr;' : 'Menunggu persetujuan Kankemenag' ?>
      </div>
    </a>
  </div>

  <div class="col-sm-6 col-xl-3">
    <a href="<?= site_url('admin/permohonan') ?>" class="adm-kpi">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <span class="small fw-semibold text-muted">Tingkat Publikasi</span>
        <span class="adm-kpi-icon" style="background:#f0f9ff; color:#0284c7;"><i class="fa-solid fa-circle-check"></i></span>
      </div>
      <div class="d-flex align-items-baseline gap-2 mb-2">
        <span class="adm-kpi-val tabular-nums"><?= $pct_approved ?>%</span>
        <span class="small text-muted">(<?= format_angka($stats_all['status_disetujui']) ?>/<?= format_angka($stats_all['total_semua']) ?>)</span>
      </div>
      <div class="progress mt-auto" style="height:5px;">
        <div class="progress-bar" style="width:<?= $pct_approved ?>%; background:#005f54;"></div>
      </div>
    </a>
  </div>
</div>

<!-- Chart + Actionable Work Queue -->
<div class="row g-3 mb-4">
  <div class="col-xl-7">
    <div class="card h-100">
      <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h2 class="h6 fw-bold mb-0"><?= e($chart_title) ?></h2>
          <small class="text-muted">Perbandingan jumlah Masjid dan Mushalla pada lingkup akun Anda</small>
        </div>
        <div class="adm-pill-tabs" role="group" aria-label="Mode grafik">
          <button type="button" class="adm-pill-tab active" data-chart-mode="vertical">Vertikal</button>
          <button type="button" class="adm-pill-tab" data-chart-mode="stacked">Bertumpuk</button>
        </div>
      </div>
      <div class="card-body">
        <div style="position:relative; height:310px;">
          <canvas id="adminDashChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabbed Actionable Work Queue -->
  <div class="col-xl-5">
    <div class="card h-100 d-flex flex-column">
      <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="adm-pill-tabs" role="tablist">
          <button class="adm-pill-tab active" data-bs-toggle="tab" data-bs-target="#wqVerif" type="button">
            Verifikasi <span class="badge bg-light text-dark border ms-1"><?= count($pending_items) ?></span>
          </button>
          <button class="adm-pill-tab" data-bs-toggle="tab" data-bs-target="#wqTiket" type="button">
            Permohonan <span class="badge bg-light text-dark border ms-1"><?= count($open_tickets) ?></span>
          </button>
          <button class="adm-pill-tab" data-bs-toggle="tab" data-bs-target="#wqLog" type="button">
            Aktivitas
          </button>
        </div>
      </div>

      <div class="card-body p-0 tab-content flex-grow-1" style="max-height:360px; overflow-y:auto;">
        <!-- Tab 1: Pending Verification -->
        <div class="tab-pane fade show active" id="wqVerif">
          <?php if (empty($pending_items)): ?>
            <div class="text-center py-5 px-3 text-muted small">
              <i class="fa-regular fa-circle-check fa-2x mb-2 text-success opacity-75"></i>
              <div class="fw-semibold text-dark">Semua data sudah diverifikasi</div>
              <div>Tidak ada pengajuan yang menunggu saat ini.</div>
            </div>
          <?php else: ?>
            <div class="list-group list-group-flush">
              <?php foreach (array_slice($pending_items, 0, 6) as $pi): ?>
                <div class="list-group-item px-3 py-3 d-flex justify-content-between align-items-center gap-2">
                  <div class="min-width-0">
                    <div class="fw-semibold text-truncate"><?= e($pi->nama) ?></div>
                    <div class="small text-muted text-truncate">
                      Kec. <?= e($pi->kecamatan_nama) ?>, <?= e($pi->kabupaten_nama) ?>
                    </div>
                  </div>
                  <?php if ($can_verify): ?>
                    <a href="<?= site_url('admin/verifikasi/tinjau/' . (int)$pi->id) ?>" class="btn btn-adm-primary btn-sm flex-shrink-0">Tinjau</a>
                  <?php else: ?>
                    <a href="<?= site_url('admin/rumah-ibadah/detail/' . (int)$pi->id) ?>" class="btn btn-adm-ghost btn-sm flex-shrink-0">Detail</a>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Tab 2: Open Service Requests -->
        <div class="tab-pane fade" id="wqTiket">
          <?php if (empty($open_tickets)): ?>
            <div class="text-center py-5 px-3 text-muted small">
              <i class="fa-solid fa-inbox fa-2x mb-2 opacity-50"></i>
              <div>Belum ada permohonan layanan baru.</div>
            </div>
          <?php else: ?>
            <div class="list-group list-group-flush">
              <?php foreach ($open_tickets as $tk): ?>
                <div class="list-group-item px-3 py-3 d-flex justify-content-between align-items-center gap-2">
                  <div class="min-width-0">
                    <div class="d-flex align-items-center gap-2">
                      <span class="badge-simas-id"><?= e($tk->kode_tiket) ?></span>
                      <span class="badge <?= $tk->tipe === 'bantuan' ? 'badge-simas-gold' : 'badge-simas-emerald' ?>"><?= $tk->tipe === 'bantuan' ? 'Bantuan' : 'Daftar' ?></span>
                    </div>
                    <div class="fw-semibold text-truncate mt-1"><?= e($tk->nama_rumah_ibadah) ?></div>
                    <div class="small text-muted"><?= e($tk->pemohon_nama) ?></div>
                  </div>
                  <a href="<?= site_url('admin/permohonan/tinjau/' . (int)$tk->id) ?>" class="btn btn-adm-ghost btn-sm flex-shrink-0">Proses</a>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Tab 3: Recent Verification Logs -->
        <div class="tab-pane fade" id="wqLog">
          <?php if (empty($recent_logs)): ?>
            <div class="text-center py-5 text-muted small">Belum ada riwayat aktivitas.</div>
          <?php else: ?>
            <div class="list-group list-group-flush">
              <?php foreach ($recent_logs as $lg): ?>
                <a href="<?= site_url('admin/rumah-ibadah/detail/' . (int)$lg->rumah_ibadah_id) ?>" class="list-group-item list-group-item-action px-3 py-2 small">
                  <div class="d-flex justify-content-between align-items-center gap-2">
                    <strong class="text-truncate text-dark"><?= e($lg->rumah_ibadah_nama) ?></strong>
                    <span class="badge bg-light text-secondary border text-uppercase" style="font-size:0.68rem;"><?= e($lg->aksi) ?></span>
                  </div>
                  <div class="text-muted text-truncate"><?= e($lg->catatan) ?></div>
                  <div class="text-muted" style="font-size:0.72rem;"><?= e($lg->actor_nama ?: 'Sistem') ?> &bull; <?= e(format_tanggal_indo($lg->created_at, TRUE)) ?></div>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($current_user->role_slug === 'super_admin' && !empty($sys_counts)): ?>
  <!-- Compact Super Admin Portal Overview Strip -->
  <div class="row g-3">
    <div class="col-6 col-md-3">
      <a href="<?= site_url('admin/users') ?>" class="adm-kpi py-3 flex-row align-items-center justify-content-between">
        <div><div class="small text-muted">Akun Pengguna</div><div class="h5 fw-bold mb-0 tabular-nums"><?= (int)$sys_counts['users'] ?></div></div>
        <i class="fa-solid fa-users-gear text-muted"></i>
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a href="<?= site_url('admin/artikel') ?>" class="adm-kpi py-3 flex-row align-items-center justify-content-between">
        <div><div class="small text-muted">Info Terkini</div><div class="h5 fw-bold mb-0 tabular-nums"><?= (int)$sys_counts['berita'] ?></div></div>
        <i class="fa-solid fa-newspaper text-muted"></i>
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a href="<?= site_url('admin/pesan') ?>" class="adm-kpi py-3 flex-row align-items-center justify-content-between">
        <div><div class="small text-muted">Pesan Belum Dibaca</div><div class="h5 fw-bold mb-0 tabular-nums"><?= (int)$sys_counts['pesan'] ?></div></div>
        <i class="fa-solid fa-envelope text-muted"></i>
      </a>
    </div>
    <div class="col-6 col-md-3">
      <a href="<?= site_url('admin/audit') ?>" class="adm-kpi py-3 flex-row align-items-center justify-content-between">
        <div><div class="small text-muted">Audit Keamanan</div><div class="small fw-semibold" style="color:var(--adm-brand);">Lihat Log &rarr;</div></div>
        <i class="fa-solid fa-shield-halved text-muted"></i>
      </a>
    </div>
  </div>
<?php endif; ?>

<?php
$page_script = '<script>
$(function() {
  var ctx = document.getElementById("adminDashChart");
  if (!ctx) return;

  var dashChart = new Chart(ctx, {
    type: "bar",
    data: {
      labels: ' . json_encode($chart_labels) . ',
      datasets: [
        { label: "Masjid", data: ' . json_encode($chart_masjid) . ', backgroundColor: "#005f54", borderRadius: 5, maxBarThickness: 28 },
        { label: "Mushalla", data: ' . json_encode($chart_mushalla) . ', backgroundColor: "#d99b1e", borderRadius: 5, maxBarThickness: 28 }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: "top", align: "end", labels: { boxWidth: 12, usePointStyle: true, pointStyle: "circle" } }
      },
      scales: {
        x: { grid: { display: false }, stacked: false },
        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: "#eef2f4" }, stacked: false }
      }
    }
  });

  $("[data-chart-mode]").on("click", function() {
    var mode = $(this).data("chart-mode");
    $("[data-chart-mode]").removeClass("active");
    $(this).addClass("active");
    var stacked = (mode === "stacked");
    dashChart.options.scales.x.stacked = stacked;
    dashChart.options.scales.y.stacked = stacked;
    dashChart.update();
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
