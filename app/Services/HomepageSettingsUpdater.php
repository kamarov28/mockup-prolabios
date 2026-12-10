<?php

namespace App\Services;

use App\Helpers\HtmlSanitizer;
use App\Traits\HandlesImageUploads;
use Illuminate\Http\Request;

/**
* Builds validated patches for admin "Pengaturan Web" sections.
*/
class HomepageSettingsUpdater
{
use HandlesImageUploads;

private const TEXT_RULE = 'nullable|string|max:5000';

private const SHORT_TEXT_RULE = 'nullable|string|max:500';

/** @var list<string> */
private const LINK_RULE = ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/).+/i'];

/** @var list<string> */
public const ALLOWED_SECTIONS = ['homepage', 'pages', 'contacts', 'general', 'translations'];

public function validate(Request $request, string $section): void
{
    match ($section) {
        'homepage' => $this->validateHomepage($request),
        'pages' => $this->validatePages($request),
        'contacts' => $this->validateContacts($request),
        'general' => $this->validateGeneral($request),
        'translations' => $this->validateTranslations($request),
        default => null,
    };
}

/**
 * @param  array<string, mixed>  $homeData
 * @return array{patch: array<string, mixed>, error: string|null}
 */
public function buildPatch(Request $request, string $section, array $homeData): array
{
    return match ($section) {
        'homepage' => ['patch' => $this->patchHomepage($request, $homeData), 'error' => null],
        'pages' => ['patch' => $this->patchPages($request, $homeData), 'error' => null],
        'contacts' => $this->patchContacts($request, $homeData),
        'general' => $this->patchGeneral($request, $homeData),
        'translations' => ['patch' => $this->patchTranslations($request, $homeData), 'error' => null],
        default => ['patch' => [], 'error' => 'Section tidak valid.'],
    };
}

private function validateHomepage(Request $request): void
{
    $request->validate([
        'hero_badge' => self::SHORT_TEXT_RULE,
        'hero_title' => self::SHORT_TEXT_RULE,
        'hero_subtitle' => self::TEXT_RULE,
        'hero_cta_text' => self::SHORT_TEXT_RULE,
        'hero_cta_link' => self::LINK_RULE,
        'hero_badge_en' => self::SHORT_TEXT_RULE,
        'hero_title_en' => self::SHORT_TEXT_RULE,
        'hero_subtitle_en' => self::TEXT_RULE,
        'hero_cta_text_en' => self::SHORT_TEXT_RULE,
        'bento_title' => self::SHORT_TEXT_RULE,
        'bento_subtitle' => self::SHORT_TEXT_RULE,
        'bento_title_en' => self::SHORT_TEXT_RULE,
        'bento_subtitle_en' => self::SHORT_TEXT_RULE,
        'sector_title' => self::SHORT_TEXT_RULE,
        'sector_subtitle' => self::SHORT_TEXT_RULE,
        'sector_title_en' => self::SHORT_TEXT_RULE,
        'sector_subtitle_en' => self::SHORT_TEXT_RULE,
        'cta_banner_badge' => self::SHORT_TEXT_RULE,
        'cta_banner_title' => self::SHORT_TEXT_RULE,
        'cta_banner_sub' => self::TEXT_RULE,
        'cta_banner_btn_text' => self::SHORT_TEXT_RULE,
        'cta_banner_btn_url' => self::LINK_RULE,
        'cta_banner_badge_en' => self::SHORT_TEXT_RULE,
        'cta_banner_title_en' => self::SHORT_TEXT_RULE,
        'cta_banner_sub_en' => self::TEXT_RULE,
        'cta_banner_btn_text_en' => self::SHORT_TEXT_RULE,
        'sector_link_pharma' => self::LINK_RULE,
        'sector_title_pharma' => self::SHORT_TEXT_RULE,
        'sector_tag_pharma' => self::SHORT_TEXT_RULE,
        'sector_desc_pharma' => self::TEXT_RULE,
        'sector_id_pharma' => 'nullable|string|max:100',
        'sector_image_pharma' => 'nullable|string|max:1000',
        'sector_link_fnb' => self::LINK_RULE,
        'sector_title_fnb' => self::SHORT_TEXT_RULE,
        'sector_tag_fnb' => self::SHORT_TEXT_RULE,
        'sector_desc_fnb' => self::TEXT_RULE,
        'sector_id_fnb' => 'nullable|string|max:100',
        'sector_image_fnb' => 'nullable|string|max:1000',
        'sector_link_healthcare' => self::LINK_RULE,
        'sector_title_healthcare' => self::SHORT_TEXT_RULE,
        'sector_tag_healthcare' => self::SHORT_TEXT_RULE,
        'sector_desc_healthcare' => self::TEXT_RULE,
        'sector_id_healthcare' => 'nullable|string|max:100',
        'sector_image_healthcare' => 'nullable|string|max:1000',
        'sector_link_brewing' => self::LINK_RULE,
        'sector_title_brewing' => self::SHORT_TEXT_RULE,
        'sector_tag_brewing' => self::SHORT_TEXT_RULE,
        'sector_desc_brewing' => self::TEXT_RULE,
        'sector_id_brewing' => 'nullable|string|max:100',
        'sector_image_brewing' => 'nullable|string|max:1000',
    ]);
}

