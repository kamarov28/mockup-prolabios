<?php

namespace App\Services\Settings;

use App\Helpers\HtmlSanitizer;
use Illuminate\Http\Request;

class PagesSectionUpdater extends AbstractSettingsSection
{
    public function validate(Request $request): void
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

    public function buildPatch(Request $request, array $homeData): array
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
                $patch['profil_story_body'] = $this->normalizeBodyHtml($rawBody);
            }
        }
        if ($request->exists('profil_story_body_en')) {
            $rawBodyEn = trim((string) $request->input('profil_story_body_en', ''));
            $patch['profil_story_body_en'] = $rawBodyEn === '' ? '' : $this->normalizeBodyHtml($rawBodyEn);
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

        return ['patch' => $patch, 'error' => null];
    }

    private function normalizeBodyHtml(string $rawBody): string
    {
        $normalized = $this->decodeText($rawBody);
        if (! preg_match('/<(p|ul|ol|h[2-4]|div|blockquote)\b/i', $normalized)) {
            $paragraphs = array_filter(array_map('trim', preg_split('/\R{2,}/', $normalized)));
            $normalized = implode("\n", array_map(fn ($p) => '<p>' . nl2br(e($p)) . '</p>', $paragraphs));
        }

        return HtmlSanitizer::clean($normalized);
    }
}