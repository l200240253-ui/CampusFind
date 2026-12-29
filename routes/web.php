<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::pattern('kind', 'hilang|temuan');
Route::pattern('id', '[0-9]+');
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::view('panduan', 'guide')->name('guide');
Route::get('barang/{kind}/{id}', [ReportController::class, 'show'])->name('items.show');
Route::get('barang/{kind}/{id}/foto', [ReportController::class, 'photo'])->name('items.photo');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [CatalogController::class, 'dashboard'])->name('dashboard');
    Route::get('riwayat', [CatalogController::class, 'history'])->name('history');
    Route::get('lapor', fn () => auth()->user()->isAdmin() ? to_route('items.create', 'temuan') : view('items.choose'))->name('report');
    Route::get('lapor/{kind}', [ReportController::class, 'form'])->name('items.create');
    Route::post('lapor/{kind}', [ReportController::class, 'save'])->name('items.store');
    Route::get('barang/{kind}/{id}/ubah', [ReportController::class, 'form'])->name('items.edit');
    Route::put('barang/{kind}/{id}', [ReportController::class, 'save'])->name('items.update');
    Route::delete('barang/{kind}/{id}', [ReportController::class, 'destroy'])->name('items.destroy');
    Route::patch('selesai/{id}', [ReportController::class, 'close'])->name('items.close');

    Route::get('klaim', [ClaimController::class, 'index'])->name('claims.index');
    Route::get('klaim/{claim}', [ClaimController::class, 'show'])->name('claims.show');
    Route::get('klaim/{claim}/bukti', [ClaimController::class, 'proof'])->name('claims.proof');
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('ajukan/{item}', [ClaimController::class, 'create'])->name('claims.create');
        Route::post('ajukan/{item}', [ClaimController::class, 'store'])->name('claims.store');
        Route::get('klaim/{claim}/ubah', [ClaimController::class, 'edit'])->name('claims.edit');
        Route::put('klaim/{claim}', [ClaimController::class, 'update'])->name('claims.update');
        Route::delete('klaim/{claim}', [ClaimController::class, 'destroy'])->name('claims.destroy');
    });
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::patch('klaim/{claim}', [ClaimController::class, 'review'])->name('claims.review');
        foreach (['kategori' => [CategoryController::class, 'category', 'categories'], 'pengguna' => [UserController::class, 'user', 'users']] as $path => [$controller,$param,$name]) {
            Route::get($path, [$controller, 'index'])->name($name.'.index');
            Route::get($path.'/baru', [$controller, 'form'])->name($name.'.create');
            Route::post($path, [$controller, 'save'])->name($name.'.store');
            Route::get($path.'/{'.$param.'}/ubah', [$controller, 'form'])->name($name.'.edit');
            Route::put($path.'/{'.$param.'}', [$controller, 'save'])->name($name.'.update');
            Route::delete($path.'/{'.$param.'}', [$controller, 'destroy'])->name($name.'.destroy');
        }
    });
});
require __DIR__.'/auth.php';
