<?php

namespace App\Http\Controllers\Renter;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\ComplaintAttachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RenterComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $renterId = $request->user()->id;

        $complaints = Complaint::with(['booking.item', 'attachments'])
            ->where('reporter_id', $renterId)
            ->latest()
            ->paginate(10);

        $bookings = Booking::with('item')
            ->where('renter_id', $renterId)
            ->latest()
            ->get();

        return view('renter.complaints.index', compact('complaints', 'bookings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['nullable', 'exists:bookings,id'],
            'category' => ['nullable', Rule::in(array_keys(Complaint::CATEGORIES))],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'attachments.*' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        $reportedUserId = null;
        if (! empty($validated['booking_id'])) {
            $booking = Booking::where('id', $validated['booking_id'])
                ->where('renter_id', $request->user()->id)
                ->firstOrFail();
            $reportedUserId = $booking->owner_id;
        }

        $complaint = Complaint::create([
            'complaint_code' => 'CMP-' . strtoupper(Str::random(8)),
            'booking_id' => $validated['booking_id'] ?? null,
            'reporter_id' => $request->user()->id,
            'reported_user_id' => $reportedUserId,
            'category' => $validated['category'] ?? 'other',
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'status' => 'pending',
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('complaints', 'local');
                ComplaintAttachment::create([
                    'complaint_id' => $complaint->id,
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'complaint.created',
            'subject_type' => Complaint::class,
            'subject_id' => $complaint->id,
            'description' => 'Submitted complaint ' . $complaint->complaint_code,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Complaint ' . $complaint->complaint_code . ' submitted.');
    }
}
