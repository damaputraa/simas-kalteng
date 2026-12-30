/**
 * PW DMI Prov Kalteng — Executive Admin Panel Interactions
 * - Collapsible Desktop Sidebar (persisted in localStorage)
 * - Global Command Palette (Ctrl+K) with live scoped Masjid/Mushalla search
 * - Custom Confirm Modal (replaces native browser confirm())
 * - Live Client-Side Table Filter helper ([data-table-filter])
 * - Interactive File Input Preview Pill & Drag-Drop Dropzone
 * - Submit Button Loading State (prevents accidental double submit)
 * - Smooth KPI Count-Up & Section Scroll-Spy
 * - Auto-dismissing Toast Alerts & Password Strength Meter
 */
(function (window, $) {
  'use strict';

  var AdminUI = {
    initSidebarToggle: function () {
      var key = 'dmi_adm_sidebar_collapsed';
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

      // Pertahankan posisi scroll sidebar per-role saat klik menu (tidak melompat kembali ke atas)
      var $sbAside = $('.adm-sidebar-desktop');
      var sbRole   = $sbAside.attr('data-sidebar-role') || 'default';
      var scrollKey = 'dmi_adm_sidebar_scroll_' + sbRole;
      var $sbScroll = $('.adm-sidebar-desktop .adm-sidebar-scroll');
      if ($sbScroll.length && window.sessionStorage) {
        var savedTop = sessionStorage.getItem(scrollKey);
        if (savedTop !== null) {
          $sbScroll.scrollTop(parseInt(savedTop, 10) || 0);
        }
        $sbScroll.on('scroll', function () {
          try { sessionStorage.setItem(scrollKey, String(this.scrollTop)); } catch (e) {}
        });
        $sbScroll.on('click', 'a.adm-nav-link', function () {
          try { sessionStorage.setItem(scrollKey, String($sbScroll[0].scrollTop)); } catch (e) {}
        });
      }

      // Tombol Kembali global ke halaman sebelumnya pada setiap menu yang terbuka
      $('#btnAdmBackNav').on('click', function () {
        var fallback = $(this).attr('data-fallback') || (SimasApp.baseUrl + 'admin/dashboard');
        if (document.referrer && document.referrer.indexOf(window.location.origin) === 0 && document.referrer !== window.location.href) {
          window.history.back();
        } else {
          window.location.href = fallback;
        }
      });
    },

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
                  '<div class="d-flex align-items-center gap-2 min-w-0">' +
                  '<i class="fa-solid ' + (it.jenis === 'Mushalla' ? 'fa-star-and-crescent text-warning' : 'fa-mosque text-success') + '"></i>' +
                  '<div class="text-truncate min-w-0">' +
                  '<div class="fw-semibold text-truncate">' + SimasApp.escapeHtml(it.nama) + '</div>' +
                  '<div class="text-muted text-truncate" style="font-size:0.74rem;">' + SimasApp.escapeHtml(it.kode_registrasi) + ' &bull; ' + SimasApp.escapeHtml(it.wilayah) + '</div>' +
                  '</div></div>' +
                  '<span class="badge bg-light text-secondary border flex-shrink-0">' + SimasApp.escapeHtml(it.status) + '</span>' +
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

      // Live instant filter for card lists (e.g. Pengumuman)
      $(document).on('input', '[data-card-filter]', function () {
        var selector = $(this).attr('data-card-filter');
        var q = $(this).val().toLowerCase().trim();
        var visible = 0;
        $(selector).each(function () {
          var show = !q || $(this).text().toLowerCase().indexOf(q) !== -1;
          $(this).toggle(show);
          if (show) visible++;
        });
        var $empty = $($(this).attr('data-card-empty'));
        if ($empty.length) {
          $empty.toggleClass('d-none', visible > 0);
        }
      });
    },

    /**
     * Auto-enhance all tables with class .adm-datatable using Bootstrap 5 DataTables
     * Instant live keystroke search, Indonesian UI labels, automatic non-sortable action columns.
     */
    initDataTables: function () {
      if (!$.fn || !$.fn.DataTable) return;
      $('table.adm-datatable').each(function () {
        var $tbl = $(this);
        if ($.fn.DataTable.isDataTable(this)) return;

        // Guard: skip if tbody contains colspan rows
        var hasColspan = false;
        $tbl.find('tbody td[colspan]').each(function () { hasColspan = true; });
        if (hasColspan) return;

        var noSortTargets = [];
        $tbl.find('thead th').each(function (idx) {
          if ($(this).attr('data-no-sort') === 'true') {
            noSortTargets.push(idx);
          }
        });

        var placeholder = $tbl.attr('data-dt-placeholder') || 'Ketik untuk mencari data secara langsung...';
        var emptyMsg    = $tbl.attr('data-dt-empty') || 'Belum ada data tercatat.';
        var pageLen     = parseInt($tbl.attr('data-dt-length') || '10', 10) || 10;

        $tbl.DataTable({
          pageLength: pageLen,
          lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
          order: [],
          autoWidth: false,
          columnDefs: noSortTargets.length ? [{ orderable: false, searchable: false, targets: noSortTargets }] : [],
          language: {
            search: '',
            searchPlaceholder: placeholder,
            lengthMenu: 'Tampilkan _MENU_ baris',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Menampilkan 0 data',
            infoFiltered: '(disaring dari _MAX_ total data)',
            emptyTable: emptyMsg,
            zeroRecords: 'Tidak ada data yang cocok dengan kata kunci pencarian.',
            paginate: { previous: '&lsaquo;', next: '&rsaquo;' }
          }
        });
      });

      // Ensure DataTables inside Bootstrap tabs recalculate column widths cleanly
      $(document).on('shown.bs.tab', 'button[data-bs-toggle="tab"], a[data-bs-toggle="tab"], button[data-bs-toggle="pill"], a[data-bs-toggle="pill"]', function () {
        if ($.fn && $.fn.dataTable && $.fn.dataTable.tables) {
          $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
        }
      });
    },

    initToasts: function () {
      $('.adm-toast-auto').each(function () {
        var t = new bootstrap.Toast(this, { delay: 4500 });
        t.show();
      });
    },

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
        var colors = ['#b91c1c', '#c2410c', '#b45309', '#005f54', '#047857'];
        var idx = Math.max(0, Math.min(4, score - 1));
        var pct = Math.min(100, score * 20);
        $target.html(
          '<div class="d-flex justify-content-between small mt-1"><span style="color:' + colors[idx] + ';font-weight:600;">Kekuatan: ' + labels[idx] + '</span></div>' +
          '<div class="progress mt-1" style="height:5px;border-radius:99px;"><div class="progress-bar" style="width:' + pct + '%;background:' + colors[idx] + ';border-radius:99px;"></div></div>'
        );
      });
    },

    /**
     * Interactive file selection badge + dropzone drag feedback
     */
    initFileFeedback: function () {
      function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1048576).toFixed(2) + ' MB';
      }

      $(document).on('change', 'input[type="file"].form-control', function () {
        var files = this.files;
        var $input = $(this);
        $input.next('.adm-file-feedback').remove();
        if (!files || !files.length) return;

        var totalBytes = 0;
        for (var i = 0; i < files.length; i++) totalBytes += files[i].size;
        var label = files.length === 1
          ? files[0].name + ' (' + formatSize(totalBytes) + ')'
          : files.length + ' berkas dipilih (' + formatSize(totalBytes) + ')';

        $('<div class="adm-file-feedback"><i class="fa-solid fa-paperclip"></i><span></span></div>')
          .find('span').text(label).end()
          .insertAfter($input);
      });

      var $dz = $('#fotoDropzone');
      if ($dz.length) {
        $dz.on('dragover dragenter', function (e) {
          e.preventDefault();
          $dz.addClass('is-dragover');
        }).on('dragleave dragend drop', function (e) {
          e.preventDefault();
          $dz.removeClass('is-dragover');
        }).on('drop', function (e) {
          var dt = e.originalEvent && e.originalEvent.dataTransfer;
          if (dt && dt.files && dt.files.length) {
            var input = document.getElementById('inpFotos');
            if (input) {
              input.files = dt.files;
              $(input).trigger('change');
            }
          }
        });
      }
    },

    /**
     * Subtle loading state on POST form submission to prevent double-clicks
     */
    initSubmitLoading: function () {
      $(document).on('submit', 'form[method="post"]', function () {
        var $form = $(this);
        if ($form.attr('data-confirm') && $form.data('confirmed') !== true) return;
        if ($form.attr('target') === '_blank' || $form.attr('data-no-loading') === '1') return;

        var $btn = $form.find('button[type="submit"]').not(':disabled').first();
        if (!$btn.length || $btn.hasClass('btn-outline-danger')) return;
        if (!$btn.data('orig-html')) {
          $btn.data('orig-html', $btn.html());
        }
        $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');
      });

      $(window).on('pageshow', function () {
        $('button[type="submit"]').each(function () {
          var orig = $(this).data('orig-html');
          if (orig) {
            $(this).prop('disabled', false).html(orig);
          }
        });
      });
    },

    /**
     * Smooth KPI counter animation for integer dashboard cards
     */
    initCountUp: function () {
      if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      $('.adm-stat-value[data-countup]').each(function () {
        var $el = $(this);
        var raw = String($el.attr('data-countup') || '').replace(/[^\d]/g, '');
        var target = parseInt(raw, 10);
        if (isNaN(target) || target <= 0) return;

        var duration = 480;
        var start = performance.now();
        function step(now) {
          var progress = Math.min(1, (now - start) / duration);
          var eased = 1 - Math.pow(1 - progress, 3);
          var val = Math.round(target * eased);
          $el.text(val.toLocaleString('id-ID'));
          if (progress < 1) {
            requestAnimationFrame(step);
          }
        }
        requestAnimationFrame(step);
      });
    },

    /**
     * Active scroll-spy on form right-rail section navigation
     */
    initSectionNav: function () {
      var $navLinks = $('.adm-section-nav a[href^="#"]');
      if (!$navLinks.length) return;

      $navLinks.on('click', function () {
        $navLinks.removeClass('active');
        $(this).addClass('active');
      });

      var sections = $navLinks.map(function () {
        var id = $(this).attr('href');
        var el = document.querySelector(id);
        return el ? { id: id, el: el } : null;
      }).get();

      if (!sections.length) return;

      $(window).on('scroll.admSpy', function () {
        var scrollPos = $(window).scrollTop() + 130;
        var current = sections[0].id;
        for (var i = 0; i < sections.length; i++) {
          if ($(sections[i].el).offset().top <= scrollPos) {
            current = sections[i].id;
          }
        }
        $navLinks.removeClass('active').filter('[href="' + current + '"]').addClass('active');
      });
    },

    /**
     * Flash-highlight target card when inline master edit button is clicked
     */
    flashCard: function (selector) {
      var $card = $(selector).closest('.card, .adm-card');
      if (!$card.length) return;
      $card.removeClass('adm-flash-ring');
      void $card[0].offsetWidth;
      $card.addClass('adm-flash-ring');
      if (window.innerWidth < 992) {
        $('html, body').animate({ scrollTop: Math.max(0, $card.offset().top - 84) }, 260);
      }
    },

    initTooltips: function () {
      if (typeof bootstrap === 'undefined' || !bootstrap.Tooltip) return;
      document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el);
      });
    },

    /**
     * Zero-dependency searchable combobox for any <select class="adm-select-search">
     * Portals the floating dropdown to document.body (position: fixed) so it is NEVER
     * clipped ("tenggelam") by .adm-card { overflow: hidden }, tables, or modals.
     */
    initSearchableSelects: function () {
      $('select.adm-select-search').each(function () {
        var $select = $(this);
        if ($select.data('combobox-init')) return;
        $select.data('combobox-init', true);

        var isSm = $select.hasClass('form-select-sm');
        var isRequired = $select.prop('required');
        var placeholder = $select.attr('data-search-placeholder') || 'Ketik untuk mencari...';

        var $wrap = $('<div class="adm-combobox"></div>');
        var $inWrap = $('<div class="adm-combobox-input-wrap"></div>');
        var $input = $('<input type="text" class="form-control adm-combobox-input' + (isSm ? ' form-control-sm' : '') + '" autocomplete="off">').attr('placeholder', placeholder);
        var $clear = $('<button type="button" class="adm-combobox-clear d-none" title="Hapus pilihan" aria-label="Hapus"><i class="fa-solid fa-xmark"></i></button>');
        var $caret = $('<button type="button" class="adm-combobox-caret" tabindex="-1" aria-label="Buka pilihan"><i class="fa-solid fa-chevron-down"></i></button>');
        var $menu = $('<div class="adm-combobox-menu" role="listbox"></div>');

        if (isRequired) {
          $select.prop('required', false).attr('data-combobox-required', '1');
          $input.prop('required', true);
        }

        $select.after($wrap);
        $select.addClass('adm-combobox-select-hidden').attr('tabindex', '-1').attr('aria-hidden', 'true');
        $inWrap.append($input, $clear, $caret);
        $wrap.append($inWrap);
        $('body').append($menu);

        var isOpen = false;

        function positionMenu() {
          if (!isOpen) return;
          var rect = $input[0].getBoundingClientRect();
          if (rect.width === 0 && rect.height === 0) {
            closeMenu();
            return;
          }
          var vh = window.innerHeight || document.documentElement.clientHeight;
          var vw = window.innerWidth || document.documentElement.clientWidth;
          var spaceBelow = vh - rect.bottom - 12;
          var spaceAbove = rect.top - 12;
          var menuW = Math.min(Math.max(rect.width, 220), vw - 16);
          var left = Math.max(8, Math.min(rect.left, vw - menuW - 8));

          if (spaceBelow < 175 && spaceAbove > spaceBelow) {
            $menu.css({
              left: left + 'px',
              width: menuW + 'px',
              top: 'auto',
              bottom: (vh - rect.top + 4) + 'px',
              maxHeight: Math.min(280, Math.max(120, spaceAbove)) + 'px'
            });
          } else {
            $menu.css({
              left: left + 'px',
              width: menuW + 'px',
              top: (rect.bottom + 4) + 'px',
              bottom: 'auto',
              maxHeight: Math.min(280, Math.max(140, spaceBelow)) + 'px'
            });
          }
        }

        function openMenu(query) {
          // Tutup menu combobox lain yang terbuka
          $('.adm-combobox-menu.show').not($menu).removeClass('show');
          renderOptions(query);
          isOpen = true;
          $menu.addClass('show');
          positionMenu();
        }

        function closeMenu() {
          isOpen = false;
          $menu.removeClass('show');
        }

        function syncFromSelect() {
          var $selOpt = $select.find('option:selected');
          var val = $select.val();
          if (val !== '' && val !== null && $selOpt.length) {
            $input.val($selOpt.text().trim());
            $clear.removeClass('d-none');
            if ($input[0] && $input[0].setCustomValidity) {
              $input[0].setCustomValidity('');
            }
          } else {
            $input.val('');
            $clear.addClass('d-none');
          }
        }

        function renderOptions(query) {
          var q = (query || '').toLowerCase().trim();
          var curVal = String($select.val() || '');
          $menu.empty();
          var count = 0;

          $select.find('option').each(function () {
            var $opt = $(this);
            if ($opt.prop('disabled') && $opt.attr('data-hidden') === '1') return;
            var val = String($opt.attr('value') || '');
            var txt = $opt.text().trim();
            var extra = ($opt.attr('data-search') || '').toLowerCase();
            if (q !== '' && txt.toLowerCase().indexOf(q) === -1 && extra.indexOf(q) === -1) {
              return;
            }
            var $item = $('<div class="adm-combobox-item" role="option"></div>')
              .text(txt)
              .attr('data-val', val);
            if (val === curVal && val !== '') {
              $item.addClass('is-selected');
            }
            $menu.append($item);
            count++;
          });

          if (count === 0) {
            $('<div class="adm-combobox-empty"></div>')
              .text('Tidak ada pilihan yang cocok dengan "' + (query || '') + '"')
              .appendTo($menu);
          }
        }

        syncFromSelect();

        $input.on('focus', function () {
          openMenu('');
          if ($input.val()) {
            try { $input[0].select(); } catch (err) {}
          }
        });

        $input.on('click', function () {
          if (!isOpen) {
            openMenu('');
          }
        });

        $caret.on('mousedown', function (e) {
          e.preventDefault();
          if (isOpen) {
            closeMenu();
            $input.trigger('blur');
          } else {
            $input.trigger('focus');
            openMenu('');
          }
        });

        $input.on('input', function () {
          openMenu($(this).val());
          $clear.toggleClass('d-none', $(this).val() === '');
          if ($input[0] && $input[0].setCustomValidity) {
            $input[0].setCustomValidity('');
          }
        });

        $menu.on('mousedown', function (e) {
          if ($(e.target).is($menu)) {
            e.preventDefault();
          }
        });

        $menu.on('mousedown', '.adm-combobox-item', function (e) {
          e.preventDefault();
          var val = $(this).attr('data-val');
          $select.val(val).trigger('change');
          syncFromSelect();
          closeMenu();
        });

        $clear.on('mousedown', function (e) {
          e.preventDefault();
          $select.val('').trigger('change');
          syncFromSelect();
          openMenu('');
          $input.trigger('focus');
        });

        $input.on('keydown', function (e) {
          var $items = $menu.find('.adm-combobox-item');
          var $act = $items.filter('.active');
          if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (!isOpen) openMenu($input.val());
            var $next = $act.length ? $act.removeClass('active').next('.adm-combobox-item') : $items.first();
            if (!$next.length) $next = $items.first();
            $next.addClass('active');
            if ($next.length && $next[0].scrollIntoView) $next[0].scrollIntoView({ block: 'nearest' });
          } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            var $prev = $act.length ? $act.removeClass('active').prev('.adm-combobox-item') : $items.last();
            if (!$prev.length) $prev = $items.last();
            $prev.addClass('active');
            if ($prev.length && $prev[0].scrollIntoView) $prev[0].scrollIntoView({ block: 'nearest' });
          } else if (e.key === 'Enter' && isOpen) {
            e.preventDefault();
            var $pick = $act.length ? $act : $items.first();
            if ($pick.length) {
              $select.val($pick.attr('data-val')).trigger('change');
              syncFromSelect();
            }
            closeMenu();
          } else if (e.key === 'Escape') {
            syncFromSelect();
            closeMenu();
          }
        });

        $input.on('blur', function () {
          setTimeout(function () {
            closeMenu();
            syncFromSelect();
          }, 150);
        });

        $(document).on('mousedown', function (e) {
          if (isOpen && !$(e.target).closest($wrap).length && !$(e.target).closest($menu).length) {
            closeMenu();
            syncFromSelect();
          }
        });

        window.addEventListener('scroll', function () {
          if (isOpen) positionMenu();
        }, true);
        $(window).on('resize', function () {
          if (isOpen) positionMenu();
        });

        if (isRequired) {
          $select.closest('form').on('submit', function (e) {
            if ($select.is(':disabled')) return;
            if (!$select.val()) {
              e.preventDefault();
              $input.val('');
              if ($input[0] && $input[0].setCustomValidity) {
                $input[0].setCustomValidity('Silakan pilih salah satu opsi dari daftar.');
                $input[0].reportValidity();
              }
              $input.trigger('focus');
              openMenu('');
            }
          });
        }

        $select.on('combobox:refresh change', function () {
          syncFromSelect();
        });
      });
    }
  };

  $(function () {
    AdminUI.initSidebarToggle();
    AdminUI.initConfirmModal();
    AdminUI.initCommandPalette();
    AdminUI.initTableFilter();
    AdminUI.initDataTables();
    AdminUI.initToasts();
    AdminUI.initPasswordMeter();
    AdminUI.initFileFeedback();
    AdminUI.initSubmitLoading();
    AdminUI.initCountUp();
    AdminUI.initSectionNav();
    AdminUI.initTooltips();
    AdminUI.initSearchableSelects();
  });

  window.AdminUI = AdminUI;
})(window, jQuery);
