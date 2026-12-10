@extends('layouts.owner')

@section('title', 'Damage & Lost Item Reports – U.N.O')
@section('page-title', 'Damage & Lost Item Reports')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="uno-card p-4">
            <h5 class="uno-subhead text-uppercase mb-3">Submit Damage / Lost Report</h5>
            <form method="POST" action="{{ route('owner.damage-reports.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Booking</label>
                    <select name="booking_id" class="form-select" required>
                        <option value="">Select Active/Completed Booking</option>
                        @foreach ($bookings as $booking)
                            <option value="{{ $booking->id }}">{{ $booking->booking_code }} – {{ $booking->item?->title ?? 'Deleted Item' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Issue Category</label>
                    <select name="category" class="form-select" required>
                        <option value="damaged_item">Damaged Item</option>
                        <option value="lost_item">Lost Item</option>
                        <option value="renter_not_returned">Renter Does Not Return Item</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Estimated Repair/Replacement Cost (Rp)</label>
                    <input type="number" name="estimated_cost" class="form-control" min="0" value="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Evidence Photo (Private Storage, Optional)</label>
                    <input type="file" name="evidence_photo" class="form-control" accept="image/jpeg,image/jpg,image/png,image/webp">
                </div>
                <button type="submit" class="btn btn-uno-primary w-100">Submit Report</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="uno-card p-4">
            <h5 class="uno-subhead text-uppercase mb-3">Submitted Reports</h5>
            @if ($reports->isEmpty())
                <p class="text-uno-muted small mb-0">No damage or lost item reports submitted.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Category</th>
                                <th>Est. Cost</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reports as $report)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $report->complaint_code }}</div>
                                        <div class="small text-uno-muted">{{ $report->booking->item->title ?? '-' }}</div>
                                    </td>
                                    <td><span class="badge bg-uno-cream text-dark border">{{ $report->category_label }}</span></td>
                                    <td class="uno-price">Rp {{ number_format((float) $report->estimated_cost, 0, ',', '.') }}</td>
                                    <td><x-status-badge :status="$report->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
