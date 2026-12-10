@props(['icon' => 'bi-inbox', 'lucide' => null, 'title' => 'No data found', 'message' => 'There are currently no records to display.'])

<div class="uno-card p-5 text-center">
    <div class="text-dark mb-3 d-inline-flex align-items-center justify-content-center p-3 rounded-circle"
         style="background-color: rgba(245, 230, 66, 0.45); border: 1px solid rgba(31,31,31,0.12);">
        @if ($lucide)
            <i data-lucide="{{ $lucide }}" style="width: 28px; height: 28px;"></i>
        @else
            <i class="bi {{ $icon }} fs-3"></i>
        @endif
    </div>
    <h5 class="uno-subhead mb-1">{{ $title }}</h5>
    <p class="text-uno-muted small mb-3 mx-auto" style="max-width: 420px;">{{ $message }}</p>
    {{ $slot }}
</div>
