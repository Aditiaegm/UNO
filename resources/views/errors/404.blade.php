@extends('layouts.public')

@section('title', '404 Page Not Found – U.N.O')

@section('content')
<section class="py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="uno-card p-5 text-center">
                    <span class="badge rounded-pill px-3 py-2 mb-3 fw-bold small" style="background: var(--uno-rose-soft); color: var(--uno-oxblood); border: 1px solid var(--uno-rose);">
                        ERROR 404
                    </span>
                    <h1 class="uno-display-xl mb-3">Page Not Found</h1>
                    <p class="text-uno-muted mb-4 mx-auto" style="max-width: 440px;">
                        The page you are looking for may have been moved, removed, or is not available for your current role.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-uno-primary">Go to Dashboard</a>
                        @endauth
                        <a href="{{ route('explore') }}" class="btn btn-uno-outline">Explore Marketplace</a>
                        <a href="{{ route('home') }}" class="btn btn-uno-outline">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
