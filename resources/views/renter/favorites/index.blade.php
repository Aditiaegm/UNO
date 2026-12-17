@extends('layouts.renter')

@section('title', 'Wishlist - U.N.O Marketplace')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
        <div>
            <div class="uno-eyebrow mb-1">SAVED GEAR</div>
            <h1 class="uno-display-lg mb-1">My Wishlist</h1>
            <p class="small text-uno-muted mb-0">Items you bookmarked while exploring U.N.O. Tap the heart icon on any item to update your list.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-2" id="unoWishlistCountBadge"
                style="background-color: var(--uno-rose-soft); color: var(--uno-oxblood); border: 1px solid rgba(118,47,62,0.20);">
                {{ $favorites->total() }} {{ \Illuminate\Support\Str::plural('saved item', $favorites->total()) }}
            </span>
            <a href="{{ route('explore') }}" class="btn btn-uno-outline btn-sm">Explore More</a>
        </div>
    </div>

    @if ($favorites->isEmpty())
        <x-empty-state lucide="heart" title="Your wishlist is empty" message="Tap the heart on items you love to save them here for your next rental.">
            <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm">Explore Items</a>
        </x-empty-state>
    @else
        <div class="row g-4" id="unoWishlistGrid">
            @foreach ($favorites as $fav)
                @if ($fav->item)
                    <div class="col-sm-6 col-md-4 col-lg-3 uno-wishlist-col">
                        <x-product-card :item="$fav->item" :favorited="true" :tall="true" />
                    </div>
                @endif
            @endforeach
        </div>
        <div class="mt-5">{{ $favorites->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('uno:favorite-toggled', (event) => {
    if (event.detail && event.detail.favorited === false) {
        const cardCol = event.target.closest('.uno-wishlist-col');
        if (cardCol) {
            cardCol.style.transition = 'opacity 0.22s ease, transform 0.22s ease';
            cardCol.style.opacity = '0';
            cardCol.style.transform = 'scale(0.96)';
            setTimeout(() => {
                cardCol.remove();
                const remaining = document.querySelectorAll('#unoWishlistGrid .uno-wishlist-col').length;
                const badge = document.getElementById('unoWishlistCountBadge');
                if (badge) {
                    badge.textContent = remaining + (remaining === 1 ? ' saved item' : ' saved items');
                }
                if (remaining === 0) {
                    window.location.reload();
                }
            }, 220);
        }
    }
});
</script>
@endpush
@endsection
