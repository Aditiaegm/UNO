@extends('layouts.admin')

@section('title', 'Booking ' . $booking->booking_code . ' – U.N.O')
@section('page-title', 'Booking Detail: ' . $booking->booking_code)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.bookings.index') }}" class="text-decoration-none small text-uno-muted d-inline-flex align-items-center gap-1">
        <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i>
        <span>Back to Booking Monitoring</span>
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="uno-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="uno-eyebrow mb-1">{{ $booking->booking_code }}</div>
                    <h4 class="uno-subhead mb-1">{{ $booking->item->title ?? 'Archived Item' }}</h4>
                    <div class="small text-uno-muted">Created {{ $booking->created_at->format('d M Y, H:i') }}</div>
                </div>
                <x-status-badge :status="$booking->status" />
            </div>

            <div class="row g-3 small border-top pt-3">
                <div class="col-sm-6">
                    <div class="text-uno-muted">Rental Dates</div>
                    <div class="fw-semibold">{{ $booking->start_date->format('d M Y') }} – {{ $booking->end_date->format('d M Y') }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-uno-muted">Duration</div>
                    <div class="fw-semibold">{{ $booking->total_days }} {{ Str::plural('day', $booking->total_days) }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-uno-muted">Snapshot Daily Rate</div>
                    <div class="uno-price">Rp {{ number_format($booking->price_per_day, 0, ',', '.') }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-uno-muted">Estimated Total</div>
                    <div class="uno-price fs-6">Rp {{ number_format($booking->estimated_total, 0, ',', '.') }}</div>
                </div>
                @if ($booking->notes)
                    <div class="col-12">
                        <div class="text-uno-muted">Renter Notes</div>
                        <div>{{ $booking->notes }}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="uno-card p-4">
            <h6 class="uno-subhead text-uppercase mb-3">Status &amp; Activity History</h6>
            @if ($history->isEmpty())
                <p class="small text-uno-muted mb-0">No activity logs recorded for this booking.</p>
            @else
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    @foreach ($history as $log)
                        <li class="border-bottom pb-2 d-flex justify-content-between">
                            <div>
                                <code>{{ $log->action }}</code> — {{ $log->description }}
                                <div class="text-uno-muted" style="font-size: 0.72rem;">By {{ $log->user->name ?? 'System' }}</div>
                            </div>
                            <span class="text-uno-muted">{{ $log->created_at->format('d M Y, H:i') }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="uno-card p-4 mb-4">
            <h6 class="uno-subhead text-uppercase mb-3">Participants</h6>
            <div class="small mb-3">
                <div class="text-uno-muted">Renter</div>
                <div class="fw-semibold">{{ $booking->renter->name }}</div>
                <div>{{ $booking->renter->email }}</div>
            </div>
            <div class="small pt-2 border-top">
                <div class="text-uno-muted">Owner</div>
                <div class="fw-semibold">{{ $booking->owner->name }}</div>
                <div>{{ $booking->owner->email }}</div>
            </div>
        </div>

        <div class="uno-card p-4 bg-uno-cream">
            <h6 class="uno-subhead text-uppercase mb-2">Admin Policy</h6>
            <p class="small text-uno-muted mb-0">
                Monitoring view is read-only. Booking approvals belong to the Owner (within 24h), and payments are arranged directly between Owner and Renter.
            </p>
        </div>
    </div>
</div>
@endsection
