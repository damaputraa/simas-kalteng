/**
 * PW DMI Prov Kalteng - Frontend Utilities
 * - CodeIgniter CSRF auto-attach on POST AJAX
 * - Dependent Wilayah Dropdowns (Kab/Kota -> Kecamatan -> Kelurahan/Desa)
 * - Dynamic Tipologi filtering by Jenis
 * - Color-coded Leaflet Marker Factory (using tipologi.warna)
 * - Smooth Counter & Progressive Scroll Reveal
 */
(function (window, $) {
  'use strict';

  var SimasApp = {
    baseUrl: $('meta[name="base-url"]').attr('content') || '/',
    csrfName: $('meta[name="csrf-name"]').attr('content') || 'dmi_csrf_token',
    csrfHash: $('meta[name="csrf-hash"]').attr('content') || '',

    getCsrfData: function () {
      var obj = {};
      obj[this.csrfName] = this.csrfHash;
      return obj;
    },

    escapeHtml: function (str) {
      if (str === null || str === undefined) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    },

    bindWilayahCascade: function (opts) {
      var $kab = $(opts.kabSelector);
      var $kec = $(opts.kecSelector);
      var $kel = opts.kelSelector ? $(opts.kelSelector) : $();
      var scoped = opts.scoped ? '?scoped=1' : '';
      var kecPlaceholder = opts.kecPlaceholder || '-- Semua Kecamatan --';
      var kelPlaceholder = opts.kelPlaceholder || '-- Semua Kelurahan/Desa --';

      function resetSelect($el, placeholder) {
        if (!$el || !$el.length) return;
        $el.html('<option value="">' + SimasApp.escapeHtml(placeholder) + '</option>');
      }

      function loadKecamatan(kabId, preselectKec, preselectKel) {
        resetSelect($kec, kecPlaceholder);
        resetSelect($kel, kelPlaceholder);
        if (!kabId) {
          if (typeof opts.onChange === 'function') opts.onChange('kab', kabId, null);
          return;
        }
        $kec.prop('disabled', true).html('<option value="">Memuat kecamatan...</option>');
        $.getJSON(SimasApp.baseUrl + 'api/kecamatan/' + encodeURIComponent(kabId) + scoped)
          .done(function (res) {
            var html = '<option value="">' + SimasApp.escapeHtml(kecPlaceholder) + '</option>';
            var items = (res && res.data) ? res.data : [];
            for (var i = 0; i < items.length; i++) {
              var item = items[i];
              var sel = (preselectKec && String(item.id) === String(preselectKec)) ? ' selected' : '';
              html += '<option value="' + item.id + '" data-lat="' + (item.latitude || '') + '" data-lng="' + (item.longitude || '') + '"' + sel + '>' + SimasApp.escapeHtml(item.nama) + '</option>';
            }
            $kec.html(html).prop('disabled', false);
            if (preselectKec && $kel.length) {
              loadKelurahan(preselectKec, preselectKel);
            }
            if (typeof opts.onKecLoaded === 'function') opts.onKecLoaded(items);
          })
          .fail(function () {
            resetSelect($kec, kecPlaceholder);
            $kec.prop('disabled', false);
          });
      }

      function loadKelurahan(kecId, preselectKel) {
        if (!$kel.length) return;
        resetSelect($kel, kelPlaceholder);
        if (!kecId) return;
        $kel.prop('disabled', true).html('<option value="">Memuat kelurahan/desa...</option>');
        $.getJSON(SimasApp.baseUrl + 'api/kelurahan/' + encodeURIComponent(kecId))
          .done(function (res) {
            var html = '<option value="">' + SimasApp.escapeHtml(kelPlaceholder) + '</option>';
            var items = (res && res.data) ? res.data : [];
            for (var i = 0; i < items.length; i++) {
              var item = items[i];
              var sel = (preselectKel && String(item.id) === String(preselectKel)) ? ' selected' : '';
              var label = (item.jenis ? item.jenis + ' ' : '') + item.nama;
              html += '<option value="' + item.id + '"' + sel + '>' + SimasApp.escapeHtml(label) + '</option>';
            }
            $kel.html(html).prop('disabled', false);
            if (typeof opts.onKelLoaded === 'function') opts.onKelLoaded(items);
          })
          .fail(function () {
            resetSelect($kel, kelPlaceholder);
            $kel.prop('disabled', false);
          });
      }

      $kab.off('.cascade').on('change.cascade', function () {
        var val = $(this).val();
        loadKecamatan(val, '', '');
        if (typeof opts.onChange === 'function') {
          var $opt = $(this).find(':selected');
          opts.onChange('kab', val, { lat: $opt.data('lat'), lng: $opt.data('lng') });
        }
      });

      $kec.off('.cascade').on('change.cascade', function () {
        var val = $(this).val();
        loadKelurahan(val, '');
        if (typeof opts.onChange === 'function') {
          var $opt = $(this).find(':selected');
          opts.onChange('kec', val, { lat: $opt.data('lat'), lng: $opt.data('lng') });
        }
      });

      if ($kel.length) {
        $kel.off('.cascade').on('change.cascade', function () {
          if (typeof opts.onChange === 'function') {
            opts.onChange('kel', $(this).val(), null);
          }
        });
      }

      var initKab = opts.selectedKab || $kab.val();
      var initKec = opts.selectedKec || $kec.data('selected') || '';
      var initKel = opts.selectedKel || ($kel.length ? ($kel.data('selected') || '') : '');
      if (initKab) {
        loadKecamatan(initKab, initKec, initKel);
      }
    },

    bindJenisTipologi: function (jenisSelector, tipologiSelector) {
      var $jenis = $(jenisSelector);
      var $tip = $(tipologiSelector);
      if (!$jenis.length || !$tip.length) return;
      function sync() {
        var val = $jenis.val();
        $tip.find('option').each(function () {
          var optJenis = $(this).data('jenis');
          if (!optJenis) return;
          var ok = (!val || optJenis === val);
          $(this).toggle(ok).prop('disabled', !ok);
          if (!ok && $(this).is(':selected')) {
            $tip.val('');
          }
        });
      }
      $jenis.on('change', sync);
      sync();
    },

    createLeafletIcon: function (jenis, hexColor) {
      var isMushalla = (jenis === 'Mushalla');
      var bg = (hexColor && /^#[0-9a-fA-F]{6}$/.test(hexColor))
        ? hexColor
        : (isMushalla ? '#E8A820' : '#005f54');
      var icon = isMushalla ? 'fa-solid fa-star-and-crescent' : 'fa-solid fa-mosque';
      return L.divIcon({
        className: 'simas-leaflet-marker-wrap',
        html: '<div class="simas-pin" style="background:' + bg + ';"><i class="' + icon + '"></i></div>',
        iconSize: [32, 32],
        iconAnchor: [16, 32],
        popupAnchor: [0, -30]
      });
    },

    initCountUp: function () {
      $('[data-countup]').each(function () {
        var $el = $(this);
        var target = parseInt($el.attr('data-countup'), 10);
        if (isNaN(target) || target <= 0) return;
        var duration = 650;
        var start = 0;
        var startTs = null;
        function step(ts) {
          if (!startTs) startTs = ts;
          var p = Math.min((ts - startTs) / duration, 1);
          var ease = 1 - Math.pow(1 - p, 3);
          var val = Math.round(start + (target - start) * ease);
          $el.text(val.toLocaleString('id-ID'));
          if (p < 1) {
            window.requestAnimationFrame(step);
          }
        }
        window.requestAnimationFrame(step);
      });
    },

    initReveal: function () {
      if (!('IntersectionObserver' in window)) return;
      var els = document.querySelectorAll('.simas-reveal');
      if (!els.length) return;
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.remove('is-hidden');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08 });
      els.forEach(function (el) {
        var rect = el.getBoundingClientRect();
        if (rect.top > window.innerHeight * 0.95) {
          el.classList.add('is-hidden');
          io.observe(el);
        }
      });
    },

    /* =====================================================================
     * Global Lightbox / Popup Preview Foto Profil (Publik & Semua Role)
     * ===================================================================== */
    openPhotoPreview: function (src, title, sub) {
      if (!src) return;
      var modalEl = document.getElementById('simasPhotoPreviewModal');
      if (!modalEl) {
        var html =
          '<div class="modal fade" id="simasPhotoPreviewModal" tabindex="-1" aria-hidden="true">' +
            '<div class="modal-dialog modal-dialog-centered modal-lg">' +
              '<div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">' +
                '<div class="modal-header py-2 px-3 text-white border-0" style="background:linear-gradient(135deg,#004d44,#003630);">' +
                  '<div class="min-w-0 pe-2">' +
                    '<h5 class="modal-title h6 fw-bold mb-0 text-truncate" id="simasPreviewTitle">Pratinjau Foto</h5>' +
                    '<div class="small opacity-85 text-truncate" id="simasPreviewSub" style="font-size:0.76rem; color:#ffe082;"></div>' +
                  '</div>' +
                  '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>' +
                '</div>' +
                '<div class="modal-body p-0 simas-preview-stage">' +
                  '<img id="simasPreviewImg" src="" alt="Pratinjau Foto">' +
                '</div>' +
                '<div class="modal-footer bg-white py-2 px-3 d-flex justify-content-between align-items-center">' +
                  '<a id="simasPreviewFullLink" href="#" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm">' +
                    '<i class="fa-solid fa-up-right-from-square me-1"></i>Buka Ukuran Penuh' +
                  '</a>' +
                  '<button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>' +
                '</div>' +
              '</div>' +
            '</div>' +
          '</div>';
        $('body').append(html);
        modalEl = document.getElementById('simasPhotoPreviewModal');
      }
      $('#simasPreviewImg').attr('src', src).attr('alt', title || 'Pratinjau Foto');
      $('#simasPreviewTitle').text(title || 'Pratinjau Foto');
      if (sub) {
        $('#simasPreviewSub').text(sub).show();
      } else {
        $('#simasPreviewSub').text('').hide();
      }
      $('#simasPreviewFullLink').attr('href', src);
      if (window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    },

    initPhotoPreview: function () {
      var self = this;

      function tagAutoPreviewImages(root) {
        $(root || document).find('img').each(function () {
          var $img = $(this);
          if ($img.hasClass('simas-photo-preview') || $img.attr('data-no-preview') === '1') return;
          if ($img.closest('#simasPhotoPreviewModal').length) return;
          if ($img.closest('a[href]').length && !$img.closest('[data-gallery-item]').length) return;
          var src = $img.attr('src') || '';
          if (src.indexOf('/assets/uploads/') !== -1 && src.indexOf('no-photo-mosque') === -1 && src.indexOf('logo-dmi') === -1) {
            $img.addClass('simas-photo-preview');
            if (!$img.attr('title')) $img.attr('title', 'Klik untuk melihat foto ukuran penuh');
          }
        });
      }

      tagAutoPreviewImages(document);

      // Re-scan when DataTables redraws
      $(document).on('draw.dt', function (e) {
        tagAutoPreviewImages(e.target);
      });

      $(document).on('click', '.simas-photo-preview, img[data-preview-src]', function (e) {
        var $el = $(this);
        var src = $el.attr('data-preview-src') || $el.attr('src') || '';
        if (!src || src.indexOf('no-photo-mosque') !== -1) return;
        e.preventDefault();
        e.stopPropagation();

        var title = $el.attr('data-preview-title') || $el.attr('alt') || '';
        var sub   = $el.attr('data-preview-sub') || '';

        if (!title) {
          var $row = $el.closest('tr, .d-flex');
          var $nm = $row.find('.fw-bold').first();
          if ($nm.length) title = $.trim($nm.text());
        }
        self.openPhotoPreview(src, title || 'Pratinjau Foto', sub);
      });
    },

    /* =====================================================================
     * Global Batas Upload 500 KB + Link Kompres PDF/JPG/PNG + Modal Bantuan
     * ===================================================================== */
    ensureUploadHelpModal: function () {
      if (document.getElementById('simasUploadHelpModal')) return;
      var modalHtml =
        '<div class="modal fade" id="simasUploadHelpModal" tabindex="-1" aria-hidden="true">' +
          '<div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">' +
            '<div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">' +
              '<div class="modal-header text-white border-0 py-3 px-4" style="background:linear-gradient(135deg,#004d44,#00695c);">' +
                '<div>' +
                  '<h5 class="modal-title h6 fw-bold mb-0"><i class="fa-solid fa-circle-question text-warning me-2"></i>Informasi Upload File &amp; Cara Kompres (&le; 500 KB)</h5>' +
                  '<div class="small opacity-85" style="font-size:0.76rem;">Panduan singkat agar file PDF, JPG, maupun PNG berhasil diunggah dengan cepat</div>' +
                '</div>' +
                '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>' +
              '</div>' +
              '<div class="modal-body p-4 small d-grid gap-3">' +
                '<div class="p-3 rounded-3 border" style="background:#f0fdf4; border-color:#bbf7d0 !important;">' +
                  '<div class="fw-bold text-success mb-1"><i class="fa-solid fa-scale-balanced me-1"></i>1. Ketentuan Ukuran &amp; Format File</div>' +
                  '<ul class="mb-0 ps-3 text-secondary">' +
                    '<li><strong>Batas ukuran file maksimal 500 KB</strong> per file (pastikan ukuran file sudah dikompres hingga <strong>&le; 500 KB</strong> sebelum diunggah).</li>' +
                    '<li><strong>Format Foto/Gambar:</strong> JPG, JPEG, PNG, atau WEBP.</li>' +
                    '<li><strong>Format Dokumen/SK/Berkas:</strong> PDF (disarankan), JPG/PNG, DOC/DOCX, atau XLS/XLSX sesuai kolom unggah.</li>' +
                    '<li>Pembatasan 500 KB menjaga proses unggah tetap lancar di jaringan seluler serta halaman portal cepat diakses.</li>' +
                  '</ul>' +
                '</div>' +
                '<div class="row g-3">' +
                  '<div class="col-md-6">' +
                    '<div class="p-3 rounded-3 border h-100 bg-white">' +
                      '<div class="fw-bold text-danger mb-2"><i class="fa-solid fa-file-pdf me-1"></i>2. Cara Kompres File PDF (&le; 500 KB)</div>' +
                      '<ol class="mb-2 ps-3 text-secondary">' +
                        '<li>Klik tombol <strong>Kompres PDF</strong> di bawah ini (membuka layanan gratis <em>iLovePDF</em>).</li>' +
                        '<li>Klik <strong>Pilih file PDF</strong> lalu pilih berkas PDF dari HP atau komputer Anda.</li>' +
                        '<li>Pilih <strong>Kompresi yang disarankan</strong> (atau <strong>Kompresi Ekstrem</strong> bila ukuran file awal masih di atas 2 MB).</li>' +
                        '<li>Klik <strong>Kompres PDF</strong>, tunggu selesai, lalu unduh hasilnya dan pastikan ukuran hasil <strong>&le; 500 KB</strong>.</li>' +
                        '<li>Kembali ke halaman aplikasi ini dan unggah file PDF hasil kompres tersebut.</li>' +
                      '</ol>' +
                      '<a href="https://www.ilovepdf.com/id/kompres_pdf" target="_blank" rel="noopener" class="btn btn-outline-danger btn-sm w-100 fw-semibold">' +
                        '<i class="fa-solid fa-file-pdf me-1"></i>Buka Kompres PDF (iLovePDF)' +
                      '</a>' +
                    '</div>' +
                  '</div>' +
                  '<div class="col-md-6">' +
                    '<div class="p-3 rounded-3 border h-100 bg-white">' +
                      '<div class="fw-bold text-success mb-2"><i class="fa-solid fa-image me-1"></i>3. Cara Kompres Foto JPG &amp; PNG (&le; 500 KB)</div>' +
                      '<ol class="mb-2 ps-3 text-secondary">' +
                        '<li>Klik tombol <strong>Kompres JPG</strong> atau <strong>Kompres PNG</strong> sesuai jenis foto Anda (membuka <em>iLoveIMG</em>).</li>' +
                        '<li>Klik <strong>Pilih gambar</strong>, lalu pilih satu atau beberapa foto sekaligus.</li>' +
                        '<li>Klik <strong>Kompres GAMBAR</strong> lalu unduh hasilnya ke perangkat Anda.</li>' +
                        '<li><em>Tips jika foto kamera HP masih &gt; 500 KB:</em> ubah format PNG ke JPG atau perkecil lebar gambar (misal 1200 px) agar ukuran langsung turun di bawah 500 KB.</li>' +
                      '</ol>' +
                      '<div class="d-flex gap-2">' +
                        '<a href="https://www.iloveimg.com/id/kompres-gambar/kompres-jpg" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm flex-fill fw-semibold">' +
                          '<i class="fa-regular fa-file-image me-1"></i>Kompres JPG' +
                        '</a>' +
                        '<a href="https://www.iloveimg.com/id/kompres-gambar/kompres-png" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm flex-fill fw-semibold">' +
                          '<i class="fa-regular fa-file-image me-1"></i>Kompres PNG' +
                        '</a>' +
                      '</div>' +
                    '</div>' +
                  '</div>' +
                '</div>' +
              '</div>' +
              '<div class="modal-footer bg-light py-2 px-4">' +
                '<button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Mengerti &amp; Tutup</button>' +
              '</div>' +
            '</div>' +
          '</div>' +
        '</div>';
      $('body').append(modalHtml);
    },

    initUploadAid: function () {
      var self = this;
      var MAX_BYTES = 512000; // 500 KB
      var showCompressAid = ($('meta[name="upload-compress-aid"]').attr('content') === '1');

      function formatKb(bytes) {
        return (bytes / 1024).toFixed(bytes >= 102400 ? 0 : 1) + ' KB';
      }

      function enhanceInput(inp) {
        var $inp = $(inp);
        if ($inp.data('simasUploadEnhanced')) return;
        $inp.data('simasUploadEnhanced', true);

        var $statusBox;
        if (showCompressAid) {
          var $aid = $(
            '<div class="simas-upload-aid">' +
              '<div class="simas-upload-aid-head">' +
                '<span><i class="fa-solid fa-circle-info text-success me-1"></i>Batas upload file: <strong>Maks. 500 KB</strong> (pastikan file dikompres hingga <strong>&le; 500 KB</strong>).</span>' +
                '<button type="button" class="simas-upload-help-btn" data-open-upload-help="1">' +
                  '<i class="fa-solid fa-circle-question"></i>Bantuan &amp; Cara Kompres' +
                '</button>' +
              '</div>' +
              '<div class="simas-upload-aid-links">' +
                '<span class="text-muted fw-semibold me-1">Kompres online gratis:</span>' +
                '<a href="https://www.ilovepdf.com/id/kompres_pdf" target="_blank" rel="noopener" class="simas-compress-pill pdf"><i class="fa-solid fa-file-pdf"></i>Kompres PDF</a>' +
                '<a href="https://www.iloveimg.com/id/kompres-gambar/kompres-jpg" target="_blank" rel="noopener" class="simas-compress-pill jpg"><i class="fa-regular fa-image"></i>Kompres JPG</a>' +
                '<a href="https://www.iloveimg.com/id/kompres-gambar/kompres-png" target="_blank" rel="noopener" class="simas-compress-pill png"><i class="fa-regular fa-file-image"></i>Kompres PNG</a>' +
              '</div>' +
              '<div class="simas-upload-status d-none"></div>' +
            '</div>'
          );
          var $dz = $inp.closest('#dropZoneFotos, .adm-dropzone');
          if ($dz.length) { $dz.after($aid); } else { $inp.after($aid); }
          $statusBox = $aid.find('.simas-upload-status');
        } else {
          $statusBox = $('<div class="simas-upload-status d-none"></div>');
          var $dz2 = $inp.closest('#dropZoneFotos, .adm-dropzone');
          if ($dz2.length) { $dz2.after($statusBox); } else { $inp.after($statusBox); }
        }

        $inp.on('change.simas500kb', function () {
          var files = this.files;
          if (!files || !files.length) {
            $statusBox.addClass('d-none').removeClass('is-error is-ok').text('');
            return;
          }
          var oversized = [];
          var okNames = [];
          for (var i = 0; i < files.length; i++) {
            var f = files[i];
            if (f.size > MAX_BYTES) {
              oversized.push(f.name + ' (' + formatKb(f.size) + ')');
            } else {
              okNames.push(f.name + ' (' + formatKb(f.size) + ')');
            }
          }
          if (oversized.length > 0) {
            this.value = '';
            $statusBox.removeClass('d-none is-ok').addClass('is-error').html(
              '<i class="fa-solid fa-triangle-exclamation me-1"></i>' +
              '<strong>File melebihi batas maksimal 500 KB:</strong> ' + SimasApp.escapeHtml(oversized.join(', ')) +
              (showCompressAid ? '. Silakan kompres terlebih dahulu menggunakan tombol <strong>Kompres PDF / JPG / PNG</strong> di atas.' : '.')
            );
          } else {
            $statusBox.removeClass('d-none is-error').addClass('is-ok').html(
              '<i class="fa-solid fa-circle-check me-1"></i>Siap diunggah: ' + SimasApp.escapeHtml(okNames.join(', '))
            );
          }
        });
      }

      $('input[type="file"]').each(function () { enhanceInput(this); });

      if (showCompressAid) {
        $(document).on('click', '[data-open-upload-help="1"]', function (e) {
          e.preventDefault();
          self.ensureUploadHelpModal();
          var el = document.getElementById('simasUploadHelpModal');
          if (el && window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(el).show();
          }
        });
      }

      // Prevent form submit if any file somehow exceeds 500 KB
      $(document).on('submit', 'form', function (e) {
        var bad = [];
        $(this).find('input[type="file"]').each(function () {
          if (!this.files) return;
          for (var i = 0; i < this.files.length; i++) {
            if (this.files[i].size > MAX_BYTES) {
              bad.push(this.files[i].name + ' (' + formatKb(this.files[i].size) + ')');
            }
          }
        });
        if (bad.length > 0) {
          e.preventDefault();
          if (showCompressAid) {
            self.ensureUploadHelpModal();
            var el = document.getElementById('simasUploadHelpModal');
            if (el && window.bootstrap && window.bootstrap.Modal) {
              window.bootstrap.Modal.getOrCreateInstance(el).show();
            }
          } else {
            alert('Ukuran file melebihi batas maksimal 500 KB: ' + bad.join(', '));
          }
        }
      });
    }
  };

  $.ajaxPrefilter(function (options, originalOptions) {
    if (options.type && options.type.toUpperCase() === 'POST') {
      if (typeof originalOptions.data === 'string') {
        if (originalOptions.data.indexOf(SimasApp.csrfName + '=') === -1) {
          options.data = (originalOptions.data ? originalOptions.data + '&' : '') +
            encodeURIComponent(SimasApp.csrfName) + '=' + encodeURIComponent(SimasApp.csrfHash);
        }
      } else if (typeof originalOptions.data === 'object' && !(originalOptions.data instanceof FormData)) {
        options.data = $.param($.extend({}, originalOptions.data, SimasApp.getCsrfData()));
      }
    }
  });

  $(document).on('click', '[data-copy-text]', function () {
    var $btn = $(this);
    var text = $btn.attr('data-copy-text');
    if (!text) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () {
        var orig = $btn.html();
        $btn.html('<i class="fa-solid fa-check me-1"></i>Tersalin');
        setTimeout(function () { $btn.html(orig); }, 1800);
      });
    }
  });

  $(function () {
    SimasApp.initCountUp();
    SimasApp.initReveal();
    SimasApp.initPhotoPreview();
    SimasApp.initUploadAid();
  });

  window.SimasApp = SimasApp;
})(window, jQuery);
