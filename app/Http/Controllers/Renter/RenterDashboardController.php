<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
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

        $recentBookings = Booking::with(['item', 'owner'])
            ->where('renter_id', $renterId)
            ->latest()
            ->take(5)
            ->get();

        $favoriteIds = Favorite::where('user_id', $renterId)->pluck('item_id')->toArray();

        $recommendedItems = Item::with(['category', 'primaryPhoto', 'owner'])
            ->where('status', 'available')
            ->where('owner_id', '!=', $renterId)
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        return view('renter.dashboard', compact('stats', 'recentBookings', 'recommendedItems', 'favoriteIds'));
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

        return view('renter.profile.index', compact('user'));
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
