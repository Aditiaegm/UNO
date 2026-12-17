@extends(auth()->check() && auth()->user()->isRenter() && session('active_mode', 'renter') !== 'owner' ? 'layouts.renter' : 'layouts.public')

@section('title', 'Explore Items - U.N.O Marketplace')
@section('page-title', 'Explore Items')

@section('content')
@php
    $hasAdvancedFilters = request()->filled('radius')
        || request()->filled('condition')
        || request()->filled('min_price')
        || request()->filled('max_price')
        || request('availability', 'available') !== 'available';
@endphp

<div class="container py-4 py-lg-5">
    {{-- Marketplace Header & Search Shell --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <div class="uno-eyebrow mb-1">DISCOVER RENTALS &bull; {{ strtoupper(config('marketplace.default_location.name', 'KARAWANG')) }} FIRST</div>
            <h1 class="uno-display-lg mb-1">Explore Items</h1>
            <p class="small text-uno-muted mb-0">
                Real marketplace listings prioritizing {{ config('marketplace.default_location.name', 'Karawang') }} and surrounding pickup areas.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <span class="badge rounded-pill px-3 py-2" style="background-color: var(--uno-rose-soft); color: var(--uno-oxblood); border: 1px solid rgba(118,47,62,0.20);">
                {{ $items->total() }} {{ \Illuminate\Support\Str::plural('item', $items->total()) }} available
            </span>
            <a href="{{ route('maps.index', request()->only(['q', 'category', 'city', 'radius'])) }}" class="btn btn-uno-oxblood btn-sm">
                <i data-lucide="map-pin" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                <span>Maps View</span>
            </a>
        </div>
    </div>

    {{-- Top Unified Search + Filters Bar (Airbnb-inspired Horizontal Discovery) --}}
    <form action="{{ route('explore') }}" method="GET" class="uno-card p-3 p-md-4 mb-4">
        @if (request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif

        <div class="row g-2 align-items-center">
            <div class="col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-uno-muted">
                        <i data-lucide="search" style="width: 16px; height: 16px;" aria-hidden="true"></i>
                    </span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0"
                        placeholder="Search cameras, laptops, drills, tents...">
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-uno-muted">
                        <i data-lucide="map-pin" style="width: 16px; height: 16px;" aria-hidden="true"></i>
                    </span>
                    <input type="text" name="city" value="{{ request('city') }}" class="form-control border-start-0"
                        placeholder="Area or city (e.g. Karawang Barat)">
                </div>
            </div>

            <div class="col-md-6 col-lg-2">
                <select name="sort" class="form-select" aria-label="Sort results">
                    <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Newest Listed</option>
                    <option value="highest_rated" {{ request('sort') === 'highest_rated' ? 'selected' : '' }}>Highest Rated</option>
                    <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Popular</option>
                    <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
            </div>

            <div class="col-lg-3 d-flex gap-2">
                <button class="btn btn-uno-outline flex-grow-1" type="button" data-bs-toggle="collapse"
                    data-bs-target="#unoExploreMoreFilters" aria-expanded="{{ $hasAdvancedFilters ? 'true' : 'false' }}"
                    aria-controls="unoExploreMoreFilters">
                    <i data-lucide="sliders-horizontal" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                    <span>Filters</span>
                </button>
                <button type="submit" class="btn btn-uno-primary px-4">Apply</button>
            </div>
        </div>

        <div class="collapse {{ $hasAdvancedFilters ? 'show' : '' }} mt-3 pt-3 border-top" id="unoExploreMoreFilters"
            style="border-color: var(--uno-border) !important;">
            <div class="row g-3 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label">Distance from {{ config('marketplace.default_location.name') }}</label>
                    <select name="radius" class="form-select form-select-sm">
                        <option value="">All Areas ({{ config('marketplace.default_location.name') }} First)</option>
                        @foreach (config('marketplace.radius_options', [5, 10, 25, 50, 100]) as $km)
                            <option value="{{ $km }}" @selected((string) request('radius') === (string) $km)>Within {{ $km }} km</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Condition</label>
                    <select name="condition" class="form-select form-select-sm">
                        <option value="">Any Condition</option>
                        <option value="new" {{ request('condition') === 'new' ? 'selected' : '' }}>New</option>
                        <option value="like_new" {{ request('condition') === 'like_new' ? 'selected' : '' }}>Like New</option>
                        <option value="good" {{ request('condition') === 'good' ? 'selected' : '' }}>Good</option>
                        <option value="fair" {{ request('condition') === 'fair' ? 'selected' : '' }}>Fair</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Availability</label>
                    <select name="availability" class="form-select form-select-sm">
                        <option value="available" {{ request('availability', 'available') === 'available' ? 'selected' : '' }}>Available Now</option>
                        <option value="all" {{ request('availability') === 'all' ? 'selected' : '' }}>Show All Listed</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Min Price (Rp)</label>
                    <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control form-control-sm" placeholder="0">
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label">Max Price (Rp)</label>
                    <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control form-control-sm" placeholder="500000">
                </div>

                <div class="col-6 col-md-1 text-md-end">
                    <a href="{{ route('explore') }}" class="small fw-semibold text-uno-wine text-decoration-none">Reset</a>
                </div>
            </div>
        </div>
    </form>

    {{-- Horizontal Category Filter Pills --}}
    <div class="mb-4">
        <x-category-nav :categories="$categories" :active-slug="request('category')" />
    </div>

    {{-- Active Filters Summary --}}
    @if (request()->anyFilled(['q', 'category', 'city', 'radius', 'condition', 'min_price', 'max_price']) || request('availability', 'available') === 'all')
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
            <span class="small text-uno-muted me-1">Active filters:</span>
            @if (request()->filled('q'))
                <span class="uno-filter-chip active">Search: "{{ request('q') }}"</span>
            @endif
            @if (request()->filled('city'))
                <span class="uno-filter-chip active">Location: {{ request('city') }}</span>
            @endif
            @if (request()->filled('radius'))
                <span class="uno-filter-chip active">Within {{ request('radius') }} km</span>
            @endif
            @if (request()->filled('condition'))
                <span class="uno-filter-chip active">Condition: {{ ucfirst(str_replace('_', ' ', request('condition'))) }}</span>
            @endif
            @if (request()->filled('min_price') || request()->filled('max_price'))
                <span class="uno-filter-chip active">
                    Price: Rp {{ number_format((float) request('min_price', 0), 0, ',', '.') }} - Rp {{ request()->filled('max_price') ? number_format((float) request('max_price'), 0, ',', '.') : 'Any' }}
                </span>
            @endif
            <a href="{{ route('explore') }}" class="small fw-semibold text-uno-wine text-decoration-none ms-1">Clear all</a>
        </div>
    @endif

    {{-- Spacious Full-Width Product Grid --}}
    @if ($items->isEmpty())
        <x-empty-state lucide="search-x" title="No matching items found" message="Try broadening your distance radius, changing price bounds, or clearing filters to explore available gear.">
            <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm">Show All Available Items</a>
        </x-empty-state>
    @else
        <div class="row g-4">
            @foreach ($items as $item)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <x-product-card :item="$item" :favorited="in_array($item->id, $favoriteIds ?? [])" :tall="true" />
                </div>
            @endforeach
        </div>

        <div class="mt-5">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
