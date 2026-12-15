<?php

namespace App\Traits;

use Illuminate\Support\Facades\App;

/**
 * @property array<string, array<string, mixed>>|null $translations
 * @property array<int, string> $translatable
 */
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

    /**
     * Sanitize and persist all translation fields for a given locale quietly.
     *
     * @param  array<string, mixed>  $fields
     */
    public function syncTranslations(array $fields, string $locale = 'en'): void
    {
        $clean = [];
        foreach ($fields as $k => $v) {
            if (is_array($v)) {
                $arr = array_values(array_filter(array_map('trim', $v), fn ($item) => $item !== ''));
                if (! empty($arr)) {
                    $clean[$k] = $arr;
                }
            } else {
                $val = trim((string) ($v ?? ''));
                if ($val !== '' && $val !== '<p><br></p>') {
                    $clean[$k] = $val;
                }
            }
        }

        $existing = is_array($this->translations) ? $this->translations : [];
        if (empty($clean)) {
            unset($existing[$locale]);
        } else {
            $existing[$locale] = $clean;
        }

        $this->translations = empty($existing) ? null : $existing;
        $this->saveQuietly();
    }

    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if (
            in_array($key, $this->translatable, true)
            && App::getLocale() !== 'id'
            && ! request()->is('admin*')
        ) {
            return $this->getTranslation($key, App::getLocale(), true);
        }

        return $value;
    }

    public function attributesToArray(): array
    {
        $attributes = parent::attributesToArray();

        if (
            App::getLocale() !== 'id'
            && ! request()->is('admin*')
        ) {
            foreach ($this->translatable as $field) {
                if (array_key_exists($field, $attributes)) {
                    $attributes[$field] = $this->getTranslation($field, App::getLocale(), true);
                }
            }
        }

        return $attributes;
    }
}
