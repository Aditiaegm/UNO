@extends('layouts.renter')

@section('title', 'Home - U.N.O Marketplace')

@section('content')
@php
    $firstName = \Illuminate\Support\Str::before(trim(auth()->user()->name), ' ');
    $defaultAreaName = $defaultLocation['name'] ?? 'Karawang';
@endphp

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            {{-- Hero Left: Greeting, Value Proposition & Large Marketplace Search --}}
            <div class="col-lg-6">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3"
                    style="background-color: var(--uno-rose-soft); color: var(--uno-oxblood); border: 1px solid rgba(118, 47, 62, 0.22); font-size: 0.78rem; font-weight: 700;">
                    <i data-lucide="map-pin" style="width: 14px; height: 14px;" aria-hidden="true"></i>
                    <span>{{ $defaultAreaName }} &amp; Surrounding Areas</span>
                </div>

                <p class="small fw-semibold mb-1" style="color: var(--uno-wine);">
                    Welcome back, {{ $firstName }}
                </p>

                <h1 class="uno-display-lg mb-3" style="font-size: clamp(2rem, 3.8vw, 3.15rem); line-height: 1.08;">
                    Find the gear you need, right when you need it.
                </h1>

                <p class="text-uno-muted mb-4" style="max-width: 520px; font-size: 1rem;">
                    Borrow cameras, laptops, tools, camping equipment, and event setups directly from trusted owners around {{ $defaultAreaName }}.
                </p>

                {{-- Large Search Bar --}}
                <form action="{{ route('explore') }}" method="GET" class="uno-marketplace-search-shell mb-3" role="search" aria-label="Search marketplace items">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center px-2">
                                <i data-lucide="search" class="text-uno-muted flex-shrink-0 ms-1" style="width: 18px; height: 18px;" aria-hidden="true"></i>
                                <input type="text" name="q" class="uno-marketplace-search-field" placeholder="Search camera, drone, drill, tent...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center px-2">
                                <i data-lucide="map-pin" class="text-uno-muted flex-shrink-0 ms-1" style="width: 17px; height: 17px;" aria-hidden="true"></i>
                                <input type="text" name="city" value="{{ old('city') }}" class="uno-marketplace-search-field" placeholder="Area (e.g. Karawang Barat)">
                            </div>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-uno-primary px-3" style="border-radius: 14px;">
                                Search
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Helpful Contextual Actions --}}
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                    <a href="{{ route('maps.index') }}" class="uno-filter-chip">
                        <i data-lucide="map" style="width: 14px; height: 14px; color: var(--uno-wine);" aria-hidden="true"></i>
                        <span>Browse on Maps</span>
                    </a>
                    <a href="{{ route('explore', ['radius' => 25]) }}" class="uno-filter-chip">
                        <i data-lucide="compass" style="width: 14px; height: 14px; color: var(--uno-wine);" aria-hidden="true"></i>
                        <span>Within 25 km</span>
                    </a>
                    @if (!auth()->user()->is_verified)
                        <a href="{{ route('verification.index') }}" class="uno-filter-chip"
                            style="background: var(--uno-cream-soft); border-color: rgba(118, 47, 62, 0.35); color: var(--uno-oxblood);">
                            <i data-lucide="shield-alert" style="width: 14px; height: 14px; color: var(--uno-wine);" aria-hidden="true"></i>
                            <span>Verify KTP to Book</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Hero Right: Product Photography Showcase --}}
            <div class="col-lg-6">
                @if ($heroItems->isNotEmpty())
                    @php
                        $leadHero = $heroItems->first();
                        $sideHeroOne = $heroItems->get(1);
                        $sideHeroTwo = $heroItems->get(2);
                    @endphp
                    <div class="row g-3">
                        <div class="col-7">
                            <a href="{{ route('items.show', $leadHero->slug) }}" class="uno-hero-collage-card d-block text-decoration-none" style="height: 356px;">
                                <img src="{{ $leadHero->displayImageUrl() }}" alt="{{ $leadHero->title }}">
                                <div class="position-absolute bottom-0 start-0 end-0 p-3"
                                    style="background: linear-gradient(180deg, transparent 0%, rgba(41, 35, 38, 0.86) 100%); color: #FFFFFF;">
                                    <span class="badge rounded-pill mb-1" style="background: rgba(242, 234, 223, 0.94); color: var(--uno-oxblood); font-size: 0.68rem;">
                                        {{ $leadHero->location_city }}
                                    </span>
                                    <div class="fw-bold small text-white text-truncate">{{ $leadHero->title }}</div>
                                    <div class="small" style="color: #F2EADF; font-size: 0.78rem;">
                                        Rp {{ number_format($leadHero->price_per_day, 0, ',', '.') }} / day
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-5 d-flex flex-column gap-3">
                            @if ($sideHeroOne)
                                <a href="{{ route('items.show', $sideHeroOne->slug) }}" class="uno-hero-collage-card d-block text-decoration-none" style="height: 170px;">
                                    <img src="{{ $sideHeroOne->displayImageUrl() }}" alt="{{ $sideHeroOne->title }}">
                                    <div class="position-absolute bottom-0 start-0 end-0 p-2 px-3"
                                        style="background: linear-gradient(180deg, transparent 0%, rgba(41, 35, 38, 0.86) 100%); color: #FFFFFF;">
                                        <div class="fw-bold text-white text-truncate" style="font-size: 0.8rem;">{{ $sideHeroOne->title }}</div>
                                        <div style="color: #F2EADF; font-size: 0.72rem;">Rp {{ number_format($sideHeroOne->price_per_day, 0, ',', '.') }}/day</div>
                                    </div>
                                </a>
                            @endif
                            @if ($sideHeroTwo)
                                <a href="{{ route('items.show', $sideHeroTwo->slug) }}" class="uno-hero-collage-card d-block text-decoration-none" style="height: 170px;">
                                    <img src="{{ $sideHeroTwo->displayImageUrl() }}" alt="{{ $sideHeroTwo->title }}">
                                    <div class="position-absolute bottom-0 start-0 end-0 p-2 px-3"
                                        style="background: linear-gradient(180deg, transparent 0%, rgba(41, 35, 38, 0.86) 100%); color: #FFFFFF;">
                                        <div class="fw-bold text-white text-truncate" style="font-size: 0.8rem;">{{ $sideHeroTwo->title }}</div>
                                        <div style="color: #F2EADF; font-size: 0.72rem;">Rp {{ number_format($sideHeroTwo->price_per_day, 0, ',', '.') }}/day</div>
                                    </div>
                                </a>
                            @else
                                <a href="{{ route('explore') }}" class="uno-oxblood-panel p-3 d-flex flex-column justify-content-between text-decoration-none" style="height: 170px;">
                                    <span class="uno-eyebrow-rose" style="font-size: 0.68rem;">EXPLORE CATALOG</span>
                                    <div>
                                        <div class="fw-bold text-white mb-1">Browse All Items</div>
                                        <div class="small" style="color: rgba(242, 234, 223, 0.8);">See available rentals near you &rarr;</div>
                                    </div>
                                </a>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="uno-oxblood-panel p-5 text-center">
                        <div class="uno-eyebrow-rose mb-2">USE NOT OWN</div>
                        <h3 class="mb-2">Instead of buying it, just use it.</h3>
                        <p class="small mb-4" style="color: rgba(242, 234, 223, 0.8);">
                            Explore items listed by verified neighbors around {{ $defaultAreaName }}.
                        </p>
                        <a href="{{ route('explore') }}" class="btn btn-uno-rose">Explore Marketplace</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Optional Customer Active Rental Strip (No Tables, No Stat Grids) --}}
