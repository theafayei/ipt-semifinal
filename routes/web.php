<?php

use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Admin routes ──────────────────────────────────────────────────────────
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

        // Rooms
        Route::resource('rooms', RoomController::class);

        // Reservations
        Route::get('reservations', [ReservationController::class, 'adminIndex'])
             ->name('reservations.index');
        Route::get('reservations/create', [ReservationController::class, 'adminCreate'])
             ->name('reservations.adminCreate');
        Route::post('reservations', [ReservationController::class, 'adminStore'])
             ->name('reservations.adminStore');
        Route::get('reservations/{reservation}', [ReservationController::class, 'show'])
             ->name('reservations.show');
        Route::patch('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])
             ->name('reservations.cancel');

        // Reports
        Route::get('reports', [PdfController::class, 'reportIndex'])->name('reports');
        Route::get('reports/pdf', [PdfController::class, 'monthlySummary'])->name('reports.pdf');

        // PDF stream (open in browser)
        Route::get('reservations/{reservation}/pdf', [PdfController::class, 'bookingSlipStream'])
             ->name('reservations.pdfStream');
    });

    // ── Client routes ─────────────────────────────────────────────────────────
    Route::get('rooms', [RoomController::class, 'clientIndex'])->name('rooms.browse');
    Route::get('reserve/{room}', [ReservationController::class, 'create'])
         ->name('reservations.create');
    Route::post('reserve', [ReservationController::class, 'store'])
         ->name('reservations.store');
    Route::get('my-bookings', [ReservationController::class, 'clientIndex'])
         ->name('reservations.my');
    Route::get('my-bookings/{reservation}/pdf', [PdfController::class, 'bookingSlip'])
         ->name('reservations.pdf');
    Route::patch('my-bookings/{reservation}/cancel', [ReservationController::class, 'clientCancel'])
         ->name('reservations.clientCancel');
});

require __DIR__.'/auth.php';