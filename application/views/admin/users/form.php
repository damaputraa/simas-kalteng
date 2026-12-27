<?php
$uv = function($field, $default = '') use ($is_edit, $user_item) {
    $p = set_value($field);
    if ($p !== '') return $p;
    return ($is_edit && isset($user_item->$field)) ? $user_item->$field : $default;
};
$sel_role   = (int)$uv('role_id', !empty($pre_rid) ? (int)$pre_rid : 3);
$sel_kab    = (int)$uv('kabupaten_kota_id', !empty($pre_kid) ? (int)$pre_kid : 0);
$sel_masjid = (int)$uv('rumah_ibadah_id', !empty($pre_mid) ? (int)$pre_mid : 0);
$taken_map  = isset($taken_masjids) && is_array($taken_masjids) ? $taken_masjids : array();

$jab_by_role = isset($jabatan_options_by_role) && is_array($jabatan_options_by_role) ? $jabatan_options_by_role : array(
    'super_admin'   => array('Ketua Umum', 'Ketua Harian', 'Sekretaris Umum', 'Sekretaris', 'Bendahara Umum', 'Bendahara', 'Sekretariat PW DMI Prov Kalteng'),
    'admin_kabkota' => array('Ketua Umum', 'Ketua Harian', 'Bendahara', 'Sekretaris'),
    'admin_masjid'  => array('Ketua', 'Sekretaris', 'Bendahara'),
    'dewaman'       => array('Dewaman (Master Admin)', 'Administrator Sistem')
);

$sel_role_slug = '';
foreach ($roles as $r) {
    if ((int)$r->id === $sel_role) {
        $sel_role_slug = $r->slug;
        break;
    }
}
if ($sel_role_slug === '' && !empty($roles)) {
    $sel_role_slug = $roles[0]->slug;
}
$jab_opts = isset($jab_by_role[$sel_role_slug]) ? $jab_by_role[$sel_role_slug] : $jab_by_role['admin_masjid'];

