<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModerationAction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $users = User::with('profile')
            ->where('role', '!=', 'admin')
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Cannot moderate admin accounts.');

        $validated = $request->validate([
            'status' => ['required', 'in:active,suspended,banned'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update(['status' => $validated['status']]);

        ModerationAction::create([
            'admin_id' => $request->user()->id,
            'target_type' => User::class,
            'target_id' => $user->id,
            'action' => 'user.' . $validated['status'],
            'reason' => $validated['reason'] ?? 'Updated by admin',
        ]);

        return back()->with('success', "User {$user->name} status updated to {$validated['status']}.");
    }
}
