@extends('layouts.auth')

@section('title', 'Reset Password – U.N.O')
@section('subtitle', 'Choose a new password')

@section('content')
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">New Password</label>
            <input type="password" id="password" name="password" class="form-control" required autofocus>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold small">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-uno-primary w-100">Reset Password</button>
    </form>
@endsection
