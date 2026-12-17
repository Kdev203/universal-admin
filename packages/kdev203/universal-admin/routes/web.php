<?php

use Illuminate\Support\Facades\Route;
use Kdev203\UniversalAdmin\Http\Controllers\ActivityLogController;
use Kdev203\UniversalAdmin\Http\Controllers\DashboardController;
use Kdev203\UniversalAdmin\Http\Controllers\EmailLogController;
use Kdev203\UniversalAdmin\Http\Controllers\EmailTemplateController;
use Kdev203\UniversalAdmin\Http\Controllers\LoginController;
use Kdev203\UniversalAdmin\Http\Controllers\NotificationController;
use Kdev203\UniversalAdmin\Http\Controllers\RoleController;
use Kdev203\UniversalAdmin\Http\Controllers\SettingsController;
use Kdev203\UniversalAdmin\Http\Controllers\UserController;

Route::prefix(config('universal-admin.route_prefix'))
    ->middleware(config('universal-admin.middleware'))
    ->name('universal-admin.')
    ->group(function () {
        // Public (login se pehle)
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');

        // Protected (login + admin.access permission)
        Route::middleware(['universal-admin.auth', 'universal-admin.access'])->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

            Route::resource('roles', RoleController::class)->except('show');

            Route::patch('users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.status');
            Route::resource('users', UserController::class)->except('show');

            Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

            Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
            Route::delete('activity-logs', [ActivityLogController::class, 'destroy'])->name('activity-logs.destroy');

            Route::post('email-templates/{email_template}/test', [EmailTemplateController::class, 'test'])
                ->name('email-templates.test');
            Route::resource('email-templates', EmailTemplateController::class);

            Route::get('email-logs', [EmailLogController::class, 'index'])->name('email-logs.index');
            Route::get('email-logs/{email_log}', [EmailLogController::class, 'show'])->name('email-logs.show');
            Route::delete('email-logs', [EmailLogController::class, 'destroy'])->name('email-logs.destroy');

            Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
            Route::get('notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');
            Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
            Route::post('notifications/test', [NotificationController::class, 'test'])->name('notifications.test');
            Route::delete('notifications', [NotificationController::class, 'clear'])->name('notifications.clear');
            Route::post('notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
            Route::delete('notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
        });
    });