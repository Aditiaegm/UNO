<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\IdentityVerification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerificationController extends Controller
{
    public function index(Request $request): View
    {
        $latestVerification = $request->user()->latestVerification;

        return view('auth.verification', compact('latestVerification'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->latestVerification && $user->latestVerification->status === 'pending') {
            return back()->with('error', 'You already have a pending KTP verification under review.');
        }

        $validated = $request->validate([
            'ktp_number' => ['required', 'digits:16'],
            'full_name_on_ktp' => ['required', 'string', 'max:255'],
            'ktp_photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'selfie_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Store KTP documents in private storage (never public)
        $ktpPath = $request->file('ktp_photo')->store('ktp', 'local');
        $selfiePath = $request->hasFile('selfie_photo')
            ? $request->file('selfie_photo')->store('ktp', 'local')
            : null;

        $verification = IdentityVerification::create([
            'user_id' => $user->id,
            'ktp_number' => $validated['ktp_number'],
            'full_name_on_ktp' => $validated['full_name_on_ktp'],
            'ktp_photo_path' => $ktpPath,
            'selfie_photo_path' => $selfiePath,
            'status' => 'pending',
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'verification.submitted',
            'subject_type' => IdentityVerification::class,
            'subject_id' => $verification->id,
            'description' => 'Submitted KTP verification.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Your KTP verification has been submitted and is pending Admin review.');
    }

    public function showDocument(Request $request, IdentityVerification $verification, string $type): StreamedResponse
    {
        $user = $request->user();

        if (! $user->isAdmin() && $verification->user_id !== $user->id) {
            abort(403, 'Unauthorized access to private KTP document.');
        }

        $path = $type === 'selfie' ? $verification->selfie_photo_path : $verification->ktp_photo_path;

        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, 'Document not found.');
        }

        return Storage::disk('local')->response($path);
    }
}
