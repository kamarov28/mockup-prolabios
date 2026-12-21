<div class="ajax-loading-wrap" id="product-ajax-wrap" aria-busy="false">
  <div class="ajax-loading-overlay" aria-hidden="true"><div class="ajax-spinner" role="status" aria-label="Memuat"></div></div>

  <div id="product-container">
  @if(isset($products) && (is_array($products) || $products instanceof \Countable) && count($products) > 0)
    <!-- 1. Grid Cards View -->
    <div class="catalog-grid-panel row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 g-md-4">
      @foreach($products as $prod)
        <x-product-card :product="$prod" />
      @endforeach
    </div>

    <!-- 2. High-Density Laboratory Catalog Table -->
    <div class="catalog-table-panel d-none">
      <div class="table-responsive card border-0 shadow-none" style="border: var(--nb-border) !important; border-radius: 26px 10px 26px 10px; overflow: hidden; background: var(--nb-card);">
        <table class="table align-middle mb-0 catalog-precision-table">
          <thead>
            <tr>
              <th scope="col" style="width: 112px;" class="table-col-catalog">KODE CAT.</th>
              <th scope="col">PRODUK &amp; SPESIFIKASI</th>
              <th scope="col" class="d-none d-xl-table-cell" style="width: 145px;">KATEGORI</th>
              <th scope="col" style="width: 130px;">STATUS</th>
              <th scope="col" class="text-end" style="width: 118px;">AKSI</th>
            </tr>
          </thead>
          <tbody>
            @foreach($products as $prod)
              @php
                $cardUrl = product_url($prod);
                $cardImage = !empty($prod['image']) ? $prod['image'] : asset('images/placeholder.svg');
                $cleanDesc = !empty($prod['description']) ? strip_tags(html_entity_decode($prod['description'])) : '';
              @endphp
              <tr>
                <td class="table-col-catalog">
                  @if(!empty($prod['catalog']))
                    <span class="product-cat-code" title="Klik untuk menyalin">CAT. {{ $prod['catalog'] }}</span>
                  @else
                    <span class="text-muted small">—</span>
                  @endif
                </td>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <img src="{{ $cardImage }}"
                         alt="{{ $prod['title'] }}"
                         class="d-none d-sm-block rounded"
                         style="width: 44px; height: 44px; object-fit: cover; background: var(--nb-bg-soft); border: 1px solid #E5E7EB; flex-shrink: 0;"
                         loading="lazy"
                         data-fallback-src="{{ asset('images/placeholder.svg') }}">
                    <div>
                      <a href="{{ $cardUrl }}" class="catalog-table-title text-decoration-none d-block mb-1">
                        {{ $prod->display_title ?? $prod['title'] }}
                      </a>
                      <div class="d-flex align-items-center gap-2 flex-wrap text-muted small" style="font-size: 0.78rem;">
                        @if(!empty($prod->principal))
                          <span class="fw-semibold text-secondary">{{ $prod->principal->name }}</span>
                          <span>·</span>
                        @endif
                        <span>{{ Str::limit($cleanDesc, 60) ?: 'Spesifikasi standar lab' }}</span>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="d-none d-xl-table-cell">
                  <span class="text-muted small text-capitalize">
                    {{ str_replace('-', ' ', $prod['category'] ?? 'Umum') }}
                  </span>
                </td>
                <td>
                  <span class="nb-badge-stock" style="background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;" title="Ketersediaan: Ready Indefinite">
                    <i data-lucide="package-check" style="width: 14px; height: 14px;"></i> Ready Indefinite
                  </span>
                </td>
                <td class="text-end">
                  <div class="d-inline-flex align-items-center catalog-table-actions">
                    <form action="{{ route('cart.add') }}" method="POST" class="m-0 d-inline-flex">
                      @csrf
                      <input type="hidden" name="id" value="{{ $prod['id'] ?? '' }}">
                      <input type="hidden" name="title" value="{{ $prod['title'] }}">
                      <input type="hidden" name="quantity" value="1">
                      <button type="submit" class="nb-btn nb-btn-primary table-rfq-btn" title="Tambahkan ke Pengajuan Penawaran">
                        <i data-lucide="plus"></i><span>RFQ</span>
                      </button>
                    </form>
                    <a href="{{ $cardUrl }}" class="nb-btn nb-btn-ghost table-detail-btn text-decoration-none" title="Lihat Spesifikasi Lengkap" aria-label="Lihat Spesifikasi Lengkap">
                      <i data-lucide="arrow-right"></i>
                    </a>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @else
    <div class="col-12 text-center p-5 card border-0" style="border: var(--nb-border) !important; border-radius: 28px 10px 28px 10px;">
      <i data-lucide="package-search" style="width: 48px; height: 48px; color: var(--nb-muted); display: block; margin: 0 auto 16px;"></i>
      <h3 class="fs-5 fw-bold" style="color: var(--nb-ink); font-family: var(--font-display);">{{ $siteSettings['products_empty_title'] ?? 'Produk Tidak Ditemukan' }}</h3>
      <p class="text-muted mb-4" style="max-width: 520px; margin-inline: auto; font-size: 0.92rem;">
        {{ $siteSettings['products_empty_desc'] ?? 'Belum ada produk di kategori atau kata kunci pencarian ini. Butuh katalog atau reagen khusus yang belum tercantum di web?' }}
      </p>

      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="{{ route('produk.index') }}#catalog-section" class="nb-btn nb-btn-ghost">
          <i data-lucide="rotate-ccw" class="me-1"></i> Kembali ke Semua Prinsipal
        </a>
        <a href="{{ url('/kontak') }}" class="nb-btn nb-btn-primary">
          <i data-lucide="phone" class="me-1"></i> Hubungi Kantor untuk Pengadaan Khusus
        </a>
      </div>
    </div>
  @endif
  </div>
</div>

@if($products instanceof \Illuminate\Pagination\AbstractPaginator && $products->hasPages())
  <div class="mt-4" id="dynamic-pagination">
    {{ $products->links('partials.catalog-pagination') }}
  </div>
@endif