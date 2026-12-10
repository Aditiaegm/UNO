@extends('layouts.renter')

@section('title', 'My Bookings – U.N.O')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
    <div>
        <div class="uno-eyebrow mb-1">RENTAL HISTORY</div>
        <h1 class="uno-display-lg mb-0">My Bookings</h1>
    </div>
    <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm">New Booking</a>
</div>

@if ($bookings->isEmpty())
    <x-empty-state lucide="calendar" title="No bookings yet" message="You haven't requested any rentals yet.">
        <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm">Explore Items</a>
    </x-empty-state>
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Item</th>
                        <th>Owner</th>
                        <th>Rental Dates</th>
                        <th>Est. Total</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td class="fw-semibold">{{ $booking->booking_code }}</td>
                            <td>
                                @if ($booking->item && ! $booking->item->trashed())
                                    <a href="{{ route('items.show', $booking->item->slug) }}" class="text-dark fw-medium text-decoration-none">
                                        {{ $booking->item->title }}
                                    </a>
                                @else
                                    <span class="text-uno-muted">{{ $booking->item?->title ?? 'Deleted Item' }}</span>
                                @endif
                            </td>
                            <td>{{ $booking->owner?->name ?? 'Owner' }}</td>
                            <td class="small">
                                {{ $booking->start_date->format('d M') }} – {{ $booking->end_date->format('d M Y') }}
                                <div class="text-uno-muted">{{ $booking->total_days }} {{ Str::plural('day', $booking->total_days) }}</div>
                            </td>
                            <td class="uno-price">Rp {{ number_format($booking->estimated_total, 0, ',', '.') }}</td>
                            <td><x-status-badge :status="$booking->status" /></td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('renter.bookings.confirmation', $booking) }}" class="btn btn-sm btn-uno-outline">Details</a>

                                    @if ($booking->status === 'pending')
                                        <form action="{{ route('renter.bookings.cancel', $booking) }}" method="POST" class="d-inline" data-confirm="Cancel pending booking {{ $booking->booking_code }}?">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                        </form>
                                    @elseif ($booking->status === 'completed' && $booking->reviews->where('reviewer_id', auth()->id())->isEmpty())
                                        <form action="{{ route('renter.bookings.review', $booking) }}" method="POST" class="d-inline-flex gap-1 align-items-center">
                                            @csrf
                                            <select name="rating" class="form-select form-select-sm" style="width: auto;" required>
                                                <option value="5">5★</option>
                                                <option value="4">4★</option>
                                                <option value="3">3★</option>
                                                <option value="2">2★</option>
                                                <option value="1">1★</option>
                                            </select>
                                            <input type="text" name="comment" class="form-control form-control-sm" placeholder="Write review..." style="width: 130px;">
                                            <button type="submit" class="btn btn-sm btn-uno-primary">Rate</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
