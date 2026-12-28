<?php
$role    = $current_user->role_slug;
$is_prov = is_prov_admin($role);
$is_kab  = ($role === 'admin_kabkota');
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= e(ui_text('sosmed_title', 'Media Sosial Resmi')) ?></h1>
    <p class="adm-page-sub">
      <?php if ($is_prov): ?>
        <?= e(ui_text('sosmed_sub', 'Tambahkan dan kelola tautan media sosial resmi PW DMI Prov Kalteng (tampil di Footer, Struktur Organisasi Provinsi, Tentang, & Kontak publik), PD DMI Kab/Kota, maupun Masjid/Mushalla.')) ?>
      <?php elseif ($is_kab): ?>
        Tambahkan tautan media sosial resmi <strong>PD DMI <?= e($current_user->kabupaten_nama) ?></strong> (otomatis tampil di halaman publik Struktur Organisasi wilayah Anda).
      <?php else: ?>
        Tambahkan tautan media sosial resmi <strong><?= e($current_user->masjid_nama ?: 'Masjid / Mushalla Anda') ?></strong> (otomatis tampil di halaman publik Profil Masjid Anda).
      <?php endif; ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <button type="button" class="btn btn-adm-primary btn-sm" id="btnTambahSosmed" data-bs-toggle="modal" data-bs-target="#modalSosmed">
      <i class="fa-solid fa-plus"></i><?= e(ui_text('sosmed_btn_tambah', 'Tambahkan Sosmed')) ?>
    </button>
  </div>
</div>

<!-- Filter Bar -->
<?php if (card_enabled('card_sos_filter', $role)): ?>
<div class="adm-card mb-4">
  <div class="adm-card-body py-3">
    <form method="get" action="<?= site_url('admin/sosmed') ?>" class="row g-2 align-items-end adm-filter-bar">
      <?php if ($is_prov): ?>
        <div class="col-sm-6 col-md-4">
          <label class="form-label mb-1">Tingkat / Pemilik</label>
          <select name="scope_type" class="form-select form-select-sm">
            <option value="">-- Semua Tingkat --</option>
            <option value="provinsi" <?= ($filters['scope_type'] === 'provinsi') ? 'selected' : '' ?>>PW DMI Provinsi Kalteng (Portal Publik)</option>
            <option value="kabkota" <?= ($filters['scope_type'] === 'kabkota') ? 'selected' : '' ?>>PD DMI Kabupaten / Kota</option>
            <option value="masjid" <?= ($filters['scope_type'] === 'masjid') ? 'selected' : '' ?>>Masjid / Mushalla</option>
          </select>
        </div>
      <?php endif; ?>
      <div class="col-sm-6 col-md-4">
        <label class="form-label mb-1">Platform Media Sosial</label>
        <select name="platform" class="form-select form-select-sm">
          <option value="">-- Semua Platform --</option>
          <?php foreach ($platforms as $pname => $pmeta): ?>
            <option value="<?= e($pname) ?>" <?= ($filters['platform'] === $pname) ? 'selected' : '' ?>><?= e($pname) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-adm-primary btn-sm flex-fill"><i class="fa-solid fa-filter"></i>Filter</button>
        <a href="<?= site_url('admin/sosmed') ?>" class="btn btn-adm-ghost btn-sm">Reset</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- Daftar Sosmed -->
