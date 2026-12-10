<?php

namespace App\Traits;

use Illuminate\Support\Facades\App;

trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        if (! in_array('translations', $this->fillable, true)) {
            $this->fillable[] = 'translations';
        }
        $this->casts['translations'] = 'array';
    }

    public function getTranslation(string $field, ?string $locale = null, bool $fallback = true): mixed
    {
        $locale = $locale ?: App::getLocale();
        $defaultValue = $this->getAttributeFromArray($field);

        if ($locale === 'id') {
            return $defaultValue;
        }

        $translations = $this->translations;
        if (is_string($translations)) {
            $translations = json_decode($translations, true) ?: [];
        }

        $translated = $translations[$locale][$field] ?? null;

        if ($translated !== null && $translated !== '' && $translated !== []) {
            return $translated;
        }

        return $fallback ? $defaultValue : null;
    }

    public function setTranslation(string $field, string $locale, mixed $value): static
    {
        $translations = is_array($this->translations) ? $this->translations : [];
        if ($value === null || $value === '' || $value === []) {
            unset($translations[$locale][$field]);
            if (empty($translations[$locale])) {
                unset($translations[$locale]);
            }
        } else {
            $translations[$locale][$field] = $value;
        }

        $this->translations = empty($translations) ? null : $translations;

        return $this;
    }

    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if (
            property_exists($this, 'translatable')
            && in_array($key, $this->translatable, true)
            && App::getLocale() !== 'id'
            && ! request()->is('admin*')
        ) {
            return $this->getTranslation($key, App::getLocale(), true);
        }

        return $value;
    }
}