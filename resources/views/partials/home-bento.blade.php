<!-- 3. Value Pillars Grid (Asymmetric High-Craft Bento) -->
<section class="section-spacious">
  <div class="container">
    <div class="row mb-5 typo-section-head">
      <div class="col-lg-7">
        <h2 class="typo-section-title">{{ $homeData['bento_title'] ?? 'Standar Infrastruktur & Keandalan' }}</h2>
        <p class="typo-section-sub">{{ $homeData['bento_subtitle'] ?? 'Dirancang untuk memenuhi standar regulasi dan menjaga kelancaran pengujian laboratorium.' }}</p>
      </div>
    </div>

    <!-- Asymmetric Bento Layout: 1 Lead Anchor Card + 3 Supporting Functional Cards -->
    <div class="row g-4">
      <!-- 1. Lead Anchor Card (Compliance & COA Engine) -->
      <div class="col-lg-7">
        <div class="hitech-bento-card h-100 d-flex flex-column justify-content-between p-4 p-md-5">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
              <span class="nb-badge-sm">
                <i data-lucide="shield-check" class="text-primary me-1"></i> ISO 17025 • BPOM • AKL
              </span>
            </div>

            <h3 class="hitech-bento-title fs-4 mb-3">{{ $homeData['bento_cards'][0]['title'] ?? 'Dokumentasi COA, MSDS & Sertifikasi Resmi Siap Audit' }}</h3>
            <p class="hitech-bento-desc mb-4">
              {{ $homeData['bento_cards'][0]['desc'] ?? 'Setiap batch reagen mikrobiologi dan instrumen analitika disertai Certificate of Analysis (COA), sertifikat kalibrasi pabrikan, serta nomor izin edar Kemenkes RI (AKL/AKD) lengkap untuk kelancaran audit regulasi Anda.' }}
            </p>
          </div>

                    <div class="pt-3 nb-card-foot d-flex align-items-center justify-content-between flex-wrap gap-2 border-top">
            <span class="text-muted small"><i data-lucide="file-check" class="text-primary me-1"></i> {{ $homeData['bento_cards'][0]['foot_text'] ?? 'BATCH COA & Izin Resmi Siap Unduh' }}</span>
            @if(!empty($homeData['bento_cards'][0]['foot_link_text'] ?? 'Minta Dokumen'))
              <a href="{{ url($homeData['bento_cards'][0]['foot_link_url'] ?? '/kontak?subjek=request_coa') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--nb-primary) !important; font-size: 0.85rem;">
                <span>{{ $homeData['bento_cards'][0]['foot_link_text'] ?? 'Minta Dokumen' }}</span> <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
              </a>
            @endif
          </div>
        </div>
      </div>

      <!-- 2. Cold Chain Infrastructure -->
      @php
        $mapIcon = function($icon, $default) {
            if (empty($icon)) return $default;
            return str_starts_with($icon, 'bi-') ? $default : $icon;
        };
      @endphp
      <div class="col-lg-5">
        <div class="hitech-bento-card h-100 d-flex flex-column justify-content-between p-4 p-md-5">
          <div>
            <div class="hitech-bento-icon mb-3"><i data-lucide="{{ $mapIcon($homeData['bento_cards'][1]['icon'] ?? null, 'thermometer-snowflake') }}"></i></div>
            <h3 class="hitech-bento-title fs-5 mb-2">{{ $homeData['bento_cards'][1]['title'] ?? 'Logistik Cold-Chain Terpantau' }}</h3>
            <p class="hitech-bento-desc">
              {{ $homeData['bento_cards'][1]['desc'] ?? 'Pengiriman berinsulasi termal tervalidasi pada suhu 2°C – 8°C untuk menjaga stabilitas reagen, enzim, dan media kultur sensitif suhu hingga tiba di laboratorium.' }}
            </p>
          </div>
          <div class="pt-3 nb-card-foot d-flex align-items-center justify-content-between flex-wrap gap-2 border-top">
            <span class="text-muted small">{{ $homeData['bento_cards'][1]['foot_text'] ?? 'Temperatur Terjaga • Packing Farmasi' }}</span>
            @if(!empty($homeData['bento_cards'][1]['foot_link_text'] ?? 'Standar Mutu'))
              <a href="{{ url($homeData['bento_cards'][1]['foot_link_url'] ?? '/profil') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--nb-primary) !important; font-size: 0.85rem;">
                <span>{{ $homeData['bento_cards'][1]['foot_link_text'] ?? 'Standar Mutu' }}</span> <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
              </a>
            @endif
          </div>
        </div>
      </div>

      <!-- 3. Technical After-Sales & Calibration -->
      <div class="col-lg-5">
        <div class="hitech-bento-card h-100 d-flex flex-column justify-content-between p-4 p-md-5">
          <div>
            <div class="hitech-bento-icon mb-3"><i data-lucide="{{ $mapIcon($homeData['bento_cards'][2]['icon'] ?? null, 'wrench') }}"></i></div>
            <h3 class="hitech-bento-title fs-5 mb-2">{{ $homeData['bento_cards'][2]['title'] ?? 'Purnajual & Kualifikasi Teknis' }}</h3>
            <p class="hitech-bento-desc">
              {{ $homeData['bento_cards'][2]['desc'] ?? 'Dukungan instalasi, kualifikasi instrumen (IQ/OQ/PQ), kalibrasi berkala, serta pelatihan operasional analis oleh teknisi tersertifikasi.' }}
            </p>
          </div>
          <div class="pt-3 nb-card-foot d-flex align-items-center justify-content-between flex-wrap gap-2 border-top">
            <span class="text-muted small">{{ $homeData['bento_cards'][2]['foot_text'] ?? 'Teknisi Bersertifikasi • Garansi Resmi' }}</span>
            @if(!empty($homeData['bento_cards'][2]['foot_link_text'] ?? 'Lihat Layanan'))
              <a href="{{ url($homeData['bento_cards'][2]['foot_link_url'] ?? '/layanan') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--nb-primary) !important; font-size: 0.85rem;">
                <span>{{ $homeData['bento_cards'][2]['foot_link_text'] ?? 'Lihat Layanan' }}</span> <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
              </a>
            @endif
          </div>
        </div>
      </div>

      <!-- 4. Multi-Sector Catalog Density -->
      <div class="col-lg-7">
        <div class="hitech-bento-card h-100 d-flex flex-column justify-content-between p-4 p-md-5">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
              <div class="hitech-bento-icon m-0"><i data-lucide="{{ $mapIcon($homeData['bento_cards'][3]['icon'] ?? null, 'package') }}"></i></div>
              <span class="nb-badge-sm">1.000+ SKU Ready Stock</span>
            </div>
            <h3 class="hitech-bento-title fs-5 mb-2">{{ $homeData['bento_cards'][3]['title'] ?? 'Katalog Lengkap & Ready Stock' }}</h3>
            <p class="hitech-bento-desc mb-3">
              {{ $homeData['bento_cards'][3]['desc'] ?? 'Ketersediaan lebih dari 1.000 SKU dari prinsipal global terpercaya dengan akses cepat dokumen COA & MSDS per nomor lot untuk pengiriman tepat waktu.' }}
            </p>
          </div>
          <div class="pt-3 nb-card-foot d-flex align-items-center justify-content-between flex-wrap gap-2 border-top">
            <span class="text-muted small">{{ $homeData['bento_cards'][3]['foot_text'] ?? 'Reagen • Media Kultur • Indikator Biologi' }}</span>
            @if(!empty($homeData['bento_cards'][3]['foot_link_text'] ?? 'Lihat Katalog'))
              <a href="{{ url($homeData['bento_cards'][3]['foot_link_url'] ?? '/produk') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--nb-primary) !important; font-size: 0.85rem;">
                <span>{{ $homeData['bento_cards'][3]['foot_link_text'] ?? 'Lihat Katalog' }}</span> <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
              </a>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
