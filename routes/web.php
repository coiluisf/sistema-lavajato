<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/configuracoes', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/configuracoes/estabelecimento', [SettingsController::class, 'updateEstabelecimento'])->name('settings.update-estabelecimento');
    Route::post('/configuracoes/horarios', [SettingsController::class, 'updateHorarios'])->name('settings.update-horarios');
    Route::post('/configuracoes/aparencia', [SettingsController::class, 'updateAparencia'])->name('settings.update-aparencia');
    Route::post('/configuracoes/recibos', [SettingsController::class, 'updateRecibos'])->name('settings.update-recibos');
    Route::post('/configuracoes/configuracao', [SettingsController::class, 'updateConfiguracao'])->name('settings.update-configuracao');
    Route::delete('/configuracoes/logo', [SettingsController::class, 'deleteLogo'])->name('settings.delete-logo');
    Route::delete('/configuracoes/favicon', [SettingsController::class, 'deleteFavicon'])->name('settings.delete-favicon');
});
