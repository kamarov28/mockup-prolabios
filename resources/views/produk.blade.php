@extends('layouts.app')

@php
  $pageTitle = 'Katalog Produk | PROLABIOS';
  if ($viewLevel === 'principal_detail' && $selectedPrincipal) {
      $pageTitle = $selectedPrincipal->name . ' — Katalog Prinsipal | PROLABIOS';
  } elseif ($viewLevel === 'subcategories' && $selectedPrincipal && $selectedCategory) {
      $pageTitle = $selectedCategory->name . ' (' . $selectedPrincipal->name . ') | PROLABIOS';
  } elseif ($viewLevel === 'products' && $selectedPrincipal && $selectedCategory) {
      $pageTitle = ($selectedSubCategory ? $selectedSubCategory->name . ' — ' : '') . $selectedCategory->name . ' (' . $selectedPrincipal->name . ') | PROLABIOS';
  } elseif ($viewLevel === 'search') {
      $pageTitle = 'Pencarian: ' . $searchQuery . ' | PROLABIOS';
  }
@endphp

@section('title', $pageTitle)
@section('meta_description', $siteSettings['products_subtitle'] ?? 'Katalog lengkap instrumen analitika, media kultur mikrobiologi, dan perlengkapan pengujian bersertifikasi resmi PT Prolabios Mitra Analitika.')

@section('preload')
  <link rel="preload" href="{{ $siteSettings['products_banner_image'] ?? 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1920&q=80' }}" as="image">
@endsection

