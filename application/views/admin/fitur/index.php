<div class="adm-page-head">
  <div>
    <div class="d-flex align-items-center gap-2 mb-1">
      <span class="badge bg-dark text-warning px-3 py-1"><i class="fa-solid fa-crown me-1"></i>Akses Eksklusif Dewaman</span>
    </div>
    <h1 class="adm-page-title">Kontrol Menu, Kartu, Sidebar, Teks &amp; Susunan Portal</h1>
    <p class="adm-page-sub">Kelola aktif/nonaktif fitur, <strong>ON/OFF seluruh kartu (card)</strong>, atur <strong>susunan sidebar</strong>, ubah <strong>tulisan web per menu</strong>, serta susun <strong>tampilan Portal Publik secara vertikal &amp; horizontal</strong>.</p>
  </div>
</div>

<!-- Navigasi 5 Panel Utama Dewaman -->
<div class="mb-4">
  <div class="adm-pill-tabs">
    <a href="<?= site_url('admin/fitur-akses?section=fitur') ?>" class="adm-pill-tab <?= ($section === 'fitur') ? 'active' : '' ?>">
      <i class="fa-solid fa-toggle-on"></i>1. Aktif / Nonaktif Fitur
    </a>
    <a href="<?= site_url('admin/fitur-akses?section=cards') ?>" class="adm-pill-tab <?= ($section === 'cards') ? 'active' : '' ?>">
      <i class="fa-solid fa-table-cells-large"></i>2. Kontrol Kartu (Card) per Menu
    </a>
    <a href="<?= site_url('admin/fitur-akses?section=sidebar') ?>" class="adm-pill-tab <?= ($section === 'sidebar') ? 'active' : '' ?>">
      <i class="fa-solid fa-bars-staggered"></i>3. Susunan &amp; Nama Menu Sidebar
    </a>
    <a href="<?= site_url('admin/fitur-akses?section=teks') ?>" class="adm-pill-tab <?= ($section === 'teks') ? 'active' : '' ?>">
      <i class="fa-solid fa-pen-nib"></i>4. Ubah Tulisan Web per Menu
      <?php $tot_txt = count($key_overrides) + count($phrase_overrides); if ($tot_txt > 0): ?>
        <span class="badge badge-simas-emerald ms-1"><?= $tot_txt ?></span>
      <?php endif; ?>
    </a>
    <a href="<?= site_url('admin/fitur-akses?section=portal_layout') ?>" class="adm-pill-tab <?= ($section === 'portal_layout') ? 'active' : '' ?>">
      <i class="fa-solid fa-arrows-up-down-left-right"></i>5. Susunan Portal (Vertikal &amp; Horizontal)
    </a>
  </div>
</div>

