    </main>

    <footer class="border-top bg-white py-2 px-4 small text-muted d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>&copy; <?= date('Y') ?> <strong>SIMAS Kalimantan Tengah</strong> &bull; Pemprov Kalteng, Kanwil Kemenag &amp; DMI Kalteng</div>
      <div class="d-flex align-items-center gap-2">
        <span><?= e($current_user->role_nama) ?></span>
      </div>
    </footer>
  </div>
</div>

<!-- Global Clean Confirmation Modal (Replaces window.confirm()) -->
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

<!-- Global Command Palette / Quick Search Modal (Ctrl+K) -->
<div class="modal fade" id="admCommandModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:560px;">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="p-3 border-bottom d-flex align-items-center gap-2">
        <i class="fa-solid fa-magnifying-glass text-muted"></i>
        <input type="text" id="admCmdInput" class="form-control border-0 shadow-none p-0" placeholder="Ketik nama Masjid/Mushalla, Nomor ID SIMAS, atau nama menu...">
        <span class="adm-kbd">ESC</span>
      </div>
      <div class="p-2" style="max-height:380px; overflow-y:auto;">
        <div id="admCmdRemoteWrap" class="d-none mb-2">
          <div class="px-2 py-1 text-uppercase fw-bold text-muted" style="font-size:0.68rem; letter-spacing:0.06em;">Hasil Data Rumah Ibadah</div>
          <div id="admCmdRemote" class="adm-cmd-list"></div>
          <hr class="my-2">
        </div>

        <div class="px-2 py-1 text-uppercase fw-bold text-muted" style="font-size:0.68rem; letter-spacing:0.06em;">Navigasi Cepat</div>
        <div id="admCmdStatic" class="adm-cmd-list">
          <a href="<?= site_url('admin/dashboard') ?>"><span><i class="fa-solid fa-house-chimney fa-fw me-2 text-muted"></i>Dashboard</span><span class="small text-muted">Ringkasan</span></a>
          <a href="<?= site_url('admin/rumah-ibadah') ?>"><span><i class="fa-solid fa-mosque fa-fw me-2 text-muted"></i>Data Masjid &amp; Mushalla</span><span class="small text-muted">Tabel Data</span></a>
          <a href="<?= site_url('admin/rumah-ibadah/tambah') ?>"><span><i class="fa-solid fa-plus fa-fw me-2 text-muted"></i>Tambah Masjid / Mushalla Baru</span><span class="small text-muted">Form</span></a>
          <a href="<?= site_url('admin/permohonan') ?>"><span><i class="fa-solid fa-inbox fa-fw me-2 text-muted"></i>Permohonan Layanan Publik</span><span class="small text-muted">Tiket</span></a>
          <?php if (in_array($current_user->role_slug, array('super_admin', 'admin_kabkota'), TRUE)): ?>
            <a href="<?= site_url('admin/verifikasi') ?>"><span><i class="fa-solid fa-clipboard-check fa-fw me-2 text-muted"></i>Verifikasi Pengajuan</span><span class="small text-muted">Antrean</span></a>
            <a href="<?= site_url('admin/laporan') ?>"><span><i class="fa-solid fa-file-export fa-fw me-2 text-muted"></i>Laporan &amp; Export Excel/PDF</span><span class="small text-muted">Laporan</span></a>
          <?php endif; ?>
          <?php if ($current_user->role_slug === 'super_admin'): ?>
            <a href="<?= site_url('admin/master/wilayah') ?>"><span><i class="fa-solid fa-map-location-dot fa-fw me-2 text-muted"></i>Master Wilayah Kalteng</span><span class="small text-muted">Master</span></a>
            <a href="<?= site_url('admin/master/tipologi') ?>"><span><i class="fa-solid fa-tags fa-fw me-2 text-muted"></i>Master Tipologi</span><span class="small text-muted">Master</span></a>
            <a href="<?= site_url('admin/master/fasilitas') ?>"><span><i class="fa-solid fa-list-check fa-fw me-2 text-muted"></i>Master Fasilitas</span><span class="small text-muted">Master</span></a>
            <a href="<?= site_url('admin/artikel') ?>"><span><i class="fa-solid fa-newspaper fa-fw me-2 text-muted"></i>Kelola Info Terkini</span><span class="small text-muted">Konten</span></a>
            <a href="<?= site_url('admin/users') ?>"><span><i class="fa-solid fa-users-gear fa-fw me-2 text-muted"></i>Manajemen User</span><span class="small text-muted">RBAC</span></a>
            <a href="<?= site_url('admin/audit') ?>"><span><i class="fa-solid fa-shield-halved fa-fw me-2 text-muted"></i>Audit Log Keamanan</span><span class="small text-muted">Log</span></a>
          <?php endif; ?>
          <a href="<?= site_url('admin/akun') ?>"><span><i class="fa-solid fa-key fa-fw me-2 text-muted"></i>Keamanan Akun &amp; Ganti Password</span><span class="small text-muted">Akun</span></a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="<?= e(base_url('assets/js/simas.js')) ?>"></script>
<script src="<?= e(base_url('assets/js/admin.js')) ?>"></script>
<?php if (isset($page_script) && $page_script !== ''): ?>
  <?= $page_script ?>
<?php endif; ?>
</body>
</html>
