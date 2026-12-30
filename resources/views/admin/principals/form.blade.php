@extends('admin.layout')

@php
  $isEdit = isset($principal);
  $titleText = $isEdit ? 'Edit Prinsipal' : 'Tambah Prinsipal';

  $initialCategories = old('categories');
  if (is_null($initialCategories) && $isEdit) {
      $initialCategories = $principal->categories->map(function ($cat) {
          return [
              'id' => $cat->id,
              'name' => $cat->name,
              'image_url' => $cat->image,
              'subcategories' => $cat->children->map(function ($sub) {
                  return [
                      'id' => $sub->id,
                      'name' => $sub->name,
                      'image_url' => $sub->image,
                  ];
              })->values()->all(),
          ];
      })->values()->all();
  }
  $initialCategories = is_array($initialCategories) ? array_values($initialCategories) : [];
@endphp

@section('title', $isEdit ? 'Edit Prinsipal' : 'Tambah Prinsipal Baru')
@section('page_title', $titleText)

@section('admin_content')

<x-admin.page-header
  label="Mitra & Partner"
  :title="$titleText"
  :backUrl="route('admin.principals')"
  :editing="$isEdit ? $principal->name : null"
  description="Kelola profil prinsipal, logo, 3 foto profil, serta daftar kategori dan sub-kategori produk khusus prinsipal ini." />

