<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingEvidenceController extends Controller
{
    /**
     * Serve private payment proof or condition evidence photos exclusively to the booking Renter, Owner, or Admin.
     */
    public function show(Request $request, Booking $booking, string $type): StreamedResponse
    {
        $user = $request->user();
        $authorized = $booking->renter_id === $user->id
            || $booking->owner_id === $user->id
            || $user->isAdmin();

        abort_unless($authorized, 403, 'Unauthorized access to booking evidence.');

        $path = match ($type) {
            'payment' => $booking->payment_proof_path,
            'before' => $booking->before_condition_photo_path,
            'after' => $booking->after_condition_photo_path,
            default => null,
        };

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }
}
