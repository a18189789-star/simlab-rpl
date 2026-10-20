
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

// Dashboard
Route::get('/', [BarangController::class, 'dashboard'])
    ->name('dashboard');

// CRUD Data Barang
Route::resource('barang', BarangController::class);
