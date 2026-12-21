<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Admin Panel') | PROLABIOS</title>
  {{-- Critical: prevent dark flash before admin.css (Vite) loads --}}
  <style>
    html { color-scheme: light; background-color: #F8F9FA; }
    html, body { margin: 0; padding: 0; background-color: #F8F9FA !important; color: #111827; }
    body.admin-panel { background-color: #F8F9FA !important; }
  </style>
  <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">

  <!-- Self-Hosted Typography & Preload -->
  <link rel="preload" href="{{ asset('fonts/outfit-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('fonts/dm-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>

  <!-- Admin Design System & Scripts via Vite (Bundled Bootstrap 5 + SweetAlert2 + Lucide) -->
  @vite(['resources/css/admin.css', 'resources/js/admin.js'])

  @yield('admin_styles')
</head>
<body class="admin-panel">
  <div id="admin-wrapper">
    <aside id="admin-sidebar">

      <div class="sidebar-brand">
        <a href="{{ url('/') }}">
          <img src="{{ asset('images/logo-prolabios.png') }}" alt="Prolabios Logo">
        </a>
      </div>

      <div class="sidebar-menu">

        <span class="sidebar-nav-label">Panel</span>

        <div class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
            <i data-lucide="layout-grid"></i> Dashboard
          </a>
        </div>

        @can('manage-system')
        <div class="sidebar-item {{ request()->is('admin/analytics*') ? 'active' : '' }}">
          <a href="{{ route('admin.analytics.index') }}" class="sidebar-link">
            <i data-lucide="bar-chart-2"></i> Analitik Web
          </a>
        </div>
        @endcan

        @can('manage-rfq')
        <div class="sidebar-item {{ request()->is('admin/rfqs*') ? 'active' : '' }}">
          <a href="{{ route('admin.rfqs.index') }}" class="sidebar-link">
            <i data-lucide="file-spreadsheet"></i> Pengajuan RFQ
          </a>
        </div>
        @endcan

        @can('manage-system')
        <div class="sidebar-item {{ request()->routeIs('admin.home.edit') ? 'active' : '' }}">
          <a href="{{ route('admin.home.edit') }}" class="sidebar-link">
            <i data-lucide="sliders"></i> Pengaturan Web
          </a>
        </div>

        <div class="sidebar-item {{ request()->is('admin/users*') ? 'active' : '' }}">
          <a href="{{ route('admin.users.index') }}" class="sidebar-link">
            <i data-lucide="users"></i> Kelola Admin
          </a>
        </div>
        @endcan

        @if(auth()->user()?->canViewCatalog() || auth()->user()?->canManagePosts())
        <span class="sidebar-nav-label" style="margin-top: 8px;">Konten</span>
        @endif

        @can('view-catalog')
        <div class="sidebar-item {{ request()->is('admin/products*') ? 'active' : '' }}">
          <a href="{{ route('admin.products') }}" class="sidebar-link">
            <i data-lucide="package"></i> Produk
          </a>
        </div>
        @endcan

        @can('manage-catalog')
        

        <div class="sidebar-item {{ request()->is('admin/principals*') ? 'active' : '' }}">
          <a href="{{ route('admin.principals') }}" class="sidebar-link">
            <i data-lucide="award"></i> Prinsipal / Mitra
          </a>
        </div>

        <div class="sidebar-item {{ request()->is('admin/sectors*') ? 'active' : '' }}">
          <a href="{{ route('admin.sectors') }}" class="sidebar-link">
            <i data-lucide="layers"></i> Sektor
          </a>
        </div>
        @endcan

        @can('manage-posts')
        <div class="sidebar-item {{ request()->is('admin/posts*') ? 'active' : '' }}">
          <a href="{{ route('admin.posts') }}" class="sidebar-link">
            <i data-lucide="newspaper"></i> Artikel &amp; Berita
          </a>
        </div>
        <div class="sidebar-item {{ request()->is('admin/newsletter*') ? 'active' : '' }}">
          <a href="{{ route('admin.newsletter.index') }}" class="sidebar-link">
            <i data-lucide="mail"></i> Buletin &amp; Siaran Sektor
          </a>
        </div>
        @endcan

        <span class="sidebar-nav-label" style="margin-top: 8px;">Bantuan</span>

        <div class="sidebar-item {{ request()->routeIs('admin.guide') ? 'active' : '' }}">
          <a href="{{ route('admin.guide') }}" class="sidebar-link">
            <i data-lucide="book-open"></i> Panduan Admin
          </a>
        </div>

        <hr class="sidebar-sep" style="margin-top: auto;">
        <div class="sidebar-item">
          <form id="logout-form" action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-link" style="color: #F87171 !important;">
              <i data-lucide="log-out" style="color: #F87171;"></i> Keluar
            </button>
          </form>
        </div>

      </div>
    </aside>

    <div id="admin-content">

      <header class="admin-header">
        <p class="admin-header-title">@yield('page_title', 'Dashboard')</p>
        <div class="admin-header-actions">
          <span class="admin-header-user">
            <i data-lucide="user"></i>
            <span>{{ auth()->user()?->name ?? 'Administrator' }}</span>
            <span class="badge ms-1" style="{{ auth()->user()?->role_badge_style ?? '' }} font-size: 0.68rem; padding: 2px 6px; border-radius: 4px;">
              {{ auth()->user()?->role_label ?? 'Admin' }}
            </span>
          </span>
          <a href="{{ url('/') }}" target="_blank" class="admin-header-web-link">
            <i data-lucide="external-link"></i>
            Lihat Web
          </a>
        </div>
      </header>

      <main class="admin-body">
        @yield('admin_content')
      </main>

    </div>
  </div>

  <button type="button" id="scroll-to-top" class="admin-scroll-to-top" aria-label="Kembali ke atas" style="opacity: 0; visibility: hidden;">
    <i data-lucide="arrow-up"></i>
  </button>

  <script @nonce>

    // -- Global Summernote Image Uploader (Defined immediately on window) --
    window.uploadSummernoteImage = function(file, editorElement, options = {}) {
      const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      const formData = new FormData();
      formData.append('image', file);
      if (options && options.withoutWatermark) {
        formData.append('without_watermark', '1');
      }
      if (token) {
        formData.append('_token', token);
      }

      fetch("{{ route('admin.media.upload') }}", {
        method: 'POST',
        body: formData,
        headers: token ? { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' } : { 'Accept': 'application/json' }
      })
      .then(response => {
        if (!response.ok) {
          return response.json().then(err => {
            throw new Error(err.message || err.error || 'Gagal mengunggah gambar ke server.');
          }).catch(e => {
            throw new Error(e.message || 'Gagal mengunggah gambar (Status: ' + response.status + ')');
          });
        }
        return response.json();
      })
      .then(data => {
        if (data && data.url) {
          if (window.jQuery && $(editorElement).data('summernote')) {
            $(editorElement).summernote('insertImage', data.url, function($image) {
              $image.attr('loading', 'lazy');
            });
          }
        }
      })
      .catch(err => {
        const msg = err.message || 'Gagal mengunggah gambar ke server.';
        if (typeof Swal !== 'undefined') {
          Swal.fire({ icon: 'error', title: 'Upload Gagal', text: msg });
        } else {
          alert(msg);
        }
      });
    };

    document.addEventListener('DOMContentLoaded', function() {
      if (typeof Swal !== 'undefined') {
        window.adminToast = Swal.mixin({
          toast: true,
          position: 'top-end',
          showConfirmButton: false,
          timer: 4000,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
          }
        });

        @if(session('success'))
          if (window.adminToast) window.adminToast.fire({ icon: 'success', title: @js(session('success')) });
        @endif
        @if(session('error'))
          if (window.adminToast) window.adminToast.fire({ icon: 'error', title: @js(session('error')) });
        @endif
      }

      document.addEventListener('change', function(e) {
        if (e.target && e.target.matches('select[data-auto-submit], select.auto-submit, .admin-filter-bar select')) {
          e.target.form?.submit();
        }
      });

      document.addEventListener('submit', function(e) {
        const form = e.target;
        const methodInput = form.querySelector('input[name="_method"]');
        if (methodInput && methodInput.value.toUpperCase() === 'DELETE') {
          e.preventDefault();
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              title: 'Hapus Data?',
              text: 'Data yang dihapus tidak dapat dipulihkan.',
              icon: 'warning',
              showCancelButton: true,
              confirmButtonText: 'Ya, Hapus',
              cancelButtonText: 'Batal',
              reverseButtons: true,
              customClass: {
                confirmButton: 'admin-btn admin-btn-danger mx-2',
                cancelButton: 'admin-btn admin-btn-ghost mx-2',
                popup: ''
              },
              buttonsStyling: false
            }).then((result) => { if (result.isConfirmed) form.submit(); });
          } else if (confirm('Hapus data? Tindakan ini tidak dapat dipulihkan.')) {
            form.submit();
          }
        }
      });
    });

    // -- Global Bulk Actions Handler --
    const selectAllCb = document.querySelector('.select-all-checkbox');
    const rowCbs = document.querySelectorAll('.row-checkbox');
    const bulkBar = document.getElementById('bulkActionBar');
    const bulkCountEl = document.getElementById('bulkSelectCount');
    const bulkCancelBtn = document.getElementById('bulkCancelBtn');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    const bulkForm = document.getElementById('bulkDeleteForm');

    function updateBulkBar() {
      if (!bulkBar || !bulkCountEl) return;
      const checked = document.querySelectorAll('.row-checkbox:checked');
      const count = checked.length;
      bulkCountEl.textContent = count;
      bulkBar.style.display = count > 0 ? 'flex' : 'none';

      rowCbs.forEach(cb => {
        const tr = cb.closest('tr');
        if (tr) tr.classList.toggle('table-active', cb.checked);
      });

      if (selectAllCb) {
        selectAllCb.checked = rowCbs.length > 0 && count === rowCbs.length;
        selectAllCb.indeterminate = count > 0 && count < rowCbs.length;
      }
      if (typeof lucide !== 'undefined' && count > 0) {
        lucide.createIcons();
      }
    }

    if (selectAllCb) {
      selectAllCb.addEventListener('change', function() {
        rowCbs.forEach(cb => {
          const tr = cb.closest('tr');
          if (!tr || tr.style.display !== 'none') {
            cb.checked = selectAllCb.checked;
          }
        });
        updateBulkBar();
      });
    }

    rowCbs.forEach(cb => {
      cb.addEventListener('change', updateBulkBar);
    });

    if (bulkCancelBtn) {
      bulkCancelBtn.addEventListener('click', function() {
        if (selectAllCb) selectAllCb.checked = false;
        rowCbs.forEach(cb => { cb.checked = false; });
        updateBulkBar();
      });
    }

    if (bulkDeleteBtn && bulkForm) {
      bulkDeleteBtn.addEventListener('click', function() {
        const checked = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);
        if (checked.length === 0) return;

        Swal.fire({
          title: `Hapus ${checked.length} Data Terpilih?`,
          text: 'Data yang dihapus tidak dapat dipulihkan.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Ya, Hapus Semua',
          cancelButtonText: 'Batal',
          reverseButtons: true,
          customClass: {
            confirmButton: 'admin-btn admin-btn-danger mx-2',
            cancelButton: 'admin-btn admin-btn-ghost mx-2'
          },
          buttonsStyling: false
        }).then((result) => {
          if (result.isConfirmed) {
            isFormDirty = false;
            bulkForm.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
            checked.forEach(id => {
              const input = document.createElement('input');
              input.type = 'hidden';
              input.name = 'ids[]';
              input.value = id;
              bulkForm.appendChild(input);
            });
            bulkForm.submit();
          }
        });
      });
    }

    const logoutForm = document.getElementById('logout-form');
    if (logoutForm) {
      logoutForm.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
          title: 'Keluar dari Admin?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Ya, Keluar',
          cancelButtonText: 'Batal',
          reverseButtons: true,
          customClass: {
            confirmButton: 'admin-btn admin-btn-danger mx-2',
            cancelButton: 'admin-btn admin-btn-ghost mx-2'
          },
          buttonsStyling: false
        }).then((result) => { if (result.isConfirmed) logoutForm.submit(); });
      });
    }

    document.addEventListener('click', function(e) {
      const copyBtn = e.target.closest('.btn-copy-link');
      if (copyBtn) {
        const url = copyBtn.getAttribute('data-url');
        if (url) {
          navigator.clipboard.writeText(url).then(() => {
            if (window.adminToast) window.adminToast.fire({ icon: 'success', title: 'Tautan disalin!' });
          }).catch(() => {
            if (window.adminToast) window.adminToast.fire({ icon: 'error', title: 'Gagal menyalin.' });
          });
        }
      }
    });

    let isFormDirty = false;
    function isFilterOrSearch(target) {
      const form = target.closest('form');
      if (!form) return true;
      if (form.method && form.method.toUpperCase() === 'GET') return true;
      if (target.matches('input[name="s"], input[name="q"], input[name="search"], #local-search-input, select[name="category"], select[name="sector"], select[name="sort"], input[name="start_date"], input[name="end_date"], .select-all-checkbox, .row-checkbox')) return true;
      return false;
    }

    document.addEventListener('input', function(e) {
      if (isFilterOrSearch(e.target)) return;
      isFormDirty = true;
    });
    document.addEventListener('change', function(e) {
      if (isFilterOrSearch(e.target)) return;
      isFormDirty = true;
    });
    document.addEventListener('submit', function() { isFormDirty = false; });
    document.addEventListener('DOMContentLoaded', function() {
      if (typeof $ !== 'undefined') {
        const sn = $('#content, .summernote');
        if (sn.length) sn.on('summernote.change', () => { isFormDirty = true; });
      }
    });
    document.addEventListener('click', function(e) {
      const link = e.target.closest('a');
      if (link && isFormDirty) {
        const href = link.getAttribute('href');
        if (href && href !== '#' && !href.startsWith('javascript:') && link.getAttribute('target') !== '_blank') {
          e.preventDefault();
          Swal.fire({
            title: 'Perubahan Belum Disimpan!',
            text: 'Informasi yang Anda ketik akan hilang.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Tinggalkan',
            cancelButtonText: 'Tetap di Sini',
            reverseButtons: true,
            customClass: {
              confirmButton: 'admin-btn admin-btn-ghost mx-2',
              cancelButton: 'admin-btn admin-btn-primary mx-2'
            },
            buttonsStyling: false
          }).then((result) => {
            if (result.isConfirmed) {
              isFormDirty = false;
              window.location.href = href;
            }
          });
        }
      }
    });
    window.__resetAdminFormDirty = function() { isFormDirty = false; };
    window.addEventListener('beforeunload', function(e) {
      if (isFormDirty) { e.preventDefault(); e.returnValue = ''; }
    });

    const scrollBtn = document.getElementById('scroll-to-top');
    if (scrollBtn) {
      window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
          scrollBtn.style.opacity = '1';
          scrollBtn.style.visibility = 'visible';
        } else {
          scrollBtn.style.opacity = '0';
          scrollBtn.style.visibility = 'hidden';
        }
      });
      scrollBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    document.addEventListener('keydown', function(e) {
      const active = document.activeElement;
      if (active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active.isContentEditable)) return;
      if (e.key === '/') {
        const input = document.querySelector('input[name="s"], #local-search-input');
        if (input) { e.preventDefault(); input.focus(); input.select(); }
      }
    });

    document.querySelectorAll('.table-responsive').forEach(function(slider) {
      let isDown = false;
      let startX;
      let scrollLeft;

      slider.addEventListener('mousedown', (e) => {
        if (e.target.closest('a, button, input, select, textarea, label')) return;
        isDown = true;
        slider.classList.add('is-grabbing');
        window.getSelection()?.removeAllRanges();
        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;
      });

      const stopDrag = () => {
        if (!isDown) return;
        isDown = false;
        slider.classList.remove('is-grabbing');
      };

      slider.addEventListener('mouseleave', stopDrag);
      slider.addEventListener('mouseup', stopDrag);
      window.addEventListener('mouseup', stopDrag);

      slider.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        window.getSelection()?.removeAllRanges();
        const x = e.pageX - slider.offsetLeft;
        const walk = (x - startX) * 1.8;
        slider.scrollLeft = scrollLeft - walk;
      });
    });
    // -- Global Lucide Auto-Render (AJAX / Dynamic DOM / Back-Forward Cache) --
    (function () {
      if (window.__lucideObserverInstalled) return;
      window.__lucideObserverInstalled = true;

      let scheduled = false;
      const renderLucide = () => {
        scheduled = false;
        if (typeof lucide === 'undefined' || typeof lucide.createIcons !== 'function') return;
        if (document.querySelector('i[data-lucide]')) {
          lucide.createIcons();
        }
      };

      const scheduleRender = () => {
        if (scheduled) return;
        scheduled = true;
        requestAnimationFrame(renderLucide);
      };

      document.addEventListener('DOMContentLoaded', renderLucide);
      window.addEventListener('load', renderLucide);
      window.addEventListener('pageshow', renderLucide);

      const observer = new MutationObserver((mutations) => {
        for (const m of mutations) {
          for (const node of m.addedNodes) {
            if (node.nodeType === 1 && (node.matches?.('i[data-lucide]') || node.querySelector?.('i[data-lucide]'))) {
              scheduleRender();
              return;
            }
          }
        }
      });

      const startObserve = () => {
        if (document.body) {
          observer.observe(document.body, { childList: true, subtree: true });
        }
      };

      if (document.body) startObserve();
      else document.addEventListener('DOMContentLoaded', startObserve);
    })();
  </script>

  @yield('admin_scripts')
</body>
</html>
