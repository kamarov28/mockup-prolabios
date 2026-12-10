@extends('layouts.app')

@section('title', 'Keranjang Pengajuan Penawaran - PT. Prolabios Mitra Analitika')

@section('content')
<section class="cart-page-bg">
  <div class="container py-2">

    <!-- Stepper Navigation -->
    <div class="cart-stepper-wrap">
      <div class="d-flex flex-row align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex flex-row align-items-center gap-2 gap-sm-3 flex-wrap">
          <div class="d-inline-flex align-items-center gap-1 gap-sm-2 fw-bold text-ink">
            <span class="step-num-badge step-num-active">1</span>
            <span class="step-label d-none d-sm-inline">Keranjang Pengajuan</span>
            <span class="step-label d-inline d-sm-none">Keranjang</span>
          </div>
          <span class="fw-bold text-ink" style="font-size: 0.85rem;">&gt;</span>
          <div class="d-inline-flex align-items-center gap-1 gap-sm-2 text-muted">
            <span class="step-num-badge step-num-inactive">2</span>
            <span class="step-label d-none d-sm-inline">Data Kontak &amp; Instansi</span>
            <span class="step-label d-inline d-sm-none">{{ __('Kontak') }}</span>
          </div>
          <span class="fw-bold text-ink" style="font-size: 0.85rem;">&gt;</span>
          <div class="d-inline-flex align-items-center gap-1 gap-sm-2 text-muted">
            <span class="step-num-badge step-num-inactive">3</span>
            <span class="step-label d-none d-sm-inline">Konfirmasi Selesai</span>
            <span class="step-label d-inline d-sm-none">Selesai</span>
          </div>
        </div>

        @if(!empty($cart) && count($cart) > 0)
          <div>
            <form action="{{ route('cart.clear') }}" method="POST" id="cart-clear-form" class="m-0">
              @csrf
              <button type="submit" class="cart-clear-btn">
                <i data-lucide="trash-2" class="me-1"></i> {{ __('Kosongkan Keranjang') }}
              </button>
            </form>
          </div>
        @endif
      </div>
    </div>

    <!-- Header Title -->
    <div class="mb-4">
      <h1 class="profil-section-title" style="font-size: 2.2rem !important; margin-bottom: 8px !important;">{{ __('Daftar Item Pengajuan Penawaran') }}</h1>
      <p class="profil-body-text mb-0">{{ __('Pastikan item, kemasan, dan jumlah unit sudah sesuai spesifikasi kebutuhan lab Anda.') }}</p>
    </div>

    <!-- Recovery Banner (When server cart is empty but browser localStorage has backup) -->
    <div id="cart-recovery-banner" class="alert alert-info border-0 rounded-4 mb-4 d-none" style="background: rgba(14, 116, 144, 0.08); border-left: 4px solid #0891b2 !important; color: #0e7490;">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
          <i data-lucide="history" style="width: 20px; height: 20px;" class="flex-shrink-0"></i>
          <div class="small">
            <strong>Ditemukan draf pengajuan sebelumnya!</strong> Sesi Anda sempat berakhir, namun daftar pengajuan (<span id="recovery-item-count">0</span> item) masih tersimpan di peramban ini.
          </div>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-primary rounded-0 py-1 px-3 d-inline-flex align-items-center gap-1" id="btn-restore-cart">
            <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i> {{ __('Pulihkan Item') }}
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary rounded-0 py-1 px-2" id="btn-dismiss-cart" aria-label="{{ __('Tutup pemberitahuan pemulihan keranjang') }}">
            {{ __('Abaikan') }}
          </button>
        </div>
      </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
      <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-20 alert-dismissible fade show rounded-4 mb-4" role="alert">
        <i data-lucide="check-circle-2" class="me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Tutup') }}"></button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-danger border-opacity-20 alert-dismissible fade show rounded-4 mb-4" role="alert">
        <i data-lucide="alert-triangle" class="me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Tutup') }}"></button>
      </div>
    @endif

    @if(!empty($cart) && count($cart) > 0)
      <div class="row g-4">

        <!-- Left Column: Item Cards List -->
        <div class="col-lg-8">

          @foreach($cart as $title => $item)
            <div class="cart-item-card">
              <div class="row align-items-center g-3">

                <!-- 1. Thumbnail Image -->
                <div class="col-auto">
                  <div class="cart-img-box">
                    <img src="{{ $item['image'] ?: asset('images/placeholder.svg') }}" alt="{{ $item['title'] }} — Item keranjang" loading="lazy" decoding="async" data-fallback-src="{{ asset('images/placeholder.svg') }}">
                  </div>
                </div>

                <!-- 2. Product Name & Catalog & Stock Status -->
                @php
                  $rawCartTitle = trim(preg_replace('/\s+/', ' ', (string)($item['title'] ?? '')));
                  $displayCartTitle = trim(preg_split('/\r\n|\r|\n|,\s*Consists?\s+of\s*:|\s+Consists?\s+of\s*:/i', (string)($item['title'] ?? ''))[0] ?? $rawCartTitle);
                @endphp
                <div class="col" style="min-width: 0;">
                  <a href="{{ product_url($item) }}" title="{{ $rawCartTitle }}" class="text-decoration-none fw-semibold d-block mb-1" style="color: var(--nb-ink) !important; font-family: var(--font-headline); font-size: 1.02rem; line-height: 1.35; display: -webkit-box !important; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    {{ $displayCartTitle }}
                  </a>
                  <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                    @if(!empty($item['catalog']))
                      <span class="cart-cat-badge">
                        CAT. {{ $item['catalog'] }}
                      </span>
                    @endif

                    <span class="nb-badge-stock" style="background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;">
                      <i data-lucide="package-check"></i> Ready Indefinite
                    </span>
                  </div>
                </div>

                <!-- 3. Quantity Stepper -->
                <div class="col-12 col-sm-auto">
                  <form action="{{ route('cart.update') }}" method="POST" class="m-0 cart-update-form">
                    @csrf
                    <input type="hidden" name="id" value="{{ $item['id'] ?? '' }}">
                    <input type="hidden" name="title" value="{{ $item['title'] }}">
                    <div class="nb-stepper-wrap" style="height: 38px;">
                      <button type="button" class="nb-stepper-btn" style="width: 34px; font-size: 0.95rem;" aria-label="{{ __('Kurangi Jumlah') }}">
                        <i data-lucide="minus"></i>
                      </button>
                      <input type="text" inputmode="numeric" pattern="[0-9]*" name="quantity" value="{{ $item['quantity'] }}" aria-label="{{ __('Jumlah Qty') }}" class="nb-stepper-input cart-qty-input hide-spinner" style="width: 46px; font-size: 0.95rem;">
                      <button type="button" class="nb-stepper-btn" style="width: 34px; font-size: 0.95rem;" aria-label="{{ __('Tambah Jumlah') }}">
                        <i data-lucide="plus"></i>
                      </button>
                    </div>
                  </form>
                </div>

                <!-- 4. Subtotal & Remove Button -->
                <div class="col-auto text-end">
                  <div class="d-flex align-items-center gap-3">
                    <div>
                      <span class="item-subtotal-val" style="font-family: var(--font-headline); font-weight: 700; color: var(--nb-primary); font-size: 1.1rem;">
                        {{ $item['price'] > 0 ? 'Rp ' . number_format($item['price'] * $item['quantity'], 0, ',', '.') : 'Est. Penawaran' }}
                      </span>
                    </div>

                    <form action="{{ route('cart.remove') }}" method="POST" class="m-0 cart-remove-form">
                      @csrf
                      <input type="hidden" name="id" value="{{ $item['id'] ?? '' }}">
                      <input type="hidden" name="title" value="{{ $item['title'] }}">
                      <button type="submit" class="cart-remove-btn" title="{{ __('Hapus Item') }}" aria-label="{{ __('Hapus item') }}">
                        <i data-lucide="trash-2" style="font-size: 0.88rem;"></i>
                      </button>
                    </form>
                  </div>
                </div>

              </div>
            </div>
          @endforeach

        </div>

        <!-- Right Column: Summary & Checkout CTA -->
        <div class="col-lg-4">
          <div class="cart-sidebar-panel sticky-top" style="top: 130px; z-index: 100;">
            <h3 class="cart-sidebar-title d-flex align-items-center gap-2">
              <i data-lucide="receipt" style="color: var(--nb-primary);"></i> {{ __('Ringkasan Pengajuan') }}
            </h3>

            <div class="d-flex justify-content-between mb-2 small">
              <span style="color: var(--nb-muted);">Total Volume Barang:</span>
              <strong style="font-family: var(--font-mono); color: var(--nb-ink);" id="sidebar-total-units">
                {{ array_sum(array_column($cart, 'quantity')) }} Unit
              </strong>
            </div>

            @php
              $totalEstimate = 0;
              foreach($cart as $i) {
                $totalEstimate += ($i['price'] * $i['quantity']);
              }
            @endphp

            <div class="d-flex justify-content-between align-items-center mb-3 small">
              <span style="color: var(--nb-muted);">Estimasi Subtotal:</span>
              <strong style="font-family: var(--font-display); font-size: 1.15rem; color: var(--nb-primary);" id="sidebar-total-estimate">
                {{ $totalEstimate > 0 ? 'Rp ' . number_format($totalEstimate, 0, ',', '.') : 'Konfirmasi SPH Resmi' }}
              </strong>
            </div>

            <hr style="border-color: rgba(30,30,30,0.15); margin: 1.25rem 0;">

            <div class="rfq-info-box mb-4">
              <div class="d-flex gap-2">
                <i data-lucide="info" class="fs-5 flex-shrink-0" style="color: var(--nb-primary);"></i>
                <div style="font-size: 0.84rem; color: var(--nb-ink); line-height: 1.5;">
                  <strong class="d-block mb-1" style="font-family: var(--font-display); font-weight: 700;">Catatan Penawaran Resmi</strong>
                  Harga final, ketersediaan lot/COA, serta diskon pengadaan volume akan dikonfirmasi via WA/Email tim sales (respon maks. 2 jam kerja).
                </div>
              </div>
            </div>

            <a href="{{ route('rfq.checkout') }}" class="rfq-primary-btn">
              {{ __('Kirim Permintaan Harga') }} <i data-lucide="arrow-right" class="ms-2"></i>
            </a>

            <a href="{{ url('/produk') }}" class="rfq-secondary-btn">
              <i data-lucide="plus" class="me-1"></i> {{ __('Tambah Produk Lain') }}
            </a>
          </div>
        </div>

      </div>

      {{-- Mobile Sticky Bottom Checkout Bar --}}
      <div class="d-lg-none position-fixed bottom-0 start-0 w-100 bg-white border-top px-3 py-2 shadow-lg" style="z-index: 1040; border-color: rgba(30,30,30,0.15) !important;">
        <div class="d-flex align-items-center justify-content-between gap-3">
          <div>
            <span class="text-muted small d-block" style="font-size: 0.72rem; line-height: 1.2;">Estimasi Penawaran:</span>
            <strong class="d-block" style="font-family: var(--font-display); color: var(--nb-primary); font-size: 1.05rem;" id="mobile-total-estimate">
              {{ $totalEstimate > 0 ? 'Rp ' . number_format($totalEstimate, 0, ',', '.') : 'Konfirmasi SPH' }}
            </strong>
          </div>
          <a href="{{ route('rfq.checkout') }}" class="nb-btn nb-btn-primary py-2 px-3 text-nowrap" style="font-size: 0.85rem;">
            {{ __('Lanjut RFQ') }} <i data-lucide="arrow-right" class="ms-1"></i>
          </a>
        </div>
      </div>
    @else
      <div class="card cart-empty-card text-center p-5 mx-auto">
        <i data-lucide="package-search" style="width: 56px; height: 56px; color: var(--nb-muted); display: block; margin: 0 auto 20px;"></i>
        <h2 class="profil-section-title" style="font-size: 1.6rem !important; color: var(--nb-ink);">{{ __('Belum ada item dalam daftar') }}</h2>
        <p class="profil-body-text mb-4" style="color: var(--nb-muted);">{{ __('Gunakan pencarian nama produk atau masukkan nomor katalog (CAT#) untuk menambahkan item penawaran.') }}</p>
        <div>
          <a href="{{ url('/produk') }}" class="nb-btn nb-btn-primary">{{ __('Buka Katalog Produk') }} <i data-lucide="arrow-right" class="ms-1"></i></a>
        </div>
      </div>
    @endif

  </div>
