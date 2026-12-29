<?php
$kab            = $detail['kabupaten'];
$is_prov_entity = !empty($detail['is_provinsi']);
$entity_prefix  = $is_prov_entity ? 'PW DMI' : 'PD DMI';
$entity_title   = $is_prov_entity ? 'PW DMI Provinsi Kalimantan Tengah' : ('PD DMI ' . $kab->nama);
$pub_url        = $is_prov_entity ? site_url('struktur-organisasi/provinsi') : site_url('struktur-organisasi/' . (int)$kab->id);
$edit_form_url  = $is_prov_entity ? site_url('admin/pd-dmi/provinsi/form') : site_url('admin/pd-dmi/form/' . (int)$kab->id);
$profil         = $detail['profil'];
$sk_status      = $detail['sk_status'];
$pengurus       = $detail['pengurus'];
$sk_list        = $detail['sk_riwayat'];
$pc_list        = $detail['pc_kecamatan'];
$admins         = $detail['admins'];
$is_prov        = is_prov_admin($current_user->role_slug);
$cur_role       = $current_user->role_slug;
$can_pc_kec     = !$is_prov_entity && !empty($can_pc_kecamatan);
$show_pdd_prof  = card_enabled('card_pdd_profil', $cur_role);
$show_pdd_bin   = card_enabled('card_pdd_binaan', $cur_role);
$show_pdd_adm   = card_enabled('card_pdd_admins', $cur_role);
$show_pdd_str   = card_enabled('card_pdd_struktur', $cur_role);
$show_pdd_sk    = card_enabled('card_pdd_sk', $cur_role);
$periode_txt    = $profil
    ? (!empty($profil->periode_label) ? $profil->periode_label : ((!empty($profil->periode_mulai) && !empty($profil->periode_selesai)) ? ($profil->periode_mulai . '-' . $profil->periode_selesai) : '-'))
    : '-';
?>

<div class="adm-page-head">
  <div>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
      <span class="badge <?= ($is_prov_entity || $kab->tipe === 'Kota') ? 'badge-simas-gold' : 'badge-simas-emerald' ?>"><?= e($kab->tipe) ?></span>
      <?= Pd_dmi_model::badge_sk_status($sk_status) ?>
      <?php if ($periode_txt !== '-'): ?><span class="badge-simas-id">Periode <?= e($periode_txt) ?></span><?php endif; ?>
    </div>
    <h1 class="adm-page-title"><?= e($entity_title) ?></h1>
    <p class="adm-page-sub"><?= e(ui_text('pddmi_detail_sub', 'Profil sekretariat, susunan lengkap struktur pengurus (tampil di menu publik Struktur Organisasi), dan arsip berkas SK.')) ?></p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= $pub_url ?>" target="_blank" class="btn btn-adm-ghost btn-sm">
      <i class="fa-solid fa-globe text-primary"></i>Lihat Publik
    </a>
    <a href="<?= $edit_form_url ?>" class="btn btn-adm-primary btn-sm">
      <i class="fa-solid fa-pen"></i>Edit Profil &amp; SK
    </a>
    <?php if ($is_prov): ?>
      <a href="<?= site_url('admin/pd-dmi') ?>" class="btn btn-adm-ghost btn-sm">&larr; Daftar Provinsi &amp; 14 Kab/Kota</a>
    <?php endif; ?>
  </div>
</div>

<!-- 1. Profil & Alamat Sekretariat + Statistik Binaan + Akun Admin -->
<?php if ($show_pdd_prof || $show_pdd_bin || $show_pdd_adm):
  $has_pdd_right = ($show_pdd_bin || $show_pdd_adm);
