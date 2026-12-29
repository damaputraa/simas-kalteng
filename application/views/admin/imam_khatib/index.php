<?php
$role   = $current_user->role_slug;
$is_msj = ($role === 'admin_masjid');
$is_kab = ($role === 'admin_kabkota');
$wa_link = function($hp, $msg) {
    $d = preg_replace('/\D+/', '', (string)$hp);
    if (strlen($d) < 8) return '';
    if (strpos($d, '0') === 0) $d = '62' . substr($d, 1);
    elseif (strpos($d, '8') === 0) $d = '62' . $d;
    return 'https://wa.me/' . $d . '?text=' . rawurlencode($msg);
};
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Jadwal Imam &amp; Khatib Jumat + Bursa Pengganti</h1>
    <p class="adm-page-sub">Kelola jadwal rutin Khatib, Imam &amp; Muadzin Jumat, kirim pengingat 1 klik via WhatsApp, serta koordinasikan pengganti H-1 antar-masjid se-Kabupaten/Kota.</p>
  </div>
  <div class="adm-page-actions">
    <button type="button" class="btn btn-adm-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalJadwalJumat">
      <i class="fa-solid fa-calendar-plus"></i>Tambah Jadwal Jumat
    </button>
    <?php if ($can_bursa): ?>
      <button type="button" class="btn btn-adm-cta-bright btn-sm" data-bs-toggle="modal" data-bs-target="#modalBursaKhatib">
        <i class="fa-solid fa-user-plus"></i>Daftarkan ke Bursa Pengganti
      </button>
    <?php endif; ?>
  </div>
</div>

<?php if ($butuh_cnt > 0): ?>
  <div class="alert alert-danger small d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <i class="fa-solid fa-bell me-2"></i>
      <strong>Perlu Koordinasi Cepat (H-1):</strong> Ada <strong><?= (int)$butuh_cnt ?> jadwal Jumat</strong> berstatus <strong>Butuh Pengganti</strong>!
    </div>
    <?php if ($can_bursa): ?>
      <a href="<?= site_url('admin/imam-khatib?tab=bursa') ?>" class="btn btn-danger btn-sm"><i class="fa-solid fa-people-arrows me-1"></i>Cari Pengganti Sekarang &rarr;</a>
    <?php endif; ?>
  </div>
<?php endif; ?>

<div class="mb-4">
  <div class="adm-pill-tabs">
    <a href="<?= site_url('admin/imam-khatib?tab=jadwal') ?>" class="adm-pill-tab <?= ($tab === 'jadwal') ? 'active' : '' ?>">
      <i class="fa-solid fa-microphone-lines"></i>Jadwal Imam &amp; Khatib Jumat <span class="badge badge-simas-emerald ms-1"><?= count($items) ?></span>
    </a>
    <?php if ($can_bursa): ?>
      <a href="<?= site_url('admin/imam-khatib?tab=bursa') ?>" class="adm-pill-tab <?= ($tab === 'bursa') ? 'active' : '' ?>">
        <i class="fa-solid fa-people-arrows"></i>Bursa Pengganti Se-Kab/Kota <span class="badge bg-warning-subtle text-dark ms-1"><?= count($bursa_items) ?></span>
      </a>
    <?php endif; ?>
  </div>
</div>

