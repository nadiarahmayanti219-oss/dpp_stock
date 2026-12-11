<?php

use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PembelianBahanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StokController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman awal: arahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Pengarah setelah login
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect('/beranda');
    }
    return redirect('/karyawan');
})->middleware('auth')->name('dashboard');

// Profil (semua yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== HALAMAN ADMIN ===== //
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/beranda', [BerandaController::class, 'index']);
    Route::get('/stok', [StokController::class, 'index']);
    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('produk', ProdukController::class)->except('show');
    Route::resource('bahan-baku', BahanBakuController::class)->except('show');
    Route::resource('pembelian-bahan', PembelianBahanController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::resource('produksi', ProduksiController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
});

// ===== HALAMAN KARYAWAN ===== //
Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/karyawan', [KaryawanController::class, 'index']);
    Route::resource('checkout', CheckoutController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('penjualan', PenjualanController::class)->only(['index', 'create', 'store', 'show']);
});

require __DIR__.'/auth.php';