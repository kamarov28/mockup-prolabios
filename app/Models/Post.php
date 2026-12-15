<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Services\System\StorageCleaner;
use App\Traits\HasTranslations;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasTranslations;

    public array $translatable = ['title', 'content'];

    protected $fillable = [
        'slug',
        'title',
        'date',
        'category',
        'status',
        'is_featured',
        'image',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'status' => PostStatus::class,
            'is_featured' => 'boolean',
            'date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function getDateAttribute($value): ?Carbon
    {
        if (empty($value)) {
            return null;
        }

        if ($value instanceof CarbonInterface) {
            return Carbon::instance($value);
        }

        $indoMonths = [
            'Januari' => 'January', 'Jan' => 'Jan',
            'Februari' => 'February', 'Feb' => 'Feb',
            'Maret' => 'March', 'Mar' => 'Mar',
            'April' => 'April', 'Apr' => 'Apr',
            'Mei' => 'May',
            'Juni' => 'June', 'Jun' => 'Jun',
            'Juli' => 'July', 'Jul' => 'Jul',
            'Agustus' => 'August', 'Agu' => 'Aug', 'Agt' => 'Aug',
            'September' => 'September', 'Sep' => 'Sep',
            'Oktober' => 'October', 'Okt' => 'Oct',
            'November' => 'November', 'Nov' => 'Nov',
            'Desember' => 'December', 'Des' => 'Dec',
        ];

        try {
            $normalized = str_ireplace(array_keys($indoMonths), array_values($indoMonths), (string) $value);

            return Carbon::parse($normalized);
        } catch (\Throwable $e) {
            return null;
        }
    }

    // ----------------------------------------------------
    // Query Scopes
    // ----------------------------------------------------
    public function scopeOnline(Builder $query): Builder
    {
        $todayEnd = date('Y-m-d 23:59:59');

        return $query->where('status', PostStatus::Online)
            ->where(function (Builder $q) use ($todayEnd) {
                $q->whereNull('date')
                    ->orWhere('date', '<=', $todayEnd);
            });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        $cat = strtolower(trim($category));
        if ($cat === 'info') {
            return $query->where(function (Builder $q) {
                $q->where('category', 'Info Terkait')->orWhere('category', 'Info');
            });
        }
        if ($cat === 'publikasi-ilmiah' || $cat === 'publikasi ilmiah') {
            return $query->whereRaw('LOWER(category) = ?', ['publikasi ilmiah']);
        }

        return $query->whereRaw('LOWER(category) = ?', [str_replace('-', ' ', $cat)]);
    }

    protected static function booted(): void
    {
        static::updated(function (Post $post) {
            if ($post->wasChanged('image')) {
                StorageCleaner::deleteIfUnreferenced($post->getOriginal('image'));
            }
        });

        static::deleted(function (Post $post) {
            StorageCleaner::deleteIfUnreferenced($post->image);
        });
    }
}