?>
<div class="row g-4 mb-4">
  <?php if ($show_pdd_prof): ?>
  <div class="<?= $has_pdd_right ? 'col-lg-7' : 'col-12' ?>">
    <div class="adm-card h-100">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-building text-success"></i>Profil &amp; Alamat Sekretariat</h2>
        <?php if ($profil && !empty($profil->sk_file_path)): ?>
          <a href="<?= site_url('admin/pd-dmi/sk-utama/' . (int)$kab->id) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
            <i class="fa-solid fa-file-pdf"></i>Lihat SK Aktif
          </a>
        <?php endif; ?>
      </div>
      <div class="adm-card-body">
        <?php if (!$profil): ?>
          <div class="adm-empty py-4">
            <div class="adm-empty-icon"><i class="fa-solid fa-building-circle-exclamation"></i></div>
            <div class="fw-semibold text-dark small mb-1">Profil <?= e($entity_title) ?> belum dilengkapi</div>
            <div class="small mb-3">Tambahkan nama pimpinan harian, nomor SK, periode masa bakti, dan alamat sekretariat.</div>
            <a href="<?= $edit_form_url ?>" class="btn btn-adm-primary btn-sm"><i class="fa-solid fa-plus"></i>Input Profil Sekarang</a>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-borderless small mb-0">
              <tr class="border-bottom"><th class="text-muted py-2" style="width:32%;">Ketua <?= e($entity_prefix) ?></th><td class="py-2 fw-bold text-dark"><span class="adm-person-name"><?= e(format_nama_gelar($profil->nama_ketua) ?: '-') ?></span><?= !empty($profil->hp_ketua) ? ' <span class="text-muted fw-normal ms-1">(' . e($profil->hp_ketua) . ')</span>' : '' ?></td></tr>
              <?php if (!empty($profil->nama_ketua_harian)): ?>
                <tr class="border-bottom"><th class="text-muted py-2">Ketua Harian</th><td class="py-2 fw-semibold text-dark"><span class="adm-person-name"><?= e(format_nama_gelar($profil->nama_ketua_harian)) ?></span><?= !empty($profil->hp_ketua_harian) ? ' <span class="text-muted fw-normal ms-1">(' . e($profil->hp_ketua_harian) . ')</span>' : '' ?></td></tr>
              <?php endif; ?>
              <tr class="border-bottom"><th class="text-muted py-2">Sekretaris</th><td class="py-2"><span class="adm-person-name"><?= e(format_nama_gelar($profil->nama_sekretaris) ?: '-') ?></span><?= !empty($profil->hp_sekretaris) ? ' <span class="text-muted ms-1">(' . e($profil->hp_sekretaris) . ')</span>' : '' ?></td></tr>
              <tr class="border-bottom"><th class="text-muted py-2">Bendahara</th><td class="py-2"><span class="adm-person-name"><?= e(format_nama_gelar($profil->nama_bendahara) ?: '-') ?></span><?= !empty($profil->hp_bendahara) ? ' <span class="text-muted ms-1">(' . e($profil->hp_bendahara) . ')</span>' : '' ?></td></tr>
              <tr class="border-bottom"><th class="text-muted py-2">Nomor &amp; Masa SK</th><td class="py-2"><code><?= e($profil->nomor_sk ?: '-') ?></code><?= !empty($profil->berlaku_sampai) ? (' &bull; Berlaku s/d <strong>' . e(format_tanggal_indo($profil->berlaku_sampai)) . '</strong>') : '' ?></td></tr>
              <tr class="border-bottom"><th class="text-muted py-2">Alamat Sekretariat</th><td class="py-2"><?= nl2br(e($profil->alamat_sekretariat ?: '-')) ?></td></tr>
              <tr><th class="text-muted py-2">Kontak &amp; Email</th><td class="py-2"><?= e($profil->kontak_resmi ?: '-') ?><?= !empty($profil->email) ? (' &bull; ' . e($profil->email)) : '' ?></td></tr>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php endif; ?>

  <?php if ($has_pdd_right): ?>
  <div class="<?= $show_pdd_prof ? 'col-lg-5' : 'col-12' ?>">
    <div class="d-grid gap-3 h-100">
      <!-- Ringkasan Binaan -->
      <?php if ($show_pdd_bin): ?>
      <div class="adm-card">
        <div class="adm-card-head py-2 px-3">
          <h2 class="adm-card-title" style="font-size:0.9rem;"><i class="fa-solid fa-mosque text-success"></i>Statistik Binaan <?= $is_prov_entity ? 'Se-Kalteng' : 'Wilayah' ?></h2>
          <a href="<?= $is_prov_entity ? site_url('admin/rumah-ibadah') : site_url('admin/rumah-ibadah?jenis=Masjid&kabupaten_kota_id=' . (int)$kab->id) ?>" class="btn btn-adm-ghost btn-sm py-1 px-2" style="font-size:0.75rem;">Buka Data &rarr;</a>
        </div>
        <div class="adm-card-body py-3">
          <div class="row g-2 text-center">
            <div class="col-4">
              <a href="<?= $is_prov_entity ? site_url('admin/rumah-ibadah?jenis=Masjid') : site_url('admin/rumah-ibadah?jenis=Masjid&kabupaten_kota_id=' . (int)$kab->id) ?>" class="d-block p-2 rounded-3 border bg-light text-decoration-none">
                <div class="fs-5 fw-bold text-success tabular-nums"><?= format_angka($stats_binaan['total_masjid']) ?></div>
                <div class="small text-muted">Masjid</div>
              </a>
            </div>
            <div class="col-4">
              <a href="<?= $is_prov_entity ? site_url('admin/rumah-ibadah?jenis=Mushalla') : site_url('admin/rumah-ibadah?jenis=Mushalla&kabupaten_kota_id=' . (int)$kab->id) ?>" class="d-block p-2 rounded-3 border bg-light text-decoration-none">
                <div class="fs-5 fw-bold text-warning-emphasis tabular-nums"><?= format_angka($stats_binaan['total_mushalla']) ?></div>
                <div class="small text-muted">Mushalla</div>
              </a>
            </div>
            <div class="col-4">
              <div class="p-2 rounded-3 border bg-light">
                <div class="fs-5 fw-bold text-dark tabular-nums"><?= count($pengurus) ?></div>
                <div class="small text-muted">Pengurus <?= $is_prov_entity ? 'PW' : 'PD' ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Akun Login Admin (Maksimal 2 Akun) -->
      <?php endif; ?>
      <?php if ($show_pdd_adm): ?>
      <div class="adm-card">
        <div class="adm-card-head py-2 px-3">
          <h2 class="adm-card-title" style="font-size:0.9rem;"><i class="fa-solid fa-user-shield text-primary"></i>Akun <?= $is_prov_entity ? 'Admin Prov. (PW DMI)' : 'Admin PD DMI' ?> (<?= count($admins) ?>/2)</h2>
          <?php if ($is_prov && count($admins) < 2): ?>
            <a href="<?= $is_prov_entity ? site_url('admin/users/tambah?role=super_admin') : site_url('admin/users/tambah?role=admin_kabkota&kabupaten_kota_id=' . (int)$kab->id) ?>" class="btn btn-adm-primary btn-sm py-1 px-2" style="font-size:0.75rem;">
              <i class="fa-solid fa-user-plus"></i>Buat Akun
            </a>
          <?php elseif (count($admins) >= 2): ?>
            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.7rem;">Kuota Penuh (2/2)</span>
          <?php endif; ?>
        </div>
        <div class="adm-card-body py-2 px-3 small">
          <?php if (empty($admins)): ?>
            <div class="text-muted py-2">Belum ada akun login <strong><?= $is_prov_entity ? 'Admin Prov. (PW DMI)' : 'Admin Kab/Kota (PD DMI)' ?></strong>.</div>
          <?php else: ?>
            <div class="d-grid gap-2 py-1">
              <?php foreach ($admins as $ad): ?>
                <div class="p-2 rounded-3 border bg-light d-flex justify-content-between align-items-center gap-2">
                  <div class="min-w-0">
                    <div class="fw-semibold text-dark adm-person-name"><?= e(format_nama_gelar($ad->nama_lengkap)) ?></div>
                    <div class="text-muted" style="font-size:0.74rem;"><code><?= e($ad->username) ?></code> &bull; <?= e($ad->email) ?></div>
                  </div>
                  <span class="badge <?= ((int)$ad->is_active === 1) ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= ((int)$ad->is_active === 1) ? 'Aktif' : 'Nonaktif' ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- 2. Struktur Pengurus Lengkap (CRUD) -->
