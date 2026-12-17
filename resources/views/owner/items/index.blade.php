@extends('layouts.owner')

@section('title', 'My Items & Monitoring – U.N.O')
@section('page-title', 'Items Monitoring & Listings')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="uno-eyebrow mb-1">OWNER INVENTORY</div>
        <p class="text-uno-muted small mb-0">Monitor availability, update pricing, set public pickup pins, and archive unused listings.</p>
    </div>
    <a href="{{ route('owner.items.create') }}" class="btn btn-uno-primary btn-sm d-inline-flex align-items-center gap-1">
        <i data-lucide="plus" style="width: 15px; height: 15px;"></i>
        <span>Add New Item</span>
    </a>
</div>

<div class="uno-card p-3 mb-4">
    <form method="GET" action="{{ route('owner.items.index') }}" class="row g-2 align-items-center">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search item title or pickup city...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Active Listings</option>
                <option value="available" @selected(request('status') === 'available')>Available</option>
                <option value="unavailable" @selected(request('status') === 'unavailable')>Unavailable</option>
                <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
                <option value="archived" @selected(request('status') === 'archived')>Archived (Soft Deleted)</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-uno-oxblood flex-grow-1">Apply</button>
            @if (request()->hasAny(['q', 'status']))
                <a href="{{ route('owner.items.index') }}" class="btn btn-sm btn-uno-outline">Reset</a>
            @endif
        </div>
    </form>
</div>

@if ($items->isEmpty())
    <x-empty-state lucide="package-plus" title="No matching listings" message="Adjust your filter or start earning by listing your first rental item.">
        <a href="{{ route('owner.items.create') }}" class="btn btn-uno-primary btn-sm">Add New Item</a>
    </x-empty-state>
@else
    <div class="uno-card overflow-hidden p-0">
        <div class="table-responsive">
            <table class="table uno-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Item</th>
                        <th>Category</th>
                        <th>Daily Rate</th>
                        <th>City</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 overflow-hidden flex-shrink-0 d-flex align-items-center justify-content-center glass-panel"
                                         style="width: 52px; height: 52px;">
                                        <img src="{{ $item->displayImageUrl() }}"
                                             alt="{{ $item->title }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                                    </div>
                                    <div>
                                        @if ($item->trashed())
                                            <span class="fw-semibold text-uno-muted d-block">{{ $item->title }}</span>
                                        @else
                                            <a href="{{ route('items.show', $item) }}" class="fw-semibold text-dark text-decoration-none d-block">
                                                {{ $item->title }}
                                            </a>
                                        @endif
                                        <span class="small text-uno-muted">{{ ucfirst(str_replace('_', ' ', $item->condition)) }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1" style="background: var(--uno-rose-soft); color: var(--uno-oxblood);">
                                    {{ $item->category?->name ?? 'General' }}
                                </span>
                            </td>
                            <td class="uno-price">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                            <td class="small text-uno-muted">{{ $item->location_city }}</td>
                            <td>
                                @if ($item->trashed())
                                    <x-status-badge status="cancelled" />
                                @else
                                    <x-status-badge :status="$item->status" />
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if ($item->trashed())
                                    <span class="small text-uno-muted">Archived</span>
                                @else
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('owner.items.edit', $item) }}" class="btn btn-sm btn-uno-outline d-inline-flex align-items-center gap-1">
                                            <i data-lucide="pencil" style="width: 13px; height: 13px;"></i>
                                            <span>Edit</span>
                                        </a>
                                        <form action="{{ route('owner.items.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Archive this listing?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1">
                                                <i data-lucide="trash-2" style="width: 13px; height: 13px;"></i>
                                                <span>Archive</span>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
