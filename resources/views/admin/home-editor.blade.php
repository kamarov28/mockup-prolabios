@extends('admin.layout')

@php
  $section = request()->get('section');
  $tabParam = request()->get('tab');

  // Legacy page-banner section: editorial headers no longer use banner images
  if ($section === 'banners') {
      $section = null;
  }

  if ($section === 'homepage') {
      $pageTitle = 'Editor Halaman Beranda (Homepage)';
  } elseif ($section === 'pages') {
      $pageTitle = 'Editor Teks Halaman Publik';
  } elseif ($section === 'contacts') {
      $pageTitle = 'Pengaturan Kontak & Alamat';
  } elseif ($section === 'general') {
      $pageTitle = 'Pengaturan Umum, Logo & SEO';
  } elseif ($section === 'translations') {
      $pageTitle = 'Terjemahan Konten (ID & EN)';
  } else {
      $pageTitle = 'Pengaturan & Editor Halaman Website';
  }
@endphp

@section('title', $pageTitle)
@section('page_title', $pageTitle)

@if($section === 'pages')
@section('admin_styles')
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
  <style>
    .note-editor.note-frame {
      border: 1px solid var(--color-border) !important;
      border-radius: 6px !important;
      background: #FFFFFF !important;
    }
    .note-editor.note-frame .note-toolbar {
      background: var(--color-surface-2) !important;
      border-bottom: 1px solid var(--color-border) !important;
      border-radius: 6px 6px 0 0 !important;
      padding: 6px 10px !important;
    }
    .note-editor.note-frame .note-statusbar {
      display: none !important;
    }
  </style>
@endsection
@endif

