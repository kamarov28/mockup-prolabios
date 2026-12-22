@extends('layouts.app')

@section('title', 'Distributor Media Kultur, Reagen & Alat Lab | Prolabios')

@section('preload')
  @php
    $rawFirstHero = $homeData['hero_images'][0] ?? 'https://images.unsplash.com/photo-1579154204601-01588f351e67?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80';
    $firstHero = $rawFirstHero;
    if (str_contains($rawFirstHero, 'images.unsplash.com')) {
      $firstHero = preg_replace('/&(auto=format|w=\d+|q=\d+|fm=\w+)/', '', $rawFirstHero) . '&fm=webp&q=75&fit=crop&w=1200';
    }
    $isUnsplash = str_contains($firstHero, 'images.unsplash.com');
  @endphp
  @if($isUnsplash)
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    <link rel="dns-prefetch" href="https://images.unsplash.com">
  @endif
  <link rel="preload" as="image" href="{!! $firstHero !!}" fetchpriority="high">
@endsection

@section('content')
  @php
    $defaultSectionOrder = ['hero', 'principals', 'bento', 'focus', 'products', 'news', 'rfq'];
    $savedOrder = is_array($homeData['home_section_order'] ?? null) ? $homeData['home_section_order'] : [];
    $sectionOrder = array_values(array_unique(array_intersect($savedOrder, $defaultSectionOrder)));
    foreach ($defaultSectionOrder as $sk) {
      if (! in_array($sk, $sectionOrder, true)) {
        $sectionOrder[] = $sk;
      }
    }
  @endphp

  @foreach($sectionOrder as $sectionKey)
    @switch($sectionKey)
      @case('hero')
        @include('partials.home-hero')
        @break

      @case('principals')
        @include('partials.home-principals')
        @break

      @case('bento')
        @include('partials.home-bento')
        @break

      @case('focus')
        @include('partials.home-focus')
        @break

      @case('products')
        <!-- Products -->
        <section class="section-spacious typo-products-section nb-section">
          <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-5 typo-section-head">
              <div>
                <h2 class="typo-section-title">{{ __('Katalog Reagen & Media Terpilih') }}</h2>
                <p class="typo-section-sub">{{ __('Media mikrobiologi siap pakai, endotoksin kit, dan reagen bersertifikasi lot resmi.') }}</p>
              </div>
              <div class="mt-3 mt-md-0">
                <a href="{{ url('/produk') }}" class="nb-btn nb-btn-ghost d-inline-flex align-items-center gap-2">
                  <i data-lucide="grid" style="width: 15px; height: 15px;"></i>
                  <span>{{ __('Lihat Semua Produk') }}</span>
                </a>
              </div>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 align-items-stretch">
              @if(isset($featuredProducts) && count($featuredProducts) > 0)
                @foreach($featuredProducts as $idx => $prod)
                  <x-product-card :product="$prod" :vt="'prod-card-' . Str::slug($prod['title'])" />
                @endforeach
              @else
                <div class="col-12 text-center py-4">
                  <p class="text-muted">{{ __('Produk unggulan sedang diperbarui.') }}</p>
                </div>
              @endif
            </div>
          </div>
        </section>
        @break

      @case('news')
        @include('partials.home-news')
        @break

      @case('rfq')
        <!-- RFQ giant callout -->
        @include('partials.rfq-banner', [
          'badge' => $homeData['cta_banner_badge'] ?? null,
          'title' => $homeData['cta_banner_title'] ?? null,
          'subtitle' => $homeData['cta_banner_sub'] ?? null,
          'btnUrl' => $homeData['cta_banner_btn_url'] ?? null,
          'btnText' => $homeData['cta_banner_btn_text'] ?? null,
          'cartText' => 'Keranjang Penawaran (RFQ)'
        ])
        @break
    @endswitch
  @endforeach
@endsection
