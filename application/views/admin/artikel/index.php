<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Info Terkini &amp; Berita</h1>
    <p class="small text-muted mb-0">Kelola artikel, pengumuman resmi, dan panduan yang ditampilkan di Portal Publik.</p>
  </div>
  <a href="<?= site_url('admin/artikel/tambah') ?>" class="btn btn-adm-primary btn-sm px-3 py-2">
    <i class="fa-solid fa-plus me-1"></i>Tulis Berita
  </a>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center gap-2">
    <span class="fw-bold small">Daftar Berita (<?= count($items) ?>)</span>
    <input type="search" class="form-control form-control-sm" style="max-width:240px;" placeholder="Cari judul berita..." data-table-filter="#tblBerita">
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table id="tblBerita" class="table table-hover align-middle small mb-0">
        <thead><tr><th>Judul &amp; Ringkasan</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td>
                <div class="fw-semibold text-dark"><?= e($it->judul) ?></div>
                <div class="text-muted text-truncate" style="max-width:420px;"><?= e($it->ringkasan) ?></div>
              </td>
              <td><span class="badge badge-simas-gold"><?= e($it->kategori) ?></span></td>
              <td><?= (int)$it->is_published === 1 ? '<span class="badge bg-success-subtle text-success">Terbit</span>' : '<span class="badge bg-secondary-subtle text-secondary">Draft</span>' ?></td>
              <td class="text-nowrap text-muted"><?= e(format_tanggal_indo($it->published_at ?: $it->created_at)) ?></td>
              <td class="text-center text-nowrap">
                <a href="<?= site_url('admin/artikel/edit/' . (int)$it->id) ?>" class="btn btn-adm-ghost btn-sm py-0 px-2" title="Edit"><i class="fa-solid fa-pen"></i></a>
                <form action="<?= site_url('admin/artikel/hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Berita &ldquo;<?= e($it->judul) ?>&rdquo; akan dihapus permanen." data-confirm-title="Hapus Berita?">
                  <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