@section('admin_content')
<div class="container-fluid px-0">

  @if($section)
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 p-3 admin-card position-sticky top-0 shadow-sm" style="z-index: 1020; backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.95); border-top: 3px solid var(--color-accent);">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('admin.home.edit') }}" class="admin-btn admin-btn-outline me-1" style="padding: 6px 14px; font-size: 0.78rem;">
          <i data-lucide="grid" class="me-1"></i> <span>Semua Modul</span>
        </a>
        <div class="vr bg-secondary opacity-25 d-none d-md-block mx-1" style="width: 1px; height: 24px;"></div>
        <div class="admin-view-switcher">
          <a href="{{ route('admin.home.edit', ['section' => 'homepage']) }}" class="admin-view-switcher-btn {{ $section === 'homepage' ? 'active' : '' }}" style="padding: 6px 14px; font-size: 0.78rem;">
            <i data-lucide="home" class="me-1"></i> <span>Beranda</span>
          </a>
          <a href="{{ route('admin.home.edit', ['section' => 'pages']) }}" class="admin-view-switcher-btn {{ $section === 'pages' ? 'active' : '' }}" style="padding: 6px 14px; font-size: 0.78rem;">
            <i data-lucide="file-text" class="me-1"></i> <span>Teks Halaman</span>
          </a>
          <a href="{{ route('admin.home.edit', ['section' => 'contacts']) }}" class="admin-view-switcher-btn {{ $section === 'contacts' ? 'active' : '' }}" style="padding: 6px 14px; font-size: 0.78rem;">
            <i data-lucide="phone-outgoing" class="me-1"></i> <span>Kontak & Alamat</span>
          </a>
          <a href="{{ route('admin.home.edit', ['section' => 'general']) }}" class="admin-view-switcher-btn {{ $section === 'general' ? 'active' : '' }}" style="padding: 6px 14px; font-size: 0.78rem;">
            <i data-lucide="settings" class="me-1"></i> <span>Umum &amp; SEO</span>
          </a>
          <a href="{{ route('admin.home.edit', ['section' => 'translations']) }}" class="admin-view-switcher-btn {{ $section === 'translations' ? 'active' : '' }}" style="padding: 6px 14px; font-size: 0.78rem;">
            <i data-lucide="book-open" class="me-1"></i> <span>Terjemahan</span>
          </a>
        </div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <a href="{{ url('/') }}" target="_blank" class="admin-btn admin-btn-ghost" style="padding: 6px 14px; font-size: 0.78rem;" title="Lihat Website Publik">
          <i data-lucide="external-link" class="me-1"></i> <span>Live Preview</span>
        </a>
        <button type="button" class="admin-btn admin-btn-accent px-3 py-1.5 shadow-sm js-trigger-save-settings" style="font-size: 0.78rem; font-weight: 700;">
          <i data-lucide="save" class="me-1"></i> <span>Simpan Perubahan</span>
        </button>
      </div>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
      <div class="d-flex align-items-center mb-1">
        <i data-lucide="alert-triangle" class="text-danger fs-5 me-2"></i>
        <strong style="color: #991B1B;">Terdapat beberapa data yang belum sesuai:</strong>
      </div>
      <ul class="mb-0 small ps-4" style="color: #991B1B; font-weight: 500;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(!$section)
    <x-admin.page-header
      label="Pengaturan Konten Website"
      title="Pilih Bagian yang Ingin Diatur"
      description="Silakan pilih modul di bawah untuk memperbarui teks beranda, nomor kontak, logo, atau pengaturan media sosial."
    />

    <div class="row g-4">
      <div class="col-md-6">
        <div class="admin-card h-100 d-flex flex-column justify-content-between p-4">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 10px; background: #FEE2E2; color: var(--color-accent);">
                <i data-lucide="home" class="fs-5"></i>
              </div>
              <span class="admin-badge admin-badge-accent">Halaman Utama</span>
            </div>
            <h3 class="h5 fw-bold mb-2" style="font-family: var(--font-headline); color: var(--color-text-main);">Halaman Beranda</h3>
            <p style="color: var(--color-text-muted); font-size: 0.85rem; line-height: 1.6; margin-bottom: 24px;">
              Atur slideshow hero, slogan, kartu bento standar, alur sector finder, dan banner konversi RFQ.
            </p>
          </div>
          <a href="{{ route('admin.home.edit', ['section' => 'homepage']) }}" class="admin-btn admin-btn-outline text-center w-100 justify-content-center">
            <span>Edit Beranda</span> <i data-lucide="arrow-right" class="ms-1"></i>
          </a>
        </div>
      </div>

      <div class="col-md-6">
        <div class="admin-card h-100 d-flex flex-column justify-content-between p-4">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 10px; background: #DBEAFE; color: #1D4ED8;">
                <i data-lucide="file-text" class="fs-5"></i>
              </div>
              <span class="admin-badge" style="background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE;">6 Halaman Publik</span>
            </div>
            <h3 class="h5 fw-bold mb-2" style="font-family: var(--font-headline); color: var(--color-text-main);">Teks Halaman Publik</h3>
            <p style="color: var(--color-text-muted); font-size: 0.85rem; line-height: 1.6; margin-bottom: 24px;">
              Ubah judul, subjudul, dan narasi utama pada halaman Profil, Layanan, Produk, Sektor, Informasi, dan Kontak.
            </p>
          </div>
          <a href="{{ route('admin.home.edit', ['section' => 'pages']) }}" class="admin-btn admin-btn-outline text-center w-100 justify-content-center">
            <span>Edit Teks Halaman</span> <i data-lucide="arrow-right" class="ms-1"></i>
          </a>
        </div>
      </div>

      <div class="col-md-6">
        <div class="admin-card h-100 d-flex flex-column justify-content-between p-4">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 10px; background: #DCFCE7; color: #15803D;">
                <i data-lucide="phone-outgoing" class="fs-5"></i>
              </div>
              <span class="admin-badge admin-badge-success">Informasi Kontak</span>
            </div>
            <h3 class="h5 fw-bold mb-2" style="font-family: var(--font-headline); color: var(--color-text-main);">Kontak &amp; Alamat</h3>
            <p style="color: var(--color-text-muted); font-size: 0.85rem; line-height: 1.6; margin-bottom: 24px;">
              Kelola telepon kantor resmi marketing &amp; finance, layanan teknik, email resmi, dan peta alamat.
            </p>
          </div>
          <a href="{{ route('admin.home.edit', ['section' => 'contacts']) }}" class="admin-btn admin-btn-outline text-center w-100 justify-content-center">
            <span>Edit Kontak</span> <i data-lucide="arrow-right" class="ms-1"></i>
          </a>
        </div>
      </div>

      <div class="col-md-6">
        <div class="admin-card h-100 d-flex flex-column justify-content-between p-4">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 10px; background: #FEF3C7; color: #B45309;">
                <i data-lucide="settings" class="fs-5"></i>
              </div>
              <span class="admin-badge admin-badge-warning">Setelan Situs</span>
            </div>
            <h3 class="h5 fw-bold mb-2" style="font-family: var(--font-headline); color: var(--color-text-main);">Umum &amp; SEO</h3>
            <p style="color: var(--color-text-muted); font-size: 0.85rem; line-height: 1.6; margin-bottom: 24px;">
              Nama PT resmi, jam operasional, logo &amp; favicon, banner login, meta deskripsi SEO, dan media sosial.
            </p>
          </div>
