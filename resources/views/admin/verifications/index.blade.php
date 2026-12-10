@extends('layouts.admin')

@section('title', 'KTP Verifications – U.N.O')
@section('page-title', 'KTP Identity Verifications')

@section('content')
@if ($verifications->isEmpty())
    <x-empty-state icon="bi-shield-check" title="No KTP submissions" message="User KTP verification requests will appear here." />
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>User</th>
                        <th>NIK / Name on KTP</th>
                        <th>Document</th>
                        <th>Status</th>
                        <th class="text-end">Review</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($verifications as $v)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $v->user->name }}</div>
                                <div class="small text-muted">{{ $v->user->email }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $v->ktp_number }}</div>
                                <div class="small text-muted">{{ $v->full_name_on_ktp }}</div>
                            </td>
                            <td>
                                <a href="{{ route('verification.document', ['verification' => $v->id, 'type' => 'ktp']) }}" target="_blank" class="btn btn-sm btn-uno-outline">
                                    <i class="bi bi-file-earmark-lock me-1"></i> View KTP
                                </a>
                            </td>
                            <td><x-status-badge :status="$v->status" /></td>
                            <td class="text-end">
                                @if ($v->status === 'pending')
                                    <form action="{{ route('admin.verifications.approve', $v) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.verifications.reject', $v) }}" method="POST" class="d-inline" onsubmit="const r = prompt('Rejection reason:'); if(!r) return false; this.querySelector('input[name=rejection_reason]').value = r;">
                                        @csrf
                                        <input type="hidden" name="rejection_reason" value="">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                    </form>
                                @else
                                    <span class="text-muted small">Reviewed</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $verifications->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