<?php if (card_enabled('card_sos_tabel', $role)): ?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-share-nodes text-success"></i>Daftar Tautan Media Sosial (<?= count($items) ?>)</h2>
  </div>
  <div class="adm-card-body">
    <?php if (empty($items)): ?>
      <div class="adm-empty py-5">
        <div class="adm-empty-icon"><i class="fa-solid fa-share-nodes"></i></div>
        <div class="fw-semibold text-dark small mb-1">Belum ada tautan media sosial ditambahkan</div>
        <div class="small mb-3">Klik tombol <strong>Tambahkan Sosmed</strong> untuk menambahkan Instagram, Facebook, YouTube, TikTok, WhatsApp, atau Website resmi.</div>
        <button type="button" class="btn btn-adm-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSosmed">
          <i class="fa-solid fa-plus"></i>Tambahkan Sosmed Sekarang
        </button>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Cari platform, nama akun, atau tautan..." data-dt-empty="Belum ada data media sosial.">
          <thead>
            <tr>
              <th style="width:55px;">Urut</th>
              <th>Platform</th>
              <th>Nama Akun &amp; Tautan</th>
              <?php if ($is_prov): ?><th>Pemilik / Wilayah</th><?php endif; ?>
              <th>Status</th>
              <th class="text-end" data-no-sort="true">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $sm):
              $pm = Sosmed_model::platform_meta($sm->platform);
            ?>
              <tr>
                <td class="text-muted tabular-nums"><?= (int)$sm->urutan ?></td>
                <td>
                  <span class="badge px-2 py-1 border" style="background:<?= e($pm['bg']) ?>; color:<?= e($pm['color']) ?>; border-color:rgba(0,0,0,0.08) !important;">
                    <i class="<?= e($pm['icon']) ?> me-1"></i><?= e($sm->platform) ?>
                  </span>
                </td>
                <td>
                  <div class="fw-bold text-dark"><?= e($sm->nama_akun) ?></div>
                  <a href="<?= e($sm->url) ?>" target="_blank" rel="noopener" class="text-muted text-decoration-none d-inline-block text-truncate" style="max-width:340px; font-size:0.76rem;">
                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i><?= e($sm->url) ?>
                  </a>
                </td>
                <?php if ($is_prov): ?>
                  <td>
                    <?php if ($sm->scope_type === 'provinsi'): ?>
                      <span class="badge badge-simas-emerald">PW DMI Prov Kalteng</span>
                    <?php elseif ($sm->scope_type === 'kabkota'): ?>
                      <span class="badge badge-simas-teal">PD DMI</span>
                      <div class="small fw-semibold text-dark mt-1"><?= e($sm->kabupaten_nama ?: '-') ?></div>
                    <?php else: ?>
                      <span class="badge badge-simas-gold"><?= e($sm->jenis_ri ?: 'Masjid') ?></span>
                      <div class="small fw-semibold text-dark mt-1"><?= e($sm->masjid_nama ?: '-') ?></div>
                    <?php endif; ?>
                  </td>
                <?php endif; ?>
                <td>
                  <?= ((int)$sm->is_active === 1) ? '<span class="badge bg-success-subtle text-success">Tampil Publik</span>' : '<span class="badge bg-secondary-subtle text-secondary">Disembunyikan</span>' ?>
                </td>
                <td class="text-end text-nowrap">
                  <div class="d-inline-flex gap-1">
                    <a href="<?= e($sm->url) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary adm-action-btn" title="Buka Tautan"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    <button type="button" class="btn btn-outline-success adm-action-btn btn-edit-sosmed"
                      data-id="<?= (int)$sm->id ?>"
                      data-scope="<?= e($sm->scope_type) ?>"
                      data-kab="<?= (int)$sm->kabupaten_kota_id ?>"
                      data-masjid="<?= (int)$sm->rumah_ibadah_id ?>"
                      data-platform="<?= e($sm->platform) ?>"
                      data-nama="<?= e($sm->nama_akun) ?>"
                      data-url="<?= e($sm->url) ?>"
                      data-urutan="<?= (int)$sm->urutan ?>"
                      data-active="<?= (int)$sm->is_active ?>" title="Edit">
                      <i class="fa-solid fa-pen"></i>
                    </button>
                    <form action="<?= site_url('admin/sosmed/hapus/' . (int)$sm->id) ?>" method="post" class="d-inline" data-confirm="Hapus tautan <?= e($sm->platform) ?> (<?= e($sm->nama_akun) ?>)?">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<!-- Modal Tambah / Edit Media Sosial -->
