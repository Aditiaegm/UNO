@extends('layouts.renter')

@section('title', 'Become an Owner – U.N.O')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-9">
        <div class="mb-4">
            <div class="uno-eyebrow mb-1">DUAL ROLE ONBOARDING</div>
            <h1 class="uno-display-lg mb-1">Become an Owner</h1>
            <p class="text-uno-muted small mb-0">
                Complete the 5-step verification below to unlock Owner Mode on your existing U.N.O account while keeping all Renter privileges.
            </p>
        </div>

        @if (auth()->user()->isOwner())
            <div class="uno-card p-4">
                <h5 class="uno-subhead mb-2">Owner Access Active</h5>
                <p class="small text-uno-muted mb-3">Your account already has approved Owner privileges.</p>
                <form method="POST" action="{{ route('switch-mode') }}">
                    @csrf
                    <input type="hidden" name="mode" value="owner">
                    <button type="submit" class="btn btn-uno-primary">Switch to Owner Mode</button>
                </form>
            </div>
        @elseif ($application && in_array($application->status, ['pending', 'under_review'], true))
            <div class="uno-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="uno-subhead mb-0">Application Status</h5>
                    <x-status-badge :status="$application->status" />
                </div>
                <p class="small text-uno-muted mb-2">
                    Your Become an Owner application for <strong>{{ $application->business_name }}</strong> is currently under Admin review.
                </p>
                <div class="small text-uno-muted">Submitted {{ $application->updated_at->format('d M Y, H:i') }}</div>
            </div>
        @else
            @if ($application && $application->status === 'rejected')
                <div class="alert border border-dark bg-white mb-4" style="border-left: 4px solid #E5483F !important;">
                    <strong class="small" style="color: #E5483F;">Previous application rejected:</strong>
                    <span class="small">{{ $application->rejection_reason }}</span>
                </div>
            @endif

            {{-- Stepper Indicator --}}
            <div class="uno-card p-3 mb-4">
                <div class="row g-2 text-center small fw-semibold" id="ownerStepperNav">
                    <div class="col step-pill active" data-step="1">1. Intro</div>
                    <div class="col step-pill text-uno-muted" data-step="2">2. Personal</div>
                    <div class="col step-pill text-uno-muted" data-step="3">3. KTP</div>
                    <div class="col step-pill text-uno-muted" data-step="4">4. Terms</div>
                    <div class="col step-pill text-uno-muted" data-step="5">5. Review</div>
                </div>
            </div>

            <form method="POST" action="{{ route('become-owner.store') }}" enctype="multipart/form-data" id="becomeOwnerForm" class="uno-card p-4 p-md-5">
                @csrf

                {{-- Step 1: Introduction --}}
                <div class="owner-step" data-step="1">
                    <div class="uno-eyebrow mb-1">STEP 1 OF 5</div>
                    <h4 class="uno-subhead mb-3">Benefits &amp; Responsibilities</h4>
                    <div class="row g-3 mb-4 small">
                        <div class="col-md-6">
                            <div class="p-3 bg-uno-cream border h-100">
                                <strong>Keep One Account</strong>
                                <p class="text-uno-muted mb-0 mt-1">Switch seamlessly between Renter and Owner modes without logging out.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-uno-cream border h-100">
                                <strong>24-Hour SLA</strong>
                                <p class="text-uno-muted mb-0 mt-1">Respond to booking requests within 24 hours and arrange payments directly with Renters.</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-uno-primary next-step">Continue to Personal Info &rarr;</button>
                </div>

                {{-- Step 2: Personal Information --}}
                <div class="owner-step d-none" data-step="2">
                    <div class="uno-eyebrow mb-1">STEP 2 OF 5</div>
                    <h4 class="uno-subhead mb-3">Personal &amp; Store Information</h4>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control bg-uno-cream" value="{{ $user->name }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control bg-uno-cream" value="{{ $user->email }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" id="appPhone" value="{{ old('phone', $user->profile->phone ?? '') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Store / Owner Display Name</label>
                            <input type="text" name="business_name" id="appBusiness" value="{{ old('business_name', $application?->business_name) }}" class="form-control" placeholder="e.g. Andi Gear Rental" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Pickup Address</label>
                            <textarea name="address" id="appAddress" rows="2" class="form-control" required>{{ old('address', $user->profile->address ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Items You Plan to Rent Out</label>
                            <textarea name="description" id="appDesc" rows="2" class="form-control" required>{{ old('description', $application?->description) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-uno-outline prev-step">&larr; Back</button>
                        <button type="button" class="btn btn-uno-primary next-step">Continue to KTP &rarr;</button>
                    </div>
                </div>

                {{-- Step 3: Identity Verification --}}
                <div class="owner-step d-none" data-step="3">
                    <div class="uno-eyebrow mb-1">STEP 3 OF 5</div>
                    <h4 class="uno-subhead mb-3">Identity Verification (Private Storage)</h4>
                    <p class="small text-uno-muted mb-3">Your KTP document is stored privately and only accessible to Admins reviewing your application.</p>

                    <div class="mb-3">
                        <label class="form-label">NIK (16-digit KTP Number)</label>
                        <input type="text" name="ktp_number" id="appKtpNum" maxlength="16" value="{{ old('ktp_number', $application?->ktp_number ?? $user->latestVerification?->ktp_number) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Upload KTP Image (JPEG, PNG, WEBP, max 2MB)</label>
                        <input type="file" name="ktp_photo" id="appKtpFile" class="form-control" accept="image/jpeg,image/jpg,image/png,image/webp">
                    </div>

                    <div id="ktpPreviewBox" class="mb-4 {{ $application?->ktp_photo_path ? '' : 'd-none' }}">
                        <div class="small fw-semibold mb-1">KTP Preview</div>
                        <img id="ktpPreviewImg"
                             src="{{ $application?->ktp_photo_path ? route('become-owner.document', $application) : '' }}"
                             alt="KTP Preview"
                             class="border"
                             style="max-height: 180px;">
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-uno-outline prev-step">&larr; Back</button>
                        <button type="button" class="btn btn-uno-primary next-step">Continue to Terms &rarr;</button>
                    </div>
                </div>

                {{-- Step 4: Terms and Conditions --}}
                <div class="owner-step d-none" data-step="4">
                    <div class="uno-eyebrow mb-1">STEP 4 OF 5</div>
                    <h4 class="uno-subhead mb-3">Owner Terms &amp; Policies</h4>

                    <div class="p-3 bg-uno-cream border small text-uno-muted mb-3">
                        <ul class="mb-0 ps-3">
                            <li>List only items you legally own and maintain in safe, working condition.</li>
                            <li>Respond to pending booking requests within 24 hours.</li>
                            <li>Arrange payments and deposits transparently and directly with Renters.</li>
                        </ul>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="terms_accepted" id="ownerTerms" value="1" {{ old('terms_accepted', $application?->terms_accepted) ? 'checked' : '' }} required>
                        <label class="form-check-label small fw-medium" for="ownerTerms">
                            I agree to U.N.O Owner responsibilities and rental policies.
                        </label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-uno-outline prev-step">&larr; Back</button>
                        <button type="button" class="btn btn-uno-primary next-step" id="prepareReviewBtn">Review Application &rarr;</button>
                    </div>
                </div>

                {{-- Step 5: Review and Submit --}}
                <div class="owner-step d-none" data-step="5">
                    <div class="uno-eyebrow mb-1">STEP 5 OF 5</div>
                    <h4 class="uno-subhead mb-3">Review &amp; Submit</h4>

                    <div class="p-3 bg-uno-cream border small mb-4">
                        <div class="mb-2"><strong>Store Name:</strong> <span id="revBusiness">-</span></div>
                        <div class="mb-2"><strong>Phone:</strong> <span id="revPhone">-</span></div>
                        <div class="mb-2"><strong>Address:</strong> <span id="revAddress">-</span></div>
                        <div class="mb-2"><strong>NIK:</strong> <span id="revKtp">-</span></div>
                        <div><strong>Planned Items:</strong> <span id="revDesc">-</span></div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between gap-2">
                        <button type="button" class="btn btn-uno-outline prev-step">&larr; Back</button>
                        <div class="d-flex gap-2">
                            <button type="submit" name="action" value="draft" class="btn btn-uno-outline">Save Draft</button>
                            <button type="submit" name="action" value="submit" class="btn btn-uno-primary">Submit Application</button>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const steps = document.querySelectorAll('.owner-step');
    const pills = document.querySelectorAll('.step-pill');
    if (!steps.length) return;

    function showStep(num) {
        steps.forEach(s => s.classList.toggle('d-none', parseInt(s.dataset.step, 10) !== num));
        pills.forEach(p => {
            const active = parseInt(p.dataset.step, 10) === num;
            p.classList.toggle('bg-uno-primary', active);
            p.classList.toggle('border', active);
            p.classList.toggle('border-dark', active);
            p.classList.toggle('text-uno-muted', !active);
        });
    }

    document.querySelectorAll('.next-step').forEach(btn => {
        btn.addEventListener('click', () => {
            const current = parseInt(btn.closest('.owner-step').dataset.step, 10);
            if (current === 4) {
                document.getElementById('revBusiness').textContent = document.getElementById('appBusiness').value || '-';
                document.getElementById('revPhone').textContent = document.getElementById('appPhone').value || '-';
                document.getElementById('revAddress').textContent = document.getElementById('appAddress').value || '-';
                document.getElementById('revKtp').textContent = document.getElementById('appKtpNum').value || '-';
                document.getElementById('revDesc').textContent = document.getElementById('appDesc').value || '-';
            }
            showStep(current + 1);
        });
    });

    document.querySelectorAll('.prev-step').forEach(btn => {
        btn.addEventListener('click', () => {
            const current = parseInt(btn.closest('.owner-step').dataset.step, 10);
            showStep(current - 1);
        });
    });

    const ktpFile = document.getElementById('appKtpFile');
    ktpFile?.addEventListener('change', function () {
        if (!this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('ktpPreviewImg').src = e.target.result;
            document.getElementById('ktpPreviewBox').classList.remove('d-none');
        };
        reader.readAsDataURL(this.files[0]);
    });

    showStep(1);
});
</script>
@endpush
