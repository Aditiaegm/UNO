@extends('layouts.owner')

@section('title', 'Item Reviews – U.N.O')
@section('page-title', 'Renter Reviews')

@section('content')
@if ($reviews->isEmpty())
    <x-empty-state lucide="star" title="No reviews yet" message="Reviews submitted by Renters after completed bookings will appear here." />
@else
    <div class="row g-3">
        @foreach ($reviews as $review)
            <div class="col-md-6">
                <div class="uno-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="fw-semibold mb-0">{{ $review->item->title ?? 'Item' }}</h6>
                            <div class="small text-uno-muted">By {{ $review->reviewer->name }} &bull; {{ $review->created_at->format('d M Y') }}</div>
                        </div>
                        <span class="badge bg-uno-primary border border-dark">★ {{ $review->rating }}/5</span>
                    </div>
                    <p class="small text-uno-muted mb-0">{{ $review->comment }}</p>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $reviews->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
