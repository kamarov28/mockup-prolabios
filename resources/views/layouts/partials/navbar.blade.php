<style>
.lang-capsule-switch {
position: relative;
display: inline-flex;
align-items: center;
justify-content: space-between;
width: 68px;
height: 30px;
padding: 2px;
border-radius: 9999px;
background: rgba(30, 30, 30, 0.08);
border: 1px solid rgba(30, 30, 30, 0.10);
cursor: pointer;
user-select: none;
vertical-align: middle;
transition: background-color 0.2s ease, border-color 0.2s ease;
}
.lang-capsule-switch:hover {
background: rgba(30, 30, 30, 0.13);
}
.lang-capsule-switch__label {
position: relative;
z-index: 1;
flex: 1;
font-size: 0.72rem;
font-weight: 700;
line-height: 1;
text-align: center;
color: rgba(30, 30, 30, 0.55);
pointer-events: none;
}
.lang-capsule-switch__thumb {
position: absolute;
z-index: 2;
top: 2px;
left: 2px;
width: 31px;
height: 24px;
border-radius: 9999px;
background: #ffffff;
color: #111827;
font-size: 0.72rem;
font-weight: 700;
display: inline-flex;
align-items: center;
justify-content: center;
box-shadow: 0 1px 4px rgba(0, 0, 0, 0.16);
transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
pointer-events: none;
}
.lang-capsule-switch[data-locale="en"] .lang-capsule-switch__thumb {
transform: translateX(31px);
}
@media (max-width: 991.98px) {
  .navbar > .container-fluid {
    flex-wrap: nowrap;
    gap: 0.5rem;
  }
  .navbar .navbar-brand {
    min-width: 0;
    flex: 1 1 auto;
    margin-right: 0;
    padding-top: 0;
    padding-bottom: 0;
    overflow: hidden;
  }
  .navbar .navbar-brand img {
    height: 38px;
    max-height: 38px;
    max-width: 100%;
    width: auto;
    object-fit: contain;
    display: block;
  }
}
@media (max-width: 420px) {
  .navbar .navbar-brand img {
    height: 32px;
    max-height: 32px;
  }
  .lang-capsule-switch {
    width: 56px;
    height: 28px;
  }
  .lang-capsule-switch__thumb {
    width: 25px;
    height: 22px;
    font-size: 0.66rem;
  }
  .lang-capsule-switch__label {
    font-size: 0.66rem;
  }
  .lang-capsule-switch[data-locale="en"] .lang-capsule-switch__thumb {
    transform: translateX(25px);
  }
}
</style>
<!-- Header / Navigation -->
<nav class="navbar navbar-expand-lg navbar-light py-2 py-lg-2.5">
  <div class="container-fluid px-3 px-lg-4">
      <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
        <img src="{{ !empty($siteSettings['site_logo']) ? $siteSettings['site_logo'] : asset('images/logo-prolabios.png') }}" alt="{{ $siteSettings['company_name'] ?? 'Prolabios' }}" height="60" width="auto" decoding="async" fetchpriority="high">
      </a>

    <!-- Mobile Actions (Language Switcher, Cart, Search, and Hamburger Navigation) -->
    <div class="d-flex align-items-center gap-1 gap-sm-2 ms-auto d-lg-none flex-shrink-0">
      @php
        $cartCount = array_sum(array_column(session('cart', []), 'quantity'));
        $currLocale = app()->getLocale();
        $nextLocale = $currLocale === 'en' ? 'id' : 'en';
      @endphp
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
          <li class="nav-item d-flex d-lg-none align-items-center justify-content-between pt-3 mt-2 border-top">
            <span class="small fw-semibold text-muted">{{ __('Bahasa') }}</span>
            <button
              type="button"
              class="lang-capsule-switch js-lang-switch"
              data-locale="{{ $currLocale }}"
              data-id-url="{{ route('locale.switch', 'id') }}"
              data-en-url="{{ route('locale.switch', 'en') }}"
              data-toggle-url="{{ route('locale.switch', $nextLocale) }}"
              aria-label="Language Switcher"
              aria-pressed="{{ $currLocale === 'en' ? 'true' : 'false' }}"
              title="Bahasa Indonesia / English"
            >
              <span class="lang-capsule-switch__thumb" aria-hidden="true">{{ strtoupper($currLocale) }}</span>
              <span class="lang-capsule-switch__label">ID</span>
              <span class="lang-capsule-switch__label">EN</span>
            </button>
          </li>
          <li class="nav-item d-none d-lg-flex align-items-center gap-2 ms-lg-2 navbar-utilities">
            @php
              $currLocale = app()->getLocale();
              $nextLocale = $currLocale === 'en' ? 'id' : 'en';
            @endphp
            <button
              type="button"
              class="lang-capsule-switch js-lang-switch"
              data-locale="{{ $currLocale }}"
              data-id-url="{{ route('locale.switch', 'id') }}"
              data-en-url="{{ route('locale.switch', 'en') }}"
              data-toggle-url="{{ route('locale.switch', $nextLocale) }}"
              aria-label="Language Switcher"
              aria-pressed="{{ $currLocale === 'en' ? 'true' : 'false' }}"
              title="Bahasa Indonesia / English"
            >
              <span class="lang-capsule-switch__thumb" aria-hidden="true">{{ strtoupper($currLocale) }}</span>
              <span class="lang-capsule-switch__label">ID</span>
              <span class="lang-capsule-switch__label">EN</span>
            </button>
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
<script @nonce>
(function() {
if (window.__prolabiosLangSwitchBound) return;
window.__prolabiosLangSwitchBound = true;

document.addEventListener('click', function(e) {
  const target = e.target instanceof Element ? e.target : null;
  const btn = target ? target.closest('.js-lang-switch') : null;
  if (!btn) return;

  const current = btn.getAttribute('data-locale') || 'id';
  const rect = btn.getBoundingClientRect();
  const clickX = e.clientX - rect.left;
  const isRightSide = rect.width > 0 && clickX >= rect.width / 2;

  let targetLocale = current === 'en' ? 'id' : 'en';
  if (rect.width > 0) {
    targetLocale = isRightSide ? 'en' : 'id';
    if (targetLocale === current) {
      targetLocale = current === 'en' ? 'id' : 'en';
    }
  }

  const nextUrl = targetLocale === 'en'
    ? btn.getAttribute('data-en-url')
    : btn.getAttribute('data-id-url');

  btn.setAttribute('data-locale', targetLocale);
  btn.setAttribute('aria-pressed', targetLocale === 'en' ? 'true' : 'false');
  const thumb = btn.querySelector('.lang-capsule-switch__thumb');
  if (thumb) thumb.textContent = targetLocale.toUpperCase();

  if (nextUrl) {
    window.location.href = nextUrl;
  }
});
})();
</script>
