<header class="uno-navbar-wrap">
    <nav class="navbar navbar-expand-lg uno-navbar container" aria-label="Main Navigation">
        <a class="uno-brand" href="{{ url('/') }}" aria-label="U.N.O Home">
            <x-uno-logo variant="horizontal" size="sm" theme="dark" :animated="true" />
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#unoPublicNavbar"
            aria-controls="unoPublicNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <i data-lucide="menu" aria-hidden="true"></i>
        </button>

        <div class="collapse navbar-collapse" id="unoPublicNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('explore*') || request()->is('maps*') ? 'active' : '' }}"
                       href="{{ route('explore') }}"
                       id="unoExploreDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        Explore
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="unoExploreDropdown">
                        <li>
                            <a class="dropdown-item fw-semibold" href="{{ route('explore') }}">All Rental Items</a>
                        </li>
                        <li>
                            <a class="dropdown-item fw-semibold d-flex align-items-center gap-2" href="{{ route('maps.index') }}">
                                <i data-lucide="map-pin" style="width: 15px; height: 15px; color: var(--uno-wine);" aria-hidden="true"></i>
                                <span>Maps (Nearby Gear)</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#how-it-works') }}">How It Works</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ route('about') }}">About U.N.O</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <x-notification-panel />

                    @if (auth()->user()->isRenter())
                        <a href="{{ route('renter.dashboard') }}" class="btn btn-uno-outline-light btn-sm d-inline-flex align-items-center gap-2">
                            <i data-lucide="user" aria-hidden="true"></i>
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-uno-rose btn-sm d-inline-flex align-items-center gap-2">
                            <i data-lucide="layout-dashboard" aria-hidden="true"></i>
                            <span>Dashboard</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-uno-outline-light btn-sm">Log In</a>
                    <a href="{{ route('register') }}" class="btn btn-uno-rose btn-sm">Create Account</a>
                @endauth
            </div>
        </div>
    </nav>
</header>
