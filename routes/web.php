<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\BarberController;
use App\Http\Controllers\Admin\ServiceController; 
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Customer\ReservationController as CustomerReservationController;


// -----------------------------
// Landing + unified auth
// -----------------------------
Route::get('/', function () {
    if (Auth::guard('web')->check()) {
        return redirect()->route('customer.dashboard');
    }

    return view('welcome');
})->name('home');

// -----------------------------
// Unified auth (admin + customer)
// -----------------------------
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/customer/dashboard', [CustomerReservationController::class, 'index'])
        ->name('customer.dashboard');

    Route::post('/customer/reservations', [CustomerReservationController::class, 'store'])
        ->name('customer.reservations.store');

    Route::post('/customer/settings', [CustomerReservationController::class, 'updateSettings'])
        ->name('customer.settings.update');
});

// Keep admin-specific route names pointing to the shared auth flow
Route::redirect('/admin/login', '/login')
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.submit');

// -----------------------------
// Protected admin area
// -----------------------------
Route::middleware('auth:admin')->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminAuthController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/admin/reports/transactions', [ReportController::class, 'transactionHistory'])
        ->name('admin.reports.transactions');

    // Logout
    Route::get('/admin/logout', [AuthController::class, 'logout'])
        ->name('admin.logout');

    // Reservations (schedule page you already have)
    Route::get('/admin/reservations', [ReservationController::class, 'index'])
        ->name('admin.reservations.index');

    Route::post('/admin/reservations', [ReservationController::class, 'store'])
        ->name('admin.reservations.store');

    // ─────────────────────────
    // BARBERS – FULL CRUD
    // ─────────────────────────
    Route::get('/admin/barbers', [BarberController::class, 'index'])
        ->name('admin.barbers.index');

    Route::post('/admin/barbers', [BarberController::class, 'store'])
        ->name('admin.barbers.store');

    Route::get('/admin/barbers/{barber}', [BarberController::class, 'show'])
        ->name('admin.barbers.show');

    Route::put('/admin/barbers/{barber}', [BarberController::class, 'update'])
        ->name('admin.barbers.update');

    Route::delete('/admin/barbers/{barber}', [BarberController::class, 'destroy'])
        ->name('admin.barbers.destroy');

    // Status update endpoint
    Route::post('/admin/barbers/{id}/status', [BarberController::class, 'updateStatus'])
        ->name('admin.barbers.updateStatus');

    Route::post('/admin/barbers/{barber}/status', [BarberController::class, 'updateStatus'])
        ->name('admin.barbers.updateStatus');


    // ─────────────────────────
    // SERVICES – single index page + modal
    // ─────────────────────────
    Route::resource('services', ServiceController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->names('admin.services');

     // ─────────────────────────
    // POS – POINT OF SALE
    // ─────────────────────────

    Route::get('/admin/pos', [PosController::class, 'index'])
        ->name('admin.pos.index');

    // Walk-in created from "Add Walk-In" modal
    Route::post('/admin/pos/walkin', [PosController::class, 'storeWalkIn'])
        ->name('admin.pos.walkin.store');

    // Start service (waiting → in_progress)
    Route::post('/admin/pos/{order}/start', [PosController::class, 'startService'])
        ->name('admin.pos.start');

    // Complete service (in_progress → completed)
    Route::post('/admin/pos/{order}/complete', [PosController::class, 'completeService'])
        ->name('admin.pos.complete');

    // Pay (completed → paid)
    Route::post('/admin/pos/{order}/pay', [PosController::class, 'pay'])
        ->name('admin.pos.pay');

    // Optional cancel
    Route::post('/admin/pos/{order}/cancel', [PosController::class, 'cancel'])
        ->name('admin.pos.cancel');
    
    //create a POS order from an existing reservation
    Route::post('/admin/pos/from-reservation/{reservation}', [PosController::class, 'createFromReservation'])
        ->name('admin.pos.from_reservation');

    Route::post('/admin/pos/confirm-payment', [PosController::class, 'pay'])
        ->name('admin.pos.confirm-payment');
    
    Route::post('/pos/start-service/{order}', [PosController::class, 'startService']) 
        ->name('admin.pos.start-service');

    Route::post('/pos/complete-service/{order}', [PosController::class, 'completeService'])
        ->name('admin.pos.complete-service');


});
