@extends('layouts.renter')

@section('title', 'Activity History - U.N.O Marketplace')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
            <div class="uno-eyebrow mb-1">ACCOUNT TIMELINE</div>
            <h1 class="uno-display-lg mb-0">My Activity History</h1>
        </div>
        <a href="{{ route('renter.profile.index') }}" class="btn btn-uno-outline btn-sm">Back to Profile</a>
    </div>

    @if ($logs->isEmpty())
        <x-empty-state lucide="history" title="No activity yet" message="Your rentals, wishlist saves, and verification updates will appear here.">
            <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm">Explore Items</a>
        </x-empty-state>
    @else
        <div class="uno-card p-3 p-md-4">
            <div class="d-flex flex-column gap-3">
                @foreach ($logs as $log)
                    <div class="d-flex align-items-start gap-3 p-3 rounded-4 border"
                        style="border-color: var(--uno-border) !important; background: var(--uno-cream-soft);">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                            style="width: 36px; height: 36px; background: var(--uno-rose-soft); color: var(--uno-oxblood);">
                            <i data-lucide="activity" style="width: 16px; height: 16px;" aria-hidden="true"></i>
                        </span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                <span class="badge rounded-pill px-2 py-1"
                                    style="background: var(--uno-white); color: var(--uno-oxblood); border: 1px solid var(--uno-border); font-size: 0.72rem;">
                                    {{ str_replace(['_', '.'], ' ', ucfirst($log->action)) }}
                                </span>
                                <span class="small text-uno-muted">{{ $log->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="small text-dark">{{ $log->description }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="mt-4">{{ $logs->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