<?php if ($section === 'fitur'): ?>
  <!-- ==================== SECTION 1: AKTIF / NONAKTIF FITUR ==================== -->
  <div class="adm-card mb-4">
    <div class="adm-card-head">
      <div class="adm-pill-tabs">
        <?php foreach ($registry as $rk => $rm):
          $active_cnt = count(array_filter($maps[$rk]));
          $total_cnt  = count($rm['items']);
        ?>
          <a href="<?= site_url('admin/fitur-akses?section=fitur&role=' . urlencode($rk)) ?>" class="adm-pill-tab <?= ($active_tab === $rk) ? 'active' : '' ?>">
            <?= e($rm['label']) ?>
            <span class="badge <?= ($active_cnt === $total_cnt) ? 'badge-simas-emerald' : 'bg-warning-subtle text-dark' ?> ms-1"><?= $active_cnt ?>/<?= $total_cnt ?></span>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="d-flex gap-2">
        <button type="button" id="btnCheckAllFitur" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-check-double text-success"></i>Aktifkan Semua</button>
        <button type="button" id="btnUncheckAllFitur" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-ban text-danger"></i>Nonaktifkan Semua</button>
      </div>
    </div>

    <?php $cur_meta = $registry[$active_tab]; $cur_map = $maps[$active_tab]; ?>
    <div class="adm-card-body">
      <p class="small text-muted mb-3"><?= e($cur_meta['desc']) ?></p>

      <form action="<?= site_url('admin/fitur-akses/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="role_slug" value="<?= e($active_tab) ?>">

        <?php
        $menu_items = array();
        $exp_items  = array();
        foreach ($cur_meta['items'] as $fkey => $fmeta) {
            if (isset($fmeta['group']) && $fmeta['group'] === 'export_import') {
                $exp_items[$fkey] = $fmeta;
            } else {
                $menu_items[$fkey] = $fmeta;
            }
        }
        ?>

        <div class="d-flex align-items-center justify-content-between mb-2">
          <div class="small fw-bold text-uppercase text-muted" style="letter-spacing:0.05em;"><i class="fa-solid fa-bars me-1 text-success"></i>Menu &amp; Modul Utama</div>
        </div>
        <div class="row g-3">
          <?php foreach ($menu_items as $fkey => $fmeta):
            $is_on = !empty($cur_map[$fkey]);
          ?>
            <div class="col-md-6 col-xl-4">
              <label class="adm-feature-card d-flex align-items-start gap-3 p-3 rounded-3 border h-100 <?= $is_on ? 'is-on' : 'is-off' ?>" style="cursor:pointer;">
                <span class="adm-stat-icon <?= $is_on ? 'emerald' : 'rose' ?>" style="width:40px;height:40px;">
                  <i class="<?= e($fmeta['icon']) ?>"></i>
                </span>
                <div class="flex-grow-1 min-w-0">
                  <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                    <span class="fw-bold small text-dark"><?= e($fmeta['label']) ?></span>
                    <div class="form-check form-switch m-0">
                      <input class="form-check-input adm-fitur-chk" type="checkbox" name="features[]" value="<?= e($fkey) ?>" <?= $is_on ? 'checked' : '' ?>>
                    </div>
                  </div>
                  <div class="text-muted" style="font-size:0.76rem;line-height:1.45;"><?= e($fmeta['desc']) ?></div>
                  <div class="mt-2">
                    <span class="badge adm-fitur-badge <?= $is_on ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                      <?= $is_on ? 'Aktif' : 'Dinonaktifkan' ?>
                    </span>
                  </div>
                </div>
              </label>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if (!empty($exp_items)): ?>
          <div class="mt-4 pt-4 border-top">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
              <div>
                <div class="small fw-bold text-uppercase text-dark" style="letter-spacing:0.05em;"><i class="fa-solid fa-file-arrow-down me-1 text-primary"></i>Fitur Unduh Data (Excel, PDF), Import Excel &amp; Export Laporan</div>
                <div class="text-muted" style="font-size:0.76rem;">Secara default fitur unduh/import/export di bawah ini disembunyikan. Aktifkan per menu bila diperlukan.</div>
              </div>
            </div>
            <div class="row g-3">
              <?php foreach ($exp_items as $fkey => $fmeta):
                $is_on = !empty($cur_map[$fkey]);
              ?>
                <div class="col-md-6 col-xl-4">
                  <label class="adm-feature-card d-flex align-items-start gap-3 p-3 rounded-3 border h-100 <?= $is_on ? 'is-on' : 'is-off' ?>" style="cursor:pointer;">
                    <span class="adm-stat-icon <?= $is_on ? 'emerald' : 'rose' ?>" style="width:40px;height:40px;">
                      <i class="<?= e($fmeta['icon']) ?>"></i>
                    </span>
                    <div class="flex-grow-1 min-w-0">
                      <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <span class="fw-bold small text-dark"><?= e($fmeta['label']) ?></span>
                        <div class="form-check form-switch m-0">
                          <input class="form-check-input adm-fitur-chk" type="checkbox" name="features[]" value="<?= e($fkey) ?>" <?= $is_on ? 'checked' : '' ?>>
                        </div>
                      </div>
                      <div class="text-muted" style="font-size:0.76rem;line-height:1.45;"><?= e($fmeta['desc']) ?></div>
                      <div class="mt-2">
                        <span class="badge adm-fitur-badge <?= $is_on ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                          <?= $is_on ? 'Aktif' : 'Disembunyikan' ?>
                        </span>
                      </div>
                    </div>
                  </label>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <div class="pt-4 mt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="small text-muted"><i class="fa-solid fa-circle-info me-1 text-primary"></i>Menu yang dinonaktifkan akan otomatis disembunyikan dari sidebar dan diblokir (403) jika diakses langsung.</div>
          <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-floppy-disk"></i>Simpan Pengaturan Fitur</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Zona Khusus Dewaman: Kosongkan Data Operasional -->
  <div class="adm-card border-danger">
    <div class="adm-card-head" style="background:#fef2f2 !important; border-bottom-color:#fecaca !important;">
      <h2 class="adm-card-title text-danger"><i class="fa-solid fa-triangle-exclamation"></i>Kosongkan Data Operasional (Mulai Bersih)</h2>
    </div>
    <div class="adm-card-body">
      <p class="small text-secondary mb-3">
        Gunakan fitur ini apabila database masih memuat data contoh/dummy dan Anda ingin mengosongkan seluruh isi data operasional.
        <strong>Master Data</strong> serta akun <strong>Dewaman, Admin Prov., dan PD DMI Kab/Kota</strong> tetap dipertahankan.
      </p>
      <form action="<?= site_url('admin/fitur-akses/reset-data') ?>" method="post" class="row g-2 align-items-end" data-confirm="PERINGATAN: Seluruh data Masjid, SDM, Kas, Kegiatan, Pengajuan, Berita, Artikel, dan akun Admin Masjid akan dihapus permanen!" data-confirm-title="Kosongkan Seluruh Data Operasional?" data-confirm-btn="Ya, Kosongkan Sekarang">
        <?= csrf_field() ?>
        <div class="col-sm-6 col-md-4">
          <label class="form-label small fw-semibold">Ketik <code>KOSONGKAN</code> untuk konfirmasi</label>
          <input type="text" name="konfirmasi" class="form-control form-control-sm font-monospace" placeholder="KOSONGKAN" required>
        </div>
        <div class="col-sm-6 col-md-4">
          <button type="submit" class="btn btn-danger btn-sm px-3 py-2"><i class="fa-solid fa-broom me-1"></i>Kosongkan Data Operasional</button>
        </div>
      </form>
    </div>
  </div>

