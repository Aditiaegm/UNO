<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::where('is_active', true)
            ->withCount(['items' => fn ($q) => $q->where('status', 'available')])
            ->take(9)
            ->get();

        $featuredItems = Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'available')
            ->prioritizeDefaultArea()
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        $newArrivals = Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'available')
            ->prioritizeDefaultArea()
            ->latest()
            ->take(4)
            ->get();

        $favoriteIds = auth()->check()
            ? auth()->user()->favorites()->pluck('item_id')->toArray()
            : [];

        $nearbyCities = Item::where('status', 'available')
            ->whereNotNull('location_city')
            ->distinct()
            ->orderBy('location_city')
            ->pluck('location_city')
            ->values();

        return view('public.home', compact('categories', 'featuredItems', 'newArrivals', 'favoriteIds', 'nearbyCities'));
    }

    public function about(): View
    {
        return view('public.about');
    }
}
