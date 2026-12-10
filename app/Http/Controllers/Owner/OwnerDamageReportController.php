<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\ComplaintAttachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OwnerDamageReportController extends Controller
{
    public function index(Request $request): View
    {
        $ownerId = $request->user()->id;

        $reports = Complaint::with(['booking.item', 'attachments'])
            ->where('reporter_id', $ownerId)
            ->whereIn('category', ['damaged_item', 'lost_item', 'renter_not_returned'])
            ->latest()
            ->paginate(10);

        $bookings = Booking::with('item')
            ->where('owner_id', $ownerId)
            ->whereIn('status', ['active', 'completed'])
            ->latest()
            ->get();

        return view('owner.damage-reports.index', compact('reports', 'bookings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'category' => ['required', 'in:damaged_item,lost_item,renter_not_returned'],
            'description' => ['required', 'string'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
            'evidence_photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        $booking = Booking::with('item')
            ->where('id', $validated['booking_id'])
            ->where('owner_id', $request->user()->id)
            ->firstOrFail();

        $complaint = Complaint::create([
            'complaint_code' => 'DMG-' . strtoupper(Str::random(7)),
            'booking_id' => $booking->id,
            'reporter_id' => $request->user()->id,
            'reported_user_id' => $booking->renter_id,
            'category' => $validated['category'],
            'subject' => (Complaint::CATEGORIES[$validated['category']] ?? 'Damage Report') . ': ' . ($booking->item->title ?? 'Item'),
            'description' => $validated['description'],
            'estimated_cost' => $validated['estimated_cost'],
            'status' => 'pending',
        ]);

        if ($request->hasFile('evidence_photo')) {
            $file = $request->file('evidence_photo');
            $path = $file->store('complaints', 'local');
            ComplaintAttachment::create([
                'complaint_id' => $complaint->id,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'complaint.created',
            'subject_type' => Complaint::class,
            'subject_id' => $complaint->id,
            'description' => 'Owner submitted ' . $complaint->category_label . ' report ' . $complaint->complaint_code,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Report ' . $complaint->complaint_code . ' submitted to Complaints Center.');
    }
}