@if ($activeBookings->isNotEmpty())
    <section class="pb-5">
        <div class="container">
            <div class="uno-card p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <div class="uno-eyebrow mb-0">YOUR UPCOMING RENTALS</div>
                        <h2 class="h5 fw-bold mb-0">Keep track of active requests</h2>
                    </div>
                    <a href="{{ route('renter.bookings.index') }}" class="small fw-semibold text-uno-wine text-decoration-none">
                        Open My Rentals &rarr;
                    </a>
                </div>
                <div class="row g-3">
                    @foreach ($activeBookings as $booking)
                        <div class="col-md-4">
                            <a href="{{ route('renter.bookings.index') }}" class="d-flex align-items-center gap-3 p-2 rounded-4 text-decoration-none border"
                                style="border-color: var(--uno-border) !important; background: var(--uno-cream-soft); color: var(--uno-charcoal);">
                                @if ($booking->item)
                                    <img src="{{ $booking->item->displayImageUrl() }}" alt="{{ $booking->item->title }}"
                                        class="rounded-3 flex-shrink-0 object-fit-cover" style="width: 58px; height: 58px;">
                                @endif
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-bold small text-truncate">{{ $booking->item->title ?? 'Rental Item' }}</div>
                                    <div class="text-uno-muted" style="font-size: 0.75rem;">
                                        {{ $booking->start_date->format('d M') }} - {{ $booking->end_date->format('d M Y') }}
                                    </div>
                                    <div class="mt-1">
                                        <x-status-badge :status="$booking->status" />
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

