<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\PembelianBahanController;

// Halaman awal: arahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Pengarah setelah login
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect('/kategori');
    }
    return redirect()->route('profile.edit');
})->middleware('auth')->name('dashboard');

// Profil (semua yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('bahan-baku', BahanBakuController::class)->except('show');
    Route::resource('pembelian-bahan', PembelianBahanController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
});

// Halaman Admin (wajib login DAN role admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('produk', ProdukController::class)->except('show');
});

require __DIR__.'/auth.php';