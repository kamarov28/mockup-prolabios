<?php

namespace App\Services\Catalog;

use App\Models\Sector;
use Illuminate\Support\Facades\Cache;

class SectorService
{
    public function getSectors(): array
    {
        $locale = app()->getLocale() ?: 'id';
        $cacheKey = "sectors_list_v2_{$locale}";

        return Cache::remember($cacheKey, 3600, function () use ($locale) {
            return Sector::orderBy('name')
                ->get()
                ->map(fn (Sector $s) => $this->toArray($s, $locale))
                ->toArray();
        });
    }

    public function getSectorById(string $id): ?array
    {
        $sector = Sector::find($id);

        return $sector ? $this->toArray($sector, 'id', true) : null;
    }

    public function clearCache(): void
    {
        Cache::forget('sectors_list_v2');
        Cache::forget('sectors_list_v2_id');
        Cache::forget('sectors_list_v2_en');
    }

    public function addSector(array $sector): bool
    {
        Sector::create([
            'id' => $sector['id'],
            'name' => $sector['name'],
            'description' => is_array($sector['description'] ?? null)
                ? $sector['description']
                : (json_decode($sector['description'] ?? '[]', true) ?? []),
            'image' => $sector['image'] ?? null,
        ]);

        $this->clearCache();

        return true;
    }

    public function updateSector(string $id, array $updatedSector): bool
    {
        $sector = Sector::find($id);
        if (! $sector) {
            return false;
        }

        $sector->update([
            'name' => $updatedSector['name'],
            'description' => is_array($updatedSector['description'] ?? null)
                ? $updatedSector['description']
                : (json_decode($updatedSector['description'] ?? '[]', true) ?? []),
            'image' => $updatedSector['image'] ?? null,
        ]);

        $this->clearCache();

        return true;
    }

    public function deleteSector(string $id): bool
    {
        $sector = Sector::find($id);
        if (! $sector) {
            return false;
        }

        $deleted = $sector->delete();
        $this->clearCache();

        return (bool) $deleted;
    }

    private function toArray(Sector $sector, string $locale = 'id', bool $rawForEdit = false): array
    {
        $rawDesc = $sector->description;
        if (is_string($rawDesc)) {
            $rawDesc = json_decode($rawDesc, true) ?? [];
        }
        $rawDesc = is_array($rawDesc) ? $rawDesc : [];

        $name = $sector->name;
        $desc = $rawDesc;

        if (! $rawForEdit && $locale === 'en') {
            $enTrans = is_array($sector->translations['en'] ?? null) ? $sector->translations['en'] : [];
            if (! empty($enTrans['name'])) {
                $name = $enTrans['name'];
            }
            if (! empty($enTrans['description'])) {
                $enDesc = is_string($enTrans['description'])
                    ? (json_decode($enTrans['description'], true) ?? array_filter(array_map('trim', explode("\n", $enTrans['description']))))
                    : $enTrans['description'];
                if (is_array($enDesc) && count($enDesc) > 0) {
                    $desc = array_values($enDesc);
                }
            }
        }

        return [
            'id' => $sector->id,
            'name' => $name,
            'description' => $desc,
            'translations' => $sector->translations ?? [],
            'image' => $sector->image,
            'created_at' => optional($sector->created_at)?->toDateTimeString(),
            'updated_at' => optional($sector->updated_at)?->toDateTimeString(),
        ];
    }
}
