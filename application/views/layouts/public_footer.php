</main>

<!-- Official 4-Column Footer PW DMI Prov Kalteng -->
<footer class="simas-footer pt-5 pb-4 mt-auto">
  <div class="container-xxl px-3 px-lg-4">
    <div class="row g-4 pb-4 border-bottom border-light border-opacity-25">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="simas-brand-logos">
            <img src="<?= e(logo_dmi_url()) ?>" alt="Logo PW DMI Prov Kalteng" style="background:#fff; border-radius:50%; padding:2px;">
          </div>
          <div>
            <h5 class="fw-bold text-white mb-0">PW DMI Prov Kalteng</h5>
            <small style="color:#ffe082;">Dewan Masjid Indonesia Kalimantan Tengah</small>
          </div>
        </div>
        <p class="small opacity-75 mb-0" style="line-height:1.7;">
          <?= e(ui_text('pub_footer_desc', 'Portal resmi Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah (PW DMI Prov Kalteng) dalam menyajikan direktori Masjid & Mushalla, pendataan SDM takmir/marbot, program kemakmuran masjid, serta informasi kemasjidan di 14 Kabupaten/Kota.')) ?>
        </p>
        <div class="mt-3 pt-2 border-top border-light border-opacity-10">
          <div class="small fw-bold text-uppercase mb-2" style="color:#ffe082; font-size:0.72rem; letter-spacing:0.06em;">
            <i class="fa-solid fa-share-nodes me-1"></i>Media Sosial Resmi PW DMI Prov Kalteng
          </div>
          <?php if (!empty($public_prov_sosmed)): ?>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ($public_prov_sosmed as $psm):
                $pm = Sosmed_model::platform_meta($psm->platform);
              ?>
                <a href="<?= e($psm->url) ?>" target="_blank" rel="noopener" class="btn btn-sm rounded-pill d-inline-flex align-items-center gap-2 px-3 py-1 text-white" style="background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.28); font-size:0.78rem;" title="<?= e($psm->platform . ': ' . $psm->nama_akun) ?>">
                  <i class="<?= e($pm['icon']) ?>" style="color:#ffe082;"></i><span><?= e($psm->nama_akun) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="small opacity-75" style="font-size:0.78rem;">Tautan media sosial resmi PW DMI Prov Kalteng dapat ditambahkan melalui menu <em>Media Sosial</em> di Panel Admin Provinsi.</div>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <h6 class="fw-bold text-uppercase small mb-3" style="color:#ffe082; letter-spacing:0.06em;">Direktori</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="<?= site_url('profil/masjid') ?>">Profil Masjid</a></li>
          <li><a href="<?= site_url('profil/mushalla') ?>">Profil Mushalla</a></li>
          <li><a href="<?= site_url('struktur-organisasi') ?>">Struktur Organisasi</a></li>
          <li><a href="<?= site_url('statistik') ?>">Statistik</a></li>
          <li><a href="<?= site_url('peta') ?>">Peta Sebaran</a></li>
          <li><a href="<?= site_url('galeri') ?>">Galeri Foto</a></li>
          <li><a href="<?= site_url('tayangan') ?>">Tayangan DMI</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-4 col-lg-2">
        <h6 class="fw-bold text-uppercase small mb-3" style="color:#ffe082; letter-spacing:0.06em;">Layanan &amp; Info</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <?php if (!empty($public_pendaftaran_enabled)): ?>
            <li><a href="<?= site_url('pengajuan') ?>">Pendaftaran Masjid / Mushalla</a></li>
            <li><a href="<?= site_url('pengajuan/cek-status') ?>">Cek Status Pendaftaran</a></li>
          <?php endif; ?>
          <li><a href="<?= site_url('artikel') ?>">Artikel</a></li>
          <li><a href="<?= site_url('info-terkini') ?>">Info Terkini</a></li>
          <li><a href="<?= site_url('tentang') ?>">Tentang PW DMI</a></li>
          <li><a href="<?= site_url('faq') ?>">FAQ</a></li>
          <li><a href="<?= site_url('kontak') ?>">Kontak Kami</a></li>
        </ul>
      </div>

      <div class="col-md-4 col-lg-4">
        <h6 class="fw-bold text-uppercase small mb-3" style="color:#ffe082; letter-spacing:0.06em;">Alamat Kami</h6>
        <ul class="list-unstyled small d-grid gap-2 opacity-85">
          <li class="d-flex gap-2">
            <i class="fa-solid fa-location-dot mt-1" style="color:#e8a820;"></i>
            <span><strong>PW DMI Prov Kalteng</strong><br>Jl. G. Obos Induk No 1A Komplek Perum Pemda, Kel. Menteng<br>Kota Palangka Raya, Kalimantan Tengah</span>
          </li>
          <li class="d-flex gap-2">
            <i class="fa-solid fa-phone mt-1" style="color:#e8a820;"></i>
            <span>0812 5096 181 / 0813 4977 5319 &bull; Sekretariat PW DMI Prov Kalteng</span>
          </li>
          <li class="d-flex gap-2">
            <i class="fa-solid fa-envelope mt-1" style="color:#e8a820;"></i>
            <a href="mailto:kalteng@dmikalteng.com">kalteng@dmikalteng.com</a>
          </li>
        </ul>
      </div>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small opacity-75 gap-2">
      <div>&copy; <?= date('Y') ?> <strong>PW DMI Prov Kalteng</strong> &mdash; Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah.</div>
      <div>Memakmurkan dan Dimakmurkan Masjid</div>
    </div>
  </div>
