<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'U.N.O Marketplace - Rent Instead of Owning')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/uno-symbol-badge.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/uno.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 uno-has-mobile-dock">
    <div id="unoPageCurtain" class="uno-page-curtain" aria-hidden="true">
        <x-uno-logo variant="primary" size="md" theme="dark" :animated="true" class="uno-logo-loading" />
    </div>

    <x-renter-navbar />

    <main class="flex-grow-1">
        @if (session('success') || session('error') || session('warning') || session('info') || $errors->any())
            <div class="container pt-3">
                <x-alert />
            </div>
        @endif

        @yield('content')
    </main>

    <x-footer />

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
