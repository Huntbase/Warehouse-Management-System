<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukControllers;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Middleware\VerifyRoleId;
use Illuminate\Support\Facades\Route;

// Route login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/produk', [ProdukControllers::class, 'index'])->name('produk.index');

    // Admin & Supervisor (role 1,2). /produk/create harus sebelum /produk/{id}.
    Route::middleware(VerifyRoleId::class . ':1,2')->group(function () {
        Route::get('/produk/create', [ProdukControllers::class, 'create'])->name('produk.create');
        Route::post('/produk', [ProdukControllers::class, 'store'])->name('produk.store');
        Route::get('/produk/{id}/edit', [ProdukControllers::class, 'edit'])->name('produk.edit');
        Route::put('/produk/{id}', [ProdukControllers::class, 'update'])->name('produk.update');
        Route::delete('/produk/{id}', [ProdukControllers::class, 'destroy'])->name('produk.destroy');
        Route::get('/auditLog', [AuditLogController::class, 'index'])->name('auditLog.index');
    });

    Route::get('/produk/{id}', [ProdukControllers::class, 'show'])->name('produk.show');

    // Manage User & Role (Admin saja)
    Route::middleware(VerifyRoleId::class . ':1')->group(function () {
        Route::resource('Data_users', UserController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::post('/Data_users/{id}/role', [UserController::class, 'updateRole'])
            ->name('Data_users.updateRole');
    });
});
