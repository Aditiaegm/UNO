@extends('layouts.admin')

@section('title', 'Items Monitoring – U.N.O')
@section('page-title', 'Items Monitoring')

@section('content')
<form method="GET" action="{{ route('admin.items.index') }}" class="uno-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Search Item</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Item title...">
        </div>
        <div class="col-md-2">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Owner</label>
            <select name="owner_id" class="form-select form-select-sm">
                <option value="">All Owners</option>
                @foreach ($owners as $owner)
                    <option value="{{ $owner->id }}" {{ request('owner_id') == $owner->id ? 'selected' : '' }}>{{ $owner->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Location</label>
            <input type="text" name="location" value="{{ request('location') }}" class="form-control form-control-sm" placeholder="City...">
        </div>
        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                <option value="deleted" {{ request('status') === 'deleted' ? 'selected' : '' }}>Deleted</option>
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-uno-primary btn-sm">Filter</button>
        </div>
    </div>
</form>

@if ($items->isEmpty())
    <x-empty-state lucide="package" title="No items found" message="No items match the selected filters." />
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Owner</th>
                        <th>Location</th>
                        <th>Price / Day</th>
                        <th>Condition</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-uno-cream border overflow-hidden flex-shrink-0" style="width: 44px; height: 44px;">
                                        @if ($item->primaryPhoto)
                                            <img src="{{ asset('storage/' . $item->primaryPhoto->photo_path) }}?v={{ $item->updated_at?->timestamp }}"
                                                 alt="{{ $item->title }}" class="w-100 h-100 object-fit-cover">
                                        @endif
                                    </div>
                                    <div class="fw-semibold">{{ $item->title }}</div>
                                </div>
                            </td>
                            <td>{{ $item->category->name ?? '-' }}</td>
                            <td>{{ $item->owner->name ?? '-' }}</td>
                            <td class="small text-uno-muted">{{ $item->location_city }}</td>
                            <td class="uno-price">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                            <td class="small">{{ ucfirst(str_replace('_', ' ', $item->condition)) }}</td>
                            <td>
                                @if ($item->trashed())
                                    <x-status-badge status="deleted" />
                                @else
                                    <x-status-badge :status="$item->status === 'available' ? 'active' : 'inactive'" />
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.items.show', $item->id) }}" class="btn btn-sm btn-uno-outline">Details</a>
                                    <form action="{{ route('admin.items.toggle', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ ($item->trashed() || $item->status === 'suspended') ? 'btn-success' : 'btn-outline-danger' }}">
                                            {{ ($item->trashed() || $item->status === 'suspended') ? 'Restore' : 'Deactivate' }}
                                        </button>
                                    </form>
                                </div>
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
