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

$is_super  = ($current_user->role_slug === 'super_admin');
$is_masjid = ($current_user->role_slug === 'admin_masjid');
$sel_jenis = $v('jenis', isset($default_jenis) ? $default_jenis : 'Masjid');
$sel_kab   = ($is_masjid && $is_edit) ? (int)$record->kabupaten_kota_id : (int)$v('kabupaten_kota_id', 0);
$sel_kec   = (int)$v('kecamatan_id', 0);
$sel_kel   = (int)$v('kelurahan_id', 0);
$sel_fas   = ($is_edit && !empty($record->fasilitas_ids)) ? $record->fasilitas_ids : array();
?>

<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title"><?= $is_edit ? 'Edit Profil &amp; Data Masjid' : 'Tambah Masjid / Mushalla Baru' ?></h1>
    <p class="adm-page-sub">Lengkapi profil publik, koordinat GPS, kondisi fisik, fasilitas, foto bangunan, serta data legalitas &amp; rekening masjid.</p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= $is_masjid ? site_url('admin/masjid-saya') : site_url('admin/rumah-ibadah') ?>" class="btn btn-adm-ghost btn-sm">&larr; Kembali</a>
  </div>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger border-0 rounded-3 small mb-4">
    <div class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Periksa kembali isian formulir:</div>
    <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<form action="<?= $is_edit ? site_url('admin/rumah-ibadah/edit/' . (int)$record->id) : site_url('admin/rumah-ibadah/tambah') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="row g-4">
    <div class="col-lg-8">
      <!-- 1. Identitas & Wilayah -->
      <div class="card mb-4" id="secIdentitas">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h2 class="h6 fw-bold mb-0">1. Identitas &amp; Wilayah Administratif</h2>
          <span class="small text-muted">Wajib diisi (<span class="text-danger">*</span>)</span>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-sm-4">
              <label for="inpJenis" class="form-label small">Jenis <span class="text-danger">*</span></label>
              <select name="jenis" id="inpJenis" class="form-select" required>
                <option value="Masjid" <?= ($sel_jenis === 'Masjid') ? 'selected' : '' ?>>Masjid</option>
                <option value="Mushalla" <?= ($sel_jenis === 'Mushalla') ? 'selected' : '' ?>>Mushalla</option>
              </select>
            </div>
            <div class="col-sm-4">
              <label for="inpTipologi" class="form-label small">Tipologi <span class="text-danger">*</span></label>
              <select name="tipologi_id" id="inpTipologi" class="form-select" required>
                <option value="">-- Pilih Tipologi --</option>
                <?php foreach ($tipologis as $t): ?>
                  <option value="<?= (int)$t->id ?>" data-jenis="<?= e($t->jenis) ?>" <?= ((int)$v('tipologi_id') === (int)$t->id) ? 'selected' : '' ?>><?= e($t->nama) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-sm-4">
              <label for="inpKodeReg" class="form-label small">Kode Registrasi DMI</label>
              <input type="text" name="kode_registrasi" id="inpKodeReg" class="form-control font-monospace" value="<?= e($v('kode_registrasi')) ?>" placeholder="Otomatis DMI-62.xx" <?= $is_masjid ? 'readonly' : '' ?>>
            </div>

            <div class="col-md-9">
              <label for="inpNama" class="form-label small">Nama Masjid / Mushalla <span class="text-danger">*</span></label>
              <input type="text" name="nama" id="inpNama" class="form-control" value="<?= e($v('nama')) ?>" required>
            </div>
            <div class="col-md-3">
              <label for="inpTahun" class="form-label small">Tahun Berdiri</label>
              <input type="number" name="tahun_berdiri" id="inpTahun" class="form-control" min="1500" max="<?= date('Y') ?>" value="<?= e($v('tahun_berdiri')) ?>">
            </div>

            <div class="col-md-8">
              <label for="inpAlamat" class="form-label small">Alamat Lengkap (Jalan / No) <span class="text-danger">*</span></label>
              <input type="text" name="alamat" id="inpAlamat" class="form-control" value="<?= e($v('alamat')) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small">Akses Sungai / DAS (Kalteng)</label>
              <input type="text" name="akses_sungai_das" class="form-control" value="<?= e($v('akses_sungai_das')) ?>" placeholder="Mis: DAS Kahayan / Jalur Darat">
            </div>

            <div class="col-md-4">
              <label for="formKab" class="form-label small">Kabupaten / Kota <span class="text-danger">*</span></label>
              <select name="kabupaten_kota_id" id="formKab" class="form-select" <?= $is_masjid ? 'disabled' : '' ?> required>
                <?php if (!$is_masjid): ?><option value="">-- Pilih Kab/Kota --</option><?php endif; ?>
                <?php foreach ($kabupatens as $k): ?>
                  <option value="<?= (int)$k->id ?>" data-lat="<?= e($k->latitude) ?>" data-lng="<?= e($k->longitude) ?>" <?= ($sel_kab === (int)$k->id) ? 'selected' : '' ?>><?= e($k->nama) ?></option>
                <?php endforeach; ?>
              </select>
              <?php if ($is_masjid): ?><input type="hidden" name="kabupaten_kota_id" value="<?= $sel_kab ?>"><?php endif; ?>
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

      <!-- 2. Peta Koordinat -->
      <div class="card mb-4" id="secPeta">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div><h2 class="h6 fw-bold mb-0">2. Titik Koordinat Lokasi</h2><small class="text-muted">Klik pada peta atau seret pin untuk posisi presisi</small></div>
          <button type="button" id="btnUseMyLocation" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-location-crosshairs me-1"></i>Lokasi GPS Saya</button>
        </div>
        <div class="card-body">
          <div id="mapPicker" class="simas-map-picker mb-3"></div>
          <div class="row g-2">
            <div class="col-sm-6"><label for="inpLat" class="form-label small">Latitude</label><input type="text" name="latitude" id="inpLat" class="form-control font-monospace" value="<?= e($v('latitude')) ?>"></div>
            <div class="col-sm-6"><label for="inpLng" class="form-label small">Longitude</label><input type="text" name="longitude" id="inpLng" class="form-control font-monospace" value="<?= e($v('longitude')) ?>"></div>
          </div>
        </div>
      </div>

      <!-- 3. Fisik, Kondisi & SDM -->
      <div class="card mb-4" id="secFisik">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">3. Data Fisik, Kondisi Bangunan &amp; Kontak Publik</h2></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-sm-3"><label class="form-label small">Luas Tanah (m&sup2;)</label><input type="number" step="0.01" min="0" name="luas_tanah" class="form-control" value="<?= e($v('luas_tanah', '0')) ?>"></div>
            <div class="col-sm-3"><label class="form-label small">Luas Bangunan (m&sup2;)</label><input type="number" step="0.01" min="0" name="luas_bangunan" class="form-control" value="<?= e($v('luas_bangunan', '0')) ?>"></div>
            <div class="col-sm-3"><label class="form-label small">Daya Tampung</label><input type="number" min="0" name="daya_tampung" class="form-control" value="<?= e($v('daya_tampung', '0')) ?>"></div>
            <div class="col-sm-3">
              <label class="form-label small">Kondisi Fisik</label>
              <select name="kondisi_fisik" class="form-select">
                <?php foreach (array('Layak', 'Renovasi Ringan', 'Rusak Berat') as $kf): ?>
                  <option value="<?= $kf ?>" <?= ($v('kondisi_fisik', 'Layak') === $kf) ? 'selected' : '' ?>><?= $kf ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label small">Status Tanah</label>
              <select name="status_tanah_id" class="form-select">
                <option value="">-- Pilih Status Tanah --</option>
                <?php foreach ($status_tanah as $st): ?><option value="<?= (int)$st->id ?>" <?= ((int)$v('status_tanah_id') === (int)$st->id) ? 'selected' : '' ?>><?= e($st->nama) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6"><label class="form-label small">No. Sertifikat / AIW</label><input type="text" name="no_sertifikat_tanah" class="form-control" value="<?= e($v('no_sertifikat_tanah')) ?>"></div>

            <div class="col-6 col-sm-4 col-md-3"><label class="form-label small">Pengurus</label><input type="number" min="0" name="jumlah_pengurus" class="form-control" value="<?= e($v('jumlah_pengurus', '0')) ?>"></div>
            <div class="col-6 col-sm-4 col-md-3"><label class="form-label small">Imam Tetap</label><input type="number" min="0" name="jumlah_imam" class="form-control" value="<?= e($v('jumlah_imam', '0')) ?>"></div>
            <div class="col-6 col-sm-4 col-md-3"><label class="form-label small">Imam Pengganti</label><input type="number" min="0" name="jumlah_imam_pengganti" class="form-control" value="<?= e($v('jumlah_imam_pengganti', '0')) ?>"></div>
            <div class="col-6 col-sm-4 col-md-3"><label class="form-label small">Khatib</label><input type="number" min="0" name="jumlah_khatib" class="form-control" value="<?= e($v('jumlah_khatib', '0')) ?>"></div>
            <div class="col-4 col-md-4"><label class="form-label small">Muadzin</label><input type="number" min="0" name="jumlah_muadzin" class="form-control" value="<?= e($v('jumlah_muadzin', '0')) ?>"></div>
            <div class="col-4 col-md-4"><label class="form-label small">Marbot / Kaum</label><input type="number" min="0" name="jumlah_marbot" class="form-control" value="<?= e($v('jumlah_marbot', '0')) ?>"></div>
            <div class="col-4 col-md-4"><label class="form-label small">Remaja Masjid</label><input type="number" min="0" name="jumlah_remaja_masjid" class="form-control" value="<?= e($v('jumlah_remaja_masjid', '0')) ?>"></div>

            <div class="col-md-4"><label class="form-label small">Ketua Takmir</label><input type="text" name="nama_ketua_takmir" class="form-control" value="<?= e($v('nama_ketua_takmir')) ?>"></div>
            <div class="col-md-4"><label class="form-label small">Telepon Publik</label><input type="text" name="no_telp" class="form-control" value="<?= e($v('no_telp')) ?>"></div>
            <div class="col-md-4"><label class="form-label small">Email Publik</label><input type="email" name="email" class="form-control" value="<?= e($v('email')) ?>"></div>
            <div class="col-md-6"><label class="form-label small">Website</label><input type="text" name="website" class="form-control" value="<?= e($v('website')) ?>" placeholder="https://..."></div>
            <div class="col-md-6"><label class="form-label small">Media Sosial (IG / YouTube / FB)</label><input type="text" name="media_sosial" class="form-control" value="<?= e($v('media_sosial')) ?>" placeholder="@masjid_kalteng"></div>

            <div class="col-12"><label class="form-label small">Sejarah / Gambaran Singkat</label><textarea name="sejarah_singkat" rows="3" class="form-control"><?= e($v('sejarah_singkat')) ?></textarea></div>
            <div class="col-12"><label class="form-label small">Kegiatan Rutin</label><textarea name="kegiatan_rutin" rows="2" class="form-control"><?= e($v('kegiatan_rutin')) ?></textarea></div>
            <div class="col-12">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="tampilkan_kas_publik" value="1" id="chkKasPub" <?= ((int)$v('tampilkan_kas_publik', 1) === 1) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="chkKasPub">Tampilkan ringkasan saldo Buku Kas Masjid secara transparan di halaman publik</label>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Fasilitas -->
      <div class="card mb-4" id="secFasilitas">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">4. Sarana &amp; Fasilitas</h2></div>
        <div class="card-body">
          <div class="row g-2">
            <?php foreach ($fasilitas as $fas): ?>
              <div class="col-sm-6 col-md-4">
                <label class="simas-facility-pill w-100" style="cursor:pointer;">
                  <input class="form-check-input me-1" type="checkbox" name="fasilitas[]" value="<?= (int)$fas->id ?>" <?= in_array((int)$fas->id, $sel_fas, TRUE) ? 'checked' : '' ?>>
                  <i class="<?= e($fas->ikon) ?>"></i><span class="small"><?= e($fas->nama) ?></span>
                </label>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- 5. Data Sensitif & Legalitas (TERPISAH — Hanya Super Admin & Admin Masjid Pemilik!) -->
      <div class="card mb-4 border-warning" id="secSensitif">
        <div class="card-header bg-warning-subtle d-flex justify-content-between align-items-center">
          <h2 class="adm-card-title" style="color:#78350f;"><i class="fa-solid fa-lock"></i>5. Data Sensitif, Rekening &amp; Dokumen Legalitas</h2>
          <span class="badge bg-dark text-warning">Privat</span>
        </div>
        <div class="card-body">
          <p class="small text-muted mb-3">Disimpan terpisah dan <strong>TIDAK ditampilkan</strong> ke publik maupun PD DMI Kabupaten/Kota. Hanya dapat dilihat oleh Admin Masjid pemilik dan Super Admin PW DMI Prov Kalteng (untuk validasi &amp; pencairan bantuan).</p>
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label small">Nama Bank</label><input type="text" name="nama_bank" class="form-control form-control-sm" value="<?= e($sv('nama_bank')) ?>" placeholder="Bank Kalteng Syariah / BSI"></div>
            <div class="col-md-4"><label class="form-label small">Nomor Rekening Resmi Masjid</label><input type="text" name="nomor_rekening" class="form-control form-control-sm font-monospace" value="<?= e($sv('nomor_rekening')) ?>"></div>
            <div class="col-md-4"><label class="form-label small">Atas Nama Rekening</label><input type="text" name="atas_nama_rekening" class="form-control form-control-sm" value="<?= e($sv('atas_nama_rekening')) ?>"></div>
            <div class="col-md-6"><label class="form-label small">Nomor SK Kepengurusan / Takmir</label><input type="text" name="no_sk_takmir" class="form-control form-control-sm" value="<?= e($sv('no_sk_takmir')) ?>"></div>
            <div class="col-md-6"><label class="form-label small">Kontak Privat Bendahara / Ketua</label><input type="text" name="kontak_privat" class="form-control form-control-sm" value="<?= e($sv('kontak_privat')) ?>"></div>
            <div class="col-md-6">
              <label class="form-label small">Upload Scan SK Takmir (PDF/JPG/PNG)</label>
              <input type="file" name="file_sk_takmir" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
              <?php if ($sensitif && !empty($sensitif->file_sk_takmir)): ?><div class="form-text text-success"><i class="fa-solid fa-check me-1"></i>Berkas SK sudah tersimpan</div><?php endif; ?>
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
    </div>

    <!-- Right Rail -->
    <div class="col-lg-4">
      <div class="sticky-lg-top" style="top: 82px;">
        <div class="card mb-3 d-none d-lg-block">
          <div class="card-body p-2">
            <div class="adm-section-nav">
              <a href="#secIdentitas" class="active"><i class="fa-solid fa-1 fa-fw"></i>Identitas &amp; Wilayah</a>
              <a href="#secPeta"><i class="fa-solid fa-2 fa-fw"></i>Koordinat Peta</a>
              <a href="#secFisik"><i class="fa-solid fa-3 fa-fw"></i>Fisik &amp; Kondisi</a>
              <a href="#secFasilitas"><i class="fa-solid fa-4 fa-fw"></i>Fasilitas</a>
              <a href="#secSensitif"><i class="fa-solid fa-5 fa-fw"></i>Rekening &amp; Legalitas</a>
              <a href="#secFoto"><i class="fa-solid fa-6 fa-fw"></i>Galeri Multi-Foto</a>
            </div>
          </div>
        </div>

        <div class="card mb-3" id="secFoto">
          <div class="card-header"><h2 class="h6 fw-bold mb-0">6. Unggah Multi-Foto</h2></div>
          <div class="card-body">
            <label for="inpFotos" class="adm-dropzone d-block mb-2" id="fotoDropzone">
              <i class="fa-solid fa-cloud-arrow-up fa-lg mb-2" style="color:var(--adm-brand);"></i>
              <div class="fw-semibold small">Klik atau seret foto ke sini</div>
              <div class="text-muted" style="font-size:0.74rem;">JPG, PNG, WEBP &bull; maks 4 MB/foto</div>
            </label>
            <input type="file" name="fotos[]" id="inpFotos" class="d-none" accept="image/jpeg,image/png,image/webp" multiple>
            <div id="previewUploadFotos" class="row g-2 mt-1"></div>
          </div>
        </div>

        <?php if ($is_super): ?>
          <div class="card mb-3">
            <div class="card-header"><h2 class="h6 fw-bold mb-0">Publikasi (Super Admin)</h2></div>
            <div class="card-body">
              <div class="mb-3">
                <label class="form-label small">Status Verifikasi</label>
                <?php $st_val = $v('status_verifikasi', 'disetujui'); ?>
                <select name="status_verifikasi" class="form-select form-select-sm">
                  <option value="disetujui" <?= ($st_val === 'disetujui') ? 'selected' : '' ?>>Terverifikasi (Tampil Publik)</option>
                  <option value="menunggu" <?= ($st_val === 'menunggu') ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                  <option value="ditolak" <?= ($st_val === 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
                </select>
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
            <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-check me-2"></i><?= $is_edit ? 'Simpan Perubahan' : 'Simpan Data Masjid' ?></button>
            <a href="<?= $is_masjid ? site_url('admin/masjid-saya') : site_url('admin/rumah-ibadah') ?>" class="btn btn-adm-ghost btn-sm">Batal</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<?php if ($is_edit && !empty($record->fotos)): ?>
  <div class="card mt-4">
    <div class="card-header"><h2 class="h6 fw-bold mb-0">Galeri Foto Tersimpan (<?= count($record->fotos) ?>)</h2></div>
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
$page_script = '<script>
$(function() {
  SimasApp.bindJenisTipologi("#inpJenis", "#inpTipologi");
  var map = L.map("mapPicker").setView([' . json_encode($map_lat) . ', ' . json_encode($map_lng) . '], ' . json_encode($map_zoom) . ');
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { maxZoom: 19, attribution: "&copy; OpenStreetMap" }).addTo(map);
  var marker = null;
  function setMarker(lat, lng, pan) {
    lat = parseFloat(lat); lng = parseFloat(lng);
    if (isNaN(lat) || isNaN(lng)) return;
    $("#inpLat").val(lat.toFixed(7)); $("#inpLng").val(lng.toFixed(7));
    if (!marker) {
      marker = L.marker([lat, lng], { draggable: true }).addTo(map);
      marker.on("dragend", function(ev) { var pos = ev.target.getLatLng(); $("#inpLat").val(pos.lat.toFixed(7)); $("#inpLng").val(pos.lng.toFixed(7)); });
    } else { marker.setLatLng([lat, lng]); }
    if (pan) map.setView([lat, lng], Math.max(map.getZoom(), 14));
  }
  if ($("#inpLat").val() && $("#inpLng").val()) setMarker($("#inpLat").val(), $("#inpLng").val(), false);
  map.on("click", function(e) { setMarker(e.latlng.lat, e.latlng.lng, false); });
  $("#inpLat, #inpLng").on("change", function() { setMarker($("#inpLat").val(), $("#inpLng").val(), true); });
  $("#btnUseMyLocation").on("click", function() {
    if (!navigator.geolocation) return;
    navigator.geolocation.getCurrentPosition(function(pos) { setMarker(pos.coords.latitude, pos.coords.longitude, true); });
  });
  SimasApp.bindWilayahCascade({
    kabSelector: "#formKab", kecSelector: "#formKec", kelSelector: "#formKel",
    kecPlaceholder: "-- Pilih Kecamatan --", kelPlaceholder: "-- Pilih Kel/Desa --",
    selectedKab: "' . $sel_kab . '", selectedKec: "' . $sel_kec . '", selectedKel: "' . $sel_kel . '",
    onChange: function(level, val, coords) {
      if (coords && coords.lat && coords.lng && !$("#inpLat").val()) map.flyTo([parseFloat(coords.lat), parseFloat(coords.lng)], level === "kec" ? 13 : 11);
    }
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
  }
  $("#inpFotos").on("change", function() { renderPreviews(this.files || []); });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
