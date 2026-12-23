<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Info Terkini &amp; Berita</h1>
    <p class="adm-page-sub">Kelola artikel, pengumuman resmi, dan panduan yang ditampilkan di Portal Publik.</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/artikel/tambah') ?>" class="btn btn-adm-primary btn-sm">
      <i class="fa-solid fa-plus"></i>Tulis Berita
    </a>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2 class="adm-card-title"><i class="fa-solid fa-newspaper text-success"></i>Daftar Berita / Info Terkini (<?= count($items) ?>)</h2>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table id="tblBerita" class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Ketik judul berita, ringkasan, atau kategori..." data-dt-empty="Belum ada berita tercatat.">
        <thead><tr><th>Judul &amp; Ringkasan</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th class="text-center" data-no-sort="true">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td>
                <div class="fw-semibold text-dark"><?= e($it->judul) ?></div>
                <div class="text-muted text-truncate" style="max-width:420px;"><?= e($it->ringkasan) ?></div>
              </td>
              <td><span class="badge badge-simas-gold"><?= e($it->kategori) ?></span></td>
              <td><?= (int)$it->is_published === 1 ? '<span class="badge bg-success-subtle text-success">Terbit</span>' : '<span class="badge bg-secondary-subtle text-secondary">Draft</span>' ?></td>
              <td class="text-nowrap text-muted" data-order="<?= e($it->published_at ?: $it->created_at) ?>"><?= e(format_tanggal_indo($it->published_at ?: $it->created_at)) ?></td>
              <td class="text-center text-nowrap">
                <div class="d-inline-flex gap-1">
                  <a href="<?= site_url('admin/artikel/edit/' . (int)$it->id) ?>" class="btn btn-adm-ghost adm-action-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                  <form action="<?= site_url('admin/artikel/hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Berita &ldquo;<?= e($it->judul) ?>&rdquo; akan dihapus permanen." data-confirm-title="Hapus Berita?">
                    <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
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
