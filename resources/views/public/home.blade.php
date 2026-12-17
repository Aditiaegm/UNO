@extends('layouts.public')

@section('title', 'U.N.O | Instead of Buying It, Just Use It.')

@section('content')
@php
    $heroLead = $featuredItems->first() ?? $newArrivals->first();
    $showcaseItems = $featuredItems->concat($newArrivals)->unique('id')->take(8)->values();
@endphp

{{-- 1. HERO SECTION --}}
<section class="py-4 py-lg-5">
    <div class="container py-lg-2">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7">
                <div class="uno-card p-4 p-lg-5 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background-color: var(--uno-rose-soft); color: var(--uno-oxblood); font-family: 'Sora', sans-serif; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em;">
                            <x-uno-logo variant="symbol" size="xs" theme="light" :animated="true" />
                            <span>U.N.O</span>
                            <span>/</span>
                            <span>USE NOT OWN</span>
                        </div>

                        <h1 class="uno-display-xl mb-3">
                            Instead of buying it, <span style="color: var(--uno-wine);">just use it.</span>
                        </h1>

                        <p class="lead text-uno-muted mb-4" style="max-width: 560px;">
                            Discover, rent, and share the things you need. A smarter way to access more while owning less.
                        </p>

                        <div class="mb-4">
                            <x-search-bar />
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 pt-2">
                        <a href="{{ route('explore') }}" class="btn btn-uno-primary">
                            <i data-lucide="compass" aria-hidden="true"></i>
                            <span>Explore Marketplace</span>
                        </a>
                        <a href="{{ auth()->check() ? route('become-owner.create') : route('register') }}" class="btn btn-uno-outline">
                            <i data-lucide="package-plus" aria-hidden="true"></i>
                            <span>Become an Owner</span>
                        </a>
                        <a href="{{ route('maps.index') }}" class="btn btn-uno-rose">
                            <i data-lucide="map-pin" aria-hidden="true"></i>
                            <span>Open U.N.O Maps</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="uno-oxblood-panel p-3 p-lg-4 h-100 d-flex flex-column justify-content-between gap-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="uno-eyebrow-rose">FEATURED SPOTLIGHT</span>
                        @if ($heroLead)
                            <span class="badge rounded-pill px-3 py-1" style="background-color: rgba(197, 140, 131, 0.24); color: #FFFFFF; font-size: 0.72rem;">
                                {{ ucfirst($heroLead->status) }}
                            </span>
                        @endif
                    </div>

                    <div class="position-relative overflow-hidden rounded-3" style="aspect-ratio: 4 / 3; background-color: #292326;">
                        @if ($heroLead)
                            <a href="{{ route('items.show', $heroLead->slug) }}" class="d-block w-100 h-100">
                                <img src="{{ $heroLead->displayImageUrl() }}"
                                     alt="{{ $heroLead->title }}"
                                     width="800"
                                     height="600"
                                     fetchpriority="high"
                                     class="w-100 h-100 object-fit-cover">
                            </a>
                        @else
                            <img src="{{ asset('images/products/camera.jpg') }}"
                                 alt="Featured U.N.O rental camera kit"
                                 width="800"
                                 height="600"
                                 fetchpriority="high"
                                 class="w-100 h-100 object-fit-cover">
                        @endif
                    </div>

                    @if ($heroLead)
                        <div class="d-flex justify-content-between align-items-center gap-2 pt-1">
                            <div class="min-w-0">
                                <div class="small" style="color: var(--uno-rose);">{{ $heroLead->category?->name ?? 'Equipment' }} / {{ $heroLead->location_city }}</div>
                                <a href="{{ route('items.show', $heroLead->slug) }}" class="fw-bold text-white text-decoration-none d-block text-truncate">
                                    {{ $heroLead->title }}
                                </a>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <div class="fw-bold text-white" style="font-family: 'Space Grotesk', sans-serif;">
                                    Rp {{ number_format((float) $heroLead->price_per_day, 0, ',', '.') }}
                                </div>
                                <div class="small" style="color: rgba(242, 234, 223, 0.7); font-size: 0.72rem;">per day</div>
                            </div>
                        </div>
                    @endif

                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('explore', ['q' => 'bike']) }}" class="d-block rounded-3 overflow-hidden border position-relative" style="border-color: rgba(197, 140, 131, 0.28) !important; aspect-ratio: 16 / 10;">
                                <img src="{{ asset('images/products/mountain-bike.jpg') }}" alt="Outdoor bicycle rental" width="320" height="200" loading="lazy" class="w-100 h-100 object-fit-cover">
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('explore', ['q' => 'tent']) }}" class="d-block rounded-3 overflow-hidden border position-relative" style="border-color: rgba(197, 140, 131, 0.28) !important; aspect-ratio: 16 / 10;">
                                <img src="{{ asset('images/products/camping-tent.jpg') }}" alt="Camping gear rental" width="320" height="200" loading="lazy" class="w-100 h-100 object-fit-cover">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. HOW U.N.O WORKS --}}
