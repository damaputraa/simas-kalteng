    </main>

    <footer class="adm-footer">
      <div>&copy; <?= date('Y') ?> <strong class="text-dark">PW DMI Prov Kalteng</strong> &bull; Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng)</div>
      <div class="fw-semibold"><?= e($current_user->role_nama) ?></div>
    </footer>
  </div>
</div>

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
          <a href="<?= site_url('admin/pengumuman') ?>"><span><i class="fa-solid fa-bullhorn fa-fw me-2 text-muted"></i>Pengumuman Web</span><span class="small text-muted">Broadcast</span></a>
          <?php if ($current_user->role_slug === 'admin_masjid'): ?>
            <a href="<?= site_url('admin/masjid-saya') ?>"><span><i class="fa-solid fa-mosque fa-fw me-2 text-muted"></i>Profil &amp; Data Sensitif Masjid Saya</span><span class="small text-muted">Masjid</span></a>
            <a href="<?= site_url('admin/sdm') ?>"><span><i class="fa-solid fa-people-group fa-fw me-2 text-muted"></i>Data SDM, Pengurus &amp; Kaum/Marbot</span><span class="small text-muted">SDM</span></a>
            <a href="<?= site_url('admin/kas') ?>"><span><i class="fa-solid fa-wallet fa-fw me-2 text-muted"></i>Buku Kas Digital Masjid</span><span class="small text-muted">Keuangan</span></a>
            <a href="<?= site_url('admin/kegiatan') ?>"><span><i class="fa-solid fa-calendar-days fa-fw me-2 text-muted"></i>Jadwal Kegiatan &amp; Khutbah</span><span class="small text-muted">Agenda</span></a>
            <a href="<?= site_url('admin/pengajuan') ?>"><span><i class="fa-solid fa-file-arrow-up fa-fw me-2 text-muted"></i>Pengajuan, Berkas &amp; LPJ</span><span class="small text-muted">Pengajuan</span></a>
          <?php elseif ($current_user->role_slug === 'admin_kabkota'): ?>
            <a href="<?= site_url('admin/rumah-ibadah') ?>"><span><i class="fa-solid fa-mosque fa-fw me-2 text-muted"></i>Ringkasan Masjid Wilayah</span><span class="small text-muted">Agregat</span></a>
            <a href="<?= site_url('admin/pengajuan') ?>"><span><i class="fa-solid fa-chart-pie fa-fw me-2 text-muted"></i>Rekap Pengajuan Wilayah</span><span class="small text-muted">Agregat</span></a>
            <a href="<?= site_url('admin/laporan') ?>"><span><i class="fa-solid fa-file-export fa-fw me-2 text-muted"></i>Export Rekap Statistik</span><span class="small text-muted">Laporan</span></a>
          <?php else: ?>
            <a href="<?= site_url('admin/rumah-ibadah') ?>"><span><i class="fa-solid fa-mosque fa-fw me-2 text-muted"></i>Data Masjid &amp; Mushalla</span><span class="small text-muted">Pilih Kategori</span></a>
            <a href="<?= site_url('admin/sdm') ?>"><span><i class="fa-solid fa-people-group fa-fw me-2 text-muted"></i>Pengurus dan Marbot Masjid</span><span class="small text-muted">Imam &amp; Marbot</span></a>
            <a href="<?= site_url('admin/kas') ?>"><span><i class="fa-solid fa-wallet fa-fw me-2 text-muted"></i>Kas Masjid &amp; Mushalla</span><span class="small text-muted">Per Unit</span></a>
            <a href="<?= site_url('admin/pengajuan') ?>"><span><i class="fa-solid fa-inbox fa-fw me-2 text-muted"></i>Pengajuan &amp; Berkas</span><span class="small text-muted">Alur Provinsi</span></a>
            <a href="<?= site_url('admin/program') ?>"><span><i class="fa-brands fa-youtube fa-fw me-2 text-muted"></i>Tayangan DMI (YouTube)</span><span class="small text-muted">Tayangan</span></a>
            <a href="<?= site_url('admin/tulisan') ?>"><span><i class="fa-solid fa-book-open fa-fw me-2 text-muted"></i>Artikel Kemasjidan</span><span class="small text-muted">Editorial</span></a>
            <a href="<?= site_url('admin/artikel') ?>"><span><i class="fa-solid fa-newspaper fa-fw me-2 text-muted"></i>Info Terkini / Berita</span><span class="small text-muted">Berita</span></a>
            <a href="<?= site_url('admin/verifikasi') ?>"><span><i class="fa-solid fa-clipboard-check fa-fw me-2 text-muted"></i>Verifikasi Profil</span><span class="small text-muted">Antrean</span></a>
            <a href="<?= site_url('admin/laporan') ?>"><span><i class="fa-solid fa-file-export fa-fw me-2 text-muted"></i>Laporan &amp; Export</span><span class="small text-muted">Laporan</span></a>
            <a href="<?= site_url('admin/users') ?>"><span><i class="fa-solid fa-users-gear fa-fw me-2 text-muted"></i>Manajemen User</span><span class="small text-muted">RBAC</span></a>
            <a href="<?= site_url('admin/audit') ?>"><span><i class="fa-solid fa-shield-halved fa-fw me-2 text-muted"></i>Audit Log Keamanan</span><span class="small text-muted">Log</span></a>
          <?php endif; ?>
          <a href="<?= site_url('admin/akun') ?>"><span><i class="fa-solid fa-key fa-fw me-2 text-muted"></i>Keamanan Akun</span><span class="small text-muted">Password</span></a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$js_simas_ver = @filemtime(FCPATH . 'assets/js/simas.js') ?: '20261222';
$js_admin_ver = @filemtime(FCPATH . 'assets/js/admin.js') ?: '20261222';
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
