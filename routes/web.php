<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\LandingController::class, 'index'])->name('landing');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// POS Routes
Route::prefix('pos')->middleware(['auth', 'role_or:admin,receptionist'])->group(function () {
    Route::get('/', [\App\Http\Controllers\PosController::class, 'dashboard'])->name('pos.dashboard');
    Route::get('/dashboard-data', [\App\Http\Controllers\PosController::class, 'dashboardData'])->name('pos.dashboard-data');

    // Shift Management
    Route::get('/shift', [\App\Http\Controllers\PosShiftController::class, 'index'])->name('pos.shift');
    Route::post('/shift/open', [\App\Http\Controllers\PosShiftController::class, 'open'])->name('pos.shift.open');
    Route::post('/shift/close', [\App\Http\Controllers\PosShiftController::class, 'close'])->name('pos.shift.close');

    // Sessions
    Route::get('/sessions/create', [\App\Http\Controllers\PosSessionController::class, 'create'])->name('pos.sessions.create');
    Route::post('/sessions', [\App\Http\Controllers\PosSessionController::class, 'store'])->name('pos.sessions.store');
    Route::get('/sessions/{session}', [\App\Http\Controllers\PosSessionController::class, 'show'])->name('pos.sessions.show');
    Route::get('/sessions/{session}/billing-data', [\App\Http\Controllers\PosSessionController::class, 'billingData'])->name('pos.sessions.billing-data');
    Route::post('/sessions/{session}/change-room', [\App\Http\Controllers\PosSessionController::class, 'changeRoom'])->name('pos.sessions.change-room');

    // Checkout
    Route::get('/sessions/{session}/checkout', [\App\Http\Controllers\PosCheckoutController::class, 'show'])->name('pos.sessions.checkout');
    Route::post('/sessions/{session}/checkout', [\App\Http\Controllers\PosCheckoutController::class, 'process'])->name('pos.sessions.checkout.process');
    Route::post('/sessions/{session}/validate-coupon', [\App\Http\Controllers\PosCheckoutController::class, 'validateCoupon'])->name('pos.sessions.checkout.validate-coupon');
    Route::get('/sessions/{session}/done', [\App\Http\Controllers\PosCheckoutController::class, 'done'])->name('pos.sessions.done');

    // Orders
    Route::get('/sessions/{session}/products', [\App\Http\Controllers\PosOrderController::class, 'create'])->name('pos.orders.create');
    Route::post('/sessions/{session}/products', [\App\Http\Controllers\PosOrderController::class, 'store'])->name('pos.orders.store');

    // Guest Exit
    Route::get('/sessions/{session}/guests/{guest}/exit', [\App\Http\Controllers\PosGuestController::class, 'exitForm'])->name('pos.guests.exit');
    Route::post('/sessions/{session}/guests/{guest}/exit', [\App\Http\Controllers\PosGuestController::class, 'processExit'])->name('pos.guests.process-exit');

    // Discounts
    Route::post('/sessions/{session}/discounts', [\App\Http\Controllers\PosDiscountController::class, 'store'])->name('pos.discounts.store');

    // Bookings
    Route::get('/bookings', [\App\Http\Controllers\PosBookingController::class, 'index'])->name('pos.bookings');
    Route::post('/bookings/{booking}/confirm', [\App\Http\Controllers\PosBookingController::class, 'confirm'])->name('pos.bookings.confirm');
    Route::post('/bookings/{booking}/reject', [\App\Http\Controllers\PosBookingController::class, 'reject'])->name('pos.bookings.reject');
    Route::post('/bookings/{booking}/cancel', [\App\Http\Controllers\PosBookingController::class, 'cancel'])->name('pos.bookings.cancel');
    Route::post('/bookings/{booking}/send-confirmation', [\App\Http\Controllers\PosBookingController::class, 'sendConfirmation'])->name('pos.bookings.send-confirmation');

    // Search & Customers
    Route::post('/search', [\App\Http\Controllers\PosCustomerController::class, 'search'])->name('pos.search');
    Route::get('/customers/{customer}/card', [\App\Http\Controllers\PosCustomerController::class, 'card'])->name('pos.customers.card');
    Route::post('/customers/quick-create', [\App\Http\Controllers\PosCustomerController::class, 'quickCreate'])->name('pos.customers.quick-create');
    Route::get('/customers/{customer}', [\App\Http\Controllers\CustomerController::class, 'show'])->name('pos.customers.show');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', function () { return "Admin Dashboard"; })->name('admin.dashboard');
    Route::get('/customers/{customer}', [\App\Http\Controllers\CustomerController::class, 'show'])->name('admin.customers.show');

    // CRUDs
    Route::resource('rooms', \App\Http\Controllers\AdminRoomController::class)->names('admin.rooms');
    Route::post('rooms/{id}/restore', [\App\Http\Controllers\AdminRoomController::class, 'restore'])->name('admin.rooms.restore');

    Route::resource('products', \App\Http\Controllers\AdminProductController::class)->names('admin.products');
    Route::post('products/{product}/adjust-stock', [\App\Http\Controllers\AdminProductController::class, 'adjustStock'])->name('admin.products.adjust-stock');
    Route::post('products/{product}/record-waste', [\App\Http\Controllers\AdminProductController::class, 'recordWaste'])->name('admin.products.record-waste');

    Route::resource('product-categories', \App\Http\Controllers\AdminProductCategoryController::class)->names('admin.product-categories');

    Route::resource('staff', \App\Http\Controllers\AdminStaffController::class)->names('admin.staff');
    Route::post('staff/{id}/restore', [\App\Http\Controllers\AdminStaffController::class, 'restore'])->name('admin.staff.restore');
    Route::post('staff/{staff}/update-pin', [\App\Http\Controllers\AdminStaffController::class, 'updatePin'])->name('admin.staff.update-pin');

    // Admin Shift Management
    Route::get('/shifts', [\App\Http\Controllers\AdminShiftController::class, 'index'])->name('admin.shifts');
    Route::get('/shifts/{shift}', [\App\Http\Controllers\AdminShiftController::class, 'show'])->name('admin.shifts.show');
    Route::post('/shifts/{shift}/force-close', [\App\Http\Controllers\AdminShiftController::class, 'forceClose'])->name('admin.shifts.force-close');

    // Purchasing & Expenses
    Route::resource('purchases', \App\Http\Controllers\AdminPurchaseController::class)->names('admin.purchases')->except(['edit', 'update']);
    Route::get('purchases/{purchase}/receipt', [\App\Http\Controllers\AdminPurchaseController::class, 'viewReceipt'])->name('admin.purchases.receipt');
    Route::resource('expense-categories', \App\Http\Controllers\AdminExpenseCategoryController::class)->names('admin.expense-categories');

    // Audit Logs
    Route::get('/audit-logs', [\App\Http\Controllers\AdminAuditLogController::class, 'index'])->name('admin.audit-logs');
    Route::get('/audit-logs/export', [\App\Http\Controllers\AdminAuditLogController::class, 'exportCsv'])->name('admin.audit.export');

    // Reports
    Route::get('/reports/revenue', [\App\Http\Controllers\AdminReportController::class, 'revenue'])->name('admin.reports.revenue');
    Route::get('/reports/profit-loss', [\App\Http\Controllers\AdminReportController::class, 'profitLoss'])->name('admin.reports.profit-loss');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\AdminSettingsController::class, 'index'])->name('admin.settings');
    Route::post('/settings', [\App\Http\Controllers\AdminSettingsController::class, 'update'])->name('admin.settings.update');
});

