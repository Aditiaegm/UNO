@if (request()->routeIs('home'))
    <header>
        <nav class="navbar navbar-expand-lg de-navbar" id="deMainNavbar" aria-label="Main Navigation">
            <div class="container">
                <a class="de-brand" href="#top">
                    <span class="de-brand-mark" aria-hidden="true"></span>
                    <span>U.N.O</span>
                </a>

                <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#unoPublicNavbar"
                    aria-controls="unoPublicNavbar" aria-expanded="false" aria-label="Toggle navigation menu">
                    <i data-lucide="menu" aria-hidden="true"></i>
                </button>

                <div class="collapse navbar-collapse" id="unoPublicNavbar">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                        <li class="nav-item">
                            <a class="nav-link active" href="#top">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('explore') }}">Explore</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#how-it-works">How It Works</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('about') }}">About</a>
                        </li>
                    </ul>

                    <div class="d-flex flex-wrap align-items-center gap-2 pt-2 pt-lg-0">
                        @auth
                            <x-notification-panel />

                            @if (auth()->user()->isRenter())
                                <a href="{{ route('renter.dashboard') }}" class="de-btn-outline-dark py-2 px-3">
                                    <span>{{ auth()->user()->name }}</span>
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="de-btn-primary py-2 px-3">
                                    <span>Dashboard</span>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="de-btn-outline-dark py-2 px-3">Log In</a>
                            <a href="{{ route('register') }}" class="de-btn-primary py-2 px-3">Create Renter Account</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>
@else
    <header class="uno-navbar-wrap">
        <nav class="navbar navbar-expand-lg uno-navbar container" aria-label="Main Navigation">
            <a class="uno-brand" href="{{ url('/') }}">
                <span class="uno-brand-badge" aria-hidden="true">U</span>
                <span>U.N.O</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#unoPublicNavbar"
                aria-controls="unoPublicNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <i data-lucide="menu" aria-hidden="true"></i>
            </button>

            <div class="collapse navbar-collapse" id="unoPublicNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('explore*') ? 'active' : '' }}" href="{{ route('explore') }}">Explore Gear</a>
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
                            <a href="{{ route('renter.dashboard') }}" class="btn btn-uno-outline btn-sm d-inline-flex align-items-center gap-2">
                                <i data-lucide="user" aria-hidden="true"></i>
                                <span>{{ auth()->user()->name }}</span>
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-uno-primary btn-sm d-inline-flex align-items-center gap-2">
                                <i data-lucide="layout-dashboard" aria-hidden="true"></i>
                                <span>Dashboard</span>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-uno-outline btn-sm">Log In</a>
                        <a href="{{ route('register') }}" class="btn btn-uno-primary btn-sm">Create Account</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>
@endif
