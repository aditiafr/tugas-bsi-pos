<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;

Route::get('/', function () {
    return redirect()->route('backend.login');
});

Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])->name('backend.beranda')->middleware('auth');

Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');
Route::post('backend/login', [LoginController::class, 'authenticateBackend'])->name('backend.login');
Route::post('backend/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout');

Route::resource('backend/user', UserController::class, ['as' => 'backend'])->middleware('auth');

Route::resource('backend/produk', ProdukController::class, ['as' => 'backend'])->middleware('auth');

Route::get('backend/penjualan', [PenjualanController::class, 'index'])->name('backend.penjualan.index')->middleware('auth');
Route::post('backend/penjualan/get-produk', [PenjualanController::class, 'getProdukByBarcode'])->name('backend.penjualan.get-produk')->middleware('auth');
Route::post('backend/penjualan/add-to-cart', [PenjualanController::class, 'addToCart'])->name('backend.penjualan.add-to-cart')->middleware('auth');
Route::get('backend/penjualan/remove-from-cart/{index}', [PenjualanController::class, 'removeFromCart'])->name('backend.penjualan.remove-from-cart')->middleware('auth');
Route::get('backend/penjualan/clear-cart', [PenjualanController::class, 'clearCart'])->name('backend.penjualan.clear-cart')->middleware('auth');
Route::post('backend/penjualan', [PenjualanController::class, 'store'])->name('backend.penjualan.store')->middleware('auth');
Route::get('backend/penjualan/list', [PenjualanController::class, 'indexList'])->name('backend.penjualan.list')->middleware('auth');
Route::get('backend/penjualan/{id}', [PenjualanController::class, 'show'])->name('backend.penjualan.show')->middleware('auth');
