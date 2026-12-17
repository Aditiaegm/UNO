<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemPhoto;
use App\Models\Review;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

/**
 * Shared JSON serializer helpers for U.N.O v1 mobile REST API endpoints.
 */
class MobileApiFormatter
{
    /**
     * Resolve a relative public URL path for an uploaded item photo or curated fallback asset.
     */
    public static function resolveItemPrimaryRelativePath(Item $item): string
    {
        $photo = $item->relationLoaded('primaryPhoto')
            ? $item->primaryPhoto
            : $item->primaryPhoto()->first();

        if ($photo && $photo->photo_path && ! str_ends_with(strtolower($photo->photo_path), '.svg')) {
            $version = $item->updated_at ? '?v=' . $item->updated_at->timestamp : '';

            return 'storage/' . ltrim($photo->photo_path, '/') . $version;
        }

        return ltrim($item->placeholderImageUrl(), '/');
    }

    /**
     * Resolve relative paths for all item gallery photos, falling back to curated asset when empty.
     *
     * @return array<int, string>
     */
    public static function resolveItemGalleryRelativePaths(Item $item): array
    {
        $photos = $item->relationLoaded('photos') ? $item->photos : $item->photos()->get();
        $version = $item->updated_at ? '?v=' . $item->updated_at->timestamp : '';

        $real = $photos
            ->filter(fn (ItemPhoto $photo) => $photo->photo_path && ! str_ends_with(strtolower($photo->photo_path), '.svg'))
            ->map(fn (ItemPhoto $photo) => 'storage/' . ltrim($photo->photo_path, '/') . $version)
            ->values()
            ->all();

        return ! empty($real) ? $real : [ltrim($item->placeholderImageUrl(), '/')];
    }

    /**
     * Build an absolute URL using the incoming request scheme and host so LAN/emulator mobile clients resolve assets reliably.
     */
    public static function toAbsoluteUrl(Request $request, string $relativePath): string
    {
        $clean = ltrim($relativePath, '/');
        $base = rtrim($request->getSchemeAndHttpHost(), '/');

        return $base !== '' ? "{$base}/{$clean}" : asset($clean);
    }

    /**
     * Format user profile, role array, and latest KTP verification state for mobile auth responses.
     *
     * @return array<string, mixed>
     */
    public static function formatUser(User $user, ?string $activeMode = null): array
    {
        $user->loadMissing(['profile', 'roles', 'latestVerification']);

        $assignedRoles = $user->roles
            ->pluck('role')
            ->filter(fn (string $role) => in_array($role, ['renter', 'owner'], true))
            ->values()
            ->all();

        if ($user->role === 'owner') {
            $assignedRoles = array_values(array_unique(array_merge(['renter', 'owner'], $assignedRoles)));
        } elseif ($user->role === 'renter') {
            $assignedRoles = array_values(array_unique(array_merge(['renter'], $assignedRoles)));
        }

        $latestKtp = $user->latestVerification;
        $ktpStatus = $user->is_verified
            ? 'approved'
            : ($latestKtp?->status ?? 'unverified');

        $resolvedMode = $activeMode;
        if (! $resolvedMode) {
            $resolvedMode = $user->role === 'owner' ? 'owner' : 'renter';
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'active_mode' => $resolvedMode,
            'roles' => $assignedRoles,
            'status' => $user->status,
            'is_verified' => (bool) $user->is_verified,
            'ktp_status' => $ktpStatus,
            'email_verified_at' => $user->email_verified_at?->toIso8601String(),
            'profile' => $user->profile ? [
                'id' => $user->profile->id,
                'user_id' => $user->profile->user_id,
                'phone' => $user->profile->phone,
                'city' => $user->profile->city,
                'address' => $user->profile->address,
                'bio' => $user->profile->bio,
                'avatar_path' => $user->profile->avatar_path,
            ] : null,
        ];
    }