<section id="how-it-works" class="py-4 py-lg-5">
    <div class="container">
        <div class="uno-card p-4 p-lg-5">
            <div class="row align-items-end g-3 mb-4">
                <div class="col-lg-8">
                    <div class="uno-eyebrow mb-1">HOW U.N.O WORKS</div>
                    <h2 class="uno-display-lg mb-0">Built for Direct, Transparent Peer Rentals</h2>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('about') }}" class="btn btn-uno-outline btn-sm">Read Marketplace Rules</a>
                </div>
            </div>

            <div class="row g-3 g-lg-4">
                <div class="col-md-4">
                    <div class="glass-panel p-4 h-100">
                        <span class="badge rounded-pill px-3 py-1 mb-3" style="background-color: var(--uno-oxblood); color: var(--uno-white);">01 / FIND &amp; LOCATE</span>
                        <h3 class="h5 fw-bold mb-2">Discover Gear Around You</h3>
                        <p class="small text-uno-muted mb-0">Search listings by category, price range, availability calendar, or interactive OpenStreetMap pickup pins.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-panel p-4 h-100">
                        <span class="badge rounded-pill px-3 py-1 mb-3" style="background-color: var(--uno-wine); color: var(--uno-white);">02 / REQUEST &amp; CHAT</span>
                        <h3 class="h5 fw-bold mb-2">Connect Within 24h SLA</h3>
                        <p class="small text-uno-muted mb-0">Verified Renters submit booking dates, coordinate handover via item-linked chat, and upload payment proof cleanly.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="glass-panel p-4 h-100">
                        <span class="badge rounded-pill px-3 py-1 mb-3" style="background-color: var(--uno-rose); color: var(--uno-oxblood);">03 / USE &amp; RETURN</span>
                        <h3 class="h5 fw-bold mb-2">Borrow Confidently &amp; Rate</h3>
                        <p class="small text-uno-muted mb-0">Owners verify payment, log before/after condition photos, confirm return completion, and exchange verified ratings.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. FEATURED RENTAL ITEMS --}}
<section id="featured-items" class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="uno-eyebrow mb-1">FEATURED RENTAL ITEMS</div>
                <h2 class="uno-display-lg mb-0">Available to Rent Today</h2>
            </div>
            <a href="{{ route('explore', ['sort' => 'popular']) }}" class="btn btn-uno-primary btn-sm">View All Listings</a>
        </div>

        @if ($showcaseItems->isEmpty())
            <x-empty-state lucide="package" title="No listings published yet" message="Once verified Owners publish items, featured rentals appear here.">
                <a href="{{ route('explore') }}" class="btn btn-uno-outline btn-sm">Refresh Catalog</a>
            </x-empty-state>
        @else
            <div class="row g-4">
                @foreach ($showcaseItems as $item)
                    <div class="col-sm-6 col-lg-3">
                        <x-product-card :item="$item" :favorited="in_array($item->id, $favoriteIds ?? [])" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- 4. EXPLORE CATEGORIES --}}
