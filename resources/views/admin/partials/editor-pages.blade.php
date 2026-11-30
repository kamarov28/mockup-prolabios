@php
  $activeTab = request('tab', 'profil');
  $pagesConfig = [
    'profil' => [
      'label' => 'Profil',
      'icon' => 'building',
      'url' => url('/profil'),
      'badge' => 'Halaman /profil',
      'heading' => 'Halaman Profil Perusahaan',
      'desc' => 'Atur judul utama, pengantar singkat, dan narasi operasional perusahaan yang tampil di halaman Profil.',
      'title_key' => 'profil_title',
      'title_label' => 'Judul Utama Halaman Profil',
      'subtitle_key' => 'profil_subtitle',
      'subtitle_label' => 'Subjudul / Pengantar Singkat',
      'subtitle_hint' => 'Mendukung cetak tebal sederhana seperti <strong>PT. Prolabios Mitra Analitika (PMA)</strong>.',
    ],
    'layanan' => [
      'label' => 'Layanan',
      'icon' => 'settings',
      'url' => url('/layanan'),
      'badge' => 'Halaman /layanan',
      'heading' => 'Halaman Layanan Teknis',
      'desc' => 'Sesuaikan judul dan deskripsi pengantar di bagian atas halaman Layanan Purna Jual & Rekayasa Lab.',
      'title_key' => 'services_title',
      'title_label' => 'Judul Utama Halaman Layanan',
      'subtitle_key' => 'services_subtitle',
      'subtitle_label' => 'Subjudul / Deskripsi Layanan',
      'subtitle_hint' => 'Tampil tepat di bawah judul utama pada header halaman Layanan.',
    ],
    'produk' => [
      'label' => 'Produk',
      'icon' => 'package',
      'url' => url('/produk'),
      'badge' => 'Halaman /produk',
      'heading' => 'Halaman Katalog Produk',
      'desc' => 'Atur judul dan keterangan singkat katalog produk & instrumen laboratorium.',
      'title_key' => 'products_title',
      'title_label' => 'Judul Utama Katalog Produk',
      'subtitle_key' => 'products_subtitle',
      'subtitle_label' => 'Subjudul Katalog Produk',
      'subtitle_hint' => 'Ringkasan singkat mengenai jenis produk dan sertifikasi yang tersedia.',
    ],
    'sektor' => [
      'label' => 'Sektor',
      'icon' => 'folder-tree',
      'url' => url('/sektor'),
      'badge' => 'Halaman /sektor',
      'heading' => 'Halaman Sektor Industri',
      'desc' => 'Atur teks pengantar untuk cakupan sektor industri yang dilayani perusahaan.',
      'title_key' => 'sectors_title',
      'title_label' => 'Judul Utama Halaman Sektor',
      'subtitle_key' => 'sectors_subtitle',
      'subtitle_label' => 'Subjudul Sektor Industri',
      'subtitle_hint' => 'Menjelaskan segmen industri seperti farmasi, pangan, riset, dan pengolahan air.',
    ],
    'informasi' => [
      'label' => 'Informasi',
      'icon' => 'newspaper',
      'url' => url('/informasi'),
      'badge' => 'Halaman /informasi',
      'heading' => 'Halaman Berita & Artikel',
      'desc' => 'Atur judul dan deskripsi halaman pusat informasi, berita, dan artikel edukasi.',
      'title_key' => 'info_title',
      'title_label' => 'Judul Utama Halaman Informasi',
      'subtitle_key' => 'info_subtitle',
      'subtitle_label' => 'Subjudul Pusat Informasi',
      'subtitle_hint' => 'Tampil pada header daftar berita dan artikel (tidak mengubah judul artikel satuan).',
    ],
    'kontak' => [
      'label' => 'Kontak',
      'icon' => 'message-square',
      'url' => url('/kontak'),
      'badge' => 'Halaman /kontak',
      'heading' => 'Halaman Kontak & Layanan Pelanggan',
      'desc' => 'Atur ajakan konsultasi di bagian atas halaman formulir kontak.',
      'title_key' => 'contact_title',
      'title_label' => 'Judul Utama Halaman Kontak',
      'subtitle_key' => 'contact_subtitle',
      'subtitle_label' => 'Subjudul / Ajakan Konsultasi',
      'subtitle_hint' => 'Nomor telepon, email, dan peta alamat diatur di tab Kontak & Alamat.',
    ],
  ];
@endphp

