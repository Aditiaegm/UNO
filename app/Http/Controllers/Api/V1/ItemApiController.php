<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Item;
use App\Models\Review;
use App\Support\MobileApiFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemApiController extends Controller
{
    public function categories(Request $request): JsonResponse
    {
        $categories = Category::where('is_active', true)
            ->withCount(['items' => fn ($q) => $q->where('status', 'available')])
            ->orderBy('name')
            ->get()
            ->map(fn (Category $category) => MobileApiFormatter::formatCategory($category, $request))
            ->values();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function renterHome(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->loadMissing('profile');

        $favoriteIds = $user->favorites()->pluck('item_id')->all();

        $categories = Category::where('is_active', true)
            ->withCount(['items' => fn ($q) => $q->where('status', 'available')])
            ->orderByDesc('items_count')
            ->get()
            ->map(fn (Category $cat) => MobileApiFormatter::formatCategory($cat, $request))
            ->values();

        $baseQuery = fn () => Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'available');

        $featuredItems = $baseQuery()
            ->orderByDesc('views_count')
            ->take(6)
            ->get()
            ->map(fn (Item $item) => MobileApiFormatter::formatItemCard($item, $request, $favoriteIds))
            ->values();

        $recommendedItems = $baseQuery()
            ->where('owner_id', '!=', $user->id)
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('views_count')
            ->take(6)
            ->get()
            ->map(fn (Item $item) => MobileApiFormatter::formatItemCard($item, $request, $favoriteIds))
            ->values();

        $recentItems = $baseQuery()
            ->latest()
            ->take(8)
            ->get()
            ->map(fn (Item $item) => MobileApiFormatter::formatItemCard($item, $request, $favoriteIds))
            ->values();

        $requestedCity = trim((string) $request->query('city', $user->profile?->city ?? config('marketplace.default_location.name', 'Karawang')));
        $nearbyItems = [];
        if ($requestedCity !== '') {
            $nearbyItems = $baseQuery()
                ->where(function ($q) use ($requestedCity) {
                    $q->where('location_city', 'like', '%' . $requestedCity . '%')
                        ->orWhere('pickup_location', 'like', '%' . $requestedCity . '%');
                })
                ->orderByDesc('views_count')
                ->take(6)
                ->get()
                ->map(fn (Item $item) => MobileApiFormatter::formatItemCard($item, $request, $favoriteIds))
                ->values()
                ->all();
        }

        $stats = [
            'active_bookings' => Booking::where('renter_id', $user->id)
                ->whereIn('status', ['approved', 'active'])
                ->count(),
            'pending_bookings' => Booking::where('renter_id', $user->id)
                ->where('status', 'pending')
                ->count(),
            'favorites_count' => count($favoriteIds),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'user' => MobileApiFormatter::formatUser($user),
                'unread_notifications_count' => $user->unreadNotifications()->count(),
                'stats' => $stats,
                'nearby_city' => $requestedCity !== '' ? $requestedCity : null,
                'default_location' => config('marketplace.default_location'),
                'categories' => $categories,
                'featured_items' => $featuredItems,
                'recommended_items' => $recommendedItems,
                'recent_items' => $recentItems,
                'nearby_items' => $nearbyItems,
                'favorite_ids' => $favoriteIds,
            ],
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $authUser = $request->user('sanctum');
        $favoriteIds = $authUser ? $authUser->favorites()->pluck('item_id')->all() : [];

        $query = Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($request->input('availability', 'available') !== 'all') {
            $query->where('status', 'available');
        } else {
            $query->where('status', '!=', 'suspended');
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location_city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $categoryFilter = trim((string) $request->input('category'));
            $query->whereHas('category', function ($q) use ($categoryFilter) {
                $q->where('slug', $categoryFilter);
                if (is_numeric($categoryFilter)) {
                    $q->orWhere('id', (int) $categoryFilter);
                }
            });
        }

        if ($request->filled('city')) {
            $city = trim((string) $request->input('city'));
            $query->where(function ($q) use ($city) {
                $q->where('location_city', 'like', "%{$city}%")
                    ->orWhere('pickup_location', 'like', "%{$city}%");
            });
        }

        if ($request->filled('radius')) {
            $radiusKm = max(0.5, (float) $request->input('radius'));
            $refLat = (float) $request->input('latitude', config('marketplace.default_location.latitude', -6.3061));
            $refLng = (float) $request->input('longitude', config('marketplace.default_location.longitude', 107.3022));
            $matchingIds = Item::withValidMapLocation()
                ->get(['id', 'latitude', 'longitude'])
                ->filter(fn (Item $candidate) => Item::haversineDistanceKm($refLat, $refLng, (float) $candidate->latitude, (float) $candidate->longitude) <= $radiusKm)
                ->pluck('id')
                ->all();
            $query->whereIn('id', $matchingIds ?: [0]);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->string('condition'));
        }

        if ($request->filled('min_price')) {
            $query->where('price_per_day', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price_per_day', '<=', (float) $request->input('max_price'));
        }

        $sort = (string) $request->input('sort', 'latest');
        if ($sort === 'latest' && ! $request->filled('city')) {
            $query->prioritizeDefaultArea();
        }

        match ($sort) {
            'price_low' => $query->orderBy('price_per_day', 'asc'),
            'price_high' => $query->orderBy('price_per_day', 'desc'),
            'popular' => $query->orderBy('views_count', 'desc'),
            'highest_rated' => $query->orderByDesc('reviews_avg_rating'),
            default => $query->latest(),
        };

        $perPage = max(1, min(30, (int) $request->input('per_page', 12)));
        $paginator = $query->paginate($perPage);

        $availableCities = Item::where('status', 'available')
            ->whereNotNull('location_city')
            ->distinct()
            ->orderBy('location_city')
            ->pluck('location_city')
            ->values();

        $formatted = collect($paginator->items())
            ->map(fn (Item $item) => MobileApiFormatter::formatItemCard($item, $request, $favoriteIds))
            ->values();

        return response()->json([
            'success' => true,
            'data' => $formatted,
            'available_cities' => $availableCities,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function show(Request $request, string $slugOrId): JsonResponse
    {
        $item = Item::with([
            'category',
            'photos',
            'owner.profile',
            'reviews.reviewer',
            'availabilities' => fn ($q) => $q->where('date', '>=', now()->toDateString()),
            'bookings' => fn ($q) => $q->whereIn('status', ['approved', 'active'])
                ->where('end_date', '>=', now()->toDateString()),
        ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', '!=', 'suspended')
            ->where(function ($q) use ($slugOrId) {
                $q->where('slug', $slugOrId);
                if (is_numeric($slugOrId)) {
                    $q->orWhere('id', (int) $slugOrId);
                }
            })
            ->first();

        if (! $item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found.',
            ], 404);
        }

        $item->increment('views_count');

        $authUser = $request->user('sanctum');
        $favoriteIds = $authUser ? $authUser->favorites()->pluck('item_id')->all() : [];

        $ownerAvg = Review::where('reviewee_id', $item->owner_id)->avg('rating');
        $ownerReviewCount = Review::where('reviewee_id', $item->owner_id)->count();

        $relatedItems = Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'available')
            ->where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->take(4)
            ->get()
            ->map(fn (Item $related) => MobileApiFormatter::formatItemCard($related, $request, $favoriteIds))
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'item' => MobileApiFormatter::formatItemDetail(
                    $item,
                    $request,
                    $favoriteIds,
                    $ownerAvg !== null ? (float) $ownerAvg : null,
                    $ownerReviewCount
                ),
                'related_items' => $relatedItems,
            ],
        ]);
    }
}
