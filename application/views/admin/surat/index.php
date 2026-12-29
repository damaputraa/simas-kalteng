<?php $is_msj = ($current_user->role_slug === 'admin_masjid'); ?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Bank Template Surat &amp; Administrasi Otomatis</h1>
    <p class="adm-page-sub">Pilih jenis surat resmi (SK kepengurusan, undangan rapat, proposal bantuan, atau keterangan marbot), isi data singkat, lalu unduh langsung menjadi <strong>PDF lengkap ber-kop surat masjid</strong>.</p>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="adm-card sticky-lg-top" style="top:84px;">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-file-signature text-success"></i>Buat Surat Resmi Baru</h2>
      </div>
      <div class="adm-card-body">
        <form action="<?= site_url('admin/surat/simpan') ?>" method="post" class="d-grid gap-3 small">
          <?= csrf_field() ?>
          <?php if (!$is_msj): ?>
            <div>
              <label class="form-label fw-semibold">Kop Surat Masjid / Mushalla <span class="text-danger">*</span></label>
              <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" required>
                <option value="">-- Pilih Masjid/Mushalla --</option>
                <?php foreach ($masjids as $m): ?>
                  <option value="<?= (int)$m->id ?>">[<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>
          <div>
            <label class="form-label fw-semibold">Pilih Template Surat <span class="text-danger">*</span></label>
            <select name="jenis_surat" id="selJenisSurat" class="form-select form-select-sm" required>
              <?php foreach ($templates as $tk => $tm): ?>
                <option value="<?= e($tk) ?>" data-kode="<?= e($tm['kode']) ?>"><?= e($tm['label']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row g-2">
            <div class="col-7">
              <label class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
              <input type="text" name="nomor_surat" id="inpNoSurat" class="form-control form-control-sm" value="<?= e($next_no) ?>" required>
            </div>
            <div class="col-5">
              <label class="form-label fw-semibold">Tanggal Surat <span class="text-danger">*</span></label>
              <input type="date" name="tanggal_surat" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
            </div>
          </div>
          <div>
            <label class="form-label fw-semibold">Perihal / Judul Surat <span class="text-danger">*</span></label>
            <input type="text" name="perihal" id="inpPerihalSurat" class="form-control form-control-sm" placeholder="Contoh: Undangan Rapat Persiapan Ramadhan 1448 H" required>
          </div>
          <div>
            <label class="form-label fw-semibold">Kepada Yth. (Tujuan Surat)</label>
            <input type="text" name="kepada" class="form-control form-control-sm" placeholder="Contoh: Seluruh Pengurus Takmir & Jamaah / Ketua PW DMI Prov Kalteng">
          </div>

          <!-- Field Tambahan Dinamis Sesuai Template -->
          <div id="grpAcara" class="p-3 rounded-3 border bg-light d-grid gap-2">
            <div class="fw-bold text-success" style="font-size:0.75rem;"><i class="fa-regular fa-calendar me-1"></i>Rincian Waktu &amp; Tempat (Untuk Undangan)</div>
            <div class="row g-2">
              <div class="col-6"><input type="text" name="hari_tanggal" class="form-control form-control-sm" placeholder="Hari, Tanggal (mis. Sabtu, 5 Jan)"></div>
              <div class="col-6"><input type="text" name="waktu_acara" class="form-control form-control-sm" placeholder="Waktu (mis. 19:30 WIB - selesai)"></div>
            </div>
            <input type="text" name="tempat_acara" class="form-control form-control-sm" placeholder="Tempat (mis. Ruang Utama Masjid)">
          </div>

          <div id="grpPersonel" class="p-3 rounded-3 border bg-light d-grid gap-2 d-none">
            <div class="fw-bold text-success" style="font-size:0.75rem;"><i class="fa-solid fa-id-badge me-1"></i>Data Personel / Pengurus / Marbot</div>
            <input type="text" name="nama_personel" class="form-control form-control-sm" placeholder="Nama lengkap personel / daftar ketua panitia">
            <div class="row g-2">
              <div class="col-6"><input type="text" name="jabatan_peran" class="form-control form-control-sm" placeholder="Jabatan (mis. Marbot / Imam Tetap)"></div>
              <div class="col-6"><input type="text" name="masa_bakti" class="form-control form-control-sm" placeholder="Masa Bakti (mis. 2025 - 2028)"></div>
            </div>
          </div>

          <div id="grpProposal" class="p-3 rounded-3 border bg-light d-grid gap-2 d-none">
            <div class="fw-bold text-success" style="font-size:0.75rem;"><i class="fa-solid fa-hand-holding-dollar me-1"></i>Rincian Permohonan Bantuan</div>
            <input type="text" name="nominal_ajuan" class="form-control form-control-sm" placeholder="Estimasi Anggaran / Kebutuhan (mis. Rp 25.000.000)">
          </div>

          <div>
            <label class="form-label fw-semibold">Isi / Uraian Tambahan Surat</label>
            <textarea name="isi_paragraf" rows="3" class="form-control form-control-sm" placeholder="Tuliskan maksud, agenda rapat, uraian pengangkatan, atau rincian kebutuhan surat..."></textarea>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Penandatangan (Ketua)</label>
              <input type="text" name="penandatangan_nama" class="form-control form-control-sm" value="<?= e($masjid_saya ? $masjid_saya->nama_ketua_takmir : '') ?>" placeholder="Nama Ketua Takmir">
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Sekretaris (Opsional)</label>
              <input type="text" name="sekretaris_nama" class="form-control form-control-sm" placeholder="Nama Sekretaris">
            </div>
          </div>
          <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-file-pdf me-1"></i>Simpan &amp; Siapkan PDF Ber-Kop Masjid</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-folder-open text-success"></i>Arsip Surat Resmi Masjid (<?= count($items) ?>)</h2>
      </div>
      <div class="adm-card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Cari nomor surat, perihal, jenis, atau masjid..." data-dt-empty="Belum ada arsip surat. Buat surat pertama Anda di sebelah kiri.">
            <thead>
              <tr>
                <th>Nomor &amp; Tanggal</th>
                <th>Jenis &amp; Perihal</th>
                <?php if (!$is_msj): ?><th>Masjid</th><?php endif; ?>
                <th class="text-end" data-no-sort="true">Cetak PDF &amp; Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $it):
                $tlbl = isset($templates[$it->jenis_surat]) ? $templates[$it->jenis_surat]['label'] : $it->jenis_surat;
              ?>
                <tr>
                  <td class="text-nowrap">
                    <div class="fw-bold font-monospace text-dark"><?= e($it->nomor_surat) ?></div>
                    <div class="text-muted" style="font-size:0.74rem;"><?= e(format_tanggal_indo($it->tanggal_surat)) ?></div>
                  </td>
                  <td>
                    <span class="badge badge-simas-emerald mb-1"><?= e($tlbl) ?></span>
                    <div class="fw-bold text-dark"><?= e($it->perihal) ?></div>
                    <?php if ($it->kepada): ?><div class="text-muted" style="font-size:0.74rem;">Kepada: <?= e($it->kepada) ?></div><?php endif; ?>
                  </td>
                  <?php if (!$is_msj): ?>
                    <td><div class="fw-semibold"><?= e($it->masjid_nama) ?></div><div class="text-muted" style="font-size:0.73rem;"><?= e($it->kabupaten_nama) ?></div></td>
                  <?php endif; ?>
                  <td class="text-end text-nowrap">
                    <div class="d-inline-flex gap-1">
                      <a href="<?= site_url('admin/surat/pdf/' . (int)$it->id) ?>" target="_blank" class="btn btn-danger btn-sm py-1 px-2">
                        <i class="fa-solid fa-file-pdf me-1"></i>Cetak PDF
                      </a>
                      <form action="<?= site_url('admin/surat/hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Hapus arsip surat ini?">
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
      </div>
    </div>
  </div>
</div>

<?php
$page_script = '<script>
$(function(){
  function toggleSuratFields(){
    var v = $("#selJenisSurat").val();
    $("#grpAcara").toggleClass("d-none", v !== "undangan_rapat");
    $("#grpPersonel").toggleClass("d-none", v !== "sk_kepengurusan" && v !== "keterangan_marbot");
    $("#grpProposal").toggleClass("d-none", v !== "proposal_bantuan");
  }
  $("#selJenisSurat").on("change", toggleSuratFields);
  toggleSuratFields();
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
