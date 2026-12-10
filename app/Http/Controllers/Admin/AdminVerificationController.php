<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IdentityVerification;
use App\Models\ModerationAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminVerificationController extends Controller
{
    public function index(): View
    {
        $verifications = IdentityVerification::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.verifications.index', compact('verifications'));
    }

    public function approve(Request $request, IdentityVerification $verification): RedirectResponse
    {
        $verification->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $verification->user->update(['is_verified' => true]);

        ModerationAction::create([
            'admin_id' => $request->user()->id,
            'target_type' => IdentityVerification::class,
            'target_id' => $verification->id,
            'action' => 'approve_ktp',
            'reason' => 'KTP verified by admin',
        ]);

        return back()->with('success', 'KTP verification approved for ' . $verification->user->name . '.');
    }

    public function reject(Request $request, IdentityVerification $verification): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $verification->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $verification->user->update(['is_verified' => false]);

        ModerationAction::create([
            'admin_id' => $request->user()->id,
            'target_type' => IdentityVerification::class,
            'target_id' => $verification->id,
            'action' => 'reject_ktp',
            'reason' => $validated['rejection_reason'],
        ]);

        return back()->with('success', 'KTP verification rejected.');
    }
}
