<footer class="uno-footer mt-auto">
    <div class="container">
        <div class="row g-4 pb-5">
            <div class="col-lg-4">
                <a href="{{ url('/') }}" class="uno-brand d-inline-flex mb-3" aria-label="U.N.O Home">
                    <x-uno-logo variant="horizontal" size="md" theme="dark" />
                </a>
                <p class="small mb-3" style="max-width: 330px; color: rgba(242, 234, 223, 0.72);">
                    <strong class="text-white">Use Not Own.</strong> Instead of buying it, just use it. Peer-to-peer rental marketplace connecting KTP-verified Owners and Renters.
                </p>
            </div>
            <div class="col-6 col-lg-3">
                <div class="small fw-bold text-white text-uppercase mb-3" style="font-family: 'Sora', sans-serif; letter-spacing: 0.09em;">Marketplace</div>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ route('explore') }}">Explore Gear</a></li>
                    <li><a href="{{ route('maps.index') }}">U.N.O Maps</a></li>
                    <li><a href="{{ url('/#how-it-works') }}">How It Works</a></li>
                    <li><a href="{{ route('about') }}">About U.N.O</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-5">
                <div class="small fw-bold text-white text-uppercase mb-3" style="font-family: 'Sora', sans-serif; letter-spacing: 0.09em;">Account &amp; Support</div>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-2">
                    @auth
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li><a href="{{ route('verification.index') }}">KTP Verification</a></li>
                        <li><a href="{{ route('messages.index') }}">Messages</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Log In</a></li>
                        <li><a href="{{ route('register') }}">Create Account</a></li>
                    @endauth
                </ul>
                <div class="small" style="color: rgba(242, 234, 223, 0.72);">
                    Support: <a href="mailto:support@uno-rental.id" class="text-white">support@uno-rental.id</a>
                </div>
            </div>
        </div>
        <div class="pt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center small" style="border-top: 1px solid rgba(197, 140, 131, 0.22); color: rgba(242, 234, 223, 0.65);">
            <span>&copy; {{ date('Y') }} U.N.O: Use Not Own. All rights reserved.</span>
            <span class="mt-2 mt-sm-0">Direct Owner / Renter Agreements</span>
        </div>
    </div>
</footer>
