<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintAttachment;
use App\Models\Item;
use App\Models\ModerationAction;
use App\Models\OwnerApplication;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminModerationController extends Controller
{
    public function ownerApplications(Request $request): View
    {
        $query = OwnerApplication::with('user')->latest();
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        $applications = $query->paginate(15)->withQueryString();

        return view('admin.owner-applications.index', compact('applications'));
    }

    public function items(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $owners = User::whereHas('items')->orWhere('role', 'owner')->orderBy('name')->get();

        $query = Item::withTrashed()->with(['owner', 'category', 'primaryPhoto'])->latest();

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location_city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('owner_id')) {
            $query->where('owner_id', $request->integer('owner_id'));
        }

        if ($request->filled('location')) {
            $query->where('location_city', 'like', '%' . $request->string('location')->trim() . '%');
        }

        $statusFilter = $request->input('status');
        if ($statusFilter === 'deleted') {
            $query->onlyTrashed();
        } elseif ($statusFilter === 'active') {
            $query->whereNull('deleted_at')->where('status', 'available');
        } elseif ($statusFilter === 'inactive') {
            $query->whereNull('deleted_at')->whereIn('status', ['unavailable', 'suspended']);
        } elseif (in_array($statusFilter, ['available', 'unavailable', 'suspended'], true)) {
            $query->whereNull('deleted_at')->where('status', $statusFilter);
        }

        $items = $query->paginate(15)->withQueryString();

        return view('admin.items.index', compact('items', 'categories', 'owners'));
    }

    public function showItem(int $id): View
    {
        $item = Item::withTrashed()->with(['owner.profile', 'category', 'photos', 'bookings'])->findOrFail($id);

        $moderationHistory = ModerationAction::with('admin')
            ->where('target_type', Item::class)
            ->where('target_id', $item->id)
            ->latest()
            ->get();

        return view('admin.items.show', compact('item', 'moderationHistory'));
    }

    public function toggleItemStatus(Request $request, int $id): RedirectResponse
    {
        $item = Item::withTrashed()->findOrFail($id);

        if ($item->trashed()) {
            $item->restore();
            $item->update(['status' => 'available']);
            $action = 'restore_item';
            $newStatus = 'available';
        } else {
            $newStatus = $item->status === 'suspended' ? 'available' : 'suspended';
            $item->update(['status' => $newStatus]);
            $action = $newStatus === 'suspended' ? 'deactivate_item' : 'restore_item';
        }

        $reason = $request->input('reason', 'Moderated by admin');

        ModerationAction::create([
            'admin_id' => $request->user()->id,
            'target_type' => Item::class,
            'target_id' => $item->id,
            'action' => $action,
            'reason' => $reason,
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'item.' . $newStatus,
            'subject_type' => Item::class,
            'subject_id' => $item->id,
            'description' => "Admin updated item {$item->title} to {$newStatus}: {$reason}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Item status updated to {$newStatus}.");
    }

    public function deleteItem(Request $request, int $id): RedirectResponse
    {
        $item = Item::findOrFail($id);
        $reason = $request->input('reason', 'Policy violation');

        ModerationAction::create([
            'admin_id' => $request->user()->id,
            'target_type' => Item::class,
            'target_id' => $item->id,
            'action' => 'delete_item',
            'reason' => $reason,
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'item.admin_deleted',
            'subject_type' => Item::class,
            'subject_id' => $item->id,
            'description' => "Admin removed item {$item->title}: {$reason}",
            'ip_address' => $request->ip(),
        ]);

        $item->delete();

        return redirect()->route('admin.items.index')->with('success', 'Item removed by Admin.');
    }

    public function bookings(Request $request): View
    {
        $owners = User::whereHas('ownerBookings')->orderBy('name')->get();
        $renters = User::whereHas('renterBookings')->orderBy('name')->get();

        $query = Booking::with(['item', 'renter', 'owner'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('owner_id')) {
            $query->where('owner_id', $request->integer('owner_id'));
        }

        if ($request->filled('renter_id')) {
            $query->where('renter_id', $request->integer('renter_id'));
        }

        if ($request->filled('from')) {
            $query->whereDate('start_date', '>=', $request->string('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('end_date', '<=', $request->string('to'));
        }

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('item', fn ($iq) => $iq->withTrashed()->where('title', 'like', "%{$search}%"))
                  ->orWhereHas('renter', fn ($rq) => $rq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('owner', fn ($oq) => $oq->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'owners', 'renters'));
    }

    public function showBooking(Booking $booking): View
    {
        $booking->load(['item' => fn ($q) => $q->withTrashed(), 'renter.profile', 'owner.profile']);

        $history = ActivityLog::with('user')
            ->where('subject_type', Booking::class)
            ->where('subject_id', $booking->id)
            ->latest()
            ->get();

        return view('admin.bookings.show', compact('booking', 'history'));
    }

    public function complaints(Request $request): View
    {
        $query = Complaint::with(['reporter', 'reportedUser', 'booking.item' => fn ($q) => $q->withTrashed()])->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }

        if ($request->filled('status')) {
            $status = $request->string('status')->toString();
            if ($status === 'pending') {
                $query->whereIn('status', ['pending', 'open']);
            } elseif ($status === 'rejected') {
                $query->whereIn('status', ['rejected', 'dismissed']);
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('complaint_code', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhereHas('reporter', fn ($rq) => $rq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('reportedUser', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('booking.item', fn ($iq) => $iq->withTrashed()->where('title', 'like', "%{$search}%"));
            });
        }

        $complaints = $query->paginate(15)->withQueryString();

        return view('admin.complaints.index', compact('complaints'));
    }

    public function showComplaint(Complaint $complaint): View
    {
        $complaint->load([
            'reporter.profile',
            'reportedUser.profile',
            'booking.item' => fn ($q) => $q->withTrashed(),
            'attachments',
            'resolver',
        ]);

        $evidenceItems = $complaint->attachments->map(fn ($a) => [
            'url' => route('complaints.attachments.view', $a),
            'download' => route('complaints.attachments.download', $a),
            'name' => $a->file_name,
        ])->values();

        $history = ActivityLog::with('user')
            ->where('subject_type', Complaint::class)
            ->where('subject_id', $complaint->id)
            ->latest()
            ->get();

        return view('admin.complaints.show', compact('complaint', 'evidenceItems', 'history'));
    }

    public function resolveComplaint(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,open,under_review,resolved,rejected,dismissed'],
            'resolution_notes' => ['required_if:status,rejected,dismissed', 'nullable', 'string', 'max:1000'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $complaint->update([
            'status' => $validated['status'],
            'resolution_notes' => $validated['resolution_notes'] ?? $complaint->resolution_notes,
            'internal_notes' => $validated['internal_notes'] ?? $complaint->internal_notes,
            'resolved_by' => $request->user()->id,
            'resolved_at' => in_array($validated['status'], ['resolved', 'rejected', 'dismissed'], true) ? now() : null,
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'complaint.' . $validated['status'],
            'subject_type' => Complaint::class,
            'subject_id' => $complaint->id,
            'description' => 'Updated complaint ' . $complaint->complaint_code . ' to ' . $validated['status'],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Complaint ' . $complaint->complaint_code . ' updated.');
    }

    public function viewAttachment(Request $request, ComplaintAttachment $attachment): StreamedResponse
    {
        $user = $request->user();
        $complaint = $attachment->complaint;

        if (! $user->isAdmin() && $complaint->reporter_id !== $user->id && $complaint->reported_user_id !== $user->id) {
            abort(403, 'Unauthorized access to complaint evidence.');
        }

        if (! Storage::disk('local')->exists($attachment->file_path)) {
            abort(404, 'Evidence file not found.');
        }

        return Storage::disk('local')->response($attachment->file_path);
    }

    public function downloadAttachment(Request $request, ComplaintAttachment $attachment): StreamedResponse
    {
        $user = $request->user();
        $complaint = $attachment->complaint;

        if (! $user->isAdmin() && $complaint->reporter_id !== $user->id && $complaint->reported_user_id !== $user->id) {
            abort(403, 'Unauthorized access to complaint evidence.');
        }

        if (! Storage::disk('local')->exists($attachment->file_path)) {
            abort(404, 'Evidence file not found.');
        }

        return Storage::disk('local')->download($attachment->file_path, $attachment->file_name);
    }

    public function reviews(): View
    {
        $reviews = Review::with(['item', 'reviewer', 'reviewee'])->latest()->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function deleteReview(Request $request, Review $review): RedirectResponse
    {
        ModerationAction::create([
            'admin_id' => $request->user()->id,
            'target_type' => Review::class,
            'target_id' => $review->id,
            'action' => 'remove_review',
            'reason' => $request->input('reason', 'Moderated by admin'),
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'review.moderated',
            'subject_type' => Review::class,
            'subject_id' => $review->id,
            'description' => 'Removed review #' . $review->id,
            'ip_address' => $request->ip(),
        ]);

        $review->delete();

        return back()->with('success', 'Review removed.');
    }

    public function logs(): View
    {
        $logs = ActivityLog::with('user')->latest()->paginate(25);

        return view('admin.logs.index', compact('logs'));
    }

    public function settings(): View
    {
        return view('admin.settings.index');
    }
}
