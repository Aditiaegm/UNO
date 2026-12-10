@extends('layouts.admin')

@section('title', 'Booking Monitoring – U.N.O')
@section('page-title', 'Platform Booking Monitoring')

@section('content')
<form method="GET" action="{{ route('admin.bookings.index') }}" class="uno-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Code, item, user...">
        </div>
        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                @foreach (['pending', 'approved', 'active', 'completed', 'rejected', 'cancelled', 'expired'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Owner</label>
            <select name="owner_id" class="form-select form-select-sm">
                <option value="">All Owners</option>
                @foreach ($owners as $owner)
                    <option value="{{ $owner->id }}" {{ request('owner_id') == $owner->id ? 'selected' : '' }}>{{ $owner->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Renter</label>
            <select name="renter_id" class="form-select form-select-sm">
                <option value="">All Renters</option>
                @foreach ($renters as $renter)
                    <option value="{{ $renter->id }}" {{ request('renter_id') == $renter->id ? 'selected' : '' }}>{{ $renter->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">From Date</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-uno-primary btn-sm">Filter</button>
        </div>
    </div>
</form>

@if ($bookings->isEmpty())
    <x-empty-state lucide="calendar" title="No bookings found" message="No booking transactions match your filter." />
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Item</th>
                        <th>Renter</th>
                        <th>Owner</th>
                        <th>Rental Period</th>
                        <th>Est. Cost</th>
                        <th>Created</th>
                        <th>Status</th>
                        <th class="text-end">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td class="fw-semibold">{{ $booking->booking_code }}</td>
                            <td>{{ $booking->item->title ?? 'Deleted Item' }}</td>
                            <td>{{ $booking->renter->name }}</td>
                            <td>{{ $booking->owner->name }}</td>
                            <td class="small">
                                {{ $booking->start_date->format('d M') }} – {{ $booking->end_date->format('d M Y') }}
                                <div class="text-uno-muted">{{ $booking->total_days }} days</div>
                            </td>
                            <td class="uno-price">Rp {{ number_format($booking->estimated_total, 0, ',', '.') }}</td>
                            <td class="small text-uno-muted">{{ $booking->created_at->format('d M Y') }}</td>
                            <td><x-status-badge :status="$booking->status" /></td>
                            <td class="text-end">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-uno-outline">View</a>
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
