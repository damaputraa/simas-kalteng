/**
 * SIMAS Kalimantan Tengah - Frontend Utilities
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
    csrfName: $('meta[name="csrf-name"]').attr('content') || 'simas_csrf_token',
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
  });

  window.SimasApp = SimasApp;
})(window, jQuery);
