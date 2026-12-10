@extends('layouts.public')

@section('title', 'U.N.O | Why Buy It, If You Can Just Rent It?')

@section('content')
@php
    $heroLead = $featuredItems->first() ?? $newArrivals->first();
    $showcaseItems = $featuredItems->concat($newArrivals)->unique('id')->take(6)->values();
@endphp

<div id="top"></div>

{{-- 1. HERO SECTION: IMMERSIVE 3D EXPERIENCE (#111318 Midnight Black) --}}
<section class="de-hero-full py-5">
    <div class="container my-auto py-lg-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1 class="de-hero-title mb-4">
                    WHY BUY IT,<br>
                    IF YOU CAN <span class="de-hero-highlight">JUST RENT IT?</span>
                </h1>

                <p class="fs-5 mb-2" style="color: #A3A7B0; max-width: 540px;">
                    Access what you need, whenever you need it. Discover a smarter way to use everyday things.
                </p>
                <p class="small mb-4 fw-medium" style="color: #F4F3EF;">
                    Use Not Own: Instead of buying it, just use it.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="{{ route('explore') }}" class="de-btn-primary px-4">
                        Explore Items
                    </a>
                    <a href="#storytelling-3d" class="de-btn-outline-dark px-4">
                        Discover U.N.O
                    </a>
                </div>
            </div>

            {{-- Central Interactive 3D Composition + Static Studio Photo Fallback --}}
            <div class="col-lg-6">
                <div class="de-hero-canvas-stage" id="unoHeroStage" data-parallax="slow">
                    <div class="de-hero-object-pill d-flex align-items-center gap-2">
                        <span id="unoHeroObjectLabel" aria-live="polite">Interactive 3D Studio</span>
                        <a id="unoHeroObjectAction" href="{{ route('explore') }}" class="de-hero-object-link" style="color: #477BFF;">Browse</a>
                    </div>

                    <div class="de-hero-fallback-img">
                        <img src="{{ asset('images/products/camera.jpg') }}"
                             alt="Curated camera, headphones, bicycle, camping tent, and gaming console rentals"
                             width="800"
                             height="600"
                             fetchpriority="high"
                             class="w-100 h-100 object-fit-cover">
                    </div>

                    <canvas id="unoHeroCanvas" aria-label="Interactive 3D composition of camera, headphones, bicycle, sneakers, camping gear, and gaming console"></canvas>

                    {{-- Single Frosted Glass Accent Element (R-10 Dose Cap = 1) --}}
                    <div class="de-hero-glass-caption position-absolute bottom-0 start-0 end-0 m-3 p-3" style="z-index: 3;">
                        @if ($heroLead)
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <div class="min-w-0">
                                    <div class="small" style="color: #A3A7B0;">{{ $heroLead->category?->name ?? 'Catalog' }}</div>
                                    <a href="{{ route('items.show', $heroLead->slug) }}" class="fw-bold text-decoration-none d-block text-truncate" style="color: #F4F3EF;">
                                        {{ $heroLead->title }}
                                    </a>
                                </div>
                                <div class="fw-bold flex-shrink-0" style="color: #477BFF; font-variant-numeric: tabular-nums;">
                                    Rp {{ number_format((float) $heroLead->price_per_day, 0, ',', '.') }}/day
                                </div>
                            </div>
                        @else
                            <div class="small" style="color: #F4F3EF;">Move cursor or scroll to explore shared gear objects</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-2">
        <a href="#categories" class="de-scroll-cue">
            <span>Scroll to explore categories</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
        </a>
    </div>
</section>

{{-- 2. CATEGORY SECTION (#F4F3EF Soft Ivory, Asymmetrical Editorial Grid) --}}
<section id="categories" class="de-section-ivory py-5 py-lg-6">
    <div class="container py-lg-3">
        <div class="row align-items-end g-3 mb-4">
            <div class="col-lg-8">
                <div class="small fw-bold mb-2 de-ivory-muted" style="font-family: 'Space Grotesk', sans-serif;">CATEGORIES</div>
                <h2 class="uno-display-lg mb-0" style="color: #111318;">
                    EVERYTHING YOU NEED.<br>NOTHING YOU NEED TO OWN.
                </h2>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('explore') }}" class="de-btn-outline-ivory">View Full Catalog</a>
            </div>
        </div>

        @if ($categories->isEmpty())
            <div class="p-5 bg-white border border-dark text-center">
                <p class="de-ivory-muted mb-3">Categories are currently being configured.</p>
                <a href="{{ route('explore') }}" class="de-btn-primary">Browse Available Gear</a>
            </div>
        @else
            <div class="row g-3 g-lg-4">
                @foreach ($categories as $index => $category)
                    @php
                        $colClass = match ($index) {
                            0 => 'col-md-7',
                            1 => 'col-md-5',
                            2 => 'col-md-4',
                            3 => 'col-md-5',
                            4 => 'col-md-3',
                            default => 'col-md-4',
                        };
                        $heightClass = $index < 2 ? '280px' : ($index < 5 ? '220px' : '195px');
                        $catImages = $category->editorialImageUrls();
                    @endphp
                    <div class="{{ $colClass }}">
                        <a href="{{ route('explore', ['category' => $category->slug]) }}" class="de-cat-tile h-100 d-flex flex-column">
                            <div class="overflow-hidden position-relative flex-grow-1" style="height: {{ $heightClass }};">
                                @if (count($catImages) > 1)
                                    <div class="row g-0 h-100">
                                        <div class="col-6 h-100 border-end border-dark">
                                            <img src="{{ $catImages[0] }}" alt="{{ $category->name }}" width="400" height="280" loading="lazy" class="de-cat-tile-img">
                                        </div>
                                        <div class="col-6 h-100">
                                            <img src="{{ $catImages[1] }}" alt="{{ $category->name }} devices" width="400" height="280" loading="lazy" class="de-cat-tile-img">
                                        </div>
                                    </div>
                                @else
                                    <img src="{{ $catImages[0] }}" alt="{{ $category->name }}" width="600" height="320" loading="lazy" class="de-cat-tile-img">
                                @endif
                            </div>
                            <div class="de-cat-tile-bar">
                                <span class="fw-bold" style="font-family: 'Space Grotesk', sans-serif;">{{ $category->name }}</span>
                                <span class="small fw-medium opacity-75">{{ $category->items_count }} listed</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- 3. INTERACTIVE 3D STORYTELLING SECTION (#111318 Midnight Black) --}}
<section id="storytelling-3d" class="de-section-dark py-5 py-lg-6">
    <div class="container py-lg-4">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <div class="de-story-canvas-box">
                    <div class="de-hero-fallback-img">
                        <img src="{{ asset('images/products/laptop.jpg') }}"
                             alt="Shared electronics and everyday gear circulating between community members"
                             width="800"
                             height="600"
                             loading="lazy"
                             class="w-100 h-100 object-fit-cover">
                    </div>
                    <canvas id="unoStoryCanvas" aria-label="Scroll-driven 3D arrangement illustrating shared equipment circulation"></canvas>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="small fw-bold mb-2" style="font-family: 'Space Grotesk', sans-serif; color: #477BFF;">3D EDITORIAL STORY</div>
                <h2 class="uno-display-lg mb-5" style="color: #F4F3EF;">
                    ACCESS IS THE NEW OWNERSHIP.
                </h2>

                <div class="d-flex flex-column gap-3">
                    <div class="de-story-step is-active">
                        <div class="small fw-bold mb-1" style="color: #477BFF; font-family: 'Space Grotesk', sans-serif;">01 / IDLE BELONGINGS</div>
                        <h3 class="h4 fw-bold mb-2" style="color: #F4F3EF;">High-value items sit unused most weeks of the year.</h3>
                        <p class="small mb-0" style="color: #A3A7B0;">
                            Cameras, drones, camping tents, and workshop tools stay packed away while people nearby still purchase duplicates for a single weekend project.
                        </p>
                    </div>

                    <div class="de-story-step">
                        <div class="small fw-bold mb-1" style="color: #477BFF; font-family: 'Space Grotesk', sans-serif;">02 / SHARED CIRCULATION</div>
                        <h3 class="h4 fw-bold mb-2" style="color: #F4F3EF;">Verified Owners open their gear to neighborhood Renters.</h3>
                        <p class="small mb-0" style="color: #A3A7B0;">
                            Private KTP checks, upfront daily rates, and direct Renter / Owner chat turn dormant closets into accessible equipment hubs across cities.
                        </p>
                    </div>

                    <div class="de-story-step">
                        <div class="small fw-bold mb-1" style="color: #477BFF; font-family: 'Space Grotesk', sans-serif;">03 / MUTUAL VALUE</div>
                        <h3 class="h4 fw-bold mb-2" style="color: #F4F3EF;">Renters spend less while Owners earn steady returns.</h3>
                        <p class="small mb-0" style="color: #A3A7B0;">
                            One verified account lets you borrow gear today and switch to Owner mode tomorrow to monetize items you already care for.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. FEATURED ITEMS SECTION (#F4F3EF Soft Ivory? -> Keep crisp dark contrast on #252A35 or Ivory! Let's alternate clearly: Soft Ivory #F4F3EF with Dark Editorial Frames) --}}
<section id="featured-items" class="de-section-ivory py-5 py-lg-6">
    <div class="container py-lg-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
            <div>
                <div class="small fw-bold mb-1 de-ivory-muted" style="font-family: 'Space Grotesk', sans-serif;">FEATURED RENTALS</div>
                <h2 class="uno-display-lg mb-0" style="color: #111318;">GOOD THINGS ARE BETTER SHARED.</h2>
            </div>
            <a href="{{ route('explore', ['sort' => 'popular']) }}" class="de-btn-outline-ivory">Browse All Listings</a>
        </div>

        @if ($showcaseItems->isEmpty())
            <div class="p-5 bg-white border border-dark text-center">
                <h3 class="h5 fw-bold mb-2">No active listings in catalog yet</h3>
                <p class="small de-ivory-muted mb-3">Once Owners publish items, real listings with pricing and ratings appear here.</p>
                <a href="{{ route('explore') }}" class="de-btn-primary">Refresh Catalog</a>
            </div>
        @else
            <div class="row g-4">
                @foreach ($showcaseItems as $idx => $item)
                    @php
                        $isFav = in_array($item->id, $favoriteIds ?? []);
                        $colClass = $idx === 0 ? 'col-lg-6' : ($idx === 1 ? 'col-lg-6' : 'col-md-6 col-lg-3');
                        $mediaAspect = $idx < 2 ? '16 / 10' : '4 / 3';
                    @endphp
                    <div class="{{ $colClass }}">
                        <article class="de-card-dark h-100 d-flex flex-column">
                            <div class="de-card-media" style="aspect-ratio: {{ $mediaAspect }};">
                                <a href="{{ route('items.show', $item->slug) }}" class="d-block w-100 h-100">
                                    <img src="{{ $item->displayImageUrl() }}"
                                         alt="{{ $item->title }}"
                                         width="640"
                                         height="420"
                                         loading="lazy">
                                </a>
                                <span class="de-status-tag position-absolute bottom-0 start-0 m-3">{{ ucfirst($item->status) }}</span>
                                <button type="button"
                                        class="de-fav-btn-dark uno-fav-btn position-absolute top-0 end-0 m-3"
                                        data-url="{{ route('renter.favorites.toggle', $item) }}"
                                        aria-label="Toggle favorite for {{ $item->title }}">
                                    <i class="bi {{ $isFav ? 'bi-heart-fill text-danger' : 'bi-heart' }}" aria-hidden="true"></i>
                                </button>
                            </div>

                            <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center small mb-1" style="color: #A3A7B0;">
                                    <span>{{ $item->location_city }}</span>
                                    <span>
                                        @if (($item->reviews_count ?? 0) > 0)
                                            ★ {{ number_format((float) $item->reviews_avg_rating, 1) }} ({{ $item->reviews_count }})
                                        @else
                                            {{ ucfirst(str_replace('_', ' ', $item->condition)) }}
                                        @endif
                                    </span>
                                </div>

                                <h3 class="h5 fw-bold mb-2">
                                    <a href="{{ route('items.show', $item->slug) }}" class="text-decoration-none" style="color: #F4F3EF;">
                                        {{ $item->title }}
                                    </a>
                                </h3>

                                <div class="de-card-extra mb-2">
                                    {{ $item->category?->name ?? 'Equipment' }} &bull; Min {{ $item->min_rental_days }} day &bull; Deposit Rp {{ number_format((float) $item->deposit_amount, 0, ',', '.') }}
                                </div>

                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center" style="border-color: #353C4B !important;">
                                    <div class="fw-bold" style="color: #F4F3EF; font-variant-numeric: tabular-nums;">
                                        Rp {{ number_format((float) $item->price_per_day, 0, ',', '.') }}
                                        <span class="small fw-normal" style="color: #A3A7B0;">/day</span>
                                    </div>
                                    <a href="{{ route('items.show', $item->slug) }}" class="small fw-bold text-decoration-none" style="color: #477BFF;">
                                        Inspect Item
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- 5. HOW IT WORKS (#111318 Midnight Black, Non-Slop Split Protocol Ledger) --}}
<section id="how-it-works" class="de-section-dark py-5 py-lg-6">
    <div class="container py-lg-4">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <div class="small fw-bold mb-2" style="color: #477BFF; font-family: 'Space Grotesk', sans-serif;">HOW IT WORKS</div>
                <h2 class="uno-display-lg mb-3" style="color: #F4F3EF;">
                    THREE STEPS.<br>ENDLESS POSSIBILITIES.
                </h2>
                <p class="mb-4" style="color: #A3A7B0;">
                    Direct agreements calculated transparently upfront, backed by private KTP checks and a strict 24-hour Owner confirmation deadline.
                </p>

                <div class="border border-secondary overflow-hidden" data-parallax="slow" style="aspect-ratio: 16 / 10;">
                    <img src="{{ asset('images/products/projector.jpg') }}"
                         alt="High-definition projector shared for weekend screenings"
                         width="640"
                         height="400"
                         loading="lazy"
                         class="w-100 h-100 object-fit-cover">
                </div>
            </div>

            <div class="col-lg-7">
                <div class="border-top" style="border-color: #353C4B !important;">
                    <div class="py-4 border-bottom d-flex flex-column flex-sm-row gap-3 gap-sm-5 align-items-start" style="border-color: #353C4B !important;">
                        <div class="fw-bold fs-4 flex-shrink-0" style="font-family: 'Space Grotesk', sans-serif; color: #477BFF;">01 / DISCOVER</div>
                        <div>
                            <h3 class="h5 fw-bold mb-1" style="color: #F4F3EF;">Find the item you need.</h3>
                            <p class="small mb-0" style="color: #A3A7B0;">
                                Filter by category, city, daily rental rate, condition, and live calendar availability across verified listings.
                            </p>
                        </div>
                    </div>

                    <div class="py-4 border-bottom d-flex flex-column flex-sm-row gap-3 gap-sm-5 align-items-start" style="border-color: #353C4B !important;">
                        <div class="fw-bold fs-4 flex-shrink-0" style="font-family: 'Space Grotesk', sans-serif; color: #477BFF;">02 / CONNECT</div>
                        <div>
                            <h3 class="h5 fw-bold mb-1" style="color: #F4F3EF;">Connect with the owner and agree on rental details.</h3>
                            <p class="small mb-0" style="color: #A3A7B0;">
                                Start an item-linked chat with the Owner, request dates, and receive approval within the 24-hour Owner response SLA.
                            </p>
                        </div>
                    </div>

                    <div class="py-4 border-bottom d-flex flex-column flex-sm-row gap-3 gap-sm-5 align-items-start" style="border-color: #353C4B !important;">
                        <div class="fw-bold fs-4 flex-shrink-0" style="font-family: 'Space Grotesk', sans-serif; color: #477BFF;">03 / ENJOY</div>
                        <div>
                            <h3 class="h5 fw-bold mb-1" style="color: #F4F3EF;">Use the item and return it when finished.</h3>
                            <p class="small mb-0" style="color: #A3A7B0;">
                                Settle payment directly with the Owner, get your shoot, trip, or task done, return on time, and share an honest rating.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. BECOME AN OWNER SPLIT SHOWCASE (#F4F3EF Soft Ivory) --}}
<section id="become-owner" class="de-section-ivory py-5 py-lg-6">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <div class="de-owner-visual" data-parallax="medium">
                    <div class="border border-dark overflow-hidden mb-3" style="aspect-ratio: 4 / 3;">
                        <img src="{{ asset('images/products/camping-tent.jpg') }}"
                             alt="Outdoor camping tent prepared for community rental"
                             width="800"
                             height="600"
                             loading="lazy"
                             class="w-100 h-100 object-fit-cover">
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="de-owner-float-card p-2">
                                <img src="{{ asset('images/products/cordless-drill.jpg') }}"
                                     alt="Cordless workshop drill kit"
                                     width="320"
                                     height="210"
                                     loading="lazy"
                                     class="w-100 object-fit-cover mb-2" style="aspect-ratio: 16 / 10;">
                                <div class="small px-1 pb-1" style="color: #A3A7B0;">Workshop &amp; Tools</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="de-owner-float-card p-2">
                                <img src="{{ asset('images/products/headphones.jpg') }}"
                                     alt="Wireless noise-canceling headphones"
                                     width="320"
                                     height="210"
                                     loading="lazy"
                                     class="w-100 object-fit-cover mb-2" style="aspect-ratio: 16 / 10;">
                                <div class="small px-1 pb-1" style="color: #A3A7B0;">Creator Audio Gear</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 order-lg-1">
                <div class="small fw-bold mb-2 de-ivory-muted" style="font-family: 'Space Grotesk', sans-serif;">FOR EQUIPMENT OWNERS</div>
                <h2 class="uno-display-lg mb-3" style="color: #111318;">
                    YOUR UNUSED ITEMS HAVE VALUE.
                </h2>
                <p class="fs-5 de-ivory-muted mb-4" style="max-width: 520px;">
                    Turn the things you rarely use into opportunities. Share what you own and let others make the most of it.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ auth()->check() ? route('become-owner.create') : route('register') }}" class="de-btn-primary px-4">
                        Start Earning
                    </a>
                    <a href="{{ route('explore') }}" class="de-btn-outline-ivory px-4">
                        Inspect Live Market Rates
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 7. BENEFITS SECTION (#252A35 Slate Charcoal) --}}
<section id="benefits" class="de-section-slate py-5 py-lg-6">
    <div class="container py-lg-3">
        <div class="row align-items-end g-3 mb-5">
            <div class="col-lg-7">
                <div class="small fw-bold mb-2" style="color: #477BFF; font-family: 'Space Grotesk', sans-serif;">WHY ACCESS WINS</div>
                <h2 class="uno-display-lg mb-0" style="color: #F4F3EF;">A SMARTER WAY TO USE THINGS.</h2>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-sm-6 col-lg-3">
                <div class="de-benefit-cell">
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="color: #477BFF; font-family: 'Space Grotesk', sans-serif;">01.</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F4F3EF" stroke-width="1.8" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/></svg>
                    </div>
                    <h3 class="h5 fw-bold mb-2" style="color: #F4F3EF;">Save Money</h3>
                    <p class="small mb-0" style="color: #A3A7B0;">Avoid unnecessary purchases.</p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="de-benefit-cell">
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="color: #477BFF; font-family: 'Space Grotesk', sans-serif;">02.</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F4F3EF" stroke-width="1.8" aria-hidden="true"><path d="M12 2v20M17 6H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <h3 class="h5 fw-bold mb-2" style="color: #F4F3EF;">Earn Extra Income</h3>
                    <p class="small mb-0" style="color: #A3A7B0;">Make money from unused belongings.</p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="de-benefit-cell">
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="color: #477BFF; font-family: 'Space Grotesk', sans-serif;">03.</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F4F3EF" stroke-width="1.8" aria-hidden="true"><path d="M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3"/><polyline points="18 2 18 7 13 7"/><polyline points="6 22 6 17 11 17"/></svg>
                    </div>
                    <h3 class="h5 fw-bold mb-2" style="color: #F4F3EF;">Reduce Waste</h3>
                    <p class="small mb-0" style="color: #A3A7B0;">Give products a longer useful life.</p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="de-benefit-cell">
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="color: #477BFF; font-family: 'Space Grotesk', sans-serif;">04.</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F4F3EF" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                    </div>
                    <h3 class="h5 fw-bold mb-2" style="color: #F4F3EF;">Easy Access</h3>
                    <p class="small mb-0" style="color: #A3A7B0;">Find what you need whenever you need it.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 8. FINAL CTA WITH SUBTLE 3D FLOATING OBJECTS (#111318 Midnight Black) --}}
<section class="de-cta-stage py-5 py-lg-6">
    <canvas id="unoCtaCanvas" class="de-cta-canvas" aria-hidden="true"></canvas>

    <div class="container py-lg-5 de-cta-content text-center">
        <h2 class="de-hero-title mb-3" style="font-size: clamp(2.4rem, 5.2vw, 4.4rem);">
            OWN LESS.<br>
            <span style="color: #477BFF;">EXPERIENCE MORE.</span>
        </h2>
        <p class="fs-5 mx-auto mb-4" style="color: #A3A7B0; max-width: 560px;">
            Join a community that believes access is more valuable than ownership.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ auth()->check() ? route('explore') : route('register') }}" class="de-btn-primary px-4 py-3">
                JOIN U.N.O TODAY
            </a>
            <a href="{{ route('explore') }}" class="de-btn-outline-dark px-4 py-3">
                Browse Available Gear
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
@if (file_exists(public_path('build/manifest.json')))
    @vite(['resources/js/uno-3d-bundle.js'])
@endif
@endpush
