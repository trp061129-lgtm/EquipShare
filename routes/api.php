<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EquipmentController as ApiEquipmentController;
use App\Http\Controllers\Api\ReservationController as ApiReservationController;
use App\Http\Controllers\Api\LoanController as ApiLoanController;
use App\Http\Controllers\Api\DevolutionController as ApiDevolutionController;
use App\Http\Controllers\Api\UnavailabilityController as ApiUnavailabilityController;
use App\Http\Controllers\Api\UserController as ApiUserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
*/

// Public resources - No authentication required
Route::get('/health', function () {
    return response()->json(['status' => 'OK', 'message' => 'EquipShare API is running']);
})->name('api.health');

// Equipment API (Public & Admin)
Route::get('/equipment', [ApiEquipmentController::class, 'index'])->name('api.equipment.index');
Route::get('/equipment/{equipment}', [ApiEquipmentController::class, 'show'])->name('api.equipment.show');
Route::post('/equipment', [ApiEquipmentController::class, 'store'])->middleware('auth:sanctum')->name('api.equipment.store');
Route::put('/equipment/{equipment}', [ApiEquipmentController::class, 'update'])->middleware('auth:sanctum')->name('api.equipment.update');
Route::delete('/equipment/{equipment}', [ApiEquipmentController::class, 'destroy'])->middleware('auth:sanctum')->name('api.equipment.destroy');

// User API - Public registration/login only
Route::post('/login', [App\Http\Controllers\AuthController::class, 'loginApi'])->name('api.login');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'registerApi'])->name('api.register');
Route::get('/user/profile', function(Request $request) {
    return response()->json($request->user());
})->middleware('auth:sanctum')->name('api.user.profile');

// Protected API routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    
    // User Management
    Route::get('/users', [ApiUserController::class, 'index'])->name('api.users.index');
    Route::get('/users/{user}', [ApiUserController::class, 'show'])->name('api.users.show');
    Route::post('/users', [ApiUserController::class, 'store'])->middleware('auth:sanctum')->name('api.users.store');
    Route::put('/users/{user}', [ApiUserController::class, 'update'])->middleware('auth:sanctum')->name('api.users.update');
    Route::delete('/users/{user}', [ApiUserController::class, 'destroy'])->middleware('auth:sanctum')->name('api.users.destroy');
    
    // Reservation API
    Route::get('/reservations', [ApiReservationController::class, 'index'])->name('api.reservations.index');
    Route::get('/reservations/{reservation}', [ApiReservationController::class, 'show'])->name('api.reservations.show');
    Route::post('/reservations', [ApiReservationController::class, 'store'])->middleware('auth:sanctum')->name('api.reservations.store');
    Route::put('/reservations/{reservation}', [ApiReservationController::class, 'update'])->middleware('auth:sanctum')->name('api.reservations.update');
    Route::delete('/reservations/{reservation}', [ApiReservationController::class, 'destroy'])->middleware('auth:sanctum')->name('api.reservations.destroy');
    
    // Loan API
    Route::get('/loans', [ApiLoanController::class, 'index'])->name('api.loans.index');
    Route::get('/loans/{loan}', [ApiLoanController::class, 'show'])->name('api.loans.show');
    Route::post('/loans', [ApiLoanController::class, 'store'])->middleware('auth:sanctum')->name('api.loans.store');
    Route::put('/loans/{loan}', [ApiLoanController::class, 'update'])->middleware('auth:sanctum')->name('api.loans.update');
    Route::delete('/loans/{loan}', [ApiLoanController::class, 'destroy'])->middleware('auth:sanctum')->name('api.loans.destroy');
    
    // Devolution API
    Route::get('/devolutions', [ApiDevolutionController::class, 'index'])->name('api.devolutions.index');
    Route::get('/devolutions/{devolution}', [ApiDevolutionController::class, 'show'])->name('api.devolutions.show');
    Route::post('/devolutions', [ApiDevolutionController::class, 'store'])->middleware('auth:sanctum')->name('api.devolutions.store');
    Route::put('/devolutions/{devolution}', [ApiDevolutionController::class, 'update'])->middleware('auth:sanctum')->name('api.devolutions.update');
    Route::delete('/devolutions/{devolution}', [ApiDevolutionController::class, 'destroy'])->middleware('auth:sanctum')->name('api.devolutions.destroy');
    
    // Unavailability API
    Route::get('/unavailabilities', [ApiUnavailabilityController::class, 'index'])->name('api.unavailabilities.index');
    Route::get('/unavailabilities/{unavailability}', [ApiUnavailabilityController::class, 'show'])->name('api.unavailabilities.show');
    Route::post('/unavailabilities', [ApiUnavailabilityController::class, 'store'])->middleware('auth:sanctum')->name('api.unavailabilities.store');
    Route::put('/unavailabilities/{unavailability}', [ApiUnavailabilityController::class, 'update'])->middleware('auth:sanctum')->name('api.unavailabilities.update');
    Route::delete('/unavailabilities/{unavailability}', [ApiUnavailabilityController::class, 'destroy'])->middleware('auth:sanctum')->name('api.unavailabilities.destroy');
});

// Dashboard statistics API (Admin only)
Route::get('/dashboard/stats', function(Request $request) {
    return response()->json([
        'total_equipment' => \App\Models\Equipment::count(),
        'available_equipment' => \App\Models\Equipment::where('status', 'available')->count(),
        'active_loans' => \App\Models\Loan::where('status', 'active')->count(),
        'pending_reservations' => \App\Models\Reservation::where('status', 'pending')->count(),
    ]);
})->middleware(['auth:sanctum', 'admin'])->name('api.dashboard.stats');
