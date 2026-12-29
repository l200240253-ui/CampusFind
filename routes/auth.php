<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('masuk', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('masuk', [AuthenticatedSessionController::class, 'store']);
    Route::get('daftar', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('daftar', [RegisteredUserController::class, 'store'])->middleware('throttle:10,1');
});
Route::post('keluar', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');
