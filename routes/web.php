<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;

// Auth
Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'proses'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        $totalProduk   = \App\Models\Produk::count();
        $totalKategori = \App\Models\Produk::distinct('kategori')->count('kategori');
        $totalStok     = \App\Models\Produk::sum('stok');
        return view('dashboard', compact('totalProduk', 'totalKategori', 'totalStok'));
    })->name('dashboard');

    Route::get('produk/export-pdf', [ProdukController::class, 'exportPdf'])->name('produk.exportPdf');
    Route::resource('produk', ProdukController::class);
});