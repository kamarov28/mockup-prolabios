@extends('layouts.app')

@section('title', 'Sektor Industri | PROLABIOS')
@section('meta_description', 'Sektor industri yang dilayani Prolabios - Farmasi, Food & Beverage, Mikrobiologi, dan berbagai industri lain dengan solusi laboratorium terpercaya.')
@section('meta_keywords', 'sektor industri, farmasi, food beverage, mikrobiologi, industri, solusi laboratorium, prolabios')
@section('canonical', url('/sektor'))

@section('content')
  <x-subpage-hero
    badge='<i data-lucide="folder-tree" class="me-1"></i> SEKTOR INDUSTRI'
    :title="$siteSettings['sectors_title'] ?? 'Solusi Pengujian & Analisis Lintas Sektor'"
    :subtitle="$siteSettings['sectors_subtitle'] ?? 'Mendukung akurasi kendali mutu (QC/QA), riset aplikasi, dan kepatuhan regulasi di industri farmasi, makanan & minuman, agrikultur, hingga pengolahan air di seluruh Indonesia.'"
  />

  <!-- Sektor Content -->
  <section class="section-spacious nb-section" id="sektor-nav">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-start">

        <!-- Sidebar (Left, Order 1 on Desktop to browse sectors easily, Order 2 on Mobile/Tablet) -->
        <div class="col-12 col-lg-4 order-2 order-lg-1" id="sektor-sidebar">
          {{-- $activeSector is passed from PageController::sektor() --}}

          <!-- Sector Selector Card -->
          <div class="card p-4 mb-4">
            <h3 class="profil-sidebar-title mb-3">
              <i data-lucide="grid" class="me-2 text-primary"></i> {{ __('Pilih Sektor Industri') }}
            </h3>
            <nav class="layanan-sidebar-nav">
              @if(isset($sectors) && count($sectors) > 0)
                @foreach($sectors as $sec)
                  <a href="{{ url('/sektor') }}?s={{ $sec['id'] }}#sektor-nav"
                     class="layanan-sidebar-link d-flex align-items-center {{ $activeSector == $sec['id'] ? 'is-active' : '' }}"
                     data-sector-id="{{ $sec['id'] }}">
                    <span>{{ $sec['name'] }}</span>
                  </a>
                @endforeach
              @else
                <a href="{{ url('/sektor') }}" class="layanan-sidebar-link d-flex align-items-center is-active">
                  <span>{{ __('Semua Sektor') }}</span>
                </a>
              @endif
            </nav>
          </div>

          <!-- Sidebar Card 2: B2B Consultation CTA Box -->
          @include('partials.sidebar-cta', [
            'badge' => 'KONSULTASI SPESIFIKASI',
            'title' => $siteSettings['sectors_cta_title'] ?? 'Butuh Solusi Spesifik?',
            'text' => $siteSettings['sectors_cta_desc'] ?? 'Diskusikan alur pengujian laboratorium atau spesifikasi instrumen industri Anda dengan tim spesialis kami.',
            'primaryUrl' => url('/kontak') . '?subjek=consultation',
            'primaryText' => 'Konsultasi Tim Teknis',
            'secondaryUrl' => url('/produk'),
            'secondaryText' => 'Jelajahi Seluruh Katalog',
            'secondaryLucide' => 'package'
          ])
        </div>

        <!-- Main Content (Right, Order 2 on Desktop, Order 1 on Mobile/Tablet) -->
        <div class="col-12 col-lg-8 order-1 order-lg-2" id="sektor-main">
          <!-- Mobile Horizontal Sector Pill Bar (d-lg-none) -->
          @if(isset($sectors) && count($sectors) > 0)
            <div class="d-lg-none mb-4 pb-1" id="sektor-mobile-nav">
              <span class="text-muted small d-block mb-2 fw-semibold" style="font-size: 0.76rem; letter-spacing: 0.5px; text-transform: uppercase;">
                <i data-lucide="grid" class="me-1" style="width: 14px; height: 14px;"></i> {{ __('Pilih Sektor Industri:') }}
              </span>
              <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 mobile-pill-scroll">
                @foreach($sectors as $sec)
                  <a href="{{ url('/sektor') }}?s={{ $sec['id'] }}#sektor-nav"
                     class="sektor-pill-link nb-btn {{ $activeSector == $sec['id'] ? 'nb-btn-primary is-active' : 'nb-btn-ghost' }} text-nowrap py-2 px-3"
                     style="font-size: 0.82rem; border-radius: 20px; flex-shrink: 0;"
                     data-sector-id="{{ $sec['id'] }}">
                    {{ $sec['name'] }}
                  </a>
                @endforeach
              </div>
            </div>
          @endif

          @php
            $currentData = null;
            if (isset($sectors) && count($sectors) > 0) {
                foreach ($sectors as $sec) {
                    if ($sec['id'] == $activeSector) {
                        $currentData = $sec;
                        break;
                    }
                }
                if (!$currentData) {
                    $currentData = $sectors[0];
                    $activeSector = $currentData['id'];
                }
            }

            $descriptionParagraphs = $currentData['description'] ?? [];
            if (empty($descriptionParagraphs)) {
                $descriptionParagraphs = [
                    "Kami menyediakan berbagai solusi mutakhir untuk mendukung aktivitas dan pengujian di sektor <strong>" . ($currentData['name'] ?? '') . "</strong>. Seluruh produk kami dikembangkan dengan standar kualitas tertinggi guna menjamin keandalan, akurasi, dan kepatuhan terhadap standar industri terkini.",
                    "Jelajahi rangkaian produk spesifik yang kami tawarkan, mulai dari reagen, instrumen analitik, hingga media kultur yang dirancang khusus untuk memenuhi kebutuhan pengujian harian laboratorium maupun lini produksi Anda."
                ];
            }

            $defaultImage = 'https://images.unsplash.com/photo-1574585141047-92e105e4d9eb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80';
            $currentImage = $currentData['image'] ?? $defaultImage;
            if ($currentImage && strpos($currentImage, '/') === 0) {
                $currentImage = asset($currentImage);
            }
          @endphp

          @if($currentData)
            <!-- Sector Detail Card -->
            <div class="card p-4 p-md-5 mb-5">
              <!-- Sector Hero Image -->
              <div class="profil-hero-img mb-4">
                <img src="{{ $currentImage }}" alt="{{ $currentData['name'] }} Sector" class="w-100" width="800" height="450" style="aspect-ratio: 16/9; width: 100%; height: auto; object-fit: cover; display: block; max-height: 440px;" loading="lazy" decoding="async">
              </div>



              <h2 class="profil-section-title mb-3">{{ $currentData['name'] }}</h2>
              @foreach($descriptionParagraphs as $desc)
                <p class="profil-body-text mb-3" style="color: var(--nb-ink); line-height: 1.7;">{!! \App\Helpers\HtmlSanitizer::clean($desc) !!}</p>
              @endforeach

              <div class="pt-3 border-top d-flex flex-wrap gap-2 mt-4" style="border-color: rgba(30,30,30,0.12) !important;">
                <span class="nb-badge-sm"><i data-lucide="check-circle" class="me-1 text-primary"></i> Instrumen Terkalibrasi</span>
                <span class="nb-badge-sm"><i data-lucide="check-circle" class="me-1 text-primary"></i> Jaminan COA &amp; MSDS</span>
                <span class="nb-badge-sm"><i data-lucide="check-circle" class="me-1 text-primary"></i> Penanganan Rantai Dingin</span>
              </div>
            </div>

            <!-- Product Table Card -->
            <div class="mb-5">
              <div class="mb-4 pb-2 border-bottom" style="border-color: rgba(30,30,30,0.15) !important;">
                <h3 class="profil-section-title mb-1" style="font-size: 1.45rem !important;">
                  Daftar Produk &amp; Instrumen Sektor {{ $currentData['name'] }}
                </h3>
                <span class="text-muted d-block" style="font-family: var(--font-body); font-size: 0.9rem;">
                  {{ $siteSettings['sectors_table_sub'] ?? 'Rangkaian instrumen, reagen, dan perlengkapan khusus untuk operasional sektor ini.' }}
                </span>
              </div>

              <!-- Mobile Swipe Indicator -->
              <div class="d-md-none text-end mb-2">
                <span class="nb-badge-sm" style="background: var(--nb-accent); color: var(--nb-ink);">
                  <i data-lucide="arrow-left-right" class="me-1"></i> {{ __('Geser Tabel') }}
                </span>
              </div>

              <div class="table-responsive sektor-table-card" id="sektor-product-table-wrap">
                <table class="table custom-table align-middle mb-0" style="min-width: 650px;">
                  <thead>
                    <tr>
                      <th class="table-col-catalog" style="width: 17%;">{{ __('Katalog') }}</th>
                      <th style="width: 38%;">{{ __('Produk') }}</th>
                      <th style="width: 18%;">{{ __('Prinsipal') }}</th>
                      <th style="width: 27%;">{{ __('Aplikasi & Fungsi') }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @php $hasProducts = false; @endphp
                    @if(isset($products) && count($products) > 0)
                      @foreach($products as $prod)
                        @php $hasProducts = true; @endphp
                        <tr>
                          <td class="table-col-catalog">
                            @if(!empty($prod['catalog']))
                              <span class="catalog-code-text">CAT. {{ $prod['catalog'] }}</span>
                            @else
                              <span class="text-muted small">—</span>
                            @endif
                          </td>
                          <td>
                            <a href="{{ product_url($prod) }}" class="text-decoration-none fw-bold table-product-link">
                              {{ $prod['title'] }}
                            </a>
                          </td>
                          <td>
                            @if(!empty($prod->principal) && !empty($prod->principal->logo))
                              <div class="table-principal-logo" title="Prinsipal: {{ $prod->principal->name }}">
                                <img src="{{ str_starts_with($prod->principal->logo, 'http') || str_starts_with($prod->principal->logo, '/') ? $prod->principal->logo : asset('storage/' . $prod->principal->logo) }}"
                                     alt="Logo {{ $prod->principal->name }}"
                                     loading="lazy"
                                     data-hide-parent-on-error="1">
                              </div>
                            @elseif(!empty($prod->principal))
                              <span class="fw-semibold text-secondary small">{{ $prod->principal->name }}</span>
                            @else
                              <span class="text-muted small">—</span>
                            @endif
                          </td>
                          <td style="color: var(--nb-muted); font-size: 0.88rem; line-height: 1.5;">
                            @php
                              $descText = trim(strip_tags(html_entity_decode($prod['description'] ?? '')));
                            @endphp
                            {{ $descText ? Str::limit($descText, 120) : 'Instrumen dan reagen pendukung pengujian laboratorium.' }}
                          </td>
                        </tr>
                      @endforeach
                    @endif
                  </tbody>
                </table>
              </div>

              <div id="sektor-pagination-or-empty">
                @if(!$hasProducts)
                  <div class="card p-5 d-flex flex-column align-items-center justify-content-center text-center mt-3" style="background: var(--nb-card); border: var(--nb-border); box-shadow: var(--nb-shadow-sm);">
                    <div class="mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; border-radius: 50%; background: var(--nb-bg-soft, #F8FAFC); border: 1px solid #E2E8F0;">
                      <i data-lucide="inbox" style="width: 28px; height: 28px; color: var(--nb-muted, #94A3B8); stroke-width: 1.5;"></i>
                    </div>
                    <p class="mb-2 fw-semibold" style="color: var(--nb-ink); font-size: 1rem;">{{ __('Belum ada produk terdaftar untuk sektor ini.') }}</p>
                    <p class="text-muted small mb-3" style="max-width: 440px; margin-left: auto; margin-right: auto;">{{ __('Silakan hubungi tim kami untuk ketersediaan katalog indent atau jelajahi katalog utama.') }}</p>
                    <div>
                      <a href="{{ url('/produk') }}" class="nb-btn nb-btn-ghost d-inline-flex align-items-center gap-1.5" style="font-size: 0.82rem;">
                        <i data-lucide="package" style="width: 14px; height: 14px;"></i> <span>{{ __('Buka Katalog Utama') }}</span>
                      </a>
                    </div>
                  </div>
                @else
                  <div class="d-flex justify-content-center mt-4">
                    {{ $products->appends(request()->except('page'))->fragment('sektor-nav')->links('partials.catalog-pagination') }}
                  </div>
                @endif
              </div>
            </div>

            <!-- Related Products Section -->
            <div class="mt-5 pt-3">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2 pb-2 border-bottom" style="border-color: rgba(30,30,30,0.15) !important;">
                <div>
                  <h3 class="profil-section-title mb-1" style="font-size: 1.45rem !important;">
                    {{ $siteSettings['sectors_related_title'] ?? 'Rekomendasi Produk Pilihan' }}
                  </h3>
                  <span class="text-muted d-block" style="font-family: var(--font-body); font-size: 0.88rem;">
                    {{ $siteSettings['sectors_related_sub'] ?? 'Instrumen dan reagen yang sering digunakan untuk kebutuhan industri ini.' }}
                  </span>
                </div>
                <a href="{{ url('/produk') }}" class="nb-btn nb-btn-ghost" style="font-size: 0.82rem; padding: 6px 14px;">
                  {{ __('Semua Produk') }} <i data-lucide="arrow-right" class="ms-1"></i>
                </a>
              </div>

              <div class="row row-cols-1 row-cols-md-3 g-4" id="sektor-related">
                @php
                  $related = $relatedProducts ?? collect();
                  if ($related->isEmpty() && isset($products) && count($products) > 0) {
                      $related = collect($products)->take(3);
                  }
                @endphp
                @foreach($related as $prod)
                  <x-product-card :product="$prod" />
                @endforeach
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
@endsection
