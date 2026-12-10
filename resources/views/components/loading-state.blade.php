@props(['message' => 'Loading data...'])

<div class="uno-card p-4 text-center">
    <div class="spinner-border spinner-border-sm text-dark me-2" role="status"></div>
    <span class="small text-uno-muted fw-medium">{{ $message }}</span>
</div>
