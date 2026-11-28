<?php

use App\Models\Role;
use App\Http\Controllers\Auth\EmployeeLoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;

// Pantalla pública de rastreo de pedidos (Vue 3)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Autenticación exclusiva para empleados (SIN registro público)
Route::middleware('guest')->group(function () {
    Route::get('/login', [EmployeeLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [EmployeeLoginController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [EmployeeLoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel Administrativo (Solo empleados activos: Admin, Editor, Collaborator)
Route::middleware(['auth', 'role:'.implode(',', Role::STAFF)])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/modules/smart-print', [DashboardController::class, 'smartPrint'])
        ->middleware('role:'.implode(',', Role::SALES))
        ->name('modules.smart-print');

    Route::get('/modules/inventory', [DashboardController::class, 'inventory'])
        ->middleware('role:'.implode(',', Role::INVENTORY))
        ->name('modules.inventory');

    Route::get('/modules/approvals', [DashboardController::class, 'approvals'])
        ->middleware('role:'.Role::ADMIN)
        ->name('modules.approvals');
});

// Gestión de Usuarios (EXCLUSIVO para Admin)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:'.Role::ADMIN])
    ->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle');
    });