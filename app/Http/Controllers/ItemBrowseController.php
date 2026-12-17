<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemBrowseController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::where('is_active', true)
            ->withCount(['items' => fn ($q) => $q->where('status', 'available')])
            ->get();

        $query = Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($request->input('availability', 'available') !== 'all') {
            $query->where('status', 'available');
        } else {
            $query->where('status', '!=', 'suspended');
        }

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location_city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
        }

        if ($request->filled('city')) {
            $city = $request->string('city')->trim();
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

        $sort = $request->input('sort', 'latest');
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

        $items = $query->paginate(12)->withQueryString();
        $favoriteIds = auth()->check()
            ? auth()->user()->favorites()->pluck('item_id')->toArray()
            : [];

        return view('public.explore', compact('items', 'categories', 'favoriteIds'));
    }

    public function show(string $slug): View
    {
        $item = Item::with([
            'category',
            'photos',
            'owner.profile',
            'reviews.reviewer',
            'availabilities' => fn ($q) => $q->where('date', '>=', now()->toDateString()),
            'bookings' => fn ($q) => $q->whereIn('status', ['approved', 'active'])
                ->where('end_date', '>=', now()->toDateString()),
        ])->where(function ($q) use ($slug) {
            $q->where('slug', $slug);
            if (is_numeric($slug)) {
                $q->orWhere('id', (int) $slug);
            }
        })->firstOrFail();

        $item->increment('views_count');

        $unavailableDates = \App\Support\MobileApiFormatter::collectUnavailableDates($item);
        $averageRating = $item->reviews()->avg('rating');
        $relatedItems = Item::with(['category', 'primaryPhoto', 'owner'])
            ->where('status', 'available')
            ->where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->take(4)
            ->get();

        $favoriteIds = auth()->check()
            ? auth()->user()->favorites()->pluck('item_id')->toArray()
            : [];
        $isFavorited = in_array($item->id, $favoriteIds, true);

        return view('public.item-detail', compact('item', 'averageRating', 'relatedItems', 'isFavorited', 'favoriteIds', 'unavailableDates'));
    }
}
