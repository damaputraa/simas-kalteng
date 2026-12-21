</main>

<!-- Official 4-Column Footer matching simas.kemenag.go.id -->
<footer class="simas-footer pt-5 pb-4 mt-auto">
  <div class="container-xxl px-3 px-lg-4">
    <div class="row g-4 pb-4 border-bottom border-light border-opacity-25">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="simas-brand-logos">
            <img src="<?= e(logo_pemprov_url()) ?>" alt="Logo Pemprov Kalimantan Tengah">
            <img src="<?= e(logo_dmi_url()) ?>" alt="Logo DMI Kalimantan Tengah">
          </div>
          <div>
            <h5 class="fw-bold text-white mb-0">SIMAS Kalimantan Tengah</h5>
            <small style="color:#ffe082;">Sistem Informasi Masjid &amp; Mushalla</small>
          </div>
        </div>
        <p class="small opacity-75 mb-0" style="line-height:1.7;">
          Sinergi Pemerintah Provinsi Kalimantan Tengah, Kanwil Kementerian Agama Provinsi Kalimantan Tengah, dan Dewan Masjid Indonesia (DMI) Provinsi Kalimantan Tengah dalam menyajikan informasi terpadu Masjid dan Mushalla se-Kalimantan Tengah.
        </p>
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <h6 class="fw-bold text-uppercase small mb-3" style="color:#ffe082; letter-spacing:0.06em;">Data &amp; Layanan</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="<?= site_url('profil/masjid') ?>">Profil Masjid</a></li>
          <li><a href="<?= site_url('profil/mushalla') ?>">Profil Mushalla</a></li>
          <li><a href="<?= site_url('statistik') ?>">Statistik</a></li>
          <li><a href="<?= site_url('peta') ?>">Peta Sebaran</a></li>
          <li><a href="<?= site_url('galeri') ?>">Galeri</a></li>
          <li><a href="<?= site_url('profil/cek-id') ?>">Cek ID SIMAS</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <h6 class="fw-bold text-uppercase small mb-3" style="color:#ffe082; letter-spacing:0.06em;">Informasi</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="<?= site_url('layanan/bantuan') ?>">Permohonan Bantuan</a></li>
          <li><a href="<?= site_url('layanan/daftar') ?>">Daftar Masjid/Mushalla</a></li>
          <li><a href="<?= site_url('unduh-data') ?>">Unduh Data</a></li>
          <li><a href="<?= site_url('info-terkini') ?>">Info Terkini</a></li>
          <li><a href="<?= site_url('tentang') ?>">Tentang</a></li>
          <li><a href="<?= site_url('faq') ?>">FAQ</a></li>
          <li><a href="<?= site_url('kontak') ?>">Kontak Kami</a></li>
        </ul>
      </div>

      <div class="col-md-4 col-lg-4">
        <h6 class="fw-bold text-uppercase small mb-3" style="color:#ffe082; letter-spacing:0.06em;">Alamat Kami</h6>
        <ul class="list-unstyled small d-grid gap-2 opacity-85">
          <li class="d-flex gap-2">
            <i class="fa-solid fa-location-dot mt-1" style="color:#e8a820;"></i>
            <span>Bidang Bimas Islam Kanwil Kemenag Prov. Kalteng &amp; PW DMI Kalteng<br>Jl. Brigjen Katamso No. 3, Palangka Raya, Kalimantan Tengah 73111</span>
          </li>
          <li class="d-flex gap-2">
            <i class="fa-solid fa-phone mt-1" style="color:#e8a820;"></i>
            <span>(0536) 3221647 &bull; Layanan Operator KUA se-Kalteng</span>
          </li>
          <li class="d-flex gap-2">
            <i class="fa-solid fa-envelope mt-1" style="color:#e8a820;"></i>
            <a href="mailto:simas@kalteng.kemenag.go.id">simas@kalteng.kemenag.go.id</a>
          </li>
        </ul>
      </div>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small opacity-75 gap-2">
      <div>&copy; <?= date('Y') ?> <strong>SIMAS Kalimantan Tengah</strong> &mdash; Pemprov Kalteng, Kanwil Kemenag &amp; DMI Kalteng.</div>
      <div>Mengadopsi Standar SIMAS Ditjen Bimas Islam Kemenag RI</div>
    </div>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="<?= e(base_url('assets/js/simas.js')) ?>"></script>
<?php if (isset($page_script) && $page_script !== ''): ?>
  <?= $page_script ?>
<?php endif; ?>
</body>
</html>
