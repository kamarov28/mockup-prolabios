@extends('layouts.app')

@section('body_class', 'page-product-detail')

@php
  $seoTitle = $product
    ? ($product['title'] . (!empty($product['catalog']) ? ' (' . $product['catalog'] . ')' : '') . ' | PROLABIOS')
    : 'Produk Tidak Ditemukan | PROLABIOS';
  $seoDesc = $product
    ? \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($product['description'] ?? ''))), 155)
    : 'Produk laboratorium Prolabios tidak ditemukan.';
  if ($product && $seoDesc === '') {
    $seoDesc = 'Spesifikasi dan penawaran ' . $product['title'] . ' dari PT. Prolabios Mitra Analitika.';
  }
  $seoImage = '';
  if ($product && !empty($product['image'])) {
    $seoImage = str_starts_with($product['image'], 'http')
      ? $product['image']
      : url($product['image']);
  }
  $seoKeywords = $product
    ? implode(', ', array_filter([
        $product['title'] ?? null,
        $product['catalog'] ?? null,
        !empty($product['category']) ? str_replace('-', ' ', $product['category']) : null,
        'prolabios',
        'alat laboratorium',
      ]))
    : 'prolabios, alat laboratorium';
  $seoCanonical = $product ? product_url($product) : url('/produk');
@endphp

@section('title', $seoTitle)
@section('meta_description', $seoDesc)
@section('meta_keywords', $seoKeywords)
@section('canonical', $seoCanonical)

{{-- OG / Twitter (layout yields these) --}}
@section('og_type', 'product')
@section('og_title', $seoTitle)
@section('og_description', $seoDesc)
@section('og_image', $seoImage)

