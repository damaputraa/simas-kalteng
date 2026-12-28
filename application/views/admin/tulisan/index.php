<?php $is_masjid = ($current_user->role_slug === 'admin_masjid'); ?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $is_masjid ? 'Artikel Masjid Saya' : e(ui_text('art_title', 'Artikel Kemasjidan & Opini')) ?></h1>
    <p class="adm-page-sub">
      <?php if ($is_masjid): ?>
        Tulis dan kelola artikel wawasan kemasjidan atas nama <strong><?= e(!empty($my_masjid) ? $my_masjid->nama : 'Masjid/Mushalla Anda') ?></strong>.
      <?php else: ?>
        Kelola artikel wawasan kemasjidan, panduan takmir, dan tulisan dakwah dengan filter per Masjid/Mushalla untuk Admin Prov. &amp; Admin Kab/Kota.
      <?php endif; ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('artikel') ?>" target="_blank" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-globe"></i>Lihat Halaman Artikel</a>
    <a href="<?= site_url('admin/tulisan/tambah') ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-plus"></i><?= e(ui_text('art_btn_tulis', 'Tulis Artikel')) ?></a>
  </div>
</div>

<!-- Filter per Masjid / Mushalla & Status -->
<?php $r_tul = $current_user->role_slug; ?>
<?php if (card_enabled('card_tul_filter', $r_tul)): ?>
<div class="adm-card mb-4">
  <div class="adm-card-body py-3">
    <form method="get" action="<?= site_url('admin/tulisan') ?>" class="row g-2 g-md-3 align-items-end adm-filter-bar">
      <?php if (!$is_masjid): ?>
        <div class="col-sm-6 col-lg-2">
          <label class="form-label mb-1">Jenis Unit</label>
          <select name="jenis" class="form-select form-select-sm">
            <option value="">Semua</option>
            <option value="Masjid" <?= ($filters['jenis'] === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
            <option value="Mushalla" <?= ($filters['jenis'] === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
            <option value="umum" <?= ($filters['jenis'] === 'umum') ? 'selected' : '' ?>>Artikel Umum DMI</option>
          </select>
        </div>
        <div class="col-sm-6 col-lg-5">
          <label class="form-label mb-1">Filter Masjid / Mushalla (Ketik Manual)</label>
          <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" data-search-placeholder="Ketik nama Masjid / Mushalla...">
            <option value="">-- Semua Masjid &amp; Mushalla --</option>
            <option value="umum" <?= ($filters['rumah_ibadah_id'] === 'umum') ? 'selected' : '' ?>>Artikel Umum (Tidak Terikat Masjid)</option>
            <?php foreach ($masjids as $m): ?>
              <option value="<?= (int)$m->id ?>" <?= ((string)$filters['rumah_ibadah_id'] === (string)$m->id) ? 'selected' : '' ?>>
                [<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>
      <div class="col-sm-6 col-lg-<?= $is_masjid ? '8' : '2' ?>">
        <label class="form-label mb-1">Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="published" <?= ($filters['status'] === 'published') ? 'selected' : '' ?>>Dipublish / Terbit</option>
          <option value="draft" <?= ($filters['status'] === 'draft') ? 'selected' : '' ?>>Draft</option>
        </select>
      </div>
      <div class="col-sm-6 col-lg-<?= $is_masjid ? '4' : '3' ?> d-flex gap-2">
        <button type="submit" class="btn btn-adm-primary btn-sm flex-fill"><i class="fa-solid fa-filter"></i>Filter</button>
        <a href="<?= site_url('admin/tulisan') ?>" class="btn btn-adm-ghost btn-sm">Reset</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if (card_enabled('card_tul_tabel', $r_tul)): ?>
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-book-open text-success"></i>Daftar Artikel (<?= count($items) ?>)</h2>
  </div>
  <div class="adm-card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Ketik judul artikel, masjid/mushalla, penulis, atau kategori..." data-dt-empty="Belum ada artikel tercatat.">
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
                <div class="text-muted text-truncate" style="max-width:260px;font-size:0.75rem;"><?= e($it->ringkasan) ?></div>
              </td>
              <td>
                <span class="badge badge-simas-emerald mb-1"><?= e($it->kategori) ?></span>
                <div class="fw-semibold text-dark" style="font-size:0.78rem;"><i class="fa-solid fa-user-pen me-1 text-success"></i><?= e($it->penulis) ?></div>
                <div class="text-muted" style="font-size:0.73rem;"><i class="fa-solid <?= !empty($it->masjid_nama) ? 'fa-mosque' : 'fa-building' ?> me-1 text-warning"></i><?= e(artikel_asal_label($it)) ?></div>
              </td>
              <td class="text-center text-nowrap tabular-nums">
                <span class="badge badge-simas-slate"><i class="fa-regular fa-eye me-1"></i><?= format_angka($it->views) ?></span>
              </td>
              <td class="text-nowrap">
                <?= ((int)$it->is_published === 1) ? '<span class="badge bg-success-subtle text-success">Dipublish</span>' : '<span class="badge bg-secondary-subtle text-secondary">Draft</span>' ?>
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
<?php endif; ?>
