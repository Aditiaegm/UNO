@if (session('success'))
    <div class="alert border-0 shadow-sm bg-white d-flex align-items-center justify-content-between gap-2 mb-4" style="border-left: 4px solid #39866B !important; border-radius: 12px;" role="alert">
        <div class="d-flex align-items-center gap-2 small fw-medium">
            <i data-lucide="check-circle-2" style="color: #39866B;"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert border-0 shadow-sm bg-white d-flex align-items-center justify-content-between gap-2 mb-4" style="border-left: 4px solid #B94A56 !important; border-radius: 12px;" role="alert">
        <div class="d-flex align-items-center gap-2 small fw-medium">
            <i data-lucide="alert-triangle" style="color: #B94A56;"></i>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert border-0 shadow-sm bg-white mb-4" style="border-left: 4px solid #B94A56 !important; border-radius: 12px;" role="alert">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="fw-semibold small mb-1 d-flex align-items-center gap-2" style="color: #B94A56;">
                    <i data-lucide="alert-circle"></i>
                    <span>Please check the following fields:</span>
                </div>
                <ul class="mb-0 small ps-4 text-uno-muted">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif
