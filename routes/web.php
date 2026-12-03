<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'admin'])
                ->name('dashboard');
        });

    Route::prefix('kasir')
        ->name('kasir.')
        ->middleware('role:kasir')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'kasir'])
                ->name('dashboard');
        });

    Route::prefix('owner')
        ->name('owner.')
        ->middleware('role:owner')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'owner'])
                ->name('dashboard');
        });
});

Route::get('/', function () {
    return redirect()->route('login');
});
