<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SwitchModeController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:renter,owner'],
        ]);

        $user = $request->user();
        $mode = $validated['mode'];

        if (! $user->hasRole($mode)) {
            abort(403, 'You do not have permission to switch to ' . ucfirst($mode) . ' mode.');
        }

        session(['active_mode' => $mode]);

        return $mode === 'owner'
            ? redirect()->route('owner.dashboard')->with('success', 'Switched to Owner Mode.')
            : redirect()->route('renter.dashboard')->with('success', 'Switched to Renter Mode.');
    }
}
