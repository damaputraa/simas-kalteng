<?php
$is_kab         = ($current_user->role_slug === 'admin_kabkota');
$is_prov_entity = !empty($is_prov_entity);
$entity_name    = $is_prov_entity ? 'PW DMI Provinsi Kalimantan Tengah' : ($kabupaten ? ('PD DMI ' . $kabupaten->nama) : 'PD DMI Kab/Kota');
$back_url       = $is_prov_entity ? site_url('admin/pd-dmi/provinsi') : ($selected_id > 0 ? site_url('admin/pd-dmi/detail/' . (int)$selected_id) : site_url('admin/pd-dmi'));
$v = function($field, $default = '') use ($profil) {
    return ($profil && isset($profil->$field) && $profil->$field !== NULL) ? $profil->$field : $default;
};
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $is_prov_entity ? 'Edit Profil &amp; SK PW DMI Provinsi Kalimantan Tengah' : ($kabupaten ? ('Edit Profil PD DMI ' . e($kabupaten->nama)) : 'Tambah / Input Data PD DMI Kab/Kota') ?></h1>
    <p class="adm-page-sub"><?= e(ui_text('pddmi_form_sub', 'Lengkapi pimpinan harian, periode masa bakti & berkas SK kepengurusan, serta profil sekretariat.')) ?></p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= $back_url ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<form action="<?= site_url('admin/pd-dmi/simpan') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <?php if ($is_prov_entity): ?>
    <input type="hidden" name="is_provinsi" value="1">
    <input type="hidden" name="kabupaten_kota_id" value="0">
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-8">
      <!-- Wilayah & Pimpinan Harian -->
      <div class="adm-card mb-4">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-sitemap text-success"></i>1. Wilayah &amp; Pimpinan Harian</h2>
        </div>
        <div class="adm-card-body">
          <div class="row g-3 small">
            <div class="col-12">
              <label class="form-label fw-semibold"><?= $is_prov_entity ? 'Tingkat Wilayah' : 'Kabupaten / Kota' ?> <span class="text-danger">*</span></label>
              <?php if ($is_prov_entity): ?>
                <input type="text" class="form-control fw-semibold" value="PW DMI Provinsi Kalimantan Tengah" readonly>
              <?php elseif ($is_kab): ?>
                <input type="hidden" name="kabupaten_kota_id" value="<?= (int)$current_user->kabupaten_kota_id ?>">
                <input type="text" class="form-control" value="<?= e($current_user->kabupaten_nama) ?>" readonly>
              <?php else: ?>
                <select name="kabupaten_kota_id" class="form-select adm-select-search" data-search-placeholder="Ketik nama Kabupaten / Kota..." required>
                  <option value="">-- Pilih Kabupaten / Kota --</option>
                  <?php foreach ($kabupatens as $kb): ?>
                    <option value="<?= (int)$kb->id ?>" <?= ((int)$selected_id === (int)$kb->id) ? 'selected' : '' ?>><?= e($kb->nama) ?></option>
                  <?php endforeach; ?>
                </select>
              <?php endif; ?>
            </div>

            <div class="col-md-7">
              <label class="form-label fw-semibold">Nama Ketua <?= $is_prov_entity ? 'Umum PW DMI' : 'PD DMI' ?></label>
              <input type="text" name="nama_ketua" class="form-control" value="<?= e($v('nama_ketua')) ?>" placeholder="Contoh: KH. Ahmad ... / H. ...">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">No. HP / WhatsApp Ketua</label>
              <input type="text" name="hp_ketua" class="form-control" value="<?= e($v('hp_ketua')) ?>" placeholder="08xxxxxxxxxx">
            </div>

            <div class="col-md-7">
              <label class="form-label fw-semibold">Nama Ketua Harian (Opsional)</label>
              <input type="text" name="nama_ketua_harian" class="form-control" value="<?= e($v('nama_ketua_harian')) ?>" placeholder="Nama lengkap Ketua Harian">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">No. HP / WhatsApp Ketua Harian</label>
              <input type="text" name="hp_ketua_harian" class="form-control" value="<?= e($v('hp_ketua_harian')) ?>" placeholder="08xxxxxxxxxx">
            </div>

            <div class="col-md-7">
              <label class="form-label fw-semibold">Nama Sekretaris <?= $is_prov_entity ? 'PW DMI' : 'PD DMI' ?></label>
              <input type="text" name="nama_sekretaris" class="form-control" value="<?= e($v('nama_sekretaris')) ?>" placeholder="Nama lengkap Sekretaris">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">No. HP / WhatsApp Sekretaris</label>
              <input type="text" name="hp_sekretaris" class="form-control" value="<?= e($v('hp_sekretaris')) ?>" placeholder="08xxxxxxxxxx">
            </div>

            <div class="col-md-7">
              <label class="form-label fw-semibold">Nama Bendahara <?= $is_prov_entity ? 'PW DMI' : 'PD DMI' ?></label>
              <input type="text" name="nama_bendahara" class="form-control" value="<?= e($v('nama_bendahara')) ?>" placeholder="Nama lengkap Bendahara">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">No. HP / WhatsApp Bendahara</label>
              <input type="text" name="hp_bendahara" class="form-control" value="<?= e($v('hp_bendahara')) ?>" placeholder="08xxxxxxxxxx">
            </div>
          </div>
        </div>
      </div>

      <!-- Profil & Alamat Sekretariat -->
      <div class="adm-card">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-building text-primary"></i>2. Profil &amp; Alamat Sekretariat</h2>
        </div>
        <div class="adm-card-body">
          <div class="row g-3 small">
            <div class="col-12">
              <label class="form-label fw-semibold">Alamat Kantor / Sekretariat</label>
              <textarea name="alamat_sekretariat" rows="3" class="form-control" placeholder="Jl. ..., Kompleks Masjid Agung / Islamic Center ..."><?= e($v('alamat_sekretariat')) ?></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email Resmi</label>
              <input type="email" name="email" class="form-control" value="<?= e($v('email')) ?>" placeholder="pd.namakota@dmikalteng.com">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Kontak / Telepon Sekretariat</label>
              <input type="text" name="kontak_resmi" class="form-control" value="<?= e($v('kontak_resmi')) ?>" placeholder="0536 / 08xxxxxxxxxx">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Website (Opsional)</label>
              <input type="text" name="website" class="form-control" value="<?= e($v('website')) ?>" placeholder="https://...">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Media Sosial (Instagram / Facebook / YouTube)</label>
              <input type="text" name="media_sosial" class="form-control" value="<?= e($v('media_sosial')) ?>" placeholder="@pddmi.kota">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
              <textarea name="catatan" rows="2" class="form-control" placeholder="Keterangan musda, pelantikan, atau catatan kepengurusan..."><?= e($v('catatan')) ?></textarea>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right: Periode & SK Kepengurusan -->
    <div class="col-lg-4">
      <div class="adm-card sticky-lg-top" style="top:84px;">
        <div class="adm-card-head">
          <h2 class="adm-card-title"><i class="fa-solid fa-file-signature text-warning"></i>3. Periode &amp; SK Kepengurusan</h2>
        </div>
        <div class="adm-card-body d-grid gap-3 small">
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Tahun Mulai</label>
              <input type="number" name="periode_mulai" class="form-control form-control-sm" min="2000" max="2100" value="<?= e($v('periode_mulai')) ?>" placeholder="2023">
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Tahun Berakhir</label>
              <input type="number" name="periode_selesai" class="form-control form-control-sm" min="2000" max="2100" value="<?= e($v('periode_selesai')) ?>" placeholder="2028">
            </div>
          </div>
          <div>
            <label class="form-label fw-semibold">Label Periode (Opsional)</label>
            <input type="text" name="periode_label" class="form-control form-control-sm" value="<?= e($v('periode_label')) ?>" placeholder="Otomatis misal: 2023-2028">
          </div>
          <div>
            <label class="form-label fw-semibold">Nomor SK Kepengurusan</label>
            <input type="text" name="nomor_sk" class="form-control form-control-sm" value="<?= e($v('nomor_sk')) ?>" placeholder="SK-012/PW-DMI-KTG/...">
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Tanggal SK</label>
              <input type="date" name="tanggal_sk" class="form-control form-control-sm" value="<?= e($v('tanggal_sk')) ?>">
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Berlaku Sampai</label>
              <input type="date" name="berlaku_sampai" class="form-control form-control-sm" value="<?= e($v('berlaku_sampai')) ?>">
            </div>
          </div>
          <div class="p-3 rounded-3 border bg-light">
            <label class="form-label fw-semibold mb-1"><i class="fa-solid fa-file-pdf text-danger me-1"></i>Unggah Berkas SK (PDF / Scan)</label>
            <input type="file" name="sk_file" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png,.webp">
            <div class="form-text">Maks. 500 KB. Otomatis masuk ke Arsip SK aktif pada halaman Detail.</div>
            <?php if ($v('sk_file_path')): ?>
              <div class="mt-2">
                <a href="<?= site_url('admin/pd-dmi/sk-utama/' . (int)$selected_id) ?>" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                  <i class="fa-solid fa-eye me-1"></i>Lihat Berkas SK Saat Ini
                </a>
              </div>
            <?php endif; ?>
          </div>

          <div class="alert alert-info py-2 px-3 mb-0" style="font-size:0.76rem;">
            <i class="fa-solid fa-circle-info me-1"></i>
            Susunan lengkap <strong>Struktur Pengurus</strong> (Wakil Ketua, Bidang-bidang), <strong>Riwayat SK</strong>, dan <strong>PC DMI Kecamatan</strong> dapat dikelola langsung setelah menyimpan di halaman <strong>Detail PD DMI</strong>.
          </div>

          <div class="d-grid gap-2 pt-2 border-top">
            <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-floppy-disk"></i>Simpan Data <?= $is_prov_entity ? 'PW DMI Provinsi' : 'PD DMI' ?></button>
            <a href="<?= $back_url ?>" class="btn btn-adm-ghost btn-sm">Batal</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
