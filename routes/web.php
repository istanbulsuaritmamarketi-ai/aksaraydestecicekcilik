<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Craftsman\WorkshopController;
use App\Http\Controllers\Customer\AccountController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Vitrin
Route::get('/', [HomeController::class, 'index'])->name('home');

// Kimlik Doğrulama
Route::middleware('guest')->group(function () {
    Route::get('/giris', [LoginController::class, 'create'])->name('login');
    Route::post('/giris', [LoginController::class, 'store'])->name('login.store');
    Route::get('/kayit', [RegisterController::class, 'create'])->name('register');
    Route::post('/kayit', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/cikis', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Müşteri Portalı
Route::middleware(['auth', 'role:customer,admin'])->group(function () {
    Route::get('/hesabim', [AccountController::class, 'index'])->name('customer.account');
});

// Usta KDS Ekranı (Admin & Atölye Ustası)
Route::middleware(['auth', 'role:admin,craftsman'])->group(function () {
    Route::get('/usta', [WorkshopController::class, 'index'])->name('craftsman.index');
});

// Yönetim Paneli (Sadece Admin)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    });
