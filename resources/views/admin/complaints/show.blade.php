@extends('layouts.admin')

@section('title', 'Complaint ' . $complaint->complaint_code . ' – U.N.O')
@section('page-title', 'Complaint Detail: ' . $complaint->complaint_code)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.complaints.index') }}" class="text-decoration-none small text-uno-muted d-inline-flex align-items-center gap-1">
        <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i>
        <span>Back to Complaints</span>
    </a>
</div>

<div class="row g-4">
    {{-- Left Column: Details, Evidence Gallery & History --}}
    <div class="col-lg-8">
        <div class="uno-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="uno-eyebrow">{{ $complaint->complaint_code }}</span>
                        <span class="badge bg-uno-cream text-dark border">{{ $complaint->category_label }}</span>
                    </div>
                    <h4 class="uno-subhead mb-1">{{ $complaint->subject }}</h4>
                    <div class="small text-uno-muted">
                        Submitted {{ $complaint->created_at->format('d M Y, H:i') }}
                        @if ($complaint->resolved_at)
                            &bull; Resolved {{ $complaint->resolved_at->format('d M Y, H:i') }}
                        @endif
                    </div>
                </div>
                <x-status-badge :status="$complaint->status" />
            </div>
            <hr>
            <p class="mb-0" style="white-space: pre-line;">{{ $complaint->description }}</p>

            @if ($complaint->estimated_cost)
                <div class="mt-3 p-3 bg-uno-cream border d-inline-block">
                    <span class="small text-uno-muted">Estimated Damage / Loss Cost:</span>
                    <strong class="uno-price ms-1">Rp {{ number_format($complaint->estimated_cost, 0, ',', '.') }}</strong>
                </div>
            @endif
        </div>

        {{-- Evidence Gallery --}}
        <div class="uno-card p-4 mb-4">
            <h5 class="uno-subhead text-uppercase mb-3">Evidence Gallery ({{ $complaint->attachments->count() }})</h5>

            @if ($complaint->attachments->isEmpty())
                <p class="text-uno-muted small mb-0">No evidence images uploaded for this report.</p>
            @else
                <div class="row g-3">
                    @foreach ($complaint->attachments as $index => $attachment)
                        <div class="col-6 col-md-4">
                            <div class="border overflow-hidden bg-uno-cream">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#evidenceLightbox" data-index="{{ $index }}" class="d-block evidence-thumb">
                                    <img src="{{ route('complaints.attachments.view', $attachment) }}" alt="{{ $attachment->file_name }}" class="w-100 object-fit-cover" style="height: 140px;">
                                </a>
                                <div class="p-2 bg-white border-top small">
                                    <div class="text-truncate fw-semibold" title="{{ $attachment->file_name }}">{{ $attachment->file_name }}</div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <span class="text-uno-muted" style="font-size: 11px;">{{ $attachment->created_at->format('d M, H:i') }}</span>
                                        <a href="{{ route('complaints.attachments.download', $attachment) }}" class="text-dark fw-semibold text-decoration-none" style="font-size: 11px;">Download</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Handling History --}}
        <div class="uno-card p-4">
            <h6 class="uno-subhead text-uppercase mb-3">Handling History</h6>
            @if ($history->isEmpty())
                <p class="small text-uno-muted mb-0">No status updates recorded yet.</p>
            @else
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    @foreach ($history as $log)
                        <li class="border-bottom pb-2 d-flex justify-content-between">
                            <div>
                                <code>{{ $log->action }}</code> — {{ $log->description }}
                                <div class="text-uno-muted" style="font-size: 0.72rem;">By {{ $log->user->name ?? 'System' }}</div>
                            </div>
                            <span class="text-uno-muted">{{ $log->created_at->format('d M Y, H:i') }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- Right Column: People, Booking & Processing --}}
    <div class="col-lg-4">
        <div class="uno-card p-4 mb-4">
            <h6 class="uno-subhead text-uppercase mb-3">Reporter &amp; Reported User</h6>
            <div class="small mb-3">
                <div class="text-uno-muted">Reporter</div>
                <div class="fw-bold">{{ $complaint->reporter->name }}</div>
                <div>{{ $complaint->reporter->email }}</div>
                <div>{{ $complaint->reporter->profile->phone ?? '-' }}</div>
            </div>
            @if ($complaint->reportedUser)
                <div class="small pt-2 border-top">
                    <div class="text-uno-muted">Reported User</div>
                    <div class="fw-bold">{{ $complaint->reportedUser->name }}</div>
                    <div>{{ $complaint->reportedUser->email }}</div>
                    <div>{{ $complaint->reportedUser->profile->phone ?? '-' }}</div>
                </div>
            @endif
        </div>

        @if ($complaint->booking)
            <div class="uno-card p-4 mb-4">
                <h6 class="uno-subhead text-uppercase mb-3">Related Booking &amp; Item</h6>
                <div class="small">
                    <div class="fw-bold">{{ $complaint->booking->booking_code }}</div>
                    <div class="fw-medium">{{ $complaint->booking->item->title ?? 'Deleted Item' }}</div>
                    <div class="text-uno-muted">{{ $complaint->booking->start_date->format('d M') }} – {{ $complaint->booking->end_date->format('d M Y') }}</div>
                    <div class="mt-2">
                        <x-status-badge :status="$complaint->booking->status" />
                    </div>
                </div>
            </div>
        @endif

        <div class="uno-card p-4">
            <h6 class="uno-subhead text-uppercase mb-3">Process Report</h6>
            <form method="POST" action="{{ route('admin.complaints.resolve', $complaint) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending" {{ in_array($complaint->status, ['pending', 'open']) ? 'selected' : '' }}>Pending</option>
                        <option value="under_review" {{ $complaint->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                        <option value="resolved" {{ $complaint->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="rejected" {{ in_array($complaint->status, ['rejected', 'dismissed']) ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Internal Admin Notes (Admin Only)</label>
                    <textarea name="internal_notes" rows="2" class="form-control" placeholder="Private notes not visible to Renter or Owner...">{{ old('internal_notes', $complaint->internal_notes) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Resolution Explanation</label>
                    <textarea name="resolution_notes" rows="3" class="form-control" placeholder="Required when rejecting...">{{ old('resolution_notes', $complaint->resolution_notes) }}</textarea>
                </div>

                <button type="submit" class="btn btn-uno-primary w-100">Update Complaint</button>
            </form>
        </div>
    </div>
</div>

{{-- Lightbox Modal --}}
@if ($complaint->attachments->isNotEmpty())
<div class="modal fade" id="evidenceLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="lightboxTitle">Evidence</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center bg-dark p-3">
                <img id="lightboxImg" src="" alt="Evidence" class="img-fluid" style="max-height: 70vh;">
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="prevEvidence">&larr; Previous</button>
                <a id="lightboxDownload" href="#" class="btn btn-sm btn-uno-primary">Download</a>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="nextEvidence">Next &rarr;</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if ($complaint->attachments->isNotEmpty())
<script>
document.addEventListener('DOMContentLoaded', function () {
    const items = @json($evidenceItems);

    let currentIndex = 0;
    const imgEl = document.getElementById('lightboxImg');
    const titleEl = document.getElementById('lightboxTitle');
    const dlEl = document.getElementById('lightboxDownload');

    function showAt(idx) {
        currentIndex = (idx + items.length) % items.length;
        imgEl.src = items[currentIndex].url;
        titleEl.textContent = items[currentIndex].name;
        dlEl.href = items[currentIndex].download;
    }

    document.querySelectorAll('.evidence-thumb').forEach(el => {
        el.addEventListener('click', () => showAt(parseInt(el.dataset.index, 10)));
    });

    document.getElementById('prevEvidence').addEventListener('click', () => showAt(currentIndex - 1));
    document.getElementById('nextEvidence').addEventListener('click', () => showAt(currentIndex + 1));
});
</script>
@endif
@endpush
