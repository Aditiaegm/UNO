<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Console – U.N.O')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/uno.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div id="unoPageCurtain" class="uno-page-curtain" aria-hidden="true"></div>
    @php
        $adminLinks = [
            ['label' => 'Overview', 'url' => url('/admin/dashboard'), 'lucide' => 'layout-dashboard', 'active' => request()->is('admin/dashboard')],
            ['label' => 'User Management', 'url' => url('/admin/users'), 'lucide' => 'users', 'active' => request()->is('admin/users*') || request()->is('admin/owner-applications*')],
            ['label' => 'KTP Verification', 'url' => url('/admin/verifications'), 'lucide' => 'shield-check', 'active' => request()->is('admin/verifications*')],
            ['label' => 'Complaints', 'url' => url('/admin/complaints'), 'lucide' => 'flag', 'active' => request()->is('admin/complaints*')],
            ['label' => 'Review Management', 'url' => url('/admin/reviews'), 'lucide' => 'star', 'active' => request()->is('admin/reviews*')],
            ['label' => 'Activity History', 'url' => url('/admin/logs'), 'lucide' => 'file-text', 'active' => request()->is('admin/logs*')],
            ['label' => 'Settings', 'url' => url('/admin/settings'), 'lucide' => 'settings', 'active' => request()->is('admin/settings*')],
        ];
    @endphp

    <div class="uno-dashboard-wrapper">
        <x-sidebar role="admin" :links="$adminLinks" />

        <div class="uno-dashboard-main">
            <x-dashboard-header :title="View::yieldContent('page-title', 'Admin Console')" mode="admin" />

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