<?php if ($tab === 'jadwal'): ?>
  <div class="adm-card">
    <div class="adm-card-head">
      <h2 class="adm-card-title"><i class="fa-solid fa-calendar-week text-success"></i>Daftar Jadwal Imam, Khatib &amp; Muadzin Jumat</h2>
      <a href="<?= site_url('jumat-ini') ?>" target="_blank" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-globe text-primary"></i>Lihat Publik "Jumat Ini"</a>
    </div>
    <div class="adm-card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Cari khatib, imam, tema khutbah, atau masjid..." data-dt-empty="Belum ada jadwal Jumat. Klik Tambah Jadwal Jumat untuk mulai mencatat.">
          <thead>
            <tr>
              <th>Tanggal Jumat</th>
              <?php if (!$is_msj): ?><th>Masjid / Wilayah</th><?php endif; ?>
              <th>Khatib, Imam &amp; Muadzin</th>
              <th>Tema Khutbah</th>
              <th>Status</th>
              <th class="text-end" data-no-sort="true"><?= !empty($can_wa) ? 'Pengingat WA &amp; Aksi' : 'Aksi' ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $it):
              $msg_k = "Assalamu'alaikum Warahmatullahi Wabarakatuh.\nYth. Ustadz " . $it->nama_khatib . ",\nMengingatkan jadwal *Khatib Shalat Jumat* pada:\n• Hari/Tgl: Jumat, " . format_tanggal_indo($it->tanggal_jumat) . "\n• Masjid: " . $it->masjid_nama . " (" . $it->kabupaten_nama . ")" . ($it->tema_khutbah ? ("\n• Tema: " . $it->tema_khutbah) : '') . "\nMohon konfirmasi kesediaannya. Jazakumullahu khairan.";
              $wa_k  = $wa_link($it->hp_khatib, $msg_k);
              $wa_i  = $wa_link($it->hp_imam, "Assalamu'alaikum Ustadz " . $it->nama_imam . ", mengingatkan jadwal *Imam Shalat Jumat* tanggal " . format_tanggal_indo($it->tanggal_jumat) . " di " . $it->masjid_nama . ".");
              $st_map = array(
                  'terjadwal'       => array('bg-info-subtle text-info-emphasis', 'Terjadwal'),
                  'terkonfirmasi'   => array('bg-success-subtle text-success', 'Terkonfirmasi'),
                  'butuh_pengganti' => array('bg-danger text-white', 'Butuh Pengganti!'),
                  'digantikan'      => array('bg-warning-subtle text-dark', 'Digantikan')
              );
              $stm = isset($st_map[$it->status_konfirmasi]) ? $st_map[$it->status_konfirmasi] : $st_map['terjadwal'];
            ?>
              <tr>
                <td class="text-nowrap fw-bold text-dark" data-order="<?= e($it->tanggal_jumat) ?>">
                  <i class="fa-regular fa-calendar text-success me-1"></i><?= e(format_tanggal_indo($it->tanggal_jumat)) ?>
                </td>
                <?php if (!$is_msj): ?>
                  <td>
                    <div class="fw-bold text-dark"><?= e($it->masjid_nama) ?></div>
                    <div class="text-muted" style="font-size:0.74rem;"><?= e($it->kabupaten_nama) ?></div>
                  </td>
                <?php endif; ?>
                <td>
                  <div><span class="badge bg-success-subtle text-success me-1">Khatib</span><strong><?= e($it->nama_khatib) ?></strong></div>
                  <?php if ($it->nama_imam): ?><div class="text-secondary mt-1" style="font-size:0.76rem;"><span class="badge bg-light text-dark border me-1">Imam</span><?= e($it->nama_imam) ?></div><?php endif; ?>
                  <?php if ($it->nama_muadzin): ?><div class="text-muted mt-1" style="font-size:0.74rem;"><span class="badge bg-light text-muted border me-1">Muadzin</span><?= e($it->nama_muadzin) ?></div><?php endif; ?>
                </td>
                <td><?= e($it->tema_khutbah ?: '-') ?></td>
                <td class="text-nowrap"><span class="badge border <?= $stm[0] ?>"><?= $stm[1] ?></span></td>
                <td class="text-end text-nowrap">
                  <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                    <?php if (!empty($can_wa) && $wa_k): ?>
                      <a href="<?= e($wa_k) ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm py-1 px-2" title="Kirim Pengingat WA ke Khatib"><i class="fa-brands fa-whatsapp me-1"></i>WA Khatib</a>
                    <?php endif; ?>
                    <?php if (!empty($can_wa) && $wa_i): ?>
                      <a href="<?= e($wa_i) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm py-1 px-2" title="Kirim Pengingat WA ke Imam"><i class="fa-brands fa-whatsapp"></i></a>
                    <?php endif; ?>
                    <?php if ($it->status_konfirmasi !== 'butuh_pengganti'): ?>
                      <form action="<?= site_url('admin/imam-khatib/status/' . (int)$it->id) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?><input type="hidden" name="status_konfirmasi" value="butuh_pengganti">
                        <button type="submit" class="btn btn-outline-warning btn-sm py-1 px-2 text-dark" title="Tandai Butuh Pengganti H-1 & Cari di Bursa"><i class="fa-solid fa-people-arrows"></i></button>
                      </form>
                    <?php else: ?>
                      <form action="<?= site_url('admin/imam-khatib/status/' . (int)$it->id) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?><input type="hidden" name="status_konfirmasi" value="terkonfirmasi">
                        <button type="submit" class="btn btn-outline-success btn-sm py-1 px-2" title="Tandai Terkonfirmasi"><i class="fa-solid fa-check"></i></button>
                      </form>
                    <?php endif; ?>
                    <form action="<?= site_url('admin/imam-khatib/hapus/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Hapus jadwal Jumat ini?">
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

