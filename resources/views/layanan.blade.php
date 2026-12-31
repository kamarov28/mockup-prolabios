@extends('layouts.app')

@section('title', 'Layanan Kami | PROLABIOS')
@section('canonical', url('/layanan'))
@section('meta_description', 'Layanan purna jual, pemeliharaan instrumen analitika, kalibrasi internal, perancangan layout lab berstandar ISO/GLP, dan pelatihan terakreditasi prinsipal PT Prolabios Mitra Analitika.')

@section('content')
  <x-subpage-hero
    badge='<i data-lucide="settings" class="me-1"></i> LAYANAN TEKNIS'
    :title="$siteSettings['services_title'] ?? 'Layanan Purna Jual & Rekayasa Laboratorium'"
    :subtitle="$siteSettings['services_subtitle'] ?? 'Solusi komprehensif mulai dari pemeliharaan instrumen, kalibrasi internal, perancangan layout lab berstandar ISO/GLP, hingga pelatihan terakreditasi prinsipal.'"
  />

  <!-- Layanan Content -->
  <section class="section-spacious nb-section" id="service-nav">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-start">

        <!-- Sidebar / Navigation -->
        <div class="col-12 col-lg-4 order-2 order-lg-1">
          @php $activeService = request()->get('s') ?? 'maintenance'; @endphp

          <div class="card p-4 mb-4">
            <h3 class="profil-sidebar-title"><i data-lucide="list-tree" class="me-2"></i>{{ __('Pilih Layanan') }}</h3>
            <nav class="layanan-sidebar-nav d-flex flex-column gap-2">
              <a href="{{ url('/layanan') }}?s=maintenance#service-nav" class="layanan-sidebar-link d-flex align-items-center {{ $activeService == 'maintenance' ? 'is-active' : '' }}">
                <span><i data-lucide="wrench" class="text-danger me-2"></i>{{ __('Perawatan & Perbaikan') }}</span>
              </a>
              <a href="{{ url('/layanan') }}?s=labdesign#service-nav" class="layanan-sidebar-link d-flex align-items-center {{ $activeService == 'labdesign' ? 'is-active' : '' }}">
                <span><i data-lucide="building" class="text-primary me-2"></i>{{ __('Desain & Pembangunan Lab') }}</span>
              </a>
              <a href="{{ url('/layanan') }}?s=consultation#service-nav" class="layanan-sidebar-link d-flex align-items-center {{ $activeService == 'consultation' ? 'is-active' : '' }}">
                <span><i data-lucide="graduation-cap" class="text-success me-2"></i>{{ __('Konsultasi & Pelatihan') }}</span>
              </a>
            </nav>
          </div>

          <div class="profil-trust-box d-none d-md-block">
            <h3 class="profil-sidebar-title"><i data-lucide="headphones" class="me-2"></i>{{ __('Hubungi Tim Teknis') }}</h3>
            <p style="font-size: 0.88rem; color: #374151; margin-bottom: 20px; line-height: 1.6;">{{ __('Ajukan permintaan servis rutin, instalasi baru, atau konsultasi instrumen bersama konsultan kami.') }}</p>
            <a href="{{ url('/kontak') }}" class="nb-btn nb-btn-primary d-flex justify-content-center mb-3">
              {{ __('Formulir Kontak') }} <i data-lucide="arrow-right" class="ms-2"></i>
            </a>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone_marketing'] ?? '02138741447') }}" class="profil-social-link justify-content-center"><i data-lucide="phone" class="me-2"></i> {{ $siteSettings['contact_phone_marketing'] ?? '021-3874-1447' }}</a>
          </div>
        </div>

        <!-- Main Content -->
        <div class="col-12 col-lg-8 order-1 order-lg-2">

          <!-- Mobile Horizontal Service Pill Bar (d-lg-none) -->
          <div class="d-lg-none mb-4 pb-1" id="service-mobile-nav">
            <span class="text-muted small d-block mb-2 fw-semibold" style="font-size: 0.76rem; letter-spacing: 0.5px; text-transform: uppercase;">
              <i data-lucide="list-tree" class="me-1" style="width: 14px; height: 14px;"></i> {{ __('Pilih Layanan Teknis:') }}
            </span>
            <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 pe-3 mobile-pill-scroll">
              <a href="{{ url('/layanan') }}?s=maintenance#service-nav" class="nb-btn {{ $activeService == 'maintenance' ? 'nb-btn-primary text-white' : 'bg-white text-dark' }} text-nowrap py-2 px-3" style="font-size: 0.82rem; border-radius: 20px; flex-shrink: 0; border: 1px solid {{ $activeService == 'maintenance' ? 'var(--nb-primary)' : '#CBD5E1' }} !important; box-shadow: 0 1px 2px rgba(0,0,0,0.04);">
                <i data-lucide="wrench" class="me-1" style="width: 14px; height: 14px;"></i> {{ __('Perawatan & Servis') }}
              </a>
              <a href="{{ url('/layanan') }}?s=labdesign#service-nav" class="nb-btn {{ $activeService == 'labdesign' ? 'nb-btn-primary text-white' : 'bg-white text-dark' }} text-nowrap py-2 px-3" style="font-size: 0.82rem; border-radius: 20px; flex-shrink: 0; border: 1px solid {{ $activeService == 'labdesign' ? 'var(--nb-primary)' : '#CBD5E1' }} !important; box-shadow: 0 1px 2px rgba(0,0,0,0.04);">
                <i data-lucide="building" class="me-1" style="width: 14px; height: 14px;"></i> {{ __('Desain Lab') }}
              </a>
              <a href="{{ url('/layanan') }}?s=consultation#service-nav" class="nb-btn {{ $activeService == 'consultation' ? 'nb-btn-primary text-white' : 'bg-white text-dark' }} text-nowrap py-2 px-3" style="font-size: 0.82rem; border-radius: 20px; flex-shrink: 0; border: 1px solid {{ $activeService == 'consultation' ? 'var(--nb-primary)' : '#CBD5E1' }} !important; box-shadow: 0 1px 2px rgba(0,0,0,0.04);">
                <i data-lucide="graduation-cap" class="me-1" style="width: 14px; height: 14px;"></i> {{ __('Konsultasi & Pelatihan') }}
              </a>
            </div>
          </div>

          <!-- Service Block: Maintenance & Repair -->
          <div id="service-content-maintenance" class="service-content-block {{ $activeService == 'maintenance' ? '' : 'd-none' }}">
            <div class="profil-hero-img mb-4">
              @php $s1Img = $siteSettings['services_s1_image'] ?? 'https://images.unsplash.com/photo-1581093588401-fbb62a02f120?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'; @endphp<img src="{{ str_starts_with($s1Img, 'http') ? $s1Img : asset(ltrim($s1Img, '/')) }}" alt="Layanan Perawatan" class="w-100" width="1200" height="675" loading="lazy" decoding="async">
            </div>
            <span class="profil-section-label"><i data-lucide="wrench" class="me-1"></i> {{ __('Layanan 01') }}</span>
            <h2 class="profil-section-title">{{ $siteSettings['services_s1_title'] ?? 'Perawatan & Perbaikan Instrumen' }}</h2>
            <p class="profil-body-text">{!! \App\Helpers\HtmlSanitizer::clean($siteSettings['services_s1_desc'] ?? 'Layanan purna jual teknis untuk menjaga presisi alat analitika dan memperpanjang masa pakai instrumen lab Anda. Didukung teknisi bersertifikat pabrikan dengan suku cadang orisinal.') !!}</p>

            <div class="row g-3 mt-3">
              <div class="col-md-4">
                <div class="layanan-feature-card">
                  <div class="profil-stat-num mb-2"><i data-lucide="shield-check"></i></div>
                  <h3 class="layanan-feature-title">{{ $siteSettings['services_s1_f1_title'] ?? 'Pemeliharaan Preventif' }}</h3>
                  <p class="profil-body-text mb-0" style="font-size: 0.88rem;">{{ $siteSettings['services_s1_f1_desc'] ?? 'Pembersihan, lubrikasi, dan penggantian komponen habis pakai terencana untuk mencegah downtime mendadak.' }}</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="layanan-feature-card">
                  <div class="profil-stat-num mb-2"><i data-lucide="settings"></i></div>
                  <h3 class="layanan-feature-title">{{ $siteSettings['services_s1_f2_title'] ?? 'Troubleshooting Cepat' }}</h3>
                  <p class="profil-body-text mb-0" style="font-size: 0.88rem;">{{ $siteSettings['services_s1_f2_desc'] ?? 'Diagnosa masalah elektrikal & mekanikal cepat menggunakan 100% suku cadang orisinal prinsipal.' }}</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="layanan-feature-card">
                  <div class="profil-stat-num mb-2"><i data-lucide="gauge"></i></div>
                  <h3 class="layanan-feature-title">{{ $siteSettings['services_s1_f3_title'] ?? 'Verifikasi & Kalibrasi' }}</h3>
                  <p class="profil-body-text mb-0" style="font-size: 0.88rem;">{{ $siteSettings['services_s1_f3_desc'] ?? 'Pengujian akurasi berkala berstandar baku mutu agar hasil analisis pengujian lab Anda selalu valid.' }}</p>
                </div>
              </div>
            </div>

            <div class="layanan-cta-strip mt-5">
              <h3 class="layanan-cta-title">{{ $siteSettings['services_s1_cta_title'] ?? 'Jadwalkan Kunjungan Teknisi' }}</h3>
              <p class="profil-body-text mb-4">{{ $siteSettings['services_s1_cta_desc'] ?? 'Mengalami kendala pada instrumen analitika atau alat ukur Anda? Tim servis kami siap melakukan inspeksi langsung ke fasilitas Anda.' }}</p>
              <a href="{{ url('/kontak') }}?subjek=service" class="nb-btn nb-btn-primary">
                {{ __('Formulir Permintaan Servis') }} <i data-lucide="arrow-right" class="ms-1"></i>
              </a>
            </div>
          </div>

          <!-- Service Block: Lab Design & Build -->
          <div id="service-content-labdesign" class="service-content-block {{ $activeService == 'labdesign' ? '' : 'd-none' }}">
            <div class="profil-hero-img mb-4">
              @php $s2Img = $siteSettings['services_s2_image'] ?? 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'; @endphp<img src="{{ str_starts_with($s2Img, 'http') ? $s2Img : asset(ltrim($s2Img, '/')) }}" alt="Lab Design & Build" class="w-100" width="1200" height="675" loading="lazy" decoding="async">
            </div>
            <span class="profil-section-label"><i data-lucide="layout" class="me-1"></i> {{ __('Layanan 02') }}</span>
            <h2 class="profil-section-title">{{ $siteSettings['services_s2_title'] ?? 'Desain & Pembangunan Laboratorium' }}</h2>
            <p class="profil-body-text">{!! \App\Helpers\HtmlSanitizer::clean($siteSettings['services_s2_desc'] ?? 'Kami merancang dan merealisasikan laboratorium modern yang memenuhi standar K3, alur kerja efisien, serta regulasi nasional dan internasional (ISO 17025 / GLP). Tim ahli kami mendampingi dari tahap blueprint hingga commissioning.') !!}</p>

            <div class="row g-3 mt-3">
              <div class="col-md-4">
                <div class="layanan-feature-card">
                  <div class="profil-stat-num mb-2"><i data-lucide="layout-grid"></i></div>
                  <h3 class="layanan-feature-title">{{ $siteSettings['services_s2_f1_title'] ?? 'Layout & Ergonomi' }}</h3>
                  <p class="profil-body-text mb-0" style="font-size: 0.88rem;">{{ $siteSettings['services_s2_f1_desc'] ?? 'Penataan meja lab anti-kimia, lemari asam (fume hood), biosafety cabinet, dan sirkulasi udara bertekanan.' }}</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="layanan-feature-card">
                  <div class="profil-stat-num mb-2"><i data-lucide="badge-check"></i></div>
                  <h3 class="layanan-feature-title">{{ $siteSettings['services_s2_f2_title'] ?? 'Kepatuhan Regulasi' }}</h3>
                  <p class="profil-body-text mb-0" style="font-size: 0.88rem;">{{ $siteSettings['services_s2_f2_desc'] ?? 'Memastikan rancangan fasilitas lab Anda lolos audit standar K3, ISO 17025, dan regulasi dinas lingkungan.' }}</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="layanan-feature-card">
                  <div class="profil-stat-num mb-2"><i data-lucide="picture-in-picture"></i></div>
                  <h3 class="layanan-feature-title">{{ $siteSettings['services_s2_f3_title'] ?? 'Instalasi Utilitas Lab' }}</h3>
                  <p class="profil-body-text mb-0" style="font-size: 0.88rem;">{{ $siteSettings['services_s2_f3_desc'] ?? 'Pemasangan instalasi gas murni (high purity), sistem suplai listrik stabil terisolasi, dan saluran netralisasi limbah.' }}</p>
                </div>
              </div>
            </div>

            <div class="layanan-cta-strip mt-5">
              <h3 class="layanan-cta-title">{{ $siteSettings['services_s2_cta_title'] ?? 'Mulai Rencana Pengembangan Lab Anda' }}</h3>
              <p class="profil-body-text mb-4">{{ $siteSettings['services_s2_cta_desc'] ?? 'Konsultasikan kebutuhan ekspansi atau renovasi laboratorium Anda bersama konsultan arsitektur lab kami.' }}</p>
              <a href="{{ url('/kontak') }}?subjek=labdesign" class="nb-btn nb-btn-primary">
                {{ __('Konsultasi Desain Lab') }} <i data-lucide="arrow-right" class="ms-1"></i>
              </a>
            </div>
          </div>

          <!-- Service Block: Consultation & Training -->
          <div id="service-content-consultation" class="service-content-block {{ $activeService == 'consultation' ? '' : 'd-none' }}">
            <div class="profil-hero-img mb-4">
              @php $s3Img = $siteSettings['services_s3_image'] ?? 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'; @endphp<img src="{{ str_starts_with($s3Img, 'http') ? $s3Img : asset(ltrim($s3Img, '/')) }}" alt="Konsultasi &amp; Pelatihan" class="w-100" width="1200" height="675" loading="lazy" decoding="async">
            </div>
            <span class="profil-section-label"><i data-lucide="graduation-cap" class="me-1"></i> {{ __('Layanan 03') }}</span>
            <h2 class="profil-section-title">{{ $siteSettings['services_s3_title'] ?? 'Konsultasi Metode & Pelatihan Analis' }}</h2>
            <p class="profil-body-text">{!! \App\Helpers\HtmlSanitizer::clean($siteSettings['services_s3_desc'] ?? 'Tingkatkan kompetensi analis laboratorium Anda melalui pelatihan pengoperasian instrumen, interpretasi data spektrum/kromatografi, serta optimasi pemilihan metode uji analitika.') !!}</p>

            <div class="row g-3 mt-3">
              <div class="col-md-4">
                <div class="layanan-feature-card">
                  <div class="profil-stat-num mb-2"><i data-lucide="users"></i></div>
                  <h3 class="layanan-feature-title">{{ $siteSettings['services_s3_f1_title'] ?? 'Pelatihan Alat Baru' }}</h3>
                  <p class="profil-body-text mb-0" style="font-size: 0.88rem;">{{ $siteSettings['services_s3_f1_desc'] ?? 'Sesi workshop langsung (hands-on) di lokasi fasilitas Anda dipandu oleh spesialis aplikasi instrumen.' }}</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="layanan-feature-card">
                  <div class="profil-stat-num mb-2"><i data-lucide="sliders"></i></div>
                  <h3 class="layanan-feature-title">{{ $siteSettings['services_s3_f2_title'] ?? 'Optimasi Metode Uji' }}</h3>
                  <p class="profil-body-text mb-0" style="font-size: 0.88rem;">{{ $siteSettings['services_s3_f2_desc'] ?? 'Panduan pemilihan reagen dan parameter pengujian untuk efisiensi biaya serta akurasi hasil analisis.' }}</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="layanan-feature-card">
                  <div class="profil-stat-num mb-2"><i data-lucide="file-check"></i></div>
                  <h3 class="layanan-feature-title">{{ $siteSettings['services_s3_f3_title'] ?? 'Jaminan Mutu (QA/QC)' }}</h3>
                  <p class="profil-body-text mb-0" style="font-size: 0.88rem;">{{ $siteSettings['services_s3_f3_desc'] ?? 'Pendampingan standarisasi SOP, logbook instrumen, dan penyiapan berkas verifikasi harian.' }}</p>
                </div>
              </div>
            </div>

            <div class="layanan-cta-strip mt-5">
              <h3 class="layanan-cta-title">{{ $siteSettings['services_s3_cta_title'] ?? 'Butuh Sesi Pelatihan In-House?' }}</h3>
              <p class="profil-body-text mb-4">{{ $siteSettings['services_s3_cta_desc'] ?? 'Ajukan workshop spesifik sesuai jenis instrumen dan modul yang ingin didalami oleh tim laboratorium Anda.' }}</p>
              <a href="{{ url('/kontak') }}?subjek=consultation" class="nb-btn nb-btn-primary">
                {{ __('Hubungi Tim Pelatihan') }} <i data-lucide="arrow-right" class="ms-1"></i>
              </a>
            </div>
          </div>

          <!-- Mobile-only CTA Box -->
          <div class="profil-trust-box d-md-none mt-5">
            <h3 class="profil-sidebar-title"><i data-lucide="headphones" class="me-2"></i>{{ __('Hubungi Kami') }}</h3>
            <p style="font-size: 0.88rem; color: #374151; margin-bottom: 20px; line-height: 1.6;">{{ __('Ajukan permintaan perbaikan atau konsultasi instrumen melalui saluran kontak resmi kami.') }}</p>
            <a href="{{ url('/kontak') }}" class="nb-btn nb-btn-primary w-100 justify-content-center mb-3">
              {{ __('Formulir Kontak') }} <i data-lucide="arrow-right" class="ms-2"></i>
            </a>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone_marketing'] ?? '02138741447') }}" class="profil-social-link justify-content-center"><i data-lucide="phone" class="me-2"></i> {{ $siteSettings['contact_phone_marketing'] ?? '021-3874-1447' }}</a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
