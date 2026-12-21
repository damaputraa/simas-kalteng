<div class="mb-3">
  <h1 class="h4 fw-bold mb-1" style="letter-spacing:-0.02em;">Kotak Masuk Pesan Kontak</h1>
  <p class="small text-muted mb-0">Pesan dan laporan pembaruan data yang dikirim pengunjung melalui halaman Kontak Kami.</p>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center gap-2">
    <span class="fw-bold small">Daftar Pesan (<?= count($items) ?>)</span>
    <input type="search" class="form-control form-control-sm" style="max-width:240px;" placeholder="Cari pengirim / subjek..." data-table-filter="#tblPesan">
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table id="tblPesan" class="table table-hover align-middle small mb-0">
        <thead><tr><th>Waktu</th><th>Pengirim</th><th>Subjek &amp; Pesan</th><th>Status</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
          <?php if (empty($items)): ?>
            <tr><td colspan="5" class="text-center text-muted py-5">Belum ada pesan masuk.</td></tr>
          <?php else: ?>
            <?php foreach ($items as $it): ?>
              <tr>
                <td class="text-muted text-nowrap"><?= e(format_tanggal_indo($it->created_at, TRUE)) ?></td>
                <td><div class="fw-semibold text-dark"><?= e($it->nama) ?></div><div class="text-muted"><?= e($it->email) ?></div></td>
                <td><div class="fw-semibold text-dark"><?= e($it->subjek) ?></div><div class="text-secondary"><?= nl2br(e($it->pesan)) ?></div></td>
                <td><?= (int)$it->is_read === 1 ? '<span class="badge bg-light text-muted border">Dibaca</span>' : '<span class="badge bg-warning-subtle text-dark border border-warning-subtle">Baru</span>' ?></td>
                <td class="text-center text-nowrap">
                  <?php if ((int)$it->is_read === 0): ?>
                    <form action="<?= site_url('admin/pesan/baca/' . (int)$it->id) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?><button type="submit" class="btn btn-adm-ghost btn-sm py-0 px-2" title="Tandai Dibaca"><i class="fa-solid fa-check"></i></button>
                    </form>
                  <?php endif; ?>
                  <form action="<?= site_url('admin/pesan/hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Hapus pesan dari <?= e($it->nama) ?>?" data-confirm-title="Hapus Pesan?">
                    <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
