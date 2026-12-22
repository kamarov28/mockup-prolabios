<?php

namespace App\Services\Settings;

use App\Helpers\HtmlSanitizer;
use Illuminate\Http\Request;

class HomepageSectionUpdater extends AbstractSettingsSection
{
    public function validate(Request $request): void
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
            'home_section_order' => 'nullable|array',
            'home_section_order.*' => 'string|in:hero,principals,bento,focus,products,news,rfq',
        ]);
    }

    public function buildPatch(Request $request, array $homeData): array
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

        $patch['hero_images'] = $updatedHeroSlides;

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
            $enKey = $ctaBase.'_en';
            if ($request->exists($enKey)) {
                $patch[$enKey] = $this->decodeText(trim((string) $request->input($enKey, '')));
            }
        }

        $defaultOrder = ['hero', 'principals', 'bento', 'focus', 'products', 'news', 'rfq'];
        if ($request->has('home_section_order')) {
            $rawOrder = (array) $request->input('home_section_order', []);
            $filtered = array_values(array_unique(array_intersect($rawOrder, $defaultOrder)));
            foreach ($defaultOrder as $k) {
                if (! in_array($k, $filtered, true)) {
                    $filtered[] = $k;
                }
            }
            $patch['home_section_order'] = $filtered;
        }

        return ['patch' => $patch, 'error' => null];
    }
}
