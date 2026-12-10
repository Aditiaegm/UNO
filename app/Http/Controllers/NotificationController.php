<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $notifications = $user->notifications()->latest()->paginate(20);
        $unreadCount = $user->unreadNotifications()->count();

        $layout = match (true) {
            $user->role === 'admin' => 'layouts.admin',
            $user->hasRole('owner') && session('active_mode') === 'owner' => 'layouts.owner',
            default => 'layouts.renter',
        };

        return view('notifications.index', compact('notifications', 'unreadCount', 'layout'));
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }
}
