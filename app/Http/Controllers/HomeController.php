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
            ->take(8)
            ->get();

        $featuredItems = Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'available')
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        $newArrivals = Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'available')
            ->latest()
            ->take(4)
            ->get();

        $favoriteIds = auth()->check()
            ? auth()->user()->favorites()->pluck('item_id')->toArray()
            : [];

        return view('public.home', compact('categories', 'featuredItems', 'newArrivals', 'favoriteIds'));
    }

    public function about(): View
    {
        return view('public.about');
    }
}
