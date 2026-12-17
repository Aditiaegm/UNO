@extends('layouts.auth')

@section('title', 'Join U.N.O – Create Account')

@section('full_layout')
<div class="container-fluid min-vh-100 p-0">
    <div class="row g-0 min-vh-100">
        {{-- Left Oxblood Editorial Brand Panel --}}
        <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between uno-oxblood-panel rounded-0 border-0 p-5">
            <div>
                <a href="{{ route('home') }}" class="uno-brand text-white" aria-label="U.N.O Home">
                    <x-uno-logo variant="horizontal" size="md" theme="dark" :animated="true" />
                </a>
            </div>

            <div class="my-auto py-4">
                <div class="uno-eyebrow-rose mb-3">JOIN THE COMMUNITY</div>
                <h1 class="uno-display-xl text-white mb-4">
                    Access More,<br>
                    <span class="px-3 py-1 rounded-3 d-inline-block mt-2" style="background-color: var(--uno-rose); color: var(--uno-oxblood);">Own Less.</span>
                </h1>
                <p class="small mb-4" style="max-width: 390px; color: rgba(242, 234, 223, 0.78);">
                    Start renting verified items immediately. Whenever you are ready to list your belongings, activate Owner mode from the same account.
                </p>

                @if ($showcaseItem)
                    <div class="uno-card overflow-hidden border-0" style="max-width: 390px;">
                        <img src="{{ $showcaseItem->displayImageUrl() }}"
                             alt="{{ $showcaseItem->title }}" class="w-100 object-fit-cover" style="height: 190px;">
                    </div>
                @endif
            </div>

            <div class="small" style="color: rgba(242, 234, 223, 0.65);">
                Direct agreements &bull; KTP-verified community.
            </div>
        </div>

        {{-- Right Register Form --}}
        <div class="col-lg-7 d-flex align-items-center justify-content-center bg-uno-cream p-4 p-md-5">
            <div class="w-100" style="max-width: 490px;">
                <div class="mb-4 d-lg-none">
                    <a href="{{ route('home') }}" class="uno-brand" aria-label="U.N.O Home">
                        <x-uno-logo variant="horizontal" size="sm" theme="light" />
                    </a>
                </div>

                <div class="uno-eyebrow mb-1">CREATE ACCOUNT</div>
                <h2 class="uno-display-lg mb-4">Join U.N.O</h2>

                <x-alert />

                <form method="POST" action="{{ route('register.post') }}" class="uno-card p-4 p-md-5" data-submit-loading>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="0812...">
                        </div>
                        <div class="col-md-6">
                            <label for="city" class="form-label">City</label>
                            <input type="text" id="city" name="city" value="{{ old('city') }}" class="form-control" placeholder="Karawang">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" id="password" name="password" class="form-control" required>
                                <button type="button" class="btn btn-uno-outline px-2" data-toggle-password="password" aria-label="Show password">
                                    <i data-lucide="eye" style="width: 15px; height: 15px;"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                                <button type="button" class="btn btn-uno-outline px-2" data-toggle-password="password_confirmation" aria-label="Show password">
                                    <i data-lucide="eye" style="width: 15px; height: 15px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="terms_accepted" id="termsAccepted" value="1" required>
                        <label class="form-check-label small text-uno-muted" for="termsAccepted">
                            I agree to the U.N.O Terms &amp; Conditions and understand that rentals are agreed directly between Owners and Renters.
                        </label>
                    </div>

                    <button type="submit" class="btn btn-uno-primary w-100 mb-3">Create Account</button>

                    <div class="text-center small text-uno-muted">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-uno-wine fw-semibold text-decoration-none">Sign In</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