@section('content')
  <x-subpage-hero
    badge='<i data-lucide="package" class="me-1"></i> KATALOG PRODUK'
    :title="$siteSettings['products_title'] ?? 'Produk & Instrumen Laboratorium'"
    :subtitle="$siteSettings['products_subtitle'] ?? 'Jelajahi katalog berdasarkan prinsipal global resmi kami atau cari langsung produk dan kode katalog yang Anda butuhkan.'"
  />

  <section class="section-spacious nb-section" id="catalog-section">
    <div class="container">

      {{-- Global Product Search Bar (Selalu tersedia di semua level untuk akses cepat) --}}
      <div class="card border-0 p-3 p-md-4 mb-4 mb-md-5" style="background: var(--nb-card); border: var(--nb-border) !important; border-radius: 22px 8px 22px 8px;">
        <form action="{{ route('produk.index') }}#catalog-section" method="GET" class="row g-2 align-items-center">
          <div class="col-12 col-md">
            <div class="position-relative">
              <i data-lucide="search" class="position-absolute top-50 translate-middle-y text-muted" style="left: 16px; width: 18px; height: 18px;"></i>
              <input type="text"
                     name="search"
                     value="{{ $searchQuery }}"
                     class="form-control form-control-lg ps-5"
                     style="border-radius: 14px; font-size: 0.95rem; border-color: rgba(30,30,30,0.15);"
                     placeholder="{{ __('Sudah tahu produk yang dicari? Ketik nama produk, kode katalog (CAT.), atau aplikasi uji...') }}"
                     aria-label="{{ __('Cari produk laboratorium') }}">
            </div>
          </div>
          <div class="col-12 col-md-auto d-flex gap-2">
            <button type="submit" class="nb-btn nb-btn-primary px-4" style="height: 48px; border-radius: 14px;">
              <i data-lucide="search" class="me-1"></i> {{ __('Cari Produk') }}
            </button>
            @if($searchQuery !== '')
              <a href="{{ route('produk.index') }}#catalog-section" class="nb-btn nb-btn-ghost px-3" style="height: 48px; border-radius: 14px;" title="{{ __('Kembali ke Daftar Prinsipal') }}">
                <i data-lucide="x"></i> {{ __('Reset') }}
              </a>
            @endif
          </div>
        </form>
      </div>

      {{-- Breadcrumb Drill-Down Navigasi --}}
      @if($viewLevel !== 'principals')
        <nav aria-label="{{ __('Breadcrumb Katalog') }}" class="mb-4">
          <ol class="breadcrumb mb-0 py-2 px-3 rounded-3 align-items-center" style="background: rgba(30,30,30,0.04); font-size: 0.86rem;">
            <li class="breadcrumb-item">
              <a href="{{ route('produk.index') }}#catalog-section" class="text-decoration-none fw-semibold" style="color: var(--nb-primary);">
                <i data-lucide="grid" style="width: 14px; height: 14px; vertical-align: -2px;" class="me-1"></i>{{ __('Semua Prinsipal') }}
              </a>
            </li>
            @if($viewLevel === 'search')
              <li class="breadcrumb-item active fw-semibold" aria-current="page">Hasil Pencarian: "{{ $searchQuery }}"</li>
            @else
              @if($selectedPrincipal)
                @if($viewLevel === 'principal_detail')
                  <li class="breadcrumb-item active fw-semibold" aria-current="page">{{ $selectedPrincipal->name }}</li>
                @else
                  <li class="breadcrumb-item">
                    <a href="{{ route('produk.index', ['principal' => $selectedPrincipal->slug]) }}#catalog-section" class="text-decoration-none fw-semibold" style="color: var(--nb-ink);">
                      {{ $selectedPrincipal->name }}
                    </a>
                  </li>
                @endif
              @endif

              @if($selectedCategory)
                @if($viewLevel === 'subcategories' || ($viewLevel === 'products' && ! $selectedSubCategory))
                  <li class="breadcrumb-item active fw-semibold" aria-current="page">{{ $selectedCategory->name }}</li>
                @else
                  <li class="breadcrumb-item">
                    <a href="{{ route('produk.index', ['principal' => $selectedPrincipal->slug, 'category' => $selectedCategory->key]) }}#catalog-section" class="text-decoration-none fw-semibold" style="color: var(--nb-ink);">
                      {{ $selectedCategory->name }}
                    </a>
                  </li>
                @endif
              @endif

              @if($selectedSubCategory)
                <li class="breadcrumb-item active fw-semibold" aria-current="page">{{ $selectedSubCategory->name }}</li>
              @endif
            @endif
          </ol>
        </nav>
      @endif

      {{-- =====================================================================
           LEVEL 1: DAFTAR PRINSIPAL (FRAME 41)
      ===================================================================== --}}
      @if($viewLevel === 'principals')
        <div class="mb-4 pb-3 border-bottom d-flex flex-wrap align-items-end justify-content-between gap-3" style="border-color: rgba(30,30,30,0.12) !important;">
          <div>
            <span class="text-uppercase fw-bold small d-block mb-1" style="color: var(--nb-primary); letter-spacing: 0.06em;">{{ __('Langkah 1 dari 4') }}</span>
            <h2 class="produk-category-title mb-1">{{ __('Pilih Prinsipal / Brand Manufaktur') }}</h2>
            <p class="produk-category-subtitle mb-0">{{ __('Klik salah satu prinsipal resmi di bawah untuk melihat profil, kategori, dan lini produknya.') }}</p>
          </div>
          <span class="badge rounded-pill px-3 py-2" style="background: var(--nb-bg-soft); color: var(--nb-ink); border: 1px solid rgba(30,30,30,0.12); font-size: 0.82rem;">
            {{ $principals->count() }} Prinsipal Resmi
          </span>
        </div>

        @if($principals->isEmpty())
          <div class="text-center p-5 card border-0" style="border: var(--nb-border) !important; border-radius: 26px 10px 26px 10px;">
            <p class="text-muted mb-0">{{ __('Belum ada data prinsipal yang dipublikasikan.') }}</p>
          </div>
        @else
          <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
            @foreach($principals as $pr)
              @php
                $prLogo = $pr->resolved_logo_url;
                $prUrl = route('produk.index', ['principal' => $pr->slug]) . '#catalog-section';
              @endphp
              <div class="col">
                <a href="{{ $prUrl }}" class="card h-100 text-decoration-none border-0 p-4 d-flex flex-column justify-content-between transition-all principal-drill-card"
                   style="background: var(--nb-card); border: var(--nb-border) !important; border-radius: 24px 8px 24px 8px;">
                  <div>
                    <div class="d-flex align-items-center justify-content-center p-3 mb-3 rounded-3"
                         style="height: 110px; background: #FFFFFF; border: 1px solid rgba(30,30,30,0.08);">
                      <img src="{{ $prLogo }}"
                           alt="{{ $pr->name }}"
                           class="img-fluid"
                           width="160" height="76" style="max-height: 76px; max-width: 100%; object-fit: contain;"
                           loading="lazy"
                           data-fallback-src="{{ asset('images/placeholder.svg') }}">
                    </div>
                    <h3 class="fs-6 fw-bold mb-1" style="color: var(--nb-ink); font-family: var(--font-display);">
                      {{ $pr->name }}
                    </h3>
                    @if(!empty($pr->badge))
                      <div class="mb-2">
                        <span class="badge rounded-pill"
                              style="background: var(--nb-bg-soft); color: var(--nb-primary); border: 1px solid rgba(30,30,30,0.1); font-size: 0.7rem; font-weight: 600; max-width: 100%; white-space: normal; text-align: left;">
                          {{ $pr->badge }}
                        </span>
                      </div>
                    @endif
                    @if(!empty($pr->address))
                      <p class="text-muted small mb-2">
                        <i data-lucide="map-pin" style="width: 13px; height: 13px; vertical-align: -2px;" class="me-1"></i>{{ $pr->address }}
                      </p>
                    @endif
                  </div>

                  <div class="pt-3 mt-2 border-top d-flex align-items-center justify-content-between" style="border-color: rgba(30,30,30,0.08) !important;">
                    <span class="text-muted small">
                      {{ $pr->categories_count > 0 ? $pr->categories_count . ' Kategori' : $pr->products_count . ' Produk' }}
                    </span>
                    <span class="fw-bold small d-inline-flex align-items-center gap-1 drill-cta" style="color: var(--nb-primary);">
                      <span>{{ __('Detail') }}</span> <i data-lucide="arrow-right" class="drill-cta-arrow" style="width: 14px; height: 14px;"></i>
                    </span>
                  </div>
                </a>
              </div>
            @endforeach
          </div>
        @endif

      {{-- =====================================================================
           LEVEL 2: PROFIL PRINSIPAL + KATEGORI UTAMA (FRAME 42)
      ===================================================================== --}}
      @elseif($viewLevel === 'principal_detail' && $selectedPrincipal)
        @php
          $prLogo = $selectedPrincipal->resolved_logo_url;
          $profilePhotos = $selectedPrincipal->profile_images_list;
        @endphp

        {{-- Profil Lengkap Prinsipal (Logo di Kiri, Deskripsi & Galeri Horizontal Scroll di Kanan) --}}
        <div class="card border-0 p-4 p-md-5 mb-5" style="background: var(--nb-card); border: var(--nb-border) !important; border-radius: 28px 10px 28px 10px;">
          <div class="row g-4 g-lg-5 align-items-start">
            {{-- Kolom Kiri: Logo Prinsipal --}}
            <div class="col-12 col-lg-4">
              <div class="p-4 rounded-4 d-flex align-items-center justify-content-center"
                   style="background: #FFFFFF; border: 1px solid rgba(30,30,30,0.1); min-height: 140px;">
                <img src="{{ $prLogo }}"
                     alt="{{ $selectedPrincipal->name }}"
                     class="img-fluid"
                     style="max-height: 92px; object-fit: contain;"
                     data-fallback-src="{{ asset('images/placeholder.svg') }}">
              </div>
            </div>

            {{-- Kolom Kanan: Identitas, Deskripsi & Galeri Foto Horizontal --}}
            <div class="col-12 col-lg-8">
              <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge rounded-pill px-3 py-1" style="background: rgba(185, 28, 28, 0.1); color: var(--nb-primary); font-size: 0.76rem; font-weight: 700;">
                  {{ __('PRINSIPAL RESMI') }}
                </span>
                @if(!empty($selectedPrincipal->address))
                  <span class="badge rounded-pill px-3 py-1" style="background: var(--nb-bg-soft); color: var(--nb-ink); border: 1px solid rgba(30,30,30,0.12); font-size: 0.76rem;">
                    <i data-lucide="map-pin" style="width: 12px; height: 12px;" class="me-1"></i>{{ $selectedPrincipal->address }}
                  </span>
                @endif
              </div>

              <h1 class="h2 fw-bold mb-3" style="color: var(--nb-ink); font-family: var(--font-display);">
                {{ $selectedPrincipal->name }}
              </h1>

              @if(!empty($selectedPrincipal->description))
                <div class="text-secondary" style="font-size: 0.98rem; line-height: 1.78; white-space: pre-line;">{{ $selectedPrincipal->description }}</div>
              @else
                <p class="text-muted mb-0" style="line-height: 1.75;">
                  {{ $selectedPrincipal->name }} merupakan prinsipal mitra resmi PT Prolabios Mitra Analitika untuk penyediaan instrumen, reagen, dan solusi pengujian laboratorium bersertifikasi.
                </p>
              @endif

            </div>
          </div>

          @if(count($profilePhotos) > 0)
            <div class="principal-photo-strip-wrap mt-4 pt-4 border-top" style="border-color: rgba(30,30,30,0.08) !important;">
              <button type="button" class="strip-nav-btn strip-nav-prev" aria-label="Geser ke kiri">
                &#8249;
              </button>
              <div class="principal-photo-strip" role="region" aria-label="Galeri {{ $selectedPrincipal->name }}">
                @foreach($profilePhotos as $idx => $photoUrl)
                  <div class="principal-photo-item">
                    <img src="{{ $photoUrl }}"
                         width="800" height="600" alt="Profil {{ $selectedPrincipal->name }} #{{ $idx + 1 }}"
                         loading="lazy"
                         data-fallback-src="{{ asset('images/placeholder.svg') }}">
                  </div>
                @endforeach
              </div>
              <button type="button" class="strip-nav-btn strip-nav-next" aria-label="Geser ke kanan">
                &#8250;
              </button>
            </div>
          @endif
        </div>

        {{-- Grid Kategori Utama Prinsipal (Frame 42 Bawah) --}}
        {{-- ===================================================================== --}}
        {{-- Schedule & Katalog PDF (otomatis tampil jika prinsipal punya PDF)     --}}
        {{-- ===================================================================== --}}
        @php
          $principalDocs = [];
          if (isset($selectedPrincipal)) {
            $schedRaw = trim((string) ($selectedPrincipal->schedule_pdf ?? ''));
            if ($schedRaw !== '') {
              $principalDocs[] = [
                'title' => 'Schedule ' . $selectedPrincipal->name,
                'subtitle' => 'Jadwal program & dokumen schedule resmi',
                'url' => preg_match('#^https?://#i', $schedRaw) ? $schedRaw : asset($schedRaw),
                'icon' => 'calendar',
              ];
            }
            $catRaw = trim((string) ($selectedPrincipal->catalog_pdf ?? ''));
            if ($catRaw !== '') {
              $principalDocs[] = [
                'title' => 'Katalog ' . $selectedPrincipal->name,
                'subtitle' => 'Daftar lengkap produk & katalog resmi',
                'url' => preg_match('#^https?://#i', $catRaw) ? $catRaw : asset($catRaw),
                'icon' => 'book-open',
              ];
            }
          }
        @endphp

                <style>
          .principal-doc-card {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.25s ease !important;
          }
          .principal-doc-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(15, 20, 25, 0.10);
            border-color: rgba(166, 23, 28, 0.45) !important;
          }
          .principal-doc-card iframe {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
          }
          .principal-doc-card:hover iframe {
            transform: scale(1.03);
          }
          .principal-doc-card .doc-badge {
            transition: background-color 0.25s ease, transform 0.25s ease;
          }
          .principal-doc-card:hover .doc-badge {
            background: var(--nb-primary, #A6171C) !important;
            transform: translateY(-2px);
          }
          .principal-doc-card .doc-arrow {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
          }
          .principal-doc-card:hover .doc-arrow {
            transform: translate(3px, -3px);
          }
        </style>
        @if(count($principalDocs) > 0)
          <div class="mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h2 class="fs-5 fw-bold mb-0" style="color: var(--nb-ink);">
                {{ __('Schedule & Katalog') }}
              </h2>
              <span class="badge rounded-pill" style="background: rgba(166, 23, 28, 0.1); color: var(--nb-primary, #A6171C); font-size: 0.78rem;">PDF</span>
            </div>
            <div class="row g-4">
              @foreach($principalDocs as $doc)
                <div class="col-md-6">
                  <a href="{{ $doc['url'] }}" target="_blank" rel="noopener"
                     class="card border-0 text-decoration-none h-100 overflow-hidden d-flex flex-column principal-doc-card"
                     style="border: var(--nb-border) !important; border-radius: 26px 10px 26px 10px; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                    <div class="position-relative w-100" style="height: 260px; background: #f8fafc; border-bottom: 1px solid rgba(15, 20, 25, 0.08); overflow: hidden;">
                      <iframe src="{{ $doc['url'] }}#toolbar=0&navpanes=0&scrollbar=0&view=FitH"
                              title="Preview {{ $doc['title'] }}"
                              loading="lazy"
                              style="width: 100%; height: 100%; border: 0; pointer-events: none;"></iframe>
                      <span class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-end justify-content-end p-2"
                            style="background: linear-gradient(to top, rgba(15,20,25,0.06), transparent 40%);">
                        <span class="badge rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1 doc-badge"
                              style="background: rgba(15, 20, 25, 0.78); color: #fff; font-size: 0.75rem; backdrop-filter: blur(4px);">
                          <i data-lucide="external-link" style="width: 13px; height: 13px;"></i>
                          {{ __('Buka PDF') }}
                        </span>
                      </span>
                    </div>
                    <div class="p-3 d-flex align-items-center justify-content-between gap-3">
                      <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 40px; height: 40px; border-radius: 12px; background: rgba(166, 23, 28, 0.08); color: var(--nb-primary, #A6171C);">
                          <i data-lucide="{{ $doc['icon'] }}" style="width: 20px; height: 20px;"></i>
                        </div>
                        <div>
                          <div class="fw-bold" style="color: var(--nb-ink); font-size: 0.98rem;">{{ $doc['title'] }}</div>
                          <div class="text-muted small">{{ $doc['subtitle'] }}</div>
                        </div>
                      </div>
                      <i data-lucide="arrow-up-right" class="doc-arrow" style="width: 18px; height: 18px; color: var(--nb-primary, #A6171C); flex-shrink: 0;"></i>
                    </div>
                  </a>
                </div>
              @endforeach
            </div>
          </div>
        @endif

        @if($principalCategories->isNotEmpty())
                  

<div class="mb-4 pb-3 border-bottom" style="border-color: rgba(30,30,30,0.12) !important;">
            <span class="text-uppercase fw-bold small d-block mb-1" style="color: var(--nb-primary); letter-spacing: 0.06em;">{{ __('Langkah 2 dari 4') }}</span>
            <h2 class="produk-category-title mb-1">Kategori Produk {{ $selectedPrincipal->name }}</h2>
            <p class="produk-category-subtitle mb-0">{{ __('Pilih kategori lini produk di bawah untuk melihat sub-kategori dan daftar item yang tersedia.') }}</p>
          </div>

          <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 g-md-4">
            @foreach($principalCategories as $cat)
              @php
                $catUrl = route('produk.index', [
                    'principal' => $selectedPrincipal->slug,
                    'category' => $cat->key,
                ]) . '#catalog-section';
                $subCount = $cat->children->count();
              @endphp
              <div class="col">
                <a href="{{ $catUrl }}" class="card h-100 text-decoration-none border-0 p-4 d-flex flex-column justify-content-between principal-drill-card"
                   style="background: var(--nb-card); border: var(--nb-border) !important; border-radius: 24px 8px 24px 8px;">
                  <div>
                    @if(!empty($cat->image))
                      <div class="overflow-hidden rounded-3 mb-3" style="aspect-ratio: 4 / 3; width: 100%; background: var(--nb-bg-soft); border: 1px solid rgba(30,30,30,0.08);">
                        <img src="{{ $cat->image }}" alt="{{ $cat->name }}" width="400" height="300" class="w-100 h-100" style="object-fit: cover;" loading="lazy" data-fallback-src="{{ asset('images/placeholder.svg') }}">
                      </div>
                    @else
                      <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
                           style="width: 48px; height: 48px; background: rgba(185, 28, 28, 0.08); color: var(--nb-primary);">
                        <i data-lucide="layers" style="width: 22px; height: 22px;"></i>
                      </div>
                    @endif
                    <h3 class="fs-5 fw-bold mb-2" style="color: var(--nb-ink); font-family: var(--font-display);">
                      {{ $cat->name }}
                    </h3>
                    

@if($subCount > 0)
                      <p class="text-muted small mb-0">
                        {{ $cat->children->pluck('name')->take(3)->implode(' · ') }}{{ $subCount > 3 ? ' · ...' : '' }}
                      </p>
                    @else
                      <p class="text-muted small mb-0">{{ __('Lihat daftar produk pada kategori ini.') }}</p>
                    @endif
                  </div>

                  <div class="pt-3 mt-3 border-top d-flex align-items-center justify-content-between" style="border-color: rgba(30,30,30,0.08) !important;">
                    <span class="text-muted small">
                      {{ $subCount > 0 ? $subCount . ' Sub-Kategori' : 'Daftar Produk' }}
                    </span>
                    <span class="fw-bold small d-inline-flex align-items-center gap-1 drill-cta" style="color: var(--nb-primary);">
                      <span>{{ __('Jelajahi') }}</span> <i data-lucide="arrow-right" class="drill-cta-arrow" style="width: 14px; height: 14px;"></i>
                    </span>
                  </div>
                </a>
              </div>
            @endforeach
          </div>
        @else
          {{-- Empty state jika prinsipal belum memiliki kategori --}}
          <div class="text-center p-5 card border-0" style="border: var(--nb-border) !important; border-radius: 26px 10px 26px 10px;">
            <i data-lucide="folder-tree" style="width: 44px; height: 44px; color: var(--nb-muted); display: block; margin: 0 auto 12px;"></i>
            <h3 class="fs-5 fw-bold mb-1" style="color: var(--nb-ink);">{{ __('Belum Ada Kategori Terdaftar') }}</h3>
            <p class="text-muted mb-0" style="font-size: 0.92rem;">Kategori produk untuk {{ $selectedPrincipal->name }} sedang dalam pembaruan.</p>
          </div>
        @endif

      {{-- =====================================================================
           LEVEL 3: SUB-KATEGORI (FRAME 43)
      ===================================================================== --}}
      @elseif($viewLevel === 'subcategories' && $selectedPrincipal && $selectedCategory)
        <div class="mb-4 pb-3 border-bottom d-flex flex-wrap align-items-end justify-content-between gap-3" style="border-color: rgba(30,30,30,0.12) !important;">
          <div>
            <span class="text-uppercase fw-bold small d-block mb-1" style="color: var(--nb-primary); letter-spacing: 0.06em;">Langkah 3 dari 4 · {{ $selectedPrincipal->name }}</span>
            <h2 class="produk-category-title mb-1">{{ $selectedCategory->name }}</h2>
            <p class="produk-category-subtitle mb-0">{{ __('Pilih sub-kategori di bawah untuk melihat daftar produk spesifik.') }}</p>
          </div>
          <a href="{{ route('produk.index', ['principal' => $selectedPrincipal->slug]) }}#catalog-section" class="nb-btn nb-btn-ghost btn-sm">
            <i data-lucide="arrow-left" class="me-1"></i> Kembali ke Kategori {{ $selectedPrincipal->name }}
          </a>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 g-md-4">
          @foreach($subCategories as $sub)
            @php
              $subUrl = route('produk.index', [
                  'principal' => $selectedPrincipal->slug,
                  'category' => $selectedCategory->key,
                  'subcategory' => $sub->key,
              ]) . '#catalog-section';
            @endphp
            <div class="col">
              <a href="{{ $subUrl }}" class="card h-100 text-decoration-none border-0 p-4 d-flex flex-column justify-content-between principal-drill-card"
                 style="background: var(--nb-card); border: var(--nb-border) !important; border-radius: 24px 8px 24px 8px;">
                <div>
                  @if(!empty($sub->image))
                    <div class="overflow-hidden rounded-3 mb-3" style="aspect-ratio: 4 / 3; width: 100%; background: var(--nb-bg-soft); border: 1px solid rgba(30,30,30,0.08);">
                      <img src="{{ $sub->image }}" alt="{{ $sub->name }}" width="400" height="300" class="w-100 h-100" style="object-fit: cover;" loading="lazy" data-fallback-src="{{ asset('images/placeholder.svg') }}">
                    </div>
                  @else
                    <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
                         style="width: 46px; height: 46px; background: rgba(185, 28, 28, 0.08); color: var(--nb-primary);">
                      <i data-lucide="package" style="width: 20px; height: 20px;"></i>
                    </div>
                  @endif
                  <h3 class="fs-5 fw-bold mb-1" style="color: var(--nb-ink); font-family: var(--font-display);">
                    {{ $sub->name }}
                  </h3>
                  <p class="text-muted small mb-0">{{ $selectedPrincipal->name }} · {{ $selectedCategory->name }}</p>
                </div>

                <div class="pt-3 mt-3 border-top d-flex align-items-center justify-content-between" style="border-color: rgba(30,30,30,0.08) !important;">
                  <span class="text-muted small">{{ __('Lihat Item Produk') }}</span>
                  <span class="fw-bold small d-inline-flex align-items-center gap-1 drill-cta" style="color: var(--nb-primary);">
                    <span>{{ __('Buka') }}</span> <i data-lucide="arrow-right" class="drill-cta-arrow" style="width: 14px; height: 14px;"></i>
                  </span>
                </div>
              </a>
            </div>
          @endforeach
        </div>

      {{-- =====================================================================
           LEVEL 4 & HASIL SEARCH: DAFTAR PRODUK (FRAME 44)
      ===================================================================== --}}
      @else
        <div class="mb-4 pb-3 border-bottom" style="border-color: rgba(30,30,30,0.12) !important;">
          <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
            <div>
              @if($viewLevel === 'search')
                <span class="text-uppercase fw-bold small d-block mb-1" style="color: var(--nb-primary); letter-spacing: 0.06em;">{{ __('Hasil Pencarian Katalog') }}</span>
                <h2 class="produk-category-title mb-1">Pencarian: "{{ $searchQuery }}"</h2>
                <span class="produk-category-subtitle d-block">
                  {{ __('Menampilkan produk yang cocok dari seluruh prinsipal') }}
                  <a href="{{ route('produk.index') }}#catalog-section" class="ms-2 text-decoration-none text-danger small">
                    <i data-lucide="x" style="width: 12px; height: 12px; vertical-align: -2px;"></i> {{ __('Reset Pencarian') }}
                  </a>
                </span>
              @else
                <span class="text-uppercase fw-bold small d-block mb-1" style="color: var(--nb-primary); letter-spacing: 0.06em;">
                  Langkah 4 dari 4 · {{ $selectedPrincipal->name }}
                </span>
                <h2 class="produk-category-title mb-1">
                  {{ $selectedSubCategory ? $selectedSubCategory->name : $selectedCategory->name }}
                </h2>
                <span class="produk-category-subtitle d-block">
                  {{ $selectedPrincipal->name }} — {{ $selectedCategory->name }}@if($selectedSubCategory) / {{ $selectedSubCategory->name }}@endif
                </span>
              @endif
            </div>

            <!-- View Switcher (Grid vs Tabel) -->
            <div class="catalog-view-switcher mt-1" role="group" aria-label="{{ __('Mode Tampilan Katalog') }}">
              <button type="button" class="catalog-view-toggle active" data-view="grid" id="btn-view-grid" title="{{ __('Tampilan Kotak (Grid)') }}" aria-label="{{ __('Grid View') }}">
                <i data-lucide="layout-grid"></i>
                <span class="d-none d-sm-inline ms-1">{{ __('Grid') }}</span>
              </button>
              <button type="button" class="catalog-view-toggle" data-view="table" id="btn-view-table" title="{{ __('Tampilan Tabel (Table View)') }}" aria-label="{{ __('Table View') }}">
                <i data-lucide="table"></i>
                <span class="d-none d-sm-inline ms-1">{{ __('Tabel') }}</span>
              </button>
            </div>
          </div>
        </div>

        @include('partials.catalog-products-panel', ['products' => $products])
      @endif

    </div>
  </section>

  <style>
    .principal-drill-card {
      transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
    }
    .principal-drill-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08) !important;
      border-color: rgba(185, 28, 28, 0.35) !important;
    }
    .principal-drill-card img {
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .principal-drill-card:hover img {
      transform: scale(1.04);
    }
    .drill-cta {
      position: relative;
      padding-bottom: 2px;
      transition: color 0.2s ease, gap 0.22s ease;
    }
    .drill-cta::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 0;
      width: 0;
      height: 1.5px;
      background: currentColor;
      transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .principal-drill-card:hover .drill-cta::after {
      width: calc(100% - 18px);
    }
    .drill-cta-arrow {
      transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .principal-drill-card:hover .drill-cta-arrow {
      transform: translateX(5px);
    }
    .principal-photo-strip-wrap {
      position: relative;
      width: 100%;
      min-width: 0;
    }
    .principal-photo-strip {
      display: flex;
      flex-wrap: nowrap;
      gap: 1rem;
      width: 100%;
      max-width: 100%;
      min-width: 0;
      overflow-x: auto;
      overflow-y: hidden;
      padding-bottom: 0.85rem;
      scroll-snap-type: none;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: auto;
      scrollbar-color: rgba(185, 28, 28, 0.45) rgba(30, 30, 30, 0.08);
      cursor: grab;
      user-select: none;
    }
    .principal-photo-strip.is-dragging {
      cursor: grabbing;
      scroll-snap-type: none;
    }
    .principal-photo-strip img {
      -webkit-user-drag: none;
      pointer-events: none;
    }
    .principal-photo-strip::-webkit-scrollbar {
      height: 8px;
    }
    .principal-photo-strip::-webkit-scrollbar-track {
      background: rgba(30, 30, 30, 0.08);
      border-radius: 999px;
    }
    .principal-photo-strip::-webkit-scrollbar-thumb {
      background: rgba(185, 28, 28, 0.45);
      border-radius: 999px;
    }
    .principal-photo-strip::-webkit-scrollbar-thumb:hover {
      background: rgba(185, 28, 28, 0.75);
    }
    .principal-photo-item {
      flex: 0 0 clamp(280px, 38%, 420px);
      min-width: 280px;
      height: 320px;
      cursor: zoom-in;
      scroll-snap-align: start;
      overflow: hidden;
      border-radius: 14px;
      border: 1px solid rgba(30, 30, 30, 0.1);
      background: var(--nb-bg-soft);
    }
    .strip-nav-btn {
      position: absolute;
      top: calc(50% + 0.4rem);
      transform: translateY(-50%);
      z-index: 3;
      width: 40px;
      height: 40px;
      padding: 0 0 2px 0;
      border-radius: 50%;
      border: 1px solid rgba(30, 30, 30, 0.12);
      background: rgba(255, 255, 255, 0.95);
      color: var(--nb-ink);
      font-size: 1.5rem;
      line-height: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
      transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.22s ease, opacity 0.25s ease;
    }
    .strip-nav-btn:hover {
      background: var(--nb-primary);
      color: #fff;
      border-color: var(--nb-primary);
      transform: translateY(-50%) scale(1.02);
    }
    .strip-nav-btn:active {
      transform: translateY(-50%) scale(0.98);
    }
    .strip-nav-btn.is-hidden {
      opacity: 0;
      pointer-events: none;
    }
    .strip-nav-prev { left: 10px; }
    .strip-nav-next { right: 10px; }
    .principal-photo-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      cursor: zoom-in;
    }
    #principalPhotoLightboxModal {
      z-index: 1000010 !important;
    }
    body.principal-lightbox-open .modal-backdrop {
      z-index: 1000005 !important;
    }
    #principal-lightbox-image {
      max-height: 80vh !important;
      width: auto !important;
      max-width: 100% !important;
      object-fit: contain !important;
    }
    @media (max-width: 576px) {
      .principal-photo-item {
        flex: 0 0 85%;
        height: 260px;
      }
    }
  </style>

  <script @nonce>
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.principal-photo-strip-wrap').forEach((wrap) => {
        const strip = wrap.querySelector('.principal-photo-strip');
        const prevBtn = wrap.querySelector('.strip-nav-prev');
        const nextBtn = wrap.querySelector('.strip-nav-next');
        if (!strip) return;

        let isDown = false;
        let startX = 0;
        let scrollStart = 0;
        let lastX = 0;
        let lastTime = 0;
        let velocity = 0;
        let rafId = null;
        let targetScroll = null;

        const updateNavVisibility = () => {
          const maxScroll = strip.scrollWidth - strip.clientWidth;
          if (prevBtn) prevBtn.classList.toggle('is-hidden', strip.scrollLeft <= 2);
          if (nextBtn) nextBtn.classList.toggle('is-hidden', strip.scrollLeft >= maxScroll - 2);
        };

        const stopMomentum = () => {
          if (rafId !== null) {
            cancelAnimationFrame(rafId);
            rafId = null;
          }
          targetScroll = null;
        };

        const animateScrollTo = (to, duration = 380) => {
          stopMomentum();
          const maxScroll = Math.max(0, strip.scrollWidth - strip.clientWidth);
          const clamped = Math.max(0, Math.min(maxScroll, to));
          const start = strip.scrollLeft;
          const change = clamped - start;
          if (Math.abs(change) < 1) return;

          targetScroll = clamped;
          const startTime = performance.now();
          const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

          const step = (now) => {
            const elapsed = now - startTime;
            const progress = Math.min(1, elapsed / duration);
            strip.scrollLeft = start + change * easeOutCubic(progress);
            if (progress < 1) {
              rafId = requestAnimationFrame(step);
            } else {
              rafId = null;
              targetScroll = null;
            }
          };

          rafId = requestAnimationFrame(step);
        };

        const getStepWidth = () => {
          const firstItem = strip.querySelector('.principal-photo-item');
          if (!firstItem) return 380;
          const gap = parseFloat(getComputedStyle(strip).columnGap || getComputedStyle(strip).gap || 16);
          return firstItem.getBoundingClientRect().width + gap;
        };

        const runMomentum = () => {
          if (Math.abs(velocity) < 0.4) {
            velocity = 0;
            rafId = null;
            return;
          }
          strip.scrollLeft -= velocity;
          velocity *= 0.93;
          rafId = requestAnimationFrame(runMomentum);
        };

        if (prevBtn) {
          prevBtn.addEventListener('click', () => {
            const base = targetScroll !== null ? targetScroll : strip.scrollLeft;
            animateScrollTo(base - getStepWidth());
          });
        }

        if (nextBtn) {
          nextBtn.addEventListener('click', () => {
            const base = targetScroll !== null ? targetScroll : strip.scrollLeft;
            animateScrollTo(base + getStepWidth());
          });
        }

        strip.addEventListener('scroll', updateNavVisibility, { passive: true });
        window.addEventListener('resize', updateNavVisibility);
        updateNavVisibility();

        strip.addEventListener('mousedown', (e) => {
          if (e.button !== 0) return;
          stopMomentum();
          isDown = true;
          strip.classList.add('is-dragging');
          const x = e.pageX - strip.getBoundingClientRect().left;
          startX = x;
          lastX = x;
          lastTime = performance.now();
          scrollStart = strip.scrollLeft;
          velocity = 0;
        });

        const stopDrag = () => {
          if (!isDown) return;
          isDown = false;
          strip.classList.remove('is-dragging');
          if (performance.now() - lastTime > 100) {
            velocity = 0;
          }
          if (Math.abs(velocity) >= 0.4) {
            rafId = requestAnimationFrame(runMomentum);
          }
        };

        strip.addEventListener('mouseleave', stopDrag);
        strip.addEventListener('mouseup', stopDrag);
        window.addEventListener('mouseup', stopDrag);

        strip.addEventListener('mousemove', (e) => {
          if (!isDown) return;
          e.preventDefault();
          const x = e.pageX - strip.getBoundingClientRect().left;
          const now = performance.now();
          const dt = Math.max(8, now - lastTime);
          const dx = x - lastX;
          velocity = (dx / dt) * 16;
          lastX = x;
          lastTime = now;
          strip.scrollLeft = scrollStart - (x - startX);
        });

        // Lightbox saat foto diklik (bukan saat drag)
        const lightboxEl = document.getElementById('principalPhotoLightboxModal');
        const lightboxImg = document.getElementById('principal-lightbox-image');
        if (lightboxEl && lightboxImg) {
          if (lightboxEl.parentNode !== document.body) {
            document.body.appendChild(lightboxEl);
          }
          lightboxEl.addEventListener('show.bs.modal', () => document.body.classList.add('principal-lightbox-open'));
          lightboxEl.addEventListener('hidden.bs.modal', () => document.body.classList.remove('principal-lightbox-open'));
          strip.querySelectorAll('.principal-photo-item').forEach((item) => {
            item.addEventListener('click', (e) => {
              if (Math.abs(lastX - startX) > 6) {
                e.preventDefault();
                return;
              }
              const img = item.querySelector('img');
              if (!img) return;
              lightboxImg.setAttribute('src', img.currentSrc || img.getAttribute('src') || '');
              lightboxImg.setAttribute('alt', img.getAttribute('alt') || '');
              if (window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(lightboxEl).show();
              }
            });
          });
        }
      });
    });
  </script>

  {{-- Lightbox Modal Foto Profil Prinsipal (di luar card agar tidak ketutup navbar) --}}
  <div class="modal fade" id="principalPhotoLightboxModal" tabindex="-1" aria-label="Pratinjau foto principal" aria-hidden="true" data-bs-backdrop="true">
    <div class="modal-dialog modal-dialog-centered modal-xl detail-lightbox-dialog">
      <div class="modal-content bg-transparent border-0 shadow-none position-relative">
        <button type="button" class="btn-close-lightbox" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}">
          <i data-lucide="x"></i>
        </button>
        <div class="modal-body text-center p-0" data-bs-dismiss="modal">
          <div class="lightbox-img-wrap text-center">
            <img id="principal-lightbox-image" src="" alt="" class="lightbox-img" decoding="async">
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection