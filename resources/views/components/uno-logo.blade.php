@props([
    'variant' => 'horizontal',
    'size' => 'md',
    'theme' => 'dark',
    'animated' => false,
    'showTagline' => true,
    'class' => '',
])

@php
    $uid = 'unoL' . \Illuminate\Support\Str::random(6);

    $heights = match ($variant) {
        'symbol' => [
            'xs' => 24,
            'sm' => 30,
            'md' => 42,
            'lg' => 64,
            'xl' => 88,
        ],
        'primary' => [
            'xs' => 44,
            'sm' => 60,
            'md' => 84,
            'lg' => 112,
            'xl' => 136,
        ],
        default => [
            'xs' => 26,
            'sm' => 36,
            'md' => 46,
            'lg' => 60,
            'xl' => 76,
        ],
    };

    $h = $heights[$size] ?? $heights['md'];

    $isMonoLight = $theme === 'mono-light';
    $isMonoDark = $theme === 'mono-dark';
    $isLight = $theme === 'light';

    // Ribbon & wordmark colors strictly adhering to U.N.O Oxblood & Cream guide
    if ($isMonoLight) {
        $wordmarkColor = '#FFFFFF';
        $taglineColor = '#FFFFFF';
        $dividerColor = '#FFFFFF';
        $starColor = '#FFFFFF';
        $orbitStart = '#FFFFFF';
        $orbitEnd = '#FFFFFF';
        $heroStops = ['#FFFFFF', '#FFFFFF', '#FFFFFF'];
        $foldStops = ['#FFFFFF', '#FFFFFF'];
        $cupStops = ['#FFFFFF', '#FFFFFF', '#FFFFFF'];
        $traceColor = '#FFFFFF';
    } elseif ($isMonoDark) {
        $wordmarkColor = '#292326';
        $taglineColor = '#292326';
        $dividerColor = '#292326';
        $starColor = '#292326';
        $orbitStart = '#292326';
        $orbitEnd = '#292326';
        $heroStops = ['#292326', '#292326', '#292326'];
        $foldStops = ['#292326', '#292326'];
        $cupStops = ['#292326', '#292326', '#292326'];
        $traceColor = '#292326';
    } elseif ($isLight) {
        // Alternative Light Mode: Oxblood symbol & typography on Cream/White backgrounds
        $wordmarkColor = '#451C27';
        $taglineColor = '#762F3E';
        $dividerColor = '#C58C83';
        $starColor = '#762F3E';
        $orbitStart = '#C58C83';
        $orbitEnd = '#762F3E';
        $heroStops = ['#451C27', '#5E2432', '#923E4E'];
        $foldStops = ['#C58C83', '#762F3E'];
        $cupStops = ['#762F3E', '#5E2432', '#451C27'];
        $traceColor = '#C58C83';
    } else {
        // Primary Dark Mode: Cream & Dusty Rose on Oxblood/Charcoal backgrounds
        $wordmarkColor = '#F2EADF';
        $taglineColor = '#C58C83';
        $dividerColor = '#C58C83';
        $starColor = '#FFFFFF';
        $orbitStart = '#C58C83';
        $orbitEnd = '#F2EADF';
        $heroStops = ['#FFFFFF', '#F2EADF', '#C58C83'];
        $foldStops = ['#6C2234', '#C58C83'];
        $cupStops = ['#C58C83', '#F2EADF', '#FFFFFF'];
        $traceColor = '#FFFFFF';
    }

    $viewBox = match ($variant) {
        'symbol' => '0 0 140 100',
        'primary' => ($showTagline ? '0 0 180 144' : '0 0 180 128'),
        default => '0 0 296 86',
    };

    $orbitPath = 'M 6.0 73.5 C 36.0 91.5, 90.0 76.0, 124.0 35.0 C 91.0 78.5, 37.0 94.5, 6.0 73.5 Z';
    $backFoldPath = 'M 71.0 23.5 C 83.5 21.5, 95.0 32.5, 97.5 48.5 C 99.5 62.0, 90.5 72.5, 77.5 72.5 C 68.0 72.5, 60.5 65.5, 56.5 56.5 L 67.5 48.0 C 70.5 55.5, 74.5 59.5, 80.5 59.0 C 85.5 58.5, 87.5 52.0, 84.5 43.5 C 81.5 35.0, 75.0 31.0, 67.0 33.5 Z';
    $rightCupPath = 'M 56.5 57.0 L 66.5 49.5 C 71.0 58.0, 77.0 62.0, 83.5 60.0 C 91.0 57.8, 96.5 49.5, 98.5 38.5 C 99.0 36.0, 100.8 35.5, 102.0 37.5 C 105.0 43.5, 105.5 52.5, 102.5 60.5 C 98.0 72.0, 86.0 77.0, 74.0 74.5 C 64.5 72.5, 59.5 65.5, 56.5 57.0 Z';
    $heroUPath = 'M 21.5 24.5 L 38.5 21.0 L 38.5 49.5 C 38.5 57.5, 43.5 58.0, 49.5 49.5 L 61.5 31.0 C 66.5 22.8, 74.5 19.5, 82.0 22.0 C 86.0 23.3, 89.5 26.2, 92.2 31.2 C 87.0 29.8, 80.5 31.2, 74.0 38.0 L 60.0 59.0 C 46.5 78.0, 21.5 73.5, 21.5 49.5 Z';
    $starPath = 'M 110.0 9.0 C 111.0 17.5, 113.0 19.5, 121.5 20.5 C 113.0 21.5, 111.0 23.5, 110.0 32.0 C 109.0 23.5, 107.0 21.5, 98.5 20.5 C 107.0 19.5, 109.0 17.5, 110.0 9.0 Z';
    $loopTracePath = 'M 30 23 L 30 50 C 30 66 44 66 54 51 L 66 32 C 74 22 86 24 91 40 C 95 54 88 67 76 66 C 67 65 62 56 62 56';
