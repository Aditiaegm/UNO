@extends('layouts.owner')

@section('title', 'Edit Item – U.N.O')
@section('page-title', 'Edit Item: ' . $item->title)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="uno-card p-4">
            <form method="POST" action="{{ route('owner.items.update', $item) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold small">Item Title</label>
                        <input type="text" name="title" value="{{ old('title', $item->title) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Category</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Price Per Day (Rp)</label>
                        <input type="number" name="price_per_day" value="{{ old('price_per_day', $item->price_per_day) }}" class="form-control" min="1000" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Deposit Amount (Rp)</label>
                        <input type="number" name="deposit_amount" value="{{ old('deposit_amount', $item->deposit_amount) }}" class="form-control" min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="available" {{ $item->status === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="unavailable" {{ $item->status === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Condition</label>
                        <select name="condition" class="form-select" required>
                            @foreach (['new', 'like_new', 'good', 'fair'] as $cond)
                                <option value="{{ $cond }}" {{ $item->condition === $cond ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $cond)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">City</label>
                        <input type="text" name="location_city" value="{{ old('location_city', $item->location_city) }}" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Min Days</label>
                        <input type="number" name="min_rental_days" value="{{ old('min_rental_days', $item->min_rental_days) }}" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold small">Max Days</label>
                        <input type="number" name="max_rental_days" value="{{ old('max_rental_days', $item->max_rental_days) }}" class="form-control" min="1" required>
                    </div>

                    <x-owner-location-picker :item="$item" />

                    <div class="col-12">
                        <label class="form-label fw-semibold small">Description</label>
                        <textarea name="description" rows="4" class="form-control" required>{{ old('description', $item->description) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold small">Rental Rules</label>
                        <textarea name="rules" rows="2" class="form-control">{{ old('rules', $item->rules) }}</textarea>
                    </div>

                    @if ($item->photos->isNotEmpty())
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Current Photos (check to remove)</label>
                            <div class="d-flex flex-wrap gap-3">
                                @foreach ($item->photos as $photo)
                                    <div class="border p-2 text-center bg-light" style="width: 120px;">
                                        <img src="{{ asset('storage/' . $photo->photo_path) }}?v={{ $item->updated_at?->timestamp }}" alt="{{ $item->title }}" class="w-100 object-fit-cover mb-1" style="height: 75px;">
                                        @if ($photo->is_primary)
                                            <span class="badge bg-dark d-block mb-1" style="font-size: 10px;">Cover</span>
                                        @else
                                            <button type="submit" form="setPrimaryForm{{ $photo->id }}" class="btn btn-link btn-sm p-0 d-block mx-auto mb-1 text-decoration-none" style="font-size: 11px;">Set as Cover</button>
                                        @endif
                                        <div class="form-check form-check-inline m-0 small">
                                            <input class="form-check-input" type="checkbox" name="delete_photos[]" value="{{ $photo->id }}" id="delPhoto{{ $photo->id }}">
                                            <label class="form-check-label text-danger" for="delPhoto{{ $photo->id }}">Remove</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="col-12">
                        <label class="form-label fw-semibold small">Upload New Photos (first new photo becomes primary)</label>
                        <input type="file" name="photos[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-uno-primary">Update Item</button>
                    <a href="{{ route('owner.items.index') }}" class="btn btn-outline-secondary">Back</a>
                </div>
            </form>

            @foreach ($item->photos as $photo)
                @if (! $photo->is_primary)
                    <form id="setPrimaryForm{{ $photo->id }}" method="POST" action="{{ route('owner.items.photos.primary', [$item, $photo]) }}" class="d-none">
                        @csrf
                    </form>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Availability Calendar Blocking --}}
    <div class="col-lg-4">
        <div class="uno-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-calendar-x me-2 text-uno-primary"></i>Availability Calendar</h6>
            <form method="POST" action="{{ route('owner.items.block-date', $item) }}" class="mb-3">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Block Date</label>
                    <input type="date" name="date" class="form-control form-control-sm" min="{{ date('Y-m-d') }}" required>
                </div>
                <div class="mb-2">
                    <input type="text" name="reason" class="form-control form-control-sm" placeholder="Reason (optional)">
                </div>
                <button type="submit" class="btn btn-uno-outline btn-sm w-100">Block Date</button>
            </form>

            @if ($blockedDates->isNotEmpty())
                <h6 class="small fw-bold text-muted mt-3">Blocked Dates</h6>
                <ul class="list-group list-group-flush small">
                    @foreach ($blockedDates as $blocked)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>{{ $blocked->date->format('d M Y') }}</span>
                            <form method="POST" action="{{ route('owner.items.unblock-date', [$item, $blocked]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link btn-sm text-danger p-0">Unblock</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if (file_exists(public_path('build/manifest.json')))
    @vite(['resources/js/uno-maps.js'])
@endif
@endpush
