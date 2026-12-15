<button type="button" id="scroll-to-top" class="btn-scroll-to-top" style="opacity: 0; visibility: hidden;" aria-label="{{ __('Kembali ke atas') }}">
  <i data-lucide="arrow-up"></i>
</button>

<div id="search-overlay" class="search-overlay" role="dialog" aria-modal="true" aria-label="{{ __('Pencarian produk') }}" aria-hidden="true">
  <div class="search-overlay-backdrop" id="search-close-backdrop"></div>
  
  <div class="search-modal-card">
    <button type="button" class="search-close-btn" id="search-close" aria-label="{{ __('Tutup pencarian') }}">
      <i data-lucide="x"></i>
    </button>

    <div class="search-modal-header">
      <form action="{{ route('produk.index') }}#catalog-section" method="GET" class="search-modal-form w-100" role="search">
        <div class="search-input-box">
          <i data-lucide="search" class="search-modal-icon"></i>
          <input type="search" name="search" id="search-overlay-input" placeholder="{{ __('Cari produk, reagen, atau kode katalog...') }}" autocomplete="off" enterkeyhint="search">
          <kbd class="search-modal-kbd d-none d-sm-inline-flex">ESC</kbd>
        </div>
      </form>
    </div>

    <div class="search-modal-body">
      <div class="search-section-label">{{ __('Rekomendasi Pencarian') }}</div>
      <div class="search-suggestions mb-0">
        @foreach($searchSuggestions ?? ['Agar', 'Broth', 'Pipette', 'Bactobank', 'Sampler', 'Endotoxin', 'Petriswiss'] as $tag)
          <a href="{{ route('produk.index', ['search' => $tag]) }}#catalog-section" class="suggestion-tag"><i data-lucide="arrow-up-right" class="me-1 opacity-50"></i>{{ $tag }}</a>
        @endforeach
      </div>
    </div>
  </div>
</div>