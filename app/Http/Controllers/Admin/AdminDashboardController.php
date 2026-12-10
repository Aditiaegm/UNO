<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\IdentityVerification;
use App\Models\Item;
use App\Models\OwnerApplication;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::where('role', '!=', 'admin')->count(),
            'total_owners' => User::whereHas('roles', fn ($q) => $q->where('role', 'owner'))->orWhere('role', 'owner')->count(),
            'total_renters' => User::whereHas('roles', fn ($q) => $q->where('role', 'renter'))->orWhere('role', 'renter')->count(),
            'pending_applications' => OwnerApplication::whereIn('status', ['pending', 'under_review'])->count(),
            'pending_verifications' => IdentityVerification::where('status', 'pending')->count(),
            'total_items' => Item::count(),
            'total_bookings' => Booking::count(),
            'open_complaints' => Complaint::whereIn('status', ['open', 'pending', 'under_review'])->count(),
        ];

        $bookingStatusCounts = [
            'Pending' => Booking::where('status', 'pending')->count(),
            'Approved' => Booking::where('status', 'approved')->count(),
            'Active' => Booking::where('status', 'active')->count(),
            'Completed' => Booking::where('status', 'completed')->count(),
            'Rejected' => Booking::where('status', 'rejected')->count(),
            'Cancelled' => Booking::where('status', 'cancelled')->count(),
            'Expired' => Booking::where('status', 'expired')->count(),
        ];

        $categories = Category::withCount('items')->get();
        $categoryChart = [
            'labels' => $categories->pluck('name')->toArray(),
            'counts' => $categories->pluck('items_count')->toArray(),
        ];

        $recentLogs = ActivityLog::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'bookingStatusCounts', 'categoryChart', 'recentLogs'));
    }
}
