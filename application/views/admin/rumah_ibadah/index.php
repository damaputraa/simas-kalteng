<?php if (empty($selected_jenis)): ?>
  <!-- ==================== PILIH KATEGORI: MASJID ATAU MUSHALLA ==================== -->
  <div class="adm-page-head">
    <div>
      <h1 class="adm-page-title"><?= !empty($is_readonly) ? 'Ringkasan Masjid &amp; Mushalla Wilayah' : 'Masjid &amp; Mushalla' ?></h1>
      <p class="adm-page-sub">Pilih kategori rumah ibadah terlebih dahulu untuk melihat daftar, mengelola profil, atau membuka buku kas masing-masing.</p>
    </div>
    <div class="adm-page-actions">
      <a href="<?= site_url('admin/laporan') ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-export"></i>Export Laporan</a>
    </div>
  </div>

  <div class="row g-4">
    <!-- Pilihan 1: Masjid -->
    <div class="col-md-6">
      <div class="adm-card h-100" style="border-top:4px solid var(--adm-brand) !important;">
        <div class="adm-card-body p-4 d-flex flex-column h-100">
          <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
            <div>
              <span class="badge badge-simas-emerald mb-2">Kategori Utama</span>
              <h2 class="h4 fw-bold text-dark mb-1">Data Masjid</h2>
              <p class="small text-muted mb-0">Masjid Raya, Masjid Agung, Masjid Besar, Masjid Jami, Masjid Bersejarah &amp; Masjid di Tempat Publik.</p>
            </div>
            <span class="adm-stat-icon teal" style="width:54px;height:54px;font-size:1.35rem;border-radius:14px;">
              <i class="fa-solid fa-mosque"></i>
            </span>
          </div>

          <div class="row g-2 my-3">
            <div class="col-4">
              <div class="p-3 rounded-3 border bg-light text-center">
                <div class="fs-4 fw-bold tabular-nums text-dark"><?= format_angka($jenis_cards['Masjid']['total']) ?></div>
                <div class="small text-muted">Total</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-3 rounded-3 border bg-light text-center">
                <div class="fs-4 fw-bold tabular-nums text-success"><?= format_angka($jenis_cards['Masjid']['disetujui']) ?></div>
                <div class="small text-muted">Terverifikasi</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-3 rounded-3 border bg-light text-center">
                <div class="fs-4 fw-bold tabular-nums" style="color:var(--adm-warning);"><?= format_angka($jenis_cards['Masjid']['menunggu']) ?></div>
                <div class="small text-muted">Menunggu</div>
              </div>
            </div>
          </div>

          <div class="mt-auto pt-3 border-top d-flex flex-wrap gap-2">
            <a href="<?= site_url('admin/rumah-ibadah?jenis=Masjid') ?>" class="btn btn-adm-primary flex-fill py-2">
              <i class="fa-solid fa-folder-open"></i>Buka Data Masjid &rarr;
            </a>
            <?php if (empty($is_readonly)): ?>
              <a href="<?= site_url('admin/rumah-ibadah/tambah?jenis=Masjid') ?>" class="btn btn-adm-ghost py-2">
                <i class="fa-solid fa-plus"></i>Tambah Masjid
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Pilihan 2: Mushalla -->
    <div class="col-md-6">
      <div class="adm-card h-100" style="border-top:4px solid #d99212 !important;">
        <div class="adm-card-body p-4 d-flex flex-column h-100">
          <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
            <div>
              <span class="badge badge-simas-gold mb-2">Kategori Mushalla / Langgar</span>
              <h2 class="h4 fw-bold text-dark mb-1">Data Mushalla</h2>
              <p class="small text-muted mb-0">Mushalla di Perumahan, Perkantoran, Lembaga Pendidikan, dan Mushalla di Tempat Publik se-Kalteng.</p>
            </div>
            <span class="adm-stat-icon gold" style="width:54px;height:54px;font-size:1.35rem;border-radius:14px;">
              <i class="fa-solid fa-star-and-crescent"></i>
            </span>
          </div>

          <div class="row g-2 my-3">
            <div class="col-4">
              <div class="p-3 rounded-3 border bg-light text-center">
                <div class="fs-4 fw-bold tabular-nums text-dark"><?= format_angka($jenis_cards['Mushalla']['total']) ?></div>
                <div class="small text-muted">Total</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-3 rounded-3 border bg-light text-center">
                <div class="fs-4 fw-bold tabular-nums text-success"><?= format_angka($jenis_cards['Mushalla']['disetujui']) ?></div>
                <div class="small text-muted">Terverifikasi</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-3 rounded-3 border bg-light text-center">
                <div class="fs-4 fw-bold tabular-nums" style="color:var(--adm-warning);"><?= format_angka($jenis_cards['Mushalla']['menunggu']) ?></div>
                <div class="small text-muted">Menunggu</div>
              </div>
            </div>
          </div>

          <div class="mt-auto pt-3 border-top d-flex flex-wrap gap-2">
            <a href="<?= site_url('admin/rumah-ibadah?jenis=Mushalla') ?>" class="btn btn-adm-secondary flex-fill py-2">
              <i class="fa-solid fa-folder-open"></i>Buka Data Mushalla &rarr;
            </a>
            <?php if (empty($is_readonly)): ?>
              <a href="<?= site_url('admin/rumah-ibadah/tambah?jenis=Mushalla') ?>" class="btn btn-adm-ghost py-2">
                <i class="fa-solid fa-plus"></i>Tambah Mushalla
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php else: ?>
  <!-- ==================== DAFTAR TERPISAH: MASJID ATAU MUSHALLA ==================== -->
  <div class="adm-page-head">
    <div>
      <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <a href="<?= site_url('admin/rumah-ibadah') ?>" class="small fw-semibold text-decoration-none">&larr; Pilih Masjid / Mushalla</a>
        <span class="text-muted">&bull;</span>
        <div class="adm-pill-tabs">
          <a class="adm-pill-tab <?= ($selected_jenis === 'Masjid') ? 'active' : '' ?>" href="<?= site_url('admin/rumah-ibadah?jenis=Masjid') ?>">
            <i class="fa-solid fa-mosque"></i>Masjid (<?= (int)$jenis_cards['Masjid']['total'] ?>)
          </a>
          <a class="adm-pill-tab <?= ($selected_jenis === 'Mushalla') ? 'active' : '' ?>" href="<?= site_url('admin/rumah-ibadah?jenis=Mushalla') ?>">
            <i class="fa-solid fa-star-and-crescent"></i>Mushalla (<?= (int)$jenis_cards['Mushalla']['total'] ?>)
          </a>
        </div>
      </div>
      <h1 class="adm-page-title"><?= !empty($is_readonly) ? ('Ringkasan Data ' . e($selected_jenis)) : ('Data ' . e($selected_jenis)) ?></h1>
      <p class="adm-page-sub"><?= !empty($is_readonly) ? ('Daftar ringkas read-only ' . e($selected_jenis) . ' di wilayah Anda.') : ('Kelola profil, koordinat, pengurus, buku kas, dan verifikasi ' . e($selected_jenis) . ' se-Kalimantan Tengah.') ?></p>
    </div>
    <div class="adm-page-actions">
      <?php if (empty($is_readonly)): ?>
        <a href="<?= site_url('admin/kas?jenis=' . urlencode($selected_jenis)) ?>" class="btn btn-adm-ghost btn-sm">
          <i class="fa-solid fa-wallet text-success"></i>Kas <?= e($selected_jenis) ?>
        </a>
      <?php endif; ?>
      <a href="<?= site_url('admin/laporan?jenis=' . urlencode($selected_jenis)) ?>" class="btn btn-adm-ghost btn-sm">
        <i class="fa-solid fa-file-export"></i>Export
      </a>
      <?php if (empty($is_readonly)): ?>
        <a href="<?= site_url('admin/rumah-ibadah/tambah?jenis=' . urlencode($selected_jenis)) ?>" class="btn btn-adm-primary btn-sm">
          <i class="fa-solid fa-plus"></i>Tambah <?= e($selected_jenis) ?>
        </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Toolbar Card: Status Quick Tabs + Compact Filters -->
  <div class="card mb-4">
    <div class="card-body py-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
        <div class="adm-pill-tabs" id="statusPillGroup">
          <button type="button" class="adm-pill-tab <?= ($filter_status === '' || !$filter_status) ? 'active' : '' ?>" data-status="">Semua</button>
          <button type="button" class="adm-pill-tab <?= ($filter_status === 'disetujui') ? 'active' : '' ?>" data-status="disetujui">Disetujui</button>
          <button type="button" class="adm-pill-tab <?= ($filter_status === 'menunggu') ? 'active' : '' ?>" data-status="menunggu">Menunggu</button>
          <button type="button" class="adm-pill-tab <?= ($filter_status === 'ditolak') ? 'active' : '' ?>" data-status="ditolak">Ditolak</button>
        </div>
        <input type="hidden" id="admStatus" value="<?= e($filter_status) ?>">
        <input type="hidden" id="admJenis" value="<?= e($selected_jenis) ?>">
        <button type="button" id="btnResetFilters" class="btn btn-adm-ghost btn-sm">
          <i class="fa-solid fa-rotate-left"></i>Reset Filter
        </button>
      </div>

      <div class="row g-3 align-items-end">
        <div class="col-sm-6 col-md-4">
          <label class="form-label mb-1">Kabupaten / Kota</label>
          <select id="admKab" class="form-select form-select-sm" <?= !empty($user_scope['kabupaten_kota_id']) ? 'disabled' : '' ?>>
            <?php if (empty($user_scope['kabupaten_kota_id'])): ?>
              <option value="">Semua Kab/Kota (14)</option>
            <?php endif; ?>
            <?php foreach ($kabupatens as $k): ?>
              <option value="<?= (int)$k->id ?>" <?= ((int)$user_scope['kabupaten_kota_id'] === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-sm-6 col-md-4">
          <label class="form-label mb-1">Kecamatan</label>
          <select id="admKec" class="form-select form-select-sm" <?= !empty($user_scope['kecamatan_id']) ? 'disabled' : '' ?> data-selected="<?= (int)$user_scope['kecamatan_id'] ?>">
            <?php if (empty($user_scope['kecamatan_id'])): ?>
              <option value="">Semua Kecamatan</option>
            <?php endif; ?>
            <?php foreach ($kecamatans as $kc): ?>
              <option value="<?= (int)$kc->id ?>" <?= ((int)$user_scope['kecamatan_id'] === (int)$kc->id) ? 'selected' : '' ?>><?= e($kc->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label mb-1">Tipologi <?= e($selected_jenis) ?></label>
          <select id="admTipologi" class="form-select form-select-sm">
            <option value="">Semua Tipologi <?= e($selected_jenis) ?></option>
            <?php foreach ($tipologis as $t): ?>
              <option value="<?= (int)$t->id ?>"><?= e($t->nama) ?></option>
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
              <th>Kode Registrasi</th>
              <th>Nama &amp; Alamat</th>
              <th>Tipologi</th>
              <th>Wilayah</th>
              <th>Status</th>
              <th>Kapasitas</th>
              <th class="text-center" style="width:185px;">Aksi</th>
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
                <h5 class="h6 fw-bold mb-1">Hapus Data <?= e($selected_jenis) ?>?</h5>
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
      searchDelay: 250,
      pageLength: 10,
      order: [[1, "asc"]],
      language: {
        search: "",
        searchPlaceholder: "Ketik nama ' . strtolower($selected_jenis) . ', kode registrasi, alamat...",
        lengthMenu: "Tampilkan _MENU_",
        info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
        infoEmpty: "Menampilkan 0 data",
        emptyTable: "Belum ada data ' . strtolower($selected_jenis) . ' tercatat.",
        zeroRecords: "Tidak ada data yang cocok dengan pencarian Anda.",
        processing: "Memuat data...",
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

    $("#admKab, #admKec, #admTipologi").on("change", function() {
      dt.ajax.reload();
    });

    $("#btnResetFilters").on("click", function() {
      $("#admTipologi, #admStatus").val("");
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
<?php endif; ?>
