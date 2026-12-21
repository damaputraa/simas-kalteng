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
        <small class="opacity-85">Filter berdasarkan Kabupaten/Kota, Kecamatan, Tipe, Tipologi, dan Status Tanah</small>
      </div>
      <span class="badge bg-white px-3 py-2 fw-bold" id="mapCountBadge" style="color:#004d44;">
        <i class="fa-solid fa-location-dot me-1"></i>Memuat titik...
      </span>
    </div>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 mt-3 mb-4">
  <div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body py-3">
      <form id="petaFilterForm" class="row g-2 align-items-end">
        <div class="col-sm-6 col-lg-2">
          <label for="petaKab" class="form-label small fw-semibold mb-1">Kabupaten / Kota</label>
          <select id="petaKab" class="form-select form-select-sm">
            <option value="">Seluruh Kalteng (14)</option>
            <?php foreach ($kabupatens as $k): ?>
              <option value="<?= (int)$k->id ?>" data-lat="<?= e($k->latitude) ?>" data-lng="<?= e($k->longitude) ?>" <?= ((int)$selected_kab === (int)$k->id) ? 'selected' : '' ?>>
                <?= e($k->nama) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-sm-6 col-lg-2">
          <label for="petaKec" class="form-label small fw-semibold mb-1">Kecamatan</label>
          <select id="petaKec" class="form-select form-select-sm" data-selected="<?= (int)$selected_kec ?>">
            <option value="">Semua Kecamatan</option>
          </select>
        </div>

        <div class="col-sm-4 col-lg-1">
          <label for="petaJenis" class="form-label small fw-semibold mb-1">Tipe</label>
          <select id="petaJenis" class="form-select form-select-sm">
            <option value="">Semua</option>
            <option value="Masjid" <?= ($selected_jenis === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
            <option value="Mushalla" <?= ($selected_jenis === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
          </select>
        </div>

        <div class="col-sm-4 col-lg-2">
          <label for="petaTipologi" class="form-label small fw-semibold mb-1">Tipologi</label>
          <select id="petaTipologi" class="form-select form-select-sm">
            <option value="">Semua Tipologi</option>
            <?php foreach ($tipologis as $t): ?>
              <option value="<?= (int)$t->id ?>" data-jenis="<?= e($t->jenis) ?>"><?= e($t->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-sm-4 col-lg-2">
          <label for="petaStatusTanah" class="form-label small fw-semibold mb-1">Status Tanah</label>
          <select id="petaStatusTanah" class="form-select form-select-sm">
            <option value="">Semua Status</option>
            <?php foreach ($status_tanah as $st): ?>
              <option value="<?= (int)$st->id ?>"><?= e($st->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-sm-8 col-lg-2">
          <label for="petaQ" class="form-label small fw-semibold mb-1">Cari Nama / ID</label>
          <input type="text" id="petaQ" class="form-control form-control-sm" placeholder="Ketik nama...">
        </div>

        <div class="col-sm-4 col-lg-1 d-flex gap-1">
          <button type="submit" class="btn btn-simas-teal btn-sm flex-grow-1" title="Terapkan Filter"><i class="fa-solid fa-filter"></i></button>
          <button type="button" id="btnResetPeta" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="fa-solid fa-rotate-left"></i></button>
        </div>
      </form>

      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2 pt-2 border-top small">
        <div class="d-flex flex-wrap gap-1">
          <?php foreach ($tip_masjid as $tm): ?>
            <span class="simas-legend-pill"><span class="simas-color-dot" style="background:<?= e($tm->warna ?: '#00897B') ?>;"></span><?= e(str_replace('Masjid ', '', $tm->nama)) ?></span>
          <?php endforeach; ?>
          <?php foreach ($tip_mushalla as $tmu): ?>
            <span class="simas-legend-pill"><span class="simas-color-dot" style="background:<?= e($tmu->warna ?: '#E8A820') ?>;"></span><?= e(str_replace('Mushalla ', 'M. ', $tmu->nama)) ?></span>
          <?php endforeach; ?>
        </div>
        <div class="d-flex gap-1">
          <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 quick-focus-btn" data-kab="1" data-kec="1"><i class="fa-solid fa-crosshairs me-1"></i>Jekan Raya</button>
          <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 quick-focus-btn" data-kab="1" data-kec=""><i class="fa-solid fa-crosshairs me-1"></i>Palangka Raya</button>
        </div>
      </div>
    </div>
  </div>

  <div id="mapSebaranKalteng" class="simas-map-fullscreen shadow-sm"></div>
</section>

<?php
$page_script = '<script>
$(function() {
  var defaultCenter = [-1.85, 113.45];
  var defaultZoom = 7;

  var map = L.map("mapSebaranKalteng").setView(defaultCenter, defaultZoom);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: "&copy; OpenStreetMap contributors | SIMAS Kalimantan Tengah"
  }).addTo(map);

  var clusterGroup = L.markerClusterGroup({ showCoverageOnHover: false, maxClusterRadius: 50 });
  map.addLayer(clusterGroup);

  SimasApp.bindJenisTipologi("#petaJenis", "#petaTipologi");

  function loadMarkers() {
    $("#mapCountBadge").html("<i class=\"fa-solid fa-spinner fa-spin me-1\"></i>Memuat lokasi...");
    var params = {
      kabupaten_kota_id: $("#petaKab").val(),
      kecamatan_id: $("#petaKec").val() || $("#petaKec").data("selected") || "",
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
          "<div class=\"small text-muted mb-1 font-monospace\">ID: " + SimasApp.escapeHtml(m.nomor_id_simas) + "</div>" +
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

      $("#mapCountBadge").html("<i class=\"fa-solid fa-location-dot me-1\"></i>Menampilkan " + items.length + " Lokasi");

      if (res && res.focus) {
        map.flyTo([res.focus.lat, res.focus.lng], res.focus.zoom, { duration: 0.9 });
      } else if (bounds.length > 0 && (params.kabupaten_kota_id || params.kecamatan_id || params.q || params.tipologi_id || params.status_tanah_id)) {
        map.fitBounds(bounds, { padding: [45, 45], maxZoom: 14 });
      } else if (!params.kabupaten_kota_id && !params.kecamatan_id) {
        map.setView(defaultCenter, defaultZoom);
      }
    });
  }

  SimasApp.bindWilayahCascade({
    kabSelector: "#petaKab",
    kecSelector: "#petaKec",
    selectedKab: "' . (int)$selected_kab . '",
    selectedKec: "' . (int)$selected_kec . '"
  });

  $("#petaFilterForm").on("submit", function(e) { e.preventDefault(); $("#petaKec").data("selected", ""); loadMarkers(); });
  $("#petaKab, #petaKec, #petaJenis, #petaTipologi, #petaStatusTanah").on("change", function() { $("#petaKec").data("selected", ""); loadMarkers(); });
  $("#btnResetPeta").on("click", function() {
    $("#petaKab, #petaJenis, #petaTipologi, #petaStatusTanah, #petaQ").val("");
    $("#petaKec").html("<option value=\"\">Semua Kecamatan</option>").data("selected", "");
    loadMarkers();
  });
  $(".quick-focus-btn").on("click", function() {
    var kab = $(this).data("kab"), kec = $(this).data("kec");
    $("#petaKab").val(kab);
    $("#petaKec").data("selected", kec || "");
    SimasApp.bindWilayahCascade({
      kabSelector: "#petaKab",
      kecSelector: "#petaKec",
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
