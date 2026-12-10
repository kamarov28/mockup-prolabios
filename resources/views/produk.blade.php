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
                $prLogo = !empty($pr->logo) ? $pr->logo : asset('images/placeholder.svg');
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
                           style="max-height: 76px; max-width: 100%; object-fit: contain;"
                           loading="lazy"
                           data-fallback-src="{{ asset('images/placeholder.svg') }}">
                    </div>
                    <h3 class="fs-6 fw-bold mb-1" style="color: var(--nb-ink); font-family: var(--font-display);">
                      {{ $pr->name }}
                    </h3>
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
          $prLogo = !empty($selectedPrincipal->logo) ? $selectedPrincipal->logo : asset('images/placeholder.svg');
          $profilePhotos = $selectedPrincipal->profile_images_list;
        @endphp

        {{-- Profil Lengkap Prinsipal (Logo + 3 Foto Profil di Kiri, Deskripsi Panjang di Kanan) --}}
        <div class="card border-0 p-4 p-md-5 mb-5" style="background: var(--nb-card); border: var(--nb-border) !important; border-radius: 28px 10px 28px 10px;">
          <div class="row g-4 g-lg-5 align-items-start">
            {{-- Kolom Kiri: Logo + Susunan Foto Profil Prinsipal --}}
            <div class="col-12 col-lg-4">
              <div class="p-4 rounded-4 mb-3 d-flex align-items-center justify-content-center"
                   style="background: #FFFFFF; border: 1px solid rgba(30,30,30,0.1); min-height: 120px;">
                <img src="{{ $prLogo }}"
                     alt="{{ $selectedPrincipal->name }}"
                     class="img-fluid"
                     style="max-height: 85px; object-fit: contain;"
                     data-fallback-src="{{ asset('images/placeholder.svg') }}">
              </div>

              @if(count($profilePhotos) > 0)
                <div class="d-flex flex-column gap-3">
                  @foreach($profilePhotos as $idx => $photoUrl)
                    <div class="overflow-hidden rounded-3" style="border: 1px solid rgba(30,30,30,0.1); background: var(--nb-bg-soft);">
                      <img src="{{ $photoUrl }}"
                           alt="Profil {{ $selectedPrincipal->name }} #{{ $idx + 1 }}"
                           class="w-100 d-block"
                           style="height: 175px; object-fit: cover;"
                           loading="lazy"
                           data-fallback-src="{{ asset('images/placeholder.svg') }}">
                    </div>
                  @endforeach
                </div>
              @endif
            </div>

            {{-- Kolom Kanan: Identitas & Deskripsi Panjang Prinsipal --}}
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
        </div>

        {{-- Grid Kategori Utama Prinsipal (Frame 42 Bawah) --}}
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
                      <div class="overflow-hidden rounded-3 mb-3" style="height: 140px; background: var(--nb-bg-soft); border: 1px solid rgba(30,30,30,0.08);">
                        <img src="{{ $cat->image }}" alt="{{ $cat->name }}" class="w-100 h-100" style="object-fit: cover;" loading="lazy" data-fallback-src="{{ asset('images/placeholder.svg') }}">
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
                    <div class="overflow-hidden rounded-3 mb-3" style="height: 140px; background: var(--nb-bg-soft); border: 1px solid rgba(30,30,30,0.08);">
                      <img src="{{ $sub->image }}" alt="{{ $sub->name }}" class="w-100 h-100" style="object-fit: cover;" loading="lazy" data-fallback-src="{{ asset('images/placeholder.svg') }}">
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
  </style>
@endsection