<?php if ($show_pdd_str): ?>
<div class="adm-card mb-4" id="tabStruktur">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title"><i class="fa-solid fa-people-group text-success"></i>Struktur Pengurus Lengkap (<?= count($pengurus) ?> Orang)</h2>
      <div class="small text-muted mt-1"><?= e(ui_text('pddmi_struktur_sub', 'Susunan lengkap pengurus sesuai SK (otomatis tampil pada menu publik Struktur Organisasi).')) ?></div>
    </div>
    <button type="button" class="btn btn-adm-primary btn-sm" id="btnTambahPengurusPD" data-bs-toggle="modal" data-bs-target="#modalPengurusPD">
      <i class="fa-solid fa-user-plus"></i>Tambah Pengurus
    </button>
  </div>
  <div class="adm-card-body">
    <?php if (empty($pengurus)): ?>
      <div class="adm-empty py-4">
        <div class="adm-empty-icon"><i class="fa-solid fa-sitemap"></i></div>
        <div class="fw-semibold text-dark small mb-1">Belum ada susunan pengurus tercatat</div>
        <div class="small">Klik tombol <strong>Tambah Pengurus</strong> di kanan atas untuk mengisi struktur organisasi <?= e($entity_title) ?>.</div>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Cari nama pengurus atau jabatan..." data-dt-empty="Belum ada pengurus.">
          <thead>
            <tr>
              <th style="width:60px;">Urut</th>
              <th>Nama &amp; Foto</th>
              <th>Jabatan</th>
              <th>Kontak / WA</th>
              <th class="text-end" data-no-sort="true">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $pg_no = 0; foreach ($pengurus as $pg):
              $pg_no++;
              $av = avatar_sdm_url($pg->foto_path);
              $ini = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $pg->nama_lengkap), 0, 2) ?: 'DM');
            ?>
              <tr>
                <td class="text-muted tabular-nums" data-order="<?= $pg_no ?>"><?= $pg_no ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <?php if ($av): ?>
                      <img src="<?= e($av) ?>" alt="<?= e($pg->nama_lengkap) ?>" class="rounded-circle border flex-shrink-0 simas-photo-preview" data-preview-src="<?= e($av) ?>" data-preview-title="<?= e($pg->nama_lengkap) ?>" data-preview-sub="<?= e($pg->jabatan . ' — ' . $entity_title) ?>" title="Klik untuk melihat foto profil" style="width:34px;height:34px;object-fit:cover;">
                    <?php else: ?>
                      <span class="adm-avatar flex-shrink-0" style="width:34px;height:34px;font-size:0.72rem;"><?= e($ini) ?></span>
                    <?php endif; ?>
                    <span class="fw-bold text-dark adm-person-name"><?= e(format_nama_gelar($pg->nama_lengkap)) ?></span>
                  </div>
                </td>
                <td class="fw-semibold text-secondary"><?= e($pg->jabatan) ?></td>
                <td class="text-nowrap"><?= e($pg->no_hp ?: '-') ?></td>
                <td class="text-end text-nowrap">
                  <div class="d-inline-flex gap-1">
                    <button type="button" class="btn btn-outline-success adm-action-btn btn-edit-pg-pd"
                      data-id="<?= (int)$pg->id ?>"
                      data-jabatan="<?= e($pg->jabatan) ?>"
                      data-nama="<?= e($pg->nama_lengkap) ?>"
                      data-hp="<?= e($pg->no_hp) ?>"
                      data-urutan="<?= (int)$pg->urutan ?>" title="Edit Pengurus">
                      <i class="fa-solid fa-pen"></i>
                    </button>
                    <form action="<?= site_url('admin/pd-dmi/pengurus-hapus/' . (int)$pg->id) ?>" method="post" class="d-inline" data-confirm="Hapus pengurus &ldquo;<?= e($pg->nama_lengkap) ?>&rdquo; dari struktur?">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<!-- Kontrol Cepat Dewaman: Toggle ON/OFF Hubungi via WhatsApp (Publik) & PC DMI Kecamatan -->
<?php if ($cur_role === 'dewaman'):
  $pc_kab_on  = !empty($pc_kab_enabled);
  $pc_prov_on = !empty($pc_prov_enabled);
  $pub_wa_on  = !empty($pub_wa_enabled);
?>
<div class="adm-card mb-4" style="border-left:4px solid #1e293b !important; background:linear-gradient(135deg,#f8fafc,#ffffff);">
  <div class="adm-card-body py-2 px-3 d-grid gap-2 small">
    <!-- Baris 1: Toggle ON/OFF Hubungi via WhatsApp (Portal Publik PW & PD DMI) -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="badge bg-dark text-warning px-2 py-1"><i class="fa-solid fa-crown me-1"></i>Kontrol Dewaman</span>
        <span class="fw-bold text-dark"><i class="fa-brands fa-whatsapp text-success me-1"></i>Tombol &ldquo;Hubungi via WhatsApp&rdquo; (Portal Publik):</span>
        <span class="badge <?= $pub_wa_on ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
          <?= $pub_wa_on ? 'ON (Tampil di Publik)' : 'OFF (Disembunyikan)' ?>
        </span>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <form action="<?= site_url('admin/pd-dmi/wa-toggle/' . (int)$kab->id) ?>" method="post" class="d-inline">
          <?= csrf_field() ?>
          <input type="hidden" name="enabled" value="<?= $pub_wa_on ? '0' : '1' ?>">
          <button type="submit" class="btn btn-sm <?= $pub_wa_on ? 'btn-outline-danger' : 'btn-success' ?> py-1 px-3" style="font-size:0.76rem;">
            <i class="fa-solid <?= $pub_wa_on ? 'fa-toggle-off' : 'fa-toggle-on' ?> me-1"></i><?= $pub_wa_on ? 'Matikan Hubungi via WA' : 'Aktifkan Hubungi via WA' ?>
          </button>
        </form>
        <a href="<?= site_url('admin/fitur-akses?section=fitur&role=public') ?>" class="btn btn-adm-ghost btn-sm py-1 px-2" style="font-size:0.75rem;">
          <i class="fa-solid fa-sliders"></i>Semua Kontrol Publik
        </a>
      </div>
    </div>

    <?php if (!$is_prov_entity): ?>
    <!-- Baris 2: Toggle ON/OFF Daftar & Akses PC DMI Kecamatan -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="fw-bold text-dark"><i class="fa-solid fa-map-pin text-warning me-1"></i>Daftar &amp; Akses PC DMI Kecamatan:</span>
        <span class="badge <?= $pc_kab_on ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
          PD DMI Kota/Kab: <?= $pc_kab_on ? 'ON (Aktif)' : 'OFF (Nonaktif)' ?>
        </span>
        <span class="badge <?= $pc_prov_on ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
          Admin Prov.: <?= $pc_prov_on ? 'ON (Aktif)' : 'OFF (Nonaktif)' ?>
        </span>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <form action="<?= site_url('admin/pd-dmi/pc-toggle/' . (int)$kab->id) ?>" method="post" class="d-inline">
          <?= csrf_field() ?>
          <input type="hidden" name="target_role" value="admin_kabkota">
          <input type="hidden" name="enabled" value="<?= $pc_kab_on ? '0' : '1' ?>">
          <button type="submit" class="btn btn-sm <?= $pc_kab_on ? 'btn-outline-danger' : 'btn-success' ?> py-1 px-2" style="font-size:0.76rem;">
            <i class="fa-solid <?= $pc_kab_on ? 'fa-toggle-off' : 'fa-toggle-on' ?> me-1"></i><?= $pc_kab_on ? 'Matikan di PD DMI Kota' : 'Aktifkan di PD DMI Kota' ?>
          </button>
        </form>
        <form action="<?= site_url('admin/pd-dmi/pc-toggle/' . (int)$kab->id) ?>" method="post" class="d-inline">
          <?= csrf_field() ?>
          <input type="hidden" name="target_role" value="super_admin">
          <input type="hidden" name="enabled" value="<?= $pc_prov_on ? '0' : '1' ?>">
          <button type="submit" class="btn btn-sm <?= $pc_prov_on ? 'btn-outline-secondary' : 'btn-outline-success' ?> py-1 px-2" style="font-size:0.76rem;">
            <i class="fa-solid <?= $pc_prov_on ? 'fa-toggle-off' : 'fa-toggle-on' ?> me-1"></i><?= $pc_prov_on ? 'Matikan di Admin Prov.' : 'Aktifkan di Admin Prov.' ?>
          </button>
        </form>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<!-- 3. Arsip Berkas SK & (khusus Kab/Kota bila aktif di Dewaman) 4. Daftar PC DMI Kecamatan -->
