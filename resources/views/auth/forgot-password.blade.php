@extends('layouts.auth')

@section('title', 'Forgot Password – U.N.O')
@section('subtitle', 'Reset your account password')

@section('content')
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <p class="small text-muted mb-3">
            Enter your registered email address and we will send you a password reset link.
        </p>

        <div class="mb-4">
            <label for="email" class="form-label fw-semibold small">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
        </div>

        <button type="submit" class="btn btn-uno-primary w-100 mb-3" data-submit-loading="Sending link...">Send Reset Link</button>

        <div class="text-center small">
            <a href="{{ route('login') }}" class="text-uno-wine fw-semibold text-decoration-none">Back to Login</a>
        </div>
    </form>
@endsection
