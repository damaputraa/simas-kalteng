<?php
$base_action = ($fixed_jenis === 'Masjid')
    ? site_url('profil/masjid')
    : (($fixed_jenis === 'Mushalla') ? site_url('profil/mushalla') : site_url('profil/cari'));
$heading_title = ($fixed_jenis === 'Masjid')
    ? 'Direktori Profil Masjid Kalimantan Tengah'
    : (($fixed_jenis === 'Mushalla') ? 'Direktori Profil Mushalla Kalimantan Tengah' : 'Pencarian Masjid & Mushalla Kalimantan Tengah');
$unit_label = ($fixed_jenis === 'Masjid') ? 'Masjid' : (($fixed_jenis === 'Mushalla') ? 'Mushalla' : 'Masjid & Mushalla');
$unit_icon  = ($fixed_jenis === 'Mushalla') ? 'fa-solid fa-star-and-crescent' : 'fa-solid fa-mosque';

$adv_count = 0;
if (!empty($filters['kecamatan_id'])) $adv_count++;
if (!empty($filters['kelurahan_id'])) $adv_count++;
if (!empty($filters['status_tanah_id'])) $adv_count++;
if ($fixed_jenis === '' && !empty($filters['jenis'])) $adv_count++;
$adv_open = ($adv_count > 0);

$active_labels   = isset($active_labels) && is_array($active_labels) ? $active_labels : array();
$tipologi_counts = isset($tipologi_counts) && is_array($tipologi_counts) ? $tipologi_counts : array();
$total_all_jenis = isset($total_all_jenis) ? (int)$total_all_jenis : (int)$total_rows;

$build_qs = function ($overrides = array(), $remove_keys = array()) use ($base_action) {
    $q = $_GET;
    unset($q['page']);
    foreach ($remove_keys as $rk) {
        unset($q[$rk]);
    }
    foreach ($overrides as $k => $v) {
        if ($v === '' || $v === NULL || $v === 0) {
            unset($q[$k]);
        } else {
            $q[$k] = $v;
        }
    }
    return $base_action . (!empty($q) ? ('?' . http_build_query($q)) : '');
};

$peta_qs = array_filter(array(
    'jenis'             => $fixed_jenis !== '' ? $fixed_jenis : $filters['jenis'],
    'kabupaten_kota_id' => $filters['kabupaten_kota_id'] ?: NULL
));
$peta_url = site_url('peta') . (!empty($peta_qs) ? ('?' . http_build_query($peta_qs)) : '');
?>

<!-- Page Banner -->
<section class="simas-page-banner py-4">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page"><?= e($heading_title) ?></li>
      </ol>
    </nav>
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3">
      <div>
        <span class="badge rounded-pill px-3 py-1 mb-2" style="background:rgba(250,204,21,0.2); color:#fde047; border:1px solid rgba(250,204,21,0.4);">
          <i class="<?= e($unit_icon) ?> me-1"></i>Direktori Resmi PW DMI Prov Kalteng
        </span>
        <h1 class="h3 fw-bold mb-1"><?= e($heading_title) ?></h1>
        <p class="small opacity-90 mb-0">Data resmi terverifikasi se-Provinsi Kalimantan Tengah (14 Kabupaten/Kota) lengkap dengan alamat, tipologi, kapasitas, dan peta lokasi.</p>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="simas-dir-banner-pill">
          <i class="fa-solid fa-circle-check text-warning"></i>
          <span><strong><?= format_angka($total_all_jenis) ?></strong> <?= e($unit_label) ?> Terdata</span>
        </span>
        <a href="<?= e($peta_url) ?>" class="btn btn-simas-gold btn-simas-shimmer btn-sm rounded-pill px-3 py-2 fw-bold">
          <i class="fa-solid fa-map-location-dot me-1"></i>Lihat di Peta
        </a>
      </div>
    </div>
  </div>
</section>

