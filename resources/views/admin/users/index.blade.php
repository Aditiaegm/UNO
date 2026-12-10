@extends('layouts.admin')

@section('title', 'User Management – U.N.O')
@section('page-title', 'User Management')

@section('content')
<div class="d-flex gap-2 mb-4">
    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-uno-primary">User Accounts</a>
    <a href="{{ route('admin.owner-applications.index') }}" class="btn btn-sm btn-uno-outline">Owner Applications</a>
</div>

<div class="uno-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Verified</th>
                    <th>Status</th>
                    <th class="text-end">Moderation</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td class="fw-bold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge bg-dark">{{ ucfirst($user->role) }}</span></td>
                        <td>
                            @if ($user->is_verified)
                                <span class="text-success small fw-semibold"><i class="bi bi-patch-check-fill me-1"></i>Yes</span>
                            @else
                                <span class="text-muted small">No</span>
                            @endif
                        </td>
                        <td><x-status-badge :status="$user->status" /></td>
                        <td class="text-end">
                            <form action="{{ route('admin.users.status', $user) }}" method="POST" class="d-inline-flex gap-1">
                                @csrf
                                <select name="status" class="form-select form-select-sm" style="width: auto;">
                                    <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="suspended" {{ $user->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    <option value="banned" {{ $user->status === 'banned' ? 'selected' : '' }}>Banned</option>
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
<div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
