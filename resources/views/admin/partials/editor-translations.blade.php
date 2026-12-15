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
    ['label' => 'Profil Komitmen Judul', 'en_key' => 'profil_commitments_title_en', 'id_val' => $homeData['profil_commitments_title'] ?? '', 'multiline' => false],
    ['label' => 'Profil Komitmen Subtitle', 'en_key' => 'profil_commitments_sub_en', 'id_val' => $homeData['profil_commitments_sub'] ?? '', 'multiline' => false],
    ['label' => 'Profil Komitmen 01 Judul', 'en_key' => 'profil_commit_1_title_en', 'id_val' => $homeData['profil_commit_1_title'] ?? '', 'multiline' => false],
    ['label' => 'Profil Komitmen 01 Deskripsi', 'en_key' => 'profil_commit_1_desc_en', 'id_val' => $homeData['profil_commit_1_desc'] ?? '', 'multiline' => true],
    ['label' => 'Profil Komitmen 02 Judul', 'en_key' => 'profil_commit_2_title_en', 'id_val' => $homeData['profil_commit_2_title'] ?? '', 'multiline' => false],
    ['label' => 'Profil Komitmen 02 Deskripsi', 'en_key' => 'profil_commit_2_desc_en', 'id_val' => $homeData['profil_commit_2_desc'] ?? '', 'multiline' => true],
    ['label' => 'Profil Komitmen 03 Judul', 'en_key' => 'profil_commit_3_title_en', 'id_val' => $homeData['profil_commit_3_title'] ?? '', 'multiline' => false],
    ['label' => 'Profil Komitmen 03 Deskripsi', 'en_key' => 'profil_commit_3_desc_en', 'id_val' => $homeData['profil_commit_3_desc'] ?? '', 'multiline' => true],
    ['label' => 'Profil Nilai P-R-O Judul', 'en_key' => 'profil_values_title_en', 'id_val' => $homeData['profil_values_title'] ?? '', 'multiline' => false],
    ['label' => 'Profil Nilai P-R-O Subtitle', 'en_key' => 'profil_values_sub_en', 'id_val' => $homeData['profil_values_sub'] ?? '', 'multiline' => false],
    ['label' => 'Profil Nilai P (Professional)', 'en_key' => 'profil_val_p_desc_en', 'id_val' => $homeData['profil_val_p_desc'] ?? '', 'multiline' => true],
    ['label' => 'Profil Nilai R (Robust)', 'en_key' => 'profil_val_r_desc_en', 'id_val' => $homeData['profil_val_r_desc'] ?? '', 'multiline' => true],
    ['label' => 'Profil Nilai O (Offering the Best)', 'en_key' => 'profil_val_o_desc_en', 'id_val' => $homeData['profil_val_o_desc'] ?? '', 'multiline' => true],
    ['label' => 'Profil Regulasi Judul', 'en_key' => 'profil_reg_title_en', 'id_val' => $homeData['profil_reg_title'] ?? '', 'multiline' => false],
    ['label' => 'Profil Regulasi Deskripsi', 'en_key' => 'profil_reg_desc_en', 'id_val' => $homeData['profil_reg_desc'] ?? '', 'multiline' => true],
    ['label' => 'Profil Info Sektor', 'en_key' => 'profil_info_sector_en', 'id_val' => $homeData['profil_info_sector'] ?? '', 'multiline' => false],
    ['label' => 'Profil Info Slogan', 'en_key' => 'profil_info_slogan_en', 'id_val' => $homeData['profil_info_slogan'] ?? '', 'multiline' => false],
    ['label' => 'Profil Info Cakupan', 'en_key' => 'profil_info_coverage_en', 'id_val' => $homeData['profil_info_coverage'] ?? '', 'multiline' => false],
    ['label' => 'Profil Info Layanan', 'en_key' => 'profil_info_services_en', 'id_val' => $homeData['profil_info_services'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 01 Judul', 'en_key' => 'services_s1_title_en', 'id_val' => $homeData['services_s1_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 01 Deskripsi', 'en_key' => 'services_s1_desc_en', 'id_val' => $homeData['services_s1_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 01 Fitur 1 Judul', 'en_key' => 'services_s1_f1_title_en', 'id_val' => $homeData['services_s1_f1_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 01 Fitur 1 Deskripsi', 'en_key' => 'services_s1_f1_desc_en', 'id_val' => $homeData['services_s1_f1_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 01 Fitur 2 Judul', 'en_key' => 'services_s1_f2_title_en', 'id_val' => $homeData['services_s1_f2_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 01 Fitur 2 Deskripsi', 'en_key' => 'services_s1_f2_desc_en', 'id_val' => $homeData['services_s1_f2_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 01 Fitur 3 Judul', 'en_key' => 'services_s1_f3_title_en', 'id_val' => $homeData['services_s1_f3_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 01 Fitur 3 Deskripsi', 'en_key' => 'services_s1_f3_desc_en', 'id_val' => $homeData['services_s1_f3_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 01 CTA Judul', 'en_key' => 'services_s1_cta_title_en', 'id_val' => $homeData['services_s1_cta_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 01 CTA Deskripsi', 'en_key' => 'services_s1_cta_desc_en', 'id_val' => $homeData['services_s1_cta_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 02 Judul', 'en_key' => 'services_s2_title_en', 'id_val' => $homeData['services_s2_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 02 Deskripsi', 'en_key' => 'services_s2_desc_en', 'id_val' => $homeData['services_s2_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 02 Fitur 1 Judul', 'en_key' => 'services_s2_f1_title_en', 'id_val' => $homeData['services_s2_f1_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 02 Fitur 1 Deskripsi', 'en_key' => 'services_s2_f1_desc_en', 'id_val' => $homeData['services_s2_f1_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 02 Fitur 2 Judul', 'en_key' => 'services_s2_f2_title_en', 'id_val' => $homeData['services_s2_f2_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 02 Fitur 2 Deskripsi', 'en_key' => 'services_s2_f2_desc_en', 'id_val' => $homeData['services_s2_f2_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 02 Fitur 3 Judul', 'en_key' => 'services_s2_f3_title_en', 'id_val' => $homeData['services_s2_f3_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 02 Fitur 3 Deskripsi', 'en_key' => 'services_s2_f3_desc_en', 'id_val' => $homeData['services_s2_f3_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 02 CTA Judul', 'en_key' => 'services_s2_cta_title_en', 'id_val' => $homeData['services_s2_cta_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 02 CTA Deskripsi', 'en_key' => 'services_s2_cta_desc_en', 'id_val' => $homeData['services_s2_cta_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 03 Judul', 'en_key' => 'services_s3_title_en', 'id_val' => $homeData['services_s3_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 03 Deskripsi', 'en_key' => 'services_s3_desc_en', 'id_val' => $homeData['services_s3_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 03 Fitur 1 Judul', 'en_key' => 'services_s3_f1_title_en', 'id_val' => $homeData['services_s3_f1_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 03 Fitur 1 Deskripsi', 'en_key' => 'services_s3_f1_desc_en', 'id_val' => $homeData['services_s3_f1_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 03 Fitur 2 Judul', 'en_key' => 'services_s3_f2_title_en', 'id_val' => $homeData['services_s3_f2_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 03 Fitur 2 Deskripsi', 'en_key' => 'services_s3_f2_desc_en', 'id_val' => $homeData['services_s3_f2_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 03 Fitur 3 Judul', 'en_key' => 'services_s3_f3_title_en', 'id_val' => $homeData['services_s3_f3_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 03 Fitur 3 Deskripsi', 'en_key' => 'services_s3_f3_desc_en', 'id_val' => $homeData['services_s3_f3_desc'] ?? '', 'multiline' => true],
    ['label' => 'Layanan 03 CTA Judul', 'en_key' => 'services_s3_cta_title_en', 'id_val' => $homeData['services_s3_cta_title'] ?? '', 'multiline' => false],
    ['label' => 'Layanan 03 CTA Deskripsi', 'en_key' => 'services_s3_cta_desc_en', 'id_val' => $homeData['services_s3_cta_desc'] ?? '', 'multiline' => true],
    ['label' => 'Produk Kosong Judul', 'en_key' => 'products_empty_title_en', 'id_val' => $homeData['products_empty_title'] ?? '', 'multiline' => false],
    ['label' => 'Produk Kosong Deskripsi', 'en_key' => 'products_empty_desc_en', 'id_val' => $homeData['products_empty_desc'] ?? '', 'multiline' => true],
    ['label' => 'Sektor Tabel Subjudul', 'en_key' => 'sectors_table_sub_en', 'id_val' => $homeData['sectors_table_sub'] ?? '', 'multiline' => false],
    ['label' => 'Sektor Rekomendasi Judul', 'en_key' => 'sectors_related_title_en', 'id_val' => $homeData['sectors_related_title'] ?? '', 'multiline' => false],
    ['label' => 'Sektor Rekomendasi Subjudul', 'en_key' => 'sectors_related_sub_en', 'id_val' => $homeData['sectors_related_sub'] ?? '', 'multiline' => false],
    ['label' => 'Sektor Sidebar CTA Judul', 'en_key' => 'sectors_cta_title_en', 'id_val' => $homeData['sectors_cta_title'] ?? '', 'multiline' => false],
    ['label' => 'Sektor Sidebar CTA Deskripsi', 'en_key' => 'sectors_cta_desc_en', 'id_val' => $homeData['sectors_cta_desc'] ?? '', 'multiline' => true],
    ['label' => 'Informasi Buletin Judul', 'en_key' => 'info_newsletter_title_en', 'id_val' => $homeData['info_newsletter_title'] ?? '', 'multiline' => false],
    ['label' => 'Informasi Buletin Deskripsi', 'en_key' => 'info_newsletter_desc_en', 'id_val' => $homeData['info_newsletter_desc'] ?? '', 'multiline' => true],
    ['label' => 'Informasi Artikel CTA Judul', 'en_key' => 'info_detail_cta_title_en', 'id_val' => $homeData['info_detail_cta_title'] ?? '', 'multiline' => false],
    ['label' => 'Informasi Artikel CTA Deskripsi', 'en_key' => 'info_detail_cta_desc_en', 'id_val' => $homeData['info_detail_cta_desc'] ?? '', 'multiline' => true],
    ['label' => 'Kontak Judul Halaman', 'en_key' => 'contact_title_en', 'id_val' => $homeData['contact_title'] ?? '', 'multiline' => false],
    ['label' => 'Kontak Subtitle', 'en_key' => 'contact_subtitle_en', 'id_val' => $homeData['contact_subtitle'] ?? '', 'multiline' => true],
    ['label' => 'Kontak Form Judul', 'en_key' => 'contact_form_title_en', 'id_val' => $homeData['contact_form_title'] ?? '', 'multiline' => false],
    ['label' => 'Kontak Catatan RFQ', 'en_key' => 'contact_rfq_notice_en', 'id_val' => $homeData['contact_rfq_notice'] ?? '', 'multiline' => true],
    ['label' => 'Kontak Sukses Judul', 'en_key' => 'contact_success_title_en', 'id_val' => $homeData['contact_success_title'] ?? '', 'multiline' => false],
    ['label' => 'Kontak Sukses Deskripsi', 'en_key' => 'contact_success_desc_en', 'id_val' => $homeData['contact_success_desc'] ?? '', 'multiline' => true],
  ];

  $bentoCards = $homeData['bento_cards'] ?? [];
  for ($bi = 0; $bi < 4; $bi++) {
      $bCard = $bentoCards[$bi] ?? [];
      $bNum = $bi + 1;
      $items[] = ['label' => "Bento Card #{$bNum} Judul", 'en_key' => "bento_card_title_en_{$bi}", 'id_val' => $bCard['title'] ?? '', 'multiline' => false];
      $items[] = ['label' => "Bento Card #{$bNum} Deskripsi", 'en_key' => "bento_card_desc_en_{$bi}", 'id_val' => $bCard['desc'] ?? '', 'multiline' => true];
      $items[] = ['label' => "Bento Card #{$bNum} Footer Teks", 'en_key' => "bento_card_foot_text_en_{$bi}", 'id_val' => $bCard['foot_text'] ?? '', 'multiline' => false];
      $items[] = ['label' => "Bento Card #{$bNum} Footer Link", 'en_key' => "bento_card_foot_link_text_en_{$bi}", 'id_val' => $bCard['foot_link_text'] ?? '', 'multiline' => false];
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