<div class="admin-card">
  <div class="admin-card-header pb-0" style="background: var(--color-surface); border-bottom: 1px solid var(--color-border);">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
      <span class="text-secondary small">Pilih halaman yang ingin diubah teksnya:</span>
      <span class="text-secondary small"><i data-lucide="info" style="width: 14px; height: 14px;" class="me-1"></i>Perubahan disimpan sekaligus untuk semua tab di bawah.</span>
    </div>
    <ul class="nav nav-pills flex-wrap" id="pagesTabs" role="tablist" style="gap: 8px; margin-bottom: 14px;">
      @foreach($pagesConfig as $slug => $cfg)
        <li class="nav-item" role="presentation">
          <button
            class="admin-btn admin-btn-outline {{ $activeTab === $slug ? 'active' : '' }}"
            id="{{ $slug }}-tab"
            data-bs-toggle="tab"
            data-bs-target="#{{ $slug }}-panel"
            type="button"
            role="tab"
            aria-selected="{{ $activeTab === $slug ? 'true' : 'false' }}"
            style="font-size: 0.8rem; padding: 7px 16px; border-radius: 6px;">
            <i data-lucide="{{ $cfg['icon'] }}" class="me-1"></i>
            <span>{{ $cfg['label'] }}</span>
          </button>
        </li>
      @endforeach
    </ul>
  </div>

  <form action="{{ route('admin.home.update') }}" method="POST" class="admin-card-body p-4" style="background: var(--color-surface);">
    @csrf
    <input type="hidden" name="section" value="pages">
    <input type="hidden" name="tab" value="{{ $activeTab }}">

    <div class="tab-content" id="pagesTabsContent">
      @foreach($pagesConfig as $slug => $cfg)
        @php
          $tKey = $cfg['title_key'];
          $sKey = $cfg['subtitle_key'];
        @endphp
        <div class="tab-pane fade {{ $activeTab === $slug ? 'show active' : '' }}" id="{{ $slug }}-panel" role="tabpanel">
          <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4 pb-3" style="border-bottom: 1px solid var(--color-border);">
            <div>
              <span class="admin-card-header-label">{{ strtoupper($cfg['badge']) }}</span>
              <h2 class="h5 fw-bold mb-1" style="font-family: var(--font-headline); color: var(--color-text-main);">{{ $cfg['heading'] }}</h2>
              <p class="text-secondary small mb-0">{{ $cfg['desc'] }}</p>
            </div>
            <a href="{{ $cfg['url'] }}" target="_blank" rel="noopener noreferrer" class="admin-btn admin-btn-ghost" style="font-size: 0.78rem; padding: 6px 14px;">
              <span>Buka Halaman</span> <i data-lucide="external-link" class="ms-1" style="width: 14px; height: 14px;"></i>
            </a>
          </div>

          <div class="row g-4">
            <div class="col-12">
              <label for="{{ $tKey }}" class="admin-form-label mb-2">{{ $cfg['title_label'] }}</label>
              <input
                type="text"
                class="form-control @error($tKey) is-invalid @enderror"
                id="{{ $tKey }}"
                name="{{ $tKey }}"
                value="{{ old($tKey, html_entity_decode((string) ($homeData[$tKey] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}">
              @error($tKey) <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
              <label for="{{ $sKey }}" class="admin-form-label mb-2">{{ $cfg['subtitle_label'] }}</label>
              <textarea
                class="form-control @error($sKey) is-invalid @enderror"
                id="{{ $sKey }}"
                name="{{ $sKey }}"
                rows="3">{{ old($sKey, html_entity_decode((string) ($homeData[$sKey] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}</textarea>
              @error($sKey) <div class="invalid-feedback">{{ $message }}</div> @enderror
              <div class="form-text text-secondary mt-1 small">{!! $cfg['subtitle_hint'] !!}</div>
            </div>

            @if($slug === 'profil')
              <div class="col-12 pt-2">
                <div class="p-3 p-md-4 rounded" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
                  <div class="mb-3">
                    <span class="admin-badge admin-badge-accent mb-2">Narasi Utama Profil</span>
                    <h3 class="h6 fw-bold mb-0" style="font-family: var(--font-headline);">Bagian Fokus Operasional &amp; Spesialisasi</h3>
                  </div>

                  <div class="mb-3">
                    <label for="profil_story_title" class="admin-form-label mb-2">Sub-Judul Bagian Operasional</label>
                    <input
                      type="text"
                      class="form-control @error('profil_story_title') is-invalid @enderror"
                      id="profil_story_title"
                      name="profil_story_title"
                      value="{{ old('profil_story_title', html_entity_decode((string) ($homeData['profil_story_title'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')) }}">
                    @error('profil_story_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                  </div>

                  <div>
                    <label for="profil_story_body" class="admin-form-label mb-2">Paragraf Deskripsi Perusahaan</label>
                    <textarea
                      class="form-control @error('profil_story_body') is-invalid @enderror"
                      id="profil_story_body"
                      name="profil_story_body"
                      rows="6">{{ old('profil_story_body', $homeData['profil_story_body'] ?? '') }}</textarea>
                    @error('profil_story_body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text text-secondary mt-2 small">
                      Bisa langsung tulis teks paragraf biasa (pisahkan antar paragraf dengan tombol Enter 2x) atau gunakan tag HTML ringan seperti <code>&lt;p&gt;</code>, <code>&lt;strong&gt;</code>, dan <code>&lt;em&gt;</code>.
                    </div>
                  </div>
                </div>
              </div>
            @endif
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-4 pt-4 d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-top: 1px solid var(--color-border);">
      <span class="text-secondary small">Tips: Kosongkan kotak jika ingin mengembalikan ke teks bawaan sistem.</span>
      <button type="submit" class="admin-btn admin-btn-accent px-4 py-2" style="font-size: 0.82rem;">
        <i data-lucide="save" class="me-1"></i> SIMPAN TEKS HALAMAN
      </button>
    </div>
  </form>
</div>