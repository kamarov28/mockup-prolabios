<?php

namespace App\Models;

use App\Services\System\StorageCleaner;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Principal extends Model
{
    use HasTranslations;

    public array $translatable = ['description'];

    protected $fillable = [
        'name',
        'slug',
        'address',
        'description',
        'logo',
        'profile_image_1',
        'profile_image_2',
        'profile_image_3',
        'profile_images',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'profile_images' => 'array',
        ];
    }

    public function scopeOnline(Builder $query): Builder
    {
        return $query->where('status', 'online');
    }

    public function isOnline(): bool
    {
        return $this->status === 'online';
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'principal_id');
    }

    /** @return HasMany<ProductCategory, $this> */
    public function categories(): HasMany
    {
        return $this->hasMany(ProductCategory::class, 'principal_id')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public function allCategories(): HasMany
    {
        return $this->hasMany(ProductCategory::class, 'principal_id');
    }

    public function getProfileImagesListAttribute(): array
    {
        $jsonImgs = is_array($this->profile_images) ? $this->profile_images : [];
        if (! empty($jsonImgs)) {
            return array_values(array_filter($jsonImgs));
        }

        return array_values(array_filter([
            $this->profile_image_1,
            $this->profile_image_2,
            $this->profile_image_3,
        ]));
    }

    protected static function booted(): void
    {
        static::saving(function (Principal $principal) {
            if (empty($principal->slug) || $principal->isDirty('name')) {
                $base = Str::slug($principal->name) ?: 'principal';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->when($principal->exists, fn ($q) => $q->where('id', '!=', $principal->id))->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $principal->slug = $slug;
            }
        });

        static::updated(function (Principal $principal) {
            if ($principal->wasChanged('logo')) {
                StorageCleaner::deleteIfUnreferenced($principal->getOriginal('logo'));
            }
            if ($principal->wasChanged('profile_images')) {
                $old = $principal->getOriginal('profile_images');
                $oldArr = is_string($old) ? (json_decode($old, true) ?: []) : (is_array($old) ? $old : []);
                $newArr = is_array($principal->profile_images) ? $principal->profile_images : [];
                foreach (array_diff($oldArr, $newArr) as $removedUrl) {
                    StorageCleaner::deleteIfUnreferenced($removedUrl);
                }
            }
        });

        static::deleted(function (Principal $principal) {
            StorageCleaner::deleteIfUnreferenced($principal->logo);
            foreach ($principal->profile_images_list as $imgUrl) {
                StorageCleaner::deleteIfUnreferenced($imgUrl);
            }
        });
    }
}
