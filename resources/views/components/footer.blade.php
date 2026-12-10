@if (request()->routeIs('home'))
    <footer class="de-footer mt-auto">
        <div class="container">
            <div class="row g-5 pb-5 border-bottom" style="border-color: #252A35 !important;">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="de-brand-mark" aria-hidden="true"></span>
                        <span class="fs-3 fw-bold" style="font-family: 'Space Grotesk', sans-serif; letter-spacing: 0.06em; color: #F4F3EF;">U.N.O</span>
                    </div>
                    <p class="mb-3" style="color: #A3A7B0; max-width: 400px;">
                        Use Not Own. Instead of buying items you only need occasionally, rent directly from verified Owners in your city.
                    </p>
                    <div class="small mb-3" style="color: #A3A7B0;">
                        Contact: <a href="mailto:support@uno-rental.id" class="text-decoration-underline" style="color: #F4F3EF;">support@uno-rental.id</a>
                        <span class="mx-2">/</span>
                        <span>Kemang Raya No. 48, Jakarta</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('about') }}#social" class="de-btn-outline-dark py-2 px-3" aria-label="U.N.O Instagram and community channels">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                            <span class="small">IG</span>
                        </a>
                        <a href="{{ route('about') }}#social" class="de-btn-outline-dark py-2 px-3" aria-label="U.N.O X profile and updates">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 4l16 16M20 4L4 20"/></svg>
                            <span class="small">X</span>
                        </a>
                        <a href="{{ route('about') }}#social" class="de-btn-outline-dark py-2 px-3" aria-label="U.N.O YouTube product guides">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="3"/><polygon points="10,9 16,12 10,15" fill="currentColor"/></svg>
                            <span class="small">YT</span>
                        </a>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-4">
                        <div class="col-6 col-sm-4">
                            <div class="small fw-bold mb-3" style="font-family: 'Space Grotesk', sans-serif; color: #F4F3EF;">Navigation</div>
                            <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                                <li><a href="#top" class="de-footer-link">Home</a></li>
                                <li><a href="{{ route('explore') }}" class="de-footer-link">Explore</a></li>
                                <li><a href="#how-it-works" class="de-footer-link">How It Works</a></li>
                                <li><a href="{{ route('about') }}" class="de-footer-link">About</a></li>
                            </ul>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="small fw-bold mb-3" style="font-family: 'Space Grotesk', sans-serif; color: #F4F3EF;">Account</div>
                            <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                                @auth
                                    <li><a href="{{ route('dashboard') }}" class="de-footer-link">Dashboard</a></li>
                                    <li><a href="{{ route('verification.index') }}" class="de-footer-link">KTP Verification</a></li>
                                    <li><a href="{{ route('messages.index') }}" class="de-footer-link">Messages</a></li>
                                @else
                                    <li><a href="{{ route('login') }}" class="de-footer-link">Log In</a></li>
                                    <li><a href="{{ route('register') }}" class="de-footer-link">Create Renter Account</a></li>
                                    <li><a href="{{ route('become-owner.create') }}" class="de-footer-link">Become an Owner</a></li>
                                @endauth
                            </ul>
                        </div>
                        <div class="col-sm-4">
                            <div class="small fw-bold mb-3" style="font-family: 'Space Grotesk', sans-serif; color: #F4F3EF;">Support &amp; Governance</div>
                            <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                                <li>
                                    <button type="button" class="btn btn-link p-0 de-footer-link text-start" data-bs-toggle="modal" data-bs-target="#unoHelpModal">
                                        Help Center
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="btn btn-link p-0 de-footer-link text-start" data-bs-toggle="modal" data-bs-target="#unoPrivacyModal">
                                        Privacy Policy
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="btn btn-link p-0 de-footer-link text-start" data-bs-toggle="modal" data-bs-target="#unoTermsModal">
                                        Terms &amp; Conditions
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 small" style="color: #A3A7B0;">
                <span>&copy; {{ date('Y') }} U.N.O: Use Not Own. All rights reserved.</span>
                <span>Direct Owner / Renter settlement without gateway fees.</span>
            </div>
        </div>
    </footer>

    {{-- Interactive Governance & Help Modals (R-24 / R-26 real functional triggers, ESC-closable) --}}
    <div class="modal fade de-policy-modal" id="unoHelpModal" tabindex="-1" aria-labelledby="unoHelpModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom" style="border-color: #252A35 !important;">
                    <h4 class="modal-title fw-bold mb-0" id="unoHelpModalLabel">U.N.O Help Center</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close Help Center"></button>
                </div>
                <div class="modal-body small" style="color: #A3A7B0;">
                    <p class="mb-3"><strong style="color: #F4F3EF;">Booking Confirmation Window:</strong> Owners have 24 hours to approve or reject pending booking requests. Unanswered requests expire automatically.</p>
                    <p class="mb-3"><strong style="color: #F4F3EF;">Disputes &amp; Damage Reports:</strong> Renters and Owners can submit category-tagged Complaints with private photo evidence reviewed strictly by authorized Admins.</p>
                    <p class="mb-0"><strong style="color: #F4F3EF;">Direct Support:</strong> Email <a href="mailto:support@uno-rental.id" style="color: #477BFF;">support@uno-rental.id</a> or sign in to message via your dashboard.</p>
                </div>
                <div class="modal-footer border-top" style="border-color: #252A35 !important;">
                    <button type="button" class="de-btn-outline-dark py-2 px-3" data-bs-dismiss="modal">Close</button>
                    <a href="{{ route('explore') }}" class="de-btn-primary py-2 px-3">Browse Catalog</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade de-policy-modal" id="unoPrivacyModal" tabindex="-1" aria-labelledby="unoPrivacyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom" style="border-color: #252A35 !important;">
                    <h4 class="modal-title fw-bold mb-0" id="unoPrivacyModalLabel">Privacy Policy</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close Privacy Policy"></button>
                </div>
                <div class="modal-body small" style="color: #A3A7B0;">
                    <p class="mb-3"><strong style="color: #F4F3EF;">Private Identity Documents:</strong> KTP and selfie uploads submitted for verification are written only to U.N.O's private storage disk and served exclusively through authenticated Owner/Admin authorization checks.</p>
                    <p class="mb-3"><strong style="color: #F4F3EF;">Complaint Evidence &amp; Chat Attachments:</strong> Uploaded incident photos and chat images remain non-public and accessible only to participants and authorized Admins.</p>
                    <p class="mb-0"><strong style="color: #F4F3EF;">Internal Moderation Notes:</strong> Admin review notes on complaints are restricted from Renter and Owner views.</p>
                </div>
                <div class="modal-footer border-top" style="border-color: #252A35 !important;">
                    <button type="button" class="de-btn-primary py-2 px-3" data-bs-dismiss="modal">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade de-policy-modal" id="unoTermsModal" tabindex="-1" aria-labelledby="unoTermsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom" style="border-color: #252A35 !important;">
                    <h4 class="modal-title fw-bold mb-0" id="unoTermsModalLabel">Terms &amp; Conditions</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close Terms and Conditions"></button>
                </div>
                <div class="modal-body small" style="color: #A3A7B0;">
                    <p class="mb-3"><strong style="color: #F4F3EF;">Direct Settlement:</strong> U.N.O calculates estimated rental costs upfront from daily rates and duration; payment and deposit handover are arranged directly between Renter and Owner.</p>
                    <p class="mb-3"><strong style="color: #F4F3EF;">Dual Role Rules:</strong> Every account starts as a Renter and may apply for Owner privileges from the account portal.</p>
                    <p class="mb-0"><strong style="color: #F4F3EF;">Care &amp; Returns:</strong> Renters must abide by the item rules published by the Owner and return items on the agreed end date.</p>
                </div>
                <div class="modal-footer border-top" style="border-color: #252A35 !important;">
                    <button type="button" class="de-btn-primary py-2 px-3" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@else
    <footer class="uno-footer mt-auto">
        <div class="container">
            <div class="row g-4 pb-5">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="uno-brand-badge" aria-hidden="true">U</span>
                        <span class="fs-3 fw-bold text-white" style="font-family: 'Space Grotesk', sans-serif; letter-spacing: 0.05em;">U.N.O</span>
                    </div>
                    <p class="small text-white-50 mb-3" style="max-width: 330px;">
                        <strong class="text-white">Use Not Own.</strong> Instead of buying it, just use it. Peer-to-peer rental marketplace connecting KTP-verified Owners and Renters.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="small fw-bold text-white text-uppercase mb-3" style="font-family: 'Space Grotesk', sans-serif; letter-spacing: 0.08em;">Marketplace</div>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ route('explore') }}">Explore Gear</a></li>
                        <li><a href="{{ url('/#how-it-works') }}">How It Works</a></li>
                        <li><a href="{{ route('about') }}">About U.N.O</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-5">
                    <div class="small fw-bold text-white text-uppercase mb-3" style="font-family: 'Space Grotesk', sans-serif; letter-spacing: 0.08em;">Account &amp; Support</div>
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
                    <div class="small text-white-50">
                        Support: <a href="mailto:support@uno-rental.id" class="text-white">support@uno-rental.id</a>
                    </div>
                </div>
            </div>
            <div class="border-top border-secondary pt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center small text-white-50">
                <span>&copy; {{ date('Y') }} U.N.O: Use Not Own. All rights reserved.</span>
                <span class="mt-2 mt-sm-0">Direct Owner / Renter Agreements</span>
            </div>
        </div>
    </footer>
@endif
