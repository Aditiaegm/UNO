@extends('layouts.admin')

@section('title', 'Item Detail: ' . $item->title . ' – U.N.O')
@section('page-title', 'Item Monitoring Detail')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.items.index') }}" class="text-decoration-none small text-uno-muted d-inline-flex align-items-center gap-1">
        <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i>
        <span>Back to Items Monitoring</span>
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="uno-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="uno-eyebrow mb-1">{{ $item->category->name ?? 'Category' }}</div>
                    <h3 class="uno-subhead mb-1">{{ $item->title }}</h3>
                    <div class="small text-uno-muted">{{ $item->location_city }} &bull; Condition: {{ ucfirst(str_replace('_', ' ', $item->condition)) }}</div>
                </div>
                @if ($item->trashed())
                    <x-status-badge status="deleted" />
                @else
                    <x-status-badge :status="$item->status" />
                @endif
            </div>

            @if ($item->photos->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($item->photos as $photo)
                        <img src="{{ asset('storage/' . $photo->photo_path) }}?v={{ $item->updated_at?->timestamp }}"
                             alt="{{ $item->title }}" class="border object-fit-cover" style="width: 130px; height: 95px;">
                    @endforeach
                </div>
            @endif

            <p class="small text-uno-muted mb-2" style="white-space: pre-line;">{{ $item->description }}</p>
            <div class="uno-price">Rp {{ number_format($item->price_per_day, 0, ',', '.') }} / day</div>
        </div>

        <div class="uno-card p-4">
            <h6 class="uno-subhead text-uppercase mb-3">Moderation History</h6>
            @if ($moderationHistory->isEmpty())
                <p class="small text-uno-muted mb-0">No moderation actions recorded for this item.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Admin</th>
                                <th>Action</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($moderationHistory as $act)
                                <tr>
                                    <td class="text-uno-muted">{{ $act->created_at->format('d M Y, H:i') }}</td>
                                    <td class="fw-semibold">{{ $act->admin->name ?? '-' }}</td>
                                    <td><code>{{ $act->action }}</code></td>
                                    <td>{{ $act->reason }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="uno-card p-4 mb-4">
            <h6 class="uno-subhead text-uppercase mb-2">Item Owner</h6>
            <div class="fw-semibold">{{ $item->owner->name ?? '-' }}</div>
            <div class="small text-uno-muted">{{ $item->owner->email ?? '-' }}</div>
            <div class="small text-uno-muted">Bookings count: {{ $item->bookings->count() }}</div>
        </div>

        <div class="uno-card p-4">
            <h6 class="uno-subhead text-uppercase mb-3">Moderation Controls</h6>
            <form method="POST" action="{{ route('admin.items.toggle', $item->id) }}" class="mb-3">
                @csrf
                <div class="mb-2">
                    <label class="form-label">Reason</label>
                    <input type="text" name="reason" class="form-control form-control-sm" placeholder="Reason for status change..." required>
                </div>
                <button type="submit" class="btn btn-sm {{ ($item->trashed() || $item->status === 'suspended') ? 'btn-success' : 'btn-uno-primary' }} w-100">
                    {{ ($item->trashed() || $item->status === 'suspended') ? 'Restore Item' : 'Deactivate / Suspend Item' }}
                </button>
            </form>

            @if (! $item->trashed())
                <form method="POST" action="{{ route('admin.items.destroy', $item->id) }}" data-confirm="Remove this violating item from marketplace?">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="reason" value="Removed for policy violation">
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete Violating Item</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