private function validatePages(Request $request): void
{
    $rules = [
        'profil_story_body' => 'nullable|string|max:15000',
        'profil_hero_image_url' => 'nullable|string|max:1000',
        'services_s1_image_url' => 'nullable|string|max:1000',
        'services_s2_image_url' => 'nullable|string|max:1000',
        'services_s3_image_url' => 'nullable|string|max:1000',
    ];
    $shortKeys = [
        'profil_title', 'profil_story_title', 'profil_commitments_title',
        'profil_commit_1_title', 'profil_commit_2_title', 'profil_commit_3_title',
        'profil_values_title', 'profil_reg_title',
        'profil_info_sector', 'profil_info_slogan', 'profil_info_coverage', 'profil_info_services',
        'services_title',
        'services_s1_title', 'services_s1_f1_title', 'services_s1_f2_title', 'services_s1_f3_title', 'services_s1_cta_title',
        'services_s2_title', 'services_s2_f1_title', 'services_s2_f2_title', 'services_s2_f3_title', 'services_s2_cta_title',
        'services_s3_title', 'services_s3_f1_title', 'services_s3_f2_title', 'services_s3_f3_title', 'services_s3_cta_title',
        'products_title', 'products_empty_title',
        'sectors_title', 'sectors_table_sub', 'sectors_related_title', 'sectors_cta_title',
        'info_title', 'info_newsletter_title', 'info_detail_cta_title',
        'contact_title', 'contact_form_title', 'contact_success_title',
    ];
    $textKeys = [
        'profil_subtitle', 'profil_commitments_sub',
        'profil_commit_1_desc', 'profil_commit_2_desc', 'profil_commit_3_desc',
        'profil_values_sub', 'profil_val_p_desc', 'profil_val_r_desc', 'profil_val_o_desc',
        'profil_reg_desc',
        'services_subtitle',
        'services_s1_desc', 'services_s1_f1_desc', 'services_s1_f2_desc', 'services_s1_f3_desc', 'services_s1_cta_desc',
        'services_s2_desc', 'services_s2_f1_desc', 'services_s2_f2_desc', 'services_s2_f3_desc', 'services_s2_cta_desc',
        'services_s3_desc', 'services_s3_f1_desc', 'services_s3_f2_desc', 'services_s3_f3_desc', 'services_s3_cta_desc',
        'products_subtitle', 'products_empty_desc',
        'sectors_subtitle', 'sectors_related_sub', 'sectors_cta_desc',
        'info_subtitle', 'info_newsletter_desc', 'info_detail_cta_desc',
        'contact_subtitle', 'contact_rfq_notice', 'contact_success_desc',
    ];
    foreach ($shortKeys as $k) {
        $rules[$k] = self::SHORT_TEXT_RULE;
    }
    foreach ($textKeys as $k) {
        $rules[$k] = self::TEXT_RULE;
    }
    foreach (array_merge($shortKeys, $textKeys, array_keys($rules)) as $rk) {
        if (! str_ends_with($rk, '_en') && ! str_ends_with($rk, '_url')) {
            $rules[$rk . '_en'] = str_contains($rk, 'desc') || str_contains($rk, 'sub') || str_contains($rk, 'body') || str_contains($rk, 'notice')
                ? self::TEXT_RULE
                : self::SHORT_TEXT_RULE;
        }
    }
    $request->validate($rules);
}

