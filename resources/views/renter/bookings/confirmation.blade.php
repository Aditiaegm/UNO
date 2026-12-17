@extends('layouts.renter')

@section('title', 'Booking Confirmation – U.N.O')

@section('content')
<div class="container py-4 py-lg-5">
<div class="row justify-content-center py-3">
    <div class="col-lg-8">
        <div class="uno-card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                     style="width: 56px; height: 56px; background: var(--uno-rose-soft); color: var(--uno-oxblood); border: 1px solid var(--uno-rose);">
                    <i data-lucide="clock"></i>
                </div>
                <div class="uno-eyebrow mb-1">REQUEST SENT</div>
                <h1 class="uno-display-lg mb-2">Booking Request Submitted</h1>
                <p class="text-uno-muted small mb-0">
                    Your booking request is waiting for the Owner's response within 24 hours.
                </p>
            </div>

            <div class="border bg-uno-cream p-4 mb-4">
                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <div class="uno-eyebrow" style="font-size: 0.65rem;">Booking ID</div>
                        <div class="fw-bold fs-6">{{ $booking->booking_code }}</div>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <div class="uno-eyebrow mb-1" style="font-size: 0.65rem;">Status</div>
                        <x-status-badge :status="$booking->status" />
                    </div>
                    <div class="col-12"><hr class="my-1"></div>
                    <div class="col-sm-6">
                        <div class="uno-eyebrow" style="font-size: 0.65rem;">Item Information</div>
                        <div class="fw-semibold">{{ $booking->item?->title ?? 'Deleted Item' }}</div>
                        <div class="text-uno-muted">{{ $booking->item?->location_city ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="uno-eyebrow" style="font-size: 0.65rem;">Owner Information</div>
                        <div class="fw-semibold">{{ $booking->owner?->name ?? 'Owner' }}</div>
                        <div class="text-uno-muted">{{ $booking->owner?->email ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="uno-eyebrow" style="font-size: 0.65rem;">Rental Period</div>
                        <div class="fw-semibold">{{ $booking->start_date->format('d M Y') }} to {{ $booking->end_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="uno-eyebrow" style="font-size: 0.65rem;">Rental Duration</div>
                        <div class="fw-semibold">{{ $booking->total_days }} {{ Str::plural('day', $booking->total_days) }}</div>
                    </div>
                    <div class="col-12"><hr class="my-1"></div>
                    <div class="col-12 d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-uppercase small">Estimated Total</span>
                        <span class="fs-4 uno-price">Rp {{ number_format($booking->estimated_total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="p-3 border bg-white small text-uno-muted mb-4">
                <strong>Direct Payment Notice:</strong> U.N.O does not process payments. Once the Owner approves your request, arrange payment and handover directly with the Owner, then upload payment proof in My Bookings.
            </div>

            <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('renter.bookings.index') }}" class="btn btn-uno-primary">View My Bookings</a>
                <a href="{{ route('explore') }}" class="btn btn-uno-outline">Explore More Items</a>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
