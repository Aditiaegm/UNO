@extends('layouts.renter')

@section('title', 'My Overview – U.N.O')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
    <div>
        <div class="uno-eyebrow mb-1">RENTER ACCOUNT</div>
        <h1 class="uno-display-lg mb-0">Welcome back, {{ auth()->user()->name }}</h1>
    </div>
    <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm d-inline-flex align-items-center gap-2">
        <i data-lucide="compass"></i>
        <span>Explore Marketplace</span>
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <x-stat-card title="Active Rentals" :value="$stats['active_bookings']" lucide="calendar-check" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card title="Pending Bookings" :value="$stats['pending_bookings']" lucide="clock" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card title="Completed Rentals" :value="$stats['completed_bookings']" lucide="check-circle-2" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card title="Saved Favorites" :value="$stats['favorites_count']" lucide="heart" />
    </div>
</div>

<div class="uno-card p-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="uno-subhead text-uppercase mb-0">Recent Booking Activity</h5>
        <a href="{{ route('renter.bookings.index') }}" class="small fw-semibold text-dark text-decoration-none">View All &rarr;</a>
    </div>

    @if ($recentBookings->isEmpty())
        <x-empty-state lucide="calendar" title="No bookings yet" message="Explore the marketplace and submit your first rental request.">
            <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm">Explore Items</a>
        </x-empty-state>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Item</th>
                        <th>Owner</th>
                        <th>Dates</th>
                        <th>Est. Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentBookings as $booking)
                        <tr>
                            <td class="fw-semibold">{{ $booking->booking_code }}</td>
                            <td>{{ $booking->item?->title ?? 'Deleted Item' }}</td>
                            <td>{{ $booking->owner?->name ?? 'Owner' }}</td>
                            <td class="small text-uno-muted">{{ $booking->start_date->format('d M') }} – {{ $booking->end_date->format('d M Y') }}</td>
                            <td class="uno-price">Rp {{ number_format($booking->estimated_total, 0, ',', '.') }}</td>
                            <td><x-status-badge :status="$booking->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@if ($recommendedItems->isNotEmpty())
    <div>
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div>
                <div class="uno-eyebrow mb-1">CURATED FOR YOU</div>
                <h4 class="uno-subhead text-uppercase mb-0">Recommended Items</h4>
            </div>
            <a href="{{ route('explore') }}" class="small fw-semibold text-dark text-decoration-none">Browse More &rarr;</a>
        </div>
        <div class="row g-4">
            @foreach ($recommendedItems as $item)
                <div class="col-sm-6 col-lg-3">
                    <x-product-card :item="$item" :favorited="in_array($item->id, $favoriteIds)" />
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