<x-admin.form-card
  title="Data, Profil & Kategori Prinsipal"
  :action="$isEdit ? route('admin.principals.update', $principal->id) : route('admin.principals.store')"
  :is-edit="$isEdit"
  has-files>

    <div class="d-flex flex-column gap-4">

      <div class="row g-3">
        <div class="col-md-5">
          <div class="admin-form-group mb-0">
            <label for="name" class="admin-form-label">Nama Prinsipal / Brand <span style="color: var(--color-accent);">*</span></label>
            <input type="text" class="form-control" id="name" name="name"
                   value="{{ old('name', $principal->name ?? '') }}"
                   required placeholder="Contoh: LIOFILCHEM, BIOENDO" autofocus>
          </div>
        </div>
        <div class="col-md-4">
          <div class="admin-form-group mb-0">
            <label for="address" class="admin-form-label">Negara / Alamat Singkat</label>
            <input type="text" class="form-control" id="address" name="address"
                   value="{{ old('address', $principal->address ?? '') }}"
                   placeholder="Contoh: Italy, Germany, South Korea">
          </div>
        </div>
        <div class="col-md-3">
          <div class="admin-form-group mb-0">
            <label for="status" class="admin-form-label">Status Publikasi <span style="color: var(--color-accent);">*</span></label>
            <select class="form-select" id="status" name="status" required>
              <option value="online" {{ old('status', $principal->status ?? 'online') === 'online' ? 'selected' : '' }}>Online (Tampil)</option>
              <option value="draft" {{ old('status', $principal->status ?? 'online') === 'draft' ? 'selected' : '' }}>Draft / Sembunyikan</option>
            </select>
          </div>
        </div>
      </div>
      <div class="admin-form-group mb-0">
        <label for="badge" class="admin-form-label">Badge / Label Singkat Prinsipal <span class="text-muted fw-normal">(Opsional)</span></label>
        <input type="text" class="form-control" id="badge" name="badge"
               maxlength="40"
               value="{{ old('badge', $principal->badge ?? '') }}"
               placeholder="Contoh: Endotoxin, Mikrobiologi, Pump">
        <div class="form-text">Ditampilkan sebagai badge kecil di sebelah kanan nama prinsipal pada kartu daftar katalog.</div>
      </div>

            <div class="admin-form-group mb-0">
        <label for="description" class="admin-form-label">Deskripsi Profil Prinsipal (🇮🇩 Indonesia)</label>
        <textarea class="form-control" id="description" name="description" rows="5"
                  placeholder="Tuliskan profil lengkap prinsipal, sejarah, keahlian manufaktur, serta standar kualitas yang dimiliki...">{{ old('description', $principal->description ?? '') }}</textarea>
        <div class="form-text">Ditampilkan di sisi kanan profil prinsipal saat pengunjung membuka detail prinsipal di katalog produk.</div>
      </div>

      <div class="p-3 rounded" style="background: #F8FAFC; border: 1px dashed #CBD5E1;">
        <label for="description_en" class="admin-form-label d-flex align-items-center gap-2 mb-2">
          <span class="badge bg-primary-subtle text-primary border border-primary-subtle">🇬🇧 English (Opsional)</span>
          <span>Principal Profile Description (EN)</span>
        </label>
        <textarea class="form-control" id="description_en" name="translations[en][description]" rows="4"
                  placeholder="Optional English translation for principal profile description (defaults to Indonesian if left blank)...">{{ old('translations.en.description', $isEdit ? ($principal->getTranslation('description', 'en', false) ?? '') : '') }}</textarea>
      </div>

      <div class="pt-3" style="border-top: 1px solid var(--color-border);">
        <x-admin.image-upload
          label="Logo Prinsipal"
          helpText="Logo ditampilkan di background putih agar brand berwarna gelap tetap terbaca."
          nameFile="logo_file"
          nameUrl="logo_url"
          :valueUrl="old('logo_url', $principal->logo ?? '')"
          previewId="logo-preview"
          :placeholderImage="asset('images/placeholder.svg')"
          boxWidth="100%"
          boxHeight="90px"
        />
      </div>

      @php
        $initialPhotos = old('profile_images_items')
            ? collect(old('profile_images_items'))->pluck('url')->filter()->values()->all()
            : ($isEdit ? $principal->profile_images_list : []);
      @endphp

      <div class="pt-3" style="border-top: 1px solid var(--color-border);">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <div>
            <label class="admin-form-label mb-1">Foto Profil Prinsipal (Bisa Lebih dari 3 Foto)</label>
            <p class="text-muted small mb-0">Tambahkan foto fasilitas produksi, laboratorium R&amp;D, atau aktivitas prinsipal. Tidak ada batasan jumlah foto.</p>
          </div>
          <button type="button" id="btn-add-profile-photo" class="admin-btn admin-btn-outline admin-btn-sm">
            <i data-lucide="plus"></i> Tambah Foto Profil
          </button>
        </div>

        <div id="principal-photos-container" class="row g-3">
          @foreach($initialPhotos as $pIdx => $photoUrl)
            <div class="col-md-4 principal-photo-item" data-photo-index="{{ $pIdx }}">
              <div class="p-3 rounded h-100 d-flex flex-column gap-2" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
                <div class="d-flex align-items-center justify-content-between">
                  <span class="fw-semibold small photo-item-label">Foto Profil #{{ $pIdx + 1 }}</span>
                  <button type="button" class="admin-action-link delete btn-remove-photo" title="Hapus Foto">
                    <i data-lucide="trash-2"></i>
                  </button>
                </div>
                <div class="rounded overflow-hidden bg-white d-flex align-items-center justify-content-center" style="height: 130px; border: 1px solid var(--color-border);">
                  <img src="{{ $photoUrl ?: asset('images/placeholder.svg') }}"
                       class="w-100 h-100 photo-preview-img"
                       style="object-fit: cover;"
                       alt="Preview Foto"
                       data-fallback-src="{{ asset('images/placeholder.svg') }}">
                </div>
                <div>
                  <label class="form-label small text-muted mb-1">Upload File Baru</label>
                  <input type="file" class="form-control form-control-sm photo-file-input"
                         name="profile_images_items[{{ $pIdx }}][file]"
                         accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <div>
                  <label class="form-label small text-muted mb-1">Atau URL Gambar</label>
                  <input type="text" class="form-control form-control-sm photo-url-input"
                         name="profile_images_items[{{ $pIdx }}][url]"
                         value="{{ $photoUrl }}"
                         placeholder="https://example.com/foto.jpg">
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div id="principal-photos-empty" class="text-center py-4 rounded {{ count($initialPhotos) > 0 ? 'd-none' : '' }}" style="border: 1px dashed var(--color-border); background: var(--color-surface-2);">
          <p class="text-muted small mb-2">Belum ada foto profil ditambahkan untuk prinsipal ini.</p>
          <button type="button" id="btn-add-profile-photo-empty" class="admin-btn admin-btn-outline admin-btn-sm d-inline-flex">
            <i data-lucide="plus"></i> Tambah Foto Pertama
          </button>
        </div>
      </div>

      {{-- Repeater Kategori & Sub-Kategori Prinsipal --}}
      <div class="pt-4" style="border-top: 1px solid var(--color-border);">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <div>
            <label class="admin-form-label mb-1 d-flex align-items-center gap-2">
              <i data-lucide="folder-tree" style="width: 16px; height: 16px; color: var(--color-accent);"></i>
              Kategori &amp; Sub-Kategori Produk Prinsipal
            </label>
            <p class="text-muted small mb-0">
              Susun hierarki kategori (contoh: <em>Clinical</em>, <em>Pharmaceutical</em>) dan sub-kategori di bawahnya (contoh: <em>Gel Clot</em>). Pilihan ini akan otomatis muncul saat menambahkan produk baru untuk prinsipal ini.
            </p>
          </div>
          <button type="button" id="btn-add-principal-category" class="admin-btn admin-btn-outline admin-btn-sm">
            <i data-lucide="plus"></i> Tambah Kategori Utama
          </button>
        </div>

        <div id="principal-categories-container" class="d-flex flex-column gap-3">
          @foreach($initialCategories as $cIdx => $catItem)
            @php $catImg = $catItem['image_url'] ?? ''; @endphp
            <div class="p-3 rounded principal-category-block" data-cat-index="{{ $cIdx }}" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
              <input type="hidden" name="categories[{{ $cIdx }}][id]" value="{{ $catItem['id'] ?? '' }}">
              <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge bg-dark text-white" style="font-size: 0.7rem;">Kategori Utama</span>
                <input type="text" class="form-control form-control-sm fw-semibold" style="flex: 1 1 220px;"
                       name="categories[{{ $cIdx }}][name]"
                       value="{{ $catItem['name'] ?? '' }}"
                       placeholder="Nama Kategori Utama (misal: Clinical)" required>
                <button type="button" class="admin-btn admin-btn-outline btn-add-subcat flex-shrink-0" style="height: 31px; padding: 0 10px; font-size: 0.76rem;">
                  <i data-lucide="plus" style="width: 13px; height: 13px;"></i> Sub-Kategori
                </button>
                <button type="button" class="admin-action-link delete btn-remove-cat flex-shrink-0" title="Hapus Kategori Utama">
                  <i data-lucide="trash-2"></i>
                </button>
              </div>

              {{-- Gambar Kategori Utama (Opsional) --}}
              <div class="d-flex flex-wrap align-items-center gap-2 mb-3 p-2 rounded bg-white cat-img-box" style="border: 1px solid var(--color-border);">
                <img src="{{ $catImg ?: asset('images/placeholder.svg') }}"
                     class="rounded flex-shrink-0 cat-thumb-preview"
                     style="width: 48px; height: 36px; object-fit: cover; border: 1px solid var(--color-border);"
                     alt="Preview"
                     data-fallback-src="{{ asset('images/placeholder.svg') }}">
                <div style="flex: 1 1 170px;">
                  <input type="file" class="form-control form-control-sm cat-thumb-file"
                         name="categories[{{ $cIdx }}][image_file]"
                         accept="image/jpeg,image/png,image/gif,image/webp"
                         title="Upload gambar kategori">
                </div>
                <div style="flex: 1 1 190px;">
                  <input type="text" class="form-control form-control-sm cat-thumb-url"
                         name="categories[{{ $cIdx }}][image_url]"
                         value="{{ $catImg }}"
                         placeholder="Atau URL gambar kategori (opsional)">
                </div>
              </div>

              <div class="ps-4 d-flex flex-column gap-2 subcat-list" style="border-left: 2px dashed var(--color-border);">
                @php $subs = is_array($catItem['subcategories'] ?? null) ? array_values($catItem['subcategories']) : []; @endphp
                @foreach($subs as $sIdx => $subItem)
                  @php $subImg = $subItem['image_url'] ?? ''; @endphp
                  <div class="p-2 rounded bg-white subcat-row" style="border: 1px solid var(--color-border);">
                    <div class="d-flex align-items-center gap-2 mb-2">
                      <i data-lucide="corner-down-right" class="text-muted flex-shrink-0" style="width: 14px; height: 14px;"></i>
                      <input type="hidden" name="categories[{{ $cIdx }}][subcategories][{{ $sIdx }}][id]" value="{{ $subItem['id'] ?? '' }}">
                      <input type="text" class="form-control form-control-sm fw-medium"
                             name="categories[{{ $cIdx }}][subcategories][{{ $sIdx }}][name]"
                             value="{{ $subItem['name'] ?? '' }}"
                             placeholder="Nama Sub-Kategori (misal: Gel Clot)" required>
                      <button type="button" class="admin-action-link delete btn-remove-subcat flex-shrink-0" title="Hapus Sub-Kategori">
                        <i data-lucide="x"></i>
                      </button>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2 ps-3 cat-img-box">
                      <img src="{{ $subImg ?: asset('images/placeholder.svg') }}"
                           class="rounded flex-shrink-0 cat-thumb-preview"
                           style="width: 44px; height: 32px; object-fit: cover; border: 1px solid var(--color-border);"
                           alt="Preview"
                           data-fallback-src="{{ asset('images/placeholder.svg') }}">
                      <div style="flex: 1 1 160px;">
                        <input type="file" class="form-control form-control-sm cat-thumb-file"
                               name="categories[{{ $cIdx }}][subcategories][{{ $sIdx }}][image_file]"
                               accept="image/jpeg,image/png,image/gif,image/webp">
                      </div>
                      <div style="flex: 1 1 180px;">
                        <input type="text" class="form-control form-control-sm cat-thumb-url"
                               name="categories[{{ $cIdx }}][subcategories][{{ $sIdx }}][image_url]"
                               value="{{ $subImg }}"
                               placeholder="Atau URL gambar sub-kategori">
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>

        <div id="principal-categories-empty" class="text-center py-4 rounded {{ count($initialCategories) > 0 ? 'd-none' : '' }}" style="border: 1px dashed var(--color-border); background: var(--color-surface-2);">
          <p class="text-muted small mb-2">Belum ada kategori khusus untuk prinsipal ini.</p>
          <button type="button" id="btn-add-principal-category-empty" class="admin-btn admin-btn-outline admin-btn-sm d-inline-flex">
            <i data-lucide="plus"></i> Tambah Kategori Pertama
          </button>
        </div>
      </div>

    </div>

          <div class="pt-3" style="border-top: 1px solid var(--color-border);">
        <div class="mb-3">
          <label class="admin-form-label mb-1">Dokumen PDF Prinsipal (Opsional — Schedule &amp; Katalog)</label>
          <p class="text-muted small mb-0">Jika diisi, card preview PDF akan otomatis tampil di atas daftar kategori pada halaman publik prinsipal ini.</p>
        </div>
        <div class="row g-3">
          @php
            $pdfFields = [
              ['label' => 'Schedule (PDF)', 'file' => 'schedule_pdf_file', 'url' => 'schedule_pdf_url', 'remove' => 'remove_schedule_pdf', 'val' => old('schedule_pdf_url', $principal->schedule_pdf ?? '')],
              ['label' => 'Katalog (PDF)',  'file' => 'catalog_pdf_file',  'url' => 'catalog_pdf_url',  'remove' => 'remove_catalog_pdf',  'val' => old('catalog_pdf_url', $principal->catalog_pdf ?? '')],
            ];
          @endphp
          @foreach($pdfFields as $pf)
            <div class="col-md-6">
              <div class="p-3 rounded h-100" style="border: 1px solid var(--color-border); background: var(--color-surface-2);">
                <label class="form-label fw-semibold small mb-2">{{ $pf['label'] }}</label>
                <div class="mb-2">
                  <label class="form-label small text-muted mb-1">Upload File PDF (maks. 20MB)</label>
                  <input type="file" class="form-control form-control-sm" name="{{ $pf['file'] }}" accept="application/pdf,.pdf">
                </div>
                <div class="mb-2">
                  <label class="form-label small text-muted mb-1">Atau URL PDF</label>
                  <input type="text" class="form-control form-control-sm" name="{{ $pf['url'] }}" value="{{ $pf['val'] }}" placeholder="https://example.com/dokumen.pdf">
                </div>
                @if(!empty($pf['val']))
                  @php
                    $pfUrl = preg_match('#^https?://#i', $pf['val']) ? $pf['val'] : asset($pf['val']);
                  @endphp
                  <div class="d-flex align-items-center justify-content-between pt-2 mt-2" style="border-top: 1px dashed var(--color-border);">
                    <a href="{{ $pfUrl }}" target="_blank" rel="noopener" class="small fw-semibold text-decoration-none">
                      <i data-lucide="file-text" style="width:14px;height:14px;"></i> Lihat PDF saat ini
                    </a>
                    <label class="form-check form-check-inline mb-0 small text-danger">
                      <input type="checkbox" class="form-check-input" name="{{ $pf['remove'] }}" value="1">
                      <span class="form-check-label">Hapus PDF</span>
                    </label>
                  </div>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </div>
