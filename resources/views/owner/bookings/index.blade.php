@extends('layouts.owner')

@section('title', 'Bookings – U.N.O')
@section('page-title', 'Booking Requests & Management')

@section('content')
@if ($bookings->isEmpty())
    <x-empty-state icon="bi-calendar-check" title="No bookings yet" message="Booking requests from renters will appear here." />
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Item</th>
                        <th>Renter</th>
                        <th>Dates</th>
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
                                {{ $booking->item?->title ?? 'Deleted Item' }}
                                @if ($booking->item?->trashed())
                                    <span class="badge bg-secondary ms-1">Archived</span>
                                @endif
                            </td>
                            <td>{{ $booking->renter?->name ?? 'Renter' }}</td>
                            <td class="small">
                                {{ $booking->start_date->format('d M') }} – {{ $booking->end_date->format('d M Y') }}
                                <div class="text-muted">{{ $booking->total_days }} days</div>
                            </td>
                            <td class="fw-semibold">Rp {{ number_format($booking->estimated_total, 0, ',', '.') }}</td>
                            <td>
                                <x-status-badge :status="$booking->status" />
                                @if ($booking->status === 'pending' && $booking->owner_deadline_at)
                                    <div class="small text-muted mt-1">Deadline: {{ $booking->owner_deadline_at->diffForHumans() }}</div>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($booking->status === 'pending')
                                    <form action="{{ route('owner.bookings.approve', $booking) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                    <form action="{{ route('owner.bookings.reject', $booking) }}" method="POST" class="d-inline" onsubmit="const r = prompt('Reason for rejection:'); if(!r) return false; this.querySelector('input[name=rejection_reason]').value = r;">
                                        @csrf
                                        <input type="hidden" name="rejection_reason" value="">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                    </form>
                                @elseif ($booking->status === 'approved')
                                    <form action="{{ route('owner.bookings.active', $booking) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-uno-primary">Mark Active</button>
                                    </form>
                                @elseif ($booking->status === 'active')
                                    <form action="{{ route('owner.bookings.complete', $booking) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Complete</button>
                                    </form>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
