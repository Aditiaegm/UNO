@extends('layouts.admin')

@section('title', 'Platform Settings – U.N.O')
@section('page-title', 'Platform Policy & Settings')

@section('content')
<div class="row g-4">
    <div class="col-md-6">
        <div class="uno-card p-4 h-100">
            <div class="uno-eyebrow mb-1">BOOKING RULES</div>
            <h5 class="uno-subhead text-uppercase mb-3">Active Marketplace Policies</h5>
            <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                <li class="d-flex justify-content-between border-bottom pb-2">
                    <span class="text-uno-muted">Owner Response Deadline</span>
                    <strong>24 Hours</strong>
                </li>
                <li class="d-flex justify-content-between border-bottom pb-2">
                    <span class="text-uno-muted">Minimum Rental Duration</span>
                    <strong>1 Day</strong>
                </li>
                <li class="d-flex justify-content-between border-bottom pb-2">
                    <span class="text-uno-muted">Payment Mode</span>
                    <strong>Direct Owner–Renter Agreement</strong>
                </li>
                <li class="d-flex justify-content-between">
                    <span class="text-uno-muted">Dual Role System</span>
                    <strong style="color: #3C8D5A;">Enabled</strong>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-md-6">
        <div class="uno-card p-4 h-100">
            <div class="uno-eyebrow mb-1">SECURITY &amp; STORAGE</div>
            <h5 class="uno-subhead text-uppercase mb-3">Document Protection</h5>
            <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                <li class="d-flex justify-content-between border-bottom pb-2">
                    <span class="text-uno-muted">KTP Storage Disk</span>
                    <code>local (private)</code>
                </li>
                <li class="d-flex justify-content-between border-bottom pb-2">
                    <span class="text-uno-muted">Complaint Evidence Disk</span>
                    <code>local (private)</code>
                </li>
                <li class="d-flex justify-content-between">
                    <span class="text-uno-muted">Public Product Photos</span>
                    <code>public (symlinked)</code>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
