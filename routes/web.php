<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenawaranHargaController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

route::resource('pengguna', UserController::class);
route::resource('vendor', VendorController::class);
Route::resource('barang-jasa', ItemController::class);

Route::get('/register', [AuthController::class, 'register'])->name('register');

Route::post('/register', [AuthController::class, 'authenticate'])->name('authenticate');

Route::get('/login', [AuthController::class, 'login'])->name('login');

Route::post('/login', [AuthController::class, 'authenticate']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])
    ->name('forgot-password');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

return redirect()->route('barang-jasa.index');

Route::put('/vendor/{id}/aktif', [VendorController::class, 'aktif'])
    ->name('vendor.aktif');

Route::put('/vendor/{id}/nonaktif', [VendorController::class, 'nonaktif'])
    ->name('vendor.nonaktif');

Route::put('/vendor/{id}/verifikasi', [VendorController::class, 'verifikasi'])
    ->name('vendor.verifikasi');

Route::put('/vendor/{id}/tolak', [VendorController::class, 'tolak'])
    ->name('vendor.tolak');

Route::put('/vendor/{id}/kembalikan', [VendorController::class, 'kembalikan'])
    ->name('vendor.kembalikan');