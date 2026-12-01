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
| As permissões seguem as mesmas regras da interface web:
| - access-admin: apenas Administradores
| - manage-maintenance: Administradores e Gestores/Técnicos
|
*/

// Public resources - No authentication required
Route::get('/health', function () {
    return response()->json(['status' => 'OK', 'message' => 'EquipShare API is running']);
})->name('api.health');

// Equipment API - consulta pública
Route::get('/equipment', [ApiEquipmentController::class, 'index'])->name('api.equipment.index');
Route::get('/equipment/{equipment}', [ApiEquipmentController::class, 'show'])->name('api.equipment.show');

// User API - Public registration/login only
// Limitado a 5 tentativas por minuto (protege também o código 2FA)
Route::post('/login', [App\Http\Controllers\AuthController::class, 'loginApi'])->middleware('throttle:5,1')->name('api.login');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'registerApi'])->name('api.register');

// Protected API routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user/profile', function(Request $request) {
        return new \App\Http\Resources\UserResource($request->user());
    })->name('api.user.profile');

    // Qualquer utilizador autenticado edita o próprio perfil (o controller verifica)
    Route::put('/users/{user}', [ApiUserController::class, 'update'])->name('api.users.update');

    // Reservas: cada utilizador vê e cria as suas (o controller filtra)
    Route::get('/reservations', [ApiReservationController::class, 'index'])->name('api.reservations.index');
    Route::get('/reservations/{reservation}', [ApiReservationController::class, 'show'])->name('api.reservations.show');
    Route::post('/reservations', [ApiReservationController::class, 'store'])->name('api.reservations.store');

    // --- Apenas Administradores ---
    Route::middleware('can:access-admin')->group(function () {

        // Equipment Management
        Route::post('/equipment', [ApiEquipmentController::class, 'store'])->name('api.equipment.store');
        Route::put('/equipment/{equipment}', [ApiEquipmentController::class, 'update'])->name('api.equipment.update');
        Route::delete('/equipment/{equipment}', [ApiEquipmentController::class, 'destroy'])->name('api.equipment.destroy');

        // User Management
        Route::get('/users', [ApiUserController::class, 'index'])->name('api.users.index');
        Route::get('/users/{user}', [ApiUserController::class, 'show'])->name('api.users.show');
        Route::post('/users', [ApiUserController::class, 'store'])->name('api.users.store');
        Route::delete('/users/{user}', [ApiUserController::class, 'destroy'])->name('api.users.destroy');

        // Reservation Management
        Route::put('/reservations/{reservation}', [ApiReservationController::class, 'update'])->name('api.reservations.update');
        Route::delete('/reservations/{reservation}', [ApiReservationController::class, 'destroy'])->name('api.reservations.destroy');

        // Loan API
        Route::get('/loans', [ApiLoanController::class, 'index'])->name('api.loans.index');
        Route::get('/loans/{loan}', [ApiLoanController::class, 'show'])->name('api.loans.show');
        Route::post('/loans', [ApiLoanController::class, 'store'])->name('api.loans.store');
        Route::put('/loans/{loan}', [ApiLoanController::class, 'update'])->name('api.loans.update');
        Route::delete('/loans/{loan}', [ApiLoanController::class, 'destroy'])->name('api.loans.destroy');

        // Dashboard statistics
        Route::get('/dashboard/stats', function () {
            return response()->json([
                'total_equipment' => \App\Models\Equipment::count(),
                'available_equipment' => \App\Models\Equipment::where('status', 'available')->count(),
                'active_loans' => \App\Models\Loan::where('status', 'active')->count(),
                'pending_reservations' => \App\Models\Reservation::where('status', 'pending')->count(),
            ]);
        })->name('api.dashboard.stats');
    });

    // --- Administradores e Gestores/Técnicos ---
    Route::middleware('can:manage-maintenance')->group(function () {

        // Devolution API
        Route::get('/devolutions', [ApiDevolutionController::class, 'index'])->name('api.devolutions.index');
        Route::get('/devolutions/{devolution}', [ApiDevolutionController::class, 'show'])->name('api.devolutions.show');
        Route::post('/devolutions', [ApiDevolutionController::class, 'store'])->name('api.devolutions.store');
        Route::put('/devolutions/{devolution}', [ApiDevolutionController::class, 'update'])->name('api.devolutions.update');
        Route::delete('/devolutions/{devolution}', [ApiDevolutionController::class, 'destroy'])->name('api.devolutions.destroy');

        // Unavailability API
        Route::get('/unavailabilities', [ApiUnavailabilityController::class, 'index'])->name('api.unavailabilities.index');
        Route::get('/unavailabilities/{unavailability}', [ApiUnavailabilityController::class, 'show'])->name('api.unavailabilities.show');
        Route::post('/unavailabilities', [ApiUnavailabilityController::class, 'store'])->name('api.unavailabilities.store');
        Route::put('/unavailabilities/{unavailability}', [ApiUnavailabilityController::class, 'update'])->name('api.unavailabilities.update');
        Route::delete('/unavailabilities/{unavailability}', [ApiUnavailabilityController::class, 'destroy'])->name('api.unavailabilities.destroy');
    });
});
