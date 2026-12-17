<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminModerationController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminVerificationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingEvidenceController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemBrowseController;
use App\Http\Controllers\MapExploreController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Owner\OwnerBookingController;
use App\Http\Controllers\Owner\OwnerDamageReportController;
use App\Http\Controllers\Owner\OwnerDashboardController;
use App\Http\Controllers\Owner\OwnerItemController;
use App\Http\Controllers\OwnerApplicationController;
use App\Http\Controllers\Renter\RenterBookingController;
use App\Http\Controllers\Renter\RenterComplaintController;
use App\Http\Controllers\Renter\RenterDashboardController;
use App\Http\Controllers\Renter\RenterFavoriteController;
use App\Http\Controllers\SwitchModeController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// Public Website
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/explore', [ItemBrowseController::class, 'index'])->name('explore');
Route::get('/items/{slug}', [ItemBrowseController::class, 'show'])->name('items.show');

// Guest Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.post');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboardRedirect'])->name('dashboard');
    Route::post('/switch-mode', SwitchModeController::class)->name('switch-mode');
    Route::get('/become-owner', [OwnerApplicationController::class, 'create'])->name('become-owner.create');
    Route::post('/become-owner', [OwnerApplicationController::class, 'store'])->name('become-owner.store');
    Route::get('/become-owner/{application}/document', [OwnerApplicationController::class, 'showDocument'])->name('become-owner.document');

    // Interactive Location Discovery (U.N.O Maps)
    Route::get('/maps', [MapExploreController::class, 'index'])->name('maps.index');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // KTP Verification (private document access)
    Route::get('/verification', [VerificationController::class, 'index'])->name('verification.index');
    Route::post('/verification', [VerificationController::class, 'store'])->name('verification.store');
    Route::get('/verification/{verification}/document/{type}', [VerificationController::class, 'showDocument'])
        ->whereIn('type', ['ktp', 'selfie'])
        ->name('verification.document');

    Route::get('/bookings/{booking}/media/{type}', [BookingEvidenceController::class, 'show'])
        ->whereIn('type', ['payment', 'before', 'after'])
        ->name('bookings.evidence');

    Route::get('/email/verify', function (\Illuminate\Http\Request $request) {
        return view('auth.verify-email', ['user' => $request->user()]);
    })->name('verification.notice');

    Route::post('/email/verification-notification', function (\Illuminate\Http\Request $request) {
        $request->user()->forceFill(['email_verified_at' => $request->user()->email_verified_at ?? now()])->save();
        return back()->with('success', 'Email address confirmed.');
    })->middleware('throttle:6,1')->name('verification.send');

    Route::get('/complaints/attachments/{attachment}/view', [AdminModerationController::class, 'viewAttachment'])
        ->name('complaints.attachments.view');
    Route::get('/complaints/attachments/{attachment}/download', [AdminModerationController::class, 'downloadAttachment'])
        ->name('complaints.attachments.download');

    // Item-linked Renter <-> Owner Chat
    Route::get('/items/{item}/chat', [ChatController::class, 'startOrShow'])->name('items.chat');
    Route::get('/messages', [ChatController::class, 'index'])->name('messages.index');
    Route::get('/messages/attachment/{message}', [ChatController::class, 'showAttachment'])->name('messages.attachment');
    Route::get('/messages/{conversation}', [ChatController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}', [ChatController::class, 'storeMessage'])->name('messages.store');
});

// Owner Routes
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/availability', [OwnerDashboardController::class, 'availability'])->name('availability.index');
    Route::get('/reviews', [OwnerDashboardController::class, 'reviews'])->name('reviews.index');
    Route::get('/activity', [OwnerDashboardController::class, 'activity'])->name('activity.index');
    Route::get('/profile', [OwnerDashboardController::class, 'profile'])->name('profile.index');
    Route::put('/profile', [OwnerDashboardController::class, 'updateProfile'])->name('profile.update');

    Route::resource('items', OwnerItemController::class)->except(['show']);
    Route::post('/items/{item}/photos/{photo}/primary', [OwnerItemController::class, 'setPrimaryPhoto'])->name('items.photos.primary');
    Route::post('/items/{item}/block-date', [OwnerItemController::class, 'blockDate'])->name('items.block-date');
    Route::delete('/items/{item}/unblock-date/{availability}', [OwnerItemController::class, 'unblockDate'])->name('items.unblock-date');

    Route::get('/bookings', [OwnerBookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{booking}/approve', [OwnerBookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [OwnerBookingController::class, 'reject'])->name('bookings.reject');
    Route::post('/bookings/{booking}/active', [OwnerBookingController::class, 'markActive'])->name('bookings.active');
    Route::post('/bookings/{booking}/complete', [OwnerBookingController::class, 'markCompleted'])->name('bookings.complete');
    Route::post('/bookings/{booking}/verify-payment', [OwnerBookingController::class, 'verifyPayment'])->name('bookings.verify-payment');
    Route::post('/bookings/{booking}/condition-evidence', [OwnerBookingController::class, 'uploadConditionEvidence'])->name('bookings.condition-evidence');

    Route::get('/damage-reports', [OwnerDamageReportController::class, 'index'])->name('damage-reports.index');
    Route::post('/damage-reports', [OwnerDamageReportController::class, 'store'])->name('damage-reports.store');
});

