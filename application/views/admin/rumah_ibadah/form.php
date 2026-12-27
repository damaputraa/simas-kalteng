<?php
$v = function($field, $default = '') use ($is_edit, $record) {
    $posted = set_value($field);
    if ($posted !== '') return $posted;
    return ($is_edit && isset($record->$field)) ? $record->$field : $default;
};
$sv = function($field, $default = '') use ($sensitif) {
    $posted = isset($_POST[$field]) ? $_POST[$field] : NULL;
    if ($posted !== NULL) return $posted;
    return ($sensitif && isset($sensitif->$field)) ? $sensitif->$field : $default;
};

$is_super   = is_prov_admin($current_user->role_slug);
$is_kab     = ($current_user->role_slug === 'admin_kabkota');
$is_masjid  = ($current_user->role_slug === 'admin_masjid');
$basic_only = !$is_masjid; // Admin Kab/Kota & Admin Prov. hanya mengisi Tahap 1 (Identitas Dasar)
$lock_kab   = ($is_kab || ($is_masjid && $is_edit));
$sel_jenis  = $v('jenis', isset($default_jenis) ? $default_jenis : 'Masjid');
$sel_kab    = $is_kab
    ? (int)$current_user->kabupaten_kota_id
    : (($is_masjid && $is_edit) ? (int)$record->kabupaten_kota_id : (int)$v('kabupaten_kota_id', 0));
