@extends('layouts.app')

@section('title', 'Pengajuan Penawaran | PT. Prolabios Mitra Analitika')

@section('content')
<section class="cart-page-bg">
  <div class="container py-4">

    <div class="max-w-4xl mx-auto" style="max-width: 960px;">
      <div class="mb-5 text-center">
        <span class="nb-badge mb-3">{{ __('FORMULIR PENAWARAN') }}</span>
        <h1 class="profil-section-title mb-2">{{ __('Lengkapi Data Pengajuan Penawaran') }}</h1>
        <p class="profil-body-text" style="max-width: 600px; margin: auto; color: var(--nb-muted);">{{ __('Data ini digunakan oleh Tim Sales Prolabios untuk menghubungi Anda & memberikan penawaran resmi.') }}</p>
      </div>

      @if($errors->any())
        <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-danger border-opacity-20 alert-dismissible fade show rounded-4 mb-4" role="alert">
          <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Tutup') }}"></button>
        </div>
      @endif

      <form action="{{ route('rfq.store') }}" method="POST" id="rfqForm">
        @csrf

        {{-- Anti-Bot Honeypot Field (Hidden from authentic users) --}}
        <div style="display:none !important; position:absolute; left:-9999px;" aria-hidden="true">
          <label for="_hp_website">Leave this field blank</label>
          <input type="text" name="_hp_website" id="_hp_website" tabindex="-1" autocomplete="off" value="">
        </div>

        <div class="row g-4 rfq-checkout-row">
          <!-- 1. Form Informasi Pemohon -->
          <div class="col-lg-7">
            <div class="cart-sidebar-panel rfq-card-form h-100">
              <h3 class="cart-sidebar-title d-flex align-items-center gap-2">
                <i data-lucide="user-check" style="color: var(--nb-primary);"></i> {{ __('1. Informasi Pemohon') }}
              </h3>

              <!-- Nama Lengkap -->
              <div class="mb-3">
                <label for="name" class="kontak-form-label">Nama Lengkap <span style="color: var(--nb-primary);">*</span></label>
                <input type="text" class="form-control rfq-input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="{{ __('Contoh: Budi Santoso') }}">
                @error('name')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <!-- Email Pribadi -->
              <div class="mb-3">
                <label for="email" class="kontak-form-label">Email Pribadi <span style="color: var(--nb-primary);">*</span></label>
                <input type="email" class="form-control rfq-input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="budi@gmail.com" autocomplete="email" pattern="^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$" title="Masukkan format email yang valid (contoh: nama@email.com)">
                @error('email')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @else
                  <div class="form-text small" style="color: var(--color-text-muted); font-size: 0.75rem;">{{ __('Konfirmasi pengajuan penawaran akan dikirimkan ke email ini.') }}</div>
                @enderror
              </div>

              <!-- Nama Perusahaan / Instansi -->
              <div class="mb-3">
                <label for="company_name" class="kontak-form-label">Nama Instansi / Perusahaan <span style="color: var(--nb-primary);">*</span></label>
                <input type="text" class="form-control rfq-input @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name') }}" required placeholder="{{ __('Contoh: PT. Indofood Sukses Makmur Tbk / Lab Farmasi Univ. X') }}">
                @error('company_name')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <!-- Nomor WhatsApp -->
              <div class="mb-3">
                <label for="phone_wa" class="kontak-form-label">Nomor WhatsApp <span style="color: var(--nb-primary);">*</span></label>
                <input type="tel" class="form-control rfq-input @error('phone_wa') is-invalid @enderror" id="phone_wa" name="phone_wa" value="{{ old('phone_wa') }}" required placeholder="{{ __('Contoh: 081234567890') }}" inputmode="numeric" pattern="^[0-9+\-\s]{8,20}$" title="{{ __('Nomor WhatsApp hanya boleh berupa angka (minimal 8 digit)') }}">
                @error('phone_wa')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @else
                  <div class="form-text small" style="color: var(--color-text-muted); font-size: 0.75rem;">{{ __('Hanya menerima angka / nomor telepon aktif WhatsApp.') }}</div>
                @enderror
              </div>

              <!-- Catatan Tambahan -->
              <div class="mb-0 mb-lg-3">
                <label for="notes" class="kontak-form-label">Catatan Tambahan <span style="color: var(--color-text-muted); font-weight: normal;">(Opsional)</span></label>
                <textarea class="form-control rfq-input @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="{{ __('Contoh: Butuh sertifikat COA / MSDS, pengiriman urgent, dll.') }}">{{ old('notes') }}</textarea>
                @error('notes')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- 2. Ringkasan Produk & Submit CTA -->
          <div class="col-lg-5">
            <div class="cart-sidebar-panel rfq-card-summary h-100 d-flex flex-column justify-content-between">
              <div>
                <h3 class="cart-sidebar-title d-flex align-items-center gap-2">
                  <i data-lucide="shopping-cart" style="color: var(--nb-primary);"></i> {{ __('2. Ringkasan Produk') }}
                </h3>

                <div class="list-group list-group-flush bg-transparent mb-3">
                  @foreach($cart as $item)
                    <div class="list-group-item bg-transparent px-0 py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1.5px solid rgba(30,30,30,0.12) !important;">
                      <div>
                        <div class="fw-semibold small" style="font-family: var(--font-display); font-size: 0.95rem; max-width: 220px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap; color: var(--nb-ink);">
                          {{ $item['title'] }}
                        </div>
                        <div style="font-size: 0.75rem; color: var(--nb-muted); margin-top: 4px;">
                          {{ !empty($item['catalog']) ? 'Cat. ' . $item['catalog'] . ' • ' : '' }} {{ $item['quantity'] }} Unit
                        </div>
                      </div>
                      <div class="text-end fw-bold" style="font-family: var(--font-display); font-size: 0.95rem; color: var(--nb-primary);">
                        {{ $item['price'] > 0 ? 'Rp ' . number_format($item['price'] * $item['quantity'], 0, ',', '.') : 'Est. Penawaran' }}
                      </div>
                    </div>
                  @endforeach
                </div>

                <div class="d-flex justify-content-between align-items-center py-3 fw-bold mb-3 rfq-total-row">
                  <span style="font-family: var(--font-mono); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Estimasi Total:</span>
                  <span style="font-family: var(--font-display); font-size: 1.15rem; color: var(--nb-primary);">
                    {{ $total > 0 ? 'Rp ' . number_format($total, 0, ',', '.') : 'Konfirmasi SPH Resmi' }}
                  </span>
                </div>

                <div class="rfq-info-box mb-3">
                  <i data-lucide="info" class="me-1" style="color: var(--nb-primary);"></i>
                  {{ __('Harga di atas adalah estimasi katalog. Tim sales kami akan memberikan diskon khusus institusi & harga final via WhatsApp/Email.') }}
                </div>

                {{-- SLA Response & Institutional Trust Guarantee --}}
                <div class="rfq-trust-box mb-4 p-3">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <i data-lucide="badge-check" class="text-success" style="font-size: 1.1rem;"></i>
                    <strong style="font-family: var(--font-display); font-size: 0.85rem; color: var(--nb-ink);">{{ __('Jaminan Penawaran Resmi (SLA 1×24 Jam)') }}</strong>
                  </div>
                  <p class="mb-0 text-muted small" style="font-size: 0.76rem; line-height: 1.45;">
                    {{ __('Surat Penawaran Harga (SPH) resmi berkop PT Prolabios Mitra Analitika akan diterbitkan & dikirimkan ke email dalam maksimal 1×24 jam kerja, lengkap dengan stok, estimasi lead time, dan jaminan keaslian prinsipal.') }}
                  </p>
                </div>
              </div>

              <div>
                <button type="submit" id="rfqSubmitBtn" class="rfq-primary-btn w-100 mb-2" style="border: none;">
                  <i data-lucide="send" class="me-2"></i> {{ __('Kirim Pengajuan Penawaran') }}
                </button>

                <a href="{{ route('cart.index') }}" class="rfq-secondary-btn">
                  <i data-lucide="edit" class="me-1"></i> {{ __('Ubah Keranjang Belanja') }}
                </a>
              </div>
            </div>
          </div>
        </div>

        {{-- reCAPTCHA v3 Token --}}
        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response-rfq">
      </form>

    </div>
  </div>
</section>

<script @nonce>
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('rfqForm');
    const btn = document.getElementById('rfqSubmitBtn');
    if (form && btn) {
      form.addEventListener('submit', function() {
        if (form.checkValidity()) {
          btn.disabled = true;
          btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Mengirim Pengajuan...';
        }
      });
    }
  });
</script>

@if(config('services.recaptcha.site_key'))
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}" @nonce></script>
<script @nonce>
    grecaptcha.ready(function() {
        grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'rfq_submit'})
        .then(function(token) {
            document.getElementById('g-recaptcha-response-rfq').value = token;
        });
    });
</script>
@endif
@endsection
