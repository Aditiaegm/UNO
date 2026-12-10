@extends('layouts.admin')

@section('title', 'Complaints & Reports – U.N.O')
@section('page-title', 'Complaints & Damage Reports')

@section('content')
<form method="GET" action="{{ route('admin.complaints.index') }}" class="uno-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Code, subject, user, or item...">
        </div>
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <select name="category" class="form-select form-select-sm">
                <option value="">All Categories</option>
                @foreach (\App\Models\Complaint::CATEGORIES as $key => $label)
                    <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-uno-primary btn-sm">Filter</button>
        </div>
    </div>
</form>

@if ($complaints->isEmpty())
    <x-empty-state lucide="flag" title="No complaints found" message="There are no complaints or damage reports matching your filter." />
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Reporter</th>
                        <th>Item / Subject</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($complaints as $complaint)
                        <tr>
                            <td class="fw-semibold">{{ $complaint->complaint_code }}</td>
                            <td><span class="badge bg-uno-cream text-dark border">{{ $complaint->category_label }}</span></td>
                            <td>{{ $complaint->reporter->name }}</td>
                            <td>
                                <div class="fw-semibold">{{ $complaint->subject }}</div>
                                <div class="small text-uno-muted">
                                    {{ $complaint->booking?->item?->title ?? Str::limit($complaint->description, 50) }}
                                </div>
                            </td>
                            <td><x-status-badge :status="$complaint->status" /></td>
                            <td class="small text-uno-muted">
                                {{ $complaint->created_at->format('d M Y') }}
                                @if ($complaint->resolved_at)
                                    <div style="font-size: 11px;">Resolved {{ $complaint->resolved_at->format('d M') }}</div>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.complaints.show', $complaint) }}" class="btn btn-sm btn-uno-outline">View Details</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $complaints->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