<div class="modal fade" id="modalSosmed" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold" id="modalSosmedTitle"><i class="fa-solid fa-share-nodes text-success me-2"></i>Tambahkan Media Sosial</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/sosmed/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="smId" value="0">
        <div class="modal-body d-grid gap-3 small">
          <?php if ($is_prov): ?>
            <div>
              <label class="form-label fw-semibold">Tampilkan Untuk <span class="text-danger">*</span></label>
              <select name="scope_type" id="smScope" class="form-select form-select-sm">
                <option value="provinsi">PW DMI Prov Kalteng (Footer, Struktur Provinsi, Tentang &amp; Kontak Publik)</option>
                <option value="kabkota">PD DMI Kabupaten / Kota (Halaman Struktur Organisasi)</option>
                <option value="masjid">Masjid / Mushalla (Halaman Profil Masjid)</option>
              </select>
            </div>
            <div id="wrapSmKab" class="d-none">
              <label class="form-label fw-semibold">Pilih Kabupaten / Kota <span class="text-danger">*</span></label>
              <select name="kabupaten_kota_id" id="smKab" class="form-select form-select-sm">
                <option value="">-- Pilih Kab/Kota --</option>
                <?php foreach ($kabupatens as $kb): ?>
                  <option value="<?= (int)$kb->id ?>"><?= e($kb->nama) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div id="wrapSmMasjid" class="d-none">
              <label class="form-label fw-semibold">Pilih Masjid / Mushalla <span class="text-danger">*</span></label>
              <select name="rumah_ibadah_id" id="smMasjid" class="form-select form-select-sm adm-select-search" data-search-placeholder="Ketik nama masjid/mushalla...">
                <option value="">-- Pilih Masjid/Mushalla --</option>
                <?php foreach ($masjids as $ms): ?>
                  <option value="<?= (int)$ms->id ?>">[<?= e($ms->jenis) ?>] <?= e($ms->nama) ?> (<?= e($ms->kabupaten_nama) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>

          <div>
            <label class="form-label fw-semibold">Platform Media Sosial <span class="text-danger">*</span></label>
            <select name="platform" id="smPlatform" class="form-select form-select-sm" required>
              <?php foreach ($platforms as $pname => $pmeta): ?>
                <option value="<?= e($pname) ?>" data-ph="<?= e($pmeta['placeholder']) ?>"><?= e($pname) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="form-label fw-semibold">Nama Akun / Label Tampil <span class="text-danger">*</span></label>
            <input type="text" name="nama_akun" id="smNama" class="form-control form-control-sm" placeholder="Contoh: @pwdmikalteng atau Masjid Raya Darussalam" required>
          </div>
          <div>
            <label class="form-label fw-semibold">Link / URL Profil <span class="text-danger">*</span></label>
            <input type="text" name="url" id="smUrl" class="form-control form-control-sm" placeholder="https://instagram.com/namaakun" required>
            <div class="form-text">Untuk WhatsApp boleh langsung ketik nomor (mis. 0812xxxxxxxx), otomatis diubah ke tautan wa.me.</div>
          </div>
          <div class="row g-2 align-items-center">
            <div class="col-4">
              <label class="form-label fw-semibold">Urutan</label>
              <input type="number" name="urutan" id="smUrutan" class="form-control form-control-sm" min="1" value="<?= (count($items) + 1) * 10 ?>">
            </div>
            <div class="col-8 pt-3">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="smActive" checked>
                <label class="form-check-label fw-semibold" for="smActive">Tampilkan di Portal Publik</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Sosmed</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
$def_ur = (count($items) + 1) * 10;
$page_script = '<script>
$(function() {
  function syncScope() {
    var s = $("#smScope").val();
    $("#wrapSmKab").toggleClass("d-none", s !== "kabkota");
    $("#wrapSmMasjid").toggleClass("d-none", s !== "masjid");
  }
  $("#smScope").on("change", syncScope);

  $("#smPlatform").on("change", function() {
    var ph = $(this).find("option:selected").data("ph");
    if (ph) $("#smUrl").attr("placeholder", ph);
  });

  $("#btnTambahSosmed").on("click", function() {
    $("#smId").val("0");
    if ($("#smScope").length) { $("#smScope").val("provinsi"); syncScope(); }
    $("#smKab, #smMasjid, #smNama, #smUrl").val("");
    $("#smPlatform").val("Instagram").trigger("change");
    $("#smUrutan").val("' . $def_ur . '");
    $("#smActive").prop("checked", true);
    $("#modalSosmedTitle").html("<i class=\"fa-solid fa-share-nodes text-success me-2\"></i>Tambahkan Media Sosial");
  });

  $(document).on("click", ".btn-edit-sosmed", function() {
    var $b = $(this);
    $("#smId").val($b.data("id"));
    if ($("#smScope").length) {
      $("#smScope").val($b.data("scope") || "provinsi");
      syncScope();
      $("#smKab").val($b.data("kab") || "");
      $("#smMasjid").val($b.data("masjid") || "").trigger("change");
    }
    $("#smPlatform").val($b.data("platform") || "Instagram").trigger("change");
    $("#smNama").val($b.data("nama"));
    $("#smUrl").val($b.data("url"));
    $("#smUrutan").val($b.data("urutan") || 10);
    $("#smActive").prop("checked", parseInt($b.data("active"), 10) === 1);
    $("#modalSosmedTitle").html("<i class=\"fa-solid fa-pen text-warning me-2\"></i>Edit Media Sosial");
    new bootstrap.Modal(document.getElementById("modalSosmed")).show();
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
