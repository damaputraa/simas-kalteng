<?php
$role_f = $current_user->role_slug;
$can_f  = function ($k) use ($role_f) { return feature_enabled($k, $role_f); };
?>
    </main>

    <footer class="adm-footer">
      <div>&copy; <?= date('Y') ?> <strong class="text-dark">PW DMI Prov Kalteng</strong></div>
      <div class="fw-semibold"><?= e(role_display_label($role_f)) ?></div>
    </footer>
  </div>
</div>

<?php if (!empty($admin_mobile_dock_enabled)):
  $adm_dock_init = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string)$current_user->nama_lengkap), 0, 2) ?: 'AD');
  $adm_dock_masjid_url = ($role_f === 'admin_masjid') ? site_url('admin/masjid-saya') : site_url('admin/rumah-ibadah');
  $adm_dock_mid_url = $can_f('kas') ? site_url('admin/kas') : ($can_f('pengumuman') ? site_url('admin/pengumuman') : site_url('admin/dashboard'));
?>
<!-- Floating Mobile Bottom Navigation Dock ala Instagram (Panel Admin - On/Off Dewaman) -->
<nav class="adm-ig-dock" id="admIgMobileDock" aria-label="Navigasi Mobile Panel Admin">
  <a href="<?= site_url('admin/dashboard') ?>" class="adm-ig-dock-item <?= ($active_menu === 'dashboard') ? 'active' : '' ?>" title="Dashboard" aria-label="Dashboard">
    <i class="fa-solid fa-house"></i>
  </a>
  <a href="<?= $adm_dock_masjid_url ?>" class="adm-ig-dock-item <?= in_array($active_menu, array('rumah_ibadah', 'masjid_saya'), TRUE) ? 'active' : '' ?>" title="Masjid &amp; Mushalla" aria-label="Masjid dan Mushalla">
    <i class="fa-solid fa-mosque"></i>
  </a>
  <a href="<?= $adm_dock_mid_url ?>" class="adm-ig-dock-item <?= in_array($active_menu, array('kas', 'pengumuman'), TRUE) ? 'active' : '' ?>" title="<?= $can_f('kas') ? 'Kas Keuangan' : 'Pengumuman' ?>" aria-label="<?= $can_f('kas') ? 'Kas Keuangan' : 'Pengumuman' ?>">
    <i class="fa-regular fa-paper-plane"></i>
  </a>
  <button type="button" class="adm-ig-dock-item" data-bs-toggle="modal" data-bs-target="#admCommandModal" title="Pencarian Cepat" aria-label="Pencarian Cepat">
    <i class="fa-solid fa-magnifying-glass"></i>
  </button>
  <a href="<?= site_url('admin/akun') ?>" class="adm-ig-dock-item <?= ($active_menu === 'akun') ? 'active' : '' ?>" title="Profil &amp; Akun" aria-label="Profil dan Akun">
    <span class="adm-ig-dock-avatar"><?= e($adm_dock_init) ?></span>
  </a>
</nav>
<?php endif; ?>

<!-- Global Confirmation Modal -->
<div class="modal fade" id="admConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width:410px;">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-body p-4">
        <div class="d-flex align-items-start gap-3">
          <div class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#fef2f2;color:#dc2626;">
            <i class="fa-solid fa-triangle-exclamation"></i>
          </div>
          <div>
            <h5 class="h6 fw-bold mb-1" id="admConfirmTitle">Konfirmasi Tindakan</h5>
            <p class="small text-muted mb-0" id="admConfirmMessage">Apakah Anda yakin ingin melanjutkan?</p>
          </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4">
          <button type="button" class="btn btn-adm-ghost btn-sm px-3" data-bs-dismiss="modal">Batal</button>
          <button type="button" id="admConfirmSubmit" class="btn btn-danger btn-sm px-3">Ya, Lanjutkan</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Global Command Palette (Ctrl+K) -->
