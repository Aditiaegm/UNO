@props(['title' => 'Dashboard', 'mode' => null])

<header class="uno-topbar">
    <div class="d-flex align-items-center gap-3 flex-grow-1">
        <button id="unoSidebarToggle" class="btn btn-sm btn-uno-outline d-lg-none px-2 py-1" type="button" aria-label="Toggle Menu">
            <i data-lucide="menu"></i>
        </button>
        <h5 class="mb-0 fw-bold d-none d-sm-block">{{ $title }}</h5>

        <form action="{{ route('explore') }}" method="GET" class="d-none d-md-flex ms-lg-4 flex-grow-1" style="max-width: 320px;">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white bg-opacity-75 border-end-0 text-uno-muted" style="border-color: rgba(31,31,31,0.14); border-radius: 12px 0 0 12px;">
                    <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                </span>
                <input type="text" name="q" class="form-control border-start-0" placeholder="Search marketplace..." style="border-radius: 0 12px 12px 0;">
            </div>
        </form>
    </div>

    <div class="d-flex align-items-center gap-2">
        <x-notification-panel />

        @if ($mode === 'owner')
            <span class="badge rounded-pill px-3 py-2 d-none d-md-inline-flex align-items-center gap-1" style="background-color: var(--uno-rose-soft); color: var(--uno-oxblood); border: 1px solid rgba(118,47,62,0.22);">
                Owner Mode
            </span>
            @if (auth()->check() && auth()->user()->isRenter())
                <form method="POST" action="{{ route('switch-mode') }}" class="m-0">
                    @csrf
                    <input type="hidden" name="mode" value="renter">
                    <button type="submit" class="btn btn-sm btn-uno-outline">Switch to Renter</button>
                </form>
            @endif
        @elseif ($mode === 'renter')
            <span class="badge rounded-pill px-3 py-2 d-none d-md-inline-flex align-items-center gap-1" style="background-color: var(--uno-cream); color: var(--uno-charcoal); border: 1px solid var(--uno-border);">
                Renter Mode
            </span>
            @if (auth()->check() && auth()->user()->isOwner())
                <form method="POST" action="{{ route('switch-mode') }}" class="m-0">
                    @csrf
                    <input type="hidden" name="mode" value="owner">
                    <button type="submit" class="btn btn-sm btn-uno-primary">Switch to Owner</button>
                </form>
            @else
                <a href="{{ route('become-owner.create') }}" class="btn btn-sm btn-uno-primary">Become an Owner</a>
            @endif
        @elseif ($mode === 'admin')
            <span class="badge rounded-pill px-3 py-2 d-none d-md-inline" style="background-color: var(--uno-oxblood); color: #FFFFFF;">
                Admin
            </span>
        @endif

        <div class="dropdown">
            <button class="btn btn-sm btn-uno-outline dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" style="width: 22px; height: 22px; font-size: 11px; background-color: var(--uno-oxblood); color: var(--uno-rose);">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </span>
                <span class="d-none d-xl-inline">{{ auth()->user()->name ?? 'Account' }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item small" href="{{ route('explore') }}">Explore Marketplace</a></li>
                <li><a class="dropdown-item small" href="{{ route('notifications.index') }}">Notifications</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item small text-danger fw-semibold">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
