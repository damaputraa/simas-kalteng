<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Master Status Tanah</h1>
    <p class="adm-page-sub">Kelola opsi status legalitas tanah (Wakaf, SHM, Girik/SKT, HGB, Aset Pemda).</p>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="card sticky-lg-top" style="top:82px;">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Tambah / Edit Status Tanah</h2></div>
      <div class="card-body">
        <form action="<?= site_url('admin/master/status-tanah-simpan') ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="id" id="stId" value="">
          <div class="mb-2"><label class="form-label small">Nama Status Tanah</label><input type="text" name="nama" id="stNama" class="form-control form-control-sm" required></div>
          <div class="mb-3"><label class="form-label small">Keterangan</label><textarea name="keterangan" id="stKet" rows="3" class="form-control form-control-sm"></textarea></div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-adm-primary btn-sm flex-grow-1">Simpan</button>
            <button type="reset" class="btn btn-adm-ghost btn-sm" onclick="document.getElementById('stId').value='';">Reset</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card">
      <div class="card-header"><h2 class="adm-card-title">Daftar Status Tanah (<?= count($items) ?>)</h2></div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Ketik nama status tanah atau keterangan...">
            <thead><tr><th>Status Tanah</th><th>Keterangan</th><th>Digunakan</th><th class="text-center" data-no-sort="true">Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($items as $it): ?>
                <tr>
                  <td class="fw-semibold text-dark"><?= e($it->nama) ?></td>
                  <td class="text-muted"><?= e($it->keterangan) ?></td>
                  <td><span class="badge bg-light text-dark border"><?= (int)$it->total_digunakan ?> data</span></td>
                  <td class="text-center text-nowrap">
                    <button type="button" class="btn btn-adm-ghost btn-sm py-0 px-2 btn-edit-st" data-id="<?= (int)$it->id ?>" data-nama="<?= e($it->nama) ?>" data-ket="<?= e($it->keterangan) ?>"><i class="fa-solid fa-pen"></i></button>
                    <form action="<?= site_url('admin/master/status-tanah-hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Hapus status tanah <?= e($it->nama) ?>?" data-confirm-title="Hapus Status Tanah?">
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
  $(".btn-edit-st").on("click", function() {
    $("#stId").val($(this).data("id")); $("#stNama").val($(this).data("nama")); $("#stKet").val($(this).data("ket"));
    AdminUI.flashCard("#stId");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
