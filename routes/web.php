<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DevolutionController;
use App\Http\Controllers\UnavailabilityController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyAreaController;

// Página Inicial Pública
Route::get('/', [HomeController::class, 'index'])->name('home');

// Rotas de Login, Logout e Registrar
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Limitado a 5 tentativas por minuto, contra tentativas de adivinhar a palavra-passe
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Verificação em dois passos (2FA) - limitada a poucas tentativas por minuto
Route::get('/two-factor', [AuthController::class, 'showTwoFactorForm'])->name('two-factor.show');
Route::post('/two-factor', [AuthController::class, 'verifyTwoFactor'])->middleware('throttle:5,1')->name('two-factor.verify');
Route::post('/two-factor/resend', [AuthController::class, 'resendTwoFactor'])->middleware('throttle:3,1')->name('two-factor.resend');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Catálogo de equipamentos: público (para reservar é preciso iniciar sessão)
Route::get('equipment', [EquipmentController::class, 'index'])->name('equipment.index');
// whereNumber evita que 'equipment/create' seja apanhado por esta rota
Route::get('equipment/{equipment}', [EquipmentController::class, 'show'])->whereNumber('equipment')->name('equipment.show');

Route::middleware(['auth'])->group(function () {
    // Terminar Sessão
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Área pessoal: reservas, empréstimos e alertas de devolução do próprio utilizador
    Route::get('/my-area', [MyAreaController::class, 'index'])->name('my-area');

    // Editar Perfil
    Route::get('users/{user}/profile', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');

    // Gestão de Reservas (utilizadores criam e consultam as suas)
    Route::get('reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservation', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('reservations', [ReservationController::class, 'store'])->name('reservations.store');
});

// Grupo protegido apenas para Administradores
Route::middleware(['auth', 'can:access-admin'])->group(function () {

    // Dashboard geral
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- Gestão Avançada de Equipamentos (Criar, Editar, Apagar) ---
    Route::get('equipment/create', [EquipmentController::class, 'create'])->name('equipment.create');
    Route::get('equipment/{equipment}/edit', [EquipmentController::class, 'edit'])->name('equipment.edit');
    Route::post('equipment', [EquipmentController::class, 'store'])->name('equipment.store');
    Route::put('equipment/{equipment}', [EquipmentController::class, 'update'])->name('equipment.update');
    Route::delete('equipment/{equipment}', [EquipmentController::class, 'destroy'])->name('equipment.destroy');

    // --- Aprovação de Reservas (Aceitar e Rejeitar via POST) ---
    Route::post('reservations/{reservation}/accepted', [ReservationController::class, 'accept'])->name('reservations.accept');
    Route::post('reservations/{reservation}/rejected', [ReservationController::class, 'reject'])->name('reservations.reject');
    Route::post('reservations/{reservation}/canceled', [ReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::post('reservations/{reservation}/loan', [ReservationController::class, 'convertToLoan'])->name('reservations.convert');

    // --- Empréstimos (Loans) ---
    Route::get('loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('loan', [LoanController::class, 'create'])->name('loans.create');
    Route::post('loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
    Route::get('loans/{loan}/edit', [LoanController::class, 'edit'])->name('loans.edit');
    Route::post('loans/{loan}/update', [LoanController::class, 'update'])->name('loans.update');
    Route::post('loans/{loan}/destroy', [LoanController::class, 'destroy'])->name('loans.destroy');

    // --- Utilizadores (Users) ---
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('user', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

});

// Grupo para Administradores e Gestores/Técnicos (devoluções e manutenção)
Route::middleware(['auth', 'can:manage-maintenance'])->group(function () {

    // --- Devoluções (Devolutions) ---
    Route::get('devolutions', [DevolutionController::class, 'index'])->name('devolutions.index');
    Route::get('devolutions/create', [DevolutionController::class, 'create'])->name('devolutions.create');
    Route::post('devolutions', [DevolutionController::class, 'store'])->name('devolutions.store');
    Route::get('devolutions/{devolution}', [DevolutionController::class, 'show'])->name('devolutions.show');
    Route::get('devolutions/{devolution}/edit', [DevolutionController::class, 'edit'])->name('devolutions.edit');
    Route::put('devolutions/{devolution}', [DevolutionController::class, 'update'])->name('devolutions.update');
    Route::delete('devolutions/{devolution}', [DevolutionController::class, 'destroy'])->name('devolutions.destroy');

    // --- Manutenção / Indisponibilidades (Unavailabilities) ---
    Route::get('unavailabilities', [UnavailabilityController::class, 'index'])->name('unavailabilities.index');
    Route::get('unavailabilities/create', [UnavailabilityController::class, 'create'])->name('unavailabilities.create');
    Route::post('unavailabilities', [UnavailabilityController::class, 'store'])->name('unavailabilities.store');
    Route::get('unavailabilities/{unavailability}', [UnavailabilityController::class, 'show'])->name('unavailabilities.show');
    Route::get('unavailabilities/{unavailability}/edit', [UnavailabilityController::class, 'edit'])->name('unavailabilities.edit');
    Route::put('unavailabilities/{unavailability}', [UnavailabilityController::class, 'update'])->name('unavailabilities.update');
    Route::delete('unavailabilities/{unavailability}', [UnavailabilityController::class, 'destroy'])->name('unavailabilities.destroy');

});