{{-- Popular Categories --}}
@if ($categories->isNotEmpty())
    <section class="pb-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 gap-3">
                <div>
                    <div class="uno-eyebrow mb-1">POPULAR CATEGORIES</div>
                    <h2 class="uno-display-lg mb-0" style="font-size: clamp(1.35rem, 2.3vw, 1.85rem);">Browse by Category</h2>
                </div>
                <a href="{{ route('explore') }}" class="small fw-semibold text-uno-wine text-decoration-none flex-shrink-0">
                    All categories &rarr;
                </a>
            </div>

            <div class="row g-3">
                @foreach ($categories as $category)
                    @php
                        $slug = strtolower($category->slug ?? $category->name);
                        $catIcon = match (true) {
                            str_contains($slug, 'photo') || str_contains($slug, 'camera') => 'camera',
                            str_contains($slug, 'electronic') || str_contains($slug, 'laptop') => 'laptop',
                            str_contains($slug, 'tool') || str_contains($slug, 'construct') => 'wrench',
                            str_contains($slug, 'camp') || str_contains($slug, 'outdoor') => 'tent',
                            str_contains($slug, 'sport') || str_contains($slug, 'bike') => 'bike',
                            str_contains($slug, 'house') || str_contains($slug, 'home') || str_contains($slug, 'appliance') => 'lamp',
                            str_contains($slug, 'event') || str_contains($slug, 'party') || str_contains($slug, 'audio') => 'sparkles',
                            default => 'package',
                        };
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('explore', ['category' => $category->slug]) }}" class="uno-cat-tile">
                            <span class="uno-cat-tile-icon">
                                <i data-lucide="{{ $catIcon }}" style="width: 20px; height: 20px;" aria-hidden="true"></i>
                            </span>
                            <div>
                                <div class="fw-bold mb-1" style="font-size: 0.96rem;">{{ $category->name }}</div>
                                <div class="small text-uno-muted" style="font-size: 0.78rem;">
                                    {{ $category->items_count }} {{ \Illuminate\Support\Str::plural('item', $category->items_count) }} available
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Nearby Around Karawang --}}
@if ($nearbyItems->isNotEmpty())
    <section class="pb-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
                <div>
                    <div class="uno-eyebrow mb-1">NEARBY RENTALS</div>
                    <h2 class="uno-display-lg mb-0" style="font-size: clamp(1.35rem, 2.3vw, 1.85rem);">
                        Ready around {{ $defaultAreaName }}
                    </h2>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('maps.index') }}" class="btn btn-uno-outline btn-sm">
                        <i data-lucide="map-pin" style="width: 14px; height: 14px;" aria-hidden="true"></i>
                        <span>Open Maps</span>
                    </a>
                    <a href="{{ route('explore', ['radius' => 25]) }}" class="small fw-semibold text-uno-wine text-decoration-none">
                        View all &rarr;
                    </a>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($nearbyItems as $item)
                    <div class="col-sm-6 col-lg-3">
                        <x-product-card :item="$item" :favorited="in_array($item->id, $favoriteIds)" :tall="true" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Recommended For You --}}
