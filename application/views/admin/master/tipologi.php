<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Master Tipologi Masjid &amp; Mushalla</h1>
    <p class="adm-page-sub">Atur klasifikasi tipologi, kode DMI, serta warna pin marker pada peta sebaran.</p>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="card sticky-lg-top" style="top:82px;">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Tambah / Edit Tipologi</h2></div>
      <div class="card-body">
        <form action="<?= site_url('admin/master/tipologi-simpan') ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="id" id="tId" value="">
          <div class="row g-2 mb-2">
            <div class="col-7">
              <label class="form-label small">Jenis</label>
              <select name="jenis" id="tJenis" class="form-select form-select-sm" required><option value="Masjid">Masjid</option><option value="Mushalla">Mushalla</option></select>
            </div>
            <div class="col-5">
              <label class="form-label small">Kode DMI</label>
              <input type="text" name="kode_dmi" id="tKode" class="form-control form-control-sm" maxlength="2" required>
            </div>
          </div>
          <div class="mb-2"><label class="form-label small">Nama Tipologi</label><input type="text" name="nama" id="tNama" class="form-control form-control-sm" required></div>
          <div class="row g-2 mb-2">
            <div class="col-6">
              <label class="form-label small">Badge</label>
              <select name="badge_color" id="tColor" class="form-select form-select-sm">
                <option value="success">Emerald</option><option value="primary">Slate Dark</option><option value="info">Blue</option><option value="warning">Gold</option><option value="secondary">Neutral</option>
              </select>
            </div>
            <div class="col-3"><label class="form-label small">Warna</label><input type="color" name="warna" id="tWarna" class="form-control form-control-color form-control-sm w-100" value="#00897B"></div>
            <div class="col-3"><label class="form-label small">Urutan</label><input type="number" name="urutan" id="tUrutan" class="form-control form-control-sm" value="1" min="1"></div>
          </div>
          <div class="mb-3"><label class="form-label small">Deskripsi</label><textarea name="deskripsi" id="tDesk" rows="3" class="form-control form-control-sm"></textarea></div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-adm-primary btn-sm flex-grow-1">Simpan</button>
            <button type="reset" class="btn btn-adm-ghost btn-sm" onclick="document.getElementById('tId').value='';">Reset</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <span class="fw-bold small">Daftar Tipologi (<?= count($items) ?>)</span>
        <input type="search" class="form-control form-control-sm adm-data-search" style="max-width:220px;" placeholder="Cari tipologi..." data-table-filter="#tblTipologi">
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table id="tblTipologi" class="table table-hover align-middle small mb-0">
            <thead><tr><th>Jenis</th><th>Kode</th><th>Tipologi &amp; Pin</th><th>Digunakan</th><th class="text-center">Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($items as $it): ?>
                <tr>
                  <td><span class="badge <?= $it->jenis === 'Masjid' ? 'badge-simas-emerald' : 'badge-simas-gold' ?>"><?= e($it->jenis) ?></span></td>
                  <td class="font-monospace"><?= e($it->kode_dmi) ?></td>
                  <td>
                    <div class="d-flex align-items-center gap-2 fw-semibold text-dark">
                      <span class="simas-color-dot" style="background:<?= e($it->warna ?: '#00897B') ?>;"></span>
                      <span><?= e($it->nama) ?></span>
                    </div>
                    <div class="text-muted" style="font-size:0.74rem;"><?= e($it->deskripsi) ?></div>
                  </td>
                  <td><span class="badge bg-light text-dark border"><?= (int)$it->total_digunakan ?> data</span></td>
                  <td class="text-center text-nowrap">
                    <button type="button" class="btn btn-adm-ghost btn-sm py-0 px-2 btn-edit-tip" data-id="<?= (int)$it->id ?>" data-jenis="<?= e($it->jenis) ?>" data-kode="<?= e($it->kode_dmi) ?>" data-nama="<?= e($it->nama) ?>" data-color="<?= e($it->badge_color) ?>" data-warna="<?= e($it->warna) ?>" data-urutan="<?= (int)$it->urutan ?>" data-desk="<?= e($it->deskripsi) ?>"><i class="fa-solid fa-pen"></i></button>
                    <form action="<?= site_url('admin/master/tipologi-hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Hapus tipologi <?= e($it->nama) ?>?" data-confirm-title="Hapus Tipologi?">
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

<?php
$page_script = '<script>
$(function() {
  $(".btn-edit-tip").on("click", function() {
    $("#tId").val($(this).data("id")); $("#tJenis").val($(this).data("jenis")); $("#tKode").val($(this).data("kode"));
    $("#tNama").val($(this).data("nama")); $("#tColor").val($(this).data("color")); $("#tWarna").val($(this).data("warna"));
    $("#tUrutan").val($(this).data("urutan")); $("#tDesk").val($(this).data("desk"));
    AdminUI.flashCard("#tId");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
