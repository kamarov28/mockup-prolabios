<!-- 6. Technical Insights & Articles &mdash; Editorial Bento Grid -->
<section class="section-spacious typo-news-section">
  <div class="container">
    <!-- Section Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-5 typo-section-head gap-3">
      <div>
        <h2 class="typo-section-title">Wawasan &amp; Edukasi Laboratorium</h2>
        <p class="typo-section-sub mb-0">Panduan aplikasi pengujian, update regulasi ISO/BPOM, dan wawasan teknis analis lab.</p>
      </div>
      <div class="flex-shrink-0">
        <a href="{{ url('/informasi') }}" class="nb-btn nb-btn-ghost d-inline-flex align-items-center gap-2" aria-label="Lihat semua artikel dan informasi">
          Lihat Semua Artikel <i data-lucide="arrow-right"></i>
        </a>
      </div>
    </div>

    @if(count($recentPosts) > 0)
      @php
        $leadPost = $recentPosts[0] ?? null;
        $secondaryPosts = array_slice($recentPosts, 1, 3);
      @endphp

      <div class="row g-4 align-items-stretch editorial-bento">
        {{-- ===== LEFT: Featured Article (~60%) ===== --}}
        @if($leadPost)
          @php
            $leadDateRaw = is_object($leadPost['date'] ?? null) ? $leadPost['date']->format('Y-m-d') : ($leadPost['date'] ?? '');
            $leadImage = $leadPost['image'] ?? null;
            if (empty($leadImage)) {
              $leadImage = 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80';
            } elseif (!str_starts_with($leadImage, 'http')) {
              $leadImage = asset(ltrim($leadImage, '/'));
            }
          @endphp

          <div class="col-lg-7">
            <article class="editorial-featured-card h-100 d-flex flex-column">
              <!-- Thumbnail -->
              <a href="{{ route('informasi.detail', ['slug' => $leadPost['slug']]) }}" class="editorial-featured-thumb d-block text-decoration-none" aria-label="{{ $leadPost['title'] }}">
                <img
                  src="{{ $leadImage }}"
                  alt="{{ $leadPost['title'] }}"
                  width="600"
                  height="240"
                  loading="lazy"
                  decoding="async"
                >
                <span class="editorial-thumb-pill">{{ $leadPost['category'] ?? 'Berita' }}</span>
              </a>

              <!-- Body -->
              <div class="editorial-featured-body d-flex flex-column flex-grow-1">
                <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                  <span class="editorial-badge editorial-badge-ruby">
                    {{ $leadPost['category'] ?? 'BERITA' }}
                  </span>
                  <span class="editorial-meta">
                    &bull; {{ $leadDateRaw }}
                  </span>
                </div>

                <h3 class="editorial-featured-title">
                  <a href="{{ route('informasi.detail', ['slug' => $leadPost['slug']]) }}">
                    {{ $leadPost['title'] }}
                  </a>
                </h3>

                <p class="editorial-featured-excerpt">
                  {{ Str::limit(strip_tags(html_entity_decode($leadPost['content'] ?? '')), 160) }}
                </p>

                <div class="mt-auto pt-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                  <a href="{{ route('informasi.detail', ['slug' => $leadPost['slug']]) }}" class="editorial-read-link" aria-label="Baca pembahasan lengkap: {{ $leadPost['title'] }}">
                    Baca Pembahasan Lengkap <i data-lucide="arrow-right" class="ms-1"></i>
                  </a>
                  <span class="editorial-meta">Panduan Mutu &amp; Regulasi</span>
                </div>
              </div>
            </article>
          </div>
        @endif

        {{-- ===== RIGHT: Stacked compact cards (~40%) ===== --}}
        <div class="col-lg-5 d-flex flex-column gap-3">
          @forelse($secondaryPosts as $post)
            @php
              $pDateRaw = is_object($post['date'] ?? null) ? $post['date']->format('Y-m-d') : ($post['date'] ?? '');
            @endphp

            <article class="editorial-side-card">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="editorial-badge editorial-badge-ruby">
                    {{ $post['category'] ?? 'BERITA' }}
                  </span>
                  <span class="editorial-meta">
                    {{ $pDateRaw }}
                  </span>
                </div>
                <span class="editorial-side-arrow-wrap"><i data-lucide="arrow-up-right" class="editorial-card-arrow"></i></span>
              </div>

              <h4 class="editorial-list-title mb-0">
                <a href="{{ route('informasi.detail', ['slug' => $post['slug']]) }}">
                  {{ $post['title'] }}
                </a>
              </h4>
            </article>
          @empty
            <div class="editorial-side-card text-center text-muted small py-4">
              Belum ada artikel pendukung.
            </div>
          @endforelse
        </div>
      </div>
    @else
      <div class="text-center py-5">
        <p class="text-muted mb-0">Belum ada artikel terbaru.</p>
      </div>
    @endif
  </div>
</section>
