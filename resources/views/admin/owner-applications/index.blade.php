@extends('layouts.admin')

@section('title', 'Owner Applications – U.N.O')
@section('page-title', 'Owner Applications')

@section('content')
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin.owner-applications.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-uno-primary' : 'btn-uno-outline' }}">All</a>
    @foreach (['pending', 'under_review', 'approved', 'rejected', 'draft'] as $st)
        <a href="{{ route('admin.owner-applications.index', ['status' => $st]) }}" class="btn btn-sm {{ request('status') === $st ? 'btn-uno-primary' : 'btn-uno-outline' }}">
            {{ ucfirst(str_replace('_', ' ', $st)) }}
        </a>
    @endforeach
</div>

@if ($applications->isEmpty())
    <x-empty-state lucide="user-check" title="No owner applications" message="Applications from Renters requesting Owner access will appear here." />
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Store Name</th>
                        <th>KTP</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $app)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $app->user->name }}</div>
                                <div class="small text-uno-muted">{{ $app->user->email }}</div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $app->business_name ?? '-' }}</div>
                                <div class="small text-uno-muted">{{ Str::limit($app->description, 45) }}</div>
                            </td>
                            <td>
                                @if ($app->ktp_photo_path)
                                    <a href="{{ route('become-owner.document', $app) }}" target="_blank" class="btn btn-sm btn-uno-outline">View KTP</a>
                                @else
                                    <span class="small text-uno-muted">None</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$app->status" /></td>
                            <td class="small text-uno-muted">{{ $app->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                @if (in_array($app->status, ['pending', 'under_review'], true))
                                    <form action="{{ route('admin.owner-applications.approve', $app) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.owner-applications.reject', $app) }}" method="POST" class="d-inline"
                                          onsubmit="const r = prompt('Rejection reason:'); if(!r) return false; this.querySelector('input[name=rejection_reason]').value = r;">
                                        @csrf
                                        <input type="hidden" name="rejection_reason" value="">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                    </form>
                                @else
                                    <span class="small text-uno-muted">Processed</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $applications->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
