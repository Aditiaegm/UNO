@extends('layouts.admin')

@section('title', 'Review Moderation – U.N.O')
@section('page-title', 'Review Moderation')

@section('content')
@if ($reviews->isEmpty())
    <x-empty-state lucide="star" title="No reviews yet" message="User reviews will appear here for moderation." />
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Reviewer</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Date</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reviews as $review)
                        <tr>
                            <td class="fw-semibold">{{ $review->item->title ?? '-' }}</td>
                            <td>{{ $review->reviewer->name }}</td>
                            <td><span class="badge bg-uno-primary border border-dark">★ {{ $review->rating }}/5</span></td>
                            <td class="small text-uno-muted">{{ Str::limit($review->comment, 60) }}</td>
                            <td class="small text-uno-muted">{{ $review->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="Remove this review?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $reviews->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