private function patchPages(Request $request, array $homeData): array
{
    $patch = [];
    $plainKeys = [
        'profil_title', 'profil_story_title',
        'profil_commitments_title', 'profil_commitments_sub',
        'profil_commit_1_title', 'profil_commit_1_desc',
        'profil_commit_2_title', 'profil_commit_2_desc',
        'profil_commit_3_title', 'profil_commit_3_desc',
        'profil_values_title', 'profil_values_sub',
        'profil_val_p_desc', 'profil_val_r_desc', 'profil_val_o_desc',
        'profil_reg_title', 'profil_reg_desc',
        'profil_info_sector', 'profil_info_slogan', 'profil_info_coverage', 'profil_info_services',
        'services_title',
        'services_s1_title', 'services_s1_f1_title', 'services_s1_f1_desc', 'services_s1_f2_title', 'services_s1_f2_desc', 'services_s1_f3_title', 'services_s1_f3_desc', 'services_s1_cta_title', 'services_s1_cta_desc',
        'services_s2_title', 'services_s2_f1_title', 'services_s2_f1_desc', 'services_s2_f2_title', 'services_s2_f2_desc', 'services_s2_f3_title', 'services_s2_f3_desc', 'services_s2_cta_title', 'services_s2_cta_desc',
        'services_s3_title', 'services_s3_f1_title', 'services_s3_f1_desc', 'services_s3_f2_title', 'services_s3_f2_desc', 'services_s3_f3_title', 'services_s3_f3_desc', 'services_s3_cta_title', 'services_s3_cta_desc',
        'products_title', 'products_empty_title', 'products_empty_desc',
        'sectors_title', 'sectors_table_sub', 'sectors_related_title', 'sectors_related_sub', 'sectors_cta_title', 'sectors_cta_desc',
        'info_title', 'info_newsletter_title', 'info_newsletter_desc', 'info_detail_cta_title', 'info_detail_cta_desc',
        'contact_title', 'contact_form_title', 'contact_rfq_notice', 'contact_success_title', 'contact_success_desc',
    ];
    foreach ($plainKeys as $key) {
        if ($request->exists($key)) {
            $val = trim((string) $request->input($key, ''));
            $patch[$key] = $val !== '' ? $this->decodeText($val) : ($homeData[$key] ?? '');
        }
        $enKey = $key . '_en';
        if ($request->exists($enKey)) {
            $patch[$enKey] = $this->decodeText(trim((string) $request->input($enKey, '')));
        }
    }
    $richInlineKeys = [
        'profil_subtitle', 'services_subtitle', 'services_s1_desc', 'services_s2_desc', 'services_s3_desc',
        'products_subtitle', 'sectors_subtitle', 'info_subtitle', 'contact_subtitle',
    ];
    foreach ($richInlineKeys as $subKey) {
        if ($request->exists($subKey)) {
            $rawSub = trim((string) $request->input($subKey, ''));
            $patch[$subKey] = $rawSub !== '' ? HtmlSanitizer::clean($this->decodeText($rawSub)) : ($homeData[$subKey] ?? '');
        }
        $subEnKey = $subKey . '_en';
        if ($request->exists($subEnKey)) {
            $rawSubEn = trim((string) $request->input($subEnKey, ''));
            $patch[$subEnKey] = $rawSubEn !== '' ? HtmlSanitizer::clean($this->decodeText($rawSubEn)) : '';
        }
    }
    if ($request->exists('profil_story_body')) {
        $rawBody = trim((string) $request->input('profil_story_body', ''));
        if ($rawBody !== '') {
            $normalized = $this->decodeText($rawBody);
            if (! preg_match('/<(p|ul|ol|h[2-4]|div|blockquote)\b/i', $normalized)) {
                $paragraphs = array_filter(array_map('trim', preg_split('/\R{2,}/', $normalized)));
                $normalized = implode("\n", array_map(fn ($p) => '<p>' . nl2br(e($p)) . '</p>', $paragraphs));
            }
            $patch['profil_story_body'] = HtmlSanitizer::clean($normalized);
        }
    }
    if ($request->exists('profil_story_body_en')) {
        $rawBodyEn = trim((string) $request->input('profil_story_body_en', ''));
        if ($rawBodyEn === '') {
            $patch['profil_story_body_en'] = '';
        } else {
            $normEn = $this->decodeText($rawBodyEn);
            if (! preg_match('/<(p|ul|ol|h[2-4]|div|blockquote)\b/i', $normEn)) {
                $paras = array_filter(array_map('trim', preg_split('/\R{2,}/', $normEn)));
                $normEn = implode("\n", array_map(fn ($p) => '<p>' . nl2br(e($p)) . '</p>', $paras));
            }
            $patch['profil_story_body_en'] = HtmlSanitizer::clean($normEn);
        }
    }
    $existingProfilImg = $homeData['profil_hero_image'] ?? '/images/sectors/general-purpose.jpg';
    $patch['profil_hero_image'] = $this->handleImageUpload(
        $request, 'profil_hero_image_file', 'profil_hero_image_url', $existingProfilImg
    );

    $serviceDefaults = [
        's1' => 'https://images.unsplash.com/photo-1581093588401-fbb62a02f120?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        's2' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        's3' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
    ];
    foreach ($serviceDefaults as $sCode => $defImg) {
        $existingSImg = $homeData["services_{$sCode}_image"] ?? $defImg;
        $patch["services_{$sCode}_image"] = $this->handleImageUpload(
            $request, "services_{$sCode}_image_file", "services_{$sCode}_image_url", $existingSImg
        );
    }

    return $patch;
}

