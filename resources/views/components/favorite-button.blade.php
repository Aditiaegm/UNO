@props(['item', 'favorited' => false, 'fullWidth' => false])

<button type="button"
    class="btn {{ $fullWidth ? 'btn-uno-outline bg-white w-100 py-2' : 'btn-sm' }} uno-fav-btn d-inline-flex align-items-center justify-content-center gap-2"
    data-url="{{ route('renter.favorites.toggle', $item) }}"
    title="Toggle Favorite"
    style="{{ $fullWidth ? 'border-radius: 12px;' : 'border-radius: 999px; width: 34px; height: 34px; background: rgba(255,255,255,0.82); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.92); box-shadow: 0 4px 12px rgba(31,31,31,0.08);' }}">
    <i class="bi {{ $favorited ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
    @if ($fullWidth)
        <span class="fav-label">{{ $favorited ? 'Favorited' : 'Add to Favorites' }}</span>
    @endif
</button>
