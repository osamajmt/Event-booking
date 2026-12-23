<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\EventController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{event}', [EventController::class, 'show']);
Route::get('/get/events', [EventController::class, 'index']); // path as written in the requirements

Route::middleware('api.token')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/bookings', [BookingController::class, 'index']);

    Route::middleware('throttle:booking')->group(function () {
        Route::post('/bookings', [BookingController::class, 'store']);
        Route::post('/post/bookings', [BookingController::class, 'store']); // path as written in the requirements
        Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay']);
    });
});
