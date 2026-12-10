@props(['amount', 'unit' => '/day', 'size' => 'md'])

@php
    $sizeClass = match ($size) {
        'lg' => 'fs-4',
        'sm' => 'small',
        default => 'fs-6',
    };
@endphp

<div class="d-inline-flex align-items-baseline gap-1">
    <span class="uno-price {{ $sizeClass }} text-dark">Rp {{ number_format((float) $amount, 0, ',', '.') }}</span>
    @if ($unit)
        <span class="small text-uno-muted">{{ $unit }}</span>
    @endif
</div>