@section('content')
  <div class="editorial-page-header detail-breadcrumb-header">
    <div class="container">
      <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2 flex-nowrap overflow-x-auto mobile-pill-scroll py-1" style="scrollbar-width: none; -webkit-overflow-scrolling: touch;">
        <a href="{{ url('/produk') }}" class="small text-muted text-decoration-none text-nowrap flex-shrink-0">
          <i data-lucide="arrow-left" style="width: 14px; height: 14px; vertical-align: -2px;"></i> {{ __('Katalog Produk') }}
        </a>
        @if(!empty($product['category']))
          <span class="text-muted small flex-shrink-0">/</span>
          <a href="{{ !empty($product->principal) ? route('produk.index', ['principal' => $product->principal->slug, 'category' => $product['category']]) . '#catalog-section' : route('produk.index', ['search' => str_replace('-', ' ', (string) $product['category'])]) . '#catalog-section' }}" class="small text-muted text-capitalize text-decoration-none text-nowrap flex-shrink-0">
            {{ str_replace('-', ' ', $product['category']) }}
          </a>
        @endif
        @if(!empty($product['title']))
          <span class="text-muted small flex-shrink-0">/</span>
          <span class="small text-dark fw-semibold text-truncate flex-shrink-1" style="max-width: 260px;">{{ $product['title'] }}</span>
        @endif
      </nav>
    </div>
  </div>

  <section class="section-main detail-product-page">
    <div class="container">
      @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-20 alert-dismissible fade show rounded-4 mb-4" role="alert">
          <i data-lucide="check-circle-2" class="me-2"></i> {{ session('success') }}
          <a href="{{ route('cart.index') }}" class="fw-bold text-success text-decoration-underline ms-2">Buka Keranjang Pengajuan &rarr;</a>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Tutup') }}"></button>
        </div>
      @endif

      <div class="row g-5">
        <div class="col-12">
          @if($product)
            @php
              $galleryImages = !empty($product['gallery_images']) ? $product['gallery_images'] : [];
              $mainImage = !empty($product['image']) ? $product['image'] : asset('images/placeholder.svg');
              $allImages = array_values(array_unique(array_merge([$mainImage], $galleryImages)));
                        $price = (float) ($product['price'] ?? 0);
              $variants = !empty($product->group_key)
                ? \App\Models\Product::query()
                    ->where('group_key', $product->group_key)
                    ->orderBy('catalog')
                    ->orderBy('id')
                    ->get(['id', 'catalog', 'title', 'slug', 'variant_label', 'group_title', 'price'])
                : collect();
              $hasVariants = $variants->count() > 1;
              $displayTitle = ($hasVariants && !empty($product->group_title)) ? $product->group_title : $product['title'];
            @endphp

            <div class="d-flex align-items-start justify-content-between flex-wrap gap-4 detail-header-divider">
              <div class="flex-grow-1 detail-header-copy">
                <h1 class="profil-section-title detail-product-title">{{ $displayTitle }}</h1>
                <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
                  @if(!empty($product['catalog']))
                    <span class="product-cat-code">CAT. {{ $product['catalog'] }}</span>
                  @endif
                  @if(!empty($product['category']))
                    <span class="text-muted small">&middot;</span>
                    <a href="{{ !empty($product->principal) ? route('produk.index', ['principal' => $product->principal->slug, 'category' => $product['category']]) . '#catalog-section' : route('produk.index', ['search' => str_replace('-', ' ', (string) $product['category'])]) . '#catalog-section' }}" class="text-muted small text-capitalize text-decoration-none" title="Filter kategori {{ $product['category'] }}">
                      {{ str_replace('-', ' ', $product['category']) }}
                    </a>
                  @endif
                  @if(isset($product->sectors) && $product->sectors->isNotEmpty())
                    @foreach($product->sectors as $sec)
                      <span class="text-muted small">&middot;</span>
                      <a href="{{ url('/sektor?s=' . $sec->id) }}" class="text-muted small text-decoration-none" title="Lihat solusi sektor {{ $sec->name }}">
                        {{ $sec->name }}
                      </a>
                    @endforeach
                  @elseif(!empty($product['sector']))
                    <span class="text-muted small">&middot;</span>
                    <a href="{{ url('/sektor?s=' . \Illuminate\Support\Str::slug($product['sector'])) }}" class="text-muted small text-decoration-none" title="Lihat solusi sektor {{ $product['sector'] }}">
                      {{ $product['sector'] }}
                    </a>
                  @endif
                  @if(!empty($product->principal))
                    <span class="text-muted small">&middot;</span>
                    <a href="{{ url('/produk?principal=' . urlencode($product->principal->name)) }}#catalog-section" class="text-dark small fw-semibold text-decoration-none" title="Lihat produk {{ $product->principal->name }}">
                      {{ $product->principal->name }}
                    </a>
                  @endif
                </div>
              </div>

              @if(!empty($product->principal))
                @php
                  $principalSlug = \Illuminate\Support\Str::slug($product->principal->name);
                  $principalCatalogUrl = url('/produk?principal=' . urlencode($product->principal->name)) . '#catalog-section';
                @endphp
                <a href="{{ $principalCatalogUrl }}" class="detail-principal-card text-decoration-none" title="Lihat semua produk dari {{ $product->principal->name }}">
                  @if(!empty($product->principal->logo))
                    <div class="detail-principal-logo-box">
                      <img src="{{ str_starts_with($product->principal->logo, 'http') || str_starts_with($product->principal->logo, '/') ? $product->principal->logo : asset('storage/' . $product->principal->logo) }}"
                           alt="Logo {{ $product->principal->name }}"
                           data-hide-parent-on-error="1">
                    </div>
                  @endif
                  <div>
                    <span class="d-block text-uppercase detail-principal-label">{{ __('Prinsipal Resmi') }}</span>
                    <strong class="d-block detail-principal-name text-dark">{{ $product->principal->name }}</strong>
                    @if(!empty($product->principal->address))
                      <span class="text-muted small detail-principal-address"><i data-lucide="map-pin" class="me-1"></i>{{ $product->principal->address }}</span>
                    @endif
                  </div>
                  <div class="ms-auto d-flex align-items-center text-muted small pe-1">
                    <span class="d-none d-sm-inline me-1" style="font-size: 0.76rem;">{{ __('Lihat Produk') }}</span>
                    <i data-lucide="arrow-right" style="width: 15px; height: 15px;"></i>
                  </div>
                </a>
              @endif
            </div>

            <div class="row g-5">
              <div class="col-md-5">
                @php
                  $isVideoMedia = function ($path) {
                    $ext = strtolower(pathinfo(parse_url((string) $path, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
                    return in_array($ext, ['mp4', 'webm', 'mov', 'm4v', 'ogv', 'ogg', 'avi', 'mkv', '3gp', 'wmv', 'flv'], true);
                  };
                  $getEmbedUrl = function ($url) {
                    $url = trim((string) $url);
                    if ($url === '') return null;
                    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/i', $url, $m)) {
                      return 'https://www.youtube.com/embed/' . $m[1];
                    }
                    if (preg_match('/drive\.google\.com\/file\/d\/([A-Za-z0-9_-]+)/i', $url, $m)) {
                      return 'https://drive.google.com/file/d/' . $m[1] . '/preview';
                    }
                    if (preg_match('/drive\.google\.com\/(?:open|uc)\?.*?\bid=([A-Za-z0-9_-]+)/i', $url, $m)) {
                      return 'https://drive.google.com/file/d/' . $m[1] . '/preview';
                    }
                    if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/i', $url, $m)) {
                      return 'https://player.vimeo.com/video/' . $m[1];
                    }
                    if (preg_match('/tiktok\.com\/@[^\/]+\/video\/(\d+)/i', $url, $m)) {
                      return 'https://www.tiktok.com/embed/v2/' . $m[1];
                    }
                    if (preg_match('/instagram\.com\/(p|reel|tv)\/([A-Za-z0-9_-]+)/i', $url, $m)) {
                      return 'https://www.instagram.com/' . $m[1] . '/' . $m[2] . '/embed';
                    }
                    if (preg_match('/(?:facebook\.com|fb\.watch)/i', $url)) {
                      return 'https://www.facebook.com/plugins/video.php?href=' . urlencode($url) . '&show_text=0';
                    }
                    return null;
                  };
                  $mainIsVideo = $isVideoMedia($mainImage);
                  $mainEmbedUrl = !$mainIsVideo ? $getEmbedUrl($mainImage) : null;
                  $mainHasMedia = $mainIsVideo || !empty($mainEmbedUrl);
                @endphp
                @php
                    $mainIsExternalWm = ! $mainHasMedia && $mainImage && (str_starts_with($mainImage, 'http://') || str_starts_with($mainImage, 'https://')) && ! str_contains($mainImage, '/storage/');
                  @endphp
                  <div id="main-product-media-wrap" class="detail-product-img-wrap position-relative {{ $mainHasMedia ? 'is-video-active' : '' }} {{ $mainIsExternalWm ? 'is-external-wm' : '' }}" data-bs-toggle="modal" data-bs-target="#imageLightboxModal" title="{{ __('Klik untuk memperbesar gambar') }}">
                  <img id="main-product-image"
                       src="{{ $mainHasMedia ? asset('images/placeholder.svg') : $mainImage }}"
                       alt="{{ $product['title'] }} &mdash; Instrumen & Reagen Laboratorium"
                       class="detail-product-img {{ $mainHasMedia ? 'd-none' : '' }}"
                       width="500" height="350" fetchpriority="high" decoding="async"
                       data-fallback-src="{{ asset('images/placeholder.svg') }}">
                  <div id="main-embed-container" class="position-relative {{ $mainEmbedUrl ? '' : 'd-none' }}" style="width: 100%; aspect-ratio: 16/9; background: #000; border-radius: 8px; overflow: hidden;">
                    <iframe id="main-product-embed" src="{{ $mainEmbedUrl ?: '' }}" class="w-100 h-100 border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                  </div>
                  <div id="main-video-container" class="position-relative {{ $mainIsVideo ? '' : 'd-none' }}" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; line-height: 0;">
                    <video id="main-product-video"
                           class="detail-product-img"
                           @if($mainIsVideo) src="{{ $mainImage }}" @endif
                           autoplay muted loop playsinline preload="metadata"
                           style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; background: #000; border-radius: 8px; cursor: pointer;"></video>
                    <button type="button"
                            id="btn-video-mute-toggle"
                          aria-label="{{ __('Aktifkan suara') }}"
                          title="{{ __('Aktifkan / bisukan suara') }}"
                          data-muted="1"
                          style="position: absolute; right: 12px; bottom: 12px; z-index: 5; width: 34px; height: 34px; border-radius: 999px; border: none; background: rgba(15, 20, 25, 0.75); backdrop-filter: blur(4px); color: #ffffff; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.15s ease;">
                    <svg id="icon-vol-muted" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                      <line x1="23" y1="9" x2="17" y2="15"></line>
                      <line x1="17" y1="9" x2="23" y2="15"></line>
                    </svg>
                    <svg id="icon-vol-unmuted" class="d-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                      <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                      <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
                    </svg>
                    </button>
                  </div>
                </div>
                @if(count($allImages) > 1)
                  <div class="d-flex gap-2 mt-3 flex-wrap product-gallery-thumbs">
                    @foreach($allImages as $imgPath)
                      @php
                        $thumbIsVideo = $isVideoMedia($imgPath);
                        $thumbEmbedUrl = !$thumbIsVideo ? $getEmbedUrl($imgPath) : null;
                        $thumbType = $thumbEmbedUrl ? 'embed' : ($thumbIsVideo ? 'video' : 'image');
                      @endphp
                      <div class="gallery-thumb position-relative {{ $loop->first ? 'active' : '' }}"
                           data-img="{{ $imgPath }}"
                           data-embed-url="{{ $thumbEmbedUrl ?: '' }}"
                           data-media-type="{{ $thumbType }}"
                           role="button" tabindex="0"
                           aria-label="{{ $thumbType !== 'image' ? 'Video produk' : 'Foto produk' }} {{ $loop->iteration }}">
                        @if($thumbEmbedUrl)
                          <div style="width: 100%; height: 100%; background: #111827; display: flex; align-items: center; justify-content: center; color: #fff;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                          </div>
                        @elseif($thumbIsVideo)
                          <video src="{{ $imgPath }}" muted playsinline preload="metadata" style="width: 100%; height: 100%; object-fit: cover; display: block; background: #000;"></video>
                          <span aria-hidden="true" style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(15, 20, 25, 0.28); color: #fff; pointer-events: none;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                          </span>
                        @else
                          <img src="{{ $imgPath }}" alt="Foto produk {{ $loop->iteration }}" width="60" height="60" loading="lazy" decoding="async" data-fallback-src="{{ asset('images/placeholder.svg') }}">
                        @endif
                      </div>
                    @endforeach
                  </div>
                @endif
                @if($hasVariants)
                  <div class="mt-4 card border-0 shadow-none" style="border: 1px solid #E2E8F0 !important; border-radius: 16px; overflow: hidden; background: var(--nb-card);">
                    <div class="px-3 py-2 d-flex align-items-center justify-content-between" style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                      <span class="fw-bold small text-uppercase d-inline-flex align-items-center gap-2" style="color: var(--nb-ink); font-size: 0.74rem; letter-spacing: 0.04em;">
                        <i data-lucide="layers" style="width: 14px; height: 14px; color: var(--nb-primary);"></i>
                        {{ __('Pilih Varian') }} ({{ $variants->count() }})
                      </span>
                      <span class="small text-muted" id="variant-selected-count" style="font-size: 0.74rem;">1 dipilih</span>
                    </div>
                    <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
                      <table class="table table-hover align-middle mb-0" id="variant-select-table" style="font-size: 0.84rem;">
                        <thead style="position: sticky; top: 0; background: #FFFFFF; z-index: 1; box-shadow: 0 1px 0 #E2E8F0;">
                          <tr>
                            <th scope="col" class="ps-3 py-2 text-muted fw-semibold" style="font-size: 0.74rem; width: 34%;">{{ __('No. Katalog') }}</th>
                            <th scope="col" class="py-2 text-muted fw-semibold" style="font-size: 0.74rem;">{{ __('Varian') }}</th>
                            <th scope="col" class="pe-3 py-2 text-center" style="width: 48px;">
                              <input type="checkbox" class="form-check-input m-0" id="variant-check-all" title="{{ __('Pilih semua varian') }}" aria-label="{{ __('Pilih semua varian') }}">
                            </th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($variants as $var)
                            @php
                              $isCurrent = ((int) $var->id === (int) $product->id);
                              $varLabel = !empty($var->variant_label) ? $var->variant_label : $var->title;
                            @endphp
                            <tr class="variant-row {{ $isCurrent ? 'table-active' : '' }}" style="cursor: pointer;">
                              <td class="ps-3 py-2 text-nowrap">
                                @if(!empty($var->catalog))
                                  <span class="product-cat-code" style="font-size: 0.74rem;">{{ $var->catalog }}</span>
                                @else
                                  <span class="text-muted small">&mdash;</span>
                                @endif
                              </td>
                              <td class="py-2" style="color: var(--nb-ink); font-weight: 500;">
                                {{ $varLabel }}
                              </td>
                              <td class="pe-3 py-2 text-center">
                                <input type="checkbox"
                                       class="form-check-input m-0 variant-checkbox"
                                       value="{{ $var->id }}"
                                       data-title="{{ $var->title }}"
                                       {{ $isCurrent ? 'checked' : '' }}
                                       aria-label="Pilih varian {{ $varLabel }}">
                              </td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                @endif
              </div>

              <div class="col-md-7">
                <div class="card detail-spec-card p-4 p-lg-5">

                  {{-- 1. Deskripsi & Spesifikasi Produk (At the top per user requirement) --}}
                  <div>
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                      <h2 class="detail-spec-title mb-0 d-flex align-items-center gap-2">
                        <i data-lucide="file-text" style="width: 18px; height: 18px; color: var(--nb-primary);"></i>
                        <span>{{ __('Deskripsi & Spesifikasi Produk') }}</span>
                      </h2>
                      <div class="d-flex align-items-center gap-3 flex-wrap">
                        @if(!empty($product['datasheet_url']))
                          <a href="{{ $product['datasheet_url'] }}" target="_blank" rel="noopener noreferrer" class="d-inline-flex align-items-center gap-1 text-decoration-none fw-semibold small" style="color: var(--nb-primary); font-size: 0.82rem;">
                            <i data-lucide="download" style="width: 14px; height: 14px;"></i> {{ __('Unduh Spesifikasi (PDF)') }} <i data-lucide="external-link" style="width: 11px; height: 11px;" class="ms-1"></i>
                          </a>
                        @endif
                        @if(!empty($product['msds_url']))
                          <a href="{{ $product['msds_url'] }}" target="_blank" rel="noopener noreferrer" class="d-inline-flex align-items-center gap-1 text-decoration-none fw-semibold small" style="color: #B45309; font-size: 0.82rem;">
                            <i data-lucide="shield-alert" style="width: 14px; height: 14px;"></i> {{ __('Unduh MSDS (PDF)') }} <i data-lucide="external-link" style="width: 11px; height: 11px;" class="ms-1"></i>
                          </a>
                        @endif
                      </div>
                    </div>

                    <div class="profil-body-text mb-3 text-muted detail-product-desc" style="line-height: 1.7; font-size: 0.92rem;">
                      {!! \App\Helpers\HtmlSanitizer::cleanWithProductWatermark($product['description'] ?? 'Tidak ada deskripsi spesifik yang tersedia untuk produk ini.') !!}
                    </div>

                    @php
                      $catDisplay = $product->categoryRelation?->name
                        ?? (!empty($product['category']) ? ucwords(str_replace('-', ' ', (string) $product['category'])) : '—');
                      $subCatDisplay = $product->subCategoryRelation?->name
                        ?? (!empty($product['sub_category']) ? ucwords(str_replace('-', ' ', (string) $product['sub_category'])) : '—');
                      $sectorDisplay = (isset($product->sectors) && $product->sectors->isNotEmpty())
                        ? $product->sectors->pluck('name')->implode(', ')
                        : (!empty($product['sector']) ? ucwords(str_replace('-', ' ', (string) $product['sector'])) : '—');
                      $packagingDisplay = !empty($product['packaging']) ? $product['packaging'] : ($product->packaging ?? '—');
                      $functionDisplay = !empty($product['function']) ? $product['function'] : ($product->function ?? '—');
                      $refMethodDisplay = !empty($product['reference_method']) ? $product['reference_method'] : ($product->reference_method ?? '—');
                    @endphp

                    {{-- Spesifikasi Teknis Produk (2 Kolom, 6 Baris) --}}
                    <div class="table-responsive my-3">
                      <table class="table table-bordered mb-0 detail-spec-table" style="border-color: #E2E8F0; font-size: 0.88rem;">
                        <tbody>
                          <tr>
                            <th scope="row" style="width: 32%; background: #F8FAFC; color: #475569; font-weight: 600; padding: 9px 14px; vertical-align: middle;">{{ __('Kemasan') }}</th>
                            <td style="color: var(--nb-ink); padding: 9px 14px; vertical-align: middle;">{{ $packagingDisplay }}</td>
                          </tr>
                          <tr>
                            <th scope="row" style="width: 32%; background: #F8FAFC; color: #475569; font-weight: 600; padding: 9px 14px; vertical-align: middle;">{{ __('Kategori') }}</th>
                            <td style="color: var(--nb-ink); padding: 9px 14px; vertical-align: middle;">
                              @if(!empty($product['category']))
                                <a href="{{ !empty($product->principal) ? route('produk.index', ['principal' => $product->principal->slug, 'category' => $product['category']]) . '#catalog-section' : route('produk.index', ['search' => str_replace('-', ' ', (string) $product['category'])]) . '#catalog-section' }}" class="text-decoration-underline text-dark" title="Filter kategori {{ $catDisplay }}">{{ $catDisplay }}</a>
                              @else
                                {{ $catDisplay }}
                              @endif
                            </td>
                          </tr>
                          <tr>
                            <th scope="row" style="width: 32%; background: #F8FAFC; color: #475569; font-weight: 600; padding: 9px 14px; vertical-align: middle;">{{ __('Sub-kategori') }}</th>
                            <td style="color: var(--nb-ink); padding: 9px 14px; vertical-align: middle;">{{ $subCatDisplay }}</td>
                          </tr>
                          <tr>
                            <th scope="row" style="width: 32%; background: #F8FAFC; color: #475569; font-weight: 600; padding: 9px 14px; vertical-align: middle;">{{ __('Sektor') }}</th>
                            <td style="color: var(--nb-ink); padding: 9px 14px; vertical-align: middle;">
                              @if(isset($product->sectors) && $product->sectors->isNotEmpty())
                                @foreach($product->sectors as $sec)
                                  <a href="{{ url('/sektor?s=' . $sec->id) }}" class="text-decoration-underline text-dark me-2" title="Jelajahi solusi sektor {{ $sec->name }}">{{ $sec->name }}</a>@if(!$loop->last), @endif
                                @endforeach
                              @elseif(!empty($product['sector']))
                                <a href="{{ url('/sektor?s=' . \Illuminate\Support\Str::slug($product['sector'])) }}" class="text-decoration-underline text-dark" title="Jelajahi solusi sektor {{ $product['sector'] }}">{{ ucwords(str_replace('-', ' ', (string) $product['sector'])) }}</a>
                              @else
                                &mdash;
                              @endif
                            </td>
                          </tr>
                          <tr>
                            <th scope="row" style="width: 32%; background: #F8FAFC; color: #475569; font-weight: 600; padding: 9px 14px; vertical-align: middle;">{{ __('Fungsi') }}</th>
                            <td style="color: var(--nb-ink); padding: 9px 14px; vertical-align: middle;">{{ $functionDisplay }}</td>
                          </tr>
                          <tr>
                            <th scope="row" style="width: 32%; background: #F8FAFC; color: #475569; font-weight: 600; padding: 9px 14px; vertical-align: middle;">{{ __('Metode Referensi') }}</th>
                            <td style="color: var(--nb-ink); padding: 9px 14px; vertical-align: middle;">{{ $refMethodDisplay }}</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>

                    @if(empty($product['datasheet_url']) || empty($product['msds_url']))
                      <div class="mb-1">
                        <a href="{{ url('/kontak') }}?subjek=consultation&pesan={{ urlencode('Permintaan lembar data teknis / MSDS / CoA resmi untuk produk: ' . $product['title'] . (!empty($product['catalog']) ? ' (CAT. ' . $product['catalog'] . ')' : '')) }}" class="d-inline-flex align-items-center gap-2 text-decoration-none text-muted small" style="font-size: 0.8rem;">
                          <i data-lucide="mail" style="width: 13px; height: 13px;"></i> Request Lembar Data Resmi / MSDS / COA ke Sales &rarr;
                        </a>
                      </div>
                    @endif
                  </div>

                  {{-- Subtle Divider --}}
                  <div class="my-4 border-top" style="border-color: rgba(0,0,0,0.08) !important;"></div>

                  {{-- 2. Estimasi Harga Unit & Status Stok --}}
                  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <div>
                      <span class="text-muted small d-block mb-1" style="font-size: 0.8rem;">Estimasi Harga Unit / Penawaran Resmi:</span>
                      <strong class="fs-4 d-block detail-price" style="font-family: var(--font-display); color: var(--nb-primary); font-weight: 700;">
                        {{ $price > 0 ? 'Rp ' . number_format($price, 0, ',', '.') : 'Hubungi Tim Penawaran' }}
                      </strong>
                    </div>
                    <div>
                    </div>
                  </div>

                  {{-- 3. Form Stepper & Tambah ke Keranjang RFQ --}}
                  <form action="{{ route('cart.add') }}" method="POST" id="beli-produk-form" class="mb-3">
                    @csrf
                    <input type="hidden" name="id" value="{{ $product['id'] ?? $product->id ?? '' }}">
                    <input type="hidden" name="title" value="{{ $product['title'] ?? $product->title ?? '' }}">

                    <div>
                      <label for="qty-input" class="d-block text-uppercase fw-bold mb-2 detail-qty-label" style="font-size: 0.72rem; color: var(--nb-muted);">{{ __('Jumlah Unit') }}</label>
                      <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3">
                        <div class="nb-stepper-wrap flex-shrink-0">
                          <button type="button" class="nb-stepper-btn" data-step="-1" data-step-action="stepQty" aria-label="{{ __('Kurangi jumlah unit') }}">
                            <i data-lucide="minus"></i>
                          </button>
                          <input type="number" id="qty-input" name="quantity" min="1" max="9999" value="1" class="nb-stepper-input hide-spinner">
                          <button type="button" class="nb-stepper-btn" data-step="1" data-step-action="stepQty" aria-label="{{ __('Tambah jumlah unit') }}">
                            <i data-lucide="plus"></i>
                          </button>
                        </div>

                        <div class="nb-rfq-actions d-inline-flex flex-wrap align-items-center gap-2 flex-grow-1">
                          <button type="submit" class="nb-btn nb-btn-primary justify-content-center flex-grow-1 px-4 detail-add-btn" style="height: 48px; font-weight: 600;" aria-label="Tambah {{ $product['title'] }} ke keranjang penawaran" title="{{ __('Tambah ke Keranjang Penawaran') }}">
                            <i data-lucide="shopping-cart"></i>
                            <span>{{ __('Tambah ke Keranjang') }}</span>
                          </button>

                          <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone_marketing'] ?? '02138741447') }}" class="nb-btn nb-btn-ghost justify-content-center px-3 px-sm-4 detail-wa-btn" style="height: 48px; font-weight: 600;" title="{{ __('Hubungi Telepon Kantor') }}">
                            <i data-lucide="phone"></i>
                            <span>{{ __('Hubungi Kantor') }}</span>
                          </a>
                        </div>
                      </div>
                    </div>
                  </form>

                  {{-- 4. Subtle SLA Trust Micro-copy --}}
                  <div class="d-flex align-items-center gap-2 text-muted small pt-1" style="font-size: 0.8rem;">
                    <i data-lucide="shield-check" class="text-success flex-shrink-0" style="width: 15px; height: 15px;"></i>
                    <span>Surat Penawaran Harga (SPH) resmi &amp; konfirmasi lot diterbitkan sales dalam 1&ndash;2 jam kerja.</span>
                  </div>

                  {{-- 5. Navigation Links --}}
                  <div class="pt-3 mt-4 border-top d-flex align-items-center justify-content-between flex-wrap gap-2" style="border-color: rgba(0,0,0,0.06) !important;">
                    <a href="{{ url('/produk') }}" class="text-muted text-decoration-none small d-inline-flex align-items-center gap-1">
                      <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i> {{ __('Kembali ke Katalog Produk') }}
                    </a>
                    <a href="{{ route('cart.index') }}" class="text-decoration-none fw-medium small d-inline-flex align-items-center gap-1" style="color: var(--nb-primary);">
                      <i data-lucide="receipt" style="width: 14px; height: 14px;"></i> Buka Keranjang Penawaran &rarr;
                    </a>
                  </div>

                </div>
              </div>
            </div>

            {{-- Produk Terkait dalam Kategori / Prinsipal yang Sama --}}
            @php
              $relatedQuery = \App\Models\Product::query()
                ->with(['principal', 'categoryRelation', 'subCategoryRelation', 'sectors'])
                ->where('id', '!=', $product['id'] ?? $product->id ?? 0);

              if (!empty($product->principal_id)) {
                $relatedQuery->where('principal_id', $product->principal_id);
              } elseif (!empty($product['category'])) {
                $relatedQuery->where('category', $product['category']);
              }

              if (!empty($product->group_key)) {
                $relatedQuery->where(function ($q) use ($product) {
                  $q->whereNull('group_key')
                    ->orWhere('group_key', '')
                    ->orWhere('group_key', '!=', $product->group_key);
                });
              }

              $groupSub = (clone $relatedQuery)
                ->reorder()
                ->select([])
                ->whereNotNull('group_key')
                ->where('group_key', '!=', '')
                ->selectRaw('MIN(id)')
                ->groupBy('group_key');

              $relatedQuery->where(function ($q) use ($groupSub) {
                $q->whereNull('group_key')
                  ->orWhere('group_key', '')
                  ->orWhereIn('id', $groupSub);
              });

              $relatedItems = $relatedQuery->orderBy('title')->limit(3)->get();
            @endphp

            @if($relatedItems->isNotEmpty())
              <div class="mt-5 pt-4 border-top" id="detail-related-products" style="border-color: rgba(0,0,0,0.08) !important;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                  <div>
                    <h2 class="profil-section-title mb-1" style="font-size: 1.4rem !important;">
                      {{ !empty($product->principal) ? __('Produk Terkait dari Principal Ini') : __('Produk Terkait dalam Kategori Ini') }}
                    </h2>
                    <span class="text-muted small d-block">
                      {{ __('Instrumen dan reagen sejenis yang sering dipesan bersamaan.') }}
                    </span>
                  </div>
                  <a href="{{ !empty($product->principal) && !empty($product['category']) ? route('produk.index', ['principal' => $product->principal->slug, 'category' => $product['category']]) . '#catalog-section' : url('/produk') }}" class="nb-btn nb-btn-ghost" style="font-size: 0.82rem; padding: 6px 14px;">
                    {{ __('Lihat Semua') }} <i data-lucide="arrow-right" class="ms-1"></i>
                  </a>
                </div>

                <div class="row row-cols-1 row-cols-md-3 g-4">
                  @foreach($relatedItems as $relProd)
                    <x-product-card :product="$relProd" />
                  @endforeach
                </div>
              </div>
            @endif

            {{-- Lightbox Modal --}}
            <div class="modal fade" id="imageLightboxModal" tabindex="-1" aria-labelledby="imageLightboxModalLabel" aria-hidden="true" data-bs-backdrop="true">
              <div class="modal-dialog modal-dialog-centered modal-xl detail-lightbox-dialog">
                <div class="modal-content bg-transparent border-0 shadow-none position-relative">
                  <button type="button" class="btn-close-lightbox" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}">
                    <i data-lucide="x"></i>
                  </button>
                  <div class="modal-body text-center p-0" data-bs-dismiss="modal">
                    <div class="lightbox-img-wrap text-center {{ $mainIsExternalWm ? 'is-external-wm' : '' }}">
                      <img id="lightbox-product-image" src="{{ $mainImage }}" alt="{{ $product['title'] }}" class="lightbox-img" width="800" height="800" loading="lazy" decoding="async">
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- JSON-LD --}}
            <script type="application/ld+json" @nonce>
            {!! json_encode([
              '@'.'context' => 'https://schema.org/',
              '@type' => 'Product',
              'name' => $product['title'],
              'image' => [
                !empty($product['image'])
                  ? (str_starts_with($product['image'], 'http') ? $product['image'] : url($product['image']))
                  : asset('images/placeholder.svg'),
              ],
              'description' => \Illuminate\Support\Str::limit(strip_tags($product['description'] ?? 'Instrumen dan reagen laboratorium analitika berkualitas tinggi dari PT. Prolabios Mitra Analitika.'), 200),
              'sku' => !empty($product['catalog']) ? $product['catalog'] : ('PLB-' . $product['id']),
              'mpn' => !empty($product['catalog']) ? $product['catalog'] : ('PLB-' . $product['id']),
              'brand' => [
                '@type' => 'Brand',
                'name' => !empty($product['sector']) ? ucwords(str_replace('-', ' ', $product['sector'])) : 'Prolabios',
              ],
              'category' => !empty($product['category']) ? ucwords(str_replace('-', ' ', $product['category'])) : 'Laboratorium',
              'offers' => [
                '@type' => 'Offer',
                'url' => product_url($product),
                'priceCurrency' => 'IDR',
                'price' => (!empty($product['price']) && $product['price'] > 0) ? (float) $product['price'] : 0,
                'priceValidUntil' => date('Y-12-31', strtotime('+1 year')),
                'itemCondition' => 'https://schema.org/NewCondition',
                'availability' => 'https://schema.org/InStock',
                'seller' => [
                  '@type' => 'Organization',
                  'name' => 'PT. Prolabios Mitra Analitika',
                ],
              ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
            </script>
            <script type="application/ld+json" @nonce>
            {!! json_encode([
              '@'.'context' => 'https://schema.org',
              '@type' => 'BreadcrumbList',
              'itemListElement' => [
                [
                  '@type' => 'ListItem',
                  'position' => 1,
                  'name' => 'Beranda',
                  'item' => url('/'),
                ],
                [
                  '@type' => 'ListItem',
                  'position' => 2,
                  'name' => 'Katalog Produk',
                  'item' => url('/produk'),
                ],
                [
                  '@type' => 'ListItem',
                  'position' => 3,
                  'name' => $product['title'],
                  'item' => product_url($product),
                ],
              ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
            </script>

            {{-- Mobile Sticky Action Bar --}}
            <div class="detail-mobile-sticky-bar d-md-none">
              <div class="container d-flex align-items-center justify-content-between gap-3">
                <div class="text-truncate">
                  <div class="fw-bold small text-truncate" style="color: var(--nb-ink); font-size: 0.85rem;">{{ $product['title'] }}</div>
                  <div class="text-muted" style="font-size: 0.75rem;">
                    <span class="text-success fw-medium">Ready Stock</span>
                  </div>
                </div>
                <button type="button" id="btn-sticky-add-cart" class="nb-btn nb-btn-primary flex-shrink-0" style="height: 38px; padding: 0.35rem 0.85rem; font-size: 0.82rem;">
                  <i data-lucide="shopping-cart"></i> {{ __('Tambah') }}
                </button>
              </div>
            </div>
          @else
            <div class="empty-state-card d-flex flex-column align-items-center justify-content-center text-center">
              <div class="mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; border-radius: 50%; background: var(--nb-bg-soft, #F8FAFC); border: 1px solid #E2E8F0;">
                <i data-lucide="package" style="width: 28px; height: 28px; color: var(--nb-muted, #94A3B8); stroke-width: 1.5;"></i>
              </div>
              <h2 class="profil-section-title detail-empty-title mb-2">{{ __('Produk Tidak Ditemukan') }}</h2>
              <p class="profil-body-text mb-4" style="max-width: 440px; margin-left: auto; margin-right: auto;">{{ __('Maaf, produk yang Anda cari tidak tersedia atau telah diperbarui.') }}</p>
              <a href="{{ url('/produk') }}" class="profil-cta-btn d-inline-flex align-items-center gap-2">
                <span>{{ __('Kembali ke Daftar Produk') }}</span> <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
              </a>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>

<script @nonce>
    document.getElementById('btn-sticky-add-cart')?.addEventListener('click', function() {
      document.getElementById('beli-produk-form')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    (function () {
      const table = document.getElementById('variant-select-table');
      const form = document.getElementById('beli-produk-form');
      if (!table || !form) return;

      const checkAll = document.getElementById('variant-check-all');
      const countLabel = document.getElementById('variant-selected-count');
      const checkboxes = Array.from(table.querySelectorAll('.variant-checkbox'));
      const submitBtn = form.querySelector('button[type="submit"]');

      const updateCount = () => {
        const checked = checkboxes.filter((cb) => cb.checked);
        if (countLabel) countLabel.textContent = checked.length + ' dipilih';
        if (checkAll) {
          checkAll.checked = checked.length > 0 && checked.length === checkboxes.length;
          checkAll.indeterminate = checked.length > 0 && checked.length < checkboxes.length;
        }
        checkboxes.forEach((cb) => {
          cb.closest('tr')?.classList.toggle('table-active', cb.checked);
        });
      };

      table.querySelectorAll('.variant-row').forEach((row) => {
        row.addEventListener('click', (e) => {
          if (e.target.closest('input[type="checkbox"]')) return;
          const cb = row.querySelector('.variant-checkbox');
          if (!cb) return;
          cb.checked = !cb.checked;
          updateCount();
        });
      });

      checkboxes.forEach((cb) => cb.addEventListener('change', updateCount));

      checkAll?.addEventListener('change', () => {
        checkboxes.forEach((cb) => { cb.checked = checkAll.checked; });
        updateCount();
      });

      updateCount();

      form.addEventListener('submit', async (e) => {
        const selected = checkboxes.filter((cb) => cb.checked);
        if (selected.length === 0) {
          e.preventDefault();
          alert('Pilih minimal 1 varian terlebih dahulu.');
          return;
        }

        const qtyInput = document.getElementById('qty-input');
        const qty = Math.max(1, parseInt(qtyInput?.value || '1', 10) || 1);
        const token = form.querySelector('input[name="_token"]')?.value || '';

        if (selected.length === 1) {
          form.querySelector('input[name="id"]').value = selected[0].value;
          form.querySelector('input[name="title"]').value = selected[0].dataset.title || '';
          return;
        }

        e.preventDefault();
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.dataset.origHtml = submitBtn.innerHTML;
          submitBtn.innerHTML = '<span>Menambahkan ' + selected.length + ' varian...</span>';
        }

        try {
          for (const cb of selected) {
            const fd = new FormData();
            fd.append('_token', token);
            fd.append('id', cb.value);
            fd.append('title', cb.dataset.title || '');
            fd.append('quantity', String(qty));
            await fetch(form.action, {
              method: 'POST',
              body: fd,
              credentials: 'same-origin',
            });
          }
          window.location.href = '{{ route("cart.index") }}';
        } catch (err) {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = submitBtn.dataset.origHtml || 'Tambah ke Keranjang';
          }
          alert('Gagal menambahkan varian ke keranjang. Silakan coba lagi.');
        }
      });
    })();
  </script>
<style>
  #btn-video-mute-toggle {
    background: rgba(15, 20, 25, 0.78) !important;
    color: #ffffff !important;
    border: none !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25) !important;
    transform: none !important;
    transition: background-color 0.15s ease !important;
  }
  #btn-video-mute-toggle:hover,
  #btn-video-mute-toggle:focus {
    background: rgba(39, 44, 48, 0.92) !important;
    color: #ffffff !important;
    transform: none !important;
    outline: none !important;
  }
  .detail-product-img-wrap.is-video-active::after,
  .detail-product-img-wrap.is-video-active:hover::after {
    display: none !important;
    content: none !important;
    opacity: 0 !important;
  }
  .detail-product-img-wrap.is-video-active:hover .detail-product-img {
    transform: none !important;
  }
  #main-product-media-wrap.is-external-wm:not(.is-video-active) {
    position: relative;
    overflow: hidden;
  }
  #main-product-media-wrap.is-external-wm:not(.is-video-active) #main-product-image {
    position: relative;
    z-index: 1;
  }
  .lightbox-img-wrap.is-external-wm {
    position: relative;
    overflow: hidden;
  }
  .lightbox-img-wrap.is-external-wm .lightbox-img {
    position: relative;
    z-index: 1;
  }
  .lightbox-img-wrap.is-external-wm::after,
  #main-product-media-wrap.is-external-wm:not(.is-video-active)::after {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    width: 90%;
    height: 90%;
    background-color: transparent !important;
    background-image: url("/images/logo-prolabios.png");
    background-repeat: no-repeat;
    background-position: center;
    background-size: contain;
    border: none !important;
    box-shadow: none !important;
    opacity: 0.20;
    transform: translate(-50%, -50%) rotate(-25deg);
    pointer-events: none;
    z-index: 10;
  }
  #main-product-media-wrap {
    overflow: hidden;
  }
  #main-product-media-wrap:not(.is-video-active) #main-product-image {
    transition: transform 0.2s ease-out;
    will-change: transform, transform-origin;
  }
  #main-product-media-wrap.is-zooming:not(.is-video-active) {
    cursor: zoom-in;
  }
  #main-product-media-wrap.is-zooming:not(.is-video-active) #main-product-image {
    transform: scale(2);
  }
