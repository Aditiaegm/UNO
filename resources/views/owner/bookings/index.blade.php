@extends('layouts.owner')

@section('title', 'Bookings Monitoring – U.N.O')
@section('page-title', 'Booking Requests & Monitoring')

@section('content')
<div class="uno-card p-3 mb-4">
    <form method="GET" action="{{ route('owner.bookings.index') }}" class="row g-2 align-items-center">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search booking code, item title, or renter name...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Booking Statuses</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending Approval</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                <option value="active" @selected(request('status') === 'active')>Active Rental</option>
                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                <option value="expired" @selected(request('status') === 'expired')>Expired</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-uno-oxblood flex-grow-1">Filter</button>
            @if (request()->hasAny(['q', 'status']))
                <a href="{{ route('owner.bookings.index') }}" class="btn btn-sm btn-uno-outline">Reset</a>
            @endif
        </div>
    </form>
</div>

@if ($bookings->isEmpty())
    <x-empty-state lucide="calendar-check" title="No bookings match" message="Incoming rental requests from verified renters will appear here." />
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table uno-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Item</th>
                        <th>Renter</th>
                        <th>Dates</th>
                        <th>Total &amp; Evidence</th>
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
                                @if ($booking->before_condition_photo_path || $booking->after_condition_photo_path)
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        @if ($booking->before_condition_photo_path)
                                            <a href="{{ route('bookings.evidence', ['booking' => $booking, 'type' => 'before']) }}" target="_blank" class="badge rounded-pill text-decoration-none" style="background: var(--uno-cream-soft); color: var(--uno-charcoal); border: 1px solid var(--uno-border);">Before Photo</a>
                                        @endif
                                        @if ($booking->after_condition_photo_path)
                                            <a href="{{ route('bookings.evidence', ['booking' => $booking, 'type' => 'after']) }}" target="_blank" class="badge rounded-pill text-decoration-none" style="background: var(--uno-cream-soft); color: var(--uno-charcoal); border: 1px solid var(--uno-border);">After Photo</a>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td>{{ $booking->renter?->name ?? 'Renter' }}</td>
                            <td class="small">
                                {{ $booking->start_date->format('d M') }} to {{ $booking->end_date->format('d M Y') }}
                                <div class="text-uno-muted">{{ $booking->total_days }} days</div>
                            </td>
                            <td>
                                <div class="uno-price">Rp {{ number_format($booking->estimated_total, 0, ',', '.') }}</div>
                                @if ($booking->payment_verified_at)
                                    <div class="mt-1">
                                        <span class="badge rounded-pill" style="background: rgba(57, 134, 107, 0.16); color: var(--uno-success);">Payment Verified</span>
                                        <a href="{{ route('bookings.evidence', ['booking' => $booking, 'type' => 'payment']) }}" target="_blank" class="small text-uno-wine ms-1">View</a>
                                    </div>
                                @elseif ($booking->payment_proof_path)
                                    <div class="d-flex flex-wrap gap-1 mt-1 align-items-center">
                                        <a href="{{ route('bookings.evidence', ['booking' => $booking, 'type' => 'payment']) }}" target="_blank" class="badge rounded-pill text-decoration-none" style="background: var(--uno-rose-soft); color: var(--uno-oxblood);">Inspect Proof</a>
                                        <form action="{{ route('owner.bookings.verify-payment', $booking) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm py-0 px-2 btn-uno-primary" style="font-size: 0.72rem;">Verify</button>
                                        </form>
                                    </div>
                                @else
                                    <div class="small text-uno-muted mt-1">Awaiting proof</div>
                                @endif
                            </td>
                            <td>
                                <x-status-badge :status="$booking->status" />
                                @if ($booking->status === 'pending' && $booking->owner_deadline_at)
                                    <div class="small text-uno-muted mt-1">Deadline: {{ $booking->owner_deadline_at->diffForHumans() }}</div>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-1">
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
                                    @endif

                                    @if (in_array($booking->status, ['approved', 'active', 'completed'], true))
                                        <button type="button" class="btn btn-sm btn-uno-outline" data-bs-toggle="modal" data-bs-target="#conditionModal{{ $booking->id }}">
                                            Condition Photo
                                        </button>
                                    @elseif (!in_array($booking->status, ['pending'], true))
                                        <span class="text-uno-muted small">Closed</span>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        @if (in_array($booking->status, ['approved', 'active', 'completed'], true))
                            <div class="modal fade" id="conditionModal{{ $booking->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('owner.bookings.condition-evidence', $booking) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-header border-bottom">
                                                <h5 class="modal-title uno-subhead">Item Condition Evidence ({{ $booking->booking_code }})</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Handover Stage</label>
                                                    <select name="stage" class="form-select" required>
                                                        <option value="before">Before Handover (Item Dispatch Condition)</option>
                                                        <option value="after">After Return (Item Inspection Condition)</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Condition Photo <span class="text-danger">*</span></label>
                                                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control" required>
                                                </div>
                                                <div>
                                                    <label class="form-label small fw-semibold">Inspection Notes</label>
                                                    <input type="text" name="notes" class="form-control" placeholder="Scratch-free body, battery and strap included">
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top">
                                                <button type="button" class="btn btn-sm btn-uno-outline" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-sm btn-uno-primary">Save Condition Evidence</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
