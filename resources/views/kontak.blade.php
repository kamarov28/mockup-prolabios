@extends('layouts.app')

@section('title', 'Kontak | PROLABIOS')
@section('canonical', url('/kontak'))
@section('meta_description', 'Hubungi kantor resmi PT Prolabios Mitra Analitika melalui telepon (021-3874-1447, 021-8792-9433) atau email (marketing@prolabios.com) untuk konsultasi instrumen dan reagen lab.')

@section('content')
  <x-subpage-hero
    badge='<i data-lucide="message-square" class="me-1"></i> HUBUNGI KAMI'
    :title="$siteSettings['contact_title'] ?? 'Kontak & Layanan Pelanggan'"
    :subtitle="$siteSettings['contact_subtitle'] ?? 'Hubungi tim Prolabios untuk pertanyaan umum, konsultasi teknis pengujian laboratorium, atau permintaan perbaikan dan kalibrasi instrumen.'"
  />

  <!-- Contact Content -->
  <section class="section-spacious nb-section">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-start">

        <!-- Contact Info Sidebar -->
        <div class="col-12 col-lg-4 order-2 order-lg-1">

          <div class="kontak-info-block">
            <div class="kontak-info-icon"><i data-lucide="map-pin"></i></div>
            <h3 class="kontak-info-title">{{ __('Alamat Kantor') }}</h3>
            <p class="profil-body-text mb-0">{!! nl2br(e($siteSettings['contact_address'] ?? 'GRGC+V7V, Jl. KSR Dadi Kusmayadi, Tengah, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16914')) !!}</p>
          </div>

          <div class="kontak-info-block">
            <div class="kontak-info-icon"><i data-lucide="phone"></i></div>
            <h3 class="kontak-info-title">{{ __('Telepon Kantor') }}</h3>
            <p class="profil-body-text mb-1"><strong style="color: var(--nb-muted); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Marketing & Sales:') }}</strong></p>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone_marketing'] ?? '021-3874-1447') }}" class="kontak-info-link">{{ $siteSettings['contact_phone_marketing'] ?? '021-3874-1447' }}</a>
            <p class="profil-body-text mt-3 mb-1"><strong style="color: var(--nb-muted); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Keuangan & Gudang:') }}</strong></p>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone_finance'] ?? '021-8792-9433') }}" class="kontak-info-link">{{ $siteSettings['contact_phone_finance'] ?? '021-8792-9433' }}</a>
          </div>

          <div class="kontak-info-block">
            <div class="kontak-info-icon"><i data-lucide="mail"></i></div>
            <h3 class="kontak-info-title">{{ __('Email Resmi') }}</h3>
            <a href="mailto:{{ $siteSettings['contact_email'] ?? 'marketing@prolabios.com' }}" class="kontak-info-link">{{ $siteSettings['contact_email'] ?? 'marketing@prolabios.com' }}</a>
          </div>

          <div class="kontak-info-block">
            <div class="kontak-info-icon"><i data-lucide="clock"></i></div>
            <h3 class="kontak-info-title">{{ __('Jam Operasional') }}</h3>
            <p class="profil-body-text mb-0">{{ $siteSettings['operational_hours'] ?? 'Senin &ndash; Jumat: 08.00 &ndash; 17.00 WIB' }}</p>
          </div>

        </div>

        <!-- Contact Form -->
        <div class="col-12 col-lg-8 order-1 order-lg-2">
          <div class="card p-4 p-md-5">
            <h2 class="profil-section-title mb-3">{{ $siteSettings['contact_form_title'] ?? 'Kirim Pesan & Pertanyaan' }}</h2>

            {{-- RFQ Redirection Notice --}}
            <div class="mb-4 px-3 py-2.5 d-flex align-items-center gap-2 rounded-2" style="background: rgba(166, 23, 28, 0.05); border: 1px solid rgba(166, 23, 28, 0.15); font-size: 0.84rem; color: var(--nb-ink);">
              <i data-lucide="info" style="width: 16px; height: 16px; color: var(--nb-primary);" class="flex-shrink-0"></i>
              <span>{{ $siteSettings['contact_rfq_notice'] ?? 'Untuk permintaan penawaran harga resmi institusi (RFQ), ajukan langsung melalui Katalog Produk.' }} <a href="{{ url('/produk') }}" class="fw-semibold text-decoration-underline ms-1" style="color: var(--nb-primary);">Buka Katalog &rarr;</a></span>
            </div>

            <form id="contactForm" class="contact-form" action="{{ route('contact.submit', [], false) }}" method="POST" data-recaptcha-key="{{ config('services.recaptcha.site_key') ?? '' }}">
              @csrf
              {{-- Anti-Bot Honeypot Field --}}
              <div style="display:none !important; position:absolute; left:-9999px;" aria-hidden="true">
                <label for="_hp_website">Leave this field blank</label>
                <input type="text" name="_hp_website" id="_hp_website" tabindex="-1" autocomplete="off" value="">
              </div>

              {{-- reCAPTCHA v3 Token --}}
              <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response-contact">

              <div class="row g-3 g-md-4">
                <div class="col-md-6">
                  <label for="nama" class="kontak-form-label">Nama Lengkap <span class="text-danger">*</span></label>
                  <input type="text" class="form-control kontak-form-input" id="nama" name="nama" required placeholder="{{ __('Contoh: Budi Santoso') }}">
                </div>
                <div class="col-md-6">
                  <label for="email" class="kontak-form-label">Email Pribadi / Kontak <span class="text-danger">*</span></label>
                  <input type="email" class="form-control kontak-form-input" id="email" name="email" required placeholder="contoh: budi@gmail.com" pattern="^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$" title="Masukkan format email yang valid (contoh: nama@email.com)">
                </div>
                <div class="col-md-6">
                  <label for="telepon" class="kontak-form-label">{{ __('Nomor Telepon Pribadi / HP') }}</label>
                  <input type="tel" class="form-control kontak-form-input" id="telepon" name="telepon" placeholder="{{ __('Contoh: 081234567890') }}" inputmode="numeric" pattern="^[0-9+\-\s]{8,20}$" title="{{ __('Hanya boleh berupa angka dan karakter nomor telepon') }}">
                </div>
                <div class="col-md-6">
                  <label for="perusahaan" class="kontak-form-label">Asal Instansi / Perusahaan <span class="text-danger">*</span></label>
                  <input type="text" class="form-control kontak-form-input" id="perusahaan" name="perusahaan" required placeholder="{{ __('Nama institusi, universitas, atau perusahaan') }}">
                </div>
                <div class="col-12">
                  <label for="subjek" class="kontak-form-label">Keperluan / Subjek <span class="text-danger">*</span></label>
                  <select class="form-select kontak-form-input" id="subjek" name="subjek" required>
                    <option value="">{{ __('-- Pilih Keperluan --') }}</option>
                    <option value="inquiry">{{ __('Pertanyaan Umum') }}</option>
                    <option value="service">{{ __('Permintaan Perbaikan / Kalibrasi') }}</option>
                    <option value="consultation">{{ __('Konsultasi Metode & Teknis') }}</option>
                    <option value="labdesign">{{ __('Desain & Pembangunan Lab') }}</option>
                    <option value="other">{{ __('Lainnya') }}</option>
                  </select>
                </div>
                <div class="col-12">
                  <label for="pesan" class="kontak-form-label">Detail Pesan <span class="text-danger">*</span></label>
                  <textarea class="form-control kontak-form-input" id="pesan" name="pesan" rows="5" required placeholder="{{ __('Tuliskan pertanyaan, konsultasi, atau pesan yang ingin disampaikan...') }}"></textarea>
                </div>
                <div class="col-12 mt-3">
                  <style>
  .kontak-submit-btn {
    transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                background-color 0.2s ease !important;
  }
  .kontak-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(166, 23, 28, 0.28);
  }
  .kontak-submit-btn:active {
    transform: translateY(0) scale(0.98);
    box-shadow: 0 4px 10px rgba(166, 23, 28, 0.2);
  }
  .kontak-submit-btn svg,
  .kontak-submit-btn i {
    display: inline-block;
    transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .kontak-submit-btn:hover svg,
  .kontak-submit-btn:hover i {
    transform: translate(3px, -3px) scale(1.08);
  }
</style>
                  <button type="submit" class="kontak-submit-btn">
                    <i data-lucide="send" class="me-1"></i> {{ __('Kirim Pesan') }}
                  </button>
                </div>
              </div>
            </form>

            <div id="formSuccess" class="is-hidden">
              <div class="nb-status-icon-box mb-3 mx-auto">
                <i data-lucide="check-circle-2"></i>
              </div>
              <h3 class="profil-section-title detail-empty-title mb-2">{{ $siteSettings['contact_success_title'] ?? 'Pesan Berhasil Terkirim' }}</h3>
              <p class="profil-body-text mb-4 mx-auto" style="max-width: 500px;">{{ $siteSettings['contact_success_desc'] ?? 'Terima kasih. Pesan Anda sudah diteruskan ke tim representatif kami dan akan direspons via Email/WhatsApp hari ini.' }}</p>
              <a href="{{ url('/') }}" class="nb-btn nb-btn-primary d-inline-flex mx-auto">{{ __('Kembali ke Beranda') }} <i data-lucide="arrow-right" class="ms-1"></i></a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  @if(!empty($siteSettings['google_maps_embed_url']))
  <section class="pb-5 pt-0">
    <div class="container">
      <div class="overflow-hidden kontak-map-wrap" style="height: 380px;">
        <iframe src="{{ $siteSettings['google_maps_embed_url'] }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </section>
  @endif

  @push('scripts')
  @if(config('services.recaptcha.site_key'))
  <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" @nonce></script>
  @endif
  @endpush
@endsection
