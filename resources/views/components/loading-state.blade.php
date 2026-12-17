@props(['message' => 'Loading data...', 'rows' => 2])

<div class="uno-card p-4" role="status" aria-label="{{ $message }}">
    <div class="d-flex align-items-center gap-3 mb-3">
        <x-uno-logo variant="symbol" size="xs" theme="light" :animated="true" class="uno-logo-loading" />
        <span class="small text-uno-muted fw-medium">{{ $message }}</span>
    </div>
    <div class="d-flex flex-column gap-2">
        @for ($i = 0; $i < $rows; $i++)
            <div class="uno-skeleton" style="height: 18px; width: {{ $i % 2 === 0 ? '92%' : '68%' }};"></div>
        @endfor
    </div>
</div>
