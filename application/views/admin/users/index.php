<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Manajemen Pengguna (RBAC PW DMI Prov Kalteng)</h1>
    <p class="adm-page-sub">Kelola akun Admin Prov. (PW DMI), Admin Kab/Kota (PD DMI), dan Admin Masjid (DKM / Takmir) tersinkron langsung ke Masjid/Mushalla.</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/users/tambah') ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-user-plus"></i>Tambah Akun</a>
  </div>
</div>

<?php if (card_enabled('card_usr_tabel', $current_user->role_slug)): ?>
<div class="card">
  <div class="card-header">
    <form method="get" action="<?= site_url('admin/users') ?>" class="row g-2 align-items-center w-100 adm-filter-bar">
      <div class="col-sm-4 col-md-3">
        <select name="role_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">Semua Role</option>
          <?php foreach ($roles as $r): ?><option value="<?= (int)$r->id ?>" <?= ((int)$filters['role_id'] === (int)$r->id) ? 'selected' : '' ?>><?= e(role_display_label($r->slug)) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-4 col-md-3">
        <select name="kabupaten_kota_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">Semua Kab/Kota</option>
          <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ((int)$filters['kabupaten_kota_id'] === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-4 col-md-6 d-flex gap-2">
        <input type="search" name="q" class="form-control form-control-sm" value="<?= e($filters['q']) ?>" placeholder="Cari nama, username, email, atau masjid...">
        <button type="submit" class="btn btn-adm-primary btn-sm px-3">Cari</button>
      </div>
    </form>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Ketik nama pengguna, username, role, atau masjid..." data-dt-empty="Tidak ada akun pengguna.">
        <thead><tr><th>Pengguna</th><th>Username / Email</th><th>Role</th><th>Cakupan / Masjid</th><th>Status</th><th class="text-center" data-no-sort="true">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($users as $u):
            $ini = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $u->nama_lengkap), 0, 2) ?: 'US');
            $rb = ($u->role_slug === 'dewaman')
                ? 'bg-dark text-warning'
                : (($u->role_slug === 'super_admin') ? 'badge-simas-dark' : (($u->role_slug === 'admin_kabkota') ? 'badge-simas-emerald' : 'badge-simas-gold'));
            $rlbl = role_display_label($u->role_slug);
          ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="adm-avatar" style="width:32px;height:32px;font-size:0.72rem;"><?= e($ini) ?></span>
                  <div><div class="fw-semibold text-dark"><?= e($u->nama_lengkap) ?></div><div class="text-muted" style="font-size:0.74rem;"><?= e($u->jabatan ?: '-') ?></div></div>
                </div>
              </td>
              <td><code style="color:var(--adm-brand);"><?= e($u->username) ?></code><br><span class="text-muted"><?= e($u->email) ?></span></td>
              <td><span class="badge <?= $rb ?>"><?= e($rlbl) ?></span></td>
              <td>
                <?php if (is_prov_admin($u->role_slug)): ?>
                  <span class="fw-semibold">Seluruh Kalimantan Tengah (14 Kab/Kota)</span>
                <?php elseif ($u->role_slug === 'admin_kabkota'): ?>
                  <span class="fw-semibold"><?= e($u->kabupaten_nama) ?></span><br><span class="text-muted" style="font-size:0.73rem;">Wilayah PD DMI Kab/Kota</span>
                <?php else: ?>
                  <span class="fw-semibold text-success"><?= e($u->masjid_nama ?: 'Belum ditautkan') ?></span><br><span class="text-muted" style="font-size:0.73rem;"><?= e($u->kabupaten_nama) ?></span>
                <?php endif; ?>
              </td>
              <td><?= ((int)$u->is_active === 1) ? '<span class="badge bg-success-subtle text-success">Aktif</span>' : '<span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>' ?></td>
              <td class="text-center text-nowrap">
                <div class="d-inline-flex gap-1">
                  <a href="<?= site_url('admin/users/edit/' . (int)$u->id) ?>" class="btn btn-adm-ghost adm-action-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                  <?php if ((int)$u->id !== (int)$current_user->id): ?>
                    <form action="<?= site_url('admin/users/toggle/' . (int)$u->id) ?>" method="post" class="d-inline"><?= csrf_field() ?><button type="submit" class="btn btn-adm-ghost adm-action-btn" title="Aktif/Nonaktifkan"><i class="fa-solid fa-power-off"></i></button></form>
                    <form action="<?= site_url('admin/users/hapus/' . (int)$u->id) ?>" method="post" class="d-inline" data-confirm="Akun <?= e($u->username) ?> akan dihapus permanen."><?= csrf_field() ?><button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button></form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>
