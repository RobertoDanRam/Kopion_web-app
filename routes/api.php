<?php

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\PublicOrderTrackingController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

Route::get('order-tracking', [PublicOrderTrackingController::class, 'track'])->middleware('throttle:15,1,public-tracking-api:');

Route::middleware(['web', 'auth'])->group(function () {
    Route::middleware('role:'.Role::ADMIN)->group(function () {
        Route::apiResource('users', UserController::class);
        Route::apiResource('orders', OrderController::class)->only('update')->names('api.orders');
        Route::get('orders/archived', [OrderController::class, 'archived']);
        Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('api.orders.destroy');
    });

    Route::middleware('role:'.implode(',', Role::SALES))->group(function () {
        Route::get('orders/invoice/{invoice}', [OrderController::class, 'searchByInvoice']);
        Route::name('api.')->group(function () {
            Route::apiResource('orders', OrderController::class)->only(['index', 'store', 'show']);
        });
    });
});
