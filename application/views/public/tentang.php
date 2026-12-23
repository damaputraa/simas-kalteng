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
            <strong>Portal Resmi PW DMI Prov Kalteng</strong> adalah sistem informasi manajemen masjid dan direktori rumah ibadah umat Islam di seluruh 14 Kabupaten/Kota Provinsi Kalimantan Tengah. Portal ini menyatukan pendataan masjid &amp; mushalla, basis data SDM takmir/imam/khatib/kaum/marbot, buku kas transparan, jadwal kajian, dokumentasi program kerja, hingga layanan pengajuan dan pengiriman berkas secara daring.
          </p>
          <p class="text-secondary mb-0">
            Mengusung semangat <em>"Memakmurkan dan Dimakmurkan Masjid"</em>, pengelolaan data menerapkan tata kelola berjenjang yang aman antara <strong>PW DMI Prov Kalteng</strong>, <strong>PD DMI Kabupaten/Kota</strong>, dan <strong>Admin Masjid (DKM/Takmir)</strong>.
          </p>
        </div>
      </div>

      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3">
          <h2 class="h6 fw-bold text-success mb-0"><i class="fa-solid fa-sitemap me-2 text-warning"></i>Arsitektur Pengelolaan 3 Jenjang</h2>
        </div>
        <div class="card-body">
          <div class="row g-3 text-center">
            <div class="col-md-4">
              <div class="p-3 rounded-3 bg-light border h-100">
                <div class="badge bg-success rounded-circle p-2 mb-2">1</div>
                <h3 class="h6 fw-bold">Admin Masjid (DKM)</h3>
                <p class="small text-muted mb-0">Mengelola profil masjid sendiri, data SDM pengurus/kaum/marbot + foto, buku kas, jadwal kegiatan, serta pengajuan &amp; LPJ secara mandiri.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="p-3 rounded-3 bg-light border h-100">
                <div class="badge bg-warning text-dark rounded-circle p-2 mb-2">2</div>
                <h3 class="h6 fw-bold">PD DMI Kab/Kota</h3>
                <p class="small text-muted mb-0">Memverifikasi berkas pengajuan dari masjid di wilayahnya sebelum diteruskan ke Provinsi, memantau rekap statistik wilayah, dan mengirim pengumuman daerah.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="p-3 rounded-3 bg-light border h-100">
                <div class="badge bg-dark text-warning rounded-circle p-2 mb-2">3</div>
                <h3 class="h6 fw-bold">PW DMI Prov Kalteng</h3>
                <p class="small text-muted mb-0">Super Admin tingkat provinsi untuk verifikasi final, pengelolaan Tayangan DMI, Artikel, evaluasi pengajuan dari Kab/Kota, broadcast pengumuman, dan audit keamanan.</p>
              </div>
            </div>
          </div>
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
            <li><i class="fa-solid fa-location-dot me-2 text-success"></i>Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya, Kalimantan Tengah 73111</li>
            <li><i class="fa-solid fa-phone me-2 text-success"></i>0536 123456</li>
            <li><i class="fa-solid fa-envelope me-2 text-success"></i>kalteng@dmikalteng.com</li>
          </ul>
          <a href="<?= site_url('pengajuan') ?>" class="btn btn-simas-teal w-100 btn-sm mb-2">
            <i class="fa-solid fa-file-arrow-up me-1"></i>Pengajuan &amp; Kirim Berkas
          </a>
          <a href="<?= site_url('tayangan') ?>" class="btn btn-simas-frost w-100 btn-sm">
            <i class="fa-brands fa-youtube me-1"></i>Lihat Tayangan DMI
          </a>
        </div>
      </div>

      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 small">
          <h3 class="h6 fw-bold text-success mb-2"><i class="fa-solid fa-user-shield me-2 text-warning"></i>Akses Pengurus Masjid &amp; PD DMI</h3>
          <p class="text-muted">Pengurus Takmir (Admin Masjid) dan PD DMI Kabupaten/Kota dapat masuk ke Panel Admin untuk memperbarui data dan menerima pengumuman resmi.</p>
          <a href="<?= site_url('auth/login') ?>" class="btn btn-simas-gold btn-sm w-100">
            <i class="fa-solid fa-right-to-bracket me-1"></i>Masuk Panel Admin
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
