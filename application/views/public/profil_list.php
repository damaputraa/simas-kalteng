<?php
$base_action = ($fixed_jenis === 'Masjid')
    ? site_url('profil/masjid')
    : (($fixed_jenis === 'Mushalla') ? site_url('profil/mushalla') : site_url('profil/cari'));
$heading_title = ($fixed_jenis === 'Masjid')
    ? 'Direktori Profil Masjid Kalimantan Tengah'
    : (($fixed_jenis === 'Mushalla') ? 'Direktori Profil Mushalla Kalimantan Tengah' : 'Pencarian Masjid & Mushalla Kalimantan Tengah');
?>

<!-- Page Banner -->
<section class="simas-page-banner">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page"><?= e($heading_title) ?></li>
      </ol>
    </nav>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h1 class="h3 fw-bold mb-1"><?= e($heading_title) ?></h1>
        <p class="small opacity-85 mb-0">Data resmi terverifikasi se-Provinsi Kalimantan Tengah (14 Kabupaten/Kota)</p>
      </div>
      <div class="btn-group" role="group" aria-label="Pilih mode tampilan">
        <?php
        $query_table = $_GET; $query_table['view'] = 'table';
        $query_grid  = $_GET; $query_grid['view']  = 'grid';
        ?>
        <a href="<?= e($base_action . '?' . http_build_query($query_table)) ?>" class="btn btn-sm <?= ($view_mode === 'table') ? 'btn-simas-gold' : 'btn-outline-light' ?>">
          <i class="fa-solid fa-table-list me-1"></i>Tabel
        </a>
        <a href="<?= e($base_action . '?' . http_build_query($query_grid)) ?>" class="btn btn-sm <?= ($view_mode === 'grid') ? 'btn-simas-gold' : 'btn-outline-light' ?>">
          <i class="fa-solid fa-grip me-1"></i>Kartu
        </a>
      </div>
    </div>
  </div>
</section>

