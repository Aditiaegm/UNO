@extends('layouts.public')

@section('title', 'About Us – U.N.O')

@section('content')
    <section class="py-5 bg-uno-cream">
        <div class="container py-3">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="uno-card p-4 p-md-5">
                        <div class="uno-eyebrow mb-2">ABOUT U.N.O</div>
                        <h1 class="uno-display-lg mb-3">Instead of Buying, Just Renting.</h1>
                        <p class="lead text-uno-muted mb-4">
                            U.N.O (Use Not Own) connects verified item Owners and Renters across Indonesia to maximize item utility and reduce unnecessary purchases.
                        </p>

                        <div class="row g-4 mt-2">
                            <div class="col-md-6">
                                <div class="p-4 bg-uno-cream border h-100">
                                    <h6 class="uno-subhead mb-2">Private KTP Verification</h6>
                                    <p class="small text-uno-muted mb-0">
                                        Identity documents are stored strictly in private storage and reviewed only by authorized Admins.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 bg-uno-cream border h-100">
                                    <h6 class="uno-subhead mb-2">24-Hour Owner Response</h6>
                                    <p class="small text-uno-muted mb-0">
                                        Every pending booking has a 24-hour Owner response deadline so Renters get timely answers.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 bg-uno-cream border h-100">
                                    <h6 class="uno-subhead mb-2">Direct Payment Agreement</h6>
                                    <p class="small text-uno-muted mb-0">
                                        U.N.O calculates estimated rental costs upfront. Payments are arranged directly between Owner and Renter.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 bg-uno-cream border h-100">
                                    <h6 class="uno-subhead mb-2">Evidence-Backed Protection</h6>
                                    <p class="small text-uno-muted mb-0">
                                        Built-in complaint evidence viewer, damage reporting, and activity logs keep transactions accountable.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div id="social" class="mt-4 p-4 bg-uno-cream border d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <h6 class="uno-subhead mb-1">Official Contact &amp; Channels</h6>
                                <p class="small text-uno-muted mb-0">
                                    Email <a href="mailto:support@uno-rental.id" class="text-uno-wine fw-semibold text-decoration-none">support@uno-rental.id</a> &middot; Instagram / X / YouTube: @uno.rental.id
                                </p>
                            </div>
                            <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm">Browse Catalog</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