    /**
     * Format an active category record for marketplace filters and home carousels.
     *
     * @return array<string, mixed>
     */
    public static function formatCategory(Category $category, Request $request): array
    {
        $firstAsset = $category->editorialImageUrls()[0] ?? asset('images/products/camera.jpg');
        $parsedPath = parse_url($firstAsset, PHP_URL_PATH) ?: '/images/products/camera.jpg';

        return [
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'icon' => $category->icon,
            'description' => $category->description,
            'available_items_count' => (int) ($category->items_count ?? 0),
            'image_path' => ltrim($parsedPath, '/'),
            'image_url' => self::toAbsoluteUrl($request, $parsedPath),
        ];
    }

    /**
     * Format a marketplace item card payload shared across Home, Explore, and Related Items.
     *
     * @param  array<int, int>  $favoriteIds
     * @return array<string, mixed>
     */
    public static function formatItemCard(Item $item, Request $request, array $favoriteIds = []): array
    {
        $relativeImage = self::resolveItemPrimaryRelativePath($item);
        $avgRating = $item->reviews_avg_rating ?? $item->reviews()->avg('rating');
        $reviewsCount = $item->reviews_count ?? $item->reviews()->count();

        return [
            'id' => $item->id,
            'title' => $item->title,
            'slug' => $item->slug,
            'price_per_day' => (float) $item->price_per_day,
            'deposit_amount' => (float) ($item->deposit_amount ?? 0),
            'condition' => $item->condition,
            'location_city' => $item->location_city,
            'pickup_location' => $item->pickup_location,
            'location_description' => $item->location_description,
            'latitude' => $item->latitude !== null ? (float) $item->latitude : null,
            'longitude' => $item->longitude !== null ? (float) $item->longitude : null,
            'status' => $item->status,
            'min_rental_days' => (int) $item->min_rental_days,
            'max_rental_days' => (int) $item->max_rental_days,
            'views_count' => (int) ($item->views_count ?? 0),
            'average_rating' => $avgRating !== null ? round((float) $avgRating, 1) : null,
            'reviews_count' => (int) $reviewsCount,
            'is_favorited' => in_array($item->id, $favoriteIds, true),
            'image_path' => $relativeImage,
            'image_url' => self::toAbsoluteUrl($request, $relativeImage),
            'category' => $item->category ? [
                'id' => $item->category->id,
                'name' => $item->category->name,
                'slug' => $item->category->slug,
            ] : null,
            'owner' => $item->owner ? [
                'id' => $item->owner->id,
                'name' => $item->owner->name,
                'is_verified' => (bool) $item->owner->is_verified,
            ] : null,
        ];
    }

    /**
     * Collect unavailable Y-m-d date strings over the next 60 days from manual blocks and approved/active bookings.
     *
     * @return array<int, string>
     */
    public static function collectUnavailableDates(Item $item): array
    {
        $today = now()->startOfDay();
        $horizon = $today->copy()->addDays(60);
        $dates = [];

        foreach ($item->availabilities as $block) {
            if (! $block->is_available && $block->date) {
                $d = $block->date->copy()->startOfDay();
                if ($d->betweenIncluded($today, $horizon)) {
                    $dates[$d->toDateString()] = true;
                }
            }
        }

        foreach ($item->bookings as $booking) {
            if (! in_array($booking->status, ['approved', 'active'], true)) {
                continue;
            }
            if (! $booking->start_date || ! $booking->end_date) {
                continue;
            }
            $rangeStart = $booking->start_date->copy()->max($today);
            $rangeEnd = $booking->end_date->copy()->min($horizon);
            if ($rangeStart->lte($rangeEnd)) {
                foreach (CarbonPeriod::create($rangeStart, $rangeEnd) as $date) {
                    $dates[$date->toDateString()] = true;
                }
            }
        }

        $result = array_keys($dates);
        sort($result);

        return $result;
    }

