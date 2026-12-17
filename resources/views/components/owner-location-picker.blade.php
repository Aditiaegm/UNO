@props(['item' => null])

@php
    $latValue = old('latitude', $item?->latitude);
    $lngValue = old('longitude', $item?->longitude);
    $pickupValue = old('pickup_location', $item?->pickup_location);
    $descValue = old('location_description', $item?->location_description);
    $defaultLoc = config('marketplace.default_location');
    $hubPresets = config('marketplace.area_hubs', []);
@endphp

<div class="col-12"
     data-uno-location-picker
     data-default-lat="{{ $defaultLoc['latitude'] }}"
     data-default-lng="{{ $defaultLoc['longitude'] }}"
     data-default-zoom="{{ $defaultLoc['zoom'] }}">
    <div class="glass-panel p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <div class="uno-eyebrow" style="font-size: 0.65rem;">PUBLIC PICKUP LOCATION</div>
                <h6 class="fw-bold mb-0">Pin Safe Handover Point on U.N.O Maps</h6>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-uno-outline btn-sm d-inline-flex align-items-center gap-1" data-picker-locate>
                    <i data-lucide="locate-fixed" style="width: 15px; height: 15px;"></i>
                    <span>Use Current Location</span>
                </button>
                @if ($item)
                    <button type="button"
                            class="btn btn-uno-primary btn-sm"
                            data-picker-api-save
                            data-endpoint="{{ url('/api/items/' . $item->id . '/location') }}">
                        Save Location Now
                    </button>
                @endif
            </div>
        </div>

        <p class="small text-uno-muted mb-3">
            Privacy reminder: Choose a public hub (station plaza, mall lobby, park gate, or campus court). Do not place pins on private residential home addresses. Click or drag the Wine location marker to adjust coordinates.
        </p>

        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="small fw-semibold text-uno-muted align-self-center">Karawang pickup hubs:</span>
            @foreach ($hubPresets as $hub)
                <button type="button"
                        class="uno-cat-pill py-1 px-3 small"
                        data-city-preset
                        data-lat="{{ $hub['lat'] }}"
                        data-lng="{{ $hub['lng'] }}"
                        data-city="{{ $hub['city'] }}"
                        data-label="{{ $hub['label'] }}">
                    {{ $hub['city'] }}
                </button>
            @endforeach
        </div>

        <div data-picker-map style="height: 290px; border-radius: 14px; border: 1px solid rgba(31,31,31,0.16); overflow: hidden; background: #EFECE2;" class="mb-3"></div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="small fw-semibold text-dark" data-picker-coords-label>
                @if ($latValue !== null && $lngValue !== null)
                    Pinned: {{ number_format((float) $latValue, 5) }}, {{ number_format((float) $lngValue, 5) }}
                @else
                    No map pin set yet (click the map above to pin a pickup point).
                @endif
            </span>
        </div>

        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Latitude</label>
                <input type="number" step="0.0000001" min="-90" max="90" name="latitude" value="{{ $latValue }}" class="form-control form-control-sm" data-picker-lat placeholder="{{ $defaultLoc['latitude'] }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Longitude</label>
                <input type="number" step="0.0000001" min="-180" max="180" name="longitude" value="{{ $lngValue }}" class="form-control form-control-sm" data-picker-lng placeholder="{{ $defaultLoc['longitude'] }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Public Pickup Landmark</label>
                <input type="text" name="pickup_location" value="{{ $pickupValue }}" class="form-control form-control-sm" data-picker-pickup placeholder="e.g. Alun-Alun Karawang / Resinda Park Mall Lobby">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold small">Handover Notes (Optional)</label>
                <input type="text" name="location_description" value="{{ $descValue }}" class="form-control form-control-sm" data-picker-desc placeholder="e.g. Ground floor drop-off point beside main entrance cafe">
            </div>
        </div>

        <div class="small text-uno-muted mt-2" data-picker-status></div>
    </div>
</div>