<section id="categories" class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="uno-eyebrow mb-1">EXPLORE CATEGORIES</div>
                <h2 class="uno-display-lg mb-0">Everything You Need, Ready to Borrow</h2>
            </div>
            <a href="{{ route('explore') }}" class="btn btn-uno-outline btn-sm">All Categories</a>
        </div>

        @if ($categories->isEmpty())
            <x-empty-state lucide="grid" title="No active categories configured" message="Admin-managed categories appear automatically once added." />
        @else
            <div class="row g-3 g-lg-4">
                @foreach ($categories as $category)
                    @php
                        $catImages = $category->editorialImageUrls();
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('explore', ['category' => $category->slug]) }}" class="uno-card uno-card-hover h-100 d-flex flex-column text-decoration-none overflow-hidden">
                            <div class="uno-product-media" style="aspect-ratio: 16 / 10;">
                                @if (count($catImages) > 1)
                                    <div class="row g-0 h-100">
                                        <div class="col-6 h-100 border-end border-light">
                                            <img src="{{ $catImages[0] }}" alt="{{ $category->name }}" width="320" height="200" loading="lazy">
                                        </div>
                                        <div class="col-6 h-100">
                                            <img src="{{ $catImages[1] }}" alt="{{ $category->name }} devices" width="320" height="200" loading="lazy">
                                        </div>
                                    </div>
                                @else
                                    <img src="{{ $catImages[0] }}" alt="{{ $category->name }}" width="480" height="300" loading="lazy">
                                @endif
                            </div>
                            <div class="p-3 d-flex justify-content-between align-items-center gap-2">
                                <div class="min-w-0">
                                    <div class="fw-bold text-uno-primary text-truncate">{{ $category->name }}</div>
                                    <div class="small text-uno-muted">{{ $category->items_count }} available</div>
                                </div>
                                <span class="badge rounded-pill p-2" style="background-color: var(--uno-rose-soft); color: var(--uno-oxblood);">
                                    <i data-lucide="arrow-up-right" style="width: 14px; height: 14px;" aria-hidden="true"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- 5. DISCOVER NEARBY + 6. U.N.O MAPS PREVIEW --}}
<section id="discover-nearby" class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="uno-card p-4 p-lg-5 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="uno-eyebrow mb-1">DISCOVER NEARBY</div>
                        <h2 class="uno-display-lg mb-3">Find Rentals Near Your Neighborhood</h2>
                        <p class="small text-uno-muted mb-3">
                            Pick a city below or allow GPS location to compute live Haversine distances to approved public handover hubs.
                        </p>

                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach ($nearbyCities as $city)
                                <a href="{{ route('explore', ['city' => $city]) }}" class="uno-cat-pill py-1 px-3 small">
                                    <i data-lucide="map-pin" style="width: 13px; height: 13px; color: var(--uno-wine);" aria-hidden="true"></i>
                                    <span>{{ $city }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div id="homeNearbyResults" class="small text-uno-muted border-top pt-3" style="border-color: var(--uno-border) !important;">
                        Click <strong>Check Nearby GPS</strong> to preview live distances without leaving the homepage.
                    </div>

                    <div class="mt-3 d-flex flex-wrap gap-2">
                        <button type="button" id="homeLocateNearbyBtn" class="btn btn-uno-outline btn-sm">
                            <i data-lucide="locate-fixed" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                            <span>Check Nearby GPS</span>
                        </button>
                        <a href="{{ route('maps.index') }}" class="btn btn-uno-primary btn-sm">Open Interactive Map</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="uno-oxblood-panel p-4 p-lg-5 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <div class="uno-eyebrow-rose mb-1">U.N.O MAPS PREVIEW</div>
                            <h2 class="uno-display-lg text-white mb-2">Interactive Location Discovery Powered by OpenStreetMap</h2>
                            <p class="small mb-0" style="color: rgba(242, 234, 223, 0.78); max-width: 520px;">
                                Browse listings by radius (1 to 50 km), drag the map viewport to refresh inventory, and inspect public pickup spots without exposing home addresses.
                            </p>
                        </div>
                    </div>

                    <div class="rounded-4 overflow-hidden border position-relative mb-3" style="height: 250px; border-color: rgba(197, 140, 131, 0.32) !important; background-color: #292326;">
                        <div id="unoHomePreviewMap"
                             data-default-lat="{{ config('marketplace.default_location.latitude') }}"
                             data-default-lng="{{ config('marketplace.default_location.longitude') }}"
                             data-default-zoom="{{ config('marketplace.default_location.zoom') }}"
                             data-default-radius="{{ config('marketplace.default_location.radius_km') }}"
                             class="w-100 h-100"
                             aria-label="Interactive OpenStreetMap preview of Karawang U.N.O pickup locations"></div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="small" style="color: rgba(242, 234, 223, 0.72);">Only approved public pickup hubs are displayed.</span>
                        <a href="{{ route('maps.index') }}" class="btn btn-uno-rose btn-sm">Launch Full U.N.O Maps</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 7. BENEFITS FOR RENTERS & 8. BENEFITS FOR OWNERS --}}