// Shared Customer AJAX routes
Route::middleware('auth')->group(function () {
    Route::post('/customers/{customer}/notes', [\App\Http\Controllers\CustomerController::class, 'updateNotes'])->name('customers.update-notes');
    Route::post('/customers/{customer}/toggle-membership', [\App\Http\Controllers\CustomerController::class, 'toggleMembership'])->name('customers.toggle-membership');
    Route::post('/admin/customers/{customer}/adjust-points', [\App\Http\Controllers\CustomerController::class, 'adjustPoints'])->name('admin.customers.adjust-points')->middleware('role:admin');
});

// Public Routes
Route::get('/book/{room?}', [\App\Http\Controllers\BookingController::class, 'create'])->name('booking.form');
Route::post('/book', [\App\Http\Controllers\BookingController::class, 'store'])->name('booking.store');
Route::get('/book/confirmation/{booking}', [\App\Http\Controllers\BookingController::class, 'confirmation'])->name('booking.confirmation');

Route::get('/feedback/{token}', [\App\Http\Controllers\FeedbackController::class, 'show'])->name('feedback.show');
Route::post('/feedback/{token}', [\App\Http\Controllers\FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/qr/{qr_key}.png', [\App\Http\Controllers\QrController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('qr.show');

require __DIR__.'/auth.php';
