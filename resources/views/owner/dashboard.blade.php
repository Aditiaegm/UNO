@extends('layouts.owner')

@section('title', 'Owner Overview – U.N.O')
@section('page-title', 'Owner Overview')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <x-stat-card title="Total Items" :value="$stats['total_items']" lucide="package" :subtitle="$stats['approved_bookings'] . ' active rentals'" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card title="Active Listings" :value="$stats['active_items']" lucide="layers" subtitle="Ready for booking" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card title="Pending Bookings" :value="$stats['pending_bookings']" lucide="clock" subtitle="24h response deadline" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card title="Completed Rentals" :value="$stats['completed_bookings']" lucide="check-circle-2" subtitle="Successfully returned" />
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="uno-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="uno-eyebrow mb-1">6-MONTH TREND</div>
                    <h5 class="uno-subhead mb-0">Rental Performance</h5>
                </div>
                <a href="{{ route('owner.bookings.index') }}" class="btn btn-sm btn-uno-outline">View Bookings</a>
            </div>
            <canvas id="ownerPerformanceChart" height="120"></canvas>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="uno-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="uno-subhead mb-0">Recent Activity</h5>
                <a href="{{ route('owner.activity.index') }}" class="small fw-semibold text-uno-primary text-decoration-none">All &rarr;</a>
            </div>

            @if ($recentActivities->isEmpty())
                <p class="small text-uno-muted mb-0">No recent activity.</p>
            @else
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-3">
                    @foreach ($recentActivities as $log)
                        <li class="border-bottom pb-2">
                            <div class="fw-medium">{{ $log->description }}</div>
                            <div class="text-uno-muted" style="font-size: 0.72rem;">{{ $log->created_at->diffForHumans() }}</div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

<div class="uno-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="uno-subhead mb-0">Recent Booking Requests</h5>
        <a href="{{ route('owner.bookings.index') }}" class="btn btn-sm btn-uno-outline">Manage All</a>
    </div>

    @if ($recentBookings->isEmpty())
        <x-empty-state lucide="calendar" title="No booking requests yet" message="When Renters request your items, they will appear here." />
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Item</th>
                        <th>Renter</th>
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
                            <td>{{ $booking->renter?->name ?? 'Renter' }}</td>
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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('ownerPerformanceChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($performanceChart['labels']),
                datasets: [
                    {
                        label: 'Total Requests',
                        data: @json($performanceChart['bookings']),
                        backgroundColor: '#F5E642',
                        borderColor: '#1F1F1F',
                        borderWidth: 1,
                        borderRadius: 6,
                    },
                    {
                        label: 'Completed',
                        data: @json($performanceChart['completed']),
                        backgroundColor: '#1F1F1F',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    }
});
</script>
@endpush
