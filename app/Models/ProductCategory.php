<?php

namespace App\Models;

use App\Services\System\StorageCleaner;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class ProductCategory extends Model
{
    use HasTranslations;

    public array $translatable = ['name'];

    protected $fillable = [
        'principal_id',
        'parent_id',
        'key',
        'name',
        'image',
        'sort_order',
    ];

    public function principal(): BelongsTo
    {
        return $this->belongsTo(Principal::class, 'principal_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'parent_id');
    }

    /** @return HasMany<ProductCategory, $this> */
    public function children(): HasMany
    {
        return $this->hasMany(ProductCategory::class, 'parent_id')
            ->orderBy('sort_order')
            ->orderBy('name');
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

    protected static function booted(): void
    {
        static::updated(function (ProductCategory $cat) {
            if ($cat->wasChanged('image')) {
                self::deferStorageCleanup((string) $cat->getOriginal('image'));
            }
        });

        static::deleted(function (ProductCategory $cat) {
            self::deferStorageCleanup((string) $cat->image);
        });
    }
}
