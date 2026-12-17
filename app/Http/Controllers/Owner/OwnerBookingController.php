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
        $query = Booking::with(['item', 'renter'])
            ->where('owner_id', $request->user()->id);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('item', fn ($iq) => $iq->where('title', 'like', "%{$search}%"))
                    ->orWhereHas('renter', fn ($rq) => $rq->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->latest()->paginate(12)->withQueryString();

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

    /**
     * Confirm receipt of a Renter's uploaded payment proof.
     */
    public function verifyPayment(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->owner_id !== $request->user()->id, 403);

        if (! $booking->payment_proof_path) {
            return back()->with('error', 'No payment proof has been uploaded for this booking yet.');
        }

        $booking->update([
            'payment_verified_at' => now(),
            'payment_verified_by' => $request->user()->id,
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'booking.payment_verified',
            'subject_type' => Booking::class,
            'subject_id' => $booking->id,
            'description' => 'Verified payment proof for booking ' . $booking->booking_code,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Payment proof verified for ' . $booking->booking_code . '.');
    }

    /**
     * Store before-handover or after-return condition photo evidence privately for a booking.
     */
    public function uploadConditionEvidence(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->owner_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'stage' => ['required', 'in:before,after'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('photo')->store('condition-evidence', 'local');

        if ($validated['stage'] === 'before') {
            $booking->update([
                'before_condition_photo_path' => $path,
                'before_condition_notes' => $validated['notes'] ?? null,
            ]);
        } else {
            $booking->update([
                'after_condition_photo_path' => $path,
                'after_condition_notes' => $validated['notes'] ?? null,
            ]);
        }

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'booking.condition_evidence_uploaded',
            'subject_type' => Booking::class,
            'subject_id' => $booking->id,
            'description' => 'Uploaded ' . $validated['stage'] . '-rental condition photo for ' . $booking->booking_code,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', ucfirst($validated['stage']) . '-rental condition evidence saved.');
    }
}