// Renter Routes
Route::middleware(['auth', 'role:renter'])->group(function () {
    Route::get('/items/{item}/booking', [RenterBookingController::class, 'create'])->name('items.booking.create');
    Route::post('/items/{item}/booking', [RenterBookingController::class, 'store'])->name('items.booking.store');

    Route::prefix('renter')->name('renter.')->group(function () {
        Route::get('/dashboard', [RenterDashboardController::class, 'index'])->name('dashboard');
        Route::get('/reviews', [RenterDashboardController::class, 'reviews'])->name('reviews.index');
        Route::get('/activity', [RenterDashboardController::class, 'activity'])->name('activity.index');
        Route::get('/profile', [RenterDashboardController::class, 'profile'])->name('profile.index');
        Route::put('/profile', [RenterDashboardController::class, 'updateProfile'])->name('profile.update');

        Route::get('/bookings', [RenterBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}/confirmation', [RenterBookingController::class, 'confirmation'])->name('bookings.confirmation');
        Route::post('/bookings/{booking}/cancel', [RenterBookingController::class, 'cancel'])->name('bookings.cancel');
        Route::post('/bookings/{booking}/payment-proof', [RenterBookingController::class, 'uploadPaymentProof'])->name('bookings.payment-proof');
        Route::post('/bookings/{booking}/review', [RenterBookingController::class, 'storeReview'])->name('bookings.review');

        Route::get('/favorites', [RenterFavoriteController::class, 'index'])->name('favorites.index');
        Route::post('/favorites/{item}/toggle', [RenterFavoriteController::class, 'toggle'])->name('favorites.toggle');

        Route::get('/complaints', [RenterComplaintController::class, 'index'])->name('complaints.index');
        Route::post('/complaints', [RenterComplaintController::class, 'store'])->name('complaints.store');

        Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    });
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/owner-applications', [AdminModerationController::class, 'ownerApplications'])->name('owner-applications.index');
    Route::post('/owner-applications/{application}/approve', [OwnerApplicationController::class, 'approve'])->name('owner-applications.approve');
    Route::post('/owner-applications/{application}/reject', [OwnerApplicationController::class, 'reject'])->name('owner-applications.reject');

    Route::get('/verifications', [AdminVerificationController::class, 'index'])->name('verifications.index');
    Route::post('/verifications/{verification}/approve', [AdminVerificationController::class, 'approve'])->name('verifications.approve');
    Route::post('/verifications/{verification}/reject', [AdminVerificationController::class, 'reject'])->name('verifications.reject');

    Route::get('/complaints', [AdminModerationController::class, 'complaints'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [AdminModerationController::class, 'showComplaint'])->name('complaints.show');
    Route::post('/complaints/{complaint}/resolve', [AdminModerationController::class, 'resolveComplaint'])->name('complaints.resolve');

    Route::get('/reviews', [AdminModerationController::class, 'reviews'])->name('reviews.index');
    Route::delete('/reviews/{review}', [AdminModerationController::class, 'deleteReview'])->name('reviews.destroy');

    Route::get('/logs', [AdminModerationController::class, 'logs'])->name('logs.index');
    Route::get('/settings', [AdminModerationController::class, 'settings'])->name('settings.index');

    // Redirect legacy removed Admin monitoring URLs back to Admin Dashboard
    Route::any('/items/{any?}', fn () => redirect()->route('admin.dashboard'))->where('any', '.*');
    Route::any('/bookings/{any?}', fn () => redirect()->route('admin.dashboard'))->where('any', '.*');
    Route::any('/damage-reports/{any?}', fn () => redirect()->route('admin.dashboard'))->where('any', '.*');
});
