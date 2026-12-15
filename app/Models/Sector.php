<?php

namespace App\Models;

use App\Services\System\StorageCleaner;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;

class Sector extends Model
{
    use HasTranslations;

    public array $translatable = ['name', 'description'];

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'description',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'description' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_sector', 'sector_id', 'product_id')
            ->withTimestamps();
    }

    public function subscribers(): BelongsToMany
    {
        return $this->belongsToMany(NewsletterSubscriber::class, 'newsletter_subscriber_sector', 'sector_id', 'newsletter_subscriber_id')
            ->withTimestamps();
    }

    protected static function booted(): void
    {
        $clear = function () {
            Cache::forget('sectors_list_v2');
            Cache::forget('sectors_list_v2_id');
            Cache::forget('sectors_list_v2_en');
        };
        static::saved($clear);
        static::updated(function (Sector $sector) {
            if ($sector->wasChanged('image')) {
                StorageCleaner::deleteIfUnreferenced($sector->getOriginal('image'));
            }
        });
        static::deleted(function (Sector $sector) use ($clear) {
            $clear();
            StorageCleaner::deleteIfUnreferenced($sector->image);
        });
    }
}
