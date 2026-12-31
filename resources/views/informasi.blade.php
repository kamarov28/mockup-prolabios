@extends('layouts.app')

@section('title', isset($currentBlog) && $currentBlog ? $currentBlog['title'] . ' | PROLABIOS' : 'Berita & Informasi | PROLABIOS')
@section('canonical', isset($currentBlog) && $currentBlog ? url('/informasi/' . $currentBlog['slug']) : url('/informasi'))
@section('meta_description', isset($currentBlog) && $currentBlog ? Str::limit(strip_tags($currentBlog['content'] ?? ''), 155) : 'Update rilis regulasi laboratorium, wawasan analitika pengujian, inovasi teknologi instrumen, dan agenda kegiatan PT Prolabios Mitra Analitika.')
@section('og_title', !empty($currentBlog['title']) ? $currentBlog['title'] : 'Berita & Informasi | PROLABIOS')
@section('og_description', !empty($currentBlog['content']) ? Str::limit(strip_tags($currentBlog['content']), 150) : 'Pusat Informasi & Wawasan Industri')
@section('og_image', !empty($currentBlog['image']) ? $currentBlog['image'] : asset('images/logo-prolabios.png'))

@section('content')
  @if($currentBlog)
    {{-- Editorial Page Header (Top Spacing to clear fixed navbar & standard layout) --}}
    <div class="editorial-page-header">
      <div class="container">
        <div class="d-flex align-items-center gap-2 mb-2">
          <a href="{{ url('/informasi') }}" class="nb-mono small text-muted text-decoration-none">
            <i data-lucide="arrow-left" style="width: 14px; height: 14px; vertical-align: -2px;"></i> {{ __('Berita & Artikel') }}
          </a>
          @if(!empty($currentBlog['category']))
            <span class="text-muted small">/</span>
            <span class="nb-mono small text-muted text-capitalize">{{ $currentBlog['category'] }}</span>
          @endif
        </div>
        <h1 class="editorial-page-title" style="text-wrap: balance;">{{ $currentBlog['title'] }}</h1>
        <div class="d-flex align-items-center gap-3 mt-2 flex-wrap text-muted small">
          <span class="badge" style="background: rgba(166, 23, 28, 0.08); color: #A6171C; font-weight: 600; font-size: 0.75rem; padding: 4px 8px;">
            {{ $currentBlog['category'] }}
          </span>
          <span class="d-inline-flex align-items-center gap-1">
            <i data-lucide="calendar" style="width: 14px; height: 14px;"></i> {{ $currentBlog['date'] }}
          </span>
          <span>&bull;</span>
          <span class="d-inline-flex align-items-center gap-1">
            <i data-lucide="clock" style="width: 14px; height: 14px;"></i>
            {{ max(1, (int) round(str_word_count(strip_tags($currentBlog['content'] ?? '')) / 200)) }} menit baca
          </span>
          <span>&bull;</span>
          <span class="d-inline-flex align-items-center gap-1">
            <i data-lucide="building" style="width: 14px; height: 14px;"></i> PT. Prolabios Mitra Analitika
          </span>
        </div>
      </div>
    </div>
  @else
    <x-subpage-hero
      badge='<i data-lucide="newspaper" class="me-1"></i> BERITA &amp; ARTIKEL'
      :title="$siteSettings['info_title'] ?? 'Pusat Informasi & Wawasan Industri'"
      :subtitle="$siteSettings['info_subtitle'] ?? 'Update rilis regulasi laboratorium, wawasan analitika pengujian, inovasi teknologi instrumen, dan agenda kegiatan PT Prolabios Mitra Analitika.'"
    />
  @endif

  <!-- Informasi Content (Full 2-Column Responsive Layout) -->
  <section class="section-spacious nb-section">
    <div class="container">
      <div class="row g-4 g-lg-5">

        <!-- Main Content (Left: col-12 col-lg-8) -->
        <div class="col-12 col-lg-8 order-1">
          @if($currentBlog)
            <!-- Detail View -->
            <article class="card p-4 p-md-5 blog-detail-card">
              @if(!empty($currentBlog['image']))
                <div class="profil-hero-img mb-4">
                  <img src="{{ $currentBlog['image'] }}" class="w-100 blog-detail-img" width="1200" height="630" alt="{{ $currentBlog['title'] }}" loading="lazy" decoding="async">
                </div>
              @endif

              <div class="profil-body-text blog-detail-body">
                {!! \App\Helpers\HtmlSanitizer::clean($currentBlog['content'] ?? '') !!}
              </div>

              {{-- Quick Back bar --}}
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pt-4 mt-5 border-top" style="border-color: #E5E7EB !important;">
                <a href="{{ url('/informasi') }}" class="nb-btn nb-btn-outline d-inline-flex align-items-center gap-2 text-decoration-none" style="font-size: 0.84rem; padding: 6px 14px;">
                  <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i> {{ __('Kembali ke Semua Artikel') }}
                </a>
              </div>

              {{-- Recommendation / Procurement CTA Box --}}
              <div class="p-4 mt-4 rounded" style="background: #F8FAFC; border: 1px solid #E2E8F0; border-left: 4px solid var(--color-accent, #A6171C);">
                <div class="d-flex align-items-start gap-3">
                  <i data-lucide="beaker" class="flex-shrink-0 mt-1" style="color: var(--color-accent, #A6171C); width: 22px; height: 22px;"></i>
                  <div>
                    <strong class="d-block mb-1" style="font-family: var(--font-display); color: var(--nb-ink); font-size: 0.98rem;">{{ $siteSettings['info_detail_cta_title'] ?? 'Dukungan Pengadaan & Instrumen Laboratorium' }}</strong>
                    <p class="small text-muted mb-3" style="line-height: 1.6;">
                      {{ $siteSettings['info_detail_cta_desc'] ?? 'PT. Prolabios Mitra Analitika melayani suplai media mikrobiologi siap pakai, reagen analitika (USP/EP), indikator sterilisasi, serta instrumen preparasi lab bergaransi resmi prinsipal dengan fasilitas cold-chain di Indonesia.' }}
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                      <a href="{{ url('/produk') }}" class="nb-btn nb-btn-primary py-1 px-3 text-decoration-none" style="font-size: 0.8rem;">
                        <i data-lucide="package" style="width: 13px; height: 13px;"></i> {{ __('Jelajahi Katalog Produk') }}
                      </a>
                      <a href="{{ url('/kontak') }}" class="nb-btn nb-btn-ghost py-1 px-3 text-decoration-none" style="font-size: 0.8rem;">
                        <i data-lucide="phone" style="width: 13px; height: 13px;"></i> {{ __('Kontak Dukungan Teknis') }}
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </article>

          @else
            <!-- List View (Material 3 Expressive Editorial Shapes) -->
            @if(count($posts) > 0)
              @php
                $m3Shapes = ['m3-shape-petal', 'm3-shape-arch', 'm3-shape-squircle'];
                $isFirstPage = method_exists($posts, 'currentPage') ? $posts->currentPage() === 1 : true;
              @endphp
              <div class="row g-4 blog-editorial-grid">
                @foreach($posts as $post)
                  @php
                    $isFeatured = $loop->first && $isFirstPage && count($posts) > 1;
                    $shapeClass = $isFeatured ? 'm3-shape-featured' : $m3Shapes[$loop->index % count($m3Shapes)];
                  @endphp
                  <div class="{{ $isFeatured ? 'col-12' : 'col-12 col-md-6' }}">
                    <article class="card h-100 blog-card blog-card--m3 {{ $isFeatured ? 'blog-card--featured' : '' }} {{ $shapeClass }}">
                      <a href="{{ url('/informasi/' . $post['slug']) }}" class="blog-card-media-link" aria-label="{{ $post['title'] }}">
                        <div class="blog-card-img-wrap">
                          <img src="{{ $post['image'] ?: asset('images/placeholder.svg') }}" width="600" height="400" alt="{{ $post['title'] }}" loading="lazy" decoding="async">
                          <span class="blog-card-cat-pill">{{ $post['category'] }}</span>
                        </div>
                      </a>
                      <div class="blog-card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                          <span class="blog-card-date-inline">
                            <i data-lucide="calendar" class="me-1"></i>{{ $post['date'] }}
                          </span>
                          @if($isFeatured)
                            <span class="blog-featured-tag">Terbaru</span>
                          @endif
                        </div>
                        <h3 class="blog-card-title">
                          <a href="{{ url('/informasi/' . $post['slug']) }}">{{ $post['title'] }}</a>
                        </h3>
                        <p class="blog-card-text">
                          {{ Str::limit(strip_tags(html_entity_decode($post['content'])), $isFeatured ? 190 : 115) }}
                        </p>
                        <div class="pt-2 mt-auto">
                          <a href="{{ url('/informasi/' . $post['slug']) }}" class="blog-card-readmore">
                            <span>{{ __('Baca artikel') }}</span>
                            <i data-lucide="arrow-up-right"></i>
                          </a>
                        </div>
                      </div>
                    </article>
                  </div>
                @endforeach
              </div>

              <!-- Pagination -->
              <div class="d-flex justify-content-center mt-5">
                {{ $posts->links('partials.catalog-pagination', ['itemLabel' => 'artikel']) }}
              </div>

            @else
              <div class="card p-5 d-flex flex-column align-items-center justify-content-center text-center">
                <div class="mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; border-radius: 50%; background: var(--nb-bg-soft, #F8FAFC); border: 1px solid #E2E8F0;">
                  <i data-lucide="newspaper" class="blog-empty-icon" style="width: 28px; height: 28px; color: var(--nb-muted, #94A3B8); stroke-width: 1.5;"></i>
                </div>
                <h3 class="fs-5 fw-bold blog-empty-title mb-2">{{ __('Belum Ada Artikel') }}</h3>
                <p class="blog-empty-text mb-4" style="max-width: 420px; margin-left: auto; margin-right: auto;">{{ __('Tidak ada artikel untuk kategori yang Anda pilih.') }}</p>
                <a href="{{ url('/informasi') }}" class="nb-btn nb-btn-primary d-inline-flex align-items-center gap-2 mx-auto">
                  <span>{{ __('Lihat Semua Artikel') }}</span> <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
              </div>
            @endif
          @endif
        </div>

        <!-- Sidebar Column (Right: col-12 col-lg-4 order-2 - Always present for visual balance) -->
        <div class="col-12 col-lg-4 order-2">
          <div class="blog-sidebar-sticky">

            <!-- Sector Newsletter / Reserved Area Prompt -->
            <div class="card p-4 mb-4">
              <h3 class="profil-sidebar-title mb-3">
                <i data-lucide="mail" class="me-2 text-primary"></i>{{ $siteSettings['info_newsletter_title'] ?? 'Buletin Sektor' }}
              </h3>
              <p class="small text-muted mb-3" style="font-size: 0.84rem; line-height: 1.6;">
                {{ $siteSettings['info_newsletter_desc'] ?? 'Dapatkan notifikasi email langsung saat ada rilis metode ISO, regulasi BPOM, atau katalog produk baru yang sesuai spesialisasi lab Anda.' }}
              </p>
              @if(auth('subscriber')->check())
                <div class="p-2.5 rounded mb-3" style="background: #ECFDF5; border: 1px solid #A7F3D0; font-size: 0.8rem; color: #065F46;">
                  <i data-lucide="check-circle-2" style="width: 13px; height: 13px; vertical-align: -2px;"></i> Anda masuk sebagai <strong>{{ auth('subscriber')->user()->full_name }}</strong>.
                </div>
                <a href="{{ route('newsletter.account') }}" class="nb-btn nb-btn-outline w-100 justify-content-center py-2" style="font-size: 0.82rem;">
                  <i data-lucide="sliders"></i> {{ __('Atur Sektor Minat') }}
                </a>
              @else
                <div class="d-flex flex-column gap-2">
                  <a href="{{ route('newsletter.signup') }}" class="nb-btn nb-btn-primary w-100 justify-content-center py-2" style="font-size: 0.82rem;">
                    <i data-lucide="mail"></i> {{ __('Daftar Buletin Sektor') }}
                  </a>
                  <a href="{{ route('newsletter.login') }}" class="nb-btn nb-btn-ghost w-100 justify-content-center py-2" style="font-size: 0.8rem;">
                    Masuk ke Akun Buletin &rarr;
                  </a>
                </div>
              @endif
            </div>

            <!-- Category Filter -->
            <div class="card p-4 mb-4">
              <div class="d-flex justify-content-between align-items-center mb-3" style="border-bottom: 1px solid #F1F5F9; padding-bottom: 8px;">
                <h3 class="profil-sidebar-title mb-0 border-0 p-0">
                  <i data-lucide="tags" class="me-2 text-primary"></i>{{ __('Kategori') }}
                </h3>
                @if($selectedCategory)
                  <a href="{{ url('/informasi') }}" class="nb-badge blog-reset-badge">
                    <i data-lucide="x-circle" class="me-1"></i>{{ __('Reset') }}
                  </a>
                @endif
              </div>
              <nav class="layanan-sidebar-nav">
                @foreach($categoryCounts as $catName => $count)
                  @php
                    $catSlug = match ($catName) {
                        'Berita' => 'berita',
                        'Event' => 'event',
                        'Info Terkait' => 'info',
                        'IPTEK' => 'iptek',
                        'Kegiatan' => 'kegiatan',
                        'Publikasi Ilmiah' => 'publikasi-ilmiah',
                        default => \Illuminate\Support\Str::slug($catName),
                    };
                  @endphp
                  <a href="{{ url('/informasi') }}?kategori={{ $catSlug }}"
                     class="layanan-sidebar-link d-flex align-items-center justify-content-between {{ $selectedCategory == $catSlug ? 'is-active' : '' }}">
                    <span>{{ $catName }}</span>
                    <span class="blog-cat-count {{ (int)$count === 0 ? 'is-zero' : '' }}">{{ $count }}</span>
                  </a>
                @endforeach
              </nav>
            </div>

            <!-- Recent Posts -->
            <div class="profil-trust-box mb-4">
              <h3 class="profil-sidebar-title"><i data-lucide="history" class="me-2"></i>{{ __('Berita Terbaru') }}</h3>
              @if(count($recentPosts) > 0)
                <div class="blog-recent-list">
                  @foreach($recentPosts as $index => $rPost)
                    @if(!isset($currentBlog) || $currentBlog['slug'] !== $rPost['slug'])
                      <a href="{{ url('/informasi/' . $rPost['slug']) }}" class="blog-recent-item">
                        <div class="blog-recent-date">
                          <i data-lucide="calendar"></i> {{ $rPost['date'] }}
                        </div>
                        <h4 class="blog-recent-title">{{ $rPost['title'] }}</h4>
                      </a>
                    @endif
                  @endforeach
                </div>
              @else
                <p class="profil-body-text mb-0">{{ __('Belum ada berita terbaru.') }}</p>
              @endif
            </div>

            <!-- Official Office Landline Info Box (Corporate Policy Compliance) -->
            <div class="card p-4 border-0" style="background: #FFFFFF; border: 1px solid #E2E8F0 !important; border-radius: 28px 10px 28px 10px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);">
              <div class="d-flex align-items-center gap-2 mb-2 pb-2 border-bottom" style="border-color: #F1F5F9 !important;">
                <div class="d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; border-radius: 6px; background: rgba(166, 23, 28, 0.08); color: var(--nb-primary, #A6171C);">
                  <i data-lucide="headphones" style="width: 15px; height: 15px;"></i>
                </div>
                <h3 class="mb-0 fw-bold" style="font-size: 0.92rem; font-family: var(--font-display); color: var(--nb-ink);">
                  {{ __('Layanan Resmi Kantor') }}
                </h3>
              </div>
              <p class="small text-muted mb-3" style="font-size: 0.8rem; line-height: 1.5;">
                {{ __('Hubungi saluran resmi telepon kantor atau email marketing untuk permohonan katalog dan penawaran teknis.') }}
              </p>
              <div class="d-flex flex-column gap-2">
                <a href="tel:02138741447" class="d-flex align-items-center gap-3 text-decoration-none py-1.5 px-1">
                  <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; border-radius: 6px; background: #FEF2F2; color: #DC2626;">
                    <i data-lucide="phone" style="width: 16px; height: 16px;"></i>
                  </div>
                  <div class="overflow-hidden">
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.04em;">{{ __('Marketing & Sales') }}</div>
                    <div class="fw-bold text-dark text-truncate" style="font-size: 0.88rem; font-family: var(--font-mono, monospace);">021-3874-1447</div>
                  </div>
                </a>

                <a href="tel:02187929433" class="d-flex align-items-center gap-3 text-decoration-none py-1.5 px-1">
                  <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; border-radius: 6px; background: #EFF6FF; color: #2563EB;">
                    <i data-lucide="building" style="width: 16px; height: 16px;"></i>
                  </div>
                  <div class="overflow-hidden">
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.04em;">{{ __('Kantor & Operasional') }}</div>
                    <div class="fw-bold text-dark text-truncate" style="font-size: 0.88rem; font-family: var(--font-mono, monospace);">021-8792-9433</div>
                  </div>
                </a>

                <a href="mailto:marketing@prolabios.com" class="d-flex align-items-center gap-3 text-decoration-none py-1.5 px-1">
                  <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; border-radius: 6px; background: #F0FDF4; color: #16A34A;">
                    <i data-lucide="mail" style="width: 16px; height: 16px;"></i>
                  </div>
                  <div class="overflow-hidden">
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.04em;">{{ __('Email Resmi') }}</div>
                    <div class="fw-bold text-dark text-truncate" style="font-size: 0.82rem;">marketing@prolabios.com</div>
                  </div>
                </a>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>
@endsection
