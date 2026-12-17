@extends(auth()->check() && auth()->user()->isRenter() && session('active_mode', 'renter') !== 'owner' ? 'layouts.renter' : 'layouts.public')

@section('title', 'U.N.O Maps – Nearby Rental Explorer')
@section('page-title', 'U.N.O Maps')

@section('content')
@php
    $defaultLoc = config('marketplace.default_location');
    $radiusOptions = config('marketplace.radius_options', [1, 5, 10, 25, 50, 100]);
    $defaultRadius = (int) ($defaultLoc['radius_km'] ?? 25);
@endphp

<div class="container py-3 py-lg-4"
     id="unoMapsExploreRoot"
     data-focus-id="{{ $focusItem?->id ?? '' }}"
     data-focus-lat="{{ $focusItem?->latitude ?? '' }}"
     data-focus-lng="{{ $focusItem?->longitude ?? '' }}"
     data-default-lat="{{ $defaultLoc['latitude'] }}"
     data-default-lng="{{ $defaultLoc['longitude'] }}"
     data-default-zoom="{{ $defaultLoc['zoom'] }}"
     data-default-radius="{{ $defaultRadius }}"
     data-default-city="{{ $defaultLoc['name'] }}">

    {{-- Header + Search & Map Filters --}}
    <div class="uno-card p-3 p-lg-4 mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
            <div>
                <div class="uno-eyebrow mb-1">EXPLORE / U.N.O MAPS &bull; {{ strtoupper($defaultLoc['region']) }}</div>
                <h1 class="uno-display-lg mb-0">Find Rental Gear Near {{ $defaultLoc['name'] }}</h1>
                <p class="small text-uno-muted mb-0 mt-1">Initial listings center on {{ $defaultLoc['name'] }} ({{ $defaultRadius }} km radius). Seeded items use demo Karawang public hubs; expand radius or search any city manually.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span id="unoMapsCount" class="badge rounded-pill px-3 py-2" style="background-color: var(--uno-rose-soft); color: var(--uno-oxblood); border: 1px solid rgba(118,47,62,0.22);">
                    Loading items...
                </span>
                <button type="button" id="unoMapsLocateBtn" class="btn btn-uno-oxblood btn-sm">
                    <i data-lucide="locate-fixed" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                    <span>Use My Location</span>
                </button>
                <a href="{{ route('explore') }}" class="btn btn-uno-outline btn-sm">
                    <i data-lucide="grid" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                    <span>List Catalog</span>
                </a>
            </div>
        </div>

        <form id="unoMapsFilterForm" class="row g-2 align-items-end">
            <div class="col-md-4 col-lg-3">
                <label for="mapKeyword" class="form-label mb-1">Search Name, Category, or Area</label>
                <input type="text" id="mapKeyword" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Camera, Klari, Cikampek, Bandung...">
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label for="mapCategory" class="form-label mb-1">Category</label>
                <select id="mapCategory" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label for="mapRadius" class="form-label mb-1">Radius (km)</label>
                <select id="mapRadius" class="form-select form-select-sm">
                    @foreach ($radiusOptions as $km)
                        <option value="{{ $km }}" @selected($km === $defaultRadius)>
                            Within {{ $km }} km{{ $km === $defaultRadius ? ' (' . $defaultLoc['name'] . ')' : '' }}
                        </option>
                    @endforeach
                    <option value="">Any distance (All cities)</option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-1">
                <label for="mapMinPrice" class="form-label mb-1">Min Rp</label>
                <input type="number" id="mapMinPrice" class="form-control form-control-sm" min="0" placeholder="0">
            </div>

            <div class="col-6 col-md-3 col-lg-1">
                <label for="mapMaxPrice" class="form-label mb-1">Max Rp</label>
                <input type="number" id="mapMaxPrice" class="form-control form-control-sm" min="0" placeholder="Max">
            </div>

            <div class="col-6 col-md-3 col-lg-1">
                <label for="mapAvailability" class="form-label mb-1">Status</label>
                <select id="mapAvailability" class="form-select form-select-sm">
                    <option value="available" selected>Available</option>
                    <option value="all">All</option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-uno-primary btn-sm flex-grow-1">Search</button>
                <button type="button" id="unoMapsResetBtn" class="btn btn-uno-outline btn-sm" title="Reset all filters">Reset</button>
            </div>
        </form>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-2 border-top" style="border-color: rgba(31,31,31,0.08) !important;">
            <div class="form-check form-switch m-0 small">
                <input class="form-check-input" type="checkbox" id="unoMapsSyncBounds" checked>
                <label class="form-check-label text-uno-muted" for="unoMapsSyncBounds">
                    Update visible listings automatically when dragging or zooming the map
                </label>
            </div>

            <div class="d-flex d-lg-none gap-2">
                <button type="button" id="unoMobileViewMap" class="btn btn-uno-primary btn-sm">Map View</button>
                <button type="button" id="unoMobileViewList" class="btn btn-uno-outline btn-sm">List View</button>
            </div>
        </div>
    </div>

    <div id="unoMapsStateBanner" class="d-none" role="status"></div>

    {{-- Desktop 67% Map / 33% Listings Split; Responsive Toggle on Mobile --}}
    <div class="row g-3 align-items-stretch">
        <div class="col-lg-8" id="unoMapsMapCol">
            <div class="uno-card p-2 h-100">
                <div id="unoMapCanvas"
                     aria-label="Interactive OpenStreetMap showing U.N.O rental listings"
                     style="height: 68vh; min-height: 480px; border-radius: 14px; overflow: hidden; background: var(--uno-cream); z-index: 1;"></div>
            </div>
        </div>

        <div class="col-lg-4 d-none d-lg-block" id="unoMapsListCol">
            <div class="uno-card p-3 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="uno-subhead mb-0">Listings on Map</h6>
                    <span class="small text-uno-muted">Click an item to locate</span>
                </div>
                <div id="unoMapsList" class="overflow-auto pe-1" style="max-height: 62vh; min-height: 360px;">
                    <div class="p-4 text-center small text-uno-muted">Loading nearby listings...</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if (file_exists(public_path('build/manifest.json')))
    @vite(['resources/js/uno-maps.js'])
@endif
@endpush