@if ($recommendedItems->isNotEmpty())
    <section class="pb-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 gap-3">
                <div>
                    <div class="uno-eyebrow mb-1">CURATED FOR YOU</div>
                    <h2 class="uno-display-lg mb-0" style="font-size: clamp(1.35rem, 2.3vw, 1.85rem);">Recommended Gear</h2>
                </div>
                <a href="{{ route('explore', ['sort' => 'highest_rated']) }}" class="small fw-semibold text-uno-wine text-decoration-none">
                    Top rated &rarr;
                </a>
            </div>

            <div class="row g-4">
                @foreach ($recommendedItems as $item)
                    <div class="col-sm-6 col-lg-3">
                        <x-product-card :item="$item" :favorited="in_array($item->id, $favoriteIds)" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Recently Added --}}
@if ($recentItems->isNotEmpty())
    <section class="pb-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 gap-3">
                <div>
                    <div class="uno-eyebrow mb-1">NEWLY LISTED</div>
                    <h2 class="uno-display-lg mb-0" style="font-size: clamp(1.35rem, 2.3vw, 1.85rem);">Recently Added Items</h2>
                </div>
                <a href="{{ route('explore', ['sort' => 'latest']) }}" class="small fw-semibold text-uno-wine text-decoration-none">
                    See newest &rarr;
                </a>
            </div>

            <div class="row g-4">
                @foreach ($recentItems as $item)
                    <div class="col-sm-6 col-lg-3">
                        <x-product-card :item="$item" :favorited="in_array($item->id, $favoriteIds)" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Popular Items --}}
@if ($popularItems->isNotEmpty())
    <section class="pb-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 gap-3">
                <div>
                    <div class="uno-eyebrow mb-1">COMMUNITY FAVORITES</div>
                    <h2 class="uno-display-lg mb-0" style="font-size: clamp(1.35rem, 2.3vw, 1.85rem);">Popular Across U.N.O</h2>
                </div>
                <a href="{{ route('explore', ['sort' => 'popular']) }}" class="small fw-semibold text-uno-wine text-decoration-none">
                    Browse popular &rarr;
                </a>
            </div>

            <div class="row g-4">
                @foreach ($popularItems as $item)
                    <div class="col-sm-6 col-lg-3">
                        <x-product-card :item="$item" :favorited="in_array($item->id, $favoriteIds)" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Bottom Marketplace Call-To-Action --}}
<section class="pb-5">
    <div class="container">
        <div class="uno-oxblood-panel p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="uno-eyebrow-rose mb-2">SHARE OR DISCOVER CLOSER TO HOME</div>
                    <h2 class="mb-2">Explore pickup points on U.N.O Maps or share gear you rarely use.</h2>
                    <p class="small mb-0" style="color: rgba(242, 234, 223, 0.8); max-width: 580px;">
                        Find items within 1 to 50 km around Karawang and neighboring cities, message owners directly, and arrange pickup with zero platform middleman fees.
                    </p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
                    <a href="{{ route('maps.index') }}" class="btn btn-uno-rose">
                        <i data-lucide="map-pin" style="width: 16px; height: 16px;" aria-hidden="true"></i>
                        <span>Open Interactive Map</span>
                    </a>
                    @if (auth()->user()->isOwner())
                        <form method="POST" action="{{ route('switch-mode') }}" class="m-0">
                            @csrf
                            <input type="hidden" name="mode" value="owner">
                            <button type="submit" class="btn btn-uno-outline-light">Owner Workspace</button>
                        </form>
                    @else
                        <a href="{{ route('become-owner.create') }}" class="btn btn-uno-outline-light">Become an Owner</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
