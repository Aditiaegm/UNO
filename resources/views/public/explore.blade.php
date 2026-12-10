@extends(auth()->check() && auth()->user()->isRenter() && session('active_mode', 'renter') !== 'owner' ? 'layouts.renter' : 'layouts.public')

@section('title', 'Explore Items – U.N.O')
@section('page-title', 'Explore Items')

@section('content')
<div class="container py-4">
    <div class="uno-card p-4 mb-4">
        <div class="row align-items-end g-3 mb-3">
            <div class="col-lg-7">
                <div class="uno-eyebrow mb-1">MARKETPLACE CATALOG</div>
                <h1 class="uno-display-lg mb-0">Explore Rental Items</h1>
            </div>
            <div class="col-lg-5 text-lg-end">
                <span class="badge rounded-pill px-3 py-2 bg-uno-primary border" style="border-color: rgba(31,31,31,0.14) !important;">
                    {{ $items->total() }} items matching your criteria
                </span>
            </div>
        </div>

        <div class="mb-3">
            <x-search-bar />
        </div>

        <x-category-nav :categories="$categories" :active-slug="request('category')" />
    </div>

    <div class="row g-4">
        {{-- Glass Filter Sidebar --}}
        <div class="col-lg-3">
            <div class="uno-card p-3 p-md-4 sticky-lg-top" style="top: 90px; z-index: 10;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="uno-subhead text-uppercase mb-0">Refine Search</h6>
                    <a href="{{ route('explore') }}" class="small text-uno-muted text-decoration-none">Reset</a>
                </div>

                <form action="{{ route('explore') }}" method="GET">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Keyword</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Camera, drill, bike...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">City / Location</label>
                        <input type="text" name="city" value="{{ request('city') }}" class="form-control form-control-sm" placeholder="e.g. Jakarta, Bandung">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Condition</label>
                        <select name="condition" class="form-select form-select-sm">
                            <option value="">Any Condition</option>
                            <option value="new" {{ request('condition') === 'new' ? 'selected' : '' }}>New</option>
                            <option value="like_new" {{ request('condition') === 'like_new' ? 'selected' : '' }}>Like New</option>
                            <option value="good" {{ request('condition') === 'good' ? 'selected' : '' }}>Good</option>
                            <option value="fair" {{ request('condition') === 'fair' ? 'selected' : '' }}>Fair</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Availability</label>
                        <select name="availability" class="form-select form-select-sm">
                            <option value="available" {{ request('availability', 'available') === 'available' ? 'selected' : '' }}>Available Now</option>
                            <option value="all" {{ request('availability') === 'all' ? 'selected' : '' }}>Show All Listed</option>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Min Price</label>
                            <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control form-control-sm" placeholder="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Max Price</label>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control form-control-sm" placeholder="500000">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Sort By</label>
                        <select name="sort" class="form-select form-select-sm">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Newest Listed</option>
                            <option value="highest_rated" {{ request('sort') === 'highest_rated' ? 'selected' : '' }}>Highest Rated</option>
                            <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Viewed</option>
                            <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-uno-primary w-100 btn-sm">Apply Filters</button>
                </form>
            </div>
        </div>

        {{-- Product Grid --}}
        <div class="col-lg-9">
            @if ($items->isEmpty())
                <x-empty-state lucide="search-x" title="No matching items found" message="Try adjusting your filters or clearing search terms to browse all items.">
                    <a href="{{ route('explore') }}" class="btn btn-uno-outline btn-sm">Clear Filters</a>
                </x-empty-state>
            @else
                <div class="row g-4">
                    @foreach ($items as $item)
                        <div class="col-sm-6 col-md-4">
                            <x-product-card :item="$item" :favorited="in_array($item->id, $favoriteIds ?? [])" />
                        </div>
                    @endforeach
                </div>

                <div class="mt-5">
                    {{ $items->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
