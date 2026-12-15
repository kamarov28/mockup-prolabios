<?php

namespace App\Services\Content;

use App\Services\Settings\AbstractSettingsSection;
use App\Services\Settings\ContactsSectionUpdater;
use App\Services\Settings\GeneralSectionUpdater;
use App\Services\Settings\HomepageSectionUpdater;
use App\Services\Settings\PagesSectionUpdater;
use App\Services\Settings\TranslationsSectionUpdater;
use Illuminate\Http\Request;

/**
 * Coordinates validation and patch generation across admin "Pengaturan Web" sections.
 */
class HomepageSettingsUpdater
{
    /** @var list<string> */
    public const ALLOWED_SECTIONS = ['homepage', 'pages', 'contacts', 'general', 'translations'];

    public function validate(Request $request, string $section): void
    {
        $this->resolveSection($section)?->validate($request);
    }

    /**
     * @param  array<string, mixed>  $homeData
     * @return array{patch: array<string, mixed>, error: string|null}
     */
    public function buildPatch(Request $request, string $section, array $homeData): array
    {
        $handler = $this->resolveSection($section);

        if (! $handler) {
            return ['patch' => [], 'error' => 'Section tidak valid.'];
        }

        return $handler->buildPatch($request, $homeData);
    }

    private function resolveSection(string $section): ?AbstractSettingsSection
    {
        return match ($section) {
            'homepage' => new HomepageSectionUpdater,
            'pages' => new PagesSectionUpdater,
            'contacts' => new ContactsSectionUpdater,
            'general' => new GeneralSectionUpdater,
            'translations' => new TranslationsSectionUpdater,
            default => null,
        };
    }
}
