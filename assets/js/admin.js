/**
 * SIMAS Kalimantan Tengah — Executive Admin Panel Interactions
 * - Collapsible Desktop Sidebar (persisted in localStorage)
 * - Global Command Palette (Ctrl+K) with live scoped Masjid/Mushalla search
 * - Custom Confirm Modal (replaces native browser confirm())
 * - Live Client-Side Table Filter helper ([data-table-filter])
 * - Auto-dismissing Toast Alerts
 */
(function (window, $) {
  'use strict';

  var AdminUI = {
    initSidebarToggle: function () {
      var key = 'simas_adm_sidebar_collapsed';
      if (window.localStorage && localStorage.getItem(key) === '1' && window.innerWidth >= 992) {
        $('body').addClass('adm-sidebar-collapsed');
      }
      $('#btnToggleSidebar').on('click', function () {
        $('body').toggleClass('adm-sidebar-collapsed');
        if (window.localStorage) {
          localStorage.setItem(key, $('body').hasClass('adm-sidebar-collapsed') ? '1' : '0');
        }
        setTimeout(function () {
          $(window).trigger('resize');
        }, 240);
      });
    },

    /**
     * Intercepts any <form data-confirm="..."> or button [data-confirm-action]
     * and displays a clean Bootstrap 5 Confirmation Modal instead of window.confirm().
     */
    initConfirmModal: function () {
      var modalEl = document.getElementById('admConfirmModal');
      if (!modalEl) return;
      var modal = new bootstrap.Modal(modalEl);
      var pendingForm = null;

      $(document).on('submit', 'form[data-confirm]', function (e) {
        if ($(this).data('confirmed') === true) {
          return true;
        }
        e.preventDefault();
        pendingForm = this;
        var msg = $(this).attr('data-confirm') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        var title = $(this).attr('data-confirm-title') || 'Konfirmasi Tindakan';
        var btnText = $(this).attr('data-confirm-btn') || 'Ya, Lanjutkan';
        var btnClass = $(this).attr('data-confirm-variant') === 'primary' ? 'btn-adm-primary' : 'btn-danger';

        $('#admConfirmTitle').text(title);
        $('#admConfirmMessage').text(msg);
        $('#admConfirmSubmit')
          .text(btnText)
          .removeClass('btn-danger btn-adm-primary btn-warning')
          .addClass(btnClass);
        modal.show();
      });

      $('#admConfirmSubmit').on('click', function () {
        if (!pendingForm) return;
        $(pendingForm).data('confirmed', true);
        modal.hide();
        pendingForm.submit();
      });

      $(modalEl).on('hidden.bs.modal', function () {
        pendingForm = null;
      });
    },

    /**
     * Global Quick Search & Jump Command Palette (Ctrl+K / Cmd+K)
     */
    initCommandPalette: function () {
      var modalEl = document.getElementById('admCommandModal');
      if (!modalEl) return;
      var modal = new bootstrap.Modal(modalEl);
      var $input = $('#admCmdInput');
      var $staticList = $('#admCmdStatic');
      var $remoteWrap = $('#admCmdRemoteWrap');
      var $remoteList = $('#admCmdRemote');
      var timer = null;

      function openCmd() {
        modal.show();
      }

      $(document).on('click', '[data-open-cmd]', openCmd);
      $(document).on('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
          e.preventDefault();
          openCmd();
        }
      });

      $(modalEl).on('shown.bs.modal', function () {
        $input.val('').trigger('input').trigger('focus');
      });

      $input.on('input', function () {
        var q = $(this).val().trim();
        var ql = q.toLowerCase();

        // Filter static quick-navigation links
        $staticList.find('a').each(function () {
          var txt = $(this).text().toLowerCase();
          $(this).toggle(!ql || txt.indexOf(ql) !== -1);
        });

        clearTimeout(timer);
        if (q.length < 2) {
          $remoteWrap.addClass('d-none');
          $remoteList.empty();
          return;
        }

        timer = setTimeout(function () {
          $remoteWrap.removeClass('d-none');
          $remoteList.html('<div class="px-3 py-2 small text-muted"><i class="fa-solid fa-spinner fa-spin me-2"></i>Mencari data Masjid/Mushalla...</div>');
          $.getJSON(SimasApp.baseUrl + 'admin/quick-search', { q: q })
            .done(function (res) {
              var items = (res && res.data) ? res.data : [];
              if (!items.length) {
                $remoteList.html('<div class="px-3 py-2 small text-muted">Tidak ditemukan data yang cocok pada wilayah Anda.</div>');
                return;
              }
              var html = '';
              for (var i = 0; i < items.length; i++) {
                var it = items[i];
                html += '<a href="' + SimasApp.escapeHtml(it.url) + '">' +
                  '<div class="d-flex align-items-center gap-2 min-width-0">' +
                  '<i class="fa-solid ' + (it.jenis === 'Mushalla' ? 'fa-star-and-crescent text-warning' : 'fa-mosque text-success') + '"></i>' +
                  '<div class="text-truncate">' +
                  '<div class="fw-semibold text-truncate">' + SimasApp.escapeHtml(it.nama) + '</div>' +
                  '<div class="text-muted" style="font-size:0.74rem;">' + SimasApp.escapeHtml(it.nomor_id_simas) + ' &bull; ' + SimasApp.escapeHtml(it.wilayah) + '</div>' +
                  '</div></div>' +
                  '<span class="badge bg-light text-secondary border">' + SimasApp.escapeHtml(it.status) + '</span>' +
                  '</a>';
              }
              $remoteList.html(html);
            })
            .fail(function () {
              $remoteList.html('<div class="px-3 py-2 small text-danger">Gagal memuat hasil pencarian.</div>');
            });
        }, 220);
      });
    },

    /**
     * Instant live filter on simple HTML tables via data-table-filter="#tableId"
     */
    initTableFilter: function () {
      $(document).on('input', '[data-table-filter]', function () {
        var target = $(this).attr('data-table-filter');
        var q = $(this).val().toLowerCase().trim();
        $(target).find('tbody tr').each(function () {
          var $row = $(this);
          if ($row.find('td').length <= 1) return;
          $row.toggle(!q || $row.text().toLowerCase().indexOf(q) !== -1);
        });
      });
    },

    /**
     * Auto-show & auto-dismiss Bootstrap Toasts
     */
    initToasts: function () {
      $('.adm-toast-auto').each(function () {
        var t = new bootstrap.Toast(this, { delay: 4500 });
        t.show();
      });
    },

    /**
     * Password strength meter for inputs with [data-pw-meter="#meterEl"]
     */
    initPasswordMeter: function () {
      $(document).on('input', '[data-pw-meter]', function () {
        var val = $(this).val();
        var $target = $($(this).attr('data-pw-meter'));
        if (!$target.length) return;
        if (!val) {
          $target.html('');
          return;
        }
        var score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[a-z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        var labels = ['Sangat Lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'];
        var colors = ['#dc2626', '#ea580c', '#d97706', '#005f54', '#059669'];
        var idx = Math.max(0, Math.min(4, score - 1));
        var pct = Math.min(100, score * 20);
        $target.html(
          '<div class="d-flex justify-content-between small mt-1"><span style="color:' + colors[idx] + ';font-weight:600;">Kekuatan: ' + labels[idx] + '</span></div>' +
          '<div class="progress mt-1" style="height:4px;"><div class="progress-bar" style="width:' + pct + '%;background:' + colors[idx] + ';"></div></div>'
        );
      });
    }
  };

  $(function () {
    AdminUI.initSidebarToggle();
    AdminUI.initConfirmModal();
    AdminUI.initCommandPalette();
    AdminUI.initTableFilter();
    AdminUI.initToasts();
    AdminUI.initPasswordMeter();
  });

  window.AdminUI = AdminUI;
})(window, jQuery);
