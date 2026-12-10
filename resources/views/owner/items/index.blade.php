@extends('layouts.owner')

@section('title', 'My Items – U.N.O')
@section('page-title', 'My Rental Items')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <p class="text-uno-muted small mb-0">Manage your listed rental items, pricing, and availability.</p>
    <a href="{{ route('owner.items.create') }}" class="btn btn-uno-primary btn-sm d-inline-flex align-items-center gap-1">
        <i data-lucide="plus" style="width: 15px; height: 15px;"></i>
        <span>Add New Item</span>
    </a>
</div>

@if ($items->isEmpty())
    <x-empty-state lucide="package-plus" title="No items listed yet" message="Start earning by listing your first rental item.">
        <a href="{{ route('owner.items.create') }}" class="btn btn-uno-primary btn-sm">Add New Item</a>
    </x-empty-state>
@else
    <div class="uno-card overflow-hidden p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Item</th>
                        <th>Category</th>
                        <th>Daily Rate</th>
                        <th>City</th>
                        <th>Availability</th>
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
                                        <a href="{{ route('items.show', $item) }}" class="fw-semibold text-dark text-decoration-none d-block">
                                            {{ $item->title }}
                                        </a>
                                        <span class="small text-uno-muted">{{ ucfirst(str_replace('_', ' ', $item->condition)) }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1" style="background: rgba(245,230,66,0.36); color: #1F1F1F;">
                                    {{ $item->category->name }}
                                </span>
                            </td>
                            <td class="uno-price">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                            <td class="small text-uno-muted">{{ $item->location_city }}</td>
                            <td><x-status-badge :status="$item->status" /></td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('owner.items.edit', $item) }}" class="btn btn-sm btn-uno-outline d-inline-flex align-items-center gap-1">
                                        <i data-lucide="pencil" style="width: 13px; height: 13px;"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('owner.items.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1">
                                            <i data-lucide="trash-2" style="width: 13px; height: 13px;"></i>
                                            <span>Delete</span>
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
