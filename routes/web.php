<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,15')
        ->name('login.submit');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard')->middleware('permission:dashboard.view');

    Route::middleware('permission:settings.view')->group(function () {
        Route::get('/configuracoes', [SettingsController::class, 'index'])->name('settings.index');
    });

    Route::middleware('permission:settings.update')->group(function () {
        Route::post('/configuracoes/estabelecimento', [SettingsController::class, 'updateEstabelecimento'])->name('settings.update-estabelecimento');
        Route::post('/configuracoes/horarios', [SettingsController::class, 'updateHorarios'])->name('settings.update-horarios');
        Route::post('/configuracoes/recibos', [SettingsController::class, 'updateRecibos'])->name('settings.update-recibos');
        Route::post('/configuracoes/configuracao', [SettingsController::class, 'updateConfiguracao'])->name('settings.update-configuracao');
    });

    Route::middleware('permission:settings.appearance.update')->group(function () {
        Route::post('/configuracoes/aparencia', [SettingsController::class, 'updateAparencia'])->name('settings.update-aparencia');
        Route::delete('/configuracoes/logo', [SettingsController::class, 'deleteLogo'])->name('settings.delete-logo');
        Route::delete('/configuracoes/favicon', [SettingsController::class, 'deleteFavicon'])->name('settings.delete-favicon');
    });

    Route::middleware('permission:users.manage')->group(function () {
        Route::resource('admin/users', UserController::class, ['as' => 'admin'])
            ->parameters(['users' => 'user'])
            ->except('show');
        Route::patch('/admin/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('admin.users.toggle-active');
        Route::post('/admin/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('admin.users.reset-password');
    });
});
