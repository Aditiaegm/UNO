<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Item;
use App\Support\MobileApiFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapsApiController extends Controller
{
    /**
     * Expose configurable default marketplace coordinates, initial radius, and public hub presets.
     */
    public function config(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'default_location' => config('marketplace.default_location'),
                'radius_options' => config('marketplace.radius_options'),
                'area_hubs' => config('marketplace.area_hubs'),
            ],
        ]);
    }

    /**
     * Search and filter map-ready rental listings within optional radius or map viewport bounds.
     */
    public function items(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', 'numeric', 'min:0.5', 'max:500'],
            'category' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'keyword' => ['nullable', 'string', 'max:120'],
            'q' => ['nullable', 'string', 'max:120'],
            'availability' => ['nullable', 'in:available,all'],
            'north' => ['nullable', 'numeric', 'between:-90,90'],
            'south' => ['nullable', 'numeric', 'between:-90,90'],
            'east' => ['nullable', 'numeric', 'between:-180,180'],
            'west' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $centerLat = isset($validated['latitude']) ? (float) $validated['latitude'] : null;
        $centerLng = isset($validated['longitude']) ? (float) $validated['longitude'] : null;
        $hasCenter = $centerLat !== null && $centerLng !== null;
        $radiusKm = isset($validated['radius']) ? (float) $validated['radius'] : null;

        $authUser = $request->user('sanctum') ?? $request->user('web');
        $favoriteIds = $authUser ? $authUser->favorites()->pluck('item_id')->all() : [];

        $query = $this->buildBaseMapQuery($validated);

        if (
            isset($validated['north'], $validated['south'], $validated['east'], $validated['west'])
            && (float) $validated['south'] <= (float) $validated['north']
            && (float) $validated['west'] <= (float) $validated['east']
        ) {
            $query->whereBetween('latitude', [(float) $validated['south'], (float) $validated['north']])
                ->whereBetween('longitude', [(float) $validated['west'], (float) $validated['east']]);
        }

        if ($hasCenter && $radiusKm !== null) {
            $this->applyBoundingBoxPreFilter($query, $centerLat, $centerLng, $radiusKm);
        }

        $candidates = $query->orderByDesc('views_count')->limit(150)->get();

        $results = $candidates
            ->map(function (Item $item) use ($hasCenter, $centerLat, $centerLng) {
                $distance = $hasCenter
                    ? Item::haversineDistanceKm($centerLat, $centerLng, (float) $item->latitude, (float) $item->longitude)
                    : null;

                return ['item' => $item, 'distance' => $distance];
            })
            ->filter(function (array $entry) use ($hasCenter, $radiusKm) {
                if ($hasCenter && $radiusKm !== null && $entry['distance'] !== null) {
                    return $entry['distance'] <= $radiusKm;
                }

                return true;
            });

        if ($hasCenter) {
            $results = $results->sortBy('distance');
        }

        $formatted = $results
            ->values()
            ->map(fn (array $entry) => MobileApiFormatter::formatMapItem(
                $entry['item'],
                $request,
                $entry['distance'],
                $favoriteIds
            ))
            ->all();

        return response()->json([
            'success' => true,
            'data' => $formatted,
            'meta' => [
                'total' => count($formatted),
                'radius_km' => $radiusKm,
                'center' => $hasCenter ? ['latitude' => $centerLat, 'longitude' => $centerLng] : null,
                'default_location' => config('marketplace.default_location'),
            ],
        ]);
    }

    /**
     * Find nearby rental items ordered by Haversine distance from the user's coordinates.
     */
    public function nearby(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', 'numeric', 'min:0.5', 'max:500'],
            'category' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'keyword' => ['nullable', 'string', 'max:120'],
            'q' => ['nullable', 'string', 'max:120'],
            'availability' => ['nullable', 'in:available,all'],
        ]);

        $centerLat = (float) $validated['latitude'];
        $centerLng = (float) $validated['longitude'];
        $radiusKm = isset($validated['radius']) ? (float) $validated['radius'] : 10.0;

        $authUser = $request->user('sanctum') ?? $request->user('web');
        $favoriteIds = $authUser ? $authUser->favorites()->pluck('item_id')->all() : [];

        $query = $this->buildBaseMapQuery($validated);
        $this->applyBoundingBoxPreFilter($query, $centerLat, $centerLng, $radiusKm);

        $formatted = $query
            ->get()
            ->map(function (Item $item) use ($centerLat, $centerLng) {
                $distance = Item::haversineDistanceKm(
                    $centerLat,
                    $centerLng,
                    (float) $item->latitude,
                    (float) $item->longitude
                );

                return ['item' => $item, 'distance' => $distance];
            })
            ->filter(fn (array $entry) => $entry['distance'] <= $radiusKm)
            ->sortBy('distance')
            ->values()
            ->map(fn (array $entry) => MobileApiFormatter::formatMapItem(
                $entry['item'],
                $request,
                $entry['distance'],
                $favoriteIds
            ))
            ->all();

        return response()->json([
            'success' => true,
            'data' => $formatted,
            'meta' => [
                'total' => count($formatted),
                'radius_km' => $radiusKm,
                'center' => [
                    'latitude' => $centerLat,
                    'longitude' => $centerLng,
                ],
            ],
        ]);
    }

    /**
     * Fetch public map location and listing preview details for a single item.
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $item = Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withValidMapLocation()
            ->where('status', '!=', 'suspended')
            ->where(function ($q) use ($id) {
                $q->where('slug', $id);
                if (is_numeric($id)) {
                    $q->orWhere('id', (int) $id);
                }
            })
            ->first();

        if (! $item) {
            return response()->json([
                'success' => false,
                'message' => 'Map item not found or has no public pickup location.',
            ], 404);
        }

        $distanceKm = null;
        if (isset($validated['latitude'], $validated['longitude'])) {
            $distanceKm = Item::haversineDistanceKm(
                (float) $validated['latitude'],
                (float) $validated['longitude'],
                (float) $item->latitude,
                (float) $item->longitude
            );
        }

        $authUser = $request->user('sanctum') ?? $request->user('web');
        $favoriteIds = $authUser ? $authUser->favorites()->pluck('item_id')->all() : [];

        return response()->json([
            'success' => true,
            'data' => array_merge(
                MobileApiFormatter::formatMapItem($item, $request, $distanceKm, $favoriteIds),
                [
                    'description' => $item->description,
                    'rules' => $item->rules,
                ]
            ),
        ]);
    }

    /**
     * Update an Owner's public pickup coordinates and meeting point description for a listing.
     */
    public function updateLocation(Request $request, Item $item): JsonResponse
    {
        $user = $request->user();
        if (! $user || $item->owner_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Only the listing Owner can update its pickup location.',
            ], 403);
        }

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'pickup_location' => ['required', 'string', 'max:255'],
            'location_description' => ['nullable', 'string', 'max:255'],
            'location_city' => ['nullable', 'string', 'max:100'],
        ]);

        $item->update([
            'latitude' => round((float) $validated['latitude'], 7),
            'longitude' => round((float) $validated['longitude'], 7),
            'pickup_location' => trim($validated['pickup_location']),
            'location_description' => isset($validated['location_description'])
                ? trim($validated['location_description'])
                : null,
            'location_city' => isset($validated['location_city']) && trim($validated['location_city']) !== ''
                ? trim($validated['location_city'])
                : $item->location_city,
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'item.location_updated',
            'subject_type' => Item::class,
            'subject_id' => $item->id,
            'description' => 'Updated public pickup coordinates for ' . $item->title,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $item->load(['category', 'primaryPhoto', 'owner'])->loadAvg('reviews', 'rating')->loadCount('reviews');

        return response()->json([
            'success' => true,
            'message' => 'Public pickup location saved.',
            'data' => MobileApiFormatter::formatMapItem($item, $request),
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function buildBaseMapQuery(array $filters)
    {
        $query = Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withValidMapLocation();

        if (($filters['availability'] ?? 'available') !== 'all') {
            $query->where('status', 'available');
        } else {
            $query->where('status', '!=', 'suspended');
        }

        $keyword = trim((string) ($filters['keyword'] ?? $filters['q'] ?? ''));
        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('location_city', 'like', "%{$keyword}%")
                    ->orWhere('pickup_location', 'like', "%{$keyword}%")
                    ->orWhere('location_description', 'like', "%{$keyword}%")
                    ->orWhereHas('category', fn ($cat) => $cat->where('name', 'like', "%{$keyword}%"));
            });
        }

        if (! empty($filters['category'])) {
            $catFilter = trim((string) $filters['category']);
            $query->whereHas('category', function ($q) use ($catFilter) {
                $q->where('slug', $catFilter);
                if (is_numeric($catFilter)) {
                    $q->orWhere('id', (int) $catFilter);
                }
            });
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $query->where('price_per_day', '>=', (float) $filters['min_price']);
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $query->where('price_per_day', '<=', (float) $filters['max_price']);
        }

        return $query;
    }

    /**
     * Fast SQL bounding-box filter before exact Haversine evaluation so queries stay portable across MySQL and SQLite.
     */
    private function applyBoundingBoxPreFilter($query, float $lat, float $lng, float $radiusKm): void
    {
        $latDelta = $radiusKm / 111.0;
        $cosLat = max(0.01, abs(cos(deg2rad($lat))));
        $lngDelta = $radiusKm / (111.0 * $cosLat);

        $query->whereBetween('latitude', [max(-90.0, $lat - $latDelta), min(90.0, $lat + $latDelta)])
            ->whereBetween('longitude', [max(-180.0, $lng - $lngDelta), min(180.0, $lng + $lngDelta)]);
    }
}
