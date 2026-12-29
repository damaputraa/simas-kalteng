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

<!-- Banner -->
<section class="simas-page-banner">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Statistik Provinsi Kalimantan Tengah</li>
      </ol>
    </nav>
    <h1 class="h3 fw-bold mb-1">Statistik Rekapitulasi Masjid &amp; Mushalla Kalimantan Tengah</h1>
    <p class="small opacity-85 mb-0">Klik nama <strong>Kabupaten / Kota</strong> pada tabel untuk melihat rincian drill-down per Kecamatan hingga Kelurahan/Desa</p>
  </div>
</section>

<section class="container mt-4">
  <!-- Charts Row -->
  <?php
    $cst_bar = card_enabled('card_pub_st_bar', 'public');
    $cst_pie = card_enabled('card_pub_st_pie', 'public');
    $cst_tbl = card_enabled('card_pub_st_tabel', 'public');
  ?>
  <?php if ($cst_bar || $cst_pie): ?>
  <div class="row g-4 mb-4">
    <?php if ($cst_bar): ?>
    <div class="<?= $cst_pie ? 'col-lg-8' : 'col-12' ?>">
      <div class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-4">
          <h2 class="h6 fw-bold text-success mb-3"><i class="fa-solid fa-chart-column me-2 text-warning"></i>Grafik Jumlah Masjid &amp; Mushalla per Kabupaten/Kota</h2>
          <div style="position:relative; height: 310px;">
            <canvas id="statBarKab"></canvas>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
    <?php if ($cst_pie): ?>
    <div class="<?= $cst_bar ? 'col-lg-4' : 'col-12' ?>">
      <div class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-4 d-flex flex-column">
          <h2 class="h6 fw-bold text-success mb-3"><i class="fa-solid fa-chart-pie me-2 text-warning"></i>Komposisi Masjid vs Mushalla</h2>
          <div class="flex-grow-1 d-flex align-items-center justify-content-center" style="position:relative; height: 240px;">
            <canvas id="statPieJenis"></canvas>
          </div>
          <div class="text-center small text-muted mt-2">
            Total Terverifikasi: <strong class="text-success"><?= format_angka($stats['total_semua']) ?></strong> Rumah Ibadah
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <!-- Inline Drill-Down Preview Box (Populated via AJAX when clicking a Kab/Kota row) -->
  <div id="drilldownPreviewCard" class="card border-0 shadow-sm rounded-4 mb-4 d-none border-start border-4 border-success">
    <div class="card-header bg-success-subtle d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <span class="badge bg-success me-2">Drill-Down Kecamatan</span>
        <strong id="drilldownTitle" class="text-success"></strong>
      </div>
      <div class="d-flex gap-2">
        <a id="drilldownFullLink" href="#" class="btn btn-simas-emerald btn-sm">Buka Halaman Rincian Penuh &rarr;</a>
        <button type="button" id="btnCloseDrilldown" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-xmark"></i></button>
      </div>
    </div>
    <div class="card-body p-3">
      <div class="table-responsive" id="drilldownTableWrap"></div>
    </div>
  </div>

  <!-- Main Cross-Tabulation Rekap Table per 14 Kabupaten/Kota -->
  <?php if ($cst_tbl): ?>
  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h2 class="h6 fw-bold text-success mb-0">
          <i class="fa-solid fa-table me-2 text-warning"></i>Rekapitulasi Tipologi per Kabupaten / Kota se-Kalimantan Tengah
        </h2>
        <small class="text-muted">Klik baris Kabupaten/Kota (misal: <strong>Kota Palangka Raya</strong>) untuk drill-down ke tingkat Kecamatan</small>
      </div>
      <a href="<?= site_url('peta') ?>" class="btn btn-outline-success btn-sm">
        <i class="fa-solid fa-map me-1"></i>Lihat di Peta
      </a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0 simas-table-stat text-center small">
          <thead>
            <tr>
              <th rowspan="2" style="width:42px;">No</th>
              <th rowspan="2" class="text-start" style="min-width:205px;">Kabupaten / Kota</th>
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
            $grand_masjid = 0;
            $grand_mushalla = 0;
            $grand_all = 0;
            foreach ($tipologis as $t) {
                $col_totals[(int)$t->id] = 0;
            }
            foreach ($rows as $idx => $r):
              $grand_masjid   += $r['total_masjid'];
              $grand_mushalla += $r['total_mushalla'];
              $grand_all      += $r['total_semua'];
            ?>
              <tr class="simas-drilldown-row" data-kab-id="<?= (int)$r['id'] ?>" data-kab-name="<?= e($r['nama']) ?>">
                <td><?= $idx + 1 ?></td>
                <td class="text-start">
                  <div class="d-flex justify-content-between align-items-start gap-2">
                    <a href="<?= site_url('statistik/kabupaten/' . (int)$r['id']) ?>" class="fw-bold text-success text-decoration-none drilldown-link d-inline-flex align-items-start gap-2" data-kab-id="<?= (int)$r['id'] ?>">
                      <i class="fa-solid fa-chevron-right small text-warning flex-shrink-0" style="margin-top:0.26rem;"></i>
                      <span><?= e($r['nama']) ?></span>
                    </a>
                    <span class="badge bg-light text-muted border flex-shrink-0"><?= e($r['kode']) ?></span>
                  </div>
                </td>
                <?php foreach ($tip_masjid as $tm):
                  $v = isset($r['tipologi'][(int)$tm->id]) ? (int)$r['tipologi'][(int)$tm->id] : 0;
                  $col_totals[(int)$tm->id] += $v;
                ?>
                  <td class="<?= $v > 0 ? 'fw-semibold text-dark' : 'text-muted' ?>"><?= $v ?></td>
                <?php endforeach; ?>
                <td class="fw-bold bg-success-subtle text-success"><?= $r['total_masjid'] ?></td>

                <?php foreach ($tip_mushalla as $tmu):
                  $v = isset($r['tipologi'][(int)$tmu->id]) ? (int)$r['tipologi'][(int)$tmu->id] : 0;
                  $col_totals[(int)$tmu->id] += $v;
                ?>
                  <td class="<?= $v > 0 ? 'fw-semibold text-dark' : 'text-muted' ?>"><?= $v ?></td>
                <?php endforeach; ?>
                <td class="fw-bold" style="background:#FFF8E1; color:#8A6D0B;"><?= $r['total_mushalla'] ?></td>

                <td class="fw-bold text-dark bg-light"><?= $r['total_semua'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot class="table-light fw-bold">
            <tr>
              <td colspan="2" class="text-end text-success">TOTAL PROVINSI KALIMANTAN TENGAH</td>
              <?php foreach ($tip_masjid as $tm): ?>
                <td><?= format_angka($col_totals[(int)$tm->id]) ?></td>
              <?php endforeach; ?>
              <td class="bg-success text-white"><?= format_angka($grand_masjid) ?></td>
              <?php foreach ($tip_mushalla as $tmu): ?>
                <td><?= format_angka($col_totals[(int)$tmu->id]) ?></td>
              <?php endforeach; ?>
              <td style="background:#D4AF37; color:#0A3822;"><?= format_angka($grand_mushalla) ?></td>
              <td class="bg-dark text-warning"><?= format_angka($grand_all) ?></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Apresiasi & Gamifikasi Masjid (Data Terlengkap & Pelaporan Kas Rutin - Gambar 4) -->
  <?php if (!empty($public_gamifikasi_enabled) && !empty($gamifikasi_top)): ?>
  <div class="card border-0 shadow-sm rounded-4 mt-4 simas-award-section">
    <div class="card-header bg-transparent border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle mb-1"><i class="fa-solid fa-trophy me-1"></i>Apresiasi Transparansi &amp; Kelengkapan Data</span>
        <h2 class="h6 fw-bold text-success mb-0">Peringkat Masjid Terbaik PW DMI Prov Kalteng</h2>
        <small class="text-muted">Penghargaan bagi pengurus masjid yang aktif melengkapi profil, dokumentasi, struktur SDM, dan pelaporan buku kas rutin.</small>
      </div>
    </div>
    <div class="card-body p-3 p-md-4">
      <div class="row g-3 g-lg-4">
        <?php foreach ($gamifikasi_top as $gidx => $gm):
          $rk_cls = ($gidx === 0) ? 'rank-1' : (($gidx === 1) ? 'rank-2' : (($gidx === 2) ? 'rank-3' : ''));
          $rk_bg  = ($gidx === 0) ? 'linear-gradient(135deg,#f59e0b,#d97706); color:#fff;' : (($gidx === 1) ? 'linear-gradient(135deg,#0d9488,#0f766e); color:#fff;' : (($gidx === 2) ? 'linear-gradient(135deg,#ea580c,#c2410c); color:#fff;' : 'background:#0f172a; color:#fff;'));
          $rk_ico = ($gidx === 0) ? 'fa-crown' : 'fa-medal';
          $has_foto = !empty($gm->cnt_foto) && (int)$gm->cnt_foto > 0;
          $has_sdm  = !empty($gm->cnt_sdm) && (int)$gm->cnt_sdm > 0;
          $has_kas  = !empty($gm->cnt_kas) && (int)$gm->cnt_kas > 0;
          $has_keg  = !empty($gm->cnt_keg) && (int)$gm->cnt_keg > 0;
          $bar_w    = max(6, (int)$gm->skor_kelengkapan);
        ?>
          <div class="col-md-6 col-lg-3">
            <a href="<?= e(masjid_public_url($gm)) ?>" class="simas-award-card <?= $rk_cls ?>">
              <div class="simas-award-banner">
                <img src="<?= e(foto_url($gm->foto_utama)) ?>" alt="<?= e($gm->nama) ?>" loading="lazy">
                <span class="simas-award-rank-pill" style="<?= $rk_bg ?>">
                  <i class="fa-solid <?= $rk_ico ?>"></i>#<?= $gidx + 1 ?>
                </span>
                <span class="simas-award-score-pill"><?= (int)$gm->skor_kelengkapan ?>%</span>
              </div>
              <div class="p-3 d-flex flex-column flex-grow-1">
                <div class="fw-bold text-dark small mb-1 text-truncate" title="<?= e($gm->nama) ?>"><?= e($gm->nama) ?></div>
                <div class="text-muted mb-2 text-truncate" style="font-size:0.74rem;"><i class="fa-solid fa-location-dot me-1 text-success"></i><?= e($gm->kabupaten_nama) ?></div>
                <div class="progress mb-2" style="height:6px; border-radius:99px;"><div class="progress-bar" style="width:<?= $bar_w ?>%; border-radius:99px; background:linear-gradient(90deg,#0d9488,#f59e0b);"></div></div>
                <div class="d-flex flex-wrap gap-1 mb-2">
                  <span class="simas-award-chip <?= $has_foto ? 'is-done' : 'is-pending' ?>"><i class="fa-solid <?= $has_foto ? 'fa-check' : 'fa-minus' ?>"></i>Foto</span>
                  <span class="simas-award-chip <?= $has_sdm ? 'is-done' : 'is-pending' ?>"><i class="fa-solid <?= $has_sdm ? 'fa-check' : 'fa-minus' ?>"></i>SDM</span>
                  <span class="simas-award-chip <?= $has_kas ? 'is-done' : 'is-pending' ?>"><i class="fa-solid <?= $has_kas ? 'fa-check' : 'fa-minus' ?>"></i>Kas</span>
                  <span class="simas-award-chip <?= $has_keg ? 'is-done' : 'is-pending' ?>"><i class="fa-solid <?= $has_keg ? 'fa-check' : 'fa-minus' ?>"></i>Agenda</span>
                </div>
                <?php if (!empty($gm->badges)): ?>
                  <div class="d-flex flex-wrap gap-1 pt-2 mt-auto border-top">
                    <?php foreach ($gm->badges as $bd): ?>
                      <span class="badge rounded-pill border <?= e($bd['cls']) ?>" style="font-size:0.67rem;"><i class="<?= e($bd['icon']) ?> me-1"></i><?= e($bd['label']) ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>
</section>

<?php
$labels = array();
$d_masjid = array();
$d_mushalla = array();
foreach ($chart_kab as $ck) {
    $labels[] = str_replace('Kabupaten ', 'Kab. ', $ck->nama);
    $d_masjid[] = (int)$ck->total_masjid;
    $d_mushalla[] = (int)$ck->total_mushalla;
}
$page_script = '<script>
$(function() {
  var elBar = document.getElementById("statBarKab");
  if (elBar) {
    new Chart(elBar, {
      type: "bar",
      data: {
        labels: ' . json_encode($labels) . ',
        datasets: [
          { label: "Masjid", data: ' . json_encode($d_masjid) . ', backgroundColor: "#198754", borderRadius: 4 },
          { label: "Mushalla", data: ' . json_encode($d_mushalla) . ', backgroundColor: "#D4AF37", borderRadius: 4 }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  }

  var elPie = document.getElementById("statPieJenis");
  if (elPie) {
    new Chart(elPie, {
      type: "doughnut",
      data: {
        labels: ["Masjid", "Mushalla"],
        datasets: [{
          data: [' . (int)$stats['total_masjid'] . ', ' . (int)$stats['total_mushalla'] . '],
          backgroundColor: ["#0F5132", "#D4AF37"],
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: "bottom" } }
      }
    });
  }

  function loadDrilldown(kabId, kabName) {
    var $card = $("#drilldownPreviewCard");
    $card.removeClass("d-none");
    $("#drilldownTitle").text("Rekap Per Kecamatan — " + kabName);
    $("#drilldownFullLink").attr("href", SimasApp.baseUrl + "statistik/kabupaten/" + kabId);
    $("#drilldownTableWrap").html("<div class=\"text-center py-3 text-muted\"><i class=\"fa-solid fa-spinner fa-spin me-2\"></i>Memuat rekap kecamatan...</div>");
    $("html, body").animate({ scrollTop: $card.offset().top - 90 }, 300);

    $.getJSON(SimasApp.baseUrl + "api/statistik/drilldown/" + kabId).done(function(res) {
      if (!res || !res.ok) return;
      var html = "<table class=\"table table-sm table-bordered table-hover align-middle mb-0 small text-center\">" +
        "<thead class=\"table-success\"><tr><th>No</th><th class=\"text-start\">Kecamatan</th><th>Total Masjid</th><th>Total Mushalla</th><th>Grand Total</th><th>Aksi</th></tr></thead><tbody>";
      var rows = res.rows || [];
      for (var i = 0; i < rows.length; i++) {
        var r = rows[i];
        html += "<tr>" +
          "<td>" + (i + 1) + "</td>" +
          "<td class=\"text-start fw-semibold\"><a class=\"text-success text-decoration-none\" href=\"" + SimasApp.baseUrl + "statistik/kecamatan/" + r.id + "\">" + SimasApp.escapeHtml(r.nama) + "</a></td>" +
          "<td class=\"fw-bold text-success\">" + r.total_masjid + "</td>" +
          "<td class=\"fw-bold text-warning\">" + r.total_mushalla + "</td>" +
          "<td class=\"fw-bold\">" + r.total_semua + "</td>" +
          "<td><a class=\"btn btn-outline-success btn-sm py-0 px-2\" href=\"" + SimasApp.baseUrl + "profil/cari?kabupaten_kota_id=" + kabId + "&kecamatan_id=" + r.id + "\">Lihat Data</a></td>" +
          "</tr>";
      }
      html += "</tbody></table>";
      $("#drilldownTableWrap").html(html);
    });
  }

  $(".simas-drilldown-row").on("click", function(e) {
    if ($(e.target).closest("a").length) {
      e.preventDefault();
    }
    loadDrilldown($(this).data("kab-id"), $(this).data("kab-name"));
  });

  $("#btnCloseDrilldown").on("click", function() {
    $("#drilldownPreviewCard").addClass("d-none");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