</footer>

<?php if (!empty($public_mobile_dock_enabled)):
  $ig_init = !empty($logged_name) ? strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $logged_name), 0, 2) ?: 'DM') : '';
?>
<!-- Floating Mobile Bottom Navigation Bar ala Instagram (Gambar 11 - On/Off Dewaman) -->
<nav class="simas-ig-dock" id="simasIgMobileDock" aria-label="Navigasi Mobile Cepat">
  <a href="<?= site_url() ?>" class="simas-ig-dock-item <?= ($active_menu === 'beranda') ? 'active' : '' ?>" title="Beranda" aria-label="Beranda">
    <i class="fa-solid fa-house"></i>
  </a>
  <a href="<?= site_url('tayangan') ?>" class="simas-ig-dock-item <?= ($active_menu === 'program') ? 'active' : '' ?>" title="Tayangan DMI" aria-label="Tayangan DMI">
    <i class="fa-regular fa-circle-play"></i>
  </a>
  <a href="<?= !empty($public_jumat_enabled) ? site_url('jumat-ini') : site_url('peta') ?>" class="simas-ig-dock-item <?= ($active_menu === 'jumat_ini') ? 'active' : '' ?>" title="<?= !empty($public_jumat_enabled) ? 'Info Jumat Ini & Kajian' : 'Peta Sebaran' ?>" aria-label="<?= !empty($public_jumat_enabled) ? 'Info Jumat Ini' : 'Peta Sebaran' ?>">
    <i class="fa-regular fa-paper-plane"></i>
  </a>
  <a href="<?= site_url('profil/cari') ?>" class="simas-ig-dock-item <?= ($active_menu === 'data') ? 'active' : '' ?>" title="Cari Masjid &amp; Mushalla" aria-label="Cari Masjid dan Mushalla">
    <i class="fa-solid fa-magnifying-glass"></i>
  </a>
  <a href="<?= !empty($is_logged_in) ? site_url('admin/dashboard') : site_url('auth/login') ?>" class="simas-ig-dock-item" title="<?= !empty($is_logged_in) ? 'Dashboard Admin' : 'Login Admin' ?>" aria-label="<?= !empty($is_logged_in) ? 'Dashboard Admin' : 'Login Admin' ?>">
    <?php if (!empty($is_logged_in) && $ig_init !== ''): ?>
      <span class="simas-ig-dock-avatar" style="background:linear-gradient(135deg,#0d9488,#004d44); color:#ffffff;"><?= e($ig_init) ?></span>
    <?php else: ?>
      <img src="<?= e(logo_dmi_url()) ?>" alt="Akun" class="simas-ig-dock-avatar">
    <?php endif; ?>
  </a>
</nav>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="<?= e(base_url('assets/js/simas.js')) ?>?v=<?= e(@filemtime(FCPATH . 'assets/js/simas.js') ?: '20261223') ?>"></script>
<script>
(function () {
  function bindPdDmiFilter(inputId, listId, emptyId) {
    var inp = document.getElementById(inputId);
    var list = document.getElementById(listId);
    if (!inp || !list) return;
    inp.addEventListener('input', function () {
      var q = (inp.value || '').toLowerCase().trim();
      var items = list.querySelectorAll('.simas-pddmi-item');
      var vis = 0;
      items.forEach(function (el) {
        var name = (el.getAttribute('data-pd-name') || el.textContent || '').toLowerCase();
        var show = (q === '' || name.indexOf(q) !== -1);
        el.classList.toggle('d-none', !show);
        if (show) vis++;
      });
      if (emptyId) {
        var em = document.getElementById(emptyId);
        if (em) em.classList.toggle('d-none', vis > 0);
      }
    });
  }
  bindPdDmiFilter('pdDmiSidebarSearch', 'pdDmiSidebarList', 'pdDmiSidebarEmpty');
  bindPdDmiFilter('pdDmiPageSidebarSearch', 'pdDmiPageSidebarList', null);
})();
</script>
<?php if (isset($page_script) && $page_script !== ''): ?>
  <?= $page_script ?>
<?php endif; ?>
</body>
</html>