private function validateContacts(Request $request): void
{
    $request->validate([
        'contact_phone' => 'nullable|string|max:50',
        'contact_phone_marketing' => 'nullable|string|max:50',
        'contact_phone_finance' => 'nullable|string|max:50',
        'contact_phone_technician' => 'nullable|string|max:50',
        'whatsapp_default_message' => 'nullable|string|max:1000',
        'contact_email' => 'nullable|email|max:255',
        'contact_address' => 'nullable|string|max:1000',
        'catalog_pdf_url' => ['nullable', 'string', 'max:2000', 'regex:/^https?:\/\/.+/i'],
        'google_maps_embed_url' => 'nullable|string|max:3000',
    ]);
}

private function validateGeneral(Request $request): void
{
    $request->validate([
        'company_name' => 'nullable|string|max:255',
        'operational_hours' => 'nullable|string|max:255',
        'meta_default_description' => 'nullable|string|max:1000',
        'meta_default_keywords' => 'nullable|string|max:1000',
        'google_analytics_id' => 'nullable|string|max:50',
        'ga4_property_id' => 'nullable|string|max:50',
        'service_account_json_file' => 'nullable|file|extensions:json|max:512',
        'google_search_console_id' => 'nullable|string|max:255',
        'social_instagram' => ['nullable', 'string', 'max:500', 'regex:/^https:\/\/.+/i'],
        'social_facebook' => ['nullable', 'string', 'max:500', 'regex:/^https:\/\/.+/i'],
        'social_linkedin' => ['nullable', 'string', 'max:500', 'regex:/^https:\/\/.+/i'],
    ]);
}

private function validateTranslations(Request $request): void
{
    $this->validateHomepage($request);
    $this->validatePages($request);
}

/**
 * @param  array<string, mixed>  $homeData
 * @return array<string, mixed>
 */
