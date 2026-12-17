@extends('layouts.renter')

@section('title', 'Profile - U.N.O Marketplace')

@section('content')
<div class="container py-4 py-lg-5">
    {{-- Customer Identity Hero --}}
    <div class="uno-profile-hero mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                <div class="rounded-4 d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                    style="width: 72px; height: 72px; background: var(--uno-rose); color: var(--uno-oxblood); font-size: 1.55rem; font-family: 'Space Grotesk', sans-serif;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h1 class="h3 fw-bold mb-0">{{ $user->name }}</h1>
                        @if ($user->is_verified)
                            <span class="badge rounded-pill px-3 py-1" style="background: rgba(57, 134, 107, 0.25); color: #DDF5EB; border: 1px solid rgba(57, 134, 107, 0.45);">
                                KTP Verified
                            </span>
                        @else
                            <span class="badge rounded-pill px-3 py-1" style="background: rgba(242, 234, 223, 0.16); color: #F2EADF; border: 1px solid rgba(242, 234, 223, 0.35);">
                                Unverified KTP
                            </span>
                        @endif
                    </div>
                    <p class="small mb-2" style="color: rgba(242, 234, 223, 0.78);">
                        {{ $user->email }}
                        @if ($user->profile?->city)
                            &bull; {{ $user->profile->city }}
                        @endif
                        &bull; Joined {{ $user->created_at->format('M Y') }}
                    </p>
                    <div class="d-flex flex-wrap gap-3 small" style="color: rgba(242, 234, 223, 0.86);">
                        <span><strong>{{ $completedCount }}</strong> completed {{ \Illuminate\Support\Str::plural('rental', $completedCount) }}</span>
                        <span><strong>{{ $favoritesCount }}</strong> saved in wishlist</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
                @if (! $user->is_verified)
                    <a href="{{ route('verification.index') }}" class="btn btn-uno-outline-light btn-sm">
                        Verify KTP
                    </a>
                @endif
                @if ($user->isOwner())
                    <form method="POST" action="{{ route('switch-mode') }}" class="m-0">
                        @csrf
                        <input type="hidden" name="mode" value="owner">
                        <button type="submit" class="btn btn-uno-rose btn-sm">
                            Switch to Owner Mode
                        </button>
                    </form>
                @else
                    <a href="{{ route('become-owner.create') }}" class="btn btn-uno-rose btn-sm">
                        List Your Gear
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Personal Settings, KTP Status & Quick Links --}}
        <div class="col-lg-5 d-flex flex-column gap-4">
            <div class="uno-card p-4">
                <div class="uno-eyebrow mb-1">ACCOUNT SETTINGS</div>
                <h2 class="h5 fw-bold mb-3">Personal &amp; Contact Information</h2>
                <form method="POST" action="{{ route('renter.profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->profile->phone ?? '') }}" class="form-control" placeholder="+62 812...">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">City / Area</label>
                            <input type="text" name="city" value="{{ old('city', $user->profile->city ?? '') }}" class="form-control" placeholder="Karawang Barat">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pickup / Delivery Area Note</label>
                        <textarea name="address" rows="2" class="form-control" placeholder="Area landmark for easier handover...">{{ old('address', $user->profile->address ?? '') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-uno-primary w-100">Save Changes</button>
                </form>
            </div>

            <div class="uno-card p-4">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <div class="uno-eyebrow mb-1">TRUST &amp; SAFETY</div>
                        <h3 class="h6 fw-bold mb-0">KTP Identity Verification</h3>
                    </div>
                    @if ($user->is_verified)
                        <span class="uno-badge uno-badge-approved">Verified</span>
                    @else
                        <span class="uno-badge uno-badge-pending">Pending</span>
                    @endif
                </div>
                <p class="small text-uno-muted mb-3">
                    @if ($user->is_verified)
                        Your national ID has been verified. You can submit booking requests and message owners across U.N.O.
                    @else
                        Verify your Indonesian KTP once to unlock rental requests and direct owner handovers. Documents are stored privately.
                    @endif
                </p>
                <a href="{{ route('verification.index') }}" class="btn btn-sm btn-uno-outline w-100">Manage KTP Verification</a>
            </div>

            <div class="uno-card p-4">
                <div class="uno-eyebrow mb-2">MORE CUSTOMER TOOLS</div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('renter.favorites.index') }}" class="list-group-item list-group-item-action bg-transparent px-0 d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold">My Wishlist</span>
                        <span class="small text-uno-muted">{{ $favoritesCount }} &rarr;</span>
                    </a>
                    <a href="{{ route('renter.complaints.index') }}" class="list-group-item list-group-item-action bg-transparent px-0 d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold">Resolution Center &amp; Complaints</span>
                        <span class="small text-uno-muted">&rarr;</span>
                    </a>
                    <a href="{{ route('notifications.index') }}" class="list-group-item list-group-item-action bg-transparent px-0 d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold">Notifications Inbox</span>
                        <span class="small text-uno-muted">&rarr;</span>
                    </a>
                    <a href="{{ route('renter.activity.index') }}" class="list-group-item list-group-item-action bg-transparent px-0 border-0 pb-0 d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold">Account Activity Timeline</span>
                        <span class="small text-uno-muted">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Right Column: Rental History & Written Reviews --}}
        <div class="col-lg-7 d-flex flex-column gap-4">
            <div class="uno-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="uno-eyebrow mb-0">RECENT TRIPS</div>
                        <h2 class="h5 fw-bold mb-0">Rental History</h2>
                    </div>
                    <a href="{{ route('renter.bookings.index') }}" class="small fw-semibold text-uno-wine text-decoration-none">
                        See all rentals &rarr;
                    </a>
                </div>

                @if ($rentalHistory->isEmpty())
                    <p class="small text-uno-muted mb-0">You haven't requested any rentals yet. <a href="{{ route('explore') }}" class="text-uno-wine fw-semibold">Start exploring items</a>.</p>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach ($rentalHistory as $booking)
                            <div class="d-flex align-items-center justify-content-between gap-3 p-3 rounded-4 border"
                                style="border-color: var(--uno-border) !important; background: var(--uno-cream-soft);">
                                <div class="d-flex align-items-center gap-3 min-w-0">
                                    @if ($booking->item)
                                        <img src="{{ $booking->item->displayImageUrl() }}" alt="{{ $booking->item->title }}"
                                            class="rounded-3 object-fit-cover flex-shrink-0" style="width: 56px; height: 56px;">
                                    @endif
                                    <div class="min-w-0">
                                        <div class="fw-bold small text-truncate">{{ $booking->item?->title ?? 'Deleted Item' }}</div>
                                        <div class="text-uno-muted" style="font-size: 0.76rem;">
                                            {{ $booking->start_date->format('d M') }} - {{ $booking->end_date->format('d M Y') }}
                                            &bull; {{ $booking->owner?->name ?? 'Owner' }}
                                        </div>
                                        <div class="mt-1">
                                            <x-status-badge :status="$booking->status" />
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="fw-bold small" style="color: var(--uno-oxblood);">
                                        Rp {{ number_format($booking->estimated_total, 0, ',', '.') }}
                                    </div>
                                    <a href="{{ route('renter.bookings.confirmation', $booking) }}" class="small text-uno-wine text-decoration-none">
                                        Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="uno-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="uno-eyebrow mb-0">YOUR FEEDBACK</div>
                        <h2 class="h5 fw-bold mb-0">Reviews You've Written</h2>
                    </div>
                    <a href="{{ route('renter.reviews.index') }}" class="small fw-semibold text-uno-wine text-decoration-none">
                        All reviews &rarr;
                    </a>
                </div>

                @if ($reviews->isEmpty())
                    <p class="small text-uno-muted mb-0">Reviews become available once you complete a rental booking.</p>
                @else
                    <div class="row g-3">
                        @foreach ($reviews as $review)
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 border h-100" style="border-color: var(--uno-border) !important;">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div class="fw-bold small text-truncate">{{ $review->item?->title ?? 'Deleted Item' }}</div>
                                        <span class="small fw-bold flex-shrink-0" style="color: var(--uno-wine);">
                                            {{ $review->rating }}&#9733;
                                        </span>
                                    </div>
                                    <div class="text-uno-muted mb-2" style="font-size: 0.72rem;">{{ $review->created_at->format('d M Y') }}</div>
                                    <p class="small text-uno-muted mb-0">{{ $review->comment ?: 'Rated without written comment.' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
