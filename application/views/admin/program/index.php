<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Program PW DMI Prov Kalteng (YouTube)</h1>
    <p class="adm-page-sub">Kelola katalog program kerja beserta tautan &amp; thumbnail YouTube yang tampil di Portal Publik</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('program') ?>" target="_blank" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-globe"></i>Lihat Halaman Publik</a>
    <a href="<?= site_url('admin/program/tambah') ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-plus"></i>Tambah Program</a>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-brands fa-youtube text-danger"></i>Daftar Program Video (<?= count($items) ?>)</h2>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle adm-table mb-0 small">
      <thead>
        <tr>
          <th style="width:120px;">Thumbnail</th>
          <th>Judul Program &amp; Tautan YouTube</th>
          <th>Kategori</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada program PW DMI tercatat.</td></tr>
        <?php else: ?>
          <?php foreach ($items as $pr): ?>
            <tr>
              <td>
                <img src="<?= e(youtube_thumb($pr->youtube_url, $pr->thumbnail_path)) ?>" alt="" class="rounded-3 border" style="width:104px;height:62px;object-fit:cover;">
              </td>
              <td>
                <div class="fw-bold text-dark"><?= e($pr->judul) ?></div>
                <a href="<?= e($pr->youtube_url) ?>" target="_blank" rel="noopener" class="text-danger text-decoration-none" style="font-size:0.76rem;"><i class="fa-brands fa-youtube me-1"></i><?= e($pr->youtube_url) ?></a>
              </td>
              <td><span class="badge bg-light text-dark border"><?= e($pr->kategori) ?></span></td>
              <td><?= $pr->tanggal_program ? e(format_tanggal_indo($pr->tanggal_program)) : '-' ?></td>
              <td>
                <?= ((int)$pr->is_published === 1) ? '<span class="badge bg-success-subtle text-success">Tayang</span>' : '<span class="badge bg-secondary-subtle text-secondary">Draft</span>' ?>
                <?php if ((int)$pr->is_featured === 1): ?><span class="badge bg-warning text-dark ms-1">Unggulan</span><?php endif; ?>
              </td>
              <td class="text-end text-nowrap">
                <div class="d-inline-flex gap-1">
                  <a href="<?= site_url('admin/program/edit/' . (int)$pr->id) ?>" class="btn btn-outline-success adm-action-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                  <form action="<?= site_url('admin/program/hapus/' . (int)$pr->id) ?>" method="post" class="d-inline" data-confirm="Hapus program <?= e($pr->judul) ?>?">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