    /**
     * Format complete item details including gallery, owner rating summary, unavailable dates, and reviews.
     *
     * @param  array<int, int>  $favoriteIds
     * @return array<string, mixed>
     */
    public static function formatItemDetail(
        Item $item,
        Request $request,
        array $favoriteIds = [],
        ?float $ownerAvgRating = null,
        int $ownerReviewsCount = 0
    ): array {
        $galleryPaths = self::resolveItemGalleryRelativePaths($item);
        $galleryUrls = array_map(
            fn (string $path) => self::toAbsoluteUrl($request, $path),
            $galleryPaths
        );

        $base = self::formatItemCard($item, $request, $favoriteIds);

        return array_merge($base, [
            'description' => $item->description,
            'pickup_location' => $item->pickup_location ?: ($item->location_city . ' Public Pickup Area'),
            'location_description' => $item->location_description,
            'latitude' => $item->latitude !== null ? (float) $item->latitude : null,
            'longitude' => $item->longitude !== null ? (float) $item->longitude : null,
            'rules' => $item->rules,
            'gallery_paths' => $galleryPaths,
            'gallery_urls' => $galleryUrls,
            'unavailable_dates' => self::collectUnavailableDates($item),
            'owner' => $item->owner ? [
                'id' => $item->owner->id,
                'name' => $item->owner->name,
                'is_verified' => (bool) $item->owner->is_verified,
                'city' => $item->owner->profile?->city,
                'member_since' => $item->owner->created_at?->format('M Y'),
                'average_rating' => $ownerAvgRating !== null ? round($ownerAvgRating, 1) : null,
                'reviews_count' => $ownerReviewsCount,
            ] : null,
            'reviews' => $item->reviews
                ->sortByDesc('created_at')
                ->take(10)
                ->values()
                ->map(fn (Review $review) => [
                    'id' => $review->id,
                    'rating' => (int) $review->rating,
                    'comment' => $review->comment,
                    'created_at' => $review->created_at?->toIso8601String(),
                    'reviewer' => $review->reviewer ? [
                        'id' => $review->reviewer->id,
                        'name' => $review->reviewer->name,
                    ] : null,
                ])
                ->all(),
        ]);
    }

    /**
     * Resolve distinctive visual marker styling metadata per item category.
     *
     * @return array{color: string, label_color: string, glyph: string}
     */
    public static function resolveCategoryMarkerStyle(?Category $category): array
    {
        $key = strtolower(($category?->slug ?? '') . ' ' . ($category?->name ?? ''));

        if (str_contains($key, 'camera') || str_contains($key, 'photo')) {
            return ['color' => '#451C27', 'label_color' => '#FFFFFF', 'glyph' => 'camera'];
        }
        if (str_contains($key, 'electronic') || str_contains($key, 'gaming') || str_contains($key, 'audio')) {
            return ['color' => '#762F3E', 'label_color' => '#FFFFFF', 'glyph' => 'cpu'];
        }
        if (str_contains($key, 'sport') || str_contains($key, 'bike') || str_contains($key, 'outdoor') || str_contains($key, 'camp')) {
            return ['color' => '#39866B', 'label_color' => '#FFFFFF', 'glyph' => 'tent'];
        }
        if (str_contains($key, 'tool') || str_contains($key, 'equipment')) {
            return ['color' => '#D49A55', 'label_color' => '#292326', 'glyph' => 'wrench'];
        }

        return ['color' => '#292326', 'label_color' => '#F2EADF', 'glyph' => 'package'];
    }

    /**
     * Format a map-ready item payload with public pickup fields and optional Haversine distance.
     *
     * @param  array<int, int>  $favoriteIds
     * @return array<string, mixed>
     */
    public static function formatMapItem(
        Item $item,
        Request $request,
        ?float $distanceKm = null,
        array $favoriteIds = []
    ): array {
        $base = self::formatItemCard($item, $request, $favoriteIds);

        return array_merge($base, [
            'marker_style' => self::resolveCategoryMarkerStyle($item->category),
            'distance_km' => $distanceKm !== null ? round($distanceKm, 1) : null,
            'distance_label' => $distanceKm !== null ? round($distanceKm, 1) . ' km' : null,
            'detail_url' => route('items.show', $item->slug),
        ]);
    }
}
