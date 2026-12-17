@props(['action' => null])

<form action="{{ $action ?? route('explore') }}" method="GET" class="uno-card p-2">
    <div class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-transparent border-0 text-uno-muted">
                    <i data-lucide="search"></i>
                </span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control border-0 bg-transparent shadow-none" placeholder="Search cameras, bikes, drills...">
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-transparent border-0 text-uno-muted">
                    <i data-lucide="map-pin"></i>
                </span>
                <input type="text" name="city" value="{{ request('city') }}" class="form-control border-0 bg-transparent shadow-none" placeholder="Area / City (e.g. Karawang Barat, Klari)">
            </div>
        </div>
        <div class="col-md-3 d-grid">
            <button type="submit" class="btn btn-uno-primary">Explore Items</button>
        </div>
    </div>
</form>
