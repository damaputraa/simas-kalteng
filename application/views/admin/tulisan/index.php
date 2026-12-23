<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Artikel Kemasjidan &amp; Opini</h1>
    <p class="adm-page-sub">Kelola artikel wawasan kemasjidan, panduan takmir, dan tulisan dakwah yang tampil di Portal Publik.</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('artikel') ?>" target="_blank" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-globe"></i>Lihat Halaman Artikel</a>
    <a href="<?= site_url('admin/tulisan/tambah') ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-plus"></i>Tulis Artikel</a>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-book-open text-success"></i>Daftar Artikel (<?= count($items) ?>)</h2>
  </div>
  <div class="adm-card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Ketik judul artikel, penulis, atau kategori..." data-dt-empty="Belum ada artikel tercatat.">
        <thead>
          <tr>
            <th style="width:76px;" data-no-sort="true">Sampul</th>
            <th>Judul &amp; Ringkasan</th>
            <th>Kategori &amp; Penulis</th>
            <th class="text-center">Dibaca</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th class="text-end" data-no-sort="true">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td>
                <img src="<?= e(foto_url($it->gambar)) ?>" alt="" class="rounded-3 border" style="width:66px;height:46px;object-fit:cover;">
              </td>
              <td>
                <div class="fw-bold text-dark"><?= e($it->judul) ?></div>
                <div class="text-muted text-truncate" style="max-width:230px;font-size:0.75rem;"><?= e($it->ringkasan) ?></div>
              </td>
              <td>
                <span class="badge badge-simas-emerald mb-1"><?= e($it->kategori) ?></span>
                <div class="text-muted" style="font-size:0.75rem;"><i class="fa-solid fa-user-pen me-1"></i><?= e($it->penulis) ?></div>
              </td>
              <td class="text-center text-nowrap tabular-nums">
                <span class="badge badge-simas-slate"><i class="fa-regular fa-eye me-1"></i><?= format_angka($it->views) ?></span>
              </td>
              <td class="text-nowrap">
                <?= ((int)$it->is_published === 1) ? '<span class="badge bg-success-subtle text-success">Terbit</span>' : '<span class="badge bg-secondary-subtle text-secondary">Draft</span>' ?>
                <?php if ((int)$it->is_featured === 1): ?><span class="badge bg-warning text-dark ms-1">Pilihan</span><?php endif; ?>
              </td>
              <td class="text-nowrap text-muted" data-order="<?= e($it->published_at ?: $it->created_at) ?>"><?= e(format_tanggal_indo($it->published_at ?: $it->created_at)) ?></td>
              <td class="text-end text-nowrap">
                <div class="d-inline-flex gap-1">
                  <a href="<?= site_url('artikel/' . e($it->slug)) ?>" target="_blank" class="btn btn-outline-primary adm-action-btn" title="Pratinjau"><i class="fa-solid fa-eye"></i></a>
                  <a href="<?= site_url('admin/tulisan/edit/' . (int)$it->id) ?>" class="btn btn-outline-success adm-action-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                  <form action="<?= site_url('admin/tulisan/hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Artikel &ldquo;<?= e($it->judul) ?>&rdquo; akan dihapus permanen." data-confirm-title="Hapus Artikel?">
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
