<?php $is_kurban = ($kamp->tipe === 'kurban'); ?>
<div class="adm-page-head">
  <div>
    <a href="<?= site_url('admin/zakat-kurban') ?>" class="small fw-semibold text-decoration-none d-inline-block mb-1">&larr; Semua Program Zakat &amp; Kurban</a>
    <h1 class="adm-page-title"><?= e($kamp->judul) ?></h1>
    <p class="adm-page-sub"><?= e($kamp->masjid_nama) ?> &bull; <?= e($kamp->tahun_hijriah) ?> &bull; Target Distribusi <strong><?= (int)$kamp->jumlah_rt ?> RT</strong></p>
  </div>
  <div class="adm-page-actions">
    <a href="<?= site_url('admin/zakat-kurban/kupon/' . (int)$kamp->id) ?>" target="_blank" class="btn btn-adm-cta-bright btn-sm px-3">
      <i class="fa-solid fa-qrcode"></i>Cetak Semua Kupon Antrean QR (<?= count($distribusi) ?>)
    </a>
  </div>
</div>

<!-- Ringkasan Otomatis Perhitungan Jatah per RT -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="adm-stat-card adm-stat-soft soft-emerald">
      <div class="adm-stat-top"><span class="adm-stat-label"><?= $is_kurban ? 'Total Mudhohi / Hewan' : 'Total Muzakki / Jiwa' ?></span><span class="adm-stat-icon"><i class="fa-solid fa-users"></i></span></div>
      <div class="adm-stat-value"><?= count($donaturs) ?></div>
      <div class="adm-stat-foot"><?= $is_kurban ? ('Sapi: ' . $rekap['tot_sapi'] . ' • Kambing: ' . $rekap['tot_kambing']) : ('Total Jiwa: ' . (int)$rekap['tot_jiwa']) ?></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="adm-stat-card adm-stat-soft soft-amber">
      <div class="adm-stat-top"><span class="adm-stat-label"><?= $is_kurban ? 'Total Estimasi Daging' : 'Total Beras Terkumpul' ?></span><span class="adm-stat-icon"><i class="fa-solid fa-scale-balanced"></i></span></div>
      <div class="adm-stat-value"><?= number_format($rekap['tot_kg'], 1) ?> kg</div>
      <div class="adm-stat-foot">Jatah rata-rata: <strong><?= number_format($rekap['jatah_per_rt_kg'], 1) ?> kg / RT</strong></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="adm-stat-card adm-stat-soft soft-ocean">
      <div class="adm-stat-top"><span class="adm-stat-label">Total Uang Terkumpul</span><span class="adm-stat-icon"><i class="fa-solid fa-wallet"></i></span></div>
      <div class="adm-stat-value" style="font-size:1.35rem;"><?= format_rupiah($rekap['tot_rp']) ?></div>
      <div class="adm-stat-foot">Jatah/RT: <strong><?= format_rupiah($rekap['jatah_per_rt_rp']) ?></strong></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="adm-stat-card adm-stat-soft soft-indigo">
      <div class="adm-stat-top"><span class="adm-stat-label">Kupon Antrean QR</span><span class="adm-stat-icon"><i class="fa-solid fa-qrcode"></i></span></div>
      <div class="adm-stat-value"><?= count($distribusi) ?></div>
      <div class="adm-stat-foot">Siap cetak &amp; verifikasi ambil</div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Kiri: Catat Muzakki / Mudhohi -->
  <div class="col-lg-6">
    <div class="adm-card mb-4">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-user-plus text-success"></i>Catat <?= $is_kurban ? 'Mudhohi / Hewan Kurban' : 'Muzakki (Pemberi Zakat)' ?></h2>
      </div>
      <div class="adm-card-body">
        <form action="<?= site_url('admin/zakat-kurban/donatur-simpan/' . (int)$kamp->id) ?>" method="post" class="row g-2 small mb-3 pb-3 border-bottom">
          <?= csrf_field() ?>
          <div class="col-md-6"><label class="form-label mb-1 fw-semibold">Nama <?= $is_kurban ? 'Mudhohi / Kelompok' : 'Muzakki' ?> *</label><input type="text" name="nama" class="form-control form-control-sm" required></div>
          <div class="col-md-3"><label class="form-label mb-1 fw-semibold">RT / RW</label><input type="text" name="rt_rw" class="form-control form-control-sm" placeholder="RT 01"></div>
          <div class="col-md-3"><label class="form-label mb-1 fw-semibold"><?= $is_kurban ? 'Jenis Hewan' : 'Bentuk' ?></label>
            <select name="jenis_hewan" class="form-select form-select-sm">
              <?php if ($is_kurban): ?>
                <option value="Sapi">Sapi (~75 kg)</option>
                <option value="Kambing">Kambing (~12 kg)</option>
                <option value="Domba">Domba (~12 kg)</option>
              <?php else: ?>
                <option value="Beras">Beras (auto <?= (float)$kamp->berat_fitrah_kg ?> kg/jw)</option>
                <option value="Uang">Uang Tunai</option>
              <?php endif; ?>
            </select>
          </div>
          <div class="col-4"><label class="form-label mb-1 fw-semibold">Jiwa / Org</label><input type="number" name="jumlah_jiwa" class="form-control form-control-sm" value="<?= $is_kurban ? '7' : '1' ?>" min="1"></div>
          <div class="col-4"><label class="form-label mb-1 fw-semibold">Berat (kg) <small class="text-muted">(auto)</small></label><input type="number" name="berat_kg" class="form-control form-control-sm" step="0.1" placeholder="Otomatis"></div>
          <div class="col-4"><label class="form-label mb-1 fw-semibold">Nominal (Rp)</label><input type="number" name="nominal_rp" class="form-control form-control-sm" step="1000" placeholder="Otomatis"></div>
          <div class="col-12"><button type="submit" class="btn btn-adm-primary btn-sm w-100"><i class="fa-solid fa-plus me-1"></i>Simpan Data</button></div>
        </form>

        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle small mb-0">
            <thead><tr><th>Nama &amp; RT</th><th>Jenis</th><th class="text-end">Berat / Rp</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
              <?php if (empty($donaturs)): ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data tercatat.</td></tr>
              <?php else: foreach ($donaturs as $d): ?>
                <tr>
                  <td><div class="fw-bold"><?= e($d->nama) ?></div><div class="text-muted" style="font-size:0.72rem;"><?= e($d->rt_rw ?: '-') ?> &bull; <?= (int)$d->jumlah_jiwa ?> org</div></td>
                  <td><span class="badge badge-simas-slate"><?= e($d->jenis_hewan) ?></span></td>
                  <td class="text-end tabular-nums">
                    <?php if ((float)$d->berat_kg > 0): ?><div class="fw-bold text-success"><?= number_format((float)$d->berat_kg, 1) ?> kg</div><?php endif; ?>
                    <?php if ((float)$d->nominal_rp > 0): ?><div class="fw-bold text-primary"><?= format_rupiah($d->nominal_rp) ?></div><?php endif; ?>
                  </td>
                  <td class="text-end">
                    <form action="<?= site_url('admin/zakat-kurban/donatur-hapus/' . (int)$d->id) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger adm-action-btn"><i class="fa-solid fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Kanan: Distribusi & Kupon Antrean QR Code -->
  <div class="col-lg-6" id="secDistribusi">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-qrcode text-primary"></i>Distribusi &amp; Kupon Antrean QR (<?= count($distribusi) ?>)</h2>
      </div>
      <div class="adm-card-body">
        <form action="<?= site_url('admin/zakat-kurban/distribusi-simpan/' . (int)$kamp->id) ?>" method="post" class="row g-2 small mb-3 pb-3 border-bottom">
          <?= csrf_field() ?>
          <div class="col-md-5"><label class="form-label mb-1 fw-semibold">Nama Penerima / Label</label><input type="text" name="nama_penerima" class="form-control form-control-sm" placeholder="Kosong = Auto RT #1..N"></div>
          <div class="col-md-3"><label class="form-label mb-1 fw-semibold">RT / RW</label><input type="text" name="rt_rw" class="form-control form-control-sm" value="RT 01"></div>
          <div class="col-md-4"><label class="form-label mb-1 fw-semibold">Kategori</label>
            <select name="kategori_mustahik" class="form-select form-select-sm">
              <option value="Warga Umum">Warga Umum</option>
              <option value="Fakir">Fakir</option>
              <option value="Miskin">Miskin</option>
              <option value="Amil">Amil / Panitia</option>
              <option value="Mudhohi">Mudhohi (1/3)</option>
            </select>
          </div>
          <div class="col-7"><label class="form-label mb-1 fw-semibold">Jatah Paket</label><input type="text" name="jatah_paket" class="form-control form-control-sm" value="<?= $is_kurban ? '1 Paket Daging (1 kg)' : '1 Paket Beras (3 kg)' ?>"></div>
          <div class="col-5"><label class="form-label mb-1 fw-semibold">Buat Sekaligus (Kupon)</label><input type="number" name="jumlah_kupon_batch" class="form-control form-control-sm" value="5" min="1" max="50"></div>
          <div class="col-12"><button type="submit" class="btn btn-adm-cta-bright btn-sm w-100"><i class="fa-solid fa-qrcode me-1"></i>Generate Kupon QR Code</button></div>
        </form>

        <div class="table-responsive" style="max-height:420px; overflow-y:auto;">
          <table class="table table-sm table-hover align-middle small mb-0">
            <thead><tr><th>Kode Kupon &amp; Penerima</th><th>RT / Paket</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
              <?php if (empty($distribusi)): ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada kupon dibuat.</td></tr>
              <?php else: foreach ($distribusi as $p): ?>
                <tr>
                  <td>
                    <code class="fw-bold text-success"><?= e($p->kode_kupon) ?></code>
                    <div class="fw-semibold text-dark"><?= e($p->nama_penerima) ?></div>
                  </td>
                  <td><div><?= e($p->rt_rw) ?> &bull; <?= e($p->kategori_mustahik) ?></div><div class="text-muted" style="font-size:0.72rem;"><?= e($p->jatah_paket) ?></div></td>
                  <td>
                    <?= ($p->status_ambil === 'sudah') ? '<span class="badge bg-success text-white">Diambil</span>' : '<span class="badge bg-warning-subtle text-dark">Belum</span>' ?>
                  </td>
                  <td class="text-end text-nowrap">
                    <form action="<?= site_url('admin/zakat-kurban/distribusi-ambil/' . (int)$p->id) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?><button type="submit" class="btn btn-outline-success adm-action-btn" title="Tandai Diambil / Batal"><i class="fa-solid fa-check"></i></button>
                    </form>
                    <form action="<?= site_url('admin/zakat-kurban/distribusi-hapus/' . (int)$p->id) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger adm-action-btn" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
