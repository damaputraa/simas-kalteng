<?php
$def_masjid = $masjid ? $masjid->nama : ($current_user->kabupaten_nama ? ('PD DMI ' . $current_user->kabupaten_nama) : 'PW DMI Prov Kalteng');
$def_alamat = $masjid ? trim($masjid->alamat . ', ' . $masjid->kabupaten_nama) : 'Kalimantan Tengah';
?>
<div class="adm-page-head">
  <div>
    <h1 class="adm-page-title">Generator Banner &amp; Poster Masjid Otomatis</h1>
    <p class="adm-page-sub">Pilih jadwal khatib Jumat atau kajian yang sudah ada (atau ketik manual), lalu unduh gambar poster HD siap kirim ke <strong>Grup WhatsApp, Story WA, maupun Layar TV Masjid</strong> lengkap dengan identitas PW DMI Prov Kalteng.</p>
  </div>
</div>

<div class="row g-4 align-items-start">
  <div class="col-lg-5">
    <div class="adm-card sticky-lg-top" style="top:84px;">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-solid fa-wand-magic-sparkles text-success"></i>Pengaturan Poster Otomatis</h2>
      </div>
      <div class="adm-card-body d-grid gap-3 small">
        <div>
          <label class="form-label fw-semibold">Isi Cepat dari Data Sistem (Opsional)</label>
          <select id="psQuickPick" class="form-select form-select-sm">
            <option value="">-- Ketik Manual atau Pilih Jadwal Tersimpan --</option>
            <?php if (!empty($jumats)): ?>
              <optgroup label="Jadwal Khatib &amp; Imam Jumat">
                <?php foreach ($jumats as $j): ?>
                  <option value="jumat"
                    data-eyebrow="JADWAL SHALAT JUMAT"
                    data-judul="<?= e($j->tema_khutbah ?: 'Khutbah & Shalat Jumat Berjamaah') ?>"
                    data-pengisi="Khatib: <?= e($j->nama_khatib) ?><?= $j->nama_imam ? (' • Imam: ' . e($j->nama_imam)) : '' ?>"
                    data-waktu="Jumat, <?= e(format_tanggal_indo($j->tanggal_jumat)) ?> • 11:30 WIB"
                    data-masjid="<?= e($j->masjid_nama) ?>"
                    data-lokasi="<?= e($j->kabupaten_nama) ?>">
                    [Jumat <?= e(format_tanggal_indo($j->tanggal_jumat)) ?>] <?= e($j->nama_khatib) ?> — <?= e($j->masjid_nama) ?>
                  </option>
                <?php endforeach; ?>
              </optgroup>
            <?php endif; ?>
            <?php if (!empty($kegiatan)): ?>
              <optgroup label="Jadwal Kajian &amp; Kegiatan Masjid">
                <?php foreach ($kegiatan as $k): ?>
                  <option value="kajian"
                    data-eyebrow="<?= e(strtoupper($k->kategori)) ?>"
                    data-judul="<?= e($k->judul) ?>"
                    data-pengisi="<?= e($k->penceramah ? ('Bersama: ' . $k->penceramah) : 'Terbuka untuk Umum') ?>"
                    data-waktu="<?= e(format_tanggal_indo($k->tanggal)) ?><?= $k->waktu ? (' • ' . e($k->waktu)) : '' ?>"
                    data-masjid="<?= e($k->masjid_nama) ?>"
                    data-lokasi="<?= e($k->lokasi ?: $k->masjid_nama) ?>">
                    [<?= e(format_tanggal_indo($k->tanggal)) ?>] <?= e($k->judul) ?>
                  </option>
                <?php endforeach; ?>
              </optgroup>
            <?php endif; ?>
          </select>
        </div>

        <div class="row g-2">
          <div class="col-6">
            <label class="form-label fw-semibold">Format Ukuran</label>
            <select id="psFormat" class="form-select form-select-sm">
              <option value="square">Kotak WA / Feed (1080×1080)</option>
              <option value="story">Story / Status WA (1080×1920)</option>
              <option value="tv">Layar TV Masjid (1920×1080)</option>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold">Tema Warna</label>
            <select id="psTheme" class="form-select form-select-sm">
              <option value="emerald">Emerald Emas DMI</option>
              <option value="night">Malam Elegan</option>
              <option value="cream">Krem Klasik</option>
              <option value="royal">Biru Harmoni</option>
            </select>
          </div>
        </div>

        <div><label class="form-label fw-semibold">Label Atas (Badge)</label><input type="text" id="psEyebrow" class="form-control form-control-sm" value="KAJIAN &amp; SHALAT JUMAT"></div>
        <div><label class="form-label fw-semibold">Judul Utama Poster</label><input type="text" id="psJudul" class="form-control form-control-sm" value="Memakmurkan Masjid, Menguatkan Ukhuwah Islamiyah"></div>
        <div><label class="form-label fw-semibold">Nama Khatib / Pemateri / Pengisi</label><input type="text" id="psPengisi" class="form-control form-control-sm" value="Ust. H. Ahmad Fauzi, Lc., M.A."></div>
        <div><label class="form-label fw-semibold">Hari, Tanggal &amp; Waktu</label><input type="text" id="psWaktu" class="form-control form-control-sm" value="Jumat, <?= e(format_tanggal_indo(date('Y-m-d'))) ?> • 11:30 WIB"></div>
        <div><label class="form-label fw-semibold">Nama Masjid / Penyelenggara</label><input type="text" id="psMasjid" class="form-control form-control-sm" value="<?= e($def_masjid) ?>"></div>
        <div><label class="form-label fw-semibold">Alamat / Lokasi</label><input type="text" id="psLokasi" class="form-control form-control-sm" value="<?= e($def_alamat) ?>"></div>

        <div class="d-grid gap-2 pt-2">
          <button type="button" id="btnDownloadPoster" class="btn btn-adm-primary py-2"><i class="fa-solid fa-download me-1"></i>Unduh Poster PNG (Resolusi HD)</button>
          <a id="btnSharePosterWa" href="#" target="_blank" rel="noopener" class="btn btn-success btn-sm py-2"><i class="fa-brands fa-whatsapp me-1"></i>Salin &amp; Bagikan Teks ke WhatsApp</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="adm-card">
      <div class="adm-card-head">
        <h2 class="adm-card-title"><i class="fa-regular fa-image text-success"></i>Pratinjau Live Poster</h2>
        <span class="badge badge-simas-emerald" id="psDimBadge">1080 × 1080 px</span>
      </div>
      <div class="adm-card-body text-center bg-light p-3 p-md-4">
        <canvas id="canvasPosterDmi" width="1080" height="1080" style="max-width:100%; max-height:600px; border-radius:16px; box-shadow:0 18px 42px -18px rgba(0,45,39,0.45);"></canvas>
      </div>
    </div>
  </div>
