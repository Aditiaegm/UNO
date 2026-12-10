@if (session('success'))
    <div class="alert border-0 shadow-sm bg-white d-flex align-items-center justify-content-between gap-2 mb-4" style="border-left: 4px solid #3C8D5A !important; border-radius: 14px;" role="alert">
        <div class="d-flex align-items-center gap-2 small fw-medium">
            <i data-lucide="check-circle-2" style="color: #3C8D5A;"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert border-0 shadow-sm bg-white d-flex align-items-center justify-content-between gap-2 mb-4" style="border-left: 4px solid #E5483F !important; border-radius: 14px;" role="alert">
        <div class="d-flex align-items-center gap-2 small fw-medium">
            <i data-lucide="alert-triangle" style="color: #E5483F;"></i>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert border-0 shadow-sm bg-white mb-4" style="border-left: 4px solid #E5483F !important; border-radius: 14px;" role="alert">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="fw-semibold small mb-1 d-flex align-items-center gap-2" style="color: #E5483F;">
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
