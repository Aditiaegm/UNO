@extends('layouts.owner')

@section('title', 'Availability Calendar – U.N.O')
@section('page-title', 'Availability Calendar')

@section('content')
@if ($items->isEmpty())
    <x-empty-state lucide="calendar-x" title="No items listed" message="Add an item first to manage its availability dates.">
        <a href="{{ route('owner.items.create') }}" class="btn btn-uno-primary btn-sm">Add Item</a>
    </x-empty-state>
@else
    <div class="row g-4">
        @foreach ($items as $item)
            <div class="col-md-6">
                <div class="uno-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="fw-semibold mb-0">{{ $item->title }}</h6>
                            <div class="small text-uno-muted">{{ $item->location_city }}</div>
                        </div>
                        <x-status-badge :status="$item->status" />
                    </div>

                    <form method="POST" action="{{ route('owner.items.block-date', $item) }}" class="row g-2 mb-3">
                        @csrf
                        <div class="col-5">
                            <input type="date" name="date" class="form-control form-control-sm" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-4">
                            <input type="text" name="reason" class="form-control form-control-sm" placeholder="Reason">
                        </div>
                        <div class="col-3 d-grid">
                            <button type="submit" class="btn btn-sm btn-uno-primary">Block</button>
                        </div>
                    </form>

                    @if ($item->availabilities->isEmpty())
                        <p class="small text-uno-muted mb-0">No manually blocked dates.</p>
                    @else
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($item->availabilities as $blocked)
                                <form method="POST" action="{{ route('owner.items.unblock-date', [$item, $blocked]) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-uno-outline" title="Click to unblock">
                                        {{ $blocked->date->format('d M Y') }} &times;
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
