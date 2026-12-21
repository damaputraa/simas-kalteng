<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Manajemen Pengguna (RBAC)</h1>
    <p class="small text-muted mb-0">Kelola akun Super Admin Kanwil, Admin Kankemenag Kab/Kota, dan Operator KUA Kecamatan.</p>
  </div>
  <a href="<?= site_url('admin/users/tambah') ?>" class="btn btn-adm-primary btn-sm px-3 py-2">
    <i class="fa-solid fa-user-plus me-1"></i>Tambah Akun
  </a>
</div>

<div class="card">
  <div class="card-header">
    <form method="get" action="<?= site_url('admin/users') ?>" class="row g-2 align-items-center">
      <div class="col-sm-4 col-md-3">
        <select name="role_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">Semua Role</option>
          <?php foreach ($roles as $r): ?><option value="<?= (int)$r->id ?>" <?= ((int)$filters['role_id'] === (int)$r->id) ? 'selected' : '' ?>><?= e($r->nama) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-4 col-md-3">
        <select name="kabupaten_kota_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">Semua Kab/Kota</option>
          <?php foreach ($kabupatens as $k): ?><option value="<?= (int)$k->id ?>" <?= ((int)$filters['kabupaten_kota_id'] === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-4 col-md-6 d-flex gap-2">
        <input type="search" name="q" class="form-control form-control-sm" value="<?= e($filters['q']) ?>" placeholder="Cari nama, username, email...">
        <button type="submit" class="btn btn-adm-ghost btn-sm px-3">Cari</button>
      </div>
    </form>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle small mb-0">
        <thead><tr><th>Pengguna</th><th>Username / Email</th><th>Role</th><th>Lingkup Wilayah</th><th>Status</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($users as $u):
            $ini = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $u->nama_lengkap), 0, 2) ?: 'US');
            $rb = ($u->role_slug === 'super_admin') ? 'badge-simas-dark' : (($u->role_slug === 'admin_kabkota') ? 'badge-simas-emerald' : 'badge-simas-gold');
          ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="adm-avatar" style="width:32px;height:32px;font-size:0.72rem;"><?= e($ini) ?></span>
                  <div>
                    <div class="fw-semibold text-dark"><?= e($u->nama_lengkap) ?></div>
                    <div class="text-muted" style="font-size:0.74rem;"><?= e($u->jabatan ?: '-') ?></div>
                  </div>
                </div>
              </td>
              <td><code style="color:var(--adm-brand);"><?= e($u->username) ?></code><br><span class="text-muted"><?= e($u->email) ?></span></td>
              <td><span class="badge <?= $rb ?>"><?= e($u->role_slug === 'super_admin' ? 'Super Admin' : ($u->role_slug === 'admin_kabkota' ? 'Admin Kab/Kota' : 'Operator KUA')) ?></span></td>
              <td>
                <?php if ($u->role_slug === 'super_admin'): ?>
                  <span class="fw-semibold">Seluruh Kalimantan Tengah</span>
                <?php elseif ($u->role_slug === 'admin_kabkota'): ?>
                  <span class="fw-semibold"><?= e($u->kabupaten_nama) ?></span>
                <?php else: ?>
                  <span class="fw-semibold">Kec. <?= e($u->kecamatan_nama) ?></span><br><span class="text-muted"><?= e($u->kabupaten_nama) ?></span>
                <?php endif; ?>
              </td>
              <td><?= ((int)$u->is_active === 1) ? '<span class="badge bg-success-subtle text-success">Aktif</span>' : '<span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>' ?></td>
              <td class="text-center text-nowrap">
                <a href="<?= site_url('admin/users/edit/' . (int)$u->id) ?>" class="btn btn-adm-ghost btn-sm py-0 px-2" title="Edit"><i class="fa-solid fa-pen"></i></a>
                <?php if ((int)$u->id !== (int)$current_user->id): ?>
                  <form action="<?= site_url('admin/users/toggle/' . (int)$u->id) ?>" method="post" class="d-inline">
                    <?= csrf_field() ?><button type="submit" class="btn btn-adm-ghost btn-sm py-0 px-2" title="Aktif/Nonaktifkan"><i class="fa-solid fa-power-off"></i></button>
                  </form>
                  <form action="<?= site_url('admin/users/hapus/' . (int)$u->id) ?>" method="post" class="d-inline" data-confirm="Akun <?= e($u->username) ?> akan dihapus permanen." data-confirm-title="Hapus Pengguna?">
                    <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
