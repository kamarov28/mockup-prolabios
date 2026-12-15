@php
  $activeTab = request('tab', 'profil');$val = fn (string $k) => old($k, html_entity_decode((string) ($homeData[$k] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

  $pagesConfig = [
    'profil' => [
      'label' => 'Profil', 'icon' => 'building', 'url' => url('/profil'), 'badge' => 'Halaman /profil',
      'heading' => 'Halaman Profil Perusahaan',
      'desc' => 'Atur header halaman, cerita fokus operasional, komitmen mutu, nilai P-R-O, hingga tabel ringkasan perusahaan.',
      'title_key' => 'profil_title', 'title_label' => 'Judul Utama Halaman Profil',
      'subtitle_key' => 'profil_subtitle', 'subtitle_label' => 'Subjudul / Pengantar Singkat',
    ],
    'layanan' => [
      'label' => 'Layanan', 'icon' => 'settings', 'url' => url('/layanan'), 'badge' => 'Halaman /layanan',
      'heading' => 'Halaman Layanan Teknis',
      'desc' => 'Atur header halaman serta detail konten untuk ke-3 layanan utama (Perawatan, Desain Lab, dan Pelatihan).',
      'title_key' => 'services_title', 'title_label' => 'Judul Utama Halaman Layanan',
      'subtitle_key' => 'services_subtitle', 'subtitle_label' => 'Subjudul / Deskripsi Layanan',
    ],
    'produk' => [
      'label' => 'Produk', 'icon' => 'package', 'url' => url('/produk'), 'badge' => 'Halaman /produk',
      'heading' => 'Halaman Katalog Produk',
      'desc' => 'Atur teks pengantar katalog serta pesan panduan saat produk tidak ditemukan.',
      'title_key' => 'products_title', 'title_label' => 'Judul Utama Katalog Produk',
      'subtitle_key' => 'products_subtitle', 'subtitle_label' => 'Subjudul Katalog Produk',
    ],
    'sektor' => [
      'label' => 'Sektor', 'icon' => 'folder-tree', 'url' => url('/sektor'), 'badge' => 'Halaman /sektor',
      'heading' => 'Halaman Sektor Industri',
      'desc' => 'Atur teks pengantar sektor, subjudul tabel produk, rekomendasi pilihan, dan kotak konsultasi sidebar.',
      'title_key' => 'sectors_title', 'title_label' => 'Judul Utama Halaman Sektor',
      'subtitle_key' => 'sectors_subtitle', 'subtitle_label' => 'Subjudul Sektor Industri',
    ],
    'informasi' => [
      'label' => 'Informasi', 'icon' => 'newspaper', 'url' => url('/informasi'), 'badge' => 'Halaman /informasi',
      'heading' => 'Halaman Berita & Artikel',
      'desc' => 'Atur header pusat informasi, teks ajakan langganan buletin Sector Buzz, dan kotak info di halaman baca artikel.',
      'title_key' => 'info_title', 'title_label' => 'Judul Utama Halaman Informasi',
      'subtitle_key' => 'info_subtitle', 'subtitle_label' => 'Subjudul Pusat Informasi',
    ],
    'kontak' => [
      'label' => 'Kontak', 'icon' => 'message-square', 'url' => url('/kontak'), 'badge' => 'Halaman /kontak',
      'heading' => 'Halaman Kontak & Layanan Pelanggan',
      'desc' => 'Atur header kontak, judul formulir pesan, catatan pengajuan RFQ, dan pesan konfirmasi terkirim.',
      'title_key' => 'contact_title', 'title_label' => 'Judul Utama Halaman Kontak',
      'subtitle_key' => 'contact_subtitle', 'subtitle_label' => 'Subjudul / Ajakan Konsultasi',
    ],
  ];
@endphp

<div class="admin-card">
  <div class="admin-card-header pb-0" style="background: var(--color-surface); border-bottom: 1px solid var(--color-border);">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
      <span class="text-secondary small">Pilih halaman yang ingin disesuaikan kontennya:</span>
      <span class="text-secondary small"><i data-lucide="layers" style="width: 14px; height: 14px;" class="me-1"></i>Klik bagian lipat di bawah tiap tab untuk mengedit seksi spesifik halaman.</span>
    </div>
    <ul class="nav nav-pills flex-wrap" id="pagesTabs" role="tablist" style="gap: 8px; margin-bottom: 14px;">
      @foreach($pagesConfig as $slug =>$cfg)
        <li class="nav-item" role="presentation">
          <button class="admin-btn admin-btn-outline {{ $activeTab ===$slug ? 'active' : '' }}" id="{{ $slug }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $slug }}-panel" type="button" role="tab" aria-selected="{{ $activeTab ===$slug ? 'true' : 'false' }}" style="font-size: 0.8rem; padding: 7px 16px; border-radius: 6px;">
            <i data-lucide="{{ $cfg['icon'] }}" class="me-1"></i> <span>{{ $cfg['label'] }}</span>
          </button>
        </li>
      @endforeach
    </ul>
  </div>

  <form action="{{ route('admin.home.update') }}" method="POST" enctype="multipart/form-data" class="admin-card-body p-4" style="background: var(--color-surface);">
    @csrf
    <input type="hidden" name="section" value="pages">
    <input type="hidden" name="tab" value="{{ $activeTab }}">

    <div class="tab-content" id="pagesTabsContent">
      @foreach($pagesConfig as $slug =>$cfg)
        @php $tKey =$cfg['title_key']; $sKey =$cfg['subtitle_key']; @endphp
        <div class="tab-pane fade {{ $activeTab ===$slug ? 'show active' : '' }}" id="{{ $slug }}-panel" role="tabpanel">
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

          <div class="row g-3 mb-4">
            <div class="col-12">
              <label for="{{ $tKey }}" class="admin-form-label mb-2">{{ $cfg['title_label'] }}</label>
              <input type="text" class="form-control @error($tKey) is-invalid @enderror" id="{{ $tKey }}" name="{{ $tKey }}" value="{{ $val($tKey) }}">
            </div>
            <div class="col-12">
              <label for="{{ $sKey }}" class="admin-form-label mb-2">{{ $cfg['subtitle_label'] }}</label>
              <textarea class="form-control js-summernote-compact @error($sKey) is-invalid @enderror" id="{{ $sKey }}" name="{{ $sKey }}" rows="3">{{ $val($sKey) }}</textarea>
            </div>
          </div>

          @if($slug === 'profil')
            <div class="p-3 p-md-4 rounded mb-4" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
              <span class="admin-badge admin-badge-accent mb-2">Narasi Utama Profil</span>
              <h3 class="h6 fw-bold mb-3" style="font-family: var(--font-headline);">Bagian Fokus Operasional &amp; Spesialisasi</h3>
                            <div class="mb-3">
                <label class="admin-form-label mb-2">Gambar Utama Halaman Profil</label>
                @php $profilImg = $val('profil_hero_image') ?: '/images/sectors/general-purpose.jpg'; @endphp
                <div class="row g-3 align-items-center">
                  <div class="col-md-5">
                    <div class="overflow-hidden" style="aspect-ratio: 16/9; background: #fff; border: 1px solid var(--color-border); border-radius: 8px;">
                      <img src="{{ str_starts_with($profilImg, 'http') ? $profilImg : asset(ltrim($profilImg, '/')) }}" id="profil_hero_image_preview" id="profil_hero_image_preview" alt="Preview Gambar Profil" class="w-100 h-100" style="object-fit: cover;">
                    </div>
                  </div>
                  <div class="col-md-7">
                    <div class="mb-2">
                      <label for="profil_hero_image_file" class="form-label small fw-bold mb-1">Upload File Gambar Baru</label>
                      <input type="file" id="profil_hero_image_file" name="profil_hero_image_file" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,image/gif">
                    </div>
                    <div>
                      <label for="profil_hero_image_url" class="form-label small fw-bold mb-1">Atau Gunakan URL / Path Gambar</label>
                      <input type="text" id="profil_hero_image_url" name="profil_hero_image_url" class="form-control form-control-sm" value="{{ $profilImg }}" placeholder="/images/... atau https://...">
                    </div>
                  </div>
                </div>
              </div>
              <div class="mb-3">
                <label for="profil_story_title" class="admin-form-label mb-2">Sub-Judul Bagian Operasional</label>
                <input type="text" class="form-control" id="profil_story_title" name="profil_story_title" value="{{ $val('profil_story_title') }}">
              </div>
              <div>
                <label for="profil_story_body" class="admin-form-label mb-2">Paragraf Deskripsi Perusahaan</label>
                <textarea class="form-control js-summernote-body" id="profil_story_body" name="profil_story_body" rows="6">{{ old('profil_story_body', $homeData['profil_story_body'] ?? '') }}</textarea>
              </div>
            </div>

            <div class="accordion" id="profilSectionsAcc">
              <div class="accordion-item mb-2" style="border: 1px solid var(--color-border); border-radius: 8px; overflow: hidden;">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#accProfilCommit" style="font-size: 0.88rem; background: var(--color-surface);">
                    <i data-lucide="clipboard-check" class="text-danger me-2" style="width: 16px; height: 16px;"></i> 3 Komitmen Operasional (Mutu, Logistik, Teknis)
                  </button>
                </h2>
                <div id="accProfilCommit" class="accordion-collapse collapse" data-bs-parent="#profilSectionsAcc">
                  <div class="accordion-body p-3 p-md-4" style="background: var(--color-surface-2);">
                    <div class="row g-3 mb-3">
                      <div class="col-md-5"><label class="admin-form-label mb-1">Judul Seksi Komitmen</label><input type="text" class="form-control" name="profil_commitments_title" value="{{ $val('profil_commitments_title') }}"></div>
                      <div class="col-md-7"><label class="admin-form-label mb-1">Subjudul Seksi Komitmen</label><input type="text" class="form-control" name="profil_commitments_sub" value="{{ $val('profil_commitments_sub') }}"></div>
                    </div>
                    <div class="row g-3">
                      @foreach([1 => '01. Mutu & Lot', 2 => '02. Logistik', 3 => '03. Teknis'] as $idx =>$lbl)
                        <div class="col-md-4"><div class="p-3 rounded bg-white border h-100">
                          <span class="badge bg-light text-dark border mb-2">{{ $lbl }}</span>
                          <input type="text" class="form-control form-control-sm mb-2" name="profil_commit_{{ $idx }}_title" value="{{ $val("profil_commit_{$idx}_title") }}">
                          <textarea class="form-control form-control-sm" name="profil_commit_{{ $idx }}_desc" rows="3">{{ $val("profil_commit_{$idx}_desc") }}</textarea>
                        </div></div>
                      @endforeach
                    </div>
                  </div>
                </div>
              </div>

              <div class="accordion-item mb-2" style="border: 1px solid var(--color-border); border-radius: 8px; overflow: hidden;">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#accProfilValues" style="font-size: 0.88rem; background: var(--color-surface);">
                    <i data-lucide="award" class="text-danger me-2" style="width: 16px; height: 16px;"></i> Nilai Inti Perusahaan (P - R - O)
                  </button>
                </h2>
                <div id="accProfilValues" class="accordion-collapse collapse" data-bs-parent="#profilSectionsAcc">
                  <div class="accordion-body p-3 p-md-4" style="background: var(--color-surface-2);">
                    <div class="row g-3 mb-3">
                      <div class="col-md-5"><label class="admin-form-label mb-1">Judul Seksi Nilai</label><input type="text" class="form-control" name="profil_values_title" value="{{ $val('profil_values_title') }}"></div>
                      <div class="col-md-7"><label class="admin-form-label mb-1">Subjudul Seksi Nilai</label><input type="text" class="form-control" name="profil_values_sub" value="{{ $val('profil_values_sub') }}"></div>
                    </div>
                    <div class="row g-3">
                      @foreach(['p' => 'P — Professional', 'r' => 'R — Robust', 'o' => 'O — Offering the Best'] as $pKey =>$pLbl)
                        <div class="col-md-4"><div class="p-3 rounded bg-white border h-100">
                          <span class="fw-bold d-block mb-2 small text-danger">{{ $pLbl }}</span>
                          <textarea class="form-control form-control-sm" name="profil_val_{{ $pKey }}_desc" rows="4">{{ $val("profil_val_{$pKey}_desc") }}</textarea>
                        </div></div>
                      @endforeach
                    </div>
                  </div>
                </div>
              </div>

              <div class="accordion-item" style="border: 1px solid var(--color-border); border-radius: 8px; overflow: hidden;">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#accProfilSidebar" style="font-size: 0.88rem; background: var(--color-surface);">
                    <i data-lucide="shield-check" class="text-danger me-2" style="width: 16px; height: 16px;"></i> Kotak Standar Regulasi &amp; Tabel Data Perusahaan (Sidebar)
                  </button>
                </h2>
                <div id="accProfilSidebar" class="accordion-collapse collapse" data-bs-parent="#profilSectionsAcc">
                  <div class="accordion-body p-3 p-md-4" style="background: var(--color-surface-2);">
                    <div class="row g-3 mb-3">
                      <div class="col-md-5"><label class="admin-form-label mb-1">Judul Kotak Regulasi</label><input type="text" class="form-control" name="profil_reg_title" value="{{ $val('profil_reg_title') }}"></div>
                      <div class="col-md-7"><label class="admin-form-label mb-1">Pengantar Standar Regulasi</label><input type="text" class="form-control" name="profil_reg_desc" value="{{ $val('profil_reg_desc') }}"></div>
                    </div>
                    <hr class="my-3">
                    <span class="admin-card-header-label d-block mb-2">BARIS TABEL DATA PERUSAHAAN (SIDEBAR KANAN)</span>
                    <div class="row g-3">
                      <div class="col-md-6"><label class="admin-form-label small mb-1">Bidang / Sektor</label><input type="text" class="form-control form-control-sm" name="profil_info_sector" value="{{ $val('profil_info_sector') }}"></div>
                      <div class="col-md-6"><label class="admin-form-label small mb-1">Slogan Perusahaan</label><input type="text" class="form-control form-control-sm" name="profil_info_slogan" value="{{ $val('profil_info_slogan') }}"></div>
                      <div class="col-md-6"><label class="admin-form-label small mb-1">Cakupan Wilayah</label><input type="text" class="form-control form-control-sm" name="profil_info_coverage" value="{{ $val('profil_info_coverage') }}"></div>
                      <div class="col-md-6"><label class="admin-form-label small mb-1">Ringkasan Layanan</label><input type="text" class="form-control form-control-sm" name="profil_info_services" value="{{ $val('profil_info_services') }}"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endif
          @if($slug === 'layanan')
            @php
              $serviceBlocks = [
                's1' => ['badge' => 'Layanan 01', 'name' => 'Perawatan & Perbaikan Instrumen', 'icon' => 'wrench'],
                's2' => ['badge' => 'Layanan 02', 'name' => 'Desain & Pembangunan Laboratorium', 'icon' => 'building'],
                's3' => ['badge' => 'Layanan 03', 'name' => 'Konsultasi Metode & Pelatihan Analis', 'icon' => 'graduation-cap'],
              ];
            @endphp
            <div class="accordion" id="layananSectionsAcc">
              @foreach($serviceBlocks as $sCode => $sMeta)
                <div class="accordion-item mb-2" style="border: 1px solid var(--color-border); border-radius: 8px; overflow: hidden;">
                  <h2 class="accordion-header">
                    <button class="accordion-button {{ $sCode === 's1' ? '' : 'collapsed' }} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#accLayanan_{{ $sCode }}" style="font-size: 0.88rem; background: var(--color-surface);">
                      <i data-lucide="{{ $sMeta['icon'] }}" class="text-danger me-2" style="width: 16px; height: 16px;"></i> {{ $sMeta['badge'] }}: {{$sMeta['name'] }}
                    </button>
                  </h2>
                  <div id="accLayanan_{{ $sCode }}" class="accordion-collapse collapse {{ $sCode === 's1' ? 'show' : '' }}" data-bs-parent="#layananSectionsAcc">
                                        <div class="accordion-body p-3 p-md-4" style="background: var(--color-surface-2);">
                      <div class="mb-3">
                        <label class="admin-form-label mb-2">Gambar Utama {{ $sMeta['badge'] }}</label>
                        @php
                          $sImgDefaults = [
                            's1' => 'https://images.unsplash.com/photo-1581093588401-fbb62a02f120?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                            's2' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                            's3' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                          ];
                          $sImgVal = $val("services_{$sCode}_image") ?: ($sImgDefaults[$sCode] ?? '');
                        @endphp
                        <div class="row g-3 align-items-center">
                          <div class="col-md-5">
                            <div class="overflow-hidden" style="aspect-ratio: 16/9; background: #fff; border: 1px solid var(--color-border); border-radius: 8px;">
                              <img src="{{ str_starts_with($sImgVal, 'http') ? $sImgVal : asset(ltrim($sImgVal, '/')) }}" id="services_{{ $sCode }}_image_preview" id="services_{{ $sCode }}_image_preview" alt="Preview {{ $sMeta['badge'] }}" class="w-100 h-100" style="object-fit: cover;">
                            </div>
                          </div>
                          <div class="col-md-7">
                            <div class="mb-2">
                              <label for="services_{{ $sCode }}_image_file" class="form-label small fw-bold mb-1">Upload File Gambar Baru</label>
                              <input type="file" id="services_{{ $sCode }}_image_file" name="services_{{ $sCode }}_image_file" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,image/gif">
                            </div>
                            <div>
                              <label for="services_{{ $sCode }}_image_url" class="form-label small fw-bold mb-1">Atau Gunakan URL / Path Gambar</label>
                              <input type="text" id="services_{{ $sCode }}_image_url" name="services_{{ $sCode }}_image_url" class="form-control form-control-sm" value="{{ $sImgVal }}" placeholder="/storage/... atau https://...">
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="mb-3"><label class="admin-form-label mb-1">Judul Blok {{ $sMeta['badge'] }}</label><input type="text" class="form-control" name="services_{{ $sCode }}_title" value="{{ $val("services_{$sCode}_title") }}"></div>
                      <div class="mb-3"><label class="admin-form-label mb-1">Deskripsi Utama {{ $sMeta['badge'] }}</label><textarea class="form-control js-summernote-compact" name="services_{{ $sCode }}_desc" rows="2">{{ $val("services_{$sCode}_desc") }}</textarea></div>
                      <div class="row g-3 mb-3">
                        @for($f = 1; $f <= 3; $f++)
                          <div class="col-md-4"><div class="p-3 rounded bg-white border h-100">
                            <span class="badge bg-light text-dark border mb-2">Poin Fitur 0{{ $f }}</span>
                            <input type="text" class="form-control form-control-sm mb-2 fw-semibold" name="services_{{ $sCode }}_f{{ $f }}_title" value="{{ $val("services_{$sCode}_f{$f}_title") }}">
                            <textarea class="form-control form-control-sm" name="services_{{ $sCode }}_f{{ $f }}_desc" rows="3">{{ $val("services_{$sCode}_f{$f}_desc") }}</textarea>
                          </div></div>
                        @endfor
                      </div>
                      <div class="p-3 rounded bg-white border">
                        <span class="admin-card-header-label d-block mb-2">STRIP AJAKAN KONSULTASI BAWAH</span>
                        <div class="row g-2">
                          <div class="col-md-5"><input type="text" class="form-control form-control-sm" name="services_{{ $sCode }}_cta_title" value="{{ $val("services_{$sCode}_cta_title") }}" placeholder="Judul Ajakan"></div>
                          <div class="col-md-7"><input type="text" class="form-control form-control-sm" name="services_{{ $sCode }}_cta_desc" value="{{ $val("services_{$sCode}_cta_desc") }}" placeholder="Kalimat Ajakan"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          @endif

          @if($slug === 'produk')
            <div class="p-3 p-md-4 rounded" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
              <span class="admin-badge admin-badge-accent mb-2">Pesan Panduan Pencarian Kosong</span>
              <h3 class="h6 fw-bold mb-3" style="font-family: var(--font-headline);">Teks Saat Produk Tidak Ditemukan / Permintaan Khusus</h3>
              <div class="mb-3"><label class="admin-form-label mb-1">Judul Pesan Kosong</label><input type="text" class="form-control" name="products_empty_title" value="{{ $val('products_empty_title') }}"></div>
              <div><label class="admin-form-label mb-1">Deskripsi Ajakan Pengadaan Khusus</label><textarea class="form-control" name="products_empty_desc" rows="2">{{ $val('products_empty_desc') }}</textarea></div>
            </div>
          @endif

          @if($slug === 'sektor')
            <div class="p-3 p-md-4 rounded" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
              <span class="admin-badge admin-badge-accent mb-2">Label Seksi Halaman Sektor</span>
              <div class="row g-3">
                <div class="col-12"><label class="admin-form-label mb-1">Keterangan di Bawah Judul Tabel Produk Sektor</label><input type="text" class="form-control" name="sectors_table_sub" value="{{ $val('sectors_table_sub') }}"></div>
                <div class="col-md-5"><label class="admin-form-label mb-1">Judul Seksi Rekomendasi Produk</label><input type="text" class="form-control" name="sectors_related_title" value="{{ $val('sectors_related_title') }}"></div>
                <div class="col-md-7"><label class="admin-form-label mb-1">Subjudul Rekomendasi Produk</label><input type="text" class="form-control" name="sectors_related_sub" value="{{ $val('sectors_related_sub') }}"></div>
                <div class="col-12"><hr class="my-1"></div>
                <div class="col-md-5"><label class="admin-form-label mb-1">Judul Kotak Konsultasi (Sidebar)</label><input type="text" class="form-control" name="sectors_cta_title" value="{{ $val('sectors_cta_title') }}"></div>
                <div class="col-md-7"><label class="admin-form-label mb-1">Teks Kotak Konsultasi (Sidebar)</label><input type="text" class="form-control" name="sectors_cta_desc" value="{{ $val('sectors_cta_desc') }}"></div>
              </div>
            </div>
          @endif

          @if($slug === 'informasi')
            <div class="p-3 p-md-4 rounded" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
              <span class="admin-badge admin-badge-accent mb-2">Kartu Buletin &amp; Info Artikel</span>
              <div class="row g-3">
                <div class="col-md-5"><label class="admin-form-label mb-1">Judul Kartu Buletin (Sidebar)</label><input type="text" class="form-control" name="info_newsletter_title" value="{{ $val('info_newsletter_title') }}"></div>
                <div class="col-md-7"><label class="admin-form-label mb-1">Deskripsi Ajakan Buletin Sector Buzz</label><textarea class="form-control" name="info_newsletter_desc" rows="2">{{ $val('info_newsletter_desc') }}</textarea></div>
                <div class="col-12"><hr class="my-1"></div>
                <div class="col-md-5"><label class="admin-form-label mb-1">Judul Kotak Info di Bawah Artikel</label><input type="text" class="form-control" name="info_detail_cta_title" value="{{ $val('info_detail_cta_title') }}"></div>
                <div class="col-md-7"><label class="admin-form-label mb-1">Isi Kotak Info di Bawah Artikel</label><textarea class="form-control" name="info_detail_cta_desc" rows="2">{{ $val('info_detail_cta_desc') }}</textarea></div>
              </div>
            </div>
          @endif

          @if($slug === 'kontak')
            <div class="p-3 p-md-4 rounded" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
              <span class="admin-badge admin-badge-accent mb-2">Teks Formulir &amp; Konfirmasi Kontak</span>
              <div class="row g-3">
                <div class="col-md-5"><label class="admin-form-label mb-1">Judul Kartu Formulir Pesan</label><input type="text" class="form-control" name="contact_form_title" value="{{ $val('contact_form_title') }}"></div>
                <div class="col-md-7"><label class="admin-form-label mb-1">Catatan Arahkan RFQ ke Katalog</label><input type="text" class="form-control" name="contact_rfq_notice" value="{{ $val('contact_rfq_notice') }}"></div>
                <div class="col-12"><hr class="my-1"></div>
                <div class="col-md-5"><label class="admin-form-label mb-1">Judul Pesan Berhasil Terkirim</label><input type="text" class="form-control" name="contact_success_title" value="{{ $val('contact_success_title') }}"></div>
                <div class="col-md-7"><label class="admin-form-label mb-1">Keterangan Setelah Pesan Terkirim</label><input type="text" class="form-control" name="contact_success_desc" value="{{ $val('contact_success_desc') }}"></div>
              </div>
            </div>
          @endif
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

