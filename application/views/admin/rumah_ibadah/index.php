<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Data Masjid &amp; Mushalla</h1>
    <p class="small text-muted mb-0">Kelola profil, koordinat, dan status verifikasi rumah ibadah sesuai wilayah kewenangan Anda.</p>
  </div>
  <div class="d-flex gap-2">
    <?php if (in_array($current_user->role_slug, array('super_admin', 'admin_kabkota'), TRUE)): ?>
      <a href="<?= site_url('admin/laporan') ?>" class="btn btn-adm-ghost btn-sm px-3 py-2">
        <i class="fa-solid fa-file-export me-1"></i>Export
      </a>
    <?php endif; ?>
    <a href="<?= site_url('admin/rumah-ibadah/tambah') ?>" class="btn btn-adm-primary btn-sm px-3 py-2">
      <i class="fa-solid fa-plus me-1"></i>Tambah Data
    </a>
  </div>
</div>

<!-- Toolbar Card: Status Quick Tabs + Compact Filters -->
<div class="card mb-3">
  <div class="card-body py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
      <div class="adm-pill-tabs" id="statusPillGroup">
        <button type="button" class="adm-pill-tab <?= ($filter_status === '' || !$filter_status) ? 'active' : '' ?>" data-status="">Semua</button>
        <button type="button" class="adm-pill-tab <?= ($filter_status === 'disetujui') ? 'active' : '' ?>" data-status="disetujui">Disetujui</button>
        <button type="button" class="adm-pill-tab <?= ($filter_status === 'menunggu') ? 'active' : '' ?>" data-status="menunggu">Menunggu</button>
        <button type="button" class="adm-pill-tab <?= ($filter_status === 'ditolak') ? 'active' : '' ?>" data-status="ditolak">Ditolak</button>
      </div>
      <input type="hidden" id="admStatus" value="<?= e($filter_status) ?>">
      <button type="button" id="btnResetFilters" class="btn btn-adm-ghost btn-sm">
        <i class="fa-solid fa-rotate-left me-1"></i>Reset Filter
      </button>
    </div>

    <div class="row g-2 align-items-end">
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Tipe</label>
        <select id="admJenis" class="form-select form-select-sm">
          <option value="">Semua Tipe</option>
          <option value="Masjid">Masjid</option>
          <option value="Mushalla">Mushalla</option>
        </select>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label small mb-1">Kabupaten / Kota</label>
        <select id="admKab" class="form-select form-select-sm" <?= !empty($user_scope['kabupaten_kota_id']) ? 'disabled' : '' ?>>
          <?php if (empty($user_scope['kabupaten_kota_id'])): ?>
            <option value="">Semua Kab/Kota (14)</option>
          <?php endif; ?>
          <?php foreach ($kabupatens as $k): ?>
            <option value="<?= (int)$k->id ?>" <?= ((int)$user_scope['kabupaten_kota_id'] === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label small mb-1">Kecamatan</label>
        <select id="admKec" class="form-select form-select-sm" <?= !empty($user_scope['kecamatan_id']) ? 'disabled' : '' ?> data-selected="<?= (int)$user_scope['kecamatan_id'] ?>">
          <?php if (empty($user_scope['kecamatan_id'])): ?>
            <option value="">Semua Kecamatan</option>
          <?php endif; ?>
          <?php foreach ($kecamatans as $kc): ?>
            <option value="<?= (int)$kc->id ?>" <?= ((int)$user_scope['kecamatan_id'] === (int)$kc->id) ? 'selected' : '' ?>><?= e($kc->nama) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-4">
        <label class="form-label small mb-1">Tipologi</label>
        <select id="admTipologi" class="form-select form-select-sm">
          <option value="">Semua Tipologi</option>
          <?php foreach ($tipologis as $t): ?>
            <option value="<?= (int)$t->id ?>" data-jenis="<?= e($t->jenis) ?>"><?= e($t->nama) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
  </div>
</div>

<!-- Server-Side DataTable -->
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="tabelAdminRI" class="table table-hover align-middle w-100 small">
        <thead>
          <tr>
            <th>Nomor ID SIMAS</th>
            <th>Nama &amp; Alamat</th>
            <th>Tipologi</th>
            <th>Wilayah</th>
            <th>Status</th>
            <th>Kapasitas</th>
            <th class="text-center" style="width:160px;">Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<!-- Clean Delete Modal -->
<div class="modal fade" id="modalDeleteRI" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:410px;">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form id="formDeleteRI" method="post" action="">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="d-flex align-items-start gap-3">
            <div class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#fef2f2;color:#dc2626;">
              <i class="fa-solid fa-trash"></i>
            </div>
            <div>
              <h5 class="h6 fw-bold mb-1">Hapus Data Rumah Ibadah?</h5>
              <p class="small text-muted mb-0">Data <strong id="delRIName" class="text-dark"></strong> beserta galeri foto dan log verifikasinya akan dihapus permanen.</p>
            </div>
          </div>
          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-adm-ghost btn-sm px-3" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger btn-sm px-3">Ya, Hapus Permanen</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
$is_super = ($current_user->role_slug === 'super_admin') ? 'true' : 'false';
$page_script = '<script>
$(function() {
  SimasApp.bindJenisTipologi("#admJenis", "#admTipologi");
  if (' . $is_super . ') {
    SimasApp.bindWilayahCascade({
      kabSelector: "#admKab",
      kecSelector: "#admKec",
      scoped: true,
      kecPlaceholder: "Semua Kecamatan"
    });
  }

  var dt = $("#tabelAdminRI").DataTable({
    processing: true,
    serverSide: true,
    pageLength: 10,
    order: [[1, "asc"]],
    language: {
      search: "",
      searchPlaceholder: "Cari nama, ID SIMAS, alamat...",
      lengthMenu: "Tampilkan _MENU_",
      info: "_START_–_END_ dari _TOTAL_ data",
      zeroRecords: "Tidak ada data yang cocok",
      paginate: { previous: "&lsaquo;", next: "&rsaquo;" }
    },
    ajax: {
      url: SimasApp.baseUrl + "admin/rumah-ibadah/datatables",
      type: "POST",
      data: function(d) {
        d[SimasApp.csrfName] = SimasApp.csrfHash;
        d.jenis             = $("#admJenis").val();
        d.kabupaten_kota_id = $("#admKab").val();
        d.kecamatan_id      = $("#admKec").val();
        d.tipologi_id       = $("#admTipologi").val();
        d.status_verifikasi = $("#admStatus").val();
      }
    },
    columnDefs: [{ orderable: false, targets: [6] }]
  });

  $("#statusPillGroup .adm-pill-tab").on("click", function() {
    $("#statusPillGroup .adm-pill-tab").removeClass("active");
    $(this).addClass("active");
    $("#admStatus").val($(this).data("status"));
    dt.ajax.reload();
  });

  $("#admJenis, #admKab, #admKec, #admTipologi").on("change", function() {
    dt.ajax.reload();
  });

  $("#btnResetFilters").on("click", function() {
    $("#admJenis, #admTipologi, #admStatus").val("");
    if (' . $is_super . ') {
      $("#admKab").val("");
      $("#admKec").html("<option value=\"\">Semua Kecamatan</option>");
    }
    $("#statusPillGroup .adm-pill-tab").removeClass("active").first().addClass("active");
    dt.search("").ajax.reload();
  });

  $(document).on("click", ".btn-delete-ri", function() {
    $("#delRIName").text($(this).data("name"));
    $("#formDeleteRI").attr("action", SimasApp.baseUrl + "admin/rumah-ibadah/hapus/" + $(this).data("id"));
    new bootstrap.Modal(document.getElementById("modalDeleteRI")).show();
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
