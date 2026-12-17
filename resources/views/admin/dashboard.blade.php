@extends('layouts.admin')

@section('title', 'Admin Overview – U.N.O')
@section('page-title', 'Admin Overview')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <x-stat-card title="Total Renters" :value="$stats['total_renters']" lucide="users" subtitle="Active marketplace members" />
    </div>
    <div class="col-sm-6 col-xl-4">
        <x-stat-card title="Total Owners" :value="$stats['total_owners']" lucide="briefcase" :subtitle="$stats['pending_applications'] . ' pending applications'" />
    </div>
    <div class="col-sm-6 col-xl-4">
        <x-stat-card title="Total Items" :value="$stats['total_items']" lucide="package" subtitle="Listed catalog items" />
    </div>
    <div class="col-sm-6 col-xl-4">
        <x-stat-card title="Total Bookings" :value="$stats['total_bookings']" lucide="calendar-check" subtitle="All platform requests" />
    </div>
    <div class="col-sm-6 col-xl-4">
        <x-stat-card title="Pending Complaints" :value="$stats['open_complaints']" lucide="flag" subtitle="Includes damage & loss reports" />
    </div>
    <div class="col-sm-6 col-xl-4">
        <x-stat-card title="Pending KTP Verification" :value="$stats['pending_verifications']" lucide="shield-check" subtitle="Identity queue waiting" />
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="uno-card p-4 h-100">
            <div class="uno-eyebrow mb-1">PLATFORM TRANSACTIONS</div>
            <h5 class="uno-subhead text-uppercase mb-3">Booking Status Overview</h5>
            <canvas id="bookingOverviewChart" height="140"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="uno-card p-4 h-100">
            <div class="uno-eyebrow mb-1">CATALOG DISTRIBUTION</div>
            <h5 class="uno-subhead text-uppercase mb-3">Item Categories</h5>
            <canvas id="categoryDistributionChart" height="180"></canvas>
        </div>
    </div>
</div>

<div class="uno-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="uno-subhead text-uppercase mb-0">Recent Platform Activity Logs</h5>
        <a href="{{ route('admin.logs.index') }}" class="btn btn-sm btn-uno-outline">View All Logs</a>
    </div>

    @if ($recentLogs->isEmpty())
        <p class="text-uno-muted small mb-0">No activity logs recorded yet.</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0 small">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentLogs as $log)
                        <tr>
                            <td class="text-uno-muted">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="fw-semibold">{{ $log->user->name ?? 'System' }}</td>
                            <td><code>{{ $log->action }}</code></td>
                            <td>{{ $log->description }}</td>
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
    const bookingCtx = document.getElementById('bookingOverviewChart');
    if (bookingCtx) {
        new Chart(bookingCtx, {
            type: 'bar',
            data: {
                labels: @json(array_keys($bookingStatusCounts)),
                datasets: [{
                    label: 'Bookings',
                    data: @json(array_values($bookingStatusCounts)),
                    backgroundColor: ['#D49A55', '#39866B', '#451C27', '#7189A5', '#B94A56', '#8B8587', '#762F3E'],
                    borderColor: '#451C27',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });
    }

    const catCtx = document.getElementById('categoryDistributionChart');
    if (catCtx) {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: @json($categoryChart['labels']),
                datasets: [{
                    data: @json($categoryChart['counts']),
                    backgroundColor: ['#451C27', '#762F3E', '#C58C83', '#39866B', '#D49A55', '#7189A5', '#292326']
                }]
            },
            options: { responsive: true }
        });
    }
});
</script>
@endpush
