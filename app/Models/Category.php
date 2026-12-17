<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Curated illustrative product photos for editorial category showcases.
     *
     * @return array<int, string>
     */
    public function editorialImageUrls(): array
    {
        $key = strtolower(($this->slug ?? '') . ' ' . ($this->name ?? ''));

        if (str_contains($key, 'electronic')) {
            return [
                asset('images/products/camera.jpg'),
                asset('images/products/laptop.jpg'),
            ];
        }

        if (str_contains($key, 'sport')) {
            return [asset('images/products/mountain-bike.jpg')];
        }

        if (str_contains($key, 'event') || str_contains($key, 'party')) {
            return [
                asset('images/products/projector.jpg'),
                asset('images/products/portable-speaker.jpg'),
            ];
        }

        if (str_contains($key, 'household') || str_contains($key, 'appliance')) {
            return [asset('images/products/portable-speaker.jpg')];
        }

        if (str_contains($key, 'tool') || str_contains($key, 'equipment')) {
            return [asset('images/products/cordless-drill.jpg')];
        }

        if (str_contains($key, 'furniture') || str_contains($key, 'table')) {
            return [asset('images/products/camping-table-set.jpg')];
        }

        if (str_contains($key, 'lifestyle') || str_contains($key, 'outdoor') || str_contains($key, 'camp') || str_contains($key, 'home')) {
            return [asset('images/products/camping-tent.jpg')];
        }

        if (str_contains($key, 'photo') || str_contains($key, 'camera')) {
            return [asset('images/products/action-camera.jpg')];
        }

        if (str_contains($key, 'gam')) {
            return [asset('images/products/game-console.jpg')];
        }

        if (str_contains($key, 'audio') || str_contains($key, 'music')) {
            return [asset('images/products/headphones.jpg')];
        }

        if (str_contains($key, 'travel')) {
            return [asset('images/products/suitcase.jpg')];
        }

        return [asset('images/products/portable-speaker.jpg')];
    }
}
