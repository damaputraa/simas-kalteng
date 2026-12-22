<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Master Fasilitas Rumah Ibadah</h1>
    <p class="adm-page-sub">Kelola daftar sarana prasarana beserta ikon Font Awesome 6 yang tampil pada profil publik.</p>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="card sticky-lg-top" style="top:82px;">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Tambah / Edit Fasilitas</h2></div>
      <div class="card-body">
        <form action="<?= site_url('admin/master/fasilitas-simpan') ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="id" id="fId" value="">
          <div class="mb-2"><label class="form-label small">Nama Fasilitas</label><input type="text" name="nama" id="fNama" class="form-control form-control-sm" required></div>
          <div class="mb-2">
            <label class="form-label small">Kelas Ikon (Font Awesome 6)</label>
            <input type="text" name="ikon" id="fIkon" class="form-control form-control-sm font-monospace" value="fa-solid fa-check-circle" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-8"><label class="form-label small">Kategori</label><input type="text" name="kategori" id="fKat" class="form-control form-control-sm" value="Sarana Umum"></div>
            <div class="col-4"><label class="form-label small">Urutan</label><input type="number" name="urutan" id="fUrutan" class="form-control form-control-sm" value="1" min="1"></div>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-adm-primary btn-sm flex-grow-1">Simpan</button>
            <button type="reset" class="btn btn-adm-ghost btn-sm" onclick="document.getElementById('fId').value='';">Reset</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <span class="fw-bold small">Daftar Fasilitas (<?= count($items) ?>)</span>
        <input type="search" class="form-control form-control-sm adm-data-search" style="max-width:220px;" placeholder="Cari fasilitas..." data-table-filter="#tblFasilitas">
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table id="tblFasilitas" class="table table-hover align-middle small mb-0">
            <thead><tr><th>Ikon</th><th>Nama Fasilitas</th><th>Kategori</th><th>Dipakai</th><th class="text-center">Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($items as $it): ?>
                <tr>
                  <td style="color:var(--adm-brand);" class="fs-6"><i class="<?= e($it->ikon) ?>"></i></td>
                  <td class="fw-semibold text-dark"><?= e($it->nama) ?></td>
                  <td><span class="badge bg-light text-secondary border"><?= e($it->kategori) ?></span></td>
                  <td><?= (int)$it->total_digunakan ?> lokasi</td>
                  <td class="text-center text-nowrap">
                    <button type="button" class="btn btn-adm-ghost btn-sm py-0 px-2 btn-edit-fas" data-id="<?= (int)$it->id ?>" data-nama="<?= e($it->nama) ?>" data-ikon="<?= e($it->ikon) ?>" data-kat="<?= e($it->kategori) ?>" data-urutan="<?= (int)$it->urutan ?>"><i class="fa-solid fa-pen"></i></button>
                    <form action="<?= site_url('admin/master/fasilitas-hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Hapus fasilitas <?= e($it->nama) ?>?" data-confirm-title="Hapus Fasilitas?">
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
  $(".btn-edit-fas").on("click", function() {
    $("#fId").val($(this).data("id")); $("#fNama").val($(this).data("nama")); $("#fIkon").val($(this).data("ikon"));
    $("#fKat").val($(this).data("kat")); $("#fUrutan").val($(this).data("urutan"));
    AdminUI.flashCard("#fId");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
