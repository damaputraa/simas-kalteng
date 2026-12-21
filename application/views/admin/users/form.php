<?php
$uv = function($field, $default = '') use ($is_edit, $user_item) {
    $p = set_value($field);
    if ($p !== '') return $p;
    return ($is_edit && isset($user_item->$field)) ? $user_item->$field : $default;
};
$sel_role = (int)$uv('role_id', 3);
$sel_kab  = (int)$uv('kabupaten_kota_id', 0);
$sel_kec  = (int)$uv('kecamatan_id', 0);
?>

<div class="d-flex justify-content-between align-items-end mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;"><?= $is_edit ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna Baru' ?></h1>
    <p class="small text-muted mb-0">Tetapkan peran dan kunci wilayah kerja akun untuk memastikan isolasi data RBAC.</p>
  </div>
  <a href="<?= site_url('admin/users') ?>" class="btn btn-adm-ghost btn-sm px-3">&larr; Kembali</a>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger border-0 rounded-3 small mb-3">
    <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-body p-4">
    <form action="<?= $is_edit ? site_url('admin/users/edit/' . (int)$user_item->id) : site_url('admin/users/tambah') ?>" method="post">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label small">Nama Lengkap <span class="text-danger">*</span></label><input type="text" name="nama_lengkap" class="form-control" value="<?= e($uv('nama_lengkap')) ?>" required></div>
        <div class="col-md-6"><label class="form-label small">Jabatan / Instansi</label><input type="text" name="jabatan" class="form-control" value="<?= e($uv('jabatan')) ?>"></div>
        <div class="col-md-4"><label class="form-label small">Username <span class="text-danger">*</span></label><input type="text" name="username" class="form-control" value="<?= e($uv('username')) ?>" required></div>
        <div class="col-md-4"><label class="form-label small">Email <span class="text-danger">*</span></label><input type="email" name="email" class="form-control" value="<?= e($uv('email')) ?>" required></div>
        <div class="col-md-4"><label class="form-label small">No. HP / WA</label><input type="text" name="no_hp" class="form-control" value="<?= e($uv('no_hp')) ?>"></div>

        <div class="col-md-4">
          <label for="uRole" class="form-label small">Role / Level Akses <span class="text-danger">*</span></label>
          <select name="role_id" id="uRole" class="form-select" required>
            <?php foreach ($roles as $r): ?><option value="<?= (int)$r->id ?>" <?= ($sel_role === (int)$r->id) ? 'selected' : '' ?>><?= e($r->nama) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4" id="wrapUserKab">
          <label for="uKab" class="form-label small">Kabupaten / Kota Terkunci</label>
          <select name="kabupaten_kota_id" id="uKab" class="form-select">
            <option value="">-- Pilih Kab/Kota --</option>
            <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ($sel_kab === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4" id="wrapUserKec">
          <label for="uKec" class="form-label small">Kecamatan Terkunci (KUA)</label>
          <select name="kecamatan_id" id="uKec" class="form-select" data-selected="<?= $sel_kec ?>"><option value="">-- Pilih Kecamatan --</option></select>
        </div>

        <div class="col-md-6">
          <label class="form-label small">Password <?= $is_edit ? '(Kosongkan jika tidak diubah)' : '<span class="text-danger">*</span>' ?></label>
          <input type="password" name="password" class="form-control" data-pw-meter="#userPwMeter" <?= $is_edit ? '' : 'required' ?> minlength="8" placeholder="Min. 8 karakter (huruf besar, kecil & angka)">
          <div id="userPwMeter"></div>
        </div>
        <div class="col-md-6 d-flex align-items-end">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="uActive" <?= ((int)$uv('is_active', 1) === 1) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="uActive">Akun Aktif</label>
          </div>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-adm-primary px-4">Simpan Pengguna</button>
        <a href="<?= site_url('admin/users') ?>" class="btn btn-adm-ghost">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php
$page_script = '<script>
$(function() {
  function toggleWilayahByRole() {
    var role = parseInt($("#uRole").val(), 10);
    if (role === 1) { $("#wrapUserKab, #wrapUserKec").hide(); }
    else if (role === 2) { $("#wrapUserKab").show(); $("#wrapUserKec").hide(); }
    else { $("#wrapUserKab, #wrapUserKec").show(); }
  }
  $("#uRole").on("change", toggleWilayahByRole);
  toggleWilayahByRole();

  SimasApp.bindWilayahCascade({
    kabSelector: "#uKab", kecSelector: "#uKec",
    kecPlaceholder: "-- Pilih Kecamatan --",
    selectedKab: "' . $sel_kab . '", selectedKec: "' . $sel_kec . '"
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
