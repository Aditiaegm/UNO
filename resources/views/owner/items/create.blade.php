@extends('layouts.owner')

@section('title', 'Add New Item – U.N.O')
@section('page-title', 'Add New Rental Item')

@section('content')
<div class="uno-card p-4">
    <form method="POST" action="{{ route('owner.items.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold small">Item Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Price Per Day (Rp)</label>
                <input type="number" name="price_per_day" value="{{ old('price_per_day') }}" class="form-control" min="1000" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Deposit Amount (Rp)</label>
                <input type="number" name="deposit_amount" value="{{ old('deposit_amount', 0) }}" class="form-control" min="0">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Condition</label>
                <select name="condition" class="form-select" required>
                    <option value="new">New</option>
                    <option value="like_new">Like New</option>
                    <option value="good" selected>Good</option>
                    <option value="fair">Fair</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">City</label>
                <input type="text" name="location_city" value="{{ old('location_city') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Min Rental Days</label>
                <input type="number" name="min_rental_days" value="{{ old('min_rental_days', 1) }}" class="form-control" min="1" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Max Rental Days</label>
                <input type="number" name="max_rental_days" value="{{ old('max_rental_days', 30) }}" class="form-control" min="1" required>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold small">Private Address Note (Optional, never shown on public Maps)</label>
                <input type="text" name="location_address" value="{{ old('location_address') }}" class="form-control">
            </div>

            <x-owner-location-picker />

            <div class="col-12">
                <label class="form-label fw-semibold small">Description</label>
                <textarea name="description" rows="4" class="form-control" required>{{ old('description') }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold small">Rental Rules (Optional)</label>
                <textarea name="rules" rows="2" class="form-control">{{ old('rules') }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold small">Item Photos (JPG/PNG/WEBP, max 2MB each)</label>
                <input type="file" name="photos[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-uno-primary">Save Item</button>
            <a href="{{ route('owner.items.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
@if (file_exists(public_path('build/manifest.json')))
    @vite(['resources/js/uno-maps.js'])
@endif
@endpush
@endsection
