<!-- B2B Cookie Consent Notice (UU PDP & GDPR Compliance) -->
<div id="cookieConsentBanner" class="cookie-consent-banner position-fixed" style="display: none;">
  <div style="padding: 18px 20px;">

    <div class="d-flex align-items-center gap-2 mb-2">
      <i data-lucide="shield-check" style="color: #A6171C; font-size: 1.25rem;"></i>
      <span class="fw-bold" style="font-family: var(--font-headline, 'IBM Plex Sans', sans-serif); font-size: 0.95rem; color: #111827; letter-spacing: -0.01em;">{{ __('Privasi & Penggunaan Cookie') }}</span>
    </div>

    <p class="mb-3" style="font-size: 0.84rem; line-height: 1.55; color: #4B5563;">
      {{ __('Kami menggunakan cookie untuk memastikan navigasi katalog instrumen dan reagen lab berjalan optimal serta memproses permintaan penawaran Anda sesuai UU No. 27 Tahun 2022 (UU PDP).') }}
    </p>

    <div class="d-flex align-items-center justify-content-between gap-3 pt-2" style="border-top: 1px solid #E5E7EB;">
      <a href="{{ route('privacy') }}" style="font-size: 0.82rem; color: #A6171C; font-weight: 600; text-decoration: underline;">
        {{ __('Pelajari Selengkapnya') }}
      </a>
      <button id="acceptCookieConsentBtn" type="button" class="nb-btn nb-btn-primary" style="font-size: 0.78rem; padding: 6px 14px; font-weight: 700;">
        {{ __('Saya Mengerti') }}
      </button>
    </div>

  </div>
</div>
