<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

// Rute untuk Dashboard
Route::get('/', [BarangController::class, 'dashboard'])->name('dashboard');

// Rute Resource untuk Barang (otomatis membuat rute index, create, store, edit, update, destroy)
Route::resource('barang', BarangController::class);