$cur_jab_sel = set_value('jabatan_select');
$cur_jab_val = $uv('jabatan');
if ($cur_jab_sel === '') {
    if ($cur_jab_val === '') {
        $cur_jab_sel = '';
    } elseif (in_array($cur_jab_val, $jab_opts, TRUE)) {
        $cur_jab_sel = $cur_jab_val;
    } else {
        $cur_jab_sel = '__lainnya__';
    }
}
$cur_jab_custom = set_value('jabatan_custom');
if ($cur_jab_custom === '' && $cur_jab_sel === '__lainnya__') {
    $cur_jab_custom = $cur_jab_val;
}
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $is_edit ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna Baru' ?></h1>
    <p class="adm-page-sub">Tetapkan peran (Admin Prov. PW DMI, Admin Kab/Kota PD DMI, atau Admin Masjid). Setiap Masjid/Mushalla maksimal memiliki <strong>1 akun</strong> Admin Pengurus Masjid.</p>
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
    <h2 class="adm-card-title"><i class="fa-solid fa-user-shield text-success"></i>Informasi Akun Pengguna</h2>
  </div>
  <div class="card-body">
    <form action="<?= $is_edit ? site_url('admin/users/edit/' . (int)$user_item->id) : site_url('admin/users/tambah') ?>" method="post">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-4">
          <label for="uRole" class="form-label small fw-semibold">Role / Level Akses <span class="text-danger">*</span></label>
          <select name="role_id" id="uRole" class="form-select" required>
            <?php foreach ($roles as $r): ?>
              <option value="<?= (int)$r->id ?>" data-slug="<?= e($r->slug) ?>" <?= ($sel_role === (int)$r->id) ? 'selected' : '' ?>><?= e(role_display_label($r->slug)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-8" id="wrapUserKab">
          <label for="uKab" class="form-label small fw-semibold">Kabupaten / Kota (PD DMI Kab/Kota) <span class="text-danger">*</span></label>
          <select name="kabupaten_kota_id" id="uKab" class="form-select">
            <option value="">-- Pilih Kab/Kota --</option>
            <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ($sel_kab === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
          </select>
        </div>

        <!-- Pilihan Masjid / Mushalla (Maksimal 1 akun pengurus per Masjid) -->
        <div class="col-md-8" id="wrapUserMasjid">
          <label for="uMasjid" class="form-label small fw-semibold">Masjid / Mushalla yang Dikelola (Ketik Manual) <span class="text-danger">*</span></label>
          <select name="rumah_ibadah_id" id="uMasjid" class="form-select adm-select-search" data-search-placeholder="Ketik nama Masjid / Mushalla...">
            <option value="">-- Pilih Masjid/Mushalla Terdaftar --</option>
            <?php foreach ($masjids as $m):
              $is_taken = isset($taken_map[(int)$m->id]);
            ?>
              <option value="<?= (int)$m->id ?>"
                      data-search="<?= e($m->kode_registrasi . ' ' . $m->kabupaten_nama . ' ' . $m->jenis) ?>"
                      <?= ($sel_masjid === (int)$m->id) ? 'selected' : '' ?>
                      <?= $is_taken ? 'disabled data-hidden="1"' : '' ?>>
                [<?= e($m->jenis) ?>] <?= e($m->nama) ?> &mdash; <?= e($m->kabupaten_nama) ?><?= $is_taken ? (' (Sudah ada akun: ' . e($taken_map[(int)$m->id]) . ')') : '' ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="form-text small">Setiap Masjid/Mushalla hanya diperbolehkan memiliki <strong>1 akun</strong> Admin Pengurus Masjid.</div>
        </div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="nama_lengkap" id="uNama" class="form-control" value="<?= e($uv('nama_lengkap')) ?>" required>
        </div>

        <div class="col-md-6">
          <label for="uJabatanSel" class="form-label small fw-semibold">Jabatan / Peran</label>
          <select name="jabatan_select" id="uJabatanSel" class="form-select">
            <option value="">-- Pilih Jabatan --</option>
            <?php foreach ($jab_opts as $jo): ?>
              <option value="<?= e($jo) ?>" <?= ($cur_jab_sel === $jo) ? 'selected' : '' ?>><?= e($jo) ?></option>
            <?php endforeach; ?>
            <option value="__lainnya__" <?= ($cur_jab_sel === '__lainnya__') ? 'selected' : '' ?>>Lainnya (Ketik Sendiri)...</option>
          </select>
          <div id="wrapJabatanCustom" class="mt-2 <?= ($cur_jab_sel === '__lainnya__') ? '' : 'd-none' ?>">
            <input type="text" name="jabatan_custom" id="uJabatanCustom" class="form-control form-control-sm" value="<?= e($cur_jab_custom) ?>" placeholder="Ketik jabatan/peran secara manual...">
          </div>
        </div>

        <div class="col-md-4"><label class="form-label small fw-semibold">Username <span class="text-danger">*</span></label><input type="text" name="username" id="uUsername" class="form-control font-monospace" value="<?= e($uv('username')) ?>" required></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label><input type="email" name="email" id="uEmail" class="form-control" value="<?= e($uv('email')) ?>" required></div>
        <div class="col-md-4"><label class="form-label small fw-semibold">No. HP / WA</label><input type="text" name="no_hp" id="uHp" class="form-control" value="<?= e($uv('no_hp')) ?>"></div>

        <div class="col-md-6">
          <label class="form-label small fw-semibold">Kata Sandi / Password <?= $is_edit ? '(Kosongkan jika tidak diubah)' : '<span class="text-danger">*</span>' ?></label>
          <div class="input-group">
            <input type="password" name="password" id="uPassword" class="form-control" data-pw-meter="#userPwMeter" <?= $is_edit ? '' : 'required' ?> minlength="8" placeholder="Min. 8 karakter (huruf besar, kecil & angka)">
            <button type="button" class="btn btn-adm-ghost px-3" id="toggleUserPw" aria-label="Tampilkan atau sembunyikan kata sandi" title="Lihat / Sembunyikan Kata Sandi">
              <i class="fa-regular fa-eye"></i>
            </button>
          </div>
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
$jab_map_json = json_encode($jab_by_role, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$page_script = '<script>
$(function() {
  var jabatanByRole = ' . $jab_map_json . ';
  function currentRoleSlug() {
    return $("#uRole option:selected").data("slug") || "";
  }
  function syncJabatanByRole(isInitial) {
    var slug = currentRoleSlug();
    var opts = jabatanByRole[slug] || jabatanByRole["admin_masjid"] || [];
    var $sel = $("#uJabatanSel");
    var prevVal = $sel.val() || "";
    var customVal = $("#uJabatanCustom").val() || "";

    $sel.empty();
    $sel.append($("<option>").val("").text("-- Pilih Jabatan --"));
    $.each(opts, function(_, lbl) {
      $sel.append($("<option>").val(lbl).text(lbl));
    });
    $sel.append($("<option>").val("__lainnya__").text("Lainnya (Ketik Sendiri)..."));

    if (prevVal === "__lainnya__") {
      if (!isInitial && customVal !== "" && opts.indexOf(customVal) !== -1) {
        $sel.val(customVal);
      } else {
        $sel.val("__lainnya__");
      }
    } else if (prevVal !== "" && opts.indexOf(prevVal) !== -1) {
      $sel.val(prevVal);
    } else {
      $sel.val("");
    }
    toggleCustomJabatan();
  }
  function toggleScopeByRole(isInitial) {
    var slug = currentRoleSlug();
    if (slug === "super_admin" || slug === "dewaman") {
      $("#wrapUserKab, #wrapUserMasjid").hide();
    } else if (slug === "admin_kabkota") {
      $("#wrapUserKab").show();
      $("#wrapUserMasjid").hide();
    } else {
      $("#wrapUserKab").hide();
      $("#wrapUserMasjid").show();
    }
    syncJabatanByRole(isInitial);
  }
  function toggleCustomJabatan() {
    var isOther = $("#uJabatanSel").val() === "__lainnya__";
    $("#wrapJabatanCustom").toggleClass("d-none", !isOther);
    $("#uJabatanCustom").prop("required", isOther);
  }
  $("#toggleUserPw").on("click", function() {
    var $pw = $("#uPassword");
    var $ic = $(this).find("i");
    if ($pw.attr("type") === "password") {
      $pw.attr("type", "text");
      $ic.removeClass("fa-eye").addClass("fa-eye-slash");
    } else {
      $pw.attr("type", "password");
      $ic.removeClass("fa-eye-slash").addClass("fa-eye");
    }
  });
  $("#uRole").on("change", function() { toggleScopeByRole(false); });
  $("#uJabatanSel").on("change", toggleCustomJabatan);
  toggleScopeByRole(true);
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
