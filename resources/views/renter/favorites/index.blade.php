@extends('layouts.renter')

@section('title', 'Favorites – U.N.O')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
    <div>
        <div class="uno-eyebrow mb-1">SAVED ITEMS</div>
        <h1 class="uno-display-lg mb-0">My Favorites</h1>
    </div>
    <a href="{{ route('explore') }}" class="btn btn-uno-outline btn-sm">Explore Marketplace</a>
</div>

@if ($favorites->isEmpty())
    <x-empty-state lucide="heart" title="No favorites yet" message="Save items you like while exploring the marketplace.">
        <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm">Explore Items</a>
    </x-empty-state>
@else
    <div class="row g-4">
        @foreach ($favorites as $fav)
            @if ($fav->item)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="d-flex flex-column h-100 gap-2">
                        <x-product-card :item="$fav->item" :favorited="true" />
                        <form action="{{ route('renter.favorites.toggle', $fav->item) }}" method="POST" class="d-grid">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">Remove Favorite</button>
                        </form>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
    <div class="mt-4">{{ $favorites->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
