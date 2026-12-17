<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Item;
use App\Models\Review;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RenterDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $renterId = $request->user()->id;

        $stats = [
            'active_bookings' => Booking::where('renter_id', $renterId)->whereIn('status', ['approved', 'active'])->count(),
            'pending_bookings' => Booking::where('renter_id', $renterId)->where('status', 'pending')->count(),
            'completed_bookings' => Booking::where('renter_id', $renterId)->where('status', 'completed')->count(),
            'favorites_count' => Favorite::where('user_id', $renterId)->count(),
        ];

        $recentBookings = Booking::with(['item.primaryPhoto', 'owner'])
            ->where('renter_id', $renterId)
            ->latest()
            ->take(5)
            ->get();

        $activeBookings = Booking::with(['item.primaryPhoto', 'owner'])
            ->where('renter_id', $renterId)
            ->whereIn('status', ['pending', 'approved', 'active'])
            ->latest()
            ->take(3)
            ->get();

        $favoriteIds = Favorite::where('user_id', $renterId)->pluck('item_id')->toArray();

        $categories = Category::where('is_active', true)
            ->withCount(['items' => fn ($q) => $q->where('status', 'available')])
            ->orderByDesc('items_count')
            ->take(8)
            ->get();

        $baseItemQuery = fn () => Item::with(['category', 'primaryPhoto', 'owner'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'available')
            ->where('owner_id', '!=', $renterId);

        $heroItems = $baseItemQuery()
            ->prioritizeDefaultArea()
            ->orderByDesc('views_count')
            ->take(3)
            ->get();

        $nearbyItems = $baseItemQuery()
            ->prioritizeDefaultArea()
            ->latest()
            ->take(4)
            ->get();

        $recommendedItems = $baseItemQuery()
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        $recentItems = $baseItemQuery()
            ->latest()
            ->take(4)
            ->get();

        $popularItems = $baseItemQuery()
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        $defaultLocation = config('marketplace.default_location');

        return view('renter.dashboard', compact(
            'stats',
            'recentBookings',
            'activeBookings',
            'favoriteIds',
            'categories',
            'heroItems',
            'nearbyItems',
            'recommendedItems',
            'recentItems',
            'popularItems',
            'defaultLocation'
        ));
    }

    public function reviews(Request $request): View
    {
        $reviews = Review::with('item')
            ->where('reviewer_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('renter.reviews.index', compact('reviews'));
    }

    public function activity(Request $request): View
    {
        $logs = ActivityLog::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('renter.activity.index', compact('logs'));
    }

    public function profile(Request $request): View
    {
        $user = $request->user()->load('profile');

        $rentalHistory = Booking::with(['item.primaryPhoto', 'owner'])
            ->where('renter_id', $user->id)
            ->latest()
            ->take(6)
            ->get();

        $reviews = Review::with('item')
            ->where('reviewer_id', $user->id)
            ->latest()
            ->take(6)
            ->get();

        $recentLogs = ActivityLog::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $favoritesCount = Favorite::where('user_id', $user->id)->count();
        $completedCount = Booking::where('renter_id', $user->id)->where('status', 'completed')->count();

        return view('renter.profile.index', compact(
            'user',
            'rentalHistory',
            'reviews',
            'recentLogs',
            'favoritesCount',
            'completedCount'
        ));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();
        $user->update(['name' => $validated['name']]);

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => $validated['phone'] ?? null,
                'city' => $validated['city'] ?? null,
                'address' => $validated['address'] ?? null,
            ]
        );

        return back()->with('success', 'Profile updated successfully.');
    }
}
