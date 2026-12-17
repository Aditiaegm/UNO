@extends('layouts.auth')

@section('title', 'Email Verification – U.N.O')
@section('subtitle', 'Confirm your account email address')

@section('content')
    <div class="text-center mb-3">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle p-3 mb-2" style="background-color: var(--uno-rose-soft); color: var(--uno-oxblood);">
            <i data-lucide="mail-check" style="width: 26px; height: 26px;"></i>
        </div>
        <h4 class="uno-subhead mb-1">Verify Your Email</h4>
        <p class="small text-uno-muted mb-0">
            Account email: <strong>{{ $user->email }}</strong>
        </p>
    </div>

    @if ($user->email_verified_at)
        <div class="alert border-0 small text-center mb-3" style="background-color: var(--uno-success-soft); color: #26634D;">
            Your email was confirmed on {{ $user->email_verified_at->format('d M Y') }}.
        </div>
    @else
        <p class="small text-uno-muted text-center mb-4">
            Confirming your email secures password recovery and rental alerts.
        </p>
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-uno-primary w-100 mb-3">Confirm Email Address</button>
        </form>
    @endif

    <div class="text-center small">
        <a href="{{ route('dashboard') }}" class="text-uno-wine fw-semibold text-decoration-none">Return to Dashboard</a>
    </div>
@endsection
