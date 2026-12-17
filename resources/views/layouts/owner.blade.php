<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Owner Workspace – U.N.O')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/uno-symbol-badge.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/uno.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div id="unoPageCurtain" class="uno-page-curtain" aria-hidden="true">
        <x-uno-logo variant="primary" size="md" theme="dark" :animated="true" class="uno-logo-loading" />
    </div>
    @php
        $ownerLinks = [
            ['label' => 'Overview', 'url' => url('/owner/dashboard'), 'lucide' => 'layout-dashboard', 'active' => request()->is('owner/dashboard')],
            ['label' => 'My Items', 'url' => url('/owner/items'), 'lucide' => 'package', 'active' => request()->is('owner/items') || request()->is('owner/items/*/edit')],
            ['label' => 'Add New Item', 'url' => url('/owner/items/create'), 'lucide' => 'plus-square', 'active' => request()->is('owner/items/create')],
            ['label' => 'Booking Management', 'url' => url('/owner/bookings'), 'lucide' => 'calendar-check', 'active' => request()->is('owner/bookings*')],
            ['label' => 'Availability Calendar', 'url' => url('/owner/availability'), 'lucide' => 'calendar-range', 'active' => request()->is('owner/availability*')],
            ['label' => 'Reviews', 'url' => url('/owner/reviews'), 'lucide' => 'star', 'active' => request()->is('owner/reviews*')],
            ['label' => 'Chat', 'url' => url('/messages'), 'lucide' => 'message-circle', 'active' => request()->is('messages*')],
            ['label' => 'Notifications', 'url' => url('/notifications'), 'lucide' => 'bell', 'active' => request()->is('notifications*')],
            ['label' => 'Activity History', 'url' => url('/owner/activity'), 'lucide' => 'clock', 'active' => request()->is('owner/activity*')],
            ['label' => 'Settings', 'url' => url('/owner/profile'), 'lucide' => 'settings', 'active' => request()->is('owner/profile*') || request()->is('verification*')],
        ];
    @endphp

    <div class="uno-dashboard-wrapper">
        <x-sidebar role="owner" :links="$ownerLinks" />

        <div class="uno-dashboard-main">
            <x-dashboard-header :title="View::yieldContent('page-title', 'Owner Workspace')" mode="owner" />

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