<?php if ($show_pdd_sk || $can_pc_kec): ?>
<div class="row g-4">
  <!-- Arsip Berkas SK -->
  <?php if ($show_pdd_sk): ?>
  <div class="<?= $can_pc_kec ? 'col-lg-6' : 'col-12' ?>" id="tabSk">
    <div class="adm-card h-100">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-file-pdf text-danger"></i>Arsip Berkas SK (<?= count($sk_list) ?>)</h2>
        <button type="button" class="btn btn-adm-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalArsipSkPD">
          <i class="fa-solid fa-upload"></i>Unggah SK
        </button>
      </div>
      <div class="adm-card-body">
        <?php if (empty($sk_list)): ?>
          <div class="adm-empty py-4">
            <div class="small text-muted">Belum ada arsip PDF SK kepengurusan. Klik <strong>Unggah SK</strong> untuk menambahkan SK aktif maupun riwayat periode sebelumnya.</div>
          </div>
        <?php else: ?>
          <div class="d-grid gap-2">
            <?php foreach ($sk_list as $sk): ?>
              <div class="p-3 rounded-3 border bg-light d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                <div class="min-w-0 flex-grow-1">
                  <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                    <?php if ((int)$sk->is_current === 1): ?>
                      <span class="badge bg-success text-white">SK Aktif</span>
                    <?php else: ?>
                      <span class="badge badge-simas-slate">Arsip Lama</span>
                    <?php endif; ?>
                    <?php if (!empty($sk->periode_label)): ?><span class="badge-simas-id"><?= e($sk->periode_label) ?></span><?php endif; ?>
                  </div>
                  <div class="fw-bold text-dark"><?= e($sk->nomor_sk) ?></div>
                  <div class="text-muted" style="font-size:0.74rem;">
                    <?= $sk->tanggal_sk ? ('Tgl SK: ' . e(format_tanggal_indo($sk->tanggal_sk))) : '' ?>
                    <?= $sk->berlaku_sampai ? (' &bull; Berlaku s/d ' . e(format_tanggal_indo($sk->berlaku_sampai))) : '' ?>
                  </div>
                  <?php if (!empty($sk->keterangan)): ?><div class="text-secondary mt-1" style="font-size:0.75rem;"><?= e($sk->keterangan) ?></div><?php endif; ?>
                </div>
                <div class="d-inline-flex gap-1 flex-shrink-0">
                  <a href="<?= site_url('admin/pd-dmi/sk-unduh/' . (int)$sk->id) ?>" target="_blank" class="btn btn-outline-primary adm-action-btn" title="Lihat / Unduh SK">
                    <i class="fa-solid fa-download"></i>
                  </a>
                  <form action="<?= site_url('admin/pd-dmi/sk-hapus/' . (int)$sk->id) ?>" method="post" class="d-inline" data-confirm="Hapus arsip SK &ldquo;<?= e($sk->nomor_sk) ?>&rdquo;?">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($can_pc_kec): ?>
  <!-- Daftar PC DMI Kecamatan (Terkontrol ON/OFF oleh Dewaman) -->
  <div class="<?= $show_pdd_sk ? 'col-lg-6' : 'col-12' ?>" id="tabPc">
    <div class="adm-card h-100">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-map-pin text-warning"></i>Daftar PC DMI Kecamatan (<?= count($pc_list) ?>)</h2>
        <button type="button" class="btn btn-adm-primary btn-sm" id="btnTambahPcPD" data-bs-toggle="modal" data-bs-target="#modalPcPD">
          <i class="fa-solid fa-plus"></i>Tambah PC
        </button>
      </div>
      <div class="adm-card-body">
        <?php if (empty($pc_list)): ?>
          <div class="adm-empty py-4">
            <div class="small text-muted">Belum ada data PC DMI tingkat Kecamatan untuk <?= e($kab->nama) ?>. Klik <strong>Tambah PC</strong> untuk mencatat kepengurusan tingkat kecamatan.</div>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle small mb-0">
              <thead>
                <tr>
                  <th>Kecamatan</th>
                  <th>Ketua &amp; Kontak</th>
                  <th>Periode / Status</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($pc_list as $pc): ?>
                  <tr>
                    <td class="fw-bold text-dark">Kec. <?= e($pc->nama_kecamatan) ?></td>
                    <td>
                      <div class="adm-person-name fw-semibold text-dark"><?= e(format_nama_gelar($pc->nama_ketua)) ?></div>
                      <?php if (!empty($pc->no_hp)): ?><div class="text-muted" style="font-size:0.74rem;"><?= e($pc->no_hp) ?></div><?php endif; ?>
                    </td>
                    <td>
                      <?php if (!empty($pc->periode_label)): ?><div class="mb-1"><span class="badge-simas-id"><?= e($pc->periode_label) ?></span></div><?php endif; ?>
                      <?= Pd_dmi_model::badge_sk_status($pc->status_aktif) ?>
                    </td>
                    <td class="text-end text-nowrap">
                      <div class="d-inline-flex gap-1">
                        <button type="button" class="btn btn-outline-success adm-action-btn btn-edit-pc-pd"
                          data-id="<?= (int)$pc->id ?>"
                          data-kecid="<?= (int)$pc->kecamatan_id ?>"
                          data-namakec="<?= e($pc->nama_kecamatan) ?>"
                          data-ketua="<?= e($pc->nama_ketua) ?>"
                          data-hp="<?= e($pc->no_hp) ?>"
                          data-sk="<?= e($pc->nomor_sk) ?>"
                          data-periode="<?= e($pc->periode_label) ?>"
                          data-status="<?= e($pc->status_aktif) ?>"
                          data-alamat="<?= e($pc->alamat) ?>" title="Edit PC">
                          <i class="fa-solid fa-pen"></i>
                        </button>
                        <form action="<?= site_url('admin/pd-dmi/pc-hapus/' . (int)$pc->id) ?>" method="post" class="d-inline" data-confirm="Hapus data PC DMI Kec. <?= e($pc->nama_kecamatan) ?>?">
                          <?= csrf_field() ?>
                          <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- Modal Tambah / Edit Pengurus Struktur PW / PD DMI -->