private function patchHomepage(Request $request, array $homeData): array
{
    $patch = [];
    $patch['hero_badge'] = $request->input('hero_badge', $homeData['hero_badge'] ?? '');
    $rawHeroTitle = (string) $request->input('hero_title', $homeData['hero_title'] ?? '');
    $normalizedHeroTitle = $this->decodeText($rawHeroTitle);
    $patch['hero_title'] = HtmlSanitizer::clean($normalizedHeroTitle);
    $patch['hero_subtitle'] = $request->input('hero_subtitle', $homeData['hero_subtitle'] ?? '');
    $patch['hero_cta_text'] = $request->input('hero_cta_text', $homeData['hero_cta_text'] ?? '');
    $patch['hero_cta_link'] = $request->input('hero_cta_link', $homeData['hero_cta_link'] ?? '');
    if ($request->exists('hero_badge_en')) {
        $patch['hero_badge_en'] = $this->decodeText(trim((string) $request->input('hero_badge_en', '')));
    }
    if ($request->exists('hero_title_en')) {
        $rawEnTitle = trim((string) $request->input('hero_title_en', ''));
        $patch['hero_title_en'] = $rawEnTitle !== '' ? HtmlSanitizer::clean($this->decodeText($rawEnTitle)) : '';
    }
    if ($request->exists('hero_subtitle_en')) {
        $patch['hero_subtitle_en'] = $this->decodeText(trim((string) $request->input('hero_subtitle_en', '')));
    }
    if ($request->exists('hero_cta_text_en')) {
        $patch['hero_cta_text_en'] = $this->decodeText(trim((string) $request->input('hero_cta_text_en', '')));
    }

    $existingHeroSlides = array_values($homeData['hero_images'] ?? []);
    $submittedCount = max(0, min(50, (int) $request->input('hero_slides_count', count($existingHeroSlides))));
    $updatedHeroSlides = [];

    for ($i = 0; $i < $submittedCount; $i++) {
        $removed = (string) $request->input("hero_slide_removed_$i", '0') === '1';
        $hasNewFile = $request->hasFile("hero_image_file_$i");
        $rawUrlInput = trim((string) $request->input("hero_image_url_$i", ''));

        if ($removed && ! $hasNewFile && $rawUrlInput === '') {
            continue;
        }

        $fallbackUrl = $removed ? null : ($existingHeroSlides[$i] ?? null);
        $resolved = $this->handleMediaUpload(
            $request,
            "hero_image_file_$i",
            "hero_image_url_$i",
            $fallbackUrl
        );

        if (is_string($resolved) && trim($resolved) !== '') {
            $updatedHeroSlides[] = trim($resolved);
        }
    }

    $patch['hero_images'] = array_values($updatedHeroSlides);

    $patch['bento_title'] = $this->decodeText((string) $request->input('bento_title', $homeData['bento_title'] ?? ''));
    $patch['bento_subtitle'] = $request->input('bento_subtitle', $homeData['bento_subtitle'] ?? '');
    if ($request->exists('bento_title_en')) {
        $patch['bento_title_en'] = $this->decodeText(trim((string) $request->input('bento_title_en', '')));
    }
    if ($request->exists('bento_subtitle_en')) {
        $patch['bento_subtitle_en'] = $this->decodeText(trim((string) $request->input('bento_subtitle_en', '')));
    }

    $bentoCards = $homeData['bento_cards'] ?? [];
    for ($i = 0; $i < 4; $i++) {
        $existingBento = $bentoCards[$i] ?? [];
        $bentoCards[$i] = [
            'icon' => $request->input("bento_card_icon_$i", $existingBento['icon'] ?? 'badge-check'),
            'title' => $this->decodeText((string) $request->input("bento_card_title_$i", $existingBento['title'] ?? '')),
            'desc' => $this->decodeText((string) $request->input("bento_card_desc_$i", $existingBento['desc'] ?? '')),
            'foot_text' => $this->decodeText((string) $request->input("bento_card_foot_text_$i", $existingBento['foot_text'] ?? '')),
            'foot_link_text' => $this->decodeText((string) $request->input("bento_card_foot_link_text_$i", $existingBento['foot_link_text'] ?? '')),
            'foot_link_url' => trim((string) $request->input("bento_card_foot_link_url_$i", $existingBento['foot_link_url'] ?? '')),
            'title_en' => $request->exists("bento_card_title_en_$i")
                ? $this->decodeText(trim((string) $request->input("bento_card_title_en_$i", '')))
                : ($existingBento['title_en'] ?? ''),
            'desc_en' => $request->exists("bento_card_desc_en_$i")
                ? $this->decodeText(trim((string) $request->input("bento_card_desc_en_$i", '')))
                : ($existingBento['desc_en'] ?? ''),
            'foot_text_en' => $request->exists("bento_card_foot_text_en_$i")
                ? $this->decodeText(trim((string) $request->input("bento_card_foot_text_en_$i", '')))
                : ($existingBento['foot_text_en'] ?? ''),
            'foot_link_text_en' => $request->exists("bento_card_foot_link_text_en_$i")
                ? $this->decodeText(trim((string) $request->input("bento_card_foot_link_text_en_$i", '')))
                : ($existingBento['foot_link_text_en'] ?? ''),
        ];
    }
    $patch['bento_cards'] = $bentoCards;

    $patch['sector_title'] = $this->decodeText((string) $request->input('sector_title', $homeData['sector_title'] ?? ''));
    $patch['sector_subtitle'] = $request->input('sector_subtitle', $homeData['sector_subtitle'] ?? '');
    if ($request->exists('sector_title_en')) {
        $patch['sector_title_en'] = $this->decodeText(trim((string) $request->input('sector_title_en', '')));
    }
    if ($request->exists('sector_subtitle_en')) {
        $patch['sector_subtitle_en'] = $this->decodeText(trim((string) $request->input('sector_subtitle_en', '')));
    }

    $defaultSectorMap = [
        'pharma' => 'pharmaceutical',
        'fnb' => 'food',
        'healthcare' => 'hospital-clinic',
        'brewing' => 'brewing',
    ];
    $sectorKeys = ['pharma', 'fnb', 'healthcare', 'brewing'];
    $sectorPanels = $homeData['sector_panels'] ?? [];
    foreach ($sectorKeys as $sKey) {
        $existingSector = $sectorPanels[$sKey] ?? [];
        $rawTitle = (string) $request->input("sector_title_$sKey", $existingSector['title'] ?? '');
        $normalizedTitle = $this->decodeText($rawTitle);
        $secId = (string) $request->input("sector_id_$sKey", $existingSector['sector_id'] ?? $defaultSectorMap[$sKey]);
        $rawLink = (string) $request->input("sector_link_$sKey", '');
        if (empty($rawLink) || $rawLink === '/sektor' || ! str_contains($rawLink, '?s=') || $request->has("sector_id_$sKey")) {
            $rawLink = '/sektor?s='.$secId.'#sektor-nav';
        }
        $sectorPanels[$sKey] = [
            'sector_id' => $secId,
            'tag' => $this->decodeText((string) $request->input("sector_tag_$sKey", $existingSector['tag'] ?? '')),
            'title' => HtmlSanitizer::clean($normalizedTitle),
            'desc' => $this->decodeText((string) $request->input("sector_desc_$sKey", $existingSector['desc'] ?? '')),
            'image' => (string) $request->input("sector_image_$sKey", $existingSector['image'] ?? ''),
            'link' => $rawLink,
            'tag_en' => $request->exists("sector_tag_en_$sKey")
                ? $this->decodeText(trim((string) $request->input("sector_tag_en_$sKey", '')))
                : ($existingSector['tag_en'] ?? ''),
            'title_en' => $request->exists("sector_title_en_$sKey")
                ? HtmlSanitizer::clean($this->decodeText(trim((string) $request->input("sector_title_en_$sKey", ''))))
                : ($existingSector['title_en'] ?? ''),
            'desc_en' => $request->exists("sector_desc_en_$sKey")
                ? $this->decodeText(trim((string) $request->input("sector_desc_en_$sKey", '')))
                : ($existingSector['desc_en'] ?? ''),
        ];
    }
    $patch['sector_panels'] = $sectorPanels;

    $patch['cta_banner_badge'] = $request->input('cta_banner_badge', $homeData['cta_banner_badge'] ?? '');
    $patch['cta_banner_title'] = $request->input('cta_banner_title', $homeData['cta_banner_title'] ?? '');
    $patch['cta_banner_sub'] = $request->input('cta_banner_sub', $homeData['cta_banner_sub'] ?? '');
    $patch['cta_banner_btn_text'] = $request->input('cta_banner_btn_text', $homeData['cta_banner_btn_text'] ?? '');
    $patch['cta_banner_btn_url'] = $request->input('cta_banner_btn_url', $homeData['cta_banner_btn_url'] ?? '');
    foreach (['cta_banner_badge', 'cta_banner_title', 'cta_banner_sub', 'cta_banner_btn_text'] as $ctaBase) {
        $enKey = $ctaBase . '_en';
        if ($request->exists($enKey)) {
            $patch[$enKey] = $this->decodeText(trim((string) $request->input($enKey, '')));
        }
    }

    return $patch;
}

