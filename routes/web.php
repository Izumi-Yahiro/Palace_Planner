<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PalaceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserController;

// Redirect root to React app
Route::get('/', function () {
    return redirect('http://localhost:5175');
});

// Admin login page
Route::get('/login', function () {
    return view('admin.login');
});

// Simple admin dashboard route
Route::get('/admin', function () {
    return view('admin.dashboard');
});

// API routes for admin dashboard
Route::get('/admin/api/stats', [UserController::class, 'stats']);
Route::get('/admin/api/palaces', [PalaceController::class, 'index']);
Route::get('/admin/api/bookings', [BookingController::class, 'adminIndex']);
