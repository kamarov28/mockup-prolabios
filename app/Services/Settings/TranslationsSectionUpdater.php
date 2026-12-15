<?php

namespace App\Services\Settings;

use App\Helpers\HtmlSanitizer;
use Illuminate\Http\Request;

class TranslationsSectionUpdater extends AbstractSettingsSection
{
    public function validate(Request $request): void
    {
        (new HomepageSectionUpdater)->validate($request);
        (new PagesSectionUpdater)->validate($request);
    }

    public function buildPatch(Request $request, array $homeData): array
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

        $richEnKeys = [
            'services_s1_desc_en', 'services_s2_desc_en', 'services_s3_desc_en',
        ];

        foreach ($scalarEnKeys as $enKey) {
            if ($request->exists($enKey)) {
                $raw = trim((string) $request->input($enKey, ''));
                $decoded = $raw !== '' ? $this->decodeText($raw) : '';
                $needsHtmlClean = str_contains($enKey, 'title')
                    || str_contains($enKey, 'subtitle')
                    || str_contains($enKey, 'body')
                    || in_array($enKey, $richEnKeys, true);
                $patch[$enKey] = $needsHtmlClean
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

        return ['patch' => $patch, 'error' => null];
    }
}