/**
 * @param  array<string, mixed>  $homeData
 * @return array<string, mixed>
 */
private function patchTranslations(Request $request, array $homeData): array
{
    $patch = [];
    $scalarEnKeys = [
        'hero_badge_en', 'hero_title_en', 'hero_subtitle_en', 'hero_cta_text_en',
        'bento_title_en', 'bento_subtitle_en',
        'sector_title_en', 'sector_subtitle_en',
        'cta_banner_badge_en', 'cta_banner_title_en', 'cta_banner_sub_en', 'cta_banner_btn_text_en',
        'profil_title_en', 'profil_subtitle_en', 'profil_story_title_en', 'profil_story_body_en',
        'profil_commitments_title_en', 'profil_commitments_sub_en',
        'profil_commit_1_title_en', 'profil_commit_1_desc_en',
        'profil_commit_2_title_en', 'profil_commit_2_desc_en',
        'profil_commit_3_title_en', 'profil_commit_3_desc_en',
        'profil_values_title_en', 'profil_values_sub_en',
        'profil_val_p_desc_en', 'profil_val_r_desc_en', 'profil_val_o_desc_en',
        'profil_reg_title_en', 'profil_reg_desc_en',
        'profil_info_sector_en', 'profil_info_slogan_en', 'profil_info_coverage_en', 'profil_info_services_en',
        'services_title_en', 'services_subtitle_en',
        'services_s1_title_en', 'services_s1_desc_en', 'services_s1_f1_title_en', 'services_s1_f1_desc_en', 'services_s1_f2_title_en', 'services_s1_f2_desc_en', 'services_s1_f3_title_en', 'services_s1_f3_desc_en', 'services_s1_cta_title_en', 'services_s1_cta_desc_en',
        'services_s2_title_en', 'services_s2_desc_en', 'services_s2_f1_title_en', 'services_s2_f1_desc_en', 'services_s2_f2_title_en', 'services_s2_f2_desc_en', 'services_s2_f3_title_en', 'services_s2_f3_desc_en', 'services_s2_cta_title_en', 'services_s2_cta_desc_en',
        'services_s3_title_en', 'services_s3_desc_en', 'services_s3_f1_title_en', 'services_s3_f1_desc_en', 'services_s3_f2_title_en', 'services_s3_f2_desc_en', 'services_s3_f3_title_en', 'services_s3_f3_desc_en', 'services_s3_cta_title_en', 'services_s3_cta_desc_en',
        'products_title_en', 'products_subtitle_en', 'products_empty_title_en', 'products_empty_desc_en',
        'sectors_title_en', 'sectors_subtitle_en', 'sectors_table_sub_en', 'sectors_related_title_en', 'sectors_related_sub_en', 'sectors_cta_title_en', 'sectors_cta_desc_en',
        'info_title_en', 'info_subtitle_en', 'info_newsletter_title_en', 'info_newsletter_desc_en', 'info_detail_cta_title_en', 'info_detail_cta_desc_en',
        'contact_title_en', 'contact_subtitle_en', 'contact_form_title_en', 'contact_rfq_notice_en', 'contact_success_title_en', 'contact_success_desc_en',
    ];

    foreach ($scalarEnKeys as $enKey) {
        if ($request->exists($enKey)) {
            $raw = trim((string) $request->input($enKey, ''));
            $decoded = $raw !== '' ? $this->decodeText($raw) : '';
            $patch[$enKey] = str_contains($enKey, 'title') || str_contains($enKey, 'subtitle') || str_contains($enKey, 'body')
                ? ($decoded !== '' ? HtmlSanitizer::clean($decoded) : '')
                : $decoded;
        }
    }

    $bentoCards = $homeData['bento_cards'] ?? [];
    $bentoChanged = false;
    for ($i = 0; $i < 4; $i++) {
        $card = $bentoCards[$i] ?? [];
        foreach (['title_en', 'desc_en', 'foot_text_en', 'foot_link_text_en'] as $subEn) {
            $inputName = "bento_card_{$subEn}_{$i}";
            if ($request->exists($inputName)) {
                $card[$subEn] = $this->decodeText(trim((string) $request->input($inputName, '')));
                $bentoChanged = true;
            }
        }
        $bentoCards[$i] = $card;
    }
    if ($bentoChanged) {
        $patch['bento_cards'] = $bentoCards;
    }

    $sectorPanels = $homeData['sector_panels'] ?? [];
    $sectorChanged = false;
    foreach (['pharma', 'fnb', 'healthcare', 'brewing'] as $sKey) {
        $panel = $sectorPanels[$sKey] ?? [];
        foreach (['tag_en', 'title_en', 'desc_en'] as $sSubEn) {
            $inputName = "sector_{$sSubEn}_{$sKey}";
            if ($request->exists($inputName)) {
                $val = $this->decodeText(trim((string) $request->input($inputName, '')));
                $panel[$sSubEn] = $sSubEn === 'title_en' && $val !== '' ? HtmlSanitizer::clean($val) : $val;
                $sectorChanged = true;
            }
        }
        $sectorPanels[$sKey] = $panel;
    }
    if ($sectorChanged) {
        $patch['sector_panels'] = $sectorPanels;
    }

    return $patch;
}

