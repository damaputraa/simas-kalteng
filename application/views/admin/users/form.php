<?php
$uv = function($field, $default = '') use ($is_edit, $user_item) {
    $p = set_value($field);
    if ($p !== '') return $p;
    return ($is_edit && isset($user_item->$field)) ? $user_item->$field : $default;
};
$sel_role   = (int)$uv('role_id', 3);
$sel_kab    = (int)$uv('kabupaten_kota_id', 0);
$sel_masjid = (int)$uv('rumah_ibadah_id', 0);
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $is_edit ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna Baru' ?></h1>
    <p class="adm-page-sub">Tetapkan peran (Super Admin PW DMI, PD DMI Kab/Kota, atau Admin Masjid) untuk isolasi hak akses ketat.</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/users') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger small mb-4"><ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h2 class="adm-card-title"><i class="fa-solid fa-user-shield text-success"></i>Informasi Akun &amp; Hak Akses</h2>
  </div>
  <div class="card-body">
    <form action="<?= $is_edit ? site_url('admin/users/edit/' . (int)$user_item->id) : site_url('admin/users/tambah') ?>" method="post">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label small">Nama Lengkap <span class="text-danger">*</span></label><input type="text" name="nama_lengkap" class="form-control" value="<?= e($uv('nama_lengkap')) ?>" required></div>
        <div class="col-md-6"><label class="form-label small">Jabatan</label><input type="text" name="jabatan" class="form-control" value="<?= e($uv('jabatan')) ?>" placeholder="Contoh: Admin Takmir / Pengurus PD DMI"></div>
        <div class="col-md-4"><label class="form-label small">Username <span class="text-danger">*</span></label><input type="text" name="username" class="form-control" value="<?= e($uv('username')) ?>" required></div>
        <div class="col-md-4"><label class="form-label small">Email <span class="text-danger">*</span></label><input type="email" name="email" class="form-control" value="<?= e($uv('email')) ?>" required></div>
        <div class="col-md-4"><label class="form-label small">No. HP / WA</label><input type="text" name="no_hp" class="form-control" value="<?= e($uv('no_hp')) ?>"></div>

        <div class="col-md-4">
          <label for="uRole" class="form-label small">Role / Level Akses <span class="text-danger">*</span></label>
          <select name="role_id" id="uRole" class="form-select" required>
            <?php foreach ($roles as $r): ?><option value="<?= (int)$r->id ?>" <?= ($sel_role === (int)$r->id) ? 'selected' : '' ?>><?= e($r->nama) ?></option><?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-8" id="wrapUserKab">
          <label for="uKab" class="form-label small">Kabupaten / Kota Terkunci (PD DMI Kab/Kota) <span class="text-danger">*</span></label>
          <select name="kabupaten_kota_id" id="uKab" class="form-select">
            <option value="">-- Pilih Kab/Kota --</option>
            <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ($sel_kab === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-8" id="wrapUserMasjid">
          <label for="uMasjid" class="form-label small">Masjid / Mushalla yang Dikelola (Admin Masjid / DKM) <span class="text-danger">*</span></label>
          <select name="rumah_ibadah_id" id="uMasjid" class="form-select">
            <option value="">-- Pilih Masjid/Mushalla --</option>
            <?php foreach ($masjids as $m): ?>
              <option value="<?= (int)$m->id ?>" <?= ($sel_masjid === (int)$m->id) ? 'selected' : '' ?>>
                <?= e($m->nama) ?> &mdash; <?= e($m->kabupaten_nama) ?> (<?= e($m->kode_registrasi) ?>)
              </option>
            <?php endforeach; ?>
          </select>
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
  function toggleScopeByRole() {
    var role = parseInt($("#uRole").val(), 10);
    if (role === 1) { $("#wrapUserKab, #wrapUserMasjid").hide(); }
    else if (role === 2) { $("#wrapUserKab").show(); $("#wrapUserMasjid").hide(); }
    else { $("#wrapUserKab").hide(); $("#wrapUserMasjid").show(); }
  }
  $("#uRole").on("change", toggleScopeByRole);
  toggleScopeByRole();
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