$sel_kec    = (int)$v('kecamatan_id', 0);
$sel_kel    = (int)$v('kelurahan_id', 0);
$sel_fas    = ($is_edit && !empty($record->fasilitas_ids)) ? $record->fasilitas_ids : array();
$has_photos = ($is_edit && !empty($record->fotos));
$has_sk_doc = ($sensitif && !empty($sensitif->file_sk_takmir));
$verif_locked = ($is_edit && in_array($record->status_verifikasi, array('disetujui', 'ditolak'), TRUE));
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">
      <?php if ($basic_only): ?>
        <?= $is_edit ? 'Edit Identitas Dasar Masjid / Mushalla' : 'Daftarkan Masjid / Mushalla Baru' ?>
      <?php else: ?>
        Lengkapi Profil &amp; Legalitas Masjid / Mushalla
      <?php endif; ?>
    </h1>
    <p class="adm-page-sub">
      <?php if ($basic_only): ?>
        Isi identitas dasar &amp; wilayah administratif Masjid/Mushalla. Kode Registrasi DMI dibuat <strong>otomatis</strong> oleh sistem, sedangkan <strong>Tahap 2&ndash;6</strong> akan dilengkapi oleh Pengurus Masjid pada akun masing-masing.
      <?php else: ?>
        Seluruh data pada <strong>Tahap 2 s/d 6</strong> (Titik Koordinat Lokasi, Data Fisik &amp; Kontak, Fasilitas, Rekening &amp; Legalitas, serta Foto Masjid) <strong>wajib dilengkapi</strong> oleh Pengurus Masjid.
      <?php endif; ?>
    </p>
  </div>
  <div class="adm-page-actions">
    <?php if ($basic_only && !$is_edit && feature_enabled('ri_import_excel', $current_user->role_slug)): ?>
      <a href="<?= site_url('admin/rumah-ibadah/template-excel') ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-excel text-success"></i>Template Excel</a>
    <?php endif; ?>
    <a href="<?= $is_masjid ? site_url('admin/masjid-saya') : site_url('admin/rumah-ibadah') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<?php if ($is_masjid): ?>
  <div class="alert alert-warning border-0 rounded-3 small mb-4 d-flex align-items-start gap-2">
    <i class="fa-solid fa-clipboard-list fs-5 mt-1 text-warning"></i>
    <div>
      <div class="fw-bold text-dark">Kewajiban Pengisian Data Pengurus Masjid (Tahap 2&ndash;6)</div>
      <div>Pastikan seluruh bagian bertanda bintang merah (<span class="text-danger fw-bold">*</span>) pada <strong>Tahap 2 (Koordinat Peta)</strong>, <strong>Tahap 3 (Fisik &amp; Kontak)</strong>, <strong>Tahap 4 (Minimal 1 Fasilitas)</strong>, <strong>Tahap 5 (Rekening &amp; Legalitas)</strong>, dan <strong>Tahap 6 (Minimal 1 Foto Masjid)</strong> telah terisi lengkap.</div>
    </div>
  </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger border-0 rounded-3 small mb-4">
    <div class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Periksa kembali isian formulir:</div>
    <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<form id="formRumahIbadah" action="<?= $is_edit ? site_url('admin/rumah-ibadah/edit/' . (int)$record->id) : site_url('admin/rumah-ibadah/tambah') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="row g-4">
    <div class="col-lg-8">
      <!-- 1. Identitas & Wilayah (Selalu tampil untuk semua role) -->
      <div class="card mb-4" id="secIdentitas">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h2 class="h6 fw-bold mb-0">1. Identitas &amp; Wilayah Administratif</h2>
          <span class="small text-muted">Wajib diisi (<span class="text-danger">*</span>)</span>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-sm-6">
              <label for="inpJenis" class="form-label small">Jenis <span class="text-danger">*</span></label>
              <select name="jenis" id="inpJenis" class="form-select" required>
                <option value="Masjid" <?= ($sel_jenis === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
                <option value="Mushalla" <?= ($sel_jenis === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
              </select>
            </div>
            <div class="col-sm-6">
              <label for="inpTipologi" class="form-label small">Tipologi <span class="text-danger">*</span></label>
              <?php $sel_tip_val = (string)$v('tipologi_id'); $old_tip_custom = (string)$this->input->post('tipologi_custom'); ?>
              <select name="tipologi_id" id="inpTipologi" class="form-select" required>
                <option value="">-- Pilih Tipologi --</option>
                <?php foreach ($tipologis as $t): ?>
                  <option value="<?= (int)$t->id ?>" data-jenis="<?= e($t->jenis) ?>" <?= ($sel_tip_val === (string)(int)$t->id) ? 'selected' : '' ?>><?= e($t->nama) ?></option>
                <?php endforeach; ?>
                <option value="__manual__" <?= ($sel_tip_val === '__manual__') ? 'selected' : '' ?>>Lainnya (Ketik Tipologi Manual)...</option>
              </select>
              <div id="wrapTipologiCustom" class="mt-2 <?= ($sel_tip_val === '__manual__') ? '' : 'd-none' ?>">
                <input type="text" name="tipologi_custom" id="inpTipologiCustom" class="form-control form-control-sm" maxlength="100" value="<?= e($old_tip_custom) ?>" placeholder="Ketik jenis tipologi baru secara manual...">
                <div class="form-text">Contoh: Masjid Komplek / Masjid Pondok Pesantren / Mushalla Pasar</div>
              </div>
            </div>

            <div class="col-md-9">
              <label for="inpNama" class="form-label small">Nama Masjid / Mushalla <span class="text-danger">*</span></label>
              <input type="text" name="nama" id="inpNama" class="form-control" value="<?= e($v('nama')) ?>" placeholder="Contoh: Masjid Agung Kubah Kecubung" required>
            </div>
            <div class="col-md-3">
              <label for="inpTahun" class="form-label small">Tahun Berdiri</label>
              <input type="number" name="tahun_berdiri" id="inpTahun" class="form-control" min="1500" max="<?= date('Y') ?>" value="<?= e($v('tahun_berdiri')) ?>" placeholder="<?= date('Y') ?>">
            </div>

            <div class="col-12">
              <label for="inpAlamat" class="form-label small">Alamat Lengkap (Jalan / No) <span class="text-danger">*</span></label>
              <input type="text" name="alamat" id="inpAlamat" class="form-control" value="<?= e($v('alamat')) ?>" placeholder="Jl. ..., No. ..." required>
            </div>

            <div class="col-md-4">
              <label for="formKab" class="form-label small">Kabupaten / Kota <span class="text-danger">*</span></label>
              <select name="kabupaten_kota_id" id="formKab" class="form-select" <?= $lock_kab ? 'disabled' : '' ?> required>
                <?php if (!$lock_kab): ?><option value="">-- Pilih Kab/Kota --</option><?php endif; ?>
                <?php foreach ($kabupatens as $k): ?>
                  <option value="<?= (int)$k->id ?>" data-lat="<?= e($k->latitude) ?>" data-lng="<?= e($k->longitude) ?>" <?= ($sel_kab === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option>
                <?php endforeach; ?>
              </select>
              <?php if ($lock_kab): ?><input type="hidden" name="kabupaten_kota_id" value="<?= $sel_kab ?>"><?php endif; ?>
            </div>
            <div class="col-md-4">
              <label for="formKec" class="form-label small">Kecamatan <span class="text-danger">*</span></label>
              <select name="kecamatan_id" id="formKec" class="form-select" data-selected="<?= $sel_kec ?>" required><option value="">-- Pilih Kecamatan --</option></select>
            </div>
            <div class="col-md-4">
              <label for="formKel" class="form-label small">Kelurahan / Desa <span class="text-danger">*</span></label>
              <select name="kelurahan_id" id="formKel" class="form-select" data-selected="<?= $sel_kel ?>" required><option value="">-- Pilih Kel/Desa --</option></select>
            </div>

            <div class="col-6"><label class="form-label small">RT / RW</label><input type="text" name="rt_rw" class="form-control" value="<?= e($v('rt_rw')) ?>" placeholder="001/002"></div>
            <div class="col-6"><label class="form-label small">Kode Pos</label><input type="text" name="kode_pos" class="form-control" value="<?= e($v('kode_pos')) ?>" placeholder="73111"></div>
          </div>
        </div>
      </div>

      <?php if (!$basic_only): ?>
      <!-- ==================== TAHAP 2 - 6 (WAJIB DIISI DI AKUN PENGURUS MASJID) ==================== -->

      <!-- 2. Peta Koordinat + Pencarian Lokasi -->
      <div class="card mb-4" id="secPeta">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h2 class="h6 fw-bold mb-0">2. Titik Koordinat Lokasi <span class="text-danger">*</span></h2>
            <small class="text-muted">Cari alamat/lokasi di bawah, klik pada peta, seret pin, atau gunakan GPS Anda</small>
          </div>
          <button type="button" id="btnUseMyLocation" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-location-crosshairs me-1"></i>Lokasi GPS Saya</button>
        </div>
        <div class="card-body">
          <!-- Fitur Pencarian Lokasi di Peta -->
          <div class="mb-3">
            <label for="inpMapSearch" class="form-label small fw-semibold mb-1"><i class="fa-solid fa-magnifying-glass-location text-success me-1"></i>Cari Lokasi / Alamat di Peta</label>
            <div class="input-group input-group-sm">
              <input type="text" id="inpMapSearch" class="form-control" placeholder="Ketik nama masjid, nama jalan, kelurahan, atau kecamatan di Kalteng..." autocomplete="off">
              <button type="button" id="btnMapSearch" class="btn btn-adm-primary px-3"><i class="fa-solid fa-magnifying-glass me-1"></i>Cari Lokasi</button>
            </div>
            <div id="mapSearchStatus" class="small text-muted mt-1 d-none"></div>
            <div id="mapSearchResults" class="adm-map-search-results mt-2 d-none"></div>
          </div>

          <div id="mapPicker" class="simas-map-picker mb-3"></div>
          <div class="row g-2">
            <div class="col-sm-6">
              <label for="inpLat" class="form-label small">Latitude <span class="text-danger">*</span></label>
              <input type="text" name="latitude" id="inpLat" class="form-control font-monospace" value="<?= e($v('latitude')) ?>" placeholder="Contoh: -2.2136000" required>
            </div>
            <div class="col-sm-6">
              <label for="inpLng" class="form-label small">Longitude <span class="text-danger">*</span></label>
              <input type="text" name="longitude" id="inpLng" class="form-control font-monospace" value="<?= e($v('longitude')) ?>" placeholder="Contoh: 113.9108000" required>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. Fisik, Kondisi & SDM -->
      <div class="card mb-4" id="secFisik">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h2 class="h6 fw-bold mb-0">3. Data Fisik, Kondisi Bangunan &amp; Kontak Publik <span class="text-danger">*</span></h2>
          <span class="small text-muted">Wajib diisi (<span class="text-danger">*</span>)</span>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-sm-3">
              <label class="form-label small">Luas Tanah (m&sup2;) <span class="text-danger">*</span></label>
              <input type="number" step="0.01" min="1" name="luas_tanah" class="form-control" value="<?= e($v('luas_tanah', '')) ?>" required>
            </div>
            <div class="col-sm-3">
              <label class="form-label small">Luas Bangunan (m&sup2;) <span class="text-danger">*</span></label>
              <input type="number" step="0.01" min="1" name="luas_bangunan" class="form-control" value="<?= e($v('luas_bangunan', '')) ?>" required>
            </div>
            <div class="col-sm-3">
              <label class="form-label small">Daya Tampung <span class="text-danger">*</span></label>
              <input type="number" min="1" name="daya_tampung" class="form-control" value="<?= e($v('daya_tampung', '')) ?>" required>
            </div>
            <div class="col-sm-3">
              <label class="form-label small">Kondisi Fisik <span class="text-danger">*</span></label>
              <select name="kondisi_fisik" class="form-select" required>
                <?php foreach (array('Layak', 'Renovasi Ringan', 'Rusak Berat') as $kf): ?>
                  <option value="<?= $kf ?>" <?= ($v('kondisi_fisik', 'Layak') === $kf) ? 'selected' : '' ?>><?= $kf ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label small">Status Tanah <span class="text-danger">*</span></label>
              <select name="status_tanah_id" class="form-select" required>
                <option value="">-- Pilih Status Tanah --</option>
                <?php foreach ($status_tanah as $st): ?><option value="<?= (int)$st->id ?>" <?= ((int)$v('status_tanah_id') === (int)$st->id) ? 'selected' : '' ?>><?= e($st->nama) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6"><label class="form-label small">No. Sertifikat / AIW</label><input type="text" name="no_sertifikat_tanah" class="form-control" value="<?= e($v('no_sertifikat_tanah')) ?>"></div>

            <div class="col-6 col-sm-4 col-md-3"><label class="form-label small">Pengurus <span class="text-danger">*</span></label><input type="number" min="1" name="jumlah_pengurus" class="form-control" value="<?= e($v('jumlah_pengurus', '1')) ?>" required></div>
            <div class="col-6 col-sm-4 col-md-3"><label class="form-label small">Imam Tetap</label><input type="number" min="0" name="jumlah_imam" class="form-control" value="<?= e($v('jumlah_imam', '0')) ?>"></div>
            <div class="col-6 col-sm-4 col-md-3"><label class="form-label small">Imam Pengganti</label><input type="number" min="0" name="jumlah_imam_pengganti" class="form-control" value="<?= e($v('jumlah_imam_pengganti', '0')) ?>"></div>
            <div class="col-6 col-sm-4 col-md-3"><label class="form-label small">Khatib</label><input type="number" min="0" name="jumlah_khatib" class="form-control" value="<?= e($v('jumlah_khatib', '0')) ?>"></div>
            <div class="col-4 col-md-4"><label class="form-label small">Muadzin</label><input type="number" min="0" name="jumlah_muadzin" class="form-control" value="<?= e($v('jumlah_muadzin', '0')) ?>"></div>
            <div class="col-4 col-md-4"><label class="form-label small">Marbot / Kaum</label><input type="number" min="0" name="jumlah_marbot" class="form-control" value="<?= e($v('jumlah_marbot', '0')) ?>"></div>
            <div class="col-4 col-md-4"><label class="form-label small">Remaja Masjid</label><input type="number" min="0" name="jumlah_remaja_masjid" class="form-control" value="<?= e($v('jumlah_remaja_masjid', '0')) ?>"></div>

            <div class="col-md-4"><label class="form-label small">Ketua Takmir <span class="text-danger">*</span></label><input type="text" name="nama_ketua_takmir" class="form-control" value="<?= e($v('nama_ketua_takmir')) ?>" required></div>
            <div class="col-md-4"><label class="form-label small">Telepon Publik <span class="text-danger">*</span></label><input type="text" name="no_telp" class="form-control" value="<?= e($v('no_telp')) ?>" placeholder="08xxxxxxxxxx" required></div>
            <div class="col-md-4"><label class="form-label small">Email Publik</label><input type="email" name="email" class="form-control" value="<?= e($v('email')) ?>"></div>
            <div class="col-md-6"><label class="form-label small">Website</label><input type="text" name="website" class="form-control" value="<?= e($v('website')) ?>" placeholder="https://..."></div>
            <div class="col-md-6"><label class="form-label small">Media Sosial (IG / YouTube / FB)</label><input type="text" name="media_sosial" class="form-control" value="<?= e($v('media_sosial')) ?>" placeholder="@masjid_kalteng"></div>

            <div class="col-12"><label class="form-label small">Sejarah / Gambaran Singkat <span class="text-danger">*</span></label><textarea name="sejarah_singkat" rows="3" class="form-control" placeholder="Tuliskan sejarah singkat atau gambaran umum masjid/mushalla..." required><?= e($v('sejarah_singkat')) ?></textarea></div>
            <div class="col-12"><label class="form-label small">Kegiatan Rutin <span class="text-danger">*</span></label><textarea name="kegiatan_rutin" rows="2" class="form-control" placeholder="Contoh: Pengajian rutin malam Jumat, TPA/TPQ sore, Majelis Taklim..." required><?= e($v('kegiatan_rutin')) ?></textarea></div>
            <div class="col-12">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="tampilkan_kas_publik" value="1" id="chkKasPub" <?= ((int)$v('tampilkan_kas_publik', 1) === 1) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="chkKasPub">Tampilkan ringkasan saldo Buku Kas Masjid secara transparan di halaman publik</label>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Fasilitas (Wajib pilih minimal 1) -->
      <div class="card mb-4" id="secFasilitas">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h2 class="h6 fw-bold mb-0">4. Sarana &amp; Fasilitas <span class="text-danger">*</span></h2>
          <span class="small text-muted">Wajib pilih minimal 1 fasilitas</span>
        </div>
        <div class="card-body">
          <div class="row g-2" id="fasilitasBox">
            <?php foreach ($fasilitas as $fas): ?>
              <div class="col-sm-6 col-md-4">
                <label class="simas-facility-pill w-100" style="cursor:pointer;">
                  <input class="form-check-input me-1 chk-fasilitas" type="checkbox" name="fasilitas[]" value="<?= (int)$fas->id ?>" <?= in_array((int)$fas->id, $sel_fas, TRUE) ? 'checked' : '' ?>>
                  <i class="<?= e($fas->ikon) ?>"></i><span class="small"><?= e($fas->nama) ?></span>
                </label>
              </div>
            <?php endforeach; ?>
          </div>
          <div id="fasilitasErr" class="text-danger small mt-2 d-none"><i class="fa-solid fa-circle-exclamation me-1"></i>Pilih minimal 1 sarana/fasilitas masjid.</div>
        </div>
      </div>

      <?php if (!empty($can_sens)): ?>
      <!-- 5. Data Sensitif & Legalitas -->
      <div class="card mb-4 border-warning" id="secSensitif">
        <div class="card-header bg-warning-subtle d-flex justify-content-between align-items-center">
          <h2 class="adm-card-title" style="color:#78350f;"><i class="fa-solid fa-lock"></i>5. Data Sensitif, Rekening &amp; Dokumen Legalitas <span class="text-danger">*</span></h2>
          <span class="badge bg-dark text-warning">Privat</span>
        </div>
        <div class="card-body">
          <p class="small text-muted mb-3">Disimpan terpisah dan <strong>TIDAK ditampilkan</strong> ke publik. Hanya dapat dilihat oleh Admin Masjid pemilik dan Admin Prov. (PW DMI) untuk validasi &amp; pencairan bantuan.</p>
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label small">Nama Bank <span class="text-danger">*</span></label><input type="text" name="nama_bank" class="form-control form-control-sm" value="<?= e($sv('nama_bank')) ?>" placeholder="Bank Kalteng Syariah / BSI" required></div>
            <div class="col-md-4"><label class="form-label small">Nomor Rekening Resmi Masjid <span class="text-danger">*</span></label><input type="text" name="nomor_rekening" class="form-control form-control-sm font-monospace" value="<?= e($sv('nomor_rekening')) ?>" required></div>
            <div class="col-md-4"><label class="form-label small">Atas Nama Rekening <span class="text-danger">*</span></label><input type="text" name="atas_nama_rekening" class="form-control form-control-sm" value="<?= e($sv('atas_nama_rekening')) ?>" required></div>
            <div class="col-md-6"><label class="form-label small">Nomor SK Kepengurusan / Takmir <span class="text-danger">*</span></label><input type="text" name="no_sk_takmir" class="form-control form-control-sm" value="<?= e($sv('no_sk_takmir')) ?>" required></div>
            <div class="col-md-6"><label class="form-label small">Kontak Privat Bendahara / Ketua <span class="text-danger">*</span></label><input type="text" name="kontak_privat" class="form-control form-control-sm" value="<?= e($sv('kontak_privat')) ?>" placeholder="08xxxxxxxxxx" required></div>
            <div class="col-md-6">
              <label class="form-label small">Upload Scan SK Takmir (PDF/JPG/PNG) <?= $has_sk_doc ? '' : '<span class="text-danger">*</span>' ?></label>
              <input type="file" name="file_sk_takmir" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" <?= $has_sk_doc ? '' : 'required' ?>>
              <?php if ($has_sk_doc): ?><div class="form-text text-success"><i class="fa-solid fa-check me-1"></i>Berkas SK sudah tersimpan (unggah ulang jika ingin mengganti)</div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <label class="form-label small">Upload Scan Sertifikat Tanah / AIW (PDF/JPG/PNG)</label>
              <input type="file" name="file_sertifikat_tanah" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
              <?php if ($sensitif && !empty($sensitif->file_sertifikat_tanah)): ?><div class="form-text text-success"><i class="fa-solid fa-check me-1"></i>Berkas Sertifikat sudah tersimpan</div><?php endif; ?>
            </div>
            <div class="col-12"><label class="form-label small">Catatan Internal</label><textarea name="catatan_internal" rows="2" class="form-control form-control-sm"><?= e($sv('catatan_internal')) ?></textarea></div>
          </div>
        </div>
      </div>
      <?php endif; ?>
      <?php endif; // end !$basic_only ?>
    </div>

    <!-- Right Rail -->
    <div class="col-lg-4">
      <div class="sticky-lg-top" style="top: 82px;">
        <?php if ($basic_only): ?>
          <div class="card mb-3 border-info">
            <div class="card-header bg-info-subtle"><h2 class="h6 fw-bold mb-0 text-primary-emphasis"><i class="fa-solid fa-circle-info me-2"></i>Pengisian Bertahap</h2></div>
            <div class="card-body small text-secondary">
              <p class="mb-2"><strong>Akun <?= $is_kab ? 'PD DMI Kab/Kota' : 'Admin Prov. (PW DMI)' ?></strong> hanya mengisi <strong>Tahap 1 (Identitas &amp; Wilayah Dasar)</strong>:</p>
              <ul class="ps-3 mb-2">
                <li>Kode Registrasi DMI dibuat <strong>otomatis</strong> oleh sistem.</li>
                <li>Tahap 2&ndash;6 (Koordinat Peta, Fisik, Fasilitas, Rekening/Legalitas &amp; Foto Masjid) <strong>wajib dilengkapi</strong> oleh Pengurus Masjid pada akun Masjid masing-masing.</li>
              </ul>
              <p class="mb-0">Setelah disimpan, kirimkan <strong>Link Pembuatan Akun</strong> ke pengurus agar mereka segera melengkapi data Tahap 2&ndash;6.</p>
            </div>
          </div>
        <?php else: ?>
          <div class="card mb-3 d-none d-lg-block">
            <div class="card-body p-2">
              <div class="adm-section-nav">
                <a href="#secIdentitas" class="active"><i class="fa-solid fa-1 fa-fw"></i>Identitas &amp; Wilayah</a>
                <a href="#secPeta"><i class="fa-solid fa-2 fa-fw"></i>Koordinat Peta *</a>
                <a href="#secFisik"><i class="fa-solid fa-3 fa-fw"></i>Fisik &amp; Kondisi *</a>
                <a href="#secFasilitas"><i class="fa-solid fa-4 fa-fw"></i>Fasilitas *</a>
                <a href="#secSensitif"><i class="fa-solid fa-5 fa-fw"></i>Rekening &amp; Legalitas *</a>
                <a href="#secFoto"><i class="fa-solid fa-6 fa-fw"></i>Unggah Foto Masjid *</a>
              </div>
            </div>
          </div>

          <div class="card mb-3" id="secFoto">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h2 class="h6 fw-bold mb-0">6. Unggah Foto Masjid, bisa lebih dari 1 <?= $has_photos ? '' : '<span class="text-danger">*</span>' ?></h2>
            </div>
            <div class="card-body">
              <label for="inpFotos" class="adm-dropzone d-block mb-2" id="fotoDropzone">
                <i class="fa-solid fa-cloud-arrow-up fa-lg mb-2" style="color:var(--adm-brand);"></i>
                <div class="fw-semibold small">Klik atau seret foto masjid ke sini (bisa lebih dari 1)</div>
                <div class="text-muted" style="font-size:0.74rem;">JPG, PNG, WEBP &bull; maks 500 KB/foto</div>
              </label>
              <input type="file" name="fotos[]" id="inpFotos" class="d-none" accept="image/jpeg,image/png,image/webp" multiple>
              <?php if ($has_photos): ?>
                <div class="small text-success mb-1"><i class="fa-solid fa-circle-check me-1"></i>Sudah ada <strong><?= count($record->fotos) ?></strong> foto masjid tersimpan.</div>
              <?php else: ?>
                <div id="fotoReqHint" class="small text-danger"><i class="fa-solid fa-asterisk me-1"></i>Wajib unggah minimal 1 foto masjid/mushalla.</div>
              <?php endif; ?>
              <div id="previewUploadFotos" class="row g-2 mt-1"></div>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($is_super): ?>
          <div class="card mb-3">
            <div class="card-header"><h2 class="h6 fw-bold mb-0">Publikasi (Admin Prov. PW DMI)</h2></div>
            <div class="card-body">
              <div class="mb-3">
                <label class="form-label small">Status Verifikasi</label>
                <?php $st_val = $v('status_verifikasi', 'disetujui'); ?>
                <?php if ($verif_locked): ?>
                  <div class="p-2 rounded-3 border bg-light small d-flex align-items-center justify-content-between">
                    <?= badge_verifikasi($record->status_verifikasi) ?>
                    <span class="text-muted"><i class="fa-solid fa-lock me-1"></i>Terkunci</span>
                  </div>
                  <input type="hidden" name="status_verifikasi" value="<?= e($record->status_verifikasi) ?>">
                <?php else: ?>
                  <select name="status_verifikasi" class="form-select form-select-sm">
                    <option value="disetujui" <?= ($st_val === 'disetujui') ? 'selected' : '' ?>>Terverifikasi (Tampil Publik)</option>
                    <option value="menunggu" <?= ($st_val === 'menunggu') ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                    <option value="ditolak" <?= ($st_val === 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
                  </select>
                <?php endif; ?>
              </div>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_unggulan" value="1" id="chkUnggulan" <?= ((int)$v('is_unggulan', 0) === 1) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="chkUnggulan">Tandai sebagai Unggulan Beranda</label>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <div class="card">
          <div class="card-body d-grid gap-2">
            <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-check me-2"></i><?= $is_edit ? 'Simpan Perubahan' : 'Daftarkan Masjid / Mushalla' ?></button>
            <a href="<?= $is_masjid ? site_url('admin/masjid-saya') : site_url('admin/rumah-ibadah') ?>" class="btn btn-adm-ghost btn-sm">Batal</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<?php if (!$basic_only && $is_edit && !empty($record->fotos)): ?>
  <div class="card mt-4">
    <div class="card-header"><h2 class="h6 fw-bold mb-0">Galeri Foto Masjid Tersimpan (<?= count($record->fotos) ?>)</h2></div>
    <div class="card-body">
      <div class="row g-3">
        <?php foreach ($record->fotos as $ft): ?>
          <div class="col-6 col-md-4 col-xl-3">
            <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column">
              <img src="<?= e(foto_url($ft->file_path)) ?>" style="height:135px;width:100%;object-fit:cover;" alt="">
              <div class="p-2 small flex-grow-1">
                <?php if ((int)$ft->is_primary === 1): ?><span class="badge badge-simas-emerald mb-1">Foto Utama</span><?php endif; ?>
                <div class="text-muted text-truncate"><?= e($ft->caption ?: basename($ft->file_path)) ?></div>
              </div>
              <div class="p-2 border-top d-flex gap-1 bg-light">
                <?php if ((int)$ft->is_primary !== 1): ?>
                  <form action="<?= site_url('admin/rumah-ibadah/foto-utama/' . (int)$ft->id) ?>" method="post" class="flex-grow-1">
                    <?= csrf_field() ?><button type="submit" class="btn btn-adm-ghost btn-sm w-100 py-0" style="font-size:0.75rem;">Jadikan Utama</button>
                  </form>
                <?php endif; ?>
                <form action="<?= site_url('admin/rumah-ibadah/foto-hapus/' . (int)$ft->id) ?>" method="post" data-confirm="Hapus foto ini secara permanen?">
                  <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php
$map_script = '';
if (!$basic_only) {
    $map_script = '
  var map = L.map("mapPicker").setView([' . json_encode($map_lat) . ', ' . json_encode($map_lng) . '], ' . json_encode($map_zoom) . ');
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { maxZoom: 19, attribution: "&copy; OpenStreetMap" }).addTo(map);
  var marker = null;
  function setMarker(lat, lng, pan, zoomLevel) {
    lat = parseFloat(lat); lng = parseFloat(lng);
    if (isNaN(lat) || isNaN(lng)) return;
    $("#inpLat").val(lat.toFixed(7)); $("#inpLng").val(lng.toFixed(7));
    if (!marker) {
      marker = L.marker([lat, lng], { draggable: true }).addTo(map);
      marker.on("dragend", function(ev) { var pos = ev.target.getLatLng(); $("#inpLat").val(pos.lat.toFixed(7)); $("#inpLng").val(pos.lng.toFixed(7)); });
    } else { marker.setLatLng([lat, lng]); }
    if (pan) map.flyTo([lat, lng], zoomLevel || Math.max(map.getZoom(), 15));
  }
  if ($("#inpLat").val() && $("#inpLng").val()) setMarker($("#inpLat").val(), $("#inpLng").val(), false);
  map.on("click", function(e) { setMarker(e.latlng.lat, e.latlng.lng, false); });
  $("#inpLat, #inpLng").on("change", function() { setMarker($("#inpLat").val(), $("#inpLng").val(), true); });
  $("#btnUseMyLocation").on("click", function() {
    if (!navigator.geolocation) return;
    navigator.geolocation.getCurrentPosition(function(pos) { setMarker(pos.coords.latitude, pos.coords.longitude, true, 16); });
  });

  // Fitur Pencarian Lokasi / Alamat di Peta
  function renderMapSearchResults(items) {
    var $res = $("#mapSearchResults").empty();
    var $st  = $("#mapSearchStatus");
    if (!items || !items.length) {
      $res.addClass("d-none");
      $st.removeClass("d-none").html("<i class=\"fa-solid fa-circle-info me-1\"></i>Lokasi tidak ditemukan. Coba ketik nama jalan, kelurahan, atau kecamatan yang lebih umum.");
      return;
    }
    $st.addClass("d-none");
    for (var i = 0; i < items.length; i++) {
      (function(it) {
        var badge = it.source === "wilayah" ? "<span class=\"badge bg-light text-secondary border ms-1\">Wilayah Kalteng</span>" : "<span class=\"badge bg-success-subtle text-success ms-1\">Peta OSM</span>";
        var $btn = $("<button type=\"button\" class=\"adm-map-search-item\"></button>");
        $btn.html("<i class=\"fa-solid fa-location-dot text-danger me-2\"></i>" + SimasApp.escapeHtml(it.name) + badge);
        $btn.on("click", function() {
          setMarker(it.lat, it.lng, true, it.source === "wilayah" ? 13 : 16);
          $res.addClass("d-none");
          $st.removeClass("d-none").html("<i class=\"fa-solid fa-check text-success me-1\"></i>Koordinat dipilih: <strong>" + parseFloat(it.lat).toFixed(6) + ", " + parseFloat(it.lng).toFixed(6) + "</strong> (Anda dapat menggeser pin untuk penyesuaian presisi).");
        });
        $res.append($btn);
      })(items[i]);
    }
    $res.removeClass("d-none");
  }

  function doMapSearch() {
    var q = $("#inpMapSearch").val().trim();
    if (q.length < 2) {
      $("#mapSearchStatus").removeClass("d-none").text("Ketik minimal 2 huruf nama alamat/lokasi.");
      return;
    }
    $("#mapSearchStatus").removeClass("d-none").html("<i class=\"fa-solid fa-spinner fa-spin me-1\"></i>Mencari lokasi di peta...");
    $("#mapSearchResults").addClass("d-none").empty();

    $.getJSON(SimasApp.baseUrl + "api/geocode", { q: q })
      .done(function(res) {
        var items = (res && res.results) ? res.results : [];
        if (items.length > 0) {
          renderMapSearchResults(items);
        } else {
          // Fallback langsung ke Nominatim browser jika server offline/dibatasi
          $.getJSON("https://nominatim.openstreetmap.org/search", { format: "json", limit: 6, countrycodes: "id", q: q + ", Kalimantan Tengah" })
            .done(function(osm) {
              var mapped = $.map(osm || [], function(x) { return { name: x.display_name, lat: parseFloat(x.lat), lng: parseFloat(x.lon), source: "osm" }; });
              renderMapSearchResults(mapped);
            })
            .fail(function() { renderMapSearchResults([]); });
        }
      })
      .fail(function() {
        $.getJSON("https://nominatim.openstreetmap.org/search", { format: "json", limit: 6, countrycodes: "id", q: q + ", Kalimantan Tengah" })
          .done(function(osm) {
            var mapped = $.map(osm || [], function(x) { return { name: x.display_name, lat: parseFloat(x.lat), lng: parseFloat(x.lon), source: "osm" }; });
            renderMapSearchResults(mapped);
          })
          .fail(function() { renderMapSearchResults([]); });
      });
  }

  $("#btnMapSearch").on("click", doMapSearch);
  $("#inpMapSearch").on("keydown", function(e) {
    if (e.key === "Enter") { e.preventDefault(); doMapSearch(); }
  });

  function renderPreviews(files) {
    var $box = $("#previewUploadFotos").empty();
    for (var i = 0; i < files.length; i++) {
      (function(file) {
        var reader = new FileReader();
        reader.onload = function(ev) { $box.append("<div class=\"col-6\"><img src=\"" + ev.target.result + "\" class=\"img-fluid rounded border\" style=\"height:78px;width:100%;object-fit:cover;\" alt=\"\"></div>"); };
        reader.readAsDataURL(file);
      })(files[i]);
    }
    if (files.length > 0) { $("#fotoReqHint").addClass("d-none"); }
  }
  $("#inpFotos").on("change", function() { renderPreviews(this.files || []); });

  // Validasi client-side khusus Pengurus Masjid (Tahap 4 Fasilitas & Tahap 6 Foto)
  var hasExistingPhotos = ' . ($has_photos ? 'true' : 'false') . ';
  $("#formRumahIbadah").on("submit", function(e) {
    if ($(".chk-fasilitas:checked").length === 0) {
      e.preventDefault();
      $("#fasilitasErr").removeClass("d-none");
      $("html, body").animate({ scrollTop: $("#secFasilitas").offset().top - 90 }, 260);
      return false;
    }
    $("#fasilitasErr").addClass("d-none");
    var inpF = document.getElementById("inpFotos");
    if (!hasExistingPhotos && (!inpF || !inpF.files || inpF.files.length === 0)) {
      e.preventDefault();
      $("#fotoReqHint").removeClass("d-none");
      $("html, body").animate({ scrollTop: $("#secFoto").offset().top - 90 }, 260);
      return false;
    }
  });
';
}

$page_script = '<script>
$(function() {
  SimasApp.bindJenisTipologi("#inpJenis", "#inpTipologi");
  function syncTipologiManual(doFocus) {
    var isMan = $("#inpTipologi").val() === "__manual__";
    $("#wrapTipologiCustom").toggleClass("d-none", !isMan);
    $("#inpTipologiCustom").prop("required", isMan);
    if (isMan && doFocus) $("#inpTipologiCustom").trigger("focus");
  }
  $("#inpTipologi").on("change", function() { syncTipologiManual(true); });
  $("#inpJenis").on("change", function() { syncTipologiManual(false); });
  syncTipologiManual(false);
  ' . $map_script . '
  SimasApp.bindWilayahCascade({
    kabSelector: "#formKab", kecSelector: "#formKec", kelSelector: "#formKel",
    kecPlaceholder: "-- Pilih Kecamatan --", kelPlaceholder: "-- Pilih Kel/Desa --",
    selectedKab: "' . $sel_kab . '", selectedKec: "' . $sel_kec . '", selectedKel: "' . $sel_kel . '",
    onChange: function(level, val, coords) {
      if (typeof map !== "undefined" && coords && coords.lat && coords.lng && !$("#inpLat").val()) {
        map.flyTo([parseFloat(coords.lat), parseFloat(coords.lng)], level === "kec" ? 13 : 11);
      }
    }
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
