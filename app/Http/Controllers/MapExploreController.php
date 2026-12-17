<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MapExploreController extends Controller
{
    /**
     * Render the interactive U.N.O Maps page for authenticated users and Renters.
     */
    public function index(Request $request): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $focusItem = null;
        if ($request->filled('item')) {
            $focusSlugOrId = (string) $request->input('item');
            $focusItem = Item::withValidMapLocation()
                ->where('status', '!=', 'suspended')
                ->where(function ($q) use ($focusSlugOrId) {
                    $q->where('slug', $focusSlugOrId);
                    if (is_numeric($focusSlugOrId)) {
                        $q->orWhere('id', (int) $focusSlugOrId);
                    }
                })
                ->first();
        }

        return view('public.maps', compact('categories', 'focusItem'));
    }
}
