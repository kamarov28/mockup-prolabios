<?php

namespace App\Services\Settings;

use App\Traits\HandlesImageUploads;
use Illuminate\Http\Request;

abstract class AbstractSettingsSection
{
    use HandlesImageUploads;

    protected const TEXT_RULE = 'nullable|string|max:5000';

    protected const SHORT_TEXT_RULE = 'nullable|string|max:500';

    /** @var list<string> */
    protected const LINK_RULE = ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/).+/i'];

    abstract public function validate(Request $request): void;

    /**
     * @param  array<string, mixed>  $homeData
     * @return array{patch: array<string, mixed>, error: string|null}
     */
    abstract public function buildPatch(Request $request, array $homeData): array;

    protected function decodeText(string $value): string
    {
        return html_entity_decode(
            html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );
    }
}
