@extends('layouts.renter')

@section('title', 'My Reviews - U.N.O Marketplace')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
            <div class="uno-eyebrow mb-1">YOUR FEEDBACK</div>
            <h1 class="uno-display-lg mb-0">Reviews You've Written</h1>
        </div>
        <a href="{{ route('renter.bookings.index') }}" class="btn btn-uno-outline btn-sm">View My Rentals</a>
    </div>

    @if ($reviews->isEmpty())
        <x-empty-state lucide="star" title="No reviews yet" message="You can submit a review after completing a rental booking.">
            <a href="{{ route('renter.bookings.index') }}" class="btn btn-uno-primary btn-sm">Check My Rentals</a>
        </x-empty-state>
    @else
        <div class="row g-4">
            @foreach ($reviews as $review)
                <div class="col-md-6">
                    <div class="uno-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h2 class="h6 fw-bold mb-0">{{ $review->item?->title ?? 'Deleted Item' }}</h2>
                                <div class="small text-uno-muted">{{ $review->created_at->format('d M Y') }}</div>
                            </div>
                            <span class="d-inline-flex align-items-center gap-1 fw-bold" style="color: var(--uno-wine);">
                                <i data-lucide="star" style="width: 15px; height: 15px; fill: var(--uno-wine);" aria-hidden="true"></i>
                                <span>{{ $review->rating }}.0</span>
                            </span>
                        </div>
                        <p class="small text-uno-muted mb-0">{{ $review->comment ?: 'Rated without written comment.' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $reviews->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
