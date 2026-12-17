@props(['role' => 'renter', 'links' => []])

<aside id="unoSidebar" class="uno-sidebar">
    <a href="{{ url('/') }}" class="sidebar-brand uno-brand" aria-label="U.N.O Home">
        <x-uno-logo variant="horizontal" size="sm" theme="dark" :show-tagline="false" />
    </a>

    <div class="px-4 pt-3 pb-2" style="font-family: 'Sora', sans-serif; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.13em; text-transform: uppercase; color: var(--uno-rose);">
        {{ ucfirst($role) }} Workspace
    </div>

    <nav class="nav flex-column flex-grow-1 pb-3 overflow-auto">
        @foreach ($links as $link)
            <a href="{{ $link['url'] }}" class="nav-link {{ $link['active'] ?? false ? 'active' : '' }}">
                @if (!empty($link['lucide']))
                    <i data-lucide="{{ $link['lucide'] }}"></i>
                @else
                    <i class="bi {{ $link['icon'] ?? 'bi-circle' }}"></i>
                @endif
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="p-3 d-flex flex-column gap-1" style="border-top: 1px solid rgba(197, 140, 131, 0.20);">
        <a href="{{ url('/explore') }}" class="nav-link m-0">
            <i data-lucide="compass"></i>
            <span>Explore Marketplace</span>
        </a>
        <a href="{{ url('/maps') }}" class="nav-link m-0">
            <i data-lucide="map-pin"></i>
            <span>U.N.O Maps</span>
        </a>
    </div>
</aside>
