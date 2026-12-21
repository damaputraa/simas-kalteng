<section class="simas-page-banner">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Tentang &amp; Panduan</li>
      </ol>
    </nav>
    <h1 class="h3 fw-bold mb-1">Tentang &amp; Panduan SIMAS Kalimantan Tengah</h1>
    <p class="small opacity-85 mb-0">Informasi layanan, format Nomor ID Nasional, klasifikasi tipologi, dan alur pendaftaran Masjid &amp; Mushalla</p>
  </div>
</section>

<section class="container mt-4">
  <div class="row g-4">
    <div class="col-lg-8">
      <!-- Overview -->
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="<?= e(logo_pemprov_url()) ?>" alt="Logo Pemprov Kalteng" style="height:54px;width:54px;object-fit:contain;">
            <img src="<?= e(logo_dmi_url()) ?>" alt="Logo DMI Kalteng" style="height:54px;width:54px;object-fit:contain;">
            <div>
              <h2 class="h5 fw-bold text-success mb-0">SIMAS Kalimantan Tengah</h2>
              <small class="text-muted">Sistem Informasi Masjid &amp; Mushalla Provinsi Kalimantan Tengah</small>
            </div>
          </div>
          <p class="text-secondary">
            <strong>SIMAS Kalimantan Tengah</strong> adalah sistem informasi geografis dan direktori digital rumah ibadah umat Islam di wilayah Provinsi Kalimantan Tengah yang mengadopsi standar <em>Sistem Informasi Masjid (SIMAS)</em> Direktorat Jenderal Bimbingan Masyarakat Islam Kementerian Agama RI, bersinergi dengan Pemerintah Provinsi Kalimantan Tengah dan Pimpinan Wilayah Dewan Masjid Indonesia (DMI) Kalimantan Tengah.
          </p>
          <p class="text-secondary mb-0">
            Seluruh data yang ditampilkan kepada publik melalui proses verifikasi berjenjang dari tingkat <strong>KUA Kecamatan</strong> hingga <strong>Kankemenag Kabupaten/Kota</strong> dan <strong>Kanwil Kemenag Provinsi Kalimantan Tengah</strong> sehingga terjamin akurasi dan validitasnya.
          </p>
        </div>
      </div>

      <!-- Format 15-Digit Nomor ID -->
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3">
          <h2 class="h6 fw-bold text-success mb-0"><i class="fa-solid fa-barcode me-2 text-warning"></i>Struktur Nomor ID Registrasi SIMAS (15 Digit)</h2>
        </div>
        <div class="card-body">
          <div class="p-3 bg-success-subtle rounded-3 text-center mb-3 border border-success-subtle">
            <code class="fs-4 fw-bold text-success">01.4.21.01.01.000001</code>
          </div>
          <div class="row g-2 small">
            <div class="col-sm-6 col-md-4"><div class="p-2 border rounded-3"><strong>01 / 02</strong><br><span class="text-muted">01 = Masjid, 02 = Mushalla</span></div></div>
            <div class="col-sm-6 col-md-4"><div class="p-2 border rounded-3"><strong>4</strong><br><span class="text-muted">Kode Tipologi (1-6 Masjid, 1-4 Mushalla)</span></div></div>
            <div class="col-sm-6 col-md-4"><div class="p-2 border rounded-3"><strong>21</strong><br><span class="text-muted">Kode Provinsi Kalimantan Tengah</span></div></div>
            <div class="col-sm-6 col-md-4"><div class="p-2 border rounded-3"><strong>01</strong><br><span class="text-muted">Kode Kabupaten/Kota (01-14)</span></div></div>
            <div class="col-sm-6 col-md-4"><div class="p-2 border rounded-3"><strong>01</strong><br><span class="text-muted">Kode Kecamatan dalam Kab/Kota</span></div></div>
            <div class="col-sm-6 col-md-4"><div class="p-2 border rounded-3"><strong>000001</strong><br><span class="text-muted">Nomor Urut Registrasi Nasional</span></div></div>
          </div>
        </div>
      </div>

      <!-- Alur Pendaftaran -->
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3">
          <h2 class="h6 fw-bold text-success mb-0"><i class="fa-solid fa-diagram-project me-2 text-warning"></i>Alur Pendaftaran &amp; Verifikasi Data</h2>
        </div>
        <div class="card-body">
          <div class="row g-3 text-center">
            <div class="col-md-4">
              <div class="p-3 rounded-3 bg-light border h-100">
                <div class="badge bg-success rounded-circle p-2 mb-2">1</div>
                <h3 class="h6 fw-bold">Pengajuan ke KUA</h3>
                <p class="small text-muted mb-0">Pengurus Takmir menyerahkan dokumen profil, foto bangunan, SK pengurus, dan status tanah ke Operator KUA Kecamatan setempat.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="p-3 rounded-3 bg-light border h-100">
                <div class="badge bg-warning text-dark rounded-circle p-2 mb-2">2</div>
                <h3 class="h6 fw-bold">Verifikasi Kab/Kota</h3>
                <p class="small text-muted mb-0">Admin Kankemenag Kabupaten/Kota memeriksa kelengkapan data, titik koordinat, serta menyetujui atau memberikan catatan perbaikan.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="p-3 rounded-3 bg-light border h-100">
                <div class="badge bg-dark text-warning rounded-circle p-2 mb-2">3</div>
                <h3 class="h6 fw-bold">Terbit ID &amp; Publikasi</h3>
                <p class="small text-muted mb-0">Setelah disetujui, profil resmi tayang di Portal Publik SIMAS Kalteng, tampil di Peta Sebaran, dan dapat dicetak sebagai Profil PDF resmi.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Klasifikasi Tipologi -->
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3">
          <h2 class="h6 fw-bold text-success mb-0"><i class="fa-solid fa-tags me-2 text-warning"></i>Klasifikasi Tipologi Resmi</h2>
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

    <!-- Right Sidebar: Cek ID Widget & Quick Contact -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 mb-4 border-top border-4 border-warning">
        <div class="card-body p-4">
          <h3 class="h6 fw-bold text-success mb-2"><i class="fa-solid fa-qrcode me-2 text-warning"></i>Cek Keabsahan ID SIMAS</h3>
          <p class="small text-muted">Masukkan 15-digit Nomor ID Registrasi untuk memverifikasi status keterdaftaran Masjid/Mushalla.</p>
          <form action="<?= site_url('profil/cek-id') ?>" method="get">
            <div class="mb-2">
              <input type="text" name="nomor_id" class="form-control font-monospace" placeholder="01.1.21.01.01.000001" required>
            </div>
            <button type="submit" class="btn btn-simas-emerald w-100 btn-sm">
              <i class="fa-solid fa-magnifying-glass me-1"></i>Periksa Nomor ID
            </button>
          </form>
        </div>
      </div>

      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 small">
          <h3 class="h6 fw-bold text-success mb-3"><i class="fa-solid fa-headset me-2 text-warning"></i>Bantuan &amp; Layanan Operator</h3>
          <p class="text-muted">Bagi Pengurus Takmir yang ingin mendaftarkan atau memperbarui data Masjid/Mushalla, silakan menghubungi Operator KUA Kecamatan masing-masing atau Sekretariat Kanwil Kemenag / DMI Provinsi Kalimantan Tengah.</p>
          <a href="<?= site_url('auth/login') ?>" class="btn btn-simas-gold btn-sm w-100">
            <i class="fa-solid fa-right-to-bracket me-1"></i>Masuk Panel Admin / Operator KUA
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
