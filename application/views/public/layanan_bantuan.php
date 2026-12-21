<?php
$ov = function($k, $d = '') use ($old) { return isset($old[$k]) ? $old[$k] : $d; };
?>
<section class="simas-page-banner">
  <div class="container-xxl px-3 px-lg-4 position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="<?= site_url() ?>" class="text-warning text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item active text-white">Permohonan Bantuan</li>
      </ol>
    </nav>
    <h1 class="h3 fw-bold mb-1">Permohonan Bantuan Masjid &amp; Mushalla</h1>
    <p class="small opacity-85 mb-0">Layanan pengajuan bantuan rehabilitasi, pembangunan, dan sarana ibadah khusus Masjid/Mushalla ber-ID SIMAS Kalteng</p>
  </div>
</section>

<section class="container-xxl px-3 px-lg-4 my-4">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger small rounded-3">
              <div class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Periksa isian formulir:</div>
              <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
          <?php endif; ?>

          <form action="<?= site_url('layanan/bantuan') ?>" method="post" class="row g-3">
            <?= csrf_field() ?>
            <?= form_guard_field('bantuan') ?>

            <div class="col-md-8">
              <label for="btNomor" class="form-label small fw-semibold">Nomor ID SIMAS (15 Digit) <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="text" name="nomor_id_simas" id="btNomor" class="form-control font-monospace" value="<?= e($ov('nomor_id_simas')) ?>" placeholder="Contoh: 01.1.21.01.01.000001" required>
                <button type="button" id="btnCekNomor" class="btn btn-simas-teal">Verifikasi ID</button>
              </div>
              <div id="cekNomorInfo" class="small mt-1"></div>
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Kategori Bantuan <span class="text-danger">*</span></label>
              <select name="jenis_bantuan" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($jenis_bantuan as $jb): ?>
                  <option value="<?= e($jb) ?>" <?= ($ov('jenis_bantuan') === $jb) ? 'selected' : '' ?>><?= e($jb) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">Uraian Kebutuhan &amp; Rencana Penggunaan <span class="text-danger">*</span></label>
              <textarea name="uraian" rows="4" class="form-control" placeholder="Jelaskan kondisi bangunan/sarana dan rincian kebutuhan bantuan..." required><?= e($ov('uraian')) ?></textarea>
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Nama Pemohon / Takmir <span class="text-danger">*</span></label>
              <input type="text" name="pemohon_nama" class="form-control" value="<?= e($ov('pemohon_nama')) ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">No. HP / WhatsApp <span class="text-danger">*</span></label>
              <input type="text" name="pemohon_hp" class="form-control" value="<?= e($ov('pemohon_hp')) ?>" placeholder="0812xxxxxxxx" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Email (Opsional)</label>
              <input type="email" name="pemohon_email" class="form-control" value="<?= e($ov('pemohon_email')) ?>">
            </div>

            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
              <button type="submit" class="btn btn-simas-gold btn-simas-shimmer px-4 py-2">
                <i class="fa-solid fa-paper-plane me-2"></i>Kirim Permohonan Bantuan
              </button>
              <a href="<?= site_url('layanan/cek-bantuan') ?>" class="btn btn-simas-frost px-3 py-2">Cek Status Bantuan</a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4" style="background:#fff8e1;">
        <div class="card-body p-4 small">
          <h2 class="h6 fw-bold mb-2" style="color:#7a5508;"><i class="fa-solid fa-circle-info me-2"></i>Ketentuan Permohonan</h2>
          <ul class="ps-3 d-grid gap-2 text-secondary mb-3">
            <li>Masjid atau Mushalla <strong>wajib sudah terdaftar</strong> dan terverifikasi di SIMAS Kalteng.</li>
            <li>Permohonan akan ditinjau oleh Kankemenag Kab/Kota dan Kanwil Kemenag Kalteng.</li>
            <li>Simpan <strong>Kode Tiket</strong> yang muncul setelah pengajuan untuk melacak progres.</li>
          </ul>
          <a href="<?= site_url('profil/cek-id') ?>" class="btn btn-outline-dark btn-sm w-100">Belum tahu ID SIMAS? Cek di sini</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$page_script = '<script>
$(function() {
  $("#btnCekNomor").on("click", function() {
    var nomor = $("#btNomor").val().trim();
    if (!nomor) return;
    $("#cekNomorInfo").html("<span class=\"text-muted\"><i class=\"fa-solid fa-spinner fa-spin me-1\"></i>Memeriksa...</span>");
    $.getJSON(SimasApp.baseUrl + "api/cek-nomor", { nomor_id: nomor }).done(function(res) {
      if (res && res.ok) {
        $("#cekNomorInfo").html("<span class=\"text-success fw-semibold\"><i class=\"fa-solid fa-circle-check me-1\"></i>Terdaftar: " + SimasApp.escapeHtml(res.data.nama) + " (" + SimasApp.escapeHtml(res.data.wilayah) + ")</span>");
      } else {
        $("#cekNomorInfo").html("<span class=\"text-danger\"><i class=\"fa-solid fa-circle-xmark me-1\"></i>" + SimasApp.escapeHtml((res && res.message) || "Tidak ditemukan") + "</span>");
      }
    });
  });
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
