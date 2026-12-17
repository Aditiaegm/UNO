@php
    $user = auth()->user();
    $unreadChatCount = 0;

    if ($user) {
        $unreadChatCount = \App\Models\Message::whereHas('conversation', function ($q) use ($user) {
            $q->where('renter_id', $user->id);
        })->where('sender_id', '!=', $user->id)->whereNull('read_at')->count();
    }

    $isHome = request()->routeIs('renter.dashboard');
    $isExplore = request()->routeIs('explore') || request()->routeIs('items.show');
    $isMaps = request()->routeIs('maps.index');
    $isRentals = request()->routeIs('renter.bookings.*');
    $isWishlist = request()->routeIs('renter.favorites.*');
    $isChat = request()->routeIs('renter.chat.*') || request()->routeIs('messages.*');
    $isProfile = request()->routeIs('renter.profile*')
        || request()->routeIs('renter.reviews*')
        || request()->routeIs('renter.complaints.*')
        || request()->routeIs('renter.activity*')
        || request()->routeIs('verification.*');
@endphp

<header class="uno-navbar-wrap">
    <nav class="navbar navbar-expand-lg uno-navbar container" aria-label="Renter Marketplace Navigation">
        <a class="uno-brand" href="{{ route('renter.dashboard') }}" aria-label="U.N.O Marketplace Home">
            <x-uno-logo variant="horizontal" size="sm" theme="dark" :animated="true" />
        </a>

        <div class="d-flex align-items-center gap-2 d-lg-none">
            @if ($user)
                <x-notification-panel />
            @endif
            <button class="navbar-toggler border-0 shadow-none text-white p-1" type="button" data-bs-toggle="collapse"
                data-bs-target="#unoRenterNavbar" aria-controls="unoRenterNavbar" aria-expanded="false"
                aria-label="Toggle marketplace menu">
                <i data-lucide="menu" aria-hidden="true"></i>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="unoRenterNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1 mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link uno-renter-nav-pill {{ $isHome ? 'active' : '' }}" href="{{ route('renter.dashboard') }}">
                        <i data-lucide="home" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                        <span>Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link uno-renter-nav-pill {{ $isExplore ? 'active' : '' }}" href="{{ route('explore') }}">
                        <i data-lucide="compass" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                        <span>Explore</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link uno-renter-nav-pill {{ $isMaps ? 'active' : '' }}" href="{{ route('maps.index') }}">
                        <i data-lucide="map-pin" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                        <span>Maps</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link uno-renter-nav-pill {{ $isRentals ? 'active' : '' }}" href="{{ route('renter.bookings.index') }}">
                        <i data-lucide="shopping-bag" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                        <span>My Rentals</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link uno-renter-nav-pill {{ $isWishlist ? 'active' : '' }}" href="{{ route('renter.favorites.index') }}">
                        <i data-lucide="heart" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                        <span>Wishlist</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link uno-renter-nav-pill {{ $isChat ? 'active' : '' }}" href="{{ route('renter.chat.index') }}">
                        <i data-lucide="message-circle" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                        <span>Chat</span>
                        @if ($unreadChatCount > 0)
                            <span class="uno-renter-chat-badge">{{ $unreadChatCount }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item d-lg-none">
                    <a class="nav-link uno-renter-nav-pill {{ $isProfile ? 'active' : '' }}" href="{{ route('renter.profile.index') }}">
                        <i data-lucide="user" style="width: 15px; height: 15px;" aria-hidden="true"></i>
                        <span>Profile</span>
                    </a>
                </li>
            </ul>

            @if ($user)
                <div class="d-flex flex-wrap align-items-center gap-2 pt-2 pt-lg-0 border-top border-lg-0"
                    style="border-color: rgba(242, 234, 223, 0.16) !important;">
                    <div class="d-none d-lg-block">
                        <x-notification-panel />
                    </div>

                    @if ($user->isOwner())
                        <form method="POST" action="{{ route('switch-mode') }}" class="m-0">
                            @csrf
                            <input type="hidden" name="mode" value="owner">
                            <button type="submit" class="btn btn-uno-rose btn-sm px-3" style="min-height: 38px;">
                                <i data-lucide="briefcase" style="width: 14px; height: 14px;" aria-hidden="true"></i>
                                <span>Owner Mode</span>
                            </button>
                        </form>
                    @endif

                    <div class="dropdown">
                        <button class="btn btn-uno-outline-light btn-sm dropdown-toggle d-inline-flex align-items-center gap-2 px-3 {{ $isProfile ? 'border-white' : '' }}"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false" style="min-height: 38px;">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold"
                                style="width: 24px; height: 24px; background: var(--uno-rose); color: var(--uno-oxblood); font-size: 0.72rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                            <span class="d-none d-xl-inline">{{ Str::limit($user->name, 16) }}</span>
                            <span class="d-lg-none">Account</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg p-2" style="min-width: 240px; border-radius: 16px;">
                            <li class="px-3 py-2 border-bottom mb-1" style="border-color: var(--uno-border) !important;">
                                <div class="fw-bold small" style="color: var(--uno-charcoal);">{{ $user->name }}</div>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="text-uno-muted" style="font-size: 0.73rem;">Renter Account</span>
                                    @if ($user->is_verified)
                                        <span class="uno-badge uno-badge-approved" style="font-size: 0.65rem;">Verified</span>
                                    @else
                                        <span class="uno-badge uno-badge-pending" style="font-size: 0.65rem;">Verify KTP</span>
                                    @endif
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small fw-semibold" href="{{ route('renter.profile.index') }}">
                                    <i data-lucide="user" style="width: 15px; height: 15px; color: var(--uno-wine);"></i>
                                    <span>Profile &amp; Settings</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small" href="{{ route('verification.index') }}">
                                    <i data-lucide="shield-check" style="width: 15px; height: 15px; color: var(--uno-wine);"></i>
                                    <span>KTP Verification</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small" href="{{ route('renter.reviews.index') }}">
                                    <i data-lucide="star" style="width: 15px; height: 15px; color: var(--uno-wine);"></i>
                                    <span>My Reviews</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small" href="{{ route('renter.complaints.index') }}">
                                    <i data-lucide="flag" style="width: 15px; height: 15px; color: var(--uno-wine);"></i>
                                    <span>Resolution Center</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small" href="{{ route('renter.activity.index') }}">
                                    <i data-lucide="history" style="width: 15px; height: 15px; color: var(--uno-wine);"></i>
                                    <span>Activity History</span>
                                </a>
                            </li>
                            @unless ($user->isOwner())
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small fw-bold"
                                        style="color: var(--uno-wine);" href="{{ route('become-owner.create') }}">
                                        <i data-lucide="sparkles" style="width: 15px; height: 15px;"></i>
                                        <span>List Your Belongings</span>
                                    </a>
                                </li>
                            @endunless
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small text-danger fw-semibold">
                                        <i data-lucide="log-out" style="width: 15px; height: 15px;"></i>
                                        <span>Log Out</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </nav>
</header>

<nav class="uno-mobile-bottom-nav d-lg-none" aria-label="Mobile Marketplace Dock">
    <a class="uno-mobile-bottom-link {{ $isHome ? 'active' : '' }}" href="{{ route('renter.dashboard') }}">
        <i data-lucide="home" aria-hidden="true"></i>
        <span>Home</span>
    </a>
    <a class="uno-mobile-bottom-link {{ $isExplore ? 'active' : '' }}" href="{{ route('explore') }}">
        <i data-lucide="compass" aria-hidden="true"></i>
        <span>Explore</span>
    </a>
    <a class="uno-mobile-bottom-link {{ $isMaps ? 'active' : '' }}" href="{{ route('maps.index') }}">
        <i data-lucide="map-pin" aria-hidden="true"></i>
        <span>Maps</span>
    </a>
    <a class="uno-mobile-bottom-link {{ $isRentals ? 'active' : '' }}" href="{{ route('renter.bookings.index') }}">
        <i data-lucide="shopping-bag" aria-hidden="true"></i>
        <span>Rentals</span>
    </a>
    <a class="uno-mobile-bottom-link {{ $isProfile ? 'active' : '' }}" href="{{ route('renter.profile.index') }}">
        <i data-lucide="user" aria-hidden="true"></i>
        <span>Profile</span>
    </a>
</nav>
