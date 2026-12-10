<!-- Header / Navigation -->
<nav class="navbar navbar-expand-lg navbar-light py-2 py-lg-2.5">
  <div class="container-fluid px-3 px-lg-4">
      <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
        <img src="{{ !empty($siteSettings['site_logo']) ? $siteSettings['site_logo'] : asset('images/logo-prolabios.png') }}" alt="{{ $siteSettings['company_name'] ?? 'Prolabios' }}" height="60" width="auto" decoding="async" fetchpriority="high">
      </a>

    <!-- Mobile Actions (Language Switcher, Cart, Search, and Hamburger Navigation) -->
    <div class="d-flex align-items-center gap-2 ms-auto d-lg-none flex-shrink-0">
      @php
        $cartCount = array_sum(array_column(session('cart', []), 'quantity'));
        $currLocale = app()->getLocale();
      @endphp

      <div class="d-inline-flex align-items-center rounded-pill p-1" style="background: rgba(30,30,30,0.06); font-size: 0.72rem; font-weight: 700;" aria-label="Language Switcher">
        <a href="{{ route('locale.switch', 'id') }}" class="text-decoration-none px-2 py-1 rounded-pill {{ $currLocale === 'id' ? 'bg-white text-dark shadow-sm' : 'text-muted' }}">ID</a>
        <a href="{{ route('locale.switch', 'en') }}" class="text-decoration-none px-2 py-1 rounded-pill {{ $currLocale === 'en' ? 'bg-white text-dark shadow-sm' : 'text-muted' }}">EN</a>
      </div>

      <a href="{{ route('cart.index') }}" class="nb-icon-btn position-relative text-decoration-none" title="{{ __('Keranjang pengajuan penawaran') }}" aria-label="{{ __('Keranjang pengajuan penawaran') }}">
        <i data-lucide="shopping-cart"></i>
        <span class="nav-cart-badge" style="display: {{ $cartCount > 0 ? 'inline-flex' : 'none' }};">
          {{ $cartCount }}
        </span>
      </a>

      <button type="button" id="mobile-search-open" class="nb-icon-btn" title="{{ __('Cari produk') }}" aria-label="{{ __('Cari produk') }}" aria-haspopup="dialog" aria-controls="search-overlay">
        <i data-lucide="search"></i>
      </button>

      <label class="hamburger" for="hamburger-checkbox" aria-label="{{ __('Buka menu navigasi') }}" role="button">
        <input type="checkbox" id="hamburger-checkbox" autocomplete="off" aria-label="{{ __('Buka menu navigasi') }}" aria-expanded="false" aria-controls="mainNavbar">
        <svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true" focusable="false">
          <path class="line line-top-bottom" d="M27 10 13 10C10.8 10 9 8.2 9 6 9 3.5 10.8 2 13 2 15.2 2 17 3.8 17 6L17 26C17 28.2 18.8 30 21 30 23.2 30 25 28.2 25 26 25 23.8 23.2 22 21 22L7 22"></path>
          <path class="line" d="M7 16 27 16"></path>
        </svg>
      </label>
    </div>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <div class="navbar-collapse-inner">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-semibold align-items-lg-center">
          <li class="nav-item">
            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">{{ __('Beranda') }}</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('profil*') ? 'active' : '' }}" href="{{ url('/profil') }}">{{ __('Profil') }}</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('produk*') ? 'active' : '' }}" href="{{ url('/produk') }}">{{ __('Produk') }}</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('sektor*') ? 'active' : '' }}" href="{{ url('/sektor') }}">{{ __('Sektor') }}</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('layanan*') ? 'active' : '' }}" href="{{ url('/layanan') }}">{{ __('Layanan') }}</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('informasi*') ? 'active' : '' }}" href="{{ url('/informasi') }}">{{ __('Informasi') }}</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('kontak*') ? 'active' : '' }}" href="{{ url('/kontak') }}">{{ __('Kontak') }}</a>
          </li>
          <li class="nav-item ms-lg-2 my-2 my-lg-0">
            <a class="navbar-cta-btn d-inline-flex align-items-center justify-content-center gap-2 text-decoration-none" href="{{ !empty($siteSettings['catalog_pdf_url']) ? $siteSettings['catalog_pdf_url'] : asset('catalog.pdf') }}" target="_blank" rel="noopener noreferrer">
              <i data-lucide="file-down"></i> {{ __('Unduh Katalog') }}
            </a>
          </li>
          <li class="nav-item d-none d-lg-flex align-items-center gap-2 ms-lg-2 navbar-utilities">
            <div class="d-inline-flex align-items-center rounded-pill p-1" style="background: rgba(30,30,30,0.06); border: 1px solid rgba(30,30,30,0.08); font-size: 0.74rem; font-weight: 700;" aria-label="Language Switcher">
              <a href="{{ route('locale.switch', 'id') }}" class="text-decoration-none px-2 py-1 rounded-pill {{ $currLocale === 'id' ? 'bg-white text-dark shadow-sm' : 'text-muted' }}" title="Bahasa Indonesia">ID</a>
              <a href="{{ route('locale.switch', 'en') }}" class="text-decoration-none px-2 py-1 rounded-pill {{ $currLocale === 'en' ? 'bg-white text-dark shadow-sm' : 'text-muted' }}" title="English">EN</a>
            </div>

            <a href="{{ route('cart.index') }}" class="nb-icon-btn position-relative text-decoration-none" title="{{ __('Keranjang pengajuan penawaran') }}" aria-label="{{ __('Keranjang pengajuan penawaran') }}">
              <i data-lucide="shopping-cart"></i>
              @php $cartCount = array_sum(array_column(session('cart', []), 'quantity')); @endphp
              <span id="cart-badge-count" class="nav-cart-badge" style="display: {{ $cartCount > 0 ? 'inline-flex' : 'none' }};">
                {{ $cartCount }}
              </span>
            </a>
            <button type="button" id="nav-search-open" class="nb-icon-btn position-relative" title="{{ __('Cari produk (Tekan / atau Ctrl+K)') }}" aria-label="{{ __('Cari produk (Tekan / atau Ctrl+K)') }}" aria-haspopup="dialog" aria-controls="search-overlay">
              <i data-lucide="search"></i>
              <kbd class="nav-search-shortcut-hint" aria-hidden="true">/</kbd>
            </button>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>