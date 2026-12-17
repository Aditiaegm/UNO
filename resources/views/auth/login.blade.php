@extends('layouts.auth')

@section('title', 'Sign In – U.N.O')

@section('full_layout')
<div class="container-fluid min-vh-100 p-0">
    <div class="row g-0 min-vh-100">
        {{-- Left Oxblood Editorial Brand Panel --}}
        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between uno-oxblood-panel rounded-0 border-0 p-5">
            <div>
                <a href="{{ route('home') }}" class="uno-brand text-white" aria-label="U.N.O Home">
                    <x-uno-logo variant="horizontal" size="md" theme="dark" :animated="true" />
                </a>
            </div>

            <div class="my-auto py-4">
                <div class="uno-eyebrow-rose mb-3">USE NOT OWN</div>
                <h1 class="uno-display-xl text-white mb-4">
                    Instead of buying it,<br>
                    <span class="px-3 py-1 rounded-3 d-inline-block mt-2" style="background-color: var(--uno-rose); color: var(--uno-oxblood);">just use it.</span>
                </h1>
                <p class="small mb-4" style="max-width: 430px; color: rgba(242, 234, 223, 0.78);">
                    Switch seamlessly between Renter and Owner modes from one verified account with interactive maps and private KTP assurance.
                </p>

                @if ($showcaseItem)
                    <div class="uno-card overflow-hidden border-0 mt-4" style="max-width: 440px;">
                        <img src="{{ $showcaseItem->displayImageUrl() }}"
                             alt="{{ $showcaseItem->title }}" class="w-100 object-fit-cover" style="height: 210px;">
                        <div class="p-3 bg-white text-uno-primary d-flex justify-content-between align-items-center">
                            <span class="fw-bold small">{{ $showcaseItem->title }}</span>
                            <x-price-display :amount="$showcaseItem->price_per_day" size="sm" />
                        </div>
                    </div>
                @endif
            </div>

            <div class="small" style="color: rgba(242, 234, 223, 0.65);">
                &copy; {{ date('Y') }} U.N.O: Use Not Own. Oxblood &amp; Cream Editorial System.
            </div>
        </div>

        {{-- Right Warm Cream Form Area --}}
        <div class="col-lg-6 d-flex align-items-center justify-content-center bg-uno-cream p-4 p-md-5">
            <div class="w-100" style="max-width: 430px;">
                <div class="mb-4 d-lg-none">
                    <a href="{{ route('home') }}" class="uno-brand" aria-label="U.N.O Home">
                        <x-uno-logo variant="horizontal" size="sm" theme="light" />
                    </a>
                </div>

                <div class="uno-eyebrow mb-1">WELCOME BACK</div>
                <h2 class="uno-display-lg mb-4">Sign In to U.N.O</h2>

                <x-alert />

                <form method="POST" action="{{ route('login.post') }}" class="uno-card p-4 p-md-5" data-submit-loading>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label">Password</label>
                            <a href="{{ route('password.request') }}" class="small text-uno-wine fw-semibold text-decoration-none">Forgot password?</a>
                        </div>
                        <div class="input-group">
                            <input type="password" id="password" name="password" class="form-control" required>
                            <button type="button" class="btn btn-uno-outline px-3" data-toggle-password="password" aria-label="Show password">
                                <i data-lucide="eye" style="width: 16px; height: 16px;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Keep me signed in</label>
                    </div>

                    <button type="submit" class="btn btn-uno-primary w-100 mb-3">Sign In</button>

                    <div class="text-center small text-uno-muted">
                        New to U.N.O?
                        <a href="{{ route('register') }}" class="text-uno-wine fw-semibold text-decoration-none">Create an account</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