<a href="{{ route('admin.home.edit', ['section' => 'general']) }}" class="admin-btn admin-btn-outline text-center w-100 justify-content-center">
            <span>Edit Setelan</span> <i data-lucide="arrow-right" class="ms-1"></i>
          </a>
        </div>
      </div>

  <div class="col-md-6">
    <div class="admin-card h-100 d-flex flex-column justify-content-between p-4">
      <div>
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 10px; background: #E0E7FF; color: #3730A3;">
            <i data-lucide="book-open" class="fs-5"></i>
          </div>
          <span class="admin-badge admin-badge-info">ID &amp; EN</span>
        </div>
        <h3 class="h5 fw-bold mb-2" style="font-family: var(--font-headline); color: var(--color-text-main);">Terjemahan Konten</h3>
        <p style="color: var(--color-text-muted); font-size: 0.85rem; line-height: 1.6; margin-bottom: 24px;">
          Kelola teks bahasa Indonesia (ID) dan Inggris (EN) dalam kartu terpisah dengan fallback otomatis ke ID jika EN kosong.
        </p>
      </div>
      <a href="{{ route('admin.home.edit', ['section' => 'translations']) }}" class="admin-btn admin-btn-outline text-center w-100 justify-content-center">
        <span>Kelola Terjemahan</span> <i data-lucide="arrow-right" class="ms-1"></i>
      </a>
    </div>
  </div>
    </div>
  @endif

  @if($section === 'homepage')
    @include('admin.partials.editor-homepage')
  @elseif($section === 'pages')
    @include('admin.partials.editor-pages')
  @elseif($section === 'contacts' || $section === 'general')
    @include('admin.partials.editor-settings')
  @elseif($section === 'translations')
    @include('admin.partials.editor-translations')
  @endif

</div>
@endsection

