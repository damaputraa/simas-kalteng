<?php
$pd_list     = isset($public_pd_dmi_list) && is_array($public_pd_dmi_list) ? $public_pd_dmi_list : array();
$active_kid  = isset($active_kab_id) ? (int)$active_kab_id : 0;
$is_provinsi = !empty($is_provinsi);
$org_label   = $is_provinsi ? 'PW DMI Provinsi Kalimantan Tengah' : ($selected_kab ? ('PD DMI ' . $selected_kab->nama) : '');
$tot_kalteng_all = 0;
foreach ($pd_list as $pdi) { $tot_kalteng_all += (int)$pdi->total_semua; }
?>

<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <?php if ($selected_kab): ?>
          <li class="breadcrumb-item"><a href="<?= site_url('struktur-organisasi') ?>" class="text-warning text-decoration-none">Struktur Organisasi</a></li>
          <li class="breadcrumb-item active text-white" aria-current="page"><?= e($org_label) ?></li>
        <?php else: ?>
          <li class="breadcrumb-item active text-white" aria-current="page">Struktur Organisasi</li>
        <?php endif; ?>
      </ol>
    </nav>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div>
        <span class="badge rounded-pill mb-2 px-3 py-1" style="background:rgba(232,168,32,0.22); color:#ffe082; border:1px solid rgba(232,168,32,0.45);">
          <i class="fa-solid fa-sitemap me-1"></i>Struktur Organisasi &amp; Kepengurusan DMI Kalteng
        </span>
        <?php if ($selected_kab): ?>
          <h1 class="h3 fw-bold mb-1">Struktur Organisasi <?= e($org_label) ?></h1>
          <p class="small opacity-90 mb-0"><?= e(ui_text('pub_so_detail_sub', 'Susunan pengurus resmi, profil sekretariat, serta statistik binaan.')) ?></p>
        <?php else: ?>
          <h1 class="h3 fw-bold mb-1"><?= e(ui_text('pub_so_title', 'Struktur Organisasi PW DMI Provinsi & PD DMI Kota / Kabupaten')) ?></h1>
          <p class="small opacity-90 mb-0"><?= e(ui_text('pub_so_sub', 'Pilih PW DMI Provinsi Kalimantan Tengah atau salah satu dari 14 Kota/Kabupaten untuk melihat susunan pengurus lengkap, periode SK, dan sekretariat resmi.')) ?></p>
        <?php endif; ?>
      </div>
      <div class="d-lg-none">
        <button type="button" class="btn btn-simas-gold btn-sm px-3 py-2" data-bs-toggle="offcanvas" data-bs-target="#simasPdDmiSidebar" aria-controls="simasPdDmiSidebar">
          <i class="fa-solid fa-bars-staggered me-1"></i>Pilih Provinsi / Kab-Kota
        </button>
      </div>
    </div>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 py-4 mb-4">
  <div class="row g-4 align-items-start">
    <!-- Sidebar Daftar Provinsi + 14 Kota / Kabupaten -->
    <aside class="col-lg-3 d-none d-lg-block">
      <div class="simas-pddmi-sidebar-card sticky-lg-top" style="top:86px;">
        <div class="p-3 border-bottom" style="background:linear-gradient(135deg,#004d44,#003630); color:#fff; border-radius:1rem 1rem 0 0;">
          <div class="d-flex align-items-center gap-2 mb-1">
            <i class="fa-solid fa-sitemap text-warning"></i>
            <h2 class="h6 fw-bold mb-0">Struktur Organisasi</h2>
          </div>
          <div style="font-size:0.74rem; opacity:0.85;">Provinsi &amp; 14 Kota / Kabupaten</div>
        </div>
        <div class="p-2 border-bottom bg-light">
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input type="search" id="pdDmiPageSidebarSearch" class="form-control border-start-0 ps-0" placeholder="Cari Provinsi / Kota / Kab...">
          </div>
        </div>
        <div class="p-2 simas-pddmi-list-scroll" id="pdDmiPageSidebarList">
          <a href="<?= site_url('struktur-organisasi') ?>" class="simas-pddmi-item <?= ($active_kid === 0) ? 'active' : '' ?>" data-pd-name="semua struktur organisasi pw pd dmi kalteng">
            <span class="d-flex align-items-center gap-2 min-w-0">
              <i class="fa-solid fa-sitemap fa-fw"></i>
              <span class="text-truncate">Semua (Provinsi &amp; 14 Kab/Kota)</span>
            </span>
            <span class="simas-pddmi-count"><?= count($pd_list) + 1 ?></span>
          </a>
          <a href="<?= site_url('struktur-organisasi/provinsi') ?>" class="simas-pddmi-item <?= ($active_kid === -1) ? 'active' : '' ?>" data-pd-name="pw dmi provinsi kalimantan tengah struktur organisasi provinsi">
            <span class="d-flex align-items-center gap-2 min-w-0">
              <i class="fa-solid fa-sitemap fa-fw"></i>
              <span class="text-truncate fw-bold">PW DMI Provinsi Kalteng</span>
            </span>
            <span class="simas-pddmi-count"><?= (int)$tot_kalteng_all ?></span>
          </a>
          <?php foreach ($pd_list as $pd):
            $is_act = ($active_kid === (int)$pd->id);
          ?>
            <a href="<?= site_url('struktur-organisasi/' . (int)$pd->id) ?>" class="simas-pddmi-item <?= $is_act ? 'active' : '' ?>" data-pd-name="<?= e(strtolower('struktur organisasi pd dmi ' . $pd->nama)) ?>">
              <span class="d-flex align-items-center gap-2 min-w-0">
                <i class="fa-solid fa-sitemap fa-fw"></i>
                <span class="text-truncate"><?= e($pd->nama) ?></span>
              </span>
              <span class="simas-pddmi-count"><?= (int)$pd->total_semua ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </aside>

    <!-- Konten Utama -->
    <div class="col-lg-9">
      <?php if (!$selected_kab): ?>
        <!-- Ringkasan Provinsi -->
        <?php if (card_enabled('card_pub_so_kpi', 'public')): ?>
        <div class="row g-3 mb-4">
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-teal">
              <div class="small fw-semibold opacity-75">Total PD DMI</div>
              <div class="h3 fw-bold mb-0"><?= (int)$pd_kpi['total_pd'] ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">1 Kota &bull; 13 Kabupaten</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-emerald">
              <div class="small fw-semibold opacity-75">Kepengurusan Aktif</div>
              <div class="h3 fw-bold mb-0"><?= (int)$pd_kpi['aktif'] ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">SK Kepengurusan Berlaku</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-amber">
              <div class="small fw-semibold opacity-75">Pengurus Terdata</div>
              <div class="h3 fw-bold mb-0"><?= format_angka($pd_kpi['total_pengurus']) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Pimpinan &amp; Bidang PD DMI</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="simas-pddmi-kpi kpi-indigo">
              <div class="small fw-semibold opacity-75">Masjid &amp; Mushalla</div>
              <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_semua']) ?></div>
              <div style="font-size:0.74rem; opacity:0.8;">Terverifikasi se-Kalteng</div>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <!-- Kartu Unggulan: PW DMI Provinsi Kalimantan Tengah -->
        <?php if (!empty($prov_row) && card_enabled('card_pub_so_prov_banner', 'public')): ?>
          <a href="<?= site_url('struktur-organisasi/provinsi') ?>" class="card border-0 shadow-sm rounded-4 mb-4 text-decoration-none overflow-hidden simas-pddmi-grid-card" style="background:linear-gradient(135deg,#004d44 0%, #00695c 65%, #004d44 100%); color:#fff;">
            <div class="card-body p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
              <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                  <span class="badge rounded-pill px-3 py-1" style="background:rgba(250,204,21,0.92); color:#1c1917; font-size:0.72rem;">
                    <i class="fa-solid fa-crown me-1"></i>Tingkat Provinsi (PW DMI)
                  </span>
                  <?php if (!empty($prov_row->periode_text)): ?>
                    <span class="badge bg-white bg-opacity-15 text-white border border-light border-opacity-25">Periode <?= e($prov_row->periode_text) ?></span>
                  <?php endif; ?>
                </div>
                <h2 class="h5 fw-bold text-white mb-1">PW DMI Provinsi Kalimantan Tengah</h2>
                <div class="small opacity-90 d-flex flex-wrap gap-3">
                  <?php if (!empty($prov_row->nama_ketua)): ?><span><i class="fa-solid fa-user-tie text-warning me-1"></i>Ketua: <strong class="simas-person-name-inline"><?= e(format_nama_gelar($prov_row->nama_ketua)) ?></strong></span><?php endif; ?>
                  <?php if (!empty($prov_row->nama_ketua_harian)): ?><span>Ketua Harian: <strong class="simas-person-name-inline"><?= e(format_nama_gelar($prov_row->nama_ketua_harian)) ?></strong></span><?php endif; ?>
                  <span><i class="fa-solid fa-people-group text-warning me-1"></i><strong><?= (int)$prov_row->total_pengurus ?></strong> Pengurus</span>
                </div>
              </div>
              <span class="btn btn-simas-gold btn-sm px-3 py-2 flex-shrink-0">Lihat Struktur Provinsi &rarr;</span>
            </div>
          </a>
        <?php endif; ?>

        <!-- Grid 14 Kota / Kabupaten (Bisa Langsung Diklik!) -->
        <div class="row g-3">
          <?php foreach ($pd_rows as $r): ?>
            <div class="col-sm-6 col-xl-4">
              <a href="<?= site_url('struktur-organisasi/' . (int)$r->kabupaten_kota_id) ?>" class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none simas-pddmi-grid-card">
                <div class="card-body p-3 d-flex flex-column">
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#dcfce7;color:#15803d;">
                      <i class="fa-solid fa-sitemap"></i>
                    </div>
                    <?= Pd_dmi_model::badge_sk_status($r->sk_status) ?>
                  </div>
                  <h3 class="h6 fw-bold text-dark mb-1">PD DMI <?= e($r->kabupaten_nama) ?></h3>
                  <div class="small text-secondary mb-2">
                    <?php if (!empty($r->nama_ketua)): ?>
                      <div class="d-flex align-items-center gap-1 min-w-0"><i class="fa-solid fa-user-tie text-success flex-shrink-0"></i><strong class="simas-person-name"><?= e(format_nama_gelar($r->nama_ketua)) ?></strong></div>
                    <?php else: ?>
                      <div class="text-muted fst-italic">Struktur pengurus belum dilengkapi</div>
                    <?php endif; ?>
                    <?php if (!empty($r->periode_text)): ?>
                      <div class="text-muted mt-1" style="font-size:0.75rem;"><i class="fa-regular fa-calendar me-1"></i>Periode <?= e($r->periode_text) ?></div>
                    <?php endif; ?>
                  </div>
                  <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small">
                    <span class="text-muted">
                      <strong class="text-dark"><?= (int)$r->total_pengurus ?></strong> Pengurus &bull;
                      <strong class="text-success"><?= (int)$r->total_semua ?></strong> Binaan
                    </span>
                    <span class="fw-bold" style="color:#005f54;">Lihat &rarr;</span>
                  </div>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>

      <?php else:
        $profil   = $pd_detail['profil'];
        $sk_st    = $pd_detail['sk_status'];
        $pengurus = $pd_detail['pengurus'];
        $pc_list  = $pd_detail['pc_kecamatan'];
        $sk_pub_url = $is_provinsi ? site_url('struktur-organisasi/sk/provinsi') : site_url('struktur-organisasi/sk/' . (int)$selected_kab->id);
        $periode_txt = $profil
            ? (!empty($profil->periode_label) ? $profil->periode_label : ((!empty($profil->periode_mulai) && !empty($profil->periode_selesai)) ? ($profil->periode_mulai . '-' . $profil->periode_selesai) : ''))
            : '';
        $can_pub_wa = !empty($public_pd_wa_enabled);
        $make_wa_url = function ($raw_hp, $nama_tujuan, $jab_tujuan = '') use ($org_label) {
            $first_part = preg_split('/[\/,;]+/', (string)$raw_hp);
            $digits = preg_replace('/\D+/', '', isset($first_part[0]) ? $first_part[0] : (string)$raw_hp);
            if (strlen($digits) < 8) return '';
            if (strpos($digits, '0') === 0) $digits = '62' . substr($digits, 1);
            elseif (strpos($digits, '8') === 0) $digits = '62' . $digits;
            $sapaan = "Assalamu'alaikum Warahmatullahi Wabarakatuh.\nYth. " . trim((string)$nama_tujuan)
                . ($jab_tujuan !== '' ? (' (' . $jab_tujuan . ' ' . $org_label . ')') : (' (' . $org_label . ')'))
                . ", saya ingin menghubungi pengurus terkait informasi " . $org_label . ".";
            return 'https://wa.me/' . $digits . '?text=' . rawurlencode($sapaan);
        };
        // Cari nomor WhatsApp utama pengurus untuk tombol cepat di header profil
        $primary_wa_url = '';
        if ($can_pub_wa) {
            $wa_candidates = array();
            if ($profil) {
                if (!empty($profil->hp_ketua))        $wa_candidates[] = array($profil->hp_ketua, $profil->nama_ketua ?: 'Ketua', 'Ketua');
                if (!empty($profil->hp_ketua_harian)) $wa_candidates[] = array($profil->hp_ketua_harian, $profil->nama_ketua_harian ?: 'Ketua Harian', 'Ketua Harian');
                if (!empty($profil->hp_sekretaris))   $wa_candidates[] = array($profil->hp_sekretaris, $profil->nama_sekretaris ?: 'Sekretaris', 'Sekretaris');
                if (!empty($profil->hp_bendahara))    $wa_candidates[] = array($profil->hp_bendahara, $profil->nama_bendahara ?: 'Bendahara', 'Bendahara');
                if (!empty($profil->kontak_resmi))    $wa_candidates[] = array($profil->kontak_resmi, 'Sekretariat', 'Sekretariat');
            }
            foreach ($pengurus as $pgc) {
                if (!empty($pgc->no_hp)) $wa_candidates[] = array($pgc->no_hp, $pgc->nama_lengkap, $pgc->jabatan);
            }
            foreach ($wa_candidates as $wc) {
                $u = $make_wa_url($wc[0], $wc[1], $wc[2]);
                if ($u !== '') { $primary_wa_url = $u; break; }
            }
        }
      ?>
        <!-- 1. Profil & Alamat Sekretariat PW / PD DMI -->
        <?php
          $cso_prof = card_enabled('card_pub_so_profil', 'public');
          $cso_pg   = card_enabled('card_pub_so_pengurus', 'public');
          $cso_pc   = !empty($public_pd_pc_enabled) && card_enabled('card_pub_so_pc', 'public') && !empty($pc_list);
          $cso_bin  = card_enabled('card_pub_so_binaan', 'public');
          $cso_sos  = !empty($pd_sosmed) && card_enabled('card_pub_so_sosmed', 'public');
          $has_so_left  = ($cso_pg || $cso_pc);
          $has_so_right = ($cso_bin || $cso_sos);
        ?>
        <?php if ($cso_prof): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
          <div class="card-header bg-white py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
              <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                <i class="fa-solid fa-building text-warning me-2"></i>Profil &amp; Sekretariat <?= e($org_label) ?>
              </h2>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
              <?php if ($periode_txt !== ''): ?>
                <span class="badge bg-light text-dark border">Periode <?= e($periode_txt) ?></span>
              <?php endif; ?>
              <?= Pd_dmi_model::badge_sk_status($sk_st) ?>
              <?php if ($can_pub_wa && $primary_wa_url !== ''): ?>
                <a href="<?= e($primary_wa_url) ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm py-1 px-3 fw-semibold">
                  <i class="fa-brands fa-whatsapp me-1"></i>Hubungi via WhatsApp
                </a>
              <?php endif; ?>
              <?php if ($profil && !empty($profil->sk_file_path)): ?>
                <a href="<?= $sk_pub_url ?>" target="_blank" class="btn btn-simas-teal btn-sm py-1 px-3">
                  <i class="fa-solid fa-file-pdf me-1"></i>Lihat SK (PDF)
                </a>
              <?php endif; ?>
            </div>
          </div>
          <div class="card-body p-3 p-md-4">
            <?php if (!$profil): ?>
              <div class="text-center py-3 text-muted small">
                <i class="fa-solid fa-sitemap fa-2x opacity-25 mb-2 d-block"></i>
                Data profil sekretariat dan susunan pengurus <strong><?= e($org_label) ?></strong> sedang dalam tahap pembaruan oleh Admin.
              </div>
            <?php else:
              $has_kh = !empty($profil->nama_ketua_harian);
              $col_cls = 'col-md-6';
            ?>
              <div class="row g-3 small">
                <div class="<?= $col_cls ?>">
                  <div class="p-3 rounded-3 border h-100 d-flex flex-column" style="background:#f4fbf8; border-color:#cbe9dd !important;">
                    <div class="text-muted text-uppercase fw-bold" style="font-size:0.68rem; letter-spacing:0.06em;">Ketua <?= $is_provinsi ? 'PW DMI' : 'PD DMI' ?></div>
                    <div class="fw-bold text-dark mt-1 simas-person-name" style="font-size:0.95rem;"><?= e(format_nama_gelar($profil->nama_ketua) ?: '-') ?></div>
                    <?php if (!empty($profil->hp_ketua)):
                      $wa_k = $can_pub_wa ? $make_wa_url($profil->hp_ketua, $profil->nama_ketua ?: 'Ketua', 'Ketua') : '';
                    ?>
                      <?php if ($wa_k !== ''): ?>
                        <a href="<?= e($wa_k) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm mt-auto pt-1 pb-1 px-2 mt-2 d-inline-flex align-items-center gap-1 align-self-start" style="font-size:0.74rem;">
                          <i class="fa-brands fa-whatsapp"></i><span>Hubungi WA</span>
                        </a>
                      <?php else: ?>
                        <div class="text-muted mt-1"><i class="fa-solid fa-phone me-1"></i><?= e($profil->hp_ketua) ?></div>
                      <?php endif; ?>
                    <?php endif; ?>
                  </div>
                </div>
                <?php if ($has_kh): ?>
                  <div class="<?= $col_cls ?>">
                    <div class="p-3 rounded-3 border h-100 d-flex flex-column" style="background:#fffdf4; border-color:#fde68a !important;">
                      <div class="text-muted text-uppercase fw-bold" style="font-size:0.68rem; letter-spacing:0.06em;">Ketua Harian</div>
                      <div class="fw-bold text-dark mt-1 simas-person-name" style="font-size:0.95rem;"><?= e(format_nama_gelar($profil->nama_ketua_harian)) ?></div>
                      <?php if (!empty($profil->hp_ketua_harian)):
                        $wa_kh = $can_pub_wa ? $make_wa_url($profil->hp_ketua_harian, $profil->nama_ketua_harian, 'Ketua Harian') : '';
                      ?>
                        <?php if ($wa_kh !== ''): ?>
                          <a href="<?= e($wa_kh) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm mt-auto pt-1 pb-1 px-2 mt-2 d-inline-flex align-items-center gap-1 align-self-start" style="font-size:0.74rem;">
                            <i class="fa-brands fa-whatsapp"></i><span>Hubungi WA</span>
                          </a>
                        <?php else: ?>
                          <div class="text-muted mt-1"><i class="fa-solid fa-phone me-1"></i><?= e($profil->hp_ketua_harian) ?></div>
                        <?php endif; ?>
                      <?php endif; ?>
                    </div>
                  </div>
                <?php endif; ?>
                <div class="<?= $col_cls ?>">
                  <div class="p-3 rounded-3 border h-100 bg-light d-flex flex-column">
                    <div class="text-muted text-uppercase fw-bold" style="font-size:0.68rem; letter-spacing:0.06em;">Sekretaris</div>
                    <div class="fw-bold text-dark mt-1 simas-person-name" style="font-size:0.95rem;"><?= e(format_nama_gelar($profil->nama_sekretaris) ?: '-') ?></div>
                    <?php if (!empty($profil->hp_sekretaris)):
                      $wa_s = $can_pub_wa ? $make_wa_url($profil->hp_sekretaris, $profil->nama_sekretaris ?: 'Sekretaris', 'Sekretaris') : '';
                    ?>
                      <?php if ($wa_s !== ''): ?>
                        <a href="<?= e($wa_s) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm mt-auto pt-1 pb-1 px-2 mt-2 d-inline-flex align-items-center gap-1 align-self-start" style="font-size:0.74rem;">
                          <i class="fa-brands fa-whatsapp"></i><span>Hubungi WA</span>
                        </a>
                      <?php else: ?>
                        <div class="text-muted mt-1"><i class="fa-solid fa-phone me-1"></i><?= e($profil->hp_sekretaris) ?></div>
                      <?php endif; ?>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="<?= $col_cls ?>">
                  <div class="p-3 rounded-3 border h-100 bg-light d-flex flex-column">
                    <div class="text-muted text-uppercase fw-bold" style="font-size:0.68rem; letter-spacing:0.06em;">Bendahara</div>
                    <div class="fw-bold text-dark mt-1 simas-person-name" style="font-size:0.95rem;"><?= e(format_nama_gelar($profil->nama_bendahara) ?: '-') ?></div>
                    <?php if (!empty($profil->hp_bendahara)):
                      $wa_b = $can_pub_wa ? $make_wa_url($profil->hp_bendahara, $profil->nama_bendahara ?: 'Bendahara', 'Bendahara') : '';
                    ?>
                      <?php if ($wa_b !== ''): ?>
                        <a href="<?= e($wa_b) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm mt-auto pt-1 pb-1 px-2 mt-2 d-inline-flex align-items-center gap-1 align-self-start" style="font-size:0.74rem;">
                          <i class="fa-brands fa-whatsapp"></i><span>Hubungi WA</span>
                        </a>
                      <?php else: ?>
                        <div class="text-muted mt-1"><i class="fa-solid fa-phone me-1"></i><?= e($profil->hp_bendahara) ?></div>
                      <?php endif; ?>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-12">
                  <div class="d-flex flex-column gap-2 pt-2 border-top text-secondary">
                    <div class="d-flex align-items-start gap-2">
                      <i class="fa-solid fa-location-dot fa-fw text-success mt-1 flex-shrink-0"></i>
                      <div><strong>Sekretariat:</strong> <?= e($profil->alamat_sekretariat ?: '-') ?></div>
                    </div>
                    <div class="d-flex align-items-start gap-2">
                      <i class="fa-solid fa-file-signature fa-fw text-warning mt-1 flex-shrink-0"></i>
                      <div><strong>Nomor SK:</strong> <?= e($profil->nomor_sk ?: '-') ?><?= !empty($profil->berlaku_sampai) ? (' (s/d ' . e(format_tanggal_indo($profil->berlaku_sampai)) . ')') : '' ?></div>
                    </div>
                    <?php if (!empty($profil->email) || !empty($profil->kontak_resmi)):
                      $wa_kr = ($can_pub_wa && !empty($profil->kontak_resmi)) ? $make_wa_url($profil->kontak_resmi, 'Sekretariat', 'Sekretariat') : '';
                    ?>
                      <div class="d-flex flex-wrap align-items-center gap-2">
                        <i class="fa-solid fa-envelope fa-fw text-success flex-shrink-0"></i>
                        <div><strong>Kontak:</strong> <?= e($profil->kontak_resmi ?: '-') ?><?= !empty($profil->email) ? (' &bull; ' . e($profil->email)) : '' ?></div>
                        <?php if ($wa_kr !== ''): ?>
                          <a href="<?= e($wa_kr) ?>" target="_blank" rel="noopener" class="badge rounded-pill text-bg-success text-decoration-none px-2 py-1">
                            <i class="fa-brands fa-whatsapp me-1"></i>Chat WhatsApp
                          </a>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- 2. Susunan Pengurus (Kiri) + 4 Kartu Binaan & Sosmed (Kanan) -->
        <?php if ($has_so_left || $has_so_right): ?>
        <div class="row g-4 align-items-start">
          <?php if ($has_so_left): ?>
          <div class="<?= $has_so_right ? 'col-xl-7' : 'col-12' ?>">
            <?php if ($cso_pg): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4">
              <div class="card-header bg-white py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                  <i class="fa-solid fa-people-group text-success me-2"></i>Susunan Pengurus &amp; Struktur Organisasi
                </h2>
                <span class="badge bg-success-subtle text-success border border-success-subtle"><?= count($pengurus) ?> Pengurus Terdata</span>
              </div>
              <div class="card-body p-3 p-md-4">
                <?php if (empty($pengurus)): ?>
                  <div class="text-center py-4 text-muted small">
                    <i class="fa-solid fa-users fa-2x opacity-25 mb-2 d-block"></i>
                    Daftar lengkap pengurus <strong><?= e($org_label) ?></strong> belum diinput.
                  </div>
                <?php else: ?>
                  <?php if (count($pengurus) > 6): ?>
                    <div class="input-group input-group-sm mb-3">
                      <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                      <input type="search" id="filterPengurusPublik" class="form-control border-start-0 ps-0" placeholder="Cari nama pengurus atau jabatan...">
                    </div>
                  <?php endif; ?>
                  <div class="row g-2" id="listPengurusPublik">
                    <?php foreach ($pengurus as $m):
                      $av = avatar_sdm_url($m->foto_path);
                      $nama_sebaris = format_nama_gelar($m->nama_lengkap);
                      $ini = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $nama_sebaris), 0, 2) ?: 'DM');
                      $wa_m = ($can_pub_wa && !empty($m->no_hp)) ? $make_wa_url($m->no_hp, $nama_sebaris, $m->jabatan) : '';
                    ?>
                      <div class="col-12 pub-pg-item" data-search="<?= e(strtolower($m->jabatan . ' ' . $nama_sebaris)) ?>">
                        <div class="p-3 rounded-3 border h-100 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 gap-sm-3 bg-light">
                          <div class="d-flex align-items-center gap-3 min-w-0 flex-grow-1 w-100">
                            <?php if ($av): ?>
                              <img src="<?= e($av) ?>" alt="<?= e($nama_sebaris) ?>" class="rounded-circle border flex-shrink-0 simas-photo-preview" data-preview-src="<?= e($av) ?>" data-preview-title="<?= e($nama_sebaris) ?>" data-preview-sub="<?= e($m->jabatan . ' — ' . $org_label) ?>" title="Klik untuk melihat foto profil" style="width:44px;height:44px;object-fit:cover;">
                            <?php else: ?>
                              <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:42px;height:42px;background:linear-gradient(135deg,#00695c,#004d44);color:#ffe082;font-size:0.8rem;">
                                <?= e($ini) ?>
                              </span>
                            <?php endif; ?>
                            <div class="min-w-0 flex-grow-1">
                              <div class="small fw-semibold text-success" style="font-size:0.76rem; line-height:1.25;"><?= e($m->jabatan) ?></div>
                              <div class="fw-bold text-dark simas-person-name" style="font-size:0.9rem;" title="<?= e($nama_sebaris) ?>"><?= e($nama_sebaris) ?></div>
                            </div>
                          </div>
                          <?php if ($wa_m !== ''): ?>
                            <a href="<?= e($wa_m) ?>" target="_blank" rel="noopener" class="badge rounded-pill bg-success-subtle text-success border border-success-subtle text-decoration-none py-2 px-3 d-inline-flex align-items-center gap-1 flex-shrink-0 align-self-start align-self-sm-center" style="font-size:0.72rem;">
                              <i class="fa-brands fa-whatsapp"></i><span>Hubungi via WA</span>
                            </a>
                          <?php endif; ?>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                  <div id="emptyPengurusPublik" class="text-center small text-muted py-3 d-none">Pengurus tidak ditemukan.</div>
                <?php endif; ?>
              </div>
            </div>
            <?php endif; ?>

            <!-- Daftar PC DMI Kecamatan (Jika Ada & Diaktifkan oleh Dewaman) -->
            <?php if ($cso_pc): ?>
              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                  <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                    <i class="fa-solid fa-map-pin text-warning me-2"></i>Pimpinan Cabang (PC DMI) Tingkat Kecamatan
                  </h2>
                  <span class="badge bg-light text-dark border"><?= count($pc_list) ?> Kecamatan</span>
                </div>
                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle small mb-0">
                      <thead class="table-light">
                        <tr>
                          <th class="ps-3">Kecamatan</th>
                          <th>Ketua PC DMI</th>
                          <th>Periode</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($pc_list as $pc): ?>
                          <tr>
                            <td class="ps-3 fw-semibold text-dark">Kec. <?= e($pc->nama_kecamatan) ?></td>
                            <td><span class="simas-person-name-inline"><?= e(format_nama_gelar($pc->nama_ketua)) ?></span></td>
                            <td><?= e($pc->periode_label ?: '-') ?></td>
                            <td><?= Pd_dmi_model::badge_sk_status($pc->status_aktif) ?></td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          </div>
          <?php endif; ?>

          <!-- Kolom Kanan: 4 Kartu Statistik Binaan (Masjid, Mushalla, Kecamatan, Kapasitas) + Tautan & Sosmed -->
          <?php if ($has_so_right): ?>
          <div class="<?= $has_so_left ? 'col-xl-5' : 'col-12' ?>">
            <div class="sticky-xl-top d-grid gap-3" style="top:86px;">
              <?php if ($cso_bin): ?>
              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 px-3 px-md-4">
                  <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                    <i class="fa-solid fa-chart-pie text-success me-2"></i>Statistik Binaan <?= e($selected_kab->nama) ?>
                  </h2>
                </div>
                <div class="card-body p-3">
                  <div class="row g-3 mb-3">
                    <div class="col-6">
                      <div class="simas-pddmi-kpi kpi-emerald h-100">
                        <div class="small fw-semibold opacity-75">Masjid Binaan</div>
                        <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_masjid']) ?></div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="simas-pddmi-kpi kpi-amber h-100">
                        <div class="small fw-semibold opacity-75">Mushalla Binaan</div>
                        <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_mushalla']) ?></div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="simas-pddmi-kpi kpi-teal h-100">
                        <div class="small fw-semibold opacity-75"><?= $is_provinsi ? 'Kota / Kabupaten' : 'Kecamatan' ?></div>
                        <div class="h3 fw-bold mb-0"><?= $is_provinsi ? (isset($total_kabkota) ? (int)$total_kabkota : 14) : count($rekap_kec) ?></div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="simas-pddmi-kpi kpi-indigo h-100">
                        <div class="small fw-semibold opacity-75">Kapasitas Jamaah</div>
                        <div class="h3 fw-bold mb-0"><?= format_angka($stats['total_jamaah']) ?></div>
                      </div>
                    </div>
                  </div>

                  <div class="row g-2 align-items-stretch">
                    <div class="col-4 d-flex">
                      <a href="<?= $is_provinsi ? site_url('profil/masjid') : site_url('profil/masjid?kabupaten_kota_id=' . (int)$selected_kab->id) ?>" class="btn btn-simas-frost btn-sm w-100 h-100 d-inline-flex align-items-center justify-content-center flex-wrap gap-1 px-2 py-2 text-center" style="font-size:0.8rem; line-height:1.2;">
                        <i class="fa-solid fa-mosque"></i><span>Masjid</span>
                      </a>
                    </div>
                    <div class="col-4 d-flex">
                      <a href="<?= $is_provinsi ? site_url('profil/mushalla') : site_url('profil/mushalla?kabupaten_kota_id=' . (int)$selected_kab->id) ?>" class="btn btn-simas-frost btn-sm w-100 h-100 d-inline-flex align-items-center justify-content-center flex-wrap gap-1 px-2 py-2 text-center" style="font-size:0.8rem; line-height:1.2;">
                        <i class="fa-solid fa-star-and-crescent"></i><span>Mushalla</span>
                      </a>
                    </div>
                    <div class="col-4 d-flex">
                      <a href="<?= $is_provinsi ? site_url('peta') : site_url('peta?kabupaten_kota_id=' . (int)$selected_kab->id) ?>" class="btn btn-simas-frost btn-sm w-100 h-100 d-inline-flex align-items-center justify-content-center flex-wrap gap-1 px-2 py-2 text-center" style="font-size:0.8rem; line-height:1.2;">
                        <i class="fa-solid fa-map-location-dot"></i><span>Peta Sebaran</span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <?php endif; ?>

              <?php if ($cso_sos): ?>
                <div class="card border-0 shadow-sm rounded-4">
                  <div class="card-header bg-white py-3 px-3 px-md-4">
                    <h2 class="h6 fw-bold mb-0" style="color:#004d44;">
                      <i class="fa-solid fa-share-nodes text-warning me-2"></i>Media Sosial Resmi <?= $is_provinsi ? 'PW DMI Prov Kalteng' : 'PD DMI' ?>
                    </h2>
                  </div>
                  <div class="card-body p-3 d-grid gap-2">
                    <?php foreach ($pd_sosmed as $sm):
                      $pm = Sosmed_model::platform_meta($sm->platform);
                    ?>
                      <a href="<?= e($sm->url) ?>" target="_blank" rel="noopener" class="p-2 px-3 rounded-3 border text-decoration-none d-flex align-items-center justify-content-between gap-2" style="background:<?= e($pm['bg']) ?>;">
                        <span class="d-flex align-items-center gap-2 min-w-0">
                          <i class="<?= e($pm['icon']) ?> fa-fw" style="color:<?= e($pm['color']) ?>; font-size:1.05rem;"></i>
                          <span class="min-w-0">
                            <span class="d-block fw-bold text-dark small text-truncate"><?= e($sm->nama_akun) ?></span>
                            <span class="d-block text-muted" style="font-size:0.72rem;"><?= e($sm->platform) ?></span>
                          </span>
                        </span>
                        <i class="fa-solid fa-arrow-up-right-from-square small text-muted"></i>
                      </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php
$page_script = '<script>
(function () {
  var inp = document.getElementById("filterPengurusPublik");
  var list = document.getElementById("listPengurusPublik");
  if (!inp || !list) return;
  inp.addEventListener("input", function () {
    var q = (inp.value || "").toLowerCase().trim();
    var items = list.querySelectorAll(".pub-pg-item");
    var vis = 0;
    items.forEach(function (el) {
      var hay = (el.getAttribute("data-search") || "").toLowerCase();
      var show = (q === "" || hay.indexOf(q) !== -1);
      el.classList.toggle("d-none", !show);
      if (show) vis++;
    });
    var em = document.getElementById("emptyPengurusPublik");
    if (em) em.classList.toggle("d-none", vis > 0);
  });
})();
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
