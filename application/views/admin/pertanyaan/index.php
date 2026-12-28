<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kelola FAQ Portal Publik</h1>
    <p class="adm-page-sub">Atur pertanyaan dan jawaban yang tampil pada halaman FAQ publik.</p>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="card sticky-lg-top" style="top:82px;">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Tambah / Edit FAQ</h2></div>
      <div class="card-body">
        <form action="<?= site_url('admin/pertanyaan/simpan') ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="id" id="fqId" value="">
          <div class="mb-2"><label class="form-label small">Pertanyaan <span class="text-danger">*</span></label><input type="text" name="pertanyaan" id="fqQ" class="form-control form-control-sm" required></div>
          <div class="mb-2"><label class="form-label small">Jawaban <span class="text-danger">*</span></label><textarea name="jawaban" id="fqA" rows="4" class="form-control form-control-sm" required></textarea></div>
          <div class="row g-2 mb-3 align-items-center">
            <div class="col-5"><label class="form-label small">Urutan</label><input type="number" name="urutan" id="fqU" class="form-control form-control-sm" value="1" min="1"></div>
            <div class="col-7 pt-3">
              <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="fqAct" checked><label class="form-check-label small" for="fqAct">Aktif di publik</label></div>
            </div>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-adm-primary btn-sm flex-grow-1">Simpan</button>
            <button type="reset" class="btn btn-adm-ghost btn-sm" onclick="document.getElementById('fqId').value='';">Reset</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php if (card_enabled('card_faq_tabel', $current_user->role_slug)): ?>
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">
        <h2 class="adm-card-title"><i class="fa-solid fa-circle-question text-success"></i>Daftar FAQ (<?= count($items) ?>)</h2>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="tblFaq" class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Ketik pertanyaan atau jawaban FAQ..." data-dt-empty="Belum ada item FAQ.">
            <thead><tr><th>#</th><th>Pertanyaan &amp; Jawaban</th><th>Status</th><th class="text-center" data-no-sort="true">Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($items as $it): ?>
                <tr>
                  <td><?= (int)$it->urutan ?></td>
                  <td><div class="fw-semibold text-dark"><?= e($it->pertanyaan) ?></div><div class="text-muted"><?= e(mb_substr($it->jawaban, 0, 140)) ?><?= mb_strlen($it->jawaban) > 140 ? '...' : '' ?></div></td>
                  <td><?= (int)$it->is_active === 1 ? '<span class="badge bg-success-subtle text-success">Aktif</span>' : '<span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>' ?></td>
                  <td class="text-center text-nowrap">
                    <div class="d-inline-flex gap-1">
                      <button type="button" class="btn btn-adm-ghost adm-action-btn btn-edit-faq" data-id="<?= (int)$it->id ?>" data-q="<?= e($it->pertanyaan) ?>" data-a="<?= e($it->jawaban) ?>" data-u="<?= (int)$it->urutan ?>" data-act="<?= (int)$it->is_active ?>"><i class="fa-solid fa-pen"></i></button>
                      <form action="<?= site_url('admin/pertanyaan/hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Hapus item FAQ ini?" data-confirm-title="Hapus FAQ?">
                        <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger adm-action-btn"><i class="fa-solid fa-trash"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php
$page_script = '<script>
$(function() {
  $(".btn-edit-faq").on("click", function() {
    $("#fqId").val($(this).data("id")); $("#fqQ").val($(this).data("q")); $("#fqA").val($(this).data("a"));
    $("#fqU").val($(this).data("u")); $("#fqAct").prop("checked", parseInt($(this).data("act"), 10) === 1);
    AdminUI.flashCard("#fqId");
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