</section>

@if(!empty($cart) && count($cart) > 0)
@php
  $backupCartItems = array_values(array_map(function ($item) {
      return [
          'id' => $item['id'] ?? null,
          'title' => $item['title'] ?? '',
          'catalog' => $item['catalog'] ?? '',
          'quantity' => (int) ($item['quantity'] ?? 1),
          'price' => (float) ($item['price'] ?? 0),
          'image' => $item['image'] ?? '',
      ];
  }, $cart));
@endphp
<script @nonce>
  try {
    localStorage.setItem('prolabios_cart_backup', JSON.stringify({!! json_encode($backupCartItems) !!}));
  } catch(e) {}
</script>
@else
<script @nonce>
  document.addEventListener('DOMContentLoaded', function() {
    try {
      const raw = localStorage.getItem('prolabios_cart_backup');
      if (raw) {
        const items = JSON.parse(raw);
        if (Array.isArray(items) && items.length > 0) {
          const banner = document.getElementById('cart-recovery-banner');
          const countEl = document.getElementById('recovery-item-count');
          if (banner && countEl) {
            countEl.textContent = items.length;
            banner.classList.remove('d-none');
            if (window.lucide) window.lucide.createIcons();
          }
        }
      }
    } catch(e) {}

    document.getElementById('btn-restore-cart')?.addEventListener('click', restoreCartFromBackup);
    document.getElementById('btn-dismiss-cart')?.addEventListener('click', dismissCartBackup);
  });

  function dismissCartBackup() {
    try { localStorage.removeItem('prolabios_cart_backup'); } catch(e) {}
    const banner = document.getElementById('cart-recovery-banner');
    if (banner) banner.remove();
  }

  function restoreCartFromBackup() {
    try {
      const raw = localStorage.getItem('prolabios_cart_backup');
      if (!raw) return;
      const btn = document.getElementById('btn-restore-cart');
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = 'Memulihkan...';
      }

      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '{{ route('cart.restore') }}';
      const csrf = document.createElement('input');
      csrf.type = 'hidden';
      csrf.name = '_token';
      csrf.value = '{{ csrf_token() }}';
      form.appendChild(csrf);

      const itemsInput = document.createElement('input');
      itemsInput.type = 'hidden';
      itemsInput.name = 'items';
      itemsInput.value = raw;
      form.appendChild(itemsInput);

      document.body.appendChild(form);
      form.submit();
    } catch(e) {
      console.error('Error restoring cart backup', e);
    }
  }
</script>
@endif
@endsection