<section id="benefits" class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="uno-card p-4 p-lg-5 h-100">
                    <div class="uno-eyebrow mb-2">BENEFITS FOR RENTERS</div>
                    <h2 class="uno-display-lg mb-3">Pay for Days Used, Not Ownership</h2>
                    <div class="row g-3 mt-1">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-uno-cream h-100">
                                <div class="fw-bold mb-1">Save Upfront Capital</div>
                                <p class="small text-uno-muted mb-0">Borrow expensive cameras, drills, and tents for weekend projects at daily rates.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-uno-cream h-100">
                                <div class="fw-bold mb-1">Transparent Pricing</div>
                                <p class="small text-uno-muted mb-0">Daily estimate, rental duration limits, and optional deposit calculated before requesting.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="uno-card p-4 p-lg-5 h-100">
                    <div class="uno-eyebrow mb-2">BENEFITS FOR OWNERS</div>
                    <h2 class="uno-display-lg mb-3">Monetize Idle Gear Safely</h2>
                    <div class="row g-3 mt-1">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-uno-cream h-100">
                                <div class="fw-bold mb-1">Condition Evidence Logs</div>
                                <p class="small text-uno-muted mb-0">Upload before-handover and after-return photos plus verify Renter payment proofs.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-uno-cream h-100">
                                <div class="fw-bold mb-1">Public Pickup Privacy</div>
                                <p class="small text-uno-muted mb-0">Pin safe mall, plaza, or station meeting spots instead of sharing your private home address.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 9. TRUST & COMMUNITY --}}
<section id="trust" class="py-4">
    <div class="container">
        <div class="uno-card p-4 p-lg-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <div class="uno-eyebrow mb-2">TRUST &amp; COMMUNITY</div>
                    <h2 class="uno-display-lg mb-3">Accountability Built Into Every Booking</h2>
                    <p class="small text-uno-muted mb-4">
                        Private identity checks, locked date availability, item-linked messaging, and Admin-moderated complaint evidence protect both Renters and Owners.
                    </p>
                    <div class="row g-2">
                        <div class="col-6">
                            <img src="{{ asset('images/products/camera.jpg') }}" alt="Studio camera equipment" width="320" height="210" loading="lazy" class="w-100 rounded-3 object-fit-cover" style="aspect-ratio: 16 / 10;">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('images/products/cordless-drill.jpg') }}" alt="Cordless drill toolkit" width="320" height="210" loading="lazy" class="w-100 rounded-3 object-fit-cover" style="aspect-ratio: 16 / 10;">
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="glass-panel p-3 h-100">
                                <div class="fw-bold mb-1">Private KTP Storage</div>
                                <p class="small text-uno-muted mb-0">KTP files stay on non-public server storage and are reviewed strictly by authorized Admins.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="glass-panel p-3 h-100">
                                <div class="fw-bold mb-1">Conflict-Free Calendar</div>
                                <p class="small text-uno-muted mb-0">Database row locks prevent overlapping approved rentals and honor manual Owner blocks.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="glass-panel p-3 h-100">
                                <div class="fw-bold mb-1">Unified Dispute Handling</div>
                                <p class="small text-uno-muted mb-0">Damage, loss, and non-return issues route into Complaints with evidence uploads and audit logs.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="glass-panel p-3 h-100">
                                <div class="fw-bold mb-1">Verified Rental Reviews</div>
                                <p class="small text-uno-muted mb-0">Reviews unlock only after completed bookings (1 review per booking) to keep feedback authentic.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 10. FINAL CTA --}}
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="uno-oxblood-panel p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="mb-3">
                        <x-uno-logo variant="horizontal" size="md" theme="dark" />
                    </div>
                    <div class="uno-eyebrow-rose mb-2">ONE ACCOUNT / RENTER &amp; OWNER MODES</div>
                    <h2 class="uno-display-lg text-white mb-2">Ready to Access More While Owning Less?</h2>
                    <p class="small mb-4" style="max-width: 540px; color: rgba(242, 234, 223, 0.78);">
                        Join verified Renters and Owners across Indonesian cities sharing electronics, photography rigs, tools, and outdoor gear.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('explore') }}" class="btn btn-uno-rose">Browse Available Items</a>
                        <a href="{{ auth()->check() ? route('become-owner.create') : route('register') }}" class="btn btn-uno-outline-light">
                            Create Account
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="{{ asset('images/products/laptop.jpg') }}" alt="Laptop available for rental" width="320" height="220" loading="lazy" class="w-100 rounded-3 object-fit-cover border" style="aspect-ratio: 4 / 3; border-color: rgba(197, 140, 131, 0.3) !important;">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('images/products/action-camera.jpg') }}" alt="Action camera gear kit" width="320" height="220" loading="lazy" class="w-100 rounded-3 object-fit-cover border" style="aspect-ratio: 4 / 3; border-color: rgba(197, 140, 131, 0.3) !important;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
@if (file_exists(public_path('build/manifest.json')))
    @vite(['resources/js/uno-maps.js'])
@endif
@endpush