<div class="modal fade" id="modalPengurusPD" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold" id="modalPgTitle"><i class="fa-solid fa-user-plus text-success me-2"></i>Tambah Pengurus <?= e($entity_prefix) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/pd-dmi/pengurus-simpan/' . (int)$kab->id) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="pgPdId" value="0">
        <div class="modal-body d-grid gap-3 small">
          <div>
            <label class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
            <input type="text" name="jabatan" id="pgPdJabatan" class="form-control form-control-sm" placeholder="Contoh: Ketua, Ketua Harian, Sekretaris, Bendahara, Ketua Departemen..." required>
          </div>
          <div>
            <label class="form-label fw-semibold">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
            <input type="text" name="nama_lengkap" id="pgPdNama" class="form-control form-control-sm" placeholder="Nama lengkap sesuai SK" required>
          </div>
          <div class="row g-2">
            <div class="col-8">
              <label class="form-label fw-semibold">No. HP / WhatsApp (Opsional)</label>
              <input type="text" name="no_hp" id="pgPdHp" class="form-control form-control-sm" placeholder="08xxxxxxxxxx">
            </div>
            <div class="col-4">
              <label class="form-label fw-semibold">Urutan Tampil</label>
              <input type="number" name="urutan" id="pgPdUrutan" class="form-control form-control-sm" min="1" value="<?= count($pengurus) + 1 ?>">
            </div>
          </div>
          <div>
            <label class="form-label fw-semibold">Foto Profil (Opsional, JPG/PNG, Maks. 500 KB)</label>
            <input type="file" name="foto" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
          </div>
        </div>
        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Pengurus</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Unggah Arsip SK -->
