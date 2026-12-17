@extends('layouts.renter')

@section('title', 'My Rentals - U.N.O Marketplace')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
        <div>
            <div class="uno-eyebrow mb-1">YOUR RENTAL JOURNEY</div>
            <h1 class="uno-display-lg mb-1">My Rentals</h1>
            <p class="small text-uno-muted mb-0">
                Track active requests, upload payment receipts, view condition photos, and review completed rentals.
            </p>
        </div>
        <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm flex-shrink-0">
            <i data-lucide="compass" style="width: 15px; height: 15px;" aria-hidden="true"></i>
            <span>Find Next Rental</span>
        </a>
    </div>

    {{-- Customer Status Tabs --}}
    @php
        $tabs = [
            'all' => ['label' => 'All Rentals', 'count' => $totalBookingsCount],
            'pending' => ['label' => 'Pending', 'count' => $statusCounts['pending'] ?? 0],
            'approved' => ['label' => 'Approved', 'count' => $statusCounts['approved'] ?? 0],
            'active' => ['label' => 'Active', 'count' => $statusCounts['active'] ?? 0],
            'completed' => ['label' => 'Completed', 'count' => $statusCounts['completed'] ?? 0],
            'cancelled' => ['label' => 'Cancelled', 'count' => $statusCounts['cancelled'] ?? 0],
            'rejected' => ['label' => 'Rejected', 'count' => $statusCounts['rejected'] ?? 0],
        ];
        if (($statusCounts['expired'] ?? 0) > 0 || $statusFilter === 'expired') {
            $tabs['expired'] = ['label' => 'Expired', 'count' => $statusCounts['expired'] ?? 0];
        }
    @endphp

    <div class="d-flex flex-wrap gap-2 mb-4" role="tablist" aria-label="Filter rentals by status">
        @foreach ($tabs as $key => $tab)
            <a href="{{ route('renter.bookings.index', $key === 'all' ? [] : ['status' => $key]) }}"
               class="uno-filter-chip {{ $statusFilter === $key ? 'active' : '' }}"
               role="tab" aria-selected="{{ $statusFilter === $key ? 'true' : 'false' }}">
                <span>{{ $tab['label'] }}</span>
                @if ($tab['count'] > 0)
                    <span class="opacity-75">({{ $tab['count'] }})</span>
                @endif
            </a>
        @endforeach
    </div>

    @if ($bookings->isEmpty())
        <x-empty-state lucide="shopping-bag"
            title="{{ $statusFilter === 'all' ? 'No rentals yet' : 'No ' . $statusFilter . ' rentals' }}"
            message="{{ $statusFilter === 'all' ? 'Browse items near Karawang and request your first rental in minutes.' : 'You have no bookings matching this status right now.' }}">
            @if ($statusFilter !== 'all')
                <a href="{{ route('renter.bookings.index') }}" class="btn btn-uno-outline btn-sm">Show All Rentals</a>
            @else
                <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm">Explore Items</a>
            @endif
        </x-empty-state>
    @else
        <div class="d-flex flex-column gap-3">
            @foreach ($bookings as $booking)
                <article class="uno-rental-card p-3 p-md-4">
                    <div class="row g-3 g-md-4 align-items-center">
                        {{-- Item Photo --}}
                        <div class="col-auto">
                            <div class="rounded-4 overflow-hidden border bg-light" style="width: 108px; height: 108px; border-color: var(--uno-border) !important;">
                                @if ($booking->item && ! $booking->item->trashed())
                                    <a href="{{ route('items.show', $booking->item->slug) }}" class="d-block w-100 h-100">
                                        <img src="{{ $booking->item->displayImageUrl() }}" alt="{{ $booking->item->title }}"
                                            class="w-100 h-100 object-fit-cover" loading="lazy">
                                    </a>
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-uno-muted">
                                        <i data-lucide="package" aria-hidden="true"></i>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Booking Summary --}}
                        <div class="col">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="badge rounded-pill px-2 py-1" style="background: var(--uno-cream-soft); color: var(--uno-charcoal); border: 1px solid var(--uno-border); font-size: 0.72rem;">
                                    {{ $booking->booking_code }}
                                </span>
                                <x-status-badge :status="$booking->status" />
                                @if ($booking->payment_verified_at)
                                    <span class="badge rounded-pill px-2 py-1" style="background: var(--uno-success-soft); color: var(--uno-success); font-size: 0.72rem;">
                                        Payment Verified
                                    </span>
                                @elseif ($booking->payment_proof_path)
                                    <a href="{{ route('bookings.evidence', ['booking' => $booking, 'type' => 'payment']) }}" target="_blank"
                                        class="badge rounded-pill px-2 py-1 text-decoration-none"
                                        style="background: var(--uno-rose-soft); color: var(--uno-oxblood); font-size: 0.72rem;">
                                        Receipt Uploaded (Pending Review)
                                    </a>
                                @elseif (in_array($booking->status, ['pending', 'approved', 'active'], true))
                                    <span class="small text-uno-muted" style="font-size: 0.75rem;">&bull; Payment arranged directly</span>
                                @endif
                            </div>

                            <h2 class="h5 fw-bold mb-1">
                                @if ($booking->item && ! $booking->item->trashed())
                                    <a href="{{ route('items.show', $booking->item->slug) }}" class="text-decoration-none" style="color: var(--uno-charcoal);">
                                        {{ $booking->item->title }}
                                    </a>
                                @else
                                    <span class="text-uno-muted">{{ $booking->item?->title ?? 'Deleted Item' }}</span>
                                @endif
                            </h2>

                            <div class="d-flex flex-wrap align-items-center gap-3 small text-uno-muted mb-2">
                                <span class="d-inline-flex align-items-center gap-1">
                                    <i data-lucide="calendar" style="width: 14px; height: 14px;" aria-hidden="true"></i>
                                    {{ $booking->start_date->format('d M Y') }} to {{ $booking->end_date->format('d M Y') }}
                                    ({{ $booking->total_days }} {{ Str::plural('day', $booking->total_days) }})
                                </span>
                                <span class="d-inline-flex align-items-center gap-1">
                                    <i data-lucide="user" style="width: 14px; height: 14px;" aria-hidden="true"></i>
                                    Owner: {{ $booking->owner?->name ?? 'Owner' }}
                                </span>
                                @if ($booking->item?->location_city)
                                    <span class="d-inline-flex align-items-center gap-1">
                                        <i data-lucide="map-pin" style="width: 14px; height: 14px;" aria-hidden="true"></i>
                                        {{ $booking->item->location_city }}
                                    </span>
                                @endif
                            </div>

                            @if ($booking->before_condition_photo_path || $booking->after_condition_photo_path)
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @if ($booking->before_condition_photo_path)
                                        <a href="{{ route('bookings.evidence', ['booking' => $booking, 'type' => 'before']) }}" target="_blank"
                                            class="badge rounded-pill text-decoration-none px-2 py-1"
                                            style="background: var(--uno-cream-soft); color: var(--uno-charcoal); border: 1px solid var(--uno-border);">
                                            Handover Before Photo
                                        </a>
                                    @endif
                                    @if ($booking->after_condition_photo_path)
                                        <a href="{{ route('bookings.evidence', ['booking' => $booking, 'type' => 'after']) }}" target="_blank"
                                            class="badge rounded-pill text-decoration-none px-2 py-1"
                                            style="background: var(--uno-cream-soft); color: var(--uno-charcoal); border: 1px solid var(--uno-border);">
                                            Return After Photo
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- Price & Customer Actions --}}
                        <div class="col-12 col-lg-auto text-lg-end border-top border-lg-0 pt-3 pt-lg-0"
                            style="border-color: var(--uno-border) !important;">
                            <div class="small text-uno-muted">Estimated Total</div>
                            <div class="fs-5 fw-bold mb-3" style="font-family: 'Space Grotesk', sans-serif; color: var(--uno-oxblood);">
                                Rp {{ number_format($booking->estimated_total, 0, ',', '.') }}
                            </div>

                            <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                                <a href="{{ route('renter.bookings.confirmation', $booking) }}" class="btn btn-sm btn-uno-outline">
                                    Details
                                </a>

                                @if ($booking->item && ! $booking->item->trashed())
                                    <a href="{{ route('items.chat', $booking->item) }}" class="btn btn-sm btn-uno-outline">
                                        <i data-lucide="message-circle" style="width: 14px; height: 14px;" aria-hidden="true"></i>
                                        <span>Chat Owner</span>
                                    </a>
                                @endif

                                @if (in_array($booking->status, ['pending', 'approved', 'active'], true))
                                    <button type="button" class="btn btn-sm btn-uno-primary" data-bs-toggle="modal" data-bs-target="#proofModal{{ $booking->id }}">
                                        {{ $booking->payment_proof_path ? 'Replace Receipt' : 'Upload Receipt' }}
                                    </button>
                                @endif

                                @if ($booking->status === 'pending')
                                    <form action="{{ route('renter.bookings.cancel', $booking) }}" method="POST" class="m-0"
                                        data-confirm="Cancel pending booking {{ $booking->booking_code }}?">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="min-height: 36px; border-radius: 10px;">
                                            Cancel
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Inline Review Prompt for Completed Bookings --}}
                    @if ($booking->status === 'completed' && $booking->reviews->where('reviewer_id', auth()->id())->isEmpty())
                        <div class="mt-3 pt-3 border-top" style="border-color: var(--uno-border) !important;">
                            <form action="{{ route('renter.bookings.review', $booking) }}" method="POST" class="row g-2 align-items-center">
                                @csrf
                                <div class="col-12 col-md-auto">
                                    <span class="small fw-bold" style="color: var(--uno-oxblood);">How was your rental?</span>
                                </div>
                                <div class="col-4 col-md-auto">
                                    <select name="rating" class="form-select form-select-sm" aria-label="Rating" required>
                                        <option value="5">5 Stars</option>
                                        <option value="4">4 Stars</option>
                                        <option value="3">3 Stars</option>
                                        <option value="2">2 Stars</option>
                                        <option value="1">1 Star</option>
                                    </select>
                                </div>
                                <div class="col-8 col-md">
                                    <input type="text" name="comment" class="form-control form-control-sm"
                                        placeholder="Share item condition and owner experience...">
                                </div>
                                <div class="col-12 col-md-auto d-grid">
                                    <button type="submit" class="btn btn-sm btn-uno-primary">Submit Review</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </article>

                @if (in_array($booking->status, ['pending', 'approved', 'active'], true))
                    <div class="modal fade" id="proofModal{{ $booking->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('renter.bookings.payment-proof', $booking) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title uno-subhead">Upload Payment Receipt ({{ $booking->booking_code }})</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p class="small text-uno-muted">
                                            Stored in private local storage. Only you, the Owner, and platform Admins can inspect this receipt.
                                        </p>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Transfer / Cash Receipt Image <span class="text-danger">*</span></label>
                                            <input type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp" class="form-control" required>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Payment Notes (Optional)</label>
                                            <input type="text" name="payment_proof_notes" value="{{ $booking->payment_proof_notes }}" class="form-control" placeholder="e.g. BCA transfer Ref #4019">
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top">
                                        <button type="button" class="btn btn-sm btn-uno-outline" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-sm btn-uno-primary">Submit Receipt</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="mt-4">{{ $bookings->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
