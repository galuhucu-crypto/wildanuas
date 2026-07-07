<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;

// 1. Halaman Utama
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Route Autentikasi
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 3. Route Fitur Gudang (Wajib Login)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Barang Gudang (Inventory)
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/create', [BarangController::class, 'create'])->name('inventory.create');
    Route::post('/barang/store', [BarangController::class, 'store'])->name('inventory.store');
    
    // --- TAMBAHKAN ROUTE EDIT & HAPUS DI BAWAH INI ---
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('inventory.edit');
    Route::put('/barang/{id}/update', [BarangController::class, 'update'])->name('inventory.update');
    Route::delete('/barang/{id}/delete', [BarangController::class, 'destroy'])->name('inventory.delete');
});