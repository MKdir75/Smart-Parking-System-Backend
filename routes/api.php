<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParkingSlotController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;

// 🔐 Authentication routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/me', [AuthController::class, 'me'])->middleware('jwt.auth');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('jwt.auth');
});

// 🛡️ Protected routes (JWT + Role required)

// 🚗 Parking Slot routes → শুধুমাত্র admin
Route::middleware(['jwt.auth','role:admin'])->group(function () {
    Route::get('/slots', [ParkingSlotController::class, 'index']);
    Route::post('/slots', [ParkingSlotController::class, 'store']);
});

// 📅 Booking routes → শুধুমাত্র user/patient
Route::middleware(['jwt.auth','role:user'])->group(function () {
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
});

// 💳 Payment routes → শুধুমাত্র accountant
Route::middleware(['jwt.auth','role:accountant'])->group(function () {
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::post('/payments', [PaymentController::class, 'store']);
});

// 👑 Admin routes → শুধুমাত্র admin
Route::middleware(['jwt.auth','role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
});
