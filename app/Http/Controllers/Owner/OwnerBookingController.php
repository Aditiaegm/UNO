<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerBookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::with(['item', 'renter'])
            ->where('owner_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('owner.bookings.index', compact('bookings'));
    }

    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->owner_id !== $request->user()->id, 403);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Only pending bookings can be approved.');
        }

        if (now()->greaterThan($booking->owner_deadline_at)) {
            $booking->update(['status' => 'expired']);
            return back()->with('error', 'This booking has passed the 24-hour response deadline and is now expired.');
        }

        $booking->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'booking.approved',
            'subject_type' => Booking::class,
            'subject_id' => $booking->id,
            'description' => 'Approved booking ' . $booking->booking_code,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Booking ' . $booking->booking_code . ' approved.');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->owner_id !== $request->user()->id, 403);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Only pending bookings can be rejected.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $booking->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return back()->with('success', 'Booking ' . $booking->booking_code . ' rejected.');
    }

    public function markActive(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->owner_id !== $request->user()->id, 403);

        if ($booking->status !== 'approved') {
            return back()->with('error', 'Only approved bookings can be marked as active.');
        }

        $booking->update(['status' => 'active']);

        return back()->with('success', 'Booking marked as active (item handed over).');
    }

    public function markCompleted(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->owner_id !== $request->user()->id, 403);

        if (! in_array($booking->status, ['approved', 'active'], true)) {
            return back()->with('error', 'Only active or approved bookings can be completed.');
        }

        $booking->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Booking completed.');
    }
}
