<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'season_id',
        'title',
        'slug',
        'description',
        'price',
        'old_price',
        'is_bestseller',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'is_bestseller' => 'boolean',
        ];
    }

    // --- Связи ---
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // --- Локальные скоупы (удобно для главной страницы) ---
    public function scopeBestsellers(Builder $query): void
    {
        $query->where('is_bestseller', true);
    }

    // --- Аксессоры ---
    protected function mainImageUrl(): Attribute
    {
        return Attribute::get(function () {
            $path = $this->images->first()?->path;

            if (! $path) {
                return asset('images/look-1.jpg');
            }

            if (str_starts_with($path, 'http')) {
                return $path;
            }

            // Убираем начальный слэш, если он есть, и оборачиваем в asset()
            return asset(ltrim($path, '/'));
        });
    }
}