</style>
<script @nonce>
  document.addEventListener('DOMContentLoaded', () => {
    const mediaWrap = document.getElementById('main-product-media-wrap');
    const mainImg = document.getElementById('main-product-image');
    const videoContainer = document.getElementById('main-video-container');
    const mainVideo = document.getElementById('main-product-video');
    const muteBtn = document.getElementById('btn-video-mute-toggle');
    const iconMuted = document.getElementById('icon-vol-muted');
    const iconUnmuted = document.getElementById('icon-vol-unmuted');
    const lightboxImg = document.getElementById('lightbox-product-image');

    if (!mediaWrap || !mainImg || !mainVideo || !muteBtn) return;

    const syncMuteUi = () => {
      const isMuted = mainVideo.muted;
      muteBtn.setAttribute('data-muted', isMuted ? '1' : '0');
      muteBtn.setAttribute('aria-label', isMuted ? 'Aktifkan suara' : 'Bisukan suara');
      if (iconMuted) iconMuted.classList.toggle('d-none', !isMuted);
      if (iconUnmuted) iconUnmuted.classList.toggle('d-none', isMuted);
    };

    const setActiveMedia = (src, type) => {
      if (type === 'video') {
        mainImg.classList.add('d-none');
        mediaWrap.classList.add('is-video-active');
        if (videoContainer) videoContainer.classList.remove('d-none');
        mediaWrap.removeAttribute('data-bs-toggle');
        mediaWrap.removeAttribute('data-bs-target');
        if (mainVideo.getAttribute('src') !== src) {
          mainVideo.setAttribute('src', src);
        }
        mainVideo.muted = true;
        mainVideo.play().catch(() => {});
        syncMuteUi();
      } else {
        mainVideo.pause();
        mediaWrap.classList.remove('is-video-active');
        if (videoContainer) videoContainer.classList.add('d-none');
        mainImg.classList.remove('d-none');
        mainImg.setAttribute('src', src);
        if (lightboxImg) lightboxImg.setAttribute('src', src);
        mediaWrap.setAttribute('data-bs-toggle', 'modal');
        mediaWrap.setAttribute('data-bs-target', '#imageLightboxModal');
      }
    };

    // Initial state if main media is video
    if (videoContainer && !videoContainer.classList.contains('d-none')) {
      mediaWrap.removeAttribute('data-bs-toggle');
      mediaWrap.removeAttribute('data-bs-target');
      syncMuteUi();
    }

    // Tokopedia-style hover zoom (desktop pointer only, disabled for video/embed)
    const canHoverZoom = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const lightboxModal = document.getElementById('imageLightboxModal');
    if (lightboxModal) {
      lightboxModal.addEventListener('show.bs.modal', () => {
        const lbWrap = lightboxModal.querySelector('.lightbox-img-wrap');
        const lbImg = document.getElementById('lightbox-product-image');
        if (!lbWrap || !lbImg) return;
        const src = (lbImg.getAttribute('src') || '').trim();
        const isExt = /^https?:\/\//i.test(src) && !src.includes('/storage/');
        lbWrap.classList.toggle('is-external-wm', isExt);
      });
    }

    if (canHoverZoom) {
      mediaWrap.addEventListener('mousemove', (e) => {
        if (mediaWrap.classList.contains('is-video-active') || mainImg.classList.contains('d-none')) {
          mediaWrap.classList.remove('is-zooming');
          return;
        }
        const rect = mediaWrap.getBoundingClientRect();
        const x = Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100));
        const y = Math.max(0, Math.min(100, ((e.clientY - rect.top) / rect.height) * 100));
        mainImg.style.transformOrigin = `${x}% ${y}%`;
        mediaWrap.classList.add('is-zooming');
      });

      mediaWrap.addEventListener('mouseleave', () => {
        mediaWrap.classList.remove('is-zooming');
        mainImg.style.transformOrigin = 'center center';
      });
    }

    // X/Twitter-style mute/unmute button
    muteBtn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      mainVideo.muted = !mainVideo.muted;
      if (!mainVideo.muted && mainVideo.paused) {
        mainVideo.play().catch(() => {});
      }
      syncMuteUi();
    });

    // Click video to toggle play/pause without opening lightbox
    mainVideo.addEventListener('click', (e) => {
      e.stopPropagation();
      if (mainVideo.paused) {
        mainVideo.play().catch(() => {});
      } else {
        mainVideo.pause();
      }
    });

    // Handle gallery thumbnail clicks (supports both image and video)
    document.querySelectorAll('.product-gallery-thumbs .gallery-thumb').forEach((thumb) => {
      const handleSelect = () => {
        const src = thumb.getAttribute('data-img');
        const type = thumb.getAttribute('data-media-type') || 'image';
        if (!src) return;
        document.querySelectorAll('.product-gallery-thumbs .gallery-thumb').forEach((t) => t.classList.remove('active'));
        thumb.classList.add('active');
        const embedWrap = document.getElementById('main-embed-container');
        const embedFrame = document.getElementById('main-product-embed');
        const mainImgEl = document.getElementById('main-product-image');
        const mainVidWrap = document.getElementById('main-video-container');
        const mainVidEl = document.getElementById('main-product-video');
        const mediaWrap = document.getElementById('main-product-media-wrap');
        if (type === 'embed') {
          const embedUrl = thumb.getAttribute('data-embed-url') || src;
          if (mainImgEl) mainImgEl.classList.add('d-none');
          if (mainVidWrap) mainVidWrap.classList.add('d-none');
          if (mainVidEl && typeof mainVidEl.pause === 'function') mainVidEl.pause();
          if (embedWrap) embedWrap.classList.remove('d-none');
          if (embedFrame) embedFrame.src = embedUrl;
          if (mediaWrap) mediaWrap.classList.add('is-video-active');
          return;
        }
        if (embedWrap) embedWrap.classList.add('d-none');
        if (embedFrame) embedFrame.src = '';
        setActiveMedia(src, type);
      };
      thumb.addEventListener('click', handleSelect, true);
      thumb.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          handleSelect();
        }
      });
    });
  });
</script>
@endsection
