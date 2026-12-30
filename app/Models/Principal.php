<?php

namespace App\Models;

use App\Services\System\StorageCleaner;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Principal extends Model
{
    use HasTranslations;

    public array $translatable = ['description'];

    protected $fillable = [
        'name',
        'slug',
        'address',
        'badge',
        'description',
        'logo',
        'profile_image_1',
        'profile_image_2',
        'profile_image_3',
        'profile_images',
        'schedule_pdf',
        'catalog_pdf',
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

    public static function resolveLogoUrl(?string $name, ?string $logo): string
    {
        $logo = trim((string) $logo);

        if ($logo === '') {
            return asset('images/placeholder.svg');
        }

        if (preg_match('#^https?://#i', $logo)) {
            return $logo;
        }

        if (str_starts_with($logo, '/')) {
            return asset($logo);
        }

        if (str_starts_with($logo, 'storage/') || str_starts_with($logo, 'uploads/') || str_starts_with($logo, 'images/')) {
            return asset($logo);
        }

        return asset('storage/'.ltrim($logo, '/'));
    }

    public function getResolvedLogoUrlAttribute(): string
    {
        return static::resolveLogoUrl($this->name, $this->logo);
    }

    private static function deferStorageCleanup(string $url): void
    {
        if ($url === '') {
            return;
        }

        $callback = static fn () => StorageCleaner::deleteIfUnreferenced($url);

        if (DB::transactionLevel() > 0) {
            DB::afterCommit($callback);
        } else {
            $callback();
        }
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
            if ($principal->wasChanged('schedule_pdf')) {
                self::deferStorageCleanup((string) $principal->getOriginal('schedule_pdf'));
            }
            if ($principal->wasChanged('catalog_pdf')) {
                self::deferStorageCleanup((string) $principal->getOriginal('catalog_pdf'));
            }
            if ($principal->wasChanged('logo')) {
                self::deferStorageCleanup((string) $principal->getOriginal('logo'));
            }
            if ($principal->wasChanged('profile_images')) {
                $old = $principal->getOriginal('profile_images');
                $oldArr = is_string($old) ? (json_decode($old, true) ?: []) : (is_array($old) ? $old : []);
                $newArr = is_array($principal->profile_images) ? $principal->profile_images : [];
                foreach (array_diff($oldArr, $newArr) as $removedUrl) {
                    self::deferStorageCleanup((string) $removedUrl);
                }
            }
        });

        static::deleted(function (Principal $principal) {
            self::deferStorageCleanup((string) $principal->logo);
            self::deferStorageCleanup((string) $principal->schedule_pdf);
            self::deferStorageCleanup((string) $principal->catalog_pdf);
            foreach ($principal->profile_images_list as $imgUrl) {
                self::deferStorageCleanup((string) $imgUrl);
            }
        });
    }
}