<?php elseif ($section === 'cards'): ?>
  <!-- ==================== SECTION 2: KONTROL ON/OFF KARTU (CARD) PER MENU DI SEMUA ROLE ==================== -->
  <div class="adm-card mb-4">
    <div class="adm-card-head">
      <div class="adm-pill-tabs">
        <?php foreach ($card_registry as $crk => $crm):
          $c_on  = count(array_filter($card_maps[$crk]));
          $c_tot = count($card_maps[$crk]);
        ?>
          <a href="<?= site_url('admin/fitur-akses?section=cards&crole=' . urlencode($crk)) ?>" class="adm-pill-tab <?= ($card_role === $crk) ? 'active' : '' ?>">
            <?= e($crm['label']) ?>
            <span class="badge <?= ($c_on === $c_tot) ? 'badge-simas-emerald' : 'bg-warning-subtle text-dark' ?> ms-1"><?= $c_on ?>/<?= $c_tot ?></span>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button type="button" id="btnCheckAllCards" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-check-double text-success"></i>Aktifkan Semua</button>
        <button type="button" id="btnUncheckAllCards" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-ban text-danger"></i>Sembunyikan Semua</button>
        <form action="<?= site_url('admin/fitur-akses/kartu-reset') ?>" method="post" class="d-inline" data-confirm="Kembalikan seluruh kartu pada peran ini agar tampil semua (default)?">
          <?= csrf_field() ?>
          <input type="hidden" name="role_slug" value="<?= e($card_role) ?>">
          <button type="submit" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-rotate-left text-danger"></i>Reset Default</button>
        </form>
      </div>
    </div>

    <?php $cur_cmeta = $card_registry[$card_role]; $cur_cmap = $card_maps[$card_role]; ?>
    <div class="adm-card-body">
      <p class="small text-muted mb-3"><?= e($cur_cmeta['desc']) ?></p>

      <div class="row g-2 mb-4 adm-filter-bar">
        <div class="col-md-4">
          <label class="form-label small fw-semibold mb-1">Filter per Menu</label>
          <select id="selMenuCard" class="form-select form-select-sm">
            <option value="">-- Semua Menu (<?= count($cur_cmeta['menus']) ?> Menu) --</option>
            <?php foreach ($cur_cmeta['menus'] as $mname => $mcards): ?>
              <option value="<?= e($mname) ?>"><?= e($mname) ?> (<?= count($mcards) ?> kartu)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-8">
          <label class="form-label small fw-semibold mb-1">Cari Kartu (Card)</label>
          <input type="search" id="inpCariCard" class="form-control form-control-sm" placeholder="Ketik nama menu atau judul kartu (mis. Statistik, Jumbotron, Grafik, Kas, Jadwal Sholat)...">
        </div>
      </div>

      <form action="<?= site_url('admin/fitur-akses/kartu-simpan') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="role_slug" value="<?= e($card_role) ?>">

        <?php foreach ($cur_cmeta['menus'] as $menu_name => $mcards):
          $m_on = 0;
          foreach ($mcards as $ck => $_) { if (!empty($cur_cmap[$ck])) $m_on++; }
        ?>
          <div class="mb-4 pb-3 border-bottom adm-card-menu-group" data-menu-name="<?= e($menu_name) ?>">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <div class="d-flex align-items-center gap-2">
                <span class="small fw-bold text-uppercase text-success" style="letter-spacing:0.05em;">
                  <i class="fa-solid fa-layer-group me-1"></i><?= e($menu_name) ?>
                </span>
                <span class="badge bg-light text-dark border adm-card-grp-cnt"><?= $m_on ?>/<?= count($mcards) ?> Tampil</span>
              </div>
              <div class="d-flex gap-1">
                <button type="button" class="btn btn-adm-ghost btn-sm py-0 px-2 btn-grp-cards-on" style="font-size:0.74rem;"><i class="fa-solid fa-eye text-success me-1"></i>Tampilkan Menu Ini</button>
                <button type="button" class="btn btn-adm-ghost btn-sm py-0 px-2 btn-grp-cards-off" style="font-size:0.74rem;"><i class="fa-solid fa-eye-slash text-danger me-1"></i>Sembunyikan Menu Ini</button>
              </div>
            </div>

            <div class="row g-3">
              <?php foreach ($mcards as $ckey => $cmeta):
                $is_on = !empty($cur_cmap[$ckey]);
              ?>
                <div class="col-md-6 col-xl-4 adm-card-toggle-col" data-card-search="<?= e(strtolower($menu_name . ' ' . $cmeta['label'] . ' ' . $cmeta['desc'] . ' ' . $ckey)) ?>">
                  <label class="adm-feature-card d-flex align-items-start gap-3 p-3 rounded-3 border h-100 <?= $is_on ? 'is-on' : 'is-off' ?>" style="cursor:pointer;">
                    <span class="adm-stat-icon <?= $is_on ? 'emerald' : 'rose' ?>" style="width:38px;height:38px;">
                      <i class="<?= e($cmeta['icon']) ?>"></i>
                    </span>
                    <div class="flex-grow-1 min-w-0">
                      <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <span class="fw-bold small text-dark"><?= e($cmeta['label']) ?></span>
                        <div class="form-check form-switch m-0">
                          <input class="form-check-input adm-card-chk" type="checkbox" name="cards[]" value="<?= e($ckey) ?>" <?= $is_on ? 'checked' : '' ?>>
                        </div>
                      </div>
                      <div class="text-muted" style="font-size:0.75rem;line-height:1.4;"><?= e($cmeta['desc']) ?></div>
                      <div class="mt-2">
                        <span class="badge adm-fitur-badge <?= $is_on ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                          <?= $is_on ? 'Tampil' : 'Disembunyikan' ?>
                        </span>
                      </div>
                    </div>
                  </label>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>

        <div class="pt-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="small text-muted">
            <i class="fa-solid fa-circle-info me-1 text-primary"></i>
            Kartu yang dimatikan langsung disembunyikan pada peran terkait, dan tata letak kolom lainnya otomatis menyesuaikan secara rapi.
          </div>
          <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-floppy-disk"></i>Simpan Pengaturan Kartu</button>
        </div>
      </form>
    </div>
  </div>

<?php elseif ($section === 'sidebar'): ?>
  <!-- ==================== SECTION 2: ATUR SUSUNAN & UBAH NAMA MENU SIDEBAR ==================== -->
  <div class="adm-card">
    <div class="adm-card-head">
      <div class="adm-pill-tabs">
        <?php foreach ($sidebar_registry as $srk => $srm): ?>
          <a href="<?= site_url('admin/fitur-akses?section=sidebar&srole=' . urlencode($srk)) ?>" class="adm-pill-tab <?= ($sidebar_role === $srk) ? 'active' : '' ?>">
            <?= e($srm['label']) ?>
          </a>
        <?php endforeach; ?>
      </div>
      <form action="<?= site_url('admin/fitur-akses/sidebar-reset') ?>" method="post" class="d-inline" data-confirm="Kembalikan urutan dan nama menu sidebar peran ini ke pengaturan bawaan?">
        <?= csrf_field() ?>
        <input type="hidden" name="role_slug" value="<?= e($sidebar_role) ?>">
        <button type="submit" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-rotate-left text-danger"></i>Reset ke Bawaan</button>
      </form>
    </div>

    <div class="adm-card-body">
      <div class="alert alert-info small mb-3">
        <i class="fa-solid fa-arrows-up-down me-1"></i>
        <strong>Cara Mengatur:</strong> Seret baris menggunakan ikon pegangan (<i class="fa-solid fa-grip-vertical"></i>) atau klik tombol panah <strong>Naik / Turun</strong> untuk mengubah susunan menu sidebar, serta ketik <strong>Nama Menu Kustom</strong> jika ingin mengganti judul menu pada peran <strong><?= e($sidebar_registry[$sidebar_role]['label']) ?></strong>.
      </div>

      <form action="<?= site_url('admin/fitur-akses/sidebar-simpan') ?>" method="post" id="formSidebarOrder">
        <?= csrf_field() ?>
        <input type="hidden" name="role_slug" value="<?= e($sidebar_role) ?>">

        <div id="sidebarSortList" class="d-grid gap-2">
          <?php foreach ($sidebar_items_edit as $idx => $si): ?>
            <div class="adm-sort-row p-2 px-3 rounded-3 border bg-white d-flex flex-wrap align-items-center gap-2" draggable="true">
              <input type="hidden" name="menu_order[]" value="<?= e($si['key']) ?>">
              <span class="adm-drag-handle text-muted px-1" style="cursor:grab;" title="Seret untuk mengurutkan"><i class="fa-solid fa-grip-vertical"></i></span>
              <span class="badge bg-light text-dark border adm-sort-num" style="min-width:28px;"><?= $idx + 1 ?></span>
              <span class="adm-stat-icon teal flex-shrink-0" style="width:34px;height:34px;font-size:0.85rem;">
                <i class="<?= e($si['icon']) ?>"></i>
              </span>
              <div class="flex-grow-1 min-w-0" style="min-width:210px;">
                <input type="text" name="menu_label[<?= e($si['key']) ?>]" class="form-control form-control-sm fw-semibold" value="<?= e($si['label']) ?>" placeholder="<?= e($si['default_label']) ?>" maxlength="120">
              </div>
              <div class="small text-muted d-none d-lg-block" style="min-width:190px;">
                <div>Bawaan: <strong class="text-secondary"><?= e($si['default_label']) ?></strong></div>
                <div style="font-size:0.72rem;">Kelompok: <?= e($si['group']) ?></div>
              </div>
              <div class="btn-group btn-group-sm flex-shrink-0">
                <button type="button" class="btn btn-adm-ghost btn-move-up" title="Pindah ke Atas"><i class="fa-solid fa-arrow-up"></i></button>
                <button type="button" class="btn btn-adm-ghost btn-move-down" title="Pindah ke Bawah"><i class="fa-solid fa-arrow-down"></i></button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="pt-4 mt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="small text-muted">Perubahan langsung diterapkan ke sidebar Desktop &amp; Mobile begitu disimpan.</div>
          <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-floppy-disk"></i>Simpan Susunan &amp; Nama Sidebar</button>
        </div>
      </form>
    </div>
  </div>

