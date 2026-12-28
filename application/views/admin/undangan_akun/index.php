<?php
$is_kab = ($current_user->role_slug === 'admin_kabkota');
$wa_role_check = ($current_user->role_slug === 'dewaman') ? 'super_admin' : $current_user->role_slug;
$can_wa_invite = $this->Feature_model->is_enabled($wa_role_check, 'undangan_akun_whatsapp');
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Buat Link &amp; Instruksi Akun Pengurus Masjid</h1>
    <p class="adm-page-sub">
      Kirim tautan pendaftaran khusus beserta instruksi kepada pengurus <strong>Masjid / Mushalla yang sudah terdaftar</strong>
      <?= $is_kab ? (' di wilayah <strong>' . e($current_user->kabupaten_nama) . '</strong>') : ' di seluruh Kalimantan Tengah' ?>.
      Akun yang dibuat melalui tautan otomatis terhubung ke Masjid/Mushalla tersebut.
    </p>
  </div>
  <div class="adm-page-actions">
    <?php if (feature_enabled('ri_import_excel', $current_user->role_slug)): ?>
      <a href="<?= site_url('admin/rumah-ibadah/template-excel') ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-excel text-success"></i>Template Excel</a>
    <?php endif; ?>
    <a href="<?= site_url('admin/rumah-ibadah/tambah') ?>" class="btn btn-adm-cta-bright btn-sm px-3"><i class="fa-solid fa-mosque"></i>Daftarkan Masjid Baru Dulu</a>
  </div>
</div>

<?php if (!empty($unverified_notice)): ?>
  <div class="alert alert-warning small mb-4">
    <i class="fa-solid fa-lock me-2 text-warning"></i><strong>Belum Dapat Membuat Link Akun:</strong> <?= e($unverified_notice) ?>
  </div>
<?php endif; ?>

<?php if ($new_invite):
  $invite_url = site_url('daftar-akun/' . $new_invite->token);
  $wa_text = trim($new_invite->instruksi) . "\n\nLink Pendaftaran Akun:\n" . $invite_url . "\n(Berlaku hingga " . format_tanggal_indo($new_invite->expires_at, TRUE) . ")";
  $wa_hp = preg_replace('/\D+/', '', (string)$new_invite->no_hp_penerima);
  if (strpos($wa_hp, '0') === 0) $wa_hp = '62' . substr($wa_hp, 1);
  $wa_href = 'https://wa.me/' . $wa_hp . '?text=' . rawurlencode($wa_text);
?>
  <div class="adm-card mb-4 border-success" style="border-left:5px solid #059669 !important; background:#f0fdf4;">
    <div class="adm-card-body">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
        <div>
          <span class="badge bg-success text-white mb-1"><i class="fa-solid fa-check me-1"></i>Link Siap Dikirim</span>
          <h2 class="h6 fw-bold text-dark mb-0"><?= e($new_invite->masjid_nama) ?> (<code><?= e($new_invite->kode_registrasi) ?></code>)</h2>
        </div>
        <small class="text-muted">Berlaku sampai: <strong><?= e(format_tanggal_indo($new_invite->expires_at, TRUE)) ?></strong></small>
      </div>
      <div class="input-group input-group-sm mb-2">
        <input type="text" id="newInviteUrl" class="form-control font-monospace bg-white" value="<?= e($invite_url) ?>" readonly>
        <button type="button" class="btn btn-adm-primary" onclick="copyTextValue('#newInviteUrl', this)"><i class="fa-regular fa-copy me-1"></i>Salin Link</button>
      </div>
      <textarea id="newInviteFullText" class="d-none"><?= e($wa_text) ?></textarea>
      <div class="d-flex flex-wrap gap-2 mt-2">
        <button type="button" class="btn btn-outline-success btn-sm" onclick="copyTextValue('#newInviteFullText', this)">
          <i class="fa-regular fa-clipboard me-1"></i>Salin Link + Teks Instruksi Lengkap
        </button>
        <?php if ($can_wa_invite): ?>
          <a href="<?= e($wa_href) ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm">
            <i class="fa-brands fa-whatsapp me-1"></i>Kirim via WhatsApp
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php
  $cua_f = card_enabled('card_ua_form', $current_user->role_slug);
  $cua_r = card_enabled('card_ua_riwayat', $current_user->role_slug);
