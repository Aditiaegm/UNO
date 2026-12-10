@extends('layouts.admin')

@section('title', 'Damage Reports – U.N.O')
@section('page-title', 'Damage & Lost Item Reports')

@section('content')
@if ($reports->isEmpty())
    <x-empty-state lucide="alert-octagon" title="No damage reports" message="Damage or lost item reports submitted by Owners will appear here." />
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Booking / Item</th>
                        <th>Reporter (Owner)</th>
                        <th>Severity</th>
                        <th>Est. Cost</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $report->item->title ?? '-' }}</div>
                                <div class="small text-uno-muted">{{ $report->booking->booking_code ?? '-' }}</div>
                            </td>
                            <td>{{ $report->reporter->name }}</td>
                            <td><span class="badge bg-dark">{{ ucfirst($report->severity) }}</span></td>
                            <td class="uno-price">Rp {{ number_format($report->estimated_cost, 0, ',', '.') }}</td>
                            <td><x-status-badge :status="$report->status" /></td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.damage-reports.update', $report) }}" class="d-inline-flex gap-1">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" style="width: auto;">
                                        @foreach (['reported', 'acknowledged', 'disputed', 'resolved'] as $st)
                                            <option value="{{ $st }}" {{ $report->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-uno-primary">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $reports->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