/**
 * @param  array<string, mixed>  $homeData
 * @return array{patch: array<string, mixed>, error: string|null}
 */
private function patchContacts(Request $request, array $homeData): array
{
    $patch = [];
    $marketingPhone = (string) $request->input('contact_phone_marketing', $request->input('contact_phone', $homeData['contact_phone_marketing'] ?? '021-3874-1447'));
    $financePhone = (string) $request->input('contact_phone_finance', $homeData['contact_phone_finance'] ?? '021-8792-9433');

    $patch['contact_phone_marketing'] = $marketingPhone;
    $patch['contact_phone_finance'] = $financePhone;
    $patch['contact_phone'] = $marketingPhone;
    $patch['contact_phone_technician'] = $marketingPhone;

    $patch['contact_email'] = $request->input('contact_email', $homeData['contact_email'] ?? '');
    $patch['contact_address'] = $request->input('contact_address', $homeData['contact_address'] ?? '');
    $patch['catalog_pdf_url'] = $request->input('catalog_pdf_url', $homeData['catalog_pdf_url'] ?? '');

    $maps = (string) $request->input('google_maps_embed_url', $homeData['google_maps_embed_url'] ?? '');
    if ($maps !== '' && ! preg_match('/^https:\/\/(www\.)?(google\.[a-z.]+\/maps|maps\.google\.)/i', $maps)) {
        return ['patch' => [], 'error' => 'URL Google Maps embed tidak valid.'];
    }
    $patch['google_maps_embed_url'] = $maps;

    return ['patch' => $patch, 'error' => null];
}

