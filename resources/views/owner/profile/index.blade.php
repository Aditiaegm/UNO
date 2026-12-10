@extends('layouts.owner')

@section('title', 'Owner Profile – U.N.O')
@section('page-title', 'Owner Profile')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="uno-card p-4">
            <h5 class="uno-subhead text-uppercase mb-3">Profile Details</h5>
            <form method="POST" action="{{ route('owner.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Full / Store Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->profile->phone ?? '') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" name="city" value="{{ old('city', $user->profile->city ?? '') }}" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pickup Address</label>
                    <textarea name="address" rows="2" class="form-control">{{ old('address', $user->profile->address ?? '') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Bio</label>
                    <textarea name="bio" rows="2" class="form-control">{{ old('bio', $user->profile->bio ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn btn-uno-primary">Save Profile</button>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="uno-card p-4">
            <h6 class="uno-subhead text-uppercase mb-2">Verification &amp; Dual Role</h6>
            <p class="small text-uno-muted mb-3">
                KTP Status:
                @if ($user->is_verified)
                    <span class="badge text-white" style="background-color: #3C8D5A;">Verified</span>
                @else
                    <span class="badge bg-uno-primary border border-dark">Unverified</span>
                @endif
            </p>
            <a href="{{ route('verification.index') }}" class="btn btn-sm btn-uno-outline">Manage KTP Verification</a>
        </div>
    </div>
</div>
@endsection
