<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kotak Masuk Pesan Kontak</h1>
    <p class="adm-page-sub">Pesan dan laporan pembaruan data yang dikirim pengunjung melalui halaman Kontak Kami.</p>
  </div>
</div>

<?php if (card_enabled('card_psn_tabel', $current_user->role_slug)): ?>
<div class="card">
  <div class="card-header">
    <h2 class="adm-card-title"><i class="fa-solid fa-envelope text-success"></i>Daftar Pesan (<?= count($items) ?>)</h2>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table id="tblPesan" class="table table-hover align-middle adm-datatable w-100 small mb-0" data-dt-placeholder="Ketik nama pengirim, email, subjek, atau isi pesan..." data-dt-empty="Belum ada pesan masuk.">
        <thead><tr><th>Waktu</th><th>Pengirim</th><th>Subjek &amp; Pesan</th><th>Status</th><th class="text-center" data-no-sort="true">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td class="text-muted text-nowrap" data-order="<?= e($it->created_at) ?>"><?= e(format_tanggal_indo($it->created_at, TRUE)) ?></td>
              <td><div class="fw-semibold text-dark"><?= e($it->nama) ?></div><div class="text-muted"><?= e($it->email) ?></div></td>
              <td><div class="fw-semibold text-dark"><?= e($it->subjek) ?></div><div class="text-secondary"><?= nl2br(e($it->pesan)) ?></div></td>
              <td><?= (int)$it->is_read === 1 ? '<span class="badge bg-light text-muted border">Dibaca</span>' : '<span class="badge bg-warning-subtle text-dark border border-warning-subtle">Baru</span>' ?></td>
              <td class="text-center text-nowrap">
                <div class="d-inline-flex gap-1">
                  <?php if ((int)$it->is_read === 0): ?>
                    <form action="<?= site_url('admin/pesan/baca/' . (int)$it->id) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?><button type="submit" class="btn btn-adm-ghost adm-action-btn" title="Tandai Dibaca"><i class="fa-solid fa-check"></i></button>
                    </form>
                  <?php endif; ?>
                  <form action="<?= site_url('admin/pesan/hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Hapus pesan dari <?= e($it->nama) ?>?" data-confirm-title="Hapus Pesan?">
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