<?php else: ?>
  <!-- TAB BURSA IMAM & KHATIB PENGGANTI ANTAR-MASJID SE-KAB/KOTA -->
  <div class="adm-card mb-4">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title"><i class="fa-solid fa-people-arrows text-warning"></i>Bursa Imam &amp; Khatib Pengganti Siap Mengisi</h2>
        <div class="small text-muted mt-1">
          <?= ($is_msj || $is_kab)
            ? ('Daftar Ustadz, Khatib & Imam yang siap menggantikan dadakan (H-1) di wilayah <strong>' . e($current_user->kabupaten_nama) . '</strong>.')
            : 'Daftar Imam & Khatib siap mengisi di 14 Kabupaten/Kota Kalimantan Tengah.' ?>
        </div>
      </div>
      <?php if (!$is_msj && !$is_kab): ?>
        <form method="get" action="<?= site_url('admin/imam-khatib') ?>" class="d-flex gap-2">
          <input type="hidden" name="tab" value="bursa">
          <select name="kabupaten_kota_id" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Seluruh Kalteng (14)</option>
            <?php foreach ($kabupatens as $kb): ?>
              <option value="<?= (int)$kb->id ?>" <?= ((int)$bursa_kab_id === (int)$kb->id) ? 'selected' : '' ?>><?= e($kb->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      <?php endif; ?>
    </div>
    <div class="adm-card-body">
      <div class="row g-3">
        <?php if (empty($bursa_items)): ?>
          <div class="col-12">
            <div class="adm-empty py-4">
              <div class="adm-empty-icon"><i class="fa-solid fa-people-arrows"></i></div>
              <div class="fw-semibold text-dark small mb-1">Belum ada Khatib / Imam terdaftar di Bursa Pengganti wilayah ini</div>
              <div class="small mb-3">Klik <strong>Daftarkan ke Bursa Pengganti</strong> untuk menambahkan Ustadz/Imam/Khatib yang siap membantu masjid sekitar.</div>
              <button type="button" class="btn btn-adm-cta-bright btn-sm" data-bs-toggle="modal" data-bs-target="#modalBursaKhatib"><i class="fa-solid fa-user-plus"></i>Daftarkan Sekarang</button>
            </div>
          </div>
        <?php else: foreach ($bursa_items as $b):
          $wa_b = $wa_link($b->no_hp, "Assalamu'alaikum Warahmatullahi Wabarakatuh.\nYth. Ustadz " . $b->nama_lengkap . ", kami dari takmir masjid menghubungi melalui Bursa Pengganti PW DMI Kalteng. Apakah berkenan mengisi sebagai pengganti (" . $b->peran . ") pada Shalat Jumat terdekat?");
          $is_siap = ($b->status_siap === 'siap');
        ?>
          <div class="col-md-6 col-xl-4">
            <div class="p-3 rounded-4 border h-100 d-flex flex-column <?= $is_siap ? 'bg-white border-success-subtle' : 'bg-light' ?>">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div>
                  <span class="badge <?= $is_siap ? 'bg-success text-white' : 'bg-secondary-subtle text-secondary' ?> mb-1">
                    <i class="fa-solid <?= $is_siap ? 'fa-circle-check' : 'fa-clock' ?> me-1"></i><?= $is_siap ? 'Siap Mengisi (Available)' : ucfirst($b->status_siap) ?>
                  </span>
                  <h3 class="h6 fw-bold text-dark mb-0"><?= e($b->nama_lengkap) ?></h3>
                  <div class="small text-success fw-semibold"><?= e($b->peran) ?></div>
                </div>
                <span class="badge badge-simas-slate"><?= e($b->kabupaten_nama) ?></span>
              </div>
              <div class="small text-secondary mb-3 flex-grow-1">
                <?php if ($b->wilayah_jangkauan): ?><div><i class="fa-solid fa-map-pin text-warning me-1"></i>Jangkauan: <?= e($b->wilayah_jangkauan) ?></div><?php endif; ?>
                <?php if ($b->spesialisasi): ?><div><i class="fa-solid fa-book-quran text-success me-1"></i>Tema: <?= e($b->spesialisasi) ?></div><?php endif; ?>
                <?php if ($b->masjid_asal): ?><div class="text-muted"><i class="fa-solid fa-mosque me-1"></i>Asal: <?= e($b->masjid_asal) ?></div><?php endif; ?>
              </div>
              <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                <?php if (!empty($can_wa) && $wa_b): ?>
                  <a href="<?= e($wa_b) ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm flex-fill">
                    <i class="fa-brands fa-whatsapp me-1"></i>Hubungi via WA
                  </a>
                <?php endif; ?>
                <form action="<?= site_url('admin/imam-khatib/bursa-status/' . (int)$b->id) ?>" method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-adm-ghost btn-sm" title="Ubah Status Siap/Terjadwal"><i class="fa-solid fa-rotate"></i></button>
                </form>
                <form action="<?= site_url('admin/imam-khatib/bursa-hapus/' . (int)$b->id) ?>" method="post" class="d-inline" data-confirm="Hapus dari Bursa Pengganti?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<!-- Modal Tambah Jadwal Jumat -->
<div class="modal fade" id="modalJadwalJumat" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold"><i class="fa-solid fa-microphone-lines text-success me-2"></i>Tambah Jadwal Imam &amp; Khatib Jumat</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/imam-khatib/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body d-grid gap-3 small">
          <?php if (!$is_msj): ?>
            <div>
              <label class="form-label fw-semibold">Pilih Masjid / Mushalla <span class="text-danger">*</span></label>
              <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" required>
                <option value="">-- Pilih Masjid/Mushalla --</option>
                <?php foreach ($masjids as $m): ?>
                  <option value="<?= (int)$m->id ?>">[<?= e($m->jenis) ?>] <?= e($m->nama) ?> (<?= e($m->kabupaten_nama) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>
          <div class="row g-2">
            <div class="col-md-5">
              <label class="form-label fw-semibold">Tanggal Jumat <span class="text-danger">*</span></label>
              <input type="date" name="tanggal_jumat" class="form-control form-control-sm" value="<?= e($next_fri) ?>" required>
            </div>
            <div class="col-md-7">
              <label class="form-label fw-semibold">Status Konfirmasi</label>
              <select name="status_konfirmasi" class="form-select form-select-sm">
                <option value="terjadwal">Terjadwal</option>
                <option value="terkonfirmasi">Terkonfirmasi Hadir</option>
                <option value="butuh_pengganti">Butuh Pengganti (H-1)</option>
              </select>
            </div>
          </div>
          <div class="row g-2">
            <div class="col-md-7">
              <label class="form-label fw-semibold">Nama Khatib <span class="text-danger">*</span></label>
              <input type="text" name="nama_khatib" list="sdmJumatList" class="form-control form-control-sm" placeholder="Contoh: Ust. H. Ahmad Fauzi, Lc." required>
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">No. WhatsApp Khatib</label>
              <input type="text" name="hp_khatib" class="form-control form-control-sm" placeholder="08xxxxxxxxxx">
            </div>
          </div>
          <div class="row g-2">
            <div class="col-md-7">
              <label class="form-label fw-semibold">Nama Imam</label>
              <input type="text" name="nama_imam" list="sdmJumatList" class="form-control form-control-sm" placeholder="Kosongkan jika sama dengan Khatib">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">No. WhatsApp Imam</label>
              <input type="text" name="hp_imam" class="form-control form-control-sm" placeholder="08xxxxxxxxxx">
            </div>
          </div>
          <div class="row g-2">
            <div class="col-md-7">
              <label class="form-label fw-semibold">Nama Muadzin / Bilal</label>
              <input type="text" name="nama_muadzin" list="sdmJumatList" class="form-control form-control-sm" placeholder="Opsional">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">No. WhatsApp Muadzin</label>
              <input type="text" name="hp_muadzin" class="form-control form-control-sm" placeholder="08xxxxxxxxxx">
            </div>
          </div>
          <div>
            <label class="form-label fw-semibold">Tema / Judul Khutbah</label>
            <input type="text" name="tema_khutbah" class="form-control form-control-sm" placeholder="Contoh: Memakmurkan Masjid di Era Digital">
          </div>
          <?php if (!empty($sdm_list)): ?>
            <datalist id="sdmJumatList">
              <?php foreach ($sdm_list as $sd): ?><option value="<?= e($sd->nama_lengkap) ?>"><?php endforeach; ?>
            </datalist>
          <?php endif; ?>
        </div>
        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Jadwal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if ($can_bursa): ?>
<!-- Modal Tambah Bursa Pengganti -->
<div class="modal fade" id="modalBursaKhatib" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-white border-bottom">
        <h5 class="modal-title h6 fw-bold"><i class="fa-solid fa-people-arrows text-warning me-2"></i>Daftarkan Imam / Khatib Siap Pengganti</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= site_url('admin/imam-khatib/bursa-simpan') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body d-grid gap-3 small">
          <?php if (!$is_msj && !$is_kab): ?>
            <div>
              <label class="form-label fw-semibold">Wilayah Kabupaten / Kota <span class="text-danger">*</span></label>
              <select name="kabupaten_kota_id" class="form-select form-select-sm" required>
                <option value="">-- Pilih Kab/Kota --</option>
                <?php foreach ($kabupatens as $kb): ?><option value="<?= (int)$kb->id ?>"><?= e($kb->nama) ?></option><?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>
          <div>
            <label class="form-label fw-semibold">Nama Lengkap Ustadz / Khatib / Imam <span class="text-danger">*</span></label>
            <input type="text" name="nama_lengkap" class="form-control form-control-sm" required>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Peran Siap Diisi</label>
              <select name="peran" class="form-select form-select-sm">
                <option value="Imam & Khatib">Imam &amp; Khatib</option>
                <option value="Khatib">Khusus Khatib</option>
                <option value="Imam">Khusus Imam</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">No. WhatsApp <span class="text-danger">*</span></label>
              <input type="text" name="no_hp" class="form-control form-control-sm" placeholder="08xxxxxxxxxx" required>
            </div>
          </div>
          <div>
            <label class="form-label fw-semibold">Wilayah Jangkauan / Kecamatan</label>
            <input type="text" name="wilayah_jangkauan" class="form-control form-control-sm" placeholder="Contoh: Kec. Jekan Raya & Pahandut">
          </div>
          <div>
            <label class="form-label fw-semibold">Bidang / Spesialisasi Khutbah</label>
            <input type="text" name="spesialisasi" class="form-control form-control-sm" placeholder="Contoh: Fiqih Muamalah, Keluarga Sakinah, Akhlak">
          </div>
        </div>
        <div class="modal-footer bg-white border-top">
          <button type="button" class="btn btn-adm-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-adm-primary btn-sm px-3"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan ke Bursa</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