@endphp

<span class="uno-logo-wrap {{ $animated ? 'uno-logo-animated' : '' }} {{ $class }}"
      style="display: inline-flex; align-items: center; line-height: 0; vertical-align: middle;">
    <svg height="{{ $h }}"
         viewBox="{{ $viewBox }}"
         fill="none"
         xmlns="http://www.w3.org/2000/svg"
         role="img"
         aria-label="U.N.O Use Not Own"
         class="uno-logo-svg"
         style="width: auto; height: {{ $h }}px; display: block;">
        <defs>
            <linearGradient id="{{ $uid }}_hero" x1="21" y1="22" x2="84" y2="34" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="{{ $heroStops[0] }}" />
                <stop offset="55%" stop-color="{{ $heroStops[1] }}" />
                <stop offset="100%" stop-color="{{ $heroStops[2] }}" />
            </linearGradient>
            <linearGradient id="{{ $uid }}_fold" x1="70" y1="22" x2="88" y2="68" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="{{ $foldStops[0] }}" />
                <stop offset="100%" stop-color="{{ $foldStops[1] }}" />
            </linearGradient>
            <linearGradient id="{{ $uid }}_cup" x1="58" y1="60" x2="104" y2="40" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="{{ $cupStops[0] }}" />
                <stop offset="55%" stop-color="{{ $cupStops[1] }}" />
                <stop offset="100%" stop-color="{{ $cupStops[2] }}" />
            </linearGradient>
            <linearGradient id="{{ $uid }}_orbit" x1="6" y1="74" x2="124" y2="35" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="{{ $orbitStart }}" stop-opacity="0.48" />
                <stop offset="50%" stop-color="{{ $orbitEnd }}" stop-opacity="0.96" />
                <stop offset="100%" stop-color="{{ $orbitStart }}" stop-opacity="0.78" />
            </linearGradient>
        </defs>

        @if ($variant === 'symbol')
            <g class="uno-logo-mark">
                <path class="uno-logo-orbit" d="{{ $orbitPath }}" fill="url(#{{ $uid }}_orbit)" />
                <path class="uno-logo-fold" d="{{ $backFoldPath }}" fill="url(#{{ $uid }}_fold)" />
                <path class="uno-logo-cup" d="{{ $rightCupPath }}" fill="url(#{{ $uid }}_cup)" />
                <path class="uno-logo-hero" d="{{ $heroUPath }}" fill="url(#{{ $uid }}_hero)" />
                @if ($animated)
                    <path class="uno-logo-trace" d="{{ $loopTracePath }}" stroke="{{ $traceColor }}" stroke-width="2.2" stroke-linecap="round" stroke-opacity="0.55" fill="none" />
                @endif
                <path class="uno-logo-star" d="{{ $starPath }}" fill="{{ $starColor }}" />
            </g>
        @elseif ($variant === 'primary')
            <g class="uno-logo-mark" transform="translate(20, 0)">
                <path class="uno-logo-orbit" d="{{ $orbitPath }}" fill="url(#{{ $uid }}_orbit)" />
                <path class="uno-logo-fold" d="{{ $backFoldPath }}" fill="url(#{{ $uid }}_fold)" />
                <path class="uno-logo-cup" d="{{ $rightCupPath }}" fill="url(#{{ $uid }}_cup)" />
                <path class="uno-logo-hero" d="{{ $heroUPath }}" fill="url(#{{ $uid }}_hero)" />
                @if ($animated)
                    <path class="uno-logo-trace" d="{{ $loopTracePath }}" stroke="{{ $traceColor }}" stroke-width="2" stroke-linecap="round" stroke-opacity="0.48" fill="none" />
                @endif
                <path class="uno-logo-star" d="{{ $starPath }}" fill="{{ $starColor }}" />
            </g>
            <g transform="translate(27, 94)" fill="{{ $wordmarkColor }}">
                <path d="M 0 0 H 6.5 V 15 C 6.5 17.5 8 18.5 11.5 18.5 H 20.5 C 24 18.5 25.5 17.5 25.5 15 V 0 H 32 V 16 C 32 21.5 28.5 24 21.5 24 H 10.5 C 3.5 24 0 21.5 0 16 Z" />
                <rect x="37" y="18.5" width="5.5" height="5.5" rx="1.4" />
                <path d="M 48 0 H 55.5 L 71 16 V 0 H 77.5 V 24 H 70.5 L 54.5 7.5 V 24 H 48 Z" />
                <rect x="83" y="18.5" width="5.5" height="5.5" rx="1.4" />
                <path fill-rule="evenodd" d="M 103 0 H 116 C 123 0 126.5 2.5 126.5 8 V 16 C 126.5 21.5 123 24 116 24 H 103 C 96 24 92.5 21.5 92.5 16 V 8 C 92.5 2.5 96 0 103 0 Z M 104 5.5 C 100.5 5.5 99 6.7 99 9 V 15 C 99 17.3 100.5 18.5 104 18.5 H 115 C 118.5 18.5 120 17.3 120 15 V 9 C 120 6.7 118.5 5.5 115 5.5 Z" />
            </g>
            @if ($showTagline)
                <text x="90" y="136" text-anchor="middle" font-family="'Space Grotesk','Sora','Inter',sans-serif" font-size="8.2" font-weight="700" letter-spacing="4.8" fill="{{ $taglineColor }}">USE NOT OWN</text>
            @endif
        @else
            <g class="uno-logo-mark" transform="translate(0, 0) scale(0.86)">
                <path class="uno-logo-orbit" d="{{ $orbitPath }}" fill="url(#{{ $uid }}_orbit)" />
                <path class="uno-logo-fold" d="{{ $backFoldPath }}" fill="url(#{{ $uid }}_fold)" />
                <path class="uno-logo-cup" d="{{ $rightCupPath }}" fill="url(#{{ $uid }}_cup)" />
                <path class="uno-logo-hero" d="{{ $heroUPath }}" fill="url(#{{ $uid }}_hero)" />
                @if ($animated)
                    <path class="uno-logo-trace" d="{{ $loopTracePath }}" stroke="{{ $traceColor }}" stroke-width="2" stroke-linecap="round" stroke-opacity="0.48" fill="none" />
                @endif
                <path class="uno-logo-star" d="{{ $starPath }}" fill="{{ $starColor }}" />
            </g>
            <line x1="118" y1="16" x2="118" y2="70" stroke="{{ $dividerColor }}" stroke-opacity="0.48" stroke-width="1.4" />
            <g transform="translate(134, 20)" fill="{{ $wordmarkColor }}">
                <path d="M 0 0 H 6.5 V 15 C 6.5 17.5 8 18.5 11.5 18.5 H 20.5 C 24 18.5 25.5 17.5 25.5 15 V 0 H 32 V 16 C 32 21.5 28.5 24 21.5 24 H 10.5 C 3.5 24 0 21.5 0 16 Z" />
                <rect x="37" y="18.5" width="5.5" height="5.5" rx="1.4" />
                <path d="M 48 0 H 55.5 L 71 16 V 0 H 77.5 V 24 H 70.5 L 54.5 7.5 V 24 H 48 Z" />
                <rect x="83" y="18.5" width="5.5" height="5.5" rx="1.4" />
                <path fill-rule="evenodd" d="M 103 0 H 116 C 123 0 126.5 2.5 126.5 8 V 16 C 126.5 21.5 123 24 116 24 H 103 C 96 24 92.5 21.5 92.5 16 V 8 C 92.5 2.5 96 0 103 0 Z M 104 5.5 C 100.5 5.5 99 6.7 99 9 V 15 C 99 17.3 100.5 18.5 104 18.5 H 115 C 118.5 18.5 120 17.3 120 15 V 9 C 120 6.7 118.5 5.5 115 5.5 Z" />
            </g>
            @if ($showTagline)
                <text x="197.25" y="62" text-anchor="middle" font-family="'Space Grotesk','Sora','Inter',sans-serif" font-size="8.4" font-weight="700" letter-spacing="4.8" fill="{{ $taglineColor }}">USE NOT OWN</text>
            @endif
        @endif
    </svg>
</span>
