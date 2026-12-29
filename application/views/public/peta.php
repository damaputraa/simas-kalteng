<?php
$tip_masjid = array();
$tip_mushalla = array();
foreach ($tipologis as $tp) {
    if ($tp->jenis === 'Masjid') $tip_masjid[] = $tp; else $tip_mushalla[] = $tp;
}
?>

<section class="simas-page-banner py-3">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h1 class="h4 fw-bold mb-0"><i class="fa-solid fa-map-location-dot me-2" style="color:#ffe082;"></i>Peta Sebaran Masjid &amp; Mushalla Kalimantan Tengah</h1>
        <small class="opacity-85">Telusuri titik geografis masjid dan mushalla terverifikasi di 14 Kabupaten/Kota Kalimantan Tengah</small>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-simas-gold btn-sm quick-focus-btn" data-kab="1" data-kec=""><i class="fa-solid fa-crosshairs me-1"></i>Palangka Raya</button>
        <button type="button" class="btn btn-outline-light btn-sm quick-focus-btn" data-kab="1" data-kec="1"><i class="fa-solid fa-crosshairs me-1"></i>Jekan Raya</button>
      </div>
    </div>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 mt-3 mb-4">
  <div class="simas-map-panel">
    <!-- Filter Header (Image 5 Style) -->
    <div class="simas-map-filter-head">
      <div class="d-flex align-items-center gap-2 fw-bold" style="color:#004d44;">
        <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#e6f6f3;color:#00796b;">
          <i class="fa-solid fa-filter"></i>
        </span>
        <span>Filter Data Peta</span>
      </div>
      <span class="badge rounded-pill px-3 py-2 fw-bold" id="mapCountBadge" style="background:#e6f6f3; color:#00695c; border:1px solid #b2dfdb;">
        <span class="simas-live-dot me-1"></span>Memuat titik...
      </span>
    </div>

    <!-- 2 Rows x 3 Columns Filter Controls -->
    <div class="simas-map-filter-body">
      <form id="petaFilterForm">
        <div class="row g-3">
          <div class="col-md-4">
            <label for="petaKab" class="form-label">Kabupaten / Kota</label>
            <select id="petaKab" class="form-select">
              <option value="">Seluruh Kalimantan Tengah (14)</option>
              <?php foreach ($kabupatens as $k): ?>
                <option value="<?= (int)$k->id ?>" data-lat="<?= e($k->latitude) ?>" data-lng="<?= e($k->longitude) ?>" <?= ((int)$selected_kab === (int)$k->id) ? 'selected' : '' ?>>
                  <?= e($k->nama) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label for="petaKec" class="form-label">Kecamatan</label>
            <select id="petaKec" class="form-select" data-selected="<?= (int)$selected_kec ?>">
              <option value="">Pilih kabupaten dulu</option>
            </select>
          </div>
          <div class="col-md-4">
            <label for="petaKel" class="form-label">Kelurahan / Desa</label>
            <select id="petaKel" class="form-select">
              <option value="">Pilih kecamatan dulu</option>
            </select>
          </div>

          <div class="col-md-4">
            <label for="petaJenis" class="form-label">Tipe</label>
            <select id="petaJenis" class="form-select">
              <option value="">Masjid &amp; Mushalla</option>
              <option value="Masjid" <?= ($selected_jenis === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
              <option value="Mushalla" <?= ($selected_jenis === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
            </select>
          </div>
          <div class="col-md-4">
            <label for="petaTipologi" class="form-label">Tipologi</label>
            <select id="petaTipologi" class="form-select">
              <option value="">Semua Tipologi</option>
              <?php foreach ($tipologis as $t): ?>
                <option value="<?= (int)$t->id ?>" data-jenis="<?= e($t->jenis) ?>"><?= e($t->nama) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label for="petaStatusTanah" class="form-label">Status Tanah</label>
            <select id="petaStatusTanah" class="form-select">
              <option value="">Pilih Status Tanah</option>
              <?php foreach ($status_tanah as $st): ?>
                <option value="<?= (int)$st->id ?>"><?= e($st->nama) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
          <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width:440px;">
            <input type="text" id="petaQ" class="form-control form-control-sm" placeholder="Cari cepat nama masjid / mushalla / alamat...">
          </div>
          <div class="d-flex gap-2">
            <button type="button" id="btnResetPeta" class="btn btn-outline-secondary btn-sm px-3">
              <i class="fa-solid fa-rotate-left me-1"></i>Reset
            </button>
            <button type="submit" class="btn btn-simas-teal btn-sm px-4 fw-bold">
              <i class="fa-solid fa-layer-group me-1"></i>Tampilkan Data
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- Full-Width Leaflet Map -->
    <div id="mapSebaranKalteng" class="simas-map-fullscreen" style="border-radius:0; border:none;"></div>

    <!-- Compact Bottom Legend Bar (Image 5 Style) -->
    <div class="simas-map-legend-bar">
      <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2">
        <div class="d-grid gap-1">
          <div class="simas-map-legend-row">
            <span class="simas-map-legend-label">Legend Masjid</span>
            <?php foreach ($tip_masjid as $tm): ?>
              <span class="simas-map-legend-chip"><span class="simas-color-dot" style="background:<?= e($tm->warna ?: '#00897B') ?>;"></span><?= e(str_replace('Masjid ', '', $tm->nama)) ?></span>
            <?php endforeach; ?>
          </div>
          <div class="simas-map-legend-row">
            <span class="simas-map-legend-label">Legend Mushalla</span>
            <?php foreach ($tip_mushalla as $tmu): ?>
              <span class="simas-map-legend-chip"><span class="simas-color-dot" style="background:<?= e($tmu->warna ?: '#E8A820') ?>;"></span><?= e(str_replace('Mushalla ', '', $tmu->nama)) ?></span>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="small text-muted text-nowrap">
          <i class="fa-solid fa-location-dot me-1"></i>Klik marker untuk detail &bull; Scroll untuk zoom
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$page_script = '<script>
$(function() {
  var defaultCenter = [-1.85, 113.45];
  var defaultZoom = 7;

  var map = L.map("mapSebaranKalteng").setView(defaultCenter, defaultZoom);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: "&copy; OpenStreetMap contributors | PW DMI Prov Kalteng"
  }).addTo(map);

  var clusterGroup = L.markerClusterGroup({ showCoverageOnHover: false, maxClusterRadius: 50 });
  map.addLayer(clusterGroup);

  SimasApp.bindJenisTipologi("#petaJenis", "#petaTipologi");

  function loadMarkers() {
    $("#mapCountBadge").html("<i class=\"fa-solid fa-spinner fa-spin me-1\"></i>Memuat titik...");
    var params = {
      kabupaten_kota_id: $("#petaKab").val(),
      kecamatan_id: $("#petaKec").val() || $("#petaKec").data("selected") || "",
      kelurahan_id: $("#petaKel").val() || "",
      jenis: $("#petaJenis").val(),
      tipologi_id: $("#petaTipologi").val(),
      status_tanah_id: $("#petaStatusTanah").val(),
      q: $("#petaQ").val()
    };

    $.getJSON(SimasApp.baseUrl + "api/peta/markers", params).done(function(res) {
      clusterGroup.clearLayers();
      var items = (res && res.data) ? res.data : [];
      var bounds = [];

      for (var i = 0; i < items.length; i++) {
        var m = items[i];
        var marker = L.marker([m.latitude, m.longitude], {
          icon: SimasApp.createLeafletIcon(m.jenis, m.warna)
        });
        var popupHtml =
          "<div style=\"min-width:230px;max-width:270px;\">" +
          "<img src=\"" + SimasApp.escapeHtml(m.foto_url) + "\" alt=\"" + SimasApp.escapeHtml(m.nama) + "\" style=\"width:100%;height:110px;object-fit:cover;border-radius:8px;margin-bottom:8px;\">" +
          "<div class=\"mb-1\"><span class=\"badge\" style=\"background:" + SimasApp.escapeHtml(m.warna || "#00897B") + ";\">" + SimasApp.escapeHtml(m.tipologi_nama) + "</span></div>" +
          "<div class=\"fw-bold text-dark mb-1\">" + SimasApp.escapeHtml(m.nama) + "</div>" +
          "<div class=\"small text-secondary mb-2\"><i class=\"fa-solid fa-location-dot text-success me-1\"></i>" +
          SimasApp.escapeHtml(m.alamat) + ", " + SimasApp.escapeHtml(m.kelurahan_nama) + ", Kec. " + SimasApp.escapeHtml(m.kecamatan_nama) + ", " + SimasApp.escapeHtml(m.kabupaten_nama) + "</div>" +
          "<div class=\"d-flex justify-content-between align-items-center pt-1 border-top\">" +
          "<span class=\"small text-muted\"><i class=\"fa-solid fa-users me-1\"></i>" + m.daya_tampung + "</span>" +
          "<a href=\"" + SimasApp.escapeHtml(m.detail_url) + "\" class=\"btn btn-simas-teal btn-sm py-1 px-2\">Detail &rarr;</a>" +
          "</div></div>";
        marker.bindPopup(popupHtml);
        clusterGroup.addLayer(marker);
        bounds.push([m.latitude, m.longitude]);
      }

      $("#mapCountBadge").html("<span class=\"simas-live-dot me-1\"></span>" + items.length + " titik");

      if (res && res.focus) {
        map.flyTo([res.focus.lat, res.focus.lng], res.focus.zoom, { duration: 0.9 });
      } else if (bounds.length > 0 && (params.kabupaten_kota_id || params.kecamatan_id || params.kelurahan_id || params.q || params.tipologi_id || params.status_tanah_id)) {
        map.fitBounds(bounds, { padding: [45, 45], maxZoom: 14 });
      } else if (!params.kabupaten_kota_id && !params.kecamatan_id) {
        map.setView(defaultCenter, defaultZoom);
      }
    });
  }

  SimasApp.bindWilayahCascade({
    kabSelector: "#petaKab",
    kecSelector: "#petaKec",
    kelSelector: "#petaKel",
    selectedKab: "' . (int)$selected_kab . '",
    selectedKec: "' . (int)$selected_kec . '",
    kecPlaceholder: "Pilih kabupaten dulu",
    kelPlaceholder: "Pilih kecamatan dulu"
  });

  $("#petaFilterForm").on("submit", function(e) { e.preventDefault(); $("#petaKec").data("selected", ""); loadMarkers(); });
  $("#petaKab, #petaKec, #petaKel, #petaJenis, #petaTipologi, #petaStatusTanah").on("change", function() { $("#petaKec").data("selected", ""); loadMarkers(); });
  $("#btnResetPeta").on("click", function() {
    $("#petaKab, #petaJenis, #petaTipologi, #petaStatusTanah, #petaQ").val("");
    $("#petaKec").html("<option value=\"\">Pilih kabupaten dulu</option>").data("selected", "");
    $("#petaKel").html("<option value=\"\">Pilih kecamatan dulu</option>");
    loadMarkers();
  });
  $(".quick-focus-btn").on("click", function() {
    var kab = $(this).data("kab"), kec = $(this).data("kec");
    $("#petaKab").val(kab);
    $("#petaKec").data("selected", kec || "");
    SimasApp.bindWilayahCascade({
      kabSelector: "#petaKab",
      kecSelector: "#petaKec",
      kelSelector: "#petaKel",
      selectedKab: kab,
      selectedKec: kec || "",
      onKecLoaded: function() { loadMarkers(); }
    });
  });

  loadMarkers();
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