@section('admin_scripts')
  @if($section === 'pages')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js" @nonce></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js" @nonce></script>
  @endif
  @if($section)
  <script @nonce>
    function bindPreviewListener(fileInputId, imgPreviewId) {
      const input = document.getElementById(fileInputId);
      const img = document.getElementById(imgPreviewId);
      if (input && img) {
        input.addEventListener('change', function() {
          if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
              img.src = e.target.result;
            }
            reader.readAsDataURL(this.files[0]);
          }
        });
      }
    }

    function bindUrlListener(urlInputId, imgPreviewId) {
      const input = document.getElementById(urlInputId);
      const img = document.getElementById(imgPreviewId);
      if (input && img) {
        input.addEventListener('input', function() {
          const val = this.value.trim();
          if (val !== '') {
            img.src = val;
          }
        });
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      const activeTabParam = @json($tabParam);
      if (activeTabParam) {
        const targetBtn = document.querySelector(`button[data-bs-target="#${activeTabParam}-panel"]`);
        if (targetBtn) {
          const tab = new bootstrap.Tab(targetBtn);
          tab.show();
        }
      }

      const tabButtons = document.querySelectorAll('button[data-bs-toggle="tab"]');
      tabButtons.forEach(btn => {
        btn.addEventListener('shown.bs.tab', function(e) {
          const targetId = e.target.getAttribute('data-bs-target');
          if (targetId) {
            const cleanTab = targetId.replace('#', '').replace('-panel', '');
            const tabInputs = document.querySelectorAll('input[name="tab"]');
            tabInputs.forEach(input => input.value = cleanTab);
            const url = new URL(window.location);
            url.searchParams.set('tab', cleanTab);
            window.history.replaceState({}, '', url);
          }
        });
      });

      // Auto-switch to tab containing validation errors if any invalid input exists
      const firstInvalid = document.querySelector('.is-invalid, [aria-invalid="true"]');
      if (firstInvalid) {
        const pane = firstInvalid.closest('.tab-pane');
        if (pane) {
          const tabBtn = document.querySelector(`button[data-bs-target="#${pane.id}"]`);
          if (tabBtn) {
            const tabInstance = new bootstrap.Tab(tabBtn);
            tabInstance.show();
            setTimeout(() => {
              firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
              firstInvalid.focus();
            }, 150);
          }
        }
      }

      @if($section === 'homepage')
        for (let i = 0; i < 4; i++) {
          bindPreviewListener(`hero_image_file_${i}`, `hero_image_preview_${i}`);
          bindUrlListener(`hero_image_url_${i}`, `hero_image_preview_${i}`);
        }
      @endif

      @if($section === 'general')
        bindPreviewListener('site_logo_file', 'site_logo_preview');
        bindUrlListener('site_logo_url', 'site_logo_preview');
        bindPreviewListener('site_favicon_file', 'site_favicon_preview');
        bindUrlListener('site_favicon_url', 'site_favicon_preview');
      @endif

      @if($section === 'pages')
        bindPreviewListener('profil_hero_image_file', 'profil_hero_image_preview');
        bindUrlListener('profil_hero_image_url', 'profil_hero_image_preview');
        ['s1', 's2', 's3'].forEach(code => {
          bindPreviewListener(`services_${code}_image_file`, `services_${code}_image_preview`);
          bindUrlListener(`services_${code}_image_url`, `services_${code}_image_preview`);
        });
        if (window.jQuery && $.fn.summernote) {
          $('.js-summernote-compact').summernote({
            placeholder: 'Tulis pengantar singkat halaman profil...',
            tabsize: 2,
            height: 95,
            toolbar: [
              ['font', ['bold', 'italic', 'underline', 'clear']]
            ]
          });

          $('.js-summernote-body').summernote({
            placeholder: 'Tulis deskripsi operasional perusahaan...',
            tabsize: 2,
            height: 220,
            toolbar: [
              ['style', ['style']],
              ['font', ['bold', 'italic', 'underline', 'clear']],
              ['para', ['ul', 'ol', 'paragraph']],
              ['table', ['table']],
              ['insert', ['link', 'picture']],
              ['view', ['codeview']]
            ],
            callbacks: {
              onImageUpload: function(files) {
                for (let i = 0; i < files.length; i++) {
                  window.uploadSummernoteImage(files[i], this, { withoutWatermark: true });
                }
              }
            }
          });

          const syncSummernoteFields = function() {
            $('.js-summernote-compact, .js-summernote-body').each(function() {
              if ($(this).data('summernote')) {
                let html = $(this).summernote('code') || '';
                const $tmp = $('<div>').html(html);
                const textOnly = $tmp.text().trim();
                const hasMedia = $tmp.find('img, table, iframe').length > 0;
                if (!textOnly && !hasMedia) {
                  html = '';
                } else if ($(this).hasClass('js-summernote-compact')) {
                  // Hapus pembungkus <p> tunggal agar rapi di dalam tag <p class="profil-main-subtitle">
                  html = html.replace(/^<p>(.*)<\/p>$/is, '$1');
                }
                $(this).val(html);
              }
            });
          };

          const pagesForm = document.querySelector('form[action="{{ route('admin.home.update') }}"]');
          if (pagesForm) {
            pagesForm.addEventListener('submit', syncSummernoteFields);
          }
        }
      @endif

      // Sticky Save Button Trigger: auto-submit the active form
      const saveBtn = document.querySelector('.js-trigger-save-settings');
      if (saveBtn) {
        saveBtn.addEventListener('click', function() {
          const form = document.querySelector('form[action="{{ route('admin.home.update') }}"]');
          if (form) {
            if (form.reportValidity()) {
              window.onbeforeunload = null; window.addEventListener('beforeunload', e => e.stopImmediatePropagation(), true); form.dispatchEvent(new Event('submit', { cancelable: true }));
              saveBtn.disabled = true;
              saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
              if (typeof window.__resetAdminFormDirty === 'function') { window.__resetAdminFormDirty(); }
              form.submit();
            }
          }
        });
      }
    });
  </script>
  @endif
@endsection
