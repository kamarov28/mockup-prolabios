<?php

namespace App\Services\Settings;

use App\Services\Analytics\GoogleAnalyticsService;
use Illuminate\Http\Request;

class GeneralSectionUpdater extends AbstractSettingsSection
{
    public function validate(Request $request): void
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

    public function buildPatch(Request $request, array $homeData): array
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
}
