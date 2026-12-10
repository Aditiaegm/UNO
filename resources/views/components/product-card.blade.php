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

    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="uno-eyebrow" style="font-size: 0.65rem;">{{ $item->category->name ?? 'Item' }}</span>
            <span class="small text-uno-muted d-inline-flex align-items-center gap-1" style="font-size: 0.74rem;">
                <i data-lucide="map-pin" style="width: 12px; height: 12px;"></i>
                {{ $item->location_city }}
            </span>
        </div>

        <a href="{{ route('items.show', $item->slug) }}" class="text-decoration-none text-dark mb-2">
            <h6 class="fw-bold mb-0" style="font-size: 0.96rem;">
                {{ Str::limit($item->title, 44) }}
            </h6>
        </a>

        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center" style="border-color: rgba(31,31,31,0.08) !important;">
            <x-price-display :amount="$item->price_per_day" />
            <a href="{{ route('items.show', $item->slug) }}" class="small fw-semibold text-dark text-decoration-none d-inline-flex align-items-center gap-1">
                <span>View</span>
                <i data-lucide="arrow-up-right" style="width: 14px; height: 14px;"></i>
            </a>
        </div>
    </div>
</div>
