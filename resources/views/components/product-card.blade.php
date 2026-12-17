@props(['item', 'favorited' => false, 'tall' => false])

<div class="uno-card uno-card-hover h-100 d-flex flex-column overflow-hidden">
    <div class="uno-product-media" style="{{ $tall ? 'aspect-ratio: 4 / 4;' : '' }}">
        <a href="{{ route('items.show', $item->slug) }}" class="d-block w-100 h-100">
            <img src="{{ $item->displayImageUrl() }}" alt="{{ $item->title }}" loading="lazy">
        </a>

        <div class="position-absolute top-0 end-0 m-2">
            <x-favorite-button :item="$item" :favorited="$favorited" />
        </div>

        <div class="position-absolute bottom-0 start-0 m-2">
            <x-status-badge :status="$item->status" />
        </div>
    </div>

    <div class="p-3 p-lg-3 d-flex flex-column flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
            <span class="uno-eyebrow text-truncate" style="font-size: 0.65rem;">{{ $item->category->name ?? 'Item' }}</span>
            <span class="small text-uno-muted d-inline-flex align-items-center gap-1 flex-shrink-0" style="font-size: 0.74rem;">
                <i data-lucide="map-pin" style="width: 12px; height: 12px;" aria-hidden="true"></i>
                {{ $item->location_city }}
            </span>
        </div>

        <a href="{{ route('items.show', $item->slug) }}" class="text-decoration-none mb-1" style="color: var(--uno-charcoal);">
            <h6 class="fw-bold mb-0" style="font-size: 0.98rem; line-height: 1.35;">
                {{ Str::limit($item->title, 44) }}
            </h6>
        </a>

        <div class="small text-uno-muted mb-2 d-flex justify-content-between align-items-center gap-2" style="font-size: 0.75rem;">
            <span class="d-inline-flex align-items-center gap-1 text-truncate">
                <span>{{ $item->owner->name ?? 'Owner' }}</span>
                @if ($item->owner && $item->owner->is_verified)
                    <i data-lucide="shield-check" style="width: 12px; height: 12px; color: var(--uno-success);" title="KTP Verified Owner" aria-hidden="true"></i>
                @endif
            </span>
            @if (isset($item->reviews_avg_rating) && (float) $item->reviews_avg_rating > 0)
                <span class="d-inline-flex align-items-center gap-1 fw-semibold flex-shrink-0" style="color: var(--uno-charcoal);">
                    <i data-lucide="star" style="width: 12px; height: 12px; color: var(--uno-wine); fill: var(--uno-wine);" aria-hidden="true"></i>
                    <span>{{ number_format((float) $item->reviews_avg_rating, 1) }}</span>
                    @if (!empty($item->reviews_count))
                        <span class="text-uno-muted fw-normal">({{ $item->reviews_count }})</span>
                    @endif
                </span>
            @else
                <span class="flex-shrink-0">{{ ucfirst(str_replace('_', ' ', $item->condition)) }}</span>
            @endif
        </div>

        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center" style="border-color: var(--uno-border) !important;">
            <x-price-display :amount="$item->price_per_day" />
            <a href="{{ route('items.show', $item->slug) }}" class="small fw-semibold text-uno-wine text-decoration-none d-inline-flex align-items-center gap-1">
                <span>View</span>
                <i data-lucide="arrow-up-right" style="width: 14px; height: 14px;" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</div>