?>
<?php if ($cua_f || $cua_r): ?>
<div class="row g-4">
  <?php if ($cua_f): ?>
  <div class="<?= $cua_r ? 'col-lg-5' : 'col-12' ?>">
    <div class="adm-card sticky-lg-top" style="top:84px;">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-link text-success"></i>Generate Tautan Baru</h2>
      </div>
      <div class="adm-card-body">
        <?php if (!empty($pending_masjid_count)): ?>
          <div class="alert alert-info py-2 px-3 small mb-3">
            <i class="fa-solid fa-clock me-1"></i>
            Terdapat <strong><?= (int)$pending_masjid_count ?></strong> Masjid/Mushalla yang masih <strong>Menunggu Verifikasi Admin Provinsi</strong>. Tautan akun pengurus baru dapat dibuat setelah diverifikasi oleh Admin Prov. (PW DMI).
          </div>
        <?php endif; ?>

        <?php if (empty($masjids)): ?>
          <div class="alert alert-warning small mb-0">
            <i class="fa-solid fa-triangle-exclamation me-1"></i>
            <strong>Belum ada Masjid/Mushalla yang berstatus Terverifikasi</strong> di wilayah Anda.
            <?= !empty($pending_masjid_count)
              ? 'Masjid yang baru didaftarkan harus menunggu verifikasi (disetujui) oleh <strong>Admin Prov. (PW DMI)</strong> terlebih dahulu sebelum link akun pengurus dapat dibuat.'
              : 'Silakan daftarkan data dasar Masjid/Mushalla terlebih dahulu lalu tunggu verifikasi Admin Prov. (PW DMI).' ?>
            <div class="d-flex flex-wrap gap-2 mt-2">
              <a href="<?= site_url('admin/rumah-ibadah/tambah') ?>" class="btn btn-adm-cta-bright btn-sm"><i class="fa-solid fa-mosque"></i>Daftarkan Masjid Baru</a>
              <?php if (feature_enabled('ri_import_excel', $current_user->role_slug)): ?>
                <a href="<?= site_url('admin/rumah-ibadah') ?>" class="btn btn-adm-ghost btn-sm"><i class="fa-solid fa-file-excel text-success"></i>Import Excel Masjid</a>
              <?php endif; ?>
            </div>
          </div>
        <?php else: ?>
          <form action="<?= site_url('admin/undangan-akun/buat') ?>" method="post" class="d-grid gap-3 small">
            <?= csrf_field() ?>
            <div>
              <?php $taken_map = isset($taken_masjids) && is_array($taken_masjids) ? $taken_masjids : array(); ?>
              <label class="form-label fw-semibold">Pilih Masjid / Mushalla Terverifikasi (Ketik Manual) <span class="text-danger">*</span></label>
              <select name="rumah_ibadah_id" class="form-select form-select-sm adm-select-search" data-search-placeholder="Ketik nama masjid/mushalla terverifikasi..." required>
                <option value="">-- Pilih Masjid/Mushalla Terverifikasi --</option>
                <?php foreach ($masjids as $m):
                  $m_users = isset($taken_map[(int)$m->id]) && is_array($taken_map[(int)$m->id]) ? $taken_map[(int)$m->id] : array();
                  $m_cnt   = count($m_users);
                  $is_full = ($m_cnt >= 2);
                ?>
                  <option value="<?= (int)$m->id ?>" <?= ((int)$pre_mid === (int)$m->id && !$is_full) ? 'selected' : '' ?> <?= $is_full ? 'disabled data-hidden="1"' : '' ?>>
                    [<?= e($m->jenis) ?>] <?= e($m->nama) ?><?= $m_cnt > 0 ? (' (' . $m_cnt . '/2 akun: ' . e(implode(', ', $m_users)) . ($is_full ? ' — Penuh' : '') . ')') : '' ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="form-text">Hanya Masjid/Mushalla yang sudah <strong>Terverifikasi Admin Provinsi</strong> dan belum penuh kuotanya yang dapat dibuatkan link (maksimal <strong>2 akun</strong> pengurus per Masjid/Mushalla).</div>
            </div>
            <div class="row g-2">
              <div class="col-sm-6">
                <label class="form-label fw-semibold">Nama Penerima / Pengurus</label>
                <input type="text" name="nama_penerima" class="form-control form-control-sm" placeholder="Contoh: Ketua / Sekretaris Takmir">
              </div>
              <div class="col-sm-6">
                <label class="form-label fw-semibold">No. WhatsApp / HP</label>
                <input type="text" name="no_hp_penerima" class="form-control form-control-sm" placeholder="08xxxxxxxxxx">
              </div>
            </div>
            <div>
              <label class="form-label fw-semibold">Masa Berlaku Link</label>
              <select name="masa_berlaku_hari" class="form-select form-select-sm">
                <option value="3">3 Hari</option>
                <option value="7" selected>7 Hari (Rekomendasi)</option>
                <option value="14">14 Hari</option>
                <option value="30">30 Hari</option>
              </select>
            </div>
            <div>
              <label class="form-label fw-semibold">Instruksi Khusus untuk Pengurus (Opsional — ada template otomatis)</label>
              <textarea name="instruksi" rows="4" class="form-control form-control-sm" placeholder="Kosongkan untuk menggunakan teks instruksi standar otomatis, atau ketik arahan khusus dari PD DMI..."></textarea>
            </div>
            <button type="submit" class="btn btn-adm-primary py-2"><i class="fa-solid fa-paper-plane"></i>Buat Link &amp; Instruksi</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($cua_r): ?>
  <div class="<?= $cua_f ? 'col-lg-7' : 'col-12' ?>">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-clock-rotate-left text-success"></i>Riwayat Link Pembuatan Akun (<?= count($items) ?>)</h2>
      </div>
      <div class="adm-card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle adm-table adm-datatable w-100 small" data-dt-placeholder="Cari masjid, penerima, status..." data-dt-empty="Belum ada link undangan yang dibuat.">
            <thead>
              <tr>
                <th>Masjid / Mushalla</th>
                <th>Penerima</th>
                <th>Status &amp; Berlaku</th>
                <th class="text-end" data-no-sort="true">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $it):
                $url = site_url('daftar-akun/' . $it->token);
                $is_exp = ($it->status === 'aktif' && strtotime($it->expires_at) < time());
                $st = $is_exp ? 'kedaluwarsa' : $it->status;
                $wa_msg = trim((string)$it->instruksi) . "\n\nLink Pendaftaran Akun:\n" . $url;
                $hp_clean = preg_replace('/\D+/', '', (string)$it->no_hp_penerima);
                if (strpos($hp_clean, '0') === 0) $hp_clean = '62' . substr($hp_clean, 1);
              ?>
                <tr>
                  <td>
                    <div class="fw-bold text-dark"><?= e($it->masjid_nama) ?></div>
                    <div class="text-muted" style="font-size:0.74rem;"><code><?= e($it->kode_registrasi) ?></code> &bull; <?= e($it->kabupaten_nama) ?></div>
                  </td>
                  <td>
                    <div><?= e($it->nama_penerima ?: '-') ?></div>
                    <div class="text-muted" style="font-size:0.74rem;"><?= e($it->no_hp_penerima ?: '-') ?></div>
                  </td>
                  <td>
                    <?php if ($st === 'aktif'): ?>
                      <span class="badge bg-success-subtle text-success">Aktif</span>
                      <div class="text-muted mt-1" style="font-size:0.72rem;">s/d <?= e(format_tanggal_indo($it->expires_at)) ?></div>
                    <?php elseif ($st === 'digunakan'): ?>
                      <span class="badge bg-primary-subtle text-primary">Digunakan</span>
                      <div class="text-muted mt-1" style="font-size:0.72rem;">Akun: <code><?= e($it->used_username) ?></code></div>
                    <?php elseif ($st === 'dicabut'): ?>
                      <span class="badge bg-danger-subtle text-danger">Dicabut</span>
                    <?php else: ?>
                      <span class="badge bg-secondary-subtle text-secondary">Kedaluwarsa</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end text-nowrap">
                    <?php if ($st === 'aktif'): ?>
                      <div class="d-inline-flex gap-1">
                        <button type="button" class="btn btn-adm-ghost adm-action-btn" title="Salin Link" onclick="copyRawText(<?= e(json_encode($url)) ?>, this)"><i class="fa-regular fa-copy"></i></button>
                        <?php if ($can_wa_invite): ?>
                          <a href="<?= e('https://wa.me/' . $hp_clean . '?text=' . rawurlencode($wa_msg)) ?>" target="_blank" rel="noopener" class="btn btn-outline-success adm-action-btn" title="Kirim via WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                        <?php endif; ?>
                        <form action="<?= site_url('admin/undangan-akun/cabut/' . (int)$it->id) ?>" method="post" class="d-inline" data-confirm="Cabut tautan ini sehingga tidak bisa dipakai lagi?">
                          <?= csrf_field() ?>
                          <button type="submit" class="btn btn-outline-danger adm-action-btn" title="Cabut Link"><i class="fa-solid fa-ban"></i></button>
                        </form>
                      </div>
                    <?php else: ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php
$page_script = '<script>
function copyRawText(str, btn) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(str);
  } else {
    var ta = document.createElement("textarea");
    ta.value = str; document.body.appendChild(ta); ta.select(); document.execCommand("copy"); document.body.removeChild(ta);
  }
  var orig = btn.innerHTML;
  btn.innerHTML = "<i class=\"fa-solid fa-check text-success\"></i>";
  setTimeout(function(){ btn.innerHTML = orig; }, 1400);
}
function copyTextValue(sel, btn) {
  var el = document.querySelector(sel);
  if (!el) return;
  copyRawText(el.value || el.textContent, btn);
}
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
