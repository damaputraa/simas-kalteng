<?php
$st_url = function($st) use ($filters) {
    $q = array_filter(array('status' => $st, 'kategori' => $filters['kategori'], 'q' => $filters['q']));
    return site_url('admin/artikel') . (!empty($q) ? '?' . http_build_query($q) : '');
};
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= e(ui_text('brt_title', 'Info Terkini & Berita')) ?></h1>
    <p class="adm-page-sub"><?= e(ui_text('brt_sub', 'Kelola berita, pengumuman resmi, dan panduan dengan filter status (Dipublish, Draft) serta kategori.')) ?></p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/artikel/tambah') ?>" class="btn btn-adm-primary btn-sm">
      <i class="fa-solid fa-plus"></i>Tulis Berita
    </a>
  </div>
</div>

<!-- Filter Bar: Status (Dipublish / Draft) & Kategori -->
<?php $r_art = $current_user->role_slug; ?>
<?php if (card_enabled('card_art_filter', $r_art)): ?>
<div class="adm-card mb-4">
  <div class="adm-card-body py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
      <div class="adm-pill-tabs">
        <a class="adm-pill-tab <?= ($filters['status'] === '') ? 'active' : '' ?>" href="<?= e($st_url('')) ?>">
          Semua <span class="badge badge-simas-slate ms-1"><?= (int)$counts['semua'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($filters['status'] === 'published') ? 'active' : '' ?>" href="<?= e($st_url('published')) ?>">
          <i class="fa-solid fa-circle-check text-success"></i>Dipublish <span class="badge bg-success-subtle text-success ms-1"><?= (int)$counts['published'] ?></span>
        </a>
        <a class="adm-pill-tab <?= ($filters['status'] === 'draft') ? 'active' : '' ?>" href="<?= e($st_url('draft')) ?>">
          <i class="fa-solid fa-file-pen text-secondary"></i>Draft <span class="badge bg-secondary-subtle text-secondary ms-1"><?= (int)$counts['draft'] ?></span>
        </a>
      </div>
    </div>

    <form method="get" action="<?= site_url('admin/artikel') ?>" class="row g-2 align-items-end adm-filter-bar">
      <div class="col-sm-4 col-md-3">
        <label class="form-label mb-1">Status Publikasi</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">-- Semua Status --</option>
          <option value="published" <?= ($filters['status'] === 'published') ? 'selected' : '' ?>>Dipublish / Terbit</option>
          <option value="draft" <?= ($filters['status'] === 'draft') ? 'selected' : '' ?>>Draft</option>
        </select>
      </div>
      <div class="col-sm-4 col-md-3">
        <label class="form-label mb-1">Kategori Berita</label>
        <select name="kategori" class="form-select form-select-sm">
          <option value="">-- Semua Kategori --</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= ($filters['kategori'] === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-4 col-md-4">
        <label class="form-label mb-1">Kata Kunci</label>
        <input type="text" name="q" class="form-control form-control-sm" value="<?= e($filters['q']) ?>" placeholder="Cari judul atau ringkasan berita...">
      </div>
      <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-adm-primary btn-sm flex-fill"><i class="fa-solid fa-filter"></i>Filter</button>
        <a href="<?= site_url('admin/artikel') ?>" class="btn btn-adm-ghost btn-sm">Reset</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if (card_enabled('card_art_tabel', $r_art)): ?>
<div class="card">
  <div class="card-header">
    <h2 class="adm-card-title"><i class="fa-solid fa-newspaper text-success"></i>Daftar Berita / Info Terkini (<?= count($items) ?>)</h2>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table id="tblBerita" class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Ketik judul berita, ringkasan, kategori, atau status..." data-dt-empty="Belum ada berita tercatat sesuai filter.">
        <thead><tr><th>Judul &amp; Ringkasan</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th class="text-center" data-no-sort="true">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td>
                <div class="fw-semibold text-dark"><?= e($it->judul) ?></div>
                <div class="text-muted text-truncate" style="max-width:420px;"><?= e($it->ringkasan) ?></div>
              </td>
              <td><span class="badge badge-simas-gold"><?= e($it->kategori) ?></span></td>
              <td><?= (int)$it->is_published === 1 ? '<span class="badge bg-success-subtle text-success">Dipublish</span>' : '<span class="badge bg-secondary-subtle text-secondary">Draft</span>' ?></td>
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
<?php endif; ?>
