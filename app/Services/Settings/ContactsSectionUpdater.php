<?php

namespace App\Services\Settings;

use Illuminate\Http\Request;

class ContactsSectionUpdater extends AbstractSettingsSection
{
    public function validate(Request $request): void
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

    public function buildPatch(Request $request, array $homeData): array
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
}