<section class="container mt-4">
  <div class="row g-4">
    <!-- Filter Sidebar -->
    <aside class="col-lg-3">
      <div class="card border-0 shadow-sm rounded-4 sticky-lg-top" style="top: 84px;">
        <div class="card-header bg-success text-white fw-bold rounded-top-4">
          <i class="fa-solid fa-filter me-2 text-warning"></i>Filter Pencarian
        </div>
        <div class="card-body">
          <form id="filterProfilForm" method="get" action="<?= e($base_action) ?>">
            <input type="hidden" name="view" value="<?= e($view_mode) ?>">
            <input type="hidden" id="fixedJenis" value="<?= e($fixed_jenis) ?>">

            <?php if ($fixed_jenis === ''): ?>
              <div class="mb-3">
                <label for="fJenis" class="form-label small fw-semibold">Jenis Rumah Ibadah</label>
                <select name="jenis" id="fJenis" class="form-select form-select-sm">
                  <option value="">-- Semua Jenis --</option>
                  <option value="Masjid" <?= ($filters['jenis'] === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
                  <option value="Mushalla" <?= ($filters['jenis'] === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
                </select>
              </div>
            <?php endif; ?>

            <div class="mb-3">
              <label for="fKab" class="form-label small fw-semibold">Kabupaten / Kota</label>
              <select name="kabupaten_kota_id" id="fKab" class="form-select form-select-sm">
                <option value="">-- Semua Kab/Kota --</option>
                <?php foreach ($kabupatens as $k): ?>
                  <option value="<?= (int)$k->id ?>" <?= ((int)$filters['kabupaten_kota_id'] === (int)$k->id) ? 'selected' : '' ?>>
                    <?= e($k->nama) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label for="fKec" class="form-label small fw-semibold">Kecamatan</label>
              <select name="kecamatan_id" id="fKec" class="form-select form-select-sm" data-selected="<?= (int)$filters['kecamatan_id'] ?>">
                <option value="">-- Semua Kecamatan --</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="fKel" class="form-label small fw-semibold">Kelurahan / Desa</label>
              <select name="kelurahan_id" id="fKel" class="form-select form-select-sm" data-selected="<?= (int)$filters['kelurahan_id'] ?>">
                <option value="">-- Semua Kel/Desa --</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="fTipologi" class="form-label small fw-semibold">Tipologi</label>
              <select name="tipologi_id" id="fTipologi" class="form-select form-select-sm">
                <option value="">-- Semua Tipologi --</option>
                <?php foreach ($tipologis as $t): ?>
                  <option value="<?= (int)$t->id ?>" <?= ((int)$filters['tipologi_id'] === (int)$t->id) ? 'selected' : '' ?>>
                    <?= e($t->nama) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label for="fStatusTanah" class="form-label small fw-semibold">Status Tanah</label>
              <select name="status_tanah_id" id="fStatusTanah" class="form-select form-select-sm">
                <option value="">-- Semua Status Tanah --</option>
                <?php foreach ($status_tanah as $st): ?>
                  <option value="<?= (int)$st->id ?>" <?= ((int)$filters['status_tanah_id'] === (int)$st->id) ? 'selected' : '' ?>>
                    <?= e($st->nama) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label for="fKeyword" class="form-label small fw-semibold">Kata Kunci / Nomor ID</label>
              <input type="text" name="q" id="fKeyword" class="form-control form-control-sm" value="<?= e($filters['q']) ?>" placeholder="Nama, alamat, nomor ID...">
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-simas-emerald btn-sm">
                <i class="fa-solid fa-magnifying-glass me-1"></i>Terapkan Filter
              </button>
              <a href="<?= e($base_action . '?view=' . urlencode($view_mode)) ?>" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-rotate-left me-1"></i>Reset Filter
              </a>
            </div>
          </form>
        </div>
      </div>
    </aside>

    <!-- Results Area -->
    <div class="col-lg-9">
      <?php if ($view_mode === 'table'): ?>
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-3 p-md-4">
            <div class="table-responsive">
              <table id="tabelProfilPublik" class="table table-hover align-middle w-100">
                <thead class="table-light">
                  <tr>
                    <th>Nomor ID SIMAS</th>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="small text-muted">
            Ditemukan <strong><?= format_angka($total_rows) ?></strong> data terverifikasi
          </div>
        </div>

        <?php if (empty($grid_items)): ?>
          <div class="alert alert-light border text-center py-5 rounded-4">
            <i class="fa-solid fa-mosque fa-3x text-muted mb-3"></i>
            <h5 class="fw-bold">Data tidak ditemukan</h5>
            <p class="small text-muted mb-0">Silakan ubah kriteria filter wilayah, tipologi, atau kata kunci pencarian Anda.</p>
          </div>
        <?php else: ?>
          <div class="row g-3">
            <?php foreach ($grid_items as $item): ?>
              <div class="col-md-6 col-xl-4">
                <article class="simas-mosque-card">
                  <div class="simas-mosque-thumb">
                    <img src="<?= e(foto_url($item->foto_utama)) ?>" alt="<?= e($item->nama) ?>" loading="lazy">
                    <div class="simas-thumb-badges">
                      <?= badge_tipologi($item->tipologi_nama, $item->tipologi_badge) ?>
                    </div>
                  </div>
                  <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="mb-2"><span class="badge-simas-id"><?= e($item->nomor_id_simas) ?></span></div>
                    <h3 class="h6 fw-bold mb-1">
                      <a href="<?= site_url('profil/detail/' . (int)$item->id) ?>" class="text-decoration-none text-dark"><?= e($item->nama) ?></a>
                    </h3>
                    <p class="small text-muted mb-2 flex-grow-1">
                      <i class="fa-solid fa-location-dot text-success me-1"></i>
                      <?= e($item->kelurahan_nama) ?>, Kec. <?= e($item->kecamatan_nama) ?>, <?= e($item->kabupaten_nama) ?>
                    </p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                      <span><i class="fa-solid fa-users text-success me-1"></i><?= format_angka($item->daya_tampung) ?></span>
                      <a href="<?= site_url('profil/detail/' . (int)$item->id) ?>" class="btn btn-simas-emerald btn-sm">Detail</a>
                    </div>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>

          <?php if ($total_pages > 1): ?>
            <nav class="mt-4" aria-label="Navigasi halaman">
              <ul class="pagination justify-content-center">
                <?php for ($p = 1; $p <= $total_pages; $p++):
                  $q_page = $_GET; $q_page['view'] = 'grid'; $q_page['page'] = $p;
                ?>
                  <li class="page-item <?= ($p === $current_page) ? 'active' : '' ?>">
                    <a class="page-link" href="<?= e($base_action . '?' . http_build_query($q_page)) ?>"><?= $p ?></a>
                  </li>
                <?php endfor; ?>
              </ul>
            </nav>
          <?php endif; ?>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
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
    var dt = $("#tabelProfilPublik").DataTable({
      processing: true,
      serverSide: true,
      pageLength: 10,
      order: [[1, "asc"]],
      language: {
        search: "Cari cepat:",
        lengthMenu: "Tampilkan _MENU_ data",
        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        infoEmpty: "Tidak ada data",
        zeroRecords: "Data Masjid/Mushalla tidak ditemukan",
        processing: "Memuat data...",
        paginate: { previous: "Sebelumnya", next: "Berikutnya" }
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
        }
      },
      columnDefs: [
        { orderable: false, targets: [6] }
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
