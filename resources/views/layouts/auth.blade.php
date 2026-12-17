<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Authentication – U.N.O')</title>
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
    <canvas id="unoAmbientBgCanvas" class="uno-ambient-canvas" aria-hidden="true"></canvas>
    <div class="uno-page-shell-z">
    @hasSection('full_layout')
        @yield('full_layout')
    @else
        <div class="uno-auth-wrapper d-flex align-items-center justify-content-center p-3 p-md-4">
            <div class="uno-card overflow-hidden w-100" style="max-width: 480px;">
                <div class="uno-oxblood-panel rounded-0 border-0 p-4 text-center">
                    <a href="{{ url('/') }}" class="uno-brand justify-content-center text-white" aria-label="U.N.O Home">
                        <x-uno-logo variant="horizontal" size="md" theme="dark" :animated="true" />
                    </a>
                    <p class="small mt-2 mb-0" style="color: rgba(242, 234, 223, 0.78);">@yield('subtitle', 'Use Not Own Editorial Rental Marketplace')</p>
                </div>

                <div class="p-4 p-md-5 bg-white">
                    <x-alert />
                    @yield('content')
                </div>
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
