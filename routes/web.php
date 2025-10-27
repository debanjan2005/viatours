<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TourManagementController;
use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ReviewManagementController;
use App\Http\Controllers\Admin\SupportManagementController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ReportController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');

// Tours
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{slug}', [TourController::class, 'show'])->name('tours.show');

// Support
Route::get('/support', [SupportController::class, 'create'])->name('support.create');
Route::post('/support', [SupportController::class, 'store'])->name('support.store');

// Auth Routes (Laravel Breeze/Jetstream will add these automatically)
require __DIR__.'/auth.php';

// Authenticated User Routes
Route::middleware(['auth', 'check.user.active'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');

    // Bookings
    Route::get('/bookings/create/{tour}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}/payment', [BookingController::class, 'payment'])->name('bookings.payment');
    Route::post('/bookings/{booking}/payment', [BookingController::class, 'processPayment'])->name('bookings.process-payment');
    Route::get('/bookings/{booking}/confirmation', [BookingController::class, 'confirmation'])->name('bookings.confirmation');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('bookings.my-bookings');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('/bookings/{booking}/invoice', [BookingController::class, 'downloadInvoice'])->name('bookings.invoice');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/apply-coupon', [BookingController::class, 'applyCoupon'])->name('bookings.apply-coupon');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Support Tickets
    Route::get('/my-tickets', [SupportController::class, 'myTickets'])->name('support.my-tickets');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tour Management
    Route::resource('tours', TourManagementController::class);
    Route::post('/tours/{tour}/toggle-status', [TourManagementController::class, 'toggleStatus'])->name('tours.toggle-status');

    // Booking Management
    Route::get('/bookings', [BookingManagementController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingManagementController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}/status', [BookingManagementController::class, 'updateStatus'])->name('bookings.update-status');
    Route::post('/bookings/{booking}/refund', [BookingManagementController::class, 'processRefund'])->name('bookings.refund');

    // User Management
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserManagementController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    // Coupon Management
    Route::resource('coupons', CouponController::class);
    Route::patch('/coupons/{coupon}/toggle', [CouponController::class, 'toggleStatus'])->name('coupons.toggle');

    // Review Management
    Route::get('/reviews', [ReviewManagementController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/approve', [ReviewManagementController::class, 'approve'])->name('reviews.approve');
    Route::post('/reviews/{review}/reject', [ReviewManagementController::class, 'reject'])->name('reviews.reject');
    Route::delete('/reviews/{review}', [ReviewManagementController::class, 'destroy'])->name('reviews.destroy');

    // Support Management
    Route::get('/support', [SupportManagementController::class, 'index'])->name('support.index');
    Route::get('/support/{ticket}', [SupportManagementController::class, 'show'])->name('support.show');
    Route::put('/support/{ticket}/status', [SupportManagementController::class, 'updateStatus'])->name('support.update-status');
    Route::post('/support/{ticket}/assign', [SupportManagementController::class, 'assign'])->name('support.assign');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/bookings', [ReportController::class, 'bookings'])->name('reports.bookings');
    Route::get('/reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
    Route::get('/reports/top-tours', [ReportController::class, 'topTours'])->name('reports.top-tours');
    Route::get('/reports/customer-activity', [ReportController::class, 'customerActivity'])->name('reports.customer-activity');
});
