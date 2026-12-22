@extends('admin.layout')

@section('title', 'Kelola Produk')
@section('page_title', 'Produk')

@section('admin_content')

<x-admin.page-header
  label="Katalog & Inventaris"
  title="Manajemen Katalog Produk"
  description="Kelola seluruh katalog reagen, instrumen, dan consumable laboratorium beserta spesifikasi dan harganya.">
  <x-slot:actions>
    @can('manage-catalog')
    <button type="button" class="admin-btn admin-btn-outline" data-bs-toggle="modal" data-bs-target="#importExcelModal">
      <i data-lucide="file-spreadsheet"></i> Import Excel
    </button>
    <a href="{{ route('admin.products.create.bulk') }}" class="admin-btn admin-btn-ghost">
      <i data-lucide="grid"></i> Bulk Web
    </a>
    <a href="{{ route('admin.products.create') }}" class="admin-btn admin-btn-primary">
      <i data-lucide="plus"></i> Tambah Produk
    </a>
    @endcan
  </x-slot:actions>
</x-admin.page-header>

<div class="admin-card">

  {{-- Filter Form --}}
  <div class="admin-card-body p-3" style="border-bottom: 1px solid var(--color-border); background: #FFFFFF;">
    <form action="{{ route('admin.products') }}" method="GET">
      <div class="row g-2 align-items-center">
        <div class="col-md-3">
          <x-admin.search-input name="s" id="local-search-input" :value="$search" placeholder="Cari nama atau nomor katalog..." :clear-url="route('admin.products', request()->except('s'))" />
        </div>
        <div class="col-md-2">
          <select name="category" class="form-select" style="height: 38px; font-size: 0.85rem;" aria-label="Filter Kategori" data-auto-submit>
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->key }}" {{ $category === $cat->key ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <select name="sector" class="form-select" style="height: 38px; font-size: 0.85rem;" aria-label="Filter Sektor" data-auto-submit>
            <option value="">Semua Sektor</option>
            @foreach($sectors as $sec)
              <option value="{{ $sec['id'] }}" {{ $sector === $sec['id'] ? 'selected' : '' }}>{{ $sec['name'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <select name="principal" class="form-select" style="height: 38px; font-size: 0.85rem;" aria-label="Filter Prinsipal" data-auto-submit>
            <option value="">Semua Prinsipal</option>
            @foreach($principals as $pr)
              <option value="{{ $pr->id }}" {{ (string) ($principal ?? '') === (string) $pr->id ? 'selected' : '' }}>{{ $pr->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button type="submit" class="admin-btn admin-btn-primary flex-grow-1 justify-content-center" style="height: 38px;">
            <i data-lucide="search"></i> Cari
          </button>
          <button type="button" class="admin-btn admin-btn-outline flex-grow-1 justify-content-center"
                  data-bs-toggle="collapse" data-bs-target="#advancedProductFilterBlock"
                  aria-expanded="{{ ($sort !== 'newest' || $start_date || $end_date) ? 'true' : 'false' }}"
                  aria-controls="advancedProductFilterBlock" style="height: 38px; font-size: 0.82rem;">
            <i data-lucide="sliders"></i> Lanjutan
          </button>
        </div>
      </div>

      <div class="collapse {{ ($sort !== 'newest' || $start_date || $end_date || $featured) ? 'show' : '' }} mt-3" id="advancedProductFilterBlock">
        <div style="border: 1px solid var(--color-border); border-radius: 6px; padding: 16px;">
          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="admin-form-label" for="sort">Urutkan</label>
              <select name="sort" id="sort" class="form-select">
                <option value="newest"        {{ $sort === 'newest' ? 'selected' : '' }}>Terbaru Dibuat</option>
                <option value="most_searched" {{ $sort === 'most_searched' ? 'selected' : '' }}>Paling Banyak Dicari</option>
                <option value="oldest"        {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama Dibuat</option>
                <option value="name_asc"      {{ $sort === 'name_asc' ? 'selected' : '' }}>Nama (A–Z)</option>
                <option value="name_desc"     {{ $sort === 'name_desc' ? 'selected' : '' }}>Nama (Z–A)</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="admin-form-label" for="featured">Status Unggulan</label>
              <select name="featured" id="featured" class="form-select">
                <option value="">Semua Status</option>
                <option value="1" {{ ($featured === '1' || $featured === 'true') ? 'selected' : '' }}>Hanya Produk Unggulan</option>
              </select>
            </div>
            <div class="col-md-2">
              <label class="admin-form-label" for="start_date">Dari Tanggal</label>
              <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $start_date }}">
            </div>
            <div class="col-md-2">
              <label class="admin-form-label" for="end_date">Sampai Tanggal</label>
              <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $end_date }}">
            </div>
            <div class="col-md-2">
              <button type="submit" class="admin-btn admin-btn-primary w-100 justify-content-center">
                <i data-lucide="filter"></i> Terapkan
              </button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>

  <div class="admin-card-body-flush">
    @if(count($products) > 0)
      <div class="table-responsive">
        <table class="admin-table">
          <thead>
            <tr>
              <th style="width: 40px; text-align: center;">
                <input type="checkbox" class="form-check-input select-all-checkbox" style="cursor: pointer;" title="Pilih Semua">
              </th>
              <th style="width: 52px;"></th>
              <th>Katalog</th>
              <th>Nama Produk</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Kategori</th>
              <th>Sektor</th>
              <th style="text-align: right; padding-right: 24px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($products as $p)
              <tr>
                <td style="text-align: center;">
                  <input type="checkbox" value="{{ $p['id'] }}" class="form-check-input row-checkbox" style="cursor: pointer;">
                </td>
                {{-- Icon only: no <img> network requests (was blocking navigate-away) --}}
                <td>
                  <div style="width: 36px; height: 36px; border: 1px solid var(--color-border); border-radius: 6px; background: #F8FAFC; display: flex; align-items: center; justify-content: center; color: var(--color-text-muted);">
                    <i data-lucide="package" style="font-size: 0.95rem;"></i>
                  </div>
                </td>
                @php
                  $gk = $p['group_key'] ?? null;
                  $vMeta = ($gk && isset($variantMeta[$gk])) ? $variantMeta[$gk] : null;
                  $vCount = $vMeta ? (int) $vMeta->total : ($gk ? (int) ($variantCounts[$gk] ?? 1) : 1);
                  $rawGroupTitle = $vMeta && !empty($vMeta->group_title) ? $vMeta->group_title : ($p['group_title'] ?? null);
                  $cleanGroupTitle = $rawGroupTitle
                      ? trim(preg_replace('/[,\s–-]+sensitivity\s*$/i', '', $rawGroupTitle))
                      : $p['title'];
                @endphp
                <td class="cell-code">
                  @if($vCount > 1)
                    <span class="badge border-0" style="background-color: #F1F5F9; color: #475569; font-size: 0.7rem; padding: 3px 7px; font-weight: 600;">Multi varian</span>
                  @else
                    {{ $p['catalog'] ?: '—' }}
                  @endif
                </td>
                <td>
                  <div class="cell-title d-flex align-items-center gap-2 flex-wrap">
                    <span>{{ $vCount > 1 ? $cleanGroupTitle : $p['title'] }}</span>
                    @if($vCount > 1)
                      <span class="badge border-0" style="background-color: #EEF2FF; color: #3730A3; font-size: 0.68rem; padding: 2px 6px; font-weight: 600;" title="Klik Edit untuk mengelola semua varian grup ini">
                        +{{ $vCount - 1 }} varian
                      </span>
                    @endif
                    @if(!empty($p['is_featured']))
                      <span class="badge border-0" style="background-color: #FEF3C7; color: #92400E; font-size: 0.68rem; padding: 2px 6px; font-weight: 600;" title="Produk Unggulan di Beranda">
                        <i data-lucide="star" style="width: 11px; height: 11px; display: inline-block; vertical-align: -1px; fill: #D97706; color: #D97706;"></i> Unggulan
                      </span>
                    @endif
                    @if(!empty($p['search_hits']) && $p['search_hits'] > 0)
                      <span class="badge border-0" style="background-color: #FEF2F2; color: #991B1B; font-size: 0.68rem; padding: 2px 6px; font-weight: 600;" title="Dicari/dilihat {{ $p['search_hits'] }}x oleh pengunjung">
                        <i data-lucide="trending-up" style="width: 11px; height: 11px; display: inline-block; vertical-align: -1px; color: #DC2626;"></i> {{ $p['search_hits'] }}x
                      </span>
                    @endif
                  </div>
                </td>
                <td style="white-space: nowrap; font-weight: 600; color: var(--color-accent);">
                  {{ ($p['price'] ?? 0) > 0 ? 'Rp ' . number_format($p['price'], 0, ',', '.') : 'Hubungi Kami' }}
                </td>
                <td>
                  <span class="admin-badge {{ \App\Models\Product::stockBadgeClass($p['stock'] ?? 0) }}">
                    {{ $p['stock'] ?? 0 }} Unit
                  </span>
                </td>
                <td><span class="admin-badge admin-badge-muted text-capitalize">{{ str_replace('-', ' ', $p['category'] ?? '') }}</span></td>
                <td><span class="admin-badge admin-badge-muted text-capitalize">{{ str_replace('-', ' ', $p['sector'] ?: 'Umum') }}</span></td>
                <td style="text-align: right; padding-right: 20px; white-space: nowrap;">
                  <div class="d-inline-flex align-items-center gap-1 justify-content-end">
                    @can('manage-catalog')
                    <form action="{{ route('admin.products.toggle-featured', ['id' => $p['id']]) }}" method="POST" class="d-inline m-0">
                      @csrf
                      <button type="submit" class="admin-action-link" style="color: {{ !empty($p['is_featured']) ? '#D97706' : 'var(--color-text-muted)' }};" title="{{ !empty($p['is_featured']) ? 'Hapus dari Produk Unggulan' : 'Jadikan Produk Unggulan Beranda' }}">
                        <i data-lucide="star" style="{{ !empty($p['is_featured']) ? 'fill: #D97706;' : '' }}"></i>
                      </button>
                    </form>
                    @endcan
                    <a href="{{ url('/produk/detail') }}?id={{ $p['id'] }}" target="_blank" class="admin-action-link view" title="Lihat di Web">
                      <i data-lucide="eye"></i>
                    </a>
                    <button type="button" class="admin-action-link btn-copy-link" data-url="{{ url('/produk/detail') }}?id={{ $p['id'] }}" title="Salin link">
                      <i data-lucide="clipboard"></i>
                    </button>
                    @can('manage-catalog')
                    <a href="{{ route('admin.products.edit', ['id' => $p['id']]) }}" class="admin-action-link edit" title="Edit Produk">
                      <i data-lucide="file-edit"></i>
                    </a>
                    <form action="{{ route('admin.products.destroy', ['id' => $p['id']]) }}" method="POST" class="d-inline form-delete m-0" data-name="{{ e($p['title'] ?? '') }}">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="admin-action-link delete" title="Hapus Produk">
                        <i data-lucide="trash-2"></i>
                      </button>
                    </form>
                    @endcan
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      @if($totalPages > 1)
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-top: 1px solid var(--color-border);">
          <span style="font-size: 0.72rem; color: var(--color-text-muted); letter-spacing: 0.5px;">
            Halaman <strong style="color: var(--color-text-main);">{{ $currentPage }}</strong> dari <strong style="color: var(--color-text-main);">{{ $totalPages }}</strong>
          </span>
          <nav aria-label="Navigasi halaman">
            <ul class="pagination pagination-sm mb-0">
              <li class="page-item {{ $currentPage <= 1 ? 'disabled' : '' }}">
                <a class="page-link" href="{{ route('admin.products', array_merge(request()->query(), ['page' => $currentPage - 1])) }}" aria-label="Sebelumnya">
                  <i data-lucide="chevron-left"></i>
                </a>
              </li>
              @php
                $window = 2;
                $start = max(1, $currentPage - $window);
                $end = min($totalPages, $currentPage + $window);
              @endphp
              @if($start > 1)
                <li class="page-item"><a class="page-link" href="{{ route('admin.products', array_merge(request()->query(), ['page' => 1])) }}">1</a></li>
                @if($start > 2)
                  <li class="page-item disabled"><span class="page-link">…</span></li>
                @endif
              @endif
              @for($i = $start; $i <= $end; $i++)
                <li class="page-item {{ $currentPage == $i ? 'active' : '' }}">
                  <a class="page-link" href="{{ route('admin.products', array_merge(request()->query(), ['page' => $i])) }}">{{ $i }}</a>
                </li>
              @endfor
              @if($end < $totalPages)
                @if($end < $totalPages - 1)
                  <li class="page-item disabled"><span class="page-link">…</span></li>
                @endif
                <li class="page-item"><a class="page-link" href="{{ route('admin.products', array_merge(request()->query(), ['page' => $totalPages])) }}">{{ $totalPages }}</a></li>
              @endif
              <li class="page-item {{ $currentPage >= $totalPages ? 'disabled' : '' }}">
                <a class="page-link" href="{{ route('admin.products', array_merge(request()->query(), ['page' => $currentPage + 1])) }}" aria-label="Berikutnya">
                  <i data-lucide="chevron-right"></i>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      @endif

    @else
      <x-admin.empty-state 
        icon="package" 
        message="Produk tidak ditemukan. Coba ubah filter atau kata kunci pencarian." 
        :action-url="route('admin.products')" 
        action-label="Reset Filter" 
        action-class="admin-btn-ghost" />
    @endif
  </div>

</div>

<x-admin.bulk-action-bar :route="route('admin.products.bulk-destroy')" label="produk" />

{{-- Modal Import Excel / Spreadsheet --}}
<div class="modal fade" id="importExcelModal" tabindex="-1" aria-labelledby="importExcelModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border: 2px solid var(--color-border); border-radius: 12px; box-shadow: var(--shadow-md);">
      <div class="modal-header" style="border-bottom: 1px solid var(--color-border); background: var(--color-surface-2);">
        <div>
          <span class="admin-badge admin-badge-accent mb-1">Spreadsheet Import</span>
          <h5 class="modal-title fw-bold" id="importExcelModalLabel" style="color: var(--color-text-main);">Impor Produk via Excel / CSV</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4">
          <div class="mb-3 p-3" style="background: #FFF5F5; border: 1px solid #FED7D7; border-radius: 8px;">
            <div class="d-flex align-items-start gap-2">
              <i data-lucide="info" style="color: var(--color-accent); flex-shrink: 0; width: 18px; height: 18px; margin-top: 2px;"></i>
              <div class="small" style="color: #742A2A;">
                <strong>Panduan Pengisian:</strong>
                <ul class="mb-0 ps-3 mt-1" style="font-size: 0.82rem;">
                  <li>Unduh template resmi berformat multi-sheet di bawah.</li>
                  <li><strong>Sheet 1 (Data Produk)</strong>: Isi nama produk & kategori (wajib). Harga & stok berupa angka.</li>
                  <li><strong>Sheet 2 (Panduan & Referensi)</strong>: Berisi daftar ID & kunci resmi Kategori, Sektor, dan Prinsipal.</li>
                  <li>Sistem otomatis melewati (skip) produk duplikat jika judul atau nomor katalog sudah ada di database/file.</li>
                </ul>
              </div>
            </div>
          </div>

          <div class="mb-3 text-center">
            <a href="{{ route('admin.products.import.template') }}" class="admin-btn admin-btn-outline w-100 justify-content-center">
              <i data-lucide="download"></i> Unduh Template Excel (.xlsx)
            </a>
          </div>

          <div class="mb-2">
            <label for="excel_file" class="admin-form-label">Pilih File Spreadsheet <span style="color: var(--color-accent);">*</span></label>
            <input class="form-control" type="file" id="excel_file" name="excel_file" accept=".xlsx,.xls,.csv" required>
            <div class="form-text small" style="color: var(--color-text-muted);">Mendukung format .xlsx, .xls, atau .csv (Maks. 10MB)</div>
          </div>
        </div>
        <div class="modal-footer" style="border-top: 1px solid var(--color-border); background: var(--color-surface-2);">
          <button type="button" class="admin-btn admin-btn-outline" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="admin-btn admin-btn-primary">
            <i data-lucide="cloud-upload"></i> Upload & Proses Impor
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('admin_scripts')
<script @nonce>
  document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('import') === '1' || window.location.hash === '#import') {
      const modalEl = document.getElementById('importExcelModal');
      if (modalEl && window.bootstrap) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    }
  });

  const sg = document.getElementById('search-group');
  const si = document.getElementById('local-search-input');
  if (sg && si) {
    si.addEventListener('focus', () => sg.style.borderColor = 'var(--color-accent)');
    si.addEventListener('blur',  () => sg.style.borderColor = 'var(--color-border)');
  }

  document.querySelectorAll('.form-delete').forEach(form => {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      const name = this.getAttribute('data-name');
      Swal.fire({
        title: 'Hapus Produk?',
        text: `Hapus "${name}"? Tidak bisa dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
          confirmButton: 'admin-btn admin-btn-danger mx-2',
          cancelButton: 'admin-btn admin-btn-ghost mx-2'
        },
        buttonsStyling: false
      }).then(r => { if (r.isConfirmed) this.submit(); });
    });
  });
</script>
@endsection
