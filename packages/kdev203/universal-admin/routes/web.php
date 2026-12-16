<?php

use Illuminate\Support\Facades\Route;

Route::prefix(config('universal-admin.route_prefix'))
    ->middleware(config('universal-admin.middleware'))
    ->name('universal-admin.')
    ->group(function () {
        Route::get('/', fn () => view('universal-admin::welcome'))->name('home');
    });