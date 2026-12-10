@extends(auth()->check() && auth()->user()->isRenter() && session('active_mode', 'renter') !== 'owner' ? 'layouts.renter' : 'layouts.public')

@section('title', $item->title . ' – U.N.O')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('explore', ['category' => $item->category->slug]) }}" class="text-dark text-decoration-none">{{ $item->category->name }}</a></li>
            <li class="breadcrumb-item active text-uno-muted" aria-current="page">{{ $item->title }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        {{-- Left Section: Image Gallery, Description & Reviews --}}
        <div class="col-lg-7">
            <div class="mb-4">
                <x-image-gallery :item="$item" />
            </div>

            <div class="uno-card p-4 mb-4">
                <div class="uno-eyebrow mb-2">ITEM SPECIFICATION</div>
                <h5 class="uno-subhead mb-3">Description</h5>
                <p class="text-uno-muted mb-0" style="white-space: pre-line;">{{ $item->description }}</p>

                @if ($item->rules)
                    <hr class="my-4">
                    <h5 class="uno-subhead mb-2">Owner Rental Rules</h5>
                    <p class="text-uno-muted mb-0 small" style="white-space: pre-line;">{{ $item->rules }}</p>
                @endif
            </div>

            {{-- Reviews --}}
            <div class="uno-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="uno-subhead mb-0">Renter Reviews ({{ $item->reviews->count() }})</h5>
                    @if ($averageRating)
                        <span class="badge rounded-pill px-3 py-2 bg-uno-primary border fw-bold" style="border-color: rgba(31,31,31,0.14) !important;">
                            ★ {{ number_format($averageRating, 1) }} / 5.0
                        </span>
                    @endif
                </div>

                @if ($item->reviews->isEmpty())
                    <p class="text-uno-muted small mb-0">No reviews yet for this item.</p>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach ($item->reviews as $review)
                            <div class="border-bottom pb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="small">{{ $review->reviewer->name }}</strong>
                                    <span class="small fw-semibold">★ {{ $review->rating }}/5</span>
                                </div>
                                <p class="small text-uno-muted mb-1">{{ $review->comment }}</p>
                                <div class="text-uno-muted" style="font-size: 0.72rem;">{{ $review->created_at->format('d M Y') }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Section: Product Summary & Sticky Rental Action --}}
        <div class="col-lg-5">
            <div class="sticky-lg-top" style="top: 90px; z-index: 10;">
                <div class="uno-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="uno-eyebrow">{{ $item->category->name }}</span>
                        <x-status-badge :status="$item->status" />
                    </div>

                    <h1 class="uno-display-lg mb-2">{{ $item->title }}</h1>

                    <div class="d-flex flex-wrap gap-3 small text-uno-muted mb-4">
                        <span class="d-inline-flex align-items-center gap-1">
                            <i data-lucide="map-pin" style="width: 14px; height: 14px;"></i>
                            {{ $item->location_city }}
                        </span>
                        <span class="d-inline-flex align-items-center gap-1">
                            <i data-lucide="tag" style="width: 14px; height: 14px;"></i>
                            {{ ucfirst(str_replace('_', ' ', $item->condition)) }}
                        </span>
                        <span class="d-inline-flex align-items-center gap-1">
                            <i data-lucide="eye" style="width: 14px; height: 14px;"></i>
                            {{ $item->views_count }} views
                        </span>
                    </div>

                    <div class="p-3 glass-panel mb-4">
                        <div class="uno-eyebrow mb-1">DAILY RENTAL RATE</div>
                        <x-price-display :amount="$item->price_per_day" size="lg" />
                        <div class="small text-uno-muted mt-2">
                            Deposit: <strong>Rp {{ number_format($item->deposit_amount, 0, ',', '.') }}</strong> &bull;
                            Duration: <strong>{{ $item->min_rental_days }}–{{ $item->max_rental_days }} days</strong>
                        </div>
                    </div>

                    <div class="small text-uno-muted mb-4 p-3 glass-panel">
                        <strong>Direct Agreement:</strong> U.N.O calculates estimated rental costs upfront. Payment is arranged directly between Owner and Renter. Owner responds within 24 hours.
                    </div>

                    @auth
                        @if (auth()->user()->isRenter())
                            <a href="{{ route('items.booking.create', $item) }}" class="btn btn-uno-primary w-100 mb-2 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="calendar-plus"></i>
                                <span>Rent Now</span>
                            </a>
                            <a href="{{ route('items.chat', $item) }}" class="btn btn-uno-outline bg-white w-100 mb-2 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="message-circle"></i>
                                <span>Chat Owner</span>
                            </a>
                            <x-favorite-button :item="$item" :favorited="$isFavorited ?? false" :full-width="true" />
                        @else
                            <div class="alert alert-light border small text-center mb-0">
                                Switch to Renter Mode or sign in as a Renter to request a booking.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-uno-primary w-100 mb-2 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                            <i data-lucide="calendar-plus"></i>
                            <span>Login to Rent Now</span>
                        </a>
                        <a href="{{ route('items.chat', $item) }}" class="btn btn-uno-outline bg-white w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                            <i data-lucide="message-circle"></i>
                            <span>Chat Owner</span>
                        </a>
                    @endauth
                </div>

                {{-- Owner Info --}}
                <div class="uno-card p-4">
                    <div class="uno-eyebrow mb-3">ITEM OWNER</div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold bg-uno-dark text-warning" style="width: 48px; height: 48px;">
                            {{ strtoupper(substr($item->owner->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $item->owner->name }}</div>
                            <div class="small">
                                @if ($item->owner->is_verified)
                                    <span style="color: #3C8D5A;" class="fw-medium d-inline-flex align-items-center gap-1">
                                        <i data-lucide="shield-check" style="width: 14px; height: 14px;"></i>
                                        KTP Verified Owner
                                    </span>
                                @else
                                    <span class="text-uno-muted">Standard Member</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Items --}}
    @if ($relatedItems->isNotEmpty())
        <section class="mt-5 pt-5 border-top">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <div class="uno-eyebrow mb-1">SIMILAR ITEMS</div>
                    <h3 class="uno-display-lg mb-0">You Might Also Need</h3>
                </div>
                <a href="{{ route('explore', ['category' => $item->category->slug]) }}" class="small fw-semibold text-dark text-decoration-none">View Category &rarr;</a>
            </div>
            <div class="row g-4">
                @foreach ($relatedItems as $rel)
                    <div class="col-sm-6 col-lg-3">
                        <x-product-card :item="$rel" :favorited="in_array($rel->id, $favoriteIds ?? [])" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mainImg = document.getElementById('mainItemImage');
    const thumbs = document.querySelectorAll('.item-thumb');
    if (!mainImg || !thumbs.length) return;

    thumbs.forEach(thumb => {
        thumb.addEventListener('click', function () {
            mainImg.src = this.dataset.full;
            thumbs.forEach(t => {
                t.classList.remove('border', 'border-2', 'border-dark');
                t.classList.add('opacity-75');
            });
            this.classList.add('border', 'border-2', 'border-dark');
            this.classList.remove('opacity-75');
        });
    });
});
</script>
@endpush
