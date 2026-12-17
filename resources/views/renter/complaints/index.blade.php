@extends('layouts.renter')

@section('title', 'Complaints – U.N.O')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="mb-4">
        <div class="uno-eyebrow mb-1">RESOLUTION CENTER</div>
        <h1 class="uno-display-lg mb-0">Support &amp; Complaints</h1>
    </div>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="uno-card p-4">
            <h5 class="uno-subhead text-uppercase mb-3">Submit a Complaint</h5>
            <form method="POST" action="{{ route('renter.complaints.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        @foreach (\App\Models\Complaint::CATEGORIES as $key => $label)
                            <option value="{{ $key }}" {{ old('category', 'other') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Related Booking (Optional)</label>
                    <select name="booking_id" class="form-select">
                        <option value="">General / No specific booking</option>
                        @foreach ($bookings as $booking)
                            <option value="{{ $booking->id }}">{{ $booking->booking_code }} – {{ $booking->item?->title ?? 'Deleted Item' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4" class="form-control" required>{{ old('description') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Evidence Images (JPEG, PNG, WEBP, max 2MB each)</label>
                    <input type="file" id="evidenceInput" name="attachments[]" class="form-control" multiple accept="image/jpeg,image/jpg,image/png,image/webp">
                    <div id="evidencePreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                </div>
                <button type="submit" class="btn btn-uno-primary w-100">Submit Complaint</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="uno-card p-4">
            <h5 class="uno-subhead text-uppercase mb-3">My Complaint History</h5>
            @if ($complaints->isEmpty())
                <p class="text-uno-muted small mb-0">No complaints submitted.</p>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach ($complaints as $complaint)
                        <div class="p-3 rounded-4 border" style="border-color: var(--uno-border) !important; background: var(--uno-cream-soft);">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="fw-bold small">{{ $complaint->complaint_code }}</span>
                                    <span class="badge bg-white text-dark border">{{ $complaint->category_label }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <x-status-badge :status="$complaint->status" />
                                    <span class="small text-uno-muted">{{ $complaint->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                            <div class="fw-semibold small mb-1">{{ $complaint->subject }}</div>
                            @if ($complaint->resolution_notes)
                                <div class="small text-uno-muted">Resolution: {{ $complaint->resolution_notes }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('evidenceInput');
    const preview = document.getElementById('evidencePreview');
    if (!input || !preview) return;

    let selectedFiles = new DataTransfer();

    input.addEventListener('change', function () {
        for (const file of input.files) {
            selectedFiles.items.add(file);
        }
        input.files = selectedFiles.files;
        renderPreviews();
    });

    function renderPreviews() {
        preview.innerHTML = '';
        Array.from(selectedFiles.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const wrapper = document.createElement('div');
                wrapper.className = 'position-relative border rounded overflow-hidden';
                wrapper.style.width = '76px';
                wrapper.style.height = '76px';
                wrapper.innerHTML = `
                    <img src="${e.target.result}" class="w-100 h-100 object-fit-cover">
                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 px-1" style="font-size: 11px;" data-idx="${index}">&times;</button>
                `;
                wrapper.querySelector('button').addEventListener('click', function () {
                    const next = new DataTransfer();
                    Array.from(selectedFiles.files).forEach((f, i) => {
                        if (i !== index) next.items.add(f);
                    });
                    selectedFiles = next;
                    input.files = selectedFiles.files;
                    renderPreviews();
                });
                preview.appendChild(wrapper);
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endpush