<?php elseif ($section === 'portal_layout'): ?>
  <!-- ==================== SECTION 5: SUSUNAN TAMPILAN PORTAL PUBLIK (VERTIKAL & HORIZONTAL) ==================== -->
  <?php
    $pl_navbar   = isset($portal_layout['navbar']) ? $portal_layout['navbar'] : array_keys($portal_navbar_defs);
    $pl_sections = isset($portal_layout['sections']) ? $portal_layout['sections'] : array();
  ?>
  <div class="adm-card mb-4">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title"><i class="fa-solid fa-arrows-up-down-left-right text-success"></i>Atur Susunan Tampilan Portal Publik (Vertikal &amp; Horizontal)</h2>
        <div class="small text-muted mt-1">Seret atau gunakan tombol panah <strong>&uarr; &darr;</strong> (Vertikal) dan <strong>&larr; &rarr;</strong> (Horizontal) untuk menyusun menu navbar, urutan blok Beranda, arah kolom kiri-kanan, jumlah kolom, serta urutan kartu di dalam seksi.</div>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url() ?>" target="_blank" class="btn btn-adm-ghost btn-sm">
          <i class="fa-solid fa-globe text-primary"></i>Pratinjau Portal Publik
        </a>
        <form action="<?= site_url('admin/fitur-akses/portal-layout-reset') ?>" method="post" class="d-inline" data-confirm="Kembalikan seluruh susunan vertikal &amp; horizontal Portal Publik ke pengaturan bawaan?">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-rotate-left text-danger"></i>Reset ke Bawaan</button>
        </form>
      </div>
    </div>

    <div class="adm-card-body">
      <form action="<?= site_url('admin/fitur-akses/portal-layout-simpan') ?>" method="post" id="formPortalLayout">
        <?= csrf_field() ?>

        <!-- A. SUSUNAN HORIZONTAL MENU NAVBAR ATAS PORTAL -->
        <div class="p-3 rounded-4 border mb-4" style="background:linear-gradient(135deg,#f3faf8 0%,#ffffff 100%); border-color:#cbe7e0 !important;">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <div>
              <div class="fw-bold text-dark small"><i class="fa-solid fa-arrows-left-right text-success me-1"></i>A. Susunan Horizontal Menu Navigasi Atas (Navbar Portal)</div>
              <div class="text-muted" style="font-size:0.75rem;">Seret kartu ke kiri/kanan atau klik tombol <strong>&larr;</strong> / <strong>&rarr;</strong> untuk mengubah urutan horizontal menu di bagian atas portal.</div>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle">Horizontal (Kiri &rarr; Kanan)</span>
          </div>

          <div id="portalNavSortList" class="d-flex flex-wrap gap-2 pt-1">
            <?php foreach ($pl_navbar as $nidx => $nkey):
              if (!isset($portal_navbar_defs[$nkey])) continue;
              $nmeta = $portal_navbar_defs[$nkey];
            ?>
              <div class="adm-hsort-chip d-inline-flex align-items-center gap-2 px-2 py-2 rounded-3 border bg-white shadow-sm" draggable="true" style="cursor:grab;">
                <input type="hidden" name="navbar_order[]" value="<?= e($nkey) ?>">
                <span class="badge bg-light text-dark border adm-hsort-num" style="min-width:24px;"><?= $nidx + 1 ?></span>
                <i class="<?= e($nmeta['icon']) ?> text-success small"></i>
                <span class="fw-semibold small text-dark text-nowrap"><?= e($nmeta['label']) ?></span>
                <div class="btn-group btn-group-sm ms-1">
                  <button type="button" class="btn btn-adm-ghost py-0 px-1 btn-hmove-left" title="Geser ke Kiri"><i class="fa-solid fa-arrow-left" style="font-size:0.7rem;"></i></button>
                  <button type="button" class="btn btn-adm-ghost py-0 px-1 btn-hmove-right" title="Geser ke Kanan"><i class="fa-solid fa-arrow-right" style="font-size:0.7rem;"></i></button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- B. SUSUNAN VERTIKAL & HORIZONTAL SEKSI BERANDA -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <div class="fw-bold text-dark small"><i class="fa-solid fa-arrows-up-down text-primary me-1"></i>B. Susunan Vertikal (Atas &harr; Bawah) &amp; Tata Letak Horizontal Seksi Beranda</div>
            <div class="text-muted" style="font-size:0.75rem;">Seret baris ke atas/bawah untuk memindah posisi seksi Beranda. Pada seksi multi-kolom / multi-kartu, Anda juga dapat menukar posisi Kiri&ndash;Kanan, memilih jumlah kolom, atau menggeser urutan kartu secara horizontal.</div>
          </div>
          <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= count($pl_sections) ?> Seksi Beranda</span>
        </div>

        <div id="portalSecSortList" class="d-grid gap-2">
          <?php foreach ($pl_sections as $sidx => $sec):
            $skey = $sec['key'];
            if (!isset($portal_beranda_defs[$skey])) continue;
            $sdef  = $portal_beranda_defs[$skey];
            $ltype = $sdef['layout_type'];
            $cur_l = $sec['layout'];
            $cur_c = $sec['cols'];
            $cur_items = !empty($sec['items']) ? $sec['items'] : (isset($sdef['default_items']) ? $sdef['default_items'] : array());
          ?>
            <div class="adm-vsort-row p-3 rounded-3 border bg-white" draggable="true">
              <input type="hidden" name="section_order[]" value="<?= e($skey) ?>">

              <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2 min-w-0 flex-grow-1">
                  <span class="adm-drag-handle text-muted px-1" style="cursor:grab;" title="Seret naik / turun"><i class="fa-solid fa-grip-vertical"></i></span>
                  <span class="badge bg-dark text-warning adm-vsort-num" style="min-width:28px;"><?= $sidx + 1 ?></span>
                  <span class="adm-stat-icon <?= ($sdef['group'] === 'Hero Atas') ? 'gold' : 'emerald' ?> flex-shrink-0" style="width:36px;height:36px;font-size:0.9rem;">
                    <i class="<?= e($sdef['icon']) ?>"></i>
                  </span>
                  <div class="min-w-0">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                      <span class="fw-bold small text-dark"><?= e($sdef['label']) ?></span>
                      <span class="badge bg-light text-secondary border" style="font-size:0.67rem;"><?= e($sdef['group']) ?></span>
                    </div>
                    <div class="text-muted" style="font-size:0.74rem;"><?= e($sdef['desc']) ?></div>
                  </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                  <?php if ($ltype === 'split' && !empty($sdef['split_labels'])): ?>
                    <div class="d-flex align-items-center gap-1">
                      <span class="text-muted" style="font-size:0.72rem;" title="Tata letak horizontal/vertikal"><i class="fa-solid fa-table-columns"></i></span>
                      <select name="section_layout[<?= e($skey) ?>]" class="form-select form-select-sm" style="max-width:300px; font-size:0.77rem;">
                        <?php foreach ($sdef['split_labels'] as $lk => $llbl): ?>
                          <option value="<?= e($lk) ?>" <?= ($cur_l === $lk) ? 'selected' : '' ?>><?= e($llbl) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  <?php elseif ($ltype === 'cards_2'): ?>
                    <select name="section_cols[<?= e($skey) ?>]" class="form-select form-select-sm" style="width:auto; font-size:0.77rem;">
                      <option value="2" <?= ($cur_c === '2') ? 'selected' : '' ?>>Horizontal (2 Kolom Sejajar)</option>
                      <option value="1" <?= ($cur_c === '1') ? 'selected' : '' ?>>Vertikal (1 Kolom Bertumpuk)</option>
                    </select>
                  <?php elseif ($ltype === 'cards_4'): ?>
                    <select name="section_cols[<?= e($skey) ?>]" class="form-select form-select-sm" style="width:auto; font-size:0.77rem;">
                      <option value="4" <?= ($cur_c === '4') ? 'selected' : '' ?>>Horizontal (4 Kolom Sejajar)</option>
                      <option value="2" <?= ($cur_c === '2') ? 'selected' : '' ?>>Grid (2 Kolom &times; 2 Baris)</option>
                      <option value="1" <?= ($cur_c === '1') ? 'selected' : '' ?>>Vertikal (1 Kolom Penuh)</option>
                    </select>
                  <?php elseif ($ltype === 'grid_4'): ?>
                    <select name="section_cols[<?= e($skey) ?>]" class="form-select form-select-sm" style="width:auto; font-size:0.77rem;">
                      <option value="4" <?= ($cur_c === '4') ? 'selected' : '' ?>>Horizontal (4 Kolom)</option>
                      <option value="3" <?= ($cur_c === '3') ? 'selected' : '' ?>>Horizontal (3 Kolom)</option>
                      <option value="2" <?= ($cur_c === '2') ? 'selected' : '' ?>>Grid (2 Kolom)</option>
                      <option value="1" <?= ($cur_c === '1') ? 'selected' : '' ?>>Vertikal (1 Kolom)</option>
                    </select>
                  <?php elseif ($ltype === 'grid_3'): ?>
                    <select name="section_cols[<?= e($skey) ?>]" class="form-select form-select-sm" style="width:auto; font-size:0.77rem;">
                      <option value="3" <?= ($cur_c === '3') ? 'selected' : '' ?>>Horizontal (3 Kolom)</option>
                      <option value="2" <?= ($cur_c === '2') ? 'selected' : '' ?>>Grid (2 Kolom)</option>
                      <option value="1" <?= ($cur_c === '1') ? 'selected' : '' ?>>Vertikal (1 Kolom)</option>
                    </select>
                  <?php endif; ?>

                  <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-adm-ghost btn-vmove-up" title="Pindah Seksi ke Atas"><i class="fa-solid fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-adm-ghost btn-vmove-down" title="Pindah Seksi ke Bawah"><i class="fa-solid fa-arrow-down"></i></button>
                  </div>
                </div>
              </div>

              <?php if (!empty($cur_items) && !empty($sdef['item_labels'])): ?>
                <div class="mt-2 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                  <span class="text-muted fw-semibold" style="font-size:0.72rem;"><i class="fa-solid fa-arrows-left-right text-success me-1"></i>Urutan Horizontal Kartu:</span>
                  <div class="adm-inner-hsort d-flex flex-wrap gap-2">
                    <?php foreach ($cur_items as $iidx => $ikey):
                      if (!isset($sdef['item_labels'][$ikey])) continue;
                    ?>
                      <div class="adm-hsort-chip d-inline-flex align-items-center gap-1 px-2 py-1 rounded-3 border bg-light" draggable="true" style="cursor:grab; font-size:0.75rem;">
                        <input type="hidden" name="section_items[<?= e($skey) ?>][]" value="<?= e($ikey) ?>">
                        <span class="badge bg-white text-dark border adm-hsort-num" style="min-width:20px; font-size:0.68rem;"><?= $iidx + 1 ?></span>
                        <span class="fw-semibold text-dark text-nowrap"><?= e($sdef['item_labels'][$ikey]) ?></span>
                        <button type="button" class="btn btn-adm-ghost py-0 px-1 btn-hmove-left" title="Geser Kiri"><i class="fa-solid fa-chevron-left" style="font-size:0.65rem;"></i></button>
                        <button type="button" class="btn btn-adm-ghost py-0 px-1 btn-hmove-right" title="Geser Kanan"><i class="fa-solid fa-chevron-right" style="font-size:0.65rem;"></i></button>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="pt-4 mt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="small text-muted">
            <i class="fa-solid fa-circle-info text-primary me-1"></i>
            Perubahan urutan vertikal, susunan kolom horizontal, dan urutan menu navbar langsung tampil di Portal Publik setelah disimpan.
          </div>
          <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-floppy-disk"></i>Simpan Susunan Portal</button>
        </div>
      </form>
    </div>
  </div>

