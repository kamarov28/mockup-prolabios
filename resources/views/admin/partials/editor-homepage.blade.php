@php
  $activeTab = request('tab', 'hero');
@endphp
<div class="admin-card">
  <div class="admin-card-header pb-0" style="background: var(--color-surface); border-bottom: 1px solid var(--color-border);">
    <ul class="nav nav-pills" id="homeTabs" role="tablist" style="gap: 8px; margin-bottom: 14px;">
      <li class="nav-item" role="presentation">
        <button class="admin-btn admin-btn-outline {{ $activeTab === 'hero' ? 'active' : '' }}" id="hero-tab" data-bs-toggle="tab" data-bs-target="#hero-panel" type="button" role="tab" aria-selected="{{ $activeTab === 'hero' ? 'true' : 'false' }}" style="font-size: 0.8rem; padding: 7px 18px; border-radius: 6px;"><i data-lucide="image" class="me-1"></i> <span>1. Hero Banner</span></button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="admin-btn admin-btn-outline {{ $activeTab === 'bento' ? 'active' : '' }}" id="bento-tab" data-bs-toggle="tab" data-bs-target="#bento-panel" type="button" role="tab" aria-selected="{{ $activeTab === 'bento' ? 'true' : 'false' }}" style="font-size: 0.8rem; padding: 7px 18px; border-radius: 6px;"><i data-lucide="layout-grid" class="me-1"></i> <span>2. Bento Grid Cards</span></button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="admin-btn admin-btn-outline {{ $activeTab === 'sector' ? 'active' : '' }}" id="sector-tab" data-bs-toggle="tab" data-bs-target="#sector-panel" type="button" role="tab" aria-selected="{{ $activeTab === 'sector' ? 'true' : 'false' }}" style="font-size: 0.8rem; padding: 7px 18px; border-radius: 6px;"><i data-lucide="folder-tree" class="me-1"></i> <span>3. Sector Finder</span></button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="admin-btn admin-btn-outline {{ $activeTab === 'cta' ? 'active' : '' }}" id="cta-tab" data-bs-toggle="tab" data-bs-target="#cta-panel" type="button" role="tab" aria-selected="{{ $activeTab === 'cta' ? 'true' : 'false' }}" style="font-size: 0.8rem; padding: 7px 18px; border-radius: 6px;"><i data-lucide="megaphone" class="me-1"></i> <span>4. Banner Konversi RFQ</span></button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="admin-btn admin-btn-outline {{ $activeTab === 'order' ? 'active' : '' }}" id="order-tab" data-bs-toggle="tab" data-bs-target="#order-panel" type="button" role="tab" aria-selected="{{ $activeTab === 'order' ? 'true' : 'false' }}" style="font-size: 0.8rem; padding: 7px 18px; border-radius: 6px;"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1" style="vertical-align: -2px;"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg> <span>5. Urutan Section</span></button>
      </li>
    </ul>
  </div>

  <form action="{{ route('admin.home.update') }}" method="POST" enctype="multipart/form-data" class="admin-card-body p-4" style="background: var(--color-surface);">
    @csrf
    <input type="hidden" name="section" value="homepage">
    <input type="hidden" name="tab" value="{{ request('tab', 'hero') }}">

    <div class="tab-content" id="homeTabsContent">

      <!-- Sub-panel 1: Hero Section -->
      <div class="tab-pane fade {{ $activeTab === 'hero' ? 'show active' : '' }}" id="hero-panel" role="tabpanel">
        <div class="d-flex align-items-center justify-content-between mb-3 pb-3" style="border-bottom: 1px solid var(--color-border);">
          <div>
            <span class="admin-card-header-label">HERO HEADLINE & SLIDESHOW</span>
            <h2 class="h5 fw-bold mb-0" style="font-family: var(--font-headline); color: var(--color-text-main);">Hero Section Main Banner</h2>
          </div>
          <span class="admin-badge admin-badge-accent">Fullscreen Mode</span>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <label for="hero_badge" class="admin-form-label mb-2">Hero Label / Badge</label>
            <input type="text" class="form-control @error('hero_badge') is-invalid @enderror" id="hero_badge" name="hero_badge" value="{{ old('hero_badge', $homeData['hero_badge'] ?? 'PRECISION LABORATORY SOLUTIONS') }}" required>
            @error('hero_badge') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-8">
            <label for="hero_title" class="admin-form-label mb-2">Hero Title / Slogan Utama</label>
            <input type="text" class="form-control @error('hero_title') is-invalid @enderror" id="hero_title" name="hero_title" value="{{ old('hero_title', html_entity_decode(html_entity_decode((string) ($homeData['hero_title'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}" required>
            @error('hero_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text mt-2 small text-secondary lh-base">
              Bisa sisipkan styling teks khusus di judul:
              <div class="mt-2 d-flex flex-wrap gap-2 align-items-center">
                <code style="font-size: 0.72rem;">{{ '<span class="text-accent">Kata Penting</span>' }}</code>
                <span class="text-secondary" style="font-size: 0.75rem;">→ aksen merah Ruby</span>
              </div>
            </div>
          </div>
        </div>

        <div class="mb-4">
          <label for="hero_subtitle" class="admin-form-label mb-2">Hero Subtitle / Deskripsi Utama</label>
          <textarea class="form-control @error('hero_subtitle') is-invalid @enderror" id="hero_subtitle" name="hero_subtitle" rows="3" required>{{ old('hero_subtitle', $homeData['hero_subtitle'] ?? '') }}</textarea>
          @error('hero_subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label for="hero_cta_text" class="admin-form-label mb-2">Teks Tombol CTA Hero</label>
            <input type="text" class="form-control @error('hero_cta_text') is-invalid @enderror" id="hero_cta_text" name="hero_cta_text" value="{{ old('hero_cta_text', $homeData['hero_cta_text'] ?? 'Explore Product Catalog') }}" required>
            @error('hero_cta_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-6">
            <label for="hero_cta_link" class="admin-form-label mb-2">Link URL Tombol CTA Hero</label>
            <input type="text" class="form-control @error('hero_cta_link') is-invalid @enderror" id="hero_cta_link" name="hero_cta_link" value="{{ old('hero_cta_link', $homeData['hero_cta_link'] ?? '/produk') }}" required>
            @error('hero_cta_link') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

                <!-- Dynamic Hero Carousel Slides (Images & Muted Videos) -->
        @php
          $heroSlidesList = array_values($homeData['hero_images'] ?? []);
          if (count($heroSlidesList) === 0) {
              $heroSlidesList = ['', '', '', ''];
          }
          $isVideoMedia = function (?string $url): bool {
              if (! $url) return false;
              $path = strtolower((string) parse_url($url, PHP_URL_PATH));
              return (bool) preg_match('/\.(mp4|mov|webm|ogg|ogv|m4v)$/i', $path);
          };
        @endphp
        <div class="p-3 mb-3 rounded" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <div class="d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; border-radius: 8px; background: #FEE2E2; color: var(--color-accent);">
                <i data-lucide="images" style="width: 17px; height: 17px;"></i>
              </div>
              <div>
                <strong class="d-block" style="font-size: 0.9rem; color: var(--color-text-main);">Background Carousel Hero</strong>
                <span class="text-muted small" id="hero-slides-summary">Kelola <span id="hero-slides-count-label">{{ count($heroSlidesList) }}</span> slide background (gambar &amp; video MP4/MOV/WebM tanpa suara)</span>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <button type="button" id="btn-add-hero-slide" class="admin-btn admin-btn-primary admin-btn-sm">
                <i data-lucide="plus" class="me-1"></i> Tambah Slide
              </button>
              <button class="admin-btn admin-btn-outline admin-btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#heroImagesCollapse" aria-expanded="true" aria-controls="heroImagesCollapse">
                <i data-lucide="sliders-horizontal" class="me-1"></i> Atur Slide
              </button>
            </div>
          </div>

          <input type="hidden" name="hero_slides_count" id="hero_slides_count" value="{{ count($heroSlidesList) }}">

          <div class="collapse show mt-3 pt-3" id="heroImagesCollapse" style="border-top: 1px solid var(--color-border);">
            <div class="row g-3" id="hero-slides-container">
              @foreach($heroSlidesList as $i => $slideUrl)
                @php $hasVid = $isVideoMedia($slideUrl); @endphp
                <div class="col-md-6 col-lg-3 hero-slide-item" data-slide-index="{{ $i }}">
                  <div class="p-3 h-100 d-flex flex-column justify-content-between" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 8px;">
                    <div>
                      <div class="d-flex align-items-center justify-content-between mb-2 gap-1">
                        <span class="admin-badge admin-badge-accent hero-slide-badge">Slide #{{ $i + 1 }}</span>
                        <div class="d-flex align-items-center gap-1">
                          @if($slideUrl)
                            <span class="admin-badge admin-badge-success">{{ $hasVid ? 'Video' : 'Terisi' }}</span>
                          @else
                            <span class="admin-badge admin-badge-muted">Kosong</span>
                          @endif
                          <button type="button" class="admin-action-link delete btn-remove-hero-slide" title="Hapus Slide" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px;">
                            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                          </button>
                        </div>
                      </div>
                      <input type="hidden" class="hero-slide-removed-input" name="hero_slide_removed_{{ $i }}" value="0">
                      <div class="overflow-hidden mb-3 hero-slide-preview-box" style="aspect-ratio: 16/9; background: #111827; border: 1px solid var(--color-border); border-radius: 6px; position: relative;">
                        @if($hasVid)
                          <video id="hero_media_preview_{{ $i }}" src="{{ $slideUrl }}" class="w-100 h-100" style="object-fit: cover;" autoplay muted loop playsinline></video>
                        @else
                          <img id="hero_media_preview_{{ $i }}" src="{{ $slideUrl ?: asset('images/placeholder.svg') }}" alt="Slide {{ $i + 1 }}" class="w-100 h-100" style="object-fit: cover;">
                        @endif
                      </div>
                      <div class="mb-2">
                        <label for="hero_image_file_{{ $i }}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Upload Gambar / Video</label>
                        <input type="file" id="hero_image_file_{{ $i }}" class="form-control form-control-sm hero-slide-file" name="hero_image_file_{{ $i }}" accept="image/*,video/mp4,video/quicktime,video/webm,video/ogg,.mp4,.mov,.webm,.m4v">
                      </div>
                      <div>
                        <label for="hero_image_url_{{ $i }}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Atau URL Gambar / Video</label>
                        <input type="text" id="hero_image_url_{{ $i }}" class="form-control form-control-sm hero-slide-url" name="hero_image_url_{{ $i }}" value="{{ $slideUrl }}" placeholder="https://... (.jpg, .png, .mp4, .mov)">
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        

        
            <script @nonce>
      (function() {
        const container = document.getElementById('hero-slides-container');
        const addBtn = document.getElementById('btn-add-hero-slide');
        const countInput = document.getElementById('hero_slides_count');
        const countLabel = document.getElementById('hero-slides-count-label');
        const placeholderImg = "{{ asset('images/placeholder.svg') }}";

        function isVideoSrc(src) {
          return /\.(mp4|mov|webm|ogg|ogv|m4v)(\?|#|$)/i.test(String(src || '').trim());
        }

        function renderPreviewElement(box, src, idAttr) {
          if (!box) return;
          box.innerHTML = '';
          if (isVideoSrc(src)) {
            const vid = document.createElement('video');
            vid.id = idAttr;
            vid.src = src;
            vid.className = 'w-100 h-100';
            vid.style.objectFit = 'cover';
            vid.autoplay = true;
            vid.muted = true;
            vid.loop = true;
            vid.playsInline = true;
            box.appendChild(vid);
          } else {
            const img = document.createElement('img');
            img.id = idAttr;
            img.src = src && src.trim() ? src.trim() : placeholderImg;
            img.alt = 'Preview Slide';
            img.className = 'w-100 h-100';
            img.style.objectFit = 'cover';
            box.appendChild(img);
          }
        }

        function syncSlideIndices() {
          if (!container) return;
          const items = Array.from(container.querySelectorAll('.hero-slide-item'));
          items.forEach((item, idx) => {
            item.setAttribute('data-slide-index', String(idx));
            const badge = item.querySelector('.hero-slide-badge');
            if (badge) badge.textContent = 'Slide #' + (idx + 1);
            const remInput = item.querySelector('.hero-slide-removed-input');
            if (remInput) remInput.name = 'hero_slide_removed_' + idx;
            const fileInput = item.querySelector('.hero-slide-file');
            if (fileInput) {
              fileInput.id = 'hero_image_file_' + idx;
              fileInput.name = 'hero_image_file_' + idx;
            }
            const urlInput = item.querySelector('.hero-slide-url');
            if (urlInput) {
              urlInput.id = 'hero_image_url_' + idx;
              urlInput.name = 'hero_image_url_' + idx;
            }
          });
          if (countLabel) countLabel.textContent = String(items.length);
          if (countInput) countInput.value = String(items.length);
          if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
          }
        }

        if (addBtn && container) {
          addBtn.addEventListener('click', function() {
            const idx = container.querySelectorAll('.hero-slide-item').length;
            const col = document.createElement('div');
            col.className = 'col-md-6 col-lg-3 hero-slide-item';
            col.setAttribute('data-slide-index', String(idx));
            col.innerHTML = `
              <div class="p-3 h-100 d-flex flex-column justify-content-between" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 8px;">
                <div>
                  <div class="d-flex align-items-center justify-content-between mb-2 gap-1">
                    <span class="admin-badge admin-badge-accent hero-slide-badge">Slide #${idx + 1}</span>
                    <div class="d-flex align-items-center gap-1">
                      <span class="admin-badge admin-badge-muted">Baru</span>
                      <button type="button" class="admin-action-link delete btn-remove-hero-slide" title="Hapus Slide" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px;">
                        <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                      </button>
                    </div>
                  </div>
                  <input type="hidden" class="hero-slide-removed-input" name="hero_slide_removed_${idx}" value="0">
                  <div class="overflow-hidden mb-3 hero-slide-preview-box" style="aspect-ratio: 16/9; background: #111827; border: 1px solid var(--color-border); border-radius: 6px; position: relative;">
                    <img id="hero_media_preview_${idx}" src="${placeholderImg}" alt="Slide Baru" class="w-100 h-100" style="object-fit: cover;">
                  </div>
                  <div class="mb-2">
                    <label for="hero_image_file_${idx}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Upload Gambar / Video</label>
                    <input type="file" id="hero_image_file_${idx}" class="form-control form-control-sm hero-slide-file" name="hero_image_file_${idx}" accept="image/*,video/mp4,video/quicktime,video/webm,video/ogg,.mp4,.mov,.webm,.m4v">
                  </div>
                  <div>
                    <label for="hero_image_url_${idx}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Atau URL Gambar / Video</label>
                    <input type="text" id="hero_image_url_${idx}" class="form-control form-control-sm hero-slide-url" name="hero_image_url_${idx}" value="" placeholder="https://... (.jpg, .png, .mp4, .mov)">
                  </div>
                </div>
              </div>
            `;
            container.appendChild(col);
            syncSlideIndices();
          });

          container.addEventListener('click', function(e) {
            const target = e.target instanceof Element ? e.target : null;
            const remBtn = target ? target.closest('.btn-remove-hero-slide') : null;
            if (!remBtn) return;
            e.preventDefault();
            e.stopPropagation();

            const item = remBtn.closest('.hero-slide-item');
            if (!item) return;

            const allItems = container.querySelectorAll('.hero-slide-item');
            if (allItems.length <= 1) {
              const urlInput = item.querySelector('.hero-slide-url');
              const fileInput = item.querySelector('.hero-slide-file');
              const remInput = item.querySelector('.hero-slide-removed-input');
              if (urlInput) urlInput.value = '';
              if (fileInput) fileInput.value = '';
              if (remInput) remInput.value = '1';
              renderPreviewElement(item.querySelector('.hero-slide-preview-box'), '', 'hero_media_preview_0');
              syncSlideIndices();
              return;
            }

            item.remove();
            syncSlideIndices();
          });

          container.addEventListener('change', function(e) {
            const target = e.target instanceof Element ? e.target : null;
            if (!target || !target.classList.contains('hero-slide-file')) return;
            const item = target.closest('.hero-slide-item');
            const box = item ? item.querySelector('.hero-slide-preview-box') : null;
            const idx = item ? (item.getAttribute('data-slide-index') || '0') : '0';
            if (target.files && target.files[0]) {
              const file = target.files[0];
              const blobUrl = URL.createObjectURL(file);
              const isVid = file.type.startsWith('video/') || isVideoSrc(file.name);
              if (!box) return;
              box.innerHTML = '';
              if (isVid) {
                const vid = document.createElement('video');
                vid.id = 'hero_media_preview_' + idx;
                vid.src = blobUrl;
                vid.className = 'w-100 h-100';
                vid.style.objectFit = 'cover';
                vid.autoplay = true;
                vid.muted = true;
                vid.loop = true;
                vid.playsInline = true;
                box.appendChild(vid);
              } else {
                const img = document.createElement('img');
                img.id = 'hero_media_preview_' + idx;
                img.src = blobUrl;
                img.alt = 'Preview';
                img.className = 'w-100 h-100';
                img.style.objectFit = 'cover';
                box.appendChild(img);
              }
            }
          });

          container.addEventListener('input', function(e) {
            const target = e.target instanceof Element ? e.target : null;
            if (!target || !target.classList.contains('hero-slide-url')) return;
            const item = target.closest('.hero-slide-item');
            const box = item ? item.querySelector('.hero-slide-preview-box') : null;
            const idx = item ? (item.getAttribute('data-slide-index') || '0') : '0';
            renderPreviewElement(box, target.value, 'hero_media_preview_' + idx);
          });
        }
      })();
    </script>
        </div>
      </div>

      <!-- Sub-panel 2: Bento Grid Standar -->
      <div class="tab-pane fade {{ $activeTab === 'bento' ? 'show active' : '' }}" id="bento-panel" role="tabpanel">
        <div class="d-flex align-items-center justify-content-between mb-3 pb-3" style="border-bottom: 1px solid var(--color-border);">
          <div>
            <span class="admin-card-header-label">VALUE PILLARS & STANDARDS</span>
            <h2 class="h5 fw-bold mb-0" style="font-family: var(--font-headline); color: var(--color-text-main);">Bento Grid Standards &amp; Infrastructure</h2>
          </div>
          <span class="admin-badge admin-badge-info">4 Kartu Pilar</span>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label for="bento_title" class="admin-form-label mb-2">Judul Section Bento</label>
            <input type="text" class="form-control @error('bento_title') is-invalid @enderror" id="bento_title" name="bento_title" value="{{ old('bento_title', html_entity_decode(html_entity_decode((string) ($homeData['bento_title'] ?? 'Infrastructure & Reliability Standards'), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}" required>
            @error('bento_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-6">
            <label for="bento_subtitle" class="admin-form-label mb-2">Subjudul Section Bento</label>
            <input type="text" class="form-control @error('bento_subtitle') is-invalid @enderror" id="bento_subtitle" name="bento_subtitle" value="{{ old('bento_subtitle', $homeData['bento_subtitle'] ?? '') }}" required>
            @error('bento_subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        <h3 class="h6 fw-bold mb-3 pb-2" style="font-family: var(--font-headline); color: var(--color-text-main); border-bottom: 1px solid var(--color-border);">4 Kartu Pilar Nilai (Bento Cards)</h3>

        {{-- Interactive Visual Bento Map (Wireframe Preview) --}}
        <div class="mb-4 p-3 rounded" style="background: var(--color-surface-2); border: 1px dashed var(--color-border);">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">
              <i data-lucide="layout" class="me-1" style="width: 13px; height: 13px; vertical-align: -2px;"></i> Peta Tata Letak Asimetris di Halaman Beranda (Klik untuk Langsung Lompat ke Form)
            </span>
            <span class="badge" style="background: rgba(166, 23, 28, 0.08); color: var(--color-accent); font-size: 0.68rem;">Live Grid Preview</span>
          </div>
          <div class="row g-2">
            <div class="col-md-7">
              <a href="#bento-card-slot-0" class="d-block p-2.5 rounded text-decoration-none text-dark transition-all" style="background: #FFFFFF; border: 1.5px solid var(--color-accent); box-shadow: 0 2px 6px rgba(166, 23, 28, 0.05);">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-danger text-white" style="font-size: 0.65rem;">Pilar #1 &bull; Kartu Utama Besar (7/12)</span>
                  <i data-lucide="shield-check" class="text-danger" style="width: 14px; height: 14px;"></i>
                </div>
                <div class="small fw-bold text-truncate">{{ $homeData['bento_cards'][0]['title'] ?? 'Dokumentasi COA, MSDS & Sertifikasi' }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;">Sertifikasi ISO 17025, BPOM, AKL &amp; download COA batch</div>
              </a>
            </div>
            <div class="col-md-5">
              <a href="#bento-card-slot-1" class="d-block p-2.5 rounded text-decoration-none text-dark transition-all" style="background: #FFFFFF; border: 1px solid var(--color-border);">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-secondary text-white" style="font-size: 0.65rem;">Pilar #2 &bull; Cold-Chain (5/12)</span>
                  <i data-lucide="thermometer-snowflake" class="text-primary" style="width: 14px; height: 14px;"></i>
                </div>
                <div class="small fw-bold text-truncate">{{ $homeData['bento_cards'][1]['title'] ?? 'Logistik Cold-Chain Terkontrol' }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;">Termal 2°C – 8°C &amp; monitoring suhu pengiriman</div>
              </a>
            </div>
            <div class="col-md-5">
              <a href="#bento-card-slot-2" class="d-block p-2.5 rounded text-decoration-none text-dark transition-all" style="background: #FFFFFF; border: 1px solid var(--color-border);">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-secondary text-white" style="font-size: 0.65rem;">Pilar #3 &bull; Layanan Teknis (5/12)</span>
                  <i data-lucide="wrench" class="text-warning" style="width: 14px; height: 14px;"></i>
                </div>
                <div class="small fw-bold text-truncate">{{ $homeData['bento_cards'][2]['title'] ?? 'Layanan Teknis IQ/OQ/PQ & Kalibrasi' }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;">Instalasi, kalibrasi rutin, dan kualifikasi instrumen</div>
              </a>
            </div>
            <div class="col-md-7">
              <a href="#bento-card-slot-3" class="d-block p-2.5 rounded text-decoration-none text-dark transition-all" style="background: #FFFFFF; border: 1px solid var(--color-border);">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="badge bg-secondary text-white" style="font-size: 0.65rem;">Pilar #4 &bull; Katalog Luas (7/12)</span>
                  <i data-lucide="package" class="text-success" style="width: 14px; height: 14px;"></i>
                </div>
                <div class="small fw-bold text-truncate">{{ $homeData['bento_cards'][3]['title'] ?? 'Akses Cepat 1.000+ Produk & Reagen' }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;">Multi-brand resmi, ketersediaan ready stock SKU</div>
              </a>
            </div>
          </div>
        </div>

        <div class="row g-3">
          @for($i = 0; $i < 4; $i++)
            @php $bCard = $homeData['bento_cards'][$i] ?? []; @endphp
            <div class="col-md-6" id="bento-card-slot-{{ $i }}">
              <div class="p-3 h-100 d-flex flex-column justify-content-between" style="background: var(--color-surface-2); border: 1px solid var(--color-border); border-radius: 10px;">
                <div>
                  <span class="admin-badge admin-badge-accent mb-2">Kartu Bento #{{ $i + 1 }}</span>
                  @if($i > 0)
                    <div class="mb-2">
                      <label for="bento_card_icon_{{ $i }}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Icon Lucide (<a href="https://lucide.dev/icons" target="_blank" style="color: var(--color-accent); text-decoration: none; font-weight: 700;">Cari Icon <i data-lucide="external-link"></i></a>)</label>
                      <div class="input-group input-group-sm">
                        <span class="input-group-text"><i data-lucide="{{ $bCard['icon'] ?? 'badge-check' }}"></i></span>
                        <input type="text" id="bento_card_icon_{{ $i }}" class="form-control" name="bento_card_icon_{{ $i }}" value="{{ old('bento_card_icon_'.$i, $bCard['icon'] ?? 'badge-check') }}" placeholder="badge-check / wrench / package / thermometer-snowflake" required>
                      </div>
                    </div>
                  @else
                    <input type="hidden" name="bento_card_icon_0" value="{{ $bCard['icon'] ?? 'shield-check' }}">
                    <div class="mb-2">
                      <span class="form-label small fw-bold mb-1 d-block" style="color: var(--color-text-main);">Badge Kepatuhan Resmi</span>
                      <div class="small text-secondary py-1 px-2.5 rounded d-inline-flex align-items-center" style="background: var(--color-surface); border: 1px solid var(--color-border); font-size: 0.78rem;">
                        <i data-lucide="shield-check" class="text-primary me-1.5"></i> ISO 17025 &bull; BPOM &bull; AKL (Kartu Utama)
                      </div>
                    </div>
                  @endif
                  <div class="mb-2">
                    <label for="bento_card_title_{{ $i }}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Judul Pilar</label>
                    <input type="text" id="bento_card_title_{{ $i }}" class="form-control form-control-sm" name="bento_card_title_{{ $i }}" value="{{ old('bento_card_title_'.$i, html_entity_decode(html_entity_decode((string) ($bCard['title'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}" required>
                  </div>
                                    <div class="mb-2">
                    <label for="bento_card_desc_{{ $i }}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Deskripsi Penjelasan</label>
                    <textarea id="bento_card_desc_{{ $i }}" class="form-control form-control-sm" name="bento_card_desc_{{ $i }}" rows="3" required>{{ old('bento_card_desc_'.$i, html_entity_decode(html_entity_decode((string) ($bCard['desc'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}</textarea>
                  </div>
                  <div class="pt-2 mt-2 border-top">
                    <span class="form-label small fw-bold mb-1 d-block" style="color: var(--color-text-muted); font-size: 0.72rem;">FOOTER KARTU (INFO KIRI &amp; LINK KANAN)</span>
                    <div class="mb-2">
                      <input type="text" class="form-control form-control-sm" name="bento_card_foot_text_{{ $i }}" value="{{ old('bento_card_foot_text_'.$i, html_entity_decode((string) ($bCard['foot_text'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}" placeholder="Teks Info Kiri (misal: Temperatur Terjaga • Packing Farmasi)">
                    </div>
                    <div class="row g-2">
                      <div class="col-5">
                        <input type="text" class="form-control form-control-sm" name="bento_card_foot_link_text_{{ $i }}" value="{{ old('bento_card_foot_link_text_'.$i, html_entity_decode((string) ($bCard['foot_link_text'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}" placeholder="Teks Link (misal: Lihat Layanan)">
                      </div>
                      <div class="col-7">
                        <input type="text" class="form-control form-control-sm" name="bento_card_foot_link_url_{{ $i }}" value="{{ old('bento_card_foot_link_url_'.$i, $bCard['foot_link_url'] ?? '') }}" placeholder="URL Tujuan (misal: /layanan)">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endfor
        </div>
      </div>

      <!-- Sub-panel 3: Interactive Sector Finder -->
      <div class="tab-pane fade {{ $activeTab === 'sector' ? 'show active' : '' }}" id="sector-panel" role="tabpanel">
        <div class="d-flex align-items-center justify-content-between mb-3 pb-3" style="border-bottom: 1px solid var(--color-border);">
          <div>
            <span class="admin-card-header-label">SECTOR WORKFLOWS</span>
            <h2 class="h5 fw-bold mb-0" style="font-family: var(--font-headline); color: var(--color-text-main);">Interactive Sector Finder</h2>
          </div>
          <span class="admin-badge admin-badge-warning">4 Sektor Utama</span>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label for="sector_title" class="admin-form-label mb-2">Judul Section Sector Finder</label>
            <input type="text" class="form-control @error('sector_title') is-invalid @enderror" id="sector_title" name="sector_title" value="{{ old('sector_title', html_entity_decode(html_entity_decode((string) ($homeData['sector_title'] ?? 'Interactive Sector Finder'), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}" required>
            @error('sector_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-6">
            <label for="sector_subtitle" class="admin-form-label mb-2">Subjudul Section Sector Finder</label>
            <input type="text" class="form-control @error('sector_subtitle') is-invalid @enderror" id="sector_subtitle" name="sector_subtitle" value="{{ old('sector_subtitle', $homeData['sector_subtitle'] ?? '') }}" required>
            @error('sector_subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        @php
          $sectorConfigs = [
              'pharma' => '1. Pharma & Biotech',
              'fnb' => '2. Food & Beverage',
              'healthcare' => '3. Healthcare & Clinical',
              'brewing' => '4. Brewing & Research'
          ];
        @endphp

        <div class="row g-3">
          @foreach($sectorConfigs as $sKey => $sLabel)
            @php $sPanel = $homeData['sector_panels'][$sKey] ?? []; @endphp
            <div class="col-md-6">
              <div class="p-3 h-100 d-flex flex-column justify-content-between" style="background: var(--color-surface-2); border: 1px solid var(--color-border); border-radius: 10px;">
                <div>
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="admin-badge admin-badge-info">{{ $sLabel }}</span>
                    <span class="text-secondary small fw-medium">Slot {{ $loop->iteration }}</span>
                  </div>

                  <div class="mb-3">
                    <label for="sector_id_{{ $sKey }}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Pilih Sektor dari Master</label>
                    @php
                      $defaultSecMap = [
                        'pharma' => 'pharmaceutical',
                        'fnb' => 'food',
                        'healthcare' => 'hospital-clinic',
                        'brewing' => 'brewing',
                      ];
                      $selectedSecId = old('sector_id_'.$sKey, $sPanel['sector_id'] ?? $defaultSecMap[$sKey] ?? '');
                    @endphp
                    <select id="sector_id_{{ $sKey }}" class="form-select form-select-sm" name="sector_id_{{ $sKey }}">
                      @if(isset($sectors) && count($sectors) > 0)
                        @foreach($sectors as $secItem)
                          <option value="{{ $secItem['id'] }}" {{ $selectedSecId === $secItem['id'] ? 'selected' : '' }}>
                            {{ $secItem['name'] }} ({{ $secItem['id'] }})
                          </option>
                        @endforeach
                      @else
                        <option value="pharmaceutical" {{ $selectedSecId === 'pharmaceutical' ? 'selected' : '' }}>Pharmaceutical</option>
                        <option value="food" {{ $selectedSecId === 'food' ? 'selected' : '' }}>Food &amp; Beverage</option>
                        <option value="hospital-clinic" {{ $selectedSecId === 'hospital-clinic' ? 'selected' : '' }}>Clinical</option>
                        <option value="brewing" {{ $selectedSecId === 'brewing' ? 'selected' : '' }}>Brewing</option>
                      @endif
                    </select>
                    <div class="form-text small text-secondary mt-1">
                      Foto resmi &amp; tautan halaman sektor otomatis terhubung dari Master Sektor.
                    </div>
                  </div>

                  <div class="mb-2">
                    <label for="sector_title_{{ $sKey }}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Judul Sektor di Beranda</label>
                    <input type="text" id="sector_title_{{ $sKey }}" class="form-control form-control-sm" name="sector_title_{{ $sKey }}" value="{{ old('sector_title_'.$sKey, html_entity_decode(html_entity_decode((string) ($sPanel['title'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}" placeholder="Kosongkan untuk otomatis memakai nama sektor">
                  </div>

                  <div>
                    <label for="sector_desc_{{ $sKey }}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Deskripsi Singkat di Beranda</label>
                    <textarea id="sector_desc_{{ $sKey }}" class="form-control form-control-sm" name="sector_desc_{{ $sKey }}" rows="3" placeholder="Kosongkan untuk otomatis mengambil ringkasan dari Master Sektor">{{ old('sector_desc_'.$sKey, html_entity_decode(html_entity_decode((string) ($sPanel['desc'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}</textarea>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Sub-panel 4: Bottom Conversion CTA Banner -->
      <div class="tab-pane fade {{ $activeTab === 'cta' ? 'show active' : '' }}" id="cta-panel" role="tabpanel">
        <div class="d-flex align-items-center justify-content-between mb-3 pb-3" style="border-bottom: 1px solid var(--color-border);">
          <div>
            <span class="admin-card-header-label">BOTTOM CONVERSION ACTION</span>
            <h2 class="h5 fw-bold mb-0" style="font-family: var(--font-headline); color: var(--color-text-main);">Banner Konversi CTA Bawah (Bottom RFQ Callout)</h2>
          </div>
          <span class="admin-badge admin-badge-success">Call to Action</span>
        </div>

        <div class="mb-3">
          <label for="cta_banner_badge" class="admin-form-label mb-2">Label / Tag Banner</label>
          <input type="text" class="form-control @error('cta_banner_badge') is-invalid @enderror" id="cta_banner_badge" name="cta_banner_badge" value="{{ old('cta_banner_badge', $homeData['cta_banner_badge'] ?? 'TECHNICAL PROCUREMENT SUPPORT') }}" required>
          @error('cta_banner_badge') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label for="cta_banner_title" class="admin-form-label mb-2">Judul Banner Konversi</label>
          <input type="text" class="form-control @error('cta_banner_title') is-invalid @enderror" id="cta_banner_title" name="cta_banner_title" value="{{ old('cta_banner_title', $homeData['cta_banner_title'] ?? 'Require Custom Procurement or Project Quote?') }}" required>
          @error('cta_banner_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label for="cta_banner_sub" class="admin-form-label mb-2">Subjudul Deskripsi Banner</label>
          <textarea class="form-control @error('cta_banner_sub') is-invalid @enderror" id="cta_banner_sub" name="cta_banner_sub" rows="3" required>{{ old('cta_banner_sub', $homeData['cta_banner_sub'] ?? '') }}</textarea>
          @error('cta_banner_sub') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label for="cta_banner_btn_text" class="admin-form-label mb-2">Teks Tombol CTA</label>
            <input type="text" class="form-control @error('cta_banner_btn_text') is-invalid @enderror" id="cta_banner_btn_text" name="cta_banner_btn_text" value="{{ old('cta_banner_btn_text', $homeData['cta_banner_btn_text'] ?? 'Contact Sales / Request Quote') }}" required>
            @error('cta_banner_btn_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-6">
            <label for="cta_banner_btn_url" class="admin-form-label mb-2">Link URL Tombol CTA</label>
            <input type="text" class="form-control @error('cta_banner_btn_url') is-invalid @enderror" id="cta_banner_btn_url" name="cta_banner_btn_url" value="{{ old('cta_banner_btn_url', $homeData['cta_banner_btn_url'] ?? '/kontak') }}" required>
            @error('cta_banner_btn_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>
      </div>

      <!-- Sub-panel 5: Urutan Section Beranda (Drag & Drop) -->
      @php
        $defaultSectionOrder = ['hero', 'principals', 'bento', 'focus', 'products', 'news', 'rfq'];
        $sectionMeta = [
          'hero' => ['label' => 'Hero Banner & Slideshow', 'desc' => 'Headline utama, tombol CTA, dan slide gambar/video di bagian atas.', 'icon' => 'image'],
          'principals' => ['label' => 'Principal & Brand Partner', 'desc' => 'Deretan logo prinsipal global yang bekerja sama.', 'icon' => 'award'],
          'bento' => ['label' => 'Standar Keandalan (Bento Grid)', 'desc' => '4 kartu keunggulan seperti ISO & AKL, Cold-Chain, dan Purnajual.', 'icon' => 'layout-grid'],
          'focus' => ['label' => 'Sector Finder (Fokus Industri)', 'desc' => 'Panel pilihan sektor industri (Farmasi, F&B, Kesehatan, Brewing).', 'icon' => 'folder-tree'],
          'products' => ['label' => 'Katalog Reagen & Media Terpilih', 'desc' => 'Grid 4 produk unggulan di beranda.', 'icon' => 'package'],
          'news' => ['label' => 'Berita & Artikel Terbaru', 'desc' => 'Daftar informasi, berita, dan edukasi terbaru.', 'icon' => 'newspaper'],
          'rfq' => ['label' => 'Banner Konversi RFQ', 'desc' => 'Blok ajakan penawaran / Request for Quote di bawah beranda.', 'icon' => 'megaphone'],
        ];
        $savedOrder = is_array($homeData['home_section_order'] ?? null) ? $homeData['home_section_order'] : [];
        $currentOrder = array_values(array_unique(array_intersect($savedOrder, $defaultSectionOrder)));
        foreach ($defaultSectionOrder as $sk) {
          if (! in_array($sk, $currentOrder, true)) {
            $currentOrder[] = $sk;
          }
        }
      @endphp
      <div class="tab-pane fade {{ $activeTab === 'order' ? 'show active' : '' }}" id="order-panel" role="tabpanel">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3" style="border-bottom: 1px solid var(--color-border);">
          <div>
            <span class="admin-card-header-label">SUSUNAN HALAMAN BERANDA</span>
            <h2 class="h5 fw-bold mb-1" style="font-family: var(--font-headline); color: var(--color-text-main);">Urutan Section Beranda</h2>
            <p class="text-muted small mb-0">Seret kartu ke atas/bawah (atau pakai tombol panah) untuk mengatur urutan tampil di beranda, lalu klik <strong>Simpan Perubahan Beranda</strong>.</p>
          </div>
          <button type="button" class="admin-btn admin-btn-outline" id="btn-reset-section-order" style="font-size: 0.78rem; padding: 6px 14px;">
            <i data-lucide="rotate-ccw" class="me-1"></i> Reset Default
          </button>
        </div>

        <div id="home-section-sortable" class="d-flex flex-column gap-2" data-default-order="{{ implode(',', $defaultSectionOrder) }}">
          @foreach($currentOrder as $idx => $sKey)
            @php $meta = $sectionMeta[$sKey]; @endphp
            <div class="section-drag-card d-flex align-items-center justify-content-between gap-3 p-3 rounded border"
                 draggable="true"
                 data-section-key="{{ $sKey }}"
                 style="background: var(--color-surface); cursor: grab; transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease;">
              <input type="hidden" name="home_section_order[]" value="{{ $sKey }}">
              <div class="d-flex align-items-center gap-3 min-w-0">
                <span class="text-muted d-inline-flex align-items-center" title="Seret untuk memindahkan">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="12" r="1"/><circle cx="9" cy="5" r="1"/><circle cx="9" cy="19" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="5" r="1"/><circle cx="15" cy="19" r="1"/></svg>
                </span>
                <span class="badge bg-light text-dark border section-order-num" style="min-width: 28px; font-size: 0.78rem;">{{ $idx + 1 }}</span>
                <span class="d-none d-sm-inline-flex align-items-center justify-content-center rounded" style="width: 36px; height: 36px; background: var(--color-surface-2); color: var(--color-accent);">
                  <i data-lucide="{{ $meta['icon'] }}" style="width: 18px; height: 18px;"></i>
                </span>
                <div class="min-w-0">
                  <div class="fw-semibold text-truncate" style="color: var(--color-text-main); font-size: 0.92rem;">{{ $meta['label'] }}</div>
                  <div class="text-muted small text-truncate">{{ $meta['desc'] }}</div>
                </div>
              </div>
              <div class="d-flex align-items-center gap-1 flex-shrink-0">
                <button type="button" class="btn btn-sm btn-outline-secondary btn-move-up" title="Geser ke atas" style="padding: 4px 8px;">
                  <i data-lucide="chevron-up" style="width: 14px; height: 14px;"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary btn-move-down" title="Geser ke bawah" style="padding: 4px 8px;">
                  <i data-lucide="chevron-down" style="width: 14px; height: 14px;"></i>
                </button>
              </div>
            </div>
          @endforeach
        </div>
      </div>

    </div>

    <div class="mt-4 pt-4 text-end" style="border-top: 1px solid var(--color-border);">
      <button type="submit" class="admin-btn admin-btn-accent px-4 py-2" style="font-size: 0.82rem;"><i data-lucide="save" class="me-1"></i> SIMPAN PERUBAHAN BERANDA</button>
    </div>
  </form>
</div>

<script @nonce>
document.addEventListener('DOMContentLoaded', function () {
  const list = document.getElementById('home-section-sortable');
  if (!list) return;

  let draggingEl = null;

  function refreshOrderNumbers() {
    const cards = list.querySelectorAll('.section-drag-card');
    cards.forEach((card, idx) => {
      const badge = card.querySelector('.section-order-num');
      if (badge) badge.textContent = idx + 1;
      const upBtn = card.querySelector('.btn-move-up');
      const downBtn = card.querySelector('.btn-move-down');
      if (upBtn) upBtn.disabled = idx === 0;
      if (downBtn) downBtn.disabled = idx === cards.length - 1;
    });
  }

  list.addEventListener('dragstart', function (e) {
    const card = e.target.closest('.section-drag-card');
    if (!card) return;
    draggingEl = card;
    card.style.opacity = '0.5';
    card.style.borderColor = 'var(--color-accent)';
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', card.dataset.sectionKey || '');
  });

  list.addEventListener('dragend', function () {
    if (draggingEl) {
      draggingEl.style.opacity = '';
      draggingEl.style.borderColor = '';
      draggingEl = null;
    }
    refreshOrderNumbers();
  });

  list.addEventListener('dragover', function (e) {
    e.preventDefault();
    if (!draggingEl) return;
    const afterEl = getDragAfterElement(list, e.clientY);
    if (afterEl == null) {
      list.appendChild(draggingEl);
    } else {
      list.insertBefore(draggingEl, afterEl);
    }
  });

  function getDragAfterElement(container, y) {
    const elements = [...container.querySelectorAll('.section-drag-card')].filter(el => el !== draggingEl);
    return elements.reduce((closest, child) => {
      const box = child.getBoundingClientRect();
      const offset = y - box.top - box.height / 2;
      if (offset < 0 && offset > closest.offset) {
        return { offset: offset, element: child };
      }
      return closest;
    }, { offset: Number.NEGATIVE_INFINITY }).element;
  }

  list.addEventListener('click', function (e) {
    const upBtn = e.target.closest('.btn-move-up');
    const downBtn = e.target.closest('.btn-move-down');
    if (upBtn) {
      const card = upBtn.closest('.section-drag-card');
      const prev = card?.previousElementSibling;
      if (card && prev) {
        list.insertBefore(card, prev);
        refreshOrderNumbers();
      }
    } else if (downBtn) {
      const card = downBtn.closest('.section-drag-card');
      const next = card?.nextElementSibling;
      if (card && next) {
        list.insertBefore(next, card);
        refreshOrderNumbers();
      }
    }
  });

  const resetBtn = document.getElementById('btn-reset-section-order');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      const def = (list.dataset.defaultOrder || '').split(',').filter(Boolean);
      def.forEach(key => {
        const card = list.querySelector('.section-drag-card[data-section-key="' + key + '"]');
        if (card) list.appendChild(card);
      });
      refreshOrderNumbers();
    });
  }

  refreshOrderNumbers();
});
</script>