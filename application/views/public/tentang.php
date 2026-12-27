<section class="simas-page-banner">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Tentang PW DMI Prov Kalteng</li>
      </ol>
    </nav>
    <h1 class="h3 fw-bold mb-1">Tentang PW DMI Prov Kalteng</h1>
    <p class="small opacity-85 mb-0">Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah &mdash; Tata Kelola, Layanan, dan Klasifikasi Masjid</p>
  </div>
</section>

<section class="container mt-4 mb-5">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Prov Kalteng" style="height:60px;width:60px;object-fit:contain;">
            <div>
              <h2 class="h5 fw-bold text-success mb-0">PW DMI Prov Kalteng</h2>
              <small class="text-muted">Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah</small>
            </div>
          </div>
          <p class="text-secondary">
            <strong>Portal Resmi PW DMI Prov Kalteng</strong> adalah sistem informasi manajemen masjid dan direktori rumah ibadah umat Islam di seluruh 14 Kabupaten/Kota Provinsi Kalimantan Tengah. Portal ini menyatukan pendataan masjid &amp; mushalla, basis data SDM takmir/imam/khatib/kaum/marbot, buku kas transparan, jadwal kajian, dokumentasi program kerja, hingga pengelolaan berkas secara berjenjang melalui Panel Admin.
          </p>
          <p class="text-secondary mb-0">
            Mengusung semangat <em>"Memakmurkan dan Dimakmurkan Masjid"</em>, pengelolaan data menerapkan tata kelola berjenjang yang aman antara <strong>PW DMI Prov Kalteng</strong>, <strong>PD DMI Kabupaten/Kota</strong>, dan <strong>Admin Masjid (DKM/Takmir)</strong>.
          </p>
        </div>
      </div>

      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3">
          <h2 class="h6 fw-bold text-success mb-0"><i class="fa-solid fa-tags me-2 text-warning"></i>Klasifikasi Tipologi Masjid &amp; Mushalla</h2>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle small mb-0">
              <thead class="table-light">
                <tr><th>Jenis</th><th>Nama Tipologi</th><th>Keterangan</th></tr>
              </thead>
              <tbody>
                <?php foreach ($tipologis as $t): ?>
                  <tr>
                    <td><span class="badge <?= $t->jenis === 'Masjid' ? 'bg-success' : 'badge-simas-gold' ?>"><?= e($t->jenis) ?></span></td>
                    <td class="fw-semibold"><?= e($t->nama) ?></td>
                    <td class="text-muted"><?= e($t->deskripsi) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 mb-4 border-top border-4 border-warning">
        <div class="card-body p-4 small">
          <h3 class="h6 fw-bold text-success mb-3"><i class="fa-solid fa-building me-2 text-warning"></i>Sekretariat PW DMI Prov Kalteng</h3>
          <ul class="list-unstyled d-grid gap-2 text-secondary mb-3">
            <li><i class="fa-solid fa-location-dot me-2 text-success"></i>Jl. G. Obos Induk No 1A Komplek Perum Pemda, Kel. Menteng, Kota Palangka Raya</li>
            <li><i class="fa-solid fa-phone me-2 text-success"></i>0812 5096 181 / 0813 4977 5319</li>
            <li><i class="fa-solid fa-envelope me-2 text-success"></i>kalteng@dmikalteng.com</li>
          </ul>
          <?php if (!empty($public_prov_sosmed)): ?>
            <div class="mb-3 pt-2 border-top">
              <div class="fw-bold text-success mb-2"><i class="fa-solid fa-share-nodes text-warning me-1"></i>Media Sosial Resmi</div>
              <div class="d-flex flex-wrap gap-2">
                <?php foreach ($public_prov_sosmed as $psm):
                  $pm = Sosmed_model::platform_meta($psm->platform);
                ?>
                  <a href="<?= e($psm->url) ?>" target="_blank" rel="noopener" class="btn btn-sm rounded-pill border d-inline-flex align-items-center gap-1 px-3 py-1" style="background:<?= e($pm['bg']) ?>; color:<?= e($pm['color']) ?>; font-size:0.78rem;">
                    <i class="<?= e($pm['icon']) ?>"></i><span class="text-dark fw-semibold"><?= e($psm->nama_akun) ?></span>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
          <?php if (!empty($public_pendaftaran_enabled)): ?>
            <a href="<?= site_url('pengajuan') ?>" class="btn btn-simas-teal w-100 btn-sm mb-2">
              <i class="fa-solid fa-mosque me-1"></i>Pendaftaran Masjid / Mushalla
            </a>
          <?php else: ?>
            <a href="<?= site_url('peta') ?>" class="btn btn-simas-teal w-100 btn-sm mb-2">
              <i class="fa-solid fa-map-location-dot me-1"></i>Peta Sebaran Masjid
            </a>
          <?php endif; ?>
          <a href="<?= site_url('tayangan') ?>" class="btn btn-simas-frost w-100 btn-sm mb-2">
            <i class="fa-brands fa-youtube me-1"></i>Lihat Tayangan DMI
          </a>
          <a href="<?= site_url('struktur-organisasi') ?>" class="btn btn-simas-frost w-100 btn-sm">
            <i class="fa-solid fa-sitemap me-1"></i>Struktur Organisasi Kab / Kota
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