<?php else: ?>
  <!-- ==================== SECTION 3: UBAH KALIMAT / TEKS DI BERBAGAI MENU & TOMBOL ==================== -->
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="adm-card h-100">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-pen-to-square text-success"></i>Edit Isian Tulisan Web per Menu</h2>
          <form action="<?= site_url('admin/fitur-akses/teks-reset') ?>" method="post" class="d-inline" data-confirm="Kembalikan seluruh kalimat/teks kustom ke bawaan awal?">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-rotate-left text-danger"></i>Reset Semua Teks</button>
          </form>
        </div>
        <div class="adm-card-body">
          <div class="row g-2 mb-3 adm-filter-bar">
            <div class="col-md-5">
              <label class="form-label small fw-semibold mb-1">Pilih Menu</label>
              <select id="selMenuTeks" class="form-select form-select-sm">
                <option value="">-- Semua Menu (<?= count($ui_text_registry) ?> Menu) --</option>
                <?php foreach ($ui_text_registry as $group_name => $slots): ?>
                  <option value="<?= e($group_name) ?>"><?= e($group_name) ?> (<?= count($slots) ?> teks)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-7">
              <label class="form-label small fw-semibold mb-1">Cari Kalimat / Label</label>
              <input type="search" id="inpCariTeksSlot" class="form-control form-control-sm" placeholder="Ketik kata kunci (mis. Profil sekretariat, Struktur Organisasi, tombol...)">
            </div>
          </div>
          <form action="<?= site_url('admin/fitur-akses/teks-simpan') ?>" method="post">
            <?= csrf_field() ?>
            <?php foreach ($ui_text_registry as $group_name => $slots): ?>
              <div class="mb-4 adm-teks-group" data-menu-group="<?= e($group_name) ?>">
                <div class="small fw-bold text-uppercase text-success mb-2 pb-1 border-bottom d-flex justify-content-between align-items-center" style="letter-spacing:0.05em;">
                  <span><i class="fa-solid fa-folder-open me-1"></i><?= e($group_name) ?></span>
                  <span class="badge bg-light text-muted border fw-normal"><?= count($slots) ?> isian</span>
                </div>
                <div class="d-grid gap-3">
                  <?php foreach ($slots as $tk => $meta):
                    $cur_val = isset($key_overrides[$tk]) ? $key_overrides[$tk] : $meta['default'];
                    $is_changed = isset($key_overrides[$tk]) && $key_overrides[$tk] !== $meta['default'];
                  ?>
                    <div class="adm-teks-slot p-2 px-3 rounded-3 border <?= $is_changed ? 'border-success bg-success-subtle' : 'bg-light' ?>">
                      <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <label class="form-label small fw-bold mb-0 text-dark"><?= e($meta['label']) ?></label>
                        <?php if ($is_changed): ?><span class="badge bg-success text-white" style="font-size:0.65rem;">Diubah</span><?php endif; ?>
                      </div>
                      <?php if (mb_strlen($meta['default']) > 75): ?>
                        <textarea name="ui_texts[<?= e($tk) ?>]" rows="2" class="form-control form-control-sm bg-white"><?= e($cur_val) ?></textarea>
                      <?php else: ?>
                        <input type="text" name="ui_texts[<?= e($tk) ?>]" class="form-control form-control-sm bg-white" value="<?= e($cur_val) ?>">
                      <?php endif; ?>
                      <div class="text-muted mt-1" style="font-size:0.71rem;">Bawaan: <?= e($meta['default']) ?></div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endforeach; ?>

            <div class="pt-3 border-top d-flex justify-content-end">
              <button type="submit" class="btn btn-adm-primary px-4"><i class="fa-solid fa-floppy-disk"></i>Simpan Perubahan Teks</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="adm-card sticky-lg-top" id="secFrasa" style="top:84px;">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-wand-magic-sparkles text-primary"></i>Ganti Kalimat / Tombol Bebas (Global)</h2>
        </div>
        <div class="adm-card-body">
          <p class="small text-muted mb-3">
            Ingin mengubah kalimat, label, atau teks tombol <strong>apa saja</strong> yang tidak ada di daftar sebelah kiri?
            Cukup salin teks aslinya lalu ketik teks penggantinya di bawah — berlaku otomatis tanpa menyentuh kode!
          </p>
          <form action="<?= site_url('admin/fitur-akses/teks-frasa-tambah') ?>" method="post" class="d-grid gap-2 mb-4 pb-3 border-bottom small">
            <?= csrf_field() ?>
            <div>
              <label class="form-label fw-semibold mb-1">Area Penerapan</label>
              <select name="scope_area" class="form-select form-select-sm">
                <option value="all">Semua Halaman (Admin &amp; Publik)</option>
                <option value="admin">Hanya Panel Admin</option>
                <option value="public">Hanya Portal Publik</option>
              </select>
            </div>
            <div>
              <label class="form-label fw-semibold mb-1">Teks / Kalimat Asli <span class="text-danger">*</span></label>
              <input type="text" name="original_text" class="form-control form-control-sm" placeholder="Contoh: Buat Pengajuan Baru" required>
            </div>
            <div>
              <label class="form-label fw-semibold mb-1">Teks / Kalimat Pengganti <span class="text-danger">*</span></label>
              <input type="text" name="custom_text" class="form-control form-control-sm" placeholder="Contoh: Ajukan Permohonan" required>
            </div>
            <button type="submit" class="btn btn-adm-primary btn-sm mt-1"><i class="fa-solid fa-plus"></i>Tambahkan Penggantian Teks</button>
          </form>

          <div class="small fw-bold text-dark mb-2">Daftar Aturan Penggantian Aktif (<?= count($phrase_overrides) ?>)</div>
          <?php if (empty($phrase_overrides)): ?>
            <div class="text-muted small py-3 text-center bg-light rounded-3 border">Belum ada aturan penggantian teks bebas.</div>
          <?php else: ?>
            <div class="d-grid gap-2">
              <?php foreach ($phrase_overrides as $po): ?>
                <div class="p-2 px-3 rounded-3 border bg-light small d-flex justify-content-between align-items-start gap-2">
                  <div class="min-w-0 flex-grow-1">
                    <span class="badge badge-simas-slate mb-1"><?= ($po->scope_area === 'admin') ? 'Admin' : (($po->scope_area === 'public') ? 'Publik' : 'Semua') ?></span>
                    <div class="text-muted text-decoration-line-through text-break" style="font-size:0.75rem;"><?= e($po->original_text) ?></div>
                    <div class="fw-bold text-success text-break">&rarr; <?= e($po->custom_text) ?></div>
                  </div>
                  <form action="<?= site_url('admin/fitur-akses/teks-frasa-hapus/' . (int)$po->id) ?>" method="post" class="d-inline flex-shrink-0" data-confirm="Hapus aturan penggantian teks ini?">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php
