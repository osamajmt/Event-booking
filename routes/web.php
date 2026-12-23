<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/seats/{seat}/hold', [BookingController::class, 'hold'])->middleware('throttle:booking')->name('seats.hold');
    Route::get('/bookings/{booking}/pay', [BookingController::class, 'showPayment'])->name('bookings.pay');
    Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay'])->middleware('throttle:booking');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
});

// Protected on the server: typing the URL as a normal user gives 403.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [Admin\DashboardController::class, 'bookings'])->name('bookings');
    Route::get('/payments', [Admin\DashboardController::class, 'payments'])->name('payments');
    Route::resource('events', Admin\EventController::class)->except('show');
});
