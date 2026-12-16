<?php

use Illuminate\Support\Facades\Route;
use Kdev203\UniversalAdmin\Http\Controllers\DashboardController;

Route::prefix(config('universal-admin.route_prefix'))
    ->middleware(config('universal-admin.middleware'))
    ->name('universal-admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    });