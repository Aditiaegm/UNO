@props(['role' => 'renter', 'links' => []])

<aside id="unoSidebar" class="uno-sidebar">
    <a href="{{ url('/') }}" class="sidebar-brand uno-brand">
        <span class="uno-brand-badge">U</span>
        <span>U.N.O</span>
    </a>

    <div class="px-4 pt-3 pb-2 uno-eyebrow" style="font-size: 0.68rem;">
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

    <div class="p-3" style="border-top: 1px solid rgba(31, 31, 31, 0.08);">
        <a href="{{ url('/explore') }}" class="nav-link m-0">
            <i data-lucide="compass"></i>
            <span>Explore Marketplace</span>
        </a>
    </div>
</aside>
