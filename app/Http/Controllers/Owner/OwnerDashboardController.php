<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Item;
use App\Models\Review;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $ownerId = $request->user()->id;

        $stats = [
            'total_items' => Item::where('owner_id', $ownerId)->count(),
            'active_items' => Item::where('owner_id', $ownerId)->where('status', 'available')->count(),
            'pending_bookings' => Booking::where('owner_id', $ownerId)->where('status', 'pending')->count(),
            'approved_bookings' => Booking::where('owner_id', $ownerId)->whereIn('status', ['approved', 'active'])->count(),
            'completed_bookings' => Booking::where('owner_id', $ownerId)->where('status', 'completed')->count(),
        ];

        $recentBookings = Booking::with(['item', 'renter'])
            ->where('owner_id', $ownerId)
            ->latest()
            ->take(5)
            ->get();

        $recentActivities = ActivityLog::where('user_id', $ownerId)
            ->latest()
            ->take(5)
            ->get();

        $ownerBookings = Booking::where('owner_id', $ownerId)
            ->select(['status', 'created_at'])
            ->get();

        $months = collect(range(5, 0))->map(fn (int $offset) => now()->subMonths($offset));
        $performanceChart = [
            'labels' => $months->map(fn ($date) => $date->format('M Y'))->values()->all(),
            'bookings' => $months->map(function ($date) use ($ownerBookings) {
                $prefix = $date->format('Y-m');
                return $ownerBookings->filter(fn ($booking) => $booking->created_at?->format('Y-m') === $prefix)->count();
            })->values()->all(),
            'completed' => $months->map(function ($date) use ($ownerBookings) {
                $prefix = $date->format('Y-m');
                return $ownerBookings->filter(
                    fn ($booking) => $booking->created_at?->format('Y-m') === $prefix && $booking->status === 'completed'
                )->count();
            })->values()->all(),
        ];

        return view('owner.dashboard', compact('stats', 'recentBookings', 'recentActivities', 'performanceChart'));
    }

    public function availability(Request $request): View
    {
        $items = Item::with(['availabilities' => fn ($q) => $q->where('is_available', false)->orderBy('date')])
            ->where('owner_id', $request->user()->id)
            ->latest()
            ->get();

        return view('owner.availability.index', compact('items'));
    }

    public function reviews(Request $request): View
    {
        $reviews = Review::with(['item', 'reviewer'])
            ->where('reviewee_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('owner.reviews.index', compact('reviews'));
    }

    public function activity(Request $request): View
    {
        $logs = ActivityLog::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);

        return view('owner.activity.index', compact('logs'));
    }

    public function profile(Request $request): View
    {
        $user = $request->user()->load('profile');

        return view('owner.profile.index', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $user->update(['name' => $validated['name']]);

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => $validated['phone'] ?? null,
                'city' => $validated['city'] ?? null,
                'address' => $validated['address'] ?? null,
                'bio' => $validated['bio'] ?? null,
            ]
        );

        return back()->with('success', 'Owner profile updated.');
    }
}
