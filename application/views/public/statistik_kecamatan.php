<section class="simas-page-banner">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('statistik') ?>" class="text-warning text-decoration-none">Statistik</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('statistik/kabupaten/' . (int)$kecamatan->kabupaten_kota_id) ?>" class="text-warning text-decoration-none"><?= e($kecamatan->kabupaten_nama) ?></a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Kec. <?= e($kecamatan->nama) ?></li>
      </ol>
    </nav>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h1 class="h3 fw-bold mb-1">Rekap Per Kelurahan / Desa &mdash; Kec. <?= e($kecamatan->nama) ?></h1>
        <p class="small opacity-85 mb-0"><?= e($kecamatan->kabupaten_nama) ?>, Provinsi Kalimantan Tengah</p>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= site_url('peta?kabupaten_kota_id=' . (int)$kecamatan->kabupaten_kota_id . '&kecamatan_id=' . (int)$kecamatan->id) ?>" class="btn btn-simas-gold btn-sm">
          <i class="fa-solid fa-map-pin me-1"></i>Peta Kec. <?= e($kecamatan->nama) ?>
        </a>
        <a href="<?= site_url('statistik/kabupaten/' . (int)$kecamatan->kabupaten_kota_id) ?>" class="btn btn-outline-light btn-sm">
          <i class="fa-solid fa-arrow-left me-1"></i>Kembali
        </a>
      </div>
    </div>
  </div>
</section>

<section class="container mt-4">
  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0 simas-table-stat text-center">
          <thead>
            <tr>
              <th style="width:50px;">No</th>
              <th class="text-start">Kelurahan / Desa</th>
              <th>Kode Wilayah</th>
              <th>Jumlah Masjid</th>
              <th>Jumlah Mushalla</th>
              <th>Total</th>
              <th>Direktori</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $t_m = 0; $t_mu = 0; $t_all = 0;
            foreach ($rows as $i => $r):
              $t_m += (int)$r->total_masjid;
              $t_mu += (int)$r->total_mushalla;
              $t_all += (int)$r->total_semua;
            ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td class="text-start fw-semibold">
                  <span class="d-inline-flex align-items-start gap-2">
                    <i class="fa-solid fa-chevron-right small text-warning flex-shrink-0" style="margin-top:0.26rem;"></i>
                    <span><?= e($r->jenis_wilayah) ?> <?= e($r->nama) ?></span>
                  </span>
                </td>
                <td><span class="badge bg-light text-muted border"><?= e($r->kode) ?></span></td>
                <td class="fw-bold text-success"><?= (int)$r->total_masjid ?></td>
                <td class="fw-bold text-warning"><?= (int)$r->total_mushalla ?></td>
                <td class="fw-bold"><?= (int)$r->total_semua ?></td>
                <td>
                  <a href="<?= site_url('profil/cari?kabupaten_kota_id=' . (int)$kecamatan->kabupaten_kota_id . '&kecamatan_id=' . (int)$kecamatan->id . '&kelurahan_id=' . (int)$r->id) ?>" class="btn btn-outline-success btn-sm">
                    Lihat Daftar &rarr;
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot class="table-light fw-bold">
            <tr>
              <td colspan="3" class="text-end text-success">TOTAL KECAMATAN <?= e(strtoupper($kecamatan->nama)) ?></td>
              <td class="bg-success text-white"><?= $t_m ?></td>
              <td style="background:#D4AF37; color:#0A3822;"><?= $t_mu ?></td>
              <td class="bg-dark text-warning"><?= $t_all ?></td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</section>
