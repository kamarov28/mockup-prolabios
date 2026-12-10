@php
  $items = [
    ['label' => 'Hero Badge', 'en_key' => 'hero_badge_en', 'id_val' => $homeData['hero_badge'] ?? '', 'multiline' => false],
    ['label' => 'Hero Judul Utama', 'en_key' => 'hero_title_en', 'id_val' => $homeData['hero_title'] ?? '', 'multiline' => true],
    ['label' => 'Hero Subtitle / Deskripsi', 'en_key' => 'hero_subtitle_en', 'id_val' => $homeData['hero_subtitle'] ?? '', 'multiline' => true],
    ['label' => 'Hero Teks Tombol CTA', 'en_key' => 'hero_cta_text_en', 'id_val' => $homeData['hero_cta_text'] ?? '', 'multiline' => false],
    ['label' => 'Bento Judul Bagian', 'en_key' => 'bento_title_en', 'id_val' => $homeData['bento_title'] ?? '', 'multiline' => false],
    ['label' => 'Bento Subtitle Bagian', 'en_key' => 'bento_subtitle_en', 'id_val' => $homeData['bento_subtitle'] ?? '', 'multiline' => true],
    ['label' => 'Sektor Judul Bagian', 'en_key' => 'sector_title_en', 'id_val' => $homeData['sector_title'] ?? '', 'multiline' => false],
    ['label' => 'Sektor Subtitle Bagian', 'en_key' => 'sector_subtitle_en', 'id_val' => $homeData['sector_subtitle'] ?? '', 'multiline' => true],
    ['label' => 'CTA Banner Badge', 'en_key' => 'cta_banner_badge_en', 'id_val' => $homeData['cta_banner_badge'] ?? '', 'multiline' => false],
    ['label' => 'CTA Banner Judul', 'en_key' => 'cta_banner_title_en', 'id_val' => $homeData['cta_banner_title'] ?? '', 'multiline' => false],
    ['label' => 'CTA Banner Deskripsi', 'en_key' => 'cta_banner_sub_en', 'id_val' => $homeData['cta_banner_sub'] ?? '', 'multiline' => true],
    ['label' => 'CTA Banner Teks Tombol', 'en_key' => 'cta_banner_btn_text_en', 'id_val' => $homeData['cta_banner_btn_text'] ?? '', 'multiline' => false],
    ['label' => 'Profil Judul Halaman', 'en_key' => 'profil_title_en', 'id_val' => $homeData['profil_title'] ?? '', 'multiline' => false],
    ['label' => 'Profil Subtitle', 'en_key' => 'profil_subtitle_en', 'id_val' => $homeData['profil_subtitle'] ?? '', 'multiline' => true],
    ['label' => 'Profil Judul Cerita', 'en_key' => 'profil_story_title_en', 'id_val' => $homeData['profil_story_title'] ?? '', 'multiline' => false],
    ['label' => 'Profil Isi Cerita', 'en_key' => 'profil_story_body_en', 'id_val' => $homeData['profil_story_body'] ?? '', 'multiline' => true],
    ['label' => 'Layanan Judul Halaman', 'en_key' => 'services_title_en', 'id_val' => $homeData['services_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan Subtitle', 'en_key' => 'services_subtitle_en', 'id_val' => $homeData['services_subtitle'] ?? '', 'multiline' => true],
    ['label' => 'Produk Judul Halaman', 'en_key' => 'products_title_en', 'id_val' => $homeData['products_title'] ?? '', 'multiline' => false],
    ['label' => 'Produk Subtitle', 'en_key' => 'products_subtitle_en', 'id_val' => $homeData['products_subtitle'] ?? '', 'multiline' => true],
    ['label' => 'Sektor Judul Halaman', 'en_key' => 'sectors_title_en', 'id_val' => $homeData['sectors_title'] ?? '', 'multiline' => false],
    ['label' => 'Sektor Subtitle Halaman', 'en_key' => 'sectors_subtitle_en', 'id_val' => $homeData['sectors_subtitle'] ?? '', 'multiline' => true],
    ['label' => 'Informasi Judul Halaman', 'en_key' => 'info_title_en', 'id_val' => $homeData['info_title'] ?? '', 'multiline' => false],
    ['label' => 'Informasi Subtitle', 'en_key' => 'info_subtitle_en', 'id_val' => $homeData['info_subtitle'] ?? '', 'multiline' => true],
    ['label' => 'Kontak Judul Halaman', 'en_key' => 'contact_title_en', 'id_val' => $homeData['contact_title'] ?? '', 'multiline' => false],
    ['label' => 'Kontak Subtitle', 'en_key' => 'contact_subtitle_en', 'id_val' => $homeData['contact_subtitle'] ?? '', 'multiline' => true],
  ];

  $bentoCards = $homeData['bento_cards'] ?? [];
  for ($bi = 0; $bi < 4; $bi++) {
      $bCard = $bentoCards[$bi] ?? [];
      $bNum = $bi + 1;
      $items[] = ['label' => "Bento Card #{$bNum} Judul", 'en_key' => "bento_card_title_en_{$bi}", 'id_val' => $bCard['title'] ?? '', 'multiline' => false];
      $items[] = ['label' => "Bento Card #{$bNum} Deskripsi", 'en_key' => "bento_card_desc_en_{$bi}", 'id_val' => $bCard['desc'] ?? '', 'multiline' => true];
  }

  $sectorPanels = $homeData['sector_panels'] ?? [];
  foreach (['pharma' => 'Pharma', 'fnb' => 'F&B', 'healthcare' => 'Healthcare', 'brewing' => 'Brewing'] as $sk => $sLabel) {
      $sp = $sectorPanels[$sk] ?? [];
      $items[] = ['label' => "Sektor {$sLabel} Tag", 'en_key' => "sector_tag_en_{$sk}", 'id_val' => $sp['tag'] ?? '', 'multiline' => false];
      $items[] = ['label' => "Sektor {$sLabel} Judul", 'en_key' => "sector_title_en_{$sk}", 'id_val' => $sp['title'] ?? '', 'multiline' => false];
      $items[] = ['label' => "Sektor {$sLabel} Deskripsi", 'en_key' => "sector_desc_en_{$sk}", 'id_val' => $sp['desc'] ?? '', 'multiline' => true];
  }
@endphp

<style>
  .i18n-card {
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.09);
    border-radius: 14px;
    padding: 18px;
    height: 100%;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }
  .i18n-card:hover {
    border-color: rgba(185, 28, 28, 0.28);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
  }
  .i18n-source-box {
    background: #f8fafc;
    border: 1px solid rgba(15, 23, 42, 0.07);
    border-radius: 10px;
    padding: 9px 12px;
    font-size: 0.84rem;
    color: #475569;
    line-height: 1.45;
    word-break: break-word;
  }
  .i18n-input {
    border-radius: 10px !important;
    border-color: rgba(15, 23, 42, 0.14) !important;
    font-size: 0.85rem !important;
  }
  .i18n-input:focus {
    border-color: #991b1b !important;
    box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.12) !important;
  }
