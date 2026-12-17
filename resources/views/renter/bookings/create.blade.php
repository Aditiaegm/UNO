@extends('layouts.renter')

@section('title', 'Book ' . $item->title . ' – U.N.O')

@section('content')
<div class="container py-4 py-lg-5">
<div class="mb-4">
    <a href="{{ route('items.show', $item->slug) }}" class="text-decoration-none small text-uno-muted d-inline-flex align-items-center gap-1">
        <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i>
        <span>Back to Item Details</span>
    </a>
    <div class="uno-eyebrow mt-3 mb-1">RENTAL CHECKOUT</div>
    <h1 class="uno-display-lg mb-0">Request Rental Booking</h1>
</div>

<form method="POST" action="{{ route('items.booking.store', $item) }}">
    @csrf
    <div class="row g-4">
        {{-- Left Section: Dates, Duration, Notes, Terms --}}
        <div class="col-lg-7">
            <div class="uno-card p-4">
                <h5 class="uno-subhead text-uppercase mb-3">1. Rental Dates</h5>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="startDate" class="form-label">Start Date</label>
                        <input type="date" name="start_date" id="startDate" value="{{ old('start_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="endDate" class="form-label">End Date</label>
                        <input type="date" name="end_date" id="endDate" value="{{ old('end_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" class="form-control" required>
                    </div>
                </div>

                <div class="p-3 glass-panel d-flex justify-content-between align-items-center mb-4 small">
                    <span class="d-inline-flex align-items-center gap-2">
                        <i data-lucide="calendar-range"></i>
                        <span>Rental Duration ({{ $item->min_rental_days }}–{{ $item->max_rental_days }} days allowed)</span>
                    </span>
                    <strong id="durationDisplay">1 day</strong>
                </div>

                <h5 class="uno-subhead text-uppercase mb-3">2. Note to Owner</h5>
                <div class="mb-4">
                    <textarea name="notes" rows="3" class="form-control" placeholder="Share preferred pickup time, usage details, or questions...">{{ old('notes') }}</textarea>
                </div>

                <h5 class="uno-subhead text-uppercase mb-3">3. Terms &amp; Conditions</h5>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="terms_accepted" id="termsAccepted" value="1" required>
                    <label class="form-check-label small text-uno-muted" for="termsAccepted">
                        I agree to care for the item, respect the Owner's rules, and arrange payment directly with the Owner once approved.
                    </label>
                </div>
            </div>
        </div>

        {{-- Right Section: Item Summary & Price Breakdown --}}
        <div class="col-lg-5">
            <div class="uno-card p-4 sticky-lg-top" style="top: 90px;">
                <div class="d-flex gap-3 align-items-center mb-3 pb-3 border-bottom">
                    <div class="rounded-3 glass-panel overflow-hidden flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 84px; height: 84px;">
                        <img src="{{ $item->displayImageUrl() }}" alt="{{ $item->title }}" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div>
                        <div class="uno-eyebrow" style="font-size: 0.65rem;">{{ $item->category->name }}</div>
                        <h6 class="fw-semibold mb-1">{{ $item->title }}</h6>
                        <div class="small text-uno-muted">Owner: {{ $item->owner->name }} &bull; {{ $item->location_city }}</div>
                    </div>
                </div>

                <div class="uno-eyebrow mb-2">PRICE BREAKDOWN</div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-uno-muted">Daily Rental Price</span>
                    <span class="uno-price">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-uno-muted">Rental Duration</span>
                    <span id="summaryDays" class="fw-semibold">1 day</span>
                </div>
                <div class="d-flex justify-content-between small mb-3">
                    <span class="text-uno-muted">Deposit (Agreed Directly)</span>
                    <span class="uno-price">Rp {{ number_format($item->deposit_amount, 0, ',', '.') }}</span>
                </div>

                <div class="p-3 bg-uno-cream border d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold small text-uppercase">Estimated Total</span>
                    <span class="fs-4 uno-price" id="estimatedTotalDisplay">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</span>
                </div>

                <div class="small text-uno-muted mb-3">
                    <strong>No Payment Gateway:</strong> Payment is arranged directly between Owner and Renter. Owner responds within 24 hours.
                </div>

                <button type="submit" class="btn btn-uno-primary w-100 py-2">Submit Booking Request</button>
            </div>
        </div>
    </div>
</form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const startInput = document.getElementById('startDate');
    const endInput = document.getElementById('endDate');
    const durationDisplay = document.getElementById('durationDisplay');
    const summaryDays = document.getElementById('summaryDays');
    const totalDisplay = document.getElementById('estimatedTotalDisplay');
    const dailyPrice = {{ (float) $item->price_per_day }};

    function updateEstimate() {
        const start = new Date(startInput.value);
        const end = new Date(endInput.value);
        if (!isNaN(start) && !isNaN(end) && end >= start) {
            const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24)) + 1;
            const label = diffDays + (diffDays === 1 ? ' day' : ' days');
            durationDisplay.textContent = label;
            summaryDays.textContent = label;
            totalDisplay.textContent = 'Rp ' + (diffDays * dailyPrice).toLocaleString('id-ID');
        }
    }

    startInput.addEventListener('change', updateEstimate);
    endInput.addEventListener('change', updateEstimate);
    updateEstimate();
});
</script>
@endpush
