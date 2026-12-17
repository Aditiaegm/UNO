<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RenterFavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $favorites = Favorite::with([
            'item' => fn ($q) => $q->with(['category', 'primaryPhoto', 'owner'])
                ->withAvg('reviews', 'rating')
                ->withCount('reviews'),
        ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('renter.favorites.index', compact('favorites'));
    }

    public function toggle(Request $request, Item $item)
    {
        $existing = Favorite::where('user_id', $request->user()->id)
            ->where('item_id', $item->id)
            ->first();

        if ($existing) {
            $existing->delete();
            if ($request->expectsJson()) {
                return response()->json(['favorited' => false]);
            }
            return back()->with('success', 'Removed from favorites.');
        }

        Favorite::create([
            'user_id' => $request->user()->id,
            'item_id' => $item->id,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['favorited' => true]);
        }

        return back()->with('success', 'Added to favorites.');
    }
}