$page_script = '<script>
$(function() {
  // Section 1: Toggle feature switches
  function syncCard($chk, onLabel, offLabel) {
    var on = $chk.is(":checked");
    var $card = $chk.closest(".adm-feature-card");
    $card.toggleClass("is-on", on).toggleClass("is-off", !on);
    $card.find(".adm-stat-icon").toggleClass("emerald", on).toggleClass("rose", !on);
    $card.find(".adm-fitur-badge")
      .toggleClass("bg-success-subtle text-success", on)
      .toggleClass("bg-danger-subtle text-danger", !on)
      .text(on ? (onLabel || "Aktif") : (offLabel || "Dinonaktifkan"));
  }
  $(".adm-fitur-chk").on("change", function() { syncCard($(this), "Aktif", "Dinonaktifkan"); });
  $("#btnCheckAllFitur").on("click", function() { $(".adm-fitur-chk").prop("checked", true).each(function(){ syncCard($(this), "Aktif", "Dinonaktifkan"); }); });
  $("#btnUncheckAllFitur").on("click", function() { $(".adm-fitur-chk").prop("checked", false).each(function(){ syncCard($(this), "Aktif", "Dinonaktifkan"); }); });

  // Section 2: Toggle card visibility switches per menu
  function syncCardGroupCount($grp) {
    var tot = $grp.find(".adm-card-chk").length;
    var on  = $grp.find(".adm-card-chk:checked").length;
    $grp.find(".adm-card-grp-cnt").text(on + "/" + tot + " Tampil");
  }
  $(".adm-card-chk").on("change", function() {
    syncCard($(this), "Tampil", "Disembunyikan");
    syncCardGroupCount($(this).closest(".adm-card-menu-group"));
  });
  $("#btnCheckAllCards").on("click", function() {
    $(".adm-card-chk").prop("checked", true).each(function(){ syncCard($(this), "Tampil", "Disembunyikan"); });
    $(".adm-card-menu-group").each(function(){ syncCardGroupCount($(this)); });
  });
  $("#btnUncheckAllCards").on("click", function() {
    $(".adm-card-chk").prop("checked", false).each(function(){ syncCard($(this), "Tampil", "Disembunyikan"); });
    $(".adm-card-menu-group").each(function(){ syncCardGroupCount($(this)); });
  });
  $(document).on("click", ".btn-grp-cards-on", function() {
    var $g = $(this).closest(".adm-card-menu-group");
    $g.find(".adm-card-chk").prop("checked", true).each(function(){ syncCard($(this), "Tampil", "Disembunyikan"); });
    syncCardGroupCount($g);
  });
  $(document).on("click", ".btn-grp-cards-off", function() {
    var $g = $(this).closest(".adm-card-menu-group");
    $g.find(".adm-card-chk").prop("checked", false).each(function(){ syncCard($(this), "Tampil", "Disembunyikan"); });
    syncCardGroupCount($g);
  });
  function filterCardControls() {
    var q = ($("#inpCariCard").val() || "").toLowerCase().trim();
    var m = ($("#selMenuCard").val() || "");
    $(".adm-card-menu-group").each(function() {
      var $g = $(this);
      var gName = String($g.data("menu-name") || "");
      if (m !== "" && gName !== m) { $g.addClass("d-none"); return; }
      var vis = 0;
      $g.find(".adm-card-toggle-col").each(function() {
        var hay = String($(this).data("card-search") || "");
        var ok = (q === "" || hay.indexOf(q) !== -1);
        $(this).toggleClass("d-none", !ok);
        if (ok) vis++;
      });
      $g.toggleClass("d-none", vis === 0);
    });
  }
  $("#inpCariCard").on("input", filterCardControls);
  $("#selMenuCard").on("change", filterCardControls);

  // Section 2: Reorder sidebar menu items (Up/Down buttons + Drag & Drop)
  function renumberSidebarRows() {
    $("#sidebarSortList .adm-sort-row").each(function(i) {
      $(this).find(".adm-sort-num").text(i + 1);
    });
  }
  $(document).on("click", ".btn-move-up", function() {
    var $row = $(this).closest(".adm-sort-row");
    var $prev = $row.prev(".adm-sort-row");
    if ($prev.length) { $row.insertBefore($prev); renumberSidebarRows(); }
  });
  $(document).on("click", ".btn-move-down", function() {
    var $row = $(this).closest(".adm-sort-row");
    var $next = $row.next(".adm-sort-row");
    if ($next.length) { $row.insertAfter($next); renumberSidebarRows(); }
  });

  var dragEl = null;
  var listEl = document.getElementById("sidebarSortList");
  if (listEl) {
    listEl.addEventListener("dragstart", function(e) {
      var row = e.target.closest(".adm-sort-row");
      if (!row) return;
      dragEl = row;
      row.style.opacity = "0.45";
      e.dataTransfer.effectAllowed = "move";
    });
    listEl.addEventListener("dragend", function() {
      if (dragEl) dragEl.style.opacity = "";
      dragEl = null;
      renumberSidebarRows();
    });
    listEl.addEventListener("dragover", function(e) {
      e.preventDefault();
      var target = e.target.closest(".adm-sort-row");
      if (!dragEl || !target || target === dragEl) return;
      var rect = target.getBoundingClientRect();
      if (e.clientY < rect.top + rect.height / 2) {
        listEl.insertBefore(dragEl, target);
      } else {
        listEl.insertBefore(dragEl, target.nextSibling);
      }
    });
  }

  // Section 3: Live filter UI text slots (per menu + keyword)
  function filterTeksSlots() {
    var q = ($("#inpCariTeksSlot").val() || "").toLowerCase().trim();
    var m = ($("#selMenuTeks").val() || "");
    $(".adm-teks-group").each(function() {
      var $g = $(this);
      var gName = String($g.data("menu-group") || "");
      var menuMatch = (m === "" || gName === m);
      if (!menuMatch) {
        $g.addClass("d-none");
        return;
      }
      var vis = 0;
      $g.find(".adm-teks-slot").each(function() {
        var txt = ($(this).text() + " " + $(this).find("input,textarea").val()).toLowerCase();
        var ok = (q === "" || txt.indexOf(q) !== -1);
        $(this).toggleClass("d-none", !ok);
        if (ok) vis++;
      });
      $g.toggleClass("d-none", vis === 0);
    });
  }
  $("#inpCariTeksSlot").on("input", filterTeksSlots);
  $("#selMenuTeks").on("change", filterTeksSlots);

  // Section 5: Susunan Portal Publik (Vertikal & Horizontal Drag-Drop + Tombol Panah)
  function renumberVRows() {
    $("#portalSecSortList > .adm-vsort-row").each(function(i) {
      $(this).find(".adm-vsort-num").text(i + 1);
    });
  }
  function renumberHChips($container) {
    $container.children(".adm-hsort-chip").each(function(i) {
      $(this).find(".adm-hsort-num").text(i + 1);
    });
  }
  $(document).on("click", ".btn-vmove-up", function() {
    var $row = $(this).closest(".adm-vsort-row");
    var $prev = $row.prev(".adm-vsort-row");
    if ($prev.length) { $row.insertBefore($prev); renumberVRows(); }
  });
  $(document).on("click", ".btn-vmove-down", function() {
    var $row = $(this).closest(".adm-vsort-row");
    var $next = $row.next(".adm-vsort-row");
    if ($next.length) { $row.insertAfter($next); renumberVRows(); }
  });
  $(document).on("click", ".btn-hmove-left", function() {
    var $chip = $(this).closest(".adm-hsort-chip");
    var $prev = $chip.prev(".adm-hsort-chip");
    if ($prev.length) { $chip.insertBefore($prev); renumberHChips($chip.parent()); }
  });
  $(document).on("click", ".btn-hmove-right", function() {
    var $chip = $(this).closest(".adm-hsort-chip");
    var $next = $chip.next(".adm-hsort-chip");
    if ($next.length) { $chip.insertAfter($next); renumberHChips($chip.parent()); }
  });

  // Vertical Drag & Drop untuk Seksi Beranda
  var vDragEl = null;
  var vListEl = document.getElementById("portalSecSortList");
  if (vListEl) {
    vListEl.addEventListener("dragstart", function(e) {
      if (e.target.closest(".adm-hsort-chip")) return;
      var row = e.target.closest(".adm-vsort-row");
      if (!row) return;
      vDragEl = row;
      row.style.opacity = "0.45";
      e.dataTransfer.effectAllowed = "move";
    });
    vListEl.addEventListener("dragend", function() {
      if (vDragEl) vDragEl.style.opacity = "";
      vDragEl = null;
      renumberVRows();
    });
    vListEl.addEventListener("dragover", function(e) {
      if (!vDragEl) return;
      e.preventDefault();
      var target = e.target.closest(".adm-vsort-row");
      if (!target || target === vDragEl) return;
      var rect = target.getBoundingClientRect();
      if (e.clientY < rect.top + rect.height / 2) {
        vListEl.insertBefore(vDragEl, target);
      } else {
        vListEl.insertBefore(vDragEl, target.nextSibling);
      }
    });
  }

  // Horizontal Drag & Drop untuk Navbar & Kartu Multi-Kolom
  function bindHorizontalSort(container) {
    if (!container) return;
    var hDrag = null;
    container.addEventListener("dragstart", function(e) {
      var chip = e.target.closest(".adm-hsort-chip");
      if (!chip || chip.parentElement !== container) return;
      e.stopPropagation();
      hDrag = chip;
      chip.style.opacity = "0.45";
      e.dataTransfer.effectAllowed = "move";
    });
    container.addEventListener("dragend", function(e) {
      if (!hDrag) return;
      e.stopPropagation();
      hDrag.style.opacity = "";
      hDrag = null;
      renumberHChips($(container));
    });
    container.addEventListener("dragover", function(e) {
      if (!hDrag) return;
      e.preventDefault();
      e.stopPropagation();
      var target = e.target.closest(".adm-hsort-chip");
      if (!target || target === hDrag || target.parentElement !== container) return;
      var rect = target.getBoundingClientRect();
      if (e.clientX < rect.left + rect.width / 2) {
        container.insertBefore(hDrag, target);
      } else {
        container.insertBefore(hDrag, target.nextSibling);
      }
    });
  }
  bindHorizontalSort(document.getElementById("portalNavSortList"));
  document.querySelectorAll(".adm-inner-hsort").forEach(bindHorizontalSort);
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
