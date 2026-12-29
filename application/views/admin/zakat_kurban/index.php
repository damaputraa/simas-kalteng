<?php $is_msj = ($current_user->role_slug === 'admin_masjid'); ?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Kalkulator &amp; Distribusi Zakat / Kurban + Kupon QR</h1>
    <p class="adm-page-sub">Catat muzakki &amp; mudhohi, hitung otomatis jatah pembagian zakat atau daging kurban per RT, serta cetak kupon antrean lengkap dengan QR code.</p>
  </div>
  <div class="adm-page-actions">
    <button type="button" class="btn btn-adm-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalKampanyeZK">
      <i class="fa-solid fa-plus"></i>Buat Program Zakat / Kurban
    </button>
  </div>
</div>

<!-- Kalkulator Cepat Zakat Fitrah, Zakat Mal & Pembagian Kurban -->
<div class="adm-card mb-4">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-calculator text-success"></i>Kalkulator Cepat Zakat &amp; Estimasi Daging Kurban per RT</h2>
  </div>
  <div class="adm-card-body small">
    <div class="row g-3">
      <div class="col-md-4">
        <div class="p-3 rounded-3 border bg-light h-100">
          <div class="fw-bold text-success mb-2"><i class="fa-solid fa-bowl-rice me-1"></i>Kalkulator Zakat Fitrah</div>
          <div class="row g-2 mb-2">
            <div class="col-6"><label class="form-label mb-1">Jumlah Jiwa</label><input type="number" id="calcZfJiwa" class="form-control form-control-sm" value="4" min="1"></div>
            <div class="col-6"><label class="form-label mb-1">Harga Beras / kg</label><input type="number" id="calcZfHarga" class="form-control form-control-sm" value="15000" step="500"></div>
          </div>
          <div class="p-2 rounded-2 bg-white border text-center">
            <div class="text-muted" style="font-size:0.72rem;">Total Wajib (2,5 kg/jiwa)</div>
            <div class="fw-bold text-success" id="calcZfOut">10 kg beras / Rp 150.000</div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3 rounded-3 border bg-light h-100">
          <div class="fw-bold text-primary mb-2"><i class="fa-solid fa-coins me-1"></i>Kalkulator Zakat Mal (2,5%)</div>
          <div class="row g-2 mb-2">
            <div class="col-7"><label class="form-label mb-1">Total Harta Bersih (Rp)</label><input type="number" id="calcZmHarta" class="form-control form-control-sm" value="150000000" step="1000000"></div>
            <div class="col-5"><label class="form-label mb-1">Harga Emas/gr</label><input type="number" id="calcZmEmas" class="form-control form-control-sm" value="1500000" step="50000"></div>
          </div>
          <div class="p-2 rounded-2 bg-white border text-center">
            <div class="text-muted" style="font-size:0.72rem;" id="calcZmNisab">Nisab 85 gr emas: Rp 127.500.000</div>
            <div class="fw-bold text-primary" id="calcZmOut">Wajib Zakat: Rp 3.750.000</div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3 rounded-3 border bg-light h-100">
          <div class="fw-bold text-warning-emphasis mb-2"><i class="fa-solid fa-scale-balanced me-1"></i>Estimasi Jatah Daging Kurban / RT</div>
          <div class="row g-2 mb-2">
            <div class="col-4"><label class="form-label mb-1">Sapi</label><input type="number" id="calcKbSapi" class="form-control form-control-sm" value="2" min="0"></div>
            <div class="col-4"><label class="form-label mb-1">Kambing</label><input type="number" id="calcKbKambing" class="form-control form-control-sm" value="5" min="0"></div>
            <div class="col-4"><label class="form-label mb-1">Jml RT</label><input type="number" id="calcKbRt" class="form-control form-control-sm" value="6" min="1"></div>
          </div>
          <div class="p-2 rounded-2 bg-white border text-center">
            <div class="text-muted" style="font-size:0.72rem;">Estimasi Bersih (~75 kg/sapi, 12 kg/kambing)</div>
            <div class="fw-bold text-warning-emphasis" id="calcKbOut">210 kg total • 35 kg / RT (~35 paket)</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Daftar Program / Kampanye Zakat & Kurban -->