</div>

<?php
$page_script = '<script>
(function(){
  var logoImg = new Image();
  logoImg.crossOrigin = "anonymous";
  logoImg.src = ' . json_encode(logo_dmi_url()) . ';
  var themes = {
    emerald: { bg1:"#003d36", bg2:"#00695c", accent:"#facc15", text:"#ffffff", sub:"#d1fae5", card:"rgba(255,255,255,0.12)" },
    night:   { bg1:"#0f172a", bg2:"#1e293b", accent:"#fbbf24", text:"#f8fafc", sub:"#cbd5e1", card:"rgba(255,255,255,0.10)" },
    cream:   { bg1:"#fffbeb", bg2:"#fef3c7", accent:"#005f54", text:"#003d36", sub:"#475569", card:"rgba(0,95,84,0.08)" },
    royal:   { bg1:"#0c4a6e", bg2:"#0369a1", accent:"#fde047", text:"#ffffff", sub:"#e0f2fe", card:"rgba(255,255,255,0.12)" }
  };
  var dims = { square:[1080,1080], story:[1080,1920], tv:[1920,1080] };

  function wrapLines(ctx, text, maxW) {
    var words = (text || "").split(/\s+/), lines = [], cur = "";
    for (var i=0;i<words.length;i++){
      var test = cur ? (cur + " " + words[i]) : words[i];
      if (ctx.measureText(test).width > maxW && cur) { lines.push(cur); cur = words[i]; }
      else cur = test;
    }
    if (cur) lines.push(cur);
    return lines;
  }

  function renderPoster(){
    var fmt = $("#psFormat").val() || "square";
    var d = dims[fmt] || [1080,1080];
    var W = d[0], H = d[1];
    var c = document.getElementById("canvasPosterDmi");
    if (!c) return;
    c.width = W; c.height = H;
    $("#psDimBadge").text(W + " × " + H + " px");

    var t = themes[$("#psTheme").val() || "emerald"] || themes.emerald;
    var ctx = c.getContext("2d");
    var grd = ctx.createLinearGradient(0, 0, W, H);
    grd.addColorStop(0, t.bg1); grd.addColorStop(1, t.bg2);
    ctx.fillStyle = grd; ctx.fillRect(0, 0, W, H);

    // Islamic geometric corner rings
    ctx.strokeStyle = t.accent; ctx.globalAlpha = 0.14; ctx.lineWidth = 6;
    ctx.beginPath(); ctx.arc(W - 80, 80, 260, 0, Math.PI*2); ctx.stroke();
    ctx.beginPath(); ctx.arc(80, H - 80, 280, 0, Math.PI*2); ctx.stroke();
    ctx.globalAlpha = 1;

    // Frame border
    ctx.strokeStyle = t.accent; ctx.lineWidth = 4;
    ctx.strokeRect(36, 36, W - 72, H - 72);

    // Top logo & brand
    var topY = (fmt === "story") ? 150 : 96;
    if (logoImg.complete && logoImg.naturalWidth > 0) {
      ctx.save();
      ctx.fillStyle = "#ffffff";
      ctx.beginPath(); ctx.arc(W/2, topY, 46, 0, Math.PI*2); ctx.fill();
      ctx.drawImage(logoImg, W/2 - 38, topY - 38, 76, 76);
      ctx.restore();
    }
    ctx.textAlign = "center";
    ctx.fillStyle = t.accent;
    ctx.font = "bold 24px Arial, sans-serif";
    ctx.fillText("PW DMI PROVINSI KALIMANTAN TENGAH", W/2, topY + 86);

    // Eyebrow pill
    var eye = ($("#psEyebrow").val() || "AGENDA MASJID").toUpperCase();
    var eyeY = topY + 146;
    ctx.font = "bold 28px Arial, sans-serif";
    var ew = Math.min(W - 180, ctx.measureText(eye).width + 72);
    ctx.fillStyle = t.accent;
    ctx.beginPath(); ctx.roundRect(W/2 - ew/2, eyeY - 34, ew, 52, 26); ctx.fill();
    ctx.fillStyle = (t.bg1 === "#fffbeb") ? "#ffffff" : "#002621";
    ctx.fillText(eye, W/2, eyeY + 2);

    // Main Title
    var judul = $("#psJudul").val() || "";
    var titleSize = (fmt === "tv") ? 64 : 56;
    ctx.font = "bold " + titleSize + "px Arial, sans-serif";
    ctx.fillStyle = t.text;
    var lines = wrapLines(ctx, judul, W - 170);
    var curY = eyeY + (fmt === "story" ? 160 : 108);
    for (var i = 0; i < Math.min(lines.length, 4); i++) {
      ctx.fillText(lines[i], W/2, curY);
      curY += titleSize + 18;
    }

    // Detail info box
    var boxY = curY + 34;
    var boxH = (fmt === "story") ? 360 : 250;
    ctx.fillStyle = t.card;
    ctx.beginPath(); ctx.roundRect(90, boxY, W - 180, boxH, 28); ctx.fill();
    ctx.strokeStyle = t.accent; ctx.lineWidth = 2; ctx.stroke();

    ctx.fillStyle = t.accent; ctx.font = "bold 32px Arial, sans-serif";
    ctx.fillText($("#psPengisi").val() || "-", W/2, boxY + 72);
    ctx.fillStyle = t.text; ctx.font = "bold 30px Arial, sans-serif";
    ctx.fillText($("#psWaktu").val() || "-", W/2, boxY + 132);
    ctx.fillStyle = t.sub; ctx.font = "26px Arial, sans-serif";
    ctx.fillText(($("#psMasjid").val() || "") + " — " + ($("#psLokasi").val() || ""), W/2, boxY + 190);

    // Footer tagline
    ctx.fillStyle = t.sub; ctx.font = "bold 22px Arial, sans-serif";
    ctx.fillText("MEMAKMURKAN DAN DIMAKMURKAN MASJID • TERBUKA UNTUK UMUM", W/2, H - 72);

    var wa = "*" + eye + "*\\n*" + judul + "*\\n" + ($("#psPengisi").val()||"") + "\\nWaktu: " + ($("#psWaktu").val()||"") + "\\nTempat: " + ($("#psMasjid").val()||"") + " (" + ($("#psLokasi").val()||"") + ")";
    $("#btnSharePosterWa").attr("href", "https://wa.me/?text=" + encodeURIComponent(wa));
  }

  $("#psQuickPick").on("change", function(){
    var $o = $(this).find("option:selected");
    if (!$o.val()) return;
    $("#psEyebrow").val($o.data("eyebrow") || "");
    $("#psJudul").val($o.data("judul") || "");
    $("#psPengisi").val($o.data("pengisi") || "");
    $("#psWaktu").val($o.data("waktu") || "");
    $("#psMasjid").val($o.data("masjid") || "");
    $("#psLokasi").val($o.data("lokasi") || "");
    renderPoster();
  });
  $("#psFormat,#psTheme,#psEyebrow,#psJudul,#psPengisi,#psWaktu,#psMasjid,#psLokasi").on("input change", renderPoster);
  logoImg.onload = renderPoster;
  renderPoster();

  $("#btnDownloadPoster").on("click", function(){
    var c = document.getElementById("canvasPosterDmi");
    if (!c) return;
    var a = document.createElement("a");
    a.download = "Poster-Masjid-" + ($("#psFormat").val() || "square") + ".png";
    a.href = c.toDataURL("image/png");
    a.click();
  });
})();
</script>';
$this->load->vars(array('page_script' => $page_script));
?>
