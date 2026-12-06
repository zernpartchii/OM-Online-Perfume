<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Item extends Model
{
    protected $fillable = [
        'item',
        'brand',
        'gender',
        'concentration',
        'size_ml',
        'fragrance_family',
        'description',
        'image',
        'gallery',
        'qty',
        'price',
        'original_price',
        'top_notes',
        'heart_notes',
        'base_notes',
        'scent_character',
        'longevity',
        'sillage',
        'occasion',
        'season',
        'origin',
        'is_featured',
        'is_exclusive',
    ];

    protected $casts = [
        'gallery' => 'array',
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_exclusive' => 'boolean',
        'qty' => 'integer',
        'size_ml' => 'integer',
    ];

    public const LOW_STOCK = 5;

    /* ----------------------------------------------------------------- */
    /* Relationships                                                     */
    /* ----------------------------------------------------------------- */

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')->withPivot('quantity', 'price');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'item_id');
    }

    public function customerOrders()
    {
        return $this->hasMany(CustomerOrder::class, 'item_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'item_id');
    }

    /* ----------------------------------------------------------------- */
    /* Scopes                                                            */
    /* ----------------------------------------------------------------- */

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $term) . '%';

        return $query->where(function (Builder $q) use ($like) {
            foreach (['item', 'brand', 'description', 'fragrance_family', 'top_notes', 'heart_notes', 'base_notes', 'scent_character'] as $column) {
                $q->orWhere($column, 'LIKE', $like);
            }
        });
    }

    public function scopeWithRatings(Builder $query): Builder
    {
        return $query->withAvg('reviews', 'rating')->withCount('reviews');
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query->whereNotNull('original_price')->whereColumn('original_price', '>', 'price');
    }

    /* ----------------------------------------------------------------- */
    /* Presentation helpers                                              */
    /* ----------------------------------------------------------------- */

    public function getNameAttribute(): string
    {
        return (string) $this->item;
    }

    public function getImageUrlAttribute(): string
    {
        return self::assetUrl($this->image);
    }

    /** All product images: main image first, then the gallery. */
    public function getImagesAttribute(): array
    {
        $images = array_filter(array_merge([$this->image], (array) ($this->gallery ?? [])));

        return array_values(array_map([self::class, 'assetUrl'], array_unique($images)));
    }

    public static function assetUrl(?string $path): string
    {
        if (!$path) {
            return asset('assets/image/small-product/mini1.png');
        }

        return Str::startsWith($path, ['http://', 'https://']) ? $path : asset($path);
    }

    public function getIsOnSaleAttribute(): bool
    {
        return $this->original_price !== null && (float) $this->original_price > (float) $this->price;
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (!$this->is_on_sale) {
            return null;
        }

        return (int) round((1 - ((float) $this->price / (float) $this->original_price)) * 100);
    }

    public function getInStockAttribute(): bool
    {
        return $this->qty > 0;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->qty <= 0) {
            return 'out';
        }

        return $this->qty <= self::LOW_STOCK ? 'low' : 'in';
    }

    public function getStockLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'out' => 'Out of stock',
            'low' => 'Only ' . $this->qty . ' left',
            default => 'In stock',
        };
    }

    public function getConcentrationLabelAttribute(): ?string
    {
        if (!$this->concentration) {
            return null;
        }

        return config('shop.concentrations.' . $this->concentration, $this->concentration);
    }

    public function getGenderLabelAttribute(): ?string
    {
        if (!$this->gender) {
            return null;
        }

        return config('shop.genders.' . $this->gender, Str::title($this->gender));
    }

    public function getSizeLabelAttribute(): ?string
    {
        return $this->size_ml ? $this->size_ml . ' ml' : null;
    }

    /** Short line under the product name, e.g. "Eau de Parfum · 50 ml". */
    public function getSpecLineAttribute(): string
    {
        return implode(' · ', array_filter([$this->concentration_label, $this->size_label]));
    }

    public function notesList(string $tier): array
    {
        $value = $this->{$tier . '_notes'} ?? null;
        if (!$value) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/[,;\n]+/', $value))));
    }

    public function hasFragranceProfile(): bool
    {
        foreach (['top_notes', 'heart_notes', 'base_notes', 'fragrance_family', 'scent_character', 'longevity', 'sillage', 'occasion', 'season'] as $field) {
            if (!empty($this->{$field})) {
                return true;
            }
        }

        return false;
    }

    public function getAverageRatingAttribute(): ?float
    {
        $avg = $this->reviews_avg_rating ?? null;
        if ($avg === null && $this->relationLoaded('reviews')) {
            $avg = $this->reviews->avg('rating');
        }

        return $avg !== null ? round((float) $avg, 1) : null;
    }

    public function getReviewTotalAttribute(): int
    {
        if (isset($this->reviews_count)) {
            return (int) $this->reviews_count;
        }

        return $this->relationLoaded('reviews') ? $this->reviews->count() : 0;
    }
}