/**
 * @param  array<string, mixed>  $homeData
 * @return array{patch: array<string, mixed>, error: string|null}
 */
private function patchGeneral(Request $request, array $homeData): array
{
    $patch = [];
    $patch['company_name'] = $request->input('company_name', $homeData['company_name'] ?? '');
    $patch['operational_hours'] = $request->input('operational_hours', $homeData['operational_hours'] ?? '');
    $patch['meta_default_description'] = $request->input('meta_default_description', $homeData['meta_default_description'] ?? '');
    $patch['meta_default_keywords'] = $request->input('meta_default_keywords', $homeData['meta_default_keywords'] ?? '');
    $patch['google_analytics_id'] = $request->input('google_analytics_id', $homeData['google_analytics_id'] ?? '');
    $patch['ga4_property_id'] = $request->input('ga4_property_id', $homeData['ga4_property_id'] ?? '');
    $patch['google_search_console_id'] = $request->input('google_search_console_id', $homeData['google_search_console_id'] ?? '');
    $patch['social_instagram'] = $request->input('social_instagram', $homeData['social_instagram'] ?? '');
    $patch['social_facebook'] = $request->input('social_facebook', $homeData['social_facebook'] ?? '');
    $patch['social_linkedin'] = $request->input('social_linkedin', $homeData['social_linkedin'] ?? '');

    $existingLogo = $homeData['site_logo'] ?? '';
    $patch['site_logo'] = $this->handleImageUpload(
        $request, 'site_logo_file', 'site_logo_url', $existingLogo
    );

    $existingFavicon = $homeData['site_favicon'] ?? '';
    $patch['site_favicon'] = $this->handleImageUpload(
        $request, 'site_favicon_file', 'site_favicon_url', $existingFavicon
    );

    if ($request->hasFile('service_account_json_file')) {
        $saveRes = app(GoogleAnalyticsService::class)->saveCredentialsFile($request->file('service_account_json_file'));
        if (! $saveRes['success']) {
            return ['patch' => $patch, 'error' => $saveRes['message']];
        }
    }

    return ['patch' => $patch, 'error' => null];
}

private function decodeText(string $value): string
{
    return html_entity_decode(
        html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );
}
}