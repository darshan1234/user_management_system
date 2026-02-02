<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserViewController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\AuthController;

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.submit');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/2fa', [TwoFactorController::class, 'show2faForm'])->name('2fa.index');
    Route::post('/2fa', [TwoFactorController::class, 'verify2fa'])->name('2fa.verify');
});

// Protect routes with 'auth' middleware
Route::middleware('auth')->group(function () {
    Route::prefix('users')->name('users.view.')->group(function () {
        Route::get('/', [UserViewController::class, 'index'])->name('index');
        Route::get('/create', [UserViewController::class, 'create'])->name('create');
        Route::post('/', [UserViewController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserViewController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserViewController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserViewController::class, 'destroy'])->name('destroy');
    });
});


