@php
    $verificationLayout = auth()->user()->isOwner() && session('active_mode') === 'owner'
        ? 'layouts.owner'
        : 'layouts.renter';
@endphp
@extends($verificationLayout)

@section('title', 'KTP Verification - U.N.O')
@section('page-title', 'KTP Identity Verification')

@section('content')
@if ($verificationLayout === 'layouts.renter')
<div class="container py-4 py-lg-5">
@endif
<div class="row g-4">
    <div class="col-lg-7">
        <div class="uno-card p-4">
            <h5 class="fw-bold mb-3">Submit KTP Verification</h5>
            <p class="small text-muted mb-4">
                Your KTP documents are stored in private, encrypted-access storage and are never exposed through public URLs.
            </p>

            @if ($latestVerification && $latestVerification->status === 'approved')
                <div class="alert alert-success border-0">
                    <i class="bi bi-patch-check-fill me-2"></i>
                    Your identity is <strong>verified</strong>!
                </div>
            @elseif ($latestVerification && $latestVerification->status === 'pending')
                <div class="alert alert-warning border-0">
                    <i class="bi bi-hourglass-split me-2"></i>
                    Your KTP verification is currently <strong>pending Admin review</strong>.
                </div>
            @else
                @if ($latestVerification && $latestVerification->status === 'rejected')
                    <div class="alert alert-danger border-0 mb-3">
                        <strong>Previous submission rejected:</strong> {{ $latestVerification->rejection_reason }}
                    </div>
                @endif

                <form method="POST" action="{{ route('verification.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="ktp_number" class="form-label fw-semibold small">NIK (16-digit KTP Number)</label>
                        <input type="text" id="ktp_number" name="ktp_number" value="{{ old('ktp_number') }}" class="form-control" maxlength="16" required>
                    </div>

                    <div class="mb-3">
                        <label for="full_name_on_ktp" class="form-label fw-semibold small">Full Name on KTP</label>
                        <input type="text" id="full_name_on_ktp" name="full_name_on_ktp" value="{{ old('full_name_on_ktp', auth()->user()->name) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="ktp_photo" class="form-label fw-semibold small">KTP Photo (JPG/PNG, max 2MB)</label>
                        <input type="file" id="ktp_photo" name="ktp_photo" class="form-control" accept="image/jpeg,image/png" required>
                    </div>

                    <div class="mb-4">
                        <label for="selfie_photo" class="form-label fw-semibold small">Selfie with KTP (Optional, JPG/PNG, max 2MB)</label>
                        <input type="file" id="selfie_photo" name="selfie_photo" class="form-control" accept="image/jpeg,image/png">
                    </div>

                    <button type="submit" class="btn btn-uno-primary">Submit for Verification</button>
                </form>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="uno-card p-4">
            <h6 class="fw-bold mb-3">Verification Status</h6>
            @if ($latestVerification)
                <div class="mb-2">
                    <span class="small text-muted">Status:</span>
                    <x-status-badge :status="$latestVerification->status" />
                </div>
                <div class="small text-muted mb-2">
                    Submitted: {{ $latestVerification->created_at->format('d M Y, H:i') }}
                </div>
                <a href="{{ route('verification.document', ['verification' => $latestVerification->id, 'type' => 'ktp']) }}" target="_blank" class="btn btn-sm btn-uno-outline mt-2">
                    <i class="bi bi-file-earmark-lock me-1"></i> View Uploaded KTP
                </a>
            @else
                <p class="small text-muted mb-0">You have not submitted a KTP verification yet.</p>
            @endif
        </div>
    </div>
</div>
@if ($verificationLayout === 'layouts.renter')
</div>
@endif
@endsection
