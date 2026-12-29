<?php
$tip_masjid = array();
$tip_mushalla = array();
foreach ($tipologis as $t) {
    if ($t->jenis === 'Masjid') {
        $tip_masjid[] = $t;
    } else {
        $tip_mushalla[] = $t;
    }
}
?>

<section class="simas-page-banner">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('statistik') ?>" class="text-warning text-decoration-none">Statistik Kalteng</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page"><?= e($kabupaten->nama) ?></li>
      </ol>
    </nav>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h1 class="h3 fw-bold mb-1">Rekapitulasi Per Kecamatan &mdash; <?= e($kabupaten->nama) ?></h1>
        <p class="small opacity-85 mb-0">Klik nama Kecamatan untuk drill-down hingga tingkat Kelurahan/Desa</p>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= site_url('peta?kabupaten_kota_id=' . (int)$kabupaten->id) ?>" class="btn btn-simas-gold btn-sm">
          <i class="fa-solid fa-map-location-dot me-1"></i>Lihat di Peta
        </a>
        <a href="<?= site_url('statistik') ?>" class="btn btn-outline-light btn-sm">
          <i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Provinsi
        </a>
      </div>
    </div>
  </div>
</section>

<section class="container mt-4">
  <div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
      <h2 class="h6 fw-bold text-success mb-3"><i class="fa-solid fa-chart-column me-2 text-warning"></i>Sebaran Masjid &amp; Mushalla per Kecamatan di <?= e($kabupaten->nama) ?></h2>
      <div style="position:relative; height: 280px;">
        <canvas id="chartKecamatan"></canvas>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0 simas-table-stat text-center small">
          <thead>
            <tr>
              <th rowspan="2" style="width:42px;">No</th>
              <th rowspan="2" class="text-start" style="min-width:190px;">Kecamatan</th>
              <th colspan="<?= count($tip_masjid) + 1 ?>">Tipologi Masjid</th>
              <th colspan="<?= count($tip_mushalla) + 1 ?>" style="background-color:#B38E1D; color:#0A3822;">Tipologi Mushalla</th>
              <th rowspan="2">Grand Total</th>
            </tr>
            <tr>
              <?php foreach ($tip_masjid as $tm): ?>
                <th><?= e(str_replace('Masjid ', '', $tm->nama)) ?></th>
              <?php endforeach; ?>
              <th class="bg-success">Jml Masjid</th>
              <?php foreach ($tip_mushalla as $tmu): ?>
                <th style="background-color:#D4AF37; color:#0A3822;"><?= e(str_replace('Mushalla ', '', $tmu->nama)) ?></th>
              <?php endforeach; ?>
              <th style="background-color:#B38E1D; color:#0A3822;">Jml Mushalla</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $col_totals = array();
            $g_masjid = 0; $g_mushalla = 0; $g_all = 0;
            foreach ($tipologis as $t) { $col_totals[(int)$t->id] = 0; }
            foreach ($rows as $idx => $r):
              $g_masjid += $r['total_masjid'];
              $g_mushalla += $r['total_mushalla'];
              $g_all += $r['total_semua'];
            ?>
              <tr>
                <td><?= $idx + 1 ?></td>
                <td class="text-start">
                  <a href="<?= site_url('statistik/kecamatan/' . (int)$r['id']) ?>" class="fw-bold text-success text-decoration-none d-inline-flex align-items-start gap-2">
                    <i class="fa-solid fa-chevron-right small text-warning flex-shrink-0" style="margin-top:0.26rem;"></i>
                    <span>Kec. <?= e($r['nama']) ?></span>
                  </a>
                </td>
                <?php foreach ($tip_masjid as $tm):
                  $v = isset($r['tipologi'][(int)$tm->id]) ? (int)$r['tipologi'][(int)$tm->id] : 0;
                  $col_totals[(int)$tm->id] += $v;
                ?>
                  <td><?= $v ?></td>
                <?php endforeach; ?>
                <td class="fw-bold bg-success-subtle text-success"><?= $r['total_masjid'] ?></td>
                <?php foreach ($tip_mushalla as $tmu):
                  $v = isset($r['tipologi'][(int)$tmu->id]) ? (int)$r['tipologi'][(int)$tmu->id] : 0;
                  $col_totals[(int)$tmu->id] += $v;
                ?>
                  <td><?= $v ?></td>
                <?php endforeach; ?>
                <td class="fw-bold" style="background:#FFF8E1; color:#8A6D0B;"><?= $r['total_mushalla'] ?></td>
                <td class="fw-bold bg-light"><?= $r['total_semua'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot class="table-light fw-bold">
            <tr>
              <td colspan="2" class="text-end text-success">TOTAL <?= e(strtoupper($kabupaten->nama)) ?></td>
              <?php foreach ($tip_masjid as $tm): ?>
                <td><?= $col_totals[(int)$tm->id] ?></td>
              <?php endforeach; ?>
              <td class="bg-success text-white"><?= $g_masjid ?></td>
              <?php foreach ($tip_mushalla as $tmu): ?>
                <td><?= $col_totals[(int)$tmu->id] ?></td>
              <?php endforeach; ?>
              <td style="background:#D4AF37; color:#0A3822;"><?= $g_mushalla ?></td>
              <td class="bg-dark text-warning"><?= $g_all ?></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</section>

<?php
$kc_labels = array();
$kc_masjid = array();
$kc_mushalla = array();
foreach ($rows as $r) {
    $kc_labels[] = $r['nama'];
    $kc_masjid[] = $r['total_masjid'];
    $kc_mushalla[] = $r['total_mushalla'];
}
$page_script = '<script>
$(function() {
  new Chart(document.getElementById("chartKecamatan"), {
    type: "bar",
    data: {
      labels: ' . json_encode($kc_labels) . ',
      datasets: [
        { label: "Masjid", data: ' . json_encode($kc_masjid) . ', backgroundColor: "#198754", borderRadius: 4 },
        { label: "Mushalla", data: ' . json_encode($kc_mushalla) . ', backgroundColor: "#D4AF37", borderRadius: 4 }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
