<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'owner_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price_per_day',
        'deposit_amount',
        'condition',
        'location_city',
        'location_address',
        'latitude',
        'longitude',
        'pickup_location',
        'location_description',
        'status',
        'min_rental_days',
        'max_rental_days',
        'rules',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'price_per_day' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /**
     * Prioritize listings located in the configured default area (Karawang) first
     * while keeping listings from other cities searchable and expandable.
     */
    public function scopePrioritizeDefaultArea(Builder $query): Builder
    {
        $keywords = array_values(array_filter(array_map(
            fn ($k) => strtolower(trim((string) $k)),
            config('marketplace.priority_keywords', ['karawang'])
        )));

        if (empty($keywords)) {
            return $query;
        }

        $clauses = [];
        $bindings = [];
        foreach ($keywords as $kw) {
            $clauses[] = "LOWER(COALESCE(location_city, '')) LIKE ?";
            $bindings[] = '%' . $kw . '%';
        }

        return $query->orderByRaw('CASE WHEN (' . implode(' OR ', $clauses) . ') THEN 0 ELSE 1 END ASC', $bindings);
    }

    /**
     * Restrict queries to listings carrying valid public map coordinates and pickup info.
     */
    public function scopeWithValidMapLocation(Builder $query): Builder
    {
        return $query
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [-90, 90])
            ->whereBetween('longitude', [-180, 180])
            ->whereNotNull('pickup_location')
            ->where('pickup_location', '!=', '');
    }

    /**
     * Calculate great-circle distance in kilometers using the numerically stable Haversine formula.
     */
    public static function haversineDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * (sin($dLng / 2) ** 2);

        $c = 2 * asin(min(1.0, sqrt($a)));

        return $earthRadiusKm * $c;
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ItemPhoto::class)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order');
    }

    public function primaryPhoto(): HasOne
    {
        return $this->hasOne(ItemPhoto::class)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order');
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(ItemAvailability::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function damageReports(): HasMany
    {
        return $this->hasMany(DamageReport::class);
    }

    /**
     * Resolve the best matching curated asset path under public/images/products/
     * as an illustrative fallback when an item has no uploaded photo.
     */
    public function placeholderImageUrl(): string
    {
        $categorySlug = $this->relationLoaded('category')
            ? ($this->category?->slug ?? '')
            : '';
        $categoryName = $this->relationLoaded('category')
            ? ($this->category?->name ?? '')
            : '';

        $haystack = strtolower(trim(
            ($this->slug ?? '') . ' ' . ($this->title ?? '') . ' ' . $categorySlug . ' ' . $categoryName
        ));

        $keywordMap = [
            'gopro' => 'images/products/action-camera.jpg',
            'action' => 'images/products/action-camera.jpg',
            'drone' => 'images/products/action-camera.jpg',
            'dji' => 'images/products/action-camera.jpg',
            'camera' => 'images/products/camera.jpg',
            'sony' => 'images/products/camera.jpg',
            'canon' => 'images/products/camera.jpg',
            'nikon' => 'images/products/camera.jpg',
            'fujifilm' => 'images/products/camera.jpg',
            'tripod' => 'images/products/camera.jpg',
            'mountain' => 'images/products/mountain-bike.jpg',
            'bike' => 'images/products/mountain-bike.jpg',
            'bicycle' => 'images/products/mountain-bike.jpg',
            'polygon' => 'images/products/mountain-bike.jpg',
            'laptop' => 'images/products/laptop.jpg',
            'macbook' => 'images/products/laptop.jpg',
            'notebook' => 'images/products/laptop.jpg',
            'drill' => 'images/products/cordless-drill.jpg',
            'bosch' => 'images/products/cordless-drill.jpg',
            'washer' => 'images/products/cordless-drill.jpg',
            'vacuum' => 'images/products/suitcase.jpg',
            'steam' => 'images/products/suitcase.jpg',
            'cooler' => 'images/products/portable-speaker.jpg',
            'appliance' => 'images/products/portable-speaker.jpg',
            'household' => 'images/products/camping-table-set.jpg',
            'party' => 'images/products/portable-speaker.jpg',
            'event' => 'images/products/projector.jpg',
            'power station' => 'images/products/cordless-drill.jpg',
            'tool' => 'images/products/cordless-drill.jpg',
            'table' => 'images/products/camping-table-set.jpg',
            'chair' => 'images/products/camping-table-set.jpg',
            'tent' => 'images/products/camping-tent.jpg',
            'camping' => 'images/products/camping-tent.jpg',
            'hiking' => 'images/products/camping-tent.jpg',
            'eiger' => 'images/products/camping-tent.jpg',
            'projector' => 'images/products/projector.jpg',
            'epson' => 'images/products/projector.jpg',
            'playstation' => 'images/products/game-console.jpg',
            'ps5' => 'images/products/game-console.jpg',
            'nintendo' => 'images/products/game-console.jpg',
            'switch' => 'images/products/game-console.jpg',
            'console' => 'images/products/game-console.jpg',
            'gaming' => 'images/products/game-console.jpg',
            'headphone' => 'images/products/headphones.jpg',
            'headset' => 'images/products/headphones.jpg',
            'guitar' => 'images/products/headphones.jpg',
            'keyboard' => 'images/products/headphones.jpg',
            'audio' => 'images/products/headphones.jpg',
            'suitcase' => 'images/products/suitcase.jpg',
            'luggage' => 'images/products/suitcase.jpg',
            'travel' => 'images/products/suitcase.jpg',
            'speaker' => 'images/products/portable-speaker.jpg',
            'jbl' => 'images/products/portable-speaker.jpg',
            'marshall' => 'images/products/portable-speaker.jpg',
            'photography' => 'images/products/camera.jpg',
            'electronics' => 'images/products/laptop.jpg',
            'sport' => 'images/products/mountain-bike.jpg',
            'outdoor' => 'images/products/camping-tent.jpg',
            'lifestyle' => 'images/products/camping-tent.jpg',
        ];

        foreach ($keywordMap as $keyword => $path) {
            if (str_contains($haystack, $keyword)) {
                return $path;
            }
        }

        return 'images/products/camera.jpg';
    }

    /**
     * Return the primary display photo URL, preferring real Owner-uploaded images
     * and falling back to curated product assets when none is uploaded.
     */
    public function displayImageUrl(): string
    {
        $photo = $this->primaryPhoto;

        if ($photo && $photo->photo_path && ! str_ends_with(strtolower($photo->photo_path), '.svg')) {
            $version = $this->updated_at ? '?v=' . $this->updated_at->timestamp : '';
            return asset('storage/' . $photo->photo_path) . $version;
        }

        return asset($this->placeholderImageUrl());
    }

    /**
     * Return all real gallery image URLs for the item, falling back to its
     * illustrative placeholder image when no real photo has been uploaded.
     *
     * @return array<int, string>
     */
    public function galleryImageUrls(): array
    {
        $version = $this->updated_at ? '?v=' . $this->updated_at->timestamp : '';
        $realPhotos = $this->photos
            ->filter(fn (ItemPhoto $photo) => $photo->photo_path && ! str_ends_with(strtolower($photo->photo_path), '.svg'))
            ->map(fn (ItemPhoto $photo) => asset('storage/' . $photo->photo_path) . $version)
            ->values()
            ->all();

        return ! empty($realPhotos)
            ? $realPhotos
            : [asset($this->placeholderImageUrl())];
    }
}
