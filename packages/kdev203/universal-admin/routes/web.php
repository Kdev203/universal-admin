<?php

use Illuminate\Support\Facades\Route;
use Kdev203\UniversalAdmin\Http\Controllers\DashboardController;
use Kdev203\UniversalAdmin\Http\Controllers\LoginController;

Route::prefix(config('universal-admin.route_prefix'))
    ->middleware(config('universal-admin.middleware'))
    ->name('universal-admin.')
    ->group(function () {
        // Public (login se pehle)
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');

        // Protected (login ke baad)
        Route::middleware('universal-admin.auth')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
        });
    });