<div class="d-flex justify-content-between align-items-center gap-3 mt-5 pt-4" style="border-top: 1px solid var(--color-border);">
      <a href="{{ route('admin.principals') }}" class="admin-btn admin-btn-outline">
        <i data-lucide="arrow-left"></i> Batal
      </a>
      <button type="submit" class="admin-btn admin-btn-primary">
        <i data-lucide="check"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Prinsipal' }}
      </button>
    </div>
</x-admin.form-card>

@endsection

@section('admin_scripts')
<script @nonce>
(function () {
  const container = document.getElementById('principal-categories-container');
  const emptyBox  = document.getElementById('principal-categories-empty');
  let catCounter  = container ? container.querySelectorAll('.principal-category-block').length : 0;

  function syncEmptyState() {
    if (!container || !emptyBox) return;
    const hasItems = container.querySelectorAll('.principal-category-block').length > 0;
    emptyBox.classList.toggle('d-none', hasItems);
  }

  function refreshIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
  }

  function createSubcatRow(catIdx, subIdx) {
    const row = document.createElement('div');
    row.className = 'p-2 rounded bg-white subcat-row';
    row.style.cssText = 'border: 1px solid var(--color-border);';
    row.innerHTML = `
      <div class="d-flex align-items-center gap-2 mb-2">
        <i data-lucide="corner-down-right" class="text-muted flex-shrink-0" style="width: 14px; height: 14px;"></i>
        <input type="hidden" name="categories[${catIdx}][subcategories][${subIdx}][id]" value="">
        <input type="text" class="form-control form-control-sm fw-medium"
               name="categories[${catIdx}][subcategories][${subIdx}][name]"
               placeholder="Nama Sub-Kategori (misal: Gel Clot)" required>
        <button type="button" class="admin-action-link delete btn-remove-subcat flex-shrink-0" title="Hapus Sub-Kategori">
          <i data-lucide="x"></i>
        </button>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2 ps-3 cat-img-box">
        <img src="${placeholderUrl}" class="rounded flex-shrink-0 cat-thumb-preview"
             style="width: 44px; height: 32px; object-fit: cover; border: 1px solid var(--color-border);" alt="Preview">
        <div style="flex: 1 1 160px;">
          <input type="file" class="form-control form-control-sm cat-thumb-file"
                 name="categories[${catIdx}][subcategories][${subIdx}][image_file]"
                 accept="image/jpeg,image/png,image/gif,image/webp">
        </div>
        <div style="flex: 1 1 180px;">
          <input type="text" class="form-control form-control-sm cat-thumb-url"
                 name="categories[${catIdx}][subcategories][${subIdx}][image_url]"
                 placeholder="Atau URL gambar sub-kategori">
        </div>
      </div>
    `;
    return row;
  }

  function addCategoryBlock() {
    if (!container) return;
    const idx = catCounter++;
    const block = document.createElement('div');
    block.className = 'p-3 rounded principal-category-block';
    block.setAttribute('data-cat-index', idx);
    block.style.cssText = 'background: var(--color-surface-2); border: 1px solid var(--color-border);';
    block.innerHTML = `
      <input type="hidden" name="categories[${idx}][id]" value="">
      <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <span class="badge bg-dark text-white" style="font-size: 0.7rem;">Kategori Utama</span>
        <input type="text" class="form-control form-control-sm fw-semibold" style="flex: 1 1 220px;"
               name="categories[${idx}][name]"
               placeholder="Nama Kategori Utama (misal: Clinical)" required>
        <button type="button" class="admin-btn admin-btn-outline btn-add-subcat flex-shrink-0" style="height: 31px; padding: 0 10px; font-size: 0.76rem;">
          <i data-lucide="plus" style="width: 13px; height: 13px;"></i> Sub-Kategori
        </button>
        <button type="button" class="admin-action-link delete btn-remove-cat flex-shrink-0" title="Hapus Kategori Utama">
          <i data-lucide="trash-2"></i>
        </button>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2 mb-3 p-2 rounded bg-white cat-img-box" style="border: 1px solid var(--color-border);">
        <img src="${placeholderUrl}" class="rounded flex-shrink-0 cat-thumb-preview"
             style="width: 48px; height: 36px; object-fit: cover; border: 1px solid var(--color-border);" alt="Preview">
        <div style="flex: 1 1 170px;">
          <input type="file" class="form-control form-control-sm cat-thumb-file"
                 name="categories[${idx}][image_file]"
                 accept="image/jpeg,image/png,image/gif,image/webp">
        </div>
        <div style="flex: 1 1 190px;">
          <input type="text" class="form-control form-control-sm cat-thumb-url"
                 name="categories[${idx}][image_url]"
                 placeholder="Atau URL gambar kategori (opsional)">
        </div>
      </div>
      <div class="ps-4 d-flex flex-column gap-2 subcat-list" style="border-left: 2px dashed var(--color-border);"></div>
    `;
    container.appendChild(block);
    syncEmptyState();
    refreshIcons();
    block.querySelector('input[type="text"]')?.focus();
  }

  container?.addEventListener('change', function (e) {
    if (e.target.classList.contains('cat-thumb-file') && e.target.files && e.target.files[0]) {
      const box = e.target.closest('.cat-img-box');
      const img = box?.querySelector('.cat-thumb-preview');
      const reader = new FileReader();
      reader.onload = function (ev) { if (img) img.src = ev.target.result; };
      reader.readAsDataURL(e.target.files[0]);
    }
  });

  container?.addEventListener('input', function (e) {
    if (e.target.classList.contains('cat-thumb-url')) {
      const box = e.target.closest('.cat-img-box');
      const img = box?.querySelector('.cat-thumb-preview');
      if (img) img.src = e.target.value.trim() || placeholderUrl;
    }
  });

  // Repeater Foto Profil Prinsipal (Dinamis)
  const photoContainer = document.getElementById('principal-photos-container');
  const photoEmptyBox  = document.getElementById('principal-photos-empty');
  const placeholderUrl = "{{ asset('images/placeholder.svg') }}";
  let photoCounter     = photoContainer ? photoContainer.querySelectorAll('.principal-photo-item').length : 0;

  function syncPhotoNumbers() {
    if (!photoContainer) return;
    const items = photoContainer.querySelectorAll('.principal-photo-item');
    items.forEach(function (item, i) {
      const lbl = item.querySelector('.photo-item-label');
      if (lbl) lbl.textContent = 'Foto Profil #' + (i + 1);
    });
    if (photoEmptyBox) {
      photoEmptyBox.classList.toggle('d-none', items.length > 0);
    }
  }

  function addProfilePhotoCard() {
    if (!photoContainer) return;
    const idx = photoCounter++;
    const col = document.createElement('div');
    col.className = 'col-md-4 principal-photo-item';
    col.setAttribute('data-photo-index', idx);
    col.innerHTML = `
      <div class="p-3 rounded h-100 d-flex flex-column gap-2" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
        <div class="d-flex align-items-center justify-content-between">
          <span class="fw-semibold small photo-item-label">Foto Profil</span>
          <button type="button" class="admin-action-link delete btn-remove-photo" title="Hapus Foto">
            <i data-lucide="trash-2"></i>
          </button>
        </div>
        <div class="rounded overflow-hidden bg-white d-flex align-items-center justify-content-center" style="height: 130px; border: 1px solid var(--color-border);">
          <img src="${placeholderUrl}" class="w-100 h-100 photo-preview-img" style="object-fit: cover;" alt="Preview Foto">
        </div>
        <div>
          <label class="form-label small text-muted mb-1">Upload File Baru</label>
          <input type="file" class="form-control form-control-sm photo-file-input"
                 name="profile_images_items[${idx}][file]"
                 accept="image/jpeg,image/png,image/gif,image/webp">
        </div>
        <div>
          <label class="form-label small text-muted mb-1">Atau URL Gambar</label>
          <input type="text" class="form-control form-control-sm photo-url-input"
                 name="profile_images_items[${idx}][url]"
                 placeholder="https://example.com/foto.jpg">
        </div>
      </div>
    `;
    photoContainer.appendChild(col);
    syncPhotoNumbers();
    refreshIcons();
  }

  document.getElementById('btn-add-profile-photo')?.addEventListener('click', addProfilePhotoCard);
  document.getElementById('btn-add-profile-photo-empty')?.addEventListener('click', addProfilePhotoCard);

  photoContainer?.addEventListener('click', function (e) {
    const remBtn = e.target.closest('.btn-remove-photo');
    if (remBtn) {
      remBtn.closest('.principal-photo-item')?.remove();
      syncPhotoNumbers();
    }
  });

  photoContainer?.addEventListener('change', function (e) {
    if (e.target.classList.contains('photo-file-input') && e.target.files && e.target.files[0]) {
      const card = e.target.closest('.principal-photo-item');
      const img  = card?.querySelector('.photo-preview-img');
      const reader = new FileReader();
      reader.onload = function (ev) {
        if (img) img.src = ev.target.result;
      };
      reader.readAsDataURL(e.target.files[0]);
    }
  });

  photoContainer?.addEventListener('input', function (e) {
    if (e.target.classList.contains('photo-url-input')) {
      const card = e.target.closest('.principal-photo-item');
      const img  = card?.querySelector('.photo-preview-img');
      if (img) img.src = e.target.value.trim() || placeholderUrl;
    }
  });
  document.getElementById('btn-add-principal-category')?.addEventListener('click', addCategoryBlock);
  document.getElementById('btn-add-principal-category-empty')?.addEventListener('click', addCategoryBlock);

  container?.addEventListener('click', function (e) {
    const addSubBtn = e.target.closest('.btn-add-subcat');
    if (addSubBtn) {
      const block = addSubBtn.closest('.principal-category-block');
      const catIdx = block.getAttribute('data-cat-index');
      const subList = block.querySelector('.subcat-list');
      const subIdx = 'n' + Date.now() + Math.floor(Math.random() * 1000);
      const row = createSubcatRow(catIdx, subIdx);
      subList.appendChild(row);
      refreshIcons();
      row.querySelector('input[type="text"]')?.focus();
      return;
    }

    const remCatBtn = e.target.closest('.btn-remove-cat');
    if (remCatBtn) {
      remCatBtn.closest('.principal-category-block')?.remove();
      syncEmptyState();
      return;
    }

    const remSubBtn = e.target.closest('.btn-remove-subcat');
    if (remSubBtn) {
      remSubBtn.closest('.subcat-row')?.remove();
    }
  });
})();
</script>
@endsection