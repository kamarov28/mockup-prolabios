@extends('admin.layout')

@php
  $isEdit     = isset($category) && $category;
  $titleText  = $isEdit ? 'Edit Kategori' : 'Tambah Kategori';
  $actionUrl  = $isEdit
    ? route('admin.categories.update', $category->id)
    : route('admin.categories.store');
@endphp

@section('title', $isEdit ? 'Edit Kategori: ' . $category->name : 'Tambah Kategori')
@section('page_title', $titleText)

@section('admin_content')

<x-admin.page-header
  label="Konten"
  :title="$titleText"
  :backUrl="route('admin.categories.index')"
  :editing="$isEdit ? $category->name : null"
  description="Buat kategori utama atau sub-kategori khusus untuk masing-masing prinsipal." />

<x-admin.form-card
  title="Data Kategori"
  :action="$actionUrl"
  :is-edit="$isEdit"
  max-width="680px">

    <div class="d-flex flex-column gap-4">

      {{-- Prinsipal Pemilik Kategori --}}
      <div class="admin-form-group mb-0">
        <label for="principal_id" class="admin-form-label">Prinsipal / Brand Pemilik <span style="color: var(--color-accent);">*</span></label>
        <select class="form-select" id="principal_id" name="principal_id" required>
          <option value="">-- Pilih Prinsipal --</option>
          @foreach($principals as $pr)
            <option value="{{ $pr->id }}"
              {{ (string)(old('principal_id', $selectedPrincipalId ?? '')) === (string)$pr->id ? 'selected' : '' }}>
              {{ $pr->name }}
            </option>
          @endforeach
        </select>
        <p class="form-text mb-0 mt-2">Setiap prinsipal memiliki daftar kategori dan sub-kategori tersendiri di halaman katalog produk.</p>
      </div>

      {{-- Parent / Induk --}}
      <div class="admin-form-group mb-0">
        <label for="parent_id" class="admin-form-label">Tingkat Hierarki</label>
        <select class="form-select" id="parent_id" name="parent_id">
          <option value="">Kategori Utama (Level 2 — Tampil di Halaman Detail Prinsipal)</option>
          @foreach($parents as $parent)
            <option value="{{ $parent->id }}"
              data-principal="{{ $parent->principal_id }}"
              {{ (string)(old('parent_id', $selectedParentId ?? '')) === (string)$parent->id ? 'selected' : '' }}>
              Sub-kategori (Level 3) dari: {{ $parent->name }} @if($parent->principal) [{{ $parent->principal->name }}] @endif
            </option>
          @endforeach
        </select>
        <p class="form-text mb-0 mt-2">
          Pilih <strong>Kategori Utama</strong> untuk kelompok pertama di bawah prinsipal (contoh: Clinical, Pharmaceutical),
          atau pilih kategori induk jika ingin membuat <strong>Sub-kategori</strong> (contoh: Gel Clot).
        </p>
      </div>

      {{-- Nama --}}
      <div class="admin-form-group mb-0">
        <label for="name" class="admin-form-label">Nama Kategori / Sub-kategori <span style="color: var(--color-accent);">*</span></label>
        <input type="text" class="form-control" id="name" name="name"
               value="{{ old('name', $category->name ?? '') }}"
               placeholder="Contoh: Clinical, Pharmaceutical, atau Gel Clot"
               required autofocus>
      </div>

      {{-- Key / Slug --}}
      <div class="admin-form-group mb-0">
        <label for="key" class="admin-form-label">Key (Slug)</label>
        <input type="text" class="form-control font-monospace" id="key" name="key"
               value="{{ old('key', $category->key ?? '') }}"
               placeholder="Dibuat otomatis dari nama jika dikosongkan"
               pattern="[a-z0-9\-]+"
               title="Hanya huruf kecil, angka, dan tanda hubung">
        <p class="form-text mb-0 mt-2">
          Identifier unik URL. Hanya huruf kecil, angka, dan <code>-</code>. Kosongkan untuk generate otomatis.
        </p>
        @if($isEdit)
          <p class="form-text mb-0 mt-2" style="color: #f59e0b;">
            <i data-lucide="alert-triangle" class="me-1"></i>
            Mengubah key akan ikut meng-update produk yang memakai key lama.
          </p>
        @endif
      </div>

      {{-- Sort Order --}}
      <div class="admin-form-group mb-0" style="max-width: 180px;">
        <label for="sort_order" class="admin-form-label">Urutan Tampil</label>
        <input type="number" class="form-control" id="sort_order" name="sort_order"
               value="{{ old('sort_order', $category->sort_order ?? 0) }}"
               min="0" placeholder="0">
        <p class="form-text mb-0 mt-2">Angka lebih kecil tampil lebih awal.</p>
      </div>

    </div>

    {{-- Buttons --}}
    <div class="d-flex justify-content-between align-items-center gap-3 mt-5 pt-4" style="border-top: 1px solid var(--color-border);">
      <a href="{{ route('admin.categories.index') }}" class="admin-btn admin-btn-outline">
        <i data-lucide="arrow-left"></i> Batal
      </a>
      <button type="submit" class="admin-btn admin-btn-primary">
        <i data-lucide="check"></i> Simpan
      </button>
    </div>
</x-admin.form-card>

@endsection

@section('admin_scripts')
<script @nonce>
  const nameInput = document.getElementById('name');
  const keyInput  = document.getElementById('key');
  const principalSelect = document.getElementById('principal_id');
  const parentSelect = document.getElementById('parent_id');

  function filterParentOptionsByPrincipal() {
    if (!principalSelect || !parentSelect) return;
    const pid = principalSelect.value;
    Array.from(parentSelect.options).forEach(function (opt) {
      if (!opt.value) return;
      const optPrincipal = opt.getAttribute('data-principal') || '';
      const visible = !pid || optPrincipal === pid || optPrincipal === '';
      opt.hidden = !visible;
      if (!visible && opt.selected) {
        parentSelect.value = '';
      }
    });
  }

  principalSelect?.addEventListener('change', filterParentOptionsByPrincipal);
  parentSelect?.addEventListener('change', function () {
    const sel = this.options[this.selectedIndex];
    const p = sel ? sel.getAttribute('data-principal') : '';
    if (p && principalSelect) {
      principalSelect.value = p;
      filterParentOptionsByPrincipal();
    }
  });
  filterParentOptionsByPrincipal();

  nameInput.addEventListener('input', function () {
    if (keyInput.dataset.edited) return;
    const slug = this.value
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9\s\-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');
    keyInput.value = slug;
  });

  keyInput.addEventListener('input', function () {
    this.dataset.edited = this.value ? '1' : '';
  });

  @if($isEdit)
    keyInput.dataset.edited = '1';
  @endif
</script>
@endsection