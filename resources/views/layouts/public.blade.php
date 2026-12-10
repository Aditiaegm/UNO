<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'U.N.O | Use Not Own Rental Marketplace')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/uno.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 {{ request()->routeIs('home') ? 'uno-landing-dark' : '' }}">
    <div id="unoPageCurtain" class="uno-page-curtain" aria-hidden="true"></div>
    @unless (request()->routeIs('home'))
        <canvas id="unoAmbientBgCanvas" class="uno-ambient-canvas" aria-hidden="true"></canvas>
    @endunless

    <div class="d-flex flex-column min-vh-100 uno-page-shell-z">
        <x-navbar />

        <main class="flex-grow-1">
            @yield('content')
        </main>

        <x-footer />
    </div>
    <x-confirm-dialog />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="{{ asset('js/uno.js') }}" defer></script>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/js/uno-motion.js'])
        @unless (request()->routeIs('home'))
            @vite(['resources/js/uno-3d-bundle.js'])
        @endunless
    @endif
    @stack('scripts')
</body>
</html>
