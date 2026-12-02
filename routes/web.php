<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\EmployeeLoginController;
use App\Http\Controllers\OrderLifecycleController;
use App\Http\Controllers\PublicOrderTrackingController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

// Pantalla pública de inicio (Fase 1)
Route::get('/', [PublicOrderTrackingController::class, 'index'])
    ->middleware('throttle:30,1,public-tracking-web:')
    ->name('home');

// Pantalla pública de rastreo de pedidos (Activity 12 + Activity 15)
Route::get('/track', [PublicOrderTrackingController::class, 'index'])
    ->middleware('throttle:30,1,public-tracking-web:')
    ->name('orders.track');

// Autenticación exclusiva para empleados (SIN registro público)
Route::middleware('guest')->group(function () {
    Route::get('/login', [EmployeeLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [EmployeeLoginController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [EmployeeLoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel Administrativo (Solo empleados activos: Admin, Editor, Collaborator)
Route::middleware(['auth', 'role:' . implode(',', Role::STAFF)])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Redirige la ruta anterior de smart-print al módulo completo de órdenes
    Route::get('/modules/smart-print', fn () => redirect()->route('orders.index'))
        ->middleware('role:' . implode(',', Role::SALES))
        ->name('modules.smart-print');

    Route::get('/modules/inventory', [DashboardController::class, 'inventory'])
        ->middleware('role:' . implode(',', Role::INVENTORY))
        ->name('modules.inventory');

    Route::get('/modules/approvals', [DashboardController::class, 'approvals'])
        ->middleware('role:' . Role::ADMIN)
        ->name('modules.approvals');

    // Activity 15: Ciclo de Vida de Órdenes (Admin, Editor y Collaborator)
    // Va ARRIBA del grupo /orders para que /orders/lifecycle no choque con /orders/{order}
    Route::get('/orders/lifecycle', [OrderLifecycleController::class, 'index'])
        ->name('orders.lifecycle');
    Route::patch('/orders/{order}/advance', [OrderLifecycleController::class, 'advance'])
        ->name('orders.lifecycle.advance');
    Route::patch('/orders/{order}/shortage', [OrderLifecycleController::class, 'flagShortage'])
        ->middleware('role:' . implode(',', Role::INVENTORY))
        ->name('orders.lifecycle.shortage');

    // Módulo de Gestión de Órdenes (Admin y Collaborator)
    Route::prefix('orders')
        ->name('orders.')
        ->middleware('role:' . implode(',', Role::SALES))
        ->group(function () {
            Route::get('/', [OrderManagementController::class, 'index'])->name('index');
            Route::get('/create', [OrderManagementController::class, 'create'])->name('create');
            Route::post('/', [OrderManagementController::class, 'store'])->name('store');

            // Rutas exclusivas de Admin para borrado lógico y papelera
            Route::middleware('role:' . Role::ADMIN)->group(function () {
                Route::get('/deleted', [OrderManagementController::class, 'deleted'])->name('deleted');
                Route::delete('/{order}', [OrderManagementController::class, 'destroy'])->name('destroy');
                Route::patch('/{order}/restore', [OrderManagementController::class, 'restore'])
                    ->withTrashed()
                    ->name('restore');
            });

            Route::get('/{order}', [OrderManagementController::class, 'show'])
                ->withTrashed()
                ->name('show');
            Route::middleware('role:' . Role::ADMIN)->group(function () {
                Route::get('/{order}/edit', [OrderManagementController::class, 'edit'])
                    ->withTrashed()
                    ->name('edit');
                Route::match(['put', 'patch'], '/{order}', [OrderManagementController::class, 'update'])
                    ->withTrashed()
                    ->name('update');
            });
        });
});

// Gestión de Usuarios (EXCLUSIVO para Admin)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:' . Role::ADMIN])
    ->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle');
    });