<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Master Wilayah Provinsi Kalimantan Tengah</h1>
    <p class="adm-page-sub">Hierarki administratif terkunci di Provinsi <?= e($provinsi ? $provinsi->nama : 'Kalimantan Tengah') ?> (Kode <?= e($provinsi ? $provinsi->kode : '62') ?>).</p>
  </div>
  <div class="adm-pill-tabs">
    <a class="adm-pill-tab <?= ($active_tab === 'kabupaten') ? 'active' : '' ?>" href="<?= site_url('admin/master/wilayah?tab=kabupaten') ?>">Kab/Kota (<?= count($kabupatens) ?>)</a>
    <a class="adm-pill-tab <?= ($active_tab === 'kecamatan') ? 'active' : '' ?>" href="<?= site_url('admin/master/wilayah?tab=kecamatan') ?>">Kecamatan (<?= count($kecamatans) ?>)</a>
    <a class="adm-pill-tab <?= ($active_tab === 'kelurahan') ? 'active' : '' ?>" href="<?= site_url('admin/master/wilayah?tab=kelurahan') ?>">Kelurahan/Desa (<?= count($kelurahans) ?>)</a>
  </div>
</div>

<?php if ($active_tab === 'kabupaten'): ?>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card sticky-lg-top" style="top:82px;">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Tambah / Edit Kabupaten &amp; Kota</h2></div>
        <div class="card-body">
          <form action="<?= site_url('admin/master/kabupaten-simpan') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="mKabId" value="">
            <div class="row g-2 mb-2">
              <div class="col-7"><label class="form-label small">Kode BPS</label><input type="text" name="kode" id="mKabKode" class="form-control form-control-sm" placeholder="62.71" required></div>
              <div class="col-5"><label class="form-label small">Kode DMI</label><input type="text" name="kode_dmi" id="mKabDmi" class="form-control form-control-sm" placeholder="01" maxlength="2" required></div>
            </div>
            <div class="mb-2"><label class="form-label small">Nama Kabupaten / Kota</label><input type="text" name="nama" id="mKabNama" class="form-control form-control-sm" required></div>
            <div class="mb-2">
              <label class="form-label small">Tipe</label>
              <select name="tipe" id="mKabTipe" class="form-select form-select-sm"><option value="Kabupaten">Kabupaten</option><option value="Kota">Kota</option></select>
            </div>
            <div class="row g-2 mb-3">
              <div class="col-6"><label class="form-label small">Latitude</label><input type="text" name="latitude" id="mKabLat" class="form-control form-control-sm"></div>
              <div class="col-6"><label class="form-label small">Longitude</label><input type="text" name="longitude" id="mKabLng" class="form-control form-control-sm"></div>
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-adm-primary btn-sm flex-grow-1">Simpan</button>
              <button type="reset" class="btn btn-adm-ghost btn-sm" onclick="document.getElementById('mKabId').value='';">Reset</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center gap-2">
          <span class="fw-bold small">Daftar Kabupaten / Kota</span>
          <input type="search" class="form-control form-control-sm adm-data-search" style="max-width:220px;" placeholder="Cari wilayah..." data-table-filter="#tblMasterKab">
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table id="tblMasterKab" class="table table-hover align-middle small mb-0">
              <thead><tr><th>Kode</th><th>Kode DMI</th><th>Nama Wilayah</th><th>Kecamatan</th><th class="text-center">Aksi</th></tr></thead>
              <tbody>
                <?php foreach ($kabupatens as $k): ?>
                  <tr>
                    <td><span class="badge-simas-id"><?= e($k->kode) ?></span></td>
                    <td class="font-monospace"><?= e($k->kode_dmi) ?></td>
                    <td class="fw-semibold text-dark"><?= e($k->nama) ?></td>
                    <td><a href="<?= site_url('admin/master/wilayah?tab=kecamatan&kab_id=' . (int)$k->id) ?>" class="badge badge-simas-emerald text-decoration-none"><?= (int)$k->total_kecamatan ?> Kec.</a></td>
                    <td class="text-center text-nowrap">
                      <button type="button" class="btn btn-adm-ghost btn-sm py-0 px-2 btn-edit-kab" data-id="<?= (int)$k->id ?>" data-kode="<?= e($k->kode) ?>" data-dmi="<?= e($k->kode_dmi) ?>" data-nama="<?= e($k->nama) ?>" data-tipe="<?= e($k->tipe) ?>" data-lat="<?= e($k->latitude) ?>" data-lng="<?= e($k->longitude) ?>"><i class="fa-solid fa-pen"></i></button>
                      <form action="<?= site_url('admin/master/kabupaten-hapus/' . (int)$k->id) ?>" method="post" class="d-inline" data-confirm="Hapus data <?= e($k->nama) ?>?" data-confirm-title="Hapus Kabupaten/Kota?">
                        <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2"><i class="fa-solid fa-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($active_tab === 'kecamatan'): ?>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card sticky-lg-top" style="top:82px;">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Tambah / Edit Kecamatan</h2></div>
        <div class="card-body">
          <form action="<?= site_url('admin/master/kecamatan-simpan') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="mKecId" value="">
            <div class="mb-2">
              <label class="form-label small">Kabupaten / Kota</label>
              <select name="kabupaten_kota_id" id="mKecKab" class="form-select form-select-sm" required>
                <option value="">-- Pilih Kab/Kota --</option>
                <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ($filter_kab === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="row g-2 mb-2">
              <div class="col-7"><label class="form-label small">Kode</label><input type="text" name="kode" id="mKecKode" class="form-control form-control-sm" placeholder="62.71.03" required></div>
              <div class="col-5"><label class="form-label small">Kode DMI</label><input type="text" name="kode_dmi" id="mKecDmi" class="form-control form-control-sm" placeholder="01" maxlength="2" required></div>
            </div>
            <div class="mb-2"><label class="form-label small">Nama Kecamatan</label><input type="text" name="nama" id="mKecNama" class="form-control form-control-sm" required></div>
            <div class="row g-2 mb-3">
              <div class="col-6"><label class="form-label small">Latitude</label><input type="text" name="latitude" id="mKecLat" class="form-control form-control-sm"></div>
              <div class="col-6"><label class="form-label small">Longitude</label><input type="text" name="longitude" id="mKecLng" class="form-control form-control-sm"></div>
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-adm-primary btn-sm flex-grow-1">Simpan</button>
              <button type="reset" class="btn btn-adm-ghost btn-sm" onclick="document.getElementById('mKecId').value='';">Reset</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
          <form method="get" action="<?= site_url('admin/master/wilayah') ?>" class="d-flex gap-2">
            <input type="hidden" name="tab" value="kecamatan">
            <select name="kab_id" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">Semua Kab/Kota</option>
              <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ($filter_kab === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
            </select>
          </form>
          <input type="search" class="form-control form-control-sm adm-data-search" style="max-width:210px;" placeholder="Cari kecamatan..." data-table-filter="#tblMasterKec">
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table id="tblMasterKec" class="table table-hover align-middle small mb-0">
              <thead><tr><th>Kode</th><th>Kecamatan</th><th>Kab/Kota</th><th>Kel/Desa</th><th class="text-center">Aksi</th></tr></thead>
              <tbody>
                <?php foreach ($kecamatans as $kc): ?>
                  <tr>
                    <td><span class="badge-simas-id"><?= e($kc->kode) ?></span></td>
                    <td class="fw-semibold text-dark"><?= e($kc->nama) ?></td>
                    <td><?= e($kc->kabupaten_nama) ?></td>
                    <td><a href="<?= site_url('admin/master/wilayah?tab=kelurahan&kab_id=' . (int)$kc->kabupaten_kota_id . '&kec_id=' . (int)$kc->id) ?>" class="badge badge-simas-emerald text-decoration-none"><?= (int)$kc->total_kelurahan ?> Kel.</a></td>
                    <td class="text-center text-nowrap">
                      <button type="button" class="btn btn-adm-ghost btn-sm py-0 px-2 btn-edit-kec" data-id="<?= (int)$kc->id ?>" data-kab="<?= (int)$kc->kabupaten_kota_id ?>" data-kode="<?= e($kc->kode) ?>" data-dmi="<?= e($kc->kode_dmi) ?>" data-nama="<?= e($kc->nama) ?>" data-lat="<?= e($kc->latitude) ?>" data-lng="<?= e($kc->longitude) ?>"><i class="fa-solid fa-pen"></i></button>
                      <form action="<?= site_url('admin/master/kecamatan-hapus/' . (int)$kc->id) ?>" method="post" class="d-inline" data-confirm="Hapus Kecamatan <?= e($kc->nama) ?>?" data-confirm-title="Hapus Kecamatan?">
                        <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2"><i class="fa-solid fa-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php else: ?>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card sticky-lg-top" style="top:82px;">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Tambah / Edit Kelurahan / Desa</h2></div>
        <div class="card-body">
          <form action="<?= site_url('admin/master/kelurahan-simpan') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="mKelId" value="">
            <div class="mb-2">
              <label class="form-label small">Kecamatan</label>
              <select name="kecamatan_id" id="mKelKec" class="form-select form-select-sm" required>
                <option value="">-- Pilih Kecamatan --</option>
                <?php foreach ($kecamatans as $kc): ?><option value="<?= (int)$kc->id ?>" <?= ($filter_kec === (int)$kc->id) ? 'selected' : '' ?>><?= e($kc->nama) ?> (<?= e($kc->kabupaten_nama) ?>)</option><?php endforeach; ?>
              </select>
            </div>
            <div class="mb-2"><label class="form-label small">Kode Kelurahan/Desa</label><input type="text" name="kode" id="mKelKode" class="form-control form-control-sm" required></div>
            <div class="mb-2"><label class="form-label small">Nama</label><input type="text" name="nama" id="mKelNama" class="form-control form-control-sm" required></div>
            <div class="mb-3"><label class="form-label small">Jenis</label><select name="jenis" id="mKelJenis" class="form-select form-select-sm"><option value="Kelurahan">Kelurahan</option><option value="Desa">Desa</option></select></div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-adm-primary btn-sm flex-grow-1">Simpan</button>
              <button type="reset" class="btn btn-adm-ghost btn-sm" onclick="document.getElementById('mKelId').value='';">Reset</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
          <form method="get" action="<?= site_url('admin/master/wilayah') ?>">
            <input type="hidden" name="tab" value="kelurahan">
            <select name="kab_id" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">Semua Kab/Kota</option>
              <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ($filter_kab === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
            </select>
          </form>
          <input type="search" class="form-control form-control-sm adm-data-search" style="max-width:210px;" placeholder="Cari kelurahan/desa..." data-table-filter="#tblMasterKel">
        </div>
        <div class="card-body p-0">
          <div class="table-responsive" style="max-height:540px; overflow-y:auto;">
            <table id="tblMasterKel" class="table table-hover align-middle small mb-0">
              <thead><tr><th>Kode</th><th>Kelurahan / Desa</th><th>Kecamatan</th><th>Kab/Kota</th><th class="text-center">Aksi</th></tr></thead>
              <tbody>
                <?php foreach ($kelurahans as $kl): ?>
                  <tr>
                    <td><span class="badge-simas-id"><?= e($kl->kode) ?></span></td>
                    <td class="fw-semibold text-dark"><?= e($kl->jenis) ?> <?= e($kl->nama) ?></td>
                    <td><?= e($kl->kecamatan_nama) ?></td>
                    <td><?= e($kl->kabupaten_nama) ?></td>
                    <td class="text-center text-nowrap">
                      <button type="button" class="btn btn-adm-ghost btn-sm py-0 px-2 btn-edit-kel" data-id="<?= (int)$kl->id ?>" data-kec="<?= (int)$kl->kecamatan_id ?>" data-kode="<?= e($kl->kode) ?>" data-nama="<?= e($kl->nama) ?>" data-jenis="<?= e($kl->jenis) ?>"><i class="fa-solid fa-pen"></i></button>
                      <form action="<?= site_url('admin/master/kelurahan-hapus/' . (int)$kl->id) ?>" method="post" class="d-inline" data-confirm="Hapus <?= e($kl->nama) ?>?" data-confirm-title="Hapus Kelurahan/Desa?">
                        <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2"><i class="fa-solid fa-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php
$page_script = '<script>
$(function() {
  $(".btn-edit-kab").on("click", function() {
    $("#mKabId").val($(this).data("id")); $("#mKabKode").val($(this).data("kode")); $("#mKabDmi").val($(this).data("dmi"));
    $("#mKabNama").val($(this).data("nama")); $("#mKabTipe").val($(this).data("tipe")); $("#mKabLat").val($(this).data("lat")); $("#mKabLng").val($(this).data("lng"));
    AdminUI.flashCard("#mKabId");
  });
  $(".btn-edit-kec").on("click", function() {
    $("#mKecId").val($(this).data("id")); $("#mKecKab").val($(this).data("kab")); $("#mKecKode").val($(this).data("kode"));
    $("#mKecDmi").val($(this).data("dmi")); $("#mKecNama").val($(this).data("nama")); $("#mKecLat").val($(this).data("lat")); $("#mKecLng").val($(this).data("lng"));
    AdminUI.flashCard("#mKecId");
  });
  $(".btn-edit-kel").on("click", function() {
    $("#mKelId").val($(this).data("id")); $("#mKelKec").val($(this).data("kec")); $("#mKelKode").val($(this).data("kode"));
    $("#mKelNama").val($(this).data("nama")); $("#mKelJenis").val($(this).data("jenis"));
    AdminUI.flashCard("#mKelId");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