<div class="modal fade" id="modalArsipSkPD" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold"><i class="fa-solid fa-file-pdf text-danger me-2"></i>Unggah Arsip Berkas SK</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/pd-dmi/sk-simpan/' . (int)$kab->id) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body d-grid gap-3 small">
          <div class="row g-2">
            <div class="col-7">
              <label class="form-label fw-semibold">Nomor SK <span class="text-danger">*</span></label>
              <input type="text" name="nomor_sk" class="form-control form-control-sm" placeholder="SK-012/PW-DMI-KTG/..." required>
            </div>
            <div class="col-5">
              <label class="form-label fw-semibold">Periode</label>
              <input type="text" name="periode_label" class="form-control form-control-sm" placeholder="2023-2028">
            </div>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Tanggal SK</label>
              <input type="date" name="tanggal_sk" class="form-control form-control-sm">
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Berlaku Sampai</label>
              <input type="date" name="berlaku_sampai" class="form-control form-control-sm">
            </div>
          </div>
          <div>
            <label class="form-label fw-semibold">File SK (PDF / Scan JPG/PNG, Maks. 500 KB) <span class="text-danger">*</span></label>
            <input type="file" name="file_sk" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
          </div>
          <div>
            <label class="form-label fw-semibold">Keterangan (Opsional)</label>
            <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Contoh: SK Pelantikan Periode 2023-2028 / SK Pergantian Antar Waktu">
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_current" value="1" id="chkSkCurrent" checked>
            <label class="form-check-label fw-semibold" for="chkSkCurrent">Jadikan sebagai SK Kepengurusan Aktif</label>
          </div>
        </div>
        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-upload me-1"></i>Unggah SK</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if ($can_pc_kec): ?>
