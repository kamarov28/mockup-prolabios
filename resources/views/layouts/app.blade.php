<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', $siteSettings['company_name'] ?? 'PT. Prolabios Mitra Analitika')</title>
  <meta name="description" content="@yield('meta_description', $siteSettings['meta_default_description'] ?? 'PROLABIOS Mitra Analitika : Professional, Robust, Offering the best. Distributor alat laboratorium dan instrumen.')">
  <meta name="keywords" content="@yield('meta_keywords', $siteSettings['meta_default_keywords'] ?? 'prolabios, alat laboratorium, mikrobiologi, instrumen lab')">
  <link rel="canonical" href="@yield('canonical', request()->url())">
  <link rel="alternate" hreflang="id" href="{{ request()->fullUrl() }}">
  <link rel="alternate" hreflang="en" href="{{ request()->fullUrl() }}">
  <link rel="alternate" hreflang="x-default" href="{{ request()->fullUrl() }}">
  @if(!empty($siteSettings['google_search_console_id']))
    <meta name="google-site-verification" content="{{ $siteSettings['google_search_console_id'] }}">
  @endif
  @php
      $rawFavicon = trim((string) ($siteSettings['site_favicon'] ?? ''));
      $resolvedFavicon = null;
      if ($rawFavicon !== '') {
          if (str_starts_with($rawFavicon, 'http://') || str_starts_with($rawFavicon, 'https://')) {
              $resolvedFavicon = $rawFavicon;
          } else {
              $relPath = ltrim($rawFavicon, '/');
              if (file_exists(public_path($relPath))) {
                  $resolvedFavicon = asset($relPath);
              }
          }
      }
  @endphp
  <link rel="shortcut icon" href="{{ $resolvedFavicon ?: asset('favicon.ico') }}">
  <link rel="icon" type="image/png" href="{{ $resolvedFavicon ?: asset('images/favicon.png') }}">
  <link rel="apple-touch-icon" href="{{ $resolvedFavicon ?: asset('images/favicon.png') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <!-- Self-Hosted Typography & Critical Asset Preload -->
  <link rel="preload" href="{{ asset('fonts/outfit-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('fonts/dm-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
  @yield('preload')

  <!-- Core App Styles via Vite (Bundled Bootstrap 5 + Icons + Soft Neo-Brutalism) -->
  @vite(['resources/css/style.css', 'resources/css/site.css'])

  @stack('styles')

  <!-- Open Graph / Facebook Metadata -->
  <meta property="og:site_name" content="{{ $siteSettings['company_name'] ?? 'PT. Prolabios Mitra Analitika' }}">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:locale" content="{{ app()->getLocale() === 'en' ? 'en_US' : 'id_ID' }}">
  <meta property="og:url" content="{{ request()->url() }}">
  <meta property="og:title" content="@yield('og_title', 'PROLABIOS | Distributor Media Kultur, Reagen & Instrumen Lab')">
  <meta property="og:description" content="@yield('og_description', 'Distributor resmi media kultur mikrobiologi, reagen kimia analitika, dan instrumen laboratorium dengan jaminan cold-chain serta dokumen lot resmi.')">
  <meta property="og:image" content="@yield('og_image', asset('images/logo-prolabios.png'))">

  <!-- Twitter Card Metadata -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:url" content="{{ request()->url() }}">
  <meta name="twitter:title" content="@yield('og_title', 'PROLABIOS | Distributor Media Kultur, Reagen & Instrumen Lab')">
  <meta name="twitter:description" content="@yield('og_description', 'Distributor resmi media kultur mikrobiologi, reagen kimia analitika, dan instrumen laboratorium dengan jaminan cold-chain serta dokumen lot resmi.')">
  <meta name="twitter:image" content="@yield('og_image', asset('images/logo-prolabios.png'))">

  <!-- Google Analytics 4 / GTM (If configured via .env or SiteSettings) -->
  @php
    $gaId = config('services.google_analytics_id') ?: ($siteSettings['google_analytics_id'] ?? null);
    $gtmId = config('services.google_tag_manager_id') ?: ($siteSettings['google_tag_manager_id'] ?? null);
  @endphp
  @if(!empty($gaId))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}" @nonce></script>
    <script @nonce>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '{{ $gaId }}');
    </script>
  @endif
  @if(!empty($gtmId))
    <script @nonce>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','{{ $gtmId }}');</script>
  @endif
</head>
<body class="@yield('body_class', request()->is('/') ? 'page-home' : '')">
  @if(!empty($gtmId))
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  @endif

  <!-- Header / Navigation -->
  @include('layouts.partials.navbar')

  <main>
    @yield('content')
  </main>

  <!-- Corporate Footer -->
  @include('layouts.partials.footer')

  <!-- Cookie Consent Notice -->
  @include('layouts.partials.cookie-consent')

  <!-- Core App Scripts (Bundled Bootstrap 5 + SweetAlert2 + Site Behaviors) -->
  @vite(['resources/js/app.js'])

  @if(session('success') || session('error') || session('info'))
    <script @nonce>
      document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swal === 'undefined') return;

        const Toast = Swal.mixin({
          toast: true,
          position: 'top-end',
          showConfirmButton: false,
          timer: 4000,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
          }
        });

        @if(session('success'))
          Toast.fire({ icon: 'success', title: @js(session('success')) });
        @endif
        @if(session('error'))
          Toast.fire({ icon: 'error', title: @js(session('error')) });
        @endif
        @if(session('info'))
          Toast.fire({ icon: 'info', title: @js(session('info')) });
        @endif
      });
    </script>
  @endif

  @stack('scripts')

  <!-- Global Search Overlay & Scroll-to-top Button -->
  @include('layouts.partials.search-modal')
</body>
</html>
