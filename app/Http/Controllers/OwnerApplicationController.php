<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\IdentityVerification;
use App\Models\OwnerApplication;
use App\Models\UserProfile;
use App\Models\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OwnerApplicationController extends Controller
{
    public function create(Request $request): View
    {
        $user = $request->user()->load(['profile', 'latestVerification']);
        $application = $user->ownerApplications()->latest()->first();

        return view('auth.become-owner', compact('user', 'application'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isOwner()) {
            return redirect()->route('owner.dashboard')->with('success', 'You already have Owner access.');
        }

        if ($user->ownerApplications()->whereIn('status', ['pending', 'under_review'])->exists()) {
            return back()->with('error', 'Your Owner application is already under review.');
        }

        $isDraft = $request->input('action') === 'draft';

        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'ktp_number' => [$isDraft ? 'nullable' : 'required', 'digits:16'],
            'ktp_photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'terms_accepted' => [$isDraft ? 'nullable' : 'accepted'],
        ]);

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => $validated['phone'],
                'address' => $validated['address'],
            ]
        );

        $existingDraft = $user->ownerApplications()->where('status', 'draft')->latest()->first();
        $ktpPath = $existingDraft?->ktp_photo_path ?? $user->latestVerification?->ktp_photo_path;

        if ($request->hasFile('ktp_photo')) {
            if ($existingDraft?->ktp_photo_path) {
                Storage::disk('local')->delete($existingDraft->ktp_photo_path);
            }
            $ktpPath = $request->file('ktp_photo')->store('ktp', 'local');
        }

        if (! $isDraft && ! $ktpPath) {
            return back()->withErrors(['ktp_photo' => 'Please upload your KTP document before submitting.'])->withInput();
        }

        $status = $isDraft ? 'draft' : 'pending';

        if ($existingDraft) {
            $existingDraft->update([
                'business_name' => $validated['business_name'],
                'description' => $validated['description'],
                'ktp_number' => $validated['ktp_number'] ?? $existingDraft->ktp_number,
                'ktp_photo_path' => $ktpPath,
                'terms_accepted' => (bool) ($validated['terms_accepted'] ?? false),
                'status' => $status,
            ]);
            $application = $existingDraft;
        } else {
            $application = OwnerApplication::create([
                'user_id' => $user->id,
                'business_name' => $validated['business_name'],
                'description' => $validated['description'],
                'ktp_number' => $validated['ktp_number'] ?? null,
                'ktp_photo_path' => $ktpPath,
                'terms_accepted' => (bool) ($validated['terms_accepted'] ?? false),
                'status' => $status,
            ]);
        }

        if (! $isDraft && $ktpPath && ! $user->identityVerifications()->whereIn('status', ['pending', 'approved'])->exists()) {
            IdentityVerification::create([
                'user_id' => $user->id,
                'ktp_number' => $validated['ktp_number'],
                'full_name_on_ktp' => $user->name,
                'ktp_photo_path' => $ktpPath,
                'status' => 'pending',
            ]);
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => $isDraft ? 'owner_application.draft' : 'owner_application.submitted',
            'subject_type' => OwnerApplication::class,
            'subject_id' => $application->id,
            'description' => $isDraft ? 'Saved Become an Owner draft.' : 'Submitted Become an Owner application.',
            'ip_address' => $request->ip(),
        ]);

        $msg = $isDraft
            ? 'Application saved as draft.'
            : 'Your Become an Owner application has been submitted for Admin review.';

        return back()->with('success', $msg);
    }

    public function showDocument(Request $request, OwnerApplication $application): StreamedResponse
    {
        $user = $request->user();
        if (! $user->isAdmin() && $application->user_id !== $user->id) {
            abort(403);
        }

        if (! $application->ktp_photo_path || ! Storage::disk('local')->exists($application->ktp_photo_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($application->ktp_photo_path);
    }

    public function approve(Request $request, OwnerApplication $application): RedirectResponse
    {
        $application->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        UserRole::firstOrCreate(['user_id' => $application->user_id, 'role' => 'renter']);
        UserRole::firstOrCreate(['user_id' => $application->user_id, 'role' => 'owner']);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'owner_application.approved',
            'subject_type' => OwnerApplication::class,
            'subject_id' => $application->id,
            'description' => 'Approved Owner application for ' . $application->user->name,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Owner access granted to ' . $application->user->name . '.');
    }

    public function reject(Request $request, OwnerApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $application->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'owner_application.rejected',
            'subject_type' => OwnerApplication::class,
            'subject_id' => $application->id,
            'description' => 'Rejected Owner application for ' . $application->user->name,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Owner application rejected.');
    }
}