<div class="adm-card">
  <div class="adm-card-head">
    <h2 class="adm-card-title"><i class="fa-solid fa-hand-holding-heart text-success"></i>Daftar Program Zakat &amp; Kurban Masjid (<?= count($items) ?>)</h2>
    <div class="adm-pill-tabs">
      <a href="<?= site_url('admin/zakat-kurban') ?>" class="adm-pill-tab <?= ($filter_tipe === '') ? 'active' : '' ?>">Semua</a>
      <a href="<?= site_url('admin/zakat-kurban?tipe=zakat_fitrah') ?>" class="adm-pill-tab <?= ($filter_tipe === 'zakat_fitrah') ? 'active' : '' ?>">Zakat Fitrah</a>
      <a href="<?= site_url('admin/zakat-kurban?tipe=zakat_mal') ?>" class="adm-pill-tab <?= ($filter_tipe === 'zakat_mal') ? 'active' : '' ?>">Zakat Mal</a>
      <a href="<?= site_url('admin/zakat-kurban?tipe=kurban') ?>" class="adm-pill-tab <?= ($filter_tipe === 'kurban') ? 'active' : '' ?>">Kurban</a>
    </div>
  </div>
  <div class="adm-card-body">
    <?php if (empty($items)): ?>
      <div class="adm-empty py-5">
        <div class="adm-empty-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
        <div class="fw-semibold text-dark small mb-1">Belum ada program Zakat atau Kurban dibuat</div>
        <div class="small mb-3">Buat program Ramadhan / Idul Adha untuk mencatat muzakki/mudhohi, bagi jatah per RT, dan cetak kupon antrean QR code.</div>
        <button type="button" class="btn btn-adm-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalKampanyeZK"><i class="fa-solid fa-plus"></i>Buat Program Sekarang</button>
      </div>
    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($items as $it):
          $t_lbl = ($it->tipe === 'kurban') ? 'Idul Adha / Kurban' : (($it->tipe === 'zakat_mal') ? 'Zakat Mal' : 'Zakat Fitrah');
          $t_cls = ($it->tipe === 'kurban') ? 'badge-simas-gold' : 'badge-simas-emerald';
        ?>
          <div class="col-md-6 col-xl-4">
            <div class="p-3 rounded-4 border bg-white h-100 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <span class="badge <?= $t_cls ?>"><?= $t_lbl ?> &bull; <?= e($it->tahun_hijriah) ?></span>
                <?php if ((int)$it->tampil_publik === 1): ?><span class="badge bg-info-subtle text-info-emphasis border">Info Publik</span><?php endif; ?>
              </div>
              <h3 class="h6 fw-bold text-dark mb-1"><?= e($it->judul) ?></h3>
              <div class="small text-muted mb-3">
                <i class="fa-solid fa-mosque text-success me-1"></i><?= e($it->masjid_nama) ?> &bull; <?= e(format_tanggal_indo($it->tanggal_pelaksanaan)) ?>
              </div>
              <div class="row g-2 text-center small mb-3">
                <div class="col-4"><div class="p-2 rounded-3 bg-light border"><div class="fw-bold text-dark"><?= (int)$it->total_donatur ?></div><div class="text-muted" style="font-size:0.7rem;"><?= ($it->tipe === 'kurban') ? 'Mudhohi' : 'Muzakki' ?></div></div></div>
                <div class="col-4"><div class="p-2 rounded-3 bg-light border"><div class="fw-bold text-success"><?= number_format((float)$it->total_berat_kg, 1) ?> kg</div><div class="text-muted" style="font-size:0.7rem;"><?= ($it->tipe === 'kurban') ? 'Est. Daging' : 'Beras' ?></div></div></div>
                <div class="col-4"><div class="p-2 rounded-3 bg-light border"><div class="fw-bold text-primary"><?= (int)$it->kupon_diambil ?>/<?= (int)$it->total_kupon ?></div><div class="text-muted" style="font-size:0.7rem;">Kupon QR</div></div></div>
              </div>
              <div class="mt-auto pt-2 border-top d-flex gap-2">
                <a href="<?= site_url('admin/zakat-kurban/detail/' . (int)$it->id) ?>" class="btn btn-adm-primary btn-sm flex-fill"><i class="fa-solid fa-folder-open me-1"></i>Kelola &amp; Kupon QR</a>
                <a href="<?= site_url('admin/zakat-kurban/kupon/' . (int)$it->id) ?>" target="_blank" class="btn btn-outline-success btn-sm" title="Cetak Kupon QR"><i class="fa-solid fa-qrcode"></i></a>
                <form action="<?= site_url('admin/zakat-kurban/kampanye-hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Hapus program beserta seluruh datanya?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Buat Kampanye Zakat / Kurban -->
