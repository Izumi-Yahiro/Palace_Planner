<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PalaceController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserController;

// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
Route::post('/change-password', [AuthController::class, 'changePassword'])->middleware('auth:sanctum');

// Test route
Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});



// Palace routes
Route::get('/palaces', [PalaceController::class, 'index']);
Route::get('/palaces/{id}', [PalaceController::class, 'show']);
Route::post('/palaces', [PalaceController::class, 'store'])->middleware('auth:sanctum');
Route::put('/palaces/{id}', [PalaceController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/palaces/{id}', [PalaceController::class, 'destroy'])->middleware('auth:sanctum');
Route::get('/palaces/{id}/calendar', [PalaceController::class, 'getCalendar'])->middleware('auth:sanctum');

// Menu routes
Route::get('/menus', [MenuController::class, 'index']);
Route::get('/menus/{id}', [MenuController::class, 'show']);
Route::post('/menus', [MenuController::class, 'store'])->middleware('auth:sanctum');
Route::put('/menus/{id}', [MenuController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/menus/{id}', [MenuController::class, 'destroy'])->middleware('auth:sanctum');

// Menu Item routes
Route::get('/menu-items', [MenuItemController::class, 'index']);
Route::get('/menu-items/{id}', [MenuItemController::class, 'show']);
Route::post('/menu-items', [MenuItemController::class, 'store'])->middleware('auth:sanctum');
Route::put('/menu-items/{id}', [MenuItemController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/menu-items/{id}', [MenuItemController::class, 'destroy'])->middleware('auth:sanctum');

// Booking routes
Route::get('/bookings', [BookingController::class, 'index'])->middleware('auth:sanctum');
Route::get('/bookings/{id}', [BookingController::class, 'show'])->middleware('auth:sanctum');
Route::post('/bookings', [BookingController::class, 'store'])->middleware('auth:sanctum');
Route::put('/bookings/{id}', [BookingController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->middleware('auth:sanctum');
Route::get('/bookings/calendar/{palace_id}', [BookingController::class, 'calendar'])->middleware('auth:sanctum');

// Admin booking routes (for admin to see all bookings)
Route::get('/admin/bookings', [BookingController::class, 'adminIndex'])->middleware('auth:sanctum');
Route::post('/admin/bookings', [BookingController::class, 'adminStore'])->middleware('auth:sanctum');
Route::put('/admin/bookings/{id}', [BookingController::class, 'adminUpdate'])->middleware('auth:sanctum');
Route::delete('/admin/bookings/{id}', [BookingController::class, 'adminDestroy'])->middleware('auth:sanctum');

// User Management (Admin only)
Route::get('/users', [UserController::class, 'index'])->middleware('auth:sanctum');
Route::post('/users', [UserController::class, 'store'])->middleware('auth:sanctum');
Route::get('/users/stats', [UserController::class, 'stats'])->middleware('auth:sanctum');
Route::get('/users/{id}', [UserController::class, 'show'])->middleware('auth:sanctum');
Route::put('/users/{id}', [UserController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->middleware('auth:sanctum'); 