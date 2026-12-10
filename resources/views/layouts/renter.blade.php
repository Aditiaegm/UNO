<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Renter Workspace – U.N.O')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/uno.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div id="unoPageCurtain" class="uno-page-curtain" aria-hidden="true"></div>
    @php
        $renterLinks = [
            ['label' => 'Overview', 'url' => url('/renter/dashboard'), 'lucide' => 'layout-dashboard', 'active' => request()->is('renter/dashboard')],
            ['label' => 'Explore Items', 'url' => url('/explore'), 'lucide' => 'compass', 'active' => request()->is('explore*') || request()->is('items/*')],
            ['label' => 'My Bookings', 'url' => url('/renter/bookings'), 'lucide' => 'calendar-check', 'active' => request()->is('renter/bookings*')],
            ['label' => 'Favorites', 'url' => url('/renter/favorites'), 'lucide' => 'heart', 'active' => request()->is('renter/favorites*')],
            ['label' => 'Chat', 'url' => url('/renter/chat'), 'lucide' => 'message-circle', 'active' => request()->is('messages*') || request()->is('renter/chat*')],
            ['label' => 'Complaints', 'url' => url('/renter/complaints'), 'lucide' => 'flag', 'active' => request()->is('renter/complaints*')],
            ['label' => 'Notifications', 'url' => url('/notifications'), 'lucide' => 'bell', 'active' => request()->is('notifications*')],
            ['label' => 'Activity History', 'url' => url('/renter/activity'), 'lucide' => 'clock', 'active' => request()->is('renter/activity*')],
            ['label' => 'Settings', 'url' => url('/renter/profile'), 'lucide' => 'settings', 'active' => request()->is('renter/profile*') || request()->is('verification*')],
        ];
    @endphp

    <div class="uno-dashboard-wrapper">
        <x-sidebar role="renter" :links="$renterLinks" />

        <div class="uno-dashboard-main">
            <x-dashboard-header :title="View::yieldContent('page-title', 'Renter Marketplace')" mode="renter" />

            <main class="uno-content">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>

    <x-confirm-dialog />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="{{ asset('js/uno.js') }}" defer></script>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/js/uno-motion.js'])
    @endif
    @stack('scripts')
</body>
</html>