<section class="simas-dir-section">
  <div class="container-xxl px-3 px-lg-4">

    <!-- Quick Tipologi Filter Chips (Horizontal Scrollable di Mobile) -->
    <?php if (!empty($tipologis)): ?>
      <div class="simas-dir-chips-wrap mb-3" role="navigation" aria-label="Filter cepat berdasarkan tipologi">
        <a href="<?= e($build_qs(array('tipologi_id' => ''))) ?>" class="simas-dir-chip <?= empty($filters['tipologi_id']) ? 'active' : '' ?>">
          <i class="fa-solid fa-layer-group"></i>
          <span>Semua <?= e($unit_label) ?></span>
          <span class="simas-dir-chip-cnt"><?= format_angka($total_all_jenis) ?></span>
        </a>
        <?php foreach ($tipologis as $tp):
          $tcnt = isset($tipologi_counts[(int)$tp->id]) ? (int)$tipologi_counts[(int)$tp->id] : 0;
          $is_tp_act = ((int)$filters['tipologi_id'] === (int)$tp->id);
        ?>
          <a href="<?= e($build_qs(array('tipologi_id' => (int)$tp->id))) ?>" class="simas-dir-chip <?= $is_tp_act ? 'active' : '' ?>">
            <span><?= e($tp->nama) ?></span>
            <span class="simas-dir-chip-cnt"><?= format_angka($tcnt) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Modern Horizontal Search & Filter Card -->
    <div class="simas-dir-filter-card mb-4">
      <form id="filterProfilForm" method="get" action="<?= e($base_action) ?>">
        <input type="hidden" name="view" id="inputViewMode" value="<?= e($view_mode) ?>">
        <input type="hidden" id="fixedJenis" value="<?= e($fixed_jenis) ?>">

        <!-- Primary Filter Row -->
        <div class="row g-2 g-md-3 align-items-end">
          <div class="col-12 col-lg-5">
            <label for="fKeyword" class="form-label"><i class="fa-solid fa-magnifying-glass text-success me-1"></i>Cari Nama atau Alamat</label>
            <div class="input-group">
              <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" name="q" id="fKeyword" class="form-control border-start-0 ps-0" value="<?= e($filters['q']) ?>" placeholder="Ketik nama <?= strtolower(e($unit_label)) ?>, jalan, atau kelurahan...">
            </div>
          </div>

          <div class="col-12 col-sm-6 col-lg-3">
            <label for="fKab" class="form-label"><i class="fa-solid fa-map-pin text-success me-1"></i>Kabupaten / Kota</label>
            <select name="kabupaten_kota_id" id="fKab" class="form-select">
              <option value="">Semua Kab/Kota (14)</option>
              <?php foreach ($kabupatens as $k): ?>
                <option value="<?= (int)$k->id ?>" <?= ((int)$filters['kabupaten_kota_id'] === (int)$k->id) ? 'selected' : '' ?>>
                  <?= e($k->nama) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12 col-sm-6 col-lg-2">
            <label for="fTipologi" class="form-label"><i class="fa-solid fa-tags text-success me-1"></i>Tipologi</label>
            <select name="tipologi_id" id="fTipologi" class="form-select">
              <option value="">Semua Tipologi</option>
              <?php foreach ($tipologis as $t): ?>
                <option value="<?= (int)$t->id ?>" <?= ((int)$filters['tipologi_id'] === (int)$t->id) ? 'selected' : '' ?>>
                  <?= e($t->nama) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12 col-lg-2 d-flex gap-2">
            <button type="submit" class="btn btn-simas-teal flex-fill fw-semibold" style="min-height:41px;">
              <i class="fa-solid fa-magnifying-glass me-1"></i>Cari
            </button>
            <button type="button" class="btn btn-simas-frost px-3 position-relative flex-shrink-0" style="min-height:41px;" data-bs-toggle="collapse" data-bs-target="#dirAdvancedFilter" aria-expanded="<?= $adv_open ? 'true' : 'false' ?>" aria-controls="dirAdvancedFilter" title="Filter Wilayah &amp; Status Tanah">
              <i class="fa-solid fa-sliders"></i>
              <?php if ($adv_count > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size:0.65rem;"><?= $adv_count ?></span>
              <?php endif; ?>
            </button>
          </div>
        </div>

        <!-- Collapsible Advanced Filter Row -->
        <div class="collapse <?= $adv_open ? 'show' : '' ?>" id="dirAdvancedFilter">
          <div class="simas-dir-adv-panel">
            <div class="row g-2 g-md-3 align-items-end">
              <?php if ($fixed_jenis === ''): ?>
                <div class="col-6 col-md-3 col-lg-2">
                  <label for="fJenis" class="form-label">Jenis</label>
                  <select name="jenis" id="fJenis" class="form-select">
                    <option value="">Semua Jenis</option>
                    <option value="Masjid" <?= ($filters['jenis'] === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
                    <option value="Mushalla" <?= ($filters['jenis'] === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
                  </select>
                </div>
              <?php endif; ?>

              <div class="col-12 col-sm-6 col-lg-<?= ($fixed_jenis === '') ? '3' : '4' ?>">
                <label for="fKec" class="form-label">Kecamatan</label>
                <select name="kecamatan_id" id="fKec" class="form-select" data-selected="<?= (int)$filters['kecamatan_id'] ?>">
                  <option value="">-- Semua Kecamatan --</option>
                </select>
              </div>

              <div class="col-12 col-sm-6 col-lg-<?= ($fixed_jenis === '') ? '3' : '4' ?>">
                <label for="fKel" class="form-label">Kelurahan / Desa</label>
                <select name="kelurahan_id" id="fKel" class="form-select" data-selected="<?= (int)$filters['kelurahan_id'] ?>">
                  <option value="">-- Semua Kel/Desa --</option>
                </select>
              </div>

              <div class="col-12 col-sm-8 col-lg-<?= ($fixed_jenis === '') ? '2' : '3' ?>">
                <label for="fStatusTanah" class="form-label">Status Tanah</label>
                <select name="status_tanah_id" id="fStatusTanah" class="form-select">
                  <option value="">Semua Status</option>
                  <?php foreach ($status_tanah as $st): ?>
                    <option value="<?= (int)$st->id ?>" <?= ((int)$filters['status_tanah_id'] === (int)$st->id) ? 'selected' : '' ?>>
                      <?= e($st->nama) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12 col-sm-4 col-lg-<?= ($fixed_jenis === '') ? '2' : '1' ?> d-grid">
                <a href="<?= e($base_action . '?view=' . urlencode($view_mode)) ?>" class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-1" style="min-height:41px;" title="Reset semua filter">
                  <i class="fa-solid fa-rotate-left"></i><span class="d-lg-none">Reset</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- Results Summary Toolbar + Active Filter Tags + View Mode Switcher -->
    <div class="simas-dir-toolbar mb-3">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="small text-secondary">
          Menampilkan <strong class="text-dark" id="dirResultCount"><?= format_angka($total_rows) ?></strong> <?= strtolower(e($unit_label)) ?> terverifikasi
        </div>
        <?php if (!empty($active_labels)): ?>
          <div class="d-flex flex-wrap align-items-center gap-1">
            <?php foreach ($active_labels as $fk => $flbl):
              $rem = ($fk === 'kabupaten_kota_id')
                  ? array('kabupaten_kota_id', 'kecamatan_id', 'kelurahan_id')
                  : (($fk === 'kecamatan_id') ? array('kecamatan_id', 'kelurahan_id') : array($fk));
            ?>
              <a href="<?= e($build_qs(array(), $rem)) ?>" class="simas-dir-active-tag" title="Hapus filter ini">
                <span><?= e($flbl) ?></span>
                <i class="fa-solid fa-xmark"></i>
              </a>
            <?php endforeach; ?>
            <a href="<?= e($base_action . '?view=' . urlencode($view_mode)) ?>" class="small text-danger text-decoration-none fw-semibold ms-1">Reset semua</a>
          </div>
        <?php endif; ?>
      </div>

      <div class="simas-dir-view-switch" role="group" aria-label="Pilih mode tampilan">
        <a href="<?= e($build_qs(array('view' => 'grid'))) ?>" class="simas-dir-view-btn <?= ($view_mode === 'grid') ? 'active' : '' ?>">
          <i class="fa-solid fa-grip"></i><span>Kartu</span>
        </a>
        <a href="<?= e($build_qs(array('view' => 'table'))) ?>" class="simas-dir-view-btn <?= ($view_mode === 'table') ? 'active' : '' ?>">
          <i class="fa-solid fa-table-list"></i><span>Tabel</span>
        </a>
      </div>
    </div>

    <!-- Results Area -->
    <?php if ($view_mode === 'table'): ?>
      <div class="simas-dir-table-card">
        <div class="p-3 p-md-4">
          <div class="table-responsive">
            <table id="tabelProfilPublik" class="table table-hover align-middle w-100 simas-dir-table mb-0">
              <thead>
                <tr>
                  <th>Nama &amp; Alamat</th>
                  <th>Tipologi</th>
                  <th>Wilayah</th>
                  <th>Status Tanah</th>
                  <th>Kapasitas</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    <?php else: ?>
      <?php if (empty($grid_items)): ?>
        <div class="simas-dir-empty">
          <div class="simas-dir-empty-icon"><i class="<?= e($unit_icon) ?>"></i></div>
          <h2 class="h5 fw-bold text-dark mb-1">Belum Ada Data <?= e($unit_label) ?> yang Sesuai</h2>
          <p class="small text-muted mx-auto mb-4" style="max-width:460px;">
            <?php if (!empty($active_labels)): ?>
              Tidak ditemukan <?= strtolower(e($unit_label)) ?> terverifikasi dengan kriteria filter yang dipilih. Coba hapus sebagian filter atau ubah kata kunci pencarian.
            <?php else: ?>
              Data <?= strtolower(e($unit_label)) ?> yang telah diverifikasi PW DMI Prov Kalteng akan tampil otomatis di direktori ini.
            <?php endif; ?>
          </p>
          <div class="d-flex flex-wrap justify-content-center gap-2">
            <?php if (!empty($active_labels)): ?>
              <a href="<?= e($base_action . '?view=grid') ?>" class="btn btn-simas-teal rounded-pill px-4 py-2 fw-semibold">
                <i class="fa-solid fa-rotate-left me-1"></i>Tampilkan Semua <?= e($unit_label) ?>
              </a>
            <?php endif; ?>
            <?php if ($fixed_jenis === 'Mushalla'): ?>
              <a href="<?= site_url('profil/masjid') ?>" class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold">
                <i class="fa-solid fa-mosque me-1"></i>Lihat Direktori Masjid
              </a>
            <?php elseif ($fixed_jenis === 'Masjid'): ?>
              <a href="<?= site_url('profil/mushalla') ?>" class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold">
                <i class="fa-solid fa-star-and-crescent me-1"></i>Lihat Direktori Mushalla
              </a>
            <?php endif; ?>
            <a href="<?= site_url('peta') ?>" class="btn btn-simas-frost rounded-pill px-4 py-2 fw-semibold">
              <i class="fa-solid fa-map-location-dot me-1"></i>Buka Peta Sebaran
            </a>
          </div>
        </div>
      <?php else: ?>
        <div class="row g-3 g-lg-4">
          <?php foreach ($grid_items as $item): ?>
            <div class="col-md-6 col-xl-4">
              <article class="simas-mosque-card">
                <div class="simas-mosque-thumb">
                  <img src="<?= e(foto_url($item->foto_utama)) ?>" alt="<?= e($item->nama) ?>" loading="lazy">
                  <div class="simas-thumb-badges">
                    <?= badge_tipologi($item->tipologi_nama, $item->tipologi_badge) ?>
                    <?php if (!empty($item->kondisi_fisik) && $item->kondisi_fisik === 'Layak'): ?>
                      <span class="badge bg-white text-success border"><i class="fa-solid fa-circle-check me-1"></i>Terverifikasi</span>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                  <h3 class="h6 fw-bold mb-1 lh-sm">
                    <a href="<?= e(masjid_public_url($item)) ?>" class="text-decoration-none text-dark"><?= e($item->nama) ?></a>
                  </h3>
                  <p class="small text-muted mb-2">
                    <i class="fa-solid fa-location-dot text-success me-1"></i>
                    <?= e($item->alamat) ?>, <?= e($item->kelurahan_nama) ?>, Kec. <?= e($item->kecamatan_nama) ?>, <?= e($item->kabupaten_nama) ?>
                  </p>
                  <div class="simas-dir-card-meta mb-3 mt-auto">
                    <span class="simas-dir-meta-pill"><i class="fa-solid fa-users text-success"></i><?= format_angka($item->daya_tampung) ?> jamaah</span>
                    <?php if (!empty($item->status_tanah_nama)): ?>
                      <span class="simas-dir-meta-pill"><i class="fa-solid fa-file-shield text-warning"></i><?= e($item->status_tanah_nama) ?></span>
                    <?php endif; ?>
                  </div>
                  <div class="d-flex justify-content-between align-items-center pt-2 border-top small gap-2">
                    <span class="text-muted text-truncate"><i class="fa-solid fa-map-pin text-success me-1"></i><?= e($item->kabupaten_nama) ?></span>
                    <a href="<?= e(masjid_public_url($item)) ?>" class="btn btn-simas-teal btn-sm rounded-pill px-3 fw-semibold flex-shrink-0">Lihat Profil &rarr;</a>
                  </div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1):
          $page_url = function ($p_num) use ($base_action) {
              $q_page = $_GET;
              $q_page['view'] = 'grid';
              $q_page['page'] = $p_num;
              return $base_action . '?' . http_build_query($q_page);
          };
        ?>
          <nav class="mt-4 pt-2" aria-label="Navigasi halaman">
            <ul class="pagination justify-content-center flex-wrap gap-1">
              <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link rounded-pill px-3" href="<?= ($current_page > 1) ? e($page_url($current_page - 1)) : '#' ?>">&larr; Sebelumnya</a>
              </li>
              <?php
              $start_p = max(1, $current_page - 2);
              $end_p   = min($total_pages, $current_page + 2);
              for ($p = $start_p; $p <= $end_p; $p++):
              ?>
                <li class="page-item <?= ($p === $current_page) ? 'active' : '' ?>">
                  <a class="page-link rounded-pill px-3" href="<?= e($page_url($p)) ?>"><?= $p ?></a>
                </li>
              <?php endfor; ?>
              <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link rounded-pill px-3" href="<?= ($current_page < $total_pages) ? e($page_url($current_page + 1)) : '#' ?>">Berikutnya &rarr;</a>
              </li>
            </ul>
          </nav>
        <?php endif; ?>
      <?php endif; ?>
    <?php endif; ?>

  </div>
</section>

<?php
$empty_table_html = '<div class="py-4 text-center">'
    . '<div class="simas-dir-empty-icon mb-2" style="width:54px;height:54px;font-size:1.35rem;border-radius:16px;"><i class="' . e($unit_icon) . '"></i></div>'
    . '<div class="fw-bold text-dark mb-1">Data ' . e($unit_label) . ' tidak ditemukan</div>'
    . '<div class="small text-muted mb-3">Silakan ubah filter wilayah, tipologi, atau kata kunci pencarian Anda.</div>'
    . '<a href="' . e($base_action . '?view=table') . '" class="btn btn-simas-teal btn-sm rounded-pill px-3"><i class="fa-solid fa-rotate-left me-1"></i>Reset Filter</a>'
    . '</div>';

$page_script = '<script>
$(function() {
  SimasApp.bindJenisTipologi("#fJenis", "#fTipologi");
  SimasApp.bindWilayahCascade({
    kabSelector: "#fKab",
    kecSelector: "#fKec",
    kelSelector: "#fKel",
    selectedKab: "' . (int)$filters['kabupaten_kota_id'] . '",
    selectedKec: "' . (int)$filters['kecamatan_id'] . '",
    selectedKel: "' . (int)$filters['kelurahan_id'] . '"
  });

  if ($("#tabelProfilPublik").length) {
    var emptyHtml = ' . json_encode($empty_table_html) . ';
    var dt = $("#tabelProfilPublik").DataTable({
      processing: true,
      serverSide: true,
      pageLength: 10,
      order: [[0, "asc"]],
      language: {
        search: "Cari di tabel:",
        lengthMenu: "Tampilkan _MENU_ baris",
        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        infoEmpty: "Belum ada data ditampilkan",
        zeroRecords: emptyHtml,
        emptyTable: emptyHtml,
        processing: "<span class=\"small text-success fw-semibold\"><i class=\"fa-solid fa-spinner fa-spin me-1\"></i>Memuat data...</span>",
        paginate: { previous: "&larr; Sebelumnya", next: "Berikutnya &rarr;" }
      },
      ajax: {
        url: SimasApp.baseUrl + "api/rumah-ibadah/datatables",
        type: "POST",
        data: function(d) {
          d[SimasApp.csrfName] = SimasApp.csrfHash;
          d.fixed_jenis       = $("#fixedJenis").val();
          d.jenis             = $("#fJenis").length ? $("#fJenis").val() : $("#fixedJenis").val();
          d.kabupaten_kota_id = $("#fKab").val();
          d.kecamatan_id      = $("#fKec").val() || $("#fKec").data("selected") || "";
          d.kelurahan_id      = $("#fKel").val() || $("#fKel").data("selected") || "";
          d.tipologi_id       = $("#fTipologi").val();
          d.status_tanah_id   = $("#fStatusTanah").val();
          d.keyword           = $("#fKeyword").val();
        },
        dataSrc: function(json) {
          if (json && json.csrf_hash) {
            SimasApp.csrfHash = json.csrf_hash;
          }
          if (json && typeof json.recordsFiltered !== "undefined") {
            $("#dirResultCount").text(Number(json.recordsFiltered).toLocaleString("id-ID"));
          }
          return (json && json.data) ? json.data : [];
        }
      },
      columnDefs: [
        { orderable: false, targets: [5] }
      ]
    });

    $("#filterProfilForm").on("submit", function(e) {
      e.preventDefault();
      $("#fKec").data("selected", "");
      $("#fKel").data("selected", "");
      dt.ajax.reload();
    });
  }
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
