@extends('layouts.renter')

@section('title', 'My Reviews – U.N.O')

@section('content')
<h4 class="fw-bold mb-4">My Reviews</h4>

@if ($reviews->isEmpty())
    <x-empty-state icon="bi-star" title="No reviews yet" message="You can submit a review after completing a rental booking." />
@else
    <div class="row g-3">
        @foreach ($reviews as $review)
            <div class="col-md-6">
                <div class="uno-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="fw-bold mb-0">{{ $review->item?->title ?? 'Deleted Item' }}</h6>
                            <div class="small text-muted">{{ $review->created_at->format('d M Y') }}</div>
                        </div>
                        <span class="text-warning">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </span>
                    </div>
                    <p class="small text-muted mb-0">{{ $review->comment }}</p>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-3">{{ $reviews->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
