<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthWebController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentWebController;
use App\Http\Controllers\NotificationWebController;
use App\Http\Controllers\AuditLogWebController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\TrackingWebController;
use App\Http\Controllers\PickupWebController;

/*
|--------------------------------------------------------------------------
| Web Routes for CargoTrace
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Alias /home ke dashboard
Route::get('/home', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

// Database Setup / Migration Helper for Vercel Serverless
Route::get('/setup-db', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate:fresh', [
            '--force' => true,
            '--seed' => true,
        ]);
        $output = \Illuminate\Support\Facades\Artisan::output();

        return response()->json([
            'status' => 'success',
            'message' => 'Database tables recreated and seeded with all accounts successfully!',
            'output' => $output,
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ], 500);
    }
});

// Language Switcher (no auth required)
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// Authentication (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthWebController::class, 'login']);
    Route::get('/register', [AuthWebController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthWebController::class, 'register']);
});

Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Web Routes (All Authenticated Roles)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipments & Tracking
    Route::get('/shipments', [ShipmentWebController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentWebController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [ShipmentWebController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{id}', [ShipmentWebController::class, 'show'])->name('shipments.show');
    Route::post('/shipments/{id}/cancel', [ShipmentWebController::class, 'cancel'])->name('shipments.cancel');
    Route::get('/tracking', [TrackingWebController::class, 'index'])->name('tracking.index');

    // Customer Pickup & Multi-Phase Shipping Flow
    Route::get('/pickup/create', [PickupWebController::class, 'create'])->name('pickup.create');
    Route::post('/pickup', [PickupWebController::class, 'store'])->name('pickup.store');
    Route::get('/pickup/{id}/payment', [PickupWebController::class, 'payment'])->name('pickup.payment');
    Route::post('/pickup/{id}/pay-phase1', [PickupWebController::class, 'payPhase1'])->name('pickup.payPhase1');
    Route::post('/pickup/{id}/pay-phase2', [PickupWebController::class, 'payPhase2'])->name('pickup.payPhase2');

    // Notifications
    Route::get('/notifications', [NotificationWebController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationWebController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationWebController::class, 'markAllAsRead'])->name('notifications.markAllRead');

    // Operator & Admin Actions (Protected by RoleMiddleware)
    Route::middleware('role:admin,operator')->group(function () {
        Route::post('/shipments/{id}/status', [ShipmentWebController::class, 'updateStatus'])->name('shipments.updateStatus');
        Route::post('/shipments/{id}/tracking', [ShipmentWebController::class, 'addTracking'])->name('shipments.addTracking');
        Route::post('/shipments/{id}/exceptions', [ShipmentWebController::class, 'addException'])->name('shipments.addException');
        Route::post('/exceptions/{id}/resolve', [ShipmentWebController::class, 'resolveException'])->name('exceptions.resolve');

        // Fleet dispatch & hub reception
        Route::get('/operator/queue', [PickupWebController::class, 'operatorQueue'])->name('operator.queue');
        Route::post('/pickup/{id}/dispatch-courier', [PickupWebController::class, 'dispatchCourier'])->name('pickup.dispatchCourier');
        Route::post('/pickup/{id}/confirm-hub', [PickupWebController::class, 'confirmArrivedHub'])->name('pickup.confirmArrivedHub');
        Route::post('/shipments/{id}/assign-vessel', [PickupWebController::class, 'assignVessel'])->name('pickup.assignVessel');
    });

    // Administrator Only Actions (Audit Logs & Finance)
    Route::middleware('role:admin')->group(function () {
        Route::get('/audit-logs', [AuditLogWebController::class, 'index'])->name('audit_logs.index');
        Route::get('/admin/finance', [PickupWebController::class, 'financialReport'])->name('admin.finance');
    });
});
