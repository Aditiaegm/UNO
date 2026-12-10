@props(['item'])

@php
    $galleryUrls = $item->galleryImageUrls();
@endphp

<div class="uno-card overflow-hidden">
    <div class="bg-uno-cream d-flex align-items-center justify-content-center" style="height: 440px;">
        <img id="mainItemImage"
             src="{{ $galleryUrls[0] }}"
             alt="{{ $item->title }}"
             class="w-100 h-100 object-fit-cover">
    </div>

    @if (count($galleryUrls) > 1)
        <div class="p-3 d-flex gap-2 overflow-auto border-top" style="background: rgba(255,255,255,0.58); border-color: rgba(255,255,255,0.85) !important;">
            @foreach ($galleryUrls as $index => $url)
                <img src="{{ $url }}"
                     alt="{{ $item->title }}"
                     class="item-thumb {{ $index === 0 ? 'border border-2 border-dark' : 'opacity-75' }}"
                     style="width: 78px; height: 78px; object-fit: cover; cursor: pointer; border-radius: 10px;"
                     loading="lazy"
                     data-full="{{ $url }}">
            @endforeach
        </div>
    @endif
</div>
