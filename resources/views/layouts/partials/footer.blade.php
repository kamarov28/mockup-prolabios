<!-- Corporate Footer (Apple-style Minimal & Clean) -->
<footer class="site-footer mt-auto">
  <div class="container py-5">
    <div class="row g-4 mb-4">

      <!-- Col 1: Brand & Identity -->
      <div class="col-lg-4 col-md-6 col-12 pe-lg-4">
        <div class="mb-3">
          <a href="{{ url('/') }}" class="footer-logo-link" aria-label="{{ $siteSettings['company_name'] ?? 'Prolabios' }} Beranda">
            <img src="{{ !empty($siteSettings['site_logo']) ? $siteSettings['site_logo'] : asset('images/logo-prolabios.png') }}" alt="{{ $siteSettings['company_name'] ?? 'Prolabios' }}" width="160" height="40" style="width: auto; height: 40px;" class="footer-logo" loading="lazy" decoding="async">
          </a>
        </div>
        <p class="footer-company-name mb-1">
          {{ strtoupper($siteSettings['company_name'] ?? 'PT PROLABIOS MITRA ANALITIKA') }}
        </p>
        <p class="footer-address mb-3">
          {!! nl2br(e($siteSettings['contact_address'] ?? 'GRGC+V7V, Jl. KSR Dadi Kusmayadi, Tengah, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16914')) !!}
        </p>
        <x-social-links variant="pills" class="mb-3" />
      </div>

      <!-- Col 2: Katalog & Solusi -->
      <div class="col-lg-2 col-md-3 col-6">
        <h3 class="footer-section-title">{{ __('Katalog & Solusi') }}</h3>
        <ul class="list-unstyled footer-nav-list">
          <li><a href="{{ url('/produk') }}">{{ __('Katalog Produk') }}</a></li>
          <li><a href="{{ url('/sektor') }}">{{ __('Sektor Industri') }}</a></li>
          <li><a href="{{ url('/layanan') }}">{{ __('Layanan Teknis') }}</a></li>
          <li><a href="{{ route('newsletter.signup') }}">{{ __('Buletin Sektor') }}</a></li>
          <li><a href="{{ url('/cart') }}">{{ __('Pengajuan RFQ') }}</a></li>
        </ul>
      </div>

      <!-- Col 3: Perusahaan -->
      <div class="col-lg-2 col-md-3 col-6">
        <h3 class="footer-section-title">{{ __('Perusahaan') }}</h3>
        <ul class="list-unstyled footer-nav-list">
          <li><a href="{{ url('/profil') }}">{{ __('Tentang Kami') }}</a></li>
          <li><a href="{{ url('/profil') }}#visi-misi">{{ __('Visi & Misi') }}</a></li>
          <li><a href="{{ url('/informasi') }}">{{ __('Berita & Riset') }}</a></li>
          <li><a href="{{ url('/kontak') }}">{{ __('Hubungi Kami') }}</a></li>
        </ul>
      </div>

      <!-- Col 4: Hubungi Kami & Penawaran -->
      <div class="col-lg-4 col-md-6 col-12 ps-lg-4">
        <h3 class="footer-section-title">{{ __('Layanan Pelanggan') }}</h3>
        <ul class="list-unstyled footer-nav-list footer-contact-info">
          <li>
            <span class="info-label">{{ __('Marketing') }}</span>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone_marketing'] ?? '021-3874-1447') }}">{{ $siteSettings['contact_phone_marketing'] ?? '021-3874-1447' }}</a>
          </li>
          <li>
            <span class="info-label">{{ __('Keuangan') }}</span>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone_finance'] ?? '021-8792-9433') }}">{{ $siteSettings['contact_phone_finance'] ?? '021-8792-9433' }}</a>
          </li>
          <li>
            <span class="info-label">{{ __('Email Resmi') }}</span>
            <a href="mailto:{{ $siteSettings['contact_email'] ?? 'marketing@prolabios.com' }}">{{ $siteSettings['contact_email'] ?? 'marketing@prolabios.com' }}</a>
          </li>
          <li>
            <span class="info-label">{{ __('Jam Kerja') }}</span>
            <span>{{ $siteSettings['operational_hours'] ?? 'Senin – Jumat : 08.00 – 17.00 WIB' }}</span>
          </li>
        </ul>
      </div>

    </div>

    <!-- Legal & Copyright Bar -->
    <div class="footer-bottom-bar pt-4 mt-2">
      <div class="row align-items-center gy-2">
        <div class="col-md-6 col-12">
          <p class="mb-0 footer-copy-text">&copy; {{ date('Y') }} PT Prolabios Mitra Analitika. {{ __('Hak cipta dilindungi.') }}</p>
        </div>
        <div class="col-md-6 col-12 text-md-end">
          <div class="footer-legal-links d-inline-flex flex-wrap align-items-center gap-3">
            <a href="{{ url('/legal?tab=privacy') }}">{{ __('Kebijakan Privasi') }}</a>
            <span class="sep" aria-hidden="true">&bull;</span>
            <a href="{{ url('/legal?tab=terms') }}">{{ __('Syarat & Ketentuan') }}</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>