</style>

<div class="card border-0 shadow-sm rounded-3 mb-4">
<form action="{{ route('admin.home.update') }}" method="POST">
  @csrf
  <input type="hidden" name="section" value="translations">

  <div class="card-body p-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-4 border-bottom">
      <div>
        <h5 class="fw-bold mb-1">Terjemahan Konten (ID &amp; EN)</h5>
        <p class="text-muted small mb-0">Isi versi <strong>EN</strong> di bawah teks <strong>ID</strong>. Jika <strong>EN</strong> dikosongkan, halaman publik otomatis memakai teks <strong>ID</strong>.</p>
      </div>
      <div style="min-width: 260px;">
        <input type="search" id="translationFilterInput" class="form-control form-control-sm i18n-input" placeholder="Cari nama teks atau key...">
      </div>
    </div>

    <div class="row g-3" id="translationCardsGrid">
      @foreach($items as $item)
        @php
          $enKey = $item['en_key'];
          $idDisplay = trim(html_entity_decode(html_entity_decode(strip_tags((string)($item['id_val'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
          $enVal = old($enKey);
          if ($enVal === null) {
              if (str_starts_with($enKey, 'bento_card_')) {
                  preg_match('/^bento_card_([a-z_]+)_(\d+)$/', $enKey, $m);
                  $enVal = $bentoCards[(int) ($m[2] ?? 0)][$m[1] ?? ''] ?? '';
              } elseif (str_starts_with($enKey, 'sector_')) {
                  preg_match('/^sector_([a-z_]+)_([a-z]+)$/', $enKey, $m);
                  $enVal = $sectorPanels[$m[2] ?? ''][$m[1] ?? ''] ?? '';
              } else {
                  $enVal = $homeData[$enKey] ?? '';
              }
          }
        @endphp
        <div class="col-md-6 translation-card-item" data-search="{{ strtolower($item['label'] . ' ' . $enKey . ' ' . $idDisplay) }}">
          <div class="i18n-card d-flex flex-column">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
              <span class="fw-semibold small text-dark">{{ $item['label'] }}</span>
              <span class="badge rounded-pill bg-light text-secondary border fw-normal">{{ $enKey }}</span>
            </div>

            <div class="mb-3">
              <div class="small fw-semibold text-secondary mb-1">ID (Aktif / Fallback)</div>
              <div class="i18n-source-box">
                {{ $idDisplay !== '' ? $idDisplay : '(Kosong)' }}
              </div>
            </div>

            <div class="mt-auto">
              <label for="{{ $enKey }}" class="form-label small fw-semibold text-dark mb-1">EN (English)</label>
              @if($item['multiline'])
                <textarea id="{{ $enKey }}" name="{{ $enKey }}" rows="2" class="form-control i18n-input" placeholder="Masukkan terjemahan Bahasa Inggris...">{{ $enVal }}</textarea>
              @else
                <input type="text" id="{{ $enKey }}" name="{{ $enKey }}" class="form-control i18n-input" value="{{ $enVal }}" placeholder="Masukkan terjemahan Bahasa Inggris...">
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</form>
</div>

<script @nonce>
  (function() {
    const filterInput = document.getElementById('translationFilterInput');
    if (!filterInput) return;
    filterInput.addEventListener('input', function() {
      const q = this.value.trim().toLowerCase();
      document.querySelectorAll('#translationCardsGrid .translation-card-item').forEach(function(card) {
        const hay = card.getAttribute('data-search') || '';
        card.style.display = (!q || hay.includes(q)) ? '' : 'none';
      });
    });
  })();
</script>