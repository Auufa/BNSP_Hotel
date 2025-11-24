<?php

use App\Http\Controllers\PemesananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Tampilkan tabel pemesanan
Route::get('/pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');

// Halaman form tambah data
Route::get('/pemesanan/create', [PemesananController::class, 'create'])->name('pemesanan.create');

// Proses simpan data
Route::post('/pemesanan', [PemesananController::class, 'store'])->name('pemesanan.store');
