@props(['title', 'value', 'icon' => 'bi-bar-chart', 'lucide' => null, 'subtitle' => null])

<div class="uno-card uno-card-hover p-3 p-md-4 h-100">
    <div class="d-flex justify-content-between align-items-start gap-2">
        <div>
            <div class="small fw-semibold text-uno-muted">{{ $title }}</div>
            <div class="fs-2 uno-stat-num mt-1">{{ $value }}</div>
            @if ($subtitle)
                <div class="small text-uno-muted mt-1">{{ $subtitle }}</div>
            @endif
        </div>
        <div class="p-2 d-inline-flex align-items-center justify-content-center"
             style="background-color: var(--uno-rose-soft); color: var(--uno-oxblood); border: 1px solid rgba(118, 47, 62, 0.20); border-radius: 12px;">
            @if ($lucide)
                <i data-lucide="{{ $lucide }}"></i>
            @else
                <i class="bi {{ $icon }} fs-5"></i>
            @endif
        </div>
    </div>
</div>
