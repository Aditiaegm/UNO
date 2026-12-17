<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Item;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RenterBookingController extends Controller
{
    public function index(Request $request): View
    {
        $renterId = $request->user()->id;
        $statusFilter = $request->string('status')->trim()->toString();
        $allowedStatuses = ['pending', 'approved', 'active', 'completed', 'cancelled', 'rejected', 'expired'];

        $query = Booking::with(['item.primaryPhoto', 'item.category', 'owner', 'reviews'])
            ->where('renter_id', $renterId);

        if (in_array($statusFilter, $allowedStatuses, true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = 'all';
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        $statusCounts = Booking::where('renter_id', $renterId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $totalBookingsCount = array_sum($statusCounts);

        return view('renter.bookings.index', compact(
            'bookings',
            'statusFilter',
            'statusCounts',
            'totalBookingsCount'
        ));
    }

    public function create(Item $item): View
    {
        abort_if($item->status !== 'available', 404);
        $item->load(['category', 'owner', 'primaryPhoto']);

        return view('renter.bookings.create', compact('item'));
    }

    public function store(Request $request, Item $item): RedirectResponse
    {
        abort_if($item->status !== 'available', 404);

        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'terms_accepted' => ['accepted'],
        ]);

        if ($item->owner_id === $request->user()->id) {
            return back()->with('error', 'You cannot book your own item.');
        }

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        $totalDays = $start->diffInDays($end) + 1;

        if ($totalDays < $item->min_rental_days || $totalDays > $item->max_rental_days) {
            return back()->withErrors([
                'end_date' => "Rental duration must be between {$item->min_rental_days} and {$item->max_rental_days} days.",
            ])->withInput();
        }

        // Use DB transaction + row lock to prevent race conditions on overlapping approved bookings
        $booking = DB::transaction(function () use ($request, $item, $start, $end, $totalDays, $validated) {
            $lockedItem = Item::where('id', $item->id)->lockForUpdate()->firstOrFail();

            $hasBlockedDates = $lockedItem->availabilities()
                ->where('is_available', false)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->exists();

            if ($hasBlockedDates) {
                return 'blocked';
            }

            $hasOverlap = Booking::where('item_id', $lockedItem->id)
                ->whereIn('status', ['approved', 'active'])
                ->where(function ($q) use ($start, $end) {
                    $q->whereBetween('start_date', [$start->toDateString(), $end->toDateString()])
                      ->orWhereBetween('end_date', [$start->toDateString(), $end->toDateString()])
                      ->orWhere(function ($q2) use ($start, $end) {
                          $q2->where('start_date', '<=', $start->toDateString())
                             ->where('end_date', '>=', $end->toDateString());
                      });
                })
                ->exists();

            if ($hasOverlap) {
                return 'overlap';
            }

            $estimatedTotal = $totalDays * (float) $lockedItem->price_per_day;

            $created = Booking::create([
                'booking_code' => 'UNO-' . strtoupper(Str::random(8)),
                'item_id' => $lockedItem->id,
                'renter_id' => $request->user()->id,
                'owner_id' => $lockedItem->owner_id,
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'total_days' => $totalDays,
                'price_per_day' => $lockedItem->price_per_day,
                'estimated_total' => $estimatedTotal,
                'deposit_amount' => $lockedItem->deposit_amount,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
                'owner_deadline_at' => now()->addHours(24),
            ]);

            ActivityLog::create([
                'user_id' => $request->user()->id,
                'action' => 'booking.created',
                'subject_type' => Booking::class,
                'subject_id' => $created->id,
                'description' => 'Requested booking ' . $created->booking_code,
                'ip_address' => $request->ip(),
            ]);

            return $created;
        });

        if ($booking === 'blocked') {
            return back()->with('error', 'Selected dates include dates blocked by the Owner.')->withInput();
        }

        if ($booking === 'overlap') {
            return back()->with('error', 'This item is already booked for the selected dates.')->withInput();
        }

        return redirect()->route('renter.bookings.confirmation', $booking);
    }

    public function confirmation(Request $request, Booking $booking): View
    {
        abort_if($booking->renter_id !== $request->user()->id, 403);
        $booking->load(['item', 'owner']);

        return view('renter.bookings.confirmation', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->renter_id !== $request->user()->id, 403);

        if (! in_array($booking->status, ['pending', 'approved'], true)) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->input('cancellation_reason', 'Cancelled by renter'),
        ]);

        return back()->with('success', 'Booking ' . $booking->booking_code . ' cancelled.');
    }

    public function storeReview(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->renter_id !== $request->user()->id, 403);

        if ($booking->status !== 'completed') {
            return back()->with('error', 'You can only review completed bookings.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::updateOrCreate(
            ['booking_id' => $booking->id, 'reviewer_id' => $request->user()->id],
            [
                'item_id' => $booking->item_id,
                'reviewee_id' => $booking->owner_id,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return back()->with('success', 'Thank you for your review!');
    }

    /**
     * Store a renter's payment proof image on private local storage for Owner verification.
     */
    public function uploadPaymentProof(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->renter_id !== $request->user()->id, 403);

        if (! in_array($booking->status, ['pending', 'approved', 'active'], true)) {
            return back()->with('error', 'Payment proof can only be uploaded for pending, approved, or active bookings.');
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'payment_proof_notes' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('payment_proof')->store('booking-proofs', 'local');

        $booking->update([
            'payment_proof_path' => $path,
            'payment_proof_notes' => $validated['payment_proof_notes'] ?? null,
            'payment_verified_at' => null,
            'payment_verified_by' => null,
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'booking.payment_proof_uploaded',
            'subject_type' => Booking::class,
            'subject_id' => $booking->id,
            'description' => 'Uploaded payment proof for booking ' . $booking->booking_code,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Payment proof uploaded for Owner confirmation.');
    }
}
