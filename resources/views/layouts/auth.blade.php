<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Authentication – U.N.O')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/uno.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div id="unoPageCurtain" class="uno-page-curtain" aria-hidden="true"></div>
    <canvas id="unoAmbientBgCanvas" class="uno-ambient-canvas" aria-hidden="true"></canvas>
    <div class="uno-page-shell-z">
    @hasSection('full_layout')
        @yield('full_layout')
    @else
        <div class="uno-auth-wrapper d-flex align-items-center justify-content-center p-3">
            <div class="uno-auth-card" style="max-width: 440px;">
                <div class="text-center mb-4">
                    <a href="{{ url('/') }}" class="uno-brand justify-content-center">
                        <span class="uno-brand-dot"></span>
                        <span>U.N.O</span>
                    </a>
                    <p class="text-uno-muted small mt-2 mb-0">@yield('subtitle', 'Use Not Own – Editorial Rental Marketplace')</p>
                </div>

                <x-alert />

                @yield('content')
            </div>
        </div>
    @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="{{ asset('js/uno.js') }}" defer></script>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/js/uno-motion.js', 'resources/js/uno-3d-bundle.js'])
    @endif
    @stack('scripts')
</body>
</html>