<!-- Modal Tambah / Edit PC DMI Kecamatan -->
<div class="modal fade" id="modalPcPD" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold" id="modalPcTitle"><i class="fa-solid fa-map-pin text-warning me-2"></i>Tambah PC DMI Kecamatan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/pd-dmi/pc-simpan/' . (int)$kab->id) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="pcPdId" value="0">
        <div class="modal-body d-grid gap-3 small">
          <div>
            <label class="form-label fw-semibold">Pilih Kecamatan (Master Wilayah)</label>
            <select name="kecamatan_id" id="pcPdKecId" class="form-select form-select-sm">
              <option value="">-- Pilih Kecamatan atau Ketik Manual di Bawah --</option>
              <?php foreach ($kecamatans as $kc): ?>
                <option value="<?= (int)$kc->id ?>" data-nama="<?= e($kc->nama) ?>"><?= e($kc->nama) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="form-label fw-semibold">Nama Kecamatan <span class="text-danger">*</span></label>
            <input type="text" name="nama_kecamatan" id="pcPdNamaKec" class="form-control form-control-sm" placeholder="Contoh: Jekan Raya" required>
          </div>
          <div class="row g-2">
            <div class="col-7">
              <label class="form-label fw-semibold">Nama Ketua PC DMI <span class="text-danger">*</span></label>
              <input type="text" name="nama_ketua" id="pcPdKetua" class="form-control form-control-sm" required>
            </div>
            <div class="col-5">
              <label class="form-label fw-semibold">No. HP / WA</label>
              <input type="text" name="no_hp" id="pcPdHp" class="form-control form-control-sm" placeholder="08xxxxxxxxxx">
            </div>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Periode</label>
              <input type="text" name="periode_label" id="pcPdPeriode" class="form-control form-control-sm" placeholder="2024-2029">
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Status Kepengurusan</label>
              <select name="status_aktif" id="pcPdStatus" class="form-select form-select-sm">
                <option value="aktif">Aktif</option>
                <option value="segera_habis">Segera Habis</option>
                <option value="kedaluwarsa">Kedaluwarsa</option>
                <option value="belum_lengkap">Belum Lengkap</option>
              </select>
            </div>
          </div>
          <div>
            <label class="form-label fw-semibold">Nomor SK PC (Opsional)</label>
            <input type="text" name="nomor_sk" id="pcPdSk" class="form-control form-control-sm">
          </div>
          <div>
            <label class="form-label fw-semibold">Alamat Sekretariat PC (Opsional)</label>
            <input type="text" name="alamat" id="pcPdAlamat" class="form-control form-control-sm">
          </div>
        </div>
        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan PC DMI</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<?php
$default_urutan = count($pengurus) + 1;
$page_script = '<script>
$(function() {
  $("#btnTambahPengurusPD").on("click", function() {
    $("#pgPdId").val("0");
    $("#pgPdJabatan, #pgPdNama, #pgPdHp").val("");
    $("#pgPdUrutan").val("' . $default_urutan . '");
    $("#modalPgTitle").html("<i class=\"fa-solid fa-user-plus text-success me-2\"></i>Tambah Pengurus ' . e($entity_prefix) . '");
  });

  $(document).on("click", ".btn-edit-pg-pd", function() {
    var $b = $(this);
    $("#pgPdId").val($b.data("id"));
    $("#pgPdJabatan").val($b.data("jabatan"));
    $("#pgPdNama").val($b.data("nama"));
    $("#pgPdHp").val($b.data("hp"));
    $("#pgPdUrutan").val($b.data("urutan"));
    $("#modalPgTitle").html("<i class=\"fa-solid fa-pen text-warning me-2\"></i>Edit Pengurus ' . e($entity_prefix) . '");
    new bootstrap.Modal(document.getElementById("modalPengurusPD")).show();
  });

  $("#pcPdKecId").on("change", function() {
    var nm = $(this).find("option:selected").data("nama");
    if (nm) $("#pcPdNamaKec").val(nm);
  });

  $("#btnTambahPcPD").on("click", function() {
    $("#pcPdId").val("0");
    $("#pcPdKecId, #pcPdNamaKec, #pcPdKetua, #pcPdHp, #pcPdPeriode, #pcPdSk, #pcPdAlamat").val("");
    $("#pcPdStatus").val("aktif");
    $("#modalPcTitle").html("<i class=\"fa-solid fa-map-pin text-warning me-2\"></i>Tambah PC DMI Kecamatan");
  });

  $(document).on("click", ".btn-edit-pc-pd", function() {
    var $b = $(this);
    $("#pcPdId").val($b.data("id"));
    $("#pcPdKecId").val($b.data("kecid") || "");
    $("#pcPdNamaKec").val($b.data("namakec"));
    $("#pcPdKetua").val($b.data("ketua"));
    $("#pcPdHp").val($b.data("hp"));
    $("#pcPdPeriode").val($b.data("periode"));
    $("#pcPdStatus").val($b.data("status") || "aktif");
    $("#pcPdSk").val($b.data("sk"));
    $("#pcPdAlamat").val($b.data("alamat"));
    $("#modalPcTitle").html("<i class=\"fa-solid fa-pen text-warning me-2\"></i>Edit PC DMI Kecamatan");
    new bootstrap.Modal(document.getElementById("modalPcPD")).show();
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