<div class="modal fade" id="admCommandModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:560px;">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="p-3 border-bottom d-flex align-items-center gap-2">
        <i class="fa-solid fa-magnifying-glass text-muted"></i>
        <input type="text" id="admCmdInput" class="form-control border-0 shadow-none p-0" placeholder="Ketik nama Masjid/Mushalla, kode registrasi, atau menu...">
        <span class="adm-kbd">ESC</span>
      </div>
      <div class="p-2" style="max-height:380px; overflow-y:auto;">
        <div id="admCmdRemoteWrap" class="d-none mb-2">
          <div class="px-2 py-1 text-uppercase fw-bold text-muted" style="font-size:0.68rem; letter-spacing:0.06em;">Hasil Pencarian Data</div>
          <div id="admCmdRemote" class="adm-cmd-list"></div>
          <hr class="my-2">
        </div>

        <div class="px-2 py-1 text-uppercase fw-bold text-muted" style="font-size:0.68rem; letter-spacing:0.06em;">Navigasi Cepat</div>
        <div id="admCmdStatic" class="adm-cmd-list">
          <a href="<?= site_url('admin/dashboard') ?>"><span><i class="fa-solid fa-house-chimney fa-fw me-2 text-muted"></i>Dashboard</span><span class="small text-muted">Ringkasan</span></a>
          <?php if ($role_f === 'dewaman'): ?>
            <a href="<?= site_url('admin/fitur-akses') ?>"><span><i class="fa-solid fa-sliders fa-fw me-2 text-warning"></i>Kontrol Menu &amp; Fitur (Dewaman)</span><span class="small text-muted">Master</span></a>
          <?php endif; ?>
          <?php if ($can_f('pengumuman')): ?>
            <a href="<?= site_url('admin/pengumuman') ?>"><span><i class="fa-solid fa-bullhorn fa-fw me-2 text-muted"></i>Pengumuman Web</span><span class="small text-muted">Broadcast</span></a>
          <?php endif; ?>
          <?php if ($role_f === 'admin_masjid'): ?>
            <?php if ($can_f('rumah_ibadah')): ?><a href="<?= site_url('admin/masjid-saya') ?>"><span><i class="fa-solid fa-mosque fa-fw me-2 text-muted"></i>Profil &amp; Legalitas Masjid Saya</span><span class="small text-muted">Masjid</span></a><?php endif; ?>
            <?php if ($can_f('sdm')): ?><a href="<?= site_url('admin/sdm') ?>"><span><i class="fa-solid fa-people-group fa-fw me-2 text-muted"></i>Pengurus &amp; Marbot Masjid</span><span class="small text-muted">SDM</span></a><?php endif; ?>
            <?php if ($can_f('kas')): ?><a href="<?= site_url('admin/kas') ?>"><span><i class="fa-solid fa-wallet fa-fw me-2 text-muted"></i>Buku Kas Masjid</span><span class="small text-muted">Keuangan</span></a><?php endif; ?>
            <?php if ($can_f('kegiatan')): ?><a href="<?= site_url('admin/kegiatan') ?>"><span><i class="fa-solid fa-calendar-days fa-fw me-2 text-muted"></i>Jadwal &amp; Kegiatan</span><span class="small text-muted">Agenda</span></a><?php endif; ?>
            <?php if ($can_f('pengajuan')): ?><a href="<?= site_url('admin/pengajuan') ?>"><span><i class="fa-solid fa-file-arrow-up fa-fw me-2 text-muted"></i>Pengajuan &amp; LPJ</span><span class="small text-muted">Pengajuan</span></a><?php endif; ?>
          <?php elseif ($role_f === 'admin_kabkota'): ?>
            <?php if ($can_f('rumah_ibadah')): ?><a href="<?= site_url('admin/rumah-ibadah') ?>"><span><i class="fa-solid fa-mosque fa-fw me-2 text-muted"></i>Data Masjid &amp; Mushalla Wilayah</span><span class="small text-muted">Wilayah</span></a><?php endif; ?>
            <?php if ($can_f('kas')): ?><a href="<?= site_url('admin/kas') ?>"><span><i class="fa-solid fa-wallet fa-fw me-2 text-muted"></i>Kas Masjid &amp; Mushalla Wilayah</span><span class="small text-muted">Keuangan</span></a><?php endif; ?>
            <?php if ($can_f('pengajuan')): ?><a href="<?= site_url('admin/pengajuan') ?>"><span><i class="fa-solid fa-share-from-square fa-fw me-2 text-muted"></i>Pengajuan &amp; Berkas Wilayah</span><span class="small text-muted">Pengajuan</span></a><?php endif; ?>
            <?php if ($can_f('undangan_akun')): ?><a href="<?= site_url('admin/undangan-akun') ?>"><span><i class="fa-solid fa-user-plus fa-fw me-2 text-muted"></i>Buat Link Akun Pengurus Masjid</span><span class="small text-muted">Akun</span></a><?php endif; ?>
            <?php if ($can_f('kegiatan')): ?><a href="<?= site_url('admin/kegiatan') ?>"><span><i class="fa-solid fa-calendar-days fa-fw me-2 text-muted"></i>Jadwal Kegiatan Wilayah</span><span class="small text-muted">Agenda</span></a><?php endif; ?>
            <?php if ($can_f('tulisan')): ?><a href="<?= site_url('admin/tulisan') ?>"><span><i class="fa-solid fa-book-open fa-fw me-2 text-muted"></i>Artikel Kemasjidan</span><span class="small text-muted">Artikel</span></a><?php endif; ?>
            <?php if ($can_f('laporan')): ?><a href="<?= site_url('admin/laporan') ?>"><span><i class="fa-solid fa-file-export fa-fw me-2 text-muted"></i>Laporan &amp; Export Wilayah</span><span class="small text-muted">Laporan</span></a><?php endif; ?>
          <?php else: ?>
            <?php if ($can_f('rumah_ibadah')): ?><a href="<?= site_url('admin/rumah-ibadah') ?>"><span><i class="fa-solid fa-mosque fa-fw me-2 text-muted"></i>Data Masjid &amp; Mushalla (Verifikasi)</span><span class="small text-muted">Direktori</span></a><?php endif; ?>
            <?php if ($can_f('kas')): ?><a href="<?= site_url('admin/kas') ?>"><span><i class="fa-solid fa-wallet fa-fw me-2 text-muted"></i>Kas Masjid &amp; Mushalla</span><span class="small text-muted">Keuangan</span></a><?php endif; ?>
            <?php if ($can_f('kegiatan')): ?><a href="<?= site_url('admin/kegiatan') ?>"><span><i class="fa-solid fa-calendar-days fa-fw me-2 text-muted"></i>Jadwal Kegiatan</span><span class="small text-muted">Agenda</span></a><?php endif; ?>
            <?php if ($can_f('sdm')): ?><a href="<?= site_url('admin/sdm') ?>"><span><i class="fa-solid fa-people-group fa-fw me-2 text-muted"></i>Pengurus dan Marbot Masjid</span><span class="small text-muted">SDM</span></a><?php endif; ?>
            <?php if ($can_f('pengajuan')): ?><a href="<?= site_url('admin/pengajuan') ?>"><span><i class="fa-solid fa-inbox fa-fw me-2 text-muted"></i>Pengajuan &amp; Berkas</span><span class="small text-muted">Provinsi</span></a><?php endif; ?>
            <?php if ($can_f('program')): ?><a href="<?= site_url('admin/program') ?>"><span><i class="fa-brands fa-youtube fa-fw me-2 text-muted"></i>Tayangan DMI (YouTube)</span><span class="small text-muted">Tayangan</span></a><?php endif; ?>
            <?php if ($can_f('tulisan')): ?><a href="<?= site_url('admin/tulisan') ?>"><span><i class="fa-solid fa-book-open fa-fw me-2 text-muted"></i>Artikel Kemasjidan</span><span class="small text-muted">Editorial</span></a><?php endif; ?>
            <?php if ($can_f('artikel')): ?><a href="<?= site_url('admin/artikel') ?>"><span><i class="fa-solid fa-newspaper fa-fw me-2 text-muted"></i>Info Terkini / Berita</span><span class="small text-muted">Berita</span></a><?php endif; ?>
            <?php if ($can_f('laporan')): ?><a href="<?= site_url('admin/laporan') ?>"><span><i class="fa-solid fa-file-export fa-fw me-2 text-muted"></i>Laporan &amp; Export</span><span class="small text-muted">Laporan</span></a><?php endif; ?>
            <?php if ($can_f('pengajuan')): ?><a href="<?= site_url('admin/pengajuan/format-dokumen') ?>"><span><i class="fa-brands fa-google-drive fa-fw me-2 text-muted"></i>Template Format &amp; LPJ</span><span class="small text-muted">Master</span></a><?php endif; ?>
            <?php if ($can_f('users')): ?><a href="<?= site_url('admin/users') ?>"><span><i class="fa-solid fa-users-gear fa-fw me-2 text-muted"></i>Manajemen User</span><span class="small text-muted">RBAC</span></a><?php endif; ?>
            <?php if ($can_f('audit')): ?><a href="<?= site_url('admin/audit') ?>"><span><i class="fa-solid fa-shield-halved fa-fw me-2 text-muted"></i>Audit Log Keamanan</span><span class="small text-muted">Log</span></a><?php endif; ?>
          <?php endif; ?>
          <?php if ($can_f('imam_khatib')): ?><a href="<?= site_url('admin/imam-khatib') ?>"><span><i class="fa-solid fa-person-praying fa-fw me-2 text-success"></i>Jadwal Imam &amp; Khatib / Bursa</span><span class="small text-muted">Takmir</span></a><?php endif; ?>
          <?php if ($can_f('surat_otomatis')): ?><a href="<?= site_url('admin/surat') ?>"><span><i class="fa-solid fa-file-signature fa-fw me-2 text-primary"></i>Bank Template Surat Otomatis (PDF)</span><span class="small text-muted">Takmir</span></a><?php endif; ?>
          <?php if ($can_f('zakat_kurban')): ?><a href="<?= site_url('admin/zakat-kurban') ?>"><span><i class="fa-solid fa-hand-holding-heart fa-fw me-2 text-warning"></i>Kalkulator &amp; Distribusi Zakat / Kurban</span><span class="small text-muted">Takmir</span></a><?php endif; ?>
          <?php if ($can_f('poster_generator')): ?><a href="<?= site_url('admin/poster') ?>"><span><i class="fa-solid fa-wand-magic-sparkles fa-fw me-2 text-danger"></i>Generator Banner / Poster Otomatis</span><span class="small text-muted">Takmir</span></a><?php endif; ?>
          <?php if ($can_f('inventaris')): ?><a href="<?= site_url('admin/inventaris') ?>"><span><i class="fa-solid fa-boxes-stacked fa-fw me-2 text-info"></i>Inventaris &amp; Perawatan Aset</span><span class="small text-muted">Takmir</span></a><?php endif; ?>
          <a href="<?= site_url('admin/akun') ?>"><span><i class="fa-solid fa-key fa-fw me-2 text-muted"></i>Keamanan Akun</span><span class="small text-muted">Password</span></a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$js_simas_ver = @filemtime(FCPATH . 'assets/js/simas.js') ?: '20261225';
$js_admin_ver = @filemtime(FCPATH . 'assets/js/admin.js') ?: '20261225';
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="<?= e(base_url('assets/js/simas.js')) ?>?v=<?= e($js_simas_ver) ?>"></script>
<script src="<?= e(base_url('assets/js/admin.js')) ?>?v=<?= e($js_admin_ver) ?>"></script>
<?php if (isset($page_script) && $page_script !== ''): ?>
  <?= $page_script ?>
<?php endif; ?>
</body>
</html>