<div class="modal fade" id="modalKampanyeZK" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold"><i class="fa-solid fa-hand-holding-heart text-success me-2"></i>Buat Program Zakat / Kurban Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/zakat-kurban/kampanye-simpan') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body d-grid gap-3 small">
          <?php if (!$is_msj): ?>
            <div>
              <label class="form-label fw-semibold">Masjid / Mushalla <span class="text-danger">*</span></label>
              <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" required>
                <option value="">-- Pilih Masjid/Mushalla --</option>
                <?php foreach ($masjids as $m): ?><option value="<?= (int)$m->id ?>">[<?= e($m->jenis) ?>] <?= e($m->nama) ?></option><?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Jenis Program</label>
              <select name="tipe" class="form-select form-select-sm">
                <option value="zakat_fitrah">Zakat Fitrah</option>
                <option value="kurban">Kurban (Idul Adha)</option>
                <option value="zakat_mal">Zakat Mal / Infak</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Tahun Hijriah</label>
              <input type="text" name="tahun_hijriah" class="form-control form-control-sm" value="1448 H">
            </div>
          </div>
          <div>
            <label class="form-label fw-semibold">Judul Program <span class="text-danger">*</span></label>
            <input type="text" name="judul" class="form-control form-control-sm" placeholder="Contoh: Penyaluran Zakat Fitrah 1448 H / Kurban Idul Adha" required>
          </div>
          <div class="row g-2">
            <div class="col-6"><label class="form-label fw-semibold">Tanggal Pelaksanaan</label><input type="date" name="tanggal_pelaksanaan" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
            <div class="col-6"><label class="form-label fw-semibold">Jumlah RT Binaan</label><input type="number" name="jumlah_rt" class="form-control form-control-sm" value="4" min="1"></div>
          </div>
          <div class="row g-2">
            <div class="col-6"><label class="form-label fw-semibold">Harga Beras / kg (Rp)</label><input type="number" name="harga_beras_per_kg" class="form-control form-control-sm" value="15000" step="500"></div>
            <div class="col-6"><label class="form-label fw-semibold">Takaran Fitrah (kg/jiwa)</label><input type="number" name="berat_fitrah_kg" class="form-control form-control-sm" value="2.5" step="0.1"></div>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="tampil_publik" value="1" id="chkZkPub" checked>
            <label class="form-check-label fw-semibold" for="chkZkPub">Tampilkan info penyaluran di halaman publik "Jumat Ini"</label>
          </div>
        </div>
        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-floppy-disk me-1"></i>Buat Program</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
$page_script = '<script>
$(function(){
  function rp(n){ return "Rp " + Math.round(n).toLocaleString("id-ID"); }
  function upd(){
    var j = Math.max(1, parseInt($("#calcZfJiwa").val(), 10)||1);
    var h = Math.max(1000, parseFloat($("#calcZfHarga").val())||15000);
    $("#calcZfOut").text((j*2.5).toFixed(1) + " kg beras / " + rp(j*2.5*h));
    var hr = parseFloat($("#calcZmHarta").val())||0, em = parseFloat($("#calcZmEmas").val())||1500000;
    var nis = em * 85;
    $("#calcZmNisab").text("Nisab 85 gr emas: " + rp(nis));
    $("#calcZmOut").text(hr >= nis ? ("Wajib Zakat: " + rp(hr*0.025)) : "Belum mencapai nisab");
    var sp = Math.max(0, parseInt($("#calcKbSapi").val(),10)||0), km = Math.max(0, parseInt($("#calcKbKambing").val(),10)||0), rt = Math.max(1, parseInt($("#calcKbRt").val(),10)||1);
    var totKg = sp*75 + km*12;
    $("#calcKbOut").text(totKg + " kg total • " + (totKg/rt).toFixed(1) + " kg / RT (~" + Math.floor(totKg/rt) + " paket)");
  }
  $("#calcZfJiwa,#calcZfHarga,#calcZmHarta,#calcZmEmas,#calcKbSapi,#calcKbKambing,#calcKbRt").on("input", upd);
  upd();
